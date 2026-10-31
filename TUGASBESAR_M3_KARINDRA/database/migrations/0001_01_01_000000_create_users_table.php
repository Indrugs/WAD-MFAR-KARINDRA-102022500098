<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

// Menggantikan migrasi bawaan Laravel. Aman dijalankan di database laundry_abah
// yang sudah punya tabel `pengguna` (data lama tidak dihapus).
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pengguna')) {
            // Database kosong: buat tabel baru
            Schema::create('pengguna', function (Blueprint $table) {
                $table->id('id_user');
                $table->string('nama', 100);
                $table->string('email', 100)->unique();
                $table->string('no_hp', 20)->unique();
                $table->string('password');
                $table->rememberToken();
            });
        } elseif (!Schema::hasColumn('pengguna', 'remember_token')) {
            // Tabel lama: tambah kolom untuk fitur "Ingat saya"
            Schema::table('pengguna', function (Blueprint $table) {
                $table->rememberToken();
            });
        }

        // Kata sandi lama berupa teks biasa -> di-hash (yang sudah di-hash dilewati)
        foreach (DB::table('pengguna')->get() as $u) {
            if (password_get_info($u->password)['algo'] === null) {
                DB::table('pengguna')
                    ->where('id_user', $u->id_user)
                    ->update(['password' => Hash::make($u->password)]);
            }
        }

        // Penyimpan sesi login (SESSION_DRIVER=database)
        if (!Schema::hasTable('sessions')) {
            Schema::create('sessions', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->foreignId('user_id')->nullable()->index();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->longText('payload');
                $table->integer('last_activity')->index();
            });
        }
    }

    public function down(): void
    {
        // Tabel `pengguna` sengaja tidak dihapus agar data lama aman
        Schema::dropIfExists('sessions');
    }
};
