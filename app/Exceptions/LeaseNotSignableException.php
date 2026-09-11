<?php

namespace App\Exceptions;

use Exception;

class LeaseNotSignableException extends Exception
{
    public function __construct(string $message = 'This lease can no longer be signed.', int $code = 0, ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
