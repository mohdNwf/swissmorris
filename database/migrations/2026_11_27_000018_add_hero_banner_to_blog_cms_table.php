<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blog_cms', function (Blueprint $table) {
            $table->string('hero_banner_image')->nullable()->after('id');
            $table->string('hero_banner_image_alt')->nullable()->after('hero_banner_image');
        });
    }

    public function down(): void
    {
        Schema::table('blog_cms', function (Blueprint $table) {
            $table->dropColumn(['hero_banner_image', 'hero_banner_image_alt']);
        });
    }
};
