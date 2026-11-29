<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Class responsible for migrating the pivot table group_users
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     * Generates a group_user table with an id and three foreign keys linking to the tables group, user and group_access_levels
     */
    public function up(): void
    {   
        Schema::create('group_user', function (Blueprint $table) {
            
            $table -> id(); 
                        $table->timestamps();

            $table -> foreignId('group_id')
                   -> references('id')
                   -> on('groups')
                   -> constrained()
                   -> onDelete('cascade')
                   -> onUpdate('cascade');  
            
            $table -> foreignId('user_id')
                   -> references('id')
                   -> on('users')
                   -> constrained()
                   -> onDelete('cascade')
                   -> onUpdate('cascade'); 
            
            $table -> foreignId('group_access_level_id')
                   -> references('id')
                   -> on('group_access_levels')
                   -> constrained()
                   -> onDelete('cascade')
                   -> onUpdate('cascade'); 
            
            
            $table->unique(['user_id', 'group_id']); 

            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_user');
    }
};
