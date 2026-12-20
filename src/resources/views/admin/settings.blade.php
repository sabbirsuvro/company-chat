<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>চ্যাটবট সেটিংস</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-6">
    <div class="max-w-3xl mx-auto space-y-6">
        <div class="flex justify-between items-center bg-white p-4 rounded-xl shadow-sm">
            <h1 class="text-xl font-bold">চ্যাটবট সেটিংস</h1>
            <a href="{{ route('companychat.admin.faqs') }}" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm">← Q&A তালিকা</a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded-lg text-sm">{{ session('success') }}</div>
        @endif

        <form action="{{ route('companychat.admin.settings.update') }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">চ্যাটবটের নাম</label>
                <input type="text" name="bot_name" value="{{ $setting->bot_name }}" required class="w-full border rounded-lg p-2.5">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">ওয়েলকাম মেসেজ</label>
                <textarea name="welcome_message" rows="2" required class="w-full border rounded-lg p-2.5">{{ $setting->welcome_message }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">থিম কালার (Hex Code)</label>
                <input type="color" name="primary_color" value="{{ $setting->primary_color }}" class="h-10 w-20 border rounded cursor-pointer">
            </div>
            <div class="space-y-2 text-sm">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_widget_active" {{ $setting->is_widget_active ? 'checked' : '' }}> ওয়েবসাইটে চ্যাট আইকন দেখান
                </label>
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="enable_google_fallback" {{ $setting->enable_google_fallback ? 'checked' : '' }}> ডাটাবেসে উত্তর না পেলে Google Search বাটন দেখান
                </label>
            </div>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-lg">সেটিংস সেভ করুন</button>
        </form>
    </div>
</body>
</html>
