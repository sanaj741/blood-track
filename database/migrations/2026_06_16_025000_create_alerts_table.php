<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('refrigerator_id')->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->text('message');
            $table->timestamp('triggered_at');
            $table->timestamp('resolved_at')->nullable();
            $table->boolean('is_resolved')->default(false);
            $table->timestamps();

            $table->index('is_resolved');
            $table->index('refrigerator_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alerts');
    }
};
