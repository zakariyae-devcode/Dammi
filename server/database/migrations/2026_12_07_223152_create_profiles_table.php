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
        Schema::create('profiles', function (Blueprint $table) {
            $table->uuid("id")->primary();
            $table->string("first_name")->nullable();
            $table->string("last_name")->nullable();
            $table->string("cin")->unique()->nullable();
            $table->string("phone")->unique()->nullable();
            $table->string("city")->nullable();
            $table->string("address")->nullable();
            $table->foreignUuid("user_id")->unique()->constrained("users","id");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
