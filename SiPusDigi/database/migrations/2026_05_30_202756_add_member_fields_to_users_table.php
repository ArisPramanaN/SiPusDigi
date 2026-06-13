<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('membership_type')->nullable()->after('role');
            $table->string('status')->default('active')->after('membership_type');
            $table->string('member_id')->nullable()->unique()->after('status');
            $table->string('tempat_lahir')->nullable()->after('member_id');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->string('jenis_kelamin')->nullable()->after('tanggal_lahir');
            $table->string('telepon')->nullable()->after('jenis_kelamin');
            $table->text('alamat')->nullable()->after('telepon');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'membership_type', 'status', 'member_id',
                'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin',
                'telepon', 'alamat'
            ]);
        });
    }
};