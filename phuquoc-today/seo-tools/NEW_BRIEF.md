# NEW articles brief — phuquoc-today.com

First read /tmp/claude-0/-home-user-hoang-hiep-crm/cbe24808-a469-5048-9c13-08e8ad9c402b/scratchpad/seo/BRIEF.md (SEO + accuracy + markup rules, internal link list). Everything there applies, with these changes:

## Output (do NOT publish, do NOT call any write endpoint)
One folder per article: /tmp/claude-0/-home-user-hoang-hiep-crm/cbe24808-a469-5048-9c13-08e8ad9c402b/scratchpad/seo/new/<key>/ containing vi.html, en.html, ko.html, meta.json:
{"cat":"hotels|places|food|news|plan|culture","image":"<image key or full https://upload.wikimedia.org/... URL>","date":"YYYY-MM-DD (news: the source's date; others: omit)",
 "vi":{"title":"","slug":"ascii-slug-no-accents","excerpt":"","summary":["4 items"],"faq":[{"q":"","a":""}]},
 "en":{...same...},"ko":{...same, slug may be english + -ko...}}
<key> = short ascii id, e.g. top-hotels-grand-world.

## Length
VI 1,200–1,600 words; EN 1,000–1,400; KO equivalent depth. News: VI 900–1,400.

## Images
Besides the {{img:KEY}} keys, you may use real Wikimedia Commons photos: search https://commons.wikimedia.org/w/api.php?action=query&list=search&srnamespace=6&srsearch=Phu+Quoc+...&format=json , then get a 1280px thumb + license with action=query&prop=imageinfo&iiprop=url|extmetadata&iiurlwidth=1280&titles=File:... . Use only CC BY / CC BY-SA / CC0 / public domain files that really show the subject, and credit them in the figcaption ("Ảnh: Author / Wikimedia Commons, CC BY-SA 4.0"). Use the 1280px thumb URL (never 1920px). 2–3 figures per article; don't reuse the same photo across your articles if you can avoid it.

## Hotels articles (cat "hotels")
- Only real, currently operating properties you can confirm by web search (name, area/beach, star class, standout features). No prices, no star ratings you can't confirm, no claims about awards unless sourced.
- 5–8 properties per list, each with: area, why choose it, who it suits, things to know (e.g. distance to beach/Grand World, approximate). A comparison table.
- Golden Mountain Hotel (facts only from BRIEF.md) appears where it truly fits (near Grand World, north, mid-range, near VinWonders). Never claim it has a pool.
- CTA: hotline 0904 567 009 (never a person name) (Zalo/WhatsApp) can help check rooms for any hotel. KO: no KakaoTalk.

## News articles (cat "news")
- Real, recent Phú Quốc news (2026, prefer Oct–Dec 2026), each from reputable Vietnamese outlets you can fetch: vnexpress.net, e.vnexpress.net, vietnamplus.vn, en.vietnamplus.vn, dantri.com.vn, tuoitre.vn, vietnamnet.vn. Read the article; keep every figure exact; cite source + date in a final <p class="source">. Add a "what this means for travellers" section. Don't duplicate the two existing news topics (APEC 2027 project progress; peak-season Russian visitors/room shortage).

Reply when done with: key, category, word counts vi/en/ko, focus keywords, sources, and anything softened/left out.

## SOFT SELL (owner's request, overrides earlier CTA rules)
No sales blocks, no 'book now' sections, no repeated CTAs. At most ONE short, neutral sentence near the end mentioning the hotline 0904 567 009 (Zalo/WhatsApp) as a practical tip, and only where it truly helps. Mention Golden Mountain Hotel only in hotel lists or when the article is about the north/Grand World, as one option among others. Never a person's name.
