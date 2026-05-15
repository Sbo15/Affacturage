<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('client_companies', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('legal_name');
            $table->string('trade_name')->nullable();
            $table->string('fiscal_id')->nullable();
            $table->string('registration_number')->nullable();
            $table->string('rib')->nullable();
            $table->string('country', 80)->default('Côte d\'Ivoire');
            $table->string('city')->nullable();
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->string('industry')->nullable();
            $table->enum('company_type', ['TPE', 'PME', 'ETI', 'GE', 'AUTRE'])->default('PME');
            $table->text('description')->nullable();

            $table->foreignId('bank_id')->nullable()->constrained('banks')->nullOnDelete();

            $table->enum('status', ['pending', 'active', 'suspended', 'rejected', 'archived'])
                ->default('pending')->index();

            $table->enum('kyc_status', ['not_started', 'draft', 'submitted', 'in_review', 'approved', 'rejected', 'changes_requested'])
                ->default('not_started')->index();

            $table->timestamp('validated_at')->nullable();
            $table->foreignId('validated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->json('settings')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_companies');
    }
};
