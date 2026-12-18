<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HargaBerasService
{
    // id komoditas Badan Pangan (level Produsen)
    private const KOMODITAS = [
        2 => 'GKP Tingkat Petani',
        4 => 'GKG Tingkat Penggilingan',
    ];

    private const LEVEL_PRODUSEN = 1;
    private const PROVINCE_BALI = 17;
    private const CACHE_MINUTES = 60;
    private const DEFAULT_URL = 'https://api-panelhargav2.badanpangan.go.id/api/front';

    /**
     * @param int|null $cityId null = seluruh Bali
     */
    public function get(?int $cityId = null): ?array
    {
        $provinceId = (int) config('services.badanpangan.province_id') ?: self::PROVINCE_BALI;
        $baseUrl = rtrim(config('services.badanpangan.url') ?: self::DEFAULT_URL, '/');

        $cacheKey = 'harga_gabah_' . $provinceId . '_' . ($cityId ?? 'all');
        $lastGoodKey = $cacheKey . '_last_good';

        if (($cached = Cache::get($cacheKey)) !== null) {
            return $cached;
        }

        try {
            $res = Http::timeout(20)
                ->connectTimeout(8)
                ->retry(2, 700, throw: false)
                ->acceptJson()
                ->get($baseUrl . '/harga-pangan-informasi', [
                    'province_id'    => $provinceId,
                    'city_id'        => $cityId ?? '',
                    'level_harga_id' => self::LEVEL_PRODUSEN,
                ]);

            if ($res->failed()) {
                Log::warning('badanpangan: request gagal', [
                    'city_id' => $cityId,
                    'status'  => $res->status(),
                    'body'    => mb_substr($res->body(), 0, 300),
                ]);

                return Cache::get($lastGoodKey);
            }

            $data = $this->normalize($res->json() ?? []);

            if (!$data['ada_harga']) {
                // respons OK tapi memang belum ada harga: cache singkat saja
                Cache::put($cacheKey, $data, now()->addMinutes(10));

                return $data;
            }

            Cache::put($cacheKey, $data, now()->addMinutes(self::CACHE_MINUTES));
            Cache::forever($lastGoodKey, $data);

            return $data;
        } catch (\Throwable $e) {
            report($e);

            return Cache::get($lastGoodKey);
        }
    }

    private function normalize(array $json): array
    {
        $rows = collect((array) data_get($json, 'data', []))
            ->keyBy(fn ($row) => (int) data_get($row, 'id'));

        $items = [];
        $adaHarga = false;

        foreach (self::KOMODITAS as $id => $nama) {
            $row = $rows->get($id);
            $today = data_get($row, 'today');

            $tersedia = is_numeric($today) && (float) $today > 0;

            $adaHarga = $adaHarga || $tersedia;

            $items[] = [
                'id'      => $id,
                'nama'    => $nama,
                'harga'   => $tersedia ? (float) $today : null,
                'selisih' => $tersedia ? (float) (data_get($row, 'gap') ?? 0) : 0,
                'persen'  => $tersedia ? (float) (data_get($row, 'gap_percentage') ?? 0) : 0,
            ];
        }

        return [
            'items'     => $items,
            'ada_harga' => $adaHarga,
            'tanggal'   => now()->toDateString(),
        ];
    }
}