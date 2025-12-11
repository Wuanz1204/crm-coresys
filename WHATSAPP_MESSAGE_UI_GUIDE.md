# Giao Diện Gửi Tin Nhắn WhatsApp từ CRM Krayin

## 📋 Tổng Quan
Đã tạo giao diện hoàn chỉnh để gửi tin nhắn WhatsApp từ CRM Krayin đến khách hàng (Leads). Tin nhắn sẽ được gửi qua WhatsApp Business API.

## ✅ Các Tính Năng Được Thêm

### 1. **Giao Diện Gửi Tin Nhắn** (View Component)
**File:** `packages/Webkul/Admin/src/Resources/views/leads/send-whatsapp-message.blade.php`

**Tính năng:**
- 📝 Textarea để nhập tin nhắn (hỗ trợ tối đa 4096 ký tự)
- 📱 Dropdown chọn số điện thoại từ danh bạ của khách hàng
- 📊 Counter hiển thị số ký tự nhập vào (max 160)
- 🔘 Nút "Gửi" với trạng thái loading
- 🔄 Nút "Xóa" để reset form
- ⚠️ Thông báo nếu khách hàng chưa có số điện thoại

### 2. **Controller Method** (Backend)
**File:** `packages/Webkul/Admin/src/Http/Controllers/Lead/LeadController.php`

**Method:** `sendWhatsAppMessage($id)`
- ✅ Validate input (message và contact_number)
- ✅ Lấy thông tin Lead từ database
- ✅ Gọi WhatsAppService để gửi tin nhắn
- ✅ Tự động lưu Activity (ghi nhật ký tin nhắn)
- ✅ Trả về JSON response (success/error)

### 3. **Route Configuration** (Web Routes)
**File:** `routes/web.php`

**Route mới:**
```php
Route::post('/admin/leads/{id}/send-whatsapp', 
    [\Webkul\Admin\Http\Controllers\Lead\LeadController::class, 'sendWhatsAppMessage'])
    ->name('admin.leads.send-whatsapp')
    ->middleware(['web', 'admin']);
```

### 4. **Ngôn Ngữ (i18n)** 
**File:** `packages/Webkul/Admin/src/Resources/lang/vi/app.php`

**Các text được thêm:**
```php
'send-whatsapp-message' => [
    'title' => 'Gửi tin nhắn WhatsApp',
    'message' => 'Tin nhắn',
    'placeholder' => 'Nhập tin nhắn của bạn tại đây...',
    'phone-number' => 'Số điện thoại',
    'select-phone' => 'Chọn số điện thoại',
    'send' => 'Gửi',
    'clear' => 'Xóa',
    'no-phone' => 'Không có số điện thoại',
    'add-phone-first' => 'Vui lòng thêm số điện thoại cho khách hàng trước khi gửi tin nhắn',
    'character-count' => 'Ký tự',
    'success' => 'Tin nhắn đã gửi thành công!',
    'error' => 'Lỗi gửi tin nhắn',
]
```

### 5. **Integration vào Lead View**
**File:** `packages/Webkul/Admin/src/Resources/views/leads/view.blade.php`

**Thêm component vào left panel:**
```blade
<!-- Send WhatsApp Message -->
@include ('admin::leads.send-whatsapp-message')
```

## 🏗️ Cấu Trúc & Flow

```
┌─────────────────────────────────────────────────────────┐
│          CRM Lead View Page                            │
├─────────────────────────────────────────────────────────┤
│ Left Panel:                                             │
│ • Lead Information                                      │
│ • Lead Attributes                                       │
│ • Contact Person                                        │
│ ┌──────────────────────────────────────────────────┐   │
│ │ 🔴 NEW: Send WhatsApp Message Component          │   │
│ │  • Message textarea                              │   │
│ │  • Phone number selector                         │   │
│ │  • Send button with loading state                │   │
│ └──────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────┘
                            ↓
                  [User clicks Send]
                            ↓
    ┌─────────────────────────────────────────────┐
    │ AJAX Request (POST)                         │
    │ /admin/leads/{id}/send-whatsapp             │
    │ Data: {message, contact_number}             │
    └─────────────────────────────────────────────┘
                            ↓
    ┌─────────────────────────────────────────────┐
    │ LeadController::sendWhatsAppMessage()        │
    │ 1. Validate input                           │
    │ 2. Get Lead from DB                         │
    │ 3. Call WhatsAppService::sendTextMessage()  │
    │ 4. Create Activity record                   │
    │ 5. Return JSON response                     │
    └─────────────────────────────────────────────┘
                            ↓
    ┌─────────────────────────────────────────────┐
    │ WhatsAppService::sendTextMessage()           │
    │ 1. Prepare request payload                  │
    │ 2. Send to WhatsApp API                     │
    │ 3. Handle retries (3 attempts)              │
    │ 4. Log result                               │
    │ 5. Return success/failure                   │
    └─────────────────────────────────────────────┘
                            ↓
    ┌─────────────────────────────────────────────┐
    │ WhatsApp Business API                       │
    │ Returns: Message ID & Status                │
    └─────────────────────────────────────────────┘
                            ↓
    ┌─────────────────────────────────────────────┐
    │ Browser Toast Notification                  │
    │ ✅ Success / ❌ Error                       │
    │ Message form is reset                       │
    └─────────────────────────────────────────────┘
```

## 🚀 Cách Sử Dụng

### 1. **Mở Chi Tiết Lead**
- Vào **Leads** → Chọn Lead bất kỳ

### 2. **Tìm Component "Gửi tin nhắn WhatsApp"**
- Nằm ở **Left Panel** (bên trái)
- Dưới mục **Contact Person**

### 3. **Nhập Tin Nhắn & Gửi**
- Chọn **Số điện thoại** từ dropdown
- Nhập **Nội dung tin nhắn** (tối đa 160 ký tự hiển thị)
- Nhấn **Gửi** 
- Chờ phản hồi (loading state hiển thị)

### 4. **Xem Kết Quả**
- **✅ Thành công:** Tin nhắn được gửi, form reset
- **❌ Lỗi:** Hiển thị thông báo lỗi

## 🔧 Thông Tin Kỹ Thuật

### Validation Rules
```php
'message' => 'required|string|min:1|max:4096',
'contact_number' => 'required|string',
```

### Permissions
- Cần middleware `admin` để truy cập
- Người dùng phải có quyền xem Lead

### Activity Logging
- Mỗi tin nhắn được lưu lại dưới dạng Activity
- Có thể xem lịch sử gửi tin trong Lead

### Error Handling
- Validate input trước khi gửi
- Catch exceptions và log lỗi
- Return proper HTTP status codes (404, 422, 500)

## 📊 Databases References

### Tables Used
- `leads` - Thông tin Lead
- `persons` - Thông tin khách hàng (số điện thoại)
- `activities` - Lịch sử tin nhắn

### Fields
- `persons.contact_numbers` - JSON array chứa danh sách số điện thoại
- `activities.description` - Nội dung tin nhắn được gửi

## ⚙️ Cấu Hình WhatsApp API

### Environment Variables (`.env`)
```env
WHATSAPP_API_URL=https://graph.facebook.com/v22.0
WHATSAPP_PHONE_NUMBER_ID=877394468793319
WHATSAPP_ACCESS_TOKEN=<YOUR_TOKEN_HERE>
```

### Message Retry Logic
- **Số lần retry:** 3 lần
- **Delay giữa retry:** 2 giây
- **Timeout:** 30 giây

## 📝 File Được Sửa Đổi

1. ✅ `packages/Webkul/Admin/src/Resources/views/leads/send-whatsapp-message.blade.php` - **NEW**
2. ✅ `packages/Webkul/Admin/src/Http/Controllers/Lead/LeadController.php` - Added `sendWhatsAppMessage()`
3. ✅ `packages/Webkul/Admin/src/Resources/lang/vi/app.php` - Added translations
4. ✅ `routes/web.php` - Added route
5. ✅ `packages/Webkul/Admin/src/Resources/views/leads/view.blade.php` - Added component include

## 🐛 Debugging & Logs

Để debug gửi tin nhắn:
```bash
# Xem logs
tail -f storage/logs/laravel.log

# Tìm tin nhắn WhatsApp
grep -i whatsapp storage/logs/laravel.log
```

## 🔐 Security Notes

- ✅ CSRF Token included trong form
- ✅ Admin middleware protection
- ✅ Input validation & sanitization
- ✅ Error messages không expose sensitive data

## 📈 Tương Lai

Có thể mở rộng thêm:
- [ ] Gửi tin nhắn template (có biến động)
- [ ] Batch gửi (multiple leads)
- [ ] Schedule tin nhắn (gửi lúc sau)
- [ ] Webhook validation
- [ ] Two-way messaging UI

---

**Tất cả các file đã được sửa đổi và cache đã được xóa. Hệ thống sẵn sàng sử dụng!** ✅
