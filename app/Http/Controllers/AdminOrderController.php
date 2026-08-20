<?php

namespace App\Http\Controllers;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CustomerAddress;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

use Barryvdh\DomPDF\Facade\Pdf;
class AdminOrderController extends Controller
{
   public function __construct()
    {
        $this->middleware('permission:create order')->only('create');
        $this->middleware('permission:view order')->only('index');
        $this->middleware('permission:show order')->only('show');
        $this->middleware('permission:edit order')->only('edit');
        $this->middleware('permission:update order')->only('update');
        $this->middleware('permission:view order invoice')->only('invoice');
        $this->middleware('permission:update order status')->only('updateStatus');
  
    }




public function index(Request $request)
{
    $startDate = $request->input('start_date')
        ? Carbon::parse($request->input('start_date'))->startOfDay()
        : Carbon::now()->subDays(30);

    $endDate = $request->input('end_date')
        ? Carbon::parse($request->input('end_date'))->endOfDay()
        : Carbon::now();

    $status = $request->input('status');

    $query = Order::with(['items', 'items.product', 'customer'])
        ->whereBetween('created_at', [$startDate, $endDate]);

    if ($status) {
        $query->where('status', $status);
    }

    $orders = $query->orderBy('created_at', 'desc')
                   ->paginate(10)
                   ->appends($request->query());

    return view('admin.orders.index', compact('orders'));
}

// public function export(Request $request)
// {
//     $startDate = $request->input('start_date')
//         ? Carbon::parse($request->input('start_date'))->startOfDay()
//         : Carbon::now()->subDays(30);

//     $endDate = $request->input('end_date')
//         ? Carbon::parse($request->input('end_date'))->endOfDay()
//         : Carbon::now();

//     $status = $request->input('status');

//     $query = Order::with(['items', 'customer'])
//         ->whereBetween('created_at', [$startDate, $endDate]);

//     if ($status) {
//         $query->where('status', $status);
//     }

//     $orders = $query->orderBy('created_at', 'desc')->get();

//     // return response()->json($orders);
//     return response()->json($orders->toArray());
// }


// public function export(Request $request)
// {
//     try {
//         $startDate = $request->input('start_date')
//             ? Carbon::parse($request->input('start_date'))->startOfDay()
//             : Carbon::now()->subDays(30);

//         $endDate = $request->input('end_date')
//             ? Carbon::parse($request->input('end_date'))->endOfDay()
//             : Carbon::now();

//         $status = $request->input('status');

//         $query = Order::with([
//             'items:id,order_id,product_id,product_name,price,quantity,total',
//             'customer:id,name,email',
//             'address:id,customer_id,full_name,phone,address_line1,address_line2,city,state,zip,country'
//         ])->whereBetween('created_at', [$startDate, $endDate]);

//         if ($status) {
//             $query->where('status', $status);
//         }

//         $orders = $query->orderBy('created_at', 'desc')->get();

//         // Transform the data for better frontend consumption
//         $transformedOrders = $orders->map(function ($order) {
//             return [
//                 'id' => $order->id,
//                 'order_number' => $order->order_number,
//                 'status' => $order->status,
//                 'total' => $order->total,
//                 'created_at' => $order->created_at,
//                 'customer' => $order->customer ? [
//                     'id' => $order->customer->id,
//                     'name' => $order->customer->name,
//                     'email' => $order->customer->email
//                 ] : null,
//                 'address' => $order->address ? [
//                     'full_name' => $order->address->full_name,
//                     'phone' => $order->address->phone,
//                     'address_line1' => $order->address->address_line1,
//                     'address_line2' => $order->address->address_line2,
//                     'city' => $order->address->city,
//                     'state' => $order->address->state,
//                     'zip' => $order->address->zip,
//                     'country' => $order->address->country
//                 ] : null,
//                 'items' => $order->items->map(function ($item) {
//                     return [
//                         'product_id' => $item->product_id,
//                         'product_name' => $item->product_name,
//                         'price' => $item->price,
//                         'quantity' => $item->quantity,
//                         'total' => $item->total
//                     ];
//                 })
//             ];
//         });

//         return response()->json($transformedOrders);

//     } catch (\Exception $e) {
//         // Log::error('Order export failed: ' . $e->getMessage());
//         return response()->json([
//             'error' => 'Failed to export orders',
//             'message' => $e->getMessage()
//         ], 500);
//     }
// }


// public function export(Request $request)
// {
//     try {
//         $startDate = $request->input('start_date')
//             ? Carbon::parse($request->input('start_date'))->startOfDay()
//             : Carbon::now()->subDays(30);

//         $endDate = $request->input('end_date')
//             ? Carbon::parse($request->input('end_date'))->endOfDay()
//             : Carbon::now();

//         $status = $request->input('status');

//         $query = Order::with([
//             'items:id,order_id,product_id,product_name,price,quantity,total',
//             'customer:id,name,email',
//             'shippingAddress:id,customer_id,full_name,phone,address_line1,address_line2,city,state,zip,country'
//         ])->whereBetween('created_at', [$startDate, $endDate]);

//         if ($status) {
//             $query->where('status', $status);
//         }

//         $orders = $query->orderBy('created_at', 'desc')->get();

//         // Transform the data
//         $transformedOrders = $orders->map(function ($order) {
//             return [
//                 'id' => $order->id,
//                 'order_number' => $order->order_number,
//                 'status' => $order->status,
//                 'total' => $order->total,
//                 'tax' => $order->tax,
//                 'shipping' => $order->shipping,
//                 'payment_method' => $order->payment_method,
//                 'payment_slip' => $order->payment_slip,
//                 'created_at' => $order->created_at,
//                 'customer' => $order->customer ? [
//                     'name' => $order->customer->name,
//                     'email' => $order->customer->email
//                 ] : null,
//                 'shipping_address' => $order->shippingAddress ? [
//                     'full_name' => $order->shippingAddress->full_name,
//                     'phone' => $order->shippingAddress->phone,
//                     'address_line1' => $order->shippingAddress->address_line1,
//                     'address_line2' => $order->shippingAddress->address_line2,
//                     'city' => $order->shippingAddress->city,
//                     'state' => $order->shippingAddress->state,
//                     'zip' => $order->shippingAddress->zip,
//                     'country' => $order->shippingAddress->country
//                 ] : null,
//                 'items' => $order->items->map(function ($item) {
//                     return [
//                         'product_id' => $item->product_id,
//                         'product_name' => $item->product_name,
//                         'price' => $item->price,
//                         'quantity' => $item->quantity,
//                         'total' => $item->total
//                     ];
//                 })
//             ];
//         });

//         return response()->json($transformedOrders);

//     } catch (\Exception $e) {
//         // Log::error('Order export failed: ' . $e->getMessage());
//         return response()->json([
//             'error' => 'Failed to export orders',
//             'message' => $e->getMessage()
//         ], 500);
//     }
// }

public function export(Request $request)
{
    try {
        $startDate = $request->input('start_date')
            ? Carbon::parse($request->input('start_date'))->startOfDay()
            : Carbon::now()->subDays(30);

        $endDate = $request->input('end_date')
            ? Carbon::parse($request->input('end_date'))->endOfDay()
            : Carbon::now();

        $status = $request->input('status');

        $query = Order::with([
            'items:id,order_id,product_id,product_name,price,quantity,total',
            'customer:id,name,email'
        ])->whereBetween('created_at', [$startDate, $endDate]);

        if ($status) {
            $query->where('status', $status);
        }

        $orders = $query->orderBy('created_at', 'desc')->get();

        // Transform the data including shipping_address
        $transformedOrders = $orders->map(function ($order) {
            // Decode the JSON shipping address
            $shippingAddress = is_string($order->shipping_address) 
                ? json_decode($order->shipping_address, true) 
                : $order->shipping_address;
            
            return [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'status' => $order->status,
                'total' => $order->total,
                'tax' => $order->tax,
                'shipping' => $order->shipping,
                'payment_method' => $order->payment_method,
                'payment_slip' => $order->payment_slip,
                'created_at' => $order->created_at,
                'customer' => $order->customer ? [
                    'name' => $order->customer->name,
                    'email' => $order->customer->email
                ] : null,
                'shipping_address' => $shippingAddress ?: [],
                'items' => $order->items->map(function ($item) {
                    return [
                        'product_id' => $item->product_id,
                        'product_name' => $item->product_name,
                        'price' => $item->price,
                        'quantity' => $item->quantity,
                        'total' => $item->total
                    ];
                })
            ];
        });

        return response()->json($transformedOrders);

    } catch (\Exception $e) {
        Log::error('Order export failed: ' . $e->getMessage());
        return response()->json([
            'error' => 'Failed to export orders',
            'message' => $e->getMessage()
        ], 500);
    }
}



    public function show($id)
    {
        // Fetch order details
        $order = Order::with(['user', 'items.product'])->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }
   

    public function invoice($order_number)
{
    $order = \App\Models\Order::with([
                'customer', 
                'customer.addresses', // Load the addresses relationship
                'items'
            ])
            ->where('order_number', $order_number)
            ->firstOrFail();

    // Get primary shipping address (assuming you have an 'is_primary' or 'type' field)
    $shippingAddress = $order->customer->addresses->firstWhere('type', 'shipping') 
                    ?? $order->customer->addresses->first();

    // Get website settings
    $siteSettings = \App\Models\SiteSettings::first();
    
    // Convert total to words
    $numberToWords = new \NumberToWords\NumberToWords();
    $amountInWords = ucwords($numberToWords
        ->getNumberTransformer('en')
        ->toWords((int) $order->total)) ;

    $pdf = $this->generateInvoice($order, $amountInWords, $siteSettings, $shippingAddress);
    return $pdf->download("invoice-{$order->order_number}.pdf");
}

private function generateInvoice($order, $amountInWords, $siteSettings, $shippingAddress)
{
    return \PDF::loadView('admin.orders.invoice', [
        'order' => $order,
        'amountInWords' => $amountInWords,
        'web_name' => $siteSettings,
        'shippingAddress' => $shippingAddress
    ]);
}

        public function adminshow($order_number)
    {
    
        
        $order = Order::with(['items', 'customer'])
                    ->where('order_number', $order_number)
                    ->firstOrFail();
        
        $shippingAddress = json_decode($order->shipping_address, true);
        
        return view('admin.orders.show', compact('order', 'shippingAddress'));
    }


public function updateStatus(Request $request)
{
    try {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'status' => 'required|in:pending,processing,shipped,completed,cancelled'
        ]);

        $order = Order::findOrFail($validated['order_id']);
        $order->status = $validated['status'];
        $order->save();

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully'
        ]);

    } catch (\Exception $e) {
        \Log::error('Order status update failed: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Error updating status: ' . $e->getMessage()
        ], 500);
    }
}
}
