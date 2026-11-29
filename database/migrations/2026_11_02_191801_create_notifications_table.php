<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Class responsible for migrating the notifications table.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Generates a notifications table with an id, timestamp, notification received as a boolean. Incorporates 
     * Laravel Polymorphism capability via the likes_or_comments field. 
     */
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->boolean('received'); 

            $table->morphs('like_or_comments'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
