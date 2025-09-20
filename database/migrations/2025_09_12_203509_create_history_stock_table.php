<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('history_stock', function (Blueprint $table) {
            $table->id();
            $table->date('date');               // tanggal
            $table->string('item');             // barang
            $table->string('type');             // jenis
            $table->integer('quantity');        // jumlah
            $table->text('description')->nullable(); // keterangan, boleh kosong
            
            $table->timestamps();               // created_at dan updated_at
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('history_stock');
    }
};
