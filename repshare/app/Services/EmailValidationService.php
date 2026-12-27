<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class EmailValidationService
{
    public function validate(string $email): array
    {
        $response = Http::get(
            'https://api.apilayer.net/mailboxlayer/api/check',
            [
                'access_key' => config('services.mailboxlayer.key'),
                'email' => $email
            ]
        );

        if ($response->failed()){
            throw new \RuntimeException('Email validation service is unavailable.');
        }

        $data = $response->json();

        if (isset($data['success']) && $data['success'] === false) {
            throw new \RuntimeException('Email validation request failed.');
        }

        return $data;
    }
}