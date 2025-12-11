{!! view_render_event('admin.leads.send-whatsapp-message.before', ['lead' => $lead]) !!}

<div class="flex w-full flex-col gap-4 border-b border-gray-200 p-4 dark:border-gray-800">
    <x-admin::accordion class="select-none !border-none">
        <x-slot:header class="!p-0">
            <div class="flex items-center justify-between">
                <h4 class="font-semibold dark:text-white">
                    <i class="icon-whatsapp mr-2 inline-block"></i>
                    @lang('admin::app.leads.send-whatsapp-message.title')
                </h4>
            </div>
        </x-slot>

        <x-slot:content class="mt-4 !px-0 !pb-0">
            <div class="p-4">
                @if ($lead->person && $lead->person->contact_numbers && count($lead->person->contact_numbers) > 0)
                    <form id="whatsapp-form" method="POST" action="{{ route('admin.leads.send-whatsapp', $lead->id) }}">
                        @csrf

                        <!-- Message Input -->
                        <div class="mb-4">
                            <label class="mb-2 block font-semibold text-gray-800 dark:text-white">
                                @lang('admin::app.leads.send-whatsapp-message.message')
                            </label>
                            <textarea name="message" rows="4"
                                class="w-full rounded border border-gray-300 bg-white px-3 py-2 text-gray-800 transition-colors focus:border-brandColor focus:outline-none dark:border-gray-600 dark:bg-gray-950 dark:text-white dark:focus:border-brandColor"
                                placeholder="@lang('admin::app.leads.send-whatsapp-message.placeholder')" required></textarea>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                @lang('admin::app.leads.send-whatsapp-message.character-count'): <span id="char-count">0</span>/160
                            </p>
                        </div>

                        <!-- Phone Number Display -->
                        <div class="mb-4">
                            <label class="mb-2 block font-semibold text-gray-800 dark:text-white">
                                @lang('admin::app.leads.send-whatsapp-message.phone-number')
                            </label>
                            <select name="contact_number"
                                class="w-full rounded border border-gray-300 bg-white px-3 py-2 text-gray-800 transition-colors focus:border-brandColor focus:outline-none dark:border-gray-600 dark:bg-gray-950 dark:text-white dark:focus:border-brandColor"
                                required>
                                <option value="">@lang('admin::app.leads.send-whatsapp-message.select-phone')</option>
                                @foreach ($lead->person->contact_numbers as $number)
                                    <option value="{{ $number['value'] }}">
                                        {{ $number['value'] }}
                                        @if ($number['label'])
                                            ({{ $number['label'] }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Buttons -->
                        <div class="flex gap-2">
                            <button type="submit"
                                class="rounded bg-brandColor px-4 py-2 font-semibold text-white transition-colors hover:bg-brandColor/90">
                                <i class="icon-send mr-2"></i>
                                @lang('admin::app.leads.send-whatsapp-message.send')
                            </button>
                            <button type="reset"
                                class="rounded border border-gray-300 px-4 py-2 font-semibold text-gray-800 transition-colors hover:bg-gray-100 dark:border-gray-600 dark:text-white dark:hover:bg-gray-900">
                                @lang('admin::app.leads.send-whatsapp-message.clear')
                            </button>
                        </div>
                    </form>

                    @pushOnce('scripts')
                        <script>
                            app.component('v-whatsapp-message-sender', {
                                template: `<div></div>`,

                                mounted() {
                                    this.initializeWhatsAppForm();
                                },

                                methods: {
                                    initializeWhatsAppForm() {
                                        setTimeout(() => {
                                            const textarea = document.querySelector('textarea[name="message"]');
                                            const charCount = document.getElementById('char-count');
                                            const form = document.getElementById('whatsapp-form');

                                            if (!form) return;

                                            if (textarea) {
                                                textarea.addEventListener('input', (e) => {
                                                    charCount.textContent = e.target.value.length;
                                                });
                                            }

                                            form.addEventListener('submit', (e) => {
                                                e.preventDefault();
                                                this.submitWhatsAppMessage(form);
                                            });
                                        }, 100);
                                    },

                                    submitWhatsAppMessage(form) {
                                        const formData = new FormData(form);
                                        const submitBtn = form.querySelector('button[type="submit"]');
                                        const originalText = submitBtn.innerHTML;

                                        submitBtn.disabled = true;
                                        submitBtn.innerHTML = '<i class="icon-send mr-2"></i>Đang gửi...';

                                        fetch(form.action, {
                                                method: 'POST',
                                                headers: {
                                                    'X-Requested-With': 'XMLHttpRequest',
                                                },
                                                body: formData
                                            })
                                            .then(response => response.json())
                                            .then(data => {
                                                if (data.success) {
                                                    this.$emitter.emit('add-flash', {
                                                        type: 'success',
                                                        message: data.message
                                                    });
                                                    form.reset();
                                                    document.getElementById('char-count').textContent = '0';
                                                } else {
                                                    this.$emitter.emit('add-flash', {
                                                        type: 'error',
                                                        message: data.message || 'Lỗi gửi tin nhắn'
                                                    });
                                                }
                                            })
                                            .catch(error => {
                                                console.error('Error:', error);
                                                this.$emitter.emit('add-flash', {
                                                    type: 'error',
                                                    message: 'Lỗi kết nối: ' + error.message
                                                });
                                            })
                                            .finally(() => {
                                                submitBtn.disabled = false;
                                                submitBtn.innerHTML = originalText;
                                            });
                                    }
                                }
                            });

                            // Initialize the component when page loads
                            app.component('v-whatsapp-message-init', {
                                template: `<v-whatsapp-message-sender></v-whatsapp-message-sender>`
                            });
                        </script>
                    @endPushOnce

                    <v-whatsapp-message-init></v-whatsapp-message-init>
                @else
                    <div class="rounded bg-yellow-50 p-4 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-200">
                        <p class="font-semibold">@lang('admin::app.leads.send-whatsapp-message.no-phone')</p>
                        <p class="text-sm">@lang('admin::app.leads.send-whatsapp-message.add-phone-first')</p>
                    </div>
                @endif
            </div>
        </x-slot>
    </x-admin::accordion>
</div>

{!! view_render_event('admin.leads.send-whatsapp-message.after', ['lead' => $lead]) !!}
