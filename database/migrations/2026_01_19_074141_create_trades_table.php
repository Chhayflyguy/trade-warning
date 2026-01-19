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
        Schema::create('trades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained()->onDelete('cascade');
            $table->string('symbol');
            $table->enum('direction', ['BUY', 'SELL']);
            $table->enum('status', ['OPEN', 'CLOSED', 'PENDING'])->default('OPEN');
            $table->decimal('entry_price', 15, 2);
            $table->decimal('stop_loss', 15, 2);
            $table->decimal('take_profit', 15, 2);
            $table->decimal('risk_percent', 5, 2);
            $table->decimal('reward_percent', 5, 2);
            $table->decimal('exit_price', 15, 2)->nullable();
            $table->decimal('pnl', 15, 2)->nullable();
            $table->string('setup_image_path')->nullable();
            $table->text('description')->nullable();
            $table->text('mistakes')->nullable();
            $table->dateTime('trade_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trades');
    }
};
