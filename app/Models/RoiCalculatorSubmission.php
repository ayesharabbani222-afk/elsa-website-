<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoiCalculatorSubmission extends Model
{
    use HasFactory;

    protected $table = 'roi_calculator_submissions';

    protected $fillable = [
        'name', 'email', 'phone',
        'transport', 'fuel_types', 'daily_km',
        'home_type', 'appliances', 'peak_times',
        'has_solar', 'battery_types', 'solar_kw', 'loadshedding_hrs',
        'monthly_income', 'monthly_fuel_exp', 'monthly_elec_bill',
        'goal', 'upgrades', 'monitors_usage',
        'score',
        'estimated_elec_savings_percent',
        'estimated_monthly_saving', 'estimated_annual_saving',
        'estimated_fuel_saving', 'estimated_payback_years',
        'ip_address', 'user_agent',
    ];

    protected $casts = [
        'transport'      => 'array',
        'fuel_types'     => 'array',
        'appliances'     => 'array',
        'peak_times'     => 'array',
        'battery_types'  => 'array',
        'upgrades'       => 'array',
        'has_solar'      => 'boolean',
        'monitors_usage' => 'boolean',
    ];
}
