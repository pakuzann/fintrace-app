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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('wallet_id')->constrained()->restrictOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('gmail_message_id')->nullable()->unique();
            $table->string('type'); // expense, income, transfer
            $table->decimal('amount', 15, 2);
            $table->string('merchant_name')->nullable();
            $table->text('description')->nullable();
            $table->timestamp('transaction_date');
            $table->string('source')->default('gmail'); // gmail, manual
            $table->string('parser_method')->nullable(); // regex, gemini
            $table->unsignedTinyInteger('ai_confidence')->nullable(); // 0-100 (< 80 masuk Review Queue)
            $table->string('review_status')->default('approved'); // approved, pending_review, dismissed
            $table->boolean('is_internal_transfer')->default(false);
            $table->foreignId('transfer_pair_id')->nullable()->constrained('transactions')->nullOnDelete();
            $table->text('masked_email_snippet')->nullable();
            $table->boolean('spf_dkim_verified')->default(false);
            $table->timestamps();
    
            $table->index(['user_id', 'transaction_date']);
            $table->index(['user_id', 'review_status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
