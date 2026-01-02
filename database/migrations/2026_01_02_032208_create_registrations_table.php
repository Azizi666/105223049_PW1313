<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

public function up(): void
{
    Schema::create('registrations', function (Blueprint $table) {
        $table->id();
        $table->string('full_name');
        $table->string('phone_number');
        $table->string('email');
        $table->text('home_address');
        $table->string('package_name');
        $table->text('description')->nullable();
        $table->timestamps();
    });
}

};
