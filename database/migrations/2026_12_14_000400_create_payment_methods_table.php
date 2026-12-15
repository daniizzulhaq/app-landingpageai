<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->comment('usdt | trx | btc');
            $table->string('name');
            $table->string('symbol');
            $table->string('network');
            $table->string('wallet_address')->nullable();
            $table->string('qr_image')->nullable();
            $table->decimal('usd_rate', 18, 8)->comment('USD value of 1 coin');
            $table->unsignedTinyInteger('decimals');
            $table->string('explorer_url')->comment('{txid} is replaced');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
