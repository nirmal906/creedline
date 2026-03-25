<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $order->order_number }}</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #fff;
            color: #333;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }
        .invoice-box {
            max-width: 780px;
            margin: auto;
            padding: 20px;
            border: 1px solid #e5e7eb;
        }
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }
        .company-logo img {
            height: 40px;
        }
        .company-details h2 {
            margin: 0;
            font-size: 18px;
        }
        .info, .items, .summary {
            width: 100%;
            margin-bottom: 16px;
        }
        .info td {
            padding: 4px 0;
        }
        .items th, .items td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
        }
        .items th {
            background-color: #f3f4f6;
        }
        .summary td {
            padding: 6px;
        }
        .text-right {
            text-align: right;
        }
        .total {
            font-weight: bold;
            border-top: 2px solid #333;
        }
        h1 {
            font-size: 20px;
            margin: 0 0 10px;
        }
        p {
            margin: 4px 0;
        }
        em {
            color: #666;
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <div class="invoice-header">
            <div class="company-logo">
                <img src="{{ asset('images/customization/company/' . $companyDetails->companyLogo) }}" alt="Company Logo">
            </div>
            <div class="company-details">
                <small>{{ $companyInfo->company_email }}</small>
                <small>{{ $companyInfo->company_mobile }}</small>
            </div>
        </div>

        <h1>Invoice</h1>
        <p><strong>Order #:</strong> {{ $order->order_number }}</p>
        <p><strong>Payment Date:</strong> {{ $order->payment_date ? \Carbon\Carbon::parse($order->payment_date)->format('d M Y') : 'N/A' }}</p>

        <table class="info">
            <tr>
                <td><strong>Payment Method:</strong><br>{{ $order->payment_method }}</td>
                <td><strong>Payment Status:</strong><br>{{ $order->payment_status == 1 ? 'Unpaid' : ($order->payment_status == 2 ? 'Paid' : 'Unknown') }}</td>
            </tr>
        </table>

        <table class="items">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Size</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td>{{ $product->products }}</td>
                        <td>{{ $product->orderQuantity }}</td>
                        <td>{{ $product->orderSize }}</td>
                        <td>{{ number_format($product->orderPrice, 2) }}</td>
                        <td>{{ number_format($product->orderPrice * $product->orderQuantity, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table class="summary">
            <tr>
                <td><strong>Subtotal:</strong></td>
                <td class="text-right">{{ number_format($order->subtotal, 2) }}</td>
            </tr>
            <tr>
                <td><strong>Discount:</strong></td>
                <td class="text-right">- {{ number_format($order->discount, 2) }}</td>
            </tr>
            <tr>
                <td><strong>Shipping:</strong></td>
                <td class="text-right">{{ number_format($order->shipping_charge, 2) }}</td>
            </tr>
            @foreach($taxDetails as $tax)
                <tr>
                    <td><strong>{{ $tax->tax_name }}:</strong></td>
                    <td class="text-right">
                        {{ number_format($tax->tax_amount, 2) }}
                    </td>
                </tr>
            @endforeach
            <tr>
                <td><strong>Coupon Discount :</strong></td>
                <td class="text-right">-{{ number_format($order->coupon_amt, 2) }}</td>
            </tr>
            <tr class="total">
                <td><strong>Total:</strong></td>
                <td class="text-right">{{ number_format($order->final_amount, 2) }}</td>
            </tr>
        </table>

        <p><em>Thank you for shopping with {{$companyDetails->companyName}}!</em></p>
    </div>
</body>
</html>
