<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt #{{ $receipt->receipt_no }}</title>
    <style>
        body { font-family: 'Courier New', monospace; font-size: 12px; margin: 0; padding: 0; }
        .receipt { width: 280px; margin: auto; padding: 10px; }
        .header, .footer { text-align: center; }
        .header img { max-width: 60px; margin-bottom: 5px; }
        .meta { margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        th, td { padding: 2px 4px; }
        th { border-bottom: 1px dashed #000; text-align: left; }
        td { text-align: left; }
        .totals td { font-weight: bold; }
        .footer { margin-top: 10px; border-top: 1px dashed #000; padding-top: 5px; font-size: 11px; }
        .col-qty { width: 20%; text-align: center; }
        .col-price { width: 30%; text-align: right; }
        .col-total { width: 30%; text-align: right; }
    </style>
</head>
<body onload="window.print()">
    <div class="receipt">
        <!-- Header -->
        <div class="header">
            <!-- Optional logo -->
            <img src="{{ asset('images/logo.webp') }}" alt="Business Logo">
            <h2 style="margin: 0;">
                {{ optional($receipt->settings->firstWhere('key','receipt_business'))->value ?? 'VETSTOCK-MANAGER' }}
            </h2>
            <small>
                {{ optional($receipt->settings->firstWhere('key','receipt_address'))->value ?? 'Mitooma Town' }}
                • {{ optional($receipt->settings->firstWhere('key','receipt_contact'))->value ?? '+256707658892' }}
            </small>
            <div class="meta">
                <div>Receipt #: {{ $receipt->receipt_no }}</div>
                <div>Date: {{ optional($receipt->issued_at)->format('d M Y H:i') ?? '—' }}</div>
            </div>
        </div>

        <!-- Sales table -->
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="col-qty">Qty</th>
                    <th class="col-price">Price</th>
                    <th class="col-total">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($receipt->sales as $sale)
                    <tr>
                        <td>{{ $sale->drug->name }}</td>
                        <td class="col-qty">{{ $sale->quantity }}</td>
                        <td class="col-price">
                            {{ number_format($sale->selling_price, 0) }}
                            {{ optional($receipt->settings->firstWhere('key','currency_symbol'))->value ?? '' }}
                        </td>
                        <td class="col-total">
                            {{ number_format($sale->total_amount, 0) }}
                            {{ optional($receipt->settings->firstWhere('key','currency_symbol'))->value ?? '' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals -->
        <table class="totals">
            <tr>
                <td>Total Units:</td>
                <td style="text-align:right">{{ $receipt->units_sold }}</td>
            </tr>
            <tr>
                <td>Discount:</td>
                <td style="text-align:right">
                    {{ number_format($receipt->total_discount, 0) }}
                    {{ optional($receipt->settings->firstWhere('key','currency_symbol'))->value ?? '' }}
                </td>
            </tr>
            <tr>
                <td>Tax:</td>
                <td style="text-align:right">
                    {{ number_format($receipt->total_tax, 0) }}
                    {{ optional($receipt->settings->firstWhere('key','currency_symbol'))->value ?? '' }}
                </td>
            </tr>
            <tr>
                <td>Grand Total:</td>
                <td style="text-align:right">
                    {{ number_format($receipt->total_amount, 0) }}
                    {{ optional($receipt->settings->firstWhere('key','currency_symbol'))->value ?? '' }}
                </td>
            </tr>
        </table>

        <!-- Footer -->
        <div class="footer">
            <div>
                {{ optional($receipt->settings->firstWhere('key','receipt_footer'))->value ?? 'Thank you for your business!' }}
            </div>
            <div>Powered by VETSTOCK — MANAGER</div>
        </div>
    </div>
</body>
</html>
