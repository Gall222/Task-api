<?php

declare(strict_types=1);

namespace App\Exceptions;

use Exception;

final class RepositoryException extends Exception
{
    private const MESSAGE = 'Repository exception';
    public function __construct(string $message = self::MESSAGE, Exception $previous = null, int $code = 0)
    {
        parent::__construct($message, $code, $previous);
    }
}
