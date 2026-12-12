<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('hotel_contacts', function (Blueprint $table) {
            $table->id();
            $table->string('whatsapp_number');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('location_eyebrow')->default('FIND YOUR WAY TO US');
            $table->string('location_title')->default('A little closer to <em>the sea.</em>');
            $table->string('address');
            $table->text('google_maps_url');
            $table->text('google_maps_embed_url');
            $table->string('contact_eyebrow')->default('WE WOULD LOVE TO HEAR FROM YOU');
            $table->string('contact_title')->default('Your Lovina escape starts here.');
            $table->string('contact_cta_label')->default('Get in touch');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hotel_contacts');
    }
};
