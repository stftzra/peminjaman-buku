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
            // Add foreign key constraints if they don't exist
            if (!Schema::hasColumn('peminjaman_transactions', 'user_id')) {
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
            }
            
            if (!Schema::hasColumn('peminjaman_transactions', 'buku_id')) {
                $table->foreignId('buku_id')->constrained()->onDelete('cascade');
            }
            
            if (!Schema::hasColumn('peminjaman_transactions', 'borrow_date')) {
                $table->date('borrow_date');
            }
            
            if (!Schema::hasColumn('peminjaman_transactions', 'due_date')) {
                $table->date('due_date');
            }
            
            if (!Schema::hasColumn('peminjaman_transactions', 'return_date')) {
                $table->date('return_date')->nullable();
            }
            
            if (!Schema::hasColumn('peminjaman_transactions', 'status')) {
                $table->enum('status', ['borrowed', 'returned', 'overdue'])->default('borrowed');
            }
            
            if (!Schema::hasColumn('peminjaman_transactions', 'late_fee')) {
                $table->integer('late_fee')->default(0);
            }
            
            if (!Schema::hasColumn('peminjaman_transactions', 'notes')) {
                $table->text('notes')->nullable();
            }
            
            // Add timestamps if they don't exist
            if (!Schema::hasColumn('peminjaman_transactions', 'created_at')) {
                $table->timestamps();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjaman_transactions', function (Blueprint $table) {
            $columnsToDrop = ['user_id', 'buku_id', 'borrow_date', 'due_date', 'return_date', 'status', 'late_fee', 'notes', 'created_at', 'updated_at'];
            foreach ($columnsToDrop as $column) {
                if (Schema::hasColumn('peminjaman_transactions', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
