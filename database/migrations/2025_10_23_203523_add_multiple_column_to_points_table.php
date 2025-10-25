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
        Schema::table('points', function (Blueprint $table) {
            $table->decimal('discount_value', 10, 2)->default(0);
            $table->string('redemption_status')->default('available'); // available, redeemed, expired
            $table->timestamp('earned_at')->nullable();
            $table->timestamp('redeemed_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('points', function (Blueprint $table) {
            $table->decimal('discount_value', 10, 2)->default(0);
            $table->string('redemption_status')->default('available'); // available, redeemed, expired
            $table->timestamp('earned_at')->nullable();
            $table->timestamp('redeemed_at')->nullable();
        });
    }
};
