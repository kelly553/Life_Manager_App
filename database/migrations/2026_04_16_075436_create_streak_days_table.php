<?php 

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration 
{ 
    public function up(): void 
    { 
        Schema::create('streak_days', function (Blueprint $table) { 
            $table->uuid('id')->primary(); 
            $table->uuid('user_id'); 

            // Stores the date of the streak
            $table->date('date'); 
            $table->timestamps(); 

            $table->foreign('user_id') 
                  ->references('id') 
                  ->on('users') 
                  ->onDelete('cascade'); 

            // Ensures a user can only have one streak entry per day 
            $table->unique(['user_id', 'date']); 
        }); 
    } 

    public function down(): void 
    { 
        Schema::dropIfExists('streak_days'); 
    } 
};