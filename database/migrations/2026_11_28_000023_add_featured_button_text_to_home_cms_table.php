<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('home_cms', function (Blueprint $table) {
            $table->string('featured_button_text')->nullable()->after('featured_title');
        });
    }

    public function down(): void
    {
        Schema::table('home_cms', function (Blueprint $table) {
            $table->dropColumn('featured_button_text');
        });
    }
};
