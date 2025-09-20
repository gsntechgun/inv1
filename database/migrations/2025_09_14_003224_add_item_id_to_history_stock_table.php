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
        Schema::table('history_stock', function (Blueprint $table) {
            if (!Schema::hasColumn('history_stock', 'item_id')) {
                $table->unsignedBigInteger('item_id')->after('id');

                // Tambah foreign key dengan cascade delete
                $table->foreign('item_id')
                    ->references('id')
                    ->on('items')
                    ->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('history_stock', function (Blueprint $table) {
            if (Schema::hasColumn('history_stock', 'item_id')) {
                // Hapus foreign key dulu
                $table->dropForeign(['item_id']);
                $table->dropColumn('item_id');
            }
        });
    }
};
