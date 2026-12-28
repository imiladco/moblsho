// Writes dist/: the importable plugin, with the AVIF encoder inlined into the window.
import { build } from 'esbuild';
import { copyFileSync, mkdirSync, readFileSync, writeFileSync } from 'node:fs';

const out = await build({
  entryPoints: ['avif-entry.js'], bundle: true, write: false, minify: true, format: 'iife',
  platform: 'browser', loader: { '.wasm': 'binary' }, define: { 'import.meta.url': '"https://plugin.invalid/"' },
});
const script = out.outputFiles[0].text.replace(/<\/script/gi, '<\\/script');
mkdirSync('dist', { recursive: true });
writeFileSync('dist/ui.html', readFileSync('ui.html', 'utf8').replace('<!--vendor-->', () => `<script>${script}</script>`));
for (const file of ['manifest.json', 'code.js']) copyFileSync(file, `dist/${file}`);
copyFileSync('node_modules/@jsquash/avif/LICENSE', 'dist/LICENSE-avif.txt');
