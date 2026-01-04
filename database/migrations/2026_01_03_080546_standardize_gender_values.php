<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Standardize athlete gender values to Putra/Putri
        DB::table('athletes')->where('gender', 'male')->update(['gender' => 'Putra']);
        DB::table('athletes')->where('gender', 'female')->update(['gender' => 'Putri']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverse standardization
        DB::table('athletes')->where('gender', 'Putra')->update(['gender' => 'male']);
        DB::table('athletes')->where('gender', 'Putri')->update(['gender' => 'female']);
    }
};
