<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->cascadeOnDelete();
            $table->foreignId('bank_id')->constrained('banks')->cascadeOnDelete();
            $table->foreignId('client_company_id')->constrained('client_companies')->cascadeOnDelete();
            $table->string('payment_reference')->unique();
            $table->decimal('amount', 18, 2);
            $table->string('currency', 3)->default('XOF');
            $table->enum('payment_method', ['transfer', 'check', 'cash', 'card', 'mobile_money', 'other'])->default('transfer');
            $table->enum('status', ['initiated', 'processing', 'completed', 'failed', 'cancelled'])->default('initiated')->index();
            $table->date('payment_date');
            $table->date('value_date')->nullable();
            $table->string('proof_path')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
