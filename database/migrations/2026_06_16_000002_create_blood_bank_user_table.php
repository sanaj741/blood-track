<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blood_bank_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blood_bank_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['blood_bank_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blood_bank_user');
    }
};
