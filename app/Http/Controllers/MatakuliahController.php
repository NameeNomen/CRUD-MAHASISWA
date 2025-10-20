<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Matakuliah::all();
        return view('matakuliah.index',['awokawok'=> $data]);
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'=>'required',
            'dp'=>'required',
            'deskripsi'=>'required'
        ]);
       Matakuliah::create([
        'nama'=>$request->nama,
        'dp'=>$request->dp,
        'deskripsi'=>$request->deskripsi,
       ]);
       return redirect()->back()->with('succes','berhasil cok');
       
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $matkul= Matakuliah::findOrFail($id);
        return view('matakuliah.index',['wkwk'=> $matkul]);
    }

    public function update(Request $request, Matakuliah $matakuliah)
    {
        $request->validate([
            'nama'=>'required',
            'dp'=>'required',
            'deskripsi'=>'required'
        ]);
         $matkul= Matakuliah::findOrFail($id);
        return view('matakuliah.index',['wkwk'=> $matkul]);
    }

    public function destroy(Matakuliah $matakuliah)
    {
        return redirect()->route('matakuliah.index')->with('succes','dihapus');
        }
}
