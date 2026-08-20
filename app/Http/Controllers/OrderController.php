<?php

// app/Http/Controllers/OrderController.php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\OrderConfirmation;
use Illuminate\Support\Facades\Mail;


use App\Notifications\OrderCancellationNotification;
use Illuminate\Support\Facades\DB;
use App\Mail\OrderConfirmationMail;



class OrderController extends Controller
{




     public function __construct()
    {
        $this->middleware('auth:customer');
    }

    public function index()
{
    $customer_id = Auth::guard('customer')->id();
    $orders = Order::where('user_id', $customer_id)
                ->withCount('items')
                ->orderBy('created_at', 'desc')
                ->paginate(10);

    return view('customer.dashboard.orders.index', compact('orders'));
}


    // public function store(Request $request)
    // {
        
    //    $validated =  $request->validate([
    //         'payment_method' => 'required|string',
    //         'payment_slip' => 'required_if:payment_method,bank_transfer|file|mimes:jpg,jpeg,png,pdf|max:2048',
    //         'shipping_address_id' => 'required|exists:customer_addresses,id',
    //     ]);
    

    //     $cart = json_decode($request->input('cart'), true);
    //     $address = Auth::user()->addresses()->findOrFail($request->shipping_address_id);

    //     // Calculate totals
    //     $subtotal = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
    //     $tax = 0;
    //     $shipping = $subtotal > 0 ? config('app.shipping_charge', 0) : 0;
    //     $total = $subtotal + $tax + $shipping;

    //  // Handle payment slip upload
    //     $paymentSlipPath = null;
    //     if ($request->hasFile('payment_slip')) {
    //         $file = $request->file('payment_slip');
            
    //         // Create uploads/slips directory if not exists
    //         if (!file_exists(public_path('uploads/slips'))) {
    //             mkdir(public_path('uploads/slips'), 0755, true);
    //         }

    //         // Generate secure filename
    //         $filename = 'slip_'.time().'_'.Str::random(8).'.'.$file->getClientOriginalExtension();
            
    //         // Move file to public/uploads/slips
    //         $file->move(public_path('uploads/slips'), $filename);
    //         $paymentSlipPath = 'uploads/slips/'.$filename;
    //     }

    //     // Create order
    //     $order = Order::create([
    //         'user_id' => Auth::id(),
    //         'order_number' => 'ORD-' . Str::upper(Str::random(8)),
    //         'subtotal' => $subtotal,
    //         'tax' => $tax,
    //         'shipping' => $shipping,
    //         'total' => $total,
    //         'payment_method' => $request->payment_method,
    //          'payment_slip' => $paymentSlipPath,
    //         'status' => 'pending',
    //         'shipping_address' => json_encode($address),
    //     ]);

    //     // Create order items and update stock
    //     foreach ($cart as $item) {
    //         OrderItem::create([
    //             'order_id' => $order->id,
    //             'product_id' => $item['id'],
    //             'product_name' => $item['name'],
    //             'price' => $item['price'],
    //             'quantity' => $item['quantity'],
    //             'total' => $item['price'] * $item['quantity'],
    //         ]);

    //         // Update product stock
    //         $product = Product::find($item['id']);
    //         $product->quantity -= $item['quantity'];
    //         $product->save();
    //     }

    //   $customer = Auth::guard('customer')->user();
    
 
    //         Mail::to($customer->email)->send(new OrderConfirmation($order));

    //     // Clear cart
    //     $request->session()->forget('cart');

    //     return response()->json([
    //         'success' => true,
    //         'order_id' => $order->id,
    //         'message' => 'Order placed successfully!'
    //     ]);
    // }




//  public function store(Request $request)
//     {
//         // Validate the request
//         $validated = $request->validate([
//             'payment_method' => 'required|string|in:bank-transfer', // Add other methods if needed
//             'payment_slip' => 'required_if:payment_method,bank-transfer|file|mimes:jpg,jpeg,png,pdf|max:2048',
//             'shipping_address_id' => 'required|exists:customer_addresses,id',
//             'cart' => 'required|json',
//         ]);

//         // Decode cart data
//         $cart = json_decode($request->input('cart'), true);

//          if (empty($cart)) {
//         return response()->json([
//             'success' => false,
//             'message' => 'Cannot place order with empty cart'
//         ], 422);
//     }
        
//         // Get shipping address
//         $address = Auth::user()->addresses()->findOrFail($request->shipping_address_id);

//         // Calculate order totals
//         //     // Calculate totals
//         // $subtotal = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
//         // $tax = 0;
//         // $shipping = $subtotal > 0 ? config('app.shipping_charge', 0) : 0;
//         // $total = $subtotal + $tax + $shipping;
        
//         // In the store method, update the shipping calculation
// $subtotal = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
// $tax = 0;

// // Get delivery charge from settings
// $siteSetting = \App\Models\SiteSettings::first();
// $shippingCharge = $siteSetting ? $siteSetting->delivery_charge : 0;
// $shipping = $subtotal > 0 ? $shippingCharge : 0;

// $total = $subtotal + $tax + $shipping;

//         // Handle payment slip upload
//         $paymentSlipPath = null;
//      if ($request->hasFile('payment_slip')) {
//     $file = $request->file('payment_slip');
    
//     // Generate unique filename
//     $filename = Str::random(10) . '.' . $file->getClientOriginalExtension();
    
//     // Create directory if it doesn't exist
//     $destinationPath = public_path('uploads/slip_images');
//     if (!file_exists($destinationPath)) {
//         mkdir($destinationPath, 0755, true);
//     }
    
//     // Move file to public/slip_images
//     $file->move($destinationPath, $filename);
    
//     // Save path for database
//     $paymentSlipPath =  $filename;
// }

//         // Create the order
//         $order = Order::create([
//             'user_id' => Auth::id(),
//             'order_number' => 'ORD-' . Str::upper(Str::random(8)),
//             'subtotal' => $subtotal,
//             'tax' => $tax,
//             'shipping' => $shipping,
//             'total' => $total,
//             'payment_method' => $request->payment_method,
//             'payment_slip' => $paymentSlipPath,
//             'status' => 'pending',
//             'shipping_address' => json_encode($address),
//         ]);

//         // Create order items and update product stock
//         foreach ($cart as $item) {
//             OrderItem::create([
//                 'order_id' => $order->id,
//                 'product_id' => $item['id'],
//                 'product_name' => $item['name'],
//                 'price' => $item['price'],
//                 'quantity' => $item['quantity'],
//                 'total' => $item['price'] * $item['quantity'],
//             ]);

//             // Update product stock
//             $product = Product::find($item['id']);
//             $product->quantity -= $item['quantity'];
//             $product->save();
//         }


// $customer = Auth::guard('customer')->user();
// if ($customer) {
//     Mail::to($customer->email)
//         ->queue(new OrderConfirmation($order, /* isAdmin */ null, /* isCustomer */ true));
// }

// // Send to the super‐admin, mark isAdmin = true
// $superAdmin = User::role('Super Admin')->first();
// if ($superAdmin) {
//     Mail::to($superAdmin->email)
//         ->queue(new OrderConfirmation($order, /* isAdmin */ true, /* isCustomer */ null));
// }



//  DB::table('notifications')->insert([
//         'id'              => (string) Str::uuid(),
//         'type'            => 'new_order',
//         'notifiable_type' => User::class,
//         'notifiable_id'   => '1',
//         'data'            => json_encode([
//             'order_number' => $order->order_number,
//             'user_name'    => $customer->name,
//             'message'      => "{$customer->name} placed order #{$order->order_number}",
//             'url'          => url("/cfadmin/orders/{$order->order_number}"),
//             'type'         => 'new_order',
//         ]),
//         'created_at'      => now(),
//         'updated_at'      => now(),
//     ]);



//         return response()->json([
//             'success' => true,
//             'order_id' => $order->id,
//             'message' => 'Order placed successfully!'
//         ]);
//     }

    
   
   
   
   
   
   public function store(Request $request)
{
    // Validate the request
    $validated = $request->validate([
        'payment_method' => 'required|string|in:bank-transfer',
        'payment_slip' => 'required_if:payment_method,bank-transfer|file|mimes:jpg,jpeg,png,pdf|max:2048',
        'shipping_address_id' => 'required|exists:customer_addresses,id',
        'cart' => 'required|json',
    ]);

    // Decode cart data
    $cart = json_decode($request->input('cart'), true);

    if (empty($cart)) {
        return response()->json([
            'success' => false,
            'message' => 'Cannot place order with empty cart'
        ], 422);
    }
    
    // Get shipping address
    $address = Auth::user()->addresses()->findOrFail($request->shipping_address_id);

    // Calculate totals
    $subtotal = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
    $tax = 0;

    // Get delivery charge from settings or use default
    $siteSetting = \App\Models\SiteSettings::first();
    $shippingCharge = $siteSetting && $siteSetting->delivery_charge ? $siteSetting->delivery_charge : 400; // Default to 400 if not set
    $shipping = $subtotal > 0 ? $shippingCharge : 0;

    $total = $subtotal + $tax + $shipping;

    // Handle payment slip upload
    $paymentSlipPath = null;
    if ($request->hasFile('payment_slip')) {
        $file = $request->file('payment_slip');
        
        // Generate unique filename
        $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        
        // Create directory if it doesn't exist
        $destinationPath = public_path('uploads/slip_images');
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }
        
        // Move file to public/uploads/slip_images
        $file->move($destinationPath, $filename);
        
        // Save path for database (store just filename or relative path)
        $paymentSlipPath = $filename;
    }

    // Create the order
    $order = Order::create([
        'user_id' => Auth::id(),
        'order_number' => 'ORD-' . Str::upper(Str::random(8)),
        'subtotal' => $subtotal,
        'tax' => $tax,
        'shipping' => $shipping,
        'total' => $total,
        'payment_method' => $request->payment_method,
        'payment_slip' => $paymentSlipPath,
        'status' => 'pending',
        'shipping_address' => json_encode($address),
    ]);

    // Create order items and update product stock
    foreach ($cart as $item) {
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $item['id'],
            'product_name' => $item['name'],
            'price' => $item['price'],
            'quantity' => $item['quantity'],
            'total' => $item['price'] * $item['quantity'],
        ]);

        // Update product stock
        $product = Product::find($item['id']);
        if ($product) {
            $product->quantity -= $item['quantity'];
            $product->save();
        }
    }

    // Send email notifications
    // $customer = Auth::guard('customer')->user();
    // if ($customer) {
    //     Mail::to($customer->email)
    //         ->queue(new OrderConfirmation($order, /* isAdmin */ null, /* isCustomer */ true));
    // }

   
    // $superAdmin = User::role('Super Admin')->first();
    // if ($superAdmin) {
    //     Mail::to($superAdmin->email)
    //         ->queue(new OrderConfirmation($order, /* isAdmin */ true, /* isCustomer */ null));
    // }
    
//     $superAdminEmails = User::role('Super Admin')->pluck('email')->toArray();

// if (!empty($superAdminEmails)) {
//     Mail::to($superAdminEmails)
//         ->queue(new OrderConfirmation($order, true, null));
// }



// $emails = User::role(['Super Admin', 'Admin'])->pluck('email')->toArray();

// if (!empty($emails)) {
//     Mail::to($emails)
//         ->queue(new OrderConfirmation($order, true, null));
// }


$customer = Auth::guard('customer')->user();

if ($customer) {
    Mail::to($customer->email)
        ->queue(new OrderConfirmation($order, false, true));
}

$admins = User::role(['Super Admin', 'Admin'])->get();

foreach ($admins as $admin) {
    Mail::to($admin->email)
        ->queue(new OrderConfirmation($order, true, false));
}




    // Create notification for admin
    DB::table('notifications')->insert([
        'id'              => (string) Str::uuid(),
        'type'            => 'new_order',
        'notifiable_type' => User::class,
        'notifiable_id'   => '1',
        'data'            => json_encode([
            'order_number' => $order->order_number,
            'user_name'    => $customer->name,
            'message'      => "{$customer->name} placed order #{$order->order_number}",
            'url'          => url("/cfadmin/orders/{$order->order_number}"),
            'type'         => 'new_order',
        ]),
        'created_at'      => now(),
        'updated_at'      => now(),
    ]);

    // Return success response
    return response()->json([
        'success' => true,
        'order_id' => $order->id,
        'message' => 'Order placed successfully!'
    ]);
}
   
   
   


  public function cancel($order_number)
    {
        $customer = Auth::guard('customer')->user();

        $order = $customer->orders()
            ->where('order_number', $order_number)
            ->whereIn('status',['pending','processing'])
            ->firstOrFail();

        // mark cancelled
        $order->update(['status' => 'cancelled']);

        // manually insert a notification row for each admin
       
            DB::table('notifications')->insert([
                'id'               => (string) Str::uuid(),
                'type'             => 'order_cancellation',
                'notifiable_type'  => User::class,
                'notifiable_id'    => '1',
                'data'             => json_encode([
                    'order_number' => $order->order_number,
                    'user_name'    => $customer->name,
                    'message'      => "{$customer->name} cancelled order #{$order->order_number}",
                    'url'          => url("/cfadmin/orders/{$order->order_number}"),
                    'type'         => 'order_cancellation',
                ]),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);
       

        return back()->withToast([
            'type'    => 'success',
            'message' => 'Order cancelled successfully!',
            'timer'   => 9000,
            'bar'     => true,
        ]);
    }

    /**
     * Download invoice
     */
 public function invoice($order_number)
    {
        // $order = Auth::guard('customer')->user()->orders()
        //             ->where('order_number', $order_number)
        //             ->firstOrFail();
        $order = \App\Models\Order::with([
        'customer',
        'customer.addresses', // Load the addresses relationship
        'items'
    ])
    ->where('order_number', $order_number)
    ->where('user_id', Auth::guard('customer')->id()) // Ensure the order belongs to the logged-in customer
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
       public function show($order_number)
    {
    
        
        $order = Order::with(['items', 'customer'])
                    ->where('order_number', $order_number)
                    ->firstOrFail();
                    $shippingAddress = json_decode($order->shipping_address, true);
            
        
        return view('customer.dashboard.orders.show', compact('order', 'shippingAddress'));
    }
}