<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use Illuminate\Http\Request;

class AlertController extends Controller
{
    /**
     * GET /api/alerts
     * Liste des alertes de l'utilisateur connecté
     */
    public function index(Request $request)
    {
        $alerts = Alert::where('user_id', $request->user()->id)
            ->latest()
            ->get()
            ->map(fn($a) => $this->formatAlert($a));

        return response()->json(['data' => $alerts]);
    }

    /**
     * POST /api/alerts
     * Créer une nouvelle alerte (max 5 par utilisateur)
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $count = Alert::where('user_id', $user->id)->count();
        if ($count >= 5) {
            return response()->json([
                'message' => 'Vous avez atteint la limite de 5 alertes personnalisées.',
            ], 422);
        }

        $validated = $request->validate([
            'type'             => 'nullable|in:apartment,house,villa,land,commercial',
            'transaction_type' => 'nullable|in:sale,rent',
            'price_min'        => 'nullable|numeric|min:0',
            'price_max'        => 'nullable|numeric|min:0|gte:price_min',
            'city'             => 'nullable|string|max:100',
        ]);

        // Au moins un critère requis
        $hasCriteria = collect($validated)->filter(fn($v) => !is_null($v))->isNotEmpty();
        if (!$hasCriteria) {
            return response()->json([
                'message' => 'Veuillez renseigner au moins un critère pour l\'alerte.',
            ], 422);
        }

        try {
            $alert = Alert::create([
                ...$validated,
                'user_id' => $user->id,
            ]);

            return response()->json([
                'message' => 'Alerte créée avec succès.',
                'alert'   => $this->formatAlert($alert),
            ], 201);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Erreur : ' . $e->getMessage()], 500);
        }
    }

    /**
     * DELETE /api/alerts/{id}
     * Supprimer une alerte (propriétaire uniquement)
     */
    public function destroy(Request $request, int $id)
    {
        $user  = $request->user();
        $alert = Alert::findOrFail($id);

        if ($alert->user_id !== $user->id && !$user->isAdmin()) {
            return response()->json(['message' => 'Action non autorisée.'], 403);
        }

        $alert->delete();

        return response()->json(['message' => 'Alerte supprimée.']);
    }

    private function formatAlert(Alert $a): array
    {
        return [
            'id'               => $a->id,
            'type'             => $a->type,
            'transaction_type' => $a->transaction_type,
            'price_min'        => $a->price_min,
            'price_max'        => $a->price_max,
            'city'             => $a->city,
            'created_at'       => $a->created_at?->format('Y-m-d'),
        ];
    }
}
