<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'operator', 'member') NOT NULL DEFAULT 'member'");

        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 20)->nullable()->after('email');
        });

        Schema::table('pc_categories', function (Blueprint $table) {
            $table->integer('member_hourly_rate')->nullable()->after('hourly_rate');
        });

        Schema::table('billing_sessions', function (Blueprint $table) {
            $table->foreignId('member_id')
                ->nullable()
                ->after('user_id')
                ->constrained('users')
                ->nullOnDelete();
        });

        Schema::table('session_fnb_orders', function (Blueprint $table) {
            $table->enum('order_status', ['pending', 'delivered'])
                ->default('pending')
                ->after('subtotal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('session_fnb_orders', function (Blueprint $table) {
            $table->dropColumn('order_status');
        });

        Schema::table('billing_sessions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('member_id');
        });

        Schema::table('pc_categories', function (Blueprint $table) {
            $table->dropColumn('member_hourly_rate');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('phone');
        });

        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'operator') NOT NULL DEFAULT 'operator'");
    }
};
