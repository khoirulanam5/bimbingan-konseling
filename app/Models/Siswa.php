<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';
    protected $primaryKey = 'siswa_id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['siswa_id','user_id','wali_kelas_id','nis','nama','tanggal_lahir','jenis_kelamin','alamat'];

    // One To One
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Many To One
    public function waliKelas()
    {
        return $this->belongsTo(WaliKelas::class, 'wali_kelas_id');
    }

    // One To Many
    public function konseling()
    {
        return $this->hasMany(Konseling::class, 'siswa_id');
    }
}
