<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';
    protected $primaryKey = 'kelas_id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['kelas_id','nama_kelas'];

    // One To One
    public function waliKelas()
    {
        return $this->hasOne(WaliKelas::class, 'kelas_id');
    }
}
