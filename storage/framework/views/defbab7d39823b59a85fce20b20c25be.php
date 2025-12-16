<?php if (isset($component)) { $__componentOriginal8001c520f4b7dcb40a16cd3b411856d1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8001c520f4b7dcb40a16cd3b411856d1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'admin::components.layouts.index','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('admin::layouts'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('title', null, []); ?> 
        <?php echo app('translator')->get('admin::app.leads.chat.title'); ?>
     <?php $__env->endSlot(); ?>

    <!-- Content -->
    <div class="relative flex gap-4 max-lg:flex-wrap">
        <!-- Left Panel -->
        <div
            class="max-lg:min-w-full max-lg:max-w-full [&>div:last-child]:border-b-0 lg:sticky lg:top-[73px] flex min-w-[394px] max-w-[394px] flex-col self-start rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <!-- Lead Information -->
            <div class="flex w-full flex-col gap-2 border-b border-gray-200 p-4 dark:border-gray-800">
                <!-- Breadcrumb's -->
                <div class="flex items-center justify-between">
                    <?php if (isset($component)) { $__componentOriginal477735b45b070062c5df1d72c43d48f5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal477735b45b070062c5df1d72c43d48f5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'admin::components.breadcrumbs.index','data' => ['name' => 'admin.leads.chat.index','entity' => $lead]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('admin::breadcrumbs'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'admin.leads.chat.index','entity' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($lead)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal477735b45b070062c5df1d72c43d48f5)): ?>
<?php $attributes = $__attributesOriginal477735b45b070062c5df1d72c43d48f5; ?>
<?php unset($__attributesOriginal477735b45b070062c5df1d72c43d48f5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal477735b45b070062c5df1d72c43d48f5)): ?>
<?php $component = $__componentOriginal477735b45b070062c5df1d72c43d48f5; ?>
<?php unset($__componentOriginal477735b45b070062c5df1d72c43d48f5); ?>
<?php endif; ?>
                </div>

                <!-- Title -->
                <h1 class="text-lg font-bold dark:text-white">
                    <?php echo e($lead->title); ?>

                </h1>
            </div>

            <!-- Lead Attributes -->
            <?php echo $__env->make('admin::leads.view.attributes', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <!-- Contact Person -->
            <?php echo $__env->make('admin::leads.view.person', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>

        <!-- Right Panel - WhatsApp Chat (Pure Blade, no Vue component) -->
        <div class="flex w-full flex-col gap-4 rounded-lg">
            <div class="w-full rounded-md border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
                
                <div class="flex gap-2 overflow-x-auto border-b border-gray-200 dark:border-gray-800">
                    <div
                        class="cursor-pointer px-3 py-2.5 text-sm font-medium border-brandColor border-b-2 text-brandColor">
                        💬 WhatsApp Chat
                    </div>
                </div>

                
                <div class="bg-white dark:bg-gray-900 rounded-b-lg">

                    
                    <div class="chat-history flex flex-col gap-3 p-4 max-h-[65vh] overflow-y-auto bg-gray-50 dark:bg-gray-950"
                        id="chat-scroll-area">
                        <?php
                            // Lọc lấy các activity là whatsapp và sắp xếp cũ nhất lên đầu
                            $whatsappLogs = $lead->activities->where('type', 'whatsapp')->sortBy('created_at');
                            // Debug: Log số lượng tin nhắn
                            \Log::info('[DEBUG Chat] Total WhatsApp activities: ' . $whatsappLogs->count());
                            \Log::info('[DEBUG Chat] Activities types: ' . $lead->activities->pluck('type')->toJson());
                        ?>

                        <?php if($whatsappLogs->isEmpty()): ?>
                            <div class="text-center text-gray-400 italic mt-10">
                                Chưa có tin nhắn nào.
                                
                                <div class="text-xs mt-2">
                                    (Tổng số activities: <?php echo e($lead->activities->count()); ?>)
                                </div>
                            </div>
                        <?php else: ?>
                            <?php $__currentLoopData = $whatsappLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // Logic phân biệt tin nhắn ĐẾN và ĐI
                                    // SỬA: Kiểm tra cả tiếng Việt và tiếng Anh để tránh lỗi encoding
                                    $isIncoming =
                                        str_contains($log->title, 'đến') ||
                                        str_contains(strtolower($log->title), 'incoming');

                                    // Parse media content
                                    $comment = $log->comment;
                                    $mediaHtml = '';
                                    $textContent = $comment;

                                    // Kiểm tra xem có media không
                                    // Hỗ trợ 2 dạng: 
                                    // 1. [MEDIA:type:url] hoặc [MEDIA:type:url:filename] - media từ khách gửi
                                    // 2. [MEDIA:type:uploaded:filename] - media mình gửi
                                    if (preg_match('/\[MEDIA:(\w+):([^\]]+)\]/', $comment, $matches)) {
                                        $mediaType = $matches[1];
                                        $mediaData = $matches[2];
                                        
                                        // Parse mediaData - xử lý đặc biệt cho URL có http:// hoặc https://
                                        $isUploaded = str_starts_with($mediaData, 'uploaded:');
                                        
                                        if ($isUploaded) {
                                            // Format: uploaded:filename
                                            $mediaUrl = 'uploaded';
                                            $filename = substr($mediaData, 9); // bỏ 'uploaded:'
                                        } elseif (str_starts_with($mediaData, 'http://') || str_starts_with($mediaData, 'https://')) {
                                            // Format: http://domain/storage/path hoặc http://domain/storage/path:filename
                                            // Tìm vị trí cuối cùng của : sau phần domain (nếu có filename)
                                            $mediaUrl = $mediaData;
                                            $filename = '';
                                            
                                            // Kiểm tra xem có filename sau URL không (format: url:filename)
                                            // Filename thường không chứa / nên tìm : sau / cuối cùng
                                            $lastSlash = strrpos($mediaData, '/');
                                            if ($lastSlash !== false) {
                                                $afterSlash = substr($mediaData, $lastSlash + 1);
                                                $colonPos = strpos($afterSlash, ':');
                                                if ($colonPos !== false) {
                                                    $mediaUrl = substr($mediaData, 0, $lastSlash + 1 + $colonPos);
                                                    $filename = substr($afterSlash, $colonPos + 1);
                                                }
                                            }
                                        } elseif (str_starts_with($mediaData, '/storage/')) {
                                            // Format: /storage/path hoặc /storage/path:filename
                                            $colonPos = strpos($mediaData, ':', 9); // tìm : sau /storage/
                                            if ($colonPos !== false) {
                                                $mediaUrl = substr($mediaData, 0, $colonPos);
                                                $filename = substr($mediaData, $colonPos + 1);
                                            } else {
                                                $mediaUrl = $mediaData;
                                                $filename = '';
                                            }
                                        } else {
                                            // Format cũ: url:filename (không có http://)
                                            $parts = explode(':', $mediaData, 2);
                                            $mediaUrl = $parts[0];
                                            $filename = $parts[1] ?? '';
                                        }

                                        $textContent = trim(preg_replace('/\[MEDIA:[^\]]+\]/', '', $comment));
                                        
                                        // Normalize URL - chuyển từ absolute URL sang relative path
                                        // Ví dụ: http://base_crm1.0.app/storage/... -> /storage/...
                                        if (!$isUploaded && str_contains($mediaUrl, '/storage/')) {
                                            $mediaUrl = '/storage/' . explode('/storage/', $mediaUrl, 2)[1];
                                        }
                                        
                                        if ($isUploaded) {
                                            // Uploaded media - hiển thị dạng placeholder
                                            $displayName = $filename ?: 'File đã gửi';
                                            switch ($mediaType) {
                                                case 'image':
                                                    $mediaHtml = '<div class="flex items-center gap-2 p-2 bg-green-100 dark:bg-green-800 rounded-lg mb-2"><span>🖼️</span><span class="text-sm">' . e($displayName) . ' (Đã gửi)</span></div>';
                                                    break;
                                                case 'video':
                                                    $mediaHtml = '<div class="flex items-center gap-2 p-2 bg-green-100 dark:bg-green-800 rounded-lg mb-2"><span>🎬</span><span class="text-sm">' . e($displayName) . ' (Đã gửi)</span></div>';
                                                    break;
                                                case 'audio':
                                                    $mediaHtml = '<div class="flex items-center gap-2 p-2 bg-green-100 dark:bg-green-800 rounded-lg mb-2"><span>🎵</span><span class="text-sm">' . e($displayName) . ' (Đã gửi)</span></div>';
                                                    break;
                                                case 'sticker':
                                                    $mediaHtml = '<div class="flex items-center gap-2 p-2 bg-green-100 dark:bg-green-800 rounded-lg mb-2"><span>😊</span><span class="text-sm">Sticker (Đã gửi)</span></div>';
                                                    break;
                                                case 'document':
                                                default:
                                                    $mediaHtml = '<div class="flex items-center gap-2 p-2 bg-green-100 dark:bg-green-800 rounded-lg mb-2"><span>📎</span><span class="text-sm">' . e($displayName) . ' (Đã gửi)</span></div>';
                                                    break;
                                            }
                                        } else {
                                            // Downloaded media - hiển thị với URL
                                            $audioType = 'audio/mpeg';
                                            if (str_ends_with($mediaUrl, '.ogg')) {
                                                $audioType = 'audio/ogg';
                                            } elseif (str_ends_with($mediaUrl, '.m4a')) {
                                                $audioType = 'audio/mp4';
                                            }

                                            switch ($mediaType) {
                                                case 'image':
                                                case 'sticker':
                                                    $mediaHtml =
                                                        '<a href="' .
                                                        $mediaUrl .
                                                        '" target="_blank" class="block mb-2"><img src="' .
                                                        $mediaUrl .
                                                        '" alt="Hình ảnh" class="max-w-full rounded-lg max-h-48 object-cover hover:opacity-90 transition-opacity" loading="lazy" onerror="this.parentElement.innerHTML=\'🖼️ [Không tải được ảnh]\'"></a>';
                                                    break;
                                                case 'video':
                                                    $mediaHtml =
                                                        '<video controls class="max-w-full rounded-lg max-h-48 mb-2" preload="metadata"><source src="' .
                                                        $mediaUrl .
                                                        '" type="video/mp4">Video không hỗ trợ</video>';
                                                    break;
                                                case 'audio':
                                                    $mediaHtml =
                                                        '<div class="flex items-center gap-2 mb-2 p-2 bg-gray-100 dark:bg-gray-700 rounded-lg"><span class="text-lg">🎵</span><audio controls class="flex-1 h-10" preload="metadata"><source src="' .
                                                        $mediaUrl .
                                                        '" type="' .
                                                        $audioType .
                                                        '">Audio không hỗ trợ</audio></div>';
                                                    break;
                                                case 'document':
                                                    $displayName = $filename ?: 'Tài liệu';
                                                    $mediaHtml =
                                                        '<a href="' .
                                                        $mediaUrl .
                                                        '" target="_blank" download class="flex items-center gap-2 p-2 bg-gray-100 dark:bg-gray-700 rounded-lg mb-2 hover:bg-gray-200 transition-colors"><span>📎</span><span class="text-sm underline">' .
                                                        e($displayName) .
                                                        '</span></a>';
                                                    break;
                                                case 'location':
                                                    $coords = explode(',', $mediaUrl);
                                                    $lat = $coords[0] ?? '';
                                                    $lng = $coords[1] ?? '';
                                                    $mapUrl = "https://www.google.com/maps?q={$lat},{$lng}";
                                                    $mediaHtml =
                                                        '<a href="' .
                                                        $mapUrl .
                                                        '" target="_blank" class="flex items-center gap-2 p-2 bg-gray-100 dark:bg-gray-700 rounded-lg mb-2 hover:bg-gray-200 transition-colors"><span>📍</span><span class="text-sm underline">Xem vị trí</span></a>';
                                                    break;
                                            }
                                        }
                                    }

                                    $isPinned = $log->is_pinned ?? false;
                                    $isStarred = $log->is_starred ?? false;
                                ?>

                                <div class="flex flex-col <?php echo e($isIncoming ? 'items-start' : 'items-end'); ?>"
                                    data-message-id="<?php echo e($log->id); ?>">
                                    <span class="text-xs text-gray-500 mb-1 px-1 flex items-center gap-1">
                                        <?php if($isPinned): ?>
                                            <span title="Đã ghim">📌</span>
                                        <?php endif; ?>
                                        <?php if($isStarred): ?>
                                            <span title="Đã gắn sao">⭐</span>
                                        <?php endif; ?>
                                        <?php echo e($isIncoming ? 'Khách hàng' : $log->user->name ?? 'Bạn'); ?>

                                    </span>

                                    <div
                                        class="relative flex items-start gap-1 <?php echo e($isIncoming ? '' : 'flex-row-reverse'); ?>">
                                        
                                        <div
                                            class="max-w-[75%] rounded-lg px-4 py-2 text-sm shadow-sm 
                                            <?php echo e($isIncoming
                                                ? 'bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-100 border border-gray-200 dark:border-gray-700 rounded-tl-none'
                                                : 'bg-blue-600 text-white rounded-tr-none'); ?>">
                                            <?php if($mediaHtml): ?>
                                                <?php echo $mediaHtml; ?>

                                            <?php endif; ?>
                                            <?php if($textContent): ?>
                                                <span class="whitespace-pre-wrap"><?php echo e($textContent); ?></span>
                                            <?php endif; ?>
                                        </div>

                                        
                                        <div class="flex-shrink-0 relative">
                                            <button type="button" onclick="toggleMessageMenu(<?php echo e($log->id); ?>)"
                                                class="p-1 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 rounded hover:bg-gray-100 dark:hover:bg-gray-700"
                                                title="Tùy chọn">
                                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                                    <path
                                                        d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
                                                </svg>
                                            </button>

                                            
                                            <div id="menu-<?php echo e($log->id); ?>"
                                                class="hidden absolute <?php echo e($isIncoming ? 'left-0' : 'right-0'); ?> top-full mt-1 w-40 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 z-50">
                                                <button onclick="copyMessage(<?php echo e($log->id); ?>)"
                                                    class="w-full px-3 py-2 text-left text-sm hover:bg-gray-100 dark:hover:bg-gray-700 flex items-center gap-2 rounded-t-lg">
                                                    <span>📋</span> Sao chép
                                                </button>
                                                <button onclick="togglePin(<?php echo e($log->id); ?>)"
                                                    class="w-full px-3 py-2 text-left text-sm hover:bg-gray-100 dark:hover:bg-gray-700 flex items-center gap-2">
                                                    <span>📌</span> <?php echo e($isPinned ? 'Bỏ ghim' : 'Ghim'); ?>

                                                </button>
                                                <button onclick="toggleStar(<?php echo e($log->id); ?>)"
                                                    class="w-full px-3 py-2 text-left text-sm hover:bg-gray-100 dark:hover:bg-gray-700 flex items-center gap-2">
                                                    <span>⭐</span> <?php echo e($isStarred ? 'Bỏ sao' : 'Gắn sao'); ?>

                                                </button>
                                                <button onclick="showMessageInfo(<?php echo e($log->id); ?>)"
                                                    class="w-full px-3 py-2 text-left text-sm hover:bg-gray-100 dark:hover:bg-gray-700 flex items-center gap-2">
                                                    <span>ℹ️</span> Thông tin
                                                </button>
                                                <button onclick="showForwardModal(<?php echo e($log->id); ?>)"
                                                    class="w-full px-3 py-2 text-left text-sm hover:bg-gray-100 dark:hover:bg-gray-700 flex items-center gap-2">
                                                    <span>↪️</span> Chuyển tiếp
                                                </button>
                                                <button onclick="deleteMessage(<?php echo e($log->id); ?>)"
                                                    class="w-full px-3 py-2 text-left text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 flex items-center gap-2 rounded-b-lg">
                                                    <span>🗑️</span> Xóa
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <span class="text-[10px] text-gray-400 mt-1 px-1">
                                        <?php echo e($log->created_at->format('H:i d/m/Y')); ?>

                                    </span>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                    </div>

                    
                    <div class="p-4 bg-white dark:bg-gray-900 border-t border-gray-200 dark:border-gray-800">
                        <div id="whatsapp-status" class="mb-2 text-sm font-medium h-5"></div>

                        
                        <div id="file-preview"
                            class="hidden mb-3 p-3 bg-gray-100 dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <span id="file-name"
                                        class="text-sm text-gray-700 dark:text-gray-300 truncate max-w-[200px]"></span>
                                    <span id="file-size" class="text-xs text-gray-500"></span>
                                </div>
                                <button type="button" onclick="clearSelectedFile()"
                                    class="text-gray-500 hover:text-red-500 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <form id="whatsapp-reply-form" class="flex flex-col gap-3" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="lead_id" value="<?php echo e($lead->id); ?>">

                            
                            <input type="file" id="whatsapp-file" name="file" class="hidden"
                                accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv,.xml,.odt,.ods,.odp,.rtf,.tex,.zip,.rar,.7z,.tar,.gz,.jpg,.jpeg,.png,.gif,.webp,.mp4,.avi,.mov,.3gp,.mkv,.mp3,.wav,.ogg,.aac,.m4a,.amr"
                                onchange="handleFileSelect(this)">

                            <div class="relative flex items-end gap-2">
                                
                                <button type="button" onclick="document.getElementById('whatsapp-file').click()"
                                    class="p-2 text-gray-500 hover:text-blue-600 transition-colors rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800"
                                    title="Đính kèm file">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                    </svg>
                                </button>

                                <textarea name="message" id="whatsapp-message" rows="1"
                                    class="flex-1 resize-none rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:text-white"
                                    placeholder="Nhập tin nhắn hoặc đính kèm file... (Enter để gửi, Shift+Enter xuống dòng)"
                                    onkeydown="if(event.key==='Enter' && !event.shiftKey){event.preventDefault();sendWhatsApp();}"></textarea>

                                <button type="button" onclick="sendWhatsApp()"
                                    class="rounded-lg bg-blue-600 p-2 text-white hover:bg-blue-700 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                    </svg>
                                </button>
                            </div>
                        </form>

                        <p class="text-xs text-gray-400 mt-2">
                            📎 File: PDF, DOC, XLS, ZIP... | 🖼️ Ảnh: JPG, PNG | 🎬 Video: MP4, AVI | 🎵 Audio: MP3, WAV
                            (max 100MB)
                        </p>
                    </div>

                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            var chatArea = document.getElementById("chat-scroll-area");
                            if (chatArea) {
                                chatArea.scrollTop = chatArea.scrollHeight;
                            }
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>

    <?php if (! $__env->hasRenderedOnce('f2ef90ae-a123-4b96-b432-8ad9c3577c0a')): $__env->markAsRenderedOnce('f2ef90ae-a123-4b96-b432-8ad9c3577c0a');
$__env->startPush('scripts'); ?>
        <script>
            // Biến toàn cục để theo dõi tin nhắn cuối cùng
            window.lastMessageId = <?php echo e($lead->activities->where('type', 'whatsapp')->max('id') ?? 0); ?>;
            window.leadId = <?php echo e($lead->id); ?>;
            window.pollingInterval = null;
            window.selectedFile = null;

            // Function parse media content từ tag [MEDIA:type:url] hoặc [MEDIA:type:uploaded:filename]
            function parseMediaContent(comment) {
                if (!comment) return '';

                // Regex match [MEDIA:type:data] where data can be url or uploaded:filename
                const mediaRegex = /\[MEDIA:(\w+):([^\]]+)\]/;
                const match = comment.match(mediaRegex);

                if (!match) {
                    // Không có media, trả về text với line breaks
                    return escapeHtml(comment).replace(/\n/g, '<br>');
                }

                const mediaType = match[1];
                const mediaData = match[2];
                
                // Parse mediaData - xử lý đặc biệt cho URL có http:// hoặc https://
                let isUploaded = false;
                let mediaUrl = null;
                let filename = '';
                
                if (mediaData.startsWith('uploaded:')) {
                    // Format: uploaded:filename
                    isUploaded = true;
                    filename = mediaData.substring(9);
                } else if (mediaData.startsWith('http://') || mediaData.startsWith('https://')) {
                    // Format: http://domain/storage/path hoặc http://domain/storage/path:filename
                    mediaUrl = mediaData;
                    // Tìm : sau / cuối cùng (nếu có filename)
                    const lastSlash = mediaData.lastIndexOf('/');
                    if (lastSlash !== -1) {
                        const afterSlash = mediaData.substring(lastSlash + 1);
                        const colonPos = afterSlash.indexOf(':');
                        if (colonPos !== -1) {
                            mediaUrl = mediaData.substring(0, lastSlash + 1 + colonPos);
                            filename = afterSlash.substring(colonPos + 1);
                        }
                    }
                } else if (mediaData.startsWith('/storage/')) {
                    // Format: /storage/path hoặc /storage/path:filename
                    const colonPos = mediaData.indexOf(':', 9);
                    if (colonPos !== -1) {
                        mediaUrl = mediaData.substring(0, colonPos);
                        filename = mediaData.substring(colonPos + 1);
                    } else {
                        mediaUrl = mediaData;
                    }
                } else {
                    // Format cũ: url:filename (không có http://)
                    const parts = mediaData.split(':');
                    mediaUrl = parts[0];
                    filename = parts.slice(1).join(':') || '';
                }
                
                // Normalize URL - chuyển từ absolute URL sang relative path
                // Ví dụ: http://base_crm1.0.app/storage/... -> /storage/...
                if (!isUploaded && mediaUrl && mediaUrl.includes('/storage/')) {
                    mediaUrl = '/storage/' + mediaUrl.split('/storage/')[1];
                }

                // Lấy text content (phần không phải media tag)
                const textContent = comment.replace(mediaRegex, '').trim();

                let mediaHtml = '';

                if (isUploaded) {
                    // Uploaded media - hiển thị placeholder
                    const displayName = filename || 'File đã gửi';
                    switch (mediaType) {
                        case 'image':
                            mediaHtml = `<div class="flex items-center gap-2 p-2 bg-green-100 dark:bg-green-800 rounded-lg mb-2"><span>🖼️</span><span class="text-sm">${escapeHtml(displayName)} (Đã gửi)</span></div>`;
                            break;
                        case 'video':
                            mediaHtml = `<div class="flex items-center gap-2 p-2 bg-green-100 dark:bg-green-800 rounded-lg mb-2"><span>🎬</span><span class="text-sm">${escapeHtml(displayName)} (Đã gửi)</span></div>`;
                            break;
                        case 'audio':
                            mediaHtml = `<div class="flex items-center gap-2 p-2 bg-green-100 dark:bg-green-800 rounded-lg mb-2"><span>🎵</span><span class="text-sm">${escapeHtml(displayName)} (Đã gửi)</span></div>`;
                            break;
                        case 'sticker':
                            mediaHtml = `<div class="flex items-center gap-2 p-2 bg-green-100 dark:bg-green-800 rounded-lg mb-2"><span>😊</span><span class="text-sm">Sticker (Đã gửi)</span></div>`;
                            break;
                        case 'document':
                        default:
                            mediaHtml = `<div class="flex items-center gap-2 p-2 bg-green-100 dark:bg-green-800 rounded-lg mb-2"><span>📎</span><span class="text-sm">${escapeHtml(displayName)} (Đã gửi)</span></div>`;
                            break;
                    }
                } else {
                    // Downloaded media - hiển thị với URL
                    // Xác định audio type từ extension
                    let audioType = 'audio/mpeg';
                    if (mediaUrl.endsWith('.ogg')) audioType = 'audio/ogg';
                    else if (mediaUrl.endsWith('.m4a')) audioType = 'audio/mp4';
                    else if (mediaUrl.endsWith('.wav')) audioType = 'audio/wav';
                    else if (mediaUrl.endsWith('.aac')) audioType = 'audio/aac';

                    switch (mediaType) {
                        case 'image':
                        case 'sticker':
                            mediaHtml =
                                `<a href="${mediaUrl}" target="_blank" class="block mb-2"><img src="${mediaUrl}" alt="Hình ảnh" class="max-w-full rounded-lg max-h-48 object-cover hover:opacity-90 transition-opacity" loading="lazy" onerror="this.parentElement.innerHTML='🖼️ [Không tải được ảnh]'"></a>`;
                            break;
                        case 'video':
                            mediaHtml =
                                `<video controls class="max-w-full rounded-lg max-h-48 mb-2" preload="metadata"><source src="${mediaUrl}" type="video/mp4"><source src="${mediaUrl}" type="video/webm">Video không hỗ trợ</video>`;
                            break;
                        case 'audio':
                            mediaHtml =
                                `<div class="flex items-center gap-2 mb-2 p-2 bg-gray-100 dark:bg-gray-700 rounded-lg"><span class="text-lg">🎵</span><audio controls class="flex-1 h-10" preload="metadata"><source src="${mediaUrl}" type="${audioType}">Audio không hỗ trợ</audio></div>`;
                            break;
                        case 'document':
                            const displayName = filename || 'Tài liệu';
                            mediaHtml =
                                `<a href="${mediaUrl}" target="_blank" download class="flex items-center gap-2 p-2 bg-gray-100 dark:bg-gray-700 rounded-lg mb-2 hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors"><svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg><span class="text-sm underline">${escapeHtml(displayName)}</span></a>`;
                            break;
                        case 'location':
                            const coords = mediaUrl.split(',');
                            const lat = coords[0] || '';
                            const lng = coords[1] || '';
                            const mapUrl = `https://www.google.com/maps?q=${lat},${lng}`;
                            mediaHtml =
                                `<a href="${mapUrl}" target="_blank" class="flex items-center gap-2 p-2 bg-gray-100 dark:bg-gray-700 rounded-lg mb-2 hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors"><svg class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg><span class="text-sm underline">📍 Xem vị trí</span></a>`;
                            break;
                        default:
                            return escapeHtml(comment).replace(/\n/g, '<br>');
                    }
                }

                // Kết hợp media và text
                let result = mediaHtml;
                if (textContent) {
                    result += `<span class="whitespace-pre-wrap">${escapeHtml(textContent)}</span>`;
                }

                return result;
            }

            // Helper function escape HTML
            function escapeHtml(text) {
                const div = document.createElement('div');
                div.textContent = text;
                return div.innerHTML;
            }

            // ==========================================
            // MESSAGE ACTION HANDLERS
            // ==========================================

            // Toggle dropdown menu
            window.toggleMessageMenu = function(msgId) {
                // Close all other menus
                document.querySelectorAll('[id^="menu-"]').forEach(menu => {
                    if (menu.id !== `menu-${msgId}`) {
                        menu.classList.add('hidden');
                    }
                });

                const menu = document.getElementById(`menu-${msgId}`);
                if (menu) {
                    menu.classList.toggle('hidden');
                }
            };

            // Close menus when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('[id^="menu-"]') && !e.target.closest('button[onclick^="toggleMessageMenu"]')) {
                    document.querySelectorAll('[id^="menu-"]').forEach(menu => menu.classList.add('hidden'));
                }
            });

            // Copy message to clipboard
            window.copyMessage = function(msgId) {
                const msgDiv = document.querySelector(`[data-message-id="${msgId}"]`);
                if (msgDiv) {
                    const textSpan = msgDiv.querySelector('.whitespace-pre-wrap');
                    const text = textSpan ? textSpan.textContent : '';
                    navigator.clipboard.writeText(text).then(() => {
                        showToast('✅ Đã sao chép tin nhắn');
                    }).catch(err => {
                        showToast('❌ Không thể sao chép');
                    });
                }
                toggleMessageMenu(msgId);
            };

            // Toggle pin
            window.togglePin = function(msgId) {
                const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
                fetch(`/admin/whatsapp/message/${msgId}/pin`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrf,
                            'Accept': 'application/json'
                        }
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            showToast(data.message);
                            setTimeout(() => location.reload(), 500);
                        } else {
                            showToast('❌ ' + data.message);
                        }
                    });
                toggleMessageMenu(msgId);
            };

            // Toggle star
            window.toggleStar = function(msgId) {
                const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
                fetch(`/admin/whatsapp/message/${msgId}/star`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrf,
                            'Accept': 'application/json'
                        }
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            showToast(data.message);
                            setTimeout(() => location.reload(), 500);
                        } else {
                            showToast('❌ ' + data.message);
                        }
                    });
                toggleMessageMenu(msgId);
            };

            // Show message info
            window.showMessageInfo = function(msgId) {
                const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
                fetch(`/admin/whatsapp/message/${msgId}/info`, {
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf
                        }
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            const info = data.info;
                            alert(`📩 Thông tin tin nhắn #${info.id}\n\n` +
                                `Loại: ${info.type === 'incoming' ? 'Tin đến' : 'Tin đi'}\n` +
                                `Người gửi: ${info.sender}\n` +
                                `Thời gian: ${info.created_at}\n` +
                                `Lead: ${info.lead_name}\n` +
                                `Khách hàng: ${info.person_name}\n` +
                                `Ghim: ${info.is_pinned ? 'Có' : 'Không'}\n` +
                                `Sao: ${info.is_starred ? 'Có' : 'Không'}`);
                        }
                    });
                toggleMessageMenu(msgId);
            };

            // Show forward modal
            window.showForwardModal = function(msgId) {
                const leadId = prompt('Nhập ID của Lead muốn chuyển tiếp đến:');
                if (leadId && !isNaN(leadId)) {
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
                    fetch(`/admin/whatsapp/message/${msgId}/forward`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrf,
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                target_lead_id: parseInt(leadId)
                            })
                        })
                        .then(r => r.json())
                        .then(data => {
                            if (data.success) {
                                showToast('✅ ' + data.message);
                            } else {
                                showToast('❌ ' + data.message);
                            }
                        });
                }
                toggleMessageMenu(msgId);
            };

            // Delete message
            window.deleteMessage = function(msgId) {
                if (confirm('Bạn có chắc muốn xóa tin nhắn này? (Chỉ xóa trong CRM, không xóa trên WhatsApp)')) {
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
                    fetch(`/admin/whatsapp/message/${msgId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': csrf,
                                'Accept': 'application/json'
                            }
                        })
                        .then(r => r.json())
                        .then(data => {
                            if (data.success) {
                                // Remove message from DOM
                                const msgDiv = document.querySelector(`[data-message-id="${msgId}"]`);
                                if (msgDiv) msgDiv.remove();
                                showToast('✅ ' + data.message);
                            } else {
                                showToast('❌ ' + data.message);
                            }
                        });
                }
                toggleMessageMenu(msgId);
            };

            // Simple toast notification
            function showToast(message) {
                const toast = document.createElement('div');
                toast.className =
                    'fixed bottom-4 right-4 bg-gray-800 text-white px-4 py-2 rounded-lg shadow-lg z-50 animate-fade-in';
                toast.textContent = message;
                document.body.appendChild(toast);
                setTimeout(() => toast.remove(), 3000);
            }

            // Xử lý khi chọn file
            window.handleFileSelect = function(input) {
                if (input.files && input.files[0]) {
                    const file = input.files[0];
                    window.selectedFile = file;

                    // Hiển thị preview
                    const preview = document.getElementById('file-preview');
                    const fileName = document.getElementById('file-name');
                    const fileSize = document.getElementById('file-size');

                    if (preview && fileName && fileSize) {
                        fileName.textContent = file.name;
                        fileSize.textContent = formatFileSize(file.size);
                        preview.classList.remove('hidden');
                    }

                    console.log('[WhatsApp] File selected:', file.name, formatFileSize(file.size));
                }
            };

            // Xóa file đã chọn
            window.clearSelectedFile = function() {
                window.selectedFile = null;
                const fileInput = document.getElementById('whatsapp-file');
                const preview = document.getElementById('file-preview');

                if (fileInput) fileInput.value = '';
                if (preview) preview.classList.add('hidden');

                console.log('[WhatsApp] File cleared');
            };

            // Format kích thước file
            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }

            window.sendWhatsApp = function() {
                let messageField = document.getElementById('whatsapp-message');
                let fileInput = document.getElementById('whatsapp-file');
                let message = messageField ? messageField.value : '';
                let file = fileInput && fileInput.files[0] ? fileInput.files[0] : null;
                let leadId = <?php echo e($lead->id); ?>;
                let csrfInput = document.querySelector('input[name="_token"]');
                let csrf = csrfInput ? csrfInput.value : document.querySelector('meta[name="csrf-token"]')?.content;
                let statusDiv = document.getElementById('whatsapp-status');

                console.log('[WhatsApp Debug] Starting send...');
                console.log('[WhatsApp Debug] Message:', message);
                console.log('[WhatsApp Debug] File:', file ? file.name : 'None');
                console.log('[WhatsApp Debug] Lead ID:', leadId);

                // Validate: phải có message hoặc file
                if (!message.trim() && !file) {
                    if (statusDiv) statusDiv.innerHTML =
                        '<span class="text-yellow-600">⚠️ Vui lòng nhập tin nhắn hoặc chọn file</span>';
                    return;
                }

                if (!csrf) {
                    if (statusDiv) statusDiv.innerHTML =
                        '<span class="text-red-600">❌ Lỗi: Không tìm thấy CSRF token</span>';
                    console.error('[WhatsApp Debug] CSRF token not found!');
                    return;
                }

                // Hiệu ứng UX: Disable và hiện đang gửi
                if (messageField) messageField.disabled = true;
                if (statusDiv) {
                    const sendingText = file ? 'Đang tải file lên và gửi...' : 'Đang gửi...';
                    statusDiv.innerHTML =
                        `<span class="text-blue-500 flex items-center gap-1"><span class="animate-spin h-3 w-3 border-2 border-blue-500 border-t-transparent rounded-full"></span> ${sendingText}</span>`;
                }

                // Tạo FormData
                const formData = new FormData();
                formData.append('message', message);
                formData.append('phone_number', document.querySelector('select[name="phone_number"]')?.value || '');

                if (file) {
                    formData.append('file', file);
                }

                const url = `/admin/leads/${leadId}/whatsapp-reply`;
                console.log('[WhatsApp Debug] Sending to URL:', url);

                fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrf,
                            'Accept': 'application/json'
                        },
                        body: formData
                    })
                    .then(response => {
                        console.log('[WhatsApp Debug] Response status:', response.status);
                        if (!response.ok) {
                            return response.text().then(text => {
                                console.error('[WhatsApp Debug] Error response:', text);
                                throw new Error(`HTTP ${response.status}: ${text.substring(0, 200)}`);
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('[WhatsApp Debug] Response data:', data);
                        if (messageField) {
                            messageField.disabled = false;
                            messageField.focus();
                        }

                        if (data.success) {
                            if (statusDiv) {
                                statusDiv.innerHTML = '<span class="text-green-600">✅ Đã gửi thành công!</span>';
                                setTimeout(() => {
                                    statusDiv.innerHTML = '';
                                }, 3000);
                            }

                            // Clear form
                            if (messageField) messageField.value = '';
                            clearSelectedFile();

                            // Append tin nhắn mới vào chat
                            let chatArea = document.getElementById("chat-scroll-area");
                            if (chatArea) {
                                let now = new Date();
                                let timeString = now.getHours() + ":" + String(now.getMinutes()).padStart(2, '0') +
                                    " " + now.getDate() + "/" + (now.getMonth() + 1) + "/" + now.getFullYear();

                                // Tạo nội dung bubble
                                let displayContent = '';
                                if (file) {
                                    displayContent =
                                        `<div class="flex items-center gap-1 mb-1"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" /></svg> ${file.name}</div>`;
                                    if (message.trim()) {
                                        displayContent += message.replace(/\n/g, '<br>');
                                    }
                                } else {
                                    displayContent = message.replace(/\n/g, '<br>');
                                }

                                let newBubble = `
                                <div class="flex flex-col items-end" data-message-id="${data.activity_id || 0}">
                                    <span class="text-xs text-gray-500 mb-1 px-1">Bạn (Vừa xong)</span>
                                    <div class="max-w-[80%] rounded-lg px-4 py-2 text-sm shadow-sm bg-blue-600 text-white rounded-tr-none">
                                        ${displayContent}
                                    </div>
                                    <span class="text-[10px] text-gray-400 mt-1 px-1">${timeString}</span>
                                </div>
                            `;

                                chatArea.insertAdjacentHTML('beforeend', newBubble);
                                chatArea.scrollTop = chatArea.scrollHeight;

                                if (data.activity_id) {
                                    window.lastMessageId = data.activity_id;
                                }
                            }
                        } else {
                            if (statusDiv) {
                                statusDiv.innerHTML = '<span class="text-red-600">❌ ' + (data.message ||
                                    'Lỗi gửi tin') + '</span>';
                            }
                        }
                    })
                    .catch(error => {
                        if (messageField) messageField.disabled = false;
                        console.error('[WhatsApp Debug] Catch error:', error);
                        if (statusDiv) {
                            statusDiv.innerHTML = '<span class="text-red-600">❌ ' + error.message + '</span>';
                        }
                    });
            };

            // Hàm polling để lấy tin nhắn mới
            window.pollNewMessages = function() {
                const chatArea = document.getElementById("chat-scroll-area");
                if (!chatArea) return;

                const csrfInput = document.querySelector('input[name="_token"]');
                const csrf = csrfInput ? csrfInput.value : document.querySelector('meta[name="csrf-token"]')?.content;

                fetch(`/admin/leads/${window.leadId}/whatsapp-new-messages?after=${window.lastMessageId}`, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.messages && data.messages.length > 0) {
                            console.log('[WhatsApp Poll] Found', data.messages.length, 'new messages');

                            data.messages.forEach(msg => {
                                // Kiểm tra xem tin nhắn đã tồn tại chưa
                                if (chatArea.querySelector(`[data-message-id="${msg.id}"]`)) {
                                    return;
                                }

                                const isIncoming = msg.title && msg.title.includes('đến');
                                const bubbleClass = isIncoming ?
                                    'items-start' :
                                    'items-end';
                                const contentClass = isIncoming ?
                                    'bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-gray-100 border border-gray-200 dark:border-gray-700 rounded-tl-none' :
                                    'bg-blue-600 text-white rounded-tr-none';
                                const senderName = isIncoming ? 'Khách hàng' : (msg.user_name || 'Bạn');

                                // Parse media content
                                const parsedContent = parseMediaContent(msg.comment || '');

                                let newBubble = `
                                <div class="flex flex-col ${bubbleClass}" data-message-id="${msg.id}">
                                    <span class="text-xs text-gray-500 dark:text-gray-400 mb-1 px-1">${senderName}</span>
                                    <div class="max-w-[80%] rounded-lg px-4 py-2 text-sm shadow-sm ${contentClass}">
                                        ${parsedContent}
                                    </div>
                                    <span class="text-[10px] text-gray-400 dark:text-gray-500 mt-1 px-1">${msg.created_at}</span>
                                </div>
                            `;

                                chatArea.insertAdjacentHTML('beforeend', newBubble);

                                // Cập nhật lastMessageId
                                if (msg.id > window.lastMessageId) {
                                    window.lastMessageId = msg.id;
                                }
                            });

                            // Cuộn xuống nếu có tin nhắn mới
                            chatArea.scrollTop = chatArea.scrollHeight;
                        }
                    })
                    .catch(error => {
                        console.error('[WhatsApp Poll] Error:', error);
                    });
            };

            // Bắt đầu polling khi trang load
            document.addEventListener('DOMContentLoaded', function() {
                // Poll mỗi 5 giây
                window.pollingInterval = setInterval(window.pollNewMessages, 5000);
                console.log('[WhatsApp] Auto-refresh started (5s interval)');
            });

            // Dừng polling khi rời trang
            window.addEventListener('beforeunload', function() {
                if (window.pollingInterval) {
                    clearInterval(window.pollingInterval);
                }
            });
        </script>
    <?php $__env->stopPush(); endif; ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8001c520f4b7dcb40a16cd3b411856d1)): ?>
<?php $attributes = $__attributesOriginal8001c520f4b7dcb40a16cd3b411856d1; ?>
<?php unset($__attributesOriginal8001c520f4b7dcb40a16cd3b411856d1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8001c520f4b7dcb40a16cd3b411856d1)): ?>
<?php $component = $__componentOriginal8001c520f4b7dcb40a16cd3b411856d1; ?>
<?php unset($__componentOriginal8001c520f4b7dcb40a16cd3b411856d1); ?>
<?php endif; ?>
<?php /**PATH C:\laragon\www\base_crm1.0\packages\Webkul\Admin\src/resources/views/leads/chat.blade.php ENDPATH**/ ?>