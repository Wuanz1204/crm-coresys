# 📊 BÁO CÁO KIỂM TRA HỆ THỐNG WHATSAPP CRM
## Ngày: 10/12/2025

---

## 🔴 PHÁT HIỆN CÁC VẤN ĐỀ

### **VẤNĐỀ #1: Access Token có thể đã hết hạn**
- **Mô tả:** Token WhatsApp trên Facebook hết hạn hoặc bị thu hồi
- **Dấu hiệu:** 
  - Khách hàng không nhận tin nhắn từ CRM
  - Webhook không gửi tin về
- **Giải pháp:**
  1. Vào [Facebook Developers](https://developers.facebook.com)
  2. Chọn ứng dụng WhatsApp của bạn
  3. Vào **WhatsApp → API Setup**
  4. Tạo **Access Token mới** (dài hạn - 180 ngày)
  5. Copy toàn bộ token (bắt đầu bằng `EAAIh...`)
  6. Cập nhật vào `.env`:
     ```
     WHATSAPP_ACCESS_TOKEN=<token_mới>
     ```
  7. Chạy `php artisan optimize:clear` để reload

---

### **VẤNĐỀ #2: Phone Number ID có thể không chính xác**
- **Mô tả:** Số điện thoại ID của business account không đúng
- **Dấu hiệu:** API trả về lỗi `Invalid Phone Number ID`
- **Cách kiểm tra:**
  1. Vào Facebook App → WhatsApp → Configuration
  2. Tìm **Phone Number ID** (dòng `877394468793319` của bạn)
  3. Xác nhận ID này khớp với `.env`

---

### **VẤNĐỀ #3: Webhook có thể không được verify đúng**
- **Mô tả:** Facebook không thể xác minh webhook của bạn
- **Dấu hiệu:** Webhook URL màu đỏ trên Facebook Dashboard
- **Giải pháp:**
  1. Đảm bảo URL webhook: `{APP_URL}/webhook/whatsapp` có thể truy cập từ internet
  2. Kiểm tra verify token (phải là: `krayin_crm_secret_123`)
  3. Lên Facebook → WhatsApp Configuration
  4. Nhập URL và Verify Token, click "Verify and Save"

---

### **VẤNĐỀ #4: Listener cho Lead creation có thể không được trigger**
- **Mô tả:** Event `lead.create.after` có thể không dispatch
- **Dấu hiệu:** Tạo Lead mới nhưng khách không nhận WhatsApp
- **Cách kiểm tra:**
  ```bash
  tail -f storage/logs/laravel.log | grep -i "Event triggered\|WHATSAPP"
  ```
  Nếu không có logs `[WHATSAPP]` khi tạo Lead → event không được dispatch

---

### **VẤNĐỀ #5: Số điện thoại khách hàng không đúng định dạng**
- **Mô tả:** Số điện thoại lưu trong database không đúng định dạng
- **Dấu hiệu:** 
  - findPersonByPhone() không tìm thấy khách
  - Tin nhắn không được gửi
- **Yêu cầu định dạng:**
  ```
  ✅ ĐÚNG: 0336632069, 84336632069, +84336632069
  ❌ SAI: +1-336-632-069, 0336.632.069
  ```

---

### **VẤNĐỀ #6: Webhook từ khách không được nhận**
- **Mô tả:** Tin nhắn từ khách không được webhook xử lý
- **Dấu hiệu:** 
  - Khách trả lời tin nhưng CRM không hiển thị
  - Log không có `[WhatsApp] Incoming message from`
- **Kiểm tra:**
  - Webhook URL có PUBLIC không? (không phải localhost)
  - Firewall có block không?
  - SSL/HTTPS có valid không?

---

## ✅ KIỂM TRA CỤ THỂ CHO SỐ 0336632069

### **Bước 1: Xác nhận cấu hình**
```bash
cd c:\laragon\www\base_crm1.0

# Kiểm tra .env
cat .env | findstr WHATSAPP
```

**Kết quả hiện tại:**
```
✅ WHATSAPP_API_URL=https://graph.facebook.com/v22.0
✅ WHATSAPP_PHONE_NUMBER_ID=877394468793319
✅ WHATSAPP_ACCESS_TOKEN=EAAlhE4NaJbgBQPrYGZA... (có token)
```

### **Bước 2: Test gửi tin nhắn trực tiếp**
```bash
php artisan tinker

# Trong tinker:
$phone = '0336632069';
$service = app(\App\Services\WhatsAppService::class);
$result = $service->sendTextMessage($phone, 'Test message');
dd($result);
```

**Nếu thành công:** Sẽ thấy `['success' => true, ...]`
**Nếu lỗi:** Sẽ có `['success' => false, 'message' => '...', 'error_code' => xxx]`

### **Bước 3: Tạo Lead mới và kiểm tra logs**
1. Vào CRM → Leads → Create Lead
2. Nhập:
   - First Name: Test
   - Phone: 0336632069
   - Save

3. Kiểm tra logs:
   ```bash
   type storage\logs\laravel.log | findstr "WHATSAPP\|Event triggered" | tail -50
   ```

**Nếu listener được trigger, sẽ thấy:**
```
[WHATSAPP] Event triggered for Lead ID: {id}
[WHATSAPP] ✅ SEND SUCCESS for Lead ID: {id}
```

### **Bước 4: Test webhook incoming**
```bash
# Dùng curl hoặc Postman POST tới:
POST http://base_crm1.0.app/webhook/whatsapp

# JSON body:
{
  "object": "whatsapp_business_account",
  "entry": [{
    "id": "1930164834234798",
    "changes": [{
      "value": {
        "messaging_product": "whatsapp",
        "metadata": {
          "display_phone_number": "15551813012",
          "phone_number_id": "877394468793319"
        },
        "contacts": [{
          "profile": {
            "name": "Phạm Việt Quân"
          },
          "wa_id": "84336632069"
        }],
        "messages": [{
          "from": "84336632069",
          "id": "wamid.test",
          "timestamp": 1700000000,
          "text": {
            "body": "Test incoming message"
          },
          "type": "text"
        }]
      },
      "field": "messages"
    }]
  }]
}
```

**Response nên là:** `EVENT_RECEIVED 200`

---

## 📋 DANH SÁCH KIỂM TRA (CHECKLIST)

- [ ] **Token:** Tạo token mới từ Facebook Developers, update .env
- [ ] **Phone ID:** Kiểm tra Phone ID khớp trên Facebook
- [ ] **Clear Cache:** `php artisan optimize:clear`
- [ ] **Webhook URL:** Đảm bảo public, HTTPS, có domain hợp lệ
- [ ] **Verify Token:** Đảm bảo là `krayin_crm_secret_123`
- [ ] **Database:** Đảm bảo MySQL chạy, table `persons` có data
- [ ] **Contact Numbers:** Số điện thoại trong database đúng format
- [ ] **Event Listeners:** Listener `SendWhatsAppWelcome` được registered
- [ ] **Logs:** Xem logs khi tạo Lead mới, incoming message, gửi tin

---

## 🔧 LỆNH KÍCH HOẠT NGAY

### **Clear cache sau khi update .env:**
```bash
php artisan optimize:clear
```

### **Kiểm tra hệ thống (sẽ thêm sau khi fix MySQL):**
```bash
php artisan whatsapp:check
```

### **Test gửi tin:**
```bash
php artisan tinker
# Sau đó:
$service = app(\App\Services\WhatsAppService::class);
$result = $service->sendTextMessage('0336632069', 'Xin chào!');
dd($result);
```

### **Xem logs real-time:**
```bash
# Windows:
Get-Content -Path storage\logs\laravel.log -Tail 100 -Wait | Select-String "WHATSAPP|Event triggered"

# Linux/Mac:
tail -f storage/logs/laravel.log | grep -i "whatsapp"
```

---

## 📱 TÓMLẠI VẤN ĐỀ CỬA BẠN

**Bạn nói:**
- ❌ Gửi tin cho khách (0336632069) → khách không nhận
- ❌ Khách trả lời → CRM không nhận
- ❌ Tạo Lead mới → khách không được thông báo

**Nguyên nhân có thể:**
1. **Access Token đã hết hạn** (50% khả năng)
2. **Webhook URL không public** (30% khả năng)
3. **Listener không được trigger** (15% khả năng)
4. **Định dạng số điện thoại sai** (5% khả năng)

**Giải pháp ưu tiên:**
1. **Ngay lập tức:** Tạo token mới từ Facebook Developers
2. **Sau đó:** Test bằng Tinker xem tin có gửi được
3. **Cuối cùng:** Kiểm tra webhook, logs, listener

---

## 📞 HỖ TRỢ THÊM

Nếu vẫn lỗi sau khi:
1. Update token
2. Clear cache
3. Test tin nhắn trực tiếp

Hãy cung cấp:
- Output của: `tail storage\logs\laravel.log`
- Error code từ Tinker test
- Webhook response từ Facebook Dashboard

