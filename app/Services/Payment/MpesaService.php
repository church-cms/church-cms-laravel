<?php

namespace App\Services\Payment;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MpesaService
{
    protected string $consumerKey;
    protected string $consumerSecret;
    protected string $shortcode;
    protected string $passkey;
    protected string $baseUrl;

    public function __construct(string $consumerKey = '', string $consumerSecret = '', string $shortcode = '', string $passkey = '')
    {
        // Cast to string: config() returns null when the .env value is missing,
        // which would throw a TypeError on these typed properties.
        $this->consumerKey    = trim((string) ($consumerKey    ?: config('paymentgateway.mpesa.consumer_key')));
        $this->consumerSecret = trim((string) ($consumerSecret ?: config('paymentgateway.mpesa.consumer_secret')));
        $this->shortcode      = trim((string) ($shortcode      ?: config('paymentgateway.mpesa.shortcode')));
        $this->passkey        = trim((string) ($passkey        ?: config('paymentgateway.mpesa.passkey')));
        $this->baseUrl        = rtrim((string) (config('paymentgateway.mpesa.base_url') ?: 'https://sandbox.safaricom.co.ke'), '/');
    }

    /** Fail early with a clear message when the pay account is not fully configured. */
    protected function assertConfigured(): void
    {
        $missing = [];
        if ($this->consumerKey === '')    $missing[] = 'Consumer Key';
        if ($this->consumerSecret === '') $missing[] = 'Consumer Secret';
        if ($this->shortcode === '')      $missing[] = 'Shortcode';
        if ($this->passkey === '')        $missing[] = 'Passkey';

        if ($missing) {
            throw new MpesaException('M-Pesa is not configured. Missing: ' . implode(', ', $missing) . '. Update it in Admin → Payment Accounts.');
        }
    }

    protected function getAccessToken(): string
    {
        $response = Http::timeout(30)
            ->withBasicAuth($this->consumerKey, $this->consumerSecret)
            ->get($this->baseUrl . '/oauth/v1/generate?grant_type=client_credentials');

        $token = trim($response->json()['access_token'] ?? '');

        if (!$token) {
            Log::error('M-Pesa auth failed', ['status' => $response->status(), 'body' => $response->body()]);
            throw new MpesaException(
                'M-Pesa authentication failed (HTTP ' . $response->status() . '). '
                . 'Check the Consumer Key/Secret and that they match the environment (' . $this->baseUrl . ').'
            );
        }

        return $token;
    }

    public function stkPush(string $phone, float $amount, string $ref, string $callbackUrl): array
    {
        $this->assertConfigured();

        $timestamp   = now()->format('YmdHis');
        $password    = base64_encode($this->shortcode . $this->passkey . $timestamp);
        $accessToken = $this->getAccessToken();

        $response = Http::timeout(30)->withToken($accessToken)
            ->post($this->baseUrl . '/mpesa/stkpush/v1/processrequest', [
                'BusinessShortCode' => $this->shortcode,
                'Password'          => $password,
                'Timestamp'         => $timestamp,
                'TransactionType'   => 'CustomerPayBillOnline',
                'Amount'            => (int) ceil($amount),
                'PartyA'            => $phone,
                'PartyB'            => $this->shortcode,
                'PhoneNumber'       => $phone,
                'CallBackURL'       => $callbackUrl,
                'AccountReference'  => 'ChurchDonation',
                'TransactionDesc'   => 'Church Donation ' . $ref,
            ]);

        $result = $response->json() ?? [];
        Log::info('M-Pesa STK response', ['status' => $response->status(), 'body' => $result]);

        return $result;
    }

    public function formatPhone(string $phone): string
    {
        $phone = preg_replace('/\D/', '', $phone);
        if (str_starts_with($phone, '0')) {
            $phone = '254' . substr($phone, 1);
        }
        if (!str_starts_with($phone, '254')) {
            $phone = '254' . $phone;
        }

        // Safaricom numbers: 254 + 7XXXXXXXX or 1XXXXXXXX (12 digits)
        if (!preg_match('/^254[17]\d{8}$/', $phone)) {
            throw new MpesaException('Invalid M-Pesa phone number. Use a Kenyan Safaricom number, e.g. 0712345678 or 254712345678.');
        }

        return $phone;
    }
}
