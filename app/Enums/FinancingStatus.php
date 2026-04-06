<?php

namespace App\Enums;

enum FinancingStatus: string
{
    case Submitted = 'submitted';
    case Verified = 'verified';
    case Analyzed = 'analyzed';
    case Approved = 'approved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Submitted => 'Diajukan',
            self::Verified => 'Terverifikasi',
            self::Analyzed => 'Teranalisis',
            self::Approved => 'Disetujui',
            self::Rejected => 'Ditolak',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Submitted => 'yellow',
            self::Verified => 'blue',
            self::Analyzed => 'purple',
            self::Approved => 'green',
            self::Rejected => 'red',
        };
    }
}
