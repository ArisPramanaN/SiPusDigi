<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('kota')->nullable()->after('alamat');
            $table->string('kelurahan')->nullable()->after('alamat');
            $table->string('kecamatan')->nullable()->after('alamat');
            $table->string('provinsi')->nullable()->after('alamat');
            $table->string('kode_pos', 10)->nullable()->after('alamat');
            $table->string('institusi')->nullable()->after('telepon');
            $table->string('jurusan')->nullable()->after('institusi');
            $table->string('nomor_identitas_akademik')->nullable()->after('jurusan');
            $table->string('kelas')->nullable()->after('nomor_identitas_akademik');
            $table->string('jenjang')->nullable()->after('kelas');
            $table->string('semester')->nullable()->after('jenjang');
            $table->string('mata_kuliah')->nullable()->after('semester');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'kota', 'kelurahan', 'kecamatan', 'provinsi', 'kode_pos',
                'institusi', 'jurusan', 'nomor_identitas_akademik',
                'kelas', 'jenjang', 'semester', 'mata_kuliah',
            ]);
        });
    }
};