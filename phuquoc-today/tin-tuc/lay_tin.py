"""Lấy tin mới về Phú Quốc (72 giờ) từ RSS các báo lớn, bỏ tin đã viết trên phuquoc-today.com.
In ra JSON danh sách ứng viên. Chạy: python3 -I lay_tin.py [số_giờ]"""
import json, re, sys, os, html, urllib.request, urllib.parse, email.utils, datetime as dt
FEEDS = {
    "Tuổi Trẻ": ["https://tuoitre.vn/rss/du-lich.rss", "https://tuoitre.vn/rss/thoi-su.rss", "https://tuoitre.vn/rss/kinh-doanh.rss"],
    "VnExpress": ["https://vnexpress.net/rss/du-lich.rss", "https://vnexpress.net/rss/thoi-su.rss", "https://vnexpress.net/rss/kinh-doanh.rss", "https://vnexpress.net/rss/bat-dong-san.rss"],
    "VietNamNet": ["https://vietnamnet.vn/rss/du-lich.rss"],
    "Dân trí": ["https://dantri.com.vn/rss/du-lich.rss", "https://dantri.com.vn/rss/bat-dong-san.rss"],
    "Báo Văn hóa": ["https://baovanhoa.vn/rss/du-lich.rss"],
}
KEY = re.compile(r"Phú Quốc|Phu Quoc|An Thới|Dương Đông|Hòn Thơm|Gành Dầu|Bãi Khem|Bãi Kem|Bãi Sao|Bãi Trường|Bãi Dài|Hàm Ninh|Grand World|VinWonders Phú|Nam đảo|Bắc đảo|APEC 2027|đặc khu Phú", re.I)
SITE = "https://phuquoc-today.com/wp-json/wp/v2/posts"
HERE = os.path.dirname(os.path.abspath(__file__))
def get(url):
    req = urllib.request.Request(url, headers={"User-Agent": "Mozilla/5.0 PhuQuocTodayBot"})
    return urllib.request.urlopen(req, timeout=30).read().decode("utf-8", "replace")
try:
    DONE = set(json.load(open(os.path.join(HERE, "da_dang.json"))).get("nguon", []))
except Exception:
    DONE = set()
def used(link):
    if link in DONE:
        return True
    try:
        q = SITE + "?per_page=1&_fields=id&search=" + urllib.parse.quote(link)
        return len(json.loads(get(q))) > 0
    except Exception:
        return False
hours = int(sys.argv[1]) if len(sys.argv) > 1 else 72
now = dt.datetime.now(dt.timezone.utc); out = []
for name, urls in FEEDS.items():
    for url in urls:
        try:
            x = get(url)
        except Exception as e:
            print(f"# lỗi {name} {url}: {e}", file=sys.stderr); continue
        for it in re.findall(r"<item>(.*?)</item>", x, re.S)[:300]:
            f = lambda t: html.unescape(re.sub(r"<!\[CDATA\[|\]\]>", "", (re.search(fr"<{t}[^>]*>(.*?)</{t}>", it, re.S) or [None, ""])[1])).strip()
            title, link, desc = f("title"), f("link"), re.sub(r"<[^>]+>", " ", f("description"))
            try:
                pub = email.utils.parsedate_to_datetime(f("pubDate"))
            except Exception:
                continue
            if (now - pub).total_seconds() > hours * 3600 or not KEY.search(title + " " + desc):
                continue
            out.append({"nguon": name, "tieu_de": title, "link": link, "ngay": pub.isoformat(), "tom_tat": re.sub(r"\s+", " ", desc)[:300]})
seen, res = set(), []
for o in sorted(out, key=lambda o: o["ngay"], reverse=True):
    k = re.sub(r"\W+", "", o["tieu_de"].lower())[:40]
    if k in seen or o["link"] in seen or used(o["link"]):
        continue
    seen.add(k); seen.add(o["link"]); res.append(o)
print(json.dumps(res[:20], ensure_ascii=False, indent=1))
