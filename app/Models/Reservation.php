<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Model Reservation (Berfungsi layaknya Entitas Ticket)
 * 
 * Merepresentasikan pencatatan histori pesanan tiket utama milik Customer.
 * Model ini menggunakan fitur SoftDeletes demi mencegah data reservasi/pemasukan hilang permanen dari sistem,
 * memfasilitasi kebutuhan Recycle Bin bagi admin.
 * 
 * @package App\Models
 */
class Reservation extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Kolom-kolom yang dapat diisi secara massal (Mass Assignment).
     * 
     * @var array<string>
     */
    protected $fillable = [
        'user_id',
        'booking_code',
        'title',
        'nik',
        'customer_name',
        'customer_email',
        'customer_phone',
        'total_passengers',
        'schedule_id',
        'seat_number',
        'total_price',
        'status'
    ];

    /**
     * Konversi (Type Casting) kolom status otomatis ke PHP Enum TransactionStatus 8.1.
     * Mengamankan agar input pada `$request` selalu divalidasi ke nilai yang sah.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'status' => \App\Enums\TransactionStatus::class,
    ];

    /**
     * Relasi jadwal penerbangan. (N - 1)
     * Sebuah tiket berkaitan dengan 1 buah jadwal transit.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    /**
     * Rincian tagihan ekstra/tambahan add-ons. (1 - N)
     * Relasi ke transaksi detil opsional dari tiket ini.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function details()
    {
        return $this->hasMany(ReservationDetail::class);
    }

    /**
     * Relasi manifesto penumpang (1 - N).
     * Seorang pemesan bisa membeli lebih dari satu kursi di dalam 1 kode booking.
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function passengers()
    {
        return $this->hasMany(Passenger::class);
    }

    /**
     * Relasi dengan user terdaftar (jika Guest, nilainya akan Null).
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
