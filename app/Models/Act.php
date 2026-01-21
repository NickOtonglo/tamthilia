<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Act extends Model
{
    /** @use HasFactory<\Database\Factories\ActFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'length',
        'play_id',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function play(): BelongsTo
    {
        return $this->belongsTo(Play::class);
    }

    public function dialogues(): HasMany
    {
        return $this->hasMany(Dialogue::class);
    }

    public function actors()
    {
        // return $this->belongsToMany(Actor::class);
    }
}
