<?php

namespace App\Http\Controllers;

use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Invoice;

class InvoiceItemApiController extends BaseApiController
{
    public function index()
    {
        DB::beginTransaction();
        try {
            $data = InvoiceItem::all();

            DB::commit();
            return $this->success($data, 'InvoiceItems fetched successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error('An error occurred while fetching invoice_items: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        DB::beginTransaction();
        try {
            $data = InvoiceItem::findOrFail($id);

            DB::commit();
            return $this->success($data, 'InvoiceItem fetched successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error('An error occurred while fetching the invoice_item: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $data = InvoiceItem::create($request->all());

            DB::commit();
            return $this->success($data, 'InvoiceItem successfully created.');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error('An error occurred while creating the invoice_item: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $data = InvoiceItem::findOrFail($id);
            $data->update($request->all());

            DB::commit();
            return $this->success($data, 'InvoiceItem successfully updated.');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error('An error occurred while updating the invoice_item: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            InvoiceItem::findOrFail($id)->delete();

            DB::commit();
            return $this->success([], 'InvoiceItem successfully deleted.');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error('An error occurred while deleting the invoice_item: ' . $e->getMessage());
        }
    }
}
