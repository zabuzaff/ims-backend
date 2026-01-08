<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;


class CustomerController extends Controller
{
    public function index()
    {
        $datas = Customer::paginate();
        return view('customer.manage', compact('datas'));
    }

    public function edit($id)
    {
        $data = Customer::findOrFail($id);

        return view('customer.edit', compact('data'));
    }

    public function destroy($id)
    {
        Customer::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }

    public function create()
    {

        return view('customer.create');
    }

    public function store(Request $request)
    {
        Customer::create($request->all());
        return redirect()->route('customer.index')
            ->with('success', 'Customer Successfully Added');
    }

    public function update(Request $request, $id)
    {
        Customer::findOrFail($id)->update($request->all());
        return redirect()->route('customer.index')
            ->with('success', 'Customer Successfully Updated');
    }

    public function show($id)
    {
        $data = Customer::findOrFail($id);
        return view('customer.show', compact('data'));
    }
}
