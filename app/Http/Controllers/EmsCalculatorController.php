<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmsCalculatorSubmission;

class EmsCalculatorController extends Controller
{
    /**
     * Store a new EMS calculator submission.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function submit(Request $request)
    {
        $request->validate([
            'is_commercial'    => 'required|boolean',
            'construction_type'=> 'nullable|string|max:100',
            'city'             => 'nullable|string|max:150',
            'property_size'    => 'nullable|string|max:100',
            'package'          => 'nullable|string|max:100',
            'room_counts'      => 'nullable|array',
            'geyser_count'     => 'nullable|integer|min:0',
            'has_water_pump'   => 'nullable|boolean',
            'has_installation' => 'nullable|boolean',
            'estimated_cost'   => 'required|numeric|min:0',
            'name'             => 'required|string|max:150',
            'email'            => 'required|email|max:150',
            'phone'            => 'nullable|string|max:50',
        ]);

        $submission = EmsCalculatorSubmission::create([
            'is_commercial'    => $request->is_commercial,
            'construction_type'=> $request->construction_type,
            'city'             => $request->city,
            'property_size'    => $request->property_size,
            'package'          => $request->package,
            'room_counts'      => $request->room_counts,
            'geyser_count'     => $request->geyser_count ?? 0,
            'has_water_pump'   => (bool)($request->has_water_pump ?? false),
            'has_installation' => (bool)($request->has_installation ?? false),
            'estimated_cost'   => $request->estimated_cost,
            'name'             => $request->name,
            'email'            => $request->email,
            'phone'            => $request->phone,
            'ip_address'       => $request->ip(),
            'user_agent'       => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Your estimate has been logged successfully.',
            'id'      => $submission->id
        ]);
    }
}
