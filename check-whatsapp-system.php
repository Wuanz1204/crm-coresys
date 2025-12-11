#!/usr/bin/env php
<?php

/**
 * Kiểm tra toàn bộ hệ thống WhatsApp
 * Chạy: php check-whatsapp-system.php
 */

// Load .env manually
if (file_exists(__DIR__ . '/.env')) {
    $env = parse_ini_file(__DIR__ . '/.env');
    foreach ($env as $key => $value) {
        $_ENV[$key] = $value;
        putenv("{$key}={$value}");
    }
}

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Services\WhatsAppService;
use Webkul\Contact\Models\Person;

echo "\n";
echo "════════════════════════════════════════════════════════════\n";
echo "  🔍 KIỂM TRA HỆ THỐNG WHATSAPP CRM\n";
echo "════════════════════════════════════════════════════════════\n\n";

// ===== TEST 1: Kiểm tra .env =====
echo "📋 TEST 1: Kiểm tra cấu hình .env\n";
echo "─────────────────────────────────────────────────────────────\n";

$apiUrl = env('WHATSAPP_API_URL');
$phoneId = env('WHATSAPP_PHONE_NUMBER_ID');
$token = env('WHATSAPP_ACCESS_TOKEN');

echo "✓ WHATSAPP_API_URL: " . ($apiUrl ? "✅ " . $apiUrl : "❌ KHÔNG CÓ") . "\n";
echo "✓ WHATSAPP_PHONE_NUMBER_ID: " . ($phoneId ? "✅ " . $phoneId : "❌ KHÔNG CÓ") . "\n";
echo "✓ WHATSAPP_ACCESS_TOKEN: " . ($token ? "✅ " . substr($token, 0, 20) . "..." : "❌ KHÔNG CÓ") . "\n";

if (!$apiUrl || !$phoneId || !$token) {
    echo "\n❌ LỖI: Thiếu cấu hình WhatsApp! Kiểm tra file .env\n\n";
    exit(1);
}

echo "\n✅ Cấu hình .env OK!\n\n";

// ===== TEST 2: Kiểm tra Service =====
echo "📋 TEST 2: Kiểm tra WhatsAppService\n";
echo "─────────────────────────────────────────────────────────────\n";

$whatsAppService = app(WhatsAppService::class);
echo "✓ WhatsAppService instance: " . (class_exists(WhatsAppService::class) ? "✅" : "❌") . "\n";

// Test formatPhoneNumber (reflection method)
$reflection = new ReflectionClass($whatsAppService);
$formatMethod = $reflection->getMethod('formatPhoneNumber');
$formatMethod->setAccessible(true);

$testPhones = ['0336632069', '84336632069', '+84336632069'];
foreach ($testPhones as $phone) {
    $formatted = $formatMethod->invoke($whatsAppService, $phone);
    echo "✓ Format {$phone} → {$formatted}\n";
}

echo "\n✅ WhatsAppService OK!\n\n";

// ===== TEST 3: Kiểm tra findPersonByPhone =====
echo "📋 TEST 3: Kiểm tra findPersonByPhone()\n";
echo "─────────────────────────────────────────────────────────────\n";

// Tạo một Person test nếu cần
$testPhone = '0336632069';
$testPersonName = 'Test Customer ' . date('YmdHis');

// Tìm hoặc tạo person
$person = Person::where('first_name', 'like', 'Test Customer%')->first();

if (!$person) {
    echo "⚠️  Không tìm thấy Person test. Hãy tạo Lead mới hoặc thêm contact số {$testPhone}\n";
    echo "   Hoặc kiểm tra trực tiếp trong database:\n";
    
    $personsWithPhone = DB::table('persons')
        ->where('contact_numbers', 'like', '%' . $testPhone . '%')
        ->count();
    
    echo "   - Số Person có số {$testPhone}: {$personsWithPhone}\n";
    
    if ($personsWithPhone === 0) {
        echo "\n❌ VẤNĐỀ PHÁT HIỆN: Không có Person nào với số {$testPhone}\n";
        echo "   Hãy tạo Lead mới hoặc thêm số điện thoại vào contact\n";
    }
} else {
    echo "✓ Tìm thấy Person: " . $person->first_name . " (ID: {$person->id})\n";
    echo "✓ Contact numbers: " . json_encode($person->contact_numbers) . "\n";
    
    // Test findPersonByPhone
    $found = $whatsAppService->findPersonByPhone($testPhone);
    if ($found && $found->id === $person->id) {
        echo "✅ findPersonByPhone('{$testPhone}') → Person ID {$found->id} ✓\n";
    } else {
        echo "❌ findPersonByPhone('{$testPhone}') → Không tìm thấy hoặc sai\n";
    }
}

echo "\n";

// ===== TEST 4: Kiểm tra Database =====
echo "📋 TEST 4: Kiểm tra Database Tables\n";
echo "─────────────────────────────────────────────────────────────\n";

$tables = [
    'persons' => 'Khách hàng',
    'leads' => 'Lead/Cơ hội',
    'whatsapp_messages' => 'Tin nhắn WhatsApp',
    'activities' => 'Hoạt động',
];

foreach ($tables as $table => $desc) {
    $count = DB::table($table)->count();
    echo "✓ {$table} ({$desc}): {$count} records\n";
}

echo "\n";

// ===== TEST 5: Kiểm tra Webhook =====
echo "📋 TEST 5: Kiểm tra Webhook\n";
echo "─────────────────────────────────────────────────────────────\n";

$webhookUrl = env('APP_URL') . '/webhook/whatsapp';
echo "✓ Webhook URL: {$webhookUrl}\n";
echo "✓ Verify Token: " . env('WHATSAPP_VERIFY_TOKEN', 'krayin_crm_secret_123') . "\n";

echo "\n📝 Để xác minh Webhook trên Facebook:\n";
echo "   1. Vào Facebook App Developers\n";
echo "   2. WhatsApp → Configuration\n";
echo "   3. Đặt lại Webhook:\n";
echo "      URL: {$webhookUrl}\n";
echo "      Verify Token: krayin_crm_secret_123\n";
echo "\n";

// ===== TEST 6: Kiểm tra Event Listeners =====
echo "📋 TEST 6: Kiểm tra Event Listeners\n";
echo "─────────────────────────────────────────────────────────────\n";

$eventServiceProvider = new \App\Providers\EventServiceProvider(app());
$listeners = $eventServiceProvider->listen ?? [];

echo "✓ lead.create.after listeners:\n";
if (isset($listeners['lead.create.after'])) {
    foreach ($listeners['lead.create.after'] as $listener) {
        echo "   - {$listener}\n";
    }
} else {
    echo "   ❌ Không có listener nào!\n";
}

echo "\n";

// ===== SUMMARY =====
echo "════════════════════════════════════════════════════════════\n";
echo "  ✅ KIỂM TRA HOÀN TẤT\n";
echo "════════════════════════════════════════════════════════════\n\n";

echo "📝 CÁC BƯỚC TIẾP THEO:\n\n";

echo "1️⃣  TẠO LEAD MỚI VỚI SỐ 0336632069:\n";
echo "   - Vào CRM → Leads → New Lead\n";
echo "   - Nhập số điện thoại: 0336632069\n";
echo "   - Lưu Lead\n";
echo "   - Kiểm tra storage/logs/laravel.log xem event được dispatch\n\n";

echo "2️⃣  TEST WEBHOOK INCOMING MESSAGE:\n";
echo "   - Chạy: php routes/test-whatsapp.php (hoặc curl như ở test-whatsapp-webhook.php)\n";
echo "   - Kiểm tra log xem webhook nhận được message không\n\n";

echo "3️⃣  KIỂM TRA LOGS:\n";
echo "   - tail -f storage/logs/laravel.log | grep -i whatsapp\n";
echo "   - Tìm các dòng [WhatsApp] để debug\n\n";

echo "4️⃣  NẾU VẪN LỖI:\n";
echo "   - Kiểm tra xem Access Token còn hiệu lực không\n";
echo "   - Kiểm tra xem Phone Number ID có đúng không\n";
echo "   - Test API trực tiếp: curl -X POST https://graph.facebook.com/v22.0/{phoneId}/messages ...\n\n";

echo "\n";
