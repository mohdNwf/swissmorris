<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Home page content (Admin → CMS Pages → Home Page)
        Schema::create('home_cms', function (Blueprint $table) {
            $table->id();

            // Hero slider: [{image, image_alt, title, description, button_text, button_link}, …]
            $table->json('hero_slides')->nullable();

            // Section titles
            $table->string('new_arrival_title')->nullable();
            $table->string('featured_title')->nullable();
            $table->string('brand_title')->nullable();
            $table->string('blog_pretitle')->nullable();
            $table->string('blog_title')->nullable();

            // Statistics: background + up to 3 [{count, title}]
            $table->string('statistics_background_image')->nullable();
            $table->string('statistics_background_image_alt')->nullable();
            $table->json('statistics')->nullable();

            // Shop / boutique
            $table->string('shop_image')->nullable();
            $table->string('shop_image_alt')->nullable();
            $table->string('shop_title')->nullable();
            $table->text('shop_location')->nullable();

            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_cms');
    }
};
