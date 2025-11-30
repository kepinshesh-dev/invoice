<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .company-info {
            float: left;
            width: 50%;
        }
        .invoice-info {
            float: right;
            width: 50%;
            text-align: right;
        }
        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }
        .billing-info {
            margin-bottom: 30px;
        }
        .billing-info .left {
            float: left;
            width: 50%;
        }
        .billing-info .right {
            float: right;
            width: 50%;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .total-section {
            margin-top: 20px;
            text-align: right;
        }
        .total-row {
            margin-bottom: 10px;
        }
        .grand-total {
            font-size: 18px;
            font-weight: bold;
            border-top: 2px solid #333;
            padding-top: 10px;
        }
        .notes {
            margin-top: 30px;
            padding: 15px;
            background-color: #f9f9f9;
            border-left: 4px solid #333;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-info">
            <h2>Kevin Invoice</h2>
            <p>Your Company Address</p>
            <p>City, State 12345</p>
            <p>Phone: (123) 456-7890</p>
            <p>Email: info@kevininvoice.com</p>
        </div>
        <div class="invoice-info">
            <h1>INVOICE</h1>
            <p><strong>Invoice Number:</strong> {{ $invoice->invoice_number }}</p>
            <p><strong>Issue Date:</strong> {{ $invoice->issue_date->format('M d, Y') }}</p>
            <p><strong>Due Date:</strong> {{ $invoice->due_date->format('M d, Y') }}</p>
            <p><strong>Status:</strong> {{ ucfirst($invoice->status) }}</p>
        </div>
    </div>
    
    <div class="clearfix"></div>
    
    <div class="billing-info">
        <div class="left">
            <h3>Bill To:</h3>
            <p><strong>{{ $invoice->client->name }}</strong></p>
            <p>{{ $invoice->client->address ?? 'Client Address' }}</p>
            <p>{{ $invoice->client->city ?? '' }}, {{ $invoice->client->country ?? '' }}</p>
            <p>Email: {{ $invoice->client->email ?? 'client@example.com' }}</p>
        </div>
        <div class="right">
            <h3>Payment Details:</h3>
            <p><strong>Payment Method:</strong> Bank Transfer</p>
            <p><strong>Bank Account:</strong> 1234567890</p>
            <p><strong>Bank Name:</strong> Your Bank</p>
        </div>
    </div>
    
    <div class="clearfix"></div>
    
    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th class="text-right">Quantity</th>
                <th class="text-right">Unit Price</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($invoice->items as $item)
                <tr>
                    <td>{{ $item->description }}</td>
                    <td class="text-right">{{ $item->quantity }}</td>
                    <td class="text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No items found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="total-section">
        <div class="total-row">
            <strong>Subtotal:</strong> Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}
        </div>
        <div class="total-row">
            <strong>Tax (0%):</strong> Rp 0
        </div>
        <div class="total-row grand-total">
            <strong>Total Amount:</strong> Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}
        </div>
    </div>
    
    @if ($invoice->notes)
        <div class="notes">
            <h4>Notes:</h4>
            <p>{{ $invoice->notes }}</p>
        </div>
    @endif
    
    <div class="footer">
        <p>Thank you for your business! This invoice was generated on {{ now()->format('M d, Y H:i') }}</p>
        <p>Page 1 of 1</p>
    </div>
</body>
</html>
