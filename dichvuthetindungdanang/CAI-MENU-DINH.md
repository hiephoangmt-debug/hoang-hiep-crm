# Giữ thanh menu dính trên đầu khi cuộn (+ nút ☰ trên điện thoại)

LadiPage bỏ mất phần "cố định" của menu khi nhập trang, và trên điện thoại không có nút menu.
Dán **1 dòng** dưới đây vào mỗi trang:

LadiPage → mở trang → **Thiết lập trang → Mã JavaScript/CSS → ô "Trước thẻ </body>"** → dán → **Lưu → Xuất bản**.

```html
<script src="https://cdn.jsdelivr.net/gh/hiephoangmt-debug/hoang-hiep-crm@c2665e38e3db029eeb76089d03656d469e1cc63c/dichvuthetindungdanang/sticky-menu.js" defer></script>
```

Lưu ý: mỗi lần trang được cập nhật lại bằng file HTML mới, ô mã này có thể bị xoá → kiểm tra và dán lại nếu mất.
