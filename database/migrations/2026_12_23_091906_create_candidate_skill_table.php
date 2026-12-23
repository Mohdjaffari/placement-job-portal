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
    Schema::create('candidate_skill', function (Blueprint $table) {
        $table->foreignId('candidate_profile_id')->constrained()->cascadeOnDelete();
        $table->foreignId('skill_id')->constrained()->cascadeOnDelete();
        $table->string('proficiency', 32)->default('intermediate');

        $table->primary(['candidate_profile_id', 'skill_id']);
        $table->index(['skill_id', 'candidate_profile_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidate_skill');
    }
};
