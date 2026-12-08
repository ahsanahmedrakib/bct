<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('domain_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('name');
            $table->string('tagline')->nullable();
            $table->string('price');
            $table->string('price_prefix')->nullable()->default('From');
            $table->string('period')->nullable()->default('BDT');
            $table->json('features')->nullable();
            $table->string('link')->nullable();
            $table->boolean('featured')->default(false);
            $table->boolean('seed')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('domain_plans');
    }
};
