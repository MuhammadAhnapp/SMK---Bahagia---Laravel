<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registration_waves', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('period_label')->nullable();   // contoh: "November - Januari"
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedBigInteger('fee')->default(0); // biaya jalur Non-PSG (rupiah)
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('reg_number')->unique();
            $table->string('public_token', 64)->unique();   // untuk halaman bukti pendaftaran

            // Data diri
            $table->string('nama');
            $table->string('nik', 16)->unique();
            $table->string('nik_asal');                      // Banten / Non-Banten
            $table->string('tempat_lahir');
            $table->date('tgl_lahir');
            $table->string('jk');
            $table->string('agama');
            $table->text('alamat');
            $table->string('hp', 20);
            $table->string('email')->nullable();

            // Sekolah asal & pilihan
            $table->string('jenjang');
            $table->string('asal_sekolah');
            $table->unsignedSmallInteger('tahun_lulus');
            $table->foreignId('major_id')->nullable()->constrained('majors')->nullOnDelete();
            $table->string('jurusan_nama');                  // salinan nama jurusan saat mendaftar
            $table->string('jalur');                         // PSG / Non-PSG
            $table->string('wave_name')->nullable();
            $table->unsignedBigInteger('biaya')->nullable();

            // Orang tua / wali
            $table->string('ortu_nama');
            $table->string('ortu_hp', 20);
            $table->string('ortu_kerja');
            $table->boolean('yatim')->default(false);
            $table->boolean('pindahan')->default(false);

            // Proses verifikasi
            $table->string('status')->default('Menunggu verifikasi');
            $table->text('admin_note')->nullable();
            $table->timestamps();

            $table->index('status');
        });

        Schema::create('registration_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained('registrations')->cascadeOnDelete();
            $table->string('type');          // foto, kk, akta, ijazah, ...
            $table->string('path');          // disimpan di storage privat
            $table->string('original_name');
            $table->string('mime');
            $table->unsignedInteger('size');
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email');
            $table->string('subjek');
            $table->text('pesan');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['contact_messages', 'registration_documents', 'registrations', 'registration_waves'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
