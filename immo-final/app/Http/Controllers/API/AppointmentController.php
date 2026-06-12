<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Mail\VisitConfirmationMail;
use App\Models\Appointment;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AppointmentController extends Controller
{
    /**
     * GET /api/visits
     * Liste des visites selon le rôle
     */
    public function index(Request $request)
    {
        $user  = $request->user();
        $query = Appointment::with([
            'property:id,title,city,address',
            'client:id,name,email,phone',
            'agent:id,name,email,phone',
        ]);

        if ($user->isAdmin()) {
            // Admin voit tout
        } elseif ($user->isAgent()) {
            $query->where('agent_id', $user->id);
        } else {
            $query->where('client_id', $user->id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $visits = $query->latest()->paginate(15);

        return response()->json([
            'data'       => $visits->map(fn($v) => $this->formatVisit($v)),
            'pagination' => [
                'current_page' => $visits->currentPage(),
                'last_page'    => $visits->lastPage(),
                'total'        => $visits->total(),
            ],
        ]);
    }

    /**
     * POST /api/visits
     * Demande de visite par un client
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'property_id'  => 'required|exists:properties,id',
            'scheduled_at' => 'required|date|after:now',
            'message'      => 'nullable|string|max:1000',
        ]);

        $property = Property::with('agent:id,name,email')->findOrFail($validated['property_id']);

        if (!$property->agent_id) {
            return response()->json(['message' => 'Aucun agent assigné à ce bien.'], 422);
        }

        // Vérifier doublon (même client, même bien, même créneau ±1h)
        $exists = Appointment::where('property_id', $property->id)
            ->where('client_id', $user->id)
            ->where('status', 'pending')
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Vous avez déjà une demande de visite en attente pour ce bien.'], 409);
        }

        try {
            $visit = Appointment::create([
                'property_id'  => $property->id,
                'client_id'    => $user->id,
                'agent_id'     => $property->agent_id,
                'scheduled_at' => $validated['scheduled_at'],
                'message'      => $validated['message'] ?? null,
                'status'       => 'pending',
            ]);

            $visit->load(['property:id,title,city,address', 'client:id,name,email,phone', 'agent:id,name,email,phone']);

            // Envoyer email de confirmation au client
            try {
                Mail::to($user->email)->send(new VisitConfirmationMail($visit, 'client'));
            } catch (\Exception $e) {
                \Log::warning('Email client failed: ' . $e->getMessage());
            }

            // Notifier l'agent
            try {
                if ($visit->agent?->email) {
                    Mail::to($visit->agent->email)->send(new VisitConfirmationMail($visit, 'agent'));
                }
            } catch (\Exception $e) {
                \Log::warning('Email agent failed: ' . $e->getMessage());
            }

            return response()->json([
                'message' => 'Demande de visite envoyée avec succès.',
                'visit'   => $this->formatVisit($visit),
            ], 201);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Erreur : ' . $e->getMessage()], 500);
        }
    }

    /**
     * PUT /api/visits/{id}/status
     * L'agent confirme / annule / termine une visite
     */
    public function updateStatus(Request $request, int $id)
    {
        $user  = $request->user();
        $visit = Appointment::findOrFail($id);

        // Seul l'agent concerné ou un admin peut changer le statut
        if (!$user->isAdmin() && $visit->agent_id !== $user->id) {
            return response()->json(['message' => 'Action non autorisée.'], 403);
        }

        $validated = $request->validate([
            'status' => 'required|in:confirmed,cancelled,done',
        ]);

        try {
            $visit->update(['status' => $validated['status']]);
            $visit->load(['property:id,title,city', 'client:id,name,email', 'agent:id,name,email']);

            // Notifier le client par email du changement de statut
            try {
                if ($visit->client?->email) {
                    Mail::to($visit->client->email)->send(new VisitConfirmationMail($visit, 'status_update'));
                }
            } catch (\Exception $e) {
                \Log::warning('Email status update failed: ' . $e->getMessage());
            }

            return response()->json([
                'message' => 'Statut mis à jour.',
                'visit'   => $this->formatVisit($visit),
            ]);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Erreur : ' . $e->getMessage()], 500);
        }
    }

    private function formatVisit(Appointment $v): array
    {
        return [
            'id'           => $v->id,
            'property'     => $v->property ? [
                'id'      => $v->property->id,
                'title'   => $v->property->title,
                'city'    => $v->property->city,
                'address' => $v->property->address,
            ] : null,
            'client'       => $v->client ? [
                'id'    => $v->client->id,
                'name'  => $v->client->name,
                'email' => $v->client->email,
                'phone' => $v->client->phone,
            ] : null,
            'agent'        => $v->agent ? [
                'id'    => $v->agent->id,
                'name'  => $v->agent->name,
                'email' => $v->agent->email,
                'phone' => $v->agent->phone,
            ] : null,
            'scheduled_at' => $v->scheduled_at?->format('Y-m-d H:i'),
            'message'      => $v->message,
            'status'       => $v->status,
            'created_at'   => $v->created_at?->format('Y-m-d H:i'),
        ];
    }
}
