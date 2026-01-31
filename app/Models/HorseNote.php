<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HorseNote extends Model
{
    protected $fillable = [
        'horse_id',
        'author_lastname',
        'body',
    ];

    public function horse(): BelongsTo
    {
        return $this->belongsTo(Horse::class);
    }
}
