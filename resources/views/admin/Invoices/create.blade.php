@extends('layouts.admin')

@section('title', 'Invoice Baru')
@section('page-title', 'Buat Invoice')

@section('content')
@php
    $selectedPatientId = old('patient_id', $patient?->id);
    $oldItems = old('items') ?: [['nama' => '', 'qty' => 1, 'harga' => 0]];
@endphp

<div class="max-w-5xl">
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <form method="POST" action="{{ route('admin.invoices.store') }}" class="space-y-6"
              x-data="{ items: @js($oldItems), tarif: @js($tarif) }">
            @csrf

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pasien</label>
                    <select name="patient_id" required
                            onchange="if(this.value){ window.location = '{{ route('admin.invoices.create') }}?patient_id=' + this.value }"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                        <option value="">Pilih pasien</option>
                        @foreach($patients as $p)
                            <option value="{{ $p->id }}" @selected((string) $selectedPatientId === (string) $p->id)>
                                {{ $p->no_rm_formatted }} · {{ $p->nama }}
                            </option>
                        @endforeach
                    </select>
                    @if(!$patient && $selectedPatientId)
                        <p class="text-xs text-gray-400 mt-1">Pilih pasien akan memuat appointment terakhir (jika ada).</p>
                    @endif
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tautkan Appointment (opsional)</label>
                    <select name="appointment_id"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                        <option value="">-</option>
                        @foreach(($patient?->appointments ?? []) as $ap)
                            <option value="{{ $ap->id }}" @selected(old('appointment_id') == $ap->id)>
                                {{ $ap->tgl_appointment?->format('d M Y') }} {{ $ap->jam_appointment }} · {{ $ap->keperluan }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="border-t border-gray-100 pt-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-gray-800">Item Layanan</h3>
                    <button type="button"
                            class="text-sm bg-gray-100 hover:bg-gray-200 px-3 py-2 rounded-lg transition"
                            @click="items.push({ nama: '', qty: 1, harga: 0 })">
                        + Tambah Item
                    </button>
                </div>

                <div class="space-y-3">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="grid grid-cols-12 gap-3 items-end">
                            <div class="col-span-12 md:col-span-6">
                                <label class="block text-xs text-gray-500 mb-1">Layanan</label>
                                <select class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300"
                                        :name="`items[${index}][nama]`"
                                        x-model="item.nama"
                                        @change="if(tarif[item.nama]) item.harga = tarif[item.nama]">
                                    <option value="">Pilih layanan</option>
                                    <template x-for="(harga, nama) in tarif" :key="nama">
                                        <option :value="nama" x-text="nama"></option>
                                    </template>
                                    <option value="custom">Custom</option>
                                </select>
                                <template x-if="item.nama === 'custom'">
                                    <input type="text"
                                           class="mt-2 w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300"
                                           :name="`items[${index}][nama]`"
                                           placeholder="Nama layanan"
                                           @input="item.nama = $event.target.value">
                                </template>
                            </div>
                            <div class="col-span-6 md:col-span-2">
                                <label class="block text-xs text-gray-500 mb-1">Qty</label>
                                <input type="number" min="1"
                                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300"
                                       :name="`items[${index}][qty]`"
                                       x-model.number="item.qty">
                            </div>
                            <div class="col-span-6 md:col-span-3">
                                <label class="block text-xs text-gray-500 mb-1">Harga</label>
                                <input type="number" min="0"
                                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300"
                                       :name="`items[${index}][harga]`"
                                       x-model.number="item.harga">
                            </div>
                            <div class="col-span-12 md:col-span-1 flex justify-end">
                                <button type="button"
                                        class="text-sm text-red-500 hover:text-red-700"
                                        @click="items = items.filter((_, i) => i !== index)"
                                        x-show="items.length > 1">
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 border-t border-gray-100 pt-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Catatan (opsional)</label>
                    <textarea name="catatan" rows="3"
                              class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">{{ old('catatan') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Diskon (opsional)</label>
                    <input type="number" min="0" name="diskon" value="{{ old('diskon', 0) }}"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-pink-300">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('admin.invoices.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
                <button class="bg-pink-500 hover:bg-pink-600 text-white text-sm font-medium px-5 py-2 rounded-lg transition">
                    Buat Invoice
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
