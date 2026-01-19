<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GuruBk extends Model
{
    use HasFactory;

    protected $table = 'guru_bk';
    protected $primaryKey = 'guru_bk_id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['guru_bk_id','user_id','nip','nama'];

    // One To One
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // One To Many
    public function jadwalKonseling()
    {
        return $this->hasMany(JadwalKonseling::class, 'guru_bk_id');
    }

    // One To Many
    public function konseling()
    {
        return $this->hasMany(Konseling::class, 'guru_bk_id');
    }
}
