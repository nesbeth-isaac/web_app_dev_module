<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Class for migrating the group_access_levels table. 
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        /**
         * Generates a table with a incrementing, unique ID, access_level as a string and a corresponding timestamp. 
         */
        Schema::create('group_access_levels', function (Blueprint $table) {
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
        Schema::dropIfExists('group_access_levels');
    }
};
