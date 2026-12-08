<?php

namespace Tests\Feature;

use App\Models\LeaveCategory;
use App\Models\LeaveRequest;
use App\Models\ReplacementActivity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicBoardTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_board_shows_replacements_approved_by_kaprodi(): void
    {
        $today = now()->toDateString();
        $lecturer = User::factory()->create(['name' => 'Rani Izin', 'role' => 'dosen']);
        $kaprodi = User::factory()->create(['role' => 'kaprodi']);
        $category = LeaveCategory::create([
            'name' => 'Izin Sakit',
            'requires_attachment' => false,
            'is_active' => true,
        ]);
        $approvedLeave = LeaveRequest::create([
            'user_id' => $lecturer->id,
            'leave_category_id' => $category->id,
            'start_date' => $today,
            'end_date' => $today,
            'reason' => 'Informasi privat yang tidak boleh tampil.',
            'status' => 'disetujui',
            'approver_id' => $kaprodi->id,
            'reviewed_at' => now(),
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

        $pendingLeave = LeaveRequest::create([
            'user_id' => $lecturer->id,
            'leave_category_id' => $category->id,
            'start_date' => $today,
            'end_date' => $today,
            'reason' => 'Masih menunggu keputusan.',
            'status' => 'menunggu_kaprodi',
        ]);
        ReplacementActivity::create([
            'leave_request_id' => $pendingLeave->id,
            'course_name' => 'Menunggu Persetujuan',
            'activity_date' => now()->addDays(3)->toDateString(),
            'start_time' => '13:00',
            'end_time' => '15:00',
        ]);

        $admin = User::factory()->create(['role' => 'admin']);
        $otherApprovedLeave = LeaveRequest::create([
            'user_id' => $lecturer->id,
            'leave_category_id' => $category->id,
            'start_date' => $today,
            'end_date' => $today,
            'reason' => 'Persetujuan dari peran lain.',
            'status' => 'disetujui',
            'approver_id' => $admin->id,
            'reviewed_at' => now(),
        ]);
        ReplacementActivity::create([
            'leave_request_id' => $otherApprovedLeave->id,
            'course_name' => 'Bukan Persetujuan Kaprodi',
            'activity_date' => now()->addDays(4)->toDateString(),
            'start_time' => '13:00',
            'end_time' => '15:00',
        ]);

        $this->get(route('guest.index'))
            ->assertOk()
            ->assertSeeText('Kelas Pengganti')
            ->assertSeeText('Basis Data')
            ->assertSeeText('Rani Izin')
            ->assertSeeText('Ruang 2')
            ->assertSeeText('Kelas yang sudah lewat')
            ->assertDontSeeText('Menunggu Persetujuan')
            ->assertDontSeeText('Bukan Persetujuan Kaprodi')
            ->assertDontSeeText('Informasi privat yang tidak boleh tampil.');
    }

    public function test_public_board_shows_an_empty_state_when_there_are_no_approved_replacements(): void
    {
        $this->get(route('guest.index'))
            ->assertOk()
            ->assertSeeText('Belum ada kelas pengganti yang disetujui Kaprodi.');
    }
}
