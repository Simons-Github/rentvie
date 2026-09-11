<?php

namespace App\Enums;

enum DocumentType: string
{
    case PassportId = 'passport_id';
    case StudentCertificate = 'student_certificate';
    case Other = 'other';

    public function label(): string
    {
        return __('application.document_types.'.$this->value);
    }
}
