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
        Schema::create('billing_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_code')->unique();
            $table->foreignId('computer_id')->constrained();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('billing_package_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name')->default('Umum');
            $table->enum('billing_type', ['package', 'open']);
            $table->dateTime('start_time');
            $table->dateTime('end_time')->nullable();
            $table->integer('duration_minutes')->default(0);
            $table->integer('pc_total_cost')->default(0);
            $table->integer('fnb_total_cost')->default(0);
            $table->integer('grand_total')->default(0);
            $table->enum('payment_status', ['unpaid', 'paid'])->default('unpaid');
            $table->enum('session_status', ['active', 'completed'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('billing_sessions');
    }
};
