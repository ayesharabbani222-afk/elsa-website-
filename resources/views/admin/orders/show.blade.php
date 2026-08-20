@extends('dashboard.layout.layout')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Order #{{ $order->order_number }}</h2>
            <div>
                <a href="{{ route('cfadmin.orders.index') }}" class="btn btn-outline-secondary me-2">
                    Back to Orders
                </a>
                <a href="{{ route('cfadmin.orders.invoice', $order->order_number) }}" class="btn btn-primary">
                    Download Invoice
                </a>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Order Summary</h5>
                    <span
                        class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'cancelled' ? 'danger' : 'warning') }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Order Date:</strong> {{ $order->created_at->format('F j, Y \a\t g:i A') }}</p>
                        <p><strong>Payment Method:</strong> {{ ucwords(str_replace('-', ' ', $order->payment_method)) }}</p>
                        <p><strong>Payment Method:</strong> {{ ucwords(str_replace('-', ' ', $order->payment_method)) }}</p>

                        @if ($order->payment_method === 'bank-transfer' && $order->payment_slip)
                            <div class="mt-3">
                                <strong>Payment Slip:</strong>
                                <div class="mt-2">
                                    <a href="{{ asset('uploads/slip_images/' . $order->payment_slip) }}" target="_blank">
                                        <img src="{{ asset('uploads/slip_images/' . $order->payment_slip) }}"
                                            alt="Payment Slip" class="img-thumbnail"
                                            style="max-width: 300px; max-height: 200px;">
                                    </a>
                                    <p class="small text-muted mt-1">Click image to view full size</p>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <h6>Shipping Address</h6>
                        <address>
                            {{ $shippingAddress['full_name'] ?? 'N/A' }}<br>
                            {{ $shippingAddress['address'] ?? '' }}<br>
                            {{ $shippingAddress['city'] ?? '' }}, {{ $shippingAddress['state'] ?? '' }}<br>
                            Phone: {{ $shippingAddress['phone'] ?? 'N/A' }}
                        </address>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Order Items</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th class="text-end">Price</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>{{ $item->product_name }}</td>
                                    <td class="text-end">Rs. {{ number_format($item->price, 2) }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">Rs. {{ number_format($item->total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Subtotal:</th>
                                <td class="text-end">Rs. {{ number_format($order->subtotal, 2) }}</td>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-end">Tax:</th>
                                <td class="text-end">Rs. {{ number_format($order->tax, 2) }}</td>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-end">Shipping:</th>
                                <td class="text-end">Rs. {{ number_format($order->shipping, 2) }}</td>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-end">Total:</th>
                                <td class="text-end">Rs. {{ number_format($order->total, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        {{-- @if (in_array($order->status, ['pending', 'processing']))
            <div class="text-end">
                <form action="{{ route('cfcustomer.customer.orders.cancel', $order->order_number) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        Cancel Order
                    </button>
                </form>
            </div>
        @endif --}}
        @if (in_array($order->status, ['pending', 'processing']))
    <div class="text-end">
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#cancelOrderModal">
            Cancel Order
        </button>
        
        <!-- Modal -->
        <div class="modal fade" id="cancelOrderModal" tabindex="-1" aria-labelledby="cancelOrderModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="cancelOrderModalLabel">Confirm Cancellation</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to cancel this order?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                        <form action="{{ route('cfcustomer.customer.orders.cancel', $order->order_number) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger">Yes, Cancel Order</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
    </div>
@endsection
