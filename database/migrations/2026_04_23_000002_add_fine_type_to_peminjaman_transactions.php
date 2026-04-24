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
            $table->enum('fine_type', ['late', 'lost', 'damaged'])->nullable()->after('late_fee');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjaman_transactions', function (Blueprint $table) {
            $table->dropColumn('fine_type');
        });
    }
};
