<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\Customer;
use App\Models\Service;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function index()
    {
        $subscriptions = Subscription::with('customer', 'service')->get();
        $customers = Customer::all();
        $services = Service::all();
        
        return view('subscriptions.index', compact('subscriptions', 'customers', 'services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'service_id' => 'required|exists:services,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:Active,Trial,Isolir,Dismantle',
        ]);

        Subscription::create($validated);
        
        return redirect()->route('subscriptions.index')->with('success', 'Subscription berhasil ditambahkan');
    }

    public function updateStatus(Request $request, Subscription $subscription)
    {
        $status = $request->input('status');
        $subscription->update(['status' => $status]);
        
        return redirect()->route('subscriptions.index')->with('success', 'Status subscription berhasil diubah');
    }

    public function destroy(Subscription $subscription)
    {
        $subscription->delete();
        return redirect()->route('subscriptions.index')->with('success', 'Subscription berhasil dihapus');
    }
}
