<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Phonenumber extends Model
{
    use HasFactory;

    protected $fillable = [
        'phone_image',
        'phone_system',
        
    ];
}
