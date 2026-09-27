<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\AssistantMessageRequest;
use App\Services\Assistant\ChatService;
use Generator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Endpoint chat asisten tanya jawab.
 *
 * Token API berbayar per pemakaian, jadi setiap permintaan melewati tiga
 * lapis batas (per menit, per hari per IP, dan per hari seluruh situs).
 */
class AssistantController extends Controller
{
    public function __construct(private readonly ChatService $chat) {}

    public function __invoke(AssistantMessageRequest $request): StreamedResponse
    {
        if (! config('assistant.enabled')) {
            return $this->sse([['error' => $this->message('disabled')]]);
        }

        if ($blocked = $this->reserveQuota($request)) {
            return $this->sse([['error' => $this->message($blocked)]]);
        }

        $message = (string) $request->string('message');

        return $this->sse($this->answer($message));
    }

    /**
     * Konsumsi jatah hanya bila permintaan benar-benar dilayani.
     *
     * @return string|null Kunci pesan penolakan, atau null bila lolos.
     */
    private function reserveQuota(Request $request): ?string
    {
        $limits = config('assistant.limits');
        $now = now();
        $ip = (string) $request->ip();

        $buckets = [
            ['key' => 'assistant:global:'.$now->toDateString(), 'max' => $limits['global_per_day'], 'reason' => 'busy'],
            ['key' => 'assistant:day:'.$ip.':'.$now->toDateString(), 'max' => $limits['per_day'], 'reason' => 'daily_limited'],
            ['key' => 'assistant:minute:'.$ip, 'max' => $limits['per_minute'], 'reason' => 'rate_limited'],
        ];

        foreach ($buckets as $bucket) {
            if (RateLimiter::tooManyAttempts($bucket['key'], $bucket['max'])) {
                return $bucket['reason'];
            }
        }

        foreach ($buckets as $bucket) {
            RateLimiter::hit($bucket['key'], 86400);
        }

        return null;
    }

    /**
     * @return Generator<int, array{text?: string, error?: string}>
     */
    private function answer(string $message): Generator
    {
        set_time_limit(0);

        if (! $this->chat->isOnTopic($message)) {
            yield ['text' => $this->message('off_topic')];

            return;
        }

        yield from $this->chat->stream($message);
    }

    /**
     * Bungkus hasil sebagai Server-Sent Events supaya bisa tampil bertahap.
     *
     * @param  iterable<int, array{text?: string, error?: string}>  $events
     */
    private function sse(iterable $events): StreamedResponse
    {
        return response()->eventStream(fn (): Generator => yield from $events);
    }

    private function message(string $key): string
    {
        return strtr((string) config("assistant.messages.{$key}"), [
            '{-school-}' => (string) config('school.identity.name'),
            '{-hotline-}' => (string) config('school.contact.phone'),
            '{-profile-}' => '',
        ]);
    }
}
