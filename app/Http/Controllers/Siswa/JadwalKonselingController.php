<?php

namespace App\Http\Controllers\Siswa;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\JadwalKonseling;

class JadwalKonselingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jadwal_konseling = JadwalKonseling::orderBy('jadwal_id', 'asc')->get();
        return view('pages.siswa.jadwal_konseling.index', compact('jadwal_konseling'));
    }
}
