<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone');
            $table->string('delivery_city')->nullable();
            $table->text('delivery_address');
            $table->decimal('subtotal', 8, 2);
            $table->decimal('delivery_charge', 8, 2)->default(40.00);
            $table->decimal('discount', 8, 2)->default(0);
            $table->decimal('total', 8, 2);
            $table->enum('status', [
                'pending',
                'confirmed',
                'cooking',
                'out_for_delivery',
                'delivered',
                'cancelled'
            ])->default('pending');
            $table->string('payment_method')->default('cash_on_delivery');
            $table->text('notes')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
