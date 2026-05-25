<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // Tampilkan daftar semua customers
    public function index()
    {
        $customers = Customer::all();
        return view('customers.index', compact('customers'));
    }

    // Simpan customer baru ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|unique:customers',
            'name' => 'required',
            'email' => 'required|email|unique:customers',
            'address' => 'required',
            'status' => 'required|in:Active,Inactive',
        ]);

        Customer::create($validated);
        
        return redirect()->route('customers.index')->with('success', 'Customer berhasil ditambahkan');
    }

    // Update status customer
    public function updateStatus(Request $request, Customer $customer)
    {
        $status = $request->input('status');
        $customer->update(['status' => $status]);
        
        return redirect()->route('customers.index')->with('success', 'Status customer berhasil diubah');
    }

    // Update customer
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'customer_id' => 'required|unique:customers,customer_id,' . $customer->id,
            'name' => 'required',
            'email' => 'required|email|unique:customers,email,' . $customer->id,
            'address' => 'required',
            'status' => 'required|in:Active,Inactive',
        ]);

        $customer->update($validated);
        
        return redirect()->route('customers.index')->with('success', 'Customer berhasil diupdate');
    }

    // Hapus customer
    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer berhasil dihapus');
    }
}
