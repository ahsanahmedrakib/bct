<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('icons')) {
            Schema::create('icons', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('image');
                $table->boolean('seed')->default(false);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('domain_hosting_plans') && ! Schema::hasColumn('domain_hosting_plans', 'icon_id')) {
            Schema::table('domain_hosting_plans', function (Blueprint $table) {
                $table->foreignId('icon_id')->nullable()->constrained('icons')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('domain_hosting_plans') && Schema::hasColumn('domain_hosting_plans', 'icon_id')) {
            Schema::table('domain_hosting_plans', function (Blueprint $table) {
                $table->dropConstrainedForeignId('icon_id');
            });
        }

        Schema::dropIfExists('icons');
    }
};
