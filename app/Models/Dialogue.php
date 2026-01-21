<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dialogue extends Model
{
    /** @use HasFactory<\Database\Factories\DialogueFactory> */
    use HasFactory;

    protected $fillable = ['text', 'user_id', 'act_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function act(): BelongsTo
    {
        return $this->belongsTo(Act::class);
    }
}
