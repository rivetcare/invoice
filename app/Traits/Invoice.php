<?php

namespace App\Traits;

use Carbon\Carbon;

trait Invoice
{
    protected $countryNames = [
        "AT" => "Austria",
        "BE" => "Belgium",
        "BG" => "Bulgaria",
        "HR" => "Croatia",
        "CY" => "Cyprus",
        "CZ" => "Czech Republic",
        "DK" => "Denmark",
        "EE" => "Estonia",
        "FI" => "Finland",
        "FR" => "France",
        "DE" => "Germany",
        "GR" => "Greece",
        "HU" => "Hungary",
        "IE" => "Ireland",
        "IT" => "Italy",
        "LV" => "Latvia",
        "LT" => "Lithuania",
        "LU" => "Luxembourg",
        "MT" => "Malta",
        "NL" => "Netherlands",
        "PL" => "Poland",
        "PT" => "Portugal",
        "RO" => "Romania",
        "SK" => "Slovakia",
        "SI" => "Slovenia",
        "ES" => "Spain",
        "SE" => "Sweden",
    ];

    /**
     * Return the country name for a given ISO 3166-1 alpha-2 country code.
     *
     * @param string $code The ISO 3166-1 alpha-2 country code
     * @return string The country name, or the code if it is not found
     */
    public function getCountryName(string $code): string
    {
        return $this->countryNames[$code] ?? $code;
    }

    /**
     * Get validation rules for invoice generation
     */
    public function getValidationRules(): array
    {
        return [
            'company_name'     => 'required|string|max:255',
            'address'          => 'required|string|max:500',
            'postal_code'      => 'required|string|max:20',
            'country'          => 'required|string|max:2',
            'purchase_credit'  => 'required|numeric|min:0',
            'bonus_credit'     => 'required|numeric|min:0',
            'price_per_credit' => 'required|numeric|min:0',
            'vat_rate'         => 'required|numeric|min:0|max:100',
            'invoice_date'     => 'required|date',
            'invoice_number'   => 'required|string|max:50',
            'account_name'     => 'required|string|max:255',
            'sort_code'        => 'required|string|regex:/^\\d{2}-\\d{2}-\\d{2}$/',
            'account_number'   => 'required|string|regex:/^\\d{8}$/',
        ];
    }

    /**
     * Prepare invoice data for generation
     *
     * @param array $data The validated and filtered request data
     *
     * @return array The prepared invoice data
     */
    public function prepareInvoiceData($data)
    {
        $totalCredits = $data['purchase_credit'] + $data['bonus_credit'];
        $subtotal = $data['purchase_credit'] * $data['price_per_credit'];
        $vatRate = $data['vat_rate'];
        $vatTotal = ($subtotal * $vatRate) / 100;
        $total = $subtotal + $vatTotal;
        // $companyLogo =  public_path('care-staff.png');

        $invoiceData = [
            'company_name' => $data['company_name'],
            'address' => $data['address'],
            'postal_code' => $data['postal_code'],
            'country' => $this->getCountryName($data['country']),
            'invoice_number' => $data['invoice_number'],
            'invoice_date' => Carbon::parse($data['invoice_date'])->format('d M Y'),
            'purchase_credit' => $data['purchase_credit'],
            'bonus_credit' => $data['bonus_credit'],
            'total_credits' => $totalCredits,
            'price_per_credit' => $data['price_per_credit'],
            'subtotal' => $subtotal,
            'vat_rate' => $vatRate,
            'vat_total' => $vatTotal,
            'total' => $total,
            'account_name' => $data['account_name'],
            'sort_code' => $data['sort_code'],
            'account_number' => $data['account_number'],
            // 'company_logo' => $companyLogo
        ];
        return $invoiceData;
    }
}
