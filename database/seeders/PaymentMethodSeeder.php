<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Wallet addresses stay empty: a method only shows at checkout after the
     * admin enters a real address (Admin > Metode Bayar). Rates are starting
     * values; update them in the admin when the market moves.
     */
    public function run(): void
    {
        $methods = [
            ['code' => 'usdt', 'name' => 'USDT', 'symbol' => 'USDT', 'network' => 'TRC20 (Tron)', 'usd_rate' => '1', 'decimals' => 2,
                'explorer_url' => 'https://tronscan.org/#/transaction/{txid}'],
            ['code' => 'trx', 'name' => 'TRX', 'symbol' => 'TRX', 'network' => 'Tron (TRX)', 'usd_rate' => '0.25', 'decimals' => 2,
                'explorer_url' => 'https://tronscan.org/#/transaction/{txid}'],
            ['code' => 'btc', 'name' => 'Bitcoin', 'symbol' => 'BTC', 'network' => 'Bitcoin', 'usd_rate' => '95000', 'decimals' => 8,
                'explorer_url' => 'https://mempool.space/tx/{txid}'],
        ];

        foreach ($methods as $i => $method) {
            PaymentMethod::query()->firstOrCreate(['code' => $method['code']], [...$method, 'sort_order' => $i, 'is_active' => true]);
        }
    }
}
