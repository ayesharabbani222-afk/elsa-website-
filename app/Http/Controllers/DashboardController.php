<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use App\Models\EmsCalculatorSubmission;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Date filtering
        $startDate = $request->input('start_date') 
            ? Carbon::parse($request->input('start_date'))->startOfDay() 
            : Carbon::now()->subDays(30);
            
        $endDate = $request->input('end_date') 
            ? Carbon::parse($request->input('end_date'))->endOfDay() 
            : Carbon::now();

        // Base query for orders
        $orderQuery = Order::query()
            ->whereBetween('created_at', [$startDate, $endDate]);

        // Total revenue calculation (excluding cancelled orders)
        $totalRevenue = (clone $orderQuery)
            ->where('status', '!=', 'cancelled')
            ->sum('total');
        
        // New orders count (last 7 days)
        $newOrdersCount = Order::where('created_at', '>=', Carbon::now()->subDays(7))
            ->count();
        
        // Monthly revenue (current month)
        $monthlyRevenue = Order::where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->sum('total');
            
        // Products sold (only from completed orders)
        $productsSold = OrderItem::whereHas('order', function($query) {
                $query->where('status', 'completed');
            })->sum('quantity');
        
        // Recent orders (filtered by date range if specified)
        $recentOrders = (clone $orderQuery)
            ->with('items')
            ->latest()
            ->take(10)
            ->get();
        
        // Daily sales for chart (based on filtered date range)
        $dailySales = [];
        $dateRange = Carbon::parse($startDate)->daysUntil($endDate);
        
        foreach ($dateRange as $date) {
            $formattedDate = $date->format('Y-m-d');
            $dailySales[$formattedDate] = Order::whereDate('created_at', $formattedDate)
                ->where('status', '!=', 'cancelled')
                ->sum('total');
        }
        
        // Payment method breakdown
        $paymentMethods = (clone $orderQuery)
            ->select('payment_method')
            ->selectRaw('SUM(total) as total')
            ->where('status', '!=', 'cancelled')
            ->groupBy('payment_method')
            ->get();
            
        $paymentMethodData = [];
        foreach ($paymentMethods as $method) {
            $paymentMethodData[ucfirst(str_replace('-', ' ', $method->payment_method))] = $method->total;
        }
        
        // Order status counts
        $statusCounts = (clone $orderQuery)
            ->select('status')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');
            
        $pendingOrders = $statusCounts['pending'] ?? 0;
        $processingOrders = $statusCounts['processing'] ?? 0;
        $shippedOrders = $statusCounts['shipped'] ?? 0;
        $completedOrders = $statusCounts['completed'] ?? 0;
        $cancelledOrders = $statusCounts['cancelled'] ?? 0;
        
        $orderStatusData = [
            'Processing' => $processingOrders,
            'Pending' => $pendingOrders,
            'Shipped' => $shippedOrders,
            'Completed' => $completedOrders,
            'Cancelled' => $cancelledOrders,
        ];
        
        // Payment method totals
        $onlinePayments = (clone $orderQuery)
            ->where('payment_method', 'online')
            ->where('status', '!=', 'cancelled')
            ->sum('total');
            
        $bankTransfers = (clone $orderQuery)
            ->where('payment_method', 'bank-transfer')
            ->where('status', '!=', 'cancelled')
            ->sum('total');
            
        $codPayments = (clone $orderQuery)
            ->where('payment_method', 'cod')
            ->where('status', '!=', 'cancelled')
            ->sum('total');
        


            
            
        return view('dashboard', compact(
            'totalRevenue',
            'newOrdersCount',
            'monthlyRevenue',
            'productsSold',
            'recentOrders',
            'dailySales',
            'paymentMethodData',
            'orderStatusData',
            'processingOrders',
            'pendingOrders',
            'shippedOrders',
            'completedOrders',
            'cancelledOrders',
            'onlinePayments',
            'bankTransfers',
            'codPayments',
            'startDate',
            'endDate'
        ));
    }

    public function roiSubmissions()
    {
        $submissions = \App\Models\RoiCalculatorSubmission::orderBy('created_at', 'desc')->paginate(20);
        
        $totalSubmissions = \App\Models\RoiCalculatorSubmission::count();
        $averageScore = \App\Models\RoiCalculatorSubmission::avg('score') ?? 0;
        $averageMonthlySaving = \App\Models\RoiCalculatorSubmission::avg('estimated_monthly_saving') ?? 0;
        $submissionsThisMonth = \App\Models\RoiCalculatorSubmission::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
            
        return view('dashboard.roi_submissions', compact(
            'submissions',
            'totalSubmissions',
            'averageScore',
            'averageMonthlySaving',
            'submissionsThisMonth'
        ));
    }

    public function exportRoiSubmissions()
    {
        $submissions = \App\Models\RoiCalculatorSubmission::orderBy('created_at', 'desc')->get();
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="roi_submissions_' . now()->format('Y-m-d') . '.csv"',
        ];

        $callback = function() use ($submissions) {
            $file = fopen('php://output', 'w');
            // Header row
            fputcsv($file, [
                'ID', 'Name', 'Email', 'Phone',
                'Transport', 'Fuel Types', 'Daily KM',
                'Home Type', 'Appliances', 'Peak Times',
                'Has Solar', 'Battery Types', 'Solar kW', 'Loadshedding Hrs',
                'Monthly Income (PKR)', 'Monthly Fuel Exp (PKR)', 'Monthly Elec Bill (PKR)',
                'Goal', 'Upgrades', 'Monitors Usage',
                'Score', 'Savings %', 'Monthly Saving (PKR)', 'Annual Saving (PKR)',
                'Fuel Saving (PKR)', 'Payback Years',
                'IP Address', 'Submitted At'
            ]);
            foreach ($submissions as $s) {
                fputcsv($file, [
                    $s->id, $s->name, $s->email, $s->phone,
                    implode(', ', $s->transport ?? []),
                    implode(', ', $s->fuel_types ?? []),
                    $s->daily_km,
                    $s->home_type,
                    implode(', ', $s->appliances ?? []),
                    implode(', ', $s->peak_times ?? []),
                    $s->has_solar ? 'Yes' : 'No',
                    implode(', ', $s->battery_types ?? []),
                    $s->solar_kw,
                    $s->loadshedding_hrs,
                    $s->monthly_income,
                    $s->monthly_fuel_exp,
                    $s->monthly_elec_bill,
                    $s->goal,
                    implode(', ', $s->upgrades ?? []),
                    $s->monitors_usage ? 'Yes' : 'No',
                    $s->score,
                    $s->estimated_elec_savings_percent,
                    $s->estimated_monthly_saving,
                    $s->estimated_annual_saving,
                    $s->estimated_fuel_saving,
                    $s->estimated_payback_years,
                    $s->ip_address,
                    $s->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function emsSubmissions()
    {
        $submissions = EmsCalculatorSubmission::orderBy('created_at', 'desc')->paginate(20);
        
        $totalSubmissions = EmsCalculatorSubmission::count();
        $averageCost = EmsCalculatorSubmission::avg('estimated_cost') ?? 0;
        $commercialCount = EmsCalculatorSubmission::where('is_commercial', true)->count();
        $submissionsThisMonth = EmsCalculatorSubmission::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
            
        return view('dashboard.ems_submissions', compact(
            'submissions',
            'totalSubmissions',
            'averageCost',
            'commercialCount',
            'submissionsThisMonth'
        ));
    }

    public function exportEmsSubmissions()
    {
        $submissions = EmsCalculatorSubmission::orderBy('created_at', 'desc')->get();
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="ems_submissions_' . now()->format('Y-m-d') . '.csv"',
        ];

        $callback = function() use ($submissions) {
            $file = fopen('php://output', 'w');
            // Header row
            fputcsv($file, [
                'ID', 'Name', 'Email', 'Phone', 'Type', 'Construction Type', 'City',
                'Property Size', 'Package', 'Room Counts',
                'Geyser Count', 'Has Water Pump', 'Has Installation',
                'Estimated Cost (PKR)', 'IP Address', 'Submitted At'
            ]);
            foreach ($submissions as $s) {
                fputcsv($file, [
                    $s->id,
                    $s->name ?? 'N/A',
                    $s->email ?? 'N/A',
                    $s->phone ?? 'N/A',
                    $s->is_commercial ? 'Commercial' : 'Residential',
                    $s->construction_type,
                    $s->city,
                    $s->property_size,
                    $s->package ?? 'N/A',
                    is_array($s->room_counts) ? json_encode($s->room_counts) : ($s->room_counts ?? 'N/A'),
                    $s->geyser_count,
                    $s->has_water_pump ? 'Yes' : 'No',
                    $s->has_installation ? 'Yes' : 'No',
                    $s->estimated_cost,
                    $s->ip_address,
                    $s->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}