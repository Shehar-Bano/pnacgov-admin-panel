<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\InvoiceDetail;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:view invoice'])->only(['index']);
        $this->middleware(['permission:create invoice'])->only(['create']);
        $this->middleware(['permission:edit invoice'])->only(['edit']);
        $this->middleware('permission:delete invoice')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $invoices = InvoiceDetail::all();

        return view('admin.invoice.index', compact('invoices'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.invoice.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'certification_general_id' => 'required|exists:certification_generals,id',
            'price' => 'required|array|min:1',
            'price.*' => 'required|numeric|min:0',
            'description' => 'array',
            'description.*' => 'nullable|string',
        ]);

        $existingInvoice = InvoiceDetail::where('certification_general_id', $request->certification_general_id)->first();
        if ($existingInvoice) {
            return back()->with('error', 'Invoice already exists for this Application.');
        }
        // dd($existingInvoice);
        $referenceNumber = 'Pnac-' . now()->format('Y') . '-' . rand(1000, 9999);

        // Loop through all submitted items
        foreach ($request->price as $index => $price) {
            InvoiceDetail::create([
                'certification_general_id' => $request->certification_general_id,
                'price' => $price,
                'grand_total' => $request->grand_total,
                'description' => $request->description[$index],
                'invoice_no' => $referenceNumber,
            ]);
        }

        return redirect()->back()->with('success', 'Invoice Added Successsfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $invoice = InvoiceDetail::find($id);

        return view('admin.invoice.show', compact('invoice'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $invoice = InvoiceDetail::find($id);
        return view('admin.invoice.edit', compact('invoice'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // dd($request->all());
        $invoice = InvoiceDetail::find($id);
        $invoice->title = $request->title;
        $invoice->price = $request->price;
        $invoice->description = $request->description;

        $invoice->update();

        return to_route('invoice.index')->with('success', 'Invoice Updated Successsfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $invoice = InvoiceDetail::find($id);
        $invoice->delete();

        return to_route('invoice.index')->with('success', 'Invoice Deleted Successsfully');
    }


    public function downloadInvoice($id)
    {
        $invoice = InvoiceDetail::with('general.user')->findOrFail($id);
        dd($invoice);

        $pdf = Pdf::loadView('invoices.pdf', compact('invoice'))->setPaper('A4', 'portrait');

        return $pdf->download('invoice_' . $invoice->id . '.pdf');
    }
}
