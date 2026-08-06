<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('balitas', function (Blueprint $table) {
            $table->enum('dataset', ['training', 'testing'])
                  ->nullable()
                  ->after('status_gizi');
        });
    }

    public function down(): void
    {
        Schema::table('balitas', function (Blueprint $table) {
            $table->dropColumn('dataset');
        });
    }
};
