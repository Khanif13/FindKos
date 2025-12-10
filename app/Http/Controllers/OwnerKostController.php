<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OwnerKostController extends Controller
{
    public function index()
    {
        $kosts = Kos::where('user_id', auth()->id())->get();
        return view('owner.kost.index', compact('kosts'));
    }

    public function create()
    {
        return view('owner.kost.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kos'       => 'required',
            'lokasi'         => 'required',
            'alamat_lengkap' => 'required',
            'deskripsi'      => 'required',
            'fasilitas'      => 'required',
            'harga'          => 'required|numeric',
            'tipe_kos'       => 'required|in:putra,putri,campur',
            'sisa_kamar'     => 'required|integer',
            'foto_utama'     => 'nullable|image|max:2048'
        ]);

        $foto = null;
        if ($request->hasFile('foto_utama')) {
            $foto = $request->file('foto_utama')->store('foto_kos', 'public');
        }

        Kos::create([
            'user_id'        => auth()->id(),
            'nama_kos'       => $request->nama_kos,
            'slug'           => Str::slug($request->nama_kos) . '-' . uniqid(),
            'lokasi'         => $request->lokasi,
            'alamat_lengkap' => $request->alamat_lengkap,
            'deskripsi'      => $request->deskripsi,
            'fasilitas'      => $request->fasilitas,
            'harga'          => $request->harga,
            'tipe_kos'       => $request->tipe_kos,
            'sisa_kamar'     => $request->sisa_kamar,
            'foto_utama'     => $foto,
        ]);

        return redirect()->route('owner.kost.index')->with('success', 'Kost berhasil ditambahkan.');
    }

    public function edit(Kos $kost)
    {
        return view('owner.kost.edit', compact('kost'));
    }

    public function update(Request $request, Kos $kost)
    {
        $request->validate([
            'nama_kos'       => 'required',
            'lokasi'         => 'required',
            'alamat_lengkap' => 'required',
            'deskripsi'      => 'required',
            'fasilitas'      => 'required',
            'harga'          => 'required|numeric',
            'tipe_kos'       => 'required|in:putra,putri,campur',
            'sisa_kamar'     => 'required|integer',
            'foto_utama'     => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('foto_utama')) {
            $foto = $request->file('foto_utama')->store('foto_kos', 'public');
            $kost->foto_utama = $foto;
        }

        $kost->update([
            'nama_kos'       => $request->nama_kos,
            'lokasi'         => $request->lokasi,
            'alamat_lengkap' => $request->alamat_lengkap,
            'deskripsi'      => $request->deskripsi,
            'fasilitas'      => $request->fasilitas,
            'harga'          => $request->harga,
            'tipe_kos'       => $request->tipe_kos,
            'sisa_kamar'     => $request->sisa_kamar,
        ]);

        return redirect()->route('owner.kost.index')->with('success', 'Kost berhasil diperbarui.');
    }

    public function destroy(Kos $kost)
    {
        $kost->delete();
        return back()->with('success', 'Kost berhasil dihapus.');
    }
}
