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
            // Add missing columns safely without dependencies
            if (!Schema::hasColumn('bukus', 'isbn')) {
                $table->string('isbn')->nullable();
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

        // Add unique index for ISBN if it doesn't exist
        if (Schema::hasColumn('bukus', 'isbn')) {
            // Drop existing index if exists
            try {
                Schema::table('bukus', function (Blueprint $table) {
                    $table->dropUnique('bukus_isbn_unique');
                });
            } catch (\Exception $e) {
                // Index doesn't exist, continue
            }
            
            // Add unique index (MySQL compatible)
            Schema::table('bukus', function (Blueprint $table) {
                $table->unique('isbn', 'bukus_isbn_unique');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bukus', function (Blueprint $table) {
            $columnsToDrop = ['isbn', 'cover', 'description', 'stock', 'borrowed_count', 'status'];
            foreach ($columnsToDrop as $column) {
                if (Schema::hasColumn('bukus', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
