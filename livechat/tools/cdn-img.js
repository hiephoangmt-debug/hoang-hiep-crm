// Đổi link ảnh GitHub raw (chậm) sang bản WebP nén trên CDN jsDelivr (nhanh, có máy chủ châu Á),
// thêm srcset 480/720/960 để điện thoại chỉ tải ảnh vừa đủ nét.
// Chỉ đổi ảnh đã có bản nén trong public/img-w/; ảnh chia sẻ (og:image, twitter:image) giữ JPG cho Facebook/Zalo.
// Dùng: node tools/cdn-img.js <file.html> [...]   (export-landing.js cũng tự gọi)
// Thêm ảnh mới: tạo bản .webp (960px) + -720.webp + -480.webp trong public/img-w, commit, rồi cập nhật CDN_REF.
const fs = require('fs');
const path = require('path');
const REPO = 'hiephoangmt-debug/hoang-hiep-crm';
const ROOT = path.join(__dirname, '..', '..');
const IMGW = path.join(ROOT, 'livechat/public/img-w');
const CDN_REF = process.env.CDN_REF || '3cb8ab36d29cdde3b3fa0bfe2ed3dd4125a7a2b2'; // commit chứa public/img-w (kể cả bản -480/-720)
const CDN = `https://cdn.jsdelivr.net/gh/${REPO}@${CDN_REF}/livechat/public/img-w/`;
const esc = s => s.replace(/[.*+?^${}()|[\]\\\/]/g, '\\$&');

function toCdn(html) {
  const rawRe = new RegExp('https://raw\\.githubusercontent\\.com/' + esc(REPO) + '/[0-9a-f]{7,40}/livechat/public/img/([\\w./-]+?)\\.(?:jpe?g|png)', 'g');
  const cdnRe = new RegExp('https://cdn\\.jsdelivr\\.net/gh/' + esc(REPO) + '@[0-9a-f]{7,40}/livechat/public/img-w/([\\w./-]+?\\.webp)', 'g');
  html = html.split('\n').map(line => {
    if (/<meta[^>]+(og:image|twitter:image)/i.test(line)) return line;
    return line
      .replace(rawRe, (m, rel) => fs.existsSync(path.join(IMGW, rel + '.webp')) ? CDN + rel + '.webp' : m)
      .replace(cdnRe, (m, rel) => fs.existsSync(path.join(IMGW, rel)) ? CDN + rel : m);
  }).join('\n');
  const variant = (rel, w) => { const v = rel.replace(/\.webp$/, `-${w}.webp`); return fs.existsSync(path.join(IMGW, v)) ? v : null; };
  // <img> thường: srcset 480/720/960; ô rộng (rf-w) chiếm cả màn hình điện thoại
  html = html.replace(/<img\b[^>]*>/g, (tag, off) => {
    if (/srcset=/.test(tag) || /fetchpriority="high"/.test(tag)) return tag;
    const m = tag.match(/src="(https:\/\/cdn\.jsdelivr\.net\/[^"]*\/img-w\/)([\w./-]+?\.webp)"/);
    if (!m || /-(480|720)\.webp$/.test(m[2])) return tag;
    const v4 = variant(m[2], 480), v7 = variant(m[2], 720);
    if (!v4 && !v7) return tag;
    const set = [v4 && `${CDN}${v4} 480w`, v7 && `${CDN}${v7} 720w`, `${CDN}${m[2]} 960w`].filter(Boolean).join(', ');
    const wide = /rf-w|rf-t/.test(html.slice(Math.max(0, off - 80), off));
    const sizes = wide ? '(max-width:800px) 60vw, 50vw' : '(max-width:800px) 34vw, 30vw'; // điện thoại màn nét 3x vẫn chọn bản 480/720
    return tag.replace(/<img\b/, `<img srcset="${set}" sizes="${sizes}"`);
  });
  // Ảnh nền thẻ sản phẩm (không phải ảnh đầu trang): dùng bản 720
  html = html.replace(/(style="[^"]*background-image:url\(')(https:\/\/cdn\.jsdelivr\.net\/[^']*\/img-w\/)([\w./-]+?)\.webp('\))/g, (m, a, base, rel, b, off) => {
    if (/hero-bg"\s*$/.test(html.slice(Math.max(0, off - 40), off))) return m; // ảnh đầu trang /ads: giữ bản lớn, CSS đổi bản 720 cho điện thoại
    return fs.existsSync(path.join(IMGW, rel + '-720.webp')) ? a + base + rel + '-720.webp' + b : m;
  });
  // <source> ảnh đầu trang cho điện thoại: bản 720
  html = html.replace(/(<source media="\(max-width:800px\)" srcset="https:\/\/cdn\.jsdelivr\.net\/[^"]*\/img-w\/)([\w./-]+?)\.webp"/g,
    (m, a, rel) => fs.existsSync(path.join(IMGW, rel + '-720.webp')) ? a + rel + '-720.webp"' : m);
  html = html.replace(/(<link rel="preload" as="image" href="https:\/\/cdn\.jsdelivr\.net\/[^"]*\/img-w\/)([\w./-]+?)\.webp" media="\(max-width:800px\)"/g,
    (m, a, rel) => fs.existsSync(path.join(IMGW, rel + '-720.webp')) ? a + rel + '-720.webp" media="(max-width:800px)"' : m);
  return html;
}
module.exports = { toCdn };
if (require.main === module) {
  for (const f of process.argv.slice(2)) {
    const a = fs.readFileSync(f, 'utf8'), b = toCdn(a);
    fs.writeFileSync(f, b);
    console.log(f, 'srcset:', (b.match(/srcset="https:\/\/cdn/g) || []).length);
  }
}
