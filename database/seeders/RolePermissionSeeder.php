<?php
// database/seeders/RolePermissionSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Pasien
            'patient.view', 'patient.create', 'patient.edit', 'patient.delete',
            // Examination / ANC
            'examination.view', 'examination.create', 'examination.edit',
            // Persalinan
            'delivery.view', 'delivery.create', 'delivery.edit',
            // Imunisasi
            'immunization.view', 'immunization.create', 'immunization.edit',
            // Appointment
            'appointment.view', 'appointment.create', 'appointment.edit', 'appointment.delete',
            // Antrean
            'queue.view', 'queue.manage',
            // Pembayaran
            'invoice.view', 'invoice.create', 'invoice.edit',
            'payments.view', 'payments.create',
            // Laporan
            'report.view', 'report.export',
            // User management
            'user.view', 'user.create', 'user.edit', 'user.delete',
            // System
            'audit.view', 'backup.manage', 'setting.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Super Admin — semua permission
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $superAdmin->givePermissionTo(Permission::all());

        // Admin — semua kecuali user & system management
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->givePermissionTo([
            'patient.view', 'patient.create', 'patient.edit',
            'examination.view', 'examination.create', 'examination.edit',
            'delivery.view', 'delivery.create', 'delivery.edit',
            'immunization.view', 'immunization.create', 'immunization.edit',
            'appointment.view', 'appointment.create', 'appointment.edit', 'appointment.delete',
            'queue.view', 'queue.manage',
            'invoice.view', 'invoice.create', 'invoice.edit',
            'payments.view', 'payments.create',
            'report.view', 'report.export',
        ]);

        // Pasien — view only + booking
        $pasien = Role::firstOrCreate(['name' => 'pasien']);
        $pasien->givePermissionTo([
            'appointment.view', 'appointment.create',
            'examination.view',
            'immunization.view',
            'invoice.view',
            'payments.view',
            'queue.view',
        ]);
    }
}
