<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->date('tgl_pengajuan_kembali')->nullable()->after('tgl_kembali');
            $table->text('alasan_perpanjangan')->nullable()->after('tgl_pengajuan_kembali');
            $table->string('surat_perpanjangan')->nullable()->after('alasan_perpanjangan');
            $table->enum('status_perpanjangan', ['none', 'pending', 'approved', 'rejected'])->default('none')->after('surat_perpanjangan');
        });
    }

    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropColumn([
                'tgl_pengajuan_kembali',
                'alasan_perpanjangan',
                'surat_perpanjangan',
                'status_perpanjangan'
            ]);
        });
    }
};