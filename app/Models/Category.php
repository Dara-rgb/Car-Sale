<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;
    protected $fillable = [
        'category_image',
        'category_name',
    ];

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }
    public function pictures(): HasMany
    {
        return $this->hasMany(Picture::class);
    }
    public function accessorys(): HasMany
    {
        return $this->hasMany(Accessory::class);
    }
    public function accessorypictures(): HasMany
    {
        return $this->hasMany(Accessorypicture::class);
    }
}
