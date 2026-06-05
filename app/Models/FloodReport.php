<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FloodReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'reporter_name',
        'location',
        'water_level',
        'description',
        'status',
    ];
}
