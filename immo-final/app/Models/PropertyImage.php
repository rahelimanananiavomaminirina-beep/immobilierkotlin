<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyImage extends Model
{
    protected $fillable = ['property_id', 'path', 'url', 'is_cover', 'order'];
    protected $casts    = ['is_cover' => 'boolean'];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
