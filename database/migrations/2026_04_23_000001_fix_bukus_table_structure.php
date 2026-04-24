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
            // Add missing columns if they don't exist
            if (!Schema::hasColumn('bukus', 'isbn')) {
                $table->string('isbn')->unique()->after('penerbit');
            }
            
            if (!Schema::hasColumn('bukus', 'cover')) {
                $table->string('cover')->nullable()->after('isbn');
            }
            
            if (!Schema::hasColumn('bukus', 'description')) {
                $table->text('description')->nullable()->after('cover');
            }
            
            if (!Schema::hasColumn('bukus', 'stock')) {
                $table->integer('stock')->default(0)->after('description');
            }
            
            if (!Schema::hasColumn('bukus', 'borrowed_count')) {
                $table->integer('borrowed_count')->default(0)->after('stock');
            }
            
            if (!Schema::hasColumn('bukus', 'status')) {
                $table->enum('status', ['available', 'borrowed', 'unavailable'])->default('available')->after('borrowed_count');
            }
        });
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
