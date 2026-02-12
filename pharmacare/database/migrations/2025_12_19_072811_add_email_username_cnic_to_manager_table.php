<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('manager', function (Blueprint $table) {
            $table->string('Email');
            $table->string('Username');
            $table->string('Cnic');
        });
    }

    public function down(): void
    {
        Schema::table('manager', function (Blueprint $table) {
            $table->dropColumn(['Email', 'Username', 'Cnic']);
        });
    }
};