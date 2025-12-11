<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected $apiUrl;
    protected $phoneId;
    protected $token;

    // Danh sách templates có sẵn (để rotate)
    protected $templates = [
        'hello_world',
        // Thêm templates khác nếu bạn có
    ];

    public function __construct()
    {
        $this->apiUrl = env('WHATSAPP_API_URL');
        $this->phoneId = env('WHATSAPP_PHONE_NUMBER_ID');
        $this->token = env('WHATSAPP_ACCESS_TOKEN');
    }

    /**
     * Gửi tin nhắn text thường (không phải template)
     * Return: ['success' => true/false, 'message' => 'message', 'error_code' => code]
     */
    public function sendTextMessage($toPhone, $message = 'Xin chào!')
    {
        $url = "{$this->apiUrl}/{$this->phoneId}/messages";

        Log::info("[WhatsApp] Sending TEXT message to phone: {$toPhone}");
        Log::info("[WhatsApp] Message: {$message}");

        $maxRetries = 3;
        $retryDelay = 2;

        for ($attempt = 1; $attempt <= $maxRetries; $attempt++) {
            Log::info("[WhatsApp] Attempt {$attempt}/{$maxRetries}");

            try {
                $response = Http::withoutVerifying()
                    ->timeout(30)
                    ->withToken($this->token)
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                    ->post($url, [
                        'messaging_product' => 'whatsapp',
                        'recipient_type'    => 'individual',
                        'to'                => $toPhone,
                        'type'              => 'text',
                        'text'              => [
                            'body' => $message
                        ]
                    ]);

                $statusCode = $response->status();
                $responseBody = $response->body();

                Log::info("[WhatsApp] API Status: {$statusCode}");

                $jsonData = json_decode($responseBody, true);

                // ✅ SUCCESS
                if ($jsonData && isset($jsonData['messages']) && is_array($jsonData['messages']) && count($jsonData['messages']) > 0) {
                    Log::info("[WhatsApp] ✅ SUCCESS - Message ID: " . ($jsonData['messages'][0]['id'] ?? 'unknown'));
                    return ['success' => true, 'message' => 'Tin nhắn đã gửi thành công'];
                }

                // ❌ ERROR
                if ($jsonData && isset($jsonData['error'])) {
                    $errorCode = $jsonData['error']['code'] ?? 'unknown';
                    $errorMessage = $jsonData['error']['message'] ?? 'Unknown error';

                    Log::error("[WhatsApp] ❌ Error Code {$errorCode}: {$errorMessage}");

                    if (in_array($statusCode, [429, 500, 502, 503, 504]) || in_array($errorCode, [131000, 131026])) {
                        if ($attempt < $maxRetries) {
                            Log::warning("[WhatsApp] Retrying in {$retryDelay} seconds...");
                            sleep($retryDelay);
                            continue;
                        }
                    }

                    return ['success' => false, 'message' => $errorMessage, 'error_code' => $errorCode];
                }

                if (strpos($responseBody, '<!doctype html>') !== false || strpos($responseBody, '<html') !== false) {
                    Log::error("[WhatsApp] ❌ Received HTML response instead of JSON!");
                    Log::error("[WhatsApp] First 500 chars: " . substr($responseBody, 0, 500));

                    if ($attempt < $maxRetries) {
                        Log::warning("[WhatsApp] Retrying in {$retryDelay} seconds...");
                        sleep($retryDelay);
                        continue;
                    }

                    return ['success' => false, 'message' => 'API trả về HTML thay vì JSON'];
                }

                if ($response->successful()) {
                    Log::info("[WhatsApp] ✅ SUCCESS (fallback) - Response: {$responseBody}");
                    return ['success' => true, 'message' => 'Tin nhắn đã gửi thành công'];
                }

                Log::error("[WhatsApp] ❌ Request failed - Status: {$statusCode}");
                return ['success' => false, 'message' => "Lỗi HTTP {$statusCode}"];

            } catch (\Exception $e) {
                Log::error("[WhatsApp] Exception on attempt {$attempt}: " . $e->getMessage());

                if ($attempt < $maxRetries) {
                    Log::warning("[WhatsApp] Retrying in {$retryDelay} seconds...");
                    sleep($retryDelay);
                    continue;
                }

                return ['success' => false, 'message' => $e->getMessage()];
            }
        }

        Log::error("[WhatsApp] ❌ Failed after {$maxRetries} attempts");
        return ['success' => false, 'message' => "Không thể gửi tin nhắn sau {$maxRetries} lần thử"];
    }

    /**
     * Gửi tin nhắn template (bị rate limit 1 lần/24h per phone)
     */
    public function sendTemplateMessage($toPhone, $templateName = 'hello_world', $languageCode = 'en_US')
    {
        $url = "{$this->apiUrl}/{$this->phoneId}/messages";

        Log::info("[WhatsApp] Sending template '{$templateName}' to phone: {$toPhone}");

        // Retry tối đa 3 lần với delay
        $maxRetries = 3;
        $retryDelay = 2; // seconds

        for ($attempt = 1; $attempt <= $maxRetries; $attempt++) {
            Log::info("[WhatsApp] Attempt {$attempt}/{$maxRetries}");

            try {
                $response = Http::withoutVerifying()
                    ->timeout(30)
                    ->withToken($this->token)
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                        'User-Agent'   => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36'
                    ])
                    ->post($url, [
                        'messaging_product' => 'whatsapp',
                        'to'                => $toPhone,
                        'type'              => 'template',
                        'template'          => [
                            'name'     => $templateName,
                            'language' => ['code' => $languageCode]
                        ]
                    ]);

                $statusCode = $response->status();
                $responseBody = $response->body();

                Log::info("[WhatsApp] API Status: {$statusCode}");

                // Try to parse JSON
                $jsonData = json_decode($responseBody, true);

                // ✅ SUCCESS - Valid JSON response with messages
                if ($jsonData && isset($jsonData['messages']) && is_array($jsonData['messages']) && count($jsonData['messages']) > 0) {
                    Log::info("[WhatsApp] ✅ SUCCESS - Message ID: " . ($jsonData['messages'][0]['id'] ?? 'unknown'));
                    return true;
                }

                // ❌ ERROR - JSON has error object
                if ($jsonData && isset($jsonData['error'])) {
                    $errorCode = $jsonData['error']['code'] ?? 'unknown';
                    $errorMessage = $jsonData['error']['message'] ?? 'Unknown error';
                    $errorData = $jsonData['error']['error_data']['details'] ?? '';

                    Log::error("[WhatsApp] ❌ Error Code {$errorCode}: {$errorMessage}");
                    if ($errorData) {
                        Log::error("[WhatsApp] Details: {$errorData}");
                    }

                    // Rate limit errors (429, 131000, 131026) → RETRY
                    if (in_array($statusCode, [429, 500, 502, 503, 504]) || in_array($errorCode, [131000, 131026])) {
                        if ($attempt < $maxRetries) {
                            Log::warning("[WhatsApp] Retrying in {$retryDelay} seconds...");
                            sleep($retryDelay);
                            continue;
                        }
                    }

                    // Permanent errors → STOP
                    return false;
                }

                // ❌ UNEXPECTED - Response is HTML or invalid format
                if (strpos($responseBody, '<!doctype html>') !== false || strpos($responseBody, '<html') !== false) {
                    Log::error("[WhatsApp] ❌ Received HTML response instead of JSON!");
                    Log::error("[WhatsApp] First 500 chars: " . substr($responseBody, 0, 500));

                    if ($attempt < $maxRetries) {
                        Log::warning("[WhatsApp] Retrying in {$retryDelay} seconds...");
                        sleep($retryDelay);
                        continue;
                    }

                    return false;
                }

                // ✅ Fallback - Status 200 with valid format (old behavior)
                if ($response->successful()) {
                    Log::info("[WhatsApp] ✅ SUCCESS (fallback) - Response: {$responseBody}");
                    return true;
                }

                Log::error("[WhatsApp] ❌ Request failed - Status: {$statusCode}");
                return false;

            } catch (\Exception $e) {
                Log::error("[WhatsApp] Exception on attempt {$attempt}: " . $e->getMessage());

                if ($attempt < $maxRetries) {
                    Log::warning("[WhatsApp] Retrying in {$retryDelay} seconds...");
                    sleep($retryDelay);
                    continue;
                }

                return false;
            }
        }

        Log::error("[WhatsApp] ❌ Failed after {$maxRetries} attempts");
        return false;
    }
}