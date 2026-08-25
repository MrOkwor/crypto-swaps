<?php

namespace Tests\Feature;

use Tests\TestCase;

class MasterWalletWithdrawalTest extends TestCase
{
    public function test_withdrawal_page_renders_successfully(): void
    {
        $response = $this->get('/master-wallets/withdraw');
        $response->assertStatus(200);
        $response->assertSee('Vault Reserves');
        $response->assertSee('Withdrawals');
        $response->assertSee('Total Vault Portfolio');
    }

    public function test_master_wallet_balance_api_endpoint(): void
    {
        $response = $this->postJson('/api/master-wallets/balance', [
            'network' => 'bsc',
            'address' => '0x8894E0a0c962CB723c1976a4421c95949bE2D4E3',
            'symbol'  => 'BNB',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'network',
            'address',
            'symbol',
            'balance_formatted',
            'balance_raw',
            'usd_price',
            'usd_value',
            'usd_value_formatted',
        ]);
    }

    public function test_withdrawal_validation_rejects_invalid_address(): void
    {
        $response = $this->postJson('/api/master-wallets/withdraw', [
            'network'           => 'ethereum',
            'recipient_address' => 'invalid-eth-address-12345',
            'amount'            => 0.1,
            'symbol'            => 'ETH',
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'status' => 'error',
        ]);
    }
}
