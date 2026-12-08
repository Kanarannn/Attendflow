# AttendFlow - Sistem Informasi Rekapitulasi Kehadiran, Perizinan, dan Kegiatan Pengganti Dosen/Tendik

**AttendFlow** adalah sistem informasi berbasis web yang dirancang untuk memusatkan pengelolaan presensi harian (*fingerprint* CSV), pencatatan presensi kegiatan internal, pengajuan cuti/izin, penjadwalan kegiatan atau perkuliahan pengganti, serta rekapitulasi kehadiran dosen dan tenaga kependidikan (tendik) di tingkat Program Studi.

## Tujuan

* Memudahkan dosen dan tendik mengajukan perizinan ketidakhadiran (cuti tahunan, izin sakit, dinas luar) beserta unggahan dokumen pendukung dan rencana kegiatan pengganti secara daring.
* Memangkas alur birokrasi persetujuan sehingga pengajuan dari dosen/tendik langsung ditinjau dan diputuskan secara digital oleh Ketua Program Studi (Kaprodi).
* Mempermudah Admin/Operator Program Studi dalam mengimpor log presensi mesin *fingerprint* (CSV), mencatat presensi kegiatan internal prodi, serta menyusun rekapitulasi kehadiran bulanan terpadu.
* Menyediakan papan informasi publik (*Guest*) bagi mahasiswa dan sivitas akademika terkait status kehadiran dosen hari ini, jadwal kuliah pengganti, serta pengumuman resmi prodi.

## Peran Pengguna & Fitur Utama

1. **Guest (Halaman Publik / Mahasiswa)**
   * Melihat papan ketersediaan dosen hari ini (Hadir, Cuti Tahunan, Izin Sakit, Dinas Luar).
   * Memantau jadwal perkuliahan atau kegiatan pengganti.
   * Membaca pengumuman resmi program studi.

2. **Dosen / Tendik**
   * Melihat ringkasan sisa kuota cuti tahunan dan riwayat pengajuan pribadi.
   * Mengajukan permohonan cuti tahunan, izin sakit, atau dinas luar disertai unggahan lampiran (surat dokter/surat tugas).
   * Mencatat rencana kegiatan atau perkuliahan pengganti selama masa ketidakhadiran.

3. **Ketua Program Studi (Kaprodi)**
   * Meninjau antrean pengajuan izin/cuti yang masuk langsung dari dosen/tendik beserta lampiran berkas dan rencana kuliah pengganti.
   * Memberikan keputusan persetujuan digital atau penolakan/revisi dengan catatan.
   * Memantau laporan rekapitulasi kehadiran program studi.

4. **Admin / Operator Program Studi**
   * Mengelola data master pegawai (dosen & tendik) dan kategori perizinan.
   * Mengimpor data log presensi harian dari file CSV mesin *fingerprint*.
   * Mencatat presensi kegiatan/rapat internal program studi.
   * Mengelola pengumuman publik dan mencetak/mengekspor rekapitulasi kehadiran bulanan terpadu.

## Tangkapan Layar (Screenshots)

### 1. Halaman Publik (Guest)
Menampilkan papan ketersediaan dosen hari ini, filter pencarian mata kuliah/dosen, jadwal kuliah pengganti, dan pengumuman resmi program studi.
![Halaman Publik Guest](docs/screenshots/01-guest-board.png)

### 2. Dashboard & Pengajuan Izin (Dosen / Tendik)
Menampilkan sisa kuota cuti tahunan, riwayat pengajuan, serta formulir pengajuan izin beserta unggahan lampiran dan kegiatan pengganti.
![Dashboard Dosen](docs/screenshots/02-dosen-dashboard.png)
![Form Pengajuan Izin](docs/screenshots/03-dosen-form-izin.png)

### 3. Persetujuan Digital (Kaprodi)
Antrean peninjauan pengajuan ketidakhadiran lengkap dengan pratinjau dokumen lampiran, jadwal pengganti, dan tombol keputusan digital.
![Persetujuan Kaprodi](docs/screenshots/04-kaprodi-approval.png)

### 4. Impor CSV & Rekapitulasi Bulanan (Admin Prodi)
Halaman impor log presensi mesin *fingerprint* (CSV), pencatatan presensi kegiatan internal, dan tabel rekapitulasi kehadiran bulanan terpadu.
![Impor CSV Admin](docs/screenshots/05-admin-import-csv.png)
![Rekapitulasi Bulanan Admin](docs/screenshots/06-admin-rekap-bulanan.png)

## Teknologi yang Digunakan

* **Backend:** PHP 8.2+, Laravel (11 / 12)
* **Frontend:** Blade Template, Tailwind CSS, JavaScript
* **Database:** MySQL / MariaDB

## Struktur Proyek

```text
attendflow/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Guest/
│   │   │   │   └── PublicBoardController.php
│   │   │   ├── Dosen/
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── LeaveRequestController.php
│   │   │   │   └── ReplacementActivityController.php
│   │   │   ├── Kaprodi/
│   │   │   │   ├── ApprovalController.php
│   │   │   │   └── ReportController.php
│   │   │   └── Admin/
│   │   │       ├── EmployeeController.php
│   │   │       ├── LeaveCategoryController.php
│   │   │       ├── AttendanceImportController.php
│   │   │       ├── ProdiEventController.php
│   │   │       ├── AnnouncementController.php
│   │   │       └── MonthlyRecapController.php
│   │   └── Middleware/
│   │       └── CheckRole.php
│   └── Models/
│       ├── User.php
│       ├── LeaveCategory.php
│       ├── LeaveRequest.php
│       ├── ReplacementActivity.php
│       ├── AttendanceLog.php
│       ├── ProdiEvent.php
│       ├── EventAttendance.php
│       └── Announcement.php
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 2026_11_25_000001_create_leave_categories_table.php
│   │   ├── 2026_11_25_000002_create_leave_requests_table.php
│   │   ├── 2026_11_25_000003_create_replacement_activities_table.php
│   │   ├── 2026_11_25_000004_create_attendance_logs_table.php
│   │   ├── 2026_11_25_000005_create_prodi_events_table.php
│   │   ├── 2026_11_25_000006_create_event_attendances_table.php
│   │   └── 2026_11_25_000007_create_announcements_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── UserSeeder.php
│       └── LeaveCategorySeeder.php
├── docs/
│   └── screenshots/
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php
│       │   └── guest.blade.php
│       ├── guest/
│       │   └── index.blade.php
│       ├── dosen/
│       │   ├── dashboard.blade.php
│       │   └── leaves/
│       │       ├── index.blade.php
│       │       ├── create.blade.php
│       │       └── edit.blade.php
│       ├── kaprodi/
│       │   ├── approvals/
│       │   │   ├── index.blade.php
│       │   │   └── show.blade.php
│       │   └── reports/
│       │       └── index.blade.php
│       └── admin/
│           ├── employees/
│           ├── categories/
│           ├── attendances/
│           │   ├── index.blade.php
│           │   └── import.blade.php
│           ├── events/
│           ├── announcements/
│           └── recap/
│               └── index.blade.php
├── routes/
│   └── web.php
└── storage/
    └── app/public/
        └── lampiran_izin/