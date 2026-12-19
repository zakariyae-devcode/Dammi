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
        Schema::create('blood_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('requester_id')
            ->constrained('users')->cascadeOnDelete();
            $table->string('patient_name');
            $table->unsignedTinyInteger('patient_age');
            $table->foreignUuid('hospital_id')->constrained('hospitals')->cascadeOnDelete();
            $table->enum('blood_type', ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])->index();
            $table->unsignedTinyInteger('units_needed')->default(1);
            $table->unsignedTinyInteger('units_fulfilled')->default(0);
            $table->enum('urgency', ['normal', 'urgent', 'critical'])->default('normal');
            $table->string('contact_phone');
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected', 'fulfilled', 'expired'])
                  ->default('pending')->index();
            $table->foreignUuid('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blood_requests');
    }
};
