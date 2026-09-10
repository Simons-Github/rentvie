<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->unique()->constrained()->restrictOnDelete();
            $table->foreignId('room_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->date('starts_on');
            $table->date('ends_on');
            $table->unsignedInteger('monthly_rent_cents');
            $table->unsignedInteger('deposit_cents');
            $table->string('status');
            $table->unsignedTinyInteger('occupies_room')->nullable()->storedAs(
                "CASE WHEN `status` IN ('pending_signature', 'active') THEN 1 ELSE NULL END"
            );
            $table->timestamps();

            $table->unique(['room_id', 'occupies_room']);
            $table->index(['room_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leases');
    }
};
