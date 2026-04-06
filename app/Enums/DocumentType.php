<?php

namespace App\Enums;

enum DocumentType: string
{
    case Ktp = 'KTP';
    case Npwp = 'NPWP';
    case Proposal = 'PROPOSAL';
    case Other = 'OTHER';

    public function label(): string
    {
        return match ($this) {
            self::Ktp => 'KTP',
            self::Npwp => 'NPWP',
            self::Proposal => 'Proposal Usaha',
            self::Other => 'Lainnya',
        };
    }
}
