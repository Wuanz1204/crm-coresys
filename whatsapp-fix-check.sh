#!/bin/bash

# ============================================
# WHATSAPP CRM - QUICK FIX & TEST SCRIPT
# ============================================

echo "🔧 WHATSAPP CRM - HỆ THỐNG KIỂM TRA VÀ SỬA LỖI"
echo "================================================"
echo ""

# Color codes
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Function to print status
print_status() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[✓]${NC} $1"
}

print_error() {
    echo -e "${RED}[✗]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[⚠]${NC} $1"
}

# 1. Kiểm tra PHP
print_status "Kiểm tra PHP version..."
php -v | head -1

# 2. Kiểm tra Laravel
print_status "Kiểm tra Laravel version..."
php artisan --version

# 3. Kiểm tra .env
print_status "Kiểm tra cấu hình WhatsApp trong .env..."
if grep -q "WHATSAPP_API_URL" .env; then
    print_success ".env có WHATSAPP_API_URL"
else
    print_error ".env THIẾU WHATSAPP_API_URL"
fi

if grep -q "WHATSAPP_PHONE_NUMBER_ID" .env; then
    print_success ".env có WHATSAPP_PHONE_NUMBER_ID"
else
    print_error ".env THIẾU WHATSAPP_PHONE_NUMBER_ID"
fi

if grep -q "WHATSAPP_ACCESS_TOKEN" .env; then
    print_success ".env có WHATSAPP_ACCESS_TOKEN"
else
    print_error ".env THIẾU WHATSAPP_ACCESS_TOKEN"
fi

# 4. Kiểm tra database
print_status "Kiểm tra database..."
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
print_status "Xóa cache..."
php artisan optimize:clear
print_success "Cache đã xóa"

# 6. Kiểm tra routes
print_status "Kiểm tra routes WhatsApp..."
php artisan route:list | grep -i whatsapp

echo ""
echo "================================================"
echo "🎉 KIỂM TRA HOÀN TẤT!"
echo ""
echo "BƯỚC TIẾP THEO:"
echo "1. Xác nhận cấu hình .env đúng"
echo "2. Test webhook: GET /webhook/whatsapp"
echo "3. Gửi tin nhắn test từ khách hàng"
echo "4. Kiểm tra log: storage/logs/laravel.log"
echo ""
echo "File báo cáo: WHATSAPP_FIX_REPORT.md"
echo "================================================"
