<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        $this->dropProjectCategoryForeignKey();

        if (Schema::hasTable('project_categories')) {
            $now = now();
            $map = [];

            foreach (DB::table('project_categories')->orderBy('id')->get() as $old) {
                $existing = DB::table('categories')
                    ->where('type', 'project')
                    ->where('name', $old->title)
                    ->first();

                if ($existing) {
                    $map[$old->id] = $existing->id;

                    continue;
                }

                $base = Str::slug((string) $old->title) ?: Str::slug((string) $old->slug) ?: 'project-category';
                $slug = $base;
                $suffix = 2;

                while (DB::table('categories')->where('slug', $slug)->exists()) {
                    $slug = $base.'-'.$suffix++;
                }

                $map[$old->id] = DB::table('categories')->insertGetId([
                    'name' => $old->title,
                    'slug' => $slug,
                    'type' => 'project',
                    'seed' => $old->seed,
                    'sort_order' => $old->sort_order,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            foreach ($map as $oldId => $newId) {
                DB::table('project_items')
                    ->where('project_category_id', $oldId)
                    ->update(['project_category_id' => $newId]);
            }
        }

        Schema::table('project_items', function (Blueprint $table) {
            $table->foreign('project_category_id', 'project_items_project_category_id_foreign')
                ->references('id')
                ->on('categories')
                ->cascadeOnDelete();
        });

        Schema::dropIfExists('project_categories');
    }

    public function down(): void
    {
        $this->dropProjectCategoryForeignKey();

        if (! Schema::hasTable('project_categories')) {
            Schema::create('project_categories', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->boolean('seed')->default(false);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        $now = now();
        $map = [];

        foreach (DB::table('categories')->where('type', 'project')->orderBy('id')->get() as $category) {
            $existing = DB::table('project_categories')->where('slug', $category->slug)->first();

            if ($existing) {
                $map[$category->id] = $existing->id;

                continue;
            }

            $map[$category->id] = DB::table('project_categories')->insertGetId([
                'title' => $category->name,
                'slug' => $category->slug,
                'seed' => $category->seed,
                'sort_order' => $category->sort_order,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        foreach ($map as $oldId => $newId) {
            DB::table('project_items')
                ->where('project_category_id', $oldId)
                ->update(['project_category_id' => $newId]);
        }

        Schema::table('project_items', function (Blueprint $table) {
            $table->foreign('project_category_id', 'project_items_project_category_id_foreign')
                ->references('id')
                ->on('project_categories')
                ->cascadeOnDelete();
        });

        DB::table('categories')->where('type', 'project')->delete();
    }

    private function dropProjectCategoryForeignKey(): void
    {
        $foreignKeys = DB::select("
            SELECT k.CONSTRAINT_NAME AS name
            FROM information_schema.KEY_COLUMN_USAGE k
            INNER JOIN information_schema.TABLE_CONSTRAINTS c
                ON c.CONSTRAINT_SCHEMA = k.CONSTRAINT_SCHEMA
                AND c.CONSTRAINT_NAME = k.CONSTRAINT_NAME
                AND c.TABLE_NAME = k.TABLE_NAME
            WHERE k.TABLE_SCHEMA = DATABASE()
              AND k.TABLE_NAME = 'project_items'
              AND k.COLUMN_NAME = 'project_category_id'
              AND c.CONSTRAINT_TYPE = 'FOREIGN KEY'
        ");

        foreach ($foreignKeys as $foreignKey) {
            Schema::table('project_items', function (Blueprint $table) use ($foreignKey) {
                $table->dropForeign($foreignKey->name);
            });
        }
    }
};
