<?php
namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AgentController extends Controller
{
    /**
     * GET /api/agent/stats
     * Tableau de bord complet pour l'agent connecté
     */
    public function stats(Request $request)
    {
        $user = $request->user();

        if (!$user->isAgent() && !$user->isAdmin()) {
            return response()->json(['message' => 'Accès réservé aux agents.'], 403);
        }

        $agentId = $user->id;

        try {
            // Comptages des biens par statut
            $propertyCounts = Property::where('agent_id', $agentId)
                ->select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status');

            $total     = Property::where('agent_id', $agentId)->count();
            $sold      = $propertyCounts['sold']      ?? 0;
            $rented    = $propertyCounts['rented']    ?? 0;
            $available = $propertyCounts['available'] ?? 0;
            $pending   = $propertyCounts['pending']   ?? 0;

            // Total vues
            $totalViews = Property::where('agent_id', $agentId)->sum('views');

            // CA estimé : somme des prix des biens vendus ou loués
            $revenue = Property::where('agent_id', $agentId)
                ->whereIn('status', ['sold', 'rented'])
                ->sum('price');

            // Top bien (plus de vues)
            $topProperty = Property::where('agent_id', $agentId)
                ->orderByDesc('views')
                ->with('coverImage')
                ->first();

            // Visites
            $visitsPending   = Appointment::where('agent_id', $agentId)->where('status', 'pending')->count();
            $visitsConfirmed = Appointment::where('agent_id', $agentId)->where('status', 'confirmed')->count();

            // Visites par mois sur les 6 derniers mois
            $visitsByMonth = Appointment::where('agent_id', $agentId)
                ->where('created_at', '>=', now()->subMonths(6)->startOfMonth())
                ->select(
                    DB::raw("strftime('%Y-%m', created_at) as month"),
                    DB::raw('count(*) as total')
                )
                ->groupBy('month')
                ->orderBy('month')
                ->get()
                ->map(fn($r) => ['month' => $r->month, 'total' => $r->total]);

            return response()->json([
                'properties' => [
                    'total'     => $total,
                    'available' => $available,
                    'sold'      => $sold,
                    'rented'    => $rented,
                    'pending'   => $pending,
                ],
                'views'       => $totalViews,
                'revenue'     => $revenue,
                'revenue_formatted' => $this->formatPrice($revenue),
                'visits'      => [
                    'pending'   => $visitsPending,
                    'confirmed' => $visitsConfirmed,
                ],
                'top_property' => $topProperty ? [
                    'id'          => $topProperty->id,
                    'title'       => $topProperty->title,
                    'views'       => $topProperty->views,
                    'city'        => $topProperty->city,
                    'cover_image' => $topProperty->coverImage?->url ?? $topProperty->coverImage?->path,
                ] : null,
                'visits_by_month' => $visitsByMonth,
            ]);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Erreur : ' . $e->getMessage()], 500);
        }
    }

    /**
     * GET /api/agent/properties
     * Mes biens paginés, filtrables par statut
     */
    public function properties(Request $request)
    {
        $user = $request->user();

        if (!$user->isAgent() && !$user->isAdmin()) {
            return response()->json(['message' => 'Accès réservé aux agents.'], 403);
        }

        $query = Property::where('agent_id', $user->id)
            ->with(['coverImage', 'images']);

        if ($request->status) {
            $request->validate(['status' => 'in:available,sold,rented,pending']);
            $query->where('status', $request->status);
        }

        $sortBy  = in_array($request->sort_by, ['price', 'views', 'created_at']) ? $request->sort_by : 'created_at';
        $sortDir = $request->sort_dir === 'asc' ? 'asc' : 'desc';
        $query->orderBy($sortBy, $sortDir);

        $perPage    = min((int) ($request->per_page ?? 10), 50);
        $properties = $query->paginate($perPage);

        return response()->json([
            'data'       => $properties->map(fn($p) => [
                'id'               => $p->id,
                'title'            => $p->title,
                'type'             => $p->type,
                'transaction_type' => $p->transaction_type,
                'price'            => $p->price,
                'price_formatted'  => $this->formatPrice($p->price),
                'surface'          => $p->surface,
                'rooms'            => $p->rooms,
                'city'             => $p->city,
                'status'           => $p->status,
                'is_featured'      => $p->is_featured,
                'views'            => $p->views,
                'cover_image'      => $p->coverImage?->url ?? $p->coverImage?->path,
                'images_count'     => $p->images?->count() ?? 0,
                'created_at'       => $p->created_at?->format('Y-m-d'),
            ]),
            'pagination' => [
                'current_page' => $properties->currentPage(),
                'last_page'    => $properties->lastPage(),
                'per_page'     => $properties->perPage(),
                'total'        => $properties->total(),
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
