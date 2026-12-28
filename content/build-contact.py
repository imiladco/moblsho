#!/usr/bin/env python3
"""Builds the "contact us" page as Elementor data.

usage: build-contact.py MEDIA.json > page.json      ({"page": [...]})
"""
import json, sys

sys.path.insert(0, __file__.rsplit("/", 1)[0])
from elements import *  # noqa: F401,F403
import elements

elements._n = 100000

media.update(json.load(open(sys.argv[1])))

from blocks import *  # noqa: E402,F401,F403

MOBILE = "۰۹۳۶۵۸۴۵۷۴۲"
ORDER_URL = "/%D8%B3%D9%81%D8%A7%D8%B1%D8%B4-%D8%A2%D9%86%D9%84%D8%A7%DB%8C%D9%86/"


def link_to(url, external=False):
    return {"url": url, "is_external": "on" if external else ""}


intro = band([
    crumbs([("مبل شو", "/"), ("تماس با ما", "#")]),
    lead("<strong>در هر قدم</strong>، با مبل‌شو در <br>ارتباط باشید",
         "برای دریافت مشاوره، اطلاع از تعرفه خدمات، هماهنگی زمان مراجعه و پیگیری سفارش‌های خود، از راه‌های ارتباطی مبل‌شو با ما در تماس باشید", level="h1"),
    widget("ms-features", {"_margin": pad(8, 0, 0, 0), "variant": "contact", "items": items([
        dict(icon(i), kicker=k, title=v, link=link_to(u, ext)) for i, k, v, u, ext in [
            ("mobile", "تلفن همراه", MOBILE, "tel:09365845742", False),
            ("phone-line", "تلفن دفتر", "۰۲۱-۸۵۶-۴۷۱۲", "tel:0218564712", False),
            ("whatsapp-line", "پشتیبانی واتساپ", "@Mobl-sho", "https://wa.me/989365845742", True)]])}, "ms-fx-rise"),
], top=16, bottom=102, title="راه‌های تماس", gap=38)


def centred(kind_heading, value, size, color, mobile_size):
    return text(value, css={"font_size": size, "color": color, "text_align": "center", "width": "100%"}, mobile={"font_size": mobile_size})


title = widget("heading", {"title": "به چه تعداد <strong>خدماتی</strong> نیاز دارید ؟", "header_size": "h2", "align": "center", "title_color": DARK,
                           "typography_typography": "custom", "typography_font_size": px(24), "typography_font_size_mobile": px(18),
                           "typography_font_weight": "400", "typography_line_height": {"unit": "em", "size": 1.6}})

pick = band([
    col([title, p("انتخاب بهترین گزینه با مقایسه آنی ویژگی های دستگاه های شستشو", 16, mobile={"font_size": 13}, text_align="center", width="100%")],
        {"gap": 20, "width": "100%"}, title="عنوان"),
    widget("ms-features", {"variant": "pick", "items": items([
        dict(icon(i), title=t, link=link_to(u), **({"active": "yes"} if a else {})) for i, t, u, a in [
            ("pick-sofa", "مبل و کاناپه", ORDER_URL + "?service=sofa", True),
            ("pick-chair", "صندلی", ORDER_URL + "?service=chair", False),
            ("pick-rug", "فرش", ORDER_URL + "?service=carpet", False),
            ("pick-carpet", "موکت", ORDER_URL + "?service=moquette", False)]])}, "ms-fx-rise"),
    widget("ms-button", {"text": "سفارش آنلاین", "link": {"url": ORDER_URL}, "icon": {"library": "", "value": ""}, "color": DARK, "align": "center",
                         "height": px(48), "padding": pad(0, 8, 0, 8), "typography_typography": "custom", "typography_font_size": px(14),
                         "typography_font_weight": "800"}, "ms-fx-more", "ms-center"),
], bg="#fafafa", top=92, bottom=98, gap=48, title="انتخاب خدمت")
fx(pick, "ms-gap-after")

print(json.dumps({"page": [intro, pick]}, ensure_ascii=False))
