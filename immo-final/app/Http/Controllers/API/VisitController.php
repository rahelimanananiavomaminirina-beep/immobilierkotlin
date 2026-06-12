<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\VisitStoreRequest;
use App\Http\Requests\VisitUpdateRequest;
use App\Models\Appointment;
use App\Models\Property;
use Illuminate\Support\Facades\Mail;
use App\Mail\VisitConfirmationMail;

class VisitController extends Controller
{
    public function index()
    {
        $user = request()->user();

        $query = Appointment::with(['property', 'client', 'agent']);

        if ($user->isAgent()) {
            $query->where('agent_id', $user->id);
        } elseif ($user->isClient()) {
            $query->where('client_id', $user->id);
        }

        $visits = $query->latest()->get()->map(fn(Appointment $visit) => $this->formatVisit($visit));

        return $this->success(['visits' => $visits], 'Liste des visites récupérée.');
    }

    public function store(VisitStoreRequest $request)
    {
        $user = $request->user();

        $property = Property::findOrFail($request->property_id);

        if (!$property->user_id) {
            return $this->error('Ce bien n\'est pas encore assigné à un agent.', 422);
        }

        $exists = Appointment::where('property_id', $property->id)
            ->where('client_id', $user->id)
            ->where('status', 'pending')
            ->exists();

        if ($exists) {
            return $this->error('Vous avez déjà une demande de visite en attente pour ce bien.', 409);
        }

        $visit = Appointment::create([
            'property_id' => $property->id,
            'client_id' => $user->id,
            'agent_id' => $property->user_id,
            'date' => $request->date,
            'message' => $request->message,
            'status' => 'pending',
        ]);

        try {
            Mail::to($user->email)->send(new VisitConfirmationMail($visit, 'client'));
        } catch (\Exception $e) {
            \Log::warning('Email visite client echoue: ' . $e->getMessage());
        }

        return $this->success(['visit' => $this->formatVisit($visit)], 'Demande de visite créée.', 201);
    }

    public function update(VisitUpdateRequest $request, int $id)
    {
        $user = $request->user();
        $visit = Appointment::findOrFail($id);

        if (!$user->isAgent() && !$user->isAdmin()) {
            return $this->error('Action réservée aux agents.', 403);
        }

        if (!$user->isAdmin() && $visit->agent_id !== $user->id) {
            return $this->error('Vous ne pouvez pas modifier cette visite.', 403);
        }

        $visit->update(['status' => $request->status]);

        try {
            Mail::to($visit->client->email)->send(new VisitConfirmationMail($visit, 'status_update'));
        } catch (\Exception $e) {
            \Log::warning('Email visite statut echoue: ' . $e->getMessage());
        }

        return $this->success(['visit' => $this->formatVisit($visit)], 'Statut de visite mis à jour.');
    }

    private function formatVisit(Appointment $visit): array
    {
        return [
            'id' => $visit->id,
            'property' => [
                'id' => $visit->property->id,
                'title' => $visit->property->title,
                'city' => $visit->property->city,
                'address' => $visit->property->address,
            ],
            'client' => [
                'id' => $visit->client->id,
                'name' => $visit->client->name,
                'email' => $visit->client->email,
            ],
            'agent' => [
                'id' => $visit->agent->id,
                'name' => $visit->agent->name,
            ],
            'date' => $visit->date?->format('Y-m-d H:i'),
            'message' => $visit->message,
            'status' => $visit->status,
            'created_at' => $visit->created_at?->format('Y-m-d H:i'),
        ];
    }
}
