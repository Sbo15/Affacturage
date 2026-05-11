<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('debtor_companies', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('legal_name');
            $table->string('trade_name')->nullable();
            $table->string('fiscal_id')->nullable();
            $table->string('registration_number')->nullable();
            $table->string('country', 80)->default('Côte d\'Ivoire');
            $table->string('city')->nullable();
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->string('industry')->nullable();
            $table->text('description')->nullable();

            $table->decimal('global_quota', 18, 2)->default(0);
            $table->decimal('used_quota', 18, 2)->default(0);
            $table->string('quota_currency', 3)->default('XOF');

            $table->enum('status', ['pending', 'active', 'suspended', 'archived'])
                ->default('active')->index();

            $table->enum('kyc_status', ['not_started', 'draft', 'submitted', 'in_review', 'approved', 'rejected', 'changes_requested'])
                ->default('not_started')->index();

            $table->json('settings')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('bank_debtor_company', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_id')->constrained('banks')->cascadeOnDelete();
            $table->foreignId('debtor_company_id')->constrained('debtor_companies')->cascadeOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['bank_id', 'debtor_company_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bank_debtor_company');
        Schema::dropIfExists('debtor_companies');
    }
};
