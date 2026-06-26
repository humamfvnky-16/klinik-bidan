@extends('layouts.admin')
@section('title', 'Kelola User')
@section('page-title', 'Kelola User')

@section('header-actions')
    <a href="{{ route('super-admin.users.create') }}"
       class="bg-pink-500 hover:bg-pink-600 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
        + User Baru
    </a>
@endsection

@section('content')
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 text-left">
                <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase">Nama</th>
                <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase">Email</th>
                <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase">Role</th>
                <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($users as $user)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 font-medium text-gray-800">{{ $user->name }}</td>
                <td class="px-5 py-3 text-gray-500">{{ $user->email }}</td>
                <td class="px-5 py-3">
                    <span class="text-xs bg-purple-50 text-purple-600 px-2 py-1 rounded-full capitalize">
                        {{ $user->getRoleNames()->first() ?? '-' }}
                    </span>
                </td>
                <td class="px-5 py-3">
                    <span class="text-xs px-2 py-1 rounded-full {{ $user->is_active ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-500' }}">
                        {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td class="px-5 py-3 flex gap-3">
                    <a href="{{ route('super-admin.users.edit', $user) }}"
                       class="text-xs text-pink-500 hover:text-pink-700 font-medium">Edit</a>
                    <a href="{{ route('super-admin.users.show', $user) }}"
                       class="text-xs text-gray-500 hover:text-gray-700">Detail</a>
                    @if($user->id !== auth()->id())
                    <form method="POST" action="{{ route('super-admin.users.destroy', $user) }}"
                          onsubmit="return confirm('Hapus user ini?')">
                        @csrf @method('DELETE')
                        <button class="text-xs text-red-400 hover:text-red-600">Hapus</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="px-5 py-4 border-t border-gray-100">
        {{ $users->links() }}
    </div>
</div>
@endsection
