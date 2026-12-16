<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_methods', function (Blueprint $table) {
            $table->string('type', 20)->default('crypto');
            $table->string('account_name')->nullable();
            $table->decimal('idr_per_usd', 18, 2)->nullable();
            $table->text('instructions')->nullable();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_type', 20)->default('crypto');
            $table->string('payment_method_name')->nullable();
            $table->string('payment_account_name')->nullable();
            $table->string('payment_qr_image')->nullable();
            $table->text('payment_instructions')->nullable();
            $table->decimal('idr_per_usd', 18, 2)->nullable();
        });

        foreach (DB::table('payment_methods')->get(['id', 'name', 'qr_image']) as $method) {
            DB::table('orders')->where('payment_method_id', $method->id)->update([
                'payment_method_name' => $method->name,
                'payment_qr_image' => $method->qr_image,
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['payment_type', 'payment_method_name', 'payment_account_name', 'payment_qr_image', 'payment_instructions', 'idr_per_usd']);
        });
        Schema::table('payment_methods', function (Blueprint $table) {
            $table->dropColumn(['type', 'account_name', 'idr_per_usd', 'instructions']);
        });
    }
};
