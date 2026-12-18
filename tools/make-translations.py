"""Builds languages/iran-shop-toolkit-fa_IR.po, .mo and .l10n.php from the table below.

Run from the plugin folder: python3 tools/make-translations.py
"""
import struct

FA = {
    "Product details copied. Paste them in the chat.": "مشخصات محصول کپی شد. آن را در گفتگو بچسبانید.",
    "Please choose the product options first.": "لطفاً اول گزینه‌های محصول (مثل سایز) را انتخاب کنید.",
    "Order on Telegram": "سفارش در تلگرام",
    "Order on Instagram": "سفارش در اینستاگرام",
    "Order on WhatsApp": "سفارش در واتس‌اپ",
    "Hello, I'd like to order this product:\n{product}\n{options}\nPrice: {price}\n{link}": "سلام، می‌خواهم این محصول را سفارش بدهم:\n{product}\n{options}\nقیمت: {price}\n{link}",
    "Iran Shop Toolkit": "جعبه‌ابزار فروشگاه ایرانی",
    "On": "روشن",
    "Size guide": "راهنمای سایز",
    "Size guide button": "دکمه راهنمای سایز",
    'Shows a "Size guide" button on product pages that have a size chart.': "در صفحه محصولاتی که جدول سایز دارند، دکمه «راهنمای سایز» نشان داده می‌شود.",
    "Size charts": "جدول‌های سایز",
    "Manage size charts": "مدیریت جدول‌های سایز",
    "Order by message": "سفارش با پیام",
    "Buttons on the product page that start a chat with your shop and send the product name, chosen size or color, price and link. Leave a channel empty to hide its button.": "دکمه‌هایی در صفحه محصول که گفتگو با فروشگاه را باز می‌کنند و نام محصول، سایز یا رنگ انتخاب‌شده، قیمت و لینک را می‌فرستند. اگر کانالی را خالی بگذارید، دکمه‌اش نشان داده نمی‌شود.",
    "Order buttons": "دکمه‌های سفارش",
    "Telegram username": "نام کاربری تلگرام",
    "Instagram username": "نام کاربری اینستاگرام",
    "WhatsApp number": "شماره واتس‌اپ",
    "With country code. 0912... is changed to 98912... for you.": "با کد کشور. اگر ۰۹۱۲... بنویسید، خودکار به ۹۸۹۱۲... تبدیل می‌شود.",
    "Message": "متن پیام",
    "Leave empty for the default. You can use {product}, {options}, {price} and {link}.": "برای متن پیش‌فرض خالی بگذارید. می‌توانید از {product}، {options}، {price} و {link} استفاده کنید.",
    "Persian display": "نمایش فارسی",
    "Persian digits": "اعداد فارسی",
    "Shows prices and dates with Persian digits (۱۲۳) on the shop pages.": "قیمت‌ها و تاریخ‌ها در صفحه‌های فروشگاه با اعداد فارسی (۱۲۳) نشان داده می‌شوند.",
    "Jalali (Shamsi) dates": "تاریخ شمسی",
    "Shows dates on the site (posts, reviews, orders in My account) in the Jalali calendar. The admin area keeps Gregorian dates, so nothing you save changes.": "تاریخ‌های سایت (نوشته‌ها، نظرها، سفارش‌ها در حساب کاربری) شمسی نشان داده می‌شوند. پیشخوان وردپرس میلادی می‌ماند، پس چیزی در اطلاعات ذخیره‌شده عوض نمی‌شود.",
    "Size chart": "جدول سایز",
    "Add size chart": "افزودن جدول سایز",
    "Edit size chart": "ویرایش جدول سایز",
    "No size charts yet.": "هنوز جدول سایزی ساخته نشده.",
    "Size table": "جدول",
    "Show for these categories": "نمایش برای این دسته‌ها",
    "Size | Chest (cm) | Length (cm) | Sleeve (cm)\nM | 104 | 70 | 22\nL | 110 | 72 | 23\nXL | 116 | 74 | 24": "سایز | دور سینه (سانتی‌متر) | قد (سانتی‌متر) | آستین (سانتی‌متر)\nM | 104 | 70 | 22\nL | 110 | 72 | 23\nXL | 116 | 74 | 24",
    "One row per line. Split the cells with | (the first row is the header). The text in the editor above appears under the table, for example how to measure.": "هر ردیف در یک خط. خانه‌ها را با | جدا کنید (ردیف اول عنوان ستون‌هاست). متنی که در ویرایشگر بالا بنویسید زیر جدول می‌آید، مثلاً روش اندازه‌گیری.",
    "Preview": "پیش‌نمایش",
    "No product categories yet.": "هنوز دسته‌بندی محصولی وجود ندارد.",
    "Products in these categories, and in their sub-categories, show this chart.": "محصولات این دسته‌ها و زیردسته‌هایشان این جدول را نشان می‌دهند.",
    "Automatic (by category)": "خودکار (بر اساس دسته)",
    "No size chart": "بدون جدول سایز",
    "Close": "بستن",
    "Iran Shop Toolkit: size guides and order buttons need WooCommerce. Jalali dates and Persian digits still work.": "جعبه‌ابزار فروشگاه ایرانی: راهنمای سایز و دکمه‌های سفارش به ووکامرس نیاز دارند. تاریخ شمسی و اعداد فارسی بدون آن هم کار می‌کنند.",
    "Settings": "تنظیمات",
}

HEADER = (
    "Project-Id-Version: Iran Shop Toolkit 1.0.0\n"
    "Language: fa_IR\n"
    "MIME-Version: 1.0\n"
    "Content-Type: text/plain; charset=UTF-8\n"
    "Content-Transfer-Encoding: 8bit\n"
    "Plural-Forms: nplurals=1; plural=0;\n"
    "X-Domain: iran-shop-toolkit\n"
)


def po_quote(text):
    text = text.replace("\\", "\\\\").replace('"', '\\"')
    lines = text.split("\n")
    if len(lines) == 1:
        return '"' + text + '"'
    out = ['""']
    for i, line in enumerate(lines):
        out.append('"' + line + ("\\n" if i < len(lines) - 1 else "") + '"')
    return "\n".join(out)


def write_po(path):
    parts = ['msgid ""\nmsgstr ""\n' + "\n".join('"' + l.replace('"', '\\"') + '\\n"' for l in HEADER.strip("\n").split("\n")) + "\n"]
    for src, dst in FA.items():
        parts.append("msgid " + po_quote(src) + "\nmsgstr " + po_quote(dst) + "\n")
    open(path, "w", encoding="utf-8").write("\n".join(parts))


def write_mo(path):
    entries = sorted([("", HEADER)] + list(FA.items()), key=lambda e: e[0].encode("utf-8"))
    ids = [e[0].encode("utf-8") for e in entries]
    strs = [e[1].encode("utf-8") for e in entries]
    n = len(entries)
    key_start = 7 * 4 + 16 * n
    ids_blob, offsets_ids = b"", []
    for s in ids:
        offsets_ids.append((len(s), key_start + len(ids_blob)))
        ids_blob += s + b"\0"
    val_start = key_start + len(ids_blob)
    strs_blob, offsets_strs = b"", []
    for s in strs:
        offsets_strs.append((len(s), val_start + len(strs_blob)))
        strs_blob += s + b"\0"
    out = struct.pack("<Iiiiiii", 0x950412DE, 0, n, 28, 28 + 8 * n, 0, 0)
    for length, off in offsets_ids:
        out += struct.pack("<ii", length, off)
    for length, off in offsets_strs:
        out += struct.pack("<ii", length, off)
    open(path, "wb").write(out + ids_blob + strs_blob)


def php_str(text):
    return "'" + text.replace("\\", "\\\\").replace("'", "\\'") + "'"


def write_l10n_php(path):
    rows = ",\n".join("\t\t" + php_str(k) + " => " + php_str(v) for k, v in FA.items())
    open(path, "w", encoding="utf-8").write(
        "<?php\n// Generated by tools/make-translations.py.\nreturn array(\n"
        "\t'domain' => 'iran-shop-toolkit',\n\t'language' => 'fa_IR',\n"
        "\t'plural-forms' => 'nplurals=1; plural=0;',\n"
        "\t'messages' => array(\n" + rows + ",\n\t),\n);\n"
    )


base = "languages/iran-shop-toolkit-fa_IR"
write_po(base + ".po")
write_mo(base + ".mo")
write_l10n_php(base + ".l10n.php")
print("wrote", len(FA), "strings")
