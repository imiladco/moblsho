# Moblshoo Core

ویجت‌های اختصاصی المنتور برای سایت مبل شو.

- `includes/widgets/` — سربرگ، هیرو و محاسبه قیمت، سرتیتر، مزیت‌ها، قبل و بعد، خدمات، مقایسه پشت‌ورو، نظرات، برندها، نقشه پوشش، سوالات، بنر تماس، فوتر
- `content/build-home.py` — ساخت دادهٔ المنتور صفحهٔ اصلی (برگهٔ 3207)

فایل نصبی:

```
git archive --prefix=moblshoo-core/ -o moblshoo-core.zip HEAD moblshoo-core.php includes assets README.md
```

## فرم سفارش آنلاین (ویجت «فرم سفارش آنلاین»)

- قیمت‌ها، ساعت‌ها و ایمیل دریافت سفارش از تنظیمات ویجت تغییر می‌کنند. قیمت همیشه روی سرور دوباره حساب می‌شود.
- سفارش‌ها در پیشخوان، منوی «سفارش‌های آنلاین» ذخیره و ایمیل می‌شوند (فقط مدیر سایت می‌بیند).
- تأیید پیامکی با بهین‌پیام: کلید API را در «سفارش‌های آنلاین ← تنظیمات پیامک» وارد کنید. تا وقتی کلید خالی است فرم آزمایشی است (هر کد ۵ رقمی پذیرفته و سفارش «تأیید نشده» ثبت می‌شود).

## به‌روزرسانی افزونه

سایت خودش نسخه‌ی تازه را از `dist/` همین مخزن می‌گیرد: در «افزونه‌ها» روی «بررسی نسخه‌ی تازه» و سپس «به‌روزرسانی» بزنید. برای انتشار: نسخه را بالا ببرید، `tools/release.sh` را اجرا و `dist/` را commit کنید.

## هدر و فوتر کل سایت

فقط با المان‌های خود المنتور (فلکس‌باکس اتمی، تصویر، SVG، پاراگراف و منوی Pro) ساخته شده‌اند و در قالب‌های هدر و فوتر ویرایش می‌شوند. منو از «نمایش ← فهرست‌ها ← هدر مبل شو» می‌آید. سازنده: `content/build-theme-native.py`.

## Inner service page (sofa cleaning)

`content/build-page.py MEDIA.json > page.json` writes the page body (breadcrumb to neighbourhoods) from Elementor containers and the Moblshoo widgets. Shared element helpers live in `content/elements.py`. Widgets added for it: `ms-table` (price table), `ms-areas` (neighbourhood tabs), and the `line`, `tile` and `steps` variants of `ms-features`.
