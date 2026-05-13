<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = Mahasiswa::all();
        return view('mahasiswa.index',
        compact('mahasiswa'));
    }
    public function create()
    {
        return view('mahasiswa.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required',
            'nim' => 'required|unique:mahasiswas|alpha_num',
            'program_studi' => 'required',
            'angkatan' => 'required|numeric|min:2000' 
        ]);
        Mahasiswa::create($request->all());
        return redirect('/mahasiswa');
    }
    public function edit($id)
    {
        $mahasiswa = mahasiswa::findOrFail($id);
        return view('mahasiswa.edit',
        compact('mahasiswa'));
    }
    public function update(Request $request, $id)
{
        $request->validate([
        'nama_lengkap' => 'required',
        'nim' => 'required',
        'program_studi' => 'required',
        'angkatan' => 'required'
    ]);

    $mahasiswa = Mahasiswa::findOrFail($id);

    $mahasiswa->update($request->all());

    return redirect('/mahasiswa');
}
    public function destroy($id)
    {
    $mahasiswa = Mahasiswa::findOrFail($id);

    $mahasiswa->delete();

    return redirect('/mahasiswa');
    }
    public function show($id)
    {
        $mhs = Mahasiswa::findOrFail($id);
        return view('mahasiswa.show',
        compact('mhs'));
    }

    //
}
