<?php

namespace SabbirAhmed\CompanyChat\Database\Seeders;

use Illuminate\Database\Seeder;
use SabbirAhmed\CompanyChat\Models\ChatFaq;
use SabbirAhmed\CompanyChat\Models\ChatSetting;

class CompanyChatSeeder extends Seeder
{
    public function run(): void
    {
        ChatSetting::firstOrCreate([], [
            'bot_name' => 'কোম্পানি অ্যাসিস্ট্যান্ট',
            'welcome_message' => 'আসসালামু আলাইকুম! আমাদের কোম্পানি ও সার্ভিস সম্পর্কে যেকোনো প্রশ্ন করতে পারেন।',
            'primary_color' => '#2563eb',
            'enable_google_fallback' => true,
            'is_widget_active' => true,
        ]);

        if (ChatFaq::count() === 0) {
            ChatFaq::insert([
                [
                    'question' => 'আপনাদের সার্ভিসগুলো কী কী?',
                    'keywords' => 'service, kaj, সার্ভিস, কাজ',
                    'answer' => "আমরা মূলত নিচের সার্ভিসগুলো দিয়ে থাকি:\n১. ওয়েব অ্যাপ্লিকেশন ডেভেলপমেন্ট\n২. ই-কমার্স সলিউশন\n৩. আইটি কনসালটেন্সি ও সাপোর্ট",
                    'is_preset' => true,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'question' => 'যোগাযোগের ঠিকানা ও নম্বর',
                    'keywords' => 'contact, address, phone, নম্বর, ঠিকানা, যোগাযোগ',
                    'answer' => "অফিস সময়: শনি - বৃহস্পতি (সকাল ৯টা - সন্ধ্যা ৬টা)\nইমেইল: info@example.com\nফোন: +880 1XXX-XXXXXX",
                    'is_preset' => true,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }
}
