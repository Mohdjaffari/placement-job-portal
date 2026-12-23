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
    Schema::create('companies', function (Blueprint $table) {
        $table->id();
        $table->foreignId('owner_user_id')->constrained('users')->cascadeOnDelete();
        $table->string('name');
        $table->string('slug')->unique();
        $table->string('industry', 100)->nullable();
        $table->string('city', 100)->nullable();
        $table->string('website')->nullable();
        $table->text('description')->nullable();
        $table->boolean('is_verified')->default(false);
        $table->timestamps();

        $table->index(['is_verified', 'city']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
