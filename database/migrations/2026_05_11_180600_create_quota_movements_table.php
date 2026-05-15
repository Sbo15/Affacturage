<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('quota_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('debtor_company_id')->constrained('debtor_companies')->cascadeOnDelete();
            $table->foreignId('invoice_id')->nullable()->constrained('invoices')->nullOnDelete();
            $table->enum('movement_type', ['consume', 'release', 'adjust_up', 'adjust_down', 'set'])->index();
            $table->decimal('amount', 18, 2);
            $table->decimal('quota_before', 18, 2);
            $table->decimal('quota_after', 18, 2);
            $table->decimal('used_before', 18, 2);
            $table->decimal('used_after', 18, 2);
            $table->text('reason')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('quota_increase_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('debtor_company_id')->constrained('debtor_companies')->cascadeOnDelete();
            $table->decimal('current_quota', 18, 2);
            $table->decimal('requested_quota', 18, 2);
            $table->decimal('increase_amount', 18, 2);
            $table->text('motivation')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected', 'cancelled'])->default('pending')->index();
            $table->foreignId('requested_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('decision_comment')->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quota_increase_requests');
        Schema::dropIfExists('quota_movements');
    }
};
