<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;

final class SampleApplicationDocument
{
    public static function passport(): UploadedFile
    {
        return self::file('sample-passport.pdf');
    }

    public static function studentCertificate(): UploadedFile
    {
        return self::file('sample-student-certificate.pdf');
    }

    private static function file(string $name): UploadedFile
    {
        return new UploadedFile(
            resource_path('demo/'.$name),
            $name,
            'application/pdf',
            UPLOAD_ERR_OK,
            true,
        );
    }
}
