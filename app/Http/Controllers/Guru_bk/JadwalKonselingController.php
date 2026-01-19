<?php

namespace App\Http\Controllers\Guru_bk;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\JadwalKonseling;

class JadwalKonselingController extends Controller
{
    private function GenerateId() 
    {
        $lastJadwal = JadwalKonseling::orderBy('jadwal_id', 'desc')->first();
        $number = $lastJadwal ? intval(substr($lastJadwal->jadwal_id, 3)) + 1 : 1;
        return 'JK' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jadwal_konseling = JadwalKonseling::orderBy('jadwal_id', 'asc')->get();
        return view('pages.guru_bk.jadwal_konseling.index', compact('jadwal_konseling'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.guru_bk.jadwal_konseling.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'jam' => 'required|date_format:H:i',
            'topik' => 'required|string|max:255',
        ]);

        JadwalKonseling::create([
            'jadwal_id' => $this->GenerateId(),
            'guru_bk_id' => auth()->user()->guruBk->guru_bk_id,
            'tanggal' => $request->tanggal,
            'jam' => $request->jam,
            'topik' => $request->topik,
        ]);

        return redirect()->route('jadwal_konseling.index')->with('success', 'Jadwal konseling berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JadwalKonseling $jadwal_konseling)
    {
        return view('pages.guru_bk.jadwal_konseling.edit', compact('jadwal_konseling'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, JadwalKonseling $jadwal_konseling)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'jam' => 'required|date_format:H:i',
            'topik' => 'required|string|max:255',
        ]);

        $jadwal_konseling->update([
            'tanggal' => $request->tanggal,
            'jam' => $request->jam,
            'topik' => $request->topik,
        ]);

        return redirect()->route('jadwal_konseling.index')->with('success', 'Jadwal konseling berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JadwalKonseling $jadwal_konseling)
    {
        $jadwal_konseling->delete();
        return redirect()->route('jadwal_konseling.index')->with('success', 'Jadwal konseling berhasil dihapus.');
    }
}
