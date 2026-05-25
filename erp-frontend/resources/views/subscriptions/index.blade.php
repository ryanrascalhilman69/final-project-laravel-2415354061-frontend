@extends('layouts.app')

@section('content')
<div x-data="{ openModal: false }" class="max-w-6xl mx-auto">
    
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-semibold text-slate-800">Subscriptions</h1>
        <button @click="openModal = true" class="bg-[#2D3748] text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-slate-700 transition flex items-center gap-2 shadow-sm">
            <i class="fa-solid fa-plus text-xs"></i> Add Data
        </button>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100 text-slate-400 text-xs uppercase font-semibold tracking-wider">
                    <th class="py-4 px-6">Customer Name</th>
                    <th class="py-4 px-6">Services</th>
                    <th class="py-4 px-6">Services Period</th>
                    <th class="py-4 px-6">Status</th>
                    <!-- <th class="py-4 px-6 text-center">Action</th> -->
                </tr>
            </thead>
            <tbody class="text-sm text-slate-600 divide-y divide-slate-50">
                @forelse($subscriptions as $sub)
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="py-4 px-6 text-slate-800 font-medium">{{ $sub->customer->name }}</td>
                    <td class="py-4 px-6">{{ $sub->service->name }}</td>
                    <td class="py-4 px-6">{{ date('d M Y', strtotime($sub->start_date)) }} - {{ date('d M Y', strtotime($sub->end_date)) }}</td>
                    <td class="py-4 px-6">
                        @php
                            $statusClasses = [
                                'Active' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                'Trial' => 'bg-amber-50 text-amber-600 border-amber-100',
                                'Isolir' => 'bg-rose-50 text-rose-600 border-rose-100',
                                'Dismantle' => 'bg-slate-100 text-slate-600 border-slate-200'
                            ];
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $statusClasses[$sub->status] ?? 'bg-slate-50 text-slate-600 border-slate-100' }}">{{ $sub->status }}</span>
                    </td>
                    <!-- <td class="py-4 px-6 text-center">
                        <div x-data="{ dropdownOpen: false }" class="relative inline-block text-left">
                            <button @click="dropdownOpen = !dropdownOpen" @click.away="dropdownOpen = false" class="text-slate-400 hover:text-slate-600 p-1 transition">
                                <i class="fa-solid fa-bars"></i>
                            </button>
                            <div x-show="dropdownOpen" x-transition class="absolute right-0 mt-2 w-44 bg-white rounded-xl shadow-xl border border-slate-100 z-50 py-1" style="display: none;">
                                
                                {{-- Tugas 2: Pembatasan Action Status Subscription --}}
                                @if($sub->status === 'Dismantle')
                                    {{-- Aturan A: Jika status Dismantle, tidak bisa diubah ke status lain --}}
                                    <div class="px-4 py-2 text-xs text-slate-400 italic text-left">No actions available</div>
                                @else
                                    {{-- Aturan B: Hanya tampilkan menu status yang tidak sama dengan status saat ini --}}
                                    @foreach(['Active', 'Trial', 'Isolir', 'Dismantle'] as $status)
                                        @if($sub->status !== $status)
                                            <form action="{{ route('subscriptions.updateStatus', $sub) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="{{ $status }}">
                                                <button type="submit" class="w-full text-left flex items-center gap-2 px-4 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50">
                                                    @if($status === 'Active')
                                                        <i class="fa-solid fa-key text-slate-400"></i> Active
                                                    @elseif($status === 'Trial')
                                                        <i class="fa-solid fa-hourglass-half text-slate-400"></i> Trial
                                                    @elseif($status === 'Isolir')
                                                        <i class="fa-solid fa-circle-dot text-slate-400"></i> Isolir
                                                    @else
                                                        <i class="fa-solid fa-circle-xmark text-slate-400"></i> Dismantle
                                                    @endif
                                                </button>
                                            </form>
                                        @endif
                                    @endforeach
                                @endif

                                <form action="{{ route('subscriptions.destroy', $sub) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Apakah Anda yakin?')" class="w-full text-left flex items-center gap-2 px-4 py-2 text-xs font-medium text-rose-600 hover:bg-rose-50 border-t border-slate-50"><i class="fa-solid fa-trash"></i> Delete</button>
                                </form>
                            </div>
                        </div>
                    </td> -->
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-8 px-6 text-center text-slate-500">Tidak ada data subscription</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div x-show="openModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4 z-50" style="display: none;">
        <div class="bg-white rounded-2xl w-full max-w-lg shadow-xl border border-slate-100 p-6">
            <h3 class="text-xl font-bold text-slate-800 text-center mb-6">Add Subscription</h3>
            
            @if ($errors->any())
                <div class="mb-6 p-4 bg-rose-50 border border-rose-200 rounded-xl">
                    <ul class="text-sm text-rose-600 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form action="{{ route('subscriptions.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Customer</label>
                    <div class="relative">
                        <select name="customer_id" class="w-full px-4 py-3 bg-[#F8FAFC] border border-slate-200 rounded-xl text-sm text-slate-600 focus:outline-none focus:border-slate-400 transition appearance-none @error('customer_id') border-rose-500 @enderror">
                            <option value="">Select Customer</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Service</label>
                    <div class="relative">
                        <select name="service_id" class="w-full px-4 py-3 bg-[#F8FAFC] border border-slate-200 rounded-xl text-sm text-slate-600 focus:outline-none focus:border-slate-400 transition appearance-none @error('service_id') border-rose-500 @enderror">
                            <option value="">Select Service</option>
                            @foreach($services as $service)
                                <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>{{ $service->name }}</option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 mb-1.5">Start Date</label>
                        <input type="date" name="start_date" value="{{ old('start_date') }}" class="w-full px-4 py-3 bg-[#F8FAFC] border border-slate-200 rounded-xl text-sm text-slate-600 focus:outline-none focus:border-slate-400 transition @error('start_date') border-rose-500 @enderror">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 mb-1.5">End Date</label>
                        <input type="date" name="end_date" value="{{ old('end_date') }}" class="w-full px-4 py-3 bg-[#F8FAFC] border border-slate-200 rounded-xl text-sm text-slate-600 focus:outline-none focus:border-slate-400 transition @error('end_date') border-rose-500 @enderror">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Status</label>
                    <div class="relative">
                        <select name="status" class="w-full px-4 py-3 bg-[#F8FAFC] border border-slate-200 rounded-xl text-sm text-slate-600 focus:outline-none focus:border-slate-400 transition appearance-none @error('status') border-rose-500 @enderror">
                            <option value="">Select Status</option>
                            <option value="Active" {{ old('status') === 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="Trial" {{ old('status') === 'Trial' ? 'selected' : '' }}>Trial</option>
                            <option value="Isolir" {{ old('status') === 'Isolir' ? 'selected' : '' }}>Isolir</option>
                            <option value="Dismantle" {{ old('status') === 'Dismantle' ? 'selected' : '' }}>Dismantle</option>
                        </select>
                        <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" @click="openModal = false" class="px-5 py-2.5 border border-slate-200 rounded-xl text-sm font-medium text-slate-600 hover:bg-slate-50 transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-[#2D3748] text-white rounded-xl text-sm font-medium hover:bg-slate-700 transition">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection