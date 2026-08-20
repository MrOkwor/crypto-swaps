<?php

namespace Tests\Feature;

use BlockchainSdk\Laravel\Facades\Blockchain;
use Tests\TestCase;

class MultiChainWalletGenerationTest extends TestCase
{
    public function test_evm_wallet_generation(): void
    {
        $driver = Blockchain::driver('ethereum');
        $keypair = $driver->generateWallet();

        $this->assertNotNull($keypair->address);
        $this->assertStringStartsWith('0x', $keypair->address);
        $this->assertEquals(42, strlen($keypair->address));
        $this->assertNotNull($keypair->privateKey);
    }

    public function test_bsc_wallet_generation(): void
    {
        $driver = Blockchain::driver('bsc');
        $keypair = $driver->generateWallet();

        $this->assertNotNull($keypair->address);
        $this->assertStringStartsWith('0x', $keypair->address);
        $this->assertEquals(42, strlen($keypair->address));
        $this->assertNotNull($keypair->privateKey);
    }

    public function test_tron_wallet_generation(): void
    {
        $driver = Blockchain::driver('tron');
        $keypair = $driver->generateWallet();

        $this->assertNotNull($keypair->address);
        $this->assertStringStartsWith('T', $keypair->address);
        $this->assertEquals(34, strlen($keypair->address));
        $this->assertNotNull($keypair->privateKey);
    }

    public function test_solana_wallet_generation(): void
    {
        $driver = Blockchain::driver('solana');
        $keypair = $driver->generateWallet();

        $this->assertNotNull($keypair->address);
        $this->assertGreaterThanOrEqual(32, strlen($keypair->address));
        $this->assertNotNull($keypair->privateKey);
    }

    public function test_bitcoin_wallet_generation(): void
    {
        $driver = Blockchain::driver('bitcoin');
        $keypair = $driver->generateWallet();

        $this->assertNotNull($keypair->address);
        $this->assertNotNull($keypair->privateKey);
    }
}
