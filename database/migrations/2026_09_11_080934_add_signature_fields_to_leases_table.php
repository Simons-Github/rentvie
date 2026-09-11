<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
            $table->string('contract_pdf_disk')->nullable()->after('status');
            $table->string('contract_pdf_path')->nullable()->after('contract_pdf_disk');
            $table->timestamp('signed_at')->nullable()->after('contract_pdf_path');
            $table->string('signature_ip', 45)->nullable()->after('signed_at');
            $table->string('signature_name')->nullable()->after('signature_ip');
        });

        DB::table('leases')->where('status', 'pending_signature')->update(['status' => 'draft']);
        DB::table('leases')->where('status', 'active')->update(['status' => 'signed']);
        DB::table('leases')->where('status', 'cancelled')->update(['status' => 'void']);

        Schema::table('leases', function (Blueprint $table) {
            $table->unsignedTinyInteger('occupies_room')->nullable()->storedAs(
                "CASE WHEN `status` IN ('draft', 'sent', 'signed') THEN 1 ELSE NULL END"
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

        DB::table('leases')->where('status', 'draft')->update(['status' => 'pending_signature']);
        DB::table('leases')->where('status', 'sent')->update(['status' => 'pending_signature']);
        DB::table('leases')->where('status', 'signed')->update(['status' => 'active']);
        DB::table('leases')->where('status', 'void')->update(['status' => 'cancelled']);

        Schema::table('leases', function (Blueprint $table) {
            $table->dropColumn([
                'contract_pdf_disk',
                'contract_pdf_path',
                'signed_at',
                'signature_ip',
                'signature_name',
            ]);

            $table->unsignedTinyInteger('occupies_room')->nullable()->storedAs(
                "CASE WHEN `status` IN ('pending_signature', 'active') THEN 1 ELSE NULL END"
            );
            $table->unique(['room_id', 'occupies_room']);
        });
    }
};
