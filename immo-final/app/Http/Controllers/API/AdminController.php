<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * GET /api/admin/stats
     * Statistiques globales du marché immobilier
     */
    public function stats(Request $request)
    {
        try {
            $totalUsers      = User::count();
            $totalAgents     = User::where('role', 'agent')->count();
            $totalClients    = User::where('role', 'client')->count();
            $totalProperties = Property::count();
            $totalAvailable  = Property::where('status', 'available')->count();
            $totalSold       = Property::where('status', 'sold')->count();
            $totalRented     = Property::where('status', 'rented')->count();

            // CA global (biens vendus + loués)
            $globalRevenue = Property::whereIn('status', ['sold', 'rented'])->sum('price');

            // Top agents : classés par nombre de biens vendus + loués
            $topAgents = User::where('role', 'agent')
                ->withCount([
                    'properties as total_properties',
                    'properties as sold_properties' => fn($q) => $q->where('status', 'sold'),
                    'properties as rented_properties' => fn($q) => $q->where('status', 'rented'),
                ])
                ->orderByRaw('(sold_properties + rented_properties) DESC')
                ->limit(5)
                ->get()
                ->map(fn($a) => [
                    'id'                => $a->id,
                    'name'              => $a->name,
                    'email'             => $a->email,
                    'total_properties'  => $a->total_properties,
                    'sold_properties'   => $a->sold_properties,
                    'rented_properties' => $a->rented_properties,
                    'revenue'           => Property::where('agent_id', $a->id)
                        ->whereIn('status', ['sold', 'rented'])
                        ->sum('price'),
                ]);

            // Répartition par type de bien
            $byType = Property::select('type', DB::raw('count(*) as total'))
                ->groupBy('type')
                ->get()
                ->map(fn($r) => ['type' => $r->type, 'total' => $r->total]);

            // Répartition par ville (top 10)
            $byCity = Property::select('city', DB::raw('count(*) as total'))
                ->groupBy('city')
                ->orderByDesc('total')
                ->limit(10)
                ->get()
                ->map(fn($r) => ['city' => $r->city, 'total' => $r->total]);

            return response()->json([
                'users' => [
                    'total'   => $totalUsers,
                    'agents'  => $totalAgents,
                    'clients' => $totalClients,
                ],
                'properties' => [
                    'total'     => $totalProperties,
                    'available' => $totalAvailable,
                    'sold'      => $totalSold,
                    'rented'    => $totalRented,
                ],
                'revenue'         => $globalRevenue,
                'revenue_formatted' => $this->formatPrice($globalRevenue),
                'top_agents'      => $topAgents,
                'by_type'         => $byType,
                'by_city'         => $byCity,
            ]);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Erreur : ' . $e->getMessage()], 500);
        }
    }

    /**
     * GET /api/admin/agents
     * Liste paginée des agents avec le nombre de biens
     */
    public function agents(Request $request)
    {
        $agents = User::where('role', 'agent')
            ->with('agency:id,name')
            ->withCount([
                'properties as total_properties',
                'properties as available_properties' => fn($q) => $q->where('status', 'available'),
                'properties as sold_properties'      => fn($q) => $q->where('status', 'sold'),
                'properties as rented_properties'    => fn($q) => $q->where('status', 'rented'),
            ])
            ->orderByDesc('total_properties')
            ->paginate(20);

        return response()->json([
            'data' => $agents->map(fn($a) => [
                'id'                  => $a->id,
                'name'                => $a->name,
                'email'               => $a->email,
                'phone'               => $a->phone,
                'agency'              => $a->agency?->name,
                'total_properties'    => $a->total_properties,
                'available_properties'=> $a->available_properties,
                'sold_properties'     => $a->sold_properties,
                'rented_properties'   => $a->rented_properties,
                'created_at'          => $a->created_at?->format('Y-m-d'),
            ]),
            'pagination' => [
                'current_page' => $agents->currentPage(),
                'last_page'    => $agents->lastPage(),
                'total'        => $agents->total(),
            ],
        ]);
    }

    /**
     * GET /api/admin/export
     * Export CSV des annonces (filtrable par sector=ville)
     */
    public function export(Request $request)
    {
        $request->validate([
            'sector' => 'nullable|string|max:100',
        ]);

        $query = Property::with(['agent:id,name,email,phone', 'agency:id,name']);

        if ($request->sector) {
            $query->where('city', 'like', '%' . $request->sector . '%');
        }

        $properties = $query->orderBy('city')->orderByDesc('created_at')->get();

        $csvLines   = [];
        $csvLines[] = implode(',', [
            'ID', 'Titre', 'Type', 'Transaction', 'Prix (Ar)', 'Surface (m²)',
            'Pièces', 'Ville', 'Adresse', 'Statut', 'Vues',
            'Agent', 'Email Agent', 'Agence', 'Date création',
        ]);

        foreach ($properties as $p) {
            $csvLines[] = implode(',', [
                $p->id,
                '"' . str_replace('"', '""', $p->title) . '"',
                $p->type,
                $p->transaction_type,
                $p->price,
                $p->surface,
                $p->rooms ?? '',
                '"' . str_replace('"', '""', $p->city) . '"',
                '"' . str_replace('"', '""', $p->address) . '"',
                $p->status,
                $p->views,
                '"' . str_replace('"', '""', $p->agent?->name ?? '') . '"',
                $p->agent?->email ?? '',
                '"' . str_replace('"', '""', $p->agency?->name ?? '') . '"',
                $p->created_at?->format('Y-m-d'),
            ]);
        }

        $filename = 'annonces_' . ($request->sector ? strtolower($request->sector) . '_' : '') . date('Ymd') . '.csv';
        $csv      = implode("\n", $csvLines);

        return response($csv, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * PUT /api/admin/users/{id}/role
     * Modifier le rôle d'un utilisateur
     */
    public function updateRole(Request $request, int $id)
    {
        $validated = $request->validate([
            'role' => 'required|in:client,agent,admin',
        ]);

        $user = User::findOrFail($id);

        // Empêcher de modifier son propre rôle
        if ($user->id === $request->user()->id) {
            return response()->json(['message' => 'Vous ne pouvez pas modifier votre propre rôle.'], 422);
        }

        try {
            $user->update(['role' => $validated['role']]);

            return response()->json([
                'message' => 'Rôle mis à jour avec succès.',
                'user'    => [
                    'id'    => $user->id,
                    'name'  => $user->name,
                    'email' => $user->email,
                    'role'  => $user->role,
                ],
            ]);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Erreur : ' . $e->getMessage()], 500);
        }
    }

    /**
     * GET /api/admin/users
     * Liste paginée de tous les utilisateurs
     */
    public function users(Request $request)
    {
        $query = User::with('agency:id,name');

        if ($request->role) {
            $request->validate(['role' => 'in:client,agent,admin']);
            $query->where('role', $request->role);
        }

        if ($request->search) {
            $search = $request->search;
            $query->where(fn($q) => $q->where('name', 'like', "%$search%")
                ->orWhere('email', 'like', "%$search%"));
        }

        $users = $query->latest()->paginate(20);

        return response()->json([
            'data' => $users->map(fn($u) => [
                'id'         => $u->id,
                'name'       => $u->name,
                'email'      => $u->email,
                'role'       => $u->role,
                'phone'      => $u->phone,
                'agency'     => $u->agency?->name,
                'created_at' => $u->created_at?->format('Y-m-d'),
            ]),
            'pagination' => [
                'current_page' => $users->currentPage(),
                'last_page'    => $users->lastPage(),
                'total'        => $users->total(),
            ],
        ]);
    }

    private function formatPrice(float $price): string
    {
        if ($price >= 1_000_000_000) return number_format($price / 1_000_000_000, 1) . ' Mds Ar';
        if ($price >= 1_000_000)     return number_format($price / 1_000_000, 1) . ' M Ar';
        return number_format($price, 0, ',', ' ') . ' Ar';
    }
}
