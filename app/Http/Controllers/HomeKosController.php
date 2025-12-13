<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Kos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Wajib ada untuk Query Builder

class HomeKosController extends Controller
{
    public function index()
    {
        // 1. Ambil Data Lokasi (Untuk Dropdown Search)
        $lokasi = Kos::select('lokasi')
            ->distinct()
            ->orderBy('lokasi')
            ->get();

        // 2. --- ALGORITMA REKOMENDASI (POPULARITY BASED) ---

        // A. Hitung total booking per kos
        $bookingCounts = Booking::select('kos_id', DB::raw('COUNT(*) as total_booking'))
            ->groupBy('kos_id');

        // B. Hitung rata-rata rating per kos
        $ratingAverages = DB::table('reviews')
            ->select('kos_id', DB::raw('AVG(rating) as avg_rating'))
            ->groupBy('kos_id');

        // C. Gabungkan data Kos + Booking + Rating
        // Hanya ambil kos yang statusnya 'aktif'
        $data = Kos::where('status', 'aktif')
            ->leftJoinSub($bookingCounts, 'bc', function ($join) {
                $join->on('kos.id', '=', 'bc.kos_id');
            })
            ->leftJoinSub($ratingAverages, 'ra', function ($join) {
                $join->on('kos.id', '=', 'ra.kos_id');
            })
            ->select(
                'kos.*',
                DB::raw('COALESCE(bc.total_booking, 0) as total_booking'),
                DB::raw('COALESCE(ra.avg_rating, 0) as avg_rating')
            )
            ->get();

        // D. Normalisasi & Perhitungan Skor
        if ($data->count() > 0) {
            // Cari nilai Min/Max untuk rumus normalisasi
            $minOrders = $data->min('total_booking');
            $maxOrders = $data->max('total_booking');
            $minRating = $data->min('avg_rating');
            $maxRating = $data->max('avg_rating');

            // Bobot (70% Popularitas, 30% Rating)
            $w1 = 0.7;
            $w2 = 0.3;

            $rekomendasi = $data->map(function ($item) use ($minOrders, $maxOrders, $minRating, $maxRating, $w1, $w2) {

                // Rumus Normalisasi Min-Max
                // Jika max == min, beri nilai 0 untuk menghindari division by zero
                $normOrder = ($maxOrders == $minOrders)
                    ? 0
                    : ($item->total_booking - $minOrders) / ($maxOrders - $minOrders);

                $normRating = ($maxRating == $minRating)
                    ? 0
                    : ($item->avg_rating - $minRating) / ($maxRating - $minRating);

                // Hitung Skor Akhir
                $item->score = ($w1 * $normOrder) + ($w2 * $normRating);

                return $item;
            })
                ->sortByDesc('score') // Urutkan dari skor tertinggi
                ->take(6);            // Ambil 6 kos teratas

        } else {
            // Jika tidak ada data kos sama sekali
            $rekomendasi = collect();
        }

        // 3. Kirim $lokasi dan $rekomendasi ke View
        return view('home', compact('lokasi', 'rekomendasi'));
    }

    // ---------------------------------
    // FITUR PENCARIAN & DETAIL (TETAP SAMA)
    // ---------------------------------
    public function search(Request $request)
    {
        $query = Kos::query()->where('status', 'aktif'); // Tambahkan filter aktif

        if ($request->destination) {
            $query->where('lokasi', 'LIKE', '%'.$request->destination.'%');
        }

        if ($request->tipe_kos) {
            $query->where('tipe_kos', $request->tipe_kos);
        }

        if ($request->fasilitas) {
            $query->where('fasilitas', 'LIKE', '%'.$request->fasilitas.'%');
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

    public function detail($id)
    {
        $kos = Kos::findOrFail($id);

        return view('home.detail-kos', compact('kos'));
    }
}
