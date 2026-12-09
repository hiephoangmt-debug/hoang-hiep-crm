# SEO rewrite brief — phuquoc-today.com

Site: Phú Quốc travel guide (WordPress + Polylang). EN at root, VI under /vi/, KO under /ko/. It promotes Golden Mountain Hotel Phú Quốc (3-star, opened 2025, inside Grand World, Bãi Dài/Gành Dầu, ~40 rooms, NO pool, ~5 min drive to Corona Casino, ~7 min to VinWonders). Booking contact: hotline 0904 567 009 (Zalo/WhatsApp). NEVER mention any person name such as Vân Trần; no KakaoTalk. Never publish hotel prices.

## Read the current post
curl -sS -H "X-PQ-Token: x" "https://phuquoc-today.com/wp-json/wp/v2/posts/<ID>?context=edit&_fields=id,title,slug,excerpt,content,link"
(`content.raw` is the HTML; keep its markup style.) Also read the meta: the post page HTML shows summary/facts/FAQ.

## Write (do NOT publish anything, do NOT call any write endpoint)
For each article write three files into /tmp/claude-0/-home-user-hoang-hiep-crm/cbe24808-a469-5048-9c13-08e8ad9c402b/scratchpad/seo/<EN_ID>/ : vi.html, en.html, ko.html, plus meta.json:
{"vi":{"title":"…","excerpt":"…","summary":["…"],"faq":[{"q":"…","a":"…"}]},"en":{…},"ko":{…}}

Length: guide articles VI 1,300–1,800 words, EN 1,200–1,600, KO equivalent depth (not a short summary). News/hotel posts: see your task.

SEO rules:
- One focus keyword per language, the way people actually search (e.g. VI "kinh nghiệm du lịch Bắc đảo Phú Quốc", EN "north Phu Quoc things to do", KO "푸꾸옥 북부 여행"). Put it in the title, first paragraph, one H2 and the excerpt.
- title ≤ 60 characters; excerpt = meta description 140–160 characters.
- Open with a 2–3 sentence direct answer. Then H2 sections (6–9) with H3 where useful; short paragraphs; bullet lists; at least one comparison table (<table><tr><th>…) where it fits.
- Practical detail travellers search for: how to get there, distances/times by car from Dương Đông or the airport, best time of day/season, what to bring, mistakes to avoid, who it suits.
- FAQ: 5–6 real search questions with concise answers (goes in meta.json, not in the HTML — the theme renders FAQ + FAQ schema).
- summary: 4 bullet takeaways.
- 2–4 internal links to other site articles (use URLs from the list below, same language), and a natural CTA near the end for Golden Mountain Hotel / hotline 0904 567 009 when relevant to staying in the north. No hard sell.
- Markup available: <h2>, <h3>, <p>, <ul>/<ol>, <table>, <figure class="wide"><img src="{{img:KEY}}" alt="…"><figcaption>…</figcaption></figure>, <div class="tip"><b>Title</b><p>…</p></div>. Image KEYs: beach, hero, sunset, saobeach, kembeach, dinhcau, nightmarket, seafood, fishsauce, pepper, boats, grandworld, river, islands, prison, venice, coast. Use 2–3 figures with relevant keys, don't repeat the same key in one article.

Accuracy rules (important):
- Only state facts you are confident are true and stable. Do NOT invent prices, opening hours, ticket prices, phone numbers, distances you are unsure of. Use ranges/approximations ("khoảng 30–40 phút đi xe") and phrasing like "giá thay đổi theo mùa, nên kiểm tra trước".
- You may use WebSearch to check facts. Fetching pages only works for some hosts (vnexpress.net, e.vnexpress.net, vietnamplus.vn, dantri.com.vn, tuoitre.vn, vietnamnet.vn); search snippets are fine for confirming.
- Natural, fluent writing in each language — Vietnamese written for Vietnamese readers (not a translation), Korean natural for Korean travellers. No filler, no keyword stuffing.

Internal link list (EN / VI / KO slugs; EN root, VI under /vi/, KO under /ko/):
- Dương Đông: duong-dong-town-dinh-cau-guide / duong-dong-dinh-cau-cho-dem-va-nhip-song-thi-tran-dao / duong-dong-town-dinh-cau-guide-ko
- Hàm Ninh: ham-ninh-fishing-village / ham-ninh-va-bo-dong-lang-chai-cau-go-va-chua-nhin-ra-bien / ham-ninh-fishing-village-ko
- Food: what-to-eat-in-phu-quoc / an-gi-o-phu-quoc-nhung-mon-nhat-dinh-phai-thu / what-to-eat-in-phu-quoc-ko
- Souvenirs: phu-quoc-fish-sauce-pepper-pearls / mua-gi-o-phu-quoc-nuoc-mam-ho-tieu-ruou-sim-va-ngoc-trai / phu-quoc-fish-sauce-pepper-pearls-ko
- North: north-phu-quoc-grand-world-vinwonders / bac-dao-phu-quoc-grand-world-vinwonders-safari-va-ganh-dau / north-phu-quoc-grand-world-vinwonders-ko
- South: south-phu-quoc-hon-thom-cable-car-an-thoi / nam-dao-phu-quoc-cap-treo-hon-thom-quan-dao-an-thoi-va-di-tich-nha-tu (check exact VI slug via API) / south-phu-quoc-hon-thom-cable-car-an-thoi-ko
- Beaches: best-beaches-in-phu-quoc / nhung-bai-bien-dep-nhat-phu-quoc-va-mua-nao-nen-tam-o-dau / best-beaches-in-phu-quoc-ko
- Where to stay: where-to-stay-in-phu-quoc / o-dau-khi-den-phu-quoc-so-sanh-bac-dao-duong-dong-bai-truong-va-nam-dao / where-to-stay-in-phu-quoc-ko
- Travel tips: phu-quoc-travel-tips-visa-transport / truoc-chuyen-di-phu-quoc-… (check via API) / phu-quoc-travel-tips-visa-transport-ko
- Itinerary: phu-quoc-4-day-itinerary / lich-trinh-phu-quoc-4-ngay-3-dem-thong-tha / phu-quoc-4-day-itinerary-ko
- Weather: phu-quoc-weather-by-month / thoi-tiet-phu-quoc-theo-thang-… (check via API) / phu-quoc-weather-by-month-ko
- Golden Mountain Hotel: golden-mountain-hotel-phu-quoc-grand-world / golden-mountain-hotel-phu-quoc / golden-mountain-hotel-phu-quoc-ko
Verify any slug you're unsure of with: curl -sS "https://phuquoc-today.com/wp-json/wp/v2/posts?per_page=100&lang=vi&_fields=slug,link"

When done, reply with: per article the word counts (vi/en/ko), focus keywords, and any fact you weren't sure about and softened or left out.
