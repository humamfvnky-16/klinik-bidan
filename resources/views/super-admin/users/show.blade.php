@extends('layouts.admin')

@section('title', 'Detail User')
@section('page-title', 'Detail User')

@section('header-actions')
    <a href="{{ route('super-admin.users.edit', $user) }}"
       class="bg-pink-500 hover:bg-pink-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
        Edit
    </a>
@endsection

@section('content')
<div class="max-w-3xl space-y-4">
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wider">Nama</p>
                <p class="font-medium text-gray-800">{{ $user->name }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wider">Email</p>
                <p class="text-gray-700">{{ $user->email }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wider">Telepon</p>
                <p class="text-gray-700">{{ $user->phone ?: '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wider">Role</p>
                <p class="text-gray-700">{{ $user->getRoleNames()->first() ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wider">Status</p>
                <span class="text-xs px-2 py-1 rounded-full inline-block {{ $user->is_active ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-500' }}">
                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('super-admin.users.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Kembali</a>
    </div>
</div>
@endsection
