<x-admin::layouts>
    <x-slot:title>
        @lang('admin::app.leads.view.title', ['title' => $lead->title])
    </x-slot>

    <!-- Content -->
    <div class="relative flex gap-4 max-lg:flex-wrap">
        <!-- Left Panel -->
        {!! view_render_event('admin.leads.view.left.before', ['lead' => $lead]) !!}

        <div
            class="max-lg:min-w-full max-lg:max-w-full [&>div:last-child]:border-b-0 lg:sticky lg:top-[73px] flex min-w-[394px] max-w-[394px] flex-col self-start rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <!-- Lead Information -->
            <div class="flex w-full flex-col gap-2 border-b border-gray-200 p-4 dark:border-gray-800">
                <!-- Breadcrumb's -->
                <div class="flex items-center justify-between">
                    <x-admin::breadcrumbs name="leads.view" :entity="$lead" />
                </div>

                <div class="mb-2">
                    @if (($days = $lead->rotten_days) > 0)
                        @php
                            $lead->tags->prepend([
                                'name' =>
                                    '<span class="icon-rotten text-base"></span>' .
                                    trans('admin::app.leads.view.rotten-days', ['days' => $days]),
                                'color' => '#FEE2E2',
                            ]);
                        @endphp
                    @endif

                    {!! view_render_event('admin.leads.view.tags.before', ['lead' => $lead]) !!}

                    <!-- Tags -->
                    <x-admin::tags :attach-endpoint="route('admin.leads.tags.attach', $lead->id)" :detach-endpoint="route('admin.leads.tags.detach', $lead->id)" :added-tags="$lead->tags" />

                    {!! view_render_event('admin.leads.view.tags.after', ['lead' => $lead]) !!}
                </div>


                {!! view_render_event('admin.leads.view.title.before', ['lead' => $lead]) !!}

                <!-- Title -->
                <h1 class="text-lg font-bold dark:text-white">
                    {{ $lead->title }}
                </h1>

                {!! view_render_event('admin.leads.view.title.after', ['lead' => $lead]) !!}

                <!-- Activity Actions -->
                <div class="flex flex-wrap gap-2">
                    {!! view_render_event('admin.leads.view.actions.before', ['lead' => $lead]) !!}

                    @if (bouncer()->hasPermission('mail.compose'))
                        <!-- Mail Activity Action -->
                        <x-admin::activities.actions.mail :entity="$lead" entity-control-name="lead_id" />
                    @endif

                    @if (bouncer()->hasPermission('activities.create'))
                        <!-- File Activity Action -->
                        <x-admin::activities.actions.file :entity="$lead" entity-control-name="lead_id" />

                        <!-- Note Activity Action -->
                        <x-admin::activities.actions.note :entity="$lead" entity-control-name="lead_id" />

                        <!-- Activity Action -->
                        <x-admin::activities.actions.activity :entity="$lead" entity-control-name="lead_id" />
                    @endif

                    {!! view_render_event('admin.leads.view.actions.after', ['lead' => $lead]) !!}
                </div>
            </div>

            <!-- Lead Attributes -->
            @include ('admin::leads.view.attributes')

            <!-- Contact Person -->
            @include ('admin::leads.view.person')

            <!-- Send WhatsApp Message -->
            @include ('admin::leads.send-whatsapp-message')
        </div>

        {!! view_render_event('admin.leads.view.left.after', ['lead' => $lead]) !!}

        {!! view_render_event('admin.leads.view.right.before', ['lead' => $lead]) !!}

        <!-- Right Panel -->
        <div class="flex w-full flex-col gap-4 rounded-lg">
            @include ('admin::leads.view.stages')

            {!! view_render_event('admin.leads.view.activities.before', ['lead' => $lead]) !!}

            {{-- 
                🔴 SỬA ĐỔI: Thêm tab WhatsApp vào danh sách extra-types 
            --}}
            <x-admin::activities :endpoint="route('admin.leads.activities.index', $lead->id)" :email-detach-endpoint="route('admin.leads.emails.detach', $lead->id)" :activeType="request()->query('from') === 'quotes' ? 'quotes' : 'all'" :extra-types="[
                ['name' => 'whatsapp', 'label' => 'WhatsApp Chat'],
                ['name' => 'description', 'label' => trans('admin::app.leads.view.tabs.description')],
                ['name' => 'products', 'label' => trans('admin::app.leads.view.tabs.products')],
                ['name' => 'quotes', 'label' => trans('admin::app.leads.view.tabs.quotes')],
            ]">
                <x-slot:whatsapp>
                    <div class="bg-white dark:bg-gray-900 rounded-b-lg border-t border-gray-200 dark:border-gray-800">

                        {{-- KHU VỰC HIỂN THỊ LỊCH SỬ CHAT --}}
                        <div class="chat-history flex flex-col gap-3 p-4 h-[400px] overflow-y-auto bg-gray-50 dark:bg-gray-950"
                            id="chat-scroll-area">
                            @php
                                // Lọc lấy các activity là whatsapp và sắp xếp cũ nhất lên đầu
                                $whatsappLogs = $lead->activities->where('type', 'whatsapp')->sortBy('created_at');
                            @endphp

                            @if ($whatsappLogs->isEmpty())
                                <div class="text-center text-gray-400 italic mt-10">Chưa có tin nhắn nào.</div>
                            @else
                                @foreach ($whatsappLogs as $log)
                                    @php
                                        // Logic phân biệt tin nhắn ĐẾN và ĐI dựa vào tiêu đề chúng ta đã lưu trong Controller
                                        // 'Tin nhắn WhatsApp đến' -> Khách hàng (Bên trái)
                                        // 'Gửi WhatsApp (Thủ công)' -> Sale (Bên phải)
                                        $isIncoming = str_contains($log->title, 'đến');
                                    @endphp

                                    <div class="flex flex-col {{ $isIncoming ? 'items-start' : 'items-end' }}">

                                        <span class="text-xs text-gray-500 mb-1 px-1">
                                            {{ $isIncoming ? 'Khách hàng' : $log->user->name ?? 'Bạn' }}
                                        </span>

                                        <div
                                            class="max-w-[80%] rounded-lg px-4 py-2 text-sm shadow-sm 
                            {{ $isIncoming
                                ? 'bg-white text-gray-800 border border-gray-200 rounded-tl-none'
                                : 'bg-blue-600 text-white rounded-tr-none' }}">
                                            {{ $log->comment }}
                                        </div>

                                        <span class="text-[10px] text-gray-400 mt-1 px-1">
                                            {{ $log->created_at->format('H:i d/m/Y') }}
                                        </span>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        {{-- KHU VỰC NHẬP TIN NHẮN --}}
                        <div class="p-4 bg-white dark:bg-gray-900 border-t border-gray-200 dark:border-gray-800">
                            <div id="whatsapp-status" class="mb-2 text-sm font-medium h-5"></div>

                            <form id="whatsapp-reply-form" class="flex flex-col gap-3">
                                @csrf
                                <input type="hidden" name="lead_id" value="{{ $lead->id }}">

                                <div class="relative">
                                    <textarea
                                        class="w-full rounded-md border border-gray-300 pl-3 pr-12 py-3 text-sm text-gray-600 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 shadow-sm"
                                        id="whatsapp-message" name="message" rows="2" placeholder="Nhập tin nhắn..."
                                        onkeydown="if(event.keyCode==13 && !event.shiftKey) { event.preventDefault(); sendWhatsApp(); }"></textarea>

                                    <button type="button" onclick="sendWhatsApp()"
                                        class="absolute right-2 bottom-2 p-2 text-blue-600 hover:text-blue-800 transition-colors"
                                        title="Gửi tin nhắn (Enter)">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                            class="w-6 h-6">
                                            <path
                                                d="M3.478 2.405a.75.75 0 00-.926.94l2.432 7.905H13.5a.75.75 0 010 1.5H4.984l-2.432 7.905a.75.75 0 00.926.94 60.519 60.519 0 0018.445-8.986.75.75 0 000-1.218A60.517 60.517 0 003.478 2.405z" />
                                        </svg>
                                    </button>
                                </div>
                            </form>
                        </div>

                        <script>
                            // Tự động cuộn xuống cuối đoạn chat khi tải trang
                            document.addEventListener("DOMContentLoaded", function() {
                                var chatArea = document.getElementById("chat-scroll-area");
                                if (chatArea) {
                                    chatArea.scrollTop = chatArea.scrollHeight;
                                }
                            });

                            function sendWhatsApp() {
                                let messageField = document.getElementById('whatsapp-message');
                                let message = messageField.value;
                                let leadId = {{ $lead->id }};
                                let csrf = document.querySelector('input[name="_token"]').value;
                                let statusDiv = document.getElementById('whatsapp-status');

                                if (!message.trim()) return;

                                // Hiệu ứng UX: Disable nút và hiện đang gửi
                                messageField.disabled = true;
                                statusDiv.innerHTML =
                                    '<span class="text-blue-500 flex items-center gap-1"><span class="animate-spin h-3 w-3 border-2 border-blue-500 border-t-transparent rounded-full"></span> Đang gửi...</span>';

                                fetch(`/admin/leads/${leadId}/whatsapp-reply`, {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': csrf,
                                            'Accept': 'application/json'
                                        },
                                        body: JSON.stringify({
                                            message: message,
                                            phone_number: document.querySelector('select[name="phone_number"]')?.value || ''
                                        })
                                    })
                                    .then(response => response.json())
                                    .then(data => {
                                        messageField.disabled = false;
                                        messageField.focus();

                                        if (data.success) {
                                            statusDiv.innerHTML = '';
                                            messageField.value = '';

                                            // Append tin nhắn mới vào chat luôn để ko cần reload (UX tốt hơn)
                                            let chatArea = document.getElementById("chat-scroll-area");
                                            let now = new Date();
                                            let timeString = now.getHours() + ":" + String(now.getMinutes()).padStart(2, '0') + " " + now
                                                .getDate() + "/" + (now.getMonth() + 1) + "/" + now.getFullYear();

                                            let newBubble = `
                            <div class="flex flex-col items-end">
                                <span class="text-xs text-gray-500 mb-1 px-1">Bạn (Vừa xong)</span>
                                <div class="max-w-[80%] rounded-lg px-4 py-2 text-sm shadow-sm bg-blue-600 text-white rounded-tr-none">
                                    ${message.replace(/\n/g, '<br>')}
                                </div>
                                <span class="text-[10px] text-gray-400 mt-1 px-1">${timeString}</span>
                            </div>
                        `;

                                            chatArea.insertAdjacentHTML('beforeend', newBubble);
                                            chatArea.scrollTop = chatArea.scrollHeight;

                                            // Reload ngầm sau 2s để đồng bộ activity ID chuẩn từ server
                                            // setTimeout(() => location.reload(), 2000); 
                                        } else {
                                            statusDiv.innerHTML = '<span class="text-red-600">❌ ' + (data.message || 'Lỗi gửi tin') +
                                                '</span>';
                                        }
                                    })
                                    .catch(error => {
                                        messageField.disabled = false;
                                        console.error('Error:', error);
                                        statusDiv.innerHTML = '<span class="text-red-600">❌ Lỗi kết nối.</span>';
                                    });
                            }
                        </script>
                    </div>
                </x-slot:whatsapp>

                <x-slot:products>
                    @include ('admin::leads.view.products')
                </x-slot:products>

                <x-slot:quotes>
                    @include ('admin::leads.view.quotes')
                </x-slot:quotes>

                <x-slot:description>
                    <div class="p-4 dark:text-white">
                        {{ $lead->description }}
                    </div>
                </x-slot:description>
            </x-admin::activities>

            {!! view_render_event('admin.leads.view.activities.after', ['lead' => $lead]) !!}
        </div>

        {!! view_render_event('admin.leads.view.right.after', ['lead' => $lead]) !!}
    </div>
</x-admin::layouts>
