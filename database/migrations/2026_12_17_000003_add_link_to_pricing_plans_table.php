<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('pricing_plans', 'link')) {
            return;
        }

        Schema::table('pricing_plans', function (Blueprint $table) {
            $table->string('link')->nullable()->after('features');
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('pricing_plans', 'link')) {
            return;
        }

        Schema::table('pricing_plans', function (Blueprint $table) {
            $table->dropColumn('link');
        });
    }
};
