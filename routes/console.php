<?php

use App\Jobs\SendRsvpRemindersJob;
use App\Models\Guest;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('rsvp:simulate-reminders {--limit=0 : Limita a quantidade de family heads na simulacao} {--dispatch : Executa o Job em vez de apenas simular}', function (): int {
    if ($this->option('dispatch')) {
        dispatch_sync(new SendRsvpRemindersJob());
        $this->info('Job executado em modo sync. Mensagens nao foram enviadas, apenas registradas em log.');

        return self::SUCCESS;
    }

    $limit = (int) $this->option('limit');

    $query = Guest::query()
        ->familyHeads()
        ->pendingRsvp()
        ->with('family')
        ->orderBy('id');

    if ($limit > 0) {
        $query->limit($limit);
    }

    $heads = $query->get();

    if ($heads->isEmpty()) {
        $this->warn('Nenhum family head pendente encontrado para simulacao.');

        return self::SUCCESS;
    }

    $table = $heads->map(function (Guest $guest): array {
        $token = $guest->generateLoginToken();

        return [
            'guest_id' => $guest->id,
            'family' => $guest->family?->name,
            'name' => $guest->name,
            'phone' => $guest->phone,
            'token' => $token,
            'link' => url("/rsvp/{$token}"),
        ];
    });

    $this->table(
        ['guest_id', 'family', 'name', 'phone', 'token', 'link'],
        $table->toArray()
    );

    $this->info('Simulacao concluida. Nenhuma mensagem de WhatsApp foi enviada.');

    return self::SUCCESS;
})->purpose('Simula lembretes de RSVP e gera magic links sem envio no WhatsApp');
