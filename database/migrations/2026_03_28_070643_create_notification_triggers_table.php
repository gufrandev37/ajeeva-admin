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
       Schema::create('notification_triggers', function (Blueprint $table) {
    $table->id();
    $table->string('name'); // Gold Price Drop
    $table->string('type'); // behavioral / promotional
    $table->boolean('status')->default(true);
    $table->timestamp('last_used')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_triggers');
    }
};
