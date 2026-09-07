<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Create colleges table
        Schema::create('colleges', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Add college_id to departments table
        Schema::table('departments', function (Blueprint $table) {
            $table->foreignId('college_id')->nullable()->after('id')->constrained('colleges')->nullOnDelete();
        });

        // 3. Add college_id and update role enum on users table
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('college_id')->nullable()->after('department_id')->constrained('colleges')->nullOnDelete();
        });

        // Modify role column (MySQL enum)
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('system_admin', 'dean', 'department_head', 'instructor', 'student') NOT NULL DEFAULT 'student'");
        
        // Update any existing 'admin' roles to 'system_admin'
        DB::table('users')->where('role', 'admin')->update(['role' => 'system_admin']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'instructor', 'student') NOT NULL DEFAULT 'student'");

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['college_id']);
            $table->dropColumn('college_id');
        });

        Schema::table('departments', function (Blueprint $table) {
            $table->dropForeign(['college_id']);
            $table->dropColumn('college_id');
        });

        Schema::dropIfExists('colleges');
    }
};
