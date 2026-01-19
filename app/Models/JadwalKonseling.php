<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JadwalKonseling extends Model
{
    use HasFactory;

    protected $table = 'jadwal_konseling';
    protected $primaryKey = 'jadwal_id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['jadwal_id','guru_bk_id','tanggal','jam','topik'];

    // Many To One
    public function guruBk()
    {
        return $this->belongsTo(GuruBk::class, 'guru_bk_id');
    }
}
