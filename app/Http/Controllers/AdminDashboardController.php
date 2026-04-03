<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminDashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $status = (string) $request->string('status', 'all');
        $search = trim((string) $request->string('search', ''));

        $query = Guest::query()
            ->with('family')
            ->when(
                in_array($status, ['pending', 'attending', 'declined'], true),
                fn (Builder $builder): Builder => $builder->where('rsvp_status', $status)
            )
            ->when(
                $search !== '',
                function (Builder $builder) use ($search): Builder {
                    return $builder->where(function (Builder $nested) use ($search): void {
                        $nested
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%")
                            ->orWhereHas('family', fn (Builder $familyQuery): Builder => $familyQuery->where('name', 'like', "%{$search}%"));
                    });
                }
            )
            ->orderByRaw("case when rsvp_status = 'pending' then 0 when rsvp_status = 'attending' then 1 else 2 end")
            ->orderBy('name');

        $guests = $query
            ->paginate(20)
            ->withQueryString()
            ->through(fn (Guest $guest): array => [
                'id' => $guest->id,
                'name' => $guest->name,
                'phone' => $guest->phone,
                'is_family_head' => $guest->is_family_head,
                'family_name' => $guest->family?->name,
                'rsvp_status' => $guest->rsvp_status,
                'dietary_restrictions' => $guest->dietary_restrictions,
                'child_age' => $guest->child_age,
                'updated_at' => optional($guest->updated_at)?->format('d/m/Y H:i'),
            ]);

        $stats = [
            'total' => Guest::query()->count(),
            'pending' => Guest::query()->where('rsvp_status', 'pending')->count(),
            'attending' => Guest::query()->where('rsvp_status', 'attending')->count(),
            'declined' => Guest::query()->where('rsvp_status', 'declined')->count(),
        ];

        return Inertia::render('Admin/Dashboard', [
            'filters' => [
                'status' => $status,
                'search' => $search,
            ],
            'stats' => $stats,
            'guests' => $guests,
        ]);
    }
}
