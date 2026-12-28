// Collects every image (original file) and icon (SVG) in the selection, or the whole page.
var ICON_MAX = 160;
var VECTOR = ['VECTOR', 'BOOLEAN_OPERATION', 'STAR', 'POLYGON', 'LINE', 'ELLIPSE'];
var BOX = ['FRAME', 'GROUP', 'COMPONENT', 'INSTANCE'];

function hasImage(node) {
  return Array.isArray(node.fills) && node.fills.some(function (f) { return f.type === 'IMAGE' && f.imageHash; });
}
function isArtOnly(node) {
  if (node.type === 'TEXT' || hasImage(node)) return false;
  return !node.children || node.children.every(isArtOnly);
}
function hasVector(node) {
  return VECTOR.indexOf(node.type) > -1 || (!!node.children && node.children.some(hasVector));
}
function isIcon(node) {
  if (node.width > ICON_MAX || node.height > ICON_MAX) return false;
  if (VECTOR.indexOf(node.type) > -1) return !hasImage(node);
  return BOX.indexOf(node.type) > -1 && isArtOnly(node) && hasVector(node);
}
function collect(node, images, icons) {
  if (Array.isArray(node.fills)) {
    node.fills.forEach(function (f) {
      if (f.type === 'IMAGE' && f.imageHash && !images.has(f.imageHash)) images.set(f.imageHash, node.name);
    });
  }
  if (isIcon(node)) { icons.push(node); return; }
  if (node.children) node.children.forEach(function (child) { collect(child, images, icons); });
}
function extension(b) {
  if (b[0] === 0x89) return 'png';
  if (b[0] === 0xff) return 'jpg';
  if (b[0] === 0x47) return 'gif';
  return 'webp';
}
function unique(used, folder, name, ext) {
  var base = (name || 'asset').replace(/[\\/:*?"<>|\n]+/g, '-').trim().slice(0, 60) || 'asset';
  var path = folder + '/' + base + '.' + ext;
  for (var i = 2; used.has(path); i++) path = folder + '/' + base + '-' + i + '.' + ext;
  used.add(path);
  return path;
}

async function run() {
  var roots = figma.currentPage.selection.length ? figma.currentPage.selection : figma.currentPage.children;
  var images = new Map(), icons = [], used = new Set(), seen = new Set(), files = [], failed = 0;
  roots.forEach(function (node) { collect(node, images, icons); });

  for (var [hash, name] of images) {
    try {
      var bytes = await figma.getImageByHash(hash).getBytesAsync();
      files.push({ name: unique(used, 'images', name, extension(bytes)), bytes: bytes });
    } catch (e) { failed++; }
  }
  for (var node of icons) {
    try {
      var svg = await node.exportAsync({ format: 'SVG' });
      var key = String.fromCharCode.apply(null, svg.slice(0, 20000)) + svg.length;
      if (seen.has(key)) continue;
      seen.add(key);
      files.push({ name: unique(used, 'icons', node.name, 'svg'), bytes: svg });
    } catch (e) { failed++; }
  }

  if (!files.length) return figma.closePlugin('عکس یا آیکونی پیدا نشد.');
  figma.showUI(__html__, { width: 300, height: 120 });
  figma.ui.postMessage({ files: files, failed: failed, title: figma.currentPage.name });
}
run().catch(function (e) { figma.closePlugin('خطا: ' + e.message); });
