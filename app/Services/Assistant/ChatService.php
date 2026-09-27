<?php

namespace App\Services\Assistant;

use App\Support\Assistant\KnowledgeBase;
use Generator;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use JsonException;
use Psr\Http\Message\StreamInterface;

/**
 * Jembatan ke API Kenari (format OpenAI-compatible).
 *
 * Dua panggilan terjadi per pesan:
 *   1. gerbang topik  — jawaban hanya ON/OFF, murah.
 *   2. jawaban utama  — streaming token demi token.
 */
class ChatService
{
    /**
     * Apakah pertanyaan masih seputar sekolah.
     */
    public function isOnTopic(string $question): bool
    {
        try {
            $response = $this->client()->post('chat/completions', [
                'model' => $this->model(),
                'messages' => [
                    ['role' => 'system', 'content' => $this->gatePrompt()],
                    ['role' => 'user', 'content' => $question],
                ],
                'temperature' => 0.0,
                'max_tokens' => config('assistant.limits.gate_max_tokens'),
                'stream' => false,
            ]);

            if (! $response->successful()) {
                return true;
            }

            $answer = strtoupper((string) $response->json('choices.0.message.content'));

            return str_contains($answer, 'ON') && ! str_contains($answer, 'OFF');
        } catch (\Throwable) {
            // Gerbang error → jangan blokir pengguna, jawab saja lewat jalur utama.
            return true;
        }
    }

    /**
     * Stream jawaban utama. Setiap item: ['text' => string] atau ['error' => string].
     *
     * @return Generator<int, array{text?: string, error?: string}>
     */
    public function stream(string $question): Generator
    {
        try {
            $response = $this->client()
                ->withOptions(['stream' => true])
                ->post('chat/completions', [
                    'model' => $this->model(),
                    'messages' => [
                        ['role' => 'system', 'content' => $this->mainPrompt()],
                        ['role' => 'user', 'content' => $question],
                    ],
                    'temperature' => 0.2,
                    'max_tokens' => config('assistant.limits.max_output_tokens'),
                    'stream' => true,
                ]);
        } catch (\Throwable) {
            yield ['error' => $this->message('failed')];

            return;
        }

        if (! $response->successful()) {
            yield ['error' => $this->message('failed')];

            return;
        }

        yield from $this->readStream($response->toPsrResponse()->getBody());
    }

    /**
     * Baca body streaming (format SSE) baris demi baris.
     *
     * @return Generator<int, array{text?: string, error?: string}>
     */
    private function readStream(StreamInterface $body): Generator
    {
        $buffer = '';

        while (! $body->eof()) {
            $chunk = $body->read(4096);
            $buffer .= $chunk;

            $lines = preg_split('#\r\n|\r|\n#', $buffer) ?: [];
            $buffer = array_pop($lines) ?? '';

            foreach ($lines as $line) {
                $payload = $this->parseLine($line);

                if ($payload === null) {
                    continue;
                }

                if ($payload === '[DONE]') {
                    return;
                }

                try {
                    $data = json_decode($payload, true, 512, JSON_THROW_ON_ERROR);
                } catch (JsonException) {
                    continue;
                }

                $text = Arr::get($data, 'choices.0.delta.content');

                if (is_string($text) && $text !== '') {
                    yield ['text' => $text];
                }
            }
        }
    }

    /**
     * Ambil isi setelah "data: " pada satu baris SSE.
     */
    private function parseLine(string $line): ?string
    {
        $line = trim($line);

        if (! str_starts_with($line, 'data:')) {
            return null;
        }

        $payload = trim(substr($line, 5));

        return $payload === '' ? null : $payload;
    }

    private function client(): PendingRequest
    {
        return Http::baseUrl(rtrim((string) config('assistant.api.base_url'), '/').'/')
            ->withToken((string) config('assistant.api.key'))
            ->acceptJson()
            ->asJson()
            ->timeout((int) config('assistant.api.timeout'))
            ->connectTimeout((int) config('assistant.api.connect_timeout'))
            ->retry(1, 300, throw: false);
    }

    private function model(): string
    {
        return (string) config('assistant.api.model');
    }

    private function gatePrompt(): string
    {
        return $this->replaceTokens((string) config('assistant.gate_prompt'));
    }

    private function mainPrompt(): string
    {
        return $this->replaceTokens((string) config('assistant.main_prompt'), [
            '{-kb-}' => KnowledgeBase::text(),
        ]);
    }

    /**
     * Ganti penanda {-...-} dengan nilai runtime.
     *
     * @param  array<string, string>  $extra
     */
    private function replaceTokens(string $template, array $extra = []): string
    {
        $tokens = [
            '{-school-}' => (string) config('school.identity.name'),
            '{-hotline-}' => (string) config('school.contact.phone'),
            '{-profile-}' => $this->replaceProfileTokens((string) config('assistant.profile')),
        ] + $extra;

        return strtr($template, $tokens);
    }

    private function replaceProfileTokens(string $profile): string
    {
        return strtr($profile, [
            '{-hotline-}' => (string) config('school.contact.phone'),
            '{-school-}' => (string) config('school.identity.name'),
        ]);
    }

    /**
     * Ambil teks pesan bawaan dari config.
     */
    private function message(string $key): string
    {
        return $this->replaceTokens((string) config("assistant.messages.{$key}"));
    }
}
