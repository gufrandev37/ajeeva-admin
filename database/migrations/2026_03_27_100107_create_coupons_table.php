<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();

            // =========================
            // BASIC
            // =========================
            $table->string('title');
            $table->string('code')->unique();
            $table->text('description')->nullable();

            // =========================
            // DISCOUNT
            // =========================
            $table->enum('discount_type', ['percentage', 'fixed']);
            $table->decimal('discount_value', 10, 2);
            $table->decimal('max_discount', 10, 2)->nullable();

            // =========================
            // ORDER CONDITIONS
            // =========================
            $table->decimal('min_order_value', 10, 2)->default(0);

            // =========================
            // JEWELLERY LOGIC
            // =========================
            $table->enum('applicable_on', [
                'all',
                'gold',
                'silver',
                'diamond',
                'making_charges'
            ])->default('all');

            // =========================
            // USAGE CONTROL
            // =========================
            $table->integer('total_usage_limit')->nullable();
            $table->integer('usage_per_user')->nullable();

            // =========================
            // VISIBILITY
            // =========================
            $table->enum('visibility', ['public', 'private'])->default('public');
            $table->boolean('first_purchase_only')->default(false);

            // =========================
            // PLATFORM
            // =========================
            $table->enum('platform', ['web', 'app', 'both'])->default('both');

            // =========================
            // DATE (FIXED ✅)
            // =========================
            $table->dateTime('start_date');   // ✅ FIXED
            $table->dateTime('expiry_date');  // ✅ FIXED

            // =========================
            // STATUS
            // =========================
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};