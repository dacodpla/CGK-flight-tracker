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
    Schema::create('flight_logs', function (Blueprint $table) {
        $table->id();
        $table->string('flight_number');
        $table->string('airline')->nullable();
        $table->string('from')->nullable();
        $table->string('to')->nullable();
        $table->string('status')->nullable();
        $table->text('note')->nullable(); // personal note
        $table->timestamps();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flight_logs');
    }
};
