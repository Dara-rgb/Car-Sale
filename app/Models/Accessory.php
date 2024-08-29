<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Accessory extends Model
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
        'category_id',
        'brand_id',
    ];

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    // gjgjg
    public function accessorypictures(): HasMany
    {
        return $this->hasMany(Accessorypicture::class);
    }
}
