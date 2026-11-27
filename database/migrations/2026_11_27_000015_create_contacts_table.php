<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Enquiries from the website contact form / product "Enquire" buttons
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('country_code', 10)->nullable();
            $table->string('phone')->nullable();
            $table->string('topic')->nullable();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete()->comment('watch the enquiry is about');
            $table->longText('message')->nullable();
            $table->boolean('has_read')->default(false);
            $table->boolean('replied')->default(false);
            $table->timestamps();

            $table->index(['has_read', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
