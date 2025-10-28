<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Print - Order Receipt</title>
    <style>
        @page {
            size: 80mm auto;
            margin: 0;
        }
        
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            line-height: 1.2;
            margin: 0;
            padding: 5mm;
            width: 70mm;
            background: white;
        }
        
        .receipt {
            width: 100%;
            max-width: 70mm;
        }
        
        .header {
            text-align: center;
            margin-bottom: 10px;
        }
        
        .logo {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .logo img {
            max-width: 60px;
            height: auto;
            display: block;
            margin: 0 auto 5px auto;
        }
        
        .restaurant-name {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 3px;
        }
        
        .service-type {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .instruction {
            font-size: 10px;
            color: #666;
            margin-bottom: 8px;
        }
        
        .order-number {
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            margin: 10px 0;
            padding: 5px 0;
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
        }
        
        .currency {
            text-align: right;
            font-size: 10px;
            margin-bottom: 5px;
        }
        
        .items-section {
            margin-bottom: 10px;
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
            margin-left: 10px;
            font-size: 11px;
            color: #666;
        }
        
        .separator {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }
        
        .summary {
            margin-top: 10px;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
        }
        
        .total-due {
            font-weight: bold;
            font-size: 14px;
            border-top: 1px dashed #000;
            padding-top: 5px;
            margin-top: 5px;
        }
        
        .payment-info {
            margin-top: 10px;
            padding-top: 8px;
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
            background: #f0f0f0;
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
            margin-top: 10px;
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
                padding: 2mm;
            }
            
            .no-print {
                display: none;
            }
        }
        
        .print-button {
            position: fixed;
            top: 10px;
            right: 10px;
            background: #00d03c;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
        
        .print-button:hover {
            background: #00b833;
        }
    </style>
</head>
<body>
    <button class="print-button no-print" onclick="window.print()">🖨️ Print Test Receipt</button>
    
    <div class="receipt">
        <!-- Header Section -->
        <div class="header">
            <div class="logo">
                <img src="{{ asset('storage/logo.jpg') }}" alt="Logo" style="max-width: 60px; height: auto; margin-bottom: 5px; display: block; margin: 0 auto 5px auto;">
                <div style="font-size: 16px; font-weight: bold; text-align: center;">ZAYN BURGERS</div>
            </div>
            <div class="service-type">DELIVERY</div>
            <div class="instruction">DON'T COOK HOT FOOD UNTIL WE NOTIFY YOU.</div>
        </div>
        
        <!-- Order Number -->
        <div class="order-number">
            # 703 186 201
        </div>
        
        <!-- Currency -->
        <div class="currency">GBP</div>
        
        <!-- Items Section -->
        <div class="items-section">
            <div class="item">
                <div class="item-name">1 x Zayn's Classic 1001 Nights Smash Burger</div>
                <div class="item-price">£7.25</div>
            </div>
            <div class="item">
                <div class="item-name">+ Double</div>
                <div class="item-price">£2.50</div>
            </div>
            <div class="item">
                <div class="item-name">1 x Zayn's Classic Garlic Smash Burger</div>
                <div class="item-price">£7.25</div>
            </div>
            <div class="item">
                <div class="item-name">+ Double</div>
                <div class="item-price">£2.50</div>
            </div>
            <div class="item">
                <div class="item-name">1 x Zayn's Cajun Skin-On Fries</div>
                <div class="item-price">£4.00</div>
            </div>
        </div>
        
        <!-- Summary Section -->
        <div class="separator"></div>
        <div class="summary">
            <div class="summary-row">
                <span>Subtotal:</span>
                <span>£23.50</span>
            </div>
            <div class="summary-row">
                <span>Order total:</span>
                <span>£23.50</span>
            </div>
            <div class="summary-row">
                <span>GST (20%):</span>
                <span>£4.70</span>
            </div>
            <div class="summary-row">
                <span>Service charge:</span>
                <span>£2.58</span>
            </div>
            <div class="summary-row">
                <span>Delivery charge:</span>
                <span>£1.19</span>
            </div>
            <div class="summary-row total-due">
                <span>Total Due:</span>
                <span>£27.27</span>
            </div>
        </div>
        
        <!-- Payment Information -->
        <div class="payment-info">
            <div class="summary-row">
                <span>Paid by:</span>
                <span>Card ****3954</span>
            </div>
            <div class="summary-row">
                <span>Amount:</span>
                <span>£27.27</span>
            </div>
        </div>
        
        <!-- Important Information -->
        <div class="separator"></div>
        <div style="font-size: 10px; margin: 5px 0;">
            <strong>IMPORTANT: FOR FOOD ALLERGEN INFO</strong><br>
            Call the restaurant or check their menu
        </div>
        
        <div class="paid-status">ORDER HAS BEEN PAID</div>
        
        <!-- Customer Information -->
        <div class="customer-info">
            <div class="summary-row">
                <span>Customer ID:</span>
                <span>90239526952</span>
            </div>
            <div class="summary-row">
                <span>Customer:</span>
                <span>Biffs 1.</span>
            </div>
            <div style="margin-top: 5px; font-size: 10px;">
                <strong>Delivery Notes:</strong><br>
                Could I please have a VAT receipt
            </div>
        </div>
        
        <!-- Contact Section -->
        <div class="contact-section">
            <div style="text-align: center; font-weight: bold; margin-bottom: 3px;">
                To contact customer call:
            </div>
            <div style="text-align: center; font-size: 14px; font-weight: bold;">
                07533 006 408
            </div>
            <div class="verification-code">
                Verification code: 831 805 277
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <div style="font-weight: bold; margin-bottom: 3px;">
                NEW CUSTOMER
            </div>
            <div class="timestamps">
                <div>Order placed at 18:52 22 Oct</div>
                <div>Order accepted at 18:52 22 Oct</div>
            </div>
            <div class="disclaimer">This is not a bill</div>
        </div>
    </div>
    
    <script>
        // Auto print when page loads (optional)
        window.onload = function() {
            // Uncomment the line below to auto-print
            // window.print();
        };
        
        // Print function
        function printOrder() {
            window.print();
        }
        
        // Keyboard shortcut for printing
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === 'p') {
                e.preventDefault();
                window.print();
            }
        });
    </script>
</body>
</html>
