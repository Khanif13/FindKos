<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Kos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // ================================
        //  INFORMASI DASHBOARD USER
        // ================================
        $totalPesanan = Booking::where('user_id', $user->id)->count();

        $statusPesanan = Booking::where('user_id', $user->id)
            ->latest()
            ->value('status');


        // ================================
        //  REKOMENDASI KOS (POP BASED)
        // ================================

        // 1. Hitung total booking per kos
        $bookingCounts = Booking::select('kos_id', DB::raw('COUNT(*) as total_booking'))
            ->groupBy('kos_id');

        // 2. Hitung average rating per kos
        $ratingAverages = DB::table('reviews')
            ->select('kos_id', DB::raw('AVG(rating) as avg_rating'))
            ->groupBy('kos_id');

        // 3. Gabungkan dataset
        $data = Kos::leftJoinSub($bookingCounts, 'bc', function ($join) {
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


        // ================================
        // 4. MIN–MAX NORMALIZATION
        // ================================

        $minOrders = $data->min('total_booking');
        $maxOrders = $data->max('total_booking');

        $minRating = $data->min('avg_rating');
        $maxRating = $data->max('avg_rating');


        // ================================
        // 5. BOBOT VARIABEL
        // ================================
        $w1 = 0.7;   // Bobot popularitas (jumlah booking)
        $w2 = 0.3;   // Bobot kualitas (rating)


        // ================================
        // 6. HITUNG POPULARITY SCORE
        // ================================
        $rekomendasi = $data->map(function ($item) use ($minOrders, $maxOrders, $minRating, $maxRating, $w1, $w2) {

            // Normalisasi jumlah booking
            $normOrder = ($maxOrders == $minOrders)
                ? 1
                : ($item->total_booking - $minOrders) / ($maxOrders - $minOrders);

            // Normalisasi rating
            $normRating = ($maxRating == $minRating)
                ? 1
                : ($item->avg_rating - $minRating) / ($maxRating - $minRating);

            // Rumus skor popularitas
            $item->score = ($w1 * $normOrder) + ($w2 * $normRating);

            return $item;
        })
        ->sortByDesc('score')  
        ->take(6);


        // ================================
        // 7. TAMPILKAN KE DASHBOARD
        // ================================
        return view('user.dashboard', compact(
            'totalPesanan',
            'statusPesanan',
            'rekomendasi'
        ));
    }
}
