#!/usr/bin/env php
<?php

/**
 * Test WhatsApp Webhook
 * Gửi một tin nhắn test để kiểm tra xem hệ thống có nhận được không
 */

$baseUrl = 'http://localhost:8000'; // Thay đổi nếu cần
$webhookPath = '/webhook/whatsapp';
$verifyToken = 'krayin_crm_secret_123';

echo "\n🧪 TEST WHATSAPP WEBHOOK\n";
echo "=======================\n\n";

// Test 1: Xác minh webhook (GET request)
echo "📍 Test 1: Xác minh Webhook (GET)\n";
echo "URL: $baseUrl$webhookPath\n";
echo "Parameters:\n";
echo "  - hub_mode=subscribe\n";
echo "  - hub_verify_token=$verifyToken\n";
echo "  - hub_challenge=TEST123\n\n";

$challenge = 'TEST123';
$query = http_build_query([
    'hub_mode' => 'subscribe',
    'hub_verify_token' => $verifyToken,
    'hub_challenge' => $challenge
]);

$url = "$baseUrl$webhookPath?$query";
echo "Full URL:\n$url\n\n";

// Test 2: Gửi tin nhắn test (POST request)
echo "📍 Test 2: Gửi Tin Nhắn Test (POST)\n";
echo "==================================\n\n";

$testPayload = [
    "object" => "whatsapp_business_account",
    "entry" => [
        [
            "id" => "1930164834234798",
            "changes" => [
                [
                    "value" => [
                        "messaging_product" => "whatsapp",
                        "metadata" => [
                            "display_phone_number" => "15551813012",
                            "phone_number_id" => "877394468793319"
                        ],
                        "contacts" => [
                            [
                                "profile" => [
                                    "name" => "Phạm Việt Quân"
                                ],
                                "wa_id" => "84336632069"
                            ]
                        ],
                        "messages" => [
                            [
                                "from" => "84336632069",
                                "id" => "wamid.HBgLODQzMzY2MzIwNjkVAgASGBQzQTVBNjA2QzA1MEU4OUUwOTJDMwA=",
                                "timestamp" => time(),
                                "text" => [
                                    "body" => "Test tin nhắn từ webhook"
                                ],
                                "type" => "text"
                            ]
                        ]
                    ],
                    "field" => "messages"
                ]
            ]
        ]
    ]
];

echo "JSON Payload:\n";
echo json_encode($testPayload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n\n";

echo "CURL Command:\n";
echo "curl -X POST $baseUrl$webhookPath \\\n";
echo "  -H 'Content-Type: application/json' \\\n";
echo "  -d '" . json_encode($testPayload) . "'\n\n";

echo "✅ Test data prepared!\n";
echo "========================\n\n";

echo "📝 Hướng dẫn:\n";
echo "1. Sao chép CURL command ở trên\n";
echo "2. Chạy trong terminal/command prompt\n";
echo "3. Hoặc sử dụng Postman:\n";
echo "   - Method: POST\n";
echo "   - URL: $baseUrl$webhookPath\n";
echo "   - Body (raw JSON): " . json_encode($testPayload) . "\n\n";

echo "4. Kiểm tra log:\n";
echo "   tail -f storage/logs/laravel.log | grep -i whatsapp\n\n";

echo "5. Kỳ vọng kết quả:\n";
echo "   ✓ [WhatsApp] Incoming message from: 84336632069\n";
echo "   ✓ [WhatsApp] Found Person ID: ...\n";
echo "   ✓ [WhatsApp] Saved Incoming Message ID: ...\n\n";
?>
