@extends('layouts.admin')

@section('title', 'Log Notifikasi')
@section('page-title', 'Log Notifikasi WhatsApp')

@section('content')
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100">
        <form method="GET" class="flex flex-wrap gap-3 items-end">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Tipe</label>
                <select name="type" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none">
                    <option value="">Semua</option>
                    <option value="invoice" @selected(request('type') === 'invoice')>Invoice</option>
                    <option value="antrian" @selected(request('type') === 'antrian')>Antrian</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Status</label>
                <select name="status" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none">
                    <option value="">Semua</option>
                    <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                    <option value="sent" @selected(request('status') === 'sent')>Sent</option>
                    <option value="failed" @selected(request('status') === 'failed')>Failed</option>
                </select>
            </div>
            <button class="bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg text-sm font-medium transition">Filter</button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-left">
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Waktu</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Telepon</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Tipe</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Status</th>
                    <th class="px-5 py-3 text-xs font-medium text-gray-500 uppercase tracking-wide">Pesan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($logs as $log)
                    <tr class="hover:bg-gray-50 transition align-top">
                        <td class="px-5 py-3 text-gray-600">
                            <p>{{ $log->created_at?->format('d M Y H:i') }}</p>
                            <p class="text-xs text-gray-400">{{ $log->sent_at?->format('d M Y H:i') }}</p>
                        </td>
                        <td class="px-5 py-3 text-gray-700 font-mono text-xs">{{ $log->phone }}</td>
                        <td class="px-5 py-3 text-gray-700">{{ $log->type }}</td>
                        <td class="px-5 py-3">
                            <span class="text-xs px-2 py-1 rounded-full
                                {{ $log->status === 'sent' ? 'bg-green-50 text-green-600' : ($log->status === 'failed' ? 'bg-red-50 text-red-600' : 'bg-yellow-50 text-yellow-700') }}">
                                {{ $log->status }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-gray-700 whitespace-pre-line">{{ $log->message }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-12 text-center text-gray-400 text-sm">
                            Belum ada log.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($logs->hasPages())
        <div class="px-5 py-4 border-t border-gray-100">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection
