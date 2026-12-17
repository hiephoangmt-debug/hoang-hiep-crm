<?php
/** Đẩy SEO dự án đang bán – nhóm legend-capital-poet (22/11/2026). Không nạp trong plugin – xuất bằng scripts/xuat-bai-tu-dong.php. */
defined( 'ABSPATH' ) || exit;
add_filter( 'hh_news_posts', 'hh_posts_day_seo_legend_capital_poet' );
function hh_posts_day_seo_legend_capital_poet( $posts ) {

	/* ================= 1. The Legend – Tiến độ (22/11) ================= */
	$posts[] = array(
		'slug'     => 'tien-do-the-legend-da-nang-cat-noc-ban-giao',
		'title'    => 'Tiến độ The Legend Đà Nẵng 12/2026: thân tháp vượt tầng 11, cất nóc và bàn giao 2028',
		'excerpt'  => 'Tiến độ The Legend Đà Nẵng mới nhất 1/12/2026: kết cấu thân đã lên trên tầng 11 (ảnh flycam thực tế). Các mốc: khởi công 28/2/2025, xong 3 tầng hầm, cất nóc dự kiến 31/12/2026, bàn giao dự kiến 31/3/2028 – và mỗi mốc gắn với đợt thanh toán nào.',
		'keyword'  => 'tiến độ The Legend Đà Nẵng',
		'keywords_extra' => array( 'tiến độ The Legend City', 'The Legend bao giờ bàn giao', 'The Legend cất nóc' ),
		'project'  => 'the-legend-da-nang',
		'schedule' => '2026-11-22 15:30',
		'rev'      => 3, // 1/12/2026: ảnh flycam mới, kết cấu thân trên tầng 11.
		'category' => 'Tin dự án',
		'tags'     => array( 'The Legend Đà Nẵng', 'Tiến độ', 'Sơn Trà' ),
		'image'    => 'plugin:img/the-legend/the-legend-da-nang-tien-do-12-2026-flycam-cau-rong-song-han.jpg',
		'image_alt' => 'Tiến độ The Legend Đà Nẵng 12/2026 – kết cấu thân đã lên trên tầng 11, bên cầu Rồng và sông Hàn (ảnh flycam thực tế)',
		'content'  => <<<'HTML'
<p><strong>Tiến độ The Legend Đà Nẵng</strong> là câu hỏi đầu tiên của nhiều người mua căn hộ ngay chân cầu Rồng: dự án khởi công ngày 28/2/2025, đến ngày 1/12/2026 kết cấu thân đã lên trên tầng 11 (ảnh flycam thực tế), chính sách bán hàng ghi mốc cất nóc dự kiến 31/12/2026 và bàn giao căn hộ dự kiến 31/3/2028. Bài viết tổng hợp các mốc đã đi qua, các mốc sắp tới và cách mỗi mốc tiến độ gắn với dòng tiền thanh toán.</p>
<!--hh-featured-->
<h2>Các mốc tiến độ The Legend Đà Nẵng</h2>
<p>Bảng dưới tổng hợp theo hồ sơ pháp lý, chính sách bán hàng của chủ đầu tư (ban hành 17/7/2025) và các bài báo cập nhật công trường. Mốc tương lai là <em>dự kiến</em>, mốc chính thức theo hợp đồng mua bán từng căn.</p>
<table>
<thead><tr><th>Thời điểm</th><th>Mốc tiến độ</th><th>Ghi chú</th></tr></thead>
<tbody>
<tr><td>14/02/2025</td><td>Giấy phép xây dựng phần ngầm số 07/GPXD</td><td>3 tầng hầm chung cho hai tòa tháp</td></tr>
<tr><td>28/02/2025</td><td>Khởi công dự án</td><td>Lô A20 Võ Văn Kiệt</td></tr>
<tr><td>19/3/2025</td><td>Sở Xây dựng xác nhận đủ điều kiện huy động vốn</td><td>Công văn 674/SXD-QLN</td></tr>
<tr><td>Tháng 6/2025</td><td>Thi công tầng hầm</td><td>Có ảnh thực tế công trường</td></tr>
<tr><td>Tháng 10/2025</td><td>Hoàn thành khoảng 70% dầm, sàn, cột, vách hầm B2; đào hầm B3</td><td>Theo cập nhật công trường</td></tr>
<tr><td>Khoảng 1/2026</td><td>800 căn hộ đủ điều kiện bán</td><td>Thông báo của Sở Xây dựng</td></tr>
<tr><td>1/12/2026</td><td>Kết cấu thân đã lên trên tầng 11</td><td>Ảnh flycam thực tế</td></tr>
<tr><td>31/12/2026</td><td>Cất nóc</td><td>Dự kiến theo chính sách bán hàng</td></tr>
<tr><td>Quý IV/2027</td><td>Hoàn thành công trình</td><td>Dự kiến</td></tr>
<tr><td>31/3/2028</td><td>Bàn giao căn hộ</td><td>Dự kiến</td></tr>
</tbody>
</table>
<!--hh-img:img/the-legend/the-legend-da-nang-tien-do-6-2025-flycam-cong-truong.jpg|Tiến độ The Legend Đà Nẵng tháng 6/2025: xe bê tông, cẩu trên công trường, phía xa là cầu Rồng (ảnh thực tế)-->
<h2>Tiến độ The Legend Đà Nẵng năm 2025: làm phần ngầm</h2>
<p>Khu đất 11.487 m² có 4 mặt tiền Võ Văn Kiệt – Ngô Quyền – Mai Hắc Đế – Lý Nam Đế, nên phần ngầm 3 tầng hầm là hạng mục tốn thời gian nhất. Ảnh tháng 6/2025 cho thấy công trường đã đổ bê tông, dựng cẩu, tường vây chạy dọc mặt đường. Đến tháng 10/2025, phần dầm, sàn, cột, vách hầm B2 đạt khoảng 70% và bắt đầu đào hầm B3.</p>
<p>Báo <a href="https://dantri.com.vn/bat-dong-san/tien-do-du-an-the-legend-danang-20251114105051807.htm">Dân trí</a> (11/2025) và <a href="https://baodautu.vn/batdongsan/chu-dau-tu-the-legend-danang-day-nhanh-tien-do-thi-cong-du-an-d433621.html">Báo Đầu tư</a> cũng có bài cập nhật việc chủ đầu tư đẩy nhanh tiến độ thi công. Với một dự án ven sông, xong phần ngầm là đã qua giai đoạn rủi ro kỹ thuật lớn nhất.</p>
<!--hh-img:img/the-legend/the-legend-da-nang-tien-do-6-2025-thi-cong-tang-ham.jpg|Thi công tầng hầm – tiến độ The Legend Đà Nẵng tháng 6/2025, mặt tiền Võ Văn Kiệt (ảnh thực tế)-->
<h2>Tiến độ The Legend Đà Nẵng tháng 12/2026: thân tháp vượt tầng 11</h2>
<p>Bộ ảnh flycam chụp công trường ngày 1/12/2026 cho thấy phần thân đã lên cao: lưới che xanh bọc kín thân công trình, các mốc số tầng 6, 8, 11 sơn trên lưới, phía trên là sàn đang thi công và các cẩu tháp vẫn hoạt động. Tính theo số tầng đánh dấu trên lưới che, kết cấu thân đã lên trên tầng 11.</p>
<!--hh-img:img/the-legend/the-legend-da-nang-tien-do-12-2026-flycam-cau-rong-song-han.jpg|Tiến độ The Legend Đà Nẵng 12/2026: kết cấu thân đã lên trên tầng 11, ngay chân cầu Rồng và sông Hàn (ảnh flycam thực tế)-->
<p>Góc nhìn từ phía Võ Văn Kiệt cho thấy rõ vị trí 4 mặt tiền: một bên là trục đường lên cầu Rồng, bên kia là khu dân cư An Hải. Khối công trình mặt tiền đã định hình chiều cao khối đế, phần tháp đang tiếp tục lên tầng.</p>
<!--hh-img:img/the-legend/the-legend-da-nang-tien-do-12-2026-flycam-mat-tien-vo-van-kiet.jpg|Tiến độ The Legend 12/2026 – khối công trình mặt tiền Võ Văn Kiệt, hướng cầu Rồng (ảnh flycam thực tế)-->
<p>Ảnh thứ ba nhìn qua sông Hàn về trung tâm Hải Châu, đúng hướng view mà các căn phía sông của tháp căn hộ sẽ có sau khi hoàn thiện. So với ảnh tầng hầm tháng 6/2025 ở trên, tiến độ The Legend Đà Nẵng đã chuyển hẳn sang giai đoạn thi công phần thân.</p>
<!--hh-img:img/the-legend/the-legend-da-nang-tien-do-12-2026-flycam-nhin-ve-hai-chau.jpg|Công trường The Legend bên cầu Rồng, nhìn qua sông Hàn về trung tâm Hải Châu – ảnh tháng 12/2026-->
<h2>Tiến độ The Legend Đà Nẵng sắp tới: cất nóc dự kiến cuối 2026</h2>
<p>Tháp căn hộ cao 29 tầng, tháp khách sạn 25 tầng. Chính sách bán hàng đặt mốc cất nóc dự kiến ngày 31/12/2026. Với thân tháp mới ở khoảng trên tầng 11 vào đầu tháng 12/2026, người mua nên hỏi chủ đầu tư lịch cất nóc cập nhật, vì đây là mốc kích hoạt một đợt thanh toán; mốc chính thức luôn theo thông báo của chủ đầu tư và hợp đồng. Hoàng Hiệp sẽ cập nhật ảnh công trường khi có; anh/chị cần ảnh tiến độ The Legend Đà Nẵng mới nhất có thể nhắn trực tiếp.</p>
<h2>Tiến độ The Legend Đà Nẵng gắn với lịch thanh toán</h2>
<p>Lịch thanh toán theo tiến độ của chủ đầu tư được chia thành các đợt rõ ràng. Phần lớn tiền đóng trước khi cất nóc, phần còn lại dồn vào lúc nhận nhà và nhận sổ:</p>
<table>
<thead><tr><th>Đợt</th><th>Tỷ lệ</th><th>Thời điểm</th></tr></thead>
<tbody>
<tr><td>Giữ chỗ</td><td>200 triệu/căn</td><td>Ký thỏa thuận giữ chỗ</td></tr>
<tr><td>Ký HĐ nguyên tắc</td><td>10% (gồm tiền giữ chỗ)</td><td>Trong 15 ngày từ ngày giữ chỗ</td></tr>
<tr><td>Đợt 2</td><td>15%</td><td>Trong 90 ngày từ ngày ký HĐ nguyên tắc</td></tr>
<tr><td>Ký HĐ mua bán</td><td>Bổ sung đủ 30%</td><td>Theo thông báo của chủ đầu tư</td></tr>
<tr><td>7 đợt tiếp theo</td><td>5%/đợt, mỗi 30 ngày</td><td>Từ ngày ký HĐ mua bán</td></tr>
<tr><td>Cất nóc</td><td>5%</td><td>Dự kiến 31/12/2026</td></tr>
<tr><td>Nhận nhà</td><td>25% + kinh phí bảo trì</td><td>Dự kiến 31/3/2028</td></tr>
<tr><td>Nhận sổ</td><td>5%</td><td>Khi bàn giao giấy chứng nhận</td></tr>
</tbody>
</table>
<p>Vì 25% được đóng khi nhận nhà, người mua theo tiến độ có thời gian chuẩn bị dòng tiền đến năm 2028. Nếu vay, ngân hàng (MSB, Vietcombank, MB) cho vay đến 70% giá trị căn, chủ đầu tư hỗ trợ lãi suất 0% trong 24 tháng – nên tính trước tháng hết hỗ trợ so với mốc bàn giao.</p>
<h2>Cuối tiến độ The Legend Đà Nẵng: nhận gì khi nhận nhà</h2>
<p>Căn hộ bàn giao hoàn thiện cao cấp, tích hợp smarthome: sàn gỗ kỹ thuật sồi châu Âu, gạch nhập khẩu Florim / Porcelanosa, điều hòa Multi Daikin hoặc Mitsubishi, bếp từ và máy rửa bát Teka/Smeg, thiết bị vệ sinh Bagnodesign/Axent, khóa thông minh. Chủ đầu tư miễn phí quản lý vận hành 24 tháng từ khi nhận nhà. Chi tiết loại căn xem bài <a href="/mat-bang-can-ho-the-legend-da-nang/">mặt bằng The Legend Đà Nẵng</a>.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Theo dõi tiến độ The Legend Đà Nẵng, Hiệp thấy dự án đã qua phần khó nhất là 3 tầng hầm sát sông Hàn, hồ sơ pháp lý đủ (đủ điều kiện huy động vốn 3/2025, 800 căn đủ điều kiện bán đầu 2026 – xem bài <a href="/phap-ly-the-legend-da-nang-so-huu-lau-dai/">pháp lý The Legend</a>). Nhìn ảnh 1/12/2026, Hiệp thấy công trường vẫn chạy đều với nhiều cẩu tháp; mốc cần theo dõi tiếp là lịch cất nóc chính thức của chủ đầu tư so với mốc 31/12/2026 trong chính sách.</p>
<p>Với người mua để ở, chọn thanh toán bám theo tiến độ The Legend Đà Nẵng giúp "trả theo công trình", không ôm vốn quá sớm. Với người muốn tối ưu giá, phương án thanh toán sớm 95% có chiết khấu đến 12% (chính sách 17/7/2025, áp dụng đến khi có chính sách thay thế) – xem bài <a href="/gia-the-legend-da-nang-bao-nhieu/">giá The Legend bao nhiêu</a>.</p>
<p>Cần ảnh công trường mới, lịch thanh toán và phiếu tính giá từng căn <a href="/du-an/the-legend-da-nang/">The Legend Đà Nẵng</a>, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: chính sách bán hàng chủ đầu tư ban hành 17/7/2025; Công văn 674/SXD-QLN của Sở Xây dựng Đà Nẵng; <a href="https://dantri.com.vn/bat-dong-san/tien-do-du-an-the-legend-danang-20251114105051807.htm">Dân trí</a>; <a href="https://baodautu.vn/batdongsan/chu-dau-tu-the-legend-danang-day-nhanh-tien-do-thi-cong-du-an-d433621.html">Báo Đầu tư</a>. Ảnh công trường thực tế 6/2025 và flycam 1/12/2026; mốc tương lai là dự kiến, cập nhật 12/2026.</p>
<p>Tiến độ dự án khác ở trung tâm: xem <a href="/cat-noc-sun-solar-residence/">cất nóc Sun Solar Residence</a> 9 Lê Duẩn ngày 17/12/2026.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Tiến độ The Legend Đà Nẵng 12/2026: thân tháp vượt tầng 11',
			'desc'      => 'Tiến độ The Legend Đà Nẵng 1/12/2026: thân tháp đã lên trên tầng 11 (ảnh flycam). Cất nóc dự kiến 31/12/2026, bàn giao dự kiến 31/3/2028.',
			'points'    => array(
				'Tiến độ The Legend Đà Nẵng 1/12/2026: kết cấu thân đã lên trên tầng 11 (ảnh flycam thực tế)',
				'Khởi công 28/2/2025; tháng 10/2025 xong khoảng 70% kết cấu hầm B2, đào hầm B3',
				'Cất nóc dự kiến 31/12/2026, hoàn thành quý IV/2027, bàn giao dự kiến 31/3/2028',
				'Thanh toán theo tiến độ: 5% khi cất nóc, 25% khi nhận nhà, 5% khi nhận sổ',
			),
			'faq'       => array(
				array( 'Tiến độ The Legend Đà Nẵng hiện đến đâu?', 'Theo ảnh flycam ngày 1/12/2026, kết cấu thân đã lên trên tầng 11. Dự án khởi công 28/2/2025, đã xong phần 3 tầng hầm; cất nóc dự kiến 31/12/2026 theo chính sách bán hàng.' ),
				array( 'The Legend bao giờ bàn giao?', 'Theo tiến độ The Legend Đà Nẵng trong chính sách bán hàng, bàn giao căn hộ dự kiến ngày 31/3/2028; công trình dự kiến hoàn thành quý IV/2027. Mốc chính thức ghi trong hợp đồng mua bán.' ),
				array( 'Tiến độ The Legend Đà Nẵng ảnh hưởng thế nào tới thanh toán?', 'Khi cất nóc khách đóng 5%, khi nhận nhà đóng 25% cộng kinh phí bảo trì, khi nhận sổ đóng 5% cuối.' ),
				array( 'Xem ảnh tiến độ The Legend mới nhất ở đâu?', 'Nhắn Hoàng Hiệp – 0904 567 009 (gọi/Zalo) để nhận ảnh công trường mới nhất và lịch thanh toán từng căn.' ),
			),
		),
		'sources'  => array( 'https://dantri.com.vn/bat-dong-san/tien-do-du-an-the-legend-danang-20251114105051807.htm', 'https://baodautu.vn/batdongsan/chu-dau-tu-the-legend-danang-day-nhanh-tien-do-thi-cong-du-an-d433621.html' ),
	);

	/* ================= 2. Capital Square – Pháp lý (23/11) ================= */
	$posts[] = array(
		'slug'     => 'phap-ly-capital-square-da-nang-so-hong',
		'title'    => 'Pháp lý Capital Square Đà Nẵng: tòa nào đủ điều kiện bán, sổ hồng và lưu ý khi mua',
		'excerpt'  => 'Pháp lý Capital Square Đà Nẵng theo từng tòa: các văn bản đủ điều kiện bán của Sở Xây dựng cho Capital Square 2 và Capital Square 3, sổ hồng lâu dài, hạn mức người nước ngoài và lưu ý khi mua chuyển nhượng hợp đồng.',
		'keyword'  => 'pháp lý Capital Square',
		'keywords_extra' => array( 'Capital Square đủ điều kiện bán', 'sổ hồng Capital Square', 'Capital Square người nước ngoài mua' ),
		'project'  => 'capital-square-da-nang',
		'schedule' => '2026-11-23 15:30',
		'category' => 'Tin dự án',
		'tags'     => array( 'Capital Square Đà Nẵng', 'Pháp lý', 'Sơn Trà' ),
		'image'    => 'plugin:img/capital-square/capital-square-tien-do-5-2026-flycam-01.jpg',
		'image_alt' => 'Pháp lý Capital Square – công trường tổ hợp bên sông Hàn tháng 5/2026 (ảnh flycam)',
		'content'  => <<<'HTML'
<p><strong>Pháp lý Capital Square</strong> là phần người mua căn hộ ven sông Hàn nên đọc kỹ nhất, vì tổ hợp 14 tòa, 3.391 căn này có hai phân khu, hai chủ đầu tư và mỗi tòa được Sở Xây dựng Đà Nẵng xác nhận đủ điều kiện bán vào một thời điểm khác nhau. Bài viết tổng hợp pháp lý Capital Square theo từng tòa, loại sổ, hạn mức người nước ngoài và các giấy tờ nên kiểm tra trước khi ký.</p>
<!--hh-featured-->
<h2>Hai phân khu, hai chủ đầu tư</h2>
<p>Tổ hợp Capital Square Đà Nẵng rộng 61.368 m² giữa Trần Hưng Đạo – Ngô Quyền – Nguyễn Công Trứ (phường An Hải), thuộc hệ sinh thái BRG. <strong>Capital Square 2</strong> do Công ty TNHH Mega Assets làm chủ đầu tư: 7 tòa 2.1 – 2.7, 1.681 căn. <strong>Capital Square 3</strong> do Công ty CP Bất động sản SIH làm chủ đầu tư: các khối LAT 4-5, MAT 5-6, MAT 7-8-9, 1.710 căn. Vì vậy khi xem pháp lý Capital Square, việc đầu tiên là xác định căn mình mua thuộc phân khu nào, pháp nhân nào ký hợp đồng.</p>
<h2>Pháp lý Capital Square theo từng tòa</h2>
<p>Theo các văn bản của Sở Xây dựng Đà Nẵng (Điều 24 Luật Kinh doanh bất động sản 2023) được báo chí đăng tải:</p>
<table>
<thead><tr><th>Tòa / khối</th><th>Phân khu</th><th>Số căn đủ điều kiện bán</th><th>Văn bản / thời điểm</th></tr></thead>
<tbody>
<tr><td>Tòa 2.4 (The King), 2.6 (The Queen)</td><td>Capital Square 2</td><td>530</td><td>Văn bản 4906/SXD-QLN (6/2025)</td></tr>
<tr><td>Khối MAT 5-6</td><td>Capital Square 3</td><td>586</td><td>6/8/2025</td></tr>
<tr><td>Tòa 2.1, 2.5, 2.7</td><td>Capital Square 2</td><td>737</td><td>Văn bản 2501/SXD-QLN (2/2026)</td></tr>
<tr><td>Tòa MAT 8-9</td><td>Capital Square 3</td><td>500</td><td>2/2026</td></tr>
<tr><td>Tòa MAT 7</td><td>Capital Square 3</td><td>250</td><td>5/2026</td></tr>
<tr><td>Tòa 2.2, 2.3</td><td>Capital Square 2</td><td>414</td><td>Văn bản 7779/SXD-QLN</td></tr>
<tr><td>Khối LAT 4-5</td><td>Capital Square 3</td><td>374 căn (quy mô)</td><td>Chưa thấy thông báo riêng (10/2026)</td></tr>
</tbody>
</table>
<p>Riêng đợt tháng 2/2026, <a href="https://tuoitre.vn/1-237-can-ho-tai-14-toa-nha-cao-tang-ben-song-han-du-dieu-kien-duoc-ban-20260214144050977.htm">Tuổi Trẻ</a> đưa tin 1.237 căn hộ bên sông Hàn đủ điều kiện được bán (737 căn tòa 2.1, 2.5, 2.7 và 500 căn MAT 8-9). Các đợt Capital Square 3 có trên <a href="https://baodautu.vn/batdongsan/da-nang-khu-do-thi-capital-square-3-duoc-phep-mo-ban-hon-580-can-ho-d362936.html">Báo Đầu tư</a>.</p>
<!--hh-img:img/capital-square/capital-square-tien-do-5-2026-flycam-01.jpg|Pháp lý Capital Square đi cùng tiến độ: công trường tổ hợp bên sông Hàn tháng 5/2026 (ảnh flycam thực tế)-->
<h2>Pháp lý Capital Square về sổ hồng và hạn mức người nước ngoài</h2>
<p>Căn hộ thuộc đất ở đô thị, khách hàng Việt Nam được cấp sổ hồng sở hữu lâu dài cho từng căn. Khách hàng nước ngoài được sở hữu 50 năm trong hạn mức cho phép: tối đa 502 căn tại Capital Square 2 và 512 căn tại Capital Square 3. Khi một tòa đã bán hết suất cho người nước ngoài, khách nước ngoài chỉ mua được ở tòa còn suất.</p>
<h2>Tòa S3, S4, C3: đối chiếu mã bán hàng với mã của Sở Xây dựng</h2>
<p>Trên thị trường, các tòa còn được gọi theo mã bán hàng như S3 Broadway Place, S4 <a href="/du-an/capital-square-hudson-place-s4/">Hudson Place</a> hay C3. Văn bản của Sở Xây dựng lại dùng mã 2.1 – 2.7, LAT, MAT. Hoàng Hiệp chưa đối chiếu được chính xác mã bán hàng sang mã khối, nên khi đặt cọc anh/chị cần yêu cầu ghi rõ căn thuộc văn bản đủ điều kiện bán số nào. Đây là bước quan trọng nhất trong kiểm tra pháp lý Capital Square.</p>
<h2>Pháp lý Capital Square khi mua chuyển nhượng hợp đồng</h2>
<p>Với Hudson Place (Capital Square 3), căn hộ được bán theo hình thức chuyển nhượng hợp đồng mua bán (HĐMB): bên đang giữ HĐMB là một đơn vị thành viên hệ sinh thái BRG, khách ký hợp đồng chuyển nhượng tại văn phòng chủ đầu tư SIH. Quy trình theo tài liệu bán hàng 28/9/2026:</p>
<ol>
<li>Ký thỏa thuận đặt cọc chuyển nhượng, đặt cọc 100 triệu/căn.</li>
<li>Ký hợp đồng chuyển nhượng HĐMB, thanh toán theo phương án đã chọn.</li>
<li>Thanh toán các đợt còn lại với chủ đầu tư; 5% cuối khi căn hộ được cấp giấy chứng nhận.</li>
</ol>
<p>Trước khi ký nên xem bản gốc HĐMB, xác nhận của chủ đầu tư về tình trạng hợp đồng và số tiền đã thanh toán. Theo tài liệu, bên bán chịu trách nhiệm nộp thuế theo quy định.</p>
<h2>Thế chấp, bảo lãnh trong pháp lý Capital Square</h2>
<p>Theo thông báo của Sở Xây dựng, chủ đầu tư Capital Square 3 không thế chấp quyền sử dụng đất của dự án. Với Capital Square 2, báo chí năm 2026 có đặt vấn đề về quyền sử dụng đất đang thế chấp; người mua nên yêu cầu thư bảo lãnh ngân hàng và phương án giải chấp cho căn hộ. Khung thanh toán theo luật: đợt đầu không quá 30% giá trị hợp đồng, trước bàn giao không quá 70%, chưa có sổ không quá 95%.</p>
<h2>Nhận định của Hoàng Hiệp về pháp lý Capital Square</h2>
<p>Hiệp đánh giá điểm mạnh của pháp lý Capital Square là phần lớn rổ hàng (2.1 – 2.7, MAT 5-6, MAT 7, MAT 8-9) đã có văn bản đủ điều kiện bán, sổ hồng lâu dài, có suất cho người nước ngoài. Điểm cần cẩn thận là tổ hợp lớn, nhiều mã tòa, nhiều hình thức mua (HĐMB trực tiếp hoặc chuyển nhượng HĐMB). Tôi luôn gửi khách bản đối chiếu pháp lý Capital Square theo căn – tòa – văn bản trước khi đặt cọc.</p>
<p>Tham khảo thêm <a href="/capital-square-da-nang-cac-toa-loai-can-gia/">các tòa Capital Square</a>, <a href="/bang-gia-capital-square-da-nang-theo-toa/">giá Capital Square theo tòa</a> và trang <a href="/du-an/capital-square-da-nang/">Capital Square Đà Nẵng</a>. Cần bản đối chiếu pháp lý từng căn, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: <a href="https://tuoitre.vn/1-237-can-ho-tai-14-toa-nha-cao-tang-ben-song-han-du-dieu-kien-duoc-ban-20260214144050977.htm">Tuổi Trẻ</a>; <a href="https://baodautu.vn/batdongsan/da-nang-khu-do-thi-capital-square-2-du-dieu-kien-mo-ban-530-can-ho-d314431.html">Báo Đầu tư – Capital Square 2</a>; <a href="https://baodautu.vn/batdongsan/da-nang-khu-do-thi-capital-square-3-duoc-phep-mo-ban-hon-580-can-ho-d362936.html">Báo Đầu tư – Capital Square 3</a>; <a href="https://baodautu.vn/da-nang-khu-do-thi-capital-square-3-tiep-tuc-duoc-phep-mo-ban-250-can-ho-d605920.html">Báo Đầu tư – MAT 7</a>; tài liệu bán hàng chủ đầu tư 28/9/2026. Cập nhật 11/2026.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Pháp lý Capital Square 2026: 6 đợt căn hộ đủ điều kiện bán',
			'desc'      => 'Pháp lý Capital Square Đà Nẵng theo từng tòa: văn bản đủ điều kiện bán, sổ hồng lâu dài, hạn mức người nước ngoài, lưu ý mua chuyển nhượng HĐMB.',
			'points'    => array(
				'Tòa 2.1 – 2.7, khối MAT 5-6, MAT 7, MAT 8-9 đã có văn bản đủ điều kiện bán của Sở Xây dựng',
				'Pháp lý Capital Square: sổ hồng lâu dài cho khách Việt Nam; người nước ngoài 50 năm, tối đa 502 căn (CS2) và 512 căn (CS3)',
				'Mua chuyển nhượng HĐMB: kiểm tra bản gốc hợp đồng và xác nhận của chủ đầu tư trước khi ký',
			),
			'faq'       => array(
				array( 'Pháp lý Capital Square đã đủ điều kiện bán chưa?', 'Phần lớn đã đủ: tòa 2.1 – 2.7 (Capital Square 2) và khối MAT 5-6, MAT 7, MAT 8-9 (Capital Square 3) đã có văn bản của Sở Xây dựng Đà Nẵng. Khối LAT 4-5 chưa thấy thông báo riêng đến 10/2026.' ),
				array( 'Capital Square có sổ hồng lâu dài không?', 'Có. Khách hàng Việt Nam được sở hữu lâu dài; khách nước ngoài sở hữu 50 năm trong hạn mức được phép.' ),
				array( 'Người nước ngoài mua Capital Square được bao nhiêu căn?', 'Tối đa 502 căn tại Capital Square 2 và 512 căn tại Capital Square 3.' ),
				array( 'Kiểm tra pháp lý Capital Square khi mua chuyển nhượng thế nào?', 'Xem bản gốc hợp đồng mua bán, xác nhận của chủ đầu tư về tình trạng hợp đồng, số tiền đã đóng và văn bản đủ điều kiện bán của tòa chứa căn đó.' ),
			),
		),
		'sources'  => array( 'https://tuoitre.vn/1-237-can-ho-tai-14-toa-nha-cao-tang-ben-song-han-du-dieu-kien-duoc-ban-20260214144050977.htm', 'https://baodautu.vn/batdongsan/da-nang-khu-do-thi-capital-square-2-du-dieu-kien-mo-ban-530-can-ho-d314431.html', 'https://baodautu.vn/batdongsan/da-nang-khu-do-thi-capital-square-3-duoc-phep-mo-ban-hon-580-can-ho-d362936.html', 'https://baodautu.vn/da-nang-khu-do-thi-capital-square-3-tiep-tuc-duoc-phep-mo-ban-250-can-ho-d605920.html' ),
	);

	/* ================= 3. The Poet – Pháp lý & chủ đầu tư (24/11) ================= */
	$posts[] = array(
		'slug'     => 'phap-ly-the-poet-residence-chu-dau-tu',
		'title'    => 'Pháp lý The Poet Residence: 263 căn đủ điều kiện bán, chủ đầu tư Phúc Thanh An là ai?',
		'excerpt'  => 'Pháp lý The Poet Residence từ chủ trương đầu tư 2023, giấy phép xây dựng 2025 đến Công văn 11222/SXD-QLN (24/6/2026) xác nhận 263 căn đủ điều kiện bán; thông tin chủ đầu tư Phúc Thanh An, tổng thầu và ngân hàng bảo lãnh.',
		'keyword'  => 'pháp lý The Poet Residence',
		'keywords_extra' => array( 'chủ đầu tư The Poet Residence', 'Phúc Thanh An', 'The Poet Residence đủ điều kiện bán' ),
		'project'  => 'the-poet-residence-da-nang',
		'schedule' => '2026-11-24 15:30',
		'category' => 'Tin dự án',
		'tags'     => array( 'The Poet Residence', 'Pháp lý', 'Ngũ Hành Sơn' ),
		'image'    => 'plugin:img/the-poet/the-poet-phoi-canh-ngay.jpg',
		'image_alt' => 'Pháp lý The Poet Residence – tháp căn hộ 25 tầng trên đường Hồ Xuân Hương (phối cảnh)',
		'content'  => <<<'HTML'
<p><strong>Pháp lý The Poet Residence</strong> đã hoàn chỉnh ở bước quan trọng nhất với người mua nhà hình thành trong tương lai: ngày 24/6/2026, Sở Xây dựng Đà Nẵng có Công văn 11222/SXD-QLN xác nhận 263 căn hộ đủ điều kiện bán. Bài viết đi qua từng văn bản pháp lý The Poet Residence, thông tin chủ đầu tư Phúc Thanh An, các đơn vị tham gia và những điểm người mua nên kiểm tra khi ký hợp đồng.</p>
<!--hh-featured-->
<h2>Hồ sơ pháp lý The Poet Residence theo thời gian</h2>
<table>
<thead><tr><th>Thời điểm</th><th>Văn bản / mốc</th></tr></thead>
<tbody>
<tr><td>12/7/2023</td><td>UBND TP Đà Nẵng chấp thuận chủ trương đầu tư, đồng thời chấp thuận nhà đầu tư</td></tr>
<tr><td>12/7/2024</td><td>Phê duyệt quy hoạch tổng mặt bằng tỷ lệ 1/500</td></tr>
<tr><td>23/1/2025</td><td>Cục Quản lý hoạt động xây dựng (Bộ Xây dựng) thẩm định báo cáo nghiên cứu khả thi</td></tr>
<tr><td>11/4/2025</td><td>Giấy phép xây dựng số 414/GPXD; thẩm duyệt PCCC; khởi công tháng 4/2025</td></tr>
<tr><td>12/2025</td><td>Hoàn thành phần móng</td></tr>
<tr><td>24/6/2026</td><td>Công văn 11222/SXD-QLN: 263 căn đủ điều kiện bán nhà ở hình thành trong tương lai</td></tr>
</tbody>
</table>
<p>Ngoài các văn bản trên, pháp lý The Poet Residence còn có điểm cộng: dự án đã có giấy chứng nhận quyền sử dụng đất và đã nộp tiền sử dụng đất. Theo báo cáo của chủ đầu tư, dự án chưa thế chấp ngân hàng.</p>
<!--hh-img:img/the-poet/the-poet-phoi-canh-ngay.jpg|Pháp lý The Poet Residence: tháp 25 tầng, 263 căn đã đủ điều kiện bán (phối cảnh chủ đầu tư)-->
<h2>Công văn 11222/SXD-QLN trong pháp lý The Poet Residence</h2>
<p>Văn bản xác nhận 263 căn hộ của dự án Chung cư Hồ Xuân Hương (tên thương mại The Poet Residence) đủ điều kiện bán theo Điều 24 Luật Kinh doanh bất động sản 2023. Hiểu đơn giản: chủ đầu tư được ký hợp đồng mua bán và thu tiền theo tiến độ, người mua được pháp luật bảo vệ đầy đủ. Sở Xây dựng cũng yêu cầu chủ đầu tư không bán căn hộ cho tổ chức, cá nhân nước ngoài – nên pháp lý The Poet Residence hiện chỉ áp dụng cho người mua Việt Nam.</p>
<h2>Chủ đầu tư The Poet Residence là ai?</h2>
<p>Chủ đầu tư là <strong>Công ty Cổ phần Địa ốc Phúc Thanh An</strong>. Theo <a href="https://www.tinnhanhchungkhoan.vn/dia-oc-phuc-thanh-an-lam-chu-dau-tu-chung-cu-hon-792-ty-dong-o-da-nang-post326445.html">Tin nhanh Chứng khoán</a>, Phúc Thanh An được chọn làm chủ đầu tư dự án chung cư hơn 792 tỷ đồng tại Đà Nẵng. Các đơn vị tham gia:</p>
<table>
<tbody>
<tr><th>Tổng thầu</th><td>Central (Centralcons)</td></tr>
<tr><th>Thiết kế</th><td>Huni Architectes (chi nhánh Việt Nam)</td></tr>
<tr><th>Tư vấn giám sát</th><td>Viện Khoa học Công nghệ Xây dựng (IBST)</td></tr>
<tr><th>Tư vấn quản lý vận hành</th><td>CBRE (dự kiến)</td></tr>
<tr><th>Ngân hàng bảo lãnh</th><td>VietinBank</td></tr>
<tr><th>Ngân hàng cho vay</th><td>VietinBank, Vietcombank, MB</td></tr>
</tbody>
</table>
<h2>Quy mô dự án trong hồ sơ pháp lý The Poet Residence</h2>
<p>Khu đất 2.009,2 m² tại 95 – 97 – 99 Hồ Xuân Hương (Ngũ Hành Sơn), 1 tòa 25 tầng nổi, 2 tầng hầm, mật độ xây dựng khoảng 58 – 59%, tổng sàn khoảng 30.080 m², khoảng 689 cư dân. Căn hộ sở hữu lâu dài cho người Việt Nam, bảo hành 60 tháng. Chi tiết tiện ích, nội thất xem bài <a href="/noi-that-the-poet-residence/">nội thất The Poet Residence</a>.</p>
<h2>Chuyển nhượng hợp đồng, mua bằng doanh nghiệp</h2>
<ul>
<li><strong>Chuyển nhượng hợp đồng:</strong> được phép khi đã thanh toán đúng, đủ các đợt tới thời điểm chuyển nhượng; theo chính sách 9/2026, lần đầu miễn phí, từ lần thứ hai 9 triệu/lần.</li>
<li><strong>Doanh nghiệp mua:</strong> chuẩn bị giấy chứng nhận đăng ký doanh nghiệp, quyết định mua bất động sản, giấy ủy quyền ký và CCCD người đại diện; cá nhân chỉ cần CCCD.</li>
<li><strong>Thay đổi kết cấu:</strong> không tự ý đập thông hai căn; chỉ làm khi được chủ đầu tư hoặc đơn vị quản lý đồng ý bằng văn bản.</li>
</ul>
<h2>Kiểm tra pháp lý The Poet Residence khi ký hợp đồng</h2>
<ol>
<li>Đối chiếu căn mình mua nằm trong danh sách 263 căn tại Công văn 11222/SXD-QLN.</li>
<li>Nhận thư bảo lãnh của VietinBank cho nghĩa vụ bàn giao.</li>
<li>Kiểm tra lịch thanh toán: đợt đầu 15% (gồm cọc 200 triệu), trước bàn giao không quá 70%, chưa có sổ không quá 95% – đúng khung Luật Kinh doanh bất động sản.</li>
<li>Đọc phụ lục vật tư bàn giao và điều khoản phạt chậm bàn giao (dự kiến năm 2027).</li>
</ol>
<h2>Nhận định của Hoàng Hiệp về pháp lý The Poet Residence</h2>
<p>So với nhiều dự án Hiệp đang theo dõi ở Đà Nẵng, pháp lý The Poet Residence khá "sạch": đủ chuỗi chủ trương – quy hoạch – giấy phép – đủ điều kiện bán, có sổ đất, đã nộp tiền sử dụng đất, chưa thế chấp, có ngân hàng bảo lãnh. Hạn chế duy nhất là không bán cho người nước ngoài, nên tệp khách thuê – mua lại chủ yếu là người Việt.</p>
<p>Xem trang <a href="/du-an/the-poet-residence-da-nang/">The Poet Residence Đà Nẵng</a> để biết loại căn và giá tham khảo. Cần bản chụp văn bản pháp lý, mẫu hợp đồng và căn còn trống, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: tài liệu chủ đầu tư Phúc Thanh An; Công văn 11222/SXD-QLN ngày 24/6/2026 của Sở Xây dựng Đà Nẵng; <a href="https://thuvienphapluat.vn/phap-luat-nha-dat/du-an-the-poet-residence-da-nang-gia-ban-hien-nay-bao-nhieu-8667.html">Thư viện Pháp luật</a>; <a href="https://www.centralcons.vn/?p=13782">Central (tổng thầu)</a>; <a href="https://www.tinnhanhchungkhoan.vn/dia-oc-phuc-thanh-an-lam-chu-dau-tu-chung-cu-hon-792-ty-dong-o-da-nang-post326445.html">Tin nhanh Chứng khoán</a>. Cập nhật 11/2026.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Pháp lý The Poet Residence: 263 căn đủ điều kiện bán 2026',
			'desc'      => 'Pháp lý The Poet Residence: chủ trương 2023, giấy phép 414/GPXD, Công văn 11222/SXD-QLN xác nhận 263 căn đủ điều kiện bán; chủ đầu tư Phúc Thanh An.',
			'points'    => array(
				'Công văn 11222/SXD-QLN ngày 24/6/2026 xác nhận 263 căn đủ điều kiện bán',
				'Pháp lý The Poet Residence có giấy phép xây dựng 414/GPXD (11/4/2025), sổ đất, đã nộp tiền sử dụng đất, chưa thế chấp',
				'Chủ đầu tư Phúc Thanh An, tổng thầu Central, ngân hàng bảo lãnh VietinBank',
			),
			'faq'       => array(
				array( 'Pháp lý The Poet Residence đã đủ điều kiện bán chưa?', 'Đã đủ. Sở Xây dựng Đà Nẵng xác nhận 263 căn đủ điều kiện bán nhà ở hình thành trong tương lai tại Công văn 11222/SXD-QLN ngày 24/6/2026.' ),
				array( 'Chủ đầu tư The Poet Residence là ai?', 'Công ty Cổ phần Địa ốc Phúc Thanh An; tổng thầu Central, thiết kế Huni Architectes, giám sát IBST.' ),
				array( 'Người nước ngoài có mua được The Poet Residence không?', 'Chưa được – Sở Xây dựng yêu cầu chủ đầu tư không bán cho tổ chức, cá nhân nước ngoài.' ),
				array( 'The Poet Residence có sổ hồng lâu dài không?', 'Có, theo pháp lý The Poet Residence căn hộ sở hữu lâu dài cho người Việt Nam; 5% cuối thanh toán khi nhận giấy chứng nhận.' ),
			),
		),
		'sources'  => array( 'https://thuvienphapluat.vn/phap-luat-nha-dat/du-an-the-poet-residence-da-nang-gia-ban-hien-nay-bao-nhieu-8667.html', 'https://www.centralcons.vn/?p=13782', 'https://www.tinnhanhchungkhoan.vn/dia-oc-phuc-thanh-an-lam-chu-dau-tu-chung-cu-hon-792-ty-dong-o-da-nang-post326445.html' ),
	);

	/* ================= 4. Capital Square – Tòa C3 (25/11) ================= */
	$posts[] = array(
		'slug'     => 'toa-c3-capital-square-phan-tang-chon-can',
		'title'    => 'Tòa C3 Capital Square: 26 tầng mặt tiền Trần Hưng Đạo, phân tầng và cách chọn căn',
		'excerpt'  => 'Tòa C3 Capital Square Đà Nẵng cao 26 tầng ở hàng tòa đầu tiên nhìn sông Hàn: 16 shophouse, căn sân vườn tầng 4, khoảng 206 căn hộ 1PN – 3PN, penthouse tầng 26. Phân tầng, diện tích và cách chọn căn theo hướng nhìn.',
		'keyword'  => 'tòa C3 Capital Square',
		'keywords_extra' => array( 'Capital Square C3', 'căn hộ tòa C3 Capital Square Đà Nẵng', 'mặt bằng tòa C3' ),
		'project'  => 'capital-square-toa-c3',
		'schedule' => '2026-11-25 15:30',
		'category' => 'Tin dự án',
		'tags'     => array( 'Capital Square Đà Nẵng', 'Tòa C3', 'Mặt bằng' ),
		'image'    => 'plugin:img/capital-square-c3/capital-square-c3-phoi-canh-dem-ven-song-han.jpg',
		'image_alt' => 'Tòa C3 Capital Square bên sông Hàn về đêm, cạnh tòa S4 (phối cảnh)',
		'content'  => <<<'HTML'
<p><strong>Tòa C3 Capital Square</strong> là tòa căn hộ 26 tầng nằm ở dãy mặt tiền đường Trần Hưng Đạo, hàng tòa đầu tiên nhìn ra sông Hàn trong tổ hợp Capital Square Đà Nẵng. Tòa có 16 shophouse khối đế, căn sân vườn tầng 4, khoảng 206 căn hộ từ 1PN 45 m² đến 3PN gần 120 m² và 4 căn penthouse tầng 26. Bài viết phân tích phân tầng, diện tích và cách chọn căn tòa C3 Capital Square theo hướng nhìn.</p>
<!--hh-featured-->
<h2>Thông số tòa C3 Capital Square</h2>
<table>
<tbody>
<tr><th>Vị trí</th><td>Mặt tiền Trần Hưng Đạo, giữa sông Hàn và Grand Central Mall, cạnh phố đi bộ Park Boulevard</td></tr>
<tr><th>Chiều cao</th><td>26 tầng (không có tầng 13, có tầng 12A)</td></tr>
<tr><th>Shophouse</th><td>Tầng 1 – 3: 16 căn</td></tr>
<tr><th>Căn hộ</th><td>Khoảng 206 căn (cộng theo mô tả phân tầng)</td></tr>
<tr><th>Diện tích thông thủy</th><td>1PN 45,01 – 47,43 m²; 2PN 65,82 – 66,16 m²; 2PN+1 78,45 – 78,51 m²; 3PN 119,71 m²</td></tr>
<tr><th>Sở hữu</th><td>Lâu dài (theo thông tin chung tổ hợp)</td></tr>
</tbody>
</table>
<!--hh-img:img/capital-square-c3/capital-square-c3-phoi-canh-dem-ven-song-han.jpg|Tòa C3 Capital Square nhìn từ sông Hàn về đêm, bên trái tòa S4 Hudson Place (phối cảnh)-->
<h2>Phân tầng tòa C3 Capital Square</h2>
<table>
<thead><tr><th>Tầng</th><th>Công năng</th><th>Số căn/sàn</th></tr></thead>
<tbody>
<tr><td>1 – 3</td><td>Shophouse</td><td>16 căn (cả khối)</td></tr>
<tr><td>4</td><td>Căn hộ sân vườn</td><td>10</td></tr>
<tr><td>5 – 8</td><td>Căn hộ – layout 1</td><td>10</td></tr>
<tr><td>9 – 12</td><td>Căn hộ điển hình</td><td>9</td></tr>
<tr><td>12A</td><td>Căn hộ – layout 2 (có 1 gian sử dụng riêng của chủ đầu tư)</td><td>8</td></tr>
<tr><td>14 – 25</td><td>Căn hộ – layout 3</td><td>9</td></tr>
<tr><td>26</td><td>Penthouse</td><td>4</td></tr>
</tbody>
</table>
<p>Cộng lại: 10 + 40 + 36 + 8 + 108 + 4 = khoảng 206 căn hộ. Tài liệu mô tả và bản vẽ mặt bằng ghi khác nhau ở tầng 9 (9 hay 10 căn), nên con số chính thức theo hợp đồng mua bán. Mật độ 9 căn/sàn ở tầng điển hình là thấp so với nhiều tòa căn hộ trung tâm, hành lang ít người qua lại hơn.</p>
<h2>Tầng điển hình có những căn nào?</h2>
<p>Mỗi sàn điển hình của tòa C3 Capital Square có 9 căn: 2 căn 1PN, 4 căn 2PN, 2 căn 2PN+1 và 1 căn 3PN. Bố cục chia thành hai cánh:</p>
<ul>
<li><strong>Cánh phía Bắc</strong> nhìn trục Con đường Ánh sáng: 2 căn 1PN (45 – 47 m²), 2 căn 2PN (khoảng 66 m²) và 1 căn 2PN+1 góc hướng Grand Central Mall.</li>
<li><strong>Cánh phía Nam</strong> nhìn phố đi bộ Park Boulevard: 2 căn 2PN (65,82 m²), 1 căn 2PN+1 góc và căn 3PN 119,71 m² ở góc sông Hàn.</li>
<li><strong>Đầu hồi phía Tây</strong> hướng sông Hàn: căn 3PN lớn nhất và một căn 1PN – nhóm có tầm nhìn sông rõ nhất.</li>
</ul>
<!--hh-img:img/capital-square-c3/capital-square-c3-vi-tri-trong-to-hop.jpg|Vị trí tòa C3 Capital Square trong tổ hợp: mặt đường Trần Hưng Đạo, sát sông Hàn-->
<h2>Chọn căn tòa C3 Capital Square theo nhu cầu</h2>
<table>
<thead><tr><th>Nhu cầu</th><th>Gợi ý</th><th>Lý do</th></tr></thead>
<tbody>
<tr><td>Cho thuê căn nhỏ</td><td>1PN 45 – 47 m²</td><td>Gần phố đi bộ, trung tâm thương mại, khách sạn ven sông</td></tr>
<tr><td>Gia đình trẻ</td><td>2PN khoảng 66 m²</td><td>Diện tích gọn, tổng tiền vừa phải</td></tr>
<tr><td>Gia đình 3 thế hệ</td><td>2PN+1 hoặc 3PN 119,71 m²</td><td>Căn góc, nhiều mặt thoáng</td></tr>
<tr><td>Thích không gian xanh</td><td>Căn sân vườn tầng 4</td><td>Tầng thấp, có sân vườn riêng</td></tr>
<tr><td>Kinh doanh</td><td>Shophouse tầng 1 – 3</td><td>Mặt đường Trần Hưng Đạo và phố đi bộ</td></tr>
</tbody>
</table>
<p>Lưu ý tầng: tầng 5 – 8 dùng layout 1 có 10 căn/sàn (căn 3PN được chia nhỏ hơn), tầng 14 – 25 dùng layout 3 với căn 3PN đầy đủ. Muốn căn 3PN view sông, nên chọn từ tầng 14 trở lên.</p>
<h2>Giá tòa C3 Capital Square</h2>
<p>Chưa có bảng giá công khai riêng cho tòa C3. Mặt bằng chào bán tham khảo chung toàn tổ hợp khoảng 74 – 90 triệu/m² tùy tầng và hướng; giá chi tiết theo tòa xem bài <a href="/bang-gia-capital-square-da-nang-theo-toa/">giá Capital Square theo tòa</a>. Căn đầu hồi sông Hàn và tầng cao thường ở mức cao của khung giá.</p>
<h2>Vị trí tòa C3 trong tổ hợp</h2>
<p>Phía Bắc tòa là Con đường Ánh sáng, phía Nam là phố đi bộ Park Boulevard, phía Đông là Grand Central Mall và quảng trường nội khu, phía Tây là đường Trần Hưng Đạo và sông Hàn. Theo chủ đầu tư, từ tổ hợp đi khoảng 5 phút ra biển Mỹ Khê, 30 phút tới Hội An; liền kề Vincom Plaza. So với tòa S4 phía Nam, xem bài <a href="/hudson-place-hay-broadway-place-capital-square/">Hudson Place hay Broadway Place</a>.</p>
<h2>Nhận định của Hoàng Hiệp về tòa C3 Capital Square</h2>
<p>Điểm Hiệp đánh giá cao ở tòa C3 Capital Square là vị trí hàng đầu sát sông và mật độ 9 căn/sàn. Căn đáng chú ý nhất là 3PN gần 120 m² góc sông Hàn ở tầng 14 – 25 – loại căn hiếm trong tổ hợp. Điểm cần cân nhắc: tòa ở mặt đường lớn và cạnh phố đi bộ nên căn tầng thấp có thể ồn hơn vào buổi tối.</p>
<p>Cần mặt bằng từng tầng, bảng giá và chính sách đang áp dụng của <a href="/du-an/capital-square-toa-c3/">tòa C3 Capital Square</a> hoặc so với các tòa khác của <a href="/du-an/capital-square-da-nang/">Capital Square Đà Nẵng</a>, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: tài liệu phân tầng, mặt bằng tòa C3 của chủ đầu tư (10/2026); <a href="https://www.capital-square.vn/">Capital Square (trang dự án)</a>; <a href="https://tuoitre.vn/1-237-can-ho-tai-14-toa-nha-cao-tang-ben-song-han-du-dieu-kien-duoc-ban-20260214144050977.htm">Tuổi Trẻ</a>. Phối cảnh minh họa; số liệu cập nhật 11/2026.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Tòa C3 Capital Square: 26 tầng, khoảng 206 căn ven sông Hàn',
			'desc'      => 'Tòa C3 Capital Square Đà Nẵng: 26 tầng mặt tiền Trần Hưng Đạo, 16 shophouse, khoảng 206 căn 1PN – 3PN, 9 căn/sàn. Phân tầng và cách chọn căn view sông.',
			'points'    => array(
				'26 tầng: shophouse tầng 1 – 3, căn sân vườn tầng 4, căn hộ tầng 5 – 25, penthouse tầng 26',
				'Tầng điển hình 9 căn: 1PN 45 – 47 m², 2PN khoảng 66 m², 2PN+1 khoảng 78 m², 3PN 119,71 m²',
				'Căn đầu hồi phía Tây nhìn sông Hàn rõ nhất; căn 3PN đầy đủ ở tầng 14 – 25',
			),
			'faq'       => array(
				array( 'Tòa C3 Capital Square có bao nhiêu căn hộ?', 'Khoảng 206 căn hộ theo mô tả phân tầng, cộng 16 shophouse tầng 1 – 3; con số chính thức theo tài liệu chủ đầu tư.' ),
				array( 'Căn nào tòa C3 Capital Square nhìn sông Hàn?', 'Các căn ở đầu hồi phía Tây, gồm căn 3PN 119,71 m² và một căn 1PN; tầng càng cao tầm nhìn sông càng rõ.' ),
				array( 'Tòa C3 có tầng 13 không?', 'Không. Tòa có tầng 12A thay cho tầng 13; tầng 12A có 8 căn và 1 gian sử dụng riêng của chủ đầu tư.' ),
				array( 'Giá tòa C3 Capital Square bao nhiêu?', 'Chưa có bảng giá công khai riêng; tham khảo chung tổ hợp khoảng 74 – 90 triệu/m². Liên hệ Hoàng Hiệp – 0904 567 009 để nhận giá từng căn.' ),
			),
		),
		'sources'  => array( 'https://www.capital-square.vn/', 'https://tuoitre.vn/1-237-can-ho-tai-14-toa-nha-cao-tang-ben-song-han-du-dieu-kien-duoc-ban-20260214144050977.htm' ),
	);

	/* ================= 5. The Legend – Vị trí & view (26/11) ================= */
	$posts[] = array(
		'slug'     => 'vi-tri-the-legend-da-nang-view-cau-rong',
		'title'    => 'Vị trí The Legend Đà Nẵng: 4 mặt tiền chân cầu Rồng, view sông Hàn hay biển Mỹ Khê?',
		'excerpt'  => 'Vị trí The Legend Đà Nẵng trên lô A20 Võ Văn Kiệt: 4 mặt tiền, ngay chân cầu Rồng, khoảng 1 km ra biển Mỹ Khê. Phân tích hướng view cánh Legacy (sông Hàn) và Infinity (biển), mùa pháo hoa và điểm cần cân nhắc.',
		'keyword'  => 'vị trí The Legend Đà Nẵng',
		'keywords_extra' => array( 'The Legend Đà Nẵng ở đâu', 'căn hộ view cầu Rồng', 'căn hộ chân cầu Rồng Đà Nẵng' ),
		'project'  => 'the-legend-da-nang',
		'schedule' => '2026-11-26 15:30',
		'category' => 'Tin dự án',
		'tags'     => array( 'The Legend Đà Nẵng', 'Vị trí', 'Cầu Rồng' ),
		'image'    => 'plugin:img/the-legend/the-legend-da-nang-vi-tri-chan-cau-rong-tu-tren-cao.jpg',
		'image_alt' => 'Vị trí The Legend Đà Nẵng ngay chân cầu Rồng, nhìn từ trên cao (phối cảnh)',
		'content'  => <<<'HTML'
<p><strong>Vị trí The Legend Đà Nẵng</strong> là lý do lớn nhất khiến dự án có giá cao hơn mặt bằng chung: lô đất đấu giá A20 Võ Văn Kiệt nằm ngay chân cầu Rồng phía Sơn Trà, có 4 mặt tiền, mở cửa là sông Hàn và đi khoảng 1 km là tới biển Mỹ Khê. Bài viết phân tích vị trí The Legend Đà Nẵng theo bản đồ, theo hướng view từng cánh tòa tháp và những điểm cần cân nhắc khi chọn căn.</p>
<!--hh-featured-->
<h2>Vị trí The Legend Đà Nẵng trên bản đồ</h2>
<table>
<tbody>
<tr><th>Địa chỉ</th><td>Lô A20 Võ Văn Kiệt, An Hải Tây (Sơn Trà cũ), nay thuộc phường An Hải, Đà Nẵng</td></tr>
<tr><th>Khu đất</th><td>11.487 m² (khoảng 1,2 ha), lô đất đấu giá năm 2017</td></tr>
<tr><th>4 mặt tiền</th><td>Võ Văn Kiệt – Ngô Quyền – Mai Hắc Đế – Lý Nam Đế</td></tr>
<tr><th>Cầu Rồng</th><td>Ngay chân cầu, đầu cầu phía Sơn Trà</td></tr>
<tr><th>Biển Mỹ Khê</th><td>Khoảng 1 km theo trục Võ Văn Kiệt</td></tr>
</tbody>
</table>
<p>Võ Văn Kiệt là trục nối thẳng từ cầu Rồng ra biển, còn Ngô Quyền là trục dọc bờ Đông sông Hàn. Nằm ở giao điểm hai trục này, dự án vừa vào trung tâm Hải Châu chỉ qua một cây cầu, vừa ra biển trong vài phút.</p>
<!--hh-img:img/the-legend/the-legend-da-nang-vi-tri-chan-cau-rong-tu-tren-cao.jpg|Vị trí The Legend Đà Nẵng ngay chân cầu Rồng, phía trước là sông Hàn (phối cảnh chủ đầu tư)-->
<h2>Vị trí The Legend Đà Nẵng và hai hướng view</h2>
<p>Tháp căn hộ 29 tầng chia thành hai cánh, mỗi cánh có đủ căn 1PN, 1PN+1, 2PN, 3PN từ tầng 5 đến tầng 26:</p>
<ul>
<li><strong>Cánh Legacy – phía sông Hàn:</strong> nhìn cầu Rồng, sông Hàn và trung tâm Hải Châu. Hợp người thích cảnh thành phố về đêm, xem cầu Rồng phun lửa tối cuối tuần ngay từ ban công.</li>
<li><strong>Cánh Infinity – phía biển Mỹ Khê:</strong> nhìn về biển và bán đảo Sơn Trà. Hợp người thích bình minh, gió biển và không gian thoáng.</li>
<li><strong>Penthouse duplex</strong> (8 căn 256 – 415 m², tầng 27 trở lên): có hồ bơi, vườn riêng, nhìn được cả hai phía.</li>
</ul>
<!--hh-img:img/the-legend/the-legend-da-nang-ban-cong-nhin-cau-rong-song-han.jpg|Ban công căn hộ cánh sông Hàn – lợi thế vị trí The Legend Đà Nẵng nhìn thẳng cầu Rồng (phối cảnh)-->
<h2>Mùa pháo hoa và đời sống quanh dự án</h2>
<p>Mỗi mùa Lễ hội pháo hoa quốc tế Đà Nẵng (DIFF), sông Hàn là sân khấu chính. Từ vườn mái và ban công hướng sông của The Legend, cư dân xem pháo hoa mà không phải chen chúc ngoài bờ sông. Khối đế thương mại 4 mặt tiền có nhà hàng, cửa hàng, tiện ích mở cho cư dân và khách, sáng đèn mỗi tối.</p>
<p>Bên kia đường Ngô Quyền là tổ hợp <a href="/du-an/capital-square-da-nang/">Capital Square Đà Nẵng</a> và khu thương mại ven sông – vị trí The Legend Đà Nẵng vì thế nằm trong cụm phát triển sôi động nhất bờ Đông.</p>
<h2>Vị trí The Legend Đà Nẵng hợp với ai?</h2>
<table>
<thead><tr><th>Nhóm khách</th><th>Vì sao hợp</th><th>Gợi ý căn</th></tr></thead>
<tbody>
<tr><td>Mua để ở, thích trung tâm</td><td>Qua cầu Rồng là vào Hải Châu</td><td>2PN, 3PN cánh Legacy</td></tr>
<tr><td>Mua nghỉ dưỡng, gần biển</td><td>Khoảng 1 km ra Mỹ Khê</td><td>2PN cánh Infinity</td></tr>
<tr><td>Đầu tư cho thuê</td><td>Khách du lịch muốn ở gần cầu Rồng, sông Hàn</td><td>1PN, 1PN+1</td></tr>
<tr><td>Tìm tài sản biểu tượng</td><td>Đầu cầu Rồng, số lượng giới hạn</td><td>Penthouse duplex</td></tr>
</tbody>
</table>
<h2>Điểm cần cân nhắc về vị trí The Legend Đà Nẵng</h2>
<p>Khu đầu cầu Rồng đông xe giờ cao điểm, đặc biệt tối cuối tuần và mùa pháo hoa; căn tầng thấp sát đường Võ Văn Kiệt sẽ ồn hơn căn tầng cao. Hai mặt tiền phía sau (Mai Hắc Đế, Lý Nam Đế) là đường nội khu yên tĩnh hơn. Ngoài ra, cùng một dự án có tháp khách sạn 25 tầng (444 phòng, thời hạn 50 năm), nên lượng khách lưu trú quanh khối đế sẽ đông – tốt cho kinh doanh, nhưng người thích yên tĩnh nên chọn tầng cao.</p>
<h2>Nhận định của Hoàng Hiệp về vị trí The Legend Đà Nẵng</h2>
<p>Trong các dự án căn hộ Hiệp đang tư vấn ở Đà Nẵng, rất ít nơi có vị trí "đầu cầu Rồng – 4 mặt tiền – gần biển" như The Legend. Lô đất đấu giá, quỹ đất ven sông gần như không còn, nên vị trí The Legend Đà Nẵng có tính khan hiếm thật sự. Đó cũng là lý do giá khởi điểm căn 1PN từ khoảng 7,65 tỷ (tham khảo, gồm VAT).</p>
<p>Hiệp hay khuyên khách chọn hướng trước, chọn loại căn sau: thích sông và thành phố thì chọn cánh Legacy, thích biển thì chọn Infinity. Xem thêm <a href="/mat-bang-can-ho-the-legend-da-nang/">mặt bằng The Legend Đà Nẵng</a> và so sánh <a href="/nobu-hay-the-legend-can-ho-cao-cap-da-nang/">Nobu hay The Legend</a>.</p>
<p>Cần danh sách căn còn trống theo hướng view, bảng giá và chính sách của <a href="/du-an/the-legend-da-nang/">The Legend Đà Nẵng</a>, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: tài liệu chủ đầu tư; Quyết định 4105/QĐ-UBND công nhận kết quả đấu giá khu đất A20; <a href="https://baodautu.vn/batdongsan/chu-dau-tu-the-legend-danang-day-nhanh-tien-do-thi-cong-du-an-d433621.html">Báo Đầu tư</a>; <a href="https://dantri.com.vn/bat-dong-san/tien-do-du-an-the-legend-danang-20251114105051807.htm">Dân trí</a>. Phối cảnh minh họa; cập nhật 11/2026.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Vị trí The Legend Đà Nẵng: chân cầu Rồng, 1 km ra biển',
			'desc'      => 'Vị trí The Legend Đà Nẵng: lô A20 Võ Văn Kiệt, 4 mặt tiền ngay chân cầu Rồng, khoảng 1 km ra biển Mỹ Khê; view sông Hàn hoặc biển theo từng cánh tháp.',
			'points'    => array(
				'Lô A20 Võ Văn Kiệt, 11.487 m², 4 mặt tiền Võ Văn Kiệt – Ngô Quyền – Mai Hắc Đế – Lý Nam Đế',
				'Vị trí The Legend Đà Nẵng: ngay chân cầu Rồng phía Sơn Trà, khoảng 1 km ra biển Mỹ Khê',
				'Cánh Legacy nhìn sông Hàn – cầu Rồng, cánh Infinity nhìn biển Mỹ Khê – Sơn Trà',
			),
			'faq'       => array(
				array( 'The Legend Đà Nẵng ở đâu?', 'Vị trí The Legend Đà Nẵng tại lô A20 Võ Văn Kiệt, phường An Hải (Sơn Trà cũ), ngay chân cầu Rồng phía Sơn Trà, có 4 mặt tiền.' ),
				array( 'Từ The Legend ra biển Mỹ Khê bao xa?', 'Khoảng 1 km theo trục Võ Văn Kiệt.' ),
				array( 'Căn nào ở The Legend nhìn được cầu Rồng?', 'Các căn cánh Legacy phía sông Hàn nhìn cầu Rồng, sông Hàn và trung tâm; cánh Infinity nhìn về biển Mỹ Khê.' ),
				array( 'Vị trí The Legend Đà Nẵng có ồn không?', 'Khu đầu cầu Rồng đông xe giờ cao điểm và mùa pháo hoa; căn tầng cao hoặc phía Mai Hắc Đế, Lý Nam Đế yên tĩnh hơn.' ),
			),
		),
		'sources'  => array( 'https://baodautu.vn/batdongsan/chu-dau-tu-the-legend-danang-day-nhanh-tien-do-thi-cong-du-an-d433621.html', 'https://dantri.com.vn/bat-dong-san/tien-do-du-an-the-legend-danang-20251114105051807.htm' ),
	);

	/* ================= 6. Hudson Place S4 – Tiện ích & bàn giao (27/11) ================= */
	$posts[] = array(
		'slug'     => 'tien-ich-hudson-place-s4-ban-giao',
		'title'    => 'Tiện ích Hudson Place S4: bể bơi resort, sân golf mini và tiêu chuẩn bàn giao căn hộ',
		'excerpt'  => 'Tiện ích Hudson Place S4 (Capital Square 3): bể bơi resort, bể bơi trẻ em, sân golf mini, sân vườn, café ngoài trời ngay chân tòa, cùng tiện ích tổ hợp Capital Square; bàn giao bán hoàn thiện quý III/2027, vận hành Savills.',
		'keyword'  => 'tiện ích Hudson Place S4',
		'keywords_extra' => array( 'Hudson Place Capital Square', 'tiêu chuẩn bàn giao Hudson Place', 'bể bơi Capital Square' ),
		'project'  => 'capital-square-hudson-place-s4',
		'schedule' => '2026-11-27 15:30',
		'category' => 'Tin dự án',
		'tags'     => array( 'Capital Square Đà Nẵng', 'Hudson Place', 'Tiện ích' ),
		'image'    => 'plugin:img/hudson-place/hudson-place-be-boi-resort.jpg',
		'image_alt' => 'Tiện ích Hudson Place S4 – bể bơi resort cạnh tòa (phối cảnh)',
		'content'  => <<<'HTML'
<p><strong>Tiện ích Hudson Place S4</strong> có lợi thế ít tòa nào trong Capital Square Đà Nẵng có được: tòa nằm ngay cạnh bể bơi resort và cụm tiện ích lớn nhất toàn khu, ở góc phía Nam tổ hợp giáp đường Nguyễn Công Trứ. Bài viết liệt kê tiện ích Hudson Place S4 sát chân tòa, tiện ích dùng chung của tổ hợp, tiêu chuẩn bàn giao bán hoàn thiện và chi phí vận hành mà người mua nên biết.</p>
<!--hh-featured-->
<h2>Tiện ích Hudson Place S4 ngay chân tòa</h2>
<p>Theo mặt bằng tiện ích của chủ đầu tư SIH, quanh tòa S4 (24 tầng, 314 căn) bố trí:</p>
<table>
<thead><tr><th>Tiện ích</th><th>Vị trí so với tòa S4</th><th>Phù hợp</th></tr></thead>
<tbody>
<tr><td>Bể bơi resort</td><td>Phía Nam, sát chân tòa</td><td>Người lớn, thư giãn cuối tuần</td></tr>
<tr><td>Bể bơi trẻ em, sân chơi trẻ em</td><td>Cạnh bể bơi lớn</td><td>Gia đình có con nhỏ</td></tr>
<tr><td>Sân golf mini</td><td>Phía đầu hồi Đông</td><td>Tập putting, giải trí</td></tr>
<tr><td>Sân vườn thư giãn, đồi chà là</td><td>Trên khối đế, nhìn ra sông Hàn</td><td>Đi dạo, đọc sách</td></tr>
<tr><td>Chòi nghỉ, café ngoài trời</td><td>Trục nội khu</td><td>Gặp gỡ, làm việc nhẹ</td></tr>
</tbody>
</table>
<!--hh-img:img/hudson-place/hudson-place-be-boi-resort.jpg|Tiện ích Hudson Place S4: bể bơi resort với chòi nghỉ ngay chân tòa (phối cảnh chủ đầu tư)-->
<h2>Tiện ích dùng chung của tổ hợp Capital Square</h2>
<p>Ngoài tiện ích Hudson Place S4 sát chân tòa, cư dân dùng chung hệ tiện ích của tổ hợp 61.368 m²: công viên khoảng 2.000 m², Grand Central Mall, sân pickleball, sân bóng rổ, khu BBQ, outdoor gym, sân khấu ngoài trời và đường dạo trên cao. Phía Bắc là trục Con đường Ánh sáng, phố đi bộ Park Boulevard; liền kề là Vincom Plaza.</p>
<!--hh-img:img/hudson-place/hudson-place-san-golf-mini.jpg|Sân golf mini nội khu – một trong các tiện ích Hudson Place S4 (phối cảnh)-->
<h2>Căn nào hưởng tiện ích Hudson Place S4 tốt nhất?</h2>
<p>Tầng điển hình (tầng 5 – 12, 14 – 24) có 15 căn: 2 căn 1PN, 7 căn 2PN và 6 căn 3PN. Dãy căn phía Nam nhìn xuống bể bơi, khu vui chơi trẻ em và xa hơn là cầu Rồng; dãy phía Bắc nhìn sân vườn nội khu; đầu hồi Đông nhìn sân golf mini và vườn thư giãn; đầu hồi Tây nhìn sông Hàn. Gia đình muốn dùng tiện ích Hudson Place S4 thường xuyên, có con nhỏ, thường ưu tiên dãy phía Nam để quan sát khu vui chơi từ trên cao.</p>
<p>So sánh vị trí và tiện ích với tòa S3 bên cạnh, xem bài <a href="/hudson-place-hay-broadway-place-capital-square/">Hudson Place hay Broadway Place</a>.</p>
<h2>Tiêu chuẩn bàn giao: bán hoàn thiện</h2>
<!--hh-img:img/hudson-place/hudson-place-tieu-chuan-ban-giao.jpg|Tiêu chuẩn bàn giao bán hoàn thiện Hudson Place S4 – phòng tắm, cửa chống cháy, ban công-->
<p>Căn hộ Hudson Place bàn giao bán hoàn thiện, dự kiến quý III/2027:</p>
<ul>
<li><strong>Phòng vệ sinh:</strong> hoàn thiện đầy đủ thiết bị.</li>
<li><strong>Cửa chính:</strong> chống cháy, khóa smartkey, chuông cửa camera.</li>
<li><strong>Ban công, logia:</strong> hoàn thiện.</li>
<li><strong>Tường, vách:</strong> trát phẳng, ống gen chờ sẵn đầu điện nước.</li>
<li><strong>Sàn:</strong> chống thấm, cán phẳng – chủ nhà tự lát sàn, làm trần, lắp bếp và nội thất theo ý thích.</li>
</ul>
<p>Hình thức này hợp người muốn tự thiết kế nội thất hoặc làm căn cho thuê theo phong cách riêng. Người cần ở ngay nên dự trù thêm chi phí và thời gian hoàn thiện sau nhận nhà.</p>
<h2>Vận hành tiện ích Hudson Place S4, phí quản lý và quà tặng</h2>
<p>Tòa S4 do Savills vận hành. Theo chính sách 11/2026 cho tòa S3, S4: miễn phí phí quản lý dịch vụ 1 năm, quà gói Smart Home 1PN 100 triệu, 2PN 200 triệu, 3PN 300 triệu, chiết khấu thêm 5%. Vay ngân hàng đến 70% với hỗ trợ lãi suất – chi tiết ở bài <a href="/vay-mua-capital-square-da-nang-tra-gop-hang-thang/">vay mua Capital Square</a>. Chính sách thay đổi theo đợt, hỏi lại khi đặt căn.</p>
<h2>Nhận định của Hoàng Hiệp về tiện ích Hudson Place S4</h2>
<p>Hiệp hay nói với khách: nếu chỉ xét tiện ích Hudson Place S4 sát chân tòa, đây là một trong những vị trí "đắt giá" nhất tổ hợp: xuống thang máy là bể bơi, sân chơi trẻ em, sân golf mini. Kết hợp vận hành Savills và căn 3PN dualkey (2PN + studio riêng cửa), tòa hợp cả gia đình ở lâu dài lẫn người vừa ở vừa cho thuê. Điểm cần tính: bàn giao bán hoàn thiện, nên cộng thêm ngân sách nội thất.</p>
<p>Cần mặt bằng tầng, căn còn trống hướng bể bơi và phiếu tính giá <a href="/du-an/capital-square-hudson-place-s4/">Hudson Place S4</a> trong tổ hợp <a href="/du-an/capital-square-da-nang/">Capital Square Đà Nẵng</a>, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: tài liệu bán hàng tòa S4 của chủ đầu tư SIH (28/9/2026), chính sách 11/2026; <a href="https://www.capital-square.vn/">Capital Square (trang dự án)</a>; <a href="https://baodautu.vn/batdongsan/da-nang-khu-do-thi-capital-square-3-duoc-phep-mo-ban-hon-580-can-ho-d362936.html">Báo Đầu tư</a>. Phối cảnh minh họa; cập nhật 11/2026.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Tiện ích Hudson Place S4: bể bơi resort, bàn giao 2027',
			'desc'      => 'Tiện ích Hudson Place S4 Capital Square: bể bơi resort, sân golf mini, sân chơi trẻ em sát chân tòa; bàn giao bán hoàn thiện quý III/2027, vận hành Savills.',
			'points'    => array(
				'Tiện ích Hudson Place S4: tòa nằm cạnh bể bơi resort và cụm tiện ích lớn nhất tổ hợp Capital Square',
				'Dùng chung công viên khoảng 2.000 m², Grand Central Mall, sân pickleball, BBQ, outdoor gym',
				'Bàn giao bán hoàn thiện quý III/2027, vận hành Savills, miễn phí phí quản lý 1 năm',
			),
			'faq'       => array(
				array( 'Tiện ích Hudson Place S4 gồm những gì?', 'Bể bơi resort, bể bơi trẻ em, sân chơi trẻ em, sân golf mini, sân vườn thư giãn, đồi chà là, chòi nghỉ và café ngoài trời ngay quanh tòa, cùng tiện ích chung của tổ hợp Capital Square.' ),
				array( 'Hudson Place S4 bàn giao thế nào?', 'Bán hoàn thiện, dự kiến quý III/2027: phòng tắm đủ thiết bị, cửa chống cháy smartkey, ban công hoàn thiện; sàn, tường trát phẳng để chủ nhà tự hoàn thiện.' ),
				array( 'Ai vận hành Hudson Place S4?', 'Savills. Theo chính sách 11/2026, khách được miễn phí phí quản lý dịch vụ 1 năm.' ),
				array( 'Căn nào gần tiện ích Hudson Place S4 nhất?', 'Dãy căn phía Nam nhìn xuống bể bơi và khu vui chơi trẻ em; đầu hồi Đông nhìn sân golf mini và vườn thư giãn.' ),
			),
		),
		'sources'  => array( 'https://www.capital-square.vn/', 'https://baodautu.vn/batdongsan/da-nang-khu-do-thi-capital-square-3-duoc-phep-mo-ban-hon-580-can-ho-d362936.html' ),
	);

	/* ================= 7. The Poet – Có nên mua (28/11) ================= */
	$posts[] = array(
		'slug'     => 'co-nen-mua-the-poet-residence',
		'title'    => 'Có nên mua The Poet Residence? Ưu nhược điểm, so sánh dự án lân cận và bài toán cho thuê',
		'excerpt'  => 'Có nên mua The Poet Residence – tháp 25 tầng cách biển Mỹ Khê khoảng 300 m, giá tham khảo từ khoảng 4,94 tỷ? Phân tích ưu điểm, điểm cần cân nhắc, so sánh với Capital Square và The Legend, và căn nào hợp để cho thuê.',
		'keyword'  => 'có nên mua The Poet Residence',
		'keywords_extra' => array( 'The Poet Residence cho thuê', 'đánh giá The Poet Residence', 'căn hộ gần biển Mỹ Khê 2026' ),
		'project'  => 'the-poet-residence-da-nang',
		'schedule' => '2026-11-28 15:30',
		'category' => 'Tin dự án',
		'tags'     => array( 'The Poet Residence', 'Đánh giá dự án', 'Ngũ Hành Sơn' ),
		'image'    => 'plugin:img/the-poet/the-poet-toan-canh-bien-my-khe.jpg',
		'image_alt' => 'Có nên mua The Poet Residence – tòa tháp gần biển Mỹ Khê (phối cảnh)',
		'content'  => <<<'HTML'
<p><strong>Có nên mua The Poet Residence</strong> là câu hỏi Hoàng Hiệp nhận nhiều từ khách đang tìm căn hộ gần biển Mỹ Khê với ngân sách 5 – 10 tỷ. Dự án là tháp 25 tầng, 263 căn tại 95 – 99 Hồ Xuân Hương (Ngũ Hành Sơn), cách biển khoảng 300 m, giá tham khảo từ khoảng 4,94 tỷ (gồm VAT). Bài viết phân tích ưu điểm, điểm cần cân nhắc, so sánh với dự án lân cận và bài toán cho thuê để anh/chị tự trả lời.</p>
<!--hh-featured-->
<h2>Có nên mua The Poet Residence: 5 ưu điểm</h2>
<ol>
<li><strong>Đi bộ ra biển:</strong> khoảng 300 m tới biển Mỹ Khê, 1,5 km tới cầu Tiên Sơn, 6,5 km tới sân bay.</li>
<li><strong>Pháp lý rõ:</strong> 263 căn đủ điều kiện bán (Công văn 11222/SXD-QLN, 24/6/2026), có sổ đất, ngân hàng bảo lãnh VietinBank.</li>
<li><strong>Quy mô nhỏ, mật độ thấp:</strong> 1 tòa, khoảng 689 cư dân, 4 thang máy Schindler, hành lang 1,8 m.</li>
<li><strong>Tiện ích trong nhà:</strong> hồ bơi trong nhà khoảng 231 m², bể sục, gym, yoga, tầng mái ngắm pháo hoa sông Hàn.</li>
<li><strong>Bàn giao hoàn thiện:</strong> sàn porcelain, kính Low-E, điều hòa âm trần, bếp, khóa điện tử; bảo hành 60 tháng.</li>
</ol>
<!--hh-img:img/the-poet/the-poet-toan-canh-bien-my-khe.jpg|Có nên mua The Poet Residence: tháp căn hộ cách biển Mỹ Khê khoảng 300 m (phối cảnh chủ đầu tư)-->
<h2>Có nên mua The Poet Residence: 4 điểm cần cân nhắc</h2>
<ul>
<li><strong>Đất nhỏ:</strong> khu đất 2.009 m², sân vườn mặt đất hạn chế; tiện ích dồn lên tầng 3 và tầng mái.</li>
<li><strong>Đường đông:</strong> Hồ Xuân Hương đông xe giờ cao điểm và mùa du lịch; căn tầng thấp phía đường ồn hơn.</li>
<li><strong>Không bán cho người nước ngoài:</strong> tệp khách mua lại giới hạn ở người Việt.</li>
<li><strong>Chưa công bố phí quản lý:</strong> tư vấn vận hành dự kiến CBRE, phí cụ thể chưa có.</li>
</ul>
<h2>Có nên mua The Poet Residence hay dự án lân cận?</h2>
<p>Ba dự án căn hộ cùng ở bờ Đông sông Hàn, đang bán năm 2026 (giá tham khảo, gồm VAT):</p>
<table>
<thead><tr><th>Tiêu chí</th><th>The Poet Residence</th><th>Capital Square</th><th>The Legend</th></tr></thead>
<tbody>
<tr><td>Vị trí</td><td>Hồ Xuân Hương, 300 m ra biển</td><td>Trần Hưng Đạo, ven sông Hàn</td><td>Chân cầu Rồng, 1 km ra biển</td></tr>
<tr><td>Quy mô</td><td>1 tòa, 263 căn</td><td>14 tòa, 3.391 căn</td><td>Tháp căn hộ 800 căn + tháp khách sạn</td></tr>
<tr><td>Căn nhỏ nhất</td><td>1PN+1 khoảng 4,94 tỷ</td><td>1PN từ khoảng 4,32 tỷ</td><td>1PN từ khoảng 7,65 tỷ</td></tr>
<tr><td>Bàn giao</td><td>Dự kiến 2027, hoàn thiện</td><td>Từ 2027 tùy tòa</td><td>Dự kiến 3/2028, hoàn thiện cao cấp</td></tr>
<tr><td>Hợp nhất với</td><td>Người thích biển, tòa nhỏ yên tĩnh</td><td>Người thích đại đô thị, nhiều tiện ích</td><td>Người tìm tài sản biểu tượng</td></tr>
</tbody>
</table>
<p>Chi tiết từng dự án: <a href="/bang-gia-capital-square-da-nang-theo-toa/">giá Capital Square theo tòa</a> và <a href="/gia-the-legend-da-nang-bao-nhieu/">giá The Legend bao nhiêu</a>.</p>
<h2>Có nên mua The Poet Residence để cho thuê?</h2>
<p>Khu Mỹ Khê – Hồ Xuân Hương đông khách du lịch quanh năm, "đi bộ ra biển" là tiêu chí lọc phòng hàng đầu của khách thuê ngắn ngày. Với mục tiêu cho thuê, căn 1PN+1 khoảng 45,8 m² (từ khoảng 4,94 tỷ) có tổng tiền thấp nhất, dễ cho thuê theo tháng hoặc theo ngày. Căn 2PN view biển 64 – 74 m² (khoảng 6,12 – 7,26 tỷ) hợp gia đình khách du lịch. Hoàng Hiệp chưa có số liệu giá thuê chính thức tại dự án vì chưa bàn giao; anh/chị nên tham khảo giá thuê thực tế của các tòa căn hộ cùng tuyến biển trước khi tính lợi suất.</p>
<h2>Có nên mua The Poet Residence: ai hợp, ai không</h2>
<table>
<thead><tr><th>Hợp</th><th>Chưa hợp</th></tr></thead>
<tbody>
<tr><td>Gia đình muốn ở gần biển, tòa nhỏ, ít người</td><td>Người cần sân vườn mặt đất rộng, nhiều tiện ích ngoài trời</td></tr>
<tr><td>Nhà đầu tư cho thuê căn 1PN+1, 2PN</td><td>Khách nước ngoài muốn đứng tên</td></tr>
<tr><td>Người muốn nhận nhà năm 2027</td><td>Người cần ở ngay trong năm 2026</td></tr>
</tbody>
</table>
<h2>Thanh toán: không cần trả hết ngay</h2>
<p>Đặt cọc 200 triệu, ký hợp đồng 15%; các đợt tiếp theo theo tiến độ xây dựng, 25% khi nhận nhà, 5% khi nhận sổ. Khách vay được ngân hàng cho vay 50 – 70%, chủ đầu tư hỗ trợ lãi suất tối đa 24 tháng (100% đến khi nhận nhà, 50% thêm 12 tháng). Mức chiết khấu thay đổi theo đợt chính sách.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Có nên mua The Poet Residence? Theo Hiệp, nên – nếu anh/chị ưu tiên vị trí đi bộ ra biển, pháp lý rõ ràng và tòa nhỏ yên tĩnh trong tầm 5 – 10 tỷ. Không nên nếu cần tiện ích ngoài trời quy mô lớn hoặc cần đứng tên người nước ngoài. Câu hỏi có nên mua The Poet Residence sẽ dễ trả lời hơn khi đặt cạnh dòng tiền thực tế của anh/chị, chọn căn view biển ở tầng cao để giữ giá tốt nhất. Đọc thêm <a href="/noi-that-the-poet-residence/">nội thất The Poet Residence</a>.</p>
<p>Cần bảng hàng, căn còn trống và chính sách đang áp dụng của <a href="/du-an/the-poet-residence-da-nang/">The Poet Residence</a>, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: tài liệu chủ đầu tư Phúc Thanh An; bảng hàng tham khảo 11/2026; <a href="https://thuvienphapluat.vn/phap-luat-nha-dat/du-an-the-poet-residence-da-nang-gia-ban-hien-nay-bao-nhieu-8667.html">Thư viện Pháp luật</a>; <a href="https://www.centralcons.vn/?p=13782">Central (tổng thầu)</a>. Giá tham khảo, phối cảnh minh họa; cập nhật 11/2026.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Có nên mua The Poet Residence? 5 ưu, 4 nhược điểm 2026',
			'desc'      => 'Có nên mua The Poet Residence: cách biển Mỹ Khê 300 m, 263 căn đủ điều kiện bán, giá từ khoảng 4,94 tỷ; so sánh Capital Square, The Legend và cho thuê.',
			'points'    => array(
				'Có nên mua The Poet Residence – ưu điểm: đi bộ 300 m ra biển, pháp lý đủ điều kiện bán, tòa nhỏ 263 căn, hồ bơi trong nhà',
				'Cân nhắc: đất 2.009 m² ít sân vườn, đường Hồ Xuân Hương đông, không bán cho người nước ngoài',
				'Giá tham khảo: 1PN+1 khoảng 4,94 tỷ, 2PN khoảng 5,96 – 7,87 tỷ, 3PN khoảng 9,2 – 9,57 tỷ',
			),
			'faq'       => array(
				array( 'Có nên mua The Poet Residence để ở không?', 'Nên nếu anh/chị ưu tiên gần biển Mỹ Khê, tòa nhỏ yên tĩnh, pháp lý rõ; nhận nhà dự kiến năm 2027.' ),
				array( 'Có nên mua The Poet Residence để cho thuê?', 'Căn 1PN+1 khoảng 45,8 m² và 2PN view biển hợp cho thuê vì khu Mỹ Khê – Hồ Xuân Hương đông khách du lịch; nên tham khảo giá thuê thực tế các tòa cùng tuyến biển.' ),
				array( 'The Poet Residence so với Capital Square thế nào?', 'The Poet gần biển hơn, quy mô nhỏ; Capital Square ven sông Hàn, 14 tòa, nhiều tiện ích, căn 1PN có mức giá khởi điểm thấp hơn.' ),
				array( 'Giá The Poet Residence bao nhiêu?', 'Trước khi quyết định có nên mua The Poet Residence, tham khảo 11/2026 (gồm VAT): 1PN+1 khoảng 4,94 tỷ, 2PN khoảng 5,96 – 7,87 tỷ, 3PN góc khoảng 9,2 – 9,57 tỷ.' ),
			),
		),
		'sources'  => array( 'https://thuvienphapluat.vn/phap-luat-nha-dat/du-an-the-poet-residence-da-nang-gia-ban-hien-nay-bao-nhieu-8667.html', 'https://www.centralcons.vn/?p=13782' ),
	);

	/* ================= 8. Capital Square – Vị trí (29/11) ================= */
	$posts[] = array(
		'slug'     => 'vi-tri-capital-square-da-nang-ven-song-han',
		'title'    => 'Vị trí Capital Square Đà Nẵng: bờ Đông sông Hàn, giữa Trần Hưng Đạo – Ngô Quyền',
		'excerpt'  => 'Vị trí Capital Square Đà Nẵng: khu đất 61.368 m² giữa Trần Hưng Đạo – Ngô Quyền – Nguyễn Công Trứ (phường An Hải), liền kề Vincom Plaza, gần cầu Sông Hàn, cầu Rồng, biển Mỹ Khê. Phân tích kết nối và tòa nào hưởng lợi vị trí nhất.',
		'keyword'  => 'vị trí Capital Square Đà Nẵng',
		'keywords_extra' => array( 'Capital Square ở đâu', 'căn hộ ven sông Hàn An Hải', 'căn hộ bờ Đông sông Hàn' ),
		'project'  => 'capital-square-da-nang',
		'schedule' => '2026-11-29 15:30',
		'category' => 'Tin dự án',
		'tags'     => array( 'Capital Square Đà Nẵng', 'Vị trí', 'An Hải' ),
		'image'    => 'plugin:img/capital-square/capital-square-phoi-canh-ngay-ven-song-han.jpg',
		'image_alt' => 'Vị trí Capital Square Đà Nẵng bên bờ Đông sông Hàn (phối cảnh)',
		'content'  => <<<'HTML'
<p><strong>Vị trí Capital Square Đà Nẵng</strong> nằm ở bờ Đông sông Hàn, trên khu đất 61.368 m² giới hạn bởi ba trục Trần Hưng Đạo – Ngô Quyền – Nguyễn Công Trứ, phường An Hải (Sơn Trà cũ), liền kề Vincom Plaza. Đây là một trong số ít quỹ đất lớn còn lại ven sông Hàn. Bài viết phân tích vị trí Capital Square Đà Nẵng: kết nối, tiện ích xung quanh, tòa nào hưởng lợi nhiều nhất và điểm cần cân nhắc.</p>
<!--hh-featured-->
<h2>Vị trí Capital Square Đà Nẵng trên bản đồ</h2>
<table>
<tbody>
<tr><th>Phường</th><td>An Hải (An Hải Bắc, Sơn Trà cũ)</td></tr>
<tr><th>Ranh giới</th><td>Trần Hưng Đạo (ven sông Hàn) – Ngô Quyền – Nguyễn Công Trứ</td></tr>
<tr><th>Diện tích</th><td>61.368 m², mật độ xây dựng khoảng 40%</td></tr>
<tr><th>Quy mô</th><td>14 tòa 24 – 29 tầng, 3.391 căn hộ</td></tr>
<tr><th>Liền kề</th><td>Vincom Plaza Đà Nẵng</td></tr>
</tbody>
</table>
<!--hh-img:img/capital-square/capital-square-phoi-canh-ngay-ven-song-han.jpg|Vị trí Capital Square Đà Nẵng nhìn từ sông Hàn ban ngày (phối cảnh chủ đầu tư)-->
<h2>Vị trí Capital Square Đà Nẵng: khoảng cách tới các điểm chính</h2>
<table>
<thead><tr><th>Điểm đến</th><th>Khoảng cách / thời gian (tham khảo)</th></tr></thead>
<tbody>
<tr><td>Vincom Plaza, Grand Central Mall</td><td>Liền kề</td></tr>
<tr><td>Cầu Sông Hàn</td><td>Khoảng 300 m (từ tòa S4, theo chủ đầu tư)</td></tr>
<tr><td>Cầu Rồng</td><td>Khoảng 1 – 1,5 km tùy tòa</td></tr>
<tr><td>Biển Mỹ Khê</td><td>Khoảng 1,5 km, khoảng 5 phút di chuyển</td></tr>
<tr><td>Hội An</td><td>Khoảng 30 phút (theo chủ đầu tư)</td></tr>
</tbody>
</table>
<p>Qua cầu Sông Hàn là vào trung tâm Hải Châu; theo Ngô Quyền hoặc Nguyễn Công Trứ ra biển Mỹ Khê trong vài phút. Từ vị trí Capital Square Đà Nẵng, cư dân vừa gần khu hành chính, văn phòng bên Hải Châu, vừa gần bãi biển phía Sơn Trà.</p>
<h2>Trong tổ hợp: phố đi bộ, Con đường Ánh sáng</h2>
<p>Bên trong tổ hợp là trục Con đường Ánh sáng, phố đi bộ Park Boulevard, quảng trường nội khu, Grand Central Mall và công viên khoảng 2.000 m². Mật độ xây dựng khoảng 40% nên phần lớn mặt đất dành cho cảnh quan, bể bơi resort, sân chơi, sân thể thao. Tiện ích chi tiết quanh từng tòa xem bài <a href="/hudson-place-hay-broadway-place-capital-square/">Hudson Place hay Broadway Place</a>.</p>
<!--hh-img:img/capital-square/capital-square-tien-ich-pho-di-bo-noi-khu.jpg|Phố đi bộ nội khu – lợi thế vị trí Capital Square Đà Nẵng (phối cảnh)-->
<h2>Tòa nào hưởng lợi vị trí nhất?</h2>
<table>
<thead><tr><th>Nhóm tòa</th><th>Vị trí trong tổ hợp</th><th>Lợi thế</th></tr></thead>
<tbody>
<tr><td>Dãy mặt tiền Trần Hưng Đạo (VD tòa C3)</td><td>Hàng đầu sát sông</td><td>View sông Hàn rõ nhất</td></tr>
<tr><td>Hudson Place S4, Broadway Place S3</td><td>Góc phía Nam, giáp Nguyễn Công Trứ</td><td>Sát bể bơi resort, gần cầu Sông Hàn</td></tr>
<tr><td>Các tòa phía Ngô Quyền</td><td>Phía Đông tổ hợp</td><td>Gần trục ra biển Mỹ Khê</td></tr>
</tbody>
</table>
<p>Chi tiết tòa sát sông xem bài <a href="/du-an/capital-square-toa-c3/">tòa C3 Capital Square</a>; danh sách mã tòa xem <a href="/capital-square-da-nang-cac-toa-loai-can-gia/">các tòa Capital Square</a>.</p>
<h2>So với dự án lân cận cùng bờ Đông</h2>
<p>Cùng bờ Đông sông Hàn, <a href="/du-an/the-legend-da-nang/">The Legend Đà Nẵng</a> nằm ngay chân cầu Rồng với giá 1PN từ khoảng 7,65 tỷ; Capital Square có quy mô lớn hơn nhiều và mức giá khởi điểm thấp hơn (1PN từ khoảng 4,32 tỷ, tham khảo). Gần biển hơn có <a href="/du-an/the-poet-residence-da-nang/">The Poet Residence</a> trên Hồ Xuân Hương. Mỗi vị trí một lợi thế: Capital Square mạnh ở "đại đô thị ven sông" với tiện ích nội khu đầy đủ.</p>
<h2>Điểm cần cân nhắc về vị trí Capital Square Đà Nẵng</h2>
<p>Trần Hưng Đạo và Ngô Quyền là trục đông xe, đặc biệt mùa pháo hoa và cuối tuần; căn tầng thấp mặt đường lớn sẽ ồn hơn. Tổ hợp 3.391 căn, khi đủ cư dân sẽ đông đúc hơn các tòa đơn lẻ. Tiến độ các tòa khác nhau, nên căn ở tòa bàn giao sau có thể sống cạnh công trường một thời gian – xem bài <a href="/vay-mua-capital-square-da-nang-tra-gop-hang-thang/">vay mua Capital Square</a> để tính dòng tiền theo thời điểm nhận nhà.</p>
<h2>Nhận định của Hoàng Hiệp về vị trí Capital Square Đà Nẵng</h2>
<p>Vị trí Capital Square Đà Nẵng là lợi thế khó lặp lại: quỹ đất 6 ha ven sông Hàn, giữa trung tâm thương mại và biển. Báo <a href="https://tuoitre.vn/1-237-can-ho-tai-14-toa-nha-cao-tang-ben-song-han-du-dieu-kien-duoc-ban-20260214144050977.htm">Tuổi Trẻ</a> gọi đây là cụm 14 tòa nhà cao tầng bên sông Hàn. Với người mua, Hiệp khuyên chọn tòa theo ưu tiên: view sông chọn dãy Trần Hưng Đạo, tiện ích chọn S3/S4, gần biển chọn phía Ngô Quyền.</p>
<p>Cần bản đồ vị trí từng tòa, bảng giá và chính sách của <a href="/du-an/capital-square-da-nang/">Capital Square Đà Nẵng</a>, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: tài liệu chủ đầu tư; <a href="https://www.capital-square.vn/">Capital Square (trang dự án)</a>; <a href="https://tuoitre.vn/1-237-can-ho-tai-14-toa-nha-cao-tang-ben-song-han-du-dieu-kien-duoc-ban-20260214144050977.htm">Tuổi Trẻ</a>; <a href="https://vietnammoi.vn/delta-trung-thau-to-hop-can-ho-capital-square-2-3-o-da-nang-20263187387819.htm">Vietnammoi</a>. Khoảng cách ước tính, phối cảnh minh họa; cập nhật 11/2026.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Vị trí Capital Square Đà Nẵng: 61.368 m² ven sông Hàn',
			'desc'      => 'Vị trí Capital Square Đà Nẵng: 61.368 m² giữa Trần Hưng Đạo – Ngô Quyền – Nguyễn Công Trứ, liền kề Vincom, gần cầu Sông Hàn, cầu Rồng, biển Mỹ Khê.',
			'points'    => array(
				'Vị trí Capital Square Đà Nẵng: khu đất 61.368 m² bờ Đông sông Hàn, phường An Hải, mật độ xây dựng khoảng 40%',
				'Liền kề Vincom Plaza; cầu Sông Hàn khoảng 300 m (tòa S4), cầu Rồng 1 – 1,5 km, biển Mỹ Khê khoảng 1,5 km',
				'Dãy Trần Hưng Đạo view sông rõ nhất; S3, S4 sát bể bơi resort',
			),
			'faq'       => array(
				array( 'Capital Square Đà Nẵng ở đâu?', 'Tại phường An Hải (Sơn Trà cũ), khu đất giữa Trần Hưng Đạo – Ngô Quyền – Nguyễn Công Trứ, bờ Đông sông Hàn, liền kề Vincom Plaza.' ),
				array( 'Từ Capital Square ra biển Mỹ Khê bao xa?', 'Khoảng 1,5 km, khoảng 5 phút di chuyển theo chủ đầu tư.' ),
				array( 'Tòa nào có vị trí Capital Square Đà Nẵng đẹp nhất?', 'Dãy mặt tiền Trần Hưng Đạo như tòa C3 nhìn sông Hàn rõ nhất; Hudson Place S4 và Broadway Place S3 sát bể bơi resort.' ),
				array( 'Vị trí Capital Square Đà Nẵng có nhược điểm gì?', 'Trục Trần Hưng Đạo, Ngô Quyền đông xe mùa lễ hội; tổ hợp lớn nên đông cư dân; các tòa bàn giao lệch thời gian nhau.' ),
			),
		),
		'sources'  => array( 'https://www.capital-square.vn/', 'https://tuoitre.vn/1-237-can-ho-tai-14-toa-nha-cao-tang-ben-song-han-du-dieu-kien-duoc-ban-20260214144050977.htm', 'https://vietnammoi.vn/delta-trung-thau-to-hop-can-ho-capital-square-2-3-o-da-nang-20263187387819.htm' ),
	);

	return $posts;
}
