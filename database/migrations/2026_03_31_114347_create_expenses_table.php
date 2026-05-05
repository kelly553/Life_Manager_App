<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void 
    { 
        Schema::create('expenses', function (Blueprint $table) { 
            $table->uuid('id')->primary(); 
            $table->uuid('user_id'); 
            $table->uuid('category_id'); 

            // Correct choice: decimal is mandatory for currency
            $table->decimal('amount', 12, 2); 
            
            $table->timestamp('logged_at'); 
            $table->text('note')->nullable(); 
            $table->timestamps(); 

            // Foreign key to Users
            $table->foreign('user_id') 
                  ->references('id') 
                  ->on('users') 
                  ->onDelete('cascade'); 

            // Foreign key to Categories
            $table->foreign('category_id') 
                  ->references('id') 
                  ->on('categories') 
                  ->onDelete('restrict'); 

            // Performance Indexes
            $table->index('logged_at'); 
            $table->index(['user_id', 'logged_at']); 
        }); 
    } 

    public function down(): void 
    { 
        // Best practice: Always drop foreign keys before dropping the table 
        // though dropIfExists handles this in most modern Laravel versions.
        Schema::dropIfExists('expenses'); 
    } 
};