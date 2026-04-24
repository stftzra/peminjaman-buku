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
        Schema::table('bukus', function (Blueprint $table) {
            // Add columns without using after() to avoid dependency issues
            if (!Schema::hasColumn('bukus', 'isbn')) {
                $table->string('isbn')->nullable()->unique();
            }
            
            if (!Schema::hasColumn('bukus', 'cover')) {
                $table->string('cover')->nullable();
            }
            
            if (!Schema::hasColumn('bukus', 'description')) {
                $table->text('description')->nullable();
            }
            
            if (!Schema::hasColumn('bukus', 'stock')) {
                $table->integer('stock')->default(0);
            }
            
            if (!Schema::hasColumn('bukus', 'borrowed_count')) {
                $table->integer('borrowed_count')->default(0);
            }
            
            if (!Schema::hasColumn('bukus', 'status')) {
                $table->enum('status', ['available', 'borrowed', 'unavailable'])->default('available');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bukus', function (Blueprint $table) {
            $table->dropColumn(['cover', 'description', 'stock', 'borrowed_count', 'status']);
        });
    }
};
