<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_us_cms', function (Blueprint $table) {
            $table->id();

            // Hero Section
            $table->string('hero_title')->nullable();
            $table->text('hero_description')->nullable();
            $table->string('hero_feature_1')->nullable();
            $table->string('hero_feature_2')->nullable();
            $table->string('hero_feature_3')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('hero_image_alt')->nullable();

            // Contact Card: Email
            $table->string('email_icon')->nullable();
            $table->string('email_icon_alt')->nullable();
            $table->string('email_title')->nullable();
            $table->text('email_description')->nullable();
            $table->string('email')->nullable();

            // Contact Card: Phone
            $table->string('phone_icon')->nullable();
            $table->string('phone_icon_alt')->nullable();
            $table->string('phone_title')->nullable();
            $table->text('phone_description')->nullable();
            $table->string('phone_number')->nullable();

            // Contact Card: Address / Store
            $table->string('address_icon')->nullable();
            $table->string('address_icon_alt')->nullable();
            $table->string('address_title')->nullable();
            $table->text('address_description')->nullable();
            $table->text('location')->nullable();

            // Contact Form
            $table->string('form_pretitle')->nullable();
            $table->string('form_title')->nullable();
            $table->text('form_subtitle')->nullable();
            $table->string('form_button_text')->nullable();

            // Quick Answers (FAQ repeater)
            $table->string('faq_title')->nullable();
            $table->text('faq_subtitle')->nullable();
            $table->longText('faqs')->nullable();

            // Social / Support panel
            $table->string('social_title')->nullable();
            $table->text('social_description')->nullable();
            $table->string('support_hours')->nullable();

            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_us_cms');
    }
};
