<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AdibartaSmsService
{
    /**
     * Normalize Bangladeshi mobile numbers to 8801XXXXXXXXX format.
     */
    public function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', $phone) ?? '';

        if (str_starts_with($digits, '880') && strlen($digits) === 13) {
            return $digits;
        }

        if (str_starts_with($digits, '01') && strlen($digits) === 11) {
            return '88' . $digits;
        }

        if (str_starts_with($digits, '1') && strlen($digits) === 10) {
            return '880' . $digits;
        }

        return $digits;
    }

    /**
     * Send an SMS via voice.adibarta.com portal.
     */
    public function sendSms(string $phone, string $message): array
    {
        $baseUrl = (string) config('services.adibarta_sms.base_url', 'https://voice.adibarta.com/smsapi');
        $username = (string) config('services.adibarta_sms.username', 'amarbangla');
        $password = (string) config('services.adibarta_sms.password', '');
        $senderId = (string) config('services.adibarta_sms.sender_id', '8809643214620');
        $apiKey = config('services.adibarta_sms.api_key');

        $recipient = $this->normalizePhone($phone);

        if (empty($recipient) || empty($username) || empty($password)) {
            return [
                'success' => false,
                'status' => 0,
                'response' => 'SMS gateway credentials or recipient missing.',
            ];
        }

        $payload = [
            'userid' => $username,
            'username' => $username,
            'password' => $password,
            'senderid' => $senderId,
            'sender_id' => $senderId,
            'contacts' => $recipient,
            'number' => $recipient,
            'to' => $recipient,
            'msg' => $message,
            'message' => $message,
            'type' => 'text',
        ];

        if (!empty($apiKey)) {
            $payload['api_key'] = $apiKey;
        }

        try {
            $response = Http::timeout(15)->asForm()->post($baseUrl, $payload);
            $body = trim($response->body());
            $ok = $response->successful() && !str_contains(strtolower($body), 'error');

            if (!$ok) {
                Log::warning('Adibarta SMS gateway returned non-success response', [
                    'recipient' => $recipient,
                    'status' => $response->status(),
                    'body' => mb_substr($body, 0, 250),
                ]);
            }

            return [
                'success' => $ok,
                'status' => $response->status(),
                'response' => $body,
            ];
        } catch (\Throwable $e) {
            Log::error('Adibarta SMS gateway request failed', [
                'recipient' => $recipient,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status' => 0,
                'response' => $e->getMessage(),
            ];
        }
    }
}
