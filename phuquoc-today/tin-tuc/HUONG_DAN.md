# Tin tức tự động – phuquoc-today.com

Mỗi sáng, một phiên Claude theo lịch quét báo, chọn 1–2 tin về Phú Quốc, viết lại bằng 5 thứ tiếng và đăng vào chuyên mục **Tin tức**.

## Công cụ

| File | Việc |
|---|---|
| `lay_tin.py` | Đọc RSS của Tuổi Trẻ, VnExpress, VietNamNet, Dân trí, Báo Văn hóa (72 giờ). Chỉ giữ tin có nhắc Phú Quốc và các địa danh trên đảo. Bỏ tin đã đăng (`da_dang.json` và tìm trên site). |
| `dang_tin.py <key>` | Đăng `bai/<key>/` lên web: 5 bản vi, en, ko, ru, zh. Nối bản dịch, gắn ảnh bìa, tóm tắt và hỏi đáp. Lưu ảnh Wikimedia về máy chủ. Ghi `ids.json` và `da_dang.json`. |
| `clean.py` | Làm sạch trước khi đăng: bỏ tên người tư vấn và KakaoTalk, sửa câu tiếng Nga. |
| `da_dang.json` | Link bài báo gốc đã dùng và ID bài đã đăng. |
| `bai/news-christmas-new-year-2027/` | Bài mẫu để theo cấu trúc file. |

## Chọn tin

- **Ưu tiên lần lượt:** hạ tầng và quy hoạch (sân bay, cảng, đường, điện nước, đặc khu, APEC 2027), quy định mới cho du khách, đường bay mới, sự kiện và lễ hội, khu du lịch hoặc khách sạn mới mở, thời tiết và mùa du lịch, số liệu du lịch.
- **Bỏ:**
  - tin chính trị, tai nạn, hình sự;
  - tin bán bất động sản hoặc quảng cáo dự án;
  - tin chỉ nhắc Phú Quốc thoáng qua (ví dụ APEC ở tỉnh khác).
- **Chống trùng:** hai báo cùng đưa một việc thì gộp một bài, ghi cả hai nguồn. Bài cùng chủ đề đã có trên site trong 10 ngày thì bỏ, tra bằng `curl -s "https://phuquoc-today.com/wp-json/wp/v2/posts?search=<từ khoá>&_fields=id,title,date"`.
- **Không đủ tin tốt:** đăng 1 hoặc 0 bài. Không viết cho đủ số.

## Viết bài

- **Bản tiếng Việt `vi.html`:** 700–1.100 chữ, HTML thuần (p, h2, h3, ul, ol, table, strong, figure).
  - Đoạn mở 2–3 câu trả lời ngay "chuyện gì, ở đâu, khi nào".
  - 3–5 mục h2, trong đó bắt buộc có: "Ý nghĩa với du khách" (hoặc tên tương tự) và "Gợi ý cho chuyến đi".
  - Câu chữ của mình, không chép nguyên câu báo.
  - Giữ đúng ngày, giờ, số tiền, tên công trình. Không bịa số. Chỗ nguồn chưa rõ thì ghi "theo kế hoạch" hoặc "dự kiến".
- **Nguồn tham khảo:** cuối bài có h2 "Nguồn tham khảo" với `<ul class="ds-sources"><li>Tên báo – <a href="LINK GỐC" target="_blank" rel="noopener nofollow">Tiêu đề gốc</a> (ngày)</li></ul>`.
- **Liên kết trong site:** 2–3 link nội bộ tới bài phuquoc-today liên quan (tìm bằng `wp/v2/posts?search=`). Dùng link đúng ngôn ngữ của từng bản.
- **Bán hàng nhẹ nhàng:**
  - Không chèn số điện thoại, không tên người tư vấn.
  - Chỉ khi tin liên quan Bắc đảo, Grand World hoặc chỗ ở thì có thể thêm 1 câu tự nhiên nhắc tới bài Golden Mountain.
  - Banner gợi ý chỗ nghỉ do theme tự chèn, không cần thêm.
- **Bản en, ko, ru, zh:** viết lại tự nhiên cho từng nhóm khách, cùng dữ kiện, không dịch máy. Mục nguồn lần lượt là "Sources", "참고 자료", "Источники", "参考来源".
- **meta.json:** theo mẫu trong `dang_tin.py`. Mỗi ngôn ngữ có:
  - `title`: 50–70 ký tự, có "Phú Quốc" hoặc tên tương ứng;
  - `slug`: không dấu, ngắn. en không hậu tố; các ngôn ngữ khác thêm `-ko`, `-ru`, `-zh`; vi để không hậu tố hoặc thêm `-vi`;
  - `excerpt`: 140–160 ký tự;
  - `summary`: 3–4 ý;
  - `faq`: 3–4 câu.
- **Trường `cat` và `nguon`:** `cat` = "news"; `nguon` = danh sách link bài gốc.

## Ảnh

- **Không dùng ảnh của báo.**
- **Ảnh bìa (`image`):** dùng khoá ảnh có sẵn của theme: beach, hero, sunset, saobeach, kembeach, dinhcau, nightmarket, seafood, fishsauce, pepper, boats, grandworld, river, islands, prison, venice, coast. Hoặc dùng link `upload.wikimedia.org` của ảnh CC0, PD, CC BY, CC BY-SA đúng chủ đề (đã mở xem bằng Read).
- **Ảnh trong bài (tuỳ chọn):** `<figure class="wide"><img src="<link wikimedia>" alt="<mô tả đúng>" loading="lazy"><figcaption><chú thích> · Ảnh: <tác giả>, Wikimedia Commons</figcaption></figure>`. Không gán sai địa danh, không ảnh có người là chủ thể chính.

## Đăng

```
cd phuquoc-today/tin-tuc
python3 dang_tin.py <key>
```

- **Khoá API:** `X-PQ-Token` do proxy gắn. Không in khoá.
- **Kiểm tra:** mở link bản vi trả HTTP 200 và có ảnh bìa.
- **Lưu:** chạy bước "Lưu bộ công cụ" ở cuối file (cập nhật `da_dang.json` lên web). Thư mục `bai/` không cần lưu.

## Ưu đãi của khu du lịch và resort (thứ Hai và thứ Năm)

Hai buổi mỗi tuần, ngoài tin báo, tìm thêm **chính sách, ưu đãi đang chạy** của các khu du lịch, resort và khách sạn ở Phú Quốc. Ví dụ: combo phòng kèm vé, miễn phí trẻ em, giảm giá mùa thấp điểm, ưu đãi cho khách dự sự kiện, vé VinWonders/Safari/cáp treo Hòn Thơm giảm giá, đường bay mới có giá khuyến mãi.

**Nguồn hợp lệ:** chỉ trang chính thức của resort hoặc khu du lịch (mục Offers, Ưu đãi, Promotions), thông cáo trên báo lớn, trang hãng bay. Không lấy từ đại lý, hội nhóm hay trang rao vặt.

**Mỗi ưu đãi phải ghi rõ:**
- tên nơi áp dụng;
- nội dung ưu đãi;
- thời gian đặt và thời gian lưu trú hoặc sử dụng;
- điều kiện chính;
- link trang chính thức.

**Giá:** chỉ ghi giá khi trang chính thức công bố, kèm câu "giá tham khảo theo công bố ngày …".

**Hết hạn:** ưu đãi đã hết hạn hoặc không còn trên trang chính thức thì bỏ.

**Cách viết:**
- Gom 3–6 ưu đãi còn hiệu lực thành 1 bài dạng "Ưu đãi Phú Quốc tuần này: …" (`cat` = "deals" – chuyên mục "Ưu đãi & khuyến mại", hiện trên trang Sự kiện; key `deals-uu-dai-<yyyy-mm-dd>`). Hoặc 1 bài riêng nếu ưu đãi rất lớn.
- Viết khách quan, không khen quá lời, không so sánh chê nơi khác.
- Thêm 1 câu nhắc khách kiểm tra lại điều kiện trực tiếp với khách sạn trước khi đặt.
- Golden Mountain: chỉ đưa vào nếu có ưu đãi thật được công bố.

## Bài hằng ngày: kinh nghiệm và con người Phú Quốc

Ngoài tin tức, mỗi ngày đăng **1 bài** theo dòng `[ ]` đầu tiên trong `phuquoc-today/kinh-nghiem/chu_de.md`. Chủ đề xen kẽ CON NGƯỜI và KINH NGHIỆM.

**Bài CON NGƯỜI (`cat` = "culture"):**
- Giọng văn mộc, có hồn, như bài "Người Phú Quốc: hiền như nước vịnh mùa khô" (`/vi/nguoi-phu-quoc-hien-hoa/`), không quảng cáo.
- Mở bằng một cảnh cụ thể: âm thanh, mùi, ánh sáng, việc tay đang làm. Kể quy trình nghề và nhịp sống bằng dữ kiện thật, có nguồn (báo, trang chính quyền, trang di sản).
- Cuối bài viết vài câu cho cả hai người đọc: người địa phương thấy mình trong đó, người ngoài muốn đến xem.
- **Không bịa:**
  - không tên thật, không câu trích như phỏng vấn thật;
  - nhân vật là "một chú ghe", "bà cụ bán cá"… và ghi rõ đây là lời kể;
  - không số liệu không nguồn.
- **Không chê:** không viết điều có thể làm người địa phương phật lòng.

**Bài KINH NGHIỆM (`cat` = "plan", "places" hoặc "food"):**
- 1.000–1.500 chữ, thực tế: bảng, lịch trình, giá chỉ ghi "tham khảo" kèm nguồn và thời điểm.
- Phần "Câu hỏi thường gặp" đưa vào `faq` của meta.json.
- Kiểm tra site chưa có bài cùng chủ đề trước khi viết (tìm bằng `wp/v2/posts?search=`). Đã có thì đánh `[x] (đã có)` và lấy dòng kế.

**Dòng có [DS]:** thêm 1 đoạn tự nhiên và 1 link sang danangstay.com.vn. Bản vi dùng `/vi/` (ví dụ https://danangstay.com.vn/vi/flights/ hoặc một bài kinh nghiệm Đà Nẵng liên quan). Bản en và ko dùng trang tiếng Anh và `/ko/` tương ứng.
- Viết như gợi ý thêm điểm đến, không bán hàng.
- Bài không có [DS] thì không link DanangStay.

**Bài con người hoặc có cảm xúc:** dùng ảnh làng chài, ghe, chợ, nhà thùng, rẫy tiêu. Khoá ảnh: boats, fishsauce, pepper, seafood, dinhcau, nightmarket, hoặc ảnh Wikimedia đúng chủ đề.

**Key thư mục:** `bai/<culture|plan|places|food>-<ten-ngan>/`. Đăng bằng `python3 dang_tin.py <key>` (đủ 5 thứ tiếng như tin tức).

**Lưu:** đánh dấu dòng đã làm trong `kinh-nghiem/chu_de.md` rồi chạy bước "Lưu bộ công cụ".

## Trang Sự kiện (/vi/events/) và chuyên mục Ưu đãi

**Thêm sự kiện có ngày cụ thể:** khi tin báo hoặc trang chính thức nêu một sự kiện có ngày cụ thể ở Phú Quốc (lễ hội, countdown, show, giải chạy, hội chợ, tiệc mùa lễ của resort lớn…), thêm vào lịch bằng lệnh:

```
curl -s -H "X-PQ-Token: x" -H "Content-Type: application/json" -d '{"key":"<khoá-không-dấu-duy-nhất>","title_en":"...","title_vi":"...","start":"YYYY-MM-DD","end":"YYYY-MM-DD hoặc rỗng","city":"danang|hoian|hue","venue":"...","desc_en":"...","desc_vi":"...","source":"<link nguồn>","recurring":""}' https://phuquoc-today.com/wp-json/pqt/v1/event
```

- **Mã vùng (`city`):** danang = Bắc đảo (Gành Dầu, Grand World, Bãi Dài); hoian = Dương Đông, Bãi Trường, Ông Lang; hue = Nam đảo (An Thới, Bãi Kem, Bãi Sao, Hòn Thơm, Sunset Town).
- **Không trùng:** gửi lại cùng `key` thì cập nhật, không tạo trùng. Thêm `"delete":true` để xoá.
- **Chỉ ngày đã xác minh:** chưa có ngày chính thức thì không thêm.

**Khi lịch sự kiện ít:** nếu trang Sự kiện có dưới 3 sự kiện sắp diễn ra trong 30 ngày tới thì làm bài ưu đãi ngay hôm đó, kể cả không phải thứ Hai hay thứ Năm. Bài ưu đãi đăng vào chuyên mục `deals` và tự hiện trên trang Sự kiện.
- **Đếm sự kiện:** `curl -s https://phuquoc-today.com/vi/events/ | grep -c 'class="ev"'`. Kết quả gồm cả sự kiện đã qua; xem thêm phần "Sắp diễn ra".

## Lấy và lưu bộ công cụ (việc chạy tự động không có repo)

Bộ công cụ (thư mục `tin-tuc`, `kinh-nghiem`, `facebook/tao_anh_fb.py`, logo) được cất trên web, chỉ tải được khi có khóa API (proxy tự gắn khóa).

**Lấy về:**
```
mkdir -p ~/pqt && cd ~/pqt && curl -s https://phuquoc-today.com/wp-json/pqt/v1/toolkit | python3 -c "import json,sys,base64;open('t.zip','wb').write(base64.b64decode(json.load(sys.stdin)['zip_b64']))" && unzip -oq t.zip && rm t.zip
```

**Lưu bộ công cụ** (bắt buộc sau mỗi lượt có đăng bài, để lần sau không đăng trùng và không viết lại chủ đề cũ):
```
cd ~/pqt && rm -f t.zip && zip -qr t.zip tin-tuc kinh-nghiem facebook logo -x 'tin-tuc/bai/*' && curl -s -F "package=@t.zip" https://phuquoc-today.com/wp-json/pqt/v1/toolkit
```
Kết quả phải có `"ok":true`. Nếu sửa chính file HUONG_DAN.md thì cũng lưu như vậy.

## Bất động sản (cat "realestate") và bản đồ dự án

- **Lịch:** thứ Ba và thứ Sáu, hoặc khi có tin BĐS Phú Quốc quan trọng (dự án được duyệt, khởi công, bàn giao; quy hoạch; pháp lý; báo cáo thị trường). Key `realestate-<ten-ngan>-<yyyy-mm-dd>`.
- **Giọng văn:** trung lập như tin tức. Mỗi số liệu (giá, nguồn cung, tỷ lệ hấp thụ, giao dịch) ghi nguồn và thời điểm. Không quảng cáo, không khuyên mua, không số điện thoại môi giới, không bịa giá. Không nhắc Golden Mountain trong bài BĐS.
- **Ảnh:** không dùng ảnh phối cảnh của chủ đầu tư hay ảnh báo; dùng ảnh Wikimedia giấy phép tự do.
- **Bản đồ dự án** (trang /vi/category/realestate-vi/): mỗi dự án lớn có nguồn tin cậy được thêm/cập nhật bằng
```
curl -s -H "Content-Type: application/json" -d '{"key":"<slug>","lat":10.xx,"lon":103.xx,"developer":"...","source":"<link>","posts":[<ID bài tiếng Việt>],"name_vi":"...","name_en":"...","name_ko":"...","name_ru":"...","name_zh":"...","type_vi":"...","type_en":"...","status_vi":"...","status_en":"...","area_vi":"...","area_en":"..."}' https://phuquoc-today.com/wp-json/pqt/v1/project
```
  Gửi lại cùng key để cập nhật (ví dụ thêm ID bài mới vào `posts`, đổi `status`). `"delete":true` để xoá. Xem danh sách: `curl -s https://phuquoc-today.com/wp-json/pqt/v1/project`. Toạ độ phải đúng vị trí dự án (tra nominatim.openstreetmap.org, 1 lần/giây); không chắc trong khoảng 1 km thì không thêm.
