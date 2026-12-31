<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tugas', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('judul');
            $t->string('mata_kuliah');
            $t->string('dosen')->nullable();
            $t->dateTime('tenggat');
            $t->string('prioritas')->default('sedang');
            $t->text('catatan')->nullable();
            $t->boolean('selesai')->default(false);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('tugas'); }
};
