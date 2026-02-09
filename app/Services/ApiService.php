<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;


class ApiService
{
    private string $baseUrl;
    private int $timeout;

    public function __construct()
    {
        $this->baseUrl = config('api.base_url');
        $this->timeout = config('api.timeout');
    }

    public function getCharacters(int $page = 1, $name = null): array
    {
        $ttl = config('api.cache_ttl');
        $cacheKey = "rm:characters" . $page . ':' . $name;

        return Cache::remember($cacheKey, $ttl, function () use ($page, $name) {
            try {
                $response = Http::baseUrl($this->baseUrl)
                    ->timeout($this->timeout)
                    ->acceptJson()
                    ->get('/character', array_filter([
                        'page' => $page,
                        'name' => $name,
                    ]));
                return $this->res($response);
            } catch (\Throwable $e) {
                return [
                    'ok' => false,
                    'status' => 0,
                    'data' => null,
                    'message' => 'Connection Eroor',
                ];
            }
        });
    }

    public function getCharacterById(int $id): array
    {
        $ttl = config('api.cache_ttl');
        $cacheKey = "rm:character:{$id}";

        return Cache::remember($cacheKey, $ttl, function () use ($id) {
            try {
                $response = Http::baseUrl($this->baseUrl)
                    ->timeout($this->timeout)
                    ->acceptJson()
                    ->get("/character/{$id}");

                return $this->res($response);
            } catch (\Throwable $th) {
                return[
                    'ok'=> false,
                    'status' => 0,
                    'data' => null,
                    'message' => 'connection error',
                ];
            }
        });
    }


    public function res($response) {
        if($response->successful()){
            return[
            'ok'=>true,
            'status'=> $response->status(),
            'data' => $response->json(),
            ];
        }
        if($response->status() === 404){
            return[
                'ok'=> false,
                'status' => 404,
                'data' => null,
                'message' => 'no found',
            ];
        }
        return[
            'ok'=> false,
            'status'=> $response->status(),
            'data'=> null,
            'message' => 'other error'
        ];
    }
}
