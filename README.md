# AttendFlow - Sistem Informasi Rekapitulasi Kehadiran, Perizinan, dan Kegiatan Pengganti Dosen/Tendik

AttendFlow merupakan sistem informasi berbasis web yang dikembangkan untuk membantu pengelolaan data presensi harian (*fingerprint* CSV), pencatatan presensi kegiatan internal, pengajuan perizinan/cuti, penjadwalan kegiatan pengganti, serta rekapitulasi kehadiran dosen dan tenaga kependidikan (tendik) di tingkat program studi.

## Tujuan

Memudahkan dosen dan tendik dalam mengajukan perizinan ketidakhadiran beserta rencana kegiatan pengganti, membantu Kaprodi melakukan persetujuan secara digital, mempermudah operator program studi menyusun rekapitulasi kehadiran bulanan secara terpadu, serta menyediakan informasi ketersediaan dosen dan jadwal kuliah pengganti bagi mahasiswa.

## Fitur Utama

* Papan informasi publik ketersediaan dosen hari ini, jadwal kuliah pengganti, dan pengumuman prodi (Guest)
* Impor dan pengelolaan log presensi harian dari file CSV mesin *fingerprint*
* Pencatatan presensi kegiatan atau rapat internal program studi
* Pengajuan cuti tahunan, izin sakit, dan dinas luar beserta unggah dokumen pendukung (surat dokter/surat tugas)
* Pencatatan kegiatan atau perkuliahan pengganti selama masa ketidakhadiran
* Tinjauan dan persetujuan digital pengajuan perizinan oleh Ketua Program Studi (Kaprodi)
* Rekapitulasi kehadiran bulanan program studi secara terpadu

## Tech

* PHP
* Laravel
* Tailwind CSS
* MySQL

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