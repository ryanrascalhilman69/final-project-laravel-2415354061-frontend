@extends('layouts.app')

@section('content')
<div x-data="{ openModal: false }" class="max-w-6xl mx-auto">
    
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-semibold text-slate-800">Customers</h1>
        <button @click="openModal = true" class="bg-[#2D3748] text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-slate-700 transition flex items-center gap-2 shadow-sm">
            <i class="fa-solid fa-plus text-xs"></i> Add Data
        </button>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100 text-slate-400 text-xs uppercase font-semibold tracking-wider">
                    <th class="py-4 px-6">Customer ID</th>
                    <th class="py-4 px-6">Customer Name</th>
                    <th class="py-4 px-6">Email</th>
                    <th class="py-4 px-6">Address</th>
                    <th class="py-4 px-6">Status</th>
                    <th class="py-4 px-6 text-center">Action</th>
                </tr>
            </thead>
            <tbody class="text-sm text-slate-600 divide-y divide-slate-50">
                @if($customers->isEmpty())
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-400">
                            No customer data available. Click "Add Data" to add one.
                        </td>
                    </tr>
                @else
                    @foreach($customers as $customer)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-4 px-6 font-medium text-slate-500">{{ $customer->customer_id }}</td>
                            <td class="py-4 px-6 text-slate-800 font-medium">{{ $customer->name }}</td>
                            <td class="py-4 px-6">{{ $customer->email }}</td>
                            <td class="py-4 px-6">{{ $customer->address }}</td>
                            <td class="py-4 px-6">
                                @if(strtolower($customer->status) == 'active')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-600 border border-emerald-100">Active</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-rose-50 text-rose-600 border border-rose-100">Inactive</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-center">
                                <div x-data="{ dropdownOpen: false }" class="relative inline-block text-left">
                                    <button @click="dropdownOpen = !dropdownOpen" @click.away="dropdownOpen = false" class="text-slate-400 hover:text-slate-600 p-1 transition">
                                        <i class="fa-solid fa-bars"></i>
                                    </button>
                                    <div x-show="dropdownOpen" x-transition class="absolute right-0 mt-2 w-40 bg-white rounded-xl shadow-xl border border-slate-100 z-50 py-1" style="display: none;">
                                        
                                        {{-- Tugas 1: Pembatasan Action Status Customer --}}
                                        @if(strtolower($customer->status) !== 'active')
                                            <a href="#" class="flex items-center gap-2 px-4 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50">
                                                <i class="fa-solid fa-key text-slate-400"></i> Active
                                            </a>
                                        @endif

                                        @if(strtolower($customer->status) !== 'inactive')
                                            <a href="#" class="flex items-center gap-2 px-4 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50">
                                                <i class="fa-solid fa-ban text-slate-400"></i> Deactivate
                                            </a>
                                        @endif

                                        <a href="#" class="flex items-center gap-2 px-4 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50">
                                            <i class="fa-solid fa-pen text-slate-400"></i> Edit
                                        </a>
                                        <a href="#" class="flex items-center gap-2 px-4 py-2 text-xs font-medium text-rose-600 hover:bg-rose-50 border-t border-slate-50">
                                            <i class="fa-solid fa-trash"></i> Delete
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>

    <div x-show="openModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4 z-50" 
         style="display: none;">
        @include('components.modal-add')
    </div>
</div>
@endsection