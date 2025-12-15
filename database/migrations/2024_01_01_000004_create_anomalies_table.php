<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anomalies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('usage_record_id')->constrained()->cascadeOnDelete();
            $table->date('detected_date');
            $table->integer('expected_usage');
            $table->integer('actual_usage');
            $table->decimal('deviation_percentage', 8, 2);
            $table->enum('type', ['spike', 'drop'])->default('spike');
            $table->boolean('acknowledged')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anomalies');
    }
};
