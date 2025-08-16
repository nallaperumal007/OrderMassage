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
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->string('room');
        $table->string('gender');
        $table->string('race');
        $table->time('checkin_time');
        $table->string('service');
        $table->decimal('total_amount', 8, 2);
        $table->decimal('discount_amount', 8, 2)->default(0);
        $table->string('payment_type');
        $table->text('payment_remark')->nullable();
        $table->string('outlet');
        $table->unsignedBigInteger('user_id');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
