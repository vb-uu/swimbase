<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('athletes', function (Blueprint $table) {
            $table->string('specialist')->nullable()->after('gender')->comment('Spesialis/gaya utama: Gaya Bebas, Gaya Punggung, Gaya Dada, Gaya Kupu-kupu');
        });
    }

    public function down(): void
    {
        Schema::table('athletes', function (Blueprint $table) {
            $table->dropColumn('specialist');
        });
    }
};
