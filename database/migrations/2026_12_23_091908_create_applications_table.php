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
    Schema::create('applications', function (Blueprint $table) {
        $table->id();
        $table->foreignId('opportunity_id')->constrained()->cascadeOnDelete();
        $table->foreignId('candidate_id')->constrained('users')->cascadeOnDelete();
        $table->string('status', 32)->default('submitted');
        $table->text('cover_note')->nullable();
        $table->string('cv_snapshot_path')->nullable();
        $table->timestamp('applied_at')->useCurrent();
        $table->timestamps();

        $table->unique(['opportunity_id', 'candidate_id'], 'uq_opp_candidate');
        $table->index(['opportunity_id', 'status', 'applied_at'], 'idx_app_pipeline');
        $table->index(['candidate_id', 'status']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
