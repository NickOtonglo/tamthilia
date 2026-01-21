<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    use HasFactory;
    
    protected  $fillable = ['name'];

    public function getRouteKeyName(): string
    {
        return 'name';
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Play::class, 'model_tag', 'tag_id', 'id');
    }
}
