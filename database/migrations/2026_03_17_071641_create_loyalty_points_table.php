<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('loyalty_points', function (Blueprint $table) {
            $table->id();

            // 🔗 Relation
            $table->foreignId('customer_id')->unique()->constrained()->cascadeOnDelete();

            // 🪙 Points System
            $table->integer('points')->default(0);

            // 💰 Wallet (₹ value)
            $table->decimal('wallet_balance', 10, 2)->default(0);

            // ⏱ Last activity (for dashboard)
            $table->timestamp('last_activity_at')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('loyalty_points');
    }
};