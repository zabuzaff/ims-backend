<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;


class CustomerApiController extends BaseApiController
{
    public function index(Request $request)
    {
        DB::beginTransaction();
        try {
            $perPage = (int) $request->input('per_page', 10);
            if ($perPage <= 0) {
                $perPage = 10;
            }

            $paginator = Customer::orderByDesc('id')->paginate($perPage);

            DB::commit();
            return $this->success([
                'items' => $paginator->items(),
                'total' => $paginator->total(),
            ], 'Customers fetched successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error('An error occurred while fetching customers: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        DB::beginTransaction();
        try {
            $data = Customer::findOrFail($id);

            DB::commit();
            return $this->success($data, 'Customer fetched successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error('An error occurred while fetching the customer: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'nullable|email|max:255',
                'phone' => 'nullable|string|max:50',
                'address' => 'nullable|string|max:255',
            ]);

            if ($validator->fails()) {
                return $this->error('Validation failed.', 422, $validator->errors());
            }

            $data = Customer::create($request->only(['name', 'email', 'phone', 'address']));

            DB::commit();
            return $this->success($data, 'Customer successfully created.');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error('An error occurred while creating the customer: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'nullable|email|max:255',
                'phone' => 'nullable|string|max:50',
                'address' => 'nullable|string|max:255',
            ]);

            if ($validator->fails()) {
                return $this->error('Validation failed.', 422, $validator->errors());
            }

            $data = Customer::findOrFail($id);
            $data->update($request->only(['name', 'email', 'phone', 'address']));

            DB::commit();
            return $this->success($data, 'Customer successfully updated.');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error('An error occurred while updating the customer: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            Customer::findOrFail($id)->delete();

            DB::commit();
            return $this->success([], 'Customer successfully deleted.');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error('An error occurred while deleting the customer: ' . $e->getMessage());
        }
    }
}
