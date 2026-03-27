<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration 
{
    public function up(): void
    {
        Schema::create('user_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // App & Display
            $table->string('theme')->default('dark'); // light | dark | auto
            $table->boolean('show_compass')->default(true);
            $table->boolean('show_scale_bar')->default(false);
            $table->boolean('show_speed_limit')->default(true);
            $table->tinyInteger('text_size')->default(2); // 1=small, 2=medium, 3=large

            // Navigation
            $table->string('default_transport')->default('car'); // car | walk | bus
            $table->boolean('avoid_tolls')->default(false);
            $table->boolean('avoid_highways')->default(false);
            $table->boolean('avoid_ferries')->default(false);

            // Your Vehicles
            $table->string('engine_type')->default('petrol'); // petrol | diesel | electric | hybrid | cng

            // Location & Privacy
            $table->boolean('share_location')->default(true);
            $table->boolean('store_trip_history')->default(true);
            $table->boolean('share_anonymous_data')->default(false);

            // Notifications
            $table->boolean('notify_trip_started')->default(true);
            $table->boolean('notify_driver_nearby')->default(true);
            $table->boolean('notify_trip_completed')->default(true);
            $table->boolean('notify_traffic_alerts')->default(false);
            $table->boolean('notify_sos')->default(true);

            $table->timestamps();

            $table->unique('user_id'); // one row per user
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_settings');
    }
};
