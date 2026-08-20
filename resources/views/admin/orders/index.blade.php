@extends('dashboard.layout.layout')

@section('content')
    <h1 class="card-title ">Orders</h1>
    <div class="card">
        <div class="align-self-end  p-3">
            <button id="exportExcel" class="btn btn-sm btn-success">
                <i data-feather="download" class="feather-sm"></i> Export Excel
            </button>
        </div>
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h4 class="card-title"></h4>

     
                <form method="GET" action="{{ route('cfadmin.orders.index') }}" class="row g-3 align-items-end">
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="date" class="form-control form-control-sm" id="start_date" name="start_date"
                            value="{{ request('start_date', now()->subDays(30)->format('Y-m-d')) }}">
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" class="form-control form-control-sm" id="end_date" name="end_date"
                            value="{{ request('end_date', now()->format('Y-m-d')) }}">
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select form-select-sm" id="status" name="status">
                            <option value="">All Statuses</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing
                            </option>
                            <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed
                            </option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled
                            </option>
                        </select>
                    </div>
                    <div class="col-12 col-md-6 col-lg-3">
                        <button type="submit" class="btn btn-sm btn-primary me-2" id="filter_btn">Filter</button>
                        @if (request('start_date') || request('end_date') || request('status'))
                            <a href="{{ route('cfadmin.orders.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">
                <table id="zero_config" class="table border table-striped table-bordered text-nowrap">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Order Number</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $index => $order)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $order->order_number }}</td>
                                <td>{{ $order->customer->name ?? 'Guest' }}</td>
                                <td>{{ $order->created_at->format('M d, Y') }}</td>
                                <td>Rs. {{ number_format($order->total, 2) }}</td>

                                @can('update order status')
                                    <td>
                                        @if ($order->status == 'cancelled')
                                            <span class="badge bg-danger">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        @else
                                            <select class="form-select form-select-sm status-dropdown"
                                                data-order-id="{{ $order->id }}"
                                                style="width: auto; display: inline-block;">
                                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>
                                                    Pending</option>
                                                <option value="processing"
                                                    {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                                <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>
                                                    Shipped</option>
                                                <option value="completed"
                                                    {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                            </select>
                                            <span
                                                class="badge bg-{{ $order->status == 'completed' ? 'success' : 'warning' }} d-none status-badge">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        @endif
                                    </td>
                                @else
                                    <td>
                                        <span
                                            class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'cancelled' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                @endcan

                                <td>
                                    <a href="{{ route('cfadmin.admin.orders.show', $order->order_number) }}"
                                        class="btn btn-sm btn-outline-primary" title="View Details">
                                        <i data-feather="eye" class="feather-sm"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>



    <script>
      
        document.addEventListener('DOMContentLoaded', function() {
    // Export to Excel functionality
    document.getElementById('exportExcel').addEventListener('click', async function() {
        const exportBtn = this;
        const originalHtml = exportBtn.innerHTML;
        
        try {
            // Show loading indicator
            exportBtn.innerHTML = '<i data-feather="loader" class="feather-sm spin"></i> Preparing Export...';
            exportBtn.disabled = true;
            
            // Get filter values
            const filters = {
                start_date: document.getElementById('start_date').value,
                end_date: document.getElementById('end_date').value,
                status: document.getElementById('status').value,
                _token: '{{ csrf_token() }}'
            };

            // Make the request
            const response = await fetch('{{ route("cfadmin.orders.export") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(filters)
            });

            if (!response.ok) {
                const errorData = await response.json().catch(() => ({}));
                throw new Error(errorData.message || `Server responded with ${response.status}`);
            }

            const orders = await response.json();
            
            if (!Array.isArray(orders)) {
                throw new Error('Invalid data format received from server');
            }

            // Prepare data for Excel
            const excelData = [];
            
            // Add headers
            excelData.push([
                'Order Number', 
                'Date', 
                'Status',
                'Payment Method',
                'Payment Slip',
                'Tax',
                'Shipping Cost',
                'Order Total',
                'Customer Name',
                'Customer Email',
                'Shipping Name',
                'Phone',
                'Address Line 1',
                'Address Line 2',
                'City',
                'State',
                'ZIP Code',
                'Country',
                'Product Name',
                'Quantity',
                'Unit Price',
                'Item Total'
            ]);

            // Add order items
            orders.forEach(order => {
                const customer = order.customer || {};
                const address = order.shipping_address || {};
                
                if (order.items && order.items.length > 0) {
                    order.items.forEach((item, index) => {
                        excelData.push([
                            index === 0 ? order.order_number : '',
                            index === 0 ? new Date(order.created_at).toLocaleDateString() : '',
                            index === 0 ? order.status : '',
                            index === 0 ? order.payment_method : '',
                            index === 0 ? order.payment_slip : '',
                            index === 0 ? order.tax : '',
                            index === 0 ? order.shipping : '',
                            index === 0 ? order.total : '',
                            index === 0 ? customer.name : '',
                            index === 0 ? customer.email : '',
                            address.full_name || '',
                            address.phone || '',
                            address.address_line1 || '',
                            address.address_line2 || '',
                            address.city || '',
                            address.state || '',
                            address.zip || '',
                            address.country || '',
                            item.product_name,
                            item.quantity,
                            item.price,
                            item.total
                        ]);
                    });
                } else {
                    // Add row for orders with no items
                    excelData.push([
                        order.order_number,
                        new Date(order.created_at).toLocaleDateString(),
                        order.status,
                        order.payment_method,
                        order.payment_slip,
                        order.tax,
                        order.shipping,
                        order.total,
                        customer.name || '',
                        customer.email || '',
                        address.full_name || '',
                        address.phone || '',
                        address.address_line1 || '',
                        address.address_line2 || '',
                        address.city || '',
                        address.state || '',
                        address.zip || '',
                        address.country || '',
                        '',
                        '',
                        '',
                        ''
                    ]);
                }
            });

            // Create workbook
            const workbook = XLSX.utils.book_new();
            const worksheet = XLSX.utils.aoa_to_sheet(excelData);
            
            // Set column widths
            const cols = [
                {wch: 15}, // Order Number
                {wch: 12}, // Date
                {wch: 12}, // Status
                {wch: 15}, // Payment Method
                {wch: 15}, // Payment Slip
                {wch: 8},  // Tax
                {wch: 12}, // Shipping Cost
                {wch: 12}, // Order Total
                {wch: 20}, // Customer Name
                {wch: 25}, // Customer Email
                {wch: 20}, // Shipping Name
                {wch: 15}, // Phone
                {wch: 25}, // Address Line 1
                {wch: 25}, // Address Line 2
                {wch: 15}, // City
                {wch: 15}, // State
                {wch: 10}, // ZIP Code
                {wch: 15}, // Country
                {wch: 30}, // Product Name
                {wch: 8},  // Quantity
                {wch: 10}, // Unit Price
                {wch: 10}  // Item Total
            ];
            worksheet['!cols'] = cols;
            
            // Add worksheet to workbook
            XLSX.utils.book_append_sheet(workbook, worksheet, 'Orders');

            // Generate Excel file
            const today = new Date();
            const dateString = today.toISOString().split('T')[0];
            XLSX.writeFile(workbook, `orders_export_${dateString}.xlsx`);

        } catch (error) {
            console.error('Export error:', error);
            alert('Export failed: ' + error.message);
        } finally {
            // Reset button
            exportBtn.innerHTML = originalHtml;
            exportBtn.disabled = false;
            feather.replace();
        }
    });

    // Load XLSX library if needed
    if (typeof XLSX === 'undefined') {
        const script = document.createElement('script');
        script.src = 'https://cdn.sheetjs.com/xlsx-0.19.3/package/dist/xlsx.full.min.js';
        document.head.appendChild(script);
    }
});
    </script>
@endsection
