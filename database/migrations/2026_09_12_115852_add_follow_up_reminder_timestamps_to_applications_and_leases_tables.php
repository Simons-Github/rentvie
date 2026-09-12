<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->timestamp('review_reminder_sent_at')->nullable()->after('rejection_reason');
            $table->index(['status', 'review_reminder_sent_at', 'created_at']);
        });

        Schema::table('leases', function (Blueprint $table) {
            $table->timestamp('signature_reminder_sent_at')->nullable()->after('signature_name');
            $table->index(['status', 'signature_reminder_sent_at', 'updated_at']);
        });
    }

    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropIndex(['status', 'review_reminder_sent_at', 'created_at']);
            $table->dropColumn('review_reminder_sent_at');
        });

        Schema::table('leases', function (Blueprint $table) {
            $table->dropIndex(['status', 'signature_reminder_sent_at', 'updated_at']);
            $table->dropColumn('signature_reminder_sent_at');
        });
    }
};
