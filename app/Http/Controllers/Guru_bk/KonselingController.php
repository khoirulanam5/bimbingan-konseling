<?php

namespace App\Http\Controllers\Guru_bk;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Konseling;
use App\Models\Siswa;
use App\Models\GuruBk;

class KonselingController extends Controller
{
    private function GenerateId() 
    {
        $lastKonseling = Konseling::orderBy('konseling_id', 'desc')->first();
        $number = $lastKonseling ? intval(substr($lastKonseling->konseling_id, 2)) + 1 : 1;
        return 'BK' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $konseling = Konseling::with('siswa', 'guruBk')->orderBy('konseling_id', 'asc')->get();
        return view('pages.guru_bk.konseling.index', compact('konseling'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $siswa = Siswa::select('siswa_id', 'nama')->get();
        return view('pages.guru_bk.konseling.create', compact('siswa'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'siswa_id'       => 'required|string|max:20',
            'tanggal'        => 'required|date',
            'jam'            => 'required|date_format:H:i',
            'topik'          => 'required|string|max:255',
            'masalah'        => 'nullable|string',
            'hasil_konseling'=> 'nullable|string',
            'semester'       => 'required|in:Ganjil,Genap',
            'tahun_ajaran'   => 'required|string|max:20',
        ]);

        Konseling::create([
            'konseling_id'   => $this->GenerateId(),
            'siswa_id'       => $request->siswa_id,
            'guru_bk_id'     => auth()->user()->guruBk->guru_bk_id,
            'tanggal'        => $request->tanggal,
            'jam'            => $request->jam,
            'topik'          => $request->topik,
            'masalah'        => $request->masalah,
            'hasil_konseling'=> $request->hasil_konseling,
            'semester'       => $request->semester,
            'tahun_ajaran'   => $request->tahun_ajaran,
        ]);

        return redirect()->route('konseling.index')->with('success', 'Konseling berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Konseling $konseling)
    {
        return view('pages.guru_bk.konseling.show', compact('konseling'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Konseling $konseling)
    {
        $siswa = Siswa::select('siswa_id', 'nama')->get();
        return view('pages.guru_bk.konseling.edit', compact('konseling', 'siswa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Konseling $konseling)
    {
        $request->validate([
            'siswa_id'        => 'required|string|max:20',
            'tanggal'         => 'required|date',
            'jam'             => 'required|date_format:H:i',
            'topik'           => 'required|string|max:255',
            'masalah'         => 'nullable|string',
            'hasil_konseling' => 'nullable|string',
            'semester'        => 'required|in:Ganjil,Genap',
            'tahun_ajaran'    => 'required|string|max:20',
        ]);

        $konseling->update([
            'siswa_id'        => $request->siswa_id,
            'tanggal'         => $request->tanggal,
            'jam'             => $request->jam,
            'topik'           => $request->topik,
            'masalah'         => $request->masalah,
            'hasil_konseling' => $request->hasil_konseling,
            'semester'        => $request->semester,
            'tahun_ajaran'    => $request->tahun_ajaran,
        ]);

        return redirect()->route('konseling.index')->with('success', 'Konseling berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Konseling $konseling)
    {
        $konseling->delete();
        return redirect()->route('konseling.index')->with('success', 'Konseling berhasil dihapus.');
    }
}
