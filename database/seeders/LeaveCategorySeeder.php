<?php

namespace Database\Seeders;

use App\Models\LeaveCategory;
use Illuminate\Database\Seeder;

class LeaveCategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['name' => 'Cuti', 'requires_attachment' => false],
            ['name' => 'Sakit', 'requires_attachment' => true],
            ['name' => 'Dinas Luar', 'requires_attachment' => false],
        ] as $category) {
            LeaveCategory::firstOrCreate(['name' => $category['name']], $category);
        }
    }
}
