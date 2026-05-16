<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
   Schema::create('eating_patterns', function (Blueprint $table) {
    $table->id();
    $table->string('nama');
    $table->string('nim');
    $table->float('skor_rutinitas');
    $table->float('frekuensi_skip');
    $table->float('dampak_begadang');
    $table->string('label_hasil');
    $table->string('rekomendasi');
    $table->timestamps();
});
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eating_patterns');
    }
};
