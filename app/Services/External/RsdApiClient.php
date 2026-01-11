<?php

declare(strict_types=1);

namespace App\Services\External;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class RsdApiClient
{
    private const TOKEN_CACHE_KEY = 'rsd_api_access_token';

    private function http(): PendingRequest
    {
        $baseUrl = (string) config('services.rsd_api.base_url');

        return Http::baseUrl($baseUrl)
            ->acceptJson()
            ->asJson()
            ->timeout(20);
    }

    public function getAccessToken(): string
    {
        return Cache::remember(self::TOKEN_CACHE_KEY, now()->addHours(23), function (): string {
            $email = (string) config('services.rsd_api.email');
            $password = (string) config('services.rsd_api.password');

            if ($email === '' || $password === '') {
                throw new RuntimeException('RSD API credential belum di-set. Cek .env: RSD_API_EMAIL & RSD_API_PASSWORD');
            }

            $res = $this->http()->post('/auth', [
                'email' => $email,
                'password' => $password,
            ]);

            if (!$res->successful()) {
                throw new RuntimeException('Auth RSD API gagal: '.$res->status().' '.$res->body());
            }

            $data = $res->json();

            $token = (string) ($data['access_token'] ?? '');
            if ($token === '') {
                throw new RuntimeException('Auth berhasil tapi access_token kosong.');
            }


            $expiresIn = (int) ($data['expires_in'] ?? 86400);
            $ttl = max(60, $expiresIn - 120);

            Cache::put(self::TOKEN_CACHE_KEY, $token, now()->addSeconds($ttl));

            return $token;
        });
    }

    public function fetchMedicines(): array
    {
        $token = $this->getAccessToken();

        $res = $this->http()
            ->withToken($token)
            ->get('/medicines');

        if (!$res->successful()) {
            Cache::forget(self::TOKEN_CACHE_KEY);

            $res = $this->http()
                ->withToken($this->getAccessToken())
                ->get('/medicines');
        }

        if (!$res->successful()) {
            throw new RuntimeException('Fetch medicines gagal: '.$res->status().' '.$res->body());
        }

        $data = $res->json();
        $meds = $data['medicines'] ?? [];

        return $meds;
    }

    public function fetchMedicinePrices(string $medicineId): array
    {
        $token = $this->getAccessToken();

        $res = $this->http()
            ->withToken($token)
            ->get("/medicines/{$medicineId}/prices");

        if (!$res->successful()) {
            Cache::forget(self::TOKEN_CACHE_KEY);

            $res = $this->http()
                ->withToken($this->getAccessToken())
                ->get("/medicines/{$medicineId}/prices");
        }

        if (!$res->successful()) {
            throw new RuntimeException('Fetch prices gagal: '.$res->status().' '.$res->body());
        }

        $data = $res->json();


        $prices = $data['prices'] ?? [];

        return $prices;
    }
}
