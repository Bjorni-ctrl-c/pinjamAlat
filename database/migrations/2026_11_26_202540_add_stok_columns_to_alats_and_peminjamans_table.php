<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alats', function (Blueprint $table) {
            if (!Schema::hasColumn('alats', 'stok_total')) {
                $table->unsignedInteger('stok_total')->default(1)->after('kategori');
            }
            if (!Schema::hasColumn('alats', 'stok_tersedia')) {
                $table->unsignedInteger('stok_tersedia')->default(1)->after('stok_total');
            }
        });

        // Samakan nilai awal stok_tersedia dengan stok_total untuk data lama
        DB::table('alats')->update([
            'stok_tersedia' => DB::raw('stok_total'),
        ]);

        Schema::table('peminjaman', function (Blueprint $table) {
            if (!Schema::hasColumn('peminjaman', 'jumlah')) {
                $table->unsignedInteger('jumlah')->default(1)->after('alat_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('alats', function (Blueprint $table) {
            if (Schema::hasColumn('alats', 'stok_tersedia')) {
                $table->dropColumn('stok_tersedia');
            }
        });

        Schema::table('peminjaman', function (Blueprint $table) {
            if (Schema::hasColumn('peminjaman', 'jumlah')) {
                $table->dropColumn('jumlah');
            }
        });
    }
};
