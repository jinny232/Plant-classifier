<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassificationResult extends Model
{
   protected $fillable = [
        'user_id',
        'uploaded_image_path',
        'result_label',
        'confidence_score'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
