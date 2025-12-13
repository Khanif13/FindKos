<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_booking',
        'user_id',
        'kos_id',
        'tanggal_masuk',
        'durasi_sewa',
        'total_harga',
        'status',
        'bukti_pembayaran',
    ];

    // Booking milik satu User (Penyewa)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Booking terkait dengan satu Kos
    public function kos()
    {
        return $this->belongsTo(Kos::class);
    }

}
