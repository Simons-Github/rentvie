<?php

namespace App\Exceptions;

use Exception;

class EventFullException extends Exception
{
    public function __construct(string $message = 'This event is full.', int $code = 0, ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
