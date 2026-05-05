<?php 
 
use Illuminate\Database\Migrations\Migration; 
use Illuminate\Support\Facades\DB; 
 
return new class extends Migration 
{ 
    public function up(): void 
    { 
        // Create the extension if it does not already exist. 
        // This enables UUID-related functions in PostgreSQL. 


        DB::statement('CREATE EXTENSION IF NOT EXISTS "pgcrypto"'); 
    } 
 
    public function down(): void 
    { 
        DB::statement('DROP EXTENSION IF EXISTS "pgcrypto"'); 
    } 
}; 