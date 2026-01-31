<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Horse extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'age',
        'breed',
        'notes',
    ];

    public function stays(): HasMany
    {
        return $this->hasMany(Stay::class, 'horse_id');
    }

    public function horseNotes(): HasMany
    {
        return $this->hasMany(HorseNote::class, 'horse_id');
    }
}
