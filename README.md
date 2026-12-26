# Iran Shop Toolkit

Free WooCommerce tools for Iranian online shops, especially clothing stores.

<a href="https://nowpayments.io/donation/aliihjt"><img src="https://img.shields.io/badge/Donate_with-crypto-F7931A?style=for-the-badge&logo=bitcoin&logoColor=white" alt="Donate with crypto" height="35"></a>

- **Size guide**: make a size chart once, link it to product categories, and a "Size guide" button opens it in a pop-up on every product page in those categories.
- **Order by message**: Telegram, Instagram and WhatsApp buttons on the product page. They open a chat with your shop with the product name, the chosen size or color, the price and the link already written (or copied, where the app can't fill it in).
- **Persian digits**: prices and dates show as ۱۲۳ instead of 123.
- **Jalali (Shamsi) dates**: dates on the site (posts, reviews, orders in My account) show in the Jalali calendar. The admin area stays Gregorian, so no saved data changes.

Fully translated into Persian, right-to-left ready, no tracking, no external services.

## Install

1. Download **iran-shop-toolkit.zip** from [Releases](../../releases/latest).
2. In WordPress: **Plugins › Add New › Upload Plugin**, choose the zip, **Install Now**, then **Activate**.
3. Open **WooCommerce › Iran Shop Toolkit** and fill in your Telegram, Instagram or WhatsApp.

Needs WordPress 6.0+, PHP 7.4+ and WooCommerce 7.0+. The Jalali dates and Persian digits also work without WooCommerce.

## Make a size chart

1. **Products › Size charts › Add size chart**.
2. Type the table, one row per line, cells split with `|`. The first row is the header:

   ```
   سایز | دور سینه | قد
   M | 104 | 70
   L | 110 | 72
   XL | 116 | 74
   ```

3. Tick the categories it is for (sub-categories are included). Text in the editor appears under the table, for example how to measure.
4. To change it for one product, use the **Size chart** box on the product's edit screen: Automatic, No size chart, or a specific chart.

## Order message

The default message is:

```
سلام، می‌خواهم این محصول را سفارش بدهم:
{product}
{options}
قیمت: {price}
{link}
```

You can write your own in the settings. A line whose placeholder is empty (for example `{options}` on a product without sizes) is left out. On a variable product, the buttons first ask the customer to choose the size and color.

| Channel | What happens |
|---|---|
| WhatsApp | Opens the chat with the message typed in. |
| Telegram | Opens the chat with the message typed in, and copies it too for older Telegram apps. |
| Instagram | Opens Direct and copies the message, so the customer pastes it. |

## Notes

- If you already use another Jalali date plugin (such as Parsi Date), turn off **Jalali (Shamsi) dates** here so dates aren't converted twice.
- Machine dates (feeds, `datetime` attributes, `Y-m-d` fields) stay Gregorian on purpose.
- Deleting the plugin removes its settings. Size charts stay, in case you install it again.

## Translations

The Persian translation lives in `languages/`. To change it, edit the table in `tools/make-translations.py` and run:

```bash
python3 tools/make-translations.py
```

## فارسی

افزونه‌ی رایگان ووکامرس برای فروشگاه‌های اینترنتی ایرانی، مخصوصاً فروشگاه‌های پوشاک: جدول سایز با پنجره‌ی بازشو، دکمه‌های سفارش در تلگرام، اینستاگرام و واتس‌اپ با مشخصات محصول، اعداد فارسی و تاریخ شمسی. فایل zip را از بخش Releases دانلود کنید و از **افزونه‌ها › افزودن › بارگذاری افزونه** نصب کنید.

## License

GPL-2.0-or-later. Made by [Alireza Hajati](https://github.com/aliihjt).
