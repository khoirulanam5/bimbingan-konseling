<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WaliKelas extends Model
{
    use HasFactory;

    protected $table = 'wali_kelas';
    protected $primaryKey = 'wali_kelas_id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['wali_kelas_id','user_id','kelas_id','nip','nama'];

    // One To One
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // One To Many
    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'wali_kelas_id');
    }

    // One To One
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
}
