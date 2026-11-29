<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Class responsible for migrating the likes table. 
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Generates a table with columns for an id, timestamp, post_id and user_id as foreign keys. 
     */
    public function up(): void
    {
        Schema::create('likes', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table -> foreignId('post_id')
                   -> references('id')
                   -> on('posts')
                   -> constrained()
                   -> onDelete('cascade')
                   -> onUpdate('cascade'); 
            
            $table -> foreignId('user_id')
                   -> references('id')
                   -> on('users')
                   -> constrained()
                   -> onDelete('cascade')
                   -> onUpdate('cascade'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('likes');
    }
};
