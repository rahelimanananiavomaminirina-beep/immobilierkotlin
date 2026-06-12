<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Property;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $favorites = Favorite::with(['property.images'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(15);

        $data = $favorites->map(function (Favorite $favorite) {
            $property = $favorite->property;
            if (!$property) {
                return null;
            }

            return [
                'id' => $favorite->id,
                'property' => [
                    'id' => $property->id,
                    'title' => $property->title,
                    'price' => $property->price,
                    'surface' => $property->surface,
                    'type' => $property->type,
                    'category' => $property->category,
                    'city' => $property->city,
                    'is_available' => $property->is_available,
                    'image' => $property->images->first()?->url,
                ],
                'created_at' => $favorite->created_at?->format('Y-m-d H:i:s'),
            ];
        })->filter()->values();

        return $this->success([
            'favorites' => $data,
            'pagination' => [
                'current_page' => $favorites->currentPage(),
                'last_page' => $favorites->lastPage(),
                'per_page' => $favorites->perPage(),
                'total' => $favorites->total(),
            ],
        ], 'Favoris récupérés.');
    }

    public function store(Request $request, int $propertyId)
    {
        $user = $request->user();
        $property = Property::findOrFail($propertyId);

        $existing = Favorite::where('user_id', $user->id)
            ->where('property_id', $property->id)
            ->first();

        if ($existing) {
            return $this->error('Ce bien est déjà en favoris.', 409);
        }

        Favorite::create([
            'user_id' => $user->id,
            'property_id' => $property->id,
        ]);

        return $this->success([], 'Bien ajouté aux favoris.');
    }

    public function destroy(Request $request, int $propertyId)
    {
        $user = $request->user();
        $favorite = Favorite::where('user_id', $user->id)
            ->where('property_id', $propertyId)
            ->first();

        if (!$favorite) {
            return $this->error('Favori introuvable.', 404);
        }

        $favorite->delete();

        return $this->success([], 'Bien retiré des favoris.');
    }
}
