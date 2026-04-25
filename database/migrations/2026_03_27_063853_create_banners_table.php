<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::create('banners', function (Blueprint $table) {
        $table->id();

        $table->string('type'); // hero, bottom, offer
        $table->string('theme')->nullable();

        $table->string('title');
        $table->text('description')->nullable();

        $table->string('web_image');
        $table->string('mobile_image');

        $table->string('url')->nullable();

        $table->boolean('status')->default(1);

        // delay banner fields
        $table->integer('open_delay')->nullable();
        $table->integer('close_delay')->nullable();

        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
