# Laravel Company Chat Widget & Knowledge Base

[![Packagist](https://img.shields.io/packagist/v/sabbirahmed/company-chat)](https://packagist.org/packages/sabbirahmed/company-chat)
[![License](https://img.shields.io/packagist/l/sabbirahmed/company-chat)](https://packagist.org/packages/sabbirahmed/company-chat)

A ready-to-use **Laravel Company Chat Widget & Knowledge Base Package** that can be easily installed via Composer.

This package provides a floating chat widget, a customizable knowledge base, an admin management panel, and optional Google Search fallback functionality.

## Features

- Floating chat icon and popup chat window.
- Easy integration with any Laravel Blade layout.
- Admin-managed questions and answers (Q&A).
- Keyword-based answer matching.
- Preset question buttons.
- Customizable bot name.
- Customizable welcome message.
- Customizable theme color.
- Widget visibility control.
- Optional Google Search fallback when no matching answer is found.
- Database-driven chat settings.
- Dedicated admin routes.
- Optional Blade view publishing.
- No external AI API required.

## Installation

### Step 1: Install the package

```bash
composer require sabbirahmed/company-chat
```

### Step 2: Run database migrations

```bash
php artisan migrate
```

### Step 3: Seed the default data

```bash
php artisan db:seed --class="SabbirAhmed\CompanyChat\Database\Seeders\CompanyChatSeeder"
```

### Step 4: Add the chat widget

Open your main Blade layout file:

```text
resources/views/layouts/app.blade.php
```

Add the following line just before the closing `</body>` tag:

```blade
@include('companychat::widget')
```

Example:

```blade
    @include('companychat::widget')
</body>
</html>
```

That's it! The floating chat widget is now ready to use.

## Admin Panel

Access the following routes from your existing admin panel.

| Route Name | Description |
|---|---|
| `companychat.admin.faqs` | Manage FAQs, answers, keywords, and preset buttons |
| `companychat.admin.settings` | Manage chat widget settings |

### Admin Menu Links

```blade
<a href="{{ route('companychat.admin.faqs') }}">
    Chat FAQs
</a>

<a href="{{ route('companychat.admin.settings') }}">
    Chat Settings
</a>
```

## Chat Settings

The admin panel allows you to customize the following settings:

| Setting | Description |
|---|---|
| Bot Name | Display name of the chatbot |
| Welcome Message | Initial message shown to visitors |
| Theme Color | Primary color of the chat widget |
| Widget Visibility | Enable or disable the chat widget |
| Google Fallback | Enable or disable Google Search fallback |

## How It Works

1. A visitor clicks the floating chat icon.
2. The chat popup opens with a welcome message.
3. The visitor types a question or selects a preset question.
4. The system searches the knowledge base using keywords.
5. If a matching answer is found, the chatbot displays it.
6. If no answer is found and Google Fallback is enabled, a Google Search button is displayed.

## Optional View Publishing

To customize the widget and admin Blade templates, run:

```bash
php artisan vendor:publish --tag=companychat-views
```

Published views will be available in your application's `resources/views/vendor` directory.

## Security

For production environments, protect all `/company-chat/admin/*` routes using your application's authentication and admin authorization middleware.

Do not leave the admin management routes publicly accessible.

## Package Information

- **Package Name:** `sabbirahmed/company-chat`
- **Framework:** Laravel
- **Package Manager:** Composer
- **Frontend:** Blade
- **Author:** Sabbir Ahmed

## Author

**Sabbir Ahmed**

Laravel Developer & Software Engineer

## Support

If you find a bug or have a feature request, please open an issue in the package's GitHub repository.




# Laravel Company Chat Widget ও Knowledge Base

[![Packagist](https://img.shields.io/packagist/v/sabbirahmed/company-chat)](https://packagist.org/packages/sabbirahmed/company-chat)
[![License](https://img.shields.io/packagist/l/sabbirahmed/company-chat)](https://packagist.org/packages/sabbirahmed/company-chat)

একটি রেডি-টু-ইউজ **Laravel Company Chat Widget ও Knowledge Base Package**, যা Composer-এর মাধ্যমে সহজেই ইনস্টল করা যায়।

এই প্যাকেজের মাধ্যমে যেকোনো Laravel ওয়েবসাইটে ফ্লোটিং চ্যাট উইজেট, কাস্টমাইজযোগ্য নলেজ বেস, অ্যাডমিন ম্যানেজমেন্ট প্যানেল এবং Google Search Fallback যুক্ত করা যাবে।

## ফিচারসমূহ

- ফ্লোটিং চ্যাট আইকন ও পপআপ চ্যাট উইন্ডো।
- যেকোনো Laravel Blade লেআউটে সহজে যুক্ত করা যায়।
- অ্যাডমিন প্যানেল থেকে প্রশ্ন ও উত্তর ম্যানেজমেন্ট।
- কি-ওয়ার্ডের মাধ্যমে উত্তর খোঁজার ব্যবস্থা।
- পূর্বনির্ধারিত প্রশ্নের বাটন।
- চ্যাটবটের নাম পরিবর্তনের সুবিধা।
- ওয়েলকাম মেসেজ পরিবর্তনের সুবিধা।
- থিম কালার পরিবর্তনের সুবিধা।
- চ্যাট উইজেট চালু ও বন্ধ করার ব্যবস্থা।
- উত্তর পাওয়া না গেলে Google Search Fallback।
- ডাটাবেজের মাধ্যমে সেটিংস নিয়ন্ত্রণ।
- আলাদা অ্যাডমিন রাউট।
- Blade View কাস্টমাইজ করার সুবিধা।
- কোনো এক্সটার্নাল AI API প্রয়োজন নেই।

## ইনস্টলেশন

### ধাপ ১: প্যাকেজ ইনস্টল করুন

```bash
composer require sabbirahmed/company-chat
```

### ধাপ ২: ডাটাবেজ মাইগ্রেশন চালান

```bash
php artisan migrate
```

### ধাপ ৩: ডিফল্ট ডাটা যুক্ত করুন

```bash
php artisan db:seed --class="SabbirAhmed\CompanyChat\Database\Seeders\CompanyChatSeeder"
```

### ধাপ ৪: চ্যাট উইজেট যুক্ত করুন

আপনার মূল Blade লেআউট ফাইল ওপেন করুন।

```text
resources/views/layouts/app.blade.php
```

বন্ধ করার `</body>` ট্যাগের ঠিক আগে নিচের কোড যুক্ত করুন:

```blade
@include('companychat::widget')
```

উদাহরণ:

```blade
    @include('companychat::widget')
</body>
</html>
```

এখন আপনার ওয়েবসাইটে চ্যাট উইজেট ব্যবহার করার জন্য প্রস্তুত।

## অ্যাডমিন প্যানেল

আপনার বিদ্যমান অ্যাডমিন প্যানেলে নিচের রাউটগুলো যুক্ত করুন।

| রাউটের নাম | কাজ |
|---|---|
| `companychat.admin.faqs` | প্রশ্ন, উত্তর, কি-ওয়ার্ড ও প্রিসেট বাটন ম্যানেজমেন্ট |
| `companychat.admin.settings` | চ্যাট উইজেটের সেটিংস ম্যানেজমেন্ট |

### অ্যাডমিন মেনু লিংক

```blade
<a href="{{ route('companychat.admin.faqs') }}">
    Chat FAQs
</a>

<a href="{{ route('companychat.admin.settings') }}">
    Chat Settings
</a>
```

## চ্যাট সেটিংস

অ্যাডমিন প্যানেল থেকে নিচের সেটিংসগুলো পরিবর্তন করা যাবে।

| সেটিংস | কাজ |
|---|---|
| Bot Name | চ্যাটবটের নাম পরিবর্তন |
| Welcome Message | ভিজিটরকে স্বাগত জানানোর মেসেজ |
| Theme Color | চ্যাট উইজেটের প্রধান কালার পরিবর্তন |
| Widget Visibility | চ্যাট উইজেট চালু বা বন্ধ করা |
| Google Fallback | Google Search Fallback চালু বা বন্ধ করা |

## যেভাবে কাজ করে

১. ভিজিটর ফ্লোটিং চ্যাট আইকনে ক্লিক করবেন।

২. ওয়েলকাম মেসেজসহ চ্যাট উইন্ডো ওপেন হবে।

৩. ভিজিটর প্রশ্ন লিখবেন অথবা প্রিসেট প্রশ্নের বাটনে ক্লিক করবেন।

৪. সিস্টেম কি-ওয়ার্ডের মাধ্যমে ডাটাবেজে উত্তর খুঁজবে।

৫. সঠিক উত্তর পাওয়া গেলে চ্যাটবটে সেটি দেখাবে।

৬. উত্তর পাওয়া না গেলে এবং Google Fallback চালু থাকলে Google Search বাটন দেখাবে।

## Blade View কাস্টমাইজেশন

চ্যাট উইজেট এবং অ্যাডমিন Blade টেমপ্লেট কাস্টমাইজ করতে নিচের কমান্ড চালান:

```bash
php artisan vendor:publish --tag=companychat-views
```

পাবলিশ করা ভিউগুলো আপনার অ্যাপ্লিকেশনের `resources/views/vendor` ডিরেক্টরিতে পাওয়া যাবে।

## নিরাপত্তা

প্রোডাকশন ওয়েবসাইটে `/company-chat/admin/*` রাউটগুলো অবশ্যই আপনার Laravel প্রজেক্টের Auth এবং Admin Middleware দিয়ে সুরক্ষিত করুন।

অ্যাডমিন ম্যানেজমেন্ট রাউটগুলো পাবলিক রাখা উচিত নয়।

## প্যাকেজের তথ্য

- **প্যাকেজের নাম:** `sabbirahmed/company-chat`
- **ফ্রেমওয়ার্ক:** Laravel
- **প্যাকেজ ম্যানেজার:** Composer
- **ফ্রন্টএন্ড:** Blade
- **ডেভেলপার:** Sabbir Ahmed

## ডেভেলপার

**Sabbir Ahmed**

Laravel Developer & Software Engineer

## সাপোর্ট

কোনো বাগ পাওয়া গেলে অথবা নতুন ফিচারের প্রয়োজন হলে প্যাকেজের GitHub Repository-তে Issue তৈরি করতে পারেন।
