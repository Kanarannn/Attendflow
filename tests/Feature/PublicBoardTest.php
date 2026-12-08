<?php

namespace Tests\Feature;

use App\Models\AttendanceLog;
use App\Models\LeaveCategory;
use App\Models\LeaveRequest;
use App\Models\ReplacementActivity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicBoardTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_board_shows_only_confirmed_attendance_and_approved_leave(): void
    {
        $today = now()->toDateString();
        $present = User::factory()->create(['name' => 'Dina Hadir', 'role' => 'dosen']);
        AttendanceLog::create([
            'user_id' => $present->id,
            'attendance_date' => $today,
            'status' => 'hadir',
        ]);

        $onLeave = User::factory()->create(['name' => 'Rani Izin', 'role' => 'dosen']);
        $category = LeaveCategory::create([
            'name' => 'Izin Sakit',
            'requires_attachment' => false,
            'is_active' => true,
        ]);
        $approvedLeave = LeaveRequest::create([
            'user_id' => $onLeave->id,
            'leave_category_id' => $category->id,
            'start_date' => $today,
            'end_date' => $today,
            'reason' => 'Informasi privat yang tidak boleh tampil.',
            'status' => 'disetujui',
        ]);
        ReplacementActivity::create([
            'leave_request_id' => $approvedLeave->id,
            'course_name' => 'Basis Data',
            'activity_date' => now()->addDays(2)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '11:00',
            'location' => 'Ruang 2',
        ]);
        ReplacementActivity::create([
            'leave_request_id' => $approvedLeave->id,
            'course_name' => 'Kelas yang sudah lewat',
            'activity_date' => now()->subDays(2)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '11:00',
        ]);

        $pending = User::factory()->create(['name' => 'Tono Menunggu', 'role' => 'dosen']);
        $pendingCategory = LeaveCategory::create([
            'name' => 'Dinas Luar',
            'requires_attachment' => false,
            'is_active' => true,
        ]);
        LeaveRequest::create([
            'user_id' => $pending->id,
            'leave_category_id' => $pendingCategory->id,
            'start_date' => $today,
            'end_date' => $today,
            'reason' => 'Masih menunggu keputusan.',
            'status' => 'menunggu_kaprodi',
        ]);
        User::factory()->create(['name' => 'Admin Internal', 'role' => 'admin']);
        User::factory()->create(['name' => 'Pegawai Nonaktif', 'role' => 'dosen', 'is_active' => false]);

        $this->get(route('guest.index'))
            ->assertOk()
            ->assertSeeText('Dina Hadir')
            ->assertSeeText('Hadir')
            ->assertSeeText('Rani Izin')
            ->assertSeeText('Izin Sakit')
            ->assertSeeText('Basis Data')
            ->assertDontSeeText('Kelas yang sudah lewat')
            ->assertDontSeeText('Dinas Luar')
            ->assertSeeText('Belum tercatat')
            ->assertDontSeeText('Informasi privat yang tidak boleh tampil.')
            ->assertDontSeeText('Admin Internal')
            ->assertDontSeeText('Pegawai Nonaktif');
    }

    public function test_public_board_filters_lecturers_by_search_and_status(): void
    {
        $today = now()->toDateString();
        $lecturer = User::factory()->create(['name' => 'Rani Izin', 'role' => 'dosen']);
        $category = LeaveCategory::create([
            'name' => 'Izin Sakit',
            'requires_attachment' => false,
            'is_active' => true,
        ]);
        $leave = LeaveRequest::create([
            'user_id' => $lecturer->id,
            'leave_category_id' => $category->id,
            'start_date' => $today,
            'end_date' => $today,
            'reason' => 'Sakit.',
            'status' => 'disetujui',
        ]);
        ReplacementActivity::create([
            'leave_request_id' => $leave->id,
            'course_name' => 'Basis Data',
            'activity_date' => now()->addDays(2)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '11:00',
            'location' => 'Ruang 2',
        ]);
        User::factory()->create(['name' => 'Dina Hadir', 'role' => 'dosen']);

        $this->get(route('guest.index', ['search' => 'Basis Data', 'status' => 'Izin Sakit']))
            ->assertOk()
            ->assertSeeText('Rani Izin')
            ->assertDontSeeText('Dina Hadir');
    }
}
