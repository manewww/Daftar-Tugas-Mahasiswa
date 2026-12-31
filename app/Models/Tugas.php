<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $table = 'tugas';
    protected $fillable = ['user_id', 'judul', 'mata_kuliah', 'dosen', 'tenggat', 'prioritas', 'catatan', 'selesai'];
    protected $casts = ['tenggat' => 'datetime', 'selesai' => 'boolean'];

    public function sisaWaktu(): string
    {
        if ($this->selesai) return 'Selesai';
        if ($this->tenggat->isPast()) return 'Terlambat';
        $hari = (int) now()->startOfDay()->diffInDays($this->tenggat->copy()->startOfDay());
        return match ($hari) { 0 => 'Hari ini', 1 => 'Besok', default => "$hari hari lagi" };
    }

    public function kelompok(): string
    {
        if ($this->selesai) return 'Sudah selesai';
        if ($this->tenggat->isPast()) return 'Lewat tenggat';
        return $this->tenggat->lte(now()->addDays(7)) ? 'Tujuh hari ke depan' : 'Masih lama';
    }
}
