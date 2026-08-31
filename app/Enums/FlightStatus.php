<?php

namespace App\Enums;

enum FlightStatus: string
{
    case SCHEDULED = 'scheduled';
    case ON_TIME = 'on_time';
    case DELAYED = 'delayed';
    case BOARDING = 'boarding';
    case DEPARTED = 'departed';
    case ARRIVED = 'arrived';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::SCHEDULED => 'Terjadwal',
            self::ON_TIME => 'Tepat Waktu',
            self::DELAYED => 'Terlambat',
            self::BOARDING => 'Sedang Boarding',
            self::DEPARTED => 'Berangkat',
            self::ARRIVED => 'Tiba',
            self::CANCELLED => 'Dibatalkan',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::SCHEDULED, self::ON_TIME => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            self::DELAYED => 'bg-orange-100 text-orange-800 border-orange-200',
            self::BOARDING => 'bg-blue-100 text-blue-800 border-blue-200',
            self::DEPARTED, self::ARRIVED => 'bg-indigo-100 text-indigo-800 border-indigo-200',
            self::CANCELLED => 'bg-red-100 text-red-800 border-red-200',
        };
    }
}
