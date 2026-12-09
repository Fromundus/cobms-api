<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();

            // Parent account; null means main account
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('accounts')
                ->restrictOnDelete();

            $table->string('code', 50)->unique();
            $table->string('name')->nullable();

            $table->decimal('cash_flow', 15, 2)->nullable();

            $table->string('budget_mode', 20)->default('manual'); //manual, sum_children
            $table->decimal('approved_budget', 15, 2)->nullable();

            $table->timestamps();

            $table->index('parent_id');
            $table->index('cash_flow');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
