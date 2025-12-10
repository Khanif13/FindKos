<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class OwnerBookingController extends Controller
{
    // List pesanan masuk untuk owner
    public function index()
    {
        $bookings = Booking::with(['user', 'kos'])
            ->whereHas('kos', fn($q) => $q->where('user_id', auth()->id()))
            ->orderBy('created_at', 'desc')
            ->get();

        return view('owner.bookings.index', compact('bookings'));
    }

    // Owner menyetujui pembayaran
    public function approve($id)
    {
        $booking = Booking::findOrFail($id);

        $booking->update([
            'status' => 'lunas'
        ]);

        return back()->with('success', 'Pembayaran telah dikonfirmasi.');
    }

    // Owner menolak pembayaran
    public function reject($id)
    {
        $booking = Booking::findOrFail($id);

        $booking->update([
            'status' => 'dibatalkan'
        ]);

        return back()->with('success', 'Pembayaran telah ditolak.');
    }

    public function history()
    {
        $bookings = Booking::whereHas('kos', function ($q) {
                $q->where('user_id', auth()->id());
            })
            ->whereIn('status', ['lunas', 'dibatalkan']) // booking yang sudah selesai
            ->latest()
            ->get();

        return view('owner.bookings.history', compact('bookings'));
    }


}
