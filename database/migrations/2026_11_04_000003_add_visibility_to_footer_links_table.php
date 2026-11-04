<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('footer_links', function (Blueprint $table) {
            $table->string('menu_key')->nullable()->after('section');
            $table->boolean('is_visible')->default(true)->after('url');
        });
    }

    public function down(): void
    {
        Schema::table('footer_links', function (Blueprint $table) {
            $table->dropColumn(['menu_key', 'is_visible']);
        });
    }
};
