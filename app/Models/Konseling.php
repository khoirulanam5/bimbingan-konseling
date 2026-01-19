<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Konseling extends Model
{
    use HasFactory;

    protected $table = 'konseling';
    protected $primaryKey = 'konseling_id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['konseling_id','siswa_id','guru_bk_id','tanggal','jam','topik','masalah','hasil_konseling','semester','tahun_ajaran'];

    // Many To One
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    // Many To One
    public function guruBk()
    {
        return $this->belongsTo(GuruBk::class, 'guru_bk_id');
    }
}
