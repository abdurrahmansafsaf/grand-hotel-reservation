<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {

            $table->engine = 'InnoDB';

            $table->id();

            $table->foreignId('reservation_id')
                  ->constrained('reservations')
                  ->restrictOnDelete();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            $table->decimal('amount', 10, 2);

            $table->string('currency', 3)
                  ->default('TRY');

            $table->string('payment_method', 50)
                  ->default('iyzico');

            $table->string('conversation_id', 100)
                  ->unique();

            $table->string('payment_id', 100)
                  ->nullable()
                  ->unique();

            $table->string('token', 191)
                  ->nullable()
                  ->unique();

            $table->enum('status', [
                'pending',
                'paid',
                'failed',
                'cancelled',
                'refunded'
            ])->default('pending');

            $table->text('error_message')
                  ->nullable();

            $table->timestamp('paid_at')
                  ->nullable();

            $table->timestamps();

            $table->index(['reservation_id', 'status']);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};