// Brand-style drawings that replace the builder's flat blue thumbnails.
const INK = '#0e1748';
const GOLD = '#cca75d';
const GOLD_DARK = '#8a6a28';

const svg = (inner) => `<svg viewBox="0 0 120 120" class="h-full w-full" aria-hidden="true" fill="none" stroke-linejoin="round" stroke-linecap="round">
  <ellipse cx="60" cy="113" rx="34" ry="3.5" fill="${INK}" opacity=".07"/>${inner}</svg>`;

const band = (d) => `<path d="${d}" fill="${GOLD}" stroke="${GOLD_DARK}" stroke-width=".9"/>`;
const pattern = (x, y1, y2) => {
  let marks = '';
  for (let y = y1 + 6; y < y2 - 4; y += 9) marks += `<path d="M${x} ${y - 2.2}l2.2 2.2-2.2 2.2-2.2-2.2z" fill="#fff" opacity=".55"/>`;
  return marks;
};

// Casula (chasuble) silhouette.
const CASULA = 'M60 14c-5 0-9 1.5-11.5 4.5L19 29.5C12.5 33 9 41 8 50c6 26 18 48 36 59 10.5 4.2 21.5 4.2 32 0 18-11 30-33 36-59-1-9-4.5-17-11-20.5L71.5 18.5C69 15.5 65 14 60 14Z';
const CASULA_NECK = 'M48.5 18.5c4 5 19 5 23 0';
const casula = (bands = '') => svg(`
  <path d="${CASULA}" fill="#fff" stroke="${INK}" stroke-width="1.6"/>
  <path d="M28 46c4 24 11 44 22 60M92 46c-4 24-11 44-22 60" stroke="${INK}" stroke-width=".8" opacity=".14"/>
  ${bands}
  <path d="${CASULA_NECK}" stroke="${INK}" stroke-width="1.6"/>`);

// Dalmática silhouette.
const DALM = 'M45 16c4 4.5 26 4.5 30 0l17 4.5L111 47l-14.5 8.5-8.5-11 2 66H30l2-66-8.5 11L9 47l19-26.5Z';
const DALM_NECK = 'M45 16c4 6.5 26 6.5 30 0';
const dalmatica = (bands = '') => svg(`
  <path d="${DALM}" fill="#fff" stroke="${INK}" stroke-width="1.6"/>
  <path d="M60 24v84" stroke="${INK}" stroke-width=".8" opacity=".12"/>
  ${bands}
  <path d="${DALM_NECK}" stroke="${INK}" stroke-width="1.6"/>`);

const sleeves = band('M9.8 47.5 23.4 55.5l3.4-5.2-13.6-8Z') + band('M110.2 47.5 96.6 55.5l-3.4-5.2 13.6-8Z');
const columns = band('M40 21.5h7.5V110H40Z') + band('M72.5 21.5H80V110h-7.5Z') + pattern(43.75, 22, 110) + pattern(76.25, 22, 110);

const none = (shape) => svg(`
  ${shape}
  <path d="M38 88 82 32" stroke="${INK}" stroke-width="1.6" opacity=".55"/>`);

export const ICONS = {
  'assets/images/models/model-01.jpg': casula(band('M53.5 21h13v91.6c-4.3.5-8.7.5-13 0Z') + pattern(60, 21, 112)),
  'assets/images/models/model-02.jpg': dalmatica(columns + sleeves),
  // Casula: central column, lower narrow column, Y cross.
  'assets/images/placement/modelos/tipo-1.png': casula(band('M53.5 21h13v91.6c-4.3.5-8.7.5-13 0Z') + pattern(60, 21, 112)),
  'assets/images/placement/modelos/tipo-2.png': casula(band('M56 38h8v74.8c-2.7.3-5.3.3-8 0Z') + pattern(60, 38, 112)),
  'assets/images/placement/modelos/tipo-3.png': casula(band('M42 22.5 48 20l12 22 12-22 6 2.5-14 25v65.3c-2.7.3-5.3.3-8 0V47.5Z') + pattern(60, 48, 112)),
  // Dalmática: two columns, columns with crossbar, plain.
  'assets/images/placement/modelos/tipo-1d.png': dalmatica(columns + sleeves),
  'assets/images/placement/modelos/tipo-2d.png': dalmatica(columns + band('M47.5 50h25v7.5h-25Z') + sleeves),
  'assets/images/placement/modelos/tipo-3d.png': dalmatica(),
  // "None" choices.
  'assets/images/medallion-color/md00-min.png': none(`<ellipse cx="60" cy="60" rx="20" ry="27" fill="#fff" stroke="${INK}" stroke-width="1.6" stroke-dasharray="4 4"/>`),
  'assets/images/medallion-front/med00-min.png': none(`<circle cx="60" cy="60" r="24" fill="#fff" stroke="${INK}" stroke-width="1.6" stroke-dasharray="4 4"/><path d="M60 48v24M50 58h20" stroke="${GOLD_DARK}" stroke-width="2"/>`),
  'assets/images/medallion-back/med00-min.png': none(`<circle cx="60" cy="60" r="24" fill="#fff" stroke="${INK}" stroke-width="1.6" stroke-dasharray="4 4"/><path d="M60 48v24M50 58h20" stroke="${GOLD_DARK}" stroke-width="2"/>`),
};

// Oxford fabric swatches, drawn in place of the "OXFORD <COR>" text images.
const FABRICS = {
  preto: ['#1d1e24', '#3a3c46'],
  verde: ['#2c7350', '#4f9a74'],
  perola: ['#efe7d8', '#fbf6ec'],
  rosa: ['#d9a5b4', '#ecc7d1'],
  roxo: ['#5f3787', '#8559ad'],
  vermelho: ['#b02a2c', '#d2524f'],
};

export const fabricSwatch = (thumb) => {
  const key = (thumb.match(/ox(\w+?)\.png$/) || [])[1];
  const colors = FABRICS[key];
  if (!colors) return null;
  const [base, light] = colors;
  const id = `dea-weave-${key}`;
  return `<svg viewBox="0 0 120 120" class="h-full w-full" aria-hidden="true">
    <defs>
      <pattern id="${id}" width="3" height="3" patternUnits="userSpaceOnUse">
        <path d="M0 .75h3M.75 0v3" stroke="${light}" stroke-width=".6" opacity=".4"/>
      </pattern>
      <linearGradient id="${id}-fold" x1="0" y1="0" x2="1" y2="1">
        <stop offset="0" stop-color="#fff" stop-opacity=".22"/>
        <stop offset=".38" stop-color="#fff" stop-opacity="0"/>
        <stop offset=".55" stop-color="#000" stop-opacity=".14"/>
        <stop offset=".62" stop-color="#fff" stop-opacity=".12"/>
        <stop offset="1" stop-color="#000" stop-opacity=".18"/>
      </linearGradient>
    </defs>
    <rect x="4" y="4" width="112" height="112" rx="14" fill="${base}"/>
    <rect x="4" y="4" width="112" height="112" rx="14" fill="url(#${id})"/>
    <rect x="4" y="4" width="112" height="112" rx="14" fill="url(#${id}-fold)"/>
    <rect x="4.5" y="4.5" width="111" height="111" rx="13.5" fill="none" stroke="#000" stroke-opacity=".08"/>
  </svg>`;
};

// Medallions: drawn shapes in velvet colors with a gold rim.
const VELVET = [
  ['#ffffff', '#dcdad3'], // Branco
  ['#2f8a5f', '#13492f'], // Verde
  ['#d23a3f', '#7f1219'], // Vermelho
  ['#7c4ab0', '#3b1a5e'], // Roxo
  ['#fbf3dc', '#dccb9e'], // Marfim
  ['#f2b3cb', '#c86b91'], // Rosa
];
const SHAPES = {
  cancaonova: 'M60 10c4 6 12 8 20 6 2 8 8 12 16 12-2 8-1 14 4 18-6 8-6 18-4 26-8 4-16 12-20 20-6 2-12 8-16 18-4-10-10-16-16-18-4-8-12-16-20-20 2-8 2-18-4-26 5-4 6-10 4-18 8 0 14-4 16-12 8 2 16 0 20-6Z',
  oval: 'M60 10c22 0 36 22 36 50s-14 50-36 50-36-22-36-50 14-50 36-50Z',
  quinas: 'M60 12c11 0 19 8 19 19 0 2 0 4-1 6 2-1 4-1 6-1 11 0 19 9 19 20s-8 20-19 20c-2 0-4 0-6-1 1 2 1 4 1 6 0 11-8 19-19 19s-19-8-19-19c0-2 0-4 1-6-2 1-4 1-6 1-11 0-19-9-19-20s8-20 19-20c2 0 4 0 6 1-1-2-1-4-1-6 0-11 8-19 19-19Z',
};

export const medallionIcon = (thumb) => {
  const m = thumb.match(/medallion-color\/(\w+?)\/[a-z]+(\d)-min\.png$/);
  if (!m || !SHAPES[m[1]]) return null;
  const [light, dark] = VELVET[m[2] - 1] || VELVET[0];
  const id = `dea-vel-${m[1]}-${m[2]}`;
  return `<svg viewBox="0 0 120 120" class="h-full w-full" aria-hidden="true">
    <defs><radialGradient id="${id}" cx=".38" cy=".32" r=".8"><stop offset="0" stop-color="${light}"/><stop offset="1" stop-color="${dark}"/></radialGradient></defs>
    <ellipse cx="60" cy="113" rx="26" ry="3" fill="${INK}" opacity=".08"/>
    <path d="${SHAPES[m[1]]}" fill="${GOLD}" stroke="${GOLD_DARK}" stroke-width="1.2"/>
    <path d="${SHAPES[m[1]]}" fill="url(#${id})" transform="translate(60 60) scale(.84) translate(-60 -60)"/>
    <path d="${SHAPES[m[1]]}" fill="none" stroke="#fff" stroke-opacity=".55" stroke-width="1.2" stroke-dasharray="1.5 2.5" transform="translate(60 60) scale(.76) translate(-60 -60)"/>
  </svg>`;
};

// Embroidered symbols, drawn as gold line art.
const G = `fill="${GOLD}" stroke="${GOLD_DARK}" stroke-width="1.3"`;
const L = `fill="none" stroke="${GOLD_DARK}" stroke-width="2"`;
const serif = 'font-family="Cormorant, Georgia, serif" font-weight="700"';
const rays = (n, r1, r2) => [...Array(n)].map((_, i) => {
  const a = (i / n) * Math.PI * 2;
  return `M${(60 + Math.cos(a) * r1).toFixed(1)} ${(60 + Math.sin(a) * r1).toFixed(1)}L${(60 + Math.cos(a) * r2).toFixed(1)} ${(60 + Math.sin(a) * r2).toFixed(1)}`;
}).join('');

const SYMBOLS = {
  // Cordeiro (Agnus Dei).
  1: `<g transform="translate(60 60) scale(1.3) translate(-62 -58)"><circle cx="42" cy="50" r="13" fill="none" stroke="${GOLD}" stroke-width="2"/>
      <path d="M84 24v60" stroke="${GOLD_DARK}" stroke-width="2.4"/><path d="M79 30h10" stroke="${GOLD_DARK}" stroke-width="2.4"/>
      <path d="M85 34h17l-5 6 5 6H85Z" fill="#c0303a" stroke="#7f1219" stroke-width="1"/>
      <path d="M44 84c-6 0-10-4-9-9-5-2-6-8-2-11 0-5 5-8 10-6 3-4 9-5 13-2 4-3 10-3 14 1 5-1 10 3 10 8 4 3 4 9 0 12 1 5-4 8-9 7H44Z" fill="#fbf8f0" stroke="${GOLD_DARK}" stroke-width="1.4"/>
      <path d="M37 59c-4-1-7-5-6-9s5-7 9-7c5 0 8 4 8 9" fill="#fbf8f0" stroke="${GOLD_DARK}" stroke-width="1.4"/>
      <path d="M40 44c-3-2-6-2-8 0" stroke="${GOLD_DARK}" stroke-width="1.4" fill="none"/>
      <circle cx="37" cy="50" r="1.2" fill="${INK}"/>
      <path d="M30 92h60" stroke="${GOLD}" stroke-width="3"/></g>`,
  // Cruz florenciada.
  2: `<path d="${rays(16, 30, 44)}" stroke="${GOLD}" stroke-width="1.4" opacity=".7"/>
      <path d="M55 30h10v25h25v10H65v25H55V65H30V55h25Z" ${G}/>
      ${[[60, 22], [60, 98], [22, 60], [98, 60]].map(([x, y]) => `<circle cx="${x}" cy="${y}" r="6" ${G}/><circle cx="${x + (x === 60 ? -7 : 0)}" cy="${y + (y === 60 ? -7 : 0)}" r="4.5" ${G}/><circle cx="${x + (x === 60 ? 7 : 0)}" cy="${y + (y === 60 ? 7 : 0)}" r="4.5" ${G}/>`).join('')}
      <circle cx="60" cy="60" r="5" fill="#fff" stroke="${GOLD_DARK}" stroke-width="1.3"/>`,
  // Espírito Santo (pomba).
  3: `<path d="${rays(24, 34, 52)}" stroke="${GOLD}" stroke-width="1.4" opacity=".75"/>
      <path d="M60 50c-10-12-26-16-42-12 10 6 18 14 34 18Z" fill="#fff" stroke="${GOLD_DARK}" stroke-width="1.4"/>
      <path d="M60 50c10-12 26-16 42-12-10 6-18 14-34 18Z" fill="#fff" stroke="${GOLD_DARK}" stroke-width="1.4"/>
      <path d="M60 40c5 0 8 4 7 9l-1 18c3 4 6 10 4 16-3-2-6-4-10-4s-7 2-10 4c-2-6 1-12 4-16l-1-18c-1-5 2-9 7-9Z" fill="#fff" stroke="${GOLD_DARK}" stroke-width="1.4"/>
      <path d="M57 38l3-5 3 5" fill="${GOLD}" stroke="${GOLD_DARK}" stroke-width="1"/>`,
  // IHS.
  4: `<path d="M60 14v16M54 20h12" stroke="${GOLD_DARK}" stroke-width="3"/>
      <text x="60" y="78" text-anchor="middle" font-size="50" ${serif} ${G}>IHS</text>
      <path d="M34 92h52" stroke="${GOLD}" stroke-width="2"/>`,
  // Ave Maria.
  5: `<path d="M44 30l5-10 6 7 5-10 5 10 6-7 5 10Z" ${G}/>
      <text x="60" y="84" text-anchor="middle" font-size="50" letter-spacing="-4" ${serif} ${G}>AM</text>
      <path d="M34 94h52" stroke="${GOLD}" stroke-width="2"/>`,
  // Pelicano.
  6: `<g transform="translate(60 60) scale(1.25) translate(-60 -64)"><path d="M30 84h60c-2 12-14 18-30 18s-28-6-30-18Z" fill="#a88443" stroke="${GOLD_DARK}" stroke-width="1.3"/>
      <path d="M34 90 86 90M38 96h44M44 86l8 14M60 86l0 15M76 86l-8 14" stroke="${GOLD_DARK}" stroke-width=".9" opacity=".7"/>
      <path d="M60 82c-12 0-18-8-16-20 6 4 10 4 16 2 6 2 10 2 16-2 2 12-4 20-16 20Z" fill="#fff" stroke="${GOLD_DARK}" stroke-width="1.3"/>
      <path d="M44 62c-8-12-6-28 4-38 0 12 4 22 12 30M76 62c8-12 6-28-4-38 0 12-4 22-12 30" fill="${GOLD}" stroke="${GOLD_DARK}" stroke-width="1.3"/>
      <path d="M60 62c-4-8-4-16 0-22 4-4 9-2 9 3 0 4-3 6-6 8l-2 10" fill="#fff" stroke="${GOLD_DARK}" stroke-width="1.3"/>
      <path d="M66 46l-4 14" stroke="${GOLD_DARK}" stroke-width="1.6"/>
      <circle cx="61" cy="67" r="2.2" fill="#c0303a"/><circle cx="56" cy="72" r="1.6" fill="#c0303a"/></g>`,
  // Chi-Rho com Alfa e Ômega.
  7: `<path d="M60 18v84" stroke="${GOLD_DARK}" stroke-width="7"/><path d="M60 18v84" stroke="${GOLD}" stroke-width="4"/>
      <path d="M60 20h8c8 0 13 5 13 12s-5 12-13 12h-8" fill="none" stroke="${GOLD_DARK}" stroke-width="7"/>
      <path d="M60 20h8c8 0 13 5 13 12s-5 12-13 12h-8" fill="none" stroke="${GOLD}" stroke-width="4"/>
      <path d="M42 50 78 86M78 50 42 86" stroke="${GOLD_DARK}" stroke-width="7"/><path d="M42 50 78 86M78 50 42 86" stroke="${GOLD}" stroke-width="4"/>
      <text x="24" y="84" text-anchor="middle" font-size="26" ${serif} ${G}>Α</text>
      <text x="96" y="84" text-anchor="middle" font-size="26" ${serif} ${G}>Ω</text>`,
};

export const symbolIcon = (thumb) => {
  const m = thumb.match(/medallion-(?:front|back)\/med(\d)-min\.png$/);
  return m && SYMBOLS[m[1]] ? svg(SYMBOLS[m[1]]) : null;
};
