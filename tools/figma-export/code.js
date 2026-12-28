// Lists images, icons and objects of a page; exports the ticked ones in the chosen format.
var ICON_MAX = 400; // vector-only art (icons, logos, illustrations) up to this size
var VECTOR = ['VECTOR', 'BOOLEAN_OPERATION', 'STAR', 'POLYGON', 'LINE', 'ELLIPSE'];
var BOX = ['FRAME', 'GROUP', 'COMPONENT', 'INSTANCE', 'COMPONENT_SET'];
var items = new Map(); // id -> { node, hash }
var run = 0;           // a newer scan cancels the thumbnails of an older one

function imageHash(node) {
  if (!Array.isArray(node.fills)) return null;
  var fill = node.fills.filter(function (f) { return f.type === 'IMAGE' && f.imageHash; })[0];
  return fill ? fill.imageHash : null;
}
// Anything with a bitmap inside would be embedded in an SVG as megabytes of base64.
function hasRaster(node) {
  var paints = [].concat(Array.isArray(node.fills) ? node.fills : [], Array.isArray(node.strokes) ? node.strokes : []);
  return paints.some(function (p) { return (p.type === 'IMAGE' || p.type === 'VIDEO') && p.visible !== false; }) ||
    (!!node.children && node.children.some(function (c) { return c.visible !== false && hasRaster(c); }));
}
function isArtOnly(node) {
  if (node.type === 'TEXT' || imageHash(node)) return false;
  return !node.children || node.children.every(isArtOnly);
}
function hasVector(node) {
  return VECTOR.indexOf(node.type) > -1 || (!!node.children && node.children.some(hasVector));
}
function isIcon(node) {
  if (node.width > ICON_MAX || node.height > ICON_MAX) return false;
  if (VECTOR.indexOf(node.type) > -1) return !imageHash(node);
  return BOX.indexOf(node.type) > -1 && isArtOnly(node) && hasVector(node);
}
// Same shapes and colours, not merely the same name: layers are often all called "Frame".
function signature(node) {
  var s = node.type + Math.round(node.width) + 'x' + Math.round(node.height);
  if (Array.isArray(node.vectorPaths)) s += node.vectorPaths.map(function (p) { return p.data; }).join('');
  [node.fills, node.strokes].forEach(function (paints) {
    if (Array.isArray(paints)) s += JSON.stringify(paints.map(function (p) { return p.color || p.type; }));
  });
  if (node.children) s += '[' + node.children.map(function (c) { return Math.round(c.x) + ',' + Math.round(c.y) + signature(c); }).join(';') + ']';
  return s;
}
function collect(node, depth, hidden, out, seen) {
  hidden = hidden || node.visible === false;
  var hash = imageHash(node);
  // The same file cropped or filtered differently (logo mark / full logo, grey / colour) is a different asset.
  var use = hash && hash + '|' + Math.round(node.width) + 'x' + Math.round(node.height) +
    JSON.stringify(node.fills.map(function (f) { return [f.scaleMode, f.imageTransform, f.filters]; }));
  if (hash && !seen.has(use)) { seen.add(use); out.push({ node: node, hash: hash, type: 'image', hidden: hidden }); }
  if (isIcon(node)) {
    var sign = signature(node);
    if (!seen.has(sign)) { seen.add(sign); out.push({ node: node, type: 'icon', hidden: hidden }); }
    return;
  }
  // Objects: the artboards, their sections and the blocks inside them.
  if (depth <= 2 && BOX.indexOf(node.type) > -1 && !hash) out.push({ node: node, type: 'object', hidden: hidden });
  if (node.children) node.children.forEach(function (c) { collect(c, depth + 1, hidden, out, seen); });
}

// Top-level frames of a page, including the ones grouped in Figma sections.
function framesOf(node) {
  var out = [];
  node.children.forEach(function (c) {
    if (c.type === 'SECTION') out = out.concat(framesOf(c));
    else if (BOX.indexOf(c.type) > -1) out.push(c);
  });
  return out;
}
// The frame the user has selected (or is working in), else the first one.
function defaultFrame(page, frames) {
  var node = page.selection[0];
  while (node) {
    if (frames.indexOf(node) > -1) return node;
    node = node.parent;
  }
  return frames[0];
}

async function scan(pageId, frameId) {
  var token = ++run;
  var page = figma.root.children.filter(function (p) { return p.id === pageId; })[0] || figma.currentPage;
  await page.loadAsync();
  if (page !== figma.currentPage) await figma.setCurrentPageAsync(page);
  var frames = framesOf(page);
  var chosen = frameId === '*' ? null
    : frames.filter(function (f) { return f.id === frameId; })[0] || defaultFrame(page, frames);
  var roots = chosen ? [chosen] : page.children;
  figma.ui.postMessage({ type: 'frames', current: chosen ? chosen.id : '*', frames: frames.map(function (f) { return { id: f.id, name: f.name }; }) });
  var found = [], seen = new Set();
  roots.forEach(function (n) { collect(n, 0, false, found, seen); });
  items = new Map();
  figma.ui.postMessage({ type: 'list', page: chosen ? chosen.name : page.name, items: found.map(function (f, i) {
    items.set(String(i), f);
    return { id: String(i), name: f.node.name, kind: f.type, raster: hasRaster(f.node), hidden: f.hidden, w: Math.round(f.node.width), h: Math.round(f.node.height) };
  }) });
  for (var [id, f] of items) {
    if (token !== run) return;
    try {
      var bytes = f.hidden && f.hash
        ? await figma.getImageByHash(f.hash).getBytesAsync()
        : await f.node.exportAsync({ format: 'PNG', constraint: { type: f.node.width > f.node.height ? 'WIDTH' : 'HEIGHT', value: 80 } });
      if (token !== run) return;
      figma.ui.postMessage({ type: 'thumb', id: id, bytes: bytes });
    } catch (e) { /* hidden or empty layers have no preview */ }
  }
}

async function exportItems(list) {
  var failed = [];
  for (var i = 0; i < list.length; i++) {
    var want = list[i], f = items.get(want.id);
    try {
      var bytes;
      // Rendering an image layer would bake in whatever sits on top of it (buttons, labels),
      // and a hidden one cannot be rendered at all: use its source file instead.
      var format = want.format, scale = want.scale;
      if (f.hash && format !== 'PDF' && (f.hidden || (f.node.children && f.node.children.length))) {
        if (format !== 'WEBP' && format !== 'AVIF') format = 'ORIGINAL';
        scale = 1;
        bytes = await figma.getImageByHash(f.hash).getBytesAsync();
      } else if (format === 'ORIGINAL') {
        bytes = await figma.getImageByHash(f.hash).getBytesAsync();
      } else if (want.format === 'SVG' || want.format === 'PDF') {
        bytes = await f.node.exportAsync({ format: want.format });
      } else {
        // WEBP is encoded in the window from a PNG render.
        bytes = await f.node.exportAsync({ format: want.format === 'JPG' ? 'JPG' : 'PNG', constraint: { type: 'SCALE', value: want.scale } });
      }
      figma.ui.postMessage({ type: 'file', name: want.name, format: format, scale: scale, bytes: bytes });
    } catch (e) { failed.push(want.name); }
  }
  figma.ui.postMessage({ type: 'done', failed: failed });
}

figma.showUI(__html__, { width: 620, height: 640 });
figma.ui.onmessage = function (msg) {
  var job = msg.type === 'scan' ? scan(msg.page, msg.frame)
    : msg.type === 'export' ? exportItems(msg.items) : null;
  if (msg.type === 'ready') {
    figma.ui.postMessage({ type: 'pages', current: figma.currentPage.id, pages: figma.root.children.map(function (p) { return { id: p.id, name: p.name }; }) });
  }
  if (job) job.catch(function (e) { figma.ui.postMessage({ type: 'error', text: e.message }); });
};
