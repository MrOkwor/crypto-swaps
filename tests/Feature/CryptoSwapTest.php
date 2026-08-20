<?php

namespace Tests\Feature;

use App\Models\CryptoSwap;
use App\Services\PriceFeedService;
use App\Services\SwapService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CryptoSwapTest extends TestCase
{
    use RefreshDatabase;

    public function test_price_feed_quote_calculation(): void
    {
        $priceService = app(PriceFeedService::class);
        $quote = $priceService->calculateQuote('USDT', 'tron', 'USDC', 'base', 100);

        $this->assertEquals('USDT', $quote['from_symbol']);
        $this->assertEquals('USDC', $quote['to_symbol']);
        $this->assertEquals(100, $quote['from_amount']);
        $this->assertGreaterThan(0, $quote['estimated_to_amount']);
        $this->assertEquals(0.5, $quote['service_fee_percent']);
    }

    public function test_anonymous_swap_creation_via_sdk(): void
    {
        $swapService = app(SwapService::class);
        $swap = $swapService->createSwap([
            'from_network'   => 'tron',
            'from_currency'  => 'USDT',
            'to_network'     => 'base',
            'to_currency'    => 'USDC',
            'from_amount'    => 50,
            'payout_address' => '0x71C7656EC7ab88b098defB751B7401B5f6d8976F',
        ]);

        $this->assertNotNull($swap->uuid);
        $this->assertStringStartsWith('SWAP-', $swap->uuid);
        $this->assertEquals('tron', $swap->from_network);
        $this->assertEquals('USDT', $swap->from_currency);
        $this->assertNotNull($swap->deposit_address);
        $this->assertStringStartsWith('T', $swap->deposit_address); // Tron address starts with T
        $this->assertNotNull($swap->deposit_private_key);
        $this->assertEquals('pending_deposit', $swap->status);
    }

    public function test_swap_http_endpoints(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $quoteResponse = $this->postJson('/api/quote', [
            'from_currency' => 'USDT',
            'from_network'  => 'bsc',
            'to_currency'   => 'SOL',
            'to_network'    => 'solana',
            'from_amount'   => 200,
        ]);

        $quoteResponse->assertStatus(200);
        $quoteResponse->assertJsonStructure([
            'status',
            'data' => [
                'from_symbol',
                'to_symbol',
                'estimated_to_amount',
                'exchange_rate',
            ]
        ]);

        $createResponse = $this->postJson('/api/swaps', [
            'from_currency'  => 'USDT',
            'from_network'   => 'bsc',
            'to_currency'    => 'SOL',
            'to_network'     => 'solana',
            'from_amount'    => 200,
            'payout_address' => 'HN7cABqLq46Es1jh92dQQisAq662SmxELLLsHHe4YWrH',
        ]);

        $createResponse->assertStatus(200);
        $uuid = $createResponse->json('uuid');
        $this->assertNotNull($uuid);

        $showResponse = $this->get("/swap/{$uuid}");
        $showResponse->assertStatus(200);

        $statusResponse = $this->getJson("/api/swaps/{$uuid}/status");
        $statusResponse->assertStatus(200);
        $statusResponse->assertJsonFragment(['uuid' => $uuid]);
    }

    public function test_sweep_deposit_does_not_throw_undefined_key_notices(): void
    {
        $swapService = app(SwapService::class);
        $swap = $swapService->createSwap([
            'from_network'   => 'bsc',
            'from_currency'  => 'USDT',
            'to_network'     => 'solana',
            'to_currency'    => 'SOL',
            'from_amount'    => 50,
            'payout_address' => 'HN7cABqLq46Es1jh92dQQisAq662SmxELLLsHHe4YWrH',
        ]);

        $result = $swapService->sweepDeposit($swap);
        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
    }

    public function test_execute_payout_does_not_throw_undefined_key_notices(): void
    {
        $swapService = app(SwapService::class);
        $swap = $swapService->createSwap([
            'from_network'   => 'tron',
            'from_currency'  => 'USDT',
            'to_network'     => 'bsc',
            'to_currency'    => 'USDC',
            'from_amount'    => 50,
            'payout_address' => '0x71C7656EC7ab88b098defB751B7401B5f6d8976F',
        ]);

        $result = $swapService->executePayout($swap);
        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
    }
}
