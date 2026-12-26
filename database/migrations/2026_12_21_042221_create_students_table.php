<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('admission_number', 20)->unique();
            $table->string('name', 100);
            $table->string('class', 10);
            $table->string('section', 5);
            $table->date('date_of_birth');
            $table->string('guardian_name', 100)->nullable();
            $table->string('guardian_contact', 15);
            $table->string('status', 20)->default('Active');
            $table->string('photo')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};