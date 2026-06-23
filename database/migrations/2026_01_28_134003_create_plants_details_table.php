<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('plant_details', function (Blueprint $table) {
        $table->id();
        $table->foreignId('plant_id')->constrained()->onDelete('cascade');
        $table->string('image_path'); // Path to the reference image
        $table->text('care_instructions');
        $table->string('sunlight_requirement');
        $table->string('water_frequency');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plant_details');
    }
};
