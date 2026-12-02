<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminEmployeeManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_filter_employees_by_identity_and_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $target = User::factory()->create([
            'name' => 'Dina Pratama',
            'email' => 'dina@example.test',
            'employee_number' => 'EMP-204',
            'role' => 'dosen',
        ]);
        User::factory()->create([
            'name' => 'Dina Sari',
            'email' => 'sari@example.test',
            'employee_number' => 'EMP-305',
            'role' => 'kaprodi',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.employees.index', ['search' => 'EMP-204', 'role' => 'dosen']))
            ->assertOk()
            ->assertSeeText($target->name)
            ->assertDontSeeText('Dina Sari');
    }

    public function test_admin_can_create_an_employee_from_the_directory_form(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.employees.store'), [
                'name' => 'Sari Wulandari',
                'email' => 'sari.wulandari@example.test',
                'employee_number' => 'EMP-410',
                'role' => 'dosen',
                'password' => 'password-lokal',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.employees.index'));

        $employee = User::where('email', 'sari.wulandari@example.test')->firstOrFail();

        $this->assertSame('Sari Wulandari', $employee->name);
        $this->assertSame('EMP-410', $employee->employee_number);
        $this->assertTrue($employee->is_active);
        $this->assertTrue(Hash::check('password-lokal', $employee->password));
    }
}
