<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('master_items', 'foto')) {
            Schema::table('master_items', function (Blueprint $table) {
                $table->string('foto')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('master_items', 'foto')) {
            Schema::table('master_items', function (Blueprint $table) {
                $table->dropColumn('foto');
            });
        }
    }
};
