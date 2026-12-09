<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->json('access_roles')->nullable()->after('role')->comment('Domain capabilities: mahasiswa, dosen');
        });

        // Backfill legacy role data into access_roles.
        // - admin   -> ['mahasiswa','dosen']
        // - dosen   -> ['dosen']   (deliberate product change: dosen now own the dosen scope)
        DB::table('users')->where('role', 'admin')->update(['access_roles' => json_encode(['mahasiswa', 'dosen'])]);
        DB::table('users')->where('role', 'dosen')->update(['access_roles' => json_encode(['dosen'])]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('access_roles');
        });
    }
};
