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
        Schema::create('lead_collections', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('talent_id');
            $table->string('location');
            $table->text('superpowers')->nullable();
            $table->string('public_name');
            $table->text('avatar');
            $table->boolean('approved')->default(false);
            $table->boolean('availability_for_work')->default(false);
            $table->text('external_profiles')->nullable();
            $table->text('role')->nullable();
            $table->text('total_info')->nullable();
            $table->string('joined_date')->nullable();
            $table->string('state_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_collections');
    }
};
