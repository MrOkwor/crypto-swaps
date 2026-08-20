<?php

namespace Tests\Feature;

use BlockchainSdk\Laravel\Facades\Blockchain;
use Tests\TestCase;

class AddressValidationTest extends TestCase
{
    public function test_evm_address_validation_via_package(): void
    {
        // Valid EVM via Facade & Driver
        $this->assertTrue(Blockchain::validateAddress('ethereum', '0x71C7656EC7ab88b098defB751B7401B5f6d8976F'));
        $this->assertTrue(Blockchain::driver('bsc')->validateAddress('0x8894E0a0c962CB723c1976a4421c95949bE2D4E3'));
        $this->assertTrue(Blockchain::validateAddress('base', '0x3c44cdddb6a900fa2b585dd299e03d12fa4293bc'));
        $this->assertTrue(Blockchain::driver('polygon')->validateAddress('0x0000000000000000000000000000000000001010'));

        // Invalid EVM
        $this->assertFalse(Blockchain::validateAddress('ethereum', 'randomstring'));
        $this->assertFalse(Blockchain::validateAddress('ethereum', '0x123'));
        $this->assertFalse(Blockchain::validateAddress('bsc', 'T9yD14Nj9j7xAB4dbGeiX9h8unkKHxuWwb')); // Tron address given for BSC
    }

    public function test_tron_address_validation_via_package(): void
    {
        // Valid TRON Base58Check
        $this->assertTrue(Blockchain::validateAddress('tron', 'TR7NHqjeKQxGTCi8q8ZY4pL8otSzgjLj6t'));
        $this->assertTrue(Blockchain::driver('tron')->validateAddress('T9yD14Nj9j7xAB4dbGeiX9h8unkKHxuWwb'));

        // Invalid TRON
        $this->assertFalse(Blockchain::validateAddress('tron', 'randomcharacters'));
        $this->assertFalse(Blockchain::validateAddress('tron', '0x71C7656EC7ab88b098defB751B7401B5f6d8976F'));
        $this->assertFalse(Blockchain::validateAddress('tron', 'T9yD14Nj9j7xAB4dbGeiX9h8unkKHxuWwX'));
    }

    public function test_solana_address_validation_via_package(): void
    {
        // Valid Solana Base58 32-byte pubkey
        $this->assertTrue(Blockchain::validateAddress('solana', 'HN7cABqLq46Es1jh92dQQisAq662SmxELLLsHHe4YWrH'));
        $this->assertTrue(Blockchain::driver('solana')->validateAddress('EPjFWdd5AufqSSqeM2qN1xzybapC8G4wEGGkZwyTDt1v'));

        // Invalid Solana
        $this->assertFalse(Blockchain::validateAddress('solana', 'randomstring'));
        $this->assertFalse(Blockchain::validateAddress('solana', '0x71C7656EC7ab88b098defB751B7401B5f6d8976F'));
    }

    public function test_bitcoin_address_validation_via_package(): void
    {
        // Valid Bitcoin
        $this->assertTrue(Blockchain::validateAddress('bitcoin', '1A1zP1eP5QGefi2DMPTfTL5SLmv7DivfNa'));
        $this->assertTrue(Blockchain::driver('bitcoin')->validateAddress('3J98t1WpEZ73CNmQviecrnyiWrnqRhWNLy'));
        $this->assertTrue(Blockchain::validateAddress('bitcoin', 'bc1qar0srrr7xfkvy5l643lydnw9re59gtzzwf5mdq'));

        // Invalid Bitcoin
        $this->assertFalse(Blockchain::validateAddress('bitcoin', 'randominvalid'));
        $this->assertFalse(Blockchain::validateAddress('bitcoin', '0x71C7656EC7ab88b098defB751B7401B5f6d8976F'));
    }

    public function test_http_address_validation_api_endpoint(): void
    {
        $response = $this->postJson('/api/validate-address', [
            'network' => 'base',
            'address' => '0x71C7656EC7ab88b098defB751B7401B5f6d8976F',
        ]);
        $response->assertStatus(200);
        $response->assertJson(['is_valid' => true]);

        $invalidResponse = $this->postJson('/api/validate-address', [
            'network' => 'base',
            'address' => 'random_bad_address',
        ]);
        $invalidResponse->assertStatus(200);
        $invalidResponse->assertJson(['is_valid' => false]);
    }

    public function test_swap_creation_fails_with_invalid_address(): void
    {
        $response = $this->postJson('/api/swaps', [
            'from_currency'  => 'USDT',
            'from_network'   => 'tron',
            'to_currency'    => 'USDC',
            'to_network'     => 'base',
            'from_amount'    => 100,
            'payout_address' => 'invalid_random_character_address',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['payout_address']);
    }
}
