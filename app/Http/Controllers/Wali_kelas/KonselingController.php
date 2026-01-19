<?php

namespace App\Http\Controllers\Wali_kelas;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Konseling;
use App\Models\Siswa;
use App\Models\GuruBk;

class KonselingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $waliKelasId = auth()->user()->waliKelas->wali_kelas_id;

        $konseling = Konseling::with(['siswa', 'guruBk'])
            ->whereHas('siswa', fn($q) => $q->where('wali_kelas_id', $waliKelasId))
            ->latest('konseling_id')
            ->get();

        return view('pages.wali_kelas.konseling.index', compact('konseling'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Konseling $konseling)
    {
        return view('pages.wali_kelas.konseling.show', compact('konseling'));
    }

    /**
     * Display the specified resource.
     */
    public function print(Konseling $konseling)
    {
        return view('pages.wali_kelas.konseling.print', compact('konseling'));
    }
}
