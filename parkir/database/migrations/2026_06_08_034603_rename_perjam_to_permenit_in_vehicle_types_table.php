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
        Schema::table('vehicle_types', function (Blueprint $table) {
            $table->renameColumn('perjam_pertama', 'permenit_pertama');
            $table->renameColumn('perjam_berikutnya', 'permenit_berikutnya');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicle_types', function (Blueprint $table) {
            $table->renameColumn('permenit_pertama', 'perjam_pertama');
            $table->renameColumn('permenit_berikutnya', 'perjam_berikutnya');
        });
    }
};
