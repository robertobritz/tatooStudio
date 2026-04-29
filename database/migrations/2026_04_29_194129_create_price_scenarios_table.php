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
        Schema::create('price_scenarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('profit_margin_id')->constrained()->restrictOnDelete();
            $table->tinyInteger('scenario_number');
            $table->decimal('direct_material_cost', 10, 2)->default(0);
            $table->decimal('direct_labor_cost', 10, 2)->default(0);
            $table->decimal('fixed_expense_pct', 5, 4)->default(0);
            $table->decimal('fixed_expense_value', 10, 2)->default(0);
            $table->decimal('variable_taxes_pct', 5, 4)->default(0);
            $table->decimal('variable_taxes_value', 10, 2)->default(0);
            $table->decimal('profit_margin_pct', 5, 2)->default(0);
            $table->decimal('profit_margin_value', 10, 2)->default(0);
            $table->decimal('sale_price', 10, 2)->default(0);
            $table->timestamp('calculated_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('price_scenarios');
    }
};
