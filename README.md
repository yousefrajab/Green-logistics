<div align="center">

# جود · Jood — The Food-Saving Chain

### Connecting surplus food from hotels and restaurants to charities, delivered by volunteer drivers
### سلسلة حفظ النعمة: من فائض الفنادق والمطاعم إلى الجمعيات الخيرية

![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![Tailwind](https://img.shields.io/badge/Tailwind-3-06B6D4?logo=tailwindcss&logoColor=white)
![Alpine.js](https://img.shields.io/badge/Alpine.js-8BC0D0?logo=alpinedotjs&logoColor=black)
![Sanctum](https://img.shields.io/badge/Sanctum-API%20tokens-FF2D20)
![PHPUnit](https://img.shields.io/badge/PHPUnit-11-366488)

**English** · [العربية](#-جود--بالعربية)

</div>

---

## What it does

Jood cuts food waste by linking **hotels and restaurants** (surplus, still-edible food), **charities** (beneficiaries) and **delivery drivers**, under a **system admin** who verifies accounts. Every handover is documented: verification code, official receipt, ratings. Fully Arabic (RTL) with its own warm visual identity.

## Listing lifecycle

```
available  →  reserved  →  picked_up  →  completed
    ↓
 expired   (automatically, when the expiry time passes unreserved)
```

1. A **donor** posts surplus food: title, quantity, category, expiry time, GPS location, optional photo.
2. A **charity** reserves it. A **verification code** is generated and every active driver is notified instantly (email, SMS, WhatsApp).
3. A **driver** accepts, picks up from the donor, then delivers.
4. On delivery the driver enters the code **only the charity holds**. A match completes the order and issues an **official receipt** to both sides.
5. Either party can cancel while `reserved` / `picked_up`; the meal returns to the pool and the driver is notified.
6. A scheduled task runs every minute and expires stale listings, protecting food safety.

## Highlights

- **4 roles** with an approval workflow: donors and charities wait for admin verification; admins can only be created from the CLI (`php artisan app:create-admin`), never from a public form.
- **AI features** (OpenAI): checks that an uploaded photo really shows food, generates descriptions and allergen warnings, and writes a printable **environmental-impact report** for donors.
- **Developer API:** donors can issue a scoped Sanctum token (`listings:create`, one year) so a hotel's **POS system posts donations automatically** via `POST /api/v1/listings`.
- **Real-time notifications** across email, SMS (Twilio) and WhatsApp (UltraMsg).
- **Trust layer:** ratings between donor, charity and driver, a leaderboard of top donors, private chat per order.
- **Simulation mode:** the whole project runs with **no paid API key**. Without `OPENAI_API_KEY`, Twilio or UltraMsg credentials, each service falls back to safe mock output or logs instead of failing.
- **Tested:** 12 PHPUnit feature-test files, 16 migrations, 20 controllers.

## Stack

| Layer | Tech |
|---|---|
| Backend | PHP 8.2+, Laravel 12 |
| Auth | Laravel Breeze (sessions) + Sanctum (API tokens) |
| Database | SQLite for dev (switch to MySQL/PostgreSQL in `.env`) |
| Frontend | Blade, Alpine.js, Tailwind CSS 3, Vite |
| Integrations (all optional) | OpenAI, Twilio, UltraMsg |

## Run locally

Requires PHP 8.2+, Composer, Node.js.

```bash
composer install
cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate
npm install && npm run build        # or: npm run dev
php artisan app:create-admin        # interactive admin account
php artisan serve                   # http://127.0.0.1:8000
```

In production, run Laravel's scheduler from cron so expired listings are closed automatically. The complete Arabic guide (roles, flows, API) is in [`docs/GUIDE.ar.md`](docs/GUIDE.ar.md).

## Author

**Yousef R. A. Al Khateeb** · Computer Systems Engineer · Gaza, Palestine
[GitHub](https://github.com/yousefrajab) · [LinkedIn](https://www.linkedin.com/in/yousef-al-khateeb) · [Portfolio](https://yousefrajab.github.io/portfolio/) · yousefrajab2018@gmail.com

---

<div dir="rtl" align="right">

## 🇵🇸 جود — بالعربية

**منصة لوجستية** تربط **الفنادق والمطاعم** (فائض الطعام الصالح) بـ**الجمعيات الخيرية** (المستفيدون) و**مناديب التوصيل**، بإشراف **إدارة النظام** التي توثّق الحسابات. الهدف: تقليل هدر الطعام وإيصاله بأمان وشفافية، مع توثيق كل تسليم بكود تحقق وإيصال رسمي وتقييمات. مبنية بـ **Laravel 12** وواجهة عربية كاملة (RTL).

### دورة حياة الإعلان
`available ← reserved ← picked_up ← completed`، و`expired` تلقائياً عند انتهاء الصلاحية دون حجز.

### أبرز ما فيها
- **4 أدوار** بآلية موافقة؛ حساب الأدمن يُنشأ من الطرفية فقط.
- **ذكاء اصطناعي:** التأكد أن الصورة طعام فعلاً، وتوليد الوصف وتحذيرات الحساسية، وتقرير أثر بيئي قابل للطباعة.
- **API للمطورين:** رمز Sanctum بصلاحية محددة لربط نظام الكاشير في الفندق فينشر التبرعات تلقائياً.
- **إشعارات لحظية** بالبريد وSMS وواتساب، **تقييمات**، **لوحة صدارة**، ودردشة لكل طلب.
- **وضع محاكاة:** يعمل المشروع كاملاً **دون أي مفتاح مدفوع**.
- **12 ملف اختبار** و16 ترحيلاً و20 متحكماً.

التشغيل في قسم **Run locally** أعلاه، والدليل العربي الكامل في [`docs/GUIDE.ar.md`](docs/GUIDE.ar.md).

</div>
