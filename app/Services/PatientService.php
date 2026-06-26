<?php
// app/Services/PatientService.php

namespace App\Services;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PatientService
{
    public function store(array $data): Patient
    {
        return DB::transaction(function () use ($data) {
            // Buat user akun pasien jika belum ada
            $user = null;
            if (!empty($data['email'])) {
                $user = User::create([
                    'name'     => $data['nama'],
                    'email'    => $data['email'],
                    'phone'    => $data['phone'] ?? null,
                    'password' => Hash::make($data['phone'] ?? 'password123'),
                ]);
                $user->assignRole('pasien');
            }

            $noRm = Patient::generateNoRm();

            $patient = Patient::create([
                ...$data,
                'user_id' => $user?->id,
                'no_rm'   => $noRm,
            ]);

            // Upload foto
            if (!empty($data['foto'])) {
                $path = $data['foto']->store("patients/{$patient->id}", 'public');
                $patient->update(['foto' => $path]);
            }

            // Generate QR Code
            $qrPath = "qrcodes/{$patient->id}.svg";
            Storage::disk('public')->put(
                $qrPath,
                QrCode::format('svg')->size(200)->generate($patient->no_rm)
            );
            $patient->update(['qr_code' => $qrPath]);

            return $patient;
        });
    }

    public function update(Patient $patient, array $data): Patient
    {
        return DB::transaction(function () use ($patient, $data) {
            if (!empty($data['email'])) {
                if ($patient->user) {
                    $patient->user->update([
                        'name'  => $data['nama'] ?? $patient->user->name,
                        'email' => $data['email'],
                        'phone' => $data['phone'] ?? $patient->user->phone,
                    ]);
                } else {
                    $user = User::create([
                        'name'     => $data['nama'] ?? $patient->nama,
                        'email'    => $data['email'],
                        'phone'    => $data['phone'] ?? null,
                        'password' => Hash::make($data['phone'] ?? 'password123'),
                    ]);
                    $user->assignRole('pasien');
                    $patient->update(['user_id' => $user->id]);
                }
            } elseif ($patient->user) {
                $patient->user->update([
                    'name'  => $data['nama'] ?? $patient->user->name,
                    'phone' => $data['phone'] ?? $patient->user->phone,
                ]);
            }

        if (!empty($data['foto']) && is_object($data['foto'])) {
            if ($patient->foto) {
                Storage::disk('public')->delete($patient->foto);
            }
            $data['foto'] = $data['foto']->store("patients/{$patient->id}", 'public');
        }

            $patient->update($data);
            return $patient->fresh();
        });
    }
}
