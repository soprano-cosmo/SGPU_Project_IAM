<?php

namespace App\Services;

use Illuminate\Support\Collection;
use RuntimeException;

class TransitionBloqueeException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly Collection $manquants
    ) {
        parent::__construct($message);
    }
}
