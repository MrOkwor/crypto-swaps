# Crypto Swaps — Non-Custodial Multi-Chain Instant Exchange

[![Package](https://img.shields.io/badge/powered%20by-blockchain--sdk--php-cyan?style=for-the-badge&logo=php)](https://github.com/mrokwor/blockchain-sdk-php)
[![Framework](https://img.shields.io/badge/Laravel-11.x-red?style=for-the-badge&logo=laravel)](https://laravel.com)
[![License](https://img.shields.io/badge/license-MIT-blue?style=for-the-badge)](LICENSE)

A production-grade, non-custodial cryptocurrency instant exchange application inspired by platforms like Changelly, ChangeNOW, and SimpleSwap. Built with **Laravel** and powered by the [**`mrokwor/blockchain-sdk-php`**](https://github.com/mrokwor/blockchain-sdk-php) package.

---

## 🌟 Key Features

- **Anonymous, Zero-Login Swaps**: Users initiate cross-chain crypto conversions without account registration or KYC friction.
- **17+ Supported Blockchain Networks**:
  - **EVM Chains**: Ethereum, BNB Smart Chain (BSC), Polygon, Base, Arbitrum One, Optimism, Avalanche C-Chain, Fantom, Linea, Scroll, Cronos, zkSync Era, Celo, and Mantle.
  - **Non-EVM Ecosystems**: Solana (SOL & SPL Tokens), TRON (TRX & TRC-20 USDT), and Bitcoin (Native SegWit Bech32).
- **Ephemeral Deposit Sub-Wallets**: Generates dedicated, single-use custodial addresses for each swap order with AES-256 encrypted private keys stored in the database.
- **Automated Gas Station & Sponsorship**: Automatically detects "dry" deposit sub-wallets (0 BNB/TRX/ETH/SOL) and fuels exact gas from a Master Hot Gas Wallet before sweeping tokens.
- **Master Vault Consolidation**: Automatically sweeps customer deposits from ephemeral addresses into your central Master Cold Vaults.
- **Dynamic Re-Quoting Engine**: If a user deposits more or less than the estimated amount, the system dynamically recalculates the exact fair market payout on-chain.
- **Robust Multi-Account Payouts**: Uses dynamic RPC gas estimation with a 25% safety buffer to smoothly send payouts to standard EOAs, **EIP-7702 delegated accounts**, Gnosis Safes, and Smart Contract wallets without reverting.
- **Cryptographic On-Chain Verification**: Monitors `eth_getTransactionReceipt`, Solana signature statuses, TronGrid transaction receipts, and Bitcoin Mempool confirmations before marking swaps completed.
- **Cyberpunk Real-Time Tracker UI**: Live polling, interactive 5-step progress stepper, QR code display, countdown expiration timer, and on-chain transaction explorer links.

---

## 🏗 System Architecture & Workflow

```
                                  ┌─────────────────────────────┐
                                  │      User Creates Swap      │
                                  └──────────────┬──────────────┘
                                                 │
                                                 ▼
                                  ┌─────────────────────────────┐
                                  │  Generate Ephemeral Sub-    │
                                  │  Wallet & Present QR to User│
                                  └──────────────┬──────────────┘
                                                 │
                                                 ▼
                                  ┌─────────────────────────────┐
                                  │   Detect On-Chain Deposit   │
                                  │  & Capture Deposit Tx Hash  │
                                  └──────────────┬──────────────┘
                                                 │
                                                 ▼
                                  ┌─────────────────────────────┐
                                  │ Fuel Gas (if token) & Sweep │
                                  │  Funds to Master Cold Vault │
                                  └──────────────┬──────────────┘
                                                 │
                                                 ▼
                                  ┌─────────────────────────────┐
                                  │ Dispatch Payout to User's   │
                                  │      Payout Address         │
                                  └──────────────┬──────────────┘
                                                 │
                                                 ▼
                                  ┌─────────────────────────────┐
                                  │ Verify On-Chain Receipt     │
                                  │  & Mark Order "Completed"   │
                                  └─────────────────────────────┘
```

---

## 🚀 Installation & Step-by-Step Setup

Follow these instructions to clone, configure, and run the application locally or in production:

### 1. Clone the Repository

```bash
git clone https://github.com/mrokwor/blockchain-sdk-php-examples.git
cd blockchain-sdk-php-examples/crypto-swaps
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Configure the Environment File

Copy the `.env.example` file and generate a unique application key:

```bash
cp .env.example .env
php artisan key:generate
```

Open `.env` and configure your database credentials (supports **MySQL**, **MariaDB**, **PostgreSQL**, or **SQLite**):

```env
# For MySQL / MariaDB:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crypto_swaps
DB_USERNAME=root
DB_PASSWORD=your_database_password

# Or for PostgreSQL:
# DB_CONNECTION=pgsql
# DB_HOST=127.0.0.1
# DB_PORT=5432
# DB_DATABASE=crypto_swaps
# DB_USERNAME=postgres
# DB_PASSWORD=your_database_password

# Or for SQLite:
# DB_CONNECTION=sqlite
```

### 4. Generate Master Vaults & Hot Gas Station Wallets

The platform requires **Master Cold Vault Receiving Addresses** (to collect swept customer deposits) and **Hot Gas Station Wallets** (to sponsor sweep gas and dispatch customer payouts).

Run the SDK generator command to automatically create wallets, encrypt private keys with AES-256, and append formatted configuration blocks into your `.env`:

```bash
php artisan blockchainsdk:generate-master-wallets
```

> **Note:** To fund your platform's test environment, send small amounts of test native currency (e.g. 0.05 BNB on BSC or 0.05 SOL on Solana) to the generated `BLOCKCHAIN_GAS_ADDRESS_*` wallets shown in your `.env`.

### 5. Run Database Migrations

Run migrations to create the `crypto_swaps` order tracking table and cache tables:

```bash
php artisan migrate
```

### 6. Install & Compile Frontend Assets

Install JavaScript and CSS dependencies and compile Tailwind CSS assets:

```bash
npm install
npm run build
```

*(For local UI development with hot reloading, you can run `npm run dev` instead).*

### 7. Start the Background Swap Processing Engine

The swap engine continuously monitors incoming deposits, captures transaction hashes, sponsors gas, sweeps vaults, dispatches customer payouts, and confirms receipts.

Run the processing engine in daemon mode:

```bash
php artisan swap:process --daemon
```

> **Production Deployment Tip:** In production (e.g. Forge, Linux VPS, or Supervisor), configure a Supervisor worker to keep `php artisan swap:process --daemon` running continuously with automatic restarts.

### 8. Start the Local Web Server

In a separate terminal window, start the Laravel local development server:

```bash
php artisan serve
```

Visit **`http://127.0.0.1:8000`** in your browser to start swapping!

---

## 🛠 Artisan Commands & CLI Tools

This application includes dedicated management commands for operating the swap platform:

| Command | Description |
| :--- | :--- |
| `php artisan swap:process` | Runs a single execution cycle across all active and pending swaps. |
| `php artisan swap:process --daemon` | Runs the automated processing engine as a continuous loop daemon (default: polls every 10s). |
| `php artisan swap:process --sleep=5` | Runs the processing daemon with a custom polling interval in seconds. |
| `php artisan swap:process --uuid=SWAP-XXXXXX` | Processes a specific swap order directly for testing or manual intervention. |
| `php artisan swap:sweep-unswept` | Scans historical completed swaps with missing vault sweeps and sweeps them into master cold vaults. |
| `php artisan swap:fill-deposit-hash` | Queries blockchain node event logs and back-fills missing deposit transaction hashes. |
| `php artisan blockchainsdk:generate-master-wallets` | Generates master vaults and hot gas wallets for all 17 supported blockchains. |

---

## ⚙️ Configuration & Customization

### Supported Tokens & Pricing Feeds
Supported currency pairs, smart contracts, token decimals, and network definitions are managed in [`app/Services/PriceFeedService.php`](./app/Services/PriceFeedService.php). You can add new ERC-20, SPL, or TRC-20 tokens by registering them in `getSupportedTokens()`.

### Custom Blockchain RPC Endpoints
RPC endpoints, network gas configurations, and fallback URLs are defined in [`config/blockchainsdk.php`](./config/blockchainsdk.php). You can configure private endpoints (e.g. Alchemy, Infura, QuickNode, Ankr) directly in your `.env`:

```env
BLOCKCHAIN_RPC_ETHEREUM="https://eth-mainnet.g.alchemy.com/v2/YOUR_API_KEY"
BLOCKCHAIN_RPC_BSC="https://bsc-dataseed.binance.org"
BLOCKCHAIN_RPC_POLYGON="https://polygon-rpc.com"
BLOCKCHAIN_RPC_SOLANA="https://api.mainnet-beta.solana.com"
BLOCKCHAIN_RPC_TRON="https://api.trongrid.io"
```

### Fee Percentages & Margins
Swap service fees and network deduction fees can be adjusted in [`app/Services/PriceFeedService.php`](./app/Services/PriceFeedService.php):
* **Default Service Fee**: `0.5%` (`service_fee_percent = 0.500`)
* **Network Execution Fee**: Subtracted from the final quote to cover hot wallet payout gas costs.

---

## 🧪 Running Automated Tests

Run the test suite to verify address validation, mathematical precision, and driver functionality:

```bash
php artisan test
```

---

## 📄 License

This example application is open-source software licensed under the [MIT License](LICENSE).
