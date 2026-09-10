<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('type');
            $table->unsignedInteger('monthly_rent_cents');
            $table->unsignedInteger('deposit_cents');
            $table->unsignedSmallInteger('size_sqm')->nullable();
            $table->date('available_from');
            $table->text('description');
            $table->string('video_tour_url')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_published', 'available_from']);
            $table->index('monthly_rent_cents');
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
