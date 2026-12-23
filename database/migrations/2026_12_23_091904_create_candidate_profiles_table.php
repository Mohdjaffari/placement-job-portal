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
    Schema::create('candidate_profiles', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
        $table->string('headline')->nullable();
        $table->string('city', 100)->nullable();
        $table->unsignedTinyInteger('experience_years')->default(0);
        $table->text('education')->nullable();
        $table->text('experience_summary')->nullable();
        $table->string('availability_status', 32)->default('open');
        $table->string('cv_path')->nullable();
        $table->string('portfolio_url')->nullable();
        $table->timestamps();

        $table->index(['availability_status', 'city', 'experience_years'], 'idx_candidate_search');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidate_profiles');
    }
};
