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
        Schema::table('job_postings', function (Blueprint $table) {
            $table->string('risk_level')->after('risk_score')->default('Low');
            $table->boolean('is_confirmed_scam')->default(false)->after('is_fake');
            $table->timestamp('last_scanned_at')->nullable()->after('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_postings', function (Blueprint $table) {
            $table->dropColumn(['risk_level', 'is_confirmed_scam', 'last_scanned_at']);
        });
    }
};
