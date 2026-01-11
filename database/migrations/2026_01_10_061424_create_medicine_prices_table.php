<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('medicine_prices', function (Blueprint $table): void {
            $table->string('id', 60)->primary();
            $table->string('medicine_id', 60);
            $table->unsignedInteger('unit_price');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->timestamps();

            $table->foreign('medicine_id')->references('id')->on('medicines')->cascadeOnDelete();
            $table->index(['medicine_id', 'start_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicine_prices');
    }
};
