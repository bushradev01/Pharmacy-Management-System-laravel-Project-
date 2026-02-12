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
    Schema::create('pharmacist', function (Blueprint $table) {
        $table->id();
        $table->string('Full_name');
        $table->string('License_number');
        $table->string('Gender');
        $table->string('Cnic');
        $table->string('Phone_number');
        $table->string('Email');
        $table->string('Address');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pharmacists');
    }
};
