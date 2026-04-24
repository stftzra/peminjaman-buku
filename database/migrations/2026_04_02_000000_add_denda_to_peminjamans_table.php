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
        Schema::table('peminjamans', function (Blueprint $table) {
            // Add missing columns if they don't exist
            if (!Schema::hasColumn('peminjamans', 'tanggal_pinjam')) {
                $table->date('tanggal_pinjam')->after('buku_id');
            }
            if (!Schema::hasColumn('peminjamans', 'tanggal_kembali')) {
                $table->date('tanggal_kembali')->after('tanggal_pinjam');
            }
            if (!Schema::hasColumn('peminjamans', 'status')) {
                $table->enum('status', ['dipinjam', 'terlambat', 'dikembalikan'])->default('dipinjam')->after('tanggal_kembali');
            }
            if (!Schema::hasColumn('peminjamans', 'denda')) {
                $table->integer('denda')->default(0)->after('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            $table->dropColumn(['tanggal_pinjam', 'tanggal_kembali', 'status', 'denda']);
        });
    }
};
