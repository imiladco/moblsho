#!/usr/bin/env python3
"""Site header and footer made only of Elementor's own elements (atomic flexbox, heading,
paragraph, image, SVG, button, and the Pro menu widget), so every part is editable in the editor.

Usage: build-theme-native.py MEDIA.json > theme.json
MEDIA.json maps an asset name to {"id": attachment id, "url": ...}; "menu" is the WP menu slug.
"""
import hashlib, json, sys

media = json.load(open(sys.argv[1]))
_n = 0


def uid(prefix=""):
    global _n
    _n += 1
    return prefix + hashlib.md5(f"ms{prefix}{_n}".encode()).hexdigest()[:7]


def T(t, v):
    return {"$$type": t, "value": v}


def size(v):
    if isinstance(v, str):
        if v == "auto":
            return T("size", {"size": "", "unit": "auto"})
        if v.endswith("%"):
            return T("size", {"size": float(v[:-1]), "unit": "%"})
        return T("size", {"size": v, "unit": "custom"})
    return T("size", {"size": v, "unit": "px"})


def sides(v):
    """CSS order in RTL: block-start, inline-start (right), block-end, inline-end (left)."""
    v = v if isinstance(v, (list, tuple)) else [v] * 4
    keys = ("block-start", "inline-start", "block-end", "inline-end")
    return T("dimensions", {k: size(x) for k, x in zip(keys, v)})


SIZES = {"width", "height", "max-width", "min-width", "min-height", "font-size", "line-height",
         "inset-block-start", "inset-inline-start", "inset-inline-end", "inset-block-end", "border-radius", "border-width"}
STRINGS = {"display", "flex-direction", "flex-wrap", "justify-content", "align-items", "align-self",
           "text-align", "position", "font-weight", "cursor", "border-style", "text-decoration", "overflow"}


def prop(k, v):
    if isinstance(v, dict):
        return v
    if k in ("padding", "margin"):
        return sides(v)
    if k in ("color", "border-color"):
        return T("color", v)
    if k == "background":
        return T("background", {"color": T("color", v)})
    if k == "gap":
        return size(v)
    if k == "z-index":
        return T("number", v)
    if k == "line-height" and isinstance(v, float):
        return T("size", {"size": v, "unit": "em"})
    if k in SIZES:
        return size(v)
    assert k in STRINGS, k
    return T("string", v)


def variant(bp, css, state=None):
    return {"meta": {"breakpoint": bp, "state": state},
            "props": {k.replace("_", "-"): prop(k.replace("_", "-"), v) for k, v in css.items()},
            "custom_css": None}


def styled(css=None, tablet=None, mobile=None, hover=None):
    cid = uid("e-")
    variants = [variant("desktop", css or {})]
    for bp, c in (("tablet", tablet), ("mobile", mobile)):
        if c:
            variants.append(variant(bp, c))
    if hover:
        variants.append(variant("desktop", hover, "hover"))
    return cid, {cid: {"id": cid, "type": "class", "label": "local", "variants": variants}}


def link(url):
    return T("link", {"destination": T("url", url), "isTargetBlank": T("boolean", False), "tag": T("string", "a")})


def element(kind, settings, style, children=(), widget=True):
    cid, styles = styled(**style)
    settings = dict(settings, classes=T("classes", [cid]))
    e = {"id": uid(), "settings": settings, "elements": list(children), "styles": styles,
         "isInner": False, "interactions": [], "editor_settings": {}, "version": "0.0"}
    e.update({"elType": "widget", "widgetType": kind} if widget else {"elType": kind})
    return e


def box(children, css=None, tag="div", href=None, tablet=None, mobile=None, hover=None, title=None):
    base = {"padding": 0, "gap": 0, "flex_direction": "row"}
    base.update(css or {})
    base.setdefault("width", "auto")  # containers are full width by default
    settings = {"tag": T("string", "a" if href else tag)}
    if href:
        settings["link"] = link(href)
    e = element("e-flexbox", settings, {"css": base, "tablet": tablet, "mobile": mobile, "hover": hover}, children, widget=False)
    if title:
        e["editor_settings"] = {"title": title}
    return e


def fx(e, *names):
    """Motion classes of the plugin's stylesheet (ms-fx-*): add or remove them in the editor."""
    if "elType" in e and e["elType"] == "widget" and "classes" not in e["settings"]:
        e["settings"]["_css_classes"] = " ".join(names)
    else:
        e["settings"]["classes"]["value"] += list(names)
    return e


def rich(text):
    return T("escaped-html", text)


def heading(text, tag="h2", href=None, **style):
    style["css"] = dict({"margin": 0, "line_height": 1.6}, **style.get("css", {}))
    s = {"title": rich(text), "tag": T("string", tag)}
    if href:
        s["link"] = link(href)
    return element("e-heading", s, style)


def text(value, href=None, **style):
    style["css"] = dict({"margin": 0, "line_height": 1.6}, **style.get("css", {}))
    s = {"paragraph": rich(value), "tag": T("string", "p")}
    if href:
        s["link"] = link(href)
    return element("e-paragraph", s, style)


def image(name, href=None, **style):
    m = media[name]
    s = {"image": T("image", {"src": T("image-src", {"id": T("image-attachment-id", m["id"]), "url": None}), "size": T("string", "full")})}
    if href:
        s["link"] = link(href)
    return element("e-image", s, style)


def svg(name, **style):
    m = media[name]
    return element("e-svg", {"svg": T("svg-src", {"id": T("image-attachment-id", m["id"]), "url": None})}, style)


def icon(name, w, h=None, color=None):
    css = {"width": w, "height": h or w, "display": "flex"}
    if color:
        css["color"] = color
    return svg(name, css=css)


def wrap(children, css=None, tablet=None, mobile=None, title=None):
    base = {"width": "100%", "max_width": 1320, "align_items": "center", "justify_content": "space-between"}
    base.update(css or {})
    return box(children, base, tablet=tablet, mobile=mobile, title=title)


def section(children, css=None, tag="div", title=None, tablet=None, mobile=None):
    base = {"flex_direction": "column", "align_items": "center", "width": "100%", "padding": [0, 20, 0, 20]}
    base.update(css or {})
    mobile = dict({"padding": [0, 16, 0, 16]}, **(mobile or {}))
    return box(children, base, tag=tag, tablet=tablet, mobile=mobile, title=title)


INK, MUTED, BLUE, GREEN, WHITE = "#0c090c", "#79697b", "#2141bc", "#2dca87", "#ffffff"
PHONE, TEL = "۰۲۱-۸۵۶-۴۷۱۲", "tel:0218564712"
ROW = {"align_items": "center", "gap": 12}

# ---------------------------------------------------------------- header
topbar = section([wrap([
    box([icon("pin", 16, 19, WHITE), text("کلیه نقاط تهران", css={"font_size": 14, "font_weight": "700", "color": WHITE})], ROW, title="محدوده"),
    box([text("تماس فوری", css={"font_size": 12, "color": "#c3cdf0"}),
         text(PHONE, css={"font_size": 16, "font_weight": "900", "color": WHITE}),
         icon("phone-wave", 19, color=WHITE)], ROW, href=TEL, title="تلفن"),
], {"min_height": 56})], {"background": BLUE}, mobile={}, title="نوار بالا")


def px(n):
    return {"unit": "px", "size": n}


def pad(t, r, b, l):
    return {"unit": "px", "top": str(t), "right": str(r), "bottom": str(b), "left": str(l), "isLinked": False}


def button(label, ico, href, weight="800", color=INK, icon_color=INK, size_=19, **extra):
    m = media[ico]
    settings = {"text": label, "link": {"url": href}, "icon": {"library": "svg", "value": {"id": m["id"], "url": m["url"]}},
                "icon_size": px(size_), "color": color, "icon_color": icon_color, "_element_width": "auto",
                "typography_typography": "custom", "typography_font_size": px(16), "typography_font_weight": weight}
    settings.update(extra)
    return {"id": uid(), "elType": "widget", "widgetType": "ms-button", "elements": [], "isInner": False, "settings": settings}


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
         button("سفارش آنلاین", "store", "/#order", color_hover=BLUE, background_mobile="#f4f6fb", padding_mobile=pad(8, 12, 8, 12))],
        {"align_items": "center", "gap": 22}, tablet={"margin": [0, "auto", 0, 0]}, mobile={"gap": 0}, title="دکمه‌ها"),
], {"min_height": 148, "gap": 16}, tablet={"min_height": 88}, mobile={"min_height": 72, "gap": 10})], {"background": WHITE}, title="لوگو و منو")

header = [box([topbar, bar], {"flex_direction": "column", "width": "100%"}, tag="header", title="سربرگ")]

# ---------------------------------------------------------------- footer: call banner
def tile(ico, w, side, top, start, deg, bg, color):
    transform = T("transform", {"transform-functions": T("transform-functions", [
        T("transform-rotate", {"x": T("size", {"size": 0, "unit": "deg"}), "y": T("size", {"size": 0, "unit": "deg"}),
                               "z": T("size", {"size": deg, "unit": "deg"})})])})
    return fx(box([icon(ico, side, color=color)],
               {"position": "absolute", "width": w, "height": w, "inset_block_start": top, "inset_inline_end": start,
                "background": bg, "align_items": "center", "justify_content": "center", "transform": transform},
               mobile={"display": "none"}, title="تزیین"), "ms-fx-drift", *(["ms-fx-drift-2"] if bg == WHITE else []))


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

art = box([tile("help", 66, 25, 92, 280, -12, WHITE, GREEN), tile("chat", 92, 29, -20, 130, 24, INK, WHITE), card],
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


def link_list(title_, items, css, **extra):
    settings = {"title": title_, "items": [{"_id": uid()[:7], "text": t, "link": {"url": u}} for t, u in items],
                "item_color": css[0], "item_color_hover": css[1], "items_type_typography": "custom",
                "items_type_font_size": px(16), "items_type_font_size_mobile": px(13),
                "items_type_line_height": {"unit": "em", "size": 2}}
    settings.update(extra)
    return {"id": uid(), "elType": "widget", "widgetType": "ms-list", "elements": [], "isInner": False, "settings": settings}


def column(label, items, w):
    lst = link_list(label, items, (MUTED, BLUE), title_color=INK, title_type_typography="custom",
                    title_type_font_size=px(18), title_type_font_size_mobile=px(15), title_type_font_weight="800",
                    title_gap=px(18), title_gap_mobile=px(8))
    return fx(box([lst], {"flex_direction": "column", "width": w}, tablet={"width": "47%"}, mobile={"width": "46%"}, title=label), "ms-fx-rise")


def pair(label, value, href=None):
    return box([text(label, css={"font_size": 16, "color": MUTED}, mobile={"font_size": 13}),
                text(value, href, css={"font_size": 16, "color": INK})], {"flex_direction": "column", "align_items": "flex-start"})


cols = section([wrap([
    column("دسترسی سریع :", [("خدمات ما", "/#services"), ("تعرفه ها", "/#order"), ("حوزه های کاری", "/#coverage"), ("سفارش آنلاین", "/#order")], "18%"),
    column("خدمات مشتریان :", [("سوالات متداول", "/#faq"), ("بازگشت کالا", "#"), ("شرایط استفاده", "#"), ("حریم خصوصی", "#")], "18%"),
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
fx(cta["elements"][0], "ms-fx-rise")
fx(brand, "ms-fx-rise")
json.dump({"header": header, "footer": footer}, sys.stdout, ensure_ascii=False)
