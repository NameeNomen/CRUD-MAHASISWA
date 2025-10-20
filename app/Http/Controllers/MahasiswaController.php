<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use App\Models\Kelas; 

class MahasiswaController extends Controller
{
    public function index()
    {
        $data = Mahasiswa::with('kelas')->get();
        $kelas = Kelas::all();
        return view('mahasiswa.index', compact('data','kelas'));
    }
    // public function create(Request $request)
    // {
    //     Mahasiswa::create([
    //         'nama' => $request->nama,
    //         'nim' => $request->nim,
    //         'kelas_id' => $request->kelas_id,
    //         'alamat' => $request->alamat
    //     ]);
    // }
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required',
            'kelas_id' => 'required',
            'alamat' => 'required',
        ]);
        Mahasiswa::create([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'kelas_id' => $request->kelas_id,
            'alamat' => $request->alamat
        ]);

        return redirect()->back()->with('Akhirnya sukses juga😭','data dah masuk');
    }
   public function edit($id)
{
    $mhs = Mahasiswa::findOrFail($id);
    $kelas = Kelas::all(); 
    return view('mahasiswa.edit', compact('mhs', 'kelas'));
}
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required',
            'kelas_id' => 'required',
            'alamat' => 'required'
        ]);

        $mhs = Mahasiswa::findOrFail($id);
        $mhs->update($request->only('nama','nim','kelas_id','alamat'));

        return redirect()->route('mahasiswa.index')->with('yatta','data dah di update nih');
    }
    public function destroy(Mahasiswa $mahasiswa)
    {

        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')->with('yeeeeyyy','data berhasil ke hapus, selamat');
    }
}


