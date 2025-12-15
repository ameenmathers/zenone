<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('forecasts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->date('stock_out_date')->nullable();
            $table->integer('recommended_quantity');
            $table->decimal('potential_savings', 10, 2)->default(0);
            $table->decimal('daily_average_usage', 10, 2);
            $table->integer('days_until_stockout')->nullable();
            $table->enum('urgency', ['low', 'medium', 'high', 'critical'])->default('low');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('forecasts');
    }
};
