#!/usr/bin/env python3
"""Builds the "sofa cleaning" service page (breadcrumb → neighbourhoods) as Elementor data.

usage: build-page.py MEDIA.json PAGE > page.json      ({"page": [...]}); PAGE is a module in content/pages/
MEDIA.json maps the asset names used below to {"id":..,"url":..} in the target site's media library.
"""
import json, sys

sys.path.insert(0, __file__.rsplit("/", 1)[0])
from elements import *  # noqa: F401,F403
import elements

elements._n = 100000  # own id range: atomic style classes are global, header/footer use the low numbers

media.update(json.load(open(sys.argv[1])))

sys.path.insert(0, __file__.rsplit("/", 1)[0] + "/pages")
C = __import__(sys.argv[2]).PAGE  # the texts, pictures and icons of one service page

from blocks import *  # noqa: E402,F401,F403

ORDER_URL = "/%D8%B3%D9%81%D8%A7%D8%B1%D8%B4-%D8%A2%D9%86%D9%84%D8%A7%DB%8C%D9%86/"
PHONE_URL = "tel:0218564712"

# ---- intro: breadcrumb, title, order link, four tiles, four facts
crumb_list = crumbs([("مبل شو", "/"), ("خدمات ما", "/#services"), (C["crumb"], "#")])

title = col([
    h(C["title"], "h1", 28, mobile={"font_size": 21}, text_align="center"),
    p(C["intro"], 16, mobile={"font_size": 14}, text_align="center"),
    button("سفارش آنلاین", ORDER_URL, "store-blue", "ms-link-line"),
], {"align_items": "center", "gap": 16, "width": "100%"}, title="تیتر صفحه")
fx(title, "ms-fx-intro")


def photo(name, offset):
    return fx(col([image(name, css={"width": "100%", "height": 456, "object_fit": "cover"}, mobile={"height": 230})],
                  {"width": "23%", "padding": [offset, 0, 0, 0]}, mobile={"width": "48%", "padding": [0, 0, 0, 0]}), "ms-fx-photo")


works_card = fx(col([
    fx(image("ico-pdf-" + C["art"], css={"width": 153, "height": 200}, mobile={"width": 76, "height": 100}), "ms-works-art"),
    button("نمونه کار ها", "#works"),
], {"align_items": "center", "justify_content": "space-between", "width": "23%", "height": 456, "padding": [72, 0, 40, 0],
    "border_width": 1, "border_style": "solid", "border_color": BRAND, "overflow": "hidden"},
    mobile={"width": "48%", "height": 230, "padding": [32, 0, 16, 0]}, title="کارت نمونه کار"), "ms-works-card", "ms-fx-spot")

tiles = box([photo(C["photos"][0], 20), photo(C["photos"][1], 68), works_card,
             photo(C["photos"][2], 44)],
            {"align_items": "flex-start", "justify_content": "space-between", "width": "100%", "padding": [22, 0, 0, 0]},
            mobile={"flex_wrap": "wrap", "gap": 12, "padding": [0, 0, 0, 0]}, title="تصاویر")
fx(tiles, "ms-fx-tiles")


facts = widget("ms-features", {"_margin": pad(58, 0, 0, 0), "_margin_mobile": pad(0, 0, 0, 0), "variant": "line", "items": items([
    dict(icon(i), kicker=k, title=t, **({"active": "yes"} if n == 1 else {})) for n, (i, k, t) in enumerate(C["facts"])])})

intro = band([crumb_list, title, tiles, facts], top=16, bottom=96, title="معرفی خدمت", gap=30)

# ---- portfolio
works = band([
    head("works", "نمونه‌کارهای", C["works_title"], C["works_text"], on_dark=True),
    widget("ms-before-after", dict({"rotate": "yes", "items": items([
        {"name": name, "before": img(before), "after": img(after) if after else {"url": "", "id": ""},
         **({"composite": "yes"} if half == "composite" else {"half": "yes"} if half else {})} for name, before, after, half in C["works"]])},
        **({"plain": "yes"} if C.get("plain_gallery") else {"arrows": "yes"}))),
], bg="#0c090c", top=92, bottom=124, gap=53, title="نمونه کارها", css_id="works")

# ---- price table and its note
price_table = widget("ms-table", {"caption": C["table_caption"], **({"head1": C["table_head"]} if "table_head" in C else {}), "rows": items([
    dict({"name": n, "unit": u, "price": pr}, **({"link": {"url": PHONE_URL}} if pr == "استعلام هزینه" else {})) for n, u, pr in C["rows"]]),
    "_css_classes": "ms-fx-rise"})


def fact(label, value, unit=""):
    share = "%d%%" % (100 // len(C["note_facts"]))
    row = [p(value, 18, DARK, font_weight="800")]
    if unit:
        fx(row[0], "ms-fx-count")
        row.append(p(unit, 14))
    return col([p(label, 13), box(row, {"gap": 8, "align_items": "center"})], {"align_items": "center", "width": share}, mobile={"width": "100%"})


def aside(kicker, title_):
    return col([p(kicker, 13), p(title_, 16, DARK, font_weight="800")], {"gap": 12})


BETWEEN = {"width": "100%", "justify_content": "space-between", "align_items": "center", "gap": 12}

note = fx(col([
    box([icon_image("info", 72),
         col([h("هزینه نهایی چگونه تعیین می‌شود؟", "h3", 18),
              p(C["note"])], {"width": "90%", "gap": 15})],
        {"gap": 24, "align_items": "flex-start", "width": "100%"}, mobile={"gap": 8}),
    box([fact(*f) for f in C["note_facts"]], {"width": "100%"}, mobile={"flex_wrap": "wrap", "gap": 16}),
    box([], {"width": "100%", "height": 1, "min_height": 1, "background": LINE}),
    box([aside("برای اطلاع از هزینه دقیق سفارش", "با کارشناسان مبل شو در ارتباط باشید"),
         button("استعلام هزینه", PHONE_URL, "phone-cyan", "ms-link-line ms-link-phone", color=DARK, chevron=False)], BETWEEN, mobile={"flex_wrap": "wrap"}),
], {"gap": 40, "width": "100%", "padding": [48, 48, 48, 48], "border_width": 1, "border_style": "solid", "border_color": "#22b8e8"},
    mobile={"padding": [20, 16, 20, 16], "gap": 20}, title="توضیح هزینه"), "ms-fx-rise", "ms-fx-glow")


def article(title_text, body):
    return col([h(title_text, "h3", 18), p(body, line_height=1.6, width="100%")], {"width": "100%", "gap": 14})


articles = col([article(t, body) for t, body in C["articles"]
], {"gap": 32, "width": "100%", "padding": [48, 0, 0, 0]}, title="متن توضیحی")

prices = band([head("tariff", "تعرفه", C["tariff_title"], C["tariff_text"]),
                  price_table, note, articles], top=93, bottom=95, gap=54, title="تعرفه")

if C.get("note_space"):
    fx(note, "ms-note-space")

# ---- furniture types
types = band([
    head(C["types_icon"], "انواع", C["types_title"], C["types_text"]),
    widget("ms-features", {"variant": "tile", "items": items([
        {"icon": "", "icon_custom": img(i), "title": t, "text": x} for i, t, x in C["types"]]), "_css_classes": "ms-tiles-%d" % len(C["types"])}),
    fx(col([p(C["material_question"], 13),
            p(C["material_answer"], 16, DARK, mobile={"font_size": 14}, font_weight="800", width="100%")],
           {"gap": 12, "width": "100%", "padding": [32, 28, 32, 28], "border_width": 1, "border_style": "solid", "border_color": LINE},
           title="جنس روکش"), "ms-fx-rise"),
], bg="#fafafa", top=92, bottom=96, gap=52, title="انواع مبلمان")

# ---- steps and the link to the comparison
steps = band([
    head("steps", "مراحل", C["steps_title"], C["steps_text"]),
    widget("ms-features", {"variant": "steps", "items": items([dict(icon(i), title=t, text=x) for i, t, x in C["steps"]]), "_css_classes": "ms-fx-rise"}),
] + ([box([aside("تفاوت دستگاه‌های شست‌وشو چیست؟", "با ویژگی‌ها و تفاوت دستگاه ایرانی و کارچر آلمان آشنا شوید"),
           button("مقایسه دستگاه‌ها", "/#compare", cls="ms-link-muted", color=DARK)], BETWEEN, mobile={"flex_wrap": "wrap"})] if C.get("compare") else []),
    top=92, bottom=51, gap=46, title="مراحل")

# ---- neighbourhoods
areas = band([
    head("area", "", "محله‌های <strong>تحت پوشش</strong> مبل‌شو", C["areas_text"]),
    widget("ms-areas", {"items": items([
        {"name": "مرکز تهران", "hoods": "جنت آباد\nپونک\nفردوسی\nمرزداران\nچیتگر\nشهرک غرب\nیوسف آباد"},
        {"name": "شمال", "hoods": "تجریش\nنیاوران\nولنجک\nزعفرانیه\nالهیه"},
        {"name": "شمال شرقی", "hoods": "پاسداران\nلویزان\nحکیمیه\nاقدسیه"},
        {"name": "شمال غربی", "hoods": "پونک\nشهر زیبا\nشهرک غرب\nمرزداران\nجنت آباد"},
        {"name": "جنوب", "hoods": "نازی آباد\nجوادیه"},
        {"name": "جنوب غرب", "hoods": "یافت آباد\nعبدل آباد"},
    ])}),
], top=40, gap=34, bottom=36, title="محله‌ها")

print(json.dumps({"page": [intro, works, prices, types, steps, areas]}, ensure_ascii=False))
