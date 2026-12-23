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
    Schema::create('opportunity_skill', function (Blueprint $table) {
        $table->foreignId('opportunity_id')->constrained()->cascadeOnDelete();
        $table->foreignId('skill_id')->constrained()->cascadeOnDelete();
        $table->boolean('is_required')->default(true);

        $table->primary(['opportunity_id', 'skill_id']);
        $table->index(['skill_id', 'opportunity_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('opportunity_skill');
    }
};
