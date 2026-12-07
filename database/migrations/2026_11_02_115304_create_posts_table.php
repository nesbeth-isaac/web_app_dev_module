<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Class responsible for migrating the posts table
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Generates a table with an id, timestamp, foreign key user_id, foreign key group_id and content as string.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table -> foreignId('user_id')
                   -> references('id')
                   -> on('users')
                   -> constrained()
                   -> onDelete('cascade')
                   -> onUpdate('cascade');
            
            $table -> foreignId('group_id')
                   -> references('id')
                   -> on('groups')
                   -> constrained()
                   -> onDelete('cascade')
                   -> onUpdate('cascade'); 
            
            $table -> text('content'); 
            $table -> string('title'); 

            $table->string('image')->nullable();
        });
    
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
