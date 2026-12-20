<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('chat_settings', function (Blueprint $table) {
            $table->id();
            $table->string('bot_name')->default('স্মার্ট সাপোর্ট অ্যাসিস্ট্যান্ট');
            $table->text('welcome_message')->nullable();
            $table->string('primary_color')->default('#2563eb');
            $table->boolean('enable_google_fallback')->default(true);
            $table->boolean('is_widget_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_settings');
    }
};
