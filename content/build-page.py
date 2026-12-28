#!/usr/bin/env python3
"""Builds the "sofa cleaning" service page (breadcrumb → neighbourhoods) as Elementor data.

usage: build-page.py MEDIA.json > page.json      ({"page": [...]})
MEDIA.json maps the asset names used below to {"id":..,"url":..} in the target site's media library.
"""
import json, sys

sys.path.insert(0, __file__.rsplit("/", 1)[0])
from elements import *  # noqa: F401,F403
import elements

elements._n = 100000  # own id range: atomic style classes are global, header/footer use the low numbers

media.update(json.load(open(sys.argv[1])))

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
    return image("ico-" + name, css={"width": w, "height": w})


def button(label, url, ico="", cls="", color=BRAND, chevron=True):
    m = media.get("ico-" + ico)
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
                                        {"text": "مبل شویی", "link_type": "url", "link": {"url": "#"}}]),
                        "_css_classes": "ms-crumbs"})

title = col([
    h("شستشوی مبلمان در محل", "h1", 28, mobile={"font_size": 21}, text_align="center"),
    p("شست‌وشوی تخصصی انواع مبلمان با تجهیزات حرفه‌ای و شوینده‌های متناسب با جنس پارچه، در محل شما و بدون نیاز به جابه‌جایی.",
      16, mobile={"font_size": 14}, text_align="center"),
    button("سفارش آنلاین", ORDER_URL, "store-blue", "ms-link-line"),
], {"align_items": "center", "gap": 16, "width": "100%"}, title="تیتر صفحه")
fx(title, "ms-fx-intro")


def photo(name, offset):
    return fx(col([image(name, css={"width": "100%", "height": 456, "object_fit": "cover"}, mobile={"height": 230})],
                  {"width": "23%", "padding": [offset, 0, 0, 0]}, mobile={"width": "48%", "padding": [0, 0, 0, 0]}), "ms-fx-photo")


works_card = fx(col([
    fx(image("ico-art", css={"width": 190, "height": 190}, mobile={"width": 96, "height": 96}), "ms-works-art"),
    button("نمونه کار ها", "#works"),
], {"align_items": "center", "justify_content": "space-between", "width": "23%", "height": 456, "padding": [72, 0, 40, 0],
    "border_width": 1, "border_style": "solid", "border_color": BRAND, "overflow": "hidden"},
    mobile={"width": "48%", "height": 230, "padding": [32, 0, 16, 0]}, title="کارت نمونه کار"), "ms-works-card", "ms-fx-spot")

tiles = box([photo("work-1", 20), photo("work-2", 68), works_card,
             photo("work-3", 44)],
            {"align_items": "flex-start", "justify_content": "space-between", "width": "100%", "padding": [22, 0, 0, 0]},
            mobile={"flex_wrap": "wrap", "gap": 12, "padding": [0, 0, 0, 0]}, title="تصاویر")
fx(tiles, "ms-fx-tiles")


facts = widget("ms-features", {"_margin": pad(58, 0, 0, 0), "_margin_mobile": pad(0, 0, 0, 0), "variant": "line", "items": items([
    dict(icon("home-in"), kicker="بدون نیاز به جابه‌جایی", title="مبلمان در منزل شما شسته می‌شود؛ بدون دردسر حمل‌ونقل"),
    dict(icon("swatch"), kicker="شست‌وشو متناسب با جنس مبل", title="روش شست‌وشو و شوینده براساس جنس و بافت مبلمان انتخاب می‌شود", active="yes"),
    dict(icon("spray"), kicker="لکه‌گیری تخصصی", title="نوع لکه و وضعیت پارچه بررسی می‌شود تا روش مناسب لکه‌گیری به کار رود"),
    dict(icon("wind"), kicker="مکش رطوبت اضافی", title="آب با دستگاه مکش جمع‌آوری می‌شود تا به خشک‌شدن مبلمان کمک کند."),
])})

intro = band([crumbs, title, tiles, facts], top=16, bottom=96, title="معرفی خدمت", gap=30)

# ---- portfolio
works = band([
    head("works", "نمونه‌کارهای", "مبل‌شویی", "تصاویر واقعی از خدمات شست‌وشوی مبلمان در محل و کیفیت اجرای کار تیم مبل‌شو.", on_dark=True),
    widget("ms-before-after", {"rotate": "yes", "arrows": "yes", "items": items([
        {"name": "صندلی", "before": img("chair-before"), "after": {"url": "", "id": ""}},
        {"name": "موکت", "before": img("carpet-before"), "after": img("carpet-after"), "half": "yes"},
        {"name": "مبل", "before": img("sofa-before"), "after": {"url": "", "id": ""}},
    ])}),
], bg="#0c090c", top=92, bottom=124, gap=53, title="نمونه کارها", css_id="works")

# ---- price table and its note
price_table = widget("ms-table", {"caption": "تعرفه شست‌وشوی مبلمان", "rows": items([
    {"name": "شست‌وشوی مبلمان", "unit": "هر نفر", "price": "۲۵۰,۰۰۰"},
    {"name": "صندلی ناهارخوری", "unit": "هر عدد", "price": "۱۱۰,۰۰۰"},
    {"name": "تشکچه و کوسن", "unit": "هر عدد", "price": "۵۰,۰۰۰"},
    {"name": "تشک خوشخواب تک‌نفره", "unit": "هر عدد", "price": "۷۰۰,۰۰۰"},
]), "_css_classes": "ms-fx-rise"})


def fact(label, value, unit=""):
    row = [p(value, 18, DARK, font_weight="800")]
    if unit:
        fx(row[0], "ms-fx-count")
        row.append(p(unit, 14))
    return col([p(label, 13), box(row, {"gap": 8, "align_items": "center"})], {"align_items": "center", "width": "33%"}, mobile={"width": "100%"})


def aside(kicker, title_):
    return col([p(kicker, 13), p(title_, 16, DARK, font_weight="800")], {"gap": 12})


BETWEEN = {"width": "100%", "justify_content": "space-between", "align_items": "center", "gap": 12}

note = fx(col([
    box([icon_image("info"),
         col([h("هزینه نهایی چگونه تعیین می‌شود؟", "h3", 18),
              p("جنس مبلمان، میزان آلودگی، نوع دستگاه و روش شست‌وشو از عوامل مؤثر بر هزینه نهایی خدمات هستند.")], {"width": "90%", "gap": 15})],
        {"gap": 44, "align_items": "flex-start", "width": "100%", "padding": [0, 20, 0, 0]}, mobile={"gap": 16, "padding": [0, 0, 0, 0]}),
    box([fact("هزینه سرویس", "طبق تعرفه تأییدشده"), fact("حداقل سفارش با دستگاه ایرانی", "۲,۰۰۰,۰۰۰", "تومان"),
         fact("حداقل سفارش با دستگاه کارچر", "۳,۵۰۰,۰۰۰", "تومان")], {"width": "100%"}, mobile={"flex_wrap": "wrap", "gap": 16}),
    box([], {"width": "100%", "height": 1, "min_height": 1, "background": LINE}),
    box([aside("برای اطلاع از هزینه دقیق سفارش", "با کارشناسان مبل شو در ارتباط باشید"),
         button("استعلام هزینه", PHONE_URL, "phone-cyan", "ms-link-line ms-link-phone", color=DARK, chevron=False)], BETWEEN, mobile={"flex_wrap": "wrap"}),
], {"gap": 40, "width": "100%", "padding": [48, 48, 48, 48], "border_width": 1, "border_style": "solid", "border_color": "#22b8e8"},
    mobile={"padding": [20, 16, 20, 16], "gap": 20}, title="توضیح هزینه"), "ms-fx-rise", "ms-fx-glow")


def article(title_text, body):
    return col([h(title_text, "h3", 18), p(body, line_height=1.6, width="100%")], {"width": "100%", "gap": 14})


articles = col([
    article("عوامل مؤثر بر هزینه شست‌وشوی مبلمان", "هزینه شست‌وشوی مبلمان براساس تعداد نفرات، نوع مبلمان، جنس روکش، میزان آلودگی و نوع تجهیزات مورد استفاده محاسبه می‌شود. مبلمانی که دارای لکه‌های عمیق یا روکش‌های حساس هستند، ممکن است به روش شست‌وشو و مراقبت تخصصی‌تری نیاز داشته باشند."),
    article("نحوه محاسبه هزینه شست‌وشو", "تعرفه شست‌وشوی مبلمان براساس ظرفیت نشیمن و هزینه شست‌وشوی صندلی‌ها، کوسن‌ها و تشکچه‌های مجزا براساس تعداد آن‌ها محاسبه می‌شود. هزینه شست‌وشوی فرش نیز بر مبنای متراژ تعیین خواهد شد."),
    article("مدت زمان شست‌وشو و خشک شدن مبلمان", "زمان موردنیاز برای شست‌وشو به تعداد مبلمان و اقلام جانبی بستگی دارد. در پاسخ منتشرشده توسط مبل‌شو در سال ۱۴۰۱، مدت شست‌وشوی معمول حدود ۱.۵ تا ۲ ساعت و خشک شدن حدود ۵ تا ۶ ساعت اعلام شده است."),
], {"gap": 32, "width": "100%", "padding": [48, 0, 0, 0]}, title="متن توضیحی")

prices = band([head("tariff", "تعرفه", "شست‌وشوی مبلمان", "هزینه شست‌وشوی انواع مبلمان و اقلام مرتبط را براساس نوع خدمت و واحد محاسبه مشاهده کنید"),
                  price_table, note, articles], top=93, bottom=95, gap=54, title="تعرفه")

# ---- furniture types
types = band([
    head("sofa", "انواع", "مبلمان قابل شست‌وشو", "انواع مبلمان با روکش‌های مختلف، متناسب با جنس، ساختار و میزان حساسیت آن‌ها شست‌وشو می‌شوند"),
    widget("ms-features", {"variant": "tile", "items": items([
        {"icon": "", "icon_custom": img("type-l"), "title": "مبل ال", "text": "شست‌وشوی بخش‌های مختلف مبلمان، قسمت‌های کنج و نشیمن‌های متصل"},
        {"icon": "", "icon_custom": img("type-modern"), "title": "مبل مدرن", "text": "انتخاب روش شست‌وشو متناسب با جنس روکش و ساختار مبلمان."},
        {"icon": "", "icon_custom": img("type-sofa"), "title": "مبل راحتی و کاناپه", "text": "شست‌وشوی نشیمن، تکیه‌گاه و دسته‌های مبلمان پارچه‌ای"},
        {"icon": "", "icon_custom": img("type-classic"), "title": "مبل کلاسیک و استیل", "text": "شست‌وشو با توجه به حساسیت روکش، تزئینات و قسمت‌های چوبی."},
    ])}),
    fx(col([p("جنس روکش مبلمان شما چیست؟", 13),
            p("کتان، مخمل، چرم، پشم، پلی‌استر، میکروفیبر، ابریشم مصنوعی و سان‌برلا. روش مناسب شست‌وشو پس از بررسی جنس و وضعیت روکش تعیین می‌شود.",
              16, DARK, mobile={"font_size": 14}, font_weight="800", width="100%")],
           {"gap": 12, "width": "100%", "padding": [32, 28, 32, 28], "border_width": 1, "border_style": "solid", "border_color": LINE},
           title="جنس روکش"), "ms-fx-rise"),
], bg="#fafafa", top=92, bottom=96, gap=52, title="انواع مبلمان")

# ---- steps and the link to the comparison
steps = band([
    head("steps", "مراحل", "شست‌وشوی مبلمان", "از بررسی جنس روکش تا مکش نهایی رطوبت، با مراحل شست‌وشوی مبلمان در محل آشنا شوید"),
    widget("ms-features", {"variant": "steps", "items": items([
        dict(icon("scan"), title="بررسی اولیه", text="بررسی جنس روکش، میزان آلودگی و انتخاب روش مناسب شست‌وشو"),
        dict(icon("brush"), title="گردگیری", text="جمع‌آوری گردوغبار و آلودگی‌های سطحی مبلمان پیش از شست‌وشو"),
        dict(icon("spray"), title="لکه‌گیری", text="پاک‌سازی لکه‌ها با مواد لکه‌بر متناسب با جنس روکش"),
        dict(icon("drops"), title="شست‌وشو", text="شست‌وشوی مبلمان با تجهیزات تخصصی و مواد شوینده مناسب"),
        dict(icon("wind"), title="مکش آب و رطوبت", text="جمع‌آوری آب، کف و آلودگی باقی‌مانده از بافت مبلمان"),
    ]), "_css_classes": "ms-fx-rise"}),
    box([aside("تفاوت دستگاه‌های شست‌وشو چیست؟", "با ویژگی‌ها و تفاوت دستگاه ایرانی و کارچر آلمان آشنا شوید"),
         button("مقایسه دستگاه‌ها", "/#compare", cls="ms-link-muted", color=DARK)], BETWEEN, mobile={"flex_wrap": "wrap"}),
], top=92, bottom=61, gap=46, title="مراحل")

# ---- neighbourhoods
areas = band([
    head("area", "", "محله‌های <strong>تحت پوشش</strong> مبل‌شو", "مناطق و محله‌های تحت پوشش خدمات مبل‌شویی در تهران را مشاهده کنید."),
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
