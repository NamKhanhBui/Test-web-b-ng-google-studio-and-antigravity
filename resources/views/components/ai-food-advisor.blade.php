<!-- AI Food Advisor Floating Widget -->
<div id="ai-advisor-root" class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-50">
    <!-- Chat Window -->
    <div
        id="ai-advisor-panel"
        class="hidden mb-3 w-[calc(100vw-2rem)] sm:w-[400px] h-[540px] max-h-[75vh] bg-white rounded-3xl shadow-2xl border border-orange-200 flex flex-col overflow-hidden"
        role="dialog"
        aria-label="Trợ lý AI Gợi ý Món Ăn"
    >
        <!-- Header -->
        <div class="bg-gradient-to-r from-spice-600 via-chili-600 to-amber-500 text-white px-4 py-3.5 flex items-center justify-between gap-3 shrink-0">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-10 h-10 rounded-2xl bg-white/20 backdrop-blur flex items-center justify-center text-xl shrink-0 shadow-inner">
                    🍜
                </div>
                <div class="min-w-0">
                    <div class="flex items-center gap-1.5">
                        <h3 class="font-extrabold text-sm truncate">Trợ lý AI Bếp Việt</h3>
                        <span class="px-1.5 py-0.5 rounded-full bg-white/25 text-[10px] font-bold uppercase tracking-wider">Gemini</span>
                    </div>
                    <p class="text-[11px] text-orange-100 truncate">Gợi ý món theo khẩu vị • thời tiết • ngân sách</p>
                </div>
            </div>
            <div class="flex items-center gap-1 shrink-0">
                <button
                    type="button"
                    id="ai-advisor-clear"
                    title="Làm mới cuộc trò chuyện"
                    class="p-1.5 rounded-xl hover:bg-white/20 text-white/90 transition"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </button>
                <button
                    type="button"
                    id="ai-advisor-close"
                    aria-label="Đóng khung chat"
                    class="p-1.5 rounded-xl hover:bg-white/20 text-white transition"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Messages -->
        <div id="ai-advisor-messages" class="flex-1 overflow-y-auto p-4 space-y-3 bg-cream-50/70">
            <!-- Messages rendered by JS -->
        </div>

        <!-- Quick Prompts -->
        <div id="ai-advisor-quick-prompts" class="px-3 py-2 bg-white border-t border-orange-100 flex gap-1.5 overflow-x-auto shrink-0">
            <button type="button" data-ai-prompt="Trời mưa se lạnh ăn gì ấm bụng?" class="whitespace-nowrap px-2.5 py-1 rounded-full bg-cream-100 hover:bg-orange-100 border border-orange-200 text-xs font-medium text-stone-700 transition">
                🌧️ Trời mưa ăn gì?
            </button>
            <button type="button" data-ai-prompt="Gợi ý combo 1 người dưới 100k có đồ uống" class="whitespace-nowrap px-2.5 py-1 rounded-full bg-cream-100 hover:bg-orange-100 border border-orange-200 text-xs font-medium text-stone-700 transition">
                💸 Combo dưới 100k
            </button>
            <button type="button" data-ai-prompt="Món nào đang nổi bật và bán chạy nhất?" class="whitespace-nowrap px-2.5 py-1 rounded-full bg-cream-100 hover:bg-orange-100 border border-orange-200 text-xs font-medium text-stone-700 transition">
                🔥 Món bán chạy
            </button>
            <button type="button" data-ai-prompt="Trời nắng nóng có món gì mát và đồ uống ngon?" class="whitespace-nowrap px-2.5 py-1 rounded-full bg-cream-100 hover:bg-orange-100 border border-orange-200 text-xs font-medium text-stone-700 transition">
                ☀️ Trời nóng ăn gì?
            </button>
        </div>

        <!-- Input Form -->
        <form id="ai-advisor-form" class="p-3 bg-white border-t border-orange-100 flex items-center gap-2 shrink-0">
            <input
                type="text"
                id="ai-advisor-input"
                maxlength="500"
                autocomplete="off"
                placeholder="Nhập sở thích, thời tiết hoặc ngân sách..."
                class="flex-1 px-3.5 py-2.5 text-sm rounded-2xl bg-cream-100 border border-orange-200 focus:outline-none focus:ring-2 focus:ring-spice-500 focus:bg-white transition"
            >
            <button
                type="submit"
                id="ai-advisor-submit"
                aria-label="Gửi câu hỏi"
                class="px-3.5 py-2.5 rounded-2xl bg-gradient-to-r from-spice-600 to-chili-600 text-white font-bold text-sm shadow-md hover:opacity-95 disabled:opacity-50 transition shrink-0 flex items-center gap-1"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/>
                </svg>
            </button>
        </form>
    </div>

    <!-- Floating Toggle Button -->
    <div class="flex justify-end">
        <button
            type="button"
            id="ai-advisor-toggle"
            aria-label="Mở Trợ lý AI Gợi ý Món Ăn"
            class="group relative inline-flex items-center gap-2.5 px-4 py-3 rounded-full bg-gradient-to-r from-spice-600 to-chili-600 text-white shadow-xl shadow-orange-300/60 hover:scale-105 active:scale-95 transition"
        >
            <span class="relative flex h-3 w-3">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-200 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-3 w-3 bg-amber-300"></span>
            </span>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
            </svg>
            <span class="font-bold text-sm hidden sm:inline">Trợ lý AI Gợi ý Món</span>
            <span class="font-bold text-xs sm:hidden">AI Món Ngon</span>
        </button>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const endpoint = {!! json_encode(route('api.ai.food-advisor', [], false), JSON_UNESCAPED_SLASHES) !!};
    const cartAddUrl = {!! json_encode(route('cart.add', [], false), JSON_UNESCAPED_SLASHES) !!};
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const storageKey = 'bepviet_ai_advisor_v1';

    const panel = document.getElementById('ai-advisor-panel');
    const toggleBtn = document.getElementById('ai-advisor-toggle');
    const closeBtn = document.getElementById('ai-advisor-close');
    const clearBtn = document.getElementById('ai-advisor-clear');
    const messagesBox = document.getElementById('ai-advisor-messages');
    const form = document.getElementById('ai-advisor-form');
    const input = document.getElementById('ai-advisor-input');
    const submitBtn = document.getElementById('ai-advisor-submit');

    if (!panel || !toggleBtn || !messagesBox || !form) return;

    const welcomeMsg = {
        role: 'model',
        text: 'Xin chào! Mình là Trợ lý AI của Bếp Việt Express. Bạn đang thèm món gì, thời tiết hôm nay ra sao hay ngân sách tầm bao nhiêu để mình chọn món ngon từ thực đơn cho bạn nhé?',
        foods: []
    };

    let messages = loadMessages();
    let isSending = false;

    function loadMessages() {
        try {
            const raw = sessionStorage.getItem(storageKey);
            if (raw) {
                const parsed = JSON.parse(raw);
                if (Array.isArray(parsed) && parsed.length > 0) return parsed;
            }
        } catch (e) {}
        return [welcomeMsg];
    }

    function saveMessages() {
        try {
            sessionStorage.setItem(storageKey, JSON.stringify(messages.slice(-16)));
        } catch (e) {}
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function formatAiText(str) {
        return escapeHtml(str)
            .replace(/\*\*(.+?)\*\*/g, '<strong class="font-bold text-stone-900">$1</strong>')
            .replace(/\n/g, '<br>');
    }

    function renderFoodCards(foods) {
        if (!Array.isArray(foods) || foods.length === 0) return '';
        return '<div class="mt-2.5 space-y-2">' + foods.map(function (food) {
            const thumb = food.image_url
                ? '<img src="' + escapeHtml(food.image_url) + '" alt="' + escapeHtml(food.name) + '" class="w-12 h-12 rounded-xl object-cover shrink-0 border border-orange-100">'
                : '<div class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-100 to-orange-100 flex items-center justify-center text-2xl shrink-0">' + escapeHtml(food.emoji || '🍽️') + '</div>';

            return '<div class="flex items-center gap-2.5 p-2 rounded-2xl bg-cream-50 border border-orange-100">'
                + thumb
                + '<div class="flex-1 min-w-0">'
                + '<a href="' + escapeHtml(food.url) + '" class="block text-xs font-bold text-stone-900 hover:text-spice-600 truncate">' + escapeHtml(food.name) + '</a>'
                + '<p class="text-[11px] text-chili-600 font-extrabold">' + escapeHtml(food.formatted_price) + ' <span class="font-normal text-stone-400">• ' + escapeHtml(food.category_name) + '</span></p>'
                + '</div>'
                + '<div class="flex items-center gap-1 shrink-0">'
                + '<a href="' + escapeHtml(food.url) + '" class="px-2 py-1 rounded-lg border border-orange-200 bg-white text-[11px] font-semibold text-stone-700 hover:bg-cream-100 transition">Xem</a>'
                + '<button type="button" data-ai-add-cart="' + Number(food.id) + '" class="px-2 py-1 rounded-lg bg-spice-600 hover:bg-chili-600 text-white text-[11px] font-bold transition">+ Giỏ</button>'
                + '</div>'
                + '</div>';
        }).join('') + '</div>';
    }

    function renderMessages() {
        messagesBox.innerHTML = messages.map(function (msg) {
            if (msg.role === 'user') {
                return '<div class="flex justify-end">'
                    + '<div class="max-w-[82%] px-3.5 py-2.5 rounded-2xl rounded-br-sm bg-gradient-to-r from-spice-600 to-chili-600 text-white text-sm leading-relaxed shadow-sm">'
                    + escapeHtml(msg.text)
                    + '</div></div>';
            }

            return '<div class="flex justify-start">'
                + '<div class="max-w-[92%] px-3.5 py-2.5 rounded-2xl rounded-bl-sm bg-white border border-orange-100 text-stone-700 text-sm leading-relaxed shadow-sm">'
                + '<div>' + formatAiText(msg.text) + '</div>'
                + renderFoodCards(msg.foods || [])
                + '</div></div>';
        }).join('');

        if (isSending) {
            messagesBox.innerHTML += '<div class="flex justify-start" id="ai-typing-indicator">'
                + '<div class="px-3.5 py-2.5 rounded-2xl rounded-bl-sm bg-white border border-orange-100 text-stone-500 text-xs flex items-center gap-2 shadow-sm">'
                + '<span class="inline-flex gap-1"><span class="w-1.5 h-1.5 rounded-full bg-spice-500 animate-bounce"></span><span class="w-1.5 h-1.5 rounded-full bg-spice-500 animate-bounce" style="animation-delay:0.15s"></span><span class="w-1.5 h-1.5 rounded-full bg-spice-500 animate-bounce" style="animation-delay:0.3s"></span></span>'
                + '<span>Đang xem thực đơn &amp; gợi ý cho bạn...</span>'
                + '</div></div>';
        }

        messagesBox.scrollTop = messagesBox.scrollHeight;
    }

    async function sendPrompt(text) {
        const clean = text.trim();
        if (!clean || isSending) return;

        const history = messages
            .filter(function (m) { return m !== welcomeMsg; })
            .slice(-6)
            .map(function (m) { return { role: m.role, text: m.text }; });

        messages.push({ role: 'user', text: clean, foods: [] });
        saveMessages();
        input.value = '';
        isSending = true;
        submitBtn.disabled = true;
        renderMessages();

        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ message: clean, history: history })
            });

            const data = await response.json();
            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Trợ lý AI đang bận, bạn thử lại nhé.');
            }

            messages.push({
                role: 'model',
                text: data.reply,
                foods: Array.isArray(data.recommended_foods) ? data.recommended_foods : []
            });
        } catch (err) {
            messages.push({
                role: 'model',
                text: '⚠️ ' + (err.message || 'Không thể kết nối Trợ lý AI lúc này.'),
                foods: []
            });
        } finally {
            isSending = false;
            submitBtn.disabled = false;
            saveMessages();
            renderMessages();
        }
    }

    async function quickAddToCart(foodId, buttonEl) {
        const originalText = buttonEl.textContent;
        buttonEl.disabled = true;
        buttonEl.textContent = '...';

        try {
            const res = await fetch(cartAddUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ food_id: Number(foodId), quantity: 1 })
            });
            const data = await res.json();
            if (!res.ok) throw new Error(data.message || 'Lỗi');

            document.querySelectorAll('[data-cart-badge]').forEach(function (el) {
                el.textContent = data.cart_count;
            });

            buttonEl.textContent = '✓ Đã thêm';
            buttonEl.classList.remove('bg-spice-600', 'hover:bg-chili-600');
            buttonEl.classList.add('bg-emerald-600');
            setTimeout(function () {
                buttonEl.textContent = originalText;
                buttonEl.disabled = false;
                buttonEl.classList.add('bg-spice-600', 'hover:bg-chili-600');
                buttonEl.classList.remove('bg-emerald-600');
            }, 1500);
        } catch (e) {
            buttonEl.textContent = originalText;
            buttonEl.disabled = false;
        }
    }

    toggleBtn.addEventListener('click', function () {
        panel.classList.toggle('hidden');
        if (!panel.classList.contains('hidden')) {
            renderMessages();
            input.focus();
        }
    });

    closeBtn.addEventListener('click', function () {
        panel.classList.add('hidden');
    });

    clearBtn.addEventListener('click', function () {
        messages = [welcomeMsg];
        saveMessages();
        renderMessages();
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        sendPrompt(input.value);
    });

    document.querySelectorAll('[data-ai-prompt]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            sendPrompt(btn.getAttribute('data-ai-prompt') || '');
        });
    });

    messagesBox.addEventListener('click', function (e) {
        const addBtn = e.target.closest('[data-ai-add-cart]');
        if (addBtn) {
            quickAddToCart(addBtn.getAttribute('data-ai-add-cart'), addBtn);
        }
    });

    renderMessages();
})();
</script>
@endpush
