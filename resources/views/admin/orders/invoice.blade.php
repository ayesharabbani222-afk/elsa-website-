<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Sales Invoice | {{ $web_name->website_name ?? 'Elsa Energy' }}</title>
    <style>
        @page {
            size: A4;
            margin: 5mm;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px;
            margin: 0;
            color: #333;
            line-height: 1.4;
        }

        .container {
            max-width: 210mm;
            margin: 0 auto;
            padding: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #e0e0e0;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #005b9f;
            color: white;
            font-weight: 600;
        }

        .no-border {
            border: none !important;
        }

        .text-left {
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        .center {
            text-align: center;
        }

        .bg-gray {
            background-color: #f9f9f9;
        }

        .document-title {
            color: #005b9f;
            font-size: 18px;
            font-weight: 600;
            text-align: center;
            margin: 15px 0;
            padding-bottom: 8px;
            border-bottom: 2px solid #005b9f;
            text-transform: uppercase;
        }

        .company-header {
            font-size: 16px;
            font-weight: 600;
            color: #005b9f;
            margin-bottom: 5px;
        }

        .section-title {
            font-size: 14px;
            font-weight: 600;
            color: #444;
            margin: 15px 0 10px 0;
            padding-bottom: 5px;
            border-bottom: 1px solid #e0e0e0;
        }

        .amount-in-words {
            margin-top: 20px;
            padding: 12px 15px;
            border-left: 3px solid #005b9f;
            background-color: #f8f9fa;
            font-size: 12px;
        }

        .terms-conditions {
            padding: 15px;
            background-color: #fffaf0;
            border-left: 3px solid #ffa000;
            margin-top: 20px;
            font-size: 12px;
        }

        .terms-title {
            color: #005b9f;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .signature-table {
            margin-top: 40px;
            width: 100%;
        }

        .signature-line {
            border-top: 1px dashed #999;
            width: 200px;
            margin-left: 90px;
            margin-top: 50px;
        }

        .highlight-row {
            background-color: #f5f9fd;
        }

        .alternate-row {
            background-color: #f9f9f9;
        }

        .total-row {
            font-weight: 600;
            background-color: #eef5fb;
        }

        .header-table {
            border: 1px solid #e0e0e0;
            margin-bottom: 15px;
        }

        .header-cell {
            padding: 15px;
            vertical-align: top;
        }

        .company-info {
            border-right: 1px solid #e0e0e0;
            background-color: #f9f9f9;
        }

        .invoice-info {
            font-weight: 600;
            color: #005b9f;
            font-size: 13px;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            background-color: #fee2e2;
            color: #b91c1c;
            text-transform: uppercase;
        }
    </style>
</head>

<body>
    <div class="container">


        <table class="header-table">
            <tr>
                <td class="header-cell company-info" style="width: 50%; text-align: left;padding:40px;">
                    <div class="company-header" style="color: {{ $web_name->name_color ?? '#005b9f' }};">
                        {{ $web_name->website_name ?? 'Default Company' }}
                    </div>
                    <div style="margin-top: 5px; line-height: 1.4;">
                        {{ $web_name->address ?? 'Company Address' }}<br>
                        {{ $web_name->city ?? 'City' }}<br>
                        Phone: {{ $web_name->phone_number ?? '+0000000000' }}<br>
                        Phone: {{ $web_name->phone_number_sec ?? '+0000000000' }}<br>
                        Email: {{ $web_name->email_address_second ?? 'info@company.com' }}<br>
                        @if ($web_name->tax_id)
                            GSTIN: {{ $web_name->tax_id }}
                        @endif
                    </div>
                </td>

                <td class="header-cell" style="padding: 10px;">
                    <table style="width: 100%; border: none;">
                        <tr>
                            <td style="text-align: left; width: 50%; border: none; padding: 2px;">
                                <span class="invoice-info">Tax Invoice<br>Original for Recipient</span>
                            </td>
                            <td style="text-align: right; width: 50%; border: none; padding: 2px;">
                                <div style="line-height: 1.4;">
                                    <strong>Invoice No:</strong> {{ $order->order_number }}<br>
                                    <strong>Date:</strong> {{ $order->created_at->format('d-m-Y') }}
                                    <span class="status-badge">{{ strtoupper($order->status) }}</span>
                                </div>
                            </td>
                        </tr>
                    </table>

                    <table
                        style="width: 100%; margin-top: 10px; background-color: #f5f5f5; border-radius: 3px; padding: 8px;">
                        <tr>
                            <td style="border: none; text-align: left;"> <!-- Added text-align: left here -->
                                <div style="border-bottom: 1px solid #ddd; padding-bottom: 5px; margin-bottom: 5px;">
                                    <strong style="font-size: 12px; color: #333;">Bill To:</strong>
                                </div>
                                <div style="line-height: 1.4; text-align: left;"> <!-- Added text-align: left here -->
                                    <strong>{{ $order->customer->name ?? 'Customer Name' }}</strong><br>
                                    @if ($shippingAddress)
                                        {{ $shippingAddress->address_line1 }}<br>
                                        @if ($shippingAddress->address_line2)
                                            {{ $shippingAddress->address_line2 }}<br>
                                        @endif
                                        {{ $shippingAddress->city ?? 'City' }},
                                        {{ $shippingAddress->state ?? 'State' }} -
                                        {{ $shippingAddress->zip ?? 'Postal Code' }}<br>
                                        @if ($shippingAddress->country)
                                            {{ $shippingAddress->country }}<br>
                                        @endif
                                    @else
                                        No shipping address provided<br>
                                    @endif

                                    @if ($order->customer->tax_id)
                                        <strong>Tax ID:</strong> {{ $order->customer->tax_id }}<br>
                                    @endif

                                    <div style="margin-top: 5px;">
                                        <strong>Phone:</strong>
                                        {{ $shippingAddress->phone ?? ($order->customer->phone ?? 'N/A') }}<br>
                                        <strong>Email:</strong> {{ $order->customer->email ?? 'N/A' }}
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>


        <!-- Document Title -->
        <div class="document-title">Sales Invoice</div>

        <!-- Invoice Info -->
        <table style="margin-bottom: 15px;">
            <tr>
                <td style="width: 50%; padding: 5px; vertical-align: top; text-align: left; border: none;">
                    <div style="margin: 0 0 5px 0;"><strong>Reference:</strong>
                        {{ $order->reference ?? 'Customer Order' }}</div>
                </td>
                <td style="width: 50%; padding: 5px; vertical-align: top; text-align: right; border: none;">
                    <div style="margin: 0 0 5px 0;"><strong>Due Date:</strong>
                        {{ $order->created_at->addDays(15)->format('d-m-Y') }}</div>
                    <div style="margin: 0;"><strong>Payment Method:</strong>
                        {{ $order->payment_method ?? 'bank-transfer' }}</div>
                </td>
            </tr>
        </table>

        <!-- Product Details Section -->
        <div class="section-title">PRODUCT DETAILS</div>

        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 45%;">Item Description</th>

                    <th style="width: 10%;">Qty</th>
                    <th style="width: 15%;">Unit Price </th>
                    <th style="width: 15%;">Total </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $key => $item)
                    <tr class="{{ $key % 2 == 0 ? 'highlight-row' : 'alternate-row' }}">
                        <td>{{ $key + 1 }}</td>
                        <td class="text-left">
                            <strong>{{ $item->product_name }}</strong>

                        </td>

                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->price, 2) }}</td>
                        <td>{{ number_format($item->quantity * $item->price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals Section -->
        <table style="margin-top: 10px; width: 50%; float: right;">
            <tr>
                <td class="no-border" style="width: 60%;">Subtotal</td>
                <td class="no-border">{{ number_format($order->subtotal ?? $order->total_amount, 2) }}</td>
            </tr>
            @if (isset($order->tax) && $order->tax > 0)
                <tr>
                    <td class="no-border">Tax ({{ $order->tax_rate ?? 0 }}%)</td>
                    <td class="no-border">{{ number_format($order->tax, 2) }}</td>
                </tr>
            @endif
            @if (isset($order->shipping) && $order->shipping > 0)
                <tr>
                    <td class="no-border">Shipping</td>
                    <td class="no-border">{{ number_format($order->shipping, 2) }}</td>
                </tr>
            @endif
            @if (isset($order->discount) && $order->discount > 0)
                <tr>
                    <td class="no-border">Discount</td>
                    <td class="no-border">-₹{{ number_format($order->discount, 2) }}</td>
                </tr>
            @endif
            <tr class="total-row">
                <td class="no-border"><strong>Total Amount</strong></td>
                <td class="no-border"><strong>{{ number_format($order->total, 2) }}</strong></td>
            </tr>
        </table>
        <div style="clear: both;"></div>

        <!-- Amount in Words -->
        <div class="amount-in-words">
            <strong>Amount Chargeable (in words):</strong>
            {{ $amountInWords }} Pkr Rupees Only
        </div>

        <!-- Terms & Conditions -->
        <div class="terms-conditions">
            <div class="terms-title">TERMS & CONDITIONS</div>
            <ol style="padding-left: 20px; margin: 10px 0 0 0;">
                <li>Payment is due within 15 days of invoice date.</li>
                <li>Thank you for your business!</li>
            </ol>
        </div>

        <!-- Signature Section -->
        <table class="signature-table">
            <tr>
                <td class="no-border" style="width: 50%;">
                    <div>Prepared by: Sales Team</div>
                    <div style="margin-top: 5px;">Verified by: Accounts Department</div>
                </td>
                <td class="no-border text-right" style="width: 50%;">
                    <div>For {{ $web_name->website_name ?? 'Elsa Energy' }}</div>
                    <div class="signature-line"></div>
                    <div style="margin-top: 5px;">Authorized Signatory</div>
                </td>
            </tr>
        </table>

        <!-- Footer -->
        <div
            style="margin-top: 50px; text-align: center; color: #9ca3af; font-size: 13px; padding-top: 20px; border-top: 1px solid #e5e7eb;">
            <div>{{ $web_name->website_name ?? 'Elsa Energy' }} • {{ $web_name->address ?? '' }},
                {{ $web_name->city ?? 'Gujranwala' }}</div>
            <div>{{ $web_name->email ?? '' }} • {{ $web_name->phone_number ?? '' }} •
                {{ $web_name->phone_number_sec ?? '' }} •
                {{ $web_name->website_url ?? '' }}</div>
        </div>
    </div>
</body>

</html>
