<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('common_cms', function (Blueprint $table) {
            $table->text('footer_description')->nullable()->after('footer_logo_alt');
            $table->string('footer_contact_title')->nullable()->after('latest_product_title');
            $table->string('footer_phone')->nullable()->after('footer_contact_title');
            $table->string('footer_email')->nullable()->after('footer_phone');
            $table->string('footer_legal_title')->nullable()->after('footer_email');
            $table->string('copyright_text')->nullable()->after('footer_legal_title');
        });
    }

    public function down(): void
    {
        Schema::table('common_cms', function (Blueprint $table) {
            $table->dropColumn(['footer_description', 'footer_contact_title', 'footer_phone', 'footer_email', 'footer_legal_title', 'copyright_text']);
        });
    }
};
