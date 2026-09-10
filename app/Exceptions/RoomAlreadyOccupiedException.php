<?php

namespace App\Exceptions;

use Exception;

class RoomAlreadyOccupiedException extends Exception
{
    public function __construct(string $message = 'This room is no longer available.', int $code = 0, ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
