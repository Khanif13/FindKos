<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\Request;

class HomeKosController extends Controller
{

    public function index()
    {
        $lokasi = Kos::select('lokasi')
                     ->distinct()
                     ->orderBy('lokasi')
                     ->get();

        return view('home', compact('lokasi'));
    }
    // ---------------------------------
    // 1. FITUR PENCARIAN KOS
    // ---------------------------------
    public function search(Request $request)
    {
        $query = Kos::query();

        if ($request->destination) {
            $query->where('lokasi', 'LIKE', '%' . $request->destination . '%');
        }

        if ($request->tipe_kos) {
            $query->where('tipe_kos', $request->tipe_kos);
        }

        if ($request->fasilitas) {
            $query->where('fasilitas', 'LIKE', '%' . $request->fasilitas . '%');
        }

        if ($request->price_range) {
            switch ($request->price_range) {
                case 'under_500':
                    $query->where('harga', '<', 500000);
                    break;
                case '500_1000':
                    $query->whereBetween('harga', [500000, 1000000]);
                    break;
                case 'above_1000':
                    $query->where('harga', '>', 1000000);
                    break;
            }
        }

        $results = $query->get();

        return view('home.search-results', compact('results'));
    }

    // ---------------------------------
    // 2. DETAIL HALAMAN KOS
    // ---------------------------------
    public function detail($id)
    {
        $kos = Kos::findOrFail($id);
        return view('home.detail-kos', compact('kos'));
    }
}
