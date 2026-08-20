<?php

namespace Tests\Feature;

use BlockchainSdk\Laravel\Facades\Blockchain;
use Tests\TestCase;

class LiveRpcBalanceTest extends TestCase
{
    public function test_live_bsc_rpc_balance(): void
    {
        $driver = Blockchain::driver('bsc');
        // Binance hot wallet address
        $balance = $driver->getBalance('0x8894E0a0c962CB723c1976a4421c95949bE2D4E3');

        $this->assertNotNull($balance);
        $this->assertEquals('BNB', $balance->symbol);
        $this->assertGreaterThanOrEqual(0, (float) $balance->balanceFormatted);
    }

    public function test_live_ethereum_rpc_balance(): void
    {
        $driver = Blockchain::driver('ethereum');
        // Vitalik address
        $balance = $driver->getBalance('0xd8dA6BF26964aF9D7eEd9e03E53415D37aA96045');

        $this->assertNotNull($balance);
        $this->assertEquals('ETH', $balance->symbol);
        $this->assertGreaterThanOrEqual(0, (float) $balance->balanceFormatted);
    }

    public function test_live_polygon_rpc_balance(): void
    {
        $driver = Blockchain::driver('polygon');
        $balance = $driver->getBalance('0x0000000000000000000000000000000000001010');

        $this->assertNotNull($balance);
        $this->assertGreaterThanOrEqual(0, (float) $balance->balanceFormatted);
    }
}
