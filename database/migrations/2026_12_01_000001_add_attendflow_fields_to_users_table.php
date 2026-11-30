<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('dosen')->index();
            $table->string('employee_number')->nullable()->unique();
            $table->string('department')->nullable();
            $table->string('phone', 30)->nullable();
            $table->boolean('is_active')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['employee_number']);
            $table->dropIndex(['role']);
            $table->dropColumn(['role', 'employee_number', 'department', 'phone', 'is_active']);
        });
    }
};
