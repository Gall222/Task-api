<?php

declare(strict_types=1);

namespace App\Modules\Sender\Services;

use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Service for sending mail to user. Must add sender properties to .env
 */
final class MailService implements MailServiceInterface
{
    public function send(string $message, string $to): void
    {
        try {
            Mail::raw($message, function ($msg) use ($to) {
                $msg->to($to)
                    ->subject('Новая задача');
            });
        } catch (Exception $exception) {
            Log::alert($exception);
        }
    }
}
