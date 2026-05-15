<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('reference_internal')->unique();
            $table->string('invoice_number');
            $table->string('reference')->nullable();
            $table->string('object');
            $table->date('issue_date');
            $table->date('due_date');

            $table->foreignId('client_company_id')->constrained('client_companies')->cascadeOnDelete();
            $table->foreignId('debtor_company_id')->constrained('debtor_companies')->cascadeOnDelete();
            $table->foreignId('bank_id')->constrained('banks')->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->decimal('amount', 18, 2);
            $table->decimal('net_sale_amount', 18, 2)->nullable();
            $table->string('currency', 3)->default('XOF');

            $table->enum('status', [
                'draft',
                'submitted',
                'acquired',
                'sent_to_debtor',
                'validated',
                'paid',
                'rejected',
                'cancelled',
            ])->default('draft')->index();

            $table->unsignedInteger('days_until_due')->nullable();
            $table->decimal('commission_rate', 8, 4)->nullable();
            $table->decimal('commission_amount', 18, 2)->nullable();
            $table->decimal('bank_commission', 18, 2)->nullable();
            $table->decimal('insurance_commission', 18, 2)->nullable();
            $table->decimal('admin_commission', 18, 2)->nullable();
            $table->decimal('tax_amount', 18, 2)->nullable();
            $table->decimal('net_amount_to_client', 18, 2)->nullable();
            $table->json('financial_snapshot')->nullable();

            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('acquired_at')->nullable();
            $table->foreignId('acquired_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('sent_to_debtor_at')->nullable();
            $table->foreignId('sent_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('validated_at')->nullable();
            $table->foreignId('validated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('paid_at')->nullable();
            $table->foreignId('paid_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('rejected_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->boolean('quota_consumed')->default(false);

            $table->string('document_path')->nullable();
            $table->string('document_name')->nullable();
            $table->json('attachments')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('invoice_status_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->cascadeOnDelete();
            $table->string('from_status')->nullable();
            $table->string('to_status');
            $table->text('comment')->nullable();
            $table->json('data')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_status_logs');
        Schema::dropIfExists('invoices');
    }
};
