<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Banner extends Model
{
    use HasFactory;
    protected $fillable = [
        'banner_image',
        'banner_caption',
        'type_id',
    ];

    public function type(): BelongsTo
    {
        return $this->belongsTo(Type::class);
    }
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }
    public function pictures(): HasMany
    {
        return $this->hasMany(Picture::class);
    }
}
