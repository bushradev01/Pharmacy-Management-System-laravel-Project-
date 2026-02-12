<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('customers_purchase_history', function (Blueprint $table) {
            $table->id();
            $table->string('Customer_name');
            $table->string('Phone_number');
            $table->string('CNIC');
            $table->string('Payment_method');
            $table->string('Medicine_bought');
            $table->integer('Quantity_bought');
            $table->decimal('Unit_price', 8, 2);
            $table->decimal('Net_amount', 8, 2);
            $table->integer('GST_percentage');
            $table->decimal('GST_amount', 8, 2);
            $table->decimal('Total_amount_paid', 8, 2);
            $table->date('Purchase_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers_purchase_history');
    }
};
