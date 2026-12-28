// AVIF encoder (libavif, single thread) exposed to the plugin window as window.encodeAvif.
import factory from '@jsquash/avif/codec/enc/avif_enc.js';
import wasm from '@jsquash/avif/codec/enc/avif_enc.wasm';
import { defaultOptions } from '@jsquash/avif/meta.js';

let ready;
window.encodeAvif = async function (image, quality) {
  ready = ready || factory({ noInitialRun: true, wasmBinary: wasm });
  const encoder = await ready;
  const out = encoder.encode(new Uint8Array(image.data.buffer), image.width, image.height, { ...defaultOptions, quality, speed: 6 });
  if (!out) throw new Error('avif');
  return new Uint8Array(out);
};
