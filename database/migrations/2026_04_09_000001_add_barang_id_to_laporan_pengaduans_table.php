<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('laporan_pengaduans', function (Blueprint $table) {
            $table->foreignId('barang_id')
                ->nullable()
                ->constrained('barangs')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('laporan_pengaduans', function (Blueprint $table) {
            $table->dropForeignKeyIfExists(['barang_id']);
            $table->dropColumn('barang_id');
        });
    }
};
