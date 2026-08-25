import { readFileSync, writeFileSync, existsSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import path from 'node:path';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const raiz = path.resolve(__dirname, '..');
const svgsBase = path.join(raiz, 'node_modules/@fortawesome/fontawesome-free/svgs');

// Inventário fechado — spec 01 §8
const solid = [
  'arrow-right', 'arrow-left', 'chevron-down', 'chevron-right', 'bars', 'xmark',
  'magnifying-glass', 'calendar-days', 'location-dot', 'clock', 'phone', 'envelope',
  'paper-plane', 'copy', 'check', 'circle-check', 'circle-exclamation', 'triangle-exclamation',
  'play', 'pause', 'quote-left', 'users', 'graduation-cap', 'futbol', 'hand-holding-heart',
  'heart', 'seedling', 'shield-halved', 'trophy', 'image', 'images', 'newspaper',
  'diagram-project', 'sliders', 'gear', 'right-from-bracket', 'pen-to-square', 'trash',
  'plus', 'eye', 'eye-slash', 'download', 'filter', 'list-check', 'inbox', 'lock',
  'qrcode', 'share-nodes', 'link',
];

const brands = ['whatsapp', 'instagram', 'facebook-f', 'youtube', 'linkedin-in', 'x-twitter'];

function extrairPath(conteudoSvg) {
  const viewBoxMatch = conteudoSvg.match(/viewBox="([^"]+)"/);
  const pathMatch = conteudoSvg.match(/<path[^>]*\bd="([^"]+)"/);

  if (!viewBoxMatch || !pathMatch) {
    throw new Error('SVG sem viewBox ou path reconhecível');
  }

  return { viewBox: viewBoxMatch[1], d: pathMatch[1] };
}

let simbolos = '';
let total = 0;
const faltando = [];

for (const nome of solid) {
  const arquivo = path.join(svgsBase, 'solid', `${nome}.svg`);
  if (!existsSync(arquivo)) { faltando.push(`solid/${nome}`); continue; }
  const { viewBox, d } = extrairPath(readFileSync(arquivo, 'utf8'));
  simbolos += `<symbol id="${nome}" viewBox="${viewBox}"><path fill="currentColor" d="${d}"/></symbol>\n`;
  total++;
}

for (const nome of brands) {
  const arquivo = path.join(svgsBase, 'brands', `${nome}.svg`);
  if (!existsSync(arquivo)) { faltando.push(`brands/${nome}`); continue; }
  const { viewBox, d } = extrairPath(readFileSync(arquivo, 'utf8'));
  simbolos += `<symbol id="${nome}" viewBox="${viewBox}"><path fill="currentColor" d="${d}"/></symbol>\n`;
  total++;
}

if (faltando.length) {
  console.error('Ícones não encontrados:', faltando.join(', '));
  process.exit(1);
}

const sprite = `<svg xmlns="http://www.w3.org/2000/svg" style="display:none">\n${simbolos}</svg>\n`;

const destino = path.join(raiz, 'public/icons');
if (!existsSync(destino)) {
  const fs = await import('node:fs');
  fs.mkdirSync(destino, { recursive: true });
}

writeFileSync(path.join(destino, 'sprite.svg'), sprite, 'utf8');

console.log(`Sprite gerado com ${total} ícones em public/icons/sprite.svg`);
