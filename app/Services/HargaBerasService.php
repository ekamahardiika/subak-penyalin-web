<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HargaBerasService
{
    
    private const KOMODITAS = [
        2 => 'GKP Tingkat Petani',
        4 => 'GKG Tingkat Penggilingan',
    ];

    private const LEVEL_PRODUSEN = 1;
    private const PROVINCE_BALI = 17;
    private const CACHE_MINUTES_FINAL = 60;    
    private const CACHE_MINUTES_PENDING = 15;  
    private const DEFAULT_URL = 'https://api-panelhargav2.badanpangan.go.id/api/front';

    /**
     * @param int|null 
     */
    public function get(?int $cityId = null): ?array
    {
        $provinceId = (int) config('services.badanpangan.province_id') ?: self::PROVINCE_BALI;
        $baseUrl = rtrim(config('services.badanpangan.url') ?: self::DEFAULT_URL, '/');

        $cacheKey = 'harga_gabah_v2_' . $provinceId . '_' . ($cityId ?? 'all');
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
                Cache::put($cacheKey, $data, now()->addMinutes(self::CACHE_MINUTES_PENDING));

                return $data;
            }

            $minutes = $data['semua_hari_ini']
                ? self::CACHE_MINUTES_FINAL
                : self::CACHE_MINUTES_PENDING;

            Cache::put($cacheKey, $data, now()->addMinutes($minutes));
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
        $semuaHariIni = true;

        foreach (self::KOMODITAS as $id => $nama) {
            $row = $rows->get($id);

            $today = data_get($row, 'today');
            $yesterday = data_get($row, 'yesterday');

            $item = [
                'id'        => $id,
                'nama'      => $nama,
                'harga'     => null,
                'tanggal'   => null,
                'kemarin'   => false,   
                'selisih'   => 0,
                'persen'    => 0,
            ];

            if (is_numeric($today) && (float) $today > 0) {
                $item['harga'] = (float) $today;
                $item['tanggal'] = now()->toDateString();
                $item['selisih'] = (float) (data_get($row, 'gap') ?? 0);
                $item['persen'] = (float) (data_get($row, 'gap_percentage') ?? 0);
            } elseif (is_numeric($yesterday) && (float) $yesterday > 0) {
                $item['harga'] = (float) $yesterday;
                $item['tanggal'] = $this->parseTanggal(data_get($row, 'yesterday_date'));
                $item['kemarin'] = true;
                $semuaHariIni = false;
            } else {
                $semuaHariIni = false;
            }

            $adaHarga = $adaHarga || $item['harga'] !== null;

            $items[] = $item;
        }

        return [
            'items'          => $items,
            'ada_harga'      => $adaHarga,
            'semua_hari_ini' => $semuaHariIni,
        ];
    }

    private function parseTanggal(?string $value): string
    {
        try {
            return Carbon::createFromFormat('d-m-Y', (string) $value)->toDateString();
        } catch (\Throwable) {
            return now()->subDay()->toDateString();
        }
    }
}