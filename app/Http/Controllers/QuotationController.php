<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Quotation;
use App\Models\QuotationItem;
use Illuminate\Http\Request;

class QuotationController extends Controller
{
    public function index()
    {
        $quotations = Quotation::with('customer')->latest()->get();
        return view('quotations.index', compact('quotations'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        return view('quotations.create', compact('customers'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'customer_id' => 'required',
            'date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.item_name' => 'required|string|max:255',
            'items.*.qty' => 'required|numeric|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        // Auto-generate quotation number
        $quotationNumber = $this->generateQuotationNumber();

        $defaultTerms =
            "Payment Terms:
60% payment upon contract signing (PO) and advance payment to begin production.
30% payment after carpentry completion and before finishing stage.
10% payment after final delivery and installation inspection.

Delivery Terms:
Estimated delivery time is 50 days after PO issuance and receipt of advance payment.";



        // Create quotation
        $quotation = Quotation::create([
            'customer_id' => $request->customer_id,
            'number' => $quotationNumber,
            'date' => $request->date,
            'terms' => $defaultTerms,   // always applied
            'subtotal' => 0,
            'discount_amount' => 0,
            'tax_percent' => 0,
            'tax_amount' => 0,
            'total' => 0,
        ]);


        $subtotal = 0;

        foreach ($request->items as $item) {

            // compute item total
            $lineTotal = ($item['qty'] ?? 1) * ($item['unit_price'] ?? 0);

            // Save each item
            QuotationItem::create([
                'quotation_id' => $quotation->id,
                'item_name' => $item['item_name'] ?? null,
                'description' => $item['description'] ?? null,
                'width_cm' => $item['width_cm'] ?? null,
                'height_cm' => $item['height_cm'] ?? null,
                'depth_cm' => $item['depth_cm'] ?? null,
                'qty' => $item['qty'] ?? 1,
                'unit_price' => $item['unit_price'] ?? 0,
                'total_price' => $lineTotal,
                'color' => $item['color'] ?? null,
                'material' => $item['material'] ?? null,
            ]);

            $subtotal += $lineTotal;
        }

        // Update totals
        $quotation->update([
            'subtotal' => $subtotal,
            'total' => $subtotal, // if you want tax/discount later we can adjust
        ]);

        return redirect()->route('quotations.index')
            ->with('success', 'Quotation created successfully.');
    }


    public function show(Quotation $quotation)
    {
        $quotation->load('customer', 'items');
        return view('quotations.show', compact('quotation'));
    }
    private function generateQuotationNumber()
    {
        $year = date('Y');

        $last = Quotation::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        $next = $last ? intval(substr($last->number, -4)) + 1 : 1;

        return 'Q-' . $year . '-' . str_pad($next, 4, '0', STR_PAD_LEFT);
    }
    public function downloadPdf(Quotation $quotation)
    {
        $quotation->load('customer', 'items');

        $pdf = \PDF::loadView('quotations.pdf', [
            'quotation' => $quotation,
            'total' => $quotation->calculated_total,
        ]);

        $fileName = 'Quotation-' . $quotation->number . '.pdf';

        return $pdf->download($fileName);
    }
    public function edit(Quotation $quotation)
    {
        return view('quotations.edit', compact('quotation'));
    }

    public function update(Request $request, Quotation $quotation)
    {
        $quotation->update([
            'terms' => $request->terms,
        ]);

        return redirect()->route('quotations.show', $quotation->id)
            ->with('success', 'Quotation updated.');
    }
}
