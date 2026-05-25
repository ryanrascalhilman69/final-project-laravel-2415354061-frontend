<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('services.index', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:Active,Inactive',
        ]);

        Service::create($validated);
        
        return redirect()->route('services.index')->with('success', 'Service berhasil ditambahkan');
    }

    public function updateStatus(Request $request, Service $service)
    {
        $status = $request->input('status');
        $service->update(['status' => $status]);
        
        return redirect()->route('services.index')->with('success', 'Status service berhasil diubah');
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:Active,Inactive',
        ]);

        $service->update($validated);
        
        return redirect()->route('services.index')->with('success', 'Service berhasil diupdate');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('services.index')->with('success', 'Service berhasil dihapus');
    }
}
