<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kriterias', function (Blueprint $table) {
            $table->unsignedTinyInteger('bobot_awal')->default(5)->after('sifat');
            $table->string('keterangan')->nullable()->after('bobot');
        });

        Schema::table('penilaians', function (Blueprint $table) {
            $table->unique(['alternatif_id', 'kriteria_id'], 'penilaians_alt_krit_unique');
        });

        Schema::table('perhitungans', function (Blueprint $table) {
            $table->unsignedInteger('kuota_penerima')->default(1)->after('nama_sesi');
        });

        Schema::create('hasil_perhitungans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perhitungan_id')->constrained('perhitungans')->onDelete('cascade');
            $table->foreignId('alternatif_id')->constrained('alternatifs')->onDelete('cascade');
            $table->decimal('d_plus', 10, 4);
            $table->decimal('d_minus', 10, 4);
            $table->decimal('nilai_preferensi', 10, 4);
            $table->unsignedInteger('peringkat');
            $table->string('status_kelayakan', 50);
            $table->timestamps();

            $table->unique(['perhitungan_id', 'alternatif_id'], 'hasil_perhitungans_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_perhitungans');

        Schema::table('perhitungans', function (Blueprint $table) {
            $table->dropColumn('kuota_penerima');
        });

        Schema::table('penilaians', function (Blueprint $table) {
            $table->dropUnique('penilaians_alt_krit_unique');
        });

        Schema::table('kriterias', function (Blueprint $table) {
            $table->dropColumn(['bobot_awal', 'keterangan']);
        });
    }
};
