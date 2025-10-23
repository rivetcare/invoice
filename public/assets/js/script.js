$(document).ready(function () {
    // Set today's date as default
    let today = new Date().toISOString().split('T')[0];
    $('#invoice_date').val(today);

    // Generate initial invoice number
    generateInvoiceNumber();

    // Initial calculation
    calculateTotal();

    // Auto-generate button click handler
    $('#generateNumber').on('click', generateInvoiceNumber);

    // Add event listeners for real-time calculation
    $('#purchase_credit, #bonus_credit, #price_per_credit, #vat_rate').on('input', calculateTotal);

    // Format sort code input
    $('#sort_code').on('input', function () {
        let value = this.value.replace(/\D/g, '');
        let formattedValue = '';
        if (value.length > 0) formattedValue += value.substring(0, 2);
        if (value.length >= 3) formattedValue += '-' + value.substring(2, 4);
        if (value.length >= 5) formattedValue += '-' + value.substring(4, 6);
        this.value = formattedValue;
    });

    // Format account number input (numbers only)
    $('#account_number').on('input', function () {
        this.value = this.value.replace(/\D/g, '').substring(0, 8);
    });
});

// Auto-generate invoice number
function generateInvoiceNumber() {
    let today = new Date();
    let year = today.getFullYear();
    let month = String(today.getMonth() + 1).padStart(2, '0');
    let day = String(today.getDate()).padStart(2, '0');
    let random = Math.floor(Math.random() * 900) + 100; // 3-digit random number

    let invoiceNumber = `INV-${year}${month}${day}-${random}`;
    $('#invoice_number').val(invoiceNumber);
}

// Real-time calculation
function calculateTotal() {
    let purchaseCredit = parseInt($('#purchase_credit').val()) || 0;
    let bonusCredit = parseInt($('#bonus_credit').val()) || 0;
    let pricePerCredit = parseFloat($('#price_per_credit').val()) || 0;
    let vatRate = parseFloat($('#vat_rate').val()) || 0;

    let subtotal = purchaseCredit * pricePerCredit;
    let vatAmount = subtotal * (vatRate / 100);
    let totalAmount = subtotal + vatAmount;

    // Update display
    $('#display_purchase_credit').text(purchaseCredit.toLocaleString());
    $('#display_bonus_credit').text(bonusCredit.toLocaleString());
    $('#display_price_per_credit').text('€' + pricePerCredit.toFixed(2));
    $('#subtotal').text('€' + subtotal.toFixed(2));
    $('#vat_amount').text('€' + vatAmount.toFixed(2));
    $('#total_amount').text('€' + totalAmount.toFixed(2));
    $('#vat_rate_display').text(vatRate);
}