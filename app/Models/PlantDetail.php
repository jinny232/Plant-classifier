<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlantDetail extends Model
{
 protected $fillable = [
        'plant_id', 'image_path', 'care_instructions',
        'sunlight_requirement', 'water_frequency'
    ];

    public function plant()
    {
        return $this->belongsTo(Plant::class);
    }
}
