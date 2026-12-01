<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('support_tickets', function (Blueprint $table) {
            if (! Schema::hasColumn('support_tickets', 'title')) {
                $table->string('title')->default('');
            }
            if (! Schema::hasColumn('support_tickets', 'category')) {
                $table->string('category')->default('otros');
            }
            if (! Schema::hasColumn('support_tickets', 'priority')) {
                $table->string('priority')->default('media');
            }
        });

        if (Schema::hasColumn('support_tickets', 'subject')) {
            DB::table('support_tickets')->where('title', '')->update(['title' => DB::raw('subject')]);
        }

        DB::table('support_tickets')->where('status', 'open')->update(['status' => 'pending']);
    }

    public function down(): void
    {
        Schema::table('support_tickets', function (Blueprint $table) {
            foreach (['title', 'category', 'priority'] as $column) {
                if (Schema::hasColumn('support_tickets', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
