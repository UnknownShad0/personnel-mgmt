<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('serial_number')->unique();
            $table->string('rank');
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->date('date_of_birth')->nullable();
            $table->string('unit');
            $table->enum('status', ['Active', 'AWOL', 'Retired', 'Discharged', 'KIA'])->default('Active');
            $table->timestamps();

            $table->index('unit');
            $table->index('status');
            $table->index('rank');
            $table->index(['last_name', 'first_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
