<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('banks', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('short_name')->nullable();
            $table->string('swift_code')->nullable();
            $table->string('country', 80)->default('Côte d\'Ivoire');
            $table->string('city')->nullable();
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->string('logo_path')->nullable();
            $table->text('description')->nullable();

            $table->enum('status', ['pending', 'active', 'suspended', 'archived'])
                ->default('pending')->index();

            $table->enum('kyc_status', ['not_started', 'draft', 'submitted', 'in_review', 'approved', 'rejected', 'changes_requested'])
                ->default('not_started')->index();

            $table->json('settings')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('banks');
    }
};
