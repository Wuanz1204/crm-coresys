# 🚀 HƯỚNG DẪN SỬA LỖI WHATSAPP - 4 BƯỚC NHANH CHÓNG

## ❌ VẤN ĐỀ BẠN GẶP PHẢI

```
1. Gửi tin nhắn cho khách (0336632069) → Khách không nhận được ❌
2. Khách trả lời tin nhắn → CRM không nhận được ❌  
3. Tạo Lead mới → Khách không được thông báo ❌
```

---

## ✅ GIẢI PHÁP (4 BƯỚC)

### **BƯỚC 1: TẠO ACCESS TOKEN MỚI (Quan trọng nhất! ⭐)**

**Tại sao?** Token cũ có thể đã hết hạn (hết 60 ngày)

**Làm thế nào:**

1. Mở **[Facebook Developers](https://developers.facebook.com)**
2. Vào **My Apps** → Chọn ứng dụng WhatsApp của bạn
3. Chọn **WhatsApp** (bên trái) → **Configuration**
4. Tìm mục **Access Tokens** 
5. Click **Generate Token** (nút xanh)
6. Chọn **Business Account** của bạn
7. Chọn **Phone Number** 
8. Click **Generate**
9. **Copy toàn bộ token** (bắt đầu bằng `EAAIh...`) - dài lắm!

**Cập nhật .env:**
```bash
# Mở file: c:\laragon\www\base_crm1.0\.env
# Tìm dòng:
WHATSAPP_ACCESS_TOKEN=EAAlhE4NaJbgBQPrYGZA...

# Thay thế bằng token mới bạn vừa copy:
WHATSAPP_ACCESS_TOKEN=<dán token mới ở đây>
```

**Lưu file!**

### **BƯỚC 2: Clear Cache (Bắt buộc!)**

```bash
cd c:\laragon\www\base_crm1.0
php artisan optimize:clear
```

Hoặc trên Windows PowerShell:
```powershell
cd "c:\laragon\www\base_crm1.0"
php artisan optimize:clear
```

---

### **BƯỚC 3: TEST GỬITIN NHẮN TRỰC TIẾP**

```bash
cd c:\laragon\www\base_crm1.0
php artisan optimize:clear
php artisan tinker
```

Sau đó, gõ các lệnh này trong Tinker:

```php
$service = app(\App\Services\WhatsAppService::class);

// Test 1: Format số điện thoại
$result = $service->formatPhoneNumber('0336632069');
echo "Formatted: $result\n";  // Nên thấy: 84336632069

// Test 2: Gửi tin nhắn
$result = $service->sendTextMessage('0336632069', 'Xin chào! Đây là tin test từ CRM.');
dd($result);

// Nếu thành công sẽ thấy: ['success' => true, ...]
// Nếu lỗi sẽ thấy: ['success' => false, 'message' => '...', 'error_code' => xxx]
```

**Kỳ vọng kết quả:**
```
✅ FORMAT TEST:
Formatted: 84336632069

✅ SEND SUCCESS:
array [
  "success" => true
  "message" => "Tin nhắn đã gửi thành công"
]

❌ SEND ERROR (ví dụ):
array [
  "success" => false
  "message" => "Invalid access token"
  "error_code" => 400
]

⚠️ CONNECTION ERROR (ví dụ):
array [
  "success" => false
  "message" => "Connection refused for URI..."
]
```

**Nếu lỗi:** 
- `400` = Token không hợp lệ → Quay lại BƯỚC 1 tạo token mới
- `403` = Không có quyền → Kiểm tra Phone ID có đúng không
- `429` = Rate limit → Chờ vài phút rồi thử lại
- `Connection refused` = Mạng/API down → Thử sau hoặc kiểm tra firewall
- Exception/Timeout = Không kết nối được Internet → Kiểm tra mạng

---

### **BƯỚC 4: KIỂM TRA WEBHOOK & EVENT**

**A. Verify webhook trên Facebook:**

1. Vào Facebook App → **WhatsApp** → **Configuration**
2. Scroll xuống tìm **Webhooks**
3. Click **Edit** 
4. Điền:
   - **Callback URL:** `http://base_crm1.0.app/webhook/whatsapp` (hoặc domain thực của bạn)
   - **Verify Token:** `krayin_crm_secret_123`
5. Click **Verify and Save**

**Nếu thành công:**  ✅ Xanh
**Nếu lỗi:** ❌ Đỏ → Kiểm tra URL, Verify Token, Firewall

**B. Test Lead creation:**

1. Vào CRM → **Leads** → **Create New Lead**
2. Nhập:
   - **First Name:** Test Customer
   - **Phone Number:** 0336632069
   - **Save Lead**

3. **Kiểm tra logs ngay:**
   ```bash
   # Windows PowerShell:
   Get-Content storage\logs\laravel.log -Tail 50 | Select-String "WHATSAPP"
   
   # Linux/Mac:
   tail -f storage/logs/laravel.log | grep -i "whatsapp"
   ```

**Nếu listener được trigger, sẽ thấy:**
```
[WHATSAPP] Event triggered for Lead ID: 123
[WHATSAPP] Sending WhatsApp TEXT message...
[WHATSAPP] ✅ SEND SUCCESS for Lead ID: 123
```

**Nếu không thấy** → Listener không được trigger → Cần kiểm tra EventServiceProvider

---

## 📋 CHECKLIST KIỂM TRA

- [ ] **Token mới** được tạo từ Facebook Developers
- [ ] **.env** được update với token mới
- [ ] **Clear cache** bằng `php artisan optimize:clear`
- [ ] **Gửi tin test** từ Tinker thành công
- [ ] **Webhook URL** được verify xanh trên Facebook
- [ ] **Lead test** được tạo, logs thấy event trigger
- [ ] **Khách** nhận được tin nhắn test

---

## 🔍 KỊCH BẢN KIỂM TRA CHI TIẾT

### **Kịch bản 1: Gửi tin từ CRM cho khách**
```
1. Vào Lead → Click "WhatsApp" button
2. Kiểm tra log: storage\logs\laravel.log
3. Nếu thấy "[WhatsApp] ✅ SUCCESS" → Tin đã gửi
4. Nếu thấy "[WhatsApp] ❌ Error" → Xem error code
5. Nếu không thấy "[WhatsApp]" → Controller không được call
```

### **Kịch bản 2: Khách gửi tin về CRM**
```
1. Khách gửi tin WhatsApp
2. Webhook sẽ nhận ở: POST /webhook/whatsapp
3. Kiểm tra log: "[WhatsApp] Incoming message from: 84336632069"
4. Nếu không thấy → Webhook URL không public/verify token sai
5. Nếu thấy nhưng Lead không cập nhật → findPersonByPhone() không tìm thấy
```

### **Kịch bản 3: Tạo Lead → Khách được thông báo**
```
1. CRM tạo Lead mới
2. Event 'lead.create.after' được dispatch
3. Listener SendWhatsAppWelcome được trigger
4. WhatsAppService.sendTextMessage() được gọi
5. Khách nhận tin WhatsApp
```

---

## 🚨 LỖI PHỔ BIẾN & GIẢI PHÁP

| Lỗi | Nguyên nhân | Giải pháp |
|-----|----------|---------|
| `Invalid access token` | Token hết hạn/sai | Tạo token mới |
| `Invalid Phone Number ID` | Phone ID sai | Kiểm tra trên Facebook |
| `Webhook not verified` | URL không public | Dùng HTTPS + domain thực |
| `No Person found` | Số điện thoại không khớp | Kiểm tra format: 0336632069 → 84336632069 |
| `Connection refused` | MySQL không chạy | Bật Laragon → MySQL |
| Event not triggered | EventServiceProvider không config | Thêm listener vào config |
| `Rate limit` (429) | Gửi quá nhanh | Chờ 1 phút rồi thử lại |

---

## 💡 MẸOCHIẾN

1. **Luôn check logs trước:** `storage\logs\laravel.log` là bạn tốt nhất
2. **Dùng Tinker test:** Nhanh hơn vào giao diện CRM
3. **Token hết hạn thường xuyên:** Kiểm tra ngày expire trên Facebook
4. **Webhook verify không được:** Kiểm tra SSL, domain, firewall
5. **Để debug dễ hơn:** Thêm `Log::info()` ở nhiều chỗ trong code

---

## 📞 LIÊN HỆ HỖ TRỢ

Nếu vẫn lỗi sau 4 bước, cung cấp:
1. **Screenshot error** từ Tinker
2. **Last 100 lines** từ `storage\logs\laravel.log`
3. **Screenshot webhook status** từ Facebook
4. **Số điện thoại của khách** (ở dạng nào: 0... hay 84... hay +84...)

---

## ✅ TÓMLẠI

**Để sửa vấn đề WhatsApp của bạn:**

1. **NGAY:** Tạo token mới → Update .env → Clear cache
2. **Sau 2 phút:** Test gửi tin từ Tinker
3. **Sau 5 phút:** Tạo Lead → Check logs
4. **Sau 10 phút:** Bạn đã fix được 90% vấn đề

**Thời gian:** 10-15 phút
**Độ khó:** ⭐⭐ (rất dễ)

