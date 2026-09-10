<?php

namespace App\Enums;

enum DocumentType: string
{
    case PassportId = 'passport_id';
    case StudentCertificate = 'student_certificate';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::PassportId => 'Passport or national ID',
            self::StudentCertificate => 'Student certificate',
            self::Other => 'Other',
        };
    }
}
