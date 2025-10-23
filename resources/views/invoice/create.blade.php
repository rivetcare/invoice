<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Invoice - Euro</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.0/font/bootstrap-icons.min.css"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-xl-10">
                <div class="card invoice-card border-0">
                    <div class="card-header text-center py-4">
                        <h2 class="mb-0">
                            <i class="bi bi-file-earmark-text me-3"></i>
                            Create Invoice
                        </h2>
                        <p class="mb-0 mt-2 opacity-75">Generate professional invoices in Euro</p>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('invoice.generate') }}" method="POST">
                            @csrf

                            <div class="section-card">
                                <div class="section-header">
                                    <h5 class="mb-0">
                                        <i class="bi bi-file-earmark-text me-2"></i>
                                        1. Invoice Details
                                    </h5>
                                </div>
                                <div class="section-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="invoice_date" class="form-label">
                                                <i class="bi bi-calendar3 me-1"></i>
                                                Invoice Date
                                            </label>
                                            <input type="date"
                                                class="form-control @error('invoice_date') is-invalid @enderror"
                                                id="invoice_date" name="invoice_date">
                                            @error('invoice_date')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="invoice_number" class="form-label">
                                                <i class="bi bi-hash me-1"></i>
                                                Invoice Number
                                            </label>
                                            <div class="input-group">
                                                <input type="text"
                                                    class="form-control @error('invoice_number') is-invalid @enderror"
                                                    id="invoice_number" name="invoice_number"
                                                    placeholder="INV-2024-001">
                                                <button class="btn btn-outline-secondary auto-generate-btn"
                                                    type="button" id="generateNumber">
                                                    <i class="bi bi-arrow-clockwise"></i>
                                                    Auto Generate
                                                </button>
                                                @error('invoice_number')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="section-card">
                                <div class="section-header">
                                    <h5 class="mb-0">
                                        <i class="bi bi-building me-2"></i>
                                        2. Client Details
                                    </h5>
                                </div>
                                <div class="section-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="company_name" class="form-label">
                                                <i class="bi bi-building me-1"></i>
                                                Company Name
                                            </label>
                                            <input type="text"
                                                class="form-control @error('company_name') is-invalid @enderror"
                                                id="company_name" name="company_name" placeholder="Enter company name">
                                            @error('company_name')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="country" class="form-label">
                                                <i class="bi bi-globe me-1"></i>
                                                Country
                                            </label>
                                            <select class="form-select @error('country') is-invalid @enderror"
                                                id="country" name="country">
                                                <option value="">Select Country</option>
                                                <option value="AT">Austria</option>
                                                <option value="BE">Belgium</option>
                                                <option value="BG">Bulgaria</option>
                                                <option value="HR">Croatia</option>
                                                <option value="CY">Cyprus</option>
                                                <option value="CZ">Czech Republic</option>
                                                <option value="DK">Denmark</option>
                                                <option value="EE">Estonia</option>
                                                <option value="FI">Finland</option>
                                                <option value="FR">France</option>
                                                <option value="DE">Germany</option>
                                                <option value="GR">Greece</option>
                                                <option value="HU">Hungary</option>
                                                <option value="IE">Ireland</option>
                                                <option value="IT">Italy</option>
                                                <option value="LV">Latvia</option>
                                                <option value="LT">Lithuania</option>
                                                <option value="LU">Luxembourg</option>
                                                <option value="MT">Malta</option>
                                                <option value="NL">Netherlands</option>
                                                <option value="PL">Poland</option>
                                                <option value="PT">Portugal</option>
                                                <option value="RO">Romania</option>
                                                <option value="SK">Slovakia</option>
                                                <option value="SI">Slovenia</option>
                                                <option value="ES">Spain</option>
                                                <option value="SE">Sweden</option>
                                            </select>
                                            @error('country')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-8 mb-3">
                                            <label for="address" class="form-label">
                                                <i class="bi bi-geo-alt me-1"></i>
                                                Address
                                            </label>
                                            <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3"
                                                placeholder="Enter complete address"></textarea>
                                            @error('address')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label for="postal_code" class="form-label">
                                                <i class="bi bi-mailbox me-1"></i>
                                                Postal Code
                                            </label>
                                            <input type="text"
                                                class="form-control @error('postal_code') is-invalid @enderror"
                                                id="postal_code" name="postal_code" placeholder="12345">
                                            @error('postal_code')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="section-card">
                                <div class="section-header">
                                    <h5 class="mb-0">
                                        <i class="bi bi-credit-card me-2"></i>
                                        3. Service Details
                                    </h5>
                                </div>
                                <div class="section-body">
                                    <div class="row">
                                        <div class="col-md-3 mb-3">
                                            <label for="purchase_credit" class="form-label">
                                                <i class="bi bi-cart-plus me-1"></i>
                                                Purchase Credit
                                            </label>
                                            <input type="number"
                                                class="form-control @error('purchase_credit') is-invalid @enderror"
                                                id="purchase_credit" name="purchase_credit" min="1"
                                                placeholder="100">
                                            @error('purchase_credit')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label for="bonus_credit" class="form-label">
                                                <i class="bi bi-gift me-1"></i>
                                                Bonus Credit
                                            </label>
                                            <input type="number"
                                                class="form-control @error('bonus_credit') is-invalid @enderror"
                                                id="bonus_credit" name="bonus_credit" min="0" value="0"
                                                placeholder="10">
                                            @error('bonus_credit')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label for="price_per_credit" class="form-label">
                                                <i class="bi bi-currency-euro me-1"></i>
                                                Price per Credit
                                            </label>
                                            <div class="input-group @error('price_per_credit') is-invalid @enderror">
                                                <span class="input-group-text">€</span>
                                                <input type="number"
                                                    class="form-control @error('price_per_credit') is-invalid @enderror"
                                                    id="price_per_credit" name="price_per_credit" step="0.01"
                                                    min="0" placeholder="1.99">
                                                @error('price_per_credit')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label for="vat_rate" class="form-label">
                                                <i class="bi bi-percent me-1"></i>
                                                VAT Rate (%)
                                            </label>
                                            <div class="input-group @error('vat_rate') is-invalid @enderror">
                                                <input type="number"
                                                    class="form-control @error('vat_rate') is-invalid @enderror"
                                                    id="vat_rate" name="vat_rate" value="20" min="0"
                                                    max="100">
                                                <span class="input-group-text">%</span>
                                                @error('vat_rate')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                            <div class="form-text">
                                                <i class="bi bi-info-circle me-1"></i>
                                                Standard EU VAT rate is 20%
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="section-card">
                                <div class="section-header">
                                    <h5 class="mb-0">
                                        <i class="bi bi-bank me-2"></i>
                                        4. Bank Details for Payment
                                    </h5>
                                </div>
                                <div class="section-body">
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label for="account_name" class="form-label">
                                                <i class="bi bi-person-badge me-1"></i>
                                                Account Name
                                            </label>
                                            <input type="text"
                                                class="form-control @error('account_name') is-invalid @enderror"
                                                id="account_name" name="account_name"
                                                placeholder="Account holder name">
                                            @error('account_name')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="sort_code" class="form-label">
                                                <i class="bi bi-diagram-3 me-1"></i>
                                                Sort Code
                                            </label>
                                            <input type="text"
                                                class="form-control @error('sort_code') is-invalid @enderror"
                                                id="sort_code" name="sort_code" placeholder="12-34-56"
                                                pattern="[0-9]{2}-[0-9]{2}-[0-9]{2}">
                                            <div class="form-text">
                                                <i class="bi bi-info-circle me-1"></i>
                                                Format: XX-XX-XX
                                            </div>
                                            @error('sort_code')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="account_number" class="form-label">
                                                <i class="bi bi-credit-card-2-front me-1"></i>
                                                Account Number
                                            </label>
                                            <input type="text"
                                                class="form-control @error('account_number') is-invalid @enderror"
                                                id="account_number" name="account_number" placeholder="12345678"
                                                pattern="[0-9]{8}" maxlength="8">
                                            <div class="form-text">
                                                <i class="bi bi-info-circle me-1"></i>
                                                8-digit account number
                                            </div>
                                            @error('account_number')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="calculation-card mb-4">
                                <h5 class="mb-3">
                                    <i class="bi bi-calculator me-2"></i>
                                    5. Calculation Summary
                                </h5>
                                <div class="calc-row">
                                    <span>Purchase Credits:</span>
                                    <strong id="display_purchase_credit">0</strong>
                                </div>
                                <div class="calc-row">
                                    <span>Bonus Credits:</span>
                                    <strong id="display_bonus_credit">0</strong>
                                </div>
                                <div class="calc-row">
                                    <span>Price per Credit:</span>
                                    <strong id="display_price_per_credit">€0.00</strong>
                                </div>
                                <div class="calc-row">
                                    <span>Subtotal:</span>
                                    <strong id="subtotal">€0.00</strong>
                                </div>
                                <div class="calc-row">
                                    <span>VAT (<span id="vat_rate_display">20</span>%):</span>
                                    <strong id="vat_amount">€0.00</strong>
                                </div>
                                <div class="calc-row">
                                    <span>Total Amount:</span>
                                    <strong id="total_amount">€0.00</strong>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-file-earmark-pdf me-2"></i>
                                    Generate Invoice
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="card-footer text-center bg-light border-0 rounded-bottom">
                        <small class="text-muted">
                            <i class="bi bi-shield-check me-1"></i>
                            Your invoice will be generated securely in Euro currency
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('assets/js/script.js') }}"></script>
</body>
</html>
