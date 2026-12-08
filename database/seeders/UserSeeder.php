<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $lecturers = [
            ['Adzka Dzikra Fahma', '2506533'],
            ['Aisya Shafa Fahira', '2506419'],
            ['Amelia Ananda Tirtaputri', '2510502'],
            ['Ananda Dhea Puspita', '2505674'],
            ['Angga Rendy Destara', '2511049'],
            ['Azmi Triani Putri', '2506473'],
            ['Dhafin Ziyan Ramadhan', '2505613'],
            ['Disti Nurapriliani', '2505643'],
            ['Fathia Rachma Dhiny', '2506634'],
            ['Fatihah Az Zahra El Fahmy', '2506459'],
            ['Fery Harmawan', '2505619'],
            ['Galih Stiawan', '2510029'],
            ['Jamilah Nur Zamzam', '2505668'],
            ['Khansa Lathifah Audrya', '2505578'],
            ['Mentari Febriani Saputri', '2507111'],
            ['Mohamad Thareq Hanne', '2506663'],
            ['Muhamad Zaldi Nugraha', '2505661'],
            ['Muhammad Firdaus', '2511615'],
            ['Muhammad Gabriel Venusha', '2411064'],
            ['Muhammad Hasyim Hibban', '2505617'],
            ['Muhammad Yaritsunal Firdaus', '2512437'],
            ['Muhammad Zahwan Sidqi', '2506630'],
            ['Muhamad Nazriel Purkon', '2510755'],
            ['Nazhira Nurfatriyah', '2511641'],
            ['Nisa Agustin', '2505580'],
            ['Rafli Abadissalam', '2511074'],
            ['Rayhan Ilham Rabbani', '2505584'],
            ['Revaldy Dearly Zaliandy', '2511035'],
            ['Ridwan Nur Zidan', '2505635'],
            ['Salma Nabila', '2509514'],
            ['Salsabila', '2505598'],
            ['Salwa Fadilah Subagja', '2511143'],
            ['Sheila Nur Ashariyani', '2505583'],
            ['Shohibul Ulum', '2511420'],
            ['Suhaa Athifa Khairiyah', '2507038'],
            ['Syakira Azzahra Syihabudin', '2510827'],
            ['Sylvia Amanda Salsabila', '2505636'],
            ['Tuska Pratama', '2511362'],
            ['Zulfan Luthfiansyah Alparizi', '2507149'],
        ];

        $kaprodi = [
            ['Muhammad Raditya Santosa', '2409461'],
            ['Aura Putri Kireina', '2405963'],
            ['Dewa Ahmad Septriansyah', '2401322'],
            ['Syifa Aleyda Nur Fauziyah', '2406941'],
        ];

        $accountEmails = array_map(
            static fn (array $account): string => "{$account[1]}@upi.edu",
            array_merge($lecturers, $kaprodi),
        );

        User::query()
            ->where('role', '!=', 'admin')
            ->whereNotIn('email', $accountEmails)
            ->delete();

        $lecturerPassword = Hash::make('12345');

        foreach ($lecturers as [$name, $nim]) {
            User::updateOrCreate(
                ['email' => "{$nim}@upi.edu"],
                [
                    'name' => $name,
                    'employee_number' => $nim,
                    'password' => $lecturerPassword,
                    'role' => 'dosen',
                    'is_active' => true,
                ],
            );
        }

        foreach ($kaprodi as [$name, $nim]) {
            User::updateOrCreate(
                ['email' => "{$nim}@upi.edu"],
                [
                    'name' => $name,
                    'employee_number' => $nim,
                    'password' => $lecturerPassword,
                    'role' => 'kaprodi',
                    'is_active' => true,
                ],
            );
        }

        $email = env('ATTENDFLOW_ADMIN_EMAIL');
        $password = env('ATTENDFLOW_ADMIN_PASSWORD');

        if (! $email || ! $password) {
            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Administrator',
                'password' => Hash::make($password),
                'role' => 'admin',
                'is_active' => true,
            ],
        );
    }
}
