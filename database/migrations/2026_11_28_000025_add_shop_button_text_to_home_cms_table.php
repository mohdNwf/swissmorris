<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('home_cms', function (Blueprint $table) {
            $table->string('shop_button_text')->nullable()->after('shop_location');
        });
    }

    public function down(): void
    {
        Schema::table('home_cms', function (Blueprint $table) {
            $table->dropColumn('shop_button_text');
        });
    }
};
