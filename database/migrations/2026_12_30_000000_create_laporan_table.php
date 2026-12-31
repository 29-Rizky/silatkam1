<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', fn (Blueprint $t) => $t->string('role')->default('mahasiswa'));
        Schema::create('laporan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained();
            $t->enum('jenis', ['hilang', 'temuan']);
            $t->string('nama_barang', 100);
            $t->text('deskripsi');
            $t->string('lokasi', 150);
            $t->date('tanggal');
            $t->string('foto')->nullable();
            $t->enum('status', ['menunggu', 'disetujui', 'ditolak', 'selesai'])->default('menunggu');
            $t->text('alasan_penolakan')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('laporan');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
