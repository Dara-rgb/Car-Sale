<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;
    protected $fillable = [
        'no',
        'st',
        'village',
        'commune',
        'district',
        'province',
        'country',
        'google_maps',
    ];
}
