"""Blocks shared by the inner-page builders: bands, section headings, buttons."""
from elements import *  # noqa: F401,F403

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
    return fx(box([icon_image(ico), title] + ([p(sub, 16, "#b5adb7" if on_dark else MUTED, mobile={"font_size": 13})] if sub else []),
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


def crumbs(label):
    return widget("ms-list", {"title": "", "direction": "row", "underline": "", "label": "مسیر صفحه",
                              "items": items([{"text": t, "link_type": "url", "link": {"url": u}} for t, u in label]),
                              "_css_classes": "ms-crumbs"})


def lead(title_, text_, level="h2"):
    """A large heading with its paragraph beside it."""
    heading_ = widget("heading", {"title": title_, "header_size": level, "title_color": DARK,
                                  "typography_typography": "custom", "typography_font_size": px(28), "typography_font_size_mobile": px(20),
                                  "typography_font_weight": "400", "typography_line_height": {"unit": "em", "size": 1.45},
                                  "_element_width": "auto"}, "ms-fx-rise")
    return box([heading_, p(text_, 16, mobile={"font_size": 14, "width": "100%"}, width="56%", line_height=1.75)],
               {"justify_content": "space-between", "align_items": "flex-start", "width": "100%", "gap": 32},
               mobile={"flex_direction": "column", "gap": 12}, title="تیتر و متن")
