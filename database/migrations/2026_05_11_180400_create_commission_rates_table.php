<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('commission_rates', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('days_from');
            $table->unsignedInteger('days_to')->nullable();
            $table->decimal('rate', 8, 4);
            $table->decimal('bank_share', 5, 2)->default(50);
            $table->decimal('insurance_share', 5, 2)->default(20);
            $table->decimal('admin_share', 5, 2)->default(30);
            $table->decimal('tax_share', 5, 2)->default(10);
            $table->boolean('is_active')->default(true);
            $table->date('effective_from')->nullable();
            $table->date('effective_to')->nullable();
            $table->timestamps();

            $table->index(['days_from', 'days_to']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commission_rates');
    }
};
