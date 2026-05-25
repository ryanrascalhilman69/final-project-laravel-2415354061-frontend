@extends('layouts.app')

@section('content')
<div x-data="{ openModal: false }" class="max-w-6xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-semibold text-slate-800">Services</h1>
        <button @click="openModal = true" class="bg-[#2D3748] text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-slate-700 transition flex items-center gap-2 shadow-sm">
            <i class="fa-solid fa-plus text-xs"></i> Add Data
        </button>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100 text-slate-400 text-xs uppercase font-semibold tracking-wider">
                    <th class="py-4 px-6">Service Name</th>
                    <th class="py-4 px-6">Price</th>
                    <th class="py-4 px-6">Status</th>
                    <th class="py-4 px-6 text-center">Action</th>
                </tr>
            </thead>
            <tbody class="text-sm text-slate-600 divide-y divide-slate-50">
                @forelse($services as $service)
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="py-4 px-6 font-medium text-slate-800">{{ $service->name }}</td>
                    <td class="py-4 px-6">Rp{{ number_format($service->price, 0, ',', '.') }}</td>
                    <td class="py-4 px-6">
                        @if($service->status === 'Active')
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
                                
                                {{-- Tugas 1: Pembatasan Perubahan Status Service --}}
                                @if($service->status === 'Active')
                                    <form action="{{ route('services.updateStatus', $service) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="Inactive">
                                        <button type="submit" class="w-full text-left flex items-center gap-2 px-4 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50"><i class="fa-solid fa-ban text-slate-400"></i> Deactivate</button>
                                    </form>
                                @else
                                    <form action="{{ route('services.updateStatus', $service) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="Active">
                                        <button type="submit" class="w-full text-left flex items-center gap-2 px-4 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50"><i class="fa-solid fa-key text-slate-400"></i> Active</button>
                                    </form>
                                @endif

                                <form action="{{ route('services.destroy', $service) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Apakah Anda yakin?')" class="w-full text-left flex items-center gap-2 px-4 py-2 text-xs font-medium text-rose-600 hover:bg-rose-50 border-t border-slate-50"><i class="fa-solid fa-trash"></i> Delete</button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-8 px-6 text-center text-slate-500">Tidak ada data service</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div x-show="openModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4 z-50" style="display: none;">
        <div class="bg-white rounded-2xl w-full max-w-lg shadow-xl border border-slate-100 p-6">
            <h3 class="text-xl font-bold text-slate-800 text-center mb-6">Add Services</h3>
            
            @if ($errors->any())
                <div class="mb-6 p-4 bg-rose-50 border border-rose-200 rounded-xl">
                    <ul class="text-sm text-rose-600 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form action="{{ route('services.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Service Name</label>
                    <input type="text" name="name" placeholder="Enter service name" value="{{ old('name') }}" class="w-full px-4 py-3 bg-[#F8FAFC] border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:border-slate-400 transition @error('name') border-rose-500 @enderror">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Price</label>
                    <input type="number" name="price" placeholder="Enter price" value="{{ old('price') }}" min="0" step="0.01" class="w-full px-4 py-3 bg-[#F8FAFC] border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:border-slate-400 transition @error('price') border-rose-500 @enderror">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-1.5">Status</label>
                    <div class="relative">
                        <select name="status" class="w-full px-4 py-3 bg-[#F8FAFC] border border-slate-200 rounded-xl text-sm text-slate-600 focus:outline-none focus:border-slate-400 transition appearance-none @error('status') border-rose-500 @enderror">
                            <option value="">Select Status</option>
                            <option value="Active" {{ old('status') === 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="Inactive" {{ old('status') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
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