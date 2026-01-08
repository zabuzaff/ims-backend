<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class InvoiceApiController extends BaseApiController
{
    public function index(Request $request)
    {
        DB::beginTransaction();
        try {
            $perPage = (int) $request->input('per_page', 10);
            if ($perPage <= 0) {
                $perPage = 10;
            }

            $paginator = Invoice::with('customer')->orderByDesc('id')->paginate($perPage);

            DB::commit();
            return $this->success([
                'items' => $paginator->items(),
                'total' => $paginator->total(),
            ], 'Invoices fetched successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error('An error occurred while fetching invoices: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        DB::beginTransaction();
        try {
            $data = Invoice::with(['customer', 'invoiceItems'])->findOrFail($id);

            DB::commit();
            return $this->success($data, 'Invoice fetched successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error('An error occurred while fetching the invoice: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $validator = Validator::make($request->all(), [
                'customer_id' => 'required|exists:customers,id',
                'invoice_no' => 'required|string|max:255',
                'invoice_date' => 'required|date',
                'lines' => 'nullable|array',
                'lines.*.product_name' => 'required_with:lines|string|max:255',
                'lines.*.quantity' => 'required_with:lines|numeric|min:0',
                'lines.*.price' => 'required_with:lines|numeric|min:0',
            ]);

            if ($validator->fails()) {
                return $this->error('Validation failed.', 422, $validator->errors());
            }

            $lines = $request->input('lines', []);
            $totalAmount = $request->input('total_amount', 0);

            if (is_array($lines) && count($lines) > 0) {
                $totalAmount = collect($lines)->reduce(function ($sum, $line) {
                    $quantity = isset($line['quantity']) ? (float) $line['quantity'] : 0;
                    $price = isset($line['price']) ? (float) $line['price'] : 0;
                    return $sum + ($quantity * $price);
                }, 0);
            }

            $data = Invoice::create([
                'customer_id' => $request->input('customer_id'),
                'invoice_no' => $request->input('invoice_no'),
                'invoice_date' => $request->input('invoice_date'),
                'total_amount' => $totalAmount,
            ]);

            if (is_array($lines) && count($lines) > 0) {
                foreach ($lines as $line) {
                    $quantity = isset($line['quantity']) ? (float) $line['quantity'] : 0;
                    $price = isset($line['price']) ? (float) $line['price'] : 0;
                    $data->invoiceItems()->create([
                        'product_name' => $line['product_name'] ?? '',
                        'quantity' => $quantity,
                        'price' => $price,
                        'line_total' => $quantity * $price,
                    ]);
                }
            }

            $data->load(['customer', 'invoiceItems']);

            DB::commit();
            return $this->success($data, 'Invoice successfully created.');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error('An error occurred while creating the invoice: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $validator = Validator::make($request->all(), [
                'customer_id' => 'required|exists:customers,id',
                'invoice_no' => 'required|string|max:255',
                'invoice_date' => 'required|date',
                'lines' => 'nullable|array',
                'lines.*.product_name' => 'required_with:lines|string|max:255',
                'lines.*.quantity' => 'required_with:lines|numeric|min:0',
                'lines.*.price' => 'required_with:lines|numeric|min:0',
            ]);

            if ($validator->fails()) {
                return $this->error('Validation failed.', 422, $validator->errors());
            }

            $data = Invoice::findOrFail($id);
            $lines = $request->input('lines', []);
            $totalAmount = $request->input('total_amount', $data->total_amount ?? 0);

            if (is_array($lines) && count($lines) > 0) {
                $totalAmount = collect($lines)->reduce(function ($sum, $line) {
                    $quantity = isset($line['quantity']) ? (float) $line['quantity'] : 0;
                    $price = isset($line['price']) ? (float) $line['price'] : 0;
                    return $sum + ($quantity * $price);
                }, 0);
            }

            $data->update([
                'customer_id' => $request->input('customer_id'),
                'invoice_no' => $request->input('invoice_no'),
                'invoice_date' => $request->input('invoice_date'),
                'total_amount' => $totalAmount,
            ]);

            if (is_array($lines)) {
                $data->invoiceItems()->delete();
                foreach ($lines as $line) {
                    $quantity = isset($line['quantity']) ? (float) $line['quantity'] : 0;
                    $price = isset($line['price']) ? (float) $line['price'] : 0;
                    $data->invoiceItems()->create([
                        'product_name' => $line['product_name'] ?? '',
                        'quantity' => $quantity,
                        'price' => $price,
                        'line_total' => $quantity * $price,
                    ]);
                }
            }

            $data->load(['customer', 'invoiceItems']);

            DB::commit();
            return $this->success($data, 'Invoice successfully updated.');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error('An error occurred while updating the invoice: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            Invoice::findOrFail($id)->delete();

            DB::commit();
            return $this->success([], 'Invoice successfully deleted.');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error('An error occurred while deleting the invoice: ' . $e->getMessage());
        }
    }
}
