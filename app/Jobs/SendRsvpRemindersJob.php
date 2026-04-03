<?php

namespace App\Jobs;

use App\Models\Guest;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendRsvpRemindersJob implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        Guest::query()
            ->familyHeads()
            ->pendingRsvp()
            ->get()
            ->each(function (Guest $guest): void {
                $token = $guest->generateLoginToken();
                $link = url("/rsvp/{$token}");

                $message = "Oie! O casamento esta chegando. Confirme a presenca da sua familia aqui: {$link}";

                // Aqui entraria a chamada HTTP (cURL/Guzzle) para sua API do WhatsApp (ex.: Evolution API).
                // Exemplo de payload: ['phone' => $guest->phone, 'message' => $message]
                Log::info('RSVP reminder ready to send', [
                    'guest_id' => $guest->id,
                    'phone' => $guest->phone,
                    'message' => $message,
                ]);
            });
    }
}
