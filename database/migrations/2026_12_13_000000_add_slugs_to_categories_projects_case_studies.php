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
        Schema::table('categories', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('name');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('title');
        });

        Schema::table('case_studies', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('title');
        });

        $this->backfill('categories', 'name', 'category');
        $this->backfill('projects', 'title', 'project');
        $this->backfill('case_studies', 'title', 'case-study');

        Schema::table('categories', function (Blueprint $table) {
            $table->unique('slug');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->unique('slug');
        });

        Schema::table('case_studies', function (Blueprint $table) {
            $table->unique('slug');
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });

        Schema::table('case_studies', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }

    private function backfill(string $table, string $source, string $fallback): void
    {
        $used = [];

        foreach (DB::table($table)->orderBy('id')->get() as $row) {
            $base = Str::slug((string) ($row->{$source} ?? '')) ?: $fallback;
            $slug = $base;
            $i = 2;

            while (in_array($slug, $used, true)) {
                $slug = $base.'-'.$i++;
            }

            $used[] = $slug;

            DB::table($table)->where('id', $row->id)->update(['slug' => $slug]);
        }
    }
};
