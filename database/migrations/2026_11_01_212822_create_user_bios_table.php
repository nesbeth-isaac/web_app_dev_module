<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Class responsible for creating and migrating the User Bios table. 
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {   
        /** 
         * Generates columns for ID, bio limited to 100 characters and user_id as a foreign key. 
         * */

        Schema::create('user_bios', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table -> string('bio', 100); 
            $table -> foreignId('user_id')
                   -> references('id')
                   -> on('users')
                   -> unique()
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
        Schema::dropIfExists('user_bios');
    }
};
