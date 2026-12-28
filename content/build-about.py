#!/usr/bin/env python3
"""Builds the "about us" page as Elementor data.

usage: build-about.py MEDIA.json > page.json      ({"page": [...]})
"""
import json, sys

sys.path.insert(0, __file__.rsplit("/", 1)[0])
from elements import *  # noqa: F401,F403
import elements

elements._n = 100000

media.update(json.load(open(sys.argv[1])))

from blocks import *  # noqa: E402,F401,F403


def lead(title_, text_):
    """A large heading with its paragraph beside it."""
    heading_ = widget("heading", {"title": title_, "header_size": "h1" if "مبل‌شو؛" in title_ else "h2", "title_color": DARK,
                                  "typography_typography": "custom", "typography_font_size": px(28), "typography_font_size_mobile": px(20),
                                  "typography_font_weight": "400", "typography_line_height": {"unit": "em", "size": 1.45},
                                  "_element_width": "auto"}, "ms-fx-rise")
    return box([heading_, p(text_, 16, mobile={"font_size": 14, "width": "100%"}, width="56%", line_height=1.75)],
               {"justify_content": "space-between", "align_items": "flex-start", "width": "100%", "gap": 32},
               mobile={"flex_direction": "column", "gap": 12}, title="تیتر و متن")


intro = band([
    crumbs([("مبل شو", "/"), ("درباره ما", "#")]),
    lead("<strong>مبل‌شو؛</strong> همراه شما در حفظ <br>پاکیزگی خانه و محیط کار",
         "مبل‌شو مجموعه‌ای متخصص در ارائه خدمات شست‌وشوی مبلمان، فرش و موکت در محل است که با بهره‌گیری از تجهیزات حرفه‌ای و نیروهای مجرب، به مشتریان خانگی، اداری و سازمانی خدمات ارائه می‌دهد"),
    widget("ms-about-map", {}),
    p("مبل‌شو با بیش از ده سال سابقه در شست‌وشوی مبلمان و موکت، به مشتریان خانگی و مجموعه‌های اداری خدمات ارائه می‌دهد. خدمات ما در محل مشتری انجام می‌شود و شست‌وشوی مبلمان، صندلی و موکت را در بر می‌گیرد.",
      16, mobile={"font_size": 14}, width="100%", line_height=1.75),
], top=16, bottom=56, title="معرفی", gap=38)

story = band([
    lead("<strong>بیش از یک دهه</strong> تجربه <br>در شست‌وشوی تخصصی مبلمان",
         "در مبل‌شو، توجه به نیاز مشتری، تجربه نیروهای اجرایی و استفاده از تجهیزات تخصصی، مبنای ارائه خدمات است. برای رسیدگی به مبلمان در خانه و محیط کار، روش انجام کار و مواد شوینده متناسب با نیاز هر سفارش انتخاب می‌شوند."),
    widget("ms-features", {"variant": "plain", "items": items([
        dict(icon(i), title=t, text=x) for i, t, x in [
            ("calendar-clock", "بیش از ۱۰ سال", "سابقه فعالیت در شست‌وشوی مبلمان و موکت"),
            ("building", "خانگی و سازمانی", "ارائه خدمات به منازل، شرکت‌ها و مجموعه‌ها"),
            ("pin-home", "در محل شما", "شست‌وشوی مبلمان و موکت در خانه و محیط کار")]])}, "ms-fx-rise"),
], top=40, bottom=72, gap=52, title="تجربه")

values = band([
    head("values", "اصولی", "که به آن‌ها پایبندیم", "در مبل‌شو، کیفیت، شفافیت و مسئولیت‌پذیری اساس ارائه خدمات ما هستند."),
    widget("ms-features", {"variant": "card", "items": items([
        dict(icon(i), kicker=k, title=t, **({"active": "yes"} if a else {})) for i, k, t, a in [
            ("badge-check", "تعهد به کیفیت خدمات", "توجه به جزئیات و رعایت اصول تخصصی در تمامی مراحل شست‌وشو", False),
            ("receipt-line", "شفافیت در هزینه‌ها", "اطلاع‌رسانی شفاف درباره تعرفه‌ها و هزینه خدمات پیش از شروع کار", False),
            ("handshake-line", "مسئولیت‌پذیری در قبال مشتریان", "پاسخگویی و همراهی مشتریان از ثبت سفارش تا پایان خدمات", True),
            ("gear", "استفاده از تجهیزات تخصصی", "بهره‌گیری از دستگاه‌های حرفه‌ای و روش‌های متناسب با نوع و جنس مبلمان", True)]])}, "ms-fx-rise"),
], bg="#fafafa", top=90, bottom=124, gap=46, title="اصول")

brands = band([
    head("trust", "", "مورد <strong>اعتماد</strong> سازمان ها و برند ها", ""),
    widget("ms-brands", {}, "ms-fx-rise"),
], top=90, bottom=88, gap=40, title="برندها")

print(json.dumps({"page": [intro, story, values, brands]}, ensure_ascii=False))
