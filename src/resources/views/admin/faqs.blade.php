<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>চ্যাট Q&A ও প্রিসেট ম্যানেজমেন্ট</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-6">
    <div class="max-w-5xl mx-auto space-y-6">
        <div class="flex justify-between items-center bg-white p-4 rounded-xl shadow-sm">
            <h1 class="text-xl font-bold">চ্যাটবট Q&A এবং প্রিসেট ম্যানেজার</h1>
            <a href="{{ route('companychat.admin.settings') }}" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm">⚙️ চ্যাট সেটিংস</a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded-lg text-sm">{{ session('success') }}</div>
        @endif

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h2 class="font-semibold mb-4">নতুন প্রশ্ন-উত্তর যোগ করুন</h2>
            <form action="{{ route('companychat.admin.faqs.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid md:grid-cols-2 gap-4">
                    <input type="text" name="question" required placeholder="প্রশ্ন / শিরোনাম লিখুন" class="border rounded-lg p-2.5 w-full">
                    <input type="text" name="keywords" placeholder="কি-ওয়ার্ড (কমা দিয়ে: দাম, price)" class="border rounded-lg p-2.5 w-full">
                </div>
                <textarea name="answer" rows="3" required placeholder="বিস্তারিত উত্তর..." class="border rounded-lg p-2.5 w-full"></textarea>
                <div class="flex items-center justify-between">
                    <div class="flex gap-4 text-sm">
                        <label class="flex items-center gap-2"><input type="checkbox" name="is_preset"> প্রিসেট বাটন হিসেবে দেখাও</label>
                        <label class="flex items-center gap-2"><input type="checkbox" name="is_active" checked> অ্যাক্টিভ</label>
                    </div>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg">সেভ করুন</button>
                </div>
            </form>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm space-y-3">
            <h2 class="font-semibold mb-2">সব প্রশ্ন-উত্তর ({{ $faqs->count() }})</h2>
            @foreach($faqs as $faq)
                <div class="border rounded-lg p-4 space-y-3">
                    <form action="{{ route('companychat.admin.faqs.update', $faq) }}" method="POST" class="space-y-2">
                        @csrf @method('PUT')
                        <div class="grid md:grid-cols-2 gap-2">
                            <input type="text" name="question" value="{{ $faq->question }}" required class="border rounded p-2 text-sm font-semibold">
                            <input type="text" name="keywords" value="{{ $faq->keywords }}" class="border rounded p-2 text-sm">
                        </div>
                        <textarea name="answer" rows="2" required class="border rounded p-2 text-sm w-full">{{ $faq->answer }}</textarea>
                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                            <div class="flex gap-4">
                                <label class="flex items-center gap-1"><input type="checkbox" name="is_preset" {{ $faq->is_preset ? 'checked' : '' }}> Preset</label>
                                <label class="flex items-center gap-1"><input type="checkbox" name="is_active" {{ $faq->is_active ? 'checked' : '' }}> Active</label>
                            </div>
                            <button class="bg-slate-800 text-white px-3 py-1 rounded">আপডেট</button>
                        </div>
                    </form>
                    <form action="{{ route('companychat.admin.faqs.destroy', $faq) }}" method="POST" onsubmit="return confirm('মুছে ফেলতে চান?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 text-xs hover:underline">ডিলিট করুন</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
