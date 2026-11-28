<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_us_cms', function (Blueprint $table) {
            $table->dropColumn(['hero_feature_1', 'hero_feature_2', 'hero_feature_3']);
        });
    }

    public function down(): void
    {
        Schema::table('contact_us_cms', function (Blueprint $table) {
            $table->string('hero_feature_1')->nullable();
            $table->string('hero_feature_2')->nullable();
            $table->string('hero_feature_3')->nullable();
        });
    }
};
