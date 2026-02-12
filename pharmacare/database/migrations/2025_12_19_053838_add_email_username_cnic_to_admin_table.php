<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('admin', function (Blueprint $table) {
        $table->string('Email')->after('Full_name');
        $table->string('Username')->after('Email');
        $table->string('Cnic')->after('Username');
    });
}

public function down(): void
{
    Schema::table('admin', function (Blueprint $table) {
        $table->dropColumn(['Email', 'Username', 'Cnic']);
    });
}

};
