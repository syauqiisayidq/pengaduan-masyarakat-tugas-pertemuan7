<?php

namespace App\Http\Controllers;

use App\Models\Masyarakat;
use Illuminate\Http\Request;

class MasyarakatController extends Controller
{
    public function index()
    {
        $masyarakats = Masyarakat::all();
        return view('masyarakats.index', compact('masyarakats'));
    }

    public function create()
    {
        return view('masyarakats.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nomor_ktp' => 'required|numeric|unique:masyarakats,nomor_ktp',
            'nomor_kk' => 'required|numeric',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'alamat' => 'required',
        ], [
            'nama.required' => 'Nama harus diisi.',

            'nomor_ktp.required' => 'Nomor KTP harus diisi.',
            'nomor_ktp.numeric' => 'Nomor KTP harus berupa angka.',
            'nomor_ktp.unique' => 'Nomor KTP sudah terdaftar.',

            'nomor_kk.required' => 'Nomor KK harus diisi.',
            'nomor_kk.numeric' => 'Nomor KK harus berupa angka.',

            'alamat.required' => 'Alamat harus diisi.',

            'jenis_kelamin.required' => 'Jenis kelamin harus diisi.',
            'jenis_kelamin.in' => 'Jenis kelamin harus laki-laki atau perempuan.',
        ]);

        Masyarakat::create([
            'nama' => $request->nama,
            'nomor_ktp' => $request->nomor_ktp,
            'nomor_kk' => $request->nomor_kk,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('masyarakats.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $masyarakat = Masyarakat::findOrFail($id);
        return view('masyarakats.edit', compact('masyarakat'));
    }

    public function update(Request $request, $id)
    {
        $masyarakat = Masyarakat::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'nomor_ktp' => 'required|numeric|unique:masyarakats,nomor_ktp,' . $id,
            'nomor_kk' => 'required|numeric',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'alamat' => 'required',
        ], [
            'nama.required' => 'Nama harus diisi.',

            'nomor_ktp.required' => 'Nomor KTP harus diisi.',
            'nomor_ktp.numeric' => 'Nomor KTP harus berupa angka.',
            'nomor_ktp.unique' => 'Nomor KTP sudah terdaftar.',

            'nomor_kk.required' => 'Nomor KK harus diisi.',
            'nomor_kk.numeric' => 'Nomor KK harus berupa angka.',

            'alamat.required' => 'Alamat harus diisi.',

            'jenis_kelamin.required' => 'Jenis kelamin harus diisi.',
            'jenis_kelamin.in' => 'Jenis kelamin harus laki-laki atau perempuan.',
        ]);

        $masyarakat->update([
            'nama' => $request->nama,
            'nomor_ktp' => $request->nomor_ktp,
            'nomor_kk' => $request->nomor_kk,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('masyarakats.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $masyarakat = Masyarakat::findOrFail($id);
        $masyarakat->delete();

        return redirect()->route('masyarakats.index')
            ->with('success', 'Data berhasil dihapus');
    }
}