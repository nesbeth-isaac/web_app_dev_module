<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Class that migrates the System Roles table. 
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {   
        /**
         * Generates a table with a unique, incrementing ID, access_level as a string and a corresponding timestamp. 
         */
        Schema::create('system_roles', function (Blueprint $table) {
            $table->id();
            $table->string('access_level');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::drop('system_roles');
    }
};
