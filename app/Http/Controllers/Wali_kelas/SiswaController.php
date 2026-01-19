<?php

namespace App\Http\Controllers\Wali_kelas;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WaliKelas;
use App\Models\Siswa;
use App\Models\Kelas;

class SiswaController extends Controller
{
    private function GenerateIdUser() 
    {
        $lastUser = User::orderBy('user_id', 'desc')->first();
        $number = $lastUser ? intval(substr($lastUser->user_id, 3)) + 1 : 1;
        return 'USR' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    private function GenerateIdSiswa() 
    {
        $lastSiswa = Siswa::orderBy('siswa_id', 'desc')->first();
        $number = $lastSiswa ? intval(substr($lastSiswa->siswa_id, 3)) + 1 : 1;
        return 'SIS' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $siswa = Siswa::with('user', 'waliKelas.kelas')->where('wali_kelas_id', auth()->user()->waliKelas->wali_kelas_id)->orderBy('siswa_id', 'asc')->get();
        return view('pages.wali_kelas.siswa.index', compact('siswa'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $wali_kelas = WaliKelas::with('kelas')->get();
        return view('pages.wali_kelas.siswa.create', compact('wali_kelas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|string|max:20|unique:siswa,nis',
            'nama' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required|string|max:500',
            'username' => 'required|string|max:50|unique:user,username',
            'password' => 'required|string|min:4|confirmed',
        ]);

        $user = User::create([
            'user_id' => $this->GenerateIdUser(),
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'role' => 'siswa',
        ]);

        Siswa::create([
            'siswa_id' => $this->GenerateIdSiswa(),
            'user_id' => $user->user_id,
            'wali_kelas_id' => auth()->user()->waliKelas->wali_kelas_id,
            'nis' => $request->nis,
            'nama' => $request->nama,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('wali.siswa.index')->with('success', 'Siswa berhasil ditambahkan.');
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
    public function edit(Siswa $siswa)
    {
        $wali_kelas = WaliKelas::with('kelas')->get();
        return view('pages.wali_kelas.siswa.edit', compact('siswa', 'wali_kelas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nis' => 'required|string|max:20|unique:siswa,nis,' . $siswa->siswa_id . ',siswa_id',
            'nama' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required|string|max:500',
            'username' => 'required|string|max:50|unique:user,username,' . $siswa->user->user_id . ',user_id',
            'password' => 'nullable|string|min:4|confirmed',
        ]);

        $siswa->user->update([
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => $request->password ? bcrypt($request->password) : $siswa->user->password,
        ]);

        $siswa->update([
            'wali_kelas_id' => auth()->user()->waliKelas->wali_kelas_id,
            'nis' => $request->nis,
            'nama' => $request->nama,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('wali.siswa.index')->with('success', 'Siswa berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Siswa $siswa)
    {
        $siswa->user->delete();
        $siswa->delete();

        return redirect()->route('wali.siswa.index')->with('success', 'Siswa berhasil dihapus.');
    }
}
