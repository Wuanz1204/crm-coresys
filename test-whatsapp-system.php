#!/usr/bin/env php
<?php
/**
 * WhatsApp System Test Script
 * Run: php test-whatsapp-system.php
 */

echo "\n════════════════════════════════════════════════════════════\n";
echo "  🧪 WHATSAPP SYSTEM TEST - AUTOMATED\n";
echo "════════════════════════════════════════════════════════════\n\n";

// Load Laravel
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Log;
use App\Services\WhatsAppService;

$service = app(WhatsAppService::class);

// TEST 1: Format Phone
echo "TEST 1: Format Phone Numbers\n";
echo "─────────────────────────────────────────────────────────────\n";

$testPhones = ['0336632069', '84336632069', '+84336632069'];
$allPass = true;

foreach ($testPhones as $phone) {
    $formatted = $service->formatPhoneNumber($phone);
    $expected = '84336632069';
    $pass = $formatted === $expected;
    $allPass = $allPass && $pass;
    
    $status = $pass ? '✅' : '❌';
    echo "$status Format $phone → $formatted (Expected: $expected)\n";
}

echo "\n";

// TEST 2: Send Text Message
echo "TEST 2: Send Text Message (Real API Call)\n";
echo "─────────────────────────────────────────────────────────────\n";

$result = $service->sendTextMessage('0336632069', 'Test tin từ system');

echo "Result:\n";
echo "  - success: " . ($result['success'] ? '✅ true' : '❌ false') . "\n";
echo "  - message: " . $result['message'] . "\n";

if (isset($result['error_code'])) {
    echo "  - error_code: " . $result['error_code'] . "\n";
}

echo "\n";

if ($result['success']) {
    echo "✅ TIN NHẮN ĐÃ GỬI THÀNH CÔNG!\n\n";
} else {
    $msg = $result['message'] ?? 'Unknown error';
    echo "⚠️  GỬITHẤT BẠI: $msg\n\n";
    
    if (strpos($msg, 'Invalid access token') !== false) {
        echo "💡 Giải pháp: Tạo token mới từ Facebook Developers\n";
    } elseif (strpos($msg, 'Connection refused') !== false) {
        echo "💡 Giải pháp: Kiểm tra kết nối Internet\n";
    } elseif (strpos($msg, 'Invalid Phone Number ID') !== false) {
        echo "💡 Giải pháp: Kiểm tra Phone ID trên Facebook\n";
    }
    echo "\n";
}

// TEST 3: Check Config
echo "TEST 3: Configuration Check\n";
echo "─────────────────────────────────────────────────────────────\n";

echo "✓ WHATSAPP_API_URL: " . (env('WHATSAPP_API_URL') ? '✅ Set' : '❌ Missing') . "\n";
echo "✓ WHATSAPP_PHONE_NUMBER_ID: " . (env('WHATSAPP_PHONE_NUMBER_ID') ? '✅ Set' : '❌ Missing') . "\n";
echo "✓ WHATSAPP_ACCESS_TOKEN: " . (env('WHATSAPP_ACCESS_TOKEN') ? '✅ Set' : '❌ Missing') . "\n";

echo "\n════════════════════════════════════════════════════════════\n";
echo "  ✅ TEST COMPLETE\n";
echo "════════════════════════════════════════════════════════════\n\n";
