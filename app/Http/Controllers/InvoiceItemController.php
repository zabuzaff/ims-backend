<?php

namespace App\Http\Controllers;

use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use App\Models\Invoice;

class InvoiceItemController extends Controller
{
    public function index()
    {
        $datas = InvoiceItem::paginate();
        return view('invoice_item.manage', compact('datas'));
    }

    public function edit($id)
    {
        $data = InvoiceItem::findOrFail($id);
        $invoices = Invoice::all();

        return view('invoice_item.edit', compact('data', 'invoices'));
    }

    public function destroy($id)
    {
        InvoiceItem::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }

    public function create()
    {
        $invoices = Invoice::all();

        return view('invoice_item.create', compact('invoices'));
    }

    public function store(Request $request)
    {
        InvoiceItem::create($request->all());
        return redirect()->route('invoice_item.index')
            ->with('success', 'InvoiceItem Successfully Added');
    }

    public function update(Request $request, $id)
    {
        InvoiceItem::findOrFail($id)->update($request->all());
        return redirect()->route('invoice_item.index')
            ->with('success', 'InvoiceItem Successfully Updated');
    }

    public function show($id)
    {
        $data = InvoiceItem::findOrFail($id);
        return view('invoice_item.show', compact('data'));
    }
}
