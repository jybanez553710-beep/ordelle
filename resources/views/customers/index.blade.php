@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <p class="text-[11px] font-bold text-[#F06292] tracking-widest uppercase mb-1.5">Workspace</p>
        <h1 class="text-[32px] font-bold text-[#4A244A] font-serif-custom mb-1">Customer Directory</h1>
        <p class="text-[14px] text-[#8D758B]">Manage your client list and review their purchase history.</p>
    </div>
    
    <!-- Only STAFF/CLERK can add a customer -->
    @if(auth()->user()->role === 'clerk')
        <a href="/customers/create" class="bg-[#F06292] hover:bg-[#D81B60] text-white px-5 py-2.5 rounded-xl text-[13px] font-bold transition shadow-[0_4px_12px_rgba(240,98,146,0.25)] flex items-center">
            <i class="fa-solid fa-plus mr-2 text-[12px]"></i> Add Customer
        </a>
    @endif
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6 font-bold text-sm border border-green-200">{{ session('success') }}</div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-[#FCE4EC] overflow-hidden">
    <!-- Search Bar -->
    <div class="p-5 border-b border-[#FCE4EC] bg-white">
        <form action="/customers" method="GET" class="flex items-center bg-[#FFF5F8] rounded-xl px-4 py-2 w-full md:w-[350px] border border-[#FCE4EC]">
            <i class="fa-solid fa-magnifying-glass text-[#8D758B] mr-2 text-[14px]"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search customer name..." class="bg-transparent border-none outline-none text-[13px] w-full text-[#4A244A] placeholder-[#8D758B]">
            <button type="submit" class="hidden">Search</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left whitespace-nowrap">
            <thead>
                <tr class="text-[10px] uppercase text-[#8D758B] border-b border-[#FCE4EC] tracking-widest bg-white">
                    <th class="py-4 px-6 font-bold">Customer Name</th>
                    <th class="py-4 px-6 font-bold">Email Address</th>
                    <th class="py-4 px-6 font-bold">Phone Number</th>
                    <th class="py-4 px-6 font-bold text-center">Total Orders</th>
                    <th class="py-4 px-6 font-bold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="text-[13px] text-[#4A244A]">
                @forelse($customers as $customer)
                <tr class="border-b border-[#FCE4EC]/50 hover:bg-[#FFF5F8] transition">
                    <td class="py-4 px-6 flex items-center">
                        <div class="w-8 h-8 bg-[#FCE4EC] text-[#F06292] rounded-full flex items-center justify-center font-bold text-[11px] mr-3">
                            {{ substr($customer->name, 0, 2) }}
                        </div>
                        <span class="font-bold">{{ $customer->name }}</span>
                    </td>
                    <td class="py-4 px-6 text-[#8D758B]">{{ $customer->email }}</td>
                    <td class="py-4 px-6 text-[#8D758B]">{{ $customer->phone }}</td>
                    <td class="py-4 px-6 text-center">
                        <span class="px-3 py-1 bg-[#FCE4EC] text-[#F06292] text-[11px] font-bold rounded-full">
                            {{ $customer->total_orders }}
                        </span>
                    </td>
                    <td class="py-4 px-6 text-right">
                        <!-- Only STAFF/CLERK can edit a customer -->
                        @if(auth()->user()->role === 'clerk')
                            <a href="/customers/{{ $customer->id }}/edit" class="inline-block bg-[#FFF5F8] hover:bg-[#FCE4EC] text-[#F06292] px-3 py-1.5 rounded-lg text-[11px] font-bold transition border border-[#FCE4EC]">Edit</a>
                        @else
                            <span class="text-gray-400 text-[11px] italic font-medium pr-2">View Only</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-8 text-[#8D758B] text-sm">No customers found matching your search.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    {{ $customers->links() }}
</div>
@endsection