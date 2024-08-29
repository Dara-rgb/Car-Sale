<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    use HasFactory;
    protected $fillable = [
        'gallery',
        'model',
        'count',
        'caption',
        'price',
        'currency',
        'discount_text',
        'discount',
        'discount_sign',
        'contact_id',
        'banner_id',
        'category_id',
        'brand_id',
        'type_id',
    ];

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }
    public function banner(): BelongsTo
    {
        return $this->belongsTo(Banner::class);
    }
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }
    public function type(): BelongsTo
    {
        return $this->belongsTo(Type::class);
    }

    // gjgjg
    public function pictures(): HasMany
    {
        return $this->hasMany(Picture::class);
    }
}
