<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Operational Accounts
        |--------------------------------------------------------------------------
        */

        Schema::create('operational_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('account_name');
            $table->string('account_type', 30); // BANK, MPESA, CASH
            $table->string('account_number')->nullable();
            $table->string('provider')->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | Operational Account Transactions
        |--------------------------------------------------------------------------
        */

        Schema::create('operational_account_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('operational_account_id')
                ->constrained('operational_accounts')
                ->restrictOnDelete();

            $table->foreignId('cost_centre_id')
                ->nullable()
                ->constrained('cost_centres')
                ->restrictOnDelete();

            $table->date('transaction_date');
            $table->string('transaction_type', 40);
            // FUNDING_IN, STAFF_DISBURSEMENT, SUPPLIER_PAYMENT,
            // STAFF_RETURN, SUPPLIER_REFUND, ADJUSTMENT

            $table->enum('direction', ['IN', 'OUT']);
            $table->decimal('amount', 15, 2);

            $table->string('reference_number')->nullable();
            $table->string('reference_type')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();

            $table->text('description')->nullable();
            $table->text('notes')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['operational_account_id', 'transaction_date'], 'op_account_date_index');
            $table->index(['reference_type', 'reference_id'], 'op_account_reference_index');
        });

        /*
        |--------------------------------------------------------------------------
        | Funding Releases
        |--------------------------------------------------------------------------
        */

        Schema::create('petty_cash_funding_releases', function (Blueprint $table) {
            $table->id();

            $table->foreignId('finance_period_id')
                ->constrained('finance_periods')
                ->restrictOnDelete();

            $table->foreignId('operational_account_id')
                ->constrained('operational_accounts')
                ->restrictOnDelete();

            $table->string('release_number')->unique();

            $table->decimal('total_amount', 15, 2)->default(0);

            $table->date('transfer_date')->nullable();
            $table->string('payment_reference')->nullable();

            $table->enum('status', [
                'draft',
                'posted',
                'cancelled'
            ])->default('draft');

            $table->text('description')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('posted_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('posted_at')->nullable();
            $table->timestamps();

            $table->index(['finance_period_id', 'status'], 'funding_release_period_status_index');
        });

        /*
        |--------------------------------------------------------------------------
        | Funding Release Cost Centre Allocations
        |--------------------------------------------------------------------------
        */

        Schema::create('petty_cash_funding_allocations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('funding_release_id')
                ->constrained('petty_cash_funding_releases')
                ->cascadeOnDelete();

            $table->foreignId('cost_centre_budget_id')
                ->constrained('cost_centre_budgets')
                ->restrictOnDelete();

            $table->foreignId('cost_centre_id')
                ->constrained('cost_centres')
                ->restrictOnDelete();

            $table->decimal('amount', 15, 2);

            $table->timestamps();

            $table->index(
                ['cost_centre_budget_id', 'funding_release_id'],
                'funding_allocation_budget_release_index'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Petty Cash Requisitions
        |--------------------------------------------------------------------------
        */

        Schema::create('new_petty_cash_requisitions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('finance_period_id')
                ->constrained('finance_periods')
                ->restrictOnDelete();

            $table->string('requisition_number')->unique();

            $table->foreignId('requested_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('payee_id')
                ->nullable()
                ->constrained('payees')
                ->nullOnDelete();

            $table->string('payment_type', 30)->default('STAFF');
            // STAFF or SUPPLIER

            $table->string('payment_medium', 30)->nullable();
            // MPESA, BANK, CASH

            $table->decimal('total_amount', 15, 2)->default(0);

            $table->string('purpose');
            $table->text('details')->nullable();

            $table->enum('status', [
                'draft',
                'submitted',
                'hod_approved',
                'finance_approved',
                'dcm_approved',
                'approved',
                'rejected',
                'returned',
                'partially_disbursed',
                'disbursed',
                'partially_accounted',
                'accounted',
                'cancelled'
            ])->default('draft');

            $table->timestamp('submitted_at')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['finance_period_id', 'status'], 'new_petty_cash_period_status_index');
            $table->index(['requested_by', 'created_at'], 'new_petty_cash_requester_index');
        });

        /*
        |--------------------------------------------------------------------------
        | Requisition Items
        |--------------------------------------------------------------------------
        */

        Schema::create('new_petty_cash_requisition_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('requisition_id')
                ->constrained('new_petty_cash_requisitions')
                ->cascadeOnDelete();

            $table->foreignId('cost_centre_budget_id')
                ->constrained('cost_centre_budgets')
                ->restrictOnDelete();

            $table->foreignId('cost_centre_id')
                ->constrained('cost_centres')
                ->restrictOnDelete();

            $table->string('description');
            $table->decimal('amount', 15, 2);

            $table->timestamps();

            $table->index(['cost_centre_budget_id', 'cost_centre_id'], 'new_petty_cash_item_budget_index');
        });

        /*
        |--------------------------------------------------------------------------
        | Requisition Approvals
        |--------------------------------------------------------------------------
        */

        Schema::create('new_petty_cash_approvals', function (Blueprint $table) {
            $table->id();

            $table->foreignId('requisition_id')
                ->constrained('new_petty_cash_requisitions')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('approval_stage', 30);
            // HOD, FINANCE, DCM, CM

            $table->enum('decision', [
                'approved',
                'rejected',
                'returned'
            ]);

            $table->text('comments')->nullable();
            $table->timestamp('acted_at')->nullable();

            $table->timestamps();

            $table->index(['requisition_id', 'approval_stage'], 'new_petty_cash_approval_stage_index');
        });

        /*
        |--------------------------------------------------------------------------
        | Disbursements
        |--------------------------------------------------------------------------
        */

        Schema::create('new_petty_cash_disbursements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('requisition_id')
                ->constrained('new_petty_cash_requisitions')
                ->restrictOnDelete();

            $table->foreignId('operational_account_id')
                ->constrained('operational_accounts')
                ->restrictOnDelete();

            $table->string('disbursement_number')->unique();

            $table->decimal('amount', 15, 2);

            $table->date('disbursement_date');

            $table->string('payment_reference')->nullable();
            $table->string('recipient_name')->nullable();

            $table->text('notes')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['requisition_id', 'disbursement_date'], 'new_petty_cash_disbursement_date_index');
        });

        /*
        |--------------------------------------------------------------------------
        | Accountability
        |--------------------------------------------------------------------------
        */

        Schema::create('new_petty_cash_accountabilities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('requisition_id')
                ->constrained('new_petty_cash_requisitions')
                ->restrictOnDelete();

            $table->foreignId('disbursement_id')
                ->nullable()
                ->constrained('new_petty_cash_disbursements')
                ->restrictOnDelete();

            $table->foreignId('cost_centre_id')
                ->constrained('cost_centres')
                ->restrictOnDelete();

            $table->enum('entry_type', [
                'expenditure',
                'staff_return',
                'supplier_refund'
            ]);

            $table->decimal('amount', 15, 2);

            $table->date('entry_date');

            $table->string('reference_number')->nullable();
            $table->string('receipt_path')->nullable();

            $table->text('description')->nullable();

            $table->foreignId('recorded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['requisition_id', 'entry_type'], 'new_petty_cash_accountability_type_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('new_petty_cash_accountabilities');
        Schema::dropIfExists('new_petty_cash_disbursements');
        Schema::dropIfExists('new_petty_cash_approvals');
        Schema::dropIfExists('new_petty_cash_requisition_items');
        Schema::dropIfExists('new_petty_cash_requisitions');
        Schema::dropIfExists('petty_cash_funding_allocations');
        Schema::dropIfExists('petty_cash_funding_releases');
        Schema::dropIfExists('operational_account_transactions');
        Schema::dropIfExists('operational_accounts');
    }
};
