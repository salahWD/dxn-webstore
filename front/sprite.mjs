// Copies the icon sprite from the built home page (front/include/icons.pug) into include/icons.svg for the PHP pages.
import fs from 'node:fs';

const html = fs.readFileSync('dist/home.html', 'utf8');
const at = html.indexOf('<svg class="sprite"');
if (at < 0) throw new Error('sprite.mjs: no icon sprite in dist/home.html; run npm run build:html first');
const end = html.indexOf('</svg>', at) + '</svg>'.length;
fs.writeFileSync('include/icons.svg', `<!-- the icon sprite (generated from front/include/icons.pug: npm run build) -->\n${html.slice(at, end)}\n`);
console.log('include/icons.svg written');
