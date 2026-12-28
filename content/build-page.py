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

MUTED, DARK, BRAND, LINE = "#79697b", "#0c090c", "#2141bc", "#e7e4e7"


def img(name):
    return {"url": media[name]["url"], "id": media[name]["id"]}


def items(rows):
    return [dict(r, _id=uid()) for r in rows]


def icon(name):
    return {"icon": name, "icon_custom": {"url": "", "id": ""}}


def widget(kind, settings, *classes):
    if classes:
        settings["_css_classes"] = " ".join(classes)
    return {"id": uid(), "elType": "widget", "widgetType": kind, "elements": [], "isInner": False, "settings": settings}


def col(children, css=None, **kw):
    return box(children, dict({"flex_direction": "column", "gap": 8}, **(css or {})), **kw)


def p(value, size=15, color=MUTED, mobile=None, **css):
    return text(value, css=dict({"font_size": size, "color": color, "width": "auto"}, **css), mobile=mobile)


def h(value, tag, size, mobile=None, **css):
    return heading(value, tag, css=dict({"font_size": size, "font_weight": "800", "color": DARK}, **css), mobile=mobile)


def band(children, bg=None, top=80, bottom=80, title=None, css_id=None, gap=40, head_gap=None):
    inner = box(children, {"flex_direction": "column", "width": "100%", "max_width": 1384, "padding": [0, 32, 0, 32], "gap": gap},
                mobile={"padding": [0, 16, 0, 16], "gap": 24}, title="محتوا")
    css = {"padding": [top, 0, bottom, 0]}
    if bg:
        css["background"] = bg
    e = section([inner], css, tag="section", title=title, mobile={"padding": [min(top, 40), 0, min(bottom, 40), 0]})
    if css_id:
        e["settings"]["_cssid"] = T("string", css_id)
    return e


def head(ico, strong, light, sub, on_dark=False):
    title = widget("heading", {"title": ("<strong>%s</strong> %s" % (strong, light)) if strong else light, "header_size": "h2", "_element_width": "auto",
                               "title_color": "#ffffff" if on_dark else DARK, "typography_typography": "custom",
                               "typography_font_size": px(24), "typography_font_size_mobile": px(18), "typography_font_weight": "400",
                               "typography_line_height": {"unit": "em", "size": 1.6}})
    return fx(box([icon_image(ico), title, p(sub, 16, "#b5adb7" if on_dark else MUTED, mobile={"font_size": 13})],
                  {"align_items": "center", "flex_wrap": "wrap", "gap": 26, "width": "100%"}, mobile={"gap": 12}, title="عنوان بخش"), "ms-fx-rise")


def icon_image(name, w=32):
    return image("ico-pdf-" + name, css={"width": w, "height": w})


def button(label, url, ico="", cls="", color=BRAND, chevron=True):
    m = media.get("ico-pdf-" + ico)
    return widget("ms-button", {
        "text": label, "link": {"url": url}, "icon": {"library": "svg", "value": {"id": m["id"], "url": m["url"]}} if m else {"library": "", "value": ""},
        "color": color, "icon_color": "#22b8e8" if ico == "phone-cyan" else color, "icon_size": px(20), "_element_width": "auto",
        "height": px(48), "padding": pad(0, 8, 0, 8),
        "typography_typography": "custom", "typography_font_size": px(14), "typography_font_weight": "700",
    }, *filter(None, [cls, "ms-fx-more" if chevron else ""]))


ORDER_URL = "/#order"
PHONE_URL = "tel:0218564712"

# ---- intro: breadcrumb, title, order link, four tiles, four facts
crumbs = widget("ms-list", {"title": "", "direction": "row", "underline": "", "label": "مسیر صفحه",
                        "items": items([{"text": "مبل شو", "link_type": "url", "link": {"url": "/"}},
                                        {"text": "خدمات ما", "link_type": "url", "link": {"url": "/#services"}},
                                        {"text": C["crumb"], "link_type": "url", "link": {"url": "#"}}]),
                        "_css_classes": "ms-crumbs"})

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

intro = band([crumbs, title, tiles, facts], top=16, bottom=96, title="معرفی خدمت", gap=30)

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
    top=92, bottom=61, gap=46, title="مراحل")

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
], top=40, gap=40, title="محله‌ها")

print(json.dumps({"page": [intro, works, prices, types, steps, areas]}, ensure_ascii=False))
