// Chụp các file img/info/*.html thành PNG 1200x675
const {chromium} = require('playwright'); const fs = require('fs'); const path = require('path');
(async () => {
  const dir = path.join(__dirname, 'img', 'info'); const b = await chromium.launch();
  const p = await b.newPage({viewport: {width: 1200, height: 675}});
  for (const f of fs.readdirSync(dir).filter(f => f.endsWith('.html'))) {
    await p.goto('file://' + path.join(dir, f), {waitUntil: 'networkidle'}); await p.evaluate(() => document.fonts.ready);
    await p.screenshot({path: path.join(dir, f.replace('.html', '.png')), type: 'png'}); console.log(f);
  }
  await b.close();
})();
