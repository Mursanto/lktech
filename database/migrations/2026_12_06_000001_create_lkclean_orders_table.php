<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lkclean_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 40)->unique();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name');
            $table->string('customer_phone', 30);
            $table->string('customer_email')->nullable();
            $table->text('customer_address')->nullable();
            $table->string('package_name', 100);
            $table->unsignedInteger('unit_price');
            $table->unsignedInteger('original_unit_price');
            $table->unsignedInteger('quantity')->default(1);
            $table->boolean('express_addon')->default(false);
            $table->unsignedInteger('express_price')->default(0);
            $table->boolean('leather_addon')->default(false);
            $table->unsignedInteger('leather_price')->default(0);
            $table->string('delivery_option', 120);
            $table->unsignedInteger('delivery_fee')->default(0);
            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('discount')->default(0);
            $table->unsignedInteger('total_amount');
            $table->text('notes')->nullable();
            $table->string('payment_method', 50)->default('QRIS');
            $table->string('payment_status', 20)->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lkclean_orders');
    }
};
