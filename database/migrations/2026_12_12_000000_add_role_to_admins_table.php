<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->enum('role', ['superadmin', 'admin'])->default('admin')->after('email');
        });

        $firstAdminId = DB::table('admins')->orderBy('id')->value('id');

        if ($firstAdminId) {
            DB::table('admins')->where('id', $firstAdminId)->update(['role' => 'superadmin']);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
