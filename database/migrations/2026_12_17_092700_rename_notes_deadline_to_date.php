<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('notes', 'deadline') && ! Schema::hasColumn('notes', 'date')) {
            Schema::table('notes', function (Blueprint $table) {
                $table->renameColumn('deadline', 'date');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('notes', 'date') && ! Schema::hasColumn('notes', 'deadline')) {
            Schema::table('notes', function (Blueprint $table) {
                $table->renameColumn('date', 'deadline');
            });
        }
    }
};
