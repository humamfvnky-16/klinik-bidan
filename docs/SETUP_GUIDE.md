# Setup Aplikasi Klinik Bidan

## 🎯 Status Proyek
Aplikasi sudah siap digunakan. Database migration dan seeder telah lengkap.

## 📋 Apa yang Sudah Selesai

✅ **Setup Infrastructure**
- Laravel 13.12.0 + Vite
- SQLite database (produ dapat ganti ke MySQL)
- Authentication & Authorization (Spatie Permission)
- Middleware untuk role checking

✅ **Database**
- 14 migrations berjalan (users, patients, appointments, invoices, etc.)
- RolePermissionSeeder: 3 role (super_admin, admin, pasien) + 20+ permissions
- UserSeeder: 3 demo user

✅ **Controllers Created**
- ExaminationController
- AppointmentController
- DeliveryController
- ImmunizationController
- PasienAppointmentController
- Plus: PatientController, InvoiceController, QueueController, ReportController, UserController, NotificationController

✅ **Models & Relations**
- User, Patient, Appointment, Invoice, Examination, Delivery, Immunization, Queue, Payments, Pregnancy, Baby, GrowthRecord, WaNotification
- Relationships dan soft deletes tersetel

✅ **Configuration Files**
- .env setup untuk SQLite + MySQL
- Fixed file structure (moving Request files, renaming Export files)

## 👥 Demo User Login

```
Email: superadmin@klinikbidan.id
Password: password123
Role: super_admin (akses total)
```

```
Email: admin@klinikbidan.id
Password: password123
Role: admin (akses admin/patient management)
```

```
Email: pasien@klinikbidan.id
Password: password123
Role: pasien (akses limited)
```

## 🚀 Cara Jalankan Aplikasi

### 1. Terminal Pertama (PHP Server)
```powershell
C:\laragon\bin\php\php-8.3.26-Win32-vs16-x64\php.exe artisan serve --host=127.0.0.1 --port=8000
```

### 2. Terminal Kedua (Vite Dev Server)
```powershell
npm run dev
```

### 3. Buka Browser
```
http://localhost:8000
```

## 📝 Catatan untuk Development

### Membuat View Templates
View belum dibuat di `resources/views/`. Sarannya:
- Fungsionalitas sudah siap (Controller + Model + Route + Permission)
- Buat Blade template di folder `resources/views/admin/`, `resources/views/pasien/`, etc.
- Gunakan Tailwind CSS (sudah terinstal) untuk styling

### Contoh Struktur View (terbuat otomatis setelah buat template):
```
resources/views/
├── admin/
│   ├── patients/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   ├── show.blade.php
│   │   └── edit.blade.php
│   ├── appointments/
│   ├── invoices/
│   ├── examinations/
│   └── ...
├── pasien/
│   ├── appointments/
│   └── ...
└── layouts/
    └── app.blade.php
```

### Testing
```powershell
C:\laragon\bin\php\php-8.3.26-Win32-vs16-x64\php.exe artisan test
```

## 🔧 Troubleshooting

**Q: "Class does not exist" error?**
- Jalankan `composer dump-autoload` setelah menambah class baru

**Q: Routes tidak muncul?**
- Cache rute: `php artisan route:clear`

**Q: Permission denied?**
- Cek file permissions di storage/ dan bootstrap/cache/

**Q: Database error?**
- Sesuaikan `.env` dengan DB credentials Anda
- Jalankan `php artisan migrate:fresh --seed` untuk reset

## 📋 Fitur Utama Aplikasi

1. **Manajemen Pasien**: Tambah, edit, hapus data pasien
2. **Pemeriksaan Kesehatan (ANC)**: Catat pemeriksaan ibu hamil
3. **Jadwal Janji Temu**: Booking appointment
4. **Antrean**: Kelola antrian pasien
5. **Persalinan & Bayi**: Catat data kelahiran
6. **Imunisasi**: Tracking imunisasi bayi
7. **Pembayaran & Invoicing**: Invoice + payment tracking (Midtrans ready)
8. **Laporan**: Export pasien, keuangan, imunisasi
9. **Notifikasi WA**: Send appointment & payment reminder (requires Fonnte API)
10. **Audit Log**: Track perubahan data

## 🔐 Security Features

- Role-based access control (RBAC) via Spatie Permission
- Permission middleware on all critical routes
- CSRF protection (except Midtrans webhook)
- Soft deletes untuk data archiving
- User activity logging (OwenIT Auditing)
- Password hashing

## 📦 Packages Installed

- **Authentication**: Laravel Breeze
- **Permission**: Spatie Permission
- **Auditing**: Owen-IT Laravel Auditing
- **Export**: Maatwebsite Excel
- **PDF**: Barryvdh DomPDF
- **QR Code**: Simple QR Code
- **Payment**: Midtrans PHP SDK
- **DataTables**: Yajra DataTables
- **Frontend**: Alpine.js, Tailwind CSS

## 🎓 Next Steps untuk Development

1. **Design Blade Templates**: Buat UI untuk semua view
2. **Add Validation Messages**: Customize form validation error messages
3. **Setup Midtrans**: Integrate payment gateway (update .env MIDTRANS_* keys)
4. **Setup WhatsApp Gateway**: Configure Fonnte API untuk notifikasi
5. **Add Tests**: Tulis unit dan feature tests
6. **Deploy**: Siapkan untuk production di server

## 📧 Support

Jika ada error atau fitur yang belum berfungsi:
1. Cek Laravel logs: `storage/logs/laravel.log`
2. Jalankan migrations: `php artisan migrate --force`
3. Seeding data: `php artisan db:seed`
4. Clear cache: `php artisan cache:clear && php artisan config:clear`
