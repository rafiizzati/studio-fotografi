<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class NodeApiService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim(
            config('services.node_api.base_url'),
            '/'
        );
    }

    public function get(string $endpoint, array $data = []): Response
    {
        return Http::acceptJson()
            ->timeout(15)
            ->get($this->url($endpoint), $data);
    }

    public function post(string $endpoint, array $data = []): Response
    {
        return Http::acceptJson()
            ->timeout(15)
            ->post($this->url($endpoint), $data);
    }

    public function put(string $endpoint, array $data = []): Response
    {
        return Http::acceptJson()
            ->timeout(15)
            ->put($this->url($endpoint), $data);
    }

    public function delete(string $endpoint): Response
    {
        return Http::acceptJson()
            ->timeout(15)
            ->delete($this->url($endpoint));
    }

    private function url(string $endpoint): string
    {
        return $this->baseUrl . '/' . ltrim($endpoint, '/');
    }
}
