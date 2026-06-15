<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->string('token')->unique()->index();
            $table->string('visitor_name')->nullable();
            $table->string('visitor_contact')->nullable(); // email or phone
            $table->enum('status', ['nouă', 'în curs', 'rezolvată', 'închisă'])->default('nouă');
            $table->boolean('has_admin_reply')->default(false);
            $table->timestamp('last_message_at')->nullable();
            $table->timestamps();
            $table->index('created_at');
        });

        Schema::create('conversation_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained('conversations')->onDelete('cascade');
            $table->enum('sender_type', ['visitor', 'admin'])->default('visitor');
            $table->string('sender_name')->nullable();
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
            $table->index(['conversation_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversation_messages');
        Schema::dropIfExists('conversations');
    }
};
