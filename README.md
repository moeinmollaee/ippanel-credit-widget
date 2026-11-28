# IPPanel Credit Widget

WordPress plugin that shows your [IPPanel](https://ippanel.com) SMS panel credit on the admin dashboard.

**Author:** [Moein Mollaee](https://moeinmollaee.com)  
**Version:** 1.0.0  
**License:** [GPL-2.0-or-later](LICENSE)  
**Requires:** WordPress 5.0+, PHP 7.2+

---

## English

### Features

- Dashboard widget with live SMS panel credit
- Settings page for IPPanel username and password
- Low-credit warning (below 500,000 Rials)
- One-click refresh via AJAX
- Bilingual UI: follows the WordPress admin locale (`en_*` / `fa_IR`)
- RTL-aware layout when the site language is Persian

### Installation

1. Download the latest release ZIP, **or** clone this repository into `wp-content/plugins/ippanel-credit-widget`.
2. In WordPress admin go to **Plugins → Installed Plugins** and activate **IPPanel Credit Widget**.
3. Open **Settings → IPPanel Credit** and enter your panel credentials.
4. Check the **SMS Panel Credit** widget on the Dashboard.

### Configuration

| Setting | Description |
|---------|-------------|
| Username | IPPanel.com panel username |
| Password | IPPanel.com panel password |

Credentials are stored only in the WordPress options table on your site. They are **never** included in this repository.

### Development

```text
ippanel-credit-widget/
├── ippanel-credit-widget.php   # Main plugin file
├── index.php                   # Directory guard
├── languages/                  # Translation files (.pot / .po / .mo)
├── LICENSE
└── README.md
```

Text domain: `ippanel-credit-widget`  
Domain path: `/languages`

### Security notes for contributors

Do not commit:

- Real usernames, passwords, API keys, or tokens
- `.env` files or local `wp-config.php`
- Site dumps, exports, or customer data

---

## فارسی

افزونه وردپرس برای نمایش اعتبار پنل پیامکی [ippanel](https://ippanel.com) در پیشخوان مدیریت.

**نویسنده:** [معین ملایی](https://moeinmollaee.com)  
**نسخه:** ۱.۰.۰  
**لایسنس:** GPL-2.0-or-later  
**نیازمندی‌ها:** وردپرس ۵.۰ به بالا، PHP ۷.۲ به بالا

### امکانات

- ویجت داشبورد برای نمایش اعتبار پنل پیامک
- صفحه تنظیمات برای نام کاربری و رمز عبور
- هشدار کمبود اعتبار (کمتر از ۵۰۰٬۰۰۰ ریال)
- بروزرسانی یک‌کلیکه با AJAX
- رابط دوزبانه مطابق زبان پیشخوان وردپرس (فارسی / انگلیسی)
- پشتیبانی از چینش راست‌به‌چپ وقتی زبان سایت فارسی است

### نصب

1. فایل ZIP انتشار را دانلود کنید، **یا** این مخزن را در مسیر `wp-content/plugins/ippanel-credit-widget` کلون کنید.
2. از **افزونه‌ها → افزونه‌های نصب‌شده**، افزونه **ویجت اعتبار ippanel** را فعال کنید.
3. به **تنظیمات → اعتبار ippanel** بروید و اطلاعات ورود پنل را وارد کنید.
4. ویجت **اعتبار پنل پیامکی** را در پیشخوان ببینید.

### تنظیمات

| گزینه | توضیح |
|-------|--------|
| نام کاربری | نام کاربری پنل ippanel.com |
| رمز عبور | رمز عبور پنل ippanel.com |

اطلاعات ورود فقط در جدول تنظیمات وردپرس روی سایت شما ذخیره می‌شود و **هرگز** داخل این مخزن قرار نمی‌گیرد.

### نکات امنیتی برای مشارکت‌کنندگان

این موارد را commit نکنید:

- نام کاربری، رمز عبور، کلید API یا توکن واقعی
- فایل‌های `.env` یا `wp-config.php` محلی
- دامپ سایت، خروجی‌ها یا داده مشتریان

---

## Support

Website: [moeinmollaee.com](https://moeinmollaee.com)  
IPPanel: [ippanel.com](https://ippanel.com)
