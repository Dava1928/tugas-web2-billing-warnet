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
        Schema::create('session_fnb_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('billing_session_id')->constrained()->cascadeOnDelete();
            $table->foreignId('fnb_item_id')->constrained();
            $table->integer('quantity');
            $table->integer('unit_price');
            $table->integer('subtotal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('session_fnb_orders');
    }
};
