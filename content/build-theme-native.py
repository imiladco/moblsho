#!/usr/bin/env python3
"""Site header and footer made only of Elementor's own elements (atomic flexbox, heading,
paragraph, image, SVG, button, and the Pro menu widget), so every part is editable in the editor.

Usage: build-theme-native.py MEDIA.json > theme.json
MEDIA.json maps an asset name to {"id": attachment id, "url": ...}; "menu" is the WP menu slug.
"""
import json, sys

sys.path.insert(0, __file__.rsplit("/", 1)[0])
from elements import *  # noqa: F401,F403

media.update(json.load(open(sys.argv[1])))

# ---------------------------------------------------------------- header
topbar = section([wrap([
    box([icon("pin", 16, 19, WHITE), text("کلیه نقاط تهران", css={"font_size": 14, "font_weight": "700", "color": WHITE})], ROW, title="محدوده"),
    box([text("تماس فوری", css={"font_size": 12, "color": "#c3cdf0"}),
         text(PHONE, css={"font_size": 16, "font_weight": "900", "color": WHITE}),
         icon("phone-wave", 19, color=WHITE)], ROW, href=TEL, title="تلفن"),
], {"min_height": 56})], {"background": BLUE}, mobile={}, title="نوار بالا")


nav = {
    "id": uid(), "elType": "widget", "widgetType": "nav-menu", "elements": [], "isInner": False,
    "settings": {
        "menu": media["menu"], "layout": "horizontal", "align_items": "center", "pointer": "underline",
        "animation_line": "fade", "submenu_icon": {"value": "fas fa-caret-down", "library": "fa-solid"},
        "dropdown": "tablet", "full_width": "stretch", "text_align": "aside", "toggle": "burger", "toggle_align": "center",
        "menu_typography_typography": "custom", "menu_typography_font_size": {"unit": "px", "size": 16},
        "menu_typography_font_weight": "400",
        "color_menu_item": MUTED, "color_menu_item_hover": INK, "color_menu_item_active": INK,
        "pointer_color_menu_item_hover": INK, "pointer_color_menu_item_active": INK,
        "padding_horizontal_menu_item": {"unit": "px", "size": 0}, "padding_vertical_menu_item": {"unit": "px", "size": 10},
        "menu_space_between": {"unit": "px", "size": 24},
        "color_dropdown_item": INK, "background_color_dropdown_item": WHITE,
        "color_dropdown_item_hover": WHITE, "background_color_dropdown_item_hover": BLUE,
        "toggle_color": INK, "toggle_background_color": "#f4f6fb", "toggle_size": {"unit": "px", "size": 24},
        "_flex_order_tablet": "end", "_flex_order_mobile": "end",
    },
}

bar = section([wrap([
    fx(image("logo-color", "/", css={"width": 148, "height": "auto"}, mobile={"width": 116}), "ms-fx-logo"),
    fx(nav, "ms-fx-nav"),
    box([button("تماس با ما", "phone", TEL, color_hover=BLUE, hide_mobile="hidden-mobile"),
         box([], {"width": 1, "height": 16, "background": "#e7e4e7"}, mobile={"display": "none"}),
         button("سفارش آنلاین", "store", "/%D8%B3%D9%81%D8%A7%D8%B1%D8%B4-%D8%A2%D9%86%D9%84%D8%A7%DB%8C%D9%86/", color_hover=BLUE, background_mobile="#f4f6fb", padding_mobile=pad(8, 12, 8, 12))],
        {"align_items": "center", "gap": 22}, tablet={"margin": [0, "auto", 0, 0]}, mobile={"gap": 0}, title="دکمه‌ها"),
], {"min_height": 148, "gap": 16}, tablet={"min_height": 88}, mobile={"min_height": 72, "gap": 10})], {"background": WHITE}, title="لوگو و منو")

header = [box([topbar, bar], {"flex_direction": "column", "width": "100%"}, tag="header", title="سربرگ")]

# ---------------------------------------------------------------- footer: call banner
def tile(ico, w, side, top, start, deg, bg, color, tablet_start):
    transform = T("transform", {"transform-functions": T("transform-functions", [
        T("transform-rotate", {"x": T("size", {"size": 0, "unit": "deg"}), "y": T("size", {"size": 0, "unit": "deg"}),
                               "z": T("size", {"size": deg, "unit": "deg"})})])})
    return fx(box([icon(ico, side, color=color)],
               {"position": "absolute", "width": w, "height": w, "inset_block_start": top, "inset_inline_end": start,
                "background": bg, "align_items": "center", "justify_content": "center", "transform": transform},
               tablet={"inset_inline_end": tablet_start}, mobile={"display": "none"}, title="تزیین"), "ms-fx-drift", *(["ms-fx-drift-2"] if bg == WHITE else []))


def gradient(angle, stops):
    return T("background-gradient-overlay", {
        "type": T("string", "linear"), "angle": T("number", angle),
        "stops": T("gradient-color-stop", [T("color-stop", {"color": T("color", c), "offset": T("number", o)}) for c, o in stops])})


def banner_bg(color, overlay):
    return T("background", {"color": T("color", color), "background-overlay": T("background-overlay", [overlay])})


card_bg = banner_bg(GREEN, gradient(125, [("#ffffff00", 0), ("#ffffff00", 63), ("#ffffff24", 63), ("#ffffff06", 100)]))
card = fx(box([
    fx(icon("phone-big", 66, color=WHITE), "ms-fx-ring"),
    box([text("تماس فوری", css={"font_size": 18, "color": "#e3f7ee"}, mobile={"font_size": 14}),
         text(PHONE, css={"font_size": 32, "font_weight": "900", "color": WHITE, "line_height": 1.4}, mobile={"font_size": 24})], ROW),
], {"flex_direction": "column", "align_items": "center", "justify_content": "center", "gap": 22, "width": 440, "height": 218,
    "background": card_bg, "position": "absolute", "inset_inline_end": 96, "inset_block_end": -42},
    tablet={"inset_inline_end": 24, "width": 360},
    mobile={"position": "relative", "inset_inline_end": 0, "inset_block_end": -32, "width": "100%", "height": 136, "gap": 10}, href=TEL, title="کارت تلفن"), "ms-fx-card")

copy = box([
    text("ما همیشه کنار شماییم", css={"font_size": 16, "color": MUTED}, mobile={"font_size": 13}),
    # Elementor's own heading widget: the editor keeps the colour of the marked word.
    {"id": uid(), "elType": "widget", "widgetType": "heading", "elements": [], "isInner": False, "settings": {
        "title": 'در هر قدم، <span style="color:#2dca87">پاسخگوی</span> شما هستیم', "header_size": "h2", "title_color": INK,
        "typography_typography": "custom", "typography_font_size": {"unit": "px", "size": 30}, "typography_font_weight": "900",
        "typography_line_height": {"unit": "em", "size": 1.3}, "typography_font_size_mobile": {"unit": "px", "size": 21},
        "typography_line_height_mobile": {"unit": "em", "size": 1.6},
        "_element_width": "initial", "_element_custom_width": {"unit": "px", "size": 350},
        "_element_custom_width_mobile": {"unit": "%", "size": 100}, "align_mobile": "center"}},
    fx(button("تماس با پشتیبانی", "headset", TEL, weight="700", icon_color=GREEN, size_=21, icon_side="end", icon_gap=px(12),
           background="#ffffff", height=px(56), height_mobile=px(48), padding=pad(0, 24, 0, 24),
           shadow_hover_box_shadow_type="yes",
           shadow_hover_box_shadow={"horizontal": 0, "vertical": 10, "blur": 24, "spread": 0, "color": "rgba(45,202,135,0.25)"},
           _margin=pad(29, 0, 0, 0), _margin_mobile=pad(16, 0, 0, 0)), "ms-fx-shine"),
], {"flex_direction": "column", "align_items": "flex-start", "gap": 6, "padding": [40, 64, 40, 0]},
    tablet={"padding": [32, 32, 32, 0]}, mobile={"align_items": "center", "text_align": "center", "padding": [24, 0, 0, 0]}, title="متن بنر")

art = box([tile("help", 66, 25, 97, 223, -12, WHITE, GREEN, 151), tile("chat", 92, 29, -1, 336, 24, INK, WHITE, 264), card],
          {"position": "relative", "width": 640, "align_self": "stretch"}, tablet={"width": 400},
          mobile={"width": "100%", "justify_content": "center"}, title="تصویر بنر")

cta = section([wrap([copy, art], {
    "min_height": 325, "background": banner_bg("#eefbf5", gradient(90, [("#2dca8700", 0), ("#2dca8700", 70), ("#2dca871a", 100)]))},
    tablet={"flex_direction": "column", "align_items": "stretch"},
    mobile={"flex_direction": "column", "align_items": "stretch", "min_height": 0, "padding": [0, 16, 0, 16]}, title="بنر تماس")],
    {"padding": [80, 20, 0, 20]}, mobile={"padding": [36, 16, 0, 16]}, title="بنر تماس")


# ---------------------------------------------------------------- footer: columns
def title(value):
    return heading(value, "h4", css={"font_size": 18, "font_weight": "800", "color": INK}, mobile={"font_size": 15})


def column(label, items, w):
    lst = link_list(label, items, (MUTED, BLUE), title_color=INK, title_type_typography="custom",
                    title_type_font_size=px(18), title_type_font_size_mobile=px(15), title_type_font_weight="800",
                    title_gap=px(18), title_gap_mobile=px(8))
    return fx(box([lst], {"flex_direction": "column", "width": w}, tablet={"width": "47%"}, mobile={"width": "46%"}, title=label), "ms-fx-rise")


def pair(label, value, href=None):
    return box([text(label, css={"font_size": 16, "color": MUTED}, mobile={"font_size": 13}),
                text(value, href, css={"font_size": 16, "color": INK})], {"flex_direction": "column", "align_items": "flex-start"})


cols = section([wrap([
    column("دسترسی سریع :", [("خدمات ما", "/#services"), ("تعرفه ها", "/price-calculation/"), ("حوزه های کاری", "/#coverage"), ("سفارش آنلاین", "/%D8%B3%D9%81%D8%A7%D8%B1%D8%B4-%D8%A2%D9%86%D9%84%D8%A7%DB%8C%D9%86/")], "18%"),
    column("خدمات مشتریان :", [("سوالات متداول", "/contact-us-2/"), ("بازگشت کالا", "#"), ("شرایط استفاده", "#"), ("حریم خصوصی", "#")], "18%"),
    box([title("مبل شو در کنار شما :"), pair("شماره تماس :", PHONE, TEL),
         pair("ایمیل :", "Moblsho.official@gmail.com", "mailto:Moblsho.official@gmail.com")],
        {"flex_direction": "column", "align_items": "flex-start", "gap": 18, "width": "30%"},
        tablet={"width": "47%"}, mobile={"width": "100%", "gap": 8}, title="تماس"),
    box([title("به ما اعتماد کنید :"),
         box([image("enamad", "#", css={"width": 86, "height": "auto"}), image("samandehi", "#", css={"width": 70, "height": "auto"})],
             {"align_items": "center", "gap": 40})],
        {"flex_direction": "column", "align_items": "center", "gap": 18, "width": "20%"},
        tablet={"width": "47%"}, mobile={"width": "100%", "align_items": "flex-start"}, title="نمادها"),
], {"align_items": "flex-start", "flex_wrap": "wrap", "padding": [112, 0, 56, 0]},
    mobile={"padding": [64, 0, 32, 0], "gap": 24})], title="ستون‌ها")


# ---------------------------------------------------------------- footer: bottom band
brand = wrap([
    box([image("logo-mark", css={"width": 44, "height": "auto"}),
         box([heading("مبل شو", "h3", css={"font_size": 24, "font_weight": "800", "color": WHITE}, mobile={"font_size": 18}),
              text("با دستگاه های مدرن کارشر آلمان و پرسنل آموزش دیده مبلمان شما را در کمتر از ۱ ساعت و بدون نیاز به جابجایی شست و شو میکنیم",
                   css={"font_size": 20, "color": "#c9c5cb", "line_height": 1.6}, mobile={"font_size": 13, "line_height": 2.0})],
             {"flex_direction": "column", "align_items": "flex-start", "gap": 4, "max_width": 820})],
        {"align_items": "flex-start", "gap": 24}, mobile={"gap": 14}, title="برند"),
    {"id": uid(), "elType": "widget", "widgetType": "ms-social", "elements": [], "isInner": False, "settings": {
        "items": [{"_id": "msinsta", "network": "instagram"}, {"_id": "msfaceb", "network": "facebook", "background": BLUE, "color": WHITE},
                  {"_id": "mswhats", "network": "whatsapp"}],
        "icon_color_hover": WHITE, "box_color_hover": GREEN, "_element_width": "auto"}},
], {"padding": [56, 0, 40, 0], "gap": 32}, tablet={"flex_direction": "column", "align_items": "flex-start"},
    mobile={"flex_direction": "column", "align_items": "flex-start", "padding": [32, 0, 24, 0], "gap": 24})

legal = wrap([
    box([icon("copyright", 19, color=WHITE), text("تمامی حقوق مادی و معنوی برای این سایت محفوظ می باشد", css={"font_size": 16, "color": WHITE}, mobile={"font_size": 12})],
        ROW, title="حق نشر"),
    link_list("", [("وبلاگ", "/blog/"), ("تماس با ما", "/contact-us/"), ("درباره ما", "/about-us/")], (WHITE, GREEN),
              direction="row", label="پیوندهای پایین", items_gap=px(56), items_gap_mobile=px(32),
              items_type_font_size_mobile=px(13), _element_width="auto"),
], {"min_height": 110}, mobile={"flex_direction": "column", "justify_content": "center", "gap": 12})

line = box([], {"width": "100%", "max_width": 1320, "height": 1, "background": "#2a262b"})
bottom = section([brand, line, legal], {"background": INK}, title="نوار پایین")

footer = [box([cta, cols, bottom], {"flex_direction": "column", "width": "100%", "background": WHITE}, tag="footer", title="پابرگ")]
# the contact and badge columns, the banner and the brand block rise into view like the other columns
for e in cols["elements"][0]["elements"][2:]:
    fx(e, "ms-fx-rise")
fx(cta["elements"][0], "ms-fx-rise", "ms-cta-wedge")
fx(brand, "ms-fx-rise")
json.dump({"header": header, "footer": footer}, sys.stdout, ensure_ascii=False)
