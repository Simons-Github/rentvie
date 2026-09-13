<?php

namespace App\Support;

use RuntimeException;

final class PublicDeploy
{
    public static function assertSafeToServe(): void
    {
        if (app()->environment(['local', 'testing'])) {
            return;
        }

        if (config('app.debug')) {
            throw new RuntimeException('APP_DEBUG must be false outside local and testing.');
        }

        if (config('filesystems.disks.local.serve')) {
            throw new RuntimeException('FILESYSTEM_DISK_SERVE must be false outside local and testing.');
        }
    }
}
