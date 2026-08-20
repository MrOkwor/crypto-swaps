<?php

namespace Tests\Feature;

use BlockchainSdk\Crypto\Base58;
use BlockchainSdk\Drivers\Solana\SolanaTransactionSigner;
use BlockchainSdk\Drivers\Solana\SolanaWalletGenerator;
use Tests\TestCase;

class SolanaTxSignTest extends TestCase
{
    public function test_solana_transaction_binary_structure(): void
    {
        $gen = new SolanaWalletGenerator();
        $sender = $gen->generateWallet();
        $receiver = $gen->generateWallet();

        $blockhash = '4uQeVj5tqViQh7yWWGStvkEG1Zmhx6uasJtWCJziofM';
        
        $signer = new SolanaTransactionSigner();
        $rawBase64 = $signer->signTransaction([
            'private_key'      => $sender->privateKey,
            'from_address'     => $sender->address,
            'to_address'       => $receiver->address,
            'recent_blockhash' => $blockhash,
            'lamports'         => 1000000,
        ]);

        $rawBin = base64_decode($rawBase64);
        
        // Assert total length is exactly 215 bytes
        $this->assertEquals(215, strlen($rawBin), "Total raw transaction must be exactly 215 bytes");

        // Signatures count
        $this->assertEquals("\x01", $rawBin[0]);

        // Message starts at offset 65
        $message = substr($rawBin, 65);
        $this->assertEquals(150, strlen($message), "Message must be exactly 150 bytes");

        // Header: [1, 0, 1]
        $this->assertEquals("\x01\x00\x01", substr($message, 0, 3));

        // Num accounts: 3
        $this->assertEquals("\x03", $message[3]);

        // Accounts: 96 bytes (offset 4 to 100)
        $this->assertEquals(substr($message, 4, 32), Base58::decode($sender->address));
        $this->assertEquals(substr($message, 36, 32), Base58::decode($receiver->address));
        $this->assertEquals(32, strlen(Base58::decode('11111111111111111111111111111111')));

        // Blockhash: 32 bytes (offset 100 to 132)
        $this->assertEquals(32, strlen(substr($message, 100, 32)));

        // Num instructions at offset 132: must be \x01
        $this->assertEquals("\x01", $message[132], "numInstructions at offset 132 must be \\x01");
    }
}
