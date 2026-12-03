<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Thin client for the WhatsApp bot partner API.
 * Never throws on HTTP errors: returns ['status' => int, 'body' => array].
 */
class WhatsAppPartnerClient
{
    private function request()
    {
        return Http::withHeaders(['X-Api-Key' => (string) config('whatsapp.api_key')])
            ->acceptJson()
            ->timeout(20);
    }

    public function registrations(?string $since, int $limit = 500): array
    {
        $query = ['limit' => $limit];
        if ($since) {
            $query['since'] = $since;
        }

        return $this->call(fn () => $this->request()->get(config('whatsapp.base_url') . '/registrations', $query));
    }

    public function sendPass(string $mobile, string $category, string $qrImageUrl, string $passUrl): array
    {
        return $this->call(fn () => $this->request()->post(config('whatsapp.base_url') . '/pass', [
            'mobile'     => $mobile,
            'category'   => $category,
            'qrImageUrl' => $qrImageUrl,
            'passUrl'    => $passUrl,
        ]));
    }

    private function call(callable $fn): array
    {
        try {
            $response = $fn();
            $body = $response->json();
            if (!is_array($body)) {
                $body = ['ok' => false, 'error' => 'bad_response', 'message' => mb_substr((string) $response->body(), 0, 200)];
            }
            return ['status' => $response->status(), 'body' => $body];
        } catch (Throwable $e) {
            return ['status' => 0, 'body' => ['ok' => false, 'error' => 'network', 'message' => $e->getMessage()]];
        }
    }
}
