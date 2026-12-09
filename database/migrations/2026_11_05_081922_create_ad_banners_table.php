<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ad_banners', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('position')->default('sidebar'); // header, sidebar, footer, between_content
            $table->string('ad_type')->default('custom_banner'); // custom_banner, google_adsense
            $table->string('sponsor_name')->nullable();
            $table->string('image_url')->nullable();
            $table->string('target_url')->nullable();
            $table->text('adsense_code')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_banners');
    }
};
