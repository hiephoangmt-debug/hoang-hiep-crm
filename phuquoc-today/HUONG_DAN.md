# Cài Phú Quốc Today lên phuquoc-today.com (iNET)

Giao diện **Phú Quốc Today** sao chép bố cục DanangStay, đổi toàn bộ nội dung sang Phú Quốc. Hộp giới thiệu
**Golden Mountain Hotel Phú Quốc** (Zalo/WhatsApp Vân Trần, 0909 669 325) có ở cuối mỗi bài viết.

Hai file cần dùng (tải từ nhánh `claude/bold-fermat-n0y9y8`):

| File | Là gì |
|---|---|
| `phuquoc-today/wordpress/phuquoc-today.zip` | Giao diện (theme) |
| `phuquoc-today/wordpress/phuquoc-today-tuy-chinh.zip` | Plugin đi kèm: số liên hệ, nhận yêu cầu đặt phòng, khóa API |

Website có 3 ngôn ngữ: **English** (mặc định, ở địa chỉ gốc), **Tiếng Việt** (`/vi/`) và **한국어** (`/ko/`).

---

## Bước 1. Hosting và WordPress trên iNET

1. Đăng nhập **iNET** → *Dịch vụ của tôi* → gói hosting của bạn → mở **cPanel / DirectAdmin**.
2. Nếu tên miền và hosting cùng ở iNET, tên miền thường đã trỏ sẵn. Nếu hosting ở nơi khác:
   *Quản lý tên miền* → `phuquoc-today.com` → *Quản lý DNS* → tạo bản ghi **A** cho `@` và `www`
   trỏ về IP của hosting. Chờ 15 phút – vài giờ.
3. Trong cPanel: **Softaculous → WordPress → Install**, chọn `https://phuquoc-today.com`, để trống ô thư mục.
   Đặt tên đăng nhập quản trị **không phải** `admin` và mật khẩu mạnh.
4. Bật SSL: cPanel → **SSL/TLS Status** (hoặc *Let's Encrypt*) → chạy cho `phuquoc-today.com` và `www`.
5. Vào `https://phuquoc-today.com/wp-admin` → **Cài đặt → Tổng quan**: kiểm tra cả hai địa chỉ đều là `https://`.

## Bước 2. Cài Polylang

**Plugin → Cài mới** → tìm **Polylang** → Cài đặt → Kích hoạt. Nếu Polylang mở trình hướng dẫn, bấm bỏ qua —
bước 5 sẽ tự tạo ngôn ngữ.

## Bước 3. Cài giao diện

**Giao diện → Thêm mới → Tải giao diện lên** → chọn `phuquoc-today.zip` → *Cài đặt* → **Kích hoạt**.

## Bước 4. Cài plugin đi kèm

**Plugin → Cài mới → Tải plugin lên** → chọn `phuquoc-today-tuy-chinh.zip` → *Cài đặt* → **Kích hoạt**.
Nếu web đã có bản cũ (1.0.0), WordPress hỏi *Thay thế bản hiện tại bằng bản tải lên* → chọn **Thay thế**.

Bản 1.1.0 đã bỏ nút nổi và CSS riêng của bản cũ (giao diện mới đã có sẵn), và thêm phần nhận yêu cầu đặt phòng.

## Bước 5. Chạy cài đặt tự động

**Công cụ → Phú Quốc Today setup** → bấm **Run setup & import content**. Bước này:

- tạo 3 ngôn ngữ EN / VI / KO trong Polylang (English là mặc định);
- tạo 4 chuyên mục: Văn hóa, Ẩm thực, Điểm đến, Lên kế hoạch;
- nhập 11 bài hướng dẫn × 3 ngôn ngữ (Dương Đông, Hàm Ninh, ăn gì, mua gì, Bắc đảo, Nam đảo, bãi biển,
  nên ở đâu, cần biết trước khi đi, lịch trình 4 ngày, thời tiết theo tháng);
- đặt tên web là **Phú Quốc Today**, đường dẫn dạng `/ten-bai/`.

Bài đã đăng trước đó (chưa gắn ngôn ngữ) sẽ được gán **Tiếng Việt**. Chạy lại lần nữa thì chỉ cập nhật,
không tạo trùng bài.

## Bước 6. Kiểm tra thông tin liên hệ

**Cài đặt → Phú Quốc Today**: kiểm tra *Số Zalo* `0909669325`, *WhatsApp* `84909669325`, và điền
**Email nhận yêu cầu đặt phòng**. Để trống thì email quản trị sẽ nhận.

Khách gửi form "Đặt phòng" trên web → yêu cầu được lưu ở mục **Yêu cầu đặt phòng** (menu trái trong
wp-admin) và gửi email. Form có chống spam (ô ẩn) và giới hạn 5 lần / 10 phút cho mỗi máy.

> Email từ hosting dùng chung hay rơi vào thư rác. Nên cài plugin **WP Mail SMTP** và nhập hộp thư tên miền
> của iNET (vd. `lienhe@phuquoc-today.com`). Mật khẩu email chỉ nhập trong wp-admin, đừng gửi qua chat.

## Bước 7. Việc nên làm sau khi cài

1. **Cài đặt → Đường dẫn tĩnh** → bấm *Lưu thay đổi* một lần (làm mới đường dẫn `/stays/`, `/flights/`,
   `/events/`, `/discover/`, `/llms.txt`).
2. **Chỗ ở → Thêm mới**: thêm Golden Mountain Hotel (ảnh, giá, khu vực *Bắc đảo*, tọa độ trên Google Maps).
   Chỉ nhập giá thật do khách sạn báo.
3. **Chỗ ở → Bảng giá tham khảo**: mặc định để trống (không bịa giá). Điền khi có giá thật thì mục này mới hiện.
4. **Sự kiện**: mặc định trống. Thêm sự kiện thật ở Phú Quốc (tên, ngày, khu vực) khi có.
5. **Google Search Console**: thêm `https://phuquoc-today.com`, gửi sitemap `https://phuquoc-today.com/wp-sitemap.xml`.
6. Google Analytics chưa gắn mã (để trống). Khi có mã `G-…`, nhờ trợ lý gắn vào tùy chọn `ds_ga_id`.

## Ảnh

Toàn bộ ảnh lấy từ **Wikimedia Commons** với giấy phép tự do (CC0, CC BY, CC BY-SA), tải thẳng từ
`upload.wikimedia.org`. Danh sách tác giả và giấy phép hiện ở chân trang (mục *Ảnh*). Không dùng ảnh báo chí.
Muốn đổi ảnh: sửa hàm `ds_images()` trong `inc/helpers.php` (tên file trên Commons, chiều rộng gốc, tác giả, giấy phép).

## Sửa nội dung bài viết mẫu

Nguồn bài nằm ở `phuquoc-today/wordpress/theme/content_src/{vi,en,ko}.py`. Sửa xong chạy
`python3 build.py` trong thư mục đó để tạo lại `content/*.json`, rồi tải lại theme và chạy lại Bước 5.
Hoặc sửa trực tiếp bài trong wp-admin (lưu ý: chạy lại Bước 5 sẽ ghi đè bài mẫu bằng nội dung trong theme).
