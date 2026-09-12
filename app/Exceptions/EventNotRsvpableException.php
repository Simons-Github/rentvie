<?php

namespace App\Exceptions;

use Exception;

class EventNotRsvpableException extends Exception
{
    public function __construct(string $message = 'This event can no longer be reserved.', int $code = 0, ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
