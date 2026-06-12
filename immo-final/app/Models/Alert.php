<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alert extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'transaction_type',
        'price_min',
        'price_max',
        'city',
    ];

    protected $casts = [
        'price_min' => 'float',
        'price_max' => 'float',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Vérifie si une propriété correspond à cette alerte.
     */
    public function matchesProperty(Property $property): bool
    {
        if ($this->type && $this->type !== $property->type) {
            return false;
        }
        if ($this->transaction_type && $this->transaction_type !== $property->transaction_type) {
            return false;
        }
        if ($this->price_min && $property->price < $this->price_min) {
            return false;
        }
        if ($this->price_max && $property->price > $this->price_max) {
            return false;
        }
        if ($this->city && stripos($property->city, $this->city) === false) {
            return false;
        }
        return true;
    }
}
