<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function form($id)
    {
        $kos = Kos::findOrFail($id);
        return view('booking.form', compact('kos'));
    }

    public function store(Request $request, $id)
    {
        $kos = Kos::findOrFail($id);

        $request->validate([
            'tanggal_masuk' => 'required|date',
            'durasi_sewa'   => 'required',
        ]);

        Booking::create([
            'kode_booking'  => 'BK-' . strtoupper(Str::random(6)),
            'user_id'       => auth()->id(),
            'kos_id'        => $kos->id,
            'tanggal_masuk' => $request->tanggal_masuk,
            'durasi_sewa'   => $request->durasi_sewa,
            'total_harga'   => $kos->harga,
            'status'        => 'menunggu_konfirmasi',
        ]);

        return redirect()->route('dashboard-user')->with('success', 'Booking berhasil dibuat!');
    }
    public function userBookings()
{
    $bookings = Booking::with('kos')
        ->where('user_id', auth()->id())
        ->latest()
        ->get();

    return view('user.bookings', compact('bookings'));
}
public function uploadForm($id)
{
    $booking = Booking::where('id', $id)
                    ->where('user_id', auth()->id())
                    ->firstOrFail();

    return view('user.upload-bukti', compact('booking'));
}
public function uploadStore(Request $request, $id)
{
    $request->validate([
        'bukti' => 'required|image|max:2048',
    ]);

    $booking = Booking::where('id', $id)
                    ->where('user_id', auth()->id())
                    ->firstOrFail();

    // Upload file
    $path = $request->file('bukti')->store('bukti_pembayaran', 'public');

    // Update booking
    $booking->update([
        'bukti_pembayaran' => $path,
        'status' => 'menunggu_konfirmasi',
    ]);

    return redirect()->route('user.bookings')
                     ->with('success', 'Bukti pembayaran berhasil diupload!');
}
}
