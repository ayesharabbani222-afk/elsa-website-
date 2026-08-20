<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmsCalculatorSubmission extends Model
{
    use HasFactory;

    protected $table = 'ems_calculator_submissions';

    protected $fillable = [
        'is_commercial',
        'construction_type',
        'city',
        'property_size',
        'package',
        'room_counts',
        'geyser_count',
        'has_water_pump',
        'has_installation',
        'estimated_cost',
        'name',
        'email',
        'phone',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'is_commercial'    => 'boolean',
        'has_water_pump'   => 'boolean',
        'has_installation' => 'boolean',
        'room_counts'      => 'array',
    ];
}
