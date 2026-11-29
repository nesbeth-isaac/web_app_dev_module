<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Class responsible for migrating the comments table
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Generates columns for id, timestamp, and references post_id, user_id via foreign keys. Generates a content column limited 
     * to 200 characters.
     */
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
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
            
            $table -> string('content', 200); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
