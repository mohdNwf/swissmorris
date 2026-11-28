<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('home_cms', function (Blueprint $table) {
            $table->string('blog_button_text')->nullable()->after('blog_title');
        });
    }

    public function down(): void
    {
        Schema::table('home_cms', function (Blueprint $table) {
            $table->dropColumn('blog_button_text');
        });
    }
};
