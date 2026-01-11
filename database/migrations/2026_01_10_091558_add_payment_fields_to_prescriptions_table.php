<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('prescriptions', function (Blueprint $table): void {
            $table->string('receipt_no', 40)->nullable()->unique()->after('status');

            $table->unsignedBigInteger('total_amount')->default(0)->after('receipt_no');

            $table->string('payment_method', 30)->nullable()->after('total_amount');
            $table->unsignedBigInteger('cash_received')->nullable()->after('payment_method');
            $table->unsignedBigInteger('change_amount')->nullable()->after('cash_received');

            $table->dateTime('paid_at')->nullable()->after('change_amount');
            $table->foreignId('paid_by')->nullable()->constrained('users')->nullOnDelete()->after('paid_at');
        });
    }

    public function down(): void
    {
        Schema::table('prescriptions', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('paid_by');
            $table->dropColumn([
                'receipt_no',
                'total_amount',
                'payment_method',
                'cash_received',
                'change_amount',
                'paid_at',
            ]);
        });
    }
};
