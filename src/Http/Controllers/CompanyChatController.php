<?php

namespace SabbirAhmed\CompanyChat\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use SabbirAhmed\CompanyChat\Models\ChatFaq;
use SabbirAhmed\CompanyChat\Models\ChatSetting;

class CompanyChatController extends Controller
{
    public function ask(Request $request)
    {
        $request->validate(['message' => 'required|string|max:1000']);
        $queryText = trim($request->input('message'));
        $setting = ChatSetting::first();

        $words = preg_split('/\s+/', $queryText);

        $results = ChatFaq::where('is_active', true)
            ->where(function ($q) use ($words, $queryText) {
                $q->where('question', 'LIKE', "%{$queryText}%")
                  ->orWhere('keywords', 'LIKE', "%{$queryText}%");

                foreach ($words as $word) {
                    if (mb_strlen($word) >= 2) {
                        $q->orWhere('question', 'LIKE', "%{$word}%")
                          ->orWhere('keywords', 'LIKE', "%{$word}%")
                          ->orWhere('answer', 'LIKE', "%{$word}%");
                    }
                }
            })
            ->take(3)
            ->get();

        if ($results->isNotEmpty()) {
            return response()->json([
                'source' => 'database',
                'items' => $results->map(fn($item) => [
                    'title' => $item->question,
                    'content' => $item->answer,
                ]),
            ]);
        }

        return response()->json([
            'source' => 'fallback',
            'message' => 'দুঃখিত, আমাদের ডাটাবেসে এই বিষয়ে সরাসরি তথ্য পাওয়া যায়নি।',
            'enable_google' => $setting?->enable_google_fallback ?? true,
            'google_url' => 'https://www.google.com/search?q=' . urlencode($queryText),
        ]);
    }

    public function adminFaqs()
    {
        $faqs = ChatFaq::latest()->get();
        return view('companychat::admin.faqs', compact('faqs'));
    }

    public function storeFaq(Request $request)
    {
        $data = $request->validate([
            'question' => 'required|string|max:255',
            'keywords' => 'nullable|string',
            'answer' => 'required|string',
        ]);
        $data['is_preset'] = $request->has('is_preset');
        $data['is_active'] = $request->has('is_active');

        ChatFaq::create($data);
        return back()->with('success', 'নতুন প্রশ্ন ও উত্তর যুক্ত হয়েছে!');
    }

    public function updateFaq(Request $request, ChatFaq $faq)
    {
        $data = $request->validate([
            'question' => 'required|string|max:255',
            'keywords' => 'nullable|string',
            'answer' => 'required|string',
        ]);
        $data['is_preset'] = $request->has('is_preset');
        $data['is_active'] = $request->has('is_active');

        $faq->update($data);
        return back()->with('success', 'তথ্য আপডেট হয়েছে!');
    }

    public function destroyFaq(ChatFaq $faq)
    {
        $faq->delete();
        return back()->with('success', 'মুছে ফেলা হয়েছে!');
    }

    public function adminSettings()
    {
        $setting = ChatSetting::firstOrCreate([]);
        return view('companychat::admin.settings', compact('setting'));
    }

    public function updateSettings(Request $request)
    {
        $setting = ChatSetting::firstOrCreate([]);
        $data = $request->validate([
            'bot_name' => 'required|string|max:100',
            'welcome_message' => 'required|string',
            'primary_color' => 'required|string|max:20',
        ]);
        $data['enable_google_fallback'] = $request->has('enable_google_fallback');
        $data['is_widget_active'] = $request->has('is_widget_active');

        $setting->update($data);
        return back()->with('success', 'চ্যাট সেটিংস সফলভাবে আপডেট হয়েছে!');
    }
}
