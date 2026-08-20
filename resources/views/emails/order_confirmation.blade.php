<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
            color: #333;
            -webkit-text-size-adjust: 100%;
        }

        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border-radius: 10px;
            overflow: hidden;
        }

        .header-banner {
            background: linear-gradient(135deg, #6e8efb, #a777e3);
            color: white;
            padding: 25px 10px;
            text-align: center;
        }

        .order-status {
            background: #fff;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin: -20px 10px 0;
            position: relative;
            z-index: 2;
        }

        .badge-success {
            background: #4CAF50;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .product-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #eee;
        }

        .tracker-steps {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin: 25px 0;
            padding: 0 10px;
        }

        .tracker-steps:before {
            content: '';
            position: absolute;
            top: 15px;
            left: 10%;
            right: 10%;
            height: 4px;
            background: #e0e0e0;
            z-index: 1;
        }

        .step {
            text-align: center;
            position: relative;
            z-index: 2;
            flex: 1;
            min-width: 0;
            padding: 0 5px;
        }

        .step-icon {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #e0e0e0;
            color: #999;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 8px;
            font-weight: 600;
            font-size: 13px;
        }

        .step.active .step-icon {
            background: #6e8efb;
            color: white;
        }

        .step.completed .step-icon {
            background: #4CAF50;
            color: white;
        }

        .step-label {
            font-size: 11px;
            color: #999;
            font-weight: 500;
            word-break: break-word;
        }

        .step.active .step-label,
        .step.completed .step-label {
            color: #333;
            font-weight: 600;
        }

        .divider {
            border-top: 1px dashed #e0e0e0;
            margin: 15px 0;
        }

        .social-icon {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #f0f0f0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0 3px;
            color: #555;
            text-decoration: none;
            font-size: 14px;
        }

        .social-icon:hover {
            background: #6e8efb;
            color: white;
        }

        .btn-primary {
            background: #6e8efb;
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
            display: inline-block;
            text-decoration: none;
            color: white !important;
        }

        .btn-outline {
            background: transparent;
            border: 1px solid #6e8efb;
            color: #6e8efb;
            padding: 10px 16px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
            display: inline-block;
            text-decoration: none;
        }

        /* Responsive adjustments */
        @media (max-width: 176px) {
            .header-banner {
                padding: 20px 10px;
            }

            .header-banner h1 {
                font-size: 22px !important;
            }

            .order-status {
                margin: -15px 10px 0;
                padding: 12px;
            }

            .order-status p {
                font-size: 15px !important;
            }

            .product-img {
                width: 50px;
                height: 50px;
            }

            .tracker-steps {
                flex-wrap: wrap;
                justify-content: center;
                margin: 20px 0;
            }

            .tracker-steps:before {
                display: none;
            }

            .step {
                flex: 0 0 50%;
                margin-bottom: 15px;
                padding: 0 10px;
            }

            .step-icon {
                margin-bottom: 5px;
            }

            table {
                display: block;
                overflow-x: auto;
            }
        }

        @media (max-width: 125px) {
            .header-banner h1 {
                font-size: 20px !important;
            }

            .header-banner p {
                font-size: 14px !important;
            }

            .order-status {
                flex-direction: column;
                text-align: center;
            }

            .badge-success {
                margin-top: 8px;
                display: inline-block;
            }

            .step {
                flex: 0 0 100%;
            }

            .product-details {
                margin-left: 10px !important;
            }

            .product-details p {
                font-size: 14px !important;
            }
        }
    </style>
</head>

<body>
    <div class="email-container">
             @php
  $siteSettings = DB::table('site_settings')->first();
$logoPath = $siteSettings->logo_path ?? null;
@endphp
        <div class="header-banner">
            
       

                @if ($logoPath && file_exists(public_path($logoPath)))
                    @php
                        $logoUrl = asset($logoPath);
                        $altText = $siteSettings->website_name ?? config('app.name');
                    @endphp

                   
                        <!--<img src="{{ $logoUrl }}" alt="{{ $altText }} Logo" style="height: 35px; margin-bottom: 10px;">-->
                        
                        @if ($logoPath && file_exists(public_path($logoPath)))
    <!--<img src="{{ $message->embed(public_path($logoPath)) }}"-->
    <!--     alt="{{ $altText }} Logo"-->
    <!--     style="height: 35px; margin-bottom: 10px;">-->
@endif
                @else
                    <div class="me-2 bg-light d-inline-block" style="height:60px; width:90px; margin-left:30px;">
                    </div>
                @endif
            <!--<h1 style="margin: 0; font-size: 24px; font-weight: 700;">Your Order is Confirmed!</h1>-->
            <!--<p style="margin: 5px 0 0; opacity: 0.9; font-size: 15px;">Thank you for shopping with us</p>-->
            
            @if ($isCustomer)
    <h1 style="margin: 0; font-size: 24px; font-weight: 700;">Your Order is Confirmed!</h1>
    <p style="margin: 5px 0 0; opacity: 0.9; font-size: 15px;">Thank you for shopping with us</p>
@elseif ($isAdmin)
    <h1 style="margin: 0; font-size: 24px; font-weight: 700;">New Order Received</h1>
    <p style="margin: 5px 0 0; opacity: 0.9; font-size: 15px;">A customer has placed a new order</p>
@endif
        </div>

        <div style="overflow-x: auto; padding: 5px;">
            <table
                style="width: 100%; max-width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; margin: 0; min-width: 280px;">
                <tr>
                    <td style="padding: 12px 15px; vertical-align: middle;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <td style="padding: 0; vertical-align: top;">
                                    <p style="margin: 0 0 4px 0; font-size: 14px; color: #777;">Order #</p>
                                    <p style="margin: 0; font-size: 18px; font-weight: 600;">{{ $order->order_number }}
                                    </p>
                                </td>
                                <td style="padding: 0; text-align: right; vertical-align: middle; white-space: nowrap;">
                                    <span
                                        style="display: inline-block; background: #4CAF50; color: white; padding: 6px 12px; border-radius: 16px; font-size: 14px; font-weight: 500;">Confirmed</span>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 0 15px 12px 15px; border-top: 1px solid #f0f0f0;">
                        <p style="margin: 12px 0 4px 0; font-size: 14px; color: #777;">Order Placed On</p>
                        {{-- <p style="margin: 0; font-size: 16px; font-weight: 500;">October 12, 2023 at 2:45 PM</p> --}}
                        <p style="margin: 0; font-size: 16px; font-weight: 500;">
                            {{ $order->created_at->format('F j, Y') }}</p>
                    </td>
                </tr>
            </table>
        </div>



        <!-- Order Summary -->
        <div style="padding: 0 15px;">
            <h2 style="font-size: 17px; font-weight: 600; margin-bottom: 12px; color: #444; padding: 0 5px;">Order
                Summary</h2>
            <table style="width: 100%; border-collapse: collapse;">
                @foreach ($items as $item)
                    @php
                        $product = DB::table('products')->where('id', $item->product_id)->first();
                        $imagePath = $product->image ?? null;
                    @endphp
                    <tr>
                        <td style="padding: 10px 0; border-bottom: 1px solid #f0f0f0;">
                            <div style="display: flex; align-items: center;">
        <!--                        @if($product->image)-->
                                <!--<img src="{{ asset('uploads/products/'. $product->image) }}"-->
                                <!--    class="product-img" alt="{{ $item->product->image }}">-->
        <!--                            <img src="{{ config('app.url') . '/uploads/products/' . $product->image }}"-->
        <!-- class="product-img">-->
            
        <!--@else-->
        <!--    <div style="color: #a0a0a0;">No Image Available</div>-->
        <!--@endif-->
        
        
<!--        @if($product && $product->image && file_exists(public_path('uploads/products/' . $product->image)))-->
<!--    <img src="{{ $message->embed(public_path('uploads/products/' . $product->image)) }}"-->
<!--         class="product-img">-->
<!--@else-->
<!--    <div style="color: #a0a0a0;">No Image Available</div>-->
<!--@endif-->

                                <div style="margin-left: 12px;" class="product-details">
                                    <p style="margin: 0; font-weight: 600; font-size: 15px;">{{ $item->product_name }}
                                    </p>
                                    <p style="margin: 4px 0 0; font-size: 13px; color: #777;">{{$product->sku}}</p>
                                </div>
                            </div>
                        </td>
                        <td
                            style="text-align: right; padding: 10px 0; border-bottom: 1px solid #f0f0f0; vertical-align: middle;">
                            <p style="margin: 0; font-weight: 600; font-size: 15px;">
                                {{ number_format($item->price, 2) }}</p>
                            <p style="margin: 4px 0 0; font-size: 13px; color: #777;">Qty: {{ $item->quantity }}</p>
                        </td>
                    </tr>
                @endforeach

            </table>
        </div>


        <div style="overflow-x: auto;">
            <table
                style="width: 100%; max-width: 100%; border-collapse: collapse; background: #fafafa; border-radius: 8px; margin: 15px 0; min-width: 280px;">
                <tr>
                    <td style="color: #777; font-size: 14px; padding: 8px 12px;">Subtotal</td>
                    <td
                        style="font-weight: 600; font-size: 14px; text-align: right; padding: 8px 12px; white-space: nowrap;">
                        {{ number_format($order->subtotal, 2) }}</td>
                </tr>
                <tr>
                    <td style="color: #777; font-size: 14px; padding: 8px 12px;">Shipping</td>
                    <!--<td-->
                    <!--    style="font-weight: 600; font-size: 14px; text-align: right; padding: 8px 12px; white-space: nowrap;">-->
                    <!--    Applied at checkout</td>-->
                         <td
                        style="font-weight: 600; font-size: 14px; text-align: right; padding: 8px 12px; white-space: nowrap;">
                        {{ $order->shipping }}</td>
                </tr>
                <!--<tr>-->
                <!--    <td style="color: #777; font-size: 14px; padding: 8px 12px;">Tax</td>-->
                <!--    <td-->
                <!--        style="font-weight: 600; font-size: 14px; text-align: right; padding: 8px 12px; white-space: nowrap;">-->
                <!--        Applied at checkout</td>-->
                <!--</tr>-->
                <tr>
                    <td colspan="2" style="padding: 0 12px;">
                        <hr style="border: none; border-top: 1px solid #eee; margin: 8px 0;">
                    </td>
                </tr>
                <tr>
                    <td style="font-size: 16px; font-weight: 700; padding: 12px;">Total</td>
                    <td
                        style="font-size: 16px; font-weight: 700; text-align: right; padding: 12px; white-space: nowrap;">
                        {{ number_format($order->total, 2) }}</td>
                </tr>
            </table>
        </div>


        <!-- Shipping Address Section -->
        <div style="padding: 0 15px 15px;">
            <div style="max-width: 100%; margin: 0 auto;">
                <div
                    style="background: #f8f9fa; border-radius: 8px; padding: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border: 1px solid #eee;">
                    <div style="display: flex; align-items: center; margin-bottom: 12px;">
                        <div
                            style="background: #6e8efb; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 10px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"
                                    fill="white" />
                            </svg>
                        </div>
                        <h3 style="font-size: 15px; font-weight: 600; margin: 0; color: #444;">Shipping Details</h3>
                    </div>

                    <div style="border-left: 2px solid #e0e0e0; padding-left: 12px; margin-left: 16px;">
                        <p style="margin: 8px 0; font-size: 14px; font-weight: 500; color: #333;">{{ $address->full_name ?? '' }}</p>
                        <p style="margin: 6px 0; font-size: 13px; color: #555; line-height: 1.5;">
                            {{ $address->address_line1 ?? '' }}<br>
                            {{ $address->address_line2 ?? '' }}<br>
                            {{ $address->city }}, {{ $address->state }}<br>
                            {{ $address->zip }}<br>

                            {{ $address->country }}
                        </p>

                        <div
                            style="margin-top: 12px; padding-top: 12px; border-top: 1px dashed #e0e0e0; display: flex; align-items: center;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg" style="margin-right: 8px;">
                                <path
                                    d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm.31-8.86c-1.77-.45-2.34-.94-2.34-1.67 0-.84.79-1.43 2.1-1.43 1.38 0 1.9.66 1.94 1.64h1.71c-.05-1.34-.87-2.57-2.49-2.97V5H10.9v1.69c-1.51.32-2.72 1.3-2.72 2.81 0 1.79 1.49 2.69 3.66 3.21 1.95.46 2.34 1.15 2.34 1.87 0 .53-.39 1.39-2.1 1.39-1.6 0-2.23-.72-2.32-1.64H8.04c.1 1.7 1.36 2.66 2.86 2.97V19h2.34v-1.67c1.52-.29 2.72-1.16 2.73-2.77-.01-2.2-1.9-2.96-3.66-3.42z"
                                    fill="#6e8efb" />
                            </svg>
                            <div>
                                <p style="margin: 0; font-size: 13px; font-weight: 500; color: #6e8efb;">Standard
                                    Shipping</p>
                                <p style="margin: 3px 0 0; font-size: 12px; color: #777;">Estimated delivery date:
                                    {{ $order->created_at->addWeek()->format('F j, Y') }} (In 1 week)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estimated Delivery -->
        <!--<div style="padding: 15px; background: linear-gradient(135deg, #f5f7fa, #e4e8f0); text-align: center;">-->
        <!--    <h3 style="font-size: 15px; font-weight: 600; margin-bottom: 5px;">Estimated Delivery</h3>-->
        <!--    <p style="font-size: 18px; font-weight: 700; color: #6e8efb; margin: 5px 0 12px;">-->
        <!--        {{ $order->created_at->addWeek()->format('F j, Y') }}-->
        <!--    </p>-->



        <!--    @if ($isCustomer)-->
        <!--        <a href="{{ url('cfcustomer/orders/' . $order->order_number . '/show') }}" class="btn-primary"-->
        <!--            style="display: inline-block; color: white; text-decoration: none;">Track Your Order</a>-->
        <!--    @endif-->

        <!--    @if ($isAdmin)-->
        <!--        <a href="{{ url('cfadmin/orders/' . $order->order_number) }}" class="btn-primary"-->
        <!--            style="display: inline-block; color: white; text-decoration: none;">View Order</a>-->
        <!--    @endif-->

        <!--</div>-->



@if ($isCustomer)
    <div style="padding: 15px; background: linear-gradient(135deg, #f5f7fa, #e4e8f0); text-align: center;">
        <h3 style="font-size: 15px; font-weight: 600; margin-bottom: 5px;">Estimated Delivery</h3>
        <p style="font-size: 18px; font-weight: 700; color: #6e8efb; margin: 5px 0 12px;">
            {{ $order->created_at->copy()->addWeek()->format('F j, Y') }}
        </p>

        <a href="{{ url('cfcustomer/orders/' . $order->order_number . '/show') }}" class="btn-primary"
            style="display: inline-block; color: white; text-decoration: none;">
            Track Your Order
        </a>
    </div>
@endif




@if ($isAdmin)
    <div style="padding: 15px; background: linear-gradient(135deg, #f5f7fa, #e4e8f0); text-align: center;">
        <h3 style="font-size: 15px; font-weight: 600; margin-bottom: 5px;">Admin Order Review</h3>
        <p style="font-size: 16px; font-weight: 600; color: #6e8efb; margin: 5px 0 12px;">
            A new order has been placed and is awaiting review.
        </p>

        <a href="{{ url('cfadmin/orders/' . $order->order_number) }}" class="btn-primary"
            style="display: inline-block; color: white; text-decoration: none;">
            View Order
        </a>
    </div>
@endif



        <!-- Footer -->
        <div style="padding: 15px; background: #2c3e50; color: white; text-align: center;">
     

<p style="font-size: 13px; margin-bottom: 8px;">
  Need help? Contact us at
  <a href="{{ $siteSettings->email_address_second }}"
     style="color: #6e8efb; text-decoration: none;">
    {{ $siteSettings->email_address_second }}

  </a>
  <br>
 Phone Number : {{$siteSettings->phone_number}} <br>
 Phone Number : {{$siteSettings->phone_number_sec}}
 
</p>
<p style="font-size: 11px; color: #bdc3c7; margin-bottom: 5px;">
  © 2025 {{ $siteSettings->website_name }}. All rights reserved.
</p>
<p style="font-size: 11px; color: #bdc3c7;">
  <a href="https://cfsmarttechnologies.com/history"
     style="color: #bdc3c7; text-decoration: none; margin: 0 3px;">
    History
  </a> |
  <a href="https://cfsmarttechnologies.com/message-from-management"
     style="color: #bdc3c7; text-decoration: none; margin: 0 3px;">
    Message from Management
  </a> |
</p>

        </div>
    </div>
</body>

</html>
