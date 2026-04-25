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
      Schema::create('notifications', function (Blueprint $table) {
    $table->id();

    $table->string('title');
    $table->text('message');

    $table->string('platform'); // web / app / both
    $table->string('type'); // send_now / scheduled

    $table->timestamp('scheduled_at')->nullable();

    // Jewellery specific
    $table->string('jewellery_type')->nullable();
    $table->string('purity')->nullable(); // 22K
    $table->string('weight_range')->nullable();
    $table->decimal('price_change', 10,2)->nullable();

    $table->foreignId('collection_id')->nullable();

    $table->integer('customers')->default(0);

    $table->string('status')->default('pending'); // pending, sent, failed

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
