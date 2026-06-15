<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Gallery Categories
        Schema::create('gallery_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        // Gallery
        Schema::create('gallery', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->string('title');
            $table->string('image');
            $table->boolean('status')->default(true);
            $table->timestamps();
            $table->foreign('category_id')->references('id')->on('gallery_categories')->onDelete('cascade');
        });

        // Event Types
        Schema::create('event_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        // Availability Calendar
        Schema::create('availability_calendar', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->enum('status', ['available', 'unavailable', 'pending'])->default('available');
            $table->timestamps();
        });

        // Reservations
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->unsignedBigInteger('event_type_id')->nullable();
            $table->integer('guests')->default(1);
            $table->date('date');
            $table->text('message')->nullable();
            $table->enum('status', ['nouă', 'contactat', 'confirmată', 'anulată'])->default('nouă');
            $table->timestamps();
            $table->foreign('event_type_id')->references('id')->on('event_types')->onDelete('set null');
        });

        // Services
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('icon')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        // Testimonials
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('text');
            $table->string('event_type')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        // Contact Messages
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->text('message');
            $table->enum('status', ['nou', 'citit', 'răspuns'])->default('nou');
            $table->timestamps();
        });

        // FAQ
        Schema::create('faq', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->text('answer');
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        // Newsletter
        Schema::create('newsletter', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->enum('status', ['subscribed', 'unsubscribed'])->default('subscribed');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('newsletter');
        Schema::dropIfExists('faq');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('services');
        Schema::dropIfExists('reservations');
        Schema::dropIfExists('availability_calendar');
        Schema::dropIfExists('event_types');
        Schema::dropIfExists('gallery');
        Schema::dropIfExists('gallery_categories');
    }
};
