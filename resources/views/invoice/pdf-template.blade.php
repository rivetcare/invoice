<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 30px;
            color: #333;
            background: white;
        }

        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 40px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }

        .company-info {
            flex: 1;
        }

        .company-info h1 {
            margin: 0 0 10px 0;
            color: #2c5aa0;
            font-size: 32px;
            font-weight: bold;
        }

        .company-info p {
            margin: 2px 0;
            font-size: 12px;
            line-height: 1.4;
        }

        .invoice-title {
            text-align: right;
            flex: 0 0 auto;
        }

        .invoice-title h2 {
            margin: 0;
            font-size: 36px;
            color: #333;
            font-weight: normal;
        }

        .invoice-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .invoice-details {
            width: 30%;
        }

        .invoice-details p {
            margin: 2px 0;
            font-size: 14px;
        }

        .client-details {
            width: 40%;
        }

        .client-details h3 {
            margin: 7px 0 2px 0;
            font-size: 14px;
            font-weight: bold;
        }

        .client-details p {
            margin: 2px 0;
            font-size: 14px;
            line-height: 1.4;
        }

        .services-table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
        }

        .services-table th {
            background-color: #2c5aa0;
            color: white;
            padding: 12px 10px;
            text-align: left;
            font-size: 14px;
            font-weight: bold;
        }

        .services-table td {
            padding: 12px 10px;
            border-bottom: 1px solid #ddd;
            font-size: 14px;
        }

        .services-table .amount-col {
            text-align: right;
        }

        .bonus-section {
            background: #f0f8ff;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 4px solid #2c5aa0;
        }

        .bonus-section p {
            margin: 0;
            font-weight: bold;
            color: #2c5aa0;
        }

        .totals-section {
            margin-top: 30px;
            text-align: right;
        }

        .totals-section p {
            margin: 8px 0;
            font-size: 16px;
        }

        .total-final {
            font-size: 22px;
            font-weight: bold;
            color: #2c5aa0;
            border-top: 2px solid #333;
            padding-top: 10px;
            margin-top: 15px;
        }

        .footer {
            margin-top: 10px;
            border-top: 2px solid #333;
            padding-top: 20px;
        }

        .bank-details {
            background-color: #f5f5f5;
            padding: 20px;
            border-radius: 5px;
            /* margin: 20px 0; */
        }

        .bank-details h4 {
            margin: 0 0 15px 0;
            color: #2c5aa0;
            font-size: 16px;
        }

        .bank-details p {
            margin: 5px 0;
            font-size: 14px;
        }

        .website-footer {
            text-align: center;
            margin-top: 30px;
            font-size: 16px;
            color: #2c5aa0;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="invoice-container">
        <div class="header">
            <div class="company-info">
                <h1>CARE STAFF ACADEMY</h1>
                {{-- <img src="{{ $company_logo }}" alt="Care Staff Academy Logo" class="company-logo"> --}}
                <p>Basement Suite, 42-44 Bishopsgate,</p>
                <p>London, England, EC2N 4AH</p>
                <p>Tel: 03300589277</p>
                <p>Email: admin@carestaffacademy.com</p>
                <p>Web: www.carestaffacademy.com</p>
            </div>
            <div class="invoice-title">
                <h2>Invoice</h2>
            </div>
        </div>

        <div class="invoice-meta">
            <div class="invoice-details">
                <p><strong>Date:</strong> {{ $invoice_date }}</p>
                <p><strong>Number:</strong> {{ $invoice_number }}</p>
            </div>

            <div class="client-details">
                <h3 class="to-h2">To:</h3>
                <p><strong>{{ $company_name }}</strong></p>
                <p>{{ $address }}</p>
                <p>{{ $postal_code }}, {{ $country }}</p>
            </div>
        </div>

        <table class="services-table">
            <thead>
                <tr>
                    <th>SERVICE</th>
                    <th>PRICE</th>
                    <th class="amount-col">SUB TOTAL</th>
                    <th class="amount-col">VAT RATE</th>
                    <th class="amount-col">VAT</th>
                    <th class="amount-col">TOTAL</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Purchased {{ number_format($purchase_credit) }} Credits</td>
                    <td>£{{ number_format($price_per_credit, 2) }}</td>
                    <td class="amount-col">£{{ number_format($subtotal, 2) }}</td>
                    <td class="amount-col">{{ $vat_rate }}%</td>
                    <td class="amount-col">£{{ number_format($vat_total, 2) }}</td>
                    <td class="amount-col">£{{ number_format($total, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="bonus-section">
            <p>Bonus:- Additional {{ number_format($bonus_credit) }} Credits for free</p>
        </div>

        <div class="totals-section">
            <p>Subtotal: £{{ number_format($subtotal, 2) }}</p>
            <p>VAT ({{ $vat_rate }}%): £{{ number_format($vat_total, 2) }}</p>
            <p class="total-final">Total: £{{ number_format($total, 2) }}</p>
        </div>

        <div class="footer">
            <div class="bank-details">
                <h4>BANK DETAILS :-</h4>
                <p>Account Name: {{ $account_name }}</p>
                <p>Sort Code: {{ $sort_code }}</p>
                <p>Account Number: {{ $account_number }}</p>
            </div>

            <div class="website-footer">
                <p>www.carestaffacademy.com</p>
            </div>
        </div>
    </div>
</body>

</html>
