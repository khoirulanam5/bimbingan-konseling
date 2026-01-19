<?php

namespace App\Http\Controllers\Guru_bk;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\GuruBk;

class GuruBkController extends Controller
{
    private function GenerateIdUser() 
    {
        $lastUser = User::orderBy('user_id', 'desc')->first();
        $number = $lastUser ? intval(substr($lastUser->user_id, 3)) + 1 : 1;
        return 'USR' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    private function GenerateIdGuruBk() 
    {
        $lastGuruBk = GuruBk::orderBy('guru_bk_id', 'desc')->first();
        $number = $lastGuruBk ? intval(substr($lastGuruBk->guru_bk_id, 3)) + 1 : 1;
        return 'GBK' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $guru_bk = GuruBk::with('user')->orderBy('guru_bk_id', 'asc')->get();
        return view('pages.guru_bk.guru_bk.index', compact('guru_bk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.guru_bk.guru_bk.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|string|max:20|unique:guru_bk,nip',
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:user,username',
            'password' => 'required|string|min:4|confirmed',
        ]);

        $user = User::create([
            'user_id' => $this->GenerateIdUser(),
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'role' => 'guru_bk',
        ]);

        GuruBk::create([
            'guru_bk_id' => $this->GenerateIdGuruBk(),
            'user_id' => $user->user_id,
            'nip' => $request->nip,
            'nama' => $request->nama,
        ]);

        return redirect()->route('guru_bk.index')->with('success', 'Guru BK berhasil ditambahkan.');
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
    public function edit(GuruBk $guru_bk)
    {
        return view('pages.guru_bk.guru_bk.edit', compact('guru_bk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, GuruBk $guru_bk)
    {
        $request->validate([
            'nip' => 'required|string|max:20|unique:guru_bk,nip,' . $guru_bk->guru_bk_id . ',guru_bk_id',
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:user,username,' . $guru_bk->user->user_id . ',user_id',
            'password' => 'nullable|string|min:4|confirmed',
        ]);

        $guru_bk->update([
            'nip' => $request->nip,
            'nama' => $request->nama,
        ]);

        $guru_bk->user->update([
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => $request->password ? bcrypt($request->password) : $guru_bk->user->password,
        ]);

        return redirect()->route('guru_bk.index')->with('success', 'Guru BK berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(GuruBk $guru_bk)
    {
        $guru_bk->user->delete();
        $guru_bk->delete();

        return redirect()->route('guru_bk.index')->with('success', 'Guru BK berhasil dihapus.');
    }
}
