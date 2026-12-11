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
        Schema::create('account_budget_lines', function (Blueprint $table) {
            $table->id();

            $table->foreignId('account_budget_id')
                ->constrained('account_budgets')
                ->cascadeOnDelete();

            $table->decimal('amount', 15, 2);

            $table->json('details')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('account_budget_lines');
    }
};
