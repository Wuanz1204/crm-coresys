# ============================================
# WHATSAPP CRM - QUICK FIX & TEST SCRIPT
# Windows PowerShell Version
# ============================================

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "🔧 WHATSAPP CRM - KIỂM TRA & SỬA LỖI" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Function to print status
function Print-Status {
    param([string]$message)
    Write-Host "[INFO] $message" -ForegroundColor Blue
}

function Print-Success {
    param([string]$message)
    Write-Host "[✓] $message" -ForegroundColor Green
}

function Print-Error {
    param([string]$message)
    Write-Host "[✗] $message" -ForegroundColor Red
}

function Print-Warning {
    param([string]$message)
    Write-Host "[⚠] $message" -ForegroundColor Yellow
}

# 1. Kiểm tra PHP
Print-Status "Kiểm tra PHP version..."
php --version

# 2. Kiểm tra Laravel
Print-Status "Kiểm tra Laravel version..."
php artisan --version

# 3. Kiểm tra .env
Print-Status "Kiểm tra cấu hình WhatsApp trong .env..."

$envFile = ".env"
if (Test-Path $envFile) {
    $envContent = Get-Content $envFile
    
    if ($envContent -match "WHATSAPP_API_URL") {
        Print-Success ".env có WHATSAPP_API_URL"
    } else {
        Print-Error ".env THIẾU WHATSAPP_API_URL"
    }
    
    if ($envContent -match "WHATSAPP_PHONE_NUMBER_ID") {
        Print-Success ".env có WHATSAPP_PHONE_NUMBER_ID"
    } else {
        Print-Error ".env THIẾU WHATSAPP_PHONE_NUMBER_ID"
    }
    
    if ($envContent -match "WHATSAPP_ACCESS_TOKEN") {
        Print-Success ".env có WHATSAPP_ACCESS_TOKEN"
    } else {
        Print-Error ".env THIẾU WHATSAPP_ACCESS_TOKEN"
    }
} else {
    Print-Error ".env file không tìm thấy"
}

# 4. Kiểm tra database
Print-Status "Kiểm tra database..."
php artisan tinker <<'EOF'
try {
    $count = DB::table('whatsapp_messages')->count();
    echo "✓ Bảng whatsapp_messages tồn tại ($count tin nhắn)\n";
} catch (\Exception $e) {
    echo "✗ Bảng whatsapp_messages không tồn tại\n";
    echo "Chạy: php artisan migrate\n";
}
EOF

# 5. Kiểm tra Cache
Print-Status "Xóa cache..."
php artisan optimize:clear
Print-Success "Cache đã xóa"

# 6. Kiểm tra routes
Print-Status "Kiểm tra routes WhatsApp..."
php artisan route:list | findstr /i "whatsapp"

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "🎉 KIỂM TRA HOÀN TẤT!" -ForegroundColor Green
Write-Host ""
Write-Host "BƯỚC TIẾP THEO:" -ForegroundColor Yellow
Write-Host "1. Xác nhận cấu hình .env đúng" -ForegroundColor White
Write-Host "2. Test webhook: GET /webhook/whatsapp" -ForegroundColor White
Write-Host "3. Gửi tin nhắn test từ khách hàng" -ForegroundColor White
Write-Host "4. Kiểm tra log: storage/logs/laravel.log" -ForegroundColor White
Write-Host ""
Write-Host "File báo cáo: WHATSAPP_FIX_REPORT.md" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
