#!/usr/bin/env python3
"""Tạo ảnh Facebook 1080x1350 có chữ cho một bài trên phuquoc-today.com, tải lên Media của web.

python3 tao_anh_fb.py <link bài> "<TIÊU ĐỀ IN HOA, xuống dòng bằng |>" "<câu gợi tò mò>" "<dòng ý chính>" [--nhan "TIN MỚI"|"CẨM NANG"|"ƯU ĐÃI"] [--nen <link ảnh nền khác>]
Ảnh nền phải khớp nội dung: không dùng ảnh một resort khác để minh hoạ cho tên resort trong tiêu đề – khi đó dùng ảnh biển chung (--nen).
In ra JSON {"url": ..., "media": ..., "file": ...}. Ảnh nền là ảnh chia sẻ (og:image) của bài.
Khoá X-PQ-Token do proxy tự gắn.
"""
import html, json, os, re, subprocess, sys, tempfile, urllib.request

WP = "https://phuquoc-today.com/wp-json"
HERE = os.path.dirname(os.path.abspath(__file__))
LOGO = os.path.join(HERE, "..", "logo", "pq-logo-ngang-trang.svg")

def fetch(u, data=None, headers=None, method=None):
    h = {"User-Agent": "Mozilla/5.0 PhuQuocTodayBot", "X-PQ-Token": "x"}
    h.update(headers or {})
    return urllib.request.urlopen(urllib.request.Request(u, data=data, headers=h, method=method), timeout=180).read()

def main():
    a = sys.argv[1:]
    nhan = "TIN MỚI"; nen = None
    if "--nen" in a:
        i = a.index("--nen"); nen = a[i + 1]; del a[i:i + 2]
    if "--nhan" in a:
        i = a.index("--nhan"); nhan = a[i + 1]; del a[i:i + 2]
    link, tieude, cau, dong = a[0], a[1], a[2], a[3]
    page_html = fetch(link).decode("utf-8", "replace")
    img = nen or html.unescape(re.search(r'og:image" content="([^"]+)"', page_html).group(1))
    slug = link.rstrip("/").rsplit("/", 1)[-1]
    d = tempfile.mkdtemp(); bg = os.path.join(d, "bg.jpg")
    open(bg, "wb").write(fetch(img))
    e = html.escape
    t = "<br>".join(e(x.strip()) for x in tieude.split("|"))
    page = f'''<!doctype html><meta charset="utf-8"><link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@500;700;800&family=Cormorant+Garamond:ital,wght@1,600&display=swap" rel="stylesheet">
<style>html,body{{margin:0}}.c{{width:1080px;height:1350px;position:relative;overflow:hidden;font-family:'Be Vietnam Pro',sans-serif;color:#fff}}
.bg{{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}}
.sh{{position:absolute;inset:0;background:linear-gradient(180deg,rgba(10,42,82,.75) 0%,rgba(10,42,82,.25) 15%,rgba(10,42,82,0) 27%,rgba(10,42,82,0) 42%,rgba(10,42,82,.8) 66%,rgba(10,42,82,.97) 100%)}}
.lg{{position:absolute;left:40px;top:36px;width:440px;filter:drop-shadow(0 4px 14px rgba(0,0,0,.45))}}
.tag{{position:absolute;right:44px;top:56px;background:#f47c20;padding:12px 20px;border-radius:999px;font:700 22px/1 'Be Vietnam Pro';letter-spacing:.06em}}
.tx{{position:absolute;left:64px;right:64px;bottom:170px}}
h1{{margin:0;font:800 100px/1.1 'Be Vietnam Pro';text-shadow:0 4px 22px rgba(0,0,0,.35)}}
h2{{margin:22px 0 0;font:italic 600 58px/1.12 'Cormorant Garamond',serif;color:#ffb366}}
p{{margin:22px 0 0;font:500 30px/1.4 'Be Vietnam Pro';color:#dfe8f3}}
.ft{{position:absolute;left:0;right:0;bottom:0;height:110px;display:flex;align-items:center;justify-content:center;background:#fff;color:#0a2a52;font:700 32px/1 'Be Vietnam Pro';letter-spacing:.02em}}
.ft i{{color:#f47c20;font-style:normal;margin:0 14px}}</style>
<div class="c"><img class="bg" src="file://{bg}"><div class="sh"></div><img class="lg" src="file://{os.path.abspath(LOGO)}"><div class="tag">{e(nhan)}</div>
<div class="tx"><h1>{t}</h1><h2>{e(cau)}</h2><p>{e(dong)}</p></div>
<div class="ft">phuquoc-today.com<i>•</i>Khám phá đảo ngọc mỗi ngày</div></div>'''
    hp = os.path.join(d, "a.html"); open(hp, "w").write(page)
    out = os.path.join(d, "fb.jpg")
    js = ("const {chromium}=require('playwright');(async()=>{const b=await chromium.launch();const p=await b.newPage({viewport:{width:1080,height:1350}});"
          f"await p.goto('file://{hp}',{{waitUntil:'networkidle'}});await p.evaluate(()=>document.fonts.ready);await p.waitForTimeout(300);"
          f"await p.screenshot({{path:'{out}',type:'jpeg',quality:90}});await b.close();}})();")
    subprocess.run(["node", "-e", js], check=True)
    name = f"fb-{slug[:60]}.jpg"
    j = json.loads(fetch(f"{WP}/wp/v2/media", data=open(out, "rb").read(), method="POST",
                         headers={"Content-Type": "image/jpeg", "Content-Disposition": "attachment; filename=" + name}))
    keep = os.path.join(HERE, "anh-bai", name)
    os.makedirs(os.path.dirname(keep), exist_ok=True)
    os.replace(out, keep)
    print(json.dumps({"url": j.get("source_url"), "media": j.get("id"), "file": keep}, ensure_ascii=False))

if __name__ == "__main__":
    main()
