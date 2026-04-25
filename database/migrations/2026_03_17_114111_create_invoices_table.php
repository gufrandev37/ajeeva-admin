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
      Schema::create('invoices', function (Blueprint $table) {
    $table->id();

    $table->string('invoice_id')->unique();

    // $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    // $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
    $table->unsignedBigInteger('user_id');
$table->unsignedBigInteger('order_id')->nullable();

    $table->decimal('subtotal', 10, 2)->default(0);
    $table->decimal('tax', 10, 2)->default(0);
    $table->decimal('total_amount', 10, 2); // ✅ USED IN BLADE

    $table->string('payment_method')->nullable();

    $table->enum('status', ['paid','pending','failed','refunded'])
          ->default('pending');

    $table->timestamp('invoice_date')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
