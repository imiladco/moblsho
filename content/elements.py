"""Helpers that write Elementor elements (atomic and classic) as data, shared by the builders."""
import hashlib, json

media = {}  # filled by the builder that imports this module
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
           "text-align", "object-fit", "position", "font-weight", "cursor", "border-style", "text-decoration", "overflow"}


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


def link_list(title_, items, css, **extra):
    settings = {"title": title_, "items": [{"_id": uid()[:7], "text": t, "link": {"url": u}} for t, u in items],
                "item_color": css[0], "item_color_hover": css[1], "items_type_typography": "custom",
                "items_type_font_size": px(16), "items_type_font_size_mobile": px(13),
                "items_type_line_height": {"unit": "em", "size": 2}}
    settings.update(extra)
    return {"id": uid(), "elType": "widget", "widgetType": "ms-list", "elements": [], "isInner": False, "settings": settings}
