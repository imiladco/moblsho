#!/usr/bin/env python3
"""Builds the "online order" page as Elementor data.

usage: build-order.py MEDIA.json > page.json      ({"page": [...]})
"""
import json, sys

sys.path.insert(0, __file__.rsplit("/", 1)[0])
from elements import *  # noqa: F401,F403
import elements

elements._n = 100000

media.update(json.load(open(sys.argv[1])))

from blocks import *  # noqa: E402,F401,F403


def centred(settings):
    return widget("heading", dict({"align": "center", "typography_typography": "custom"}, **settings))


title = centred({"title": "سفارش آنلاین خدمات مبل‌شو، در چند قدم ساده", "header_size": "h1", "title_color": DARK,
                 "typography_font_size": px(30), "typography_font_size_mobile": px(20), "typography_font_weight": "900",
                 "typography_line_height": {"unit": "em", "size": 1.6}})

page = band([
    crumbs([("مبل شو", "/"), ("سفارش آنلاین", "#")]),
    col([title, p("خدمات موردنیاز خود را انتخاب کنید، اطلاعات و زمان پیشنهادی مراجعه را وارد کنید و درخواست خود را به‌صورت آنلاین ثبت کنید.",
                  18, mobile={"font_size": 13}, text_align="center", width="100%")], {"gap": 8, "width": "100%"}, title="عنوان"),
    widget("ms-order", {"layout": "boxed", "_margin": pad(24, 0, 0, 0), "_margin_mobile": pad(0, 0, 0, 0)}),
], top=38, bottom=10, title="سفارش آنلاین", gap=28)

print(json.dumps({"page": [page]}, ensure_ascii=False))
