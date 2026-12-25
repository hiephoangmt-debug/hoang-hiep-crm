# Web tati-collection.com

Nhánh này chỉ chứa web TATI Collection, tách khỏi `main`.

- `site/`: toàn bộ web. Sửa ở đây rồi push lên nhánh `claude/tati-collection-web`, khoảng 5 phút sau web tự cập nhật.
- `may-chu/cap-nhat.sh`: bản sao của script chạy trên hosting (`/home/smarzpnn/tati-cap-nhat/`), do cron gọi 5 phút một lần. Script chép đè file mới, không xóa file cũ trên hosting. Bản `index.html` trước đó nằm ở `index-truoc.html`.
- Sửa nội dung trong `nguon/` (du-an.json, trang.css, trang.js, tao.py) rồi chạy `python3 nguon/tao.py` để tạo lại `site/index.html`. Tuyển dụng theo tháng ở đầu `trang.js`.
- Các ảnh có tên trong `.gitignore` là ảnh nét chỉ có trên hosting, đừng đưa bản khác cùng tên vào `site/img/`.
- `site/thu-vien/`: MapLibre GL 4.7.1 (BSD-3), dùng cho bản đồ.
- Hotline 0901 654 999, Zalo 0904 567 009.
- Không đưa mật khẩu, API key vào kho này: kho đang công khai.

- Tin tức: sửa `nguon/tin.py` (mỗi bài một trang `/tin-tuc/<slug>/`), chạy `tao.py` sẽ tự tạo trang, sitemap, robots, llms.txt.

- Chat: `site/tro-ly/index.php` là cầu nối tới chat AI của hiephoangmt.com, không chứa khóa API.
