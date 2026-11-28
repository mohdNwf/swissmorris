<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('home_cms', function (Blueprint $table) {
            $table->string('new_arrival_pretitle')->nullable()->after('hero_slides');
            $table->string('testimonial_pretitle')->nullable()->after('brand_title');
            $table->string('testimonial_title')->nullable()->after('testimonial_pretitle');
        });
    }

    public function down(): void
    {
        Schema::table('home_cms', function (Blueprint $table) {
            $table->dropColumn(['new_arrival_pretitle', 'testimonial_pretitle', 'testimonial_title']);
        });
    }
};
