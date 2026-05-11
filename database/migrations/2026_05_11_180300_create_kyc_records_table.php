<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kyc_records', function (Blueprint $table) {
            $table->id();
            $table->string('kycable_type');
            $table->unsignedBigInteger('kycable_id');
            $table->index(['kycable_type', 'kycable_id']);

            $table->enum('status', ['not_started', 'draft', 'submitted', 'in_review', 'approved', 'rejected', 'changes_requested'])
                ->default('not_started')->index();

            $table->json('payload')->nullable();
            $table->json('documents')->nullable();
            $table->text('reviewer_notes')->nullable();

            $table->foreignId('submitted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('submitted_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();
        });

        Schema::create('kyc_status_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kyc_record_id')->constrained('kyc_records')->cascadeOnDelete();
            $table->string('from_status')->nullable();
            $table->string('to_status');
            $table->text('comment')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kyc_status_logs');
        Schema::dropIfExists('kyc_records');
    }
};
