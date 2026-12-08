<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 24)->unique();
            $table->string('customer_name', 100);
            $table->string('whatsapp', 24);
            $table->string('email', 150)->nullable();
            $table->string('product_slug', 60);
            $table->string('product_name', 100);
            $table->unsignedSmallInteger('quantity')->default(1);
            $table->date('event_date')->nullable();
            $table->string('budget', 60)->nullable();
            $table->string('delivery_method', 20);
            $table->text('address')->nullable();
            $table->text('design_notes');
            $table->string('status', 20)->default('baru')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
