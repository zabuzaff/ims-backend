<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use App\Models\Customer;

class InvoiceController extends Controller
{
    public function index()
    {
        $datas = Invoice::paginate();
        return view('invoice.manage', compact('datas'));
    }

    public function edit($id)
    {
        $data = Invoice::findOrFail($id);
        $customers = Customer::all();

        return view('invoice.edit', compact('data', 'customers'));
    }

    public function destroy($id)
    {
        Invoice::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }

    public function create()
    {
        $customers = Customer::all();

        return view('invoice.create', compact('customers'));
    }

    public function store(Request $request)
    {
        Invoice::create($request->all());
        return redirect()->route('invoice.index')
            ->with('success', 'Invoice Successfully Added');
    }

    public function update(Request $request, $id)
    {
        Invoice::findOrFail($id)->update($request->all());
        return redirect()->route('invoice.index')
            ->with('success', 'Invoice Successfully Updated');
    }

    public function show($id)
    {
        $data = Invoice::findOrFail($id);
        return view('invoice.show', compact('data'));
    }
}
