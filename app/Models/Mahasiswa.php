<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswas';

    protected $fillable = [
        'nim',
        'nama',
        'prodi',
        'jenis_kelamin',
        'nomor_hp',
        'email',
        'alamat',
        'foto',
    ];

    /**
     * URL foto mahasiswa untuk ditampilkan di halaman.
     */
    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('storage/'.$this->foto) : null;
    }
}
