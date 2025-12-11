<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Webkul\Lead\Repositories\LeadRepository;
use Webkul\Contact\Repositories\PersonRepository;
use Webkul\Activity\Repositories\ActivityRepository;

class WhatsAppController extends Controller
{
    protected $leadRepository;
    protected $personRepository;
    protected $activityRepository;

    // Mã bảo mật webhook (phải khớp với mã bạn điền trên Facebook)
    protected $verifyToken = 'krayin_crm_secret_123'; 

    /**
     * Gộp tất cả Repository vào 1 hàm khởi tạo duy nhất
     */
    public function __construct(
        LeadRepository $leadRepository,
        PersonRepository $personRepository,
        ActivityRepository $activityRepository
    )
    {
        $this->leadRepository = $leadRepository;
        $this->personRepository = $personRepository;
        $this->activityRepository = $activityRepository;
    }

    // ==========================================
    // WEBHOOK UNIFIED (GET hoặc POST)
    // ==========================================
    public function verifyWebhookOrHandle(Request $request)
    {
        // Nếu là GET request → Xác minh webhook
        if ($request->isMethod('GET')) {
            return $this->verifyWebhook($request);
        }
        
        // Nếu là POST request → Xử lý tin nhắn đến
        return $this->handleIncomingMessage($request);
    }

    // ==========================================
    // 1. XÁC MINH WEBHOOK (GET)
    // ==========================================
    public function verifyWebhook(Request $request)
    {
        $mode = $request->query('hub_mode');
        $token = $request->query('hub_verify_token');
        $challenge = $request->query('hub_challenge');

        Log::info("[WEBHOOK] Verification request received");
        Log::info("[WEBHOOK] Mode: {$mode}");
        Log::info("[WEBHOOK] Token received: {$token}");
        Log::info("[WEBHOOK] Expected token: {$this->verifyToken}");
        Log::info("[WEBHOOK] Challenge: {$challenge}");

        if ($mode && $token) {
            if ($mode === 'subscribe' && $token === $this->verifyToken) {
                Log::info("[WEBHOOK] ✅ Verification SUCCESS - Returning challenge");
                return response($challenge, 200)->header('Content-Type', 'text/plain');
            }
        }

        Log::error("[WEBHOOK] ❌ Verification FAILED - Returning 403 Forbidden");
        return response('Forbidden', 403);
    }

    // ==========================================
    // 2. NHẬN TIN NHẮN TỪ KHÁCH (POST)
    // ==========================================
    public function handleIncomingMessage(Request $request)
    {
        // Log dữ liệu để debug
        Log::info('WhatsApp Webhook:', $request->all());

        $data = $request->all();

        // Kiểm tra xem có tin nhắn không
        if (isset($data['entry'][0]['changes'][0]['value']['messages'][0])) {
            $messageData = $data['entry'][0]['changes'][0]['value']['messages'][0];
            $phoneFrom = $messageData['from']; // Số điện thoại người gửi
            $textBody = $messageData['text']['body'] ?? '[Không phải dạng text]';
            
            // Xử lý logic tìm khách hàng
            // Ví dụ: Số từ Meta là 8433... ta tìm trong DB số có chứa chuỗi đó
            $person = $this->personRepository
                ->where('contact_numbers', 'like', '%' . $phoneFrom . '%')
                ->first();

            if ($person) {
                Log::info("Found Person ID: " . $person->id);

                // Tìm Lead mới nhất của khách này để gắn activity
                $lead = $person->leads()->latest()->first();
                
                // Tạo Activity lưu tin nhắn
                $activity = $this->activityRepository->create([
                    'title'          => 'Tin nhắn WhatsApp đến', // Tiêu đề này dùng để phân biệt tin đến/đi ở giao diện
                    'type'           => 'whatsapp',
                    'comment'        => $textBody,
                    'user_id'        => $lead ? $lead->user_id : 1, // Gán cho sale phụ trách
                    'is_done'        => 1,
                ]);

                // Gắn quan hệ
                if ($lead) {
                    $activity->leads()->attach($lead->id);
                }
                $activity->persons()->attach($person->id);

                Log::info("Saved Incoming Message to Activity ID: " . $activity->id);
            } else {
                Log::warning("Cannot find person with phone: " . $phoneFrom);
            }
        }

        return response('EVENT_RECEIVED', 200);
    }

    // ==========================================
    // 3. GỬI TIN NHẮN CHO LEAD (từ CRM)
    // ==========================================
    public function sendToLead($leadId)
    {
        // 1. Tìm thông tin Lead
        $lead = $this->leadRepository->find($leadId);

        if (!$lead) {
            return back()->with('error', 'Không tìm thấy khách hàng này.');
        }

        // 2. Lấy số điện thoại
        $phoneModel = $lead->person->contact_numbers->first();
        
        if (!$phoneModel || empty($phoneModel->value)) {
            return back()->with('error', 'Khách hàng này chưa có số điện thoại.');
        }

        $rawPhone = $phoneModel->value;

        // 3. Xử lý định dạng số điện thoại
        $phone = preg_replace('/[^0-9]/', '', $rawPhone);
        if (substr($phone, 0, 1) == '0') {
            $phone = '84' . substr($phone, 1);
        }

        // 4. Gửi API
        $url = env('WHATSAPP_API_URL') . '/' . env('WHATSAPP_PHONE_NUMBER_ID') . '/messages';
        $token = env('WHATSAPP_ACCESS_TOKEN');

        $response = Http::withoutVerifying()
            ->withToken($token)
            ->withHeaders(['Content-Type' => 'application/json'])
            ->post($url, [
                'messaging_product' => 'whatsapp',
                'to'                => $phone,
                'type'              => 'text',
                'text'              => [
                    'body' => 'Xin chào! Chúng tôi rất vui được hỗ trợ bạn.'
                ]
            ]);

        if ($response->successful()) {
            return back()->with('success', 'Đã gửi WhatsApp thành công tới: ' . $phone);
        }

        return back()->with('error', 'Lỗi gửi tin: ' . $response->body());
    }
}