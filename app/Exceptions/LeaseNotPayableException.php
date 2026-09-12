<?php

namespace App\Exceptions;

use Exception;

class LeaseNotPayableException extends Exception
{
    public function __construct(string $message = 'This lease cannot be paid right now.', int $code = 0, ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
