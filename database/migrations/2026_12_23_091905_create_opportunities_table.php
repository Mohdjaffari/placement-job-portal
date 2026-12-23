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
    Schema::create('opportunities', function (Blueprint $table) {
        $table->id();
        $table->foreignId('company_id')->constrained()->cascadeOnDelete();
        $table->string('title');
        $table->string('slug')->unique();
        $table->text('description');
        $table->string('employment_type', 32)->default('full_time');
        $table->string('work_mode', 32)->default('onsite');
        $table->string('city', 100)->nullable();
        $table->unsignedInteger('salary_min')->nullable();
        $table->unsignedInteger('salary_max')->nullable();
        $table->string('status', 32)->default('draft');
        $table->timestamp('deadline_at')->nullable();
        $table->timestamp('published_at')->nullable();
        $table->timestamps();

        $table->index(['status', 'employment_type', 'work_mode', 'published_at'], 'idx_opp_filter');
        $table->index(['company_id', 'status']);
        $table->index(['status', 'published_at']);
        if (in_array(Schema::getConnection()->getDriverName(), ['mysql', 'mariadb', 'pgsql'], true)) {
    $table->fullText(['title', 'description']);
}
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('opportunities');
    }
};
