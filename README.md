# Sabbir Ahmed — Laravel Company Chat (`sabbirahmed/company-chat`)

একটি রেডি-টু-ইউজ **Laravel Company Chat Widget & Knowledge Base Package**, যা **Packagist** ও **Composer**-এ সরাসরি ইনস্টল করার জন্য তৈরি।

---

## Features
- ফ্রন্টএন্ডের যেকোনো Blade পেজে ফ্লোটিং চ্যাট আইকন ও পপআপ উইন্ডো
- ব্যাকএন্ড থেকে **Q&A এবং Preset বাটন CRUD**
- আলাদা অ্যাডমিন রাউট থেকে **Bot Name, Welcome Message, Theme Color, Widget Visibility ও Google Fallback** সেটিংস
- ডাটাবেসে উত্তর না পেলে অপশনাল **Google Search** ফলব্যাক বাটন

---

## Installation (Packagist / Composer)

```bash
composer require sabbirahmed/company-chat
php artisan migrate
php artisan db:seed --class="SabbirAhmed\CompanyChat\Database\Seeders\CompanyChatSeeder"
```

আপনার মূল Blade লেআউটের (যেমন `resources/views/layouts/app.blade.php`) `</body>` ট্যাগের ঠিক আগে বসান:

```blade
@include('companychat::widget')
```

---

## Admin Routes

| Route | Purpose |
| :--- | :--- |
| `/company-chat/admin/faqs` | প্রশ্ন-উত্তর (Q&A), কি-ওয়ার্ড এবং Preset বাটন CRUD |
| `/company-chat/admin/settings` | চ্যাটবটের নাম, ওয়েলকাম মেসেজ, কালার, উইজেট অন/অফ ও Google Fallback সেটিংস |
| `/company-chat/ask` | ফ্রন্টএন্ড চ্যাট উইজেটের `POST` API এন্ডপয়েন্ট |

> **নিরাপত্তা টিপস:** প্রোডাকশনে `/company-chat/admin/*` রাউটগুলোর সামনে আপনার প্রজেক্টের Auth/Admin Middleware যুক্ত করে নেবেন।

---

## Optional View Publish

```bash
php artisan vendor:publish --tag=companychat-views
```

---

## GitHub & Packagist Release Commands (`v1.0.0`)

```bash
git init
git add .
git commit -m "feat: initial release of sabbirahmed/company-chat"
git branch -M main
git remote add origin https://github.com/<your-username>/company-chat.git
git push -u origin main

git tag v1.0.0
git push origin v1.0.0
```

এরপর [packagist.org](https://packagist.org/)-এ লগইন করে **Submit**-এ আপনার GitHub রিপোজিটরি URL দিয়ে সাবমিট করুন।

---

## Author
- **Sabbir Ahmed**
