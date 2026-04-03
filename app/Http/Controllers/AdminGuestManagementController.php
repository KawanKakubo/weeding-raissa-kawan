<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminStoreFamilyRequest;
use App\Http\Requests\AdminStoreGuestRequest;
use App\Http\Requests\AdminUpdateFamilyRequest;
use App\Http\Requests\AdminUpdateGuestRequest;
use App\Models\Family;
use App\Models\Guest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class AdminGuestManagementController extends Controller
{
    public function index(): Response
    {
        $families = Family::query()
            ->with(['guests' => fn ($query) => $query->orderByDesc('is_family_head')->orderBy('name')])
            ->orderBy('name')
            ->get()
            ->map(fn (Family $family): array => [
                'id' => $family->id,
                'name' => $family->name,
                'guests_count' => $family->guests->count(),
                'guests' => $family->guests->map(fn (Guest $guest): array => [
                    'id' => $guest->id,
                    'name' => $guest->name,
                    'phone' => $guest->phone,
                    'is_family_head' => $guest->is_family_head,
                    'rsvp_status' => $guest->rsvp_status,
                    'dietary_restrictions' => $guest->dietary_restrictions ?? 'none',
                    'child_age' => $guest->child_age,
                    'login_token' => $guest->login_token,
                ])->values(),
            ])
            ->values();

        return Inertia::render('Admin/Guests', [
            'families' => $families,
        ]);
    }

    public function storeFamily(AdminStoreFamilyRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated): void {
            $family = Family::query()->create([
                'name' => $validated['name'],
            ]);

            $hasHead = false;

            foreach ($validated['guests'] as $index => $guestPayload) {
                $isHead = (bool) ($guestPayload['is_family_head'] ?? false);
                if ($index === 0 && !$hasHead) {
                    $isHead = true;
                }

                $hasHead = $hasHead || $isHead;

                Guest::query()->create([
                    'family_id' => $family->id,
                    'name' => $guestPayload['name'],
                    'phone' => $this->sanitizePhone($guestPayload['phone'] ?? null),
                    'is_family_head' => $isHead,
                    'rsvp_status' => $guestPayload['rsvp_status'],
                    'dietary_restrictions' => $guestPayload['rsvp_status'] === 'attending' && ($guestPayload['dietary_restrictions'] ?? 'none') !== 'none'
                        ? $guestPayload['dietary_restrictions']
                        : null,
                    'child_age' => $guestPayload['rsvp_status'] === 'attending' ? ($guestPayload['child_age'] ?? null) : null,
                ]);
            }
        });

        return back()->with('success', 'Familia cadastrada com sucesso.');
    }

    public function updateFamily(AdminUpdateFamilyRequest $request, Family $family): RedirectResponse
    {
        $family->forceFill([
            'name' => $request->validated('name'),
        ])->save();

        return back()->with('success', 'Familia atualizada com sucesso.');
    }

    public function destroyFamily(Family $family): RedirectResponse
    {
        $family->delete();

        return back()->with('success', 'Familia removida com sucesso.');
    }

    public function storeGuest(AdminStoreGuestRequest $request, Family $family): RedirectResponse
    {
        $validated = $request->validated();

        Guest::query()->create([
            'family_id' => $family->id,
            'name' => $validated['name'],
            'phone' => $this->sanitizePhone($validated['phone'] ?? null),
            'is_family_head' => (bool) ($validated['is_family_head'] ?? false),
            'rsvp_status' => $validated['rsvp_status'],
            'dietary_restrictions' => $validated['rsvp_status'] === 'attending' && ($validated['dietary_restrictions'] ?? 'none') !== 'none'
                ? $validated['dietary_restrictions']
                : null,
            'child_age' => $validated['rsvp_status'] === 'attending' ? ($validated['child_age'] ?? null) : null,
        ]);

        return back()->with('success', 'Convidado adicionado com sucesso.');
    }

    public function updateGuest(AdminUpdateGuestRequest $request, Guest $guest): RedirectResponse
    {
        $validated = $request->validated();

        $guest->forceFill([
            'name' => $validated['name'],
            'phone' => $this->sanitizePhone($validated['phone'] ?? null),
            'is_family_head' => (bool) ($validated['is_family_head'] ?? false),
            'rsvp_status' => $validated['rsvp_status'],
            'dietary_restrictions' => $validated['rsvp_status'] === 'attending' && ($validated['dietary_restrictions'] ?? 'none') !== 'none'
                ? $validated['dietary_restrictions']
                : null,
            'child_age' => $validated['rsvp_status'] === 'attending' ? ($validated['child_age'] ?? null) : null,
        ])->save();

        return back()->with('success', 'Convidado atualizado com sucesso.');
    }

    public function destroyGuest(Guest $guest): RedirectResponse
    {
        $guest->delete();

        return back()->with('success', 'Convidado removido com sucesso.');
    }

    public function generateToken(Guest $guest): RedirectResponse
    {
        $token = $guest->generateLoginToken(true);

        return back()->with('success', 'Token gerado. Link: '.route('rsvp.token', $token));
    }

    private function sanitizePhone(?string $phone): ?string
    {
        if (!$phone) {
            return null;
        }

        $normalized = Guest::normalizePhone($phone);

        return $normalized !== '' ? $normalized : null;
    }
}
