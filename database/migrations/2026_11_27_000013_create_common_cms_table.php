<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('common_cms', function (Blueprint $table) {
            $table->id();

            // Header
            $table->string('header_logo')->nullable();
            $table->string('header_logo_alt')->nullable();
            $table->string('contact_number')->nullable();
            $table->string('alternate_number')->nullable();
            $table->string('header_button_text')->nullable();
            $table->string('header_button_link')->nullable();

            // Footer
            $table->string('footer_logo')->nullable();
            $table->string('footer_logo_alt')->nullable();
            $table->string('brand_title')->nullable();
            $table->string('latest_product_title')->nullable();

            // Social media: link + optional custom icon per platform
            foreach (['facebook', 'instagram', 'twitter', 'youtube', 'linkedin'] as $platform) {
                $table->string($platform.'_link')->nullable();
                $table->string($platform.'_image')->nullable();
                $table->string($platform.'_image_alt')->nullable();
            }

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('common_cms');
    }
};
