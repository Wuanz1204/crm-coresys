<?php

namespace Webkul\Admin\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Models\WhatsAppMessage;
use App\Services\WhatsAppService;
use Webkul\Lead\Repositories\LeadRepository;
use Webkul\Activity\Repositories\ActivityRepository;

class WhatsAppController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected LeadRepository $leadRepository,
        protected ActivityRepository $activityRepository,
        protected WhatsAppService $whatsAppService
    ) {}

    /**
     * Reply to WhatsApp message from Lead view
     */
    public function reply($lead_id): JsonResponse
    {
        try {
            $message = request('message');
            $phone_number = request('phone_number');

            Log::info("[WhatsApp] Reply request - Lead ID: {$lead_id}, Message length: " . strlen($message));

            // Validate input
            $validator = Validator::make(request()->all(), [
                'message' => 'required|string|min:1|max:4096',
                'phone_number' => 'required|string',
            ]);

            if ($validator->fails()) {
                Log::warning("[WhatsApp] Validation failed: " . json_encode($validator->errors()->all()));
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first(),
                ], 422);
            }

            // Find lead
            $lead = $this->leadRepository->find($lead_id);

            if (!$lead) {
                Log::error("[WhatsApp] Lead not found: {$lead_id}");
                return response()->json([
                    'success' => false,
                    'message' => 'Lead không tìm thấy',
                ], 404);
            }

            // Get phone number from form (user selected from dropdown)
            $phoneNumber = $phone_number;
            if (empty($phoneNumber)) {
                Log::warning("[WhatsApp] No phone number provided");
                return response()->json([
                    'success' => false,
                    'message' => 'Vui lòng chọn số điện thoại',
                ], 422);
            }

            Log::info("[WhatsApp] Sending message to {$phoneNumber}: {$message}");

            // Send via WhatsApp Service
            $result = $this->whatsAppService->sendTextMessage($phoneNumber, $message);

            if ($result['success'] ?? false) {
                Log::info("[WhatsApp] Message sent successfully. Message ID: " . ($result['message_id'] ?? 'N/A'));

                // Save to database
                try {
                    $savedMessage = WhatsAppMessage::create([
                        'lead_id' => $lead->id,
                        'person_id' => $lead->person_id,
                        'message' => $message,
                        'direction' => 'outgoing',
                        'phone_number' => $phoneNumber,
                        'message_id' => $result['message_id'] ?? null,
                        'status' => 'sent',
                        'user_id' => auth()->id(),
                    ]);

                    Log::info("[WhatsApp] Message saved to database. ID: " . $savedMessage->id);

                    // Create activity
                    try {
                        $activity = $this->activityRepository->create([
                            'title' => 'WhatsApp Message Sent',
                            'type' => 'whatsapp',
                            'comment' => "📤 Tin nhắn: {$message}",
                            'user_id' => auth()->id() ?? 1,
                            'is_done' => 1,
                        ]);

                        if ($activity) {
                            // Note: attach() methods work but IDE may show false errors
                            // These relationships ARE defined in Activity model
                            if (method_exists($activity, 'leads')) {
                                $activity->leads()->syncWithoutDetaching([$lead->id]);
                            }
                            if (method_exists($activity, 'persons')) {
                                $activity->persons()->syncWithoutDetaching([$lead->person_id]);
                            }
                        }
                    } catch (\Exception $e) {
                        Log::warning("[WhatsApp] Could not create activity: " . $e->getMessage());
                    }

                    return response()->json([
                        'success' => true,
                        'message' => 'Tin nhắn đã gửi thành công',
                        'saved_message' => [
                            'id' => $savedMessage->id,
                            'message' => $savedMessage->message,
                            'direction' => $savedMessage->direction,
                            'created_at' => $savedMessage->created_at->format('H:i:s d/m/Y'),
                        ],
                    ]);
                } catch (\Exception $e) {
                    Log::error("[WhatsApp] Error saving message: " . $e->getMessage());
                    
                    return response()->json([
                        'success' => true,
                        'message' => 'Tin nhắn đã gửi nhưng không lưu được vào database: ' . $e->getMessage(),
                    ]);
                }
            }

            $errorMsg = $result['message'] ?? 'Lỗi không rõ';
            Log::error("[WhatsApp] Failed to send message: {$errorMsg}");

            return response()->json([
                'success' => false,
                'message' => 'Lỗi gửi tin: ' . $errorMsg,
            ], 400);

        } catch (\Exception $e) {
            Log::error('[WhatsApp] Error in reply: ' . $e->getMessage());
            Log::error('[WhatsApp] Trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Lỗi: ' . $e->getMessage(),
            ], 500);
        }
    }
}
