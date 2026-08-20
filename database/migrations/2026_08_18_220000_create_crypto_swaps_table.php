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
        Schema::create('crypto_swaps', function (Blueprint $table) {
            $table->id();
            $table->string('uuid', 64)->unique()->index();
            
            // From (Deposit) Currency & Network
            $table->string('from_network', 32)->index();
            $table->string('from_currency', 32)->index();
            $table->string('from_token_contract', 128)->nullable();
            $table->decimal('from_amount', 24, 8);
            
            // To (Payout) Currency & Network
            $table->string('to_network', 32)->index();
            $table->string('to_currency', 32)->index();
            $table->string('to_token_contract', 128)->nullable();
            $table->decimal('estimated_to_amount', 24, 8);
            $table->decimal('actual_to_amount', 24, 8)->nullable();
            
            // Financial & Rate Metrics
            $table->decimal('exchange_rate', 24, 8);
            $table->decimal('service_fee_percent', 6, 3)->default(0.5); // e.g. 0.500%
            $table->decimal('network_fee', 24, 8)->default(0);
            
            // Ephemeral Deposit Sub-Wallet (SDK Generated)
            $table->string('deposit_address', 128)->index();
            $table->text('deposit_private_key'); // Encrypted
            
            // User Destination & Refund
            $table->string('payout_address', 128)->index();
            $table->string('refund_address', 128)->nullable();
            
            // Swap Progress & Status
            // pending_deposit, deposit_detected, confirming, sweeping, sending_payout, completed, failed, expired, refunded
            $table->string('status', 32)->default('pending_deposit')->index();
            $table->decimal('detected_amount', 24, 8)->default(0);
            $table->integer('confirmations')->default(0);
            
            // Blockchain Transaction Hashes
            $table->string('deposit_tx_hash', 128)->nullable();
            $table->string('sweep_tx_hash', 128)->nullable();
            $table->string('payout_tx_hash', 128)->nullable();
            
            // Timestamps & Lifecycle
            $table->timestamp('deposit_detected_at')->nullable();
            $table->timestamp('deposit_confirmed_at')->nullable();
            $table->timestamp('swept_at')->nullable();
            $table->timestamp('paid_out_at')->nullable();
            $table->timestamp('expires_at')->index();
            
            $table->text('error_message')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crypto_swaps');
    }
};
