<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Class that migrates the groups table.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {   
        /**
         * Generates a table with a unique, incrementing ID, group_name limited to 40 characters and corresponding timestamp. 
         */
        Schema::create('groups', function (Blueprint $table) {
            $table->id();
            $table->string('group_name', 40);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('groups');
    }
};
