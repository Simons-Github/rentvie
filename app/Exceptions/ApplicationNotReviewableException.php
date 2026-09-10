<?php

namespace App\Exceptions;

use Exception;

class ApplicationNotReviewableException extends Exception
{
    public function __construct(string $message = 'This application can no longer be reviewed.', int $code = 0, ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
