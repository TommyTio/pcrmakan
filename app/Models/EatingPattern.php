<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
class EatingPattern extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terkait dengan model ini.
     */
    protected $table = 'eating_patterns';

    /**
     * Atribut yang dapat diisi secara massal (Mass Assignment).
     * Pastikan nama-nama ini sama dengan yang ada di migrasi database Anda.
     */
    protected $fillable = [
        'nama',
        'user_id',
        'nim',
        'skor_rutinitas',
        'frekuensi_skip',
        'dampak_begadang',
        'label_hasil',
        'rekomendasi',
    ];
    public function user()
{
    return $this->belongsTo(User::class);
}
}