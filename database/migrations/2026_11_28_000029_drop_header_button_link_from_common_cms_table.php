<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The header button is now "Call us" (opens the contact numbers), so it has no link
        Schema::table('common_cms', function (Blueprint $table) {
            $table->dropColumn('header_button_link');
        });
    }

    public function down(): void
    {
        Schema::table('common_cms', function (Blueprint $table) {
            $table->string('header_button_link')->nullable()->after('header_button_text');
        });
    }
};
