
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_upload', function (Blueprint $table) {
            $table->increments('id');
            $table->string('periode', 20)->nullable();
            $table->string('nama_file', 255);
            $table->integer('jumlah_data')->default(0);
            $table->timestamp('tanggal_upload')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_upload');
    }
};
