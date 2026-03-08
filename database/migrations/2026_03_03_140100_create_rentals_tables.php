<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('code', 40);
            $table->string('name', 120);
            $table->enum('category', ['RESIDENTIAL', 'COMMERCIAL'])->default('RESIDENTIAL');
            $table->string('location', 160);
            $table->enum('status', ['ACTIVE', 'INACTIVE'])->default('ACTIVE');
            $table->string('notes', 500)->nullable();
            $table->timestamps();

            $table->unique(['company_id', 'code']);
            $table->index(['company_id', 'status']);
        });

        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->string('code', 40);
            $table->string('account_number', 40);
            $table->decimal('monthly_rent', 12, 2);
            $table->decimal('deposit_amount', 12, 2)->default(0);
            $table->enum('status', ['VACANT', 'OCCUPIED', 'RESERVED', 'MAINTENANCE'])->default('VACANT');
            $table->string('notes', 500)->nullable();
            $table->timestamps();

            $table->unique(['property_id', 'code']);
            $table->unique(['company_id', 'account_number']);
            $table->index(['company_id', 'status']);
        });

        Schema::create('leases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->foreignId('unit_id')->constrained()->cascadeOnDelete();
            $table->string('occupant_name', 150);
            $table->string('occupant_phone', 40)->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->unsignedTinyInteger('due_day');
            $table->decimal('rent_amount', 12, 2);
            $table->decimal('deposit_amount', 12, 2)->default(0);
            $table->enum('status', ['ACTIVE', 'CLOSED', 'NOTICE'])->default('ACTIVE');
            $table->string('notes', 500)->nullable();
            $table->timestamps();

            $table->index(['company_id', 'status']);
            $table->index(['unit_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leases');
        Schema::dropIfExists('units');
        Schema::dropIfExists('properties');
    }
};
