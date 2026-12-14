// Đổi link ảnh GitHub raw (chậm) sang bản WebP nén trên CDN jsDelivr (nhanh, có máy chủ châu Á).
// Chỉ đổi ảnh đã có bản nén trong public/img-w/; ảnh chia sẻ (og:image, twitter:image) giữ JPG cho Facebook/Zalo.
// Dùng: node tools/cdn-img.js <file.html> [...]   (export-landing.js cũng tự gọi)
const fs = require('fs');
const path = require('path');
const REPO = 'hiephoangmt-debug/hoang-hiep-crm';
const ROOT = path.join(__dirname, '..', '..');
const CDN_REF = process.env.CDN_REF || '37d4abce308d490d8d5dd28840fd60dfd16ac8ae'; // commit chứa public/img-w

function toCdn(html) {
  const re = new RegExp('https://raw\\.githubusercontent\\.com/' + REPO.replace('/', '\\/') + '/[0-9a-f]{7,40}/livechat/public/img/([\\w./-]+?)\\.(?:jpe?g|png)', 'g');
  return html.split('\n').map(line => {
    if (/<meta[^>]+(og:image|twitter:image)/i.test(line)) return line;
    return line.replace(re, (m, rel) => {
      const w = path.join(ROOT, 'livechat/public/img-w', rel + '.webp');
      return fs.existsSync(w) ? `https://cdn.jsdelivr.net/gh/${REPO}@${CDN_REF}/livechat/public/img-w/${rel}.webp` : m;
    });
  }).join('\n');
}
module.exports = { toCdn };
if (require.main === module) {
  for (const f of process.argv.slice(2)) {
    const a = fs.readFileSync(f, 'utf8'), b = toCdn(a);
    fs.writeFileSync(f, b);
    console.log(f, (a.match(/raw\.githubusercontent\.com[^"' )]*\/img\//g) || []).length, '→', (b.match(/raw\.githubusercontent\.com[^"' )]*\/img\//g) || []).length, 'link GitHub còn lại');
  }
}
