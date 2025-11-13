<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::paginate(15);
        return response()->json($customers);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_code' => 'required|string|max:50|unique:customers',
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20|unique:customers',
            'email' => 'nullable|email|max:100|unique:customers',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:50',
            'customer_type' => 'nullable|in:retail,wholesale,corporate',
            'tax_id' => 'nullable|string|max:50',
            'credit_limit' => 'nullable|numeric|min:0',
            'current_balance' => 'nullable|numeric',
            'loyalty_points' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $customer = Customer::create([
            'customer_code' => $request->customer_code,
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'city' => $request->city,
            'customer_type' => $request->customer_type ?? 'retail',
            'tax_id' => $request->tax_id,
            'credit_limit' => $request->credit_limit ?? 0,
            'current_balance' => $request->current_balance ?? 0,
            'loyalty_points' => $request->loyalty_points ?? 0,
            'is_active' => $request->is_active ?? true,
            'created_by' => auth()->id(),
        ]);

        return response()->json($customer, 201);
    }

    public function show(Customer $customer)
    {
        return response()->json($customer);
    }

    public function update(Request $request, Customer $customer)
    {
        $validator = Validator::make($request->all(), [
            'customer_code' => 'required|string|max:50|unique:customers,customer_code,' . $customer->id,
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20|unique:customers,phone,' . $customer->id,
            'email' => 'nullable|email|max:100|unique:customers,email,' . $customer->id,
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:50',
            'customer_type' => 'nullable|in:retail,wholesale,corporate',
            'tax_id' => 'nullable|string|max:50',
            'credit_limit' => 'nullable|numeric|min:0',
            'current_balance' => 'nullable|numeric',
            'loyalty_points' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $customer->update($request->only([
            'customer_code',
            'name',
            'phone',
            'email',
            'address',
            'city',
            'customer_type',
            'tax_id',
            'credit_limit',
            'current_balance',
            'loyalty_points',
            'is_active',
        ]));

        return response()->json($customer);
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return response()->json(null, 204);
    }
}