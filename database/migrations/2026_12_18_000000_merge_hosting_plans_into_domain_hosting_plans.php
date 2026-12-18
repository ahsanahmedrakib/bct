<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Domain and hosting now share one category group and one plans table.
        // If a hosting category has the same name as a domain category, move
        // its plans to the domain category first: the (type, name) unique
        // index would otherwise reject the type change.
        if (Schema::hasTable('hosting_plans') && Schema::hasColumn('hosting_plans', 'category_id')) {
            $hostingCategories = DB::table('categories')->where('type', 'hosting')->get();

            foreach ($hostingCategories as $hostingCategory) {
                $domainCategory = DB::table('categories')
                    ->where('type', 'domain')
                    ->where('name', $hostingCategory->name)
                    ->first();

                if ($domainCategory) {
                    DB::table('hosting_plans')
                        ->where('category_id', $hostingCategory->id)
                        ->update(['category_id' => $domainCategory->id]);

                    DB::table('categories')->where('id', $hostingCategory->id)->delete();
                }
            }
        }

        DB::table('categories')
            ->whereIn('type', ['domain', 'hosting'])
            ->update(['type' => 'domain-hosting']);

        if (Schema::hasTable('hosting_plans')) {
            $hasCategoryId = Schema::hasColumn('hosting_plans', 'category_id');

            DB::statement(
                'INSERT INTO domain_plans (category_id, name, tagline, price, price_prefix, period, features, link, featured, seed, sort_order, created_at, updated_at)
                 SELECT '.($hasCategoryId ? 'category_id' : 'NULL').', name, tagline, price, price_prefix, period, features, link, featured, seed, sort_order, created_at, updated_at
                 FROM hosting_plans'
            );

            Schema::drop('hosting_plans');
        }

        Schema::rename('domain_plans', 'domain_hosting_plans');
    }

    public function down(): void
    {
        Schema::rename('domain_hosting_plans', 'domain_plans');

        if (! Schema::hasTable('hosting_plans')) {
            Schema::create('hosting_plans', function (Blueprint $table) {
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
    }
};
