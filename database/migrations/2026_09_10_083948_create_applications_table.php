<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('room_id')->constrained()->restrictOnDelete();
            $table->date('desired_move_in');
            $table->unsignedTinyInteger('desired_duration_months');
            $table->text('motivation');
            $table->string('status');
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('rejection_reason')->nullable();
            $table->unsignedTinyInteger('open_key')->nullable()->storedAs(
                "CASE WHEN `status` IN ('submitted', 'under_review') THEN 1 ELSE NULL END"
            );
            $table->timestamps();

            $table->unique(['user_id', 'room_id', 'open_key']);
            $table->index(['room_id', 'status']);
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
