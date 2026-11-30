<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // Display all customers
    public function index()
    {
        $customers = Customer::orderBy('created_at', 'desc')->get();

        return view('customers.index', compact('customers'));
    }

    // Show the create customer form
    public function create()
    {
        return view('customers.create');
    }

    // Save a new customer
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|min:2|max:100',
            'email' => 'required|email|max:100',
            'phone' => 'required|max:20',
        ], [
            'full_name.required' => 'Customer name is required.',
            'full_name.min' => 'Customer name must be at least 2 characters.',
            'full_name.max' => 'Customer name cannot exceed 100 characters.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.max' => 'Email cannot exceed 100 characters.',
            'phone.required' => 'Phone number is required.',
            'phone.max' => 'Phone number cannot exceed 20 characters.',
        ]);

        Customer::create([
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'created_at' => now(),
        ]);

        return redirect('/customers')
            ->with('success', 'Customer added successfully.');
    }

    // Show the edit customer form
    public function edit($id)
    {
        $customer = Customer::findOrFail($id);

        return view('customers.edit', compact('customer'));
    }

    // Update an existing customer
    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        $validated = $request->validate([
            'full_name' => 'required|min:2|max:100',
            'email' => 'required|email|max:100',
            'phone' => 'required|max:20',
        ], [
            'full_name.required' => 'Customer name is required.',
            'full_name.min' => 'Customer name must be at least 2 characters.',
            'full_name.max' => 'Customer name cannot exceed 100 characters.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.max' => 'Email cannot exceed 100 characters.',
            'phone.required' => 'Phone number is required.',
            'phone.max' => 'Phone number cannot exceed 20 characters.',
        ]);

        $customer->update($validated);

        return redirect('/customers')
            ->with('success', 'Customer updated successfully.');
    }

    // Delete a customer
    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);

        if ($customer->sales()->exists()) {
            return redirect('/customers')
                ->with('error', 'This customer cannot be deleted because sales records are associated with this account.');
        }

        $customer->delete();

        return redirect('/customers')
            ->with('success', 'Customer deleted successfully.');
    }
}
