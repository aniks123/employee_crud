<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint; // Dapat naa ni sa taas
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Usba ang "Table" ngadto sa "Blueprint"
        Schema::create('employees', function (Blueprint $table) { 
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('position');
            $table->decimal('salary', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};