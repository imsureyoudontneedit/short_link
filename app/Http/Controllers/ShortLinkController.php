<?php

namespace App\Http\Controllers;

use App\Http\Requests\DeleteShortLinkRequest;
use App\Http\Requests\StoreShortLinkRequest;
use App\Models\LinkClick;
use App\Models\ShortLink;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ShortLinkController extends Controller
{
    public function redirect(Request $request, string $code): RedirectResponse
    {
        $link = ShortLink::query()->where('code', $code)->first();

        if ($link === null) {
            abort(404);
        }

        LinkClick::query()->create([
            'short_link_id' => $link->id,
            'ip_address' => $request->ip() ?? '0.0.0.0',
            'clicked_at' => now(),
        ]);

        return redirect()->away($link->original_url);
    }

    public function create(User $user, StoreShortLinkRequest $request): array
    {
        $validated = $request->validated();

        $code = filled($validated['code'] ?? null)
            ? $validated['code']
            : $this->generateUniqueCode();

        $link = ShortLink::query()->create([
            'user_id' => $user->id,
            'original_url' => $validated['original_url'],
            'code' => $code,
        ]);

        return $this->response(
            $link,
            'success',
            'Ссылка создана',
            "Короткая ссылка: {$link->short_url}",
        );
    }

    public function delete(User $user, DeleteShortLinkRequest $request): array
    {
        $links = ShortLink::query()
            ->where('user_id', $user->id)
            ->whereIn('id', $request->validated('ids'))
            ->get();

        if ($links->count() === 1) {
            $link = $links->first();
            $shortUrl = $link->short_url;
            $link->delete();

            return $this->response(
                null,
                'success',
                'Ссылка удалена',
                "Короткая ссылка {$shortUrl} больше не активна.",
            );
        }

        $count = $links->count();
        $links->each->delete();

        return $this->response(
            null,
            'success',
            'Ссылки удалены',
            "Удалено ссылок: {$count}",
        );
    }

    private function generateUniqueCode(): string
    {
        do {
            $length = random_int(ShortLink::AUTO_CODE_MIN_LENGTH, ShortLink::AUTO_CODE_MAX_LENGTH);
            $code = Str::random($length);
        } while (ShortLink::query()->where('code', $code)->exists());

        return $code;
    }
}
