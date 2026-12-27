#!/usr/bin/env python3
"""Tạo ảnh Facebook 1080x1350 có chữ cho một bài trên danangstay.com.vn, tải lên Media của web.

python3 tao_anh_fb.py <ID bài> "<TIÊU ĐỀ IN HOA, xuống dòng bằng |>" "<câu gợi tò mò>" "<dòng ý chính>" [--nhan "CẨM NANG"|"TIN MỚI"|"QUY ĐỊNH MỚI"] [--lienhe "Zalo Hoàng Hiệp · 0904 567 009"]
In ra JSON {"url": ..., "media": ..., "credit": ...}. Ảnh nền là ảnh bìa của bài.
Cần: node + playwright (có sẵn trong môi trường), ảnh logo ../logo/final/danangstay-logo.png.
"""
import html, json, os, re, subprocess, sys, tempfile, urllib.request

WP = "https://danangstay.com.vn/wp-json"
HERE = os.path.dirname(os.path.abspath(__file__))
LOGO = os.path.join(HERE, "..", "logo", "final2", "danangstay-ngang.png")


def get(u):
    return json.load(urllib.request.urlopen(urllib.request.Request(u, headers={"User-Agent": "DanangStayBot"}), timeout=60))


def main():
    a = sys.argv[1:]
    nhan = "CẨM NANG"
    if "--nhan" in a:
        i = a.index("--nhan"); nhan = a[i + 1]; del a[i:i + 2]
    lienhe = "Zalo · WhatsApp 0909 669 325"
    if "--lienhe" in a:  # e.g. bài bất động sản: "Zalo Hoàng Hiệp · 0904 567 009"
        i = a.index("--lienhe"); lienhe = a[i + 1]; del a[i:i + 2]
    anh = credit_rieng = None
    if "--anh" in a:  # ảnh nền khác (ảnh trong bài) khi ảnh bìa tối/khó đọc
        i = a.index("--anh"); anh = a[i + 1]; del a[i:i + 2]
    if "--credit" in a:
        i = a.index("--credit"); credit_rieng = a[i + 1]; del a[i:i + 2]
    xem = "--xem" in a
    if xem: a.remove("--xem")
    pid, tieude, cau, dong = a[0], a[1], a[2], a[3]
    p = get(f"{WP}/wp/v2/posts/{pid}?_fields=id,slug,featured_media")
    if not p.get("featured_media"):
        sys.exit("Bài chưa có ảnh bìa")
    m = get(f"{WP}/wp/v2/media/{p['featured_media']}?_fields=source_url,caption")
    credit = re.sub("<[^>]+>", "", html.unescape(m["caption"]["rendered"])).strip() or "Unsplash"
    if anh:
        m["source_url"] = anh; credit = credit_rieng or credit
    d = tempfile.mkdtemp()
    bg = os.path.join(d, "bg.jpg")
    urllib.request.urlretrieve(m["source_url"], bg)
    e = html.escape
    t = "<br>".join(e(x.strip()) for x in tieude.split("|"))
    page = f'''<!doctype html><meta charset="utf-8"><link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@500;700;800&family=Cormorant+Garamond:ital,wght@1,600&display=swap" rel="stylesheet">
<style>html,body{{margin:0}}.c{{width:1080px;height:1350px;position:relative;overflow:hidden;font-family:'Be Vietnam Pro',sans-serif;color:#fff;background:#f25c05}}
.top{{position:absolute;left:0;right:0;top:0;height:640px;background:radial-gradient(120% 90% at 100% 100%,#ffe08a 0,#ffb347 22%,#ff8a1f 48%,#f25c05 76%,#e04a00 100%);overflow:hidden}}
.top:before{{content:"";position:absolute;width:620px;height:620px;right:-160px;top:-260px;border-radius:50%;background:radial-gradient(circle,rgba(255,236,170,.55),rgba(255,236,170,0) 70%)}}
.top:after{{content:"";position:absolute;width:520px;height:520px;left:-200px;bottom:-300px;border-radius:50%;background:radial-gradient(circle,rgba(255,120,0,.6),rgba(255,120,0,0) 70%)}}
.lg{{position:absolute;left:50%;top:44px;transform:translateX(-50%);height:74px;padding:12px 22px;background:rgba(255,255,255,.95);border-radius:20px;z-index:2}}
.tag{{position:absolute;left:50%;top:162px;transform:translateX(-50%);border:2px solid rgba(255,255,255,.85);padding:10px 22px;border-radius:999px;font:700 22px/1 'Be Vietnam Pro';letter-spacing:.14em;z-index:2;white-space:nowrap}}
.tx{{position:absolute;left:70px;right:70px;top:226px;height:400px;display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center;z-index:2}}
h1{{margin:0;font:800 78px/1.12 'Be Vietnam Pro';letter-spacing:.01em;text-transform:uppercase;text-shadow:0 3px 18px rgba(150,40,0,.25)}}
h2{{margin:20px 0 0;font:600 36px/1.3 'Be Vietnam Pro';color:#fff3d6}}
p{{margin:12px 0 0;font:500 27px/1.4 'Be Vietnam Pro';color:rgba(255,255,255,.88)}}
.bg{{position:absolute;left:0;right:0;top:640px;width:100%;height:710px;object-fit:cover}}
.ft{{position:absolute;left:40px;right:40px;bottom:36px;height:96px;display:flex;align-items:center;justify-content:space-between;padding:0 30px;background:rgba(255,255,255,.95);border-radius:24px;color:#4a1f05;box-shadow:0 10px 30px rgba(0,0,0,.25)}}
.ft b{{background:linear-gradient(100deg,#e04a00,#ff8a1f);color:#fff;border-radius:14px;padding:14px 20px;font:700 27px/1 'Be Vietnam Pro'}}.ft span{{font:800 28px/1 'Be Vietnam Pro'}}
.cr{{position:absolute;right:22px;top:654px;font:400 16px/1 'Be Vietnam Pro';color:rgba(255,255,255,.85);text-shadow:0 1px 4px rgba(0,0,0,.6)}}</style>
<div class="c"><div class="top"></div><img class="lg" src="file://{os.path.abspath(LOGO)}"><div class="tag">{e(nhan)}</div>
<div class="tx"><h1 style="font-size:{66 if tieude.count("|")>=2 or len(tieude)>34 else 78}px">{t}</h1><h2>{e(cau)}</h2><p>{e(dong)}</p></div><img class="bg" src="file://{bg}"><div class="cr">Ảnh: {e(credit)}</div>
<div class="ft"><b>{e(lienhe)}</b><span>danangstay.com.vn</span></div></div>'''
    hp = os.path.join(d, "a.html"); open(hp, "w").write(page)
    out = os.path.join(d, "fb.jpg")
    js = ("const {chromium}=require('playwright');(async()=>{const b=await chromium.launch();const p=await b.newPage({viewport:{width:1080,height:1350}});"
          f"await p.goto('file://{hp}',{{waitUntil:'networkidle'}});await p.evaluate(()=>document.fonts.ready);await p.waitForTimeout(300);"
          f"await p.screenshot({{path:'{out}',type:'jpeg',quality:90}});await b.close();}})();")
    subprocess.run(["node", "-e", js], check=True)
    name = f"fb-{p['slug'][:60]}.jpg"
    if xem:
        keep = os.path.join(HERE, "anh-bai", "xem-" + name); os.replace(out, keep); print(keep); return
    r = urllib.request.Request(f"{WP}/wp/v2/media", data=open(out, "rb").read(), method="POST", headers={
        "Content-Type": "image/jpeg", "Content-Disposition": "attachment; filename=" + name, "User-Agent": "DanangStayBot"})
    j = json.load(urllib.request.urlopen(r, timeout=120))
    keep = os.path.join(HERE, "anh-bai", name)
    os.makedirs(os.path.dirname(keep), exist_ok=True)
    os.replace(out, keep)
    print(json.dumps({"url": j["source_url"], "media": j["id"], "credit": credit, "file": keep}, ensure_ascii=False))


if __name__ == "__main__":
    main()
