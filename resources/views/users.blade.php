@extends('layouts.app')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <p class="text-[11px] font-bold text-[#F06292] tracking-widest uppercase mb-1.5">Workspace</p>
        <h1 class="text-[32px] font-bold text-[#4A244A] font-serif-custom mb-1">System Users</h1>
        <p class="text-[14px] text-[#8D758B]">Manage team roles and database access privileges.</p>
    </div>
    <a href="/users/create" class="bg-[#F06292] hover:bg-[#D81B60] text-white px-5 py-2.5 rounded-xl text-[13px] font-bold transition shadow-[0_4px_12px_rgba(240,98,146,0.25)] flex items-center">
        <i class="fa-solid fa-plus mr-2 text-[12px]"></i> Add Staff
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6 font-bold text-sm border border-green-200">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-6 font-bold text-sm border border-red-200">{{ session('error') }}</div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-[#FCE4EC] overflow-hidden">
    <table class="w-full text-left whitespace-nowrap">
        <thead>
            <tr class="text-[10px] uppercase text-[#8D758B] border-b border-[#FCE4EC] tracking-widest bg-white">
                <th class="py-4 px-6 font-bold">Name</th>
                <th class="py-4 px-6 font-bold">Email Address</th>
                <th class="py-4 px-6 font-bold">Role / Privilege</th>
            </tr>
        </thead>
        <tbody class="text-[13px] text-[#4A244A]">
            @foreach($users as $user)
            <tr class="border-b border-[#FCE4EC]/50 hover:bg-[#FFF5F8] transition">
                <td class="py-4 px-6 flex items-center">
                    <div class="w-8 h-8 bg-[#FCE4EC] text-[#F06292] rounded-full flex items-center justify-center font-bold text-[11px] mr-3">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <span class="font-bold">{{ $user->name }}</span>
                </td>
                <td class="py-4 px-6 text-[#8D758B]">{{ $user->email }}</td>
                <td class="py-4 px-6">
                    @if($user->role == 'admin')
                        <span class="px-3 py-1 bg-[#FCE4EC] text-[#F06292] text-[10px] font-bold rounded uppercase tracking-wide">Administrator</span>
                    @else
                        <span class="px-3 py-1 bg-gray-100 text-gray-500 text-[10px] font-bold rounded uppercase tracking-wide">Clerk / Staff</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-4 border-t border-[#FCE4EC]">
        {{ $users->links() }}
    </div>
</div>
@endsection