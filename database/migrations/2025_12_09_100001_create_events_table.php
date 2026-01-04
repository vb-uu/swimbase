<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ... bagian atas sama
    Schema::create('events', function (Blueprint $table) {
    $table->id();
    $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
    
    $table->string('code')->default('EVENT'); // Event code
    $table->string('name');
    $table->string('slug')->nullable(); // Keep for future use
    $table->string('location');
    $table->dateTime('start_date');
    $table->dateTime('end_date');
    
    $table->foreignId('organizer_id')->constrained('admins')->onDelete('cascade');
    
    $table->string('status')->default('upcoming');
    $table->text('description')->nullable();
    $table->timestamps();
    });

    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};