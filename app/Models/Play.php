<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Play extends Model
{
    /** @use HasFactory<\Database\Factories\PlayFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'collaboration',
        'synopsis',
        'max_acts',
        'language',
        'user_id',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function acts(): HasMany
    {
        return $this->hasMany(Act::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'model_tag', 'id', 'tag_id');
    }
}
