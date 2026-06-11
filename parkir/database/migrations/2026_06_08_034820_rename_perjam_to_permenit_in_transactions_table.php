<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->renameColumn('perjam_pertama', 'permenit_pertama');
            $table->renameColumn('perjam_berikutnya', 'permenit_berikutnya');
            $table->renameColumn('total_jam', 'total_menit');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->renameColumn('permenit_pertama', 'perjam_pertama');
            $table->renameColumn('permenit_berikutnya', 'perjam_berikutnya');
            $table->renameColumn('total_menit', 'total_jam');
        });
    }
};
