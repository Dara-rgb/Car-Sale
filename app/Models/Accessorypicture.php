<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Accessorypicture extends Model
{
    use HasFactory;

    protected $fillable = [
        'image',
        'title',
        'accessory_id',
    ];

    
    public function accessory(): BelongsTo
    {
        return $this->belongsTo(Accessory::class);
    }
}
