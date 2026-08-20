<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RoiCalculatorSubmission;
use App\Models\Marquee;
use App\Models\SiteSettings;

class RoiCalculatorController extends Controller
{
    /**
     * Display the ROI calculator page.
     *
     * @return \Illuminate\View\View
     */
    public function show()
    {
        $marquees = Marquee::where('is_active', 1)->get();
        $settings = SiteSettings::firstOrNew();
        return view('frontend.roi_calculator', compact('marquees', 'settings'));
    }

    /**
     * Handle the AJAX form submission and calculate/store ROI results.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function submit(Request $request)
    {
        $request->validate([
            'monthly_elec_bill' => 'nullable|numeric|min:0',
            'monthly_income'    => 'nullable|numeric|min:0',
            'monthly_fuel_exp'  => 'nullable|numeric|min:0',
            'daily_km'          => 'nullable|numeric|min:0',
            'loadshedding_hrs'  => 'nullable|numeric|min:0|max:24',
            'solar_kw'          => 'nullable|numeric|min:0',
            'score'             => 'nullable|integer|min:0|max:100',
            'name'              => 'required|string|max:150',
            'email'             => 'required|email|max:200',
            'phone'             => 'nullable|string|max:50',
            'home_type'         => 'nullable|string|max:50',
            'goal'              => 'nullable|string|max:50',
            'has_solar'         => 'nullable|boolean',
            'monitors_usage'    => 'nullable|boolean',
            'transport'         => 'nullable|array',
            'fuel_types'        => 'nullable|array',
            'fuel'              => 'nullable|array',
            'appliances'        => 'nullable|array',
            'peak_times'        => 'nullable|array',
            'battery_types'     => 'nullable|array',
            'battery_type'      => 'nullable|array',
            'upgrades'          => 'nullable|array',
        ]);

        $settings = SiteSettings::firstOrNew();
        $petrolPrice = (float)($settings->petrol_price ?? 275.00);

        $monthlyBill = (float)($request->monthly_elec_bill ?? 0);
        $monthlyFuel = (float)($request->monthly_fuel_exp ?? 0);
        $homeType = $request->home_type;
        $appliances = $request->appliances ?? [];
        $peakTimes = $request->peak_times ?? [];
        $transport = $request->transport ?? [];
        $batteryTypes = $request->battery_types ?? $request->battery_type ?? [];
        $hasSolar = (bool)$request->has_solar;

        // Auto-estimate Fuel Expense if blank
        if ($monthlyFuel <= 0) {
            $baseLitersPerKm = 0;
            if (in_array('car', $transport)) $baseLitersPerKm += (1 / 11);
            if (in_array('suv', $transport)) $baseLitersPerKm += (1 / 7);
            if (in_array('bike', $transport)) $baseLitersPerKm += (1 / 38);

            if ($baseLitersPerKm === 0 && in_array('public', $transport)) {
                $monthlyFuel = 4000;
            } elseif ($baseLitersPerKm === 0) {
                $monthlyFuel = 0;
            } else {
                $dailyKm = (float)($request->daily_km ?? 30);
                $monthlyFuel = round(($dailyKm * $baseLitersPerKm) * 30 * $petrolPrice);
            }
        }

        // Auto-estimate Electricity Bill if blank
        if ($monthlyBill <= 0) {
            $estimatedUnits = 0;
            if ($homeType === 'commercial') $estimatedUnits += 300;
            if ($homeType === 'house') $estimatedUnits += 200;

            if (in_array('ac', $appliances)) $estimatedUnits += 240;
            if (in_array('geyser', $appliances)) $estimatedUnits += 90;
            if (in_array('pump', $appliances)) $estimatedUnits += 45;
            if (in_array('ev_charger', $appliances)) $estimatedUnits += 300;
            if (in_array('others', $appliances)) $estimatedUnits += 60;

            $monthlyBill = $this->calcTariffCost($estimatedUnits);
        }

        // BEMS/Smart Plugs Cost & Savings
        $isLowBill = $monthlyBill < 8000;
        $baseBemsRate = 0.12;
        if (in_array('ac', $appliances)) $baseBemsRate += 0.08;
        if (in_array('pump', $appliances)) $baseBemsRate += 0.04;
        if (in_array('others', $appliances)) $baseBemsRate += 0.03;
        if (in_array('evening', $peakTimes) || in_array('night', $peakTimes)) $baseBemsRate += 0.05;

        $firstCardSavingsMo = $isLowBill ? round($monthlyBill * 0.10) : round($monthlyBill * $baseBemsRate);
        $elecSavingsPercent = $isLowBill ? 10.0 : ($baseBemsRate * 100);

        if ($homeType === 'commercial') {
            // Commercial solar Net Metering instead of EV
            $solarCapacityKw = $hasSolar ? (float)($request->solar_kw ?? 5) : 10;
            $solarSavingsMo = round($solarCapacityKw * 120 * 55); // 120 units per kW per month @ Rs 55/unit
            
            $fuelSavings = $solarSavingsMo; // map solar savings to fuel savings column for schema compatibility
            $totalSavingsMo = $firstCardSavingsMo + $solarSavingsMo;
            
            $solarSetupCost = $solarCapacityKw * 160000;
            $commercialBundleCost = $solarSetupCost + ($isLowBill ? 20000 : 100000); // discounted combo
            $paybackYears = $totalSavingsMo > 0 ? round($commercialBundleCost / ($totalSavingsMo * 12), 2) : 0.0;
        } else {
            // Residential
            $isAlreadyEV = in_array('ev_car', $transport) || $monthlyFuel <= 0;
            $evSavingsMo = 0;
            if ($monthlyFuel > 0 && !$isAlreadyEV) {
                $offsetRate = $hasSolar ? 0.90 : 0.72; // 90% savings if solar, 72% if grid
                $evSavingsMo = round($monthlyFuel * $offsetRate);
            }
            
            $fuelSavings = $evSavingsMo;
            $totalSavingsMo = $firstCardSavingsMo + $evSavingsMo;
            
            if ($isAlreadyEV) {
                $bundleCost = $isLowBill ? 75000 : 200000;
            } else {
                $bundleCost = $isLowBill ? 430000 : 490000;
            }
            $paybackYears = $totalSavingsMo > 0 ? round($bundleCost / ($totalSavingsMo * 12), 2) : 0.0;
        }

        $estimatedMonthlySaving = $firstCardSavingsMo; // keep representing electricity savings
        $estimatedAnnualSaving = $totalSavingsMo * 12;

        RoiCalculatorSubmission::create([
            'name'                            => $request->name,
            'email'                           => $request->email,
            'phone'                           => $request->phone,
            'transport'                       => $transport,
            'fuel_types'                      => $request->fuel_types ?? $request->fuel ?? [],
            'daily_km'                        => $request->daily_km,
            'home_type'                       => $request->home_type,
            'appliances'                      => $appliances,
            'peak_times'                      => $request->peak_times,
            'has_solar'                       => $request->has_solar,
            'battery_types'                   => $batteryTypes,
            'solar_kw'                        => $request->solar_kw,
            'loadshedding_hrs'                => $request->loadshedding_hrs,
            'monthly_income'                  => $request->monthly_income,
            'monthly_fuel_exp'                => $monthlyFuel,
            'monthly_elec_bill'               => $monthlyBill,
            'goal'                            => $request->goal,
            'upgrades'                        => $request->upgrades,
            'monitors_usage'                  => $request->monitors_usage,
            'score'                           => $request->score,
            'estimated_elec_savings_percent'  => $elecSavingsPercent,
            'estimated_monthly_saving'        => $estimatedMonthlySaving,
            'estimated_annual_saving'         => $estimatedAnnualSaving,
            'estimated_fuel_saving'           => $fuelSavings,
            'estimated_payback_years'         => $paybackYears,
            'ip_address'                      => $request->ip(),
            'user_agent'                      => $request->userAgent(),
        ]);

        return response()->json([
            'success'                  => true,
            'message'                  => 'Your energy profile has been saved. Our team will follow up with a detailed proposal.',
            'estimated_monthly_saving' => $estimatedMonthlySaving,
            'estimated_annual_saving'  => $estimatedAnnualSaving,
            'payback_years'            => $paybackYears,
            'elec_savings_percent'     => $elecSavingsPercent,
            'fuel_savings'             => $fuelSavings,
        ]);
    }

    /**
     * Helper to estimate electricity costs based on units (tiered tariff).
     */
    private function calcTariffCost($units) {
        if ($units <= 0) return 0;
        if ($units <= 100) {
            $cost = $units * 25;
        } elseif ($units <= 200) {
            $cost = (100 * 25) + (($units - 100) * 35);
        } else {
            $cost = (100 * 25) + (100 * 35) + (($units - 200) * 48);
        }
        return round($cost);
    }
}
