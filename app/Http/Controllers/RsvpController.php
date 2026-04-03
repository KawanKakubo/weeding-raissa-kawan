<?php

namespace App\Http\Controllers;

use App\Http\Requests\PhoneLoginRequest;
use App\Http\Requests\UpdateRsvpRequest;
use App\Models\Family;
use App\Models\Guest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class RsvpController extends Controller
{
    public function login(): Response|RedirectResponse
    {
        if (Auth::guard('guest')->check()) {
            return to_route('rsvp.index');
        }

        return Inertia::render('RSVP/Login');
    }

    public function loginViaPhone(PhoneLoginRequest $request): RedirectResponse
    {
        $phoneInput = $request->string('phone')->toString();
        $normalizedPhone = Guest::normalizePhone($phoneInput);

        $guest = Guest::query()->where('phone', $phoneInput)->first();

        if (!$guest) {
            $guest = Guest::query()
                ->get()
                ->first(fn (Guest $candidate): bool => Guest::normalizePhone($candidate->phone ?? '') === $normalizedPhone);
        }

        if (!$guest instanceof Guest) {
            throw ValidationException::withMessages([
                'phone' => 'Nao encontramos um convite com esse telefone.',
            ]);
        }

        Auth::guard('guest')->login($guest, true);
        $request->session()->regenerate();

        return to_route('rsvp.index');
    }

    public function authenticateViaToken(Request $request, string $token): RedirectResponse
    {
        $guest = Guest::query()->where('login_token', $token)->firstOrFail();

        Auth::guard('guest')->login($guest, true);
        $request->session()->regenerate();

        return to_route('rsvp.index');
    }

    public function index(): Response
    {
        /** @var Guest $authenticatedGuest */
        $authenticatedGuest = Auth::guard('guest')->user();

        $family = Family::query()
            ->with(['guests' => fn ($query) => $query->orderByDesc('is_family_head')->orderBy('id')])
            ->findOrFail($authenticatedGuest->family_id);

        return Inertia::render('RSVP/Index', [
            'family' => [
                'id' => $family->id,
                'name' => $family->name,
                'guests' => $family->guests->map(fn (Guest $guest): array => [
                    'id' => $guest->id,
                    'name' => $guest->name,
                    'is_family_head' => $guest->is_family_head,
                    'rsvp_status' => in_array($guest->rsvp_status, ['attending', 'declined'], true)
                        ? $guest->rsvp_status
                        : 'declined',
                    'dietary_restrictions' => $guest->dietary_restrictions ?? 'none',
                    'child_age' => $guest->child_age,
                ])->values(),
            ],
        ]);
    }

    public function update(UpdateRsvpRequest $request): RedirectResponse
    {
        /** @var Guest $authenticatedGuest */
        $authenticatedGuest = Auth::guard('guest')->user();

        $payloadGuests = $request->validated('guests');

        $familyGuests = Guest::query()
            ->where('family_id', $authenticatedGuest->family_id)
            ->get()
            ->keyBy('id');

        DB::transaction(function () use ($payloadGuests, $familyGuests): void {
            foreach ($payloadGuests as $guestPayload) {
                /** @var Guest|null $guest */
                $guest = $familyGuests->get($guestPayload['id']);

                if (!$guest instanceof Guest) {
                    throw ValidationException::withMessages([
                        'guests' => 'Um ou mais convidados nao pertencem a familia autenticada.',
                    ]);
                }

                $isAttending = $guestPayload['rsvp_status'] === 'attending';

                $guest->forceFill([
                    'rsvp_status' => $guestPayload['rsvp_status'],
                    'dietary_restrictions' => $isAttending
                        ? (($guestPayload['dietary_restrictions'] ?? 'none') === 'none'
                            ? null
                            : $guestPayload['dietary_restrictions'])
                        : null,
                    'child_age' => $isAttending ? ($guestPayload['child_age'] ?? null) : null,
                ])->save();
            }
        });

        return back()->with('success', 'RSVP salvo com sucesso!');
    }
}
