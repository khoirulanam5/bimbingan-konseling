<?php

namespace App\Http\Controllers\Guru_bk;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WaliKelas;
use App\Models\Kelas;

class WaliKelasController extends Controller
{
    private function GenerateIdUser() 
    {
        $lastUser = User::orderBy('user_id', 'desc')->first();
        $number = $lastUser ? intval(substr($lastUser->user_id, 3)) + 1 : 1;
        return 'USR' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    private function GenerateIdWaliKelas() 
    {
        $lastWaliKelas = WaliKelas::orderBy('wali_kelas_id', 'desc')->first();
        $number = $lastWaliKelas ? intval(substr($lastWaliKelas->wali_kelas_id, 3)) + 1 : 1;
        return 'WK' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $wali_kelas = WaliKelas::with('user')->orderBy('wali_kelas_id', 'asc')->get();
        return view('pages.guru_bk.wali_kelas.index', compact('wali_kelas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kelas = Kelas::orderBy('kelas_id', 'asc')->pluck('nama_kelas', 'kelas_id');
        return view('pages.guru_bk.wali_kelas.create', compact('kelas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|string|max:20|unique:wali_kelas,kelas_id',
            'nip' => 'required|string|max:20|unique:wali_kelas,nip',
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:user,username',
            'password' => 'required|string|min:4|confirmed',
        ]);

        $user = User::create([
            'user_id' => $this->GenerateIdUser(),
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'role' => 'wali_kelas',
        ]);

        WaliKelas::create([
            'wali_kelas_id' => $this->GenerateIdWaliKelas(),
            'user_id' => $user->user_id,
            'kelas_id' => $request->kelas_id,
            'nip' => $request->nip,
            'nama' => $request->nama,
        ]);

        return redirect()->route('wali_kelas.index')->with('success', 'Wali Kelas berhasil ditambahkan.');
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
    public function edit(WaliKelas $wali_kelas)
    {
        $kelas = Kelas::orderBy('kelas_id', 'asc')->pluck('nama_kelas', 'kelas_id');
        return view('pages.guru_bk.wali_kelas.edit', compact('wali_kelas', 'kelas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, WaliKelas $wali_kelas)
    {
        $request->validate([
            'kelas_id' => 'required|string|max:20|unique:wali_kelas,kelas_id,' . $wali_kelas->wali_kelas_id . ',wali_kelas_id',
            'nip' => 'required|string|max:20|unique:wali_kelas,nip,' . $wali_kelas->wali_kelas_id . ',wali_kelas_id',
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:user,username,' . $wali_kelas->user->user_id . ',user_id',
            'password' => 'nullable|string|min:4|confirmed',
        ]);

        $wali_kelas->user->update([
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => $request->password ? bcrypt($request->password) : $wali_kelas->user->password,
        ]);

        $wali_kelas->update([
            'kelas_id' => $request->kelas_id,
            'nip' => $request->nip,
            'nama' => $request->nama,
        ]);

        return redirect()->route('wali_kelas.index')->with('success', 'Wali Kelas berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WaliKelas $wali_kelas)
    {
        $wali_kelas->user->delete();
        $wali_kelas->delete();

        return redirect()->route('wali_kelas.index')->with('success', 'Wali Kelas berhasil dihapus.');
    }
}
