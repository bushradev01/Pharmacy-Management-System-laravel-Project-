<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('Supplier_company_name');
            $table->string('Suplier_name');
            $table->string('Supplier_company_NTN');
            $table->string('Drug_license_number');
            $table->string('Phone_number');
            $table->string('Email');
            $table->string('Company_address');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
