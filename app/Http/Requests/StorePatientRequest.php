<?php
// app/Http/Requests/StorePatientRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePatientRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $patient = $this->route('patient');

        return [
            'nama'                  => 'required|string|max:255',
            'nik'                   => ['nullable', 'string', 'size:16', Rule::unique('patients', 'nik')->ignore($patient?->id)],
            'tgl_lahir'             => 'required|date|before:today',
            'jenis_kelamin'         => 'required|in:P,L',
            'phone'                 => 'nullable|string|max:20',
            'email'                 => ['nullable', 'email', Rule::unique('users', 'email')->ignore($patient?->user_id)],
            'alamat'                => 'nullable|string',
            'gol_darah'             => 'nullable|in:A,B,AB,O,-',
            'no_bpjs'               => 'nullable|string|max:20',
            'is_bpjs'               => 'boolean',
            'nama_suami'            => 'nullable|string|max:255',
            'tempat_lahir'          => 'nullable|string|max:100',
            'riwayat_alergi'        => 'nullable|string',
            'riwayat_penyakit'      => 'nullable|string',
            'kontak_darurat_nama'   => 'nullable|string|max:255',
            'kontak_darurat_phone'  => 'nullable|string|max:20',
            'foto'                  => 'nullable|image|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required'    => 'Nama pasien wajib diisi.',
            'nik.size'         => 'NIK harus 16 digit.',
            'nik.unique'       => 'NIK sudah terdaftar.',
            'tgl_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'email.unique'     => 'Email sudah digunakan.',
        ];
    }
}
