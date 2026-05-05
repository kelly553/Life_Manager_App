<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void 
    { 
        Schema::create('categories', function (Blueprint $table) { 
            $table->uuid('id')->primary(); 

            // Foreign key to users.id 
            // UUID type must match the parent table's UUID column 
            $table->uuid('user_id'); 

            $table->string('name'); 
            $table->string('icon');               // emoji, e.g. "🍔" 
            $table->string('type')->default('expense');  // "expense" or "income" 

            // PostgreSQL stores this as a real boolean (true/false)
            $table->boolean('is_default')->default(false); 

            $table->string('color', 7);           // hex color e.g. "#FF5722" 
            $table->integer('order')->default(0); // display order in Flutter UI 
            $table->timestamps(); 

            // FOREIGN KEY: if a user is deleted, delete their categories too 
            $table->foreign('user_id') 
                  ->references('id') 
                  ->on('users') 
                  ->onDelete('cascade'); 

            // UNIQUE CONSTRAINT: user cannot have two categories with same name 
            $table->unique(['user_id', 'name']); 
        }); 
    } // Added the missing closing brace for the up method

    /**
     * Reverse the migrations.
     */
    public function down(): void 
    { 
        Schema::dropIfExists('categories'); 
    } 
};