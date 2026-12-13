<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class StudioApiService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('studio_api.url'), '/');
    }

    protected function request()
    {
        $request = Http::acceptJson();

        $token = Session::get('studio_api_token');

        if ($token) {
            $request = $request->withToken($token);
        }

        return $request;
    }

    public function login(string $email, string $password): array
    {
        $response = Http::acceptJson()->post(
            $this->baseUrl . '/auth/login',
            [
                'email' => $email,
                'password' => $password,
            ]
        );

        $response->throw();

        $data = $response->json('data');

        Session::put('studio_api_token', $data['token']);

        return $data;
    }

    public function profile(): array
    {
        return $this->request()
            ->get($this->baseUrl . '/auth/profile')
            ->throw()
            ->json('data');
    }

    public function studios(): array
    {
        return $this->request()
            ->get($this->baseUrl . '/studios')
            ->throw()
            ->json('data');
    }

    public function services(?int $studioId = null): array
    {
        $response = $this->request()->get(
            $this->baseUrl . '/services',
            array_filter(['studio_id' => $studioId])
        );

        $response->throw();

        return $response->json('data');
    }

    public function equipment(?int $studioId = null): array
    {
        $response = $this->request()->get(
            $this->baseUrl . '/equipment',
            array_filter(['studio_id' => $studioId])
        );

        $response->throw();

        return $response->json('data');
    }

    public function bookings(): array
    {
        return $this->request()
            ->get($this->baseUrl . '/bookings')
            ->throw()
            ->json('data');
    }

    public function createBooking(array $data): array
    {
        $response = $this->request()
            ->post($this->baseUrl . '/bookings', $data);

        $response->throw();

        return $response->json('data');
    }

    public function logout(): void
    {
        Session::forget('studio_api_token');
    }
}