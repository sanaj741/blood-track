<?php

use App\Enums\BloodBagStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blood_bags', function (Blueprint $table) {
            $table->id();
            $table->foreignId('refrigerator_id')->constrained()->cascadeOnDelete();
            $table->string('bag_number')->unique();
            $table->string('blood_group', 10);
            $table->string('donor_name');
            $table->date('collection_date');
            $table->date('expiry_date');
            $table->unsignedInteger('quantity_ml');
            $table->enum('status', BloodBagStatus::values());
            $table->timestamps();

            $table->index('blood_group');
            $table->index('status');
            $table->index('collection_date');
            $table->index('expiry_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blood_bags');
    }
};
