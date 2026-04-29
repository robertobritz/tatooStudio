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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200);
            $table->text('description')->nullable();
            $table->foreignId('margin_scenario_1_id')->constrained('profit_margins')->restrictOnDelete();
            $table->foreignId('margin_scenario_2_id')->nullable()->constrained('profit_margins')->nullOnDelete();
            $table->foreignId('margin_scenario_3_id')->nullable()->constrained('profit_margins')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
