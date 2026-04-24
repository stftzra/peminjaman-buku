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
        Schema::table('peminjaman_transactions', function (Blueprint $table) {
            $table->enum('status', ['pending', 'borrowed', 'return_requested', 'returned', 'rejected', 'overdue'])->default('pending')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjaman_transactions', function (Blueprint $table) {
            $table->enum('status', ['borrowed', 'returned', 'overdue'])->default('borrowed')->change();
        });
    }
};
