<?php

namespace App\Modules\Sender\Services;

interface MailServiceInterface
{
    public function send(string $message, string $to): void;
}
