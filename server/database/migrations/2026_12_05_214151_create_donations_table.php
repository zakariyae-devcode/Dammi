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
        Schema::create('donations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('blood_request_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('donor_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['pledged', 'completed', 'cancelled'])
                  ->default('pledged')->index();
            $table->timestamp('donated_at')->nullable();
            $table->timestamps();

            $table->unique(['blood_request_id', 'donor_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
