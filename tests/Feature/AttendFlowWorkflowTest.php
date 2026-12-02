<?php

namespace Tests\Feature;

use App\Models\AttendanceLog;
use App\Models\LeaveCategory;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AttendFlowWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_dosen_submits_leave_and_kaprodi_can_decide_it(): void
    {
        Storage::fake('public');
        $dosen = User::factory()->create(['role' => 'dosen']);
        $kaprodi = User::factory()->create(['role' => 'kaprodi']);
        $category = LeaveCategory::create([
            'name' => 'Sakit',
            'requires_attachment' => true,
            'is_active' => true,
        ]);

        $response = $this->actingAs($dosen)->post(route('dosen.leaves.store'), [
            'leave_category_id' => $category->id,
            'start_date' => '2026-12-02',
            'end_date' => '2026-12-03',
            'reason' => 'Istirahat sesuai anjuran dokter.',
            'attachment' => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf'),
            'replacement_activities' => [[
                'course_name' => 'Pemrograman Web',
                'activity_date' => '2026-12-05',
                'start_time' => '09:00',
                'end_time' => '11:00',
                'location' => 'Ruang 1',
                'notes' => '',
            ]],
        ]);

        $leave = LeaveRequest::firstOrFail();
        $response->assertRedirect(route('dosen.leaves.index'));
        $this->assertSame('menunggu_kaprodi', $leave->status);
        $this->assertCount(1, $leave->replacementActivities);
        Storage::disk('public')->assertExists($leave->attachment_path);

        $this->actingAs($kaprodi)->patch(route('kaprodi.approvals.update', $leave), [
            'decision' => 'disetujui',
            'approval_note' => 'Disetujui.',
        ])->assertRedirect(route('kaprodi.approvals.index'));

        $this->assertDatabaseHas('leave_requests', [
            'id' => $leave->id,
            'status' => 'disetujui',
            'approver_id' => $kaprodi->id,
            'approval_note' => 'Disetujui.',
        ]);
    }

    public function test_admin_can_import_fingerprint_attendance_csv(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employee = User::factory()->create(['role' => 'dosen', 'employee_number' => 'EMP-12']);
        $csv = UploadedFile::fake()->createWithContent(
            'fingerprint.csv',
            "employee_number,attendance_date,check_in,check_out,status\nEMP-12,2026-12-01,08:00:00,16:00:00,hadir\n",
        );

        $this->actingAs($admin)
            ->post(route('admin.attendances.store'), ['file' => $csv])
            ->assertRedirect(route('admin.attendances.index'));

        $this->assertDatabaseHas('attendance_logs', [
            'user_id' => $employee->id,
            'status' => 'hadir',
            'source' => 'fingerprint',
        ]);
        $this->assertSame(
            '2026-12-01',
            AttendanceLog::where('user_id', $employee->id)->firstOrFail()->attendance_date->toDateString(),
        );
    }
}
