<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicine_batches', function (Blueprint $table) {
            $table->id();
            $table->string('Medicine_name');
            $table->string('Category');
            $table->string('Batch_number');
            $table->date('Expiry_date');   // ✅ date column
            $table->decimal('Purchase_price', 8, 2);
            $table->decimal('Selling_price', 8, 2);
            $table->integer('Gst_percentage');
            $table->integer('Quantity_received');
            $table->string('Status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicine_batches');
    }
};
