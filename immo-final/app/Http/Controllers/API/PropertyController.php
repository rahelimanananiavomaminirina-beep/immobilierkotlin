<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\PropertyStoreRequest;
use App\Http\Requests\PropertyUpdateRequest;
use App\Models\Image;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::with(['images', 'user']);

        $query->filter($request->only([
            'type',
            'category',
            'prix_min',
            'prix_max',
            'surface_min',
            'surface_max',
            'city',
            'lat',
            'lng',
            'radius',
        ]));

        $query->where('is_available', true);

        $perPage = min((int) ($request->input('per_page', 10)), 50);
        $properties = $query->orderByDesc('created_at')->paginate($perPage);

        return $this->success([
            'properties' => $properties->map(fn(Property $property) => $this->formatProperty($property, $request->input('lat'), $request->input('lng'))),
            'pagination' => [
                'current_page' => $properties->currentPage(),
                'last_page' => $properties->lastPage(),
                'per_page' => $properties->perPage(),
                'total' => $properties->total(),
            ],
        ], 'Liste des propriétés.');
    }

    public function show(Request $request, int $id)
    {
        $property = Property::with(['images', 'user'])->findOrFail($id);

        $property->increment('views');

        return $this->success([
            'property' => $this->formatProperty($property, $request->input('lat'), $request->input('lng'), true),
        ], 'Propriété récupérée.');
    }

    public function store(PropertyStoreRequest $request)
    {
        $user = $request->user();

        if (!$user->isAgent() && !$user->isAdmin()) {
            return $this->error('Action réservée aux agents.', 403);
        }

        $data = $request->validated();
        $data['user_id'] = $user->id;
        $data['is_available'] = $data['is_available'] ?? true;

        $property = Property::create($data);

        return $this->success([
            'property' => $this->formatProperty($property->load('images', 'user'), null, null, true),
        ], 'Propriété créée avec succès.', 201);
    }

    public function update(PropertyUpdateRequest $request, int $id)
    {
        $user = $request->user();
        $property = Property::findOrFail($id);

        if (!$user->isAdmin() && $property->user_id !== $user->id) {
            return $this->error('Vous n\'êtes pas autorisé à modifier ce bien.', 403);
        }

        $property->update($request->validated());

        return $this->success([
            'property' => $this->formatProperty($property->fresh()->load('images', 'user'), null, null, true),
        ], 'Propriété mise à jour avec succès.');
    }

    public function destroy(Request $request, int $id)
    {
        $user = $request->user();
        $property = Property::findOrFail($id);

        if (!$user->isAdmin() && $property->user_id !== $user->id) {
            return $this->error('Vous n\'êtes pas autorisé à supprimer ce bien.', 403);
        }

        $property->delete();

        return $this->success([], 'Propriété supprimée avec succès.');
    }

    private function formatProperty(Property $property, ?float $lat = null, ?float $lng = null, bool $detail = false): array
    {
        $base = [
            'id' => $property->id,
            'title' => $property->title,
            'description' => $detail ? $property->description : null,
            'price' => $property->price,
            'surface' => $property->surface,
            'type' => $property->type,
            'category' => $property->category,
            'address' => $property->address,
            'city' => $property->city,
            'latitude' => $property->latitude,
            'longitude' => $property->longitude,
            'is_available' => $property->is_available,
            'images' => $property->images->map(fn($image) => ['id' => $image->id, 'url' => $image->url, 'is_primary' => $image->is_primary])->toArray(),
            'agent' => $property->user ? ['id' => $property->user->id, 'name' => $property->user->name, 'phone' => $property->user->phone] : null,
            'created_at' => $property->created_at?->format('Y-m-d H:i:s'),
        ];

        if ($lat && $lng) {
            $base['distance_km'] = $property->distanceTo($lat, $lng);
        }

        return $base;
    }
}
