<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // 🔗 Relation
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();

            // 🧾 Order Info
            $table->string('order_number')->unique(); // ORD001, ORD002

            // 💰 Pricing
            $table->decimal('total_amount', 10, 2);

            // 📦 Order Status (UI: Pending, Shipped, Delivered)
            $table->string('order_status')->default('pending');

            // 🚚 Delivery Type (STORE_PICKUP / NORMAL)
            $table->string('delivery_type')->default('normal');

            // 💳 Payment
            $table->string('payment_method')->nullable(); // COD / ONLINE
            $table->string('payment_status')->default('pending'); // pending / paid

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('orders');
    }
};