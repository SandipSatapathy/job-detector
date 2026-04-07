<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_postings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // Who submitted it
            $table->string('title');
            $table->string('company_name')->nullable();
            $table->text('description');
            $table->string('contact_email')->nullable();
            $table->string('url')->nullable();
            
            // The Analysis Data
            $table->integer('risk_score')->default(0); // 0 to 100
            $table->boolean('is_fake')->default(false); 
            $table->json('reasons')->nullable(); // Stores the array of red flags
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_postings');
    }
};