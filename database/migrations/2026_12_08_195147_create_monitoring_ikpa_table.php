
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('monitoring_ikpa', function (Blueprint $table) {
            $table->string('periode', 50);
            $table->char('kode_kppn', 3);
            $table->char('kode_ba', 3);
            $table->string('kode_satker', 10);
            $table->string('nama_satker', 255)->nullable();
            $table->string('keterangan', 30)->nullable();

            $table->decimal('revisi_dipa', 5, 2)->nullable();
            $table->decimal('deviasi_halaman_iii', 5, 2)->nullable();
            $table->decimal('nilai_aspek_perencanaan', 5, 2)->nullable();
            $table->decimal('penyerapan_anggaran', 5, 2)->nullable();
            $table->decimal('belanja_kontraktual', 5, 2)->nullable();
            $table->decimal('penyelesaian_tagihan', 5, 2)->nullable();
            $table->decimal('pengelolaan_up_tup', 5, 2)->nullable();
            $table->decimal('nilai_aspek_pelaksanaan', 5, 2)->nullable();
            $table->decimal('capaian_output', 5, 2)->nullable();
            $table->decimal('nilai_aspek_hasil', 5, 2)->nullable();
            $table->decimal('nilai_total', 5, 2)->nullable();
            $table->decimal('konversi_bobot', 5, 2)->nullable();
            $table->decimal('dispensasi_spm', 5, 2)->nullable();
            $table->decimal('nilai_akhir', 5, 2)->nullable();

            $table->timestamp('tanggal_upload')->useCurrent();

            $table->primary(['periode', 'kode_satker']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monitoring_ikpa');
    }
};
