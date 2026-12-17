<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('coverage_areas')) {
            return;
        }

        Schema::create('coverage_areas', function (Blueprint $table) {
            $table->id();
            $table->string('region');
            $table->string('name');
            $table->boolean('seed')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coverage_areas');
    }
};
