@php
    $chatSetting = \SabbirAhmed\CompanyChat\Models\ChatSetting::first();
    $chatPresets = \SabbirAhmed\CompanyChat\Models\ChatFaq::where('is_active', true)->where('is_preset', true)->get();
    $color = $chatSetting->primary_color ?? '#2563eb';
    $botName = $chatSetting->bot_name ?? 'স্মার্ট সাপোর্ট';
    $welcome = $chatSetting->welcome_message ?? 'আসসালামু আলাইকুম! কীভাবে সাহায্য করতে পারি?';
@endphp

@if($chatSetting?->is_widget_active ?? true)
<div id="cc-widget-container" style="position: fixed; bottom: 24px; right: 24px; z-index: 9999; font-family: sans-serif;">
    <div id="cc-chat-window" style="display: none; width: 350px; height: 480px; background: #fff; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); flex-direction: column; overflow: hidden; margin-bottom: 14px; border: 1px solid #e2e8f0;">
        <div style="background: {{ $color }}; color: #fff; padding: 14px 16px; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <div style="font-weight: bold; font-size: 15px;">{{ $botName }}</div>
                <div style="font-size: 11px; opacity: 0.9;">অনলাইনে আছি</div>
            </div>
            <button type="button" onclick="toggleCompanyChat()" style="background: none; border: none; color: #fff; font-size: 20px; cursor: pointer;">&times;</button>
        </div>

        <div id="cc-messages" style="flex: 1; padding: 14px; overflow-y: auto; background: #f8fafc; display: flex; flex-direction: column; gap: 10px;">
            <div style="background: #fff; padding: 10px 12px; border-radius: 12px; font-size: 13px; color: #334155; border: 1px solid #e2e8f0; max-width: 85%;">
                {{ $welcome }}
            </div>

            @if($chatPresets->isNotEmpty())
                <div style="display: flex; flex-wrap: wrap; gap: 6px; margin-top: 4px;">
                    @foreach($chatPresets as $preset)
                        <button type="button" onclick="sendPresetQuery('{{ addslashes($preset->question) }}')" style="background: #eff6ff; color: {{ $color }}; border: 1px solid {{ $color }}44; padding: 5px 10px; border-radius: 20px; font-size: 11px; cursor: pointer;">
                            {{ $preset->question }}
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <form id="cc-form" style="display: flex; padding: 10px; border-top: 1px solid #e2e8f0; background: #fff; gap: 8px;">
            <input type="text" id="cc-input" placeholder="প্রশ্ন লিখুন..." required style="flex: 1; border: 1px solid #cbd5e1; border-radius: 20px; padding: 8px 14px; font-size: 13px; outline: none;">
            <button type="submit" style="background: {{ $color }}; color: #fff; border: none; border-radius: 20px; padding: 8px 14px; font-size: 13px; cursor: pointer;">পাঠান</button>
        </form>
    </div>

    <button type="button" onclick="toggleCompanyChat()" style="width: 58px; height: 58px; border-radius: 50%; background: {{ $color }}; color: #fff; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.25); cursor: pointer; display: flex; align-items: center; justify-content: center; margin-left: auto; font-size: 24px;">
        💬
    </button>
</div>

<script>
    function toggleCompanyChat() {
        const win = document.getElementById('cc-chat-window');
        win.style.display = win.style.display === 'none' ? 'flex' : 'none';
    }

    function appendChatMsg(html, isUser = false) {
        const box = document.getElementById('cc-messages');
        const div = document.createElement('div');
        div.style.cssText = isUser
            ? 'background: {{ $color }}; color: #fff; padding: 8px 12px; border-radius: 12px; font-size: 13px; align-self: flex-end; max-width: 80%;'
            : 'background: #fff; color: #334155; padding: 10px 12px; border-radius: 12px; font-size: 13px; border: 1px solid #e2e8f0; align-self: flex-start; max-width: 88%;';
        div.innerHTML = html;
        box.appendChild(div);
        box.scrollTop = box.scrollHeight;
    }

    function sendPresetQuery(text) {
        document.getElementById('cc-input').value = text;
        document.getElementById('cc-form').dispatchEvent(new Event('submit'));
    }

    document.getElementById('cc-form').addEventListener('submit', async function(e) {
        e.preventDefault();
        const input = document.getElementById('cc-input');
        const text = input.value.trim();
        if (!text) return;

        appendChatMsg(text, true);
        input.value = '';

        const res = await fetch("{{ route('companychat.ask') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ message: text })
        });
        const data = await res.json();

        if (data.source === 'database') {
            const html = data.items.map(i => `
                <div style="margin-bottom: 6px; border-left: 3px solid {{ $color }}; padding-left: 8px;">
                    <div style="font-weight: bold; color: #0f172a;">${i.title}</div>
                    <div style="white-space: pre-line; margin-top: 2px;">${i.content}</div>
                </div>
            `).join('');
            appendChatMsg(html, false);
        } else {
            let fallbackHtml = `<div>${data.message}</div>`;
            if (data.enable_google) {
                fallbackHtml += `<a href="${data.google_url}" target="_blank" style="display:inline-block; margin-top:6px; background:#0f172a; color:#fff; padding:4px 10px; border-radius:6px; font-size:11px; text-decoration:none;">Google-এ খুঁজুন ↗</a>`;
            }
            appendChatMsg(fallbackHtml, false);
        }
    });
</script>
@endif
