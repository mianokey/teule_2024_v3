<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fund_receipts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('finance_period_id')
                ->constrained('finance_periods')
                ->restrictOnDelete();

            $table->foreignId('cost_centre_id')
                ->constrained('cost_centres')
                ->restrictOnDelete();

            $table->string('receipt_number')->unique();

            $table->decimal('amount', 15, 2);

            $table->date('received_date');

            $table->string('source')->nullable();

            $table->string('payment_reference')->nullable();

            $table->text('description')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(
                ['finance_period_id', 'cost_centre_id'],
                'fund_receipts_period_cost_centre_index'
            );

            $table->index('received_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fund_receipts');
    }
};