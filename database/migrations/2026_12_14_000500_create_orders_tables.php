<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('status')->index();
            $table->string('locale', 5);

            $table->string('customer_name');
            $table->string('email')->index();
            $table->string('contact');
            $table->text('note')->nullable();

            $table->foreignId('payment_method_id')->constrained();
            $table->decimal('total_usd', 10, 2);
            $table->unsignedBigInteger('coin_units')->comment('amount in smallest unit');
            $table->unsignedTinyInteger('coin_decimals');
            $table->string('coin_symbol');
            $table->string('network');
            $table->string('wallet_address');
            $table->decimal('usd_rate', 18, 8);

            $table->string('txid')->nullable();
            $table->string('proof_path')->nullable();
            $table->text('payment_note')->nullable();
            $table->string('rejected_reason')->nullable();
            $table->text('delivery_note')->nullable();

            $table->timestamp('expires_at');
            $table->timestamp('proof_submitted_at')->nullable();
            $table->timestamp('paid_at')->nullable()->index();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_variant_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name');
            $table->string('variant_name')->nullable();
            $table->decimal('unit_price_usd', 10, 2);
            $table->unsignedInteger('quantity');
            $table->decimal('line_total_usd', 10, 2);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
