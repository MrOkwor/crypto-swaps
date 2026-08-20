<?php

namespace Tests\Feature;

use Tests\TestCase;

class GasWalletsPageTest extends TestCase
{
    public function test_gas_wallets_page_renders_successfully(): void
    {
        $response = $this->get('/gas-wallets');
        $response->assertStatus(200);
        $response->assertSee('Hot Gas Stations');
        $response->assertSee('Cold Vaults');
    }

    public function test_gas_wallet_balance_api_endpoint(): void
    {
        $response = $this->postJson('/api/gas-wallets/balance', [
            'network' => 'bsc',
            'address' => '0x8894E0a0c962CB723c1976a4421c95949bE2D4E3',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'network',
            'address',
            'symbol',
            'balance_formatted',
        ]);
    }
}
