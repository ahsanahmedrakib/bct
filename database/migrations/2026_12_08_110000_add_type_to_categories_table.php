<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('type')->default('web')->after('name')->index();
            $table->dropUnique(['name']);
            $table->unique(['type', 'name']);
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique(['type', 'name']);
            $table->unique(['name']);
            $table->dropIndex(['type']);
            $table->dropColumn('type');
        });
    }
};
