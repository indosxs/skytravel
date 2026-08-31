<?php

namespace App\Enums;

/**
 * Enum TransactionStatus
 *
 * Mengelola mapping data representasi status pesanan di seluruh layer (DB, Logic Control, Blade UI).
 * Berbasis PHP 8.1+ Unit Enum Pattern.
 * 
 * @package App\Enums
 */
enum TransactionStatus: string
{
    /** Status belum lunas / masih dalam keranjang */
    case PENDING = 'pending';

    /** Transaksi lunas, E-Ticket terbit */
    case SUCCESS = 'paid'; // Translates legacy 'paid'/'completed' to SUCCESS

    /** Transaksi secara paksa dibatalkan */
    case CANCELLED = 'cancelled';

    /** Transaksi melampaui batas hari transfer otomatis */
    case EXPIRED = 'expired';

    /**
     * Mengembalikan String UI Label dalam Bahasa Indonesia.
     * Dapat dipanggil melalui metode: `$transaction->status->label()`
     *
     * @return string Label teks UI ramah manusia.
     */
    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Menunggu Pembayaran',
            self::SUCCESS => 'Berhasil (Lunas)',
            self::CANCELLED => 'Dibatalkan',
            self::EXPIRED => 'Kadaluarsa',
        };
    }

    /**
     * Menerapkan rendering Utility Classes untuk UI Tailwind Badge Indicator
     * berdasarkan jenis warna yang di sesuaikan dengan kondisinya masing-masing.
     *
     * @return string Kumpulan CSS Tailwind untuk styling element `<span>`.
     */
    public function badgeColor(): string
    {
        return match ($this) {
            self::PENDING => 'bg-yellow-100 text-yellow-800 border-yellow-200',
            self::SUCCESS => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            self::CANCELLED => 'bg-red-100 text-red-800 border-red-200',
            self::EXPIRED => 'bg-slate-100 text-slate-800 border-slate-200',
        };
    }
}
