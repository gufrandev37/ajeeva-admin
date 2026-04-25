<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();

            // Basic Info
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();

            // Address Info (based on your filter UI)
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->string('pincode')->nullable();

            // Loyalty System
            $table->string('tier')->default('Silver'); // Silver / Gold / Platinum

            // Status (your toggle button)
            $table->boolean('status')->default(true);

            // Activity Tracking
            $table->timestamp('last_order_at')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('customers');
    }
};