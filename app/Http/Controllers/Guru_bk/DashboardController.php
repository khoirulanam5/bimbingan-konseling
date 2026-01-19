<?php

namespace App\Http\Controllers\Guru_bk;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\WaliKelas;
use App\Models\Konseling;
use App\Models\JadwalKonseling;

class DashboardController extends Controller
{
    public function index()
    {
        $siswa = Siswa::count();
        $wali_kelas = WaliKelas::count();
        $konseling = Konseling::count();
        $jadwal_konseling = JadwalKonseling::count();
        
        return view('pages.guru_bk.dashboard.index', compact('siswa', 'wali_kelas', 'konseling', 'jadwal_konseling'));
    }
}
