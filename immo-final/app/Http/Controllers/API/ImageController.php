<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\ImageUploadRequest;
use App\Models\Image;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImageController extends Controller
{
    public function store(ImageUploadRequest $request, int $propertyId)
    {
        $user = $request->user();
        $property = Property::findOrFail($propertyId);

        if (!$user->isAgent() && !$user->isAdmin()) {
            return $this->error('Action réservée aux agents.', 403);
        }

        if (!$user->isAdmin() && $property->user_id !== $user->id) {
            return $this->error('Vous n\'êtes pas autorisé à ajouter des images sur ce bien.', 403);
        }

        $file = $request->file('image');
        $path = $file->store('properties', 'public');
        $url = Storage::disk('public')->url($path);

        $image = Image::create([
            'property_id' => $property->id,
            'url' => $url,
            'is_primary' => $property->images()->count() === 0,
        ]);

        return $this->success(['image' => $image], 'Image ajoutée avec succès.', 201);
    }
}
