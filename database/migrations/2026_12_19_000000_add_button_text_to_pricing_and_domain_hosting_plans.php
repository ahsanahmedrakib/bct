<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pricing_plans') && ! Schema::hasColumn('pricing_plans', 'button_text')) {
            Schema::table('pricing_plans', function (Blueprint $table) {
                $table->string('button_text')->nullable();
            });

            DB::table('pricing_plans')->whereNull('button_text')->update(['button_text' => 'Buy']);
        }

        if (Schema::hasTable('domain_hosting_plans') && ! Schema::hasColumn('domain_hosting_plans', 'button_text')) {
            Schema::table('domain_hosting_plans', function (Blueprint $table) {
                $table->string('button_text')->nullable();
            });

            DB::table('domain_hosting_plans')->whereNull('button_text')->update(['button_text' => 'Get Started']);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pricing_plans') && Schema::hasColumn('pricing_plans', 'button_text')) {
            Schema::table('pricing_plans', function (Blueprint $table) {
                $table->dropColumn('button_text');
            });
        }

        if (Schema::hasTable('domain_hosting_plans') && Schema::hasColumn('domain_hosting_plans', 'button_text')) {
            Schema::table('domain_hosting_plans', function (Blueprint $table) {
                $table->dropColumn('button_text');
            });
        }
    }
};
