<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained('orders')->cascadeOnDelete();
            $table->string('payment_code', 40)->unique();
            $table->enum('method', ['bank_transfer', 'qris', 'ewallet', 'cod'])->default('bank_transfer');
            $table->decimal('amount', 12, 2);
            $table->enum('status', [
                'unpaid',
                'waiting_verification',
                'paid',
                'rejected',
                'refunded',
            ])->default('unpaid')->index();
            $table->string('proof_image')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->string('notes', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
