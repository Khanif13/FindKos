<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use App\Models\Review;
use App\Models\Booking;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, $id)
    {
        $request->validate([
            'rating'   => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string'
        ]);

        $kos = Kos::findOrFail($id);

        // Cek apakah user pernah booking kos ini dan sudah lunas
        $cekBooking = Booking::where('user_id', auth()->id())
                        ->where('kos_id', $kos->id)
                        ->where('status', 'lunas')
                        ->exists();

        if (! $cekBooking) {
            return back()->with('error', 'Anda belum memenuhi syarat untuk memberi review.');
        }

        // Cek apakah sudah pernah review sebelumnya
        $reviewExists = Review::where('user_id', auth()->id())
                            ->where('kos_id', $kos->id)
                            ->exists();

        if ($reviewExists) {
            return back()->with('error', 'Anda sudah memberi ulasan untuk kos ini.');
        }

        // Simpan review
        Review::create([
            'user_id'  => auth()->id(),
            'kos_id'   => $kos->id,
            'rating'   => $request->rating,
            'komentar' => $request->komentar
        ]);

        return back()->with('success', 'Review berhasil dikirim!');
    }
}
