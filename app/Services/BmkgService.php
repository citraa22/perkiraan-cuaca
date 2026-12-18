<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class BmkgService
{
    public function searchArea(string $keyword): array
    {
        $keyword = trim($keyword);

        if (mb_strlen($keyword) < 2) {
            return [];
        }

        $response = Http::timeout(15)->get(
            'https://wilayah-id-api.dhanypedia.com/api/v1/regions/search',
            ['q' => $keyword]
        );

        $response->throw();

        $regions = $response->json('data', []);
        $results = [];

        foreach ($regions as $region) {
            $results[] = [
                'code' => (string) $region['code'],
                'name' => $region['name'],
                'level' => $region['level'],
                'type' => $region['tipe'] ?? '',
                'district' => $region['nama_kecamatan'] ?? '',
                'regency' => $region['nama_kabupaten'] ?? '',
                'province' => $region['nama_provinsi'] ?? '',
            ];
        }

        return $results;
    }

    public function getChildren(string $level, string $code): array
    {
        $baseUrl = 'https://wilayah-id-api.dhanypedia.com/api/v1/regions/';

        if ($level === 'province') {
            $url = $baseUrl . 'regencies';
            $params = ['province_code' => $code];
            $nextLevel = 'regency';
            $codeField = 'kode_kab';
            $nameField = 'nama_kabupaten';
        } elseif ($level === 'regency') {
            $url = $baseUrl . 'districts';
            $params = ['regency_code' => $code];
            $nextLevel = 'district';
            $codeField = 'kode_kec';
            $nameField = 'nama_kecamatan';
        } elseif ($level === 'district') {
            $url = $baseUrl . 'villages';
            $params = ['district_code' => $code];
            $nextLevel = 'village';
            $codeField = 'kode_desa';
            $nameField = 'nama_desa';
        } else {
            return [];
        }

        $response = Http::timeout(15)->get($url, $params);
        $response->throw();

        $regions = $response->json('data', []);

        return collect($regions)->map(function ($region) use (
            $codeField,
            $nameField,
            $nextLevel
        ) {
            return [
                'code' => (string) $region[$codeField],
                'name' => $region[$nameField],
                'level' => $nextLevel,
                'type' => $region['tipe'] ?? '',
            ];
        })->all();
    }

    public function getForecast(string $adm4): array
    {
        $baseUrl = config('services.bmkg.base_url');

        $response = Http::timeout(15)->get(
            $baseUrl . '/prakiraan-cuaca',
            ['adm4' => $adm4]
        );

        $response->throw();

        return $response->json();
    }
}
