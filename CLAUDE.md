# Quy tắc bắt buộc khi tạo hoặc sửa nội dung trên hiephoangmt.com

(Do anh Hoàng Hiệp đặt ngày 15/12/2026. Áp dụng cho mọi phiên làm việc và mọi lịch tự chạy.)

1. **Tiêu đề SEO (Rank Math)**
   - 30–60 ký tự, tính cả đuôi "- Hoàng Hiệp". Dài quá thì bỏ đuôi.
   - Từ khóa chính nằm ở đầu. Không trùng tiêu đề trang khác.
   - Tên tin hiện trên web được dài hơn, nhưng phải điền tiêu đề SEO riêng.
2. **Mô tả SEO**
   - 120–155 ký tự, có từ khóa chính, khu vực và lý do để bấm vào.
   - Không để trống, không trùng trang khác.
3. **Đường dẫn**
   - Ngắn, không dấu, chốt trước khi đăng.
   - Không đổi sau khi đăng. Buộc phải đổi thì chuyển hướng 301 và sửa mọi link cũ trỏ tới nó.
4. **Link nội bộ**
   - Bài mới có ít nhất 3 link tới trang liên quan.
   - Sửa ít nhất 2 bài cũ cùng chủ đề để link về bài mới.
   - Chỉ dùng địa chỉ cuối cùng, mở ra trực tiếp. Không dùng /nha-dat/ hoặc /loai-nha-dat/..., thay bằng /mua-ban/...
5. **Ảnh**
   - Rộng tối đa 1920 px, dưới 300 KB, có mô tả ảnh (alt).
6. **Nội dung**
   - Mỗi trang có 1 thẻ H1. Không đăng trang trống.
   - Tìm trên web trước: đã có trang cùng chủ đề thì cập nhật trang đó.
   - Dùng lại thẻ (tag) có sẵn, không tạo thẻ chỉ cho 1 bài.
   - Không tự thêm giá, diện tích, pháp lý, tiến độ. Thiếu thì hỏi anh Hiệp.
7. **Trước khi đăng**
   - Lưu nháp và gửi bảng: tiêu đề (số ký tự), mô tả (số ký tự), đường dẫn, link đi, link về, dung lượng ảnh, mục ĐẠT/CHƯA ĐẠT.
   - Còn mục CHƯA ĐẠT thì sửa xong mới hỏi.
   - Chỉ đăng khi anh Hiệp trả lời "đăng".
8. **Sau khi đăng**
   - Mở lại trang thật, kiểm tra trang không lỗi, link chạy đúng và trang có trong sitemap.

## Cách giữ bài ở dạng nháp với hệ thống tự đăng

Bài tự đăng (data-bai-viet-*.php → tu-dong/) sẽ lên web theo `schedule`. Khi chưa có chữ "đăng",
đặt `schedule` xa trong tương lai (ví dụ `2099-01-01 00:00`) hoặc chưa xuất vào tu-dong/index.json,
rồi gửi bảng kiểm tra. Khi anh Hiệp trả lời "đăng" mới đặt giờ thật và xuất.
