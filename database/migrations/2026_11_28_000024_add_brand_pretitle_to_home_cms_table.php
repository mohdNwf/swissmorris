<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('home_cms', function (Blueprint $table) {
            $table->string('brand_pretitle')->nullable()->after('featured_button_text');
        });
    }

    public function down(): void
    {
        Schema::table('home_cms', function (Blueprint $table) {
            $table->dropColumn('brand_pretitle');
        });
    }
};
