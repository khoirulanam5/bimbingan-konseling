<?php

namespace App\Http\Controllers\Siswa;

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
        $siswa = auth()->user()->siswa->siswa_id;

        $konseling = Konseling::with(['siswa', 'guruBk'])
            ->where('siswa_id', $siswa)
            ->latest('konseling_id')
            ->get();

        return view('pages.siswa.konseling.index', compact('konseling'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Konseling $konseling)
    {
        return view('pages.siswa.konseling.show', compact('konseling'));
    }

    /**
     * Display the specified resource.
     */
    public function print(Konseling $konseling)
    {
        return view('pages.siswa.konseling.print', compact('konseling'));
    }
}
