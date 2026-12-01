<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('brands', function (Blueprint $table) {
            $table->string('category')->nullable();
            $table->string('brand_type')->nullable();
            $table->string('tagline', 160)->nullable();
            $table->unsignedSmallInteger('year_established')->nullable();
            $table->string('business_type')->nullable();
            $table->string('business_reg_no', 60)->nullable();
            $table->string('postal_code', 20)->nullable();
            $table->string('business_email')->nullable();
            $table->string('whatsapp', 30)->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->json('target_markets')->nullable();
            $table->json('shipping_methods')->nullable();
            $table->boolean('accepts_bulk')->default(false);
            $table->unsignedInteger('moq')->nullable();
            $table->json('certifications')->nullable();
            $table->json('certificate_files')->nullable();
            $table->text('quality_description')->nullable();
            $table->string('cover_path')->nullable();
            $table->json('gallery')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('brands', function (Blueprint $table) {
            $table->dropColumn([
                'category', 'brand_type', 'tagline', 'year_established', 'business_type', 'business_reg_no',
                'postal_code', 'business_email', 'whatsapp', 'facebook_url', 'instagram_url', 'linkedin_url',
                'target_markets', 'shipping_methods', 'accepts_bulk', 'moq', 'certifications',
                'certificate_files', 'quality_description', 'cover_path', 'gallery',
            ]);
        });
    }
};