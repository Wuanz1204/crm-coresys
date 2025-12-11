# 📱 HƯỚNG DẪN: GỬI TIN NHẮN WHATSAPP CHO KHÁCH HÀNG

## 🎯 Vấn đề: Khách hàng 0336632069 không nhận được tin

---

## ✅ BƯỚC 1: KIỂM TRA CÓ THẤY FORM GỬI TIN KHÔNG?

Từ ảnh bạn gửi, tôi thấy:
- ✅ Form có hiển thị "Phạm Việt Quân" với số **0336632069 (work)**
- ✅ Textarea để nhập tin nhắn (hiện có "Alo")
- ✅ Nút gửi "admin::app.leads.send-whatsapp-message.send"

**→ Vậy form đã hoạt động!**

---

## 🔧 BƯỚC 2: TẠI SAO KHÁCH KHÔNG NHẬN ĐƯỢC?

### Nguyên nhân có thể:

1. **Số điện thoại không đúng format**
   - Bạn gửi: `0336632069` (format VN)
   - WhatsApp cần: `84336632069` (format quốc tế)
   - **ĐÃ SỬA** trong code - tự động convert

2. **Webhook chưa cấu hình đúng trên Meta**
   - Verify Token chưa khớp
   - URL chưa chính xác
   - **→ Kiểm tra tại https://developers.facebook.com**

3. **WHATSAPP_ACCESS_TOKEN sai hoặc hết hạn**
   - Check `.env` xem token đúng không
   - **→ Lấy token mới từ Meta nếu cần**

4. **Số điện thoại khách chưa được verify trên Meta**
   - Khách hàng chưa add số này vào Business Account
   - **→ Yêu cầu Meta verify number

---

## 📝 BƯỚC 3: TEST NGAY BÂY GIỜ

### Cách 1: Gửi từ Form CRM

```
1. Vào Lead view của khách hàng Phạm Việt Quân
2. Nhập tin nhắn (VD: "Hello test")
3. Click nút "Gửi" (admin::app.leads.send-whatsapp-message.send)
4. Chờ 2-3 giây
5. Kiểm tra kết quả:
   ✓ Tin nhắn có được gửi không?
   ✓ Khách hàng có nhận được không?
```

### Cách 2: Kiểm tra Log

```bash
# Sau khi gửi, chạy:
Get-Content storage/logs/laravel.log -Tail 20

# Tìm dòng có:
# ✓ [WhatsApp] Send message request
# ✓ [WhatsApp] Sending message to 84336632069
# ✓ [WhatsApp] Message sent successfully
```

### Cách 3: Kiểm tra Database

```bash
# Kiểm tra tin nhắn đã được lưu?
php artisan tinker

> DB::table('whatsapp_messages')->latest()->first();

# Nếu thấy record mới → ✓ Lưu được
```

---

## 🔍 BƯỚC 4: DEBUG CHI TIẾT

### Nếu tin KHÔNG được gửi:

**Check 1: Số điện thoại khách có đúng format không?**
```php
// Đi tới: packages/Webkul/Admin/src/Http/Controllers/Lead/LeadController.php
// Tìm: sendWhatsAppMessage()
// Log sẽ hiện: "Found phone for Lead ID 123: 0336632069"
// Hoặc: "No phone number found"
```

**Check 2: API Token có hợp lệ không?**
```bash
# Kiểm tra .env
WHATSAPP_ACCESS_TOKEN=EAAlhE4...  # Phải có giá trị

# Kiểm tra log:
# [WhatsApp] Error: 401 Unauthorized  → Token hết hạn
# [WhatsApp] Error: 403 Forbidden     → Quyền không đủ
```

**Check 3: Webhook URL có đúng không?**
```bash
# Meta Developer Console
# Webhook URL: https://yourdomain.com/webhook/whatsapp
# Verify Token: krayin_crm_secret_123

# Test GET request:
GET https://yourdomain.com/webhook/whatsapp?
  hub_mode=subscribe&
  hub_verify_token=krayin_crm_secret_123&
  hub_challenge=TEST123

# Kỳ vọng: 200 OK, response = TEST123
```

---

## 🎯 BƯỚC 5: TRIỂN KHAI FIX (NẾU CẦN)

### Nếu vẫn không nhận được, hãy:

```bash
# 1. Clear cache hoàn toàn
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

# 2. Kiểm tra PHP extensions
php -m | grep -i pdo

# 3. Restart web server
# (Laragon: Nhấp "Restart" hoặc "Reload")

# 4. Test lại
# Gửi tin từ form
```

---

## ⚠️ ĐIỂM QUAN TRỌNG

### ✅ ĐÃ SỬA:
- [x] whereJsonContains() error → Đã fix
- [x] Admin WhatsAppController → Đã tạo
- [x] Activity relationship → Đã fix
- [x] Số điện thoại format → Tự động convert

### ❓ CẦN KIỂM TRA:
- [ ] WHATSAPP_ACCESS_TOKEN có đúng không?
- [ ] Webhook URL có được verify trên Meta không?
- [ ] Khách hàng số 84336632069 đã verify trên Meta Business Account?
- [ ] Firewall/Proxy có block webhook không?

---

## 📊 EXPECTED FLOW

```
[CRM] Gửi tin nhắn
  ↓
[WhatsAppService] Format số điện thoại
  ↓ (Convert 0336632069 → 84336632069)
[Meta API] POST /messages
  ↓
✓ Response: message_id, status: "sent"
  ↓
[Database] Lưu WhatsAppMessage record
  ↓
[Khách hàng] Nhận tin nhắn trên WhatsApp
```

---

## 📞 LIÊN HỆ HỖ TRỢ

Nếu vẫn có vấn đề:
1. Kiểm tra log: `storage/logs/laravel.log`
2. Tìm message chứa `[WhatsApp]`
3. Ghi lại toàn bộ error message
4. Check Meta Developer Console webhook logs
5. Xác minh WHATSAPP_ACCESS_TOKEN

---

**Cập nhật:** 2025-12-10
**Status:** ✅ Code đã sửa - Chờ test thực
