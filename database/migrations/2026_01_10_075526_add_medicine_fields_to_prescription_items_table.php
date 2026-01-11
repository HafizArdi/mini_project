<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('prescription_items', function (Blueprint $table): void {
            $table->string('medicine_id', 60)->after('id');
            $table->unsignedInteger('unit_price')->default(0)->after('medicine_id');
            $table->string('drug_name')->nullable()->change();

            $table->index(['medicine_id']);
        });

        Schema::table('prescription_items', function (Blueprint $table): void {
            $table->foreign('medicine_id')->references('id')->on('medicines')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('prescription_items', function (Blueprint $table): void {
            $table->dropForeign(['medicine_id']);
            $table->dropIndex(['medicine_id']);
            $table->dropColumn(['medicine_id', 'unit_price']);
            $table->string('drug_name')->nullable(false)->change();
        });
    }
};
