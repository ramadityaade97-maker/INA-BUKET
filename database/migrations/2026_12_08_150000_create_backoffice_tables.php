<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->longText('value')->nullable();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('name', 120);
            $table->string('category', 80)->index();
            $table->string('category_label', 100);
            $table->text('description');
            $table->text('long_description')->nullable();
            $table->unsignedInteger('price')->nullable();
            $table->string('image', 255);
            $table->string('alt', 255)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->string('caption', 120);
            $table->string('image', 255);
            $table->string('alt', 255)->nullable();
            $table->string('variant', 20)->default('square');
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->text('quote');
            $table->string('name', 100);
            $table->string('meta', 120)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_placeholder')->default(false);
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('custom_sections', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow', 80)->nullable();
            $table->string('title', 160);
            $table->string('accent', 120)->nullable();
            $table->text('body')->nullable();
            $table->string('cta_label', 80)->nullable();
            $table->string('cta_url', 255)->nullable();
            $table->string('image', 255)->nullable();
            $table->string('layout', 30)->default('split');
            $table->string('theme', 20)->default('cream');
            $table->string('position', 30)->default('after_products');
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('faq_items', function (Blueprint $table) {
            $table->id();
            $table->string('question', 255);
            $table->text('answer');
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faq_items');
        Schema::dropIfExists('custom_sections');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('gallery_items');
        Schema::dropIfExists('products');
        Schema::dropIfExists('site_settings');
    }
};
