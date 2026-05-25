<div @click.away="openModal = false" 
     x-transition:enter="transition ease-out duration-300 transform"
     x-transition:enter-start="opacity-0 scale-95"
     x-transition:enter-end="opacity-100 scale-100"
     x-transition:leave="transition ease-in duration-200 transform"
     x-transition:leave-start="opacity-100 scale-100"
     x-transition:leave-end="opacity-0 scale-95"
     class="bg-white rounded-[20px] w-full max-w-lg shadow-2xl p-10">
     
    <h3 class="text-[22px] font-bold text-[#2D3748] text-center mb-8">Add Customer</h3>
    
    @if ($errors->any())
        <div class="mb-6 p-4 bg-rose-50 border border-rose-200 rounded-xl">
            <ul class="text-sm text-rose-600 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form action="{{ route('customers.store') }}" method="POST" class="space-y-5">
        @csrf
        <div>
            <label class="block text-[15px] font-bold text-[#2D3748] mb-2">Customer ID</label>
            <input type="text" name="customer_id" placeholder="Enter your ID" value="{{ old('customer_id') }}"
                class="w-full px-4 py-3 bg-[#F3F4F6] border border-transparent rounded-xl text-sm placeholder-gray-400 focus:bg-white focus:border-gray-200 transition outline-none @error('customer_id') border-rose-500 @enderror">
        </div>

        <div>
            <label class="block text-[15px] font-bold text-[#2D3748] mb-2">Customer Name</label>
            <input type="text" name="name" placeholder="Enter your name" value="{{ old('name') }}"
                class="w-full px-4 py-3 bg-[#F3F4F6] border border-transparent rounded-xl text-sm placeholder-gray-400 focus:bg-white focus:border-gray-200 transition outline-none @error('name') border-rose-500 @enderror">
        </div>

        <div>
            <label class="block text-[15px] font-bold text-[#2D3748] mb-2">Email</label>
            <input type="email" name="email" placeholder="Enter your email" value="{{ old('email') }}"
                class="w-full px-4 py-3 bg-[#F3F4F6] border border-transparent rounded-xl text-sm placeholder-gray-400 focus:bg-white focus:border-gray-200 transition outline-none @error('email') border-rose-500 @enderror">
        </div>

        <div>
            <label class="block text-[15px] font-bold text-[#2D3748] mb-2">Address</label>
            <input type="text" name="address" placeholder="Enter your address" value="{{ old('address') }}"
                class="w-full px-4 py-3 bg-[#F3F4F6] border border-transparent rounded-xl text-sm placeholder-gray-400 focus:bg-white focus:border-gray-200 transition outline-none @error('address') border-rose-500 @enderror">
        </div>

        <div>
            <label class="block text-[15px] font-bold text-[#2D3748] mb-2">Status</label>
            <div class="relative">
                <select name="status" class="w-full px-4 py-3 bg-[#F3F4F6] border border-transparent rounded-xl text-sm text-gray-500 focus:bg-white focus:border-gray-200 transition appearance-none outline-none @error('status') border-rose-500 @enderror">
                    <option value="">Select Status</option>
                    <option value="Active" {{ old('status') === 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Inactive" {{ old('status') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
        </div>
        
        <div class="flex items-center justify-end gap-3 pt-6">
            <button type="button" @click="openModal = false" 
                class="px-8 py-2.5 border border-gray-300 rounded-full text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                Cancel
            </button>
            <button type="submit" 
                class="px-10 py-2.5 bg-[#2D3748] text-white rounded-full text-sm font-bold hover:bg-[#1a202c] transition shadow-md">
                Submit
            </button>
        </div>
    </form>
</div>