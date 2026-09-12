<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leases', function (Blueprint $table) {
            $table->dropUnique(['room_id', 'occupies_room']);
            $table->dropColumn('occupies_room');
        });

        Schema::table('leases', function (Blueprint $table) {
            $table->string('stripe_checkout_session_id')->nullable()->after('signature_name');
            $table->unsignedInteger('deposit_amount')->nullable()->after('stripe_checkout_session_id');
            $table->unsignedInteger('first_month_rent_amount')->nullable()->after('deposit_amount');
            $table->timestamp('paid_at')->nullable()->after('first_month_rent_amount');

            $table->unique('stripe_checkout_session_id');
        });

        Schema::table('leases', function (Blueprint $table) {
            $table->unsignedTinyInteger('occupies_room')->nullable()->storedAs(
                "CASE WHEN `status` IN ('draft', 'sent', 'signed', 'payment_pending', 'active') THEN 1 ELSE NULL END"
            );
            $table->unique(['room_id', 'occupies_room']);
        });
    }

    public function down(): void
    {
        Schema::table('leases', function (Blueprint $table) {
            $table->dropUnique(['room_id', 'occupies_room']);
            $table->dropColumn('occupies_room');
        });

        Schema::table('leases', function (Blueprint $table) {
            $table->dropUnique(['stripe_checkout_session_id']);
            $table->dropColumn([
                'stripe_checkout_session_id',
                'deposit_amount',
                'first_month_rent_amount',
                'paid_at',
            ]);
        });

        Schema::table('leases', function (Blueprint $table) {
            $table->unsignedTinyInteger('occupies_room')->nullable()->storedAs(
                "CASE WHEN `status` IN ('draft', 'sent', 'signed') THEN 1 ELSE NULL END"
            );
            $table->unique(['room_id', 'occupies_room']);
        });
    }
};
