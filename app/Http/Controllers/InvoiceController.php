<?php

namespace App\Http\Controllers;

use App\Traits\Invoice;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Validation\Validator;

class InvoiceController extends Controller
{
    use Invoice;

    /**
     * Display the invoice creation view.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('invoice.create');
    }

    /**
     * Generate an invoice PDF based on the provided request data.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     * @throws \Exception
     */
    public function generate(Request $request)
    {
        $request->validate($this->getValidationRules());
        $data = $request->all();
        try {
            $invoiceData = $this->prepareInvoiceData($data);
            $pdf = Pdf::loadView('invoice.pdf-template', $invoiceData);

            return $pdf->download('invoice_' . $data['invoice_number'] . '.pdf');
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error generating invoice: ' . $e->getMessage()
            ], 500);
        }
    }
    
}
