<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Print - {{ $order->id ?? 'Order' }}</title>

    <!-- ✅ Clean, readable font -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@400;700&display=swap" rel="stylesheet">

    <style>
        @page {
            size: 80mm auto;
            margin: 0;
        }

        body {
            font-family: 'Roboto Mono', 'DejaVu Sans Mono', monospace;
            font-size: 11px;
            line-height: 1.3;
            margin: 0;
            padding: 2mm;
            width: 80mm;
            background: #fff;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .receipt {
            width: 100%;
            max-width: 80mm;
        }

        .header {
            text-align: center;
            margin-bottom: 8px;
        }

        .logo img {
            max-width: 60px;
            height: auto;
            display: block;
            margin: 0 auto 5px auto;
        }

        .restaurant-name {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 3px;
        }

        .service-type {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .instruction {
            font-size: 10px;
            color: #444;
            margin-bottom: 8px;
        }

        .order-number {
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            margin: 8px 0;
            padding: 4px 0;
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
        }

        .currency {
            text-align: right;
            font-size: 10px;
            margin-bottom: 5px;
        }

        .item {
            margin-bottom: 3px;
            display: flex;
            justify-content: space-between;
        }

        .item-name {
            flex: 1;
            margin-right: 5px;
        }

        .item-price {
            font-weight: bold;
            white-space: nowrap;
        }

        .addon {
            margin-left: 8px;
            font-size: 10px;
            color: #555;
        }

        .separator {
            border-top: 1px dashed #000;
            margin: 6px 0;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
        }

        .total-due {
            font-weight: bold;
            font-size: 13px;
            border-top: 1px dashed #000;
            padding-top: 4px;
            margin-top: 4px;
        }

        .payment-info {
            margin-top: 10px;
            padding-top: 6px;
            border-top: 1px dashed #000;
        }

        .paid-status {
            font-weight: bold;
            text-align: center;
            margin: 5px 0;
        }

        .customer-info {
            margin: 8px 0;
        }

        .contact-section {
            background: #f2f2f2;
            padding: 5px;
            margin: 8px 0;
            border-radius: 3px;
        }

        .verification-code {
            font-weight: bold;
            text-align: center;
            margin: 5px 0;
        }

        .footer {
            margin-top: 8px;
            text-align: center;
            font-size: 10px;
        }

        .timestamps {
            margin: 5px 0;
        }

        .disclaimer {
            font-style: italic;
            color: #666;
            margin-top: 5px;
        }

        @media print {
            body {
                margin: 0;
                padding: 1mm;
                width: 80mm;
                font-size: 11px;
            }

            .no-print, .print-button {
                display: none !important;
            }
        }

        .print-button {
            position: fixed;
            top: 10px;
            right: 10px;
            background: #00b84d;
            color: #fff;
            border: none;
            padding: 8px 18px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
        }

        .print-button:hover {
            background: #009c3f;
        }
    </style>
</head>

<body>
    <button class="print-button no-print" onclick="window.print()">🖨️ Print Order</button>

    <div class="receipt">
        <div class="header">
            <div class="logo">
                <img src="{{ asset('storage/logo.jpg') }}" alt="Logo">
            </div>
            <div class="restaurant-name">{{ $restaurant->business_name ?? $restaurant->name ?? 'RESTAURANT NAME' }}</div>
            <div class="service-type">DELIVERY</div>
            <div class="instruction">DON'T COOK HOT FOOD UNTIL WE NOTIFY YOU.</div>
        </div>

        <div class="order-number">
            # {{ $order->order_number ?? $order->id ?? 'ORDER ID' }}
        </div>

        <div class="currency">GBP</div>

        <div class="items-section">
            @if(isset($order->orderItems) && is_countable($order->orderItems) && count($order->orderItems) > 0)
                @foreach($order->orderItems as $item)
                    <div class="item">
                        <div class="item-name">
                            {{ $item->quantity }} x {{ $item->menu->name }}
                            @if(isset($item->formatted_addons) && is_array($item->formatted_addons))
                                @foreach($item->formatted_addons as $addon)
                                    <div class="addon">+ {{ $addon }}</div>
                                @endforeach
                            @endif
                        </div>
                        <div class="item-price">£{{ number_format($item->total_price, 2) }}</div>
                    </div>
                @endforeach
            @else
                <div class="item">
                    <div class="item-name">1 x Sample Burger</div>
                    <div class="item-price">£5.00</div>
                </div>
                <div class="item">
                    <div class="item-name">1 x Fries</div>
                    <div class="item-price">£2.00</div>
                </div>
            @endif
        </div>

        <div class="separator"></div>

        <div class="summary">
            <div class="summary-row"><span>Subtotal:</span><span>£{{ number_format($order->subtotal ?? 7.00, 2) }}</span></div>
            <div class="summary-row"><span>GST (20%):</span><span>£{{ number_format($order->gst_amount ?? 1.40, 2) }}</span></div>
            <div class="summary-row"><span>Service charge:</span><span>£{{ number_format($order->service_charge ?? 0.80, 2) }}</span></div>
            <div class="summary-row"><span>Delivery charge:</span><span>£{{ number_format($order->delivery_charge ?? 1.20, 2) }}</span></div>
            <div class="summary-row total-due"><span>Total Due:</span><span>£{{ number_format($order->total ?? 10.40, 2) }}</span></div>
        </div>

        <div class="payment-info">
            <div class="summary-row"><span>Paid by:</span><span>{{ $order->payment_method ?? 'Card ****3954' }}</span></div>
            <div class="summary-row"><span>Amount:</span><span>£{{ number_format($order->total ?? 10.40, 2) }}</span></div>
        </div>

        <div class="separator"></div>
        <div style="font-size: 10px; margin: 5px 0;">
            <strong>IMPORTANT: FOR FOOD ALLERGEN INFO</strong><br>
            Call the restaurant or check their menu
        </div>

        <div class="paid-status">ORDER HAS BEEN PAID</div>

        <div class="customer-info">
            <div class="summary-row"><span>Customer ID:</span><span>{{ $order->customer_id ?? 'N/A' }}</span></div>
            <div class="summary-row"><span>Customer:</span><span>{{ $order->customer_name ?? 'Unknown Customer' }}</span></div>
        </div>

        <div class="contact-section">
            <div style="text-align: center; font-weight: bold;">To contact customer call:</div>
            <div style="text-align: center; font-size: 14px; font-weight: bold;">{{ $order->customer_phone ?? 'No Phone' }}</div>
            <div class="verification-code">Verification code: {{ $order->verification_code ?? 'N/A' }}</div>
        </div>

        <div class="footer">
            <div style="font-weight: bold;">{{ $order->customer_status ?? 'NEW CUSTOMER' }}</div>
            <div class="timestamps">
                <div>Order placed at {{ $order->created_at ? $order->created_at->format('H:i d M') : 'N/A' }}</div>
                <div>Order accepted at {{ $order->accepted_at ? $order->accepted_at->format('H:i d M') : 'N/A' }}</div>
            </div>
            <div class="disclaimer">This is not a bill</div>
        </div>
    </div>

    <script>
        // Auto print when page loads
        window.onload = function() {
            setTimeout(() => window.print(), 500);
        };
    </script>
</body>
</html>
