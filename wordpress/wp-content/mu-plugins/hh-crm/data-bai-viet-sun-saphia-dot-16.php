<?php
/**
 * Sun Saphia Residence đợt 16 – 12 bài, 10/12 – 13/12/2026: đi Huế, siêu thị, chi phí sinh hoạt, đầu tư công 2027,
 * Ironman, mùa tắm biển, xe buýt, đi Tam Kỳ, hồ bơi, so với nhà phố cho thuê, đi ga Đà Nẵng, tăng trưởng Đà Nẵng.
 * Mỗi bài dẫn về trang dự án và các bài đã đăng trước đó.
 * Không nạp trong plugin – xuất vào wordpress/tu-dong/ bằng scripts/xuat-bai-tu-dong.php để web tự đăng.
 * Thông tin dự án theo tài liệu chủ đầu tư và các bài đã đăng; số liệu khác theo báo chí, cổng Chính phủ nêu trong bài
 * (tra cứu 09/12/2026). Bài không nêu bảng giá.
 * Ba bài có một liên kết tham khảo tới cẩm nang danangstay.com.vn (đi Huế, chi phí sinh hoạt, mùa tắm biển).
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'hh_news_posts', 'hh_posts_sun_saphia_dot_16' );
function hh_posts_sun_saphia_dot_16( $posts ) {
	$saphia = '<a href="/du-an/sun-saphia-residence/">Sun Saphia Residence</a>';

	/* ---------------- 10/12 11:30 – Đi Huế ---------------- */
	$posts[] = array(
		'slug'     => 'sun-saphia-residence-di-hue',
		'title'    => 'Sun Saphia Residence đi Huế: khoảng 100 km qua hầm Hải Vân, đi đèo hay đi tàu di sản và lịch trình một ngày',
		'excerpt'  => 'Sun Saphia Residence đi Huế khoảng 100 km, 2 – 2,5 tiếng đường bộ. So sánh đi hầm Hải Vân, vượt đèo và tàu Hành trình kết nối di sản, ưu đãi 50% vé di tích đến hết 2026 và lịch trình gợi ý.',
		'keyword'  => 'Sun Saphia Residence đi Huế',
		'keywords_extra' => array( 'Đà Nẵng đi Huế', 'hầm Hải Vân', 'tàu kết nối di sản miền Trung' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-12-10 11:30',
		'category' => 'Vị trí – tiện ích',
		'tags'     => array( 'Sun Saphia Residence', 'Du lịch Huế', 'Giao thông' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-cdt-hoang-hon-bien-tren-cao.jpg',
		'image_alt' => 'Sun Saphia Residence đi Huế – tòa tháp ven biển Sơn Thủy lúc hoàng hôn (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p>Khách thuê dài ngày hay hỏi: ở biển Sơn Thủy thì <strong>Sun Saphia Residence đi Huế</strong> mất bao lâu, nên chui hầm hay vượt đèo, có đi tàu được không? Huế nằm cách Đà Nẵng khoảng 100 km về phía bắc, nên một chuyến trong ngày hoàn toàn khả thi nếu chọn đúng tuyến và xuất phát sớm. Bài này gom các con số đã được báo chí công bố và một lịch trình mẫu cho người ở, khách lưu trú.</p>
<!--hh-featured-->
<h2>Sun Saphia Residence đi Huế: quãng đường và thời gian tham khảo</h2>
<p>Cẩm nang <a href="https://danangstay.com.vn/vi/mot-ngay-di-hue-qua-deo-hai-van-vi/">một ngày đi Huế qua đèo Hải Vân của DanangStay</a> ước tính đường bộ Đà Nẵng – Huế mất chừng 2 đến 2,5 tiếng, còn trọn một ngày tham quan nên dành 10 – 12 giờ. Từ khu Sơn Thủy, xe đi dọc trục biển Võ Nguyên Giáp lên phía bắc, qua cầu Thuận Phước rồi theo Nguyễn Tất Thành về phía Liên Chiểu trước khi vào hầm hoặc lên đèo. Vì phải đi xuyên nội thành, thời gian Sun Saphia Residence đi Huế thực tế còn tùy giờ cao điểm.</p>
<table>
<thead><tr><th>Cách đi</th><th>Ưu điểm</th><th>Lưu ý</th></tr></thead>
<tbody>
<tr><td>Ô tô riêng có tài xế</td><td>Linh hoạt dừng chụp ảnh, đi đèo được</td><td>Nên khởi hành trước 7 giờ sáng</td></tr>
<tr><td>Tàu hỏa dọc biển</td><td>Ngắm biển, không lo say xe</td><td>Khoảng 2,5 – 3 tiếng, phải ra ga Đà Nẵng</td></tr>
<tr><td>Xe máy</td><td>Tự do lịch trình</td><td>Chỉ hợp người đã quen đường đèo</td></tr>
</tbody>
</table>
<h2>Đi hầm Hải Vân hay vượt đèo?</h2>
<p>Hầm là lựa chọn nhanh nhất. Theo <a href="https://tuoitre.vn/20-nam-ham-xuyen-nui-hai-van-nho-ve-khoanh-khac-vo-oa-hanh-phuc-20250603085450684.htm">Tuổi Trẻ</a>, hầm Hải Vân khánh thành ngày 5/6/2005, dài 6.280 m, rộng 11,9 m. Theo <a href="https://vnexpress.net/khanh-thanh-ham-duong-bo-hai-van-2-4219253.html">VnExpress</a>, hầm Hải Vân 2 khánh thành ngày 11/1/2021, dài 6,2 km, cả tuyến kèm đường dẫn 12,4 km, được gọi là hầm đường bộ dài nhất Đông Nam Á. Có hai ống hầm song song, chuyến Sun Saphia Residence đi Huế bằng ô tô qua núi nhanh và ổn định hơn nhiều so với trước.</p>
<p>Đèo Hải Vân dài và nhiều khúc cua hơn nhưng là cung đường đẹp. DanangStay gợi ý đi đèo một chiều để dừng ở Hải Vân Quan, ngắm đầm Lăng Cô và làng chài, rồi chiều về đi hầm cho kịp bữa tối ở Đà Nẵng. Đây cũng là cách nhiều tài xế chọn khi chở khách từ Sun Saphia Residence đi Huế trong ngày.</p>
<!--hh-img:img/sun-saphia/sun-saphia-cdt-toa-thap-ngay.jpg|Sun Saphia Residence đi Huế – điểm xuất phát bên biển Sơn Thủy, theo trục Võ Nguyên Giáp lên phía bắc (phối cảnh chủ đầu tư)-->
<h2>Sun Saphia Residence đi Huế bằng tàu di sản</h2>
<p>Theo <a href="https://baochinhphu.vn/khoac-ao-moi-cho-doan-tau-hanh-trinh-ket-noi-di-san-mien-trung-102260326102640599.htm">Báo Chính phủ</a> (26/3/2026), đoàn tàu Hành trình kết nối di sản miền Trung giữa Huế và Đà Nẵng sau 2 năm vận hành đã chạy hơn 2.800 chuyến, phục vụ hơn 440.000 lượt khách. Tàu chạy qua đèo Hải Vân sát biển, hợp gia đình có người lớn tuổi hoặc trẻ nhỏ dễ say xe.</p>
<p>Theo <a href="https://vnexpress.net/hue-giam-50-ve-tham-quan-5-diem-di-tich-cho-khach-di-tau-di-san-5140121.html">VnExpress</a> (3/11/2026), từ 3/11 đến hết năm 2026, khách có vé tàu hợp lệ được giảm 50% phí tham quan Đại Nội Huế, Bảo tàng Cổ vật Cung đình Huế và lăng Thiệu Trị, Dục Đức, Đồng Khánh, áp dụng trong 7 ngày kể từ ngày đi tàu. Giá vé người lớn vào Đại Nội là 200.000 đồng, nên khoản giảm này đáng kể với nhóm đông người. Muốn đi tàu, khách ở Sun Saphia Residence đi Huế cần ra ga Đà Nẵng trên đường Hải Phòng (Thanh Khê) – cách di chuyển vào trung tâm đã có ở bài <a href="/sun-saphia-residence-di-trung-tam-da-nang/">Sun Saphia Residence đi trung tâm Đà Nẵng</a>.</p>
<h2>Lịch trình Sun Saphia Residence đi Huế trong một ngày</h2>
<ul>
<li><strong>Trước 7 giờ:</strong> rời tòa nhà, theo trục biển lên phía bắc để tránh giờ cao điểm.</li>
<li><strong>Buổi sáng:</strong> nếu đi đèo, dừng Hải Vân Quan và ngắm đầm Lăng Cô.</li>
<li><strong>Trưa:</strong> bún bò Huế, bánh bèo, bánh nậm.</li>
<li><strong>Chiều:</strong> Đại Nội (dành khoảng 2 giờ), chùa Thiên Mụ bên sông Hương, một lăng vua như Tự Đức hoặc Khải Định.</li>
<li><strong>Chiều tối:</strong> về bằng hầm Hải Vân cho nhanh.</li>
</ul>
<p>Muốn đi chậm hơn, có thể nghỉ một đêm ở Huế rồi về bằng tàu buổi sáng. Với khách lưu trú ngắn ngày, Huế cùng Hội An và Mỹ Sơn tạo thành ba chuyến đi trong ngày quanh căn hộ – xem thêm bài <a href="/sun-saphia-residence-di-hoi-an-bao-xa/">Sun Saphia Residence đi Hội An</a> và <a href="/sun-saphia-residence-di-my-son/">Sun Saphia Residence đi Mỹ Sơn</a>.</p>
<h2>Ý nghĩa với chủ căn cho thuê</h2>
<p>Khách thuê dài ngày, nhất là khách quốc tế và gia đình, thường lên kế hoạch ít nhất một chuyến Huế. Chủ căn có thể đặt sẵn trong sổ tay căn hộ: số tổng đài xe, giờ tàu tham khảo, gợi ý đi đèo một chiều và lưu ý mùa mưa từ tháng 9 đến tháng 12 nên ưu tiên đi hầm. Sun Saphia Residence đi Huế thuận tiện là một điểm cộng nhỏ khi khách so sánh nơi ở giữa các khu biển.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Khi khách thuê hỏi Hiệp nên đi Huế kiểu nào, Hiệp thường khuyên chọn xe riêng vượt đèo buổi sáng rồi về bằng hầm Hải Vân 2, còn gia đình có trẻ nhỏ thì đi tàu để hưởng luôn ưu đãi 50% vé Đại Nội đến hết năm 2026. Vị trí ven biển phía nam không làm chuyến Sun Saphia Residence đi Huế khó hơn nhiều, vì trục Võ Nguyên Giáp – Nguyễn Tất Thành chạy thẳng lên Hải Vân.</p>
<p>Cần tư vấn căn hộ ven biển tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: Tuổi Trẻ (hầm Hải Vân), VnExpress (hầm Hải Vân 2; ưu đãi vé di tích Huế 3/11/2026), Báo Chính phủ (tàu di sản 26/3/2026); cẩm nang DanangStay (tham khảo quãng đường, lịch trình); thông tin dự án theo tài liệu chủ đầu tư. Thời gian di chuyển là ước tính, thay đổi theo giao thông và thời tiết.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Sun Saphia Residence đi Huế: 100 km, hầm hay đèo 2026',
			'desc'      => 'Sun Saphia Residence đi Huế khoảng 100 km: đi hầm Hải Vân, vượt đèo hay tàu di sản, ưu đãi 50% vé Đại Nội đến hết 2026 và lịch trình một ngày gợi ý.',
			'points'    => array(
				'Sun Saphia Residence đi Huế khoảng 100 km, đường bộ chừng 2 – 2,5 tiếng tùy giao thông',
				'Hầm Hải Vân 2 dài 6,2 km, khánh thành 11/1/2021; hầm Hải Vân 1 dài 6.280 m',
				'Khách đi tàu di sản được giảm 50% phí tham quan Đại Nội và 4 điểm di tích từ 3/11 đến hết năm 2026',
			),
			'faq'       => array(
				array( 'Sun Saphia Residence đi Huế mất bao lâu?', 'Khoảng 2 – 2,5 tiếng đường bộ cho quãng đường khoảng 100 km; giờ cao điểm trong nội thành có thể lâu hơn.' ),
				array( 'Nên đi hầm Hải Vân hay vượt đèo?', 'Hầm nhanh và ổn định hơn; đèo đẹp hơn. Có thể đi đèo một chiều để ngắm cảnh, chiều về đi hầm.' ),
				array( 'Sun Saphia Residence đi Huế bằng tàu được không?', 'Được. Khách ra ga Đà Nẵng đi tàu Hành trình kết nối di sản miền Trung; vé tàu hợp lệ được giảm 50% phí tham quan Đại Nội và 4 điểm di tích đến hết năm 2026.' ),
			),
		),
		'sources'  => array(
			'https://tuoitre.vn/20-nam-ham-xuyen-nui-hai-van-nho-ve-khoanh-khac-vo-oa-hanh-phuc-20250603085450684.htm',
			'https://vnexpress.net/khanh-thanh-ham-duong-bo-hai-van-2-4219253.html',
			'https://vnexpress.net/hue-giam-50-ve-tham-quan-5-diem-di-tich-cho-khach-di-tau-di-san-5140121.html',
			'https://baochinhphu.vn/khoac-ao-moi-cho-doan-tau-hanh-trinh-ket-noi-di-san-mien-trung-102260326102640599.htm',
		),
	);

	/* ---------------- 10/12 16:30 – Siêu thị ---------------- */
	$posts[] = array(
		'slug'     => 'sieu-thi-gan-sun-saphia-residence',
		'title'    => 'Siêu thị gần Sun Saphia Residence: AEON Mall Thanh Khê 30.000 m², Lotte Mart, AEON Mall Hòa Xuân sắp tới và chợ quanh khu Sơn Thủy',
		'excerpt'  => 'Siêu thị gần Sun Saphia Residence: AEON Mall Đà Nẵng Thanh Khê khai trương 3/7/2026 với khoảng 30.000 m² sàn thương mại, Lotte Mart, dự án AEON Mall Hòa Xuân hơn 4.381 tỷ đồng và khối đế thương mại trong tòa nhà.',
		'keyword'  => 'siêu thị gần Sun Saphia Residence',
		'keywords_extra' => array( 'siêu thị Đà Nẵng', 'AEON Mall Đà Nẵng', 'trung tâm thương mại Đà Nẵng' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-12-10 16:30',
		'category' => 'Vị trí – tiện ích',
		'tags'     => array( 'Sun Saphia Residence', 'Siêu thị', 'Mua sắm' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-cdt-khoi-de-pho-bien.jpg',
		'image_alt' => 'Siêu thị gần Sun Saphia Residence – khối đế thương mại phố biển (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p>Với người ở lâu và khách thuê dài ngày, <strong>siêu thị gần Sun Saphia Residence</strong> là câu hỏi thực tế không kém view biển: mua đồ ăn tươi ở đâu, cuối tuần đi trung tâm thương mại nào, bao giờ có mall lớn ở phía nam thành phố. Năm 2026, bản đồ mua sắm Đà Nẵng thay đổi khá nhiều với một trung tâm thương mại mới khai trương và một dự án lớn đang chuẩn bị khởi công.</p>
<!--hh-featured-->
<h2>Siêu thị gần Sun Saphia Residence: bức tranh năm 2026</h2>
<p>Để hình dung siêu thị gần Sun Saphia Residence, cần nhớ dự án nằm ở nút Võ Nguyên Giáp – Nguyễn Đức Thuận – Trường Sa, khu Sơn Thủy, phường Ngũ Hành Sơn. Quanh dự án chủ yếu là resort, khách sạn và dải công viên ven biển nên các siêu thị lớn đều nằm ở khu trung tâm hoặc phía tây. Theo tài liệu chủ đầu tư, tòa tháp 30 tầng có khối đế thương mại – nơi dự kiến bố trí các cửa hàng phục vụ nhu cầu hằng ngày của 782 căn hộ, nhưng danh sách thương hiệu chưa được công bố.</p>
<table>
<thead><tr><th>Siêu thị gần Sun Saphia Residence</th><th>Thông tin chính</th><th>Hợp với nhu cầu</th></tr></thead>
<tbody>
<tr><td>AEON Mall Đà Nẵng Thanh Khê</td><td>Khai trương 3/7/2026, khoảng 30.000 m² sàn thương mại, siêu thị 3.100 m²</td><td>Mua sắm cuối tuần, thương hiệu mới về miền Trung</td></tr>
<tr><td>Lotte Mart</td><td>Khoảng 24.000 m² sàn thương mại</td><td>Mua sắm tổng hợp ở khu trung tâm</td></tr>
<tr><td>AEON Mall Hòa Xuân (dự án)</td><td>Hơn 4.381 tỷ đồng, đất 101.800 m², dự kiến khởi công 11/2026</td><td>Phía nam thành phố, trong tương lai</td></tr>
<tr><td>Khối đế Sun Saphia Residence</td><td>Khối thương mại dưới tòa tháp theo tài liệu chủ đầu tư</td><td>Nhu cầu hằng ngày, sau bàn giao</td></tr>
</tbody>
</table>
<h2>AEON Mall Đà Nẵng Thanh Khê – lớn nhất thành phố hiện nay</h2>
<p>Theo <a href="https://vnexpress.net/trung-tam-thuong-mai-lon-nhat-da-nang-di-vao-van-hanh-5092993.html">VnExpress</a>, AEON Mall Đà Nẵng Thanh Khê khai trương sáng 3/7/2026, là trung tâm thứ 8 của tập đoàn Nhật tại Việt Nam, nằm trên 4 tầng khối đế với khoảng 30.000 m² sàn thương mại. Đây hiện là trung tâm thương mại lớn nhất Đà Nẵng, vượt Lotte Mart (24.000 m²). Trung tâm có khoảng 54 cửa hàng, gần một nửa lần đầu có mặt ở miền Trung, siêu thị rộng 3.100 m² ưu tiên hàng tươi sống và hàng Việt, tạo khoảng 1.700 việc làm.</p>
<p>Với người ở khu biển phía nam, đây là điểm mua sắm cuối tuần hơn là chợ hằng ngày, vì phải đi qua khu trung tâm. Khách thuê là chuyên gia, gia đình nước ngoài thường chọn siêu thị gần Sun Saphia Residence theo tiêu chí hàng nhập khẩu và chỗ đỗ xe rộng – hai điểm mạnh của mall mới.</p>
<!--hh-img:img/sun-saphia/sun-saphia-cdt-ven-bien-son-thuy-ho-nuoc.jpg|Siêu thị gần Sun Saphia Residence – khu ven biển Sơn Thủy chủ yếu là công viên, resort (phối cảnh chủ đầu tư)-->
<h2>AEON Mall Hòa Xuân – siêu thị lớn phía nam trong tương lai</h2>
<p>Theo <a href="https://cafeland.vn/tin-tuc/he-lo-moc-khoi-cong-aeon-mall-hon-4300-ty-tai-da-nang-155717.html">CafeLand</a> (9/10/2026), dự án AEON Mall Đà Nẵng Hòa Xuân có tổng vốn hơn 4.381 tỷ đồng (khoảng 192,5 triệu USD), trên khu đất 101.800 m², tổng diện tích sàn khoảng 126.740 m², dự kiến khởi công trong tháng 11/2026. VnExpress cho biết quy mô dự án này khoảng 3,5 lần trung tâm Thanh Khê. Khi hoàn thành, đây sẽ là lựa chọn siêu thị gần Sun Saphia Residence ở phía nam, nhưng hiện chưa có mốc khai trương chính thức.</p>
<p>Quy hoạch khu Hòa Xuân gắn với AEON Mall đã được phân tích ở bài <a href="/cong-bo-quy-hoach-chung-2050-aeon-mall-hoa-xuan/">công bố quy hoạch chung 2050 và AEON Mall Hòa Xuân</a>. Người mua nên coi đây là tiện ích tương lai, không tính vào giá trị hiện tại của căn hộ.</p>
<h2>Đi chợ hằng ngày và mua đồ ăn tươi</h2>
<p>Ngoài siêu thị gần Sun Saphia Residence, nhu cầu hằng ngày như rau, cá, hải sản thường được đáp ứng ở các chợ dân sinh và cửa hàng tiện lợi trong khu dân cư Ngũ Hành Sơn, hoặc chợ Hàn ở trung tâm cho những buổi mua sắm lớn – xem bài <a href="/sun-saphia-residence-di-cho-han/">Sun Saphia Residence đi chợ Hàn</a>. Quán ăn, cà phê quanh dự án đã có ở bài <a href="/an-uong-quanh-sun-saphia-residence/">ăn uống quanh Sun Saphia Residence</a>.</p>
<ul>
<li><strong>Mua tuần:</strong> siêu thị gần Sun Saphia Residence quy mô lớn đều ở trung tâm, đi ô tô hoặc taxi công nghệ.</li>
<li><strong>Mua hằng ngày:</strong> cửa hàng tiện lợi, chợ khu dân cư.</li>
<li><strong>Giao hàng:</strong> các siêu thị lớn đều có kênh bán trực tuyến – tiện cho căn studio không có nhiều chỗ chứa đồ.</li>
</ul>
<h2>Ý nghĩa với người mua và chủ căn cho thuê</h2>
<p>Siêu thị gần Sun Saphia Residence chưa phải thế mạnh nổi bật như bãi biển ngay trước mặt, nhưng khoảng trống đó dự kiến được bù dần bằng khối đế thương mại của tòa nhà và AEON Mall Hòa Xuân. Với chủ căn cho thuê, nên ghi rõ trong mô tả căn hộ siêu thị gần nhất, cách đặt giao hàng và cửa hàng tiện lợi trong khu – khách nước ngoài đánh giá cao chi tiết này.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Hiệp thấy khách gia đình hỏi về siêu thị gần Sun Saphia Residence nhiều hơn khách đầu tư studio. Với nhóm này, Hiệp thường nói thẳng: hiện đi siêu thị lớn phải vào trung tâm, nhưng AEON Mall Hòa Xuân hơn 4.381 tỷ đồng và khối đế thương mại sẽ thay đổi điều đó trong vài năm tới, gần với thời điểm bàn giao dự kiến tháng 11/2028.</p>
<p>Cần tư vấn chọn căn để ở tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: VnExpress (AEON Mall Đà Nẵng Thanh Khê, 3/7/2026), CafeLand (AEON Mall Hòa Xuân, 9/10/2026); thông tin dự án theo tài liệu chủ đầu tư. Mốc khởi công, khai trương dự án mới có thể thay đổi.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Siêu thị gần Sun Saphia Residence: AEON Mall 30.000 m²',
			'desc'      => 'Siêu thị gần Sun Saphia Residence: AEON Mall Thanh Khê khai trương 3/7/2026, Lotte Mart, dự án AEON Mall Hòa Xuân hơn 4.381 tỷ đồng và khối đế thương mại.',
			'points'    => array(
				'Siêu thị gần Sun Saphia Residence quy mô lớn hiện nằm ở khu trung tâm: AEON Mall Thanh Khê, Lotte Mart',
				'AEON Mall Đà Nẵng Thanh Khê khai trương 3/7/2026, khoảng 30.000 m² sàn thương mại, siêu thị 3.100 m²',
				'AEON Mall Hòa Xuân hơn 4.381 tỷ đồng, đất 101.800 m², dự kiến khởi công tháng 11/2026',
			),
			'faq'       => array(
				array( 'Siêu thị gần Sun Saphia Residence lớn nhất là siêu thị nào?', 'Hiện là AEON Mall Đà Nẵng Thanh Khê (khai trương 3/7/2026, khoảng 30.000 m² sàn thương mại) và Lotte Mart, đều ở khu trung tâm.' ),
				array( 'Sun Saphia Residence có siêu thị trong tòa nhà không?', 'Theo tài liệu chủ đầu tư, tòa tháp có khối đế thương mại; danh sách cửa hàng cụ thể chưa được công bố.' ),
				array( 'Bao giờ có siêu thị gần Sun Saphia Residence ở phía nam?', 'Dự án AEON Mall Hòa Xuân dự kiến khởi công tháng 11/2026 theo CafeLand; chưa có mốc khai trương chính thức.' ),
			),
		),
		'sources'  => array(
			'https://vnexpress.net/trung-tam-thuong-mai-lon-nhat-da-nang-di-vao-van-hanh-5092993.html',
			'https://cafeland.vn/tin-tuc/he-lo-moc-khoi-cong-aeon-mall-hon-4300-ty-tai-da-nang-155717.html',
		),
	);

	/* ---------------- 10/12 18:30 – Chi phí sinh hoạt ---------------- */
	$posts[] = array(
		'slug'     => 'chi-phi-sinh-hoat-o-sun-saphia-residence',
		'title'    => 'Chi phí sinh hoạt ở Sun Saphia Residence: tiền điện từ 1.901 đồng/kWh, nước 4.550 đồng/m³, ăn uống và cách lập ngân sách tháng',
		'excerpt'  => 'Chi phí sinh hoạt ở Sun Saphia Residence gồm tiền điện theo biểu giá từ 1/11/2026, tiền nước DAWACO, phí quản lý, ăn uống, đi lại. Bảng ví dụ một tháng cho studio và căn 2PN, số liệu tham khảo từ báo chí.',
		'keyword'  => 'chi phí sinh hoạt ở Sun Saphia Residence',
		'keywords_extra' => array( 'chi phí sinh hoạt Đà Nẵng', 'giá điện nước Đà Nẵng 2026' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-12-10 18:30',
		'category' => 'Kinh nghiệm mua nhà',
		'tags'     => array( 'Sun Saphia Residence', 'Chi phí sinh hoạt', 'Kinh nghiệm' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-view-tang-5-phong-khach-bien.jpg',
		'image_alt' => 'Chi phí sinh hoạt ở Sun Saphia Residence – phòng khách căn hộ nhìn biển',
		'content'  => <<<HTML
<p>Trước khi chuyển về sống hoặc cho khách thuê dài hạn, nhiều người muốn biết <strong>chi phí sinh hoạt ở Sun Saphia Residence</strong> mỗi tháng khoảng bao nhiêu. Câu trả lời phụ thuộc diện tích căn, số người ở và thói quen dùng điều hòa, nhưng các khoản chính đều có biểu giá công khai. Bài này gom các con số mới nhất và một bảng ví dụ để tự điền.</p>
<!--hh-featured-->
<h2>Chi phí sinh hoạt ở Sun Saphia Residence gồm những khoản nào?</h2>
<ul>
<li><strong>Tiền điện:</strong> tính theo biểu giá bậc thang hoặc giá riêng nếu căn đăng ký cho thuê lưu trú.</li>
<li><strong>Tiền nước:</strong> theo biểu giá của Công ty CP Cấp nước Đà Nẵng (DAWACO).</li>
<li><strong>Phí quản lý:</strong> tính theo m² thông thủy mỗi tháng, mức cụ thể chờ ban quản lý công bố khi bàn giao.</li>
<li><strong>Internet, truyền hình:</strong> theo gói nhà mạng.</li>
<li><strong>Ăn uống, đi lại:</strong> phụ thuộc lối sống – khoản biến động nhất.</li>
</ul>
<h2>Tiền điện: biểu giá từ 1/11/2026</h2>
<p>Theo <a href="https://baochinhphu.vn/chi-tiet-bieu-gia-ban-le-dien-moi-ap-dung-tu-ngay-1-11-2026-102261104104434646.htm">Báo Chính phủ</a>, biểu giá điện sinh hoạt áp dụng từ 1/11/2026 có 5 bậc: 100 kWh đầu 1.901 đồng/kWh; 101 – 200 kWh 2.289 đồng; 201 – 400 kWh 2.894 đồng; 401 – 700 kWh 3.456 đồng; từ 701 kWh trở lên 3.844 đồng. Ví dụ một studio dùng 200 kWh/tháng: 100 × 1.901 + 100 × 2.289 = khoảng 419.000 đồng, chưa gồm VAT.</p>
<p>Căn đăng ký kinh doanh lưu trú có thể áp nhóm giá khác – bài <a href="/tien-dien-can-ho-sun-saphia-residence/">tiền điện căn hộ Sun Saphia Residence</a> đã phân tích từng trường hợp. Điện là khoản quyết định chi phí sinh hoạt ở Sun Saphia Residence vào mùa nóng tháng 6 – 8, khi điều hòa chạy nhiều.</p>
<h2>Tiền nước trong chi phí sinh hoạt ở Sun Saphia Residence</h2>
<p>Theo <a href="https://thanhnien.vn/gia-nuoc-sach-o-da-nang-chenh-lech-gan-gap-doi-sau-sap-nhap-185261023134949707.htm">Thanh Niên</a> (23/10/2026), khu vực Đà Nẵng cũ vẫn áp biểu giá nước sinh hoạt từ 1/1/2025: 1 – 10 m³ là 4.550 đồng/m³, 11 – 30 m³ là 5.460 đồng/m³, từ 31 m³ là 6.810 đồng/m³. Một hộ hai người dùng 10 m³/tháng trả khoảng 45.500 đồng theo đơn giá này. So với điện, nước chỉ chiếm phần nhỏ trong chi phí sinh hoạt ở Sun Saphia Residence.</p>
<!--hh-img:img/sun-saphia/sun-saphia-view-tang-15-studio-san-bay-thanh-pho.jpg|Chi phí sinh hoạt ở Sun Saphia Residence – studio tầng trung nhìn về thành phố (ảnh view từ tài liệu chủ đầu tư)-->
<h2>Ăn uống, đi lại và mặt bằng giá Đà Nẵng</h2>
<p>Theo <a href="https://tuoitre.vn/da-nang-gia-bat-dong-san-keo-gia-ca-sinh-hoat-tang-luong-duoi-10-trieu-ngay-cang-kho-song-20260411081811973.htm">Tuổi Trẻ</a> (11/4/2026), giá thuê nhà ở Đà Nẵng tăng 2,03% trong tháng 3/2026 theo Thống kê Đà Nẵng; một suất ăn sáng bình dân phổ biến 15.000 – 20.000 đồng, quán 5.000 đồng gần như không còn. Mức thu nhập phổ biến của người lao động khoảng 7 – 12 triệu đồng/tháng.</p>
<p>Cẩm nang <a href="https://danangstay.com.vn/vi/mot-chuyen-di-da-nang-ton-bao-nhieu-vi/">chi phí một chuyến đi Đà Nẵng của DanangStay</a> ghi một tô mì Quảng khoảng 30.000 – 60.000 đồng, cà phê vỉa hè 15.000 – 30.000 đồng, còn cà phê quán đẹp 40.000 – 70.000 đồng. Khu biển Sơn Thủy nhiều nhà hàng phục vụ khách du lịch nên giá có thể nhỉnh hơn khu dân cư; xem gợi ý quán ở bài <a href="/an-uong-quanh-sun-saphia-residence/">ăn uống quanh Sun Saphia Residence</a>.</p>
<h2>Bảng ví dụ chi phí sinh hoạt ở Sun Saphia Residence một tháng</h2>
<table>
<thead><tr><th>Khoản</th><th>Studio 1 – 2 người (giả định)</th><th>Căn 2PN gia đình 4 người (giả định)</th></tr></thead>
<tbody>
<tr><td>Điện</td><td>200 kWh – khoảng 419.000 đồng chưa VAT</td><td>400 kWh – khoảng 998.000 đồng chưa VAT</td></tr>
<tr><td>Nước</td><td>10 m³ – khoảng 45.500 đồng</td><td>20 m³ – khoảng 100.100 đồng</td></tr>
<tr><td>Phí quản lý</td><td colspan="2">Theo m² thông thủy, chờ công bố khi bàn giao</td></tr>
<tr><td>Ăn uống, đi lại</td><td colspan="2">Tự điền theo lối sống</td></tr>
</tbody>
</table>
<p>Số kWh và m³ trong bảng là giả định để minh họa cách tính; tiền điện căn 2PN được cộng đủ 4 bậc đầu theo biểu giá trên (100 × 1.901 + 100 × 2.289 + 200 × 2.894). Khi tính chi phí sinh hoạt ở Sun Saphia Residence cho khách thuê, nên ghi rõ trong hợp đồng ai trả điện nước – xem bài <a href="/cho-thue-dai-han-sun-saphia-residence/">cho thuê dài hạn Sun Saphia Residence</a>.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Hiệp hay gặp khách tính tiền thuê mà quên tiền điện mùa hè: với căn 2PN chạy điều hòa nhiều, riêng bậc 3 đã là 2.894 đồng/kWh. Chi phí sinh hoạt ở Sun Saphia Residence không cao so với mặt bằng ven biển, nhưng nên lập ngân sách theo mùa thay vì lấy một con số trung bình cho cả năm.</p>
<p>Cần tư vấn chọn căn để ở hoặc cho thuê tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: Báo Chính phủ (biểu giá điện từ 1/11/2026), Thanh Niên (giá nước Đà Nẵng, 23/10/2026), Tuổi Trẻ (giá sinh hoạt Đà Nẵng, 11/4/2026); cẩm nang DanangStay (tham khảo giá ăn uống); thông tin dự án theo tài liệu chủ đầu tư. Bảng ví dụ dùng số liệu giả định, chưa gồm thuế phí.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Chi phí sinh hoạt ở Sun Saphia Residence: điện nước 2026',
			'desc'      => 'Chi phí sinh hoạt ở Sun Saphia Residence: điện từ 1.901 đồng/kWh theo biểu giá 1/11/2026, nước 4.550 đồng/m³, phí quản lý, ăn uống và bảng ví dụ một tháng.',
			'points'    => array(
				'Chi phí sinh hoạt ở Sun Saphia Residence chủ yếu là điện, nước, phí quản lý, ăn uống và đi lại',
				'Biểu giá điện sinh hoạt từ 1/11/2026 có 5 bậc, từ 1.901 đến 3.844 đồng/kWh',
				'Giá nước khu vực Đà Nẵng cũ: 4.550 đồng/m³ cho 10 m³ đầu, áp dụng từ 1/1/2025',
			),
			'faq'       => array(
				array( 'Chi phí sinh hoạt ở Sun Saphia Residence một tháng khoảng bao nhiêu?', 'Tùy căn và số người. Ví dụ studio dùng 200 kWh điện và 10 m³ nước trả khoảng 419.000 đồng tiền điện (chưa VAT) và 45.500 đồng tiền nước, chưa gồm phí quản lý và ăn uống.' ),
				array( 'Giá nước ở Sun Saphia Residence tính thế nào?', 'Theo biểu giá DAWACO khu vực Đà Nẵng cũ: 4.550 đồng/m³ cho 10 m³ đầu, 5.460 đồng/m³ từ 11 – 30 m³, 6.810 đồng/m³ từ 31 m³.' ),
				array( 'Phí quản lý có nằm trong chi phí sinh hoạt ở Sun Saphia Residence không?', 'Có. Phí tính theo m² thông thủy mỗi tháng; mức cụ thể sẽ được công bố khi bàn giao, dự kiến tháng 11/2028.' ),
			),
		),
		'sources'  => array(
			'https://baochinhphu.vn/chi-tiet-bieu-gia-ban-le-dien-moi-ap-dung-tu-ngay-1-11-2026-102261104104434646.htm',
			'https://thanhnien.vn/gia-nuoc-sach-o-da-nang-chenh-lech-gan-gap-doi-sau-sap-nhap-185261023134949707.htm',
			'https://tuoitre.vn/da-nang-gia-bat-dong-san-keo-gia-ca-sinh-hoat-tang-luong-duoi-10-trieu-ngay-cang-kho-song-20260411081811973.htm',
		),
	);

	/* ---------------- 11/12 11:30 – Đầu tư công 2027 ---------------- */
	$posts[] = array(
		'slug'     => 'sun-saphia-residence-va-dau-tu-cong-2027',
		'title'    => 'Sun Saphia Residence và đầu tư công 2027: Đà Nẵng đề xuất thêm 30.000 tỷ đồng vốn trung hạn, trục biển được hưởng gì',
		'excerpt'  => 'Đà Nẵng đề xuất bổ sung 30.000 tỷ đồng vốn đầu tư công trung hạn 2026 – 2030, năm 2027 hơn 26.500 tỷ đồng. Sun Saphia Residence và đầu tư công 2027: các dự án quanh trục biển, đường sắt đô thị và cách người mua nên nhìn.',
		'keyword'  => 'Sun Saphia Residence và đầu tư công 2027',
		'keywords_extra' => array( 'vốn đầu tư công Đà Nẵng 2027', 'đầu tư công trung hạn 2026 – 2030' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-12-11 11:30',
		'category' => 'Hạ tầng & quy hoạch',
		'tags'     => array( 'Sun Saphia Residence', 'Đầu tư công', 'Hạ tầng Đà Nẵng' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-phoi-canh-ven-bien-son-thuy.jpg',
		'image_alt' => 'Sun Saphia Residence và đầu tư công 2027 – trục ven biển Sơn Thủy (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p>Kỳ họp cuối năm của HĐND TP Đà Nẵng mở ra câu chuyện <strong>Sun Saphia Residence và đầu tư công 2027</strong>: thành phố đề xuất tăng mạnh vốn đầu tư công trung hạn, trong đó có các dự án giao thông chạy qua hoặc gần trục biển nơi dự án tọa lạc. Bài này tóm tắt các con số chính và phân tích phần nào thực sự liên quan tới căn hộ ven biển Sơn Thủy.</p>
<!--hh-featured-->
<h2>Đà Nẵng đề xuất bổ sung 30.000 tỷ đồng vốn trung hạn</h2>
<p>Theo <a href="https://baoxaydung.vn/da-nang-xem-xet-quy-dinh-quy-hoach-khu-phat-trien-do-thi-ha-tang-giao-thong-192261208094908854.htm">Báo Xây dựng</a> (8/12/2026), tại kỳ họp thứ 7 HĐND TP khóa XI, UBND TP đề xuất bổ sung 30.000 tỷ đồng vốn đầu tư công trung hạn 2026 – 2030 từ ngân sách địa phương, nâng tổng từ gần 139.000 tỷ đồng lên gần 169.000 tỷ đồng, tức tăng khoảng 21,6%. Riêng năm 2027, tổng vốn đầu tư công ngân sách thành phố hơn 26.500 tỷ đồng; thành phố đề xuất bố trí 12.000 tỷ đồng, gồm 7.000 tỷ đồng từ tăng thu tiền sử dụng đất năm 2026 và 5.000 tỷ đồng từ nguồn cải cách tiền lương.</p>
<p>Cùng kỳ họp, HĐND xem xét quy định lập, thẩm định, phê duyệt quy hoạch khu vực phát triển đô thị theo định hướng giao thông công cộng (TOD) và dự án khu tái định cư phục vụ tuyến đường kết nối trung tâm thành phố đến Chu Lai. Báo Xây dựng cũng dẫn doanh thu dịch vụ kinh doanh bất động sản đạt 19.521 tỷ đồng, tăng 24,2% so với cùng kỳ 2025.</p>
<table>
<thead><tr><th>Sun Saphia Residence và đầu tư công 2027: chỉ tiêu</th><th>Con số (theo Báo Xây dựng 8/12/2026)</th></tr></thead>
<tbody>
<tr><td>Vốn trung hạn 2026 – 2030 (ngân sách địa phương)</td><td>Gần 139.000 → gần 169.000 tỷ đồng</td></tr>
<tr><td>Phần bổ sung đề xuất</td><td>30.000 tỷ đồng (khoảng +21,6%)</td></tr>
<tr><td>Vốn đầu tư công năm 2027</td><td>Hơn 26.500 tỷ đồng</td></tr>
<tr><td>Doanh thu dịch vụ kinh doanh bất động sản</td><td>19.521 tỷ đồng, +24,2%</td></tr>
</tbody>
</table>
<h2>Sun Saphia Residence và đầu tư công 2027: dự án nào ở gần?</h2>
<p>Khi xét Sun Saphia Residence và đầu tư công 2027, không phải khoản vốn nào cũng chạm tới khu Sơn Thủy. Phần liên quan trực tiếp nhất là dự án mở rộng đường Võ Nguyên Giáp – Trường Sa – Lạc Long Quân: theo <a href="https://tuoitre.vn/da-nang-mo-luong-xanh-cho-loat-du-an-dau-tu-cong-100261007145100694.htm">Tuổi Trẻ</a> (7/10/2026), dự án có tổng mức dự kiến 2.633 tỷ đồng và nằm trong nhóm được áp cơ chế "luồng xanh". Cùng danh sách có tuyến đường đô thị tốc độ cao phía đông thành phố dự kiến 15.000 tỷ đồng và cụm nút giao Lê Thanh Nghị – Cách Mạng Tháng Tám – Thăng Long kèm đường dẫn lên cầu Hòa Xuân 1.571 tỷ đồng.</p>
<p>Chi tiết từng dự án đã có ở bài <a href="/mo-rong-duong-truong-sa-vo-nguyen-giap-2633-ty/">mở rộng đường Trường Sa – Võ Nguyên Giáp 2.633 tỷ</a> và bài tổng hợp <a href="/dau-tu-cong-da-nang-2027/">đầu tư công Đà Nẵng 2027</a>. Ở góc nhìn Sun Saphia Residence và đầu tư công 2027, trục biển trước tòa nhà là nơi thành phố đang dồn vốn cả về giao thông lẫn cảnh quan.</p>
<!--hh-img:img/da-nang/bien-my-khe-vo-nguyen-giap-toan-canh-tren-cao.jpg|Sun Saphia Residence và đầu tư công 2027 – trục biển Võ Nguyên Giáp nhìn từ trên cao (ảnh tư liệu)-->
<h2>TOD và đường sắt đô thị: tác động dài hạn</h2>
<p>Quy định về khu phát triển đô thị theo định hướng giao thông công cộng được đưa ra HĐND cho thấy thành phố chuẩn bị khung pháp lý cho các khu quanh nhà ga. Theo tài liệu chủ đầu tư, Sun Saphia Residence cách ga LRT 09 dự kiến của tuyến đường sắt đô thị sân bay – biển khoảng 500 m – xem bài <a href="/ga-lrt-gan-sun-saphia-residence/">ga LRT gần Sun Saphia Residence</a>. Trong câu chuyện Sun Saphia Residence và đầu tư công 2027, đây là tác động dài hạn, phụ thuộc tiến độ phê duyệt tuyến, chưa nên tính vào giá hôm nay.</p>
<h2>Sun Saphia Residence và đầu tư công 2027: người mua nên đọc số liệu thế nào?</h2>
<ul>
<li><strong>Vốn được đề xuất chưa phải vốn đã giải ngân:</strong> cần chờ HĐND thông qua và kế hoạch phân bổ chi tiết.</li>
<li><strong>Ưu tiên dự án có tên, có tổng mức:</strong> như mở rộng trục biển 2.633 tỷ đồng, thay vì kỳ vọng chung chung.</li>
<li><strong>Hạ tầng làm xong mới tác động rõ:</strong> giai đoạn thi công có thể gây bất tiện về đi lại, bụi, tiếng ồn.</li>
<li><strong>Theo dõi định kỳ:</strong> Sun Saphia Residence và đầu tư công 2027 là câu chuyện kéo dài tới thời điểm bàn giao dự kiến tháng 11/2028.</li>
</ul>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Con số 30.000 tỷ đồng bổ sung nghe rất lớn, nhưng điều Hiệp quan tâm khi tư vấn Sun Saphia Residence và đầu tư công 2027 là dự án mở rộng trục Võ Nguyên Giáp – Trường Sa đã có tên trong danh sách "luồng xanh" với tổng mức 2.633 tỷ đồng. Hạ tầng ngay trước cửa nhà được ưu tiên thủ tục là tín hiệu cụ thể hơn mọi kỳ vọng chung về thị trường.</p>
<p>Cần tư vấn căn hộ ven biển tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: Báo Xây dựng (kỳ họp HĐND TP Đà Nẵng, 8/12/2026), Tuổi Trẻ (cơ chế luồng xanh, 7/10/2026); thông tin dự án theo tài liệu chủ đầu tư. Số liệu vốn là đề xuất, chờ HĐND thông qua.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Sun Saphia Residence và đầu tư công 2027: thêm 30.000 tỷ',
			'desc'      => 'Sun Saphia Residence và đầu tư công 2027: Đà Nẵng đề xuất thêm 30.000 tỷ đồng vốn trung hạn, năm 2027 hơn 26.500 tỷ đồng, mở rộng trục biển 2.633 tỷ đồng.',
			'points'    => array(
				'Sun Saphia Residence và đầu tư công 2027: Đà Nẵng đề xuất nâng vốn trung hạn 2026 – 2030 lên gần 169.000 tỷ đồng',
				'Vốn đầu tư công ngân sách thành phố năm 2027 hơn 26.500 tỷ đồng',
				'Mở rộng Võ Nguyên Giáp – Trường Sa – Lạc Long Quân dự kiến 2.633 tỷ đồng, thuộc nhóm "luồng xanh" – điểm nối trực tiếp giữa Sun Saphia Residence và đầu tư công 2027',
			),
			'faq'       => array(
				array( 'Sun Saphia Residence và đầu tư công 2027 liên quan thế nào?', 'Dự án nằm trên trục biển Võ Nguyên Giáp – Trường Sa, nơi thành phố đưa dự án mở rộng đường 2.633 tỷ đồng vào nhóm ưu tiên thủ tục; vốn trung hạn cũng được đề xuất tăng thêm 30.000 tỷ đồng.' ),
				array( 'Vốn đầu tư công Đà Nẵng năm 2027 là bao nhiêu?', 'Theo Báo Xây dựng, tổng vốn đầu tư công ngân sách thành phố năm 2027 hơn 26.500 tỷ đồng – nền vốn cho câu chuyện Sun Saphia Residence và đầu tư công 2027.' ),
				array( 'Có nên tính hạ tầng vào giá căn hộ ngay không?', 'Không nên. Vốn đề xuất cần HĐND thông qua và dự án cần thời gian thi công; chỉ nên coi là yếu tố dài hạn.' ),
			),
		),
		'sources'  => array(
			'https://baoxaydung.vn/da-nang-xem-xet-quy-dinh-quy-hoach-khu-phat-trien-do-thi-ha-tang-giao-thong-192261208094908854.htm',
			'https://tuoitre.vn/da-nang-mo-luong-xanh-cho-loat-du-an-dau-tu-cong-100261007145100694.htm',
		),
	);

	/* ---------------- 11/12 16:30 – Ironman ---------------- */
	$posts[] = array(
		'slug'     => 'ironman-gan-sun-saphia-residence',
		'title'    => 'Ironman gần Sun Saphia Residence: hơn 4.700 VĐV từ 90 quốc gia trên trục biển Đà Nẵng và cơ hội cho thuê mùa giải',
		'excerpt'  => 'IRONMAN 70.3 Đà Nẵng 2026 đón hơn 4.700 vận động viên từ hơn 90 quốc gia và vùng lãnh thổ, lần đầu có cự ly toàn phần. Ironman gần Sun Saphia Residence: lộ trình ven biển, lịch thường niên và lưu ý cho chủ căn.',
		'keyword'  => 'Ironman gần Sun Saphia Residence',
		'keywords_extra' => array( 'IRONMAN 70.3 Đà Nẵng', 'du lịch thể thao Đà Nẵng' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-12-11 16:30',
		'category' => 'Vị trí – tiện ích',
		'tags'     => array( 'Sun Saphia Residence', 'Ironman', 'Sự kiện Đà Nẵng' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-cdt-ven-bien-son-thuy-ho-nuoc.jpg',
		'image_alt' => 'Ironman gần Sun Saphia Residence – dải ven biển Sơn Thủy (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p>Mỗi tháng 5, trục biển Đà Nẵng thành đường đua ba môn phối hợp quốc tế. <strong>Ironman gần Sun Saphia Residence</strong> không chỉ là sự kiện thể thao để xem: hàng nghìn vận động viên cùng gia đình cần chỗ ở gần biển trong nhiều ngày. Bài này tóm tắt quy mô giải năm 2026, lộ trình ven biển và điều chủ căn hộ khu Sơn Thủy nên chuẩn bị.</p>
<!--hh-featured-->
<h2>Ironman gần Sun Saphia Residence: quy mô mùa giải 2026</h2>
<p>Theo <a href="https://tuoitre.vn/gan-5-000-van-dong-vien-tu-hon-90-quoc-gia-ve-da-nang-tranh-tai-giai-ironman-70-3-20260507115325072.htm">Tuổi Trẻ</a> (7/5/2026), IRONMAN 70.3 Đà Nẵng 2026 – mùa giải thứ 10 – dự kiến đón hơn 4.700 vận động viên từ hơn 90 quốc gia và vùng lãnh thổ, trong đó khoảng 1.800 vận động viên quốc tế, tăng hơn 80% so với mùa giải đầu tiên. Các cuộc đua chính diễn ra ngày 10/5, xuất phát tại Công viên Biển Đông; ngày 8/5 có giải chạy từ thiện, ngày 9/5 có SUNRISE SPRINT và IRONKIDS.</p>
<p>Năm 2026 cũng là lần đầu Việt Nam đăng cai IRONMAN cự ly toàn phần. Theo <a href="https://thanhnien.vn/ky-nguyen-moi-cua-the-thao-suc-ben-ironman-toan-phan-den-viet-nam-vao-nam-2026-185250923134525733.htm">Thanh Niên</a>, cự ly này gồm bơi 3,8 km tại Công viên Biển Đông, đạp xe 180 km qua cung đường ven biển Võ Nguyên Giáp, cầu Thuận Phước và vùng ngoại ô, chạy 42,2 km dọc bờ biển Mỹ Khê; giải IRONMAN 70.3 Đà Nẵng được tổ chức từ năm 2015.</p>
<table>
<thead><tr><th>Ironman gần Sun Saphia Residence</th><th>Thông tin 2026</th></tr></thead>
<tbody>
<tr><td>Vận động viên</td><td>Hơn 4.700, từ hơn 90 quốc gia và vùng lãnh thổ</td></tr>
<tr><td>Ngày đua chính</td><td>10/5/2026</td></tr>
<tr><td>Cự ly toàn phần</td><td>Bơi 3,8 km – đạp 180 km – chạy 42,2 km</td></tr>
<tr><td>Cự ly 70.3</td><td>Bơi 1,9 km – đạp 90 km – chạy 21,1 km (chuẩn IRONMAN 70.3)</td></tr>
<tr><td>Khu xuất phát</td><td>Công viên Biển Đông</td></tr>
</tbody>
</table>
<h2>Ironman gần Sun Saphia Residence: đường đua ở đâu?</h2>
<p>Khu xuất phát và về đích ở Công viên Biển Đông, phía bắc trục biển; chặng đạp xe dùng đường ven biển Võ Nguyên Giáp – chính trục chạy về khu Sơn Thủy nơi Sun Saphia Residence tọa lạc. Lộ trình chi tiết mùa giải 2027 chưa được công bố, nên người ở khu biển nên theo dõi thông báo phân luồng của thành phố trước ngày đua. Ironman gần Sun Saphia Residence vì vậy vừa là cơ hội vừa cần tính trước việc đi lại sáng ngày thi đấu.</p>
<!--hh-img:img/da-nang/bien-my-khe-vo-nguyen-giap-toan-canh-tren-cao.jpg|Ironman gần Sun Saphia Residence – đường ven biển Võ Nguyên Giáp, nơi có chặng đạp xe (ảnh tư liệu)-->
<h2>Vì sao Ironman gần Sun Saphia Residence kéo khách lưu trú dài ngày?</h2>
<p>Theo <a href="https://tuoitre.vn/da-nang-lan-dau-to-chuc-giai-ironman-cu-ly-toan-phan-boi-3-8-km-dap-xe-180-km-chay-hon-42-km-20250923130702929.htm">Tuổi Trẻ</a>, đại diện ngành du lịch Đà Nẵng cho rằng tham dự giải không chỉ có hàng nghìn vận động viên mà nhiều người còn mang theo gia đình; họ thường ở lại thành phố dài ngày để làm quen đường đua và trải nghiệm thêm. Đây là nhóm khách cần căn hộ có bếp, chỗ để xe đạp, gần biển để tập bơi – điểm mạnh của căn studio và 1PN+ ven biển.</p>
<p>Với chủ căn, Ironman gần Sun Saphia Residence nên được đánh dấu trong lịch giá như một mùa cao điểm riêng, giống lễ hội pháo hoa. Bài <a href="/chay-bo-ven-bien-gan-sun-saphia-residence/">chạy bộ ven biển gần Sun Saphia Residence</a> có thêm cung đường tập luyện quanh dự án, còn bài <a href="/khach-du-lich-da-nang-2026-thue-can-ho-ven-bien/">khách du lịch Đà Nẵng 2026 thuê căn hộ ven biển</a> phân tích nhu cầu lưu trú theo mùa.</p>
<h2>Chủ căn nên chuẩn bị gì cho mùa Ironman gần Sun Saphia Residence?</h2>
<ul>
<li><strong>Mở lịch sớm:</strong> vận động viên quốc tế thường đặt chỗ nhiều tháng trước ngày đua.</li>
<li><strong>Chỗ để xe đạp:</strong> hỏi ban quản lý quy định mang xe đạp đua lên căn hoặc gửi ở hầm.</li>
<li><strong>Bữa sáng sớm:</strong> ngày đua bắt đầu từ rạng sáng – bếp và tủ lạnh trong căn là lợi thế.</li>
<li><strong>Thông tin phân luồng:</strong> gửi khách lịch cấm đường để không trễ giờ xuất phát.</li>
</ul>
<p>Thể thao biển quanh dự án còn có lướt sóng, chèo SUP – xem bài <a href="/luot-song-gan-sun-saphia-residence/">lướt sóng gần Sun Saphia Residence</a>.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Con số 1.800 vận động viên quốc tế năm 2026 khiến Hiệp chú ý hơn cả tổng 4.700 người: đó là nhóm khách ở dài ngày, chi tiêu tốt và quay lại mỗi năm. Ironman gần Sun Saphia Residence là một lý do để chủ căn studio ven biển có thêm một mùa khách tháng 5, trước khi vào cao điểm hè.</p>
<p>Cần tư vấn căn hộ cho thuê ven biển tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: Tuổi Trẻ (IRONMAN 70.3 Đà Nẵng 2026, 7/5/2026; IRONMAN toàn phần, 23/9/2025), Thanh Niên (lộ trình cự ly toàn phần, 23/9/2025); thông tin dự án theo tài liệu chủ đầu tư. Lịch và lộ trình mùa giải 2027 chưa công bố, có thể thay đổi.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Ironman gần Sun Saphia Residence: 4.700 VĐV, 90 quốc gia',
			'desc'      => 'Ironman gần Sun Saphia Residence: IRONMAN 70.3 Đà Nẵng 2026 đón hơn 4.700 VĐV từ hơn 90 quốc gia, đạp xe trên trục Võ Nguyên Giáp; lưu ý cho chủ căn thuê.',
			'points'    => array(
				'Ironman gần Sun Saphia Residence: mùa giải 2026 có hơn 4.700 vận động viên từ hơn 90 quốc gia và vùng lãnh thổ',
				'Năm 2026 Đà Nẵng lần đầu tổ chức cự ly toàn phần: bơi 3,8 km, đạp 180 km, chạy 42,2 km',
				'Chặng đạp xe đi qua đường ven biển Võ Nguyên Giáp – trục chạy về khu Sơn Thủy',
			),
			'faq'       => array(
				array( 'Ironman gần Sun Saphia Residence diễn ra khi nào?', 'Giải IRONMAN 70.3 Đà Nẵng tổ chức thường niên từ năm 2015; năm 2026 đua chính ngày 10/5. Lịch mùa giải 2027 cần theo dõi thông báo của ban tổ chức.' ),
				array( 'Đường đua Ironman có đi qua khu Sơn Thủy không?', 'Chặng đạp xe dùng đường ven biển Võ Nguyên Giáp; lộ trình chi tiết từng năm do ban tổ chức công bố trước giải.' ),
				array( 'Chủ căn cho thuê nên chuẩn bị gì mùa Ironman gần Sun Saphia Residence?', 'Mở lịch đặt sớm, hỏi quy định để xe đạp, chuẩn bị bếp cho bữa sáng sớm và gửi khách lịch phân luồng giao thông.' ),
			),
		),
		'sources'  => array(
			'https://tuoitre.vn/gan-5-000-van-dong-vien-tu-hon-90-quoc-gia-ve-da-nang-tranh-tai-giai-ironman-70-3-20260507115325072.htm',
			'https://thanhnien.vn/ky-nguyen-moi-cua-the-thao-suc-ben-ironman-toan-phan-den-viet-nam-vao-nam-2026-185250923134525733.htm',
			'https://tuoitre.vn/da-nang-lan-dau-to-chuc-giai-ironman-cu-ly-toan-phan-boi-3-8-km-dap-xe-180-km-chay-hon-42-km-20250923130702929.htm',
		),
	);

	/* ---------------- 11/12 18:30 – Mùa tắm biển ---------------- */
	$posts[] = array(
		'slug'     => 'mua-tam-bien-gan-sun-saphia-residence',
		'title'    => 'Mùa tắm biển gần Sun Saphia Residence: tháng nào đẹp nhất, nhiệt độ từng tháng và bãi tắm đêm 19 – 22 giờ',
		'excerpt'  => 'Mùa tắm biển gần Sun Saphia Residence đẹp nhất từ tháng 3 đến tháng 5, nắng từ tháng 2 đến tháng 8, mưa bão tháng 9 – 12. Lịch từng tháng, chương trình mùa du lịch biển 2026 và hai bãi tắm đêm có cứu hộ.',
		'keyword'  => 'mùa tắm biển gần Sun Saphia Residence',
		'keywords_extra' => array( 'mùa tắm biển Đà Nẵng', 'thời tiết Đà Nẵng theo tháng' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-12-11 18:30',
		'category' => 'Vị trí – tiện ích',
		'tags'     => array( 'Sun Saphia Residence', 'Biển Đà Nẵng', 'Thời tiết' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-phoi-canh-thap-bien-hoang-hon.jpg',
		'image_alt' => 'Mùa tắm biển gần Sun Saphia Residence – tòa tháp bên biển lúc hoàng hôn (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p>Ở ngay khu bãi tắm Sơn Thủy, câu hỏi không phải là có biển hay không mà là <strong>mùa tắm biển gần Sun Saphia Residence</strong> rơi vào những tháng nào, nước ấm ra sao và tháng nào nên tránh. Bài này lập lịch theo từng tháng để người mua căn nghỉ dưỡng và chủ căn cho thuê lên kế hoạch cả năm.</p>
<!--hh-featured-->
<h2>Mùa tắm biển gần Sun Saphia Residence: đẹp nhất tháng 3 – 5</h2>
<p>Theo cẩm nang <a href="https://danangstay.com.vn/vi/thoi-tiet-da-nang-qua-tung-thang-vi/">thời tiết Đà Nẵng qua từng tháng của DanangStay</a>, giai đoạn tắm biển đẹp nhất là tháng 3 đến tháng 5: trời nắng, biển êm, nước khoảng 22 – 30 °C. Mùa nắng kéo dài khoảng tháng 2 đến tháng 8; tháng 6 – 8 nóng nhất, thường 34 – 36 °C, có mưa rào ngắn buổi chiều. Từ tháng 9 đến tháng 12 là mùa mưa, nguy cơ bão cao nhất vào tháng 10 và 11.</p>
<table>
<thead><tr><th>Tháng</th><th>Nhiệt độ cao ban ngày (ước tính)</th><th>Mùa tắm biển gần Sun Saphia Residence</th></tr></thead>
<tbody>
<tr><td>1 – 2</td><td>25 – 26 °C</td><td>Mát, hợp đi dạo hơn tắm</td></tr>
<tr><td>3 – 5</td><td>28 – 33 °C</td><td>Đẹp nhất, biển êm</td></tr>
<tr><td>6 – 8</td><td>34 °C</td><td>Đông khách, nên tắm sáng sớm, chiều muộn</td></tr>
<tr><td>9</td><td>32 °C</td><td>Bắt đầu mưa, khách vắng hơn</td></tr>
<tr><td>10 – 11</td><td>27 – 29 °C</td><td>Mưa nhiều, nguy cơ bão – hạn chế xuống biển</td></tr>
<tr><td>12</td><td>25 °C</td><td>Mát, mưa ngớt dần</td></tr>
</tbody>
</table>
<p>Như vậy mùa tắm biển gần Sun Saphia Residence kéo dài khoảng 6 tháng thuận lợi mỗi năm, từ tháng 3 đến tháng 8, cộng thêm những ngày nắng đẹp đầu tháng 9.</p>
<h2>Mùa tắm biển gần Sun Saphia Residence và an toàn bãi tắm</h2>
<p>Theo <a href="https://tuoitre.vn/mua-du-lich-bien-da-nang-nam-nay-co-19-hoat-dong-dac-sac-phuc-vu-du-khach-20260425121425133.htm">Tuổi Trẻ</a>, mùa du lịch biển Đà Nẵng 2026 khai trương chiều 25/4 với 19 hoạt động văn hóa – thể thao trong 9 ngày (25/4 – 3/5), gồm 14 hoạt động truyền thống và 5 hoạt động mới; Ban quản lý bán đảo Sơn Trà và các bãi biển du lịch tăng cường lực lượng cứu hộ.</p>
<p>Một bài khác của <a href="https://tuoitre.vn/nld/clip-cuu-ho-bien-da-nang-so-tai-cung-luc-luong-quoc-te-196260430132810064.htm">Người Lao Động – Tuổi Trẻ</a> (30/4/2026) cho biết thành phố có hai bãi tắm đêm ở phía bắc công viên Biển Đông và bãi Mỹ An, hoạt động 19 – 22 giờ, có chiếu sáng và cứu hộ; hơn 100 bảng cảnh báo dòng chảy xa bờ, thời tiết xấu được lắp đặt. Trong mùa tắm biển gần Sun Saphia Residence, chỉ nên tắm trong khu vực giăng phao, có nhân viên cứu hộ.</p>
<!--hh-img:img/sun-saphia/sun-saphia-mat-bang-tong-the-cong-vien-bai-tam.jpg|Mùa tắm biển gần Sun Saphia Residence – mặt bằng tổng thể dự án và công viên bãi tắm phía trước (tài liệu chủ đầu tư)-->
<h2>Lịch sinh hoạt theo mùa tắm biển gần Sun Saphia Residence</h2>
<ul>
<li><strong>Tháng 3 – 5:</strong> tắm biển cả sáng lẫn chiều, hợp gia đình có trẻ nhỏ.</li>
<li><strong>Tháng 6 – 8:</strong> tắm trước 9 giờ hoặc sau 16 giờ để tránh nắng gắt; tối có thể xuống bãi tắm đêm phía bắc.</li>
<li><strong>Tháng 9 – 12:</strong> chuyển sang chạy bộ, đạp xe ven biển, hồ bơi trong tòa theo tài liệu chủ đầu tư.</li>
<li><strong>Tháng 1 – 2:</strong> biển mát, hợp ngắm bình minh – xem bài <a href="/ngam-binh-minh-o-sun-saphia-residence/">ngắm bình minh ở Sun Saphia Residence</a>.</li>
</ul>
<p>Các bãi biển cụ thể quanh dự án, từ Sơn Thủy tới Non Nước, đã có ở bài <a href="/bai-bien-gan-sun-saphia-residence/">bãi biển gần Sun Saphia Residence</a>; còn cách chuẩn bị căn hộ mùa mưa bão xem bài <a href="/mua-mua-bao-o-sun-saphia-residence/">mùa mưa bão ở Sun Saphia Residence</a>.</p>
<h2>Ý nghĩa với chủ căn cho thuê</h2>
<p>Mùa tắm biển gần Sun Saphia Residence trùng với mùa đông khách nội địa (hè, lễ 30/4 – 1/5) và lễ hội pháo hoa tháng 6 – 7. Chủ căn nên đặt giá cao hơn trong giai đoạn này, còn tháng 10 – 11 chuyển sang khách thuê theo tháng như chuyên gia, người làm việc từ xa. Cách chia lịch giá như vậy giúp công suất ổn định hơn so với giữ một mức giá cả năm.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Hiệp thấy khách mua căn nghỉ dưỡng thường chỉ nghĩ tới mùa hè, trong khi tháng 3 – 5 mới là lúc nước biển dễ chịu và bãi tắm thưa người. Nếu dùng căn để ở một phần trong năm, mùa tắm biển gần Sun Saphia Residence đẹp nhất là quãng đó; tháng 6 – 8 nên để dành cho khách thuê vì giá phòng cao nhất.</p>
<p>Cần tư vấn căn hộ nghỉ dưỡng ven biển tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: Tuổi Trẻ (mùa du lịch biển Đà Nẵng 2026, 25/4/2026), Người Lao Động – Tuổi Trẻ (bãi tắm đêm, cứu hộ, 30/4/2026); cẩm nang DanangStay (tham khảo nhiệt độ từng tháng); thông tin dự án theo tài liệu chủ đầu tư. Nhiệt độ là ước tính, mỗi năm một khác.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Mùa tắm biển gần Sun Saphia Residence: tháng 3 – 5',
			'desc'      => 'Mùa tắm biển gần Sun Saphia Residence: đẹp nhất tháng 3 – 5, nắng tháng 2 – 8, mưa bão tháng 9 – 12. Nhiệt độ từng tháng, bãi tắm đêm 19 – 22 giờ.',
			'points'    => array(
				'Mùa tắm biển gần Sun Saphia Residence đẹp nhất từ tháng 3 đến tháng 5, nước khoảng 22 – 30 °C',
				'Tháng 9 – 12 là mùa mưa, nguy cơ bão cao nhất tháng 10 và 11',
				'Đà Nẵng có hai bãi tắm đêm 19 – 22 giờ ở phía bắc công viên Biển Đông và bãi Mỹ An',
			),
			'faq'       => array(
				array( 'Mùa tắm biển gần Sun Saphia Residence là tháng nào?', 'Thuận lợi từ tháng 3 đến tháng 8; đẹp nhất tháng 3 – 5 khi biển êm, nước khoảng 22 – 30 °C.' ),
				array( 'Tháng nào không nên tắm biển ở Đà Nẵng?', 'Ngoài mùa tắm biển gần Sun Saphia Residence, tháng 10 – 11 mưa nhiều, nguy cơ bão cao; nên theo dõi cờ hiệu và khuyến cáo của lực lượng cứu hộ.' ),
				array( 'Đà Nẵng có bãi tắm đêm không?', 'Có hai bãi tắm đêm ở phía bắc công viên Biển Đông và bãi Mỹ An, hoạt động 19 – 22 giờ, có chiếu sáng và cứu hộ (thông tin 30/4/2026).' ),
			),
		),
		'sources'  => array(
			'https://tuoitre.vn/mua-du-lich-bien-da-nang-nam-nay-co-19-hoat-dong-dac-sac-phuc-vu-du-khach-20260425121425133.htm',
			'https://tuoitre.vn/nld/clip-cuu-ho-bien-da-nang-so-tai-cung-luc-luong-quoc-te-196260430132810064.htm',
		),
	);

	/* ---------------- 12/12 11:30 – Xe buýt ---------------- */
	$posts[] = array(
		'slug'     => 'xe-buyt-gan-sun-saphia-residence',
		'title'    => 'Xe buýt gần Sun Saphia Residence: tuyến ven biển, tuyến 02 đi Hội An 46,7 km, giá vé từ 8.000 đồng và cách đi',
		'excerpt'  => 'Xe buýt gần Sun Saphia Residence: tuyến ven biển Hoàng Sa – Võ Nguyên Giáp – Trường Sa, tuyến 02 Bến xe Trung tâm – Cửa Đại 46,7 km, giá vé 8.000 – 30.000 đồng, vé học sinh 8.000 đồng toàn tuyến.',
		'keyword'  => 'xe buýt gần Sun Saphia Residence',
		'keywords_extra' => array( 'xe buýt Đà Nẵng', 'xe buýt Đà Nẵng đi Hội An' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-12-12 11:30',
		'category' => 'Vị trí – tiện ích',
		'tags'     => array( 'Sun Saphia Residence', 'Xe buýt', 'Giao thông' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-cdt-dem-tren-cao-bien.jpg',
		'image_alt' => 'Xe buýt gần Sun Saphia Residence – trục ven biển về đêm (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p>Không phải ai ở căn hộ ven biển cũng có xe riêng: sinh viên, người lớn tuổi, khách du lịch tiết kiệm đều hỏi về <strong>xe buýt gần Sun Saphia Residence</strong>. Đà Nẵng có mạng xe buýt trợ giá với giá vé thấp, trong đó một số tuyến chạy qua khu Ngũ Hành Sơn và nối sang Hội An. Bài này tổng hợp các tuyến đã được báo chí công bố, giá vé và lưu ý khi đi.</p>
<!--hh-featured-->
<h2>Xe buýt gần Sun Saphia Residence: tuyến nào đi qua khu Sơn Thủy?</h2>
<p>Theo <a href="https://tuoitre.vn/xe-buyt-da-nang-noi-voi-pho-co-hoi-an-mo-cua-dung-dip-le-30-4-20240409165200598.htm">Tuổi Trẻ</a> (9/4/2024), tuyến nội thành số 2 Bến xe Trung tâm – Đại học Việt Hàn dài hơn 30 km, đi Nam Trân – Lý Thái Tông – Nguyễn Tất Thành – cầu Thuận Phước – Lê Đức Thọ – Hoàng Sa – Võ Nguyên Giáp – Trường Sa – Nam Kỳ Khởi Nghĩa – Trần Đại Nghĩa, chạy 5h45 – 18h, 15 – 30 phút/chuyến. Đây là lộ trình men theo trục biển, đi ngang khu Sơn Thủy nơi có Sun Saphia Residence.</p>
<p>Từ ngày 18/7/2025, theo <a href="https://tuoitre.vn/plo/da-nang-hop-nhat-2-tuyen-xe-buyt-noi-tinh-quang-nam-cu-109860816.htm">Tuổi Trẻ</a> (17/7/2025), thành phố hợp nhất tuyến 02 với tuyến liên kết LK02 thành tuyến 02 Bến xe Trung tâm – Cửa Đại dài 46,7 km, lộ trình qua 2/9, cầu Tiên Sơn, Lê Văn Hiến, Trần Đại Nghĩa, ĐT607 vào Hội An. Như vậy lộ trình hiện hành có thể khác năm 2024; người dùng xe buýt gần Sun Saphia Residence nên kiểm tra lại lộ trình, điểm dừng trước khi đi.</p>
<table>
<thead><tr><th>Xe buýt gần Sun Saphia Residence (Tuổi Trẻ 17/7/2025)</th><th>Chiều dài</th><th>Giá vé lượt</th><th>Vé tháng</th></tr></thead>
<tbody>
<tr><td>02 Bến xe Trung tâm – Cửa Đại (Hội An)</td><td>46,7 km</td><td>8.000 – 30.000 đồng</td><td>700.000 đồng</td></tr>
<tr><td>21 Bến xe Trung tâm – cầu Tam Kỳ</td><td>77,2 km</td><td>8.000 – 48.000 đồng</td><td>850.000 đồng</td></tr>
</tbody>
</table>
<p>Học sinh, sinh viên đi 8.000 đồng toàn tuyến; người từ 60 tuổi, người khuyết tật thuộc nhóm hành khách ưu tiên. Cán bộ, công chức có mức vé riêng thấp hơn.</p>
<!--hh-img:img/sun-saphia/sun-saphia-ban-do-ket-noi.jpg|Xe buýt gần Sun Saphia Residence – bản đồ kết nối dự án với trục biển, Ngũ Hành Sơn, sân bay (tài liệu chủ đầu tư)-->
<h2>Đi Hội An bằng xe buýt gần Sun Saphia Residence</h2>
<p>Trước khi hợp nhất, VnExpress (11/4/2024) ghi tuyến Đại học Việt Hàn – Hội An (Cửa Đại) chạy 5h45 – 18h, giá 35.000 đồng/vé. Sau hợp nhất, tuyến 02 chạy thẳng từ Bến xe Trung tâm tới Cửa Đại với giá vé lượt tối đa 30.000 đồng theo Tuổi Trẻ. Với khách ở khu biển phía nam, đi xe buýt gần Sun Saphia Residence sang Hội An là lựa chọn rẻ, nhưng cần ra điểm dừng trên trục Lê Văn Hiến – Trần Đại Nghĩa. So sánh với taxi, xe riêng có ở bài <a href="/sun-saphia-residence-di-hoi-an-bao-xa/">Sun Saphia Residence đi Hội An</a>.</p>
<h2>Tương lai: đường sắt đô thị sân bay – biển</h2>
<p>Xe buýt hiện là phương tiện công cộng duy nhất, nhưng thành phố đang nghiên cứu tuyến đường sắt đô thị nối sân bay – Mỹ Khê – Hội An. Theo tài liệu chủ đầu tư, dự án cách ga LRT 09 dự kiến khoảng 500 m – xem bài <a href="/ga-lrt-gan-sun-saphia-residence/">ga LRT gần Sun Saphia Residence</a> và bài <a href="/duong-sat-do-thi-da-nang-san-bay-my-khe-hoi-an/">đường sắt đô thị Đà Nẵng</a>. Khi tuyến hình thành, xe buýt gần Sun Saphia Residence có thể được tổ chức lại thành tuyến gom về ga.</p>
<h2>Mẹo đi xe buýt gần Sun Saphia Residence</h2>
<ul>
<li><strong>Giờ chạy:</strong> nhiều tuyến kết thúc khoảng 18 giờ – kế hoạch buổi tối nên dùng taxi công nghệ.</li>
<li><strong>Tiền lẻ:</strong> chuẩn bị tiền lẻ hoặc hỏi phương thức thanh toán trên xe.</li>
<li><strong>Vé tháng:</strong> người đi làm cố định giữa Ngũ Hành Sơn và trung tâm nên tính vé tháng.</li>
<li><strong>Chủ căn:</strong> ghi điểm dừng xe buýt gần Sun Saphia Residence nhất, tuyến đi Hội An vào sổ tay căn hộ cho khách.</li>
</ul>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Hiệp hay được sinh viên và phụ huynh hỏi xe buýt gần Sun Saphia Residence có đi được tới khu Làng Đại học, Hội An không. Câu trả lời là có tuyến chạy qua Trần Đại Nghĩa với vé học sinh, sinh viên 8.000 đồng toàn tuyến, nhưng giờ chạy kết thúc sớm nên chưa thay được xe máy, taxi cho mọi nhu cầu.</p>
<p>Cần tư vấn căn hộ cho gia đình có con đi học tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: Tuổi Trẻ (tuyến buýt ven biển 9/4/2024; hợp nhất tuyến 02, LK02 17/7/2025), VnExpress (tuyến Đà Nẵng – Hội An 11/4/2024); thông tin dự án theo tài liệu chủ đầu tư. Lộ trình, giá vé có thể thay đổi – kiểm tra thông báo mới nhất trước khi đi.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Xe buýt gần Sun Saphia Residence: tuyến 02 dài 46,7 km',
			'desc'      => 'Xe buýt gần Sun Saphia Residence: tuyến ven biển Võ Nguyên Giáp – Trường Sa, tuyến 02 đi Hội An 46,7 km, vé 8.000 – 30.000 đồng, vé học sinh 8.000 đồng.',
			'points'    => array(
				'Xe buýt gần Sun Saphia Residence: tuyến số 2 từng chạy Hoàng Sa – Võ Nguyên Giáp – Trường Sa, 5h45 – 18h',
				'Từ 18/7/2025, tuyến 02 hợp nhất thành Bến xe Trung tâm – Cửa Đại dài 46,7 km, vé 8.000 – 30.000 đồng',
				'Học sinh, sinh viên đi 8.000 đồng toàn tuyến; tuyến 21 đi Tam Kỳ dài 77,2 km',
			),
			'faq'       => array(
				array( 'Xe buýt gần Sun Saphia Residence có tuyến nào?', 'Các tuyến trợ giá qua khu Ngũ Hành Sơn như tuyến 02 (Bến xe Trung tâm – Cửa Đại) qua Lê Văn Hiến – Trần Đại Nghĩa; lộ trình có thể thay đổi nên kiểm tra trước khi đi.' ),
				array( 'Giá vé xe buýt Đà Nẵng đi Hội An bao nhiêu?', 'Theo Tuổi Trẻ (7/2025), tuyến 02 có giá vé lượt 8.000 – 30.000 đồng, vé tháng 700.000 đồng, học sinh sinh viên 8.000 đồng toàn tuyến.' ),
				array( 'Xe buýt chạy đến mấy giờ?', 'Nhiều tuyến chạy từ 5h45 đến khoảng 18h, tần suất 15 – 30 phút/chuyến; buổi tối nên dùng taxi công nghệ.' ),
			),
		),
		'sources'  => array(
			'https://tuoitre.vn/xe-buyt-da-nang-noi-voi-pho-co-hoi-an-mo-cua-dung-dip-le-30-4-20240409165200598.htm',
			'https://tuoitre.vn/plo/da-nang-hop-nhat-2-tuyen-xe-buyt-noi-tinh-quang-nam-cu-109860816.htm',
			'https://vnexpress.net/da-nang-noi-lai-tuyen-xe-buyt-den-pho-co-hoi-an-4732818.html',
		),
	);

	/* ---------------- 12/12 16:30 – Đi Tam Kỳ ---------------- */
	$posts[] = array(
		'slug'     => 'sun-saphia-residence-di-tam-ky',
		'title'    => 'Sun Saphia Residence đi Tam Kỳ: theo Quốc lộ 1 hay ven biển, xe buýt 77,2 km và cao tốc nội thị gần 90 km tới Chu Lai',
		'excerpt'  => 'Sun Saphia Residence đi Tam Kỳ: tuyến xe buýt 21 dài 77,2 km, đường ven biển và cao tốc nội thị Đà Nẵng – Chu Lai khoảng 88,7 km dự kiến bám Lê Văn Hiến, đấu thầu tháng 10/2027, hoàn thành 2031.',
		'keyword'  => 'Sun Saphia Residence đi Tam Kỳ',
		'keywords_extra' => array( 'Đà Nẵng đi Tam Kỳ', 'cao tốc nội thị Đà Nẵng – Chu Lai' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-12-12 16:30',
		'category' => 'Hạ tầng & quy hoạch',
		'tags'     => array( 'Sun Saphia Residence', 'Tam Kỳ', 'Giao thông' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-phoi-canh-toa-thap-30-tang.jpg',
		'image_alt' => 'Sun Saphia Residence đi Tam Kỳ – tòa tháp 30 tầng phía nam Đà Nẵng (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p>Sau khi Đà Nẵng và Quảng Nam hợp nhất, Tam Kỳ – Chu Lai trở thành vùng đô thị phía nam của cùng một thành phố. Với người ở khu biển Ngũ Hành Sơn, <strong>Sun Saphia Residence đi Tam Kỳ</strong> là chuyến đi công việc, thăm người thân hay khảo sát đầu tư ngày càng thường gặp. Bài này tổng hợp các cách đi hiện tại và tuyến cao tốc nội thị đang được chuẩn bị.</p>
<!--hh-featured-->
<h2>Sun Saphia Residence đi Tam Kỳ: các cách đi hiện nay</h2>
<p>Hiện Sun Saphia Residence đi Tam Kỳ có hai hướng chính: đi về phía tây ra Quốc lộ 1 rồi xuôi nam, hoặc đi dọc vùng ven biển qua Hội An – Duy Xuyên. Tuyến xe buýt số 21 là gợi ý rõ nhất về quãng đường Sun Saphia Residence đi Tam Kỳ: theo <a href="https://tuoitre.vn/plo/da-nang-hop-nhat-2-tuyen-xe-buyt-noi-tinh-quang-nam-cu-109860816.htm">Tuổi Trẻ</a> (17/7/2025), tuyến 21 Bến xe Trung tâm – cầu Tam Kỳ dài 77,2 km, đi qua cầu Cẩm Lệ, Phạm Hùng, Quốc lộ 1 tới Bến xe khách Tam Kỳ, giá vé lượt 8.000 – 48.000 đồng, vé tháng 850.000 đồng.</p>
<table>
<thead><tr><th>Sun Saphia Residence đi Tam Kỳ</th><th>Đặc điểm</th></tr></thead>
<tbody>
<tr><td>Ô tô theo Quốc lộ 1</td><td>Tuyến quen thuộc, nhiều xe tải, qua nhiều thị trấn</td></tr>
<tr><td>Ô tô theo hướng ven biển</td><td>Đẹp, qua Hội An, Duy Xuyên; một số đoạn đông khách du lịch</td></tr>
<tr><td>Xe buýt 21</td><td>77,2 km từ Bến xe Trung tâm, rẻ nhưng phải ra bến</td></tr>
<tr><td>Cao tốc nội thị (dự kiến)</td><td>Bám Lê Văn Hiến – gần khu Sun Saphia Residence, hoàn thành dự kiến 2031</td></tr>
</tbody>
</table>
<h2>Cao tốc nội thị Đà Nẵng – Chu Lai: điểm đầu gần khu Sơn Thủy</h2>
<p>Theo <a href="https://tuoitre.vn/cao-toc-noi-thi-tu-trung-tam-da-nang-den-chu-lai-se-di-qua-17-xa-phuong-20260506190504808.htm">Tuổi Trẻ</a> (6/5/2026), tuyến cao tốc nội thị có đoạn 1 khoảng 46,9 km bám theo đường Lê Văn Hiến hiện trạng (khoảng 9,5 km trùng) đến nút Phạm Như Xương, rồi mở tuyến mới phía tây sông Trường Giang đến nút Bình Sa và ĐT619; đoạn 2 khoảng 41,8 km cơ bản bám ĐT619 (đường ven biển 129). Kịch bản giai đoạn 1 mỗi bên ba làn, mặt cắt giải tỏa 138 m, vốn khoảng gần 15.000 tỷ đồng. Nếu thuận lợi, tháng 10/2027 hoàn thành đấu thầu, khởi công sau đó và hoàn thành năm 2031.</p>
<p>Lê Văn Hiến là trục chạy song song phía tây đường Trường Sa, vì vậy khi tuyến hình thành, Sun Saphia Residence đi Tam Kỳ sẽ vào cao tốc ngay trong khu Ngũ Hành Sơn thay vì vòng ra Quốc lộ 1. <a href="https://cafeland.vn/tin-tuc/da-nang-chot-huong-tuyen-cao-toc-noi-thi-noi-trung-tam-chu-lai-149551.html">CafeLand</a> (15/3/2026) cho biết tuyến nhằm kết nối trung tâm với khu đô thị phía Nam (Tam Kỳ – Chu Lai), quy hoạch kèm các khu TOD dọc tuyến.</p>
<!--hh-img:img/da-nang/duy-xuyen-flycam-song-thu-bon-cau-cua-dai-hoi-an.jpg|Sun Saphia Residence đi Tam Kỳ theo hướng ven biển qua cầu Cửa Đại, sông Thu Bồn (ảnh flycam tư liệu)-->
<h2>Sun Saphia Residence đi Tam Kỳ: tiến độ cao tốc cuối 2026</h2>
<p>Theo Tuổi Trẻ (4/12/2026), tuyến đi qua 17 xã, phường, cần đắp hơn 400.000 m³ vật liệu và vẫn giữ mốc tháng 10/2027 hoàn thành đấu thầu chọn nhà thầu thi công. Tại kỳ họp HĐND ngày 8/12/2026, theo <a href="https://baoxaydung.vn/da-nang-xem-xet-quy-dinh-quy-hoach-khu-phat-trien-do-thi-ha-tang-giao-thong-192261208094908854.htm">Báo Xây dựng</a>, thành phố trình dự án khu tái định cư phục vụ giải tỏa tuyến đường kết nối trung tâm đến Chu Lai. Chi tiết hướng tuyến và mặt cắt có ở bài <a href="/cao-toc-noi-thi-da-nang-chu-lai-huong-tuyen/">cao tốc nội thị Đà Nẵng – Chu Lai</a> và bài <a href="/mat-cat-cao-toc-noi-thi-da-nang-quy-dat-tod/">mặt cắt cao tốc nội thị và quỹ đất TOD</a>.</p>
<h2>Tam Kỳ – Chu Lai và người mua căn hộ ven biển</h2>
<p>Vùng phía nam đang có nhiều khu đô thị lớn được khởi công – xem bài <a href="/khoi-cong-3-khu-do-thi-chu-lai-40400-ty/">khởi công 3 khu đô thị Chu Lai</a>. Khi Sun Saphia Residence đi Tam Kỳ thuận tiện hơn, chuyên gia, kỹ sư làm việc ở Chu Lai có thêm lựa chọn sống ở khu biển Ngũ Hành Sơn vào cuối tuần. Đây là nhu cầu thuê tiềm năng, nhưng phụ thuộc hoàn toàn vào tiến độ cao tốc, nên chưa nên tính vào bài toán cho thuê hiện tại.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Điểm Hiệp thấy đáng chú ý là đoạn 9,5 km trùng đường Lê Văn Hiến: nó đặt điểm vào cao tốc ngay phía sau khu Sơn Thủy. Khi tuyến hoàn thành, Sun Saphia Residence đi Tam Kỳ không còn phải vòng ra Quốc lộ 1, và khu biển Ngũ Hành Sơn trở thành cửa ngõ phía nam của trung tâm thành phố – một lợi thế dài hạn, tính theo mốc 2031.</p>
<p>Cần tư vấn căn hộ ven biển tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: Tuổi Trẻ (tuyến xe buýt 21, 17/7/2025; cao tốc nội thị 6/5/2026 và 4/12/2026), CafeLand (hướng tuyến, 15/3/2026), Báo Xây dựng (kỳ họp HĐND 8/12/2026); thông tin dự án theo tài liệu chủ đầu tư. Tiến độ cao tốc là dự kiến, có thể thay đổi.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Sun Saphia Residence đi Tam Kỳ: 77,2 km và cao tốc 2031',
			'desc'      => 'Sun Saphia Residence đi Tam Kỳ: xe buýt 21 dài 77,2 km, hướng Quốc lộ 1 và ven biển, cao tốc nội thị bám Lê Văn Hiến dự kiến hoàn thành năm 2031.',
			'points'    => array(
				'Sun Saphia Residence đi Tam Kỳ hiện theo Quốc lộ 1 hoặc hướng ven biển; xe buýt 21 dài 77,2 km',
				'Cao tốc nội thị Đà Nẵng – Chu Lai: đoạn 1 khoảng 46,9 km bám Lê Văn Hiến, đoạn 2 khoảng 41,8 km theo ĐT619',
				'Dự kiến tháng 10/2027 hoàn thành đấu thầu, hoàn thành tuyến năm 2031; giai đoạn 1 gần 15.000 tỷ đồng',
			),
			'faq'       => array(
				array( 'Sun Saphia Residence đi Tam Kỳ bao xa?', 'Tuyến xe buýt 21 từ Bến xe Trung tâm tới cầu Tam Kỳ dài 77,2 km; quãng đường bằng ô tô tùy hướng đi Quốc lộ 1 hay ven biển.' ),
				array( 'Cao tốc giúp Sun Saphia Residence đi Tam Kỳ nhanh hơn thế nào?', 'Đoạn 1 bám đường Lê Văn Hiến hiện trạng khoảng 9,5 km – trục song song phía tây đường Trường Sa, nên xe vào cao tốc ngay trong khu Ngũ Hành Sơn.' ),
				array( 'Bao giờ có cao tốc nội thị Đà Nẵng – Chu Lai?', 'Theo Tuổi Trẻ, nếu thuận lợi tháng 10/2027 hoàn thành đấu thầu, khởi công sau đó và hoàn thành năm 2031.' ),
			),
		),
		'sources'  => array(
			'https://tuoitre.vn/cao-toc-noi-thi-tu-trung-tam-da-nang-den-chu-lai-se-di-qua-17-xa-phuong-20260506190504808.htm',
			'https://tuoitre.vn/plo/da-nang-hop-nhat-2-tuyen-xe-buyt-noi-tinh-quang-nam-cu-109860816.htm',
			'https://cafeland.vn/tin-tuc/da-nang-chot-huong-tuyen-cao-toc-noi-thi-noi-trung-tam-chu-lai-149551.html',
			'https://tuoitre.vn/tang-truong-nam-2026-la-1129-da-nang-tinh-khai-thac-du-dia-phia-nam-100261204102546212.htm',
		),
	);

	/* ---------------- 12/12 18:30 – Hồ bơi ---------------- */
	$posts[] = array(
		'slug'     => 'ho-boi-sun-saphia-residence',
		'title'    => 'Hồ bơi Sun Saphia Residence: bể bơi view biển, gym, yoga trong tòa và cách đọc hợp đồng theo Điều 142 Luật Nhà ở 2023',
		'excerpt'  => 'Hồ bơi Sun Saphia Residence là bể bơi view biển cùng khu gym, pilates, yoga theo tài liệu chủ đầu tư. Hồ bơi thuộc sở hữu chung hay riêng, ai trả chi phí vận hành và người mua cần đọc điều khoản nào theo Điều 142 Luật Nhà ở 2023.',
		'keyword'  => 'hồ bơi Sun Saphia Residence',
		'keywords_extra' => array( 'hồ bơi chung cư sở hữu chung', 'tiện ích nội khu căn hộ ven biển' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-12-12 18:30',
		'category' => 'Pháp lý nhà đất',
		'tags'     => array( 'Sun Saphia Residence', 'Hồ bơi', 'Tiện ích' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-tien-ich-ho-boi-2.jpg',
		'image_alt' => 'Hồ bơi Sun Saphia Residence – bể bơi nhìn biển (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p>Trong các tiện ích được giới thiệu, <strong>hồ bơi Sun Saphia Residence</strong> là hạng mục khách hỏi nhiều nhất: bể bơi ở đâu, cư dân dùng có mất phí không, ai chịu chi phí bảo trì. Bài này tổng hợp những gì tài liệu chủ đầu tư đã nêu và cách đọc hợp đồng theo Luật Nhà ở 2023 để biết hồ bơi thuộc sở hữu chung hay riêng.</p>
<!--hh-featured-->
<h2>Hồ bơi Sun Saphia Residence theo tài liệu chủ đầu tư</h2>
<p>Theo tài liệu giới thiệu dự án của chủ đầu tư, tiện ích nội khu của tòa tháp 30 tầng gồm bể bơi view biển, khu yoga, phòng gym, pilates, cùng khối đế thương mại và 2 tầng hầm đỗ xe. Các phối cảnh tiện ích được trình chiếu tại sự kiện giới thiệu dự án cho thấy bể bơi hướng ra biển Sơn Thủy. Vị trí tầng, kích thước bể và giờ hoạt động chưa được công bố chi tiết, nên người mua cần chờ mặt bằng tiện ích chính thức.</p>
<table>
<thead><tr><th>Tiện ích</th><th>Thông tin hiện có</th></tr></thead>
<tbody>
<tr><td>Hồ bơi Sun Saphia Residence</td><td>Bể bơi view biển (tài liệu chủ đầu tư)</td></tr>
<tr><td>Gym, pilates</td><td>Có trong danh mục tiện ích</td></tr>
<tr><td>Yoga</td><td>Có khu tập riêng theo phối cảnh</td></tr>
<tr><td>Quy mô bể, giờ mở cửa, phí</td><td>Chưa công bố – chờ quy chế quản lý</td></tr>
</tbody>
</table>
<p>Tổng quan các tiện ích trong và ngoài dự án đã có ở bài <a href="/tien-ich-sun-saphia-residence-noi-khu-xung-quanh/">tiện ích Sun Saphia Residence</a>.</p>
<!--hh-img:img/sun-saphia/sun-saphia-tien-ich-ho-boi-1.jpg|Hồ bơi Sun Saphia Residence nhìn ra biển – tiện ích được trình bày tại sự kiện giới thiệu dự án (phối cảnh chủ đầu tư)-->
<h2>Hồ bơi Sun Saphia Residence thuộc sở hữu chung hay riêng?</h2>
<p>Theo <a href="https://baochinhphu.vn/can-cu-xac-dinh-phan-so-huu-chung-rieng-tai-chung-cu-102261208170349708.htm">Báo Chính phủ</a> (9/12/2026), Điều 142 Luật Nhà ở 2023 quy định phần sở hữu riêng gồm phần diện tích bên trong căn hộ và hệ thống trang thiết bị sử dụng riêng gắn liền với căn hộ; phần sở hữu chung gồm kết cấu chịu lực như khung, cột, tường chịu lực, sàn, mái, sân thượng, cùng hành lang, cầu thang, thang máy, hệ thống cấp điện, cấp nước và các phần khác không thuộc sở hữu riêng. Theo khoản 3, việc phân định dựa trên hợp đồng mua bán; nếu hợp đồng không ghi rõ thì áp dụng điều luật.</p>
<p>Điều luật không liệt kê riêng bể bơi hay phòng gym. Vì vậy hồ bơi Sun Saphia Residence thuộc sở hữu chung của cư dân hay sở hữu riêng của chủ đầu tư sẽ do hợp đồng mua bán và bản nội quy nhà chung cư quyết định. Đây là điều khoản người mua nên hỏi trước khi ký.</p>
<h2>Vì sao phân định sở hữu hồ bơi Sun Saphia Residence quan trọng?</h2>
<ul>
<li><strong>Nếu là sở hữu chung:</strong> cư dân dùng theo nội quy, chi phí bảo trì lớn có thể lấy từ kinh phí bảo trì 2% – xem bài <a href="/kinh-phi-bao-tri-sun-saphia-residence/">kinh phí bảo trì Sun Saphia Residence</a>.</li>
<li><strong>Nếu là sở hữu riêng của chủ đầu tư:</strong> việc thu phí sử dụng phải theo thỏa thuận; chủ đầu tư tự chịu chi phí phần diện tích giữ lại.</li>
<li><strong>Phí vận hành hằng ngày:</strong> nước, hóa chất, cứu hộ bể bơi thường nằm trong phí quản lý – xem bài <a href="/phi-quan-ly-sun-saphia-residence-bao-nhieu/">phí quản lý Sun Saphia Residence</a>.</li>
<li><strong>Khách thuê:</strong> nội quy có thể giới hạn số khách được dùng hồ bơi Sun Saphia Residence theo mỗi căn.</li>
</ul>
<h2>Hồ bơi Sun Saphia Residence: câu hỏi nên đặt khi đọc hợp đồng</h2>
<p>Khi xem dự thảo hợp đồng, hãy tìm phụ lục mô tả phần sở hữu chung, riêng và tra xem hồ bơi, phòng gym nằm ở danh sách nào. Hỏi thêm: khách lưu trú ngắn ngày có được dùng hồ bơi không, có thu phí theo lượt không, giờ mở cửa ra sao. Các điểm khác của hợp đồng đã có ở bài <a href="/hop-dong-mua-ban-sun-saphia-residence/">hợp đồng mua bán Sun Saphia Residence</a>.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Với khách mua studio để cho thuê ngắn ngày, Hiệp luôn nhắc hỏi trước một câu: khách lưu trú có được xuống hồ bơi Sun Saphia Residence không. Khách du lịch chọn căn ven biển rất hay lọc theo tiện ích bể bơi, nên một dòng nội quy hạn chế khách thuê có thể ảnh hưởng thẳng tới công suất phòng.</p>
<p>Cần tư vấn chọn căn và đọc hợp đồng tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: Báo Chính phủ (Điều 142 Luật Nhà ở 2023, 9/12/2026); thông tin tiện ích theo tài liệu chủ đầu tư. Bài chỉ mang tính tham khảo, phân định sở hữu cụ thể theo hợp đồng mua bán và nội quy nhà chung cư khi ban hành.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Hồ bơi Sun Saphia Residence: view biển, Luật Nhà ở 2023',
			'desc'      => 'Hồ bơi Sun Saphia Residence: bể bơi view biển cùng gym, yoga theo tài liệu chủ đầu tư; sở hữu chung hay riêng theo Điều 142 Luật Nhà ở 2023.',
			'points'    => array(
				'Hồ bơi Sun Saphia Residence là bể bơi view biển, đi cùng gym, pilates, yoga theo tài liệu chủ đầu tư',
				'Điều 142 Luật Nhà ở 2023 phân định sở hữu chung, riêng; bể bơi không được liệt kê riêng',
				'Hồ bơi thuộc sở hữu chung hay riêng do hợp đồng mua bán và nội quy nhà chung cư quyết định',
			),
			'faq'       => array(
				array( 'Hồ bơi Sun Saphia Residence ở đâu?', 'Tài liệu chủ đầu tư giới thiệu bể bơi view biển trong tòa nhà; vị trí tầng và kích thước bể chưa được công bố chi tiết.' ),
				array( 'Cư dân dùng hồ bơi Sun Saphia Residence có mất phí không?', 'Phụ thuộc hồ bơi là sở hữu chung hay riêng theo hợp đồng mua bán, và quy định trong nội quy nhà chung cư; cần hỏi khi ký hợp đồng.' ),
				array( 'Khách thuê căn hộ có được dùng hồ bơi không?', 'Nội quy tòa nhà sẽ quy định; chủ căn cho thuê nên hỏi trước vì điều này ảnh hưởng tới sức hút với khách du lịch.' ),
			),
		),
		'sources'  => array(
			'https://baochinhphu.vn/can-cu-xac-dinh-phan-so-huu-chung-rieng-tai-chung-cu-102261208170349708.htm',
		),
	);

	/* ---------------- 13/12 11:30 – So với nhà phố cho thuê ---------------- */
	$posts[] = array(
		'slug'     => 'sun-saphia-residence-hay-nha-pho-cho-thue',
		'title'    => 'Sun Saphia Residence hay nhà phố cho thuê: so sánh vốn, dòng tiền, rủi ro mặt bằng trống và thuế cho người có 3 – 5 tỷ đồng',
		'excerpt'  => 'Sun Saphia Residence hay nhà phố cho thuê? So sánh vốn đầu tư, nguồn khách, rủi ro mặt bằng bỏ trống, chi phí vận hành và thuế. Số liệu thị trường Đà Nẵng 2026 từ Thống kê Đà Nẵng, CBRE qua Tuổi Trẻ và Báo Xây dựng.',
		'keyword'  => 'Sun Saphia Residence hay nhà phố cho thuê',
		'keywords_extra' => array( 'căn hộ hay nhà phố cho thuê', 'đầu tư cho thuê Đà Nẵng 2026' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-12-13 11:30',
		'category' => 'Đầu tư cho thuê',
		'tags'     => array( 'Sun Saphia Residence', 'Nhà phố', 'Cho thuê' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-view-tang-10-ban-cong-bien.jpg',
		'image_alt' => 'Sun Saphia Residence hay nhà phố cho thuê – ban công căn hộ nhìn biển',
		'content'  => <<<HTML
<p>Với khoản vốn vài tỷ đồng, nhà đầu tư Đà Nẵng thường cân nhắc <strong>Sun Saphia Residence hay nhà phố cho thuê</strong>: một bên là căn hộ ven biển khai thác khách du lịch, một bên là nhà mặt phố cho thuê kinh doanh hoặc để ở. Hai loại tài sản có nguồn khách, rủi ro và cách vận hành rất khác nhau. Bài này đặt chúng cạnh nhau bằng số liệu thị trường 2026.</p>
<!--hh-featured-->
<h2>Thị trường Đà Nẵng 2026: dòng vốn đang đi đâu?</h2>
<p>Theo <a href="https://tuoitre.vn/bat-chap-lai-suat-tang-dich-vu-kinh-doanh-bat-dong-san-o-da-nang-van-tang-vot-20260504214507036.htm">Tuổi Trẻ</a> (5/5/2026), doanh thu dịch vụ kinh doanh bất động sản của Đà Nẵng tháng 4/2026 đạt 1.659 tỷ đồng, 4 tháng đạt 5.995 tỷ đồng, tăng 18,4%; lãnh đạo Thống kê Đà Nẵng nhận định dòng vốn tập trung vào căn hộ, nhà phố và bất động sản nghỉ dưỡng. Bài báo dẫn CBRE: giai đoạn 2024 – 2025 có hơn 8.000 căn hộ mới, nguồn cung lũy kế đến quý 1/2026 khoảng 16.000 căn, giá sơ cấp trung bình khoảng 83 triệu đồng/m², tỷ lệ bán tích lũy 89%.</p>
<p>Đến cuối năm, <a href="https://baoxaydung.vn/da-nang-xem-xet-quy-dinh-quy-hoach-khu-phat-trien-do-thi-ha-tang-giao-thong-192261208094908854.htm">Báo Xây dựng</a> (8/12/2026) dẫn doanh thu dịch vụ kinh doanh bất động sản 19.521 tỷ đồng, tăng 24,2% so với cùng kỳ. Câu hỏi Sun Saphia Residence hay nhà phố cho thuê vì vậy không phải chọn thị trường nóng hay lạnh, mà là chọn loại rủi ro phù hợp với mình.</p>
<h2>Sun Saphia Residence hay nhà phố cho thuê: bảng so sánh</h2>
<table>
<thead><tr><th>Sun Saphia Residence hay nhà phố cho thuê</th><th>Căn hộ ven biển (Sun Saphia Residence)</th><th>Nhà phố cho thuê</th></tr></thead>
<tbody>
<tr><td>Vốn tối thiểu</td><td>Studio 30 – 31 m², tổng tiền thấp hơn</td><td>Thường lớn hơn, gắn với đất</td></tr>
<tr><td>Nguồn khách</td><td>Khách du lịch, chuyên gia, thuê dài hạn</td><td>Cửa hàng, văn phòng, hộ gia đình</td></tr>
<tr><td>Rủi ro chính</td><td>Mùa thấp điểm, phụ thuộc vận hành</td><td>Mặt bằng trống khi kinh doanh khó</td></tr>
<tr><td>Thời hạn sở hữu</td><td>50 năm kể từ 17/09/2026 theo chủ đầu tư</td><td>Thường lâu dài theo sổ</td></tr>
<tr><td>Quản lý</td><td>Có ban quản lý, đơn vị vận hành</td><td>Chủ tự quản lý, sửa chữa</td></tr>
</tbody>
</table>
<!--hh-img:img/sun-saphia/sun-saphia-view-tang-20-ngu-hanh-son-song-co-co.jpg|Sun Saphia Residence hay nhà phố cho thuê – view tầng cao về Ngũ Hành Sơn, sông Cổ Cò (ảnh view từ tài liệu chủ đầu tư)-->
<h2>Sun Saphia Residence hay nhà phố cho thuê: rủi ro mặt bằng trống</h2>
<p>Khi so Sun Saphia Residence hay nhà phố cho thuê, nhà phố mặt tiền cho thuê kinh doanh có thể mang lại tiền thuê lớn, nhưng rủi ro bỏ trống cũng lớn. <a href="https://tuoitre.vn/nld/hang-loat-mat-bang-trung-tam-da-nang-e-am-196240920231751279.htm">Người Lao Động – Tuổi Trẻ</a> (21/9/2024) từng ghi nhận hàng loạt mặt bằng trung tâm Đà Nẵng treo biển cho thuê lâu ngày: một mặt bằng 300 m² trên Nguyễn Văn Linh rao hơn 240 triệu đồng/tháng, Núi Thành 125 triệu đồng, Hàm Nghi 70 triệu đồng; nguyên nhân chính là giá thuê cao trong khi kinh doanh khó. Một tháng trống với nhà phố lớn có thể bằng nhiều tháng tiền thuê căn studio.</p>
<h2>Sun Saphia Residence hay nhà phố cho thuê: dòng tiền tham khảo</h2>
<p>Tài liệu bán hàng của chủ đầu tư đưa bài toán tham khảo cho thuê ngắn ngày: studio 30 m² giá tham khảo 3 tỷ đồng, 2,5 triệu đồng/đêm, lấp đầy 60% cho lợi nhuận khoảng 351 triệu đồng/năm (khoảng 11,7%). Đây là giả định, chưa trừ đủ thuế, phí và mùa thấp điểm – cách tự tính lại có ở bài <a href="/dau-tu-sun-saphia-residence-cho-thue-dong-tien/">đầu tư Sun Saphia Residence cho thuê</a>. Về thuế, cá nhân cho thuê có tổng doanh thu năm từ 500 triệu đồng trở xuống không phải nộp GTGT, TNCN – xem bài <a href="/thue-cho-thue-can-ho-sun-saphia-residence/">thuế cho thuê căn hộ Sun Saphia Residence</a>.</p>
<h2>Ai nên chọn Sun Saphia Residence hay nhà phố cho thuê?</h2>
<ul>
<li><strong>Chọn căn hộ ven biển</strong> nếu vốn vừa phải, ở xa, muốn giao cho đơn vị vận hành và chấp nhận thời hạn 50 năm.</li>
<li><strong>Chọn nhà phố</strong> nếu có vốn lớn, ở gần để tự quản lý, ưu tiên sở hữu đất lâu dài và chịu được giai đoạn trống mặt bằng.</li>
<li><strong>Kết hợp</strong>: nhiều khách giữ nhà phố để ở, mua thêm studio ven biển để đa dạng nguồn khách.</li>
</ul>
<p>So sánh rộng hơn giữa các loại hình cho thuê có ở bài <a href="/dau-tu-cho-thue-da-nang-so-sanh-loai-hinh/">đầu tư cho thuê Đà Nẵng so sánh loại hình</a>.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Câu khách hỏi Hiệp nhiều nhất khi phân vân Sun Saphia Residence hay nhà phố cho thuê là "cái nào an toàn hơn". Hiệp thường trả lời bằng con số mặt bằng Nguyễn Văn Linh rao hơn 240 triệu đồng/tháng mà vẫn trống: tiền thuê cao chưa chắc là dòng tiền thật. Căn hộ nhỏ ven biển có nhiều khách nhỏ lẻ hơn, nên rủi ro phân tán hơn, đổi lại phụ thuộc chất lượng vận hành.</p>
<p>Cần tư vấn bài toán cho thuê tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: Tuổi Trẻ (doanh thu kinh doanh BĐS, số liệu CBRE, 5/5/2026), Báo Xây dựng (8/12/2026), Người Lao Động – Tuổi Trẻ (mặt bằng trung tâm Đà Nẵng, 21/9/2024); bài toán cho thuê theo tài liệu chủ đầu tư, chỉ mang tính tham khảo, không phải cam kết lợi nhuận.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Sun Saphia Residence hay nhà phố cho thuê: so sánh 2026',
			'desc'      => 'Sun Saphia Residence hay nhà phố cho thuê? So sánh vốn, nguồn khách, rủi ro mặt bằng trống, thời hạn 50 năm, thuế cho thuê với số liệu Đà Nẵng 2026.',
			'points'    => array(
				'Sun Saphia Residence hay nhà phố cho thuê là lựa chọn giữa rủi ro mùa vụ và rủi ro mặt bằng trống',
				'Doanh thu dịch vụ kinh doanh bất động sản Đà Nẵng 4 tháng đầu 2026 đạt 5.995 tỷ đồng, tăng 18,4%',
				'Bài toán studio của chủ đầu tư (3 tỷ, 2,5 triệu/đêm, lấp đầy 60%) chỉ là giả định tham khảo',
			),
			'faq'       => array(
				array( 'Sun Saphia Residence hay nhà phố cho thuê lời hơn?', 'Không có câu trả lời chung. Căn hộ ven biển cần ít vốn hơn, khách đa dạng nhưng theo mùa; nhà phố tiền thuê lớn nhưng rủi ro trống mặt bằng cao.' ),
				array( 'Căn hộ Sun Saphia Residence sở hữu bao lâu?', 'Theo tài liệu chủ đầu tư, thời hạn dự án 50 năm kể từ 17/09/2026; công trình cấp I, niên hạn sử dụng 100 năm.' ),
				array( 'Chọn Sun Saphia Residence hay nhà phố cho thuê thì thuế thế nào?', 'Cả hai đều tính theo tổng doanh thu cho thuê của cá nhân: từ 2026, tổng doanh thu năm từ 500 triệu đồng trở xuống không phải nộp GTGT, TNCN.' ),
			),
		),
		'sources'  => array(
			'https://tuoitre.vn/bat-chap-lai-suat-tang-dich-vu-kinh-doanh-bat-dong-san-o-da-nang-van-tang-vot-20260504214507036.htm',
			'https://baoxaydung.vn/da-nang-xem-xet-quy-dinh-quy-hoach-khu-phat-trien-do-thi-ha-tang-giao-thong-192261208094908854.htm',
			'https://tuoitre.vn/nld/hang-loat-mat-bang-trung-tam-da-nang-e-am-196240920231751279.htm',
		),
	);

	/* ---------------- 13/12 16:30 – Đi ga Đà Nẵng ---------------- */
	$posts[] = array(
		'slug'     => 'sun-saphia-residence-di-ga-da-nang',
		'title'    => 'Sun Saphia Residence đi ga Đà Nẵng: ga 1902 trên đường Hải Phòng, tàu di sản đi Huế và kế hoạch dời ga 4,2 km',
		'excerpt'  => 'Sun Saphia Residence đi ga Đà Nẵng: ga trên đường Hải Phòng (Thanh Khê) khánh thành năm 1902, tàu Hành trình kết nối di sản hơn 440.000 lượt khách, đề xuất dời ga hành khách cách ga cũ khoảng 4,2 km với vốn 2.290 tỷ đồng.',
		'keyword'  => 'Sun Saphia Residence đi ga Đà Nẵng',
		'keywords_extra' => array( 'ga Đà Nẵng', 'di dời ga Đà Nẵng', 'tàu hỏa Đà Nẵng' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-12-13 16:30',
		'category' => 'Vị trí – tiện ích',
		'tags'     => array( 'Sun Saphia Residence', 'Ga Đà Nẵng', 'Giao thông' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-phoi-canh-dem-toa-thap-ven-bien.jpg',
		'image_alt' => 'Sun Saphia Residence đi ga Đà Nẵng – tòa tháp ven biển về đêm (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p>Tàu hỏa vẫn là cách đi Huế, Quảng Ngãi, Nha Trang được nhiều gia đình và khách nước ngoài ưa chuộng. Với người ở khu biển phía nam, <strong>Sun Saphia Residence đi ga Đà Nẵng</strong> nghĩa là băng qua trung tâm sang quận Thanh Khê cũ. Bài này nói rõ ga đang ở đâu, các chuyến tàu đáng chú ý và kế hoạch dời ga mà người mua căn hộ nên biết.</p>
<!--hh-featured-->
<h2>Sun Saphia Residence đi ga Đà Nẵng: ga nằm ở đâu?</h2>
<p>Theo <a href="https://vnexpress.net/hien-trang-ga-duong-sat-da-nang-4797860.html">VnExpress</a> (21/10/2024), ga Đà Nẵng nằm trên đường Hải Phòng, quận Thanh Khê (cũ), khánh thành năm 1902, tổng diện tích ngành đường sắt quản lý hơn 11,3 ha; ga cách ga Hà Nội 791 km về phía bắc và ga Sài Gòn 935 km về phía nam. Từ khu Sơn Thủy, hành trình Sun Saphia Residence đi ga Đà Nẵng đi theo hướng vào trung tâm, qua sông Hàn rồi sang phía tây – cách vào trung tâm đã có ở bài <a href="/sun-saphia-residence-di-trung-tam-da-nang/">Sun Saphia Residence đi trung tâm Đà Nẵng</a>.</p>
<table>
<thead><tr><th>Sun Saphia Residence đi ga Đà Nẵng</th><th>Chi tiết</th></tr></thead>
<tbody>
<tr><td>Vị trí ga hiện hữu</td><td>Đường Hải Phòng, Thanh Khê (cũ)</td></tr>
<tr><td>Năm khánh thành</td><td>1902</td></tr>
<tr><td>Diện tích ngành đường sắt quản lý</td><td>Hơn 11,3 ha</td></tr>
<tr><td>Cự ly tới ga Hà Nội / Sài Gòn</td><td>791 km / 935 km</td></tr>
</tbody>
</table>
<h2>Từ Sun Saphia Residence đi ga Đà Nẵng lên tàu di sản</h2>
<p>Chuyến tàu được khách lưu trú hỏi nhiều nhất là tàu du lịch Huế – Đà Nẵng. Theo <a href="https://baochinhphu.vn/khoac-ao-moi-cho-doan-tau-hanh-trinh-ket-noi-di-san-mien-trung-102260326102640599.htm">Báo Chính phủ</a> (26/3/2026), sau 2 năm vận hành, đoàn tàu Hành trình kết nối di sản miền Trung đã chạy hơn 2.800 chuyến, phục vụ hơn 440.000 lượt khách, tỷ lệ lớn là khách quốc tế. Từ 3/11 đến hết năm 2026, khách có vé tàu hợp lệ được giảm 50% phí tham quan Đại Nội Huế và 4 điểm di tích khác, theo <a href="https://vnexpress.net/hue-giam-50-ve-tham-quan-5-diem-di-tich-cho-khach-di-tau-di-san-5140121.html">VnExpress</a>.</p>
<p>Với khách thuê căn ven biển, Sun Saphia Residence đi ga Đà Nẵng rồi lên tàu đi Huế là một lựa chọn trong ngày thú vị, đặc biệt với gia đình có người lớn tuổi không muốn vượt đèo bằng ô tô. Lịch tàu, giá vé nên tra trên kênh chính thức của ngành đường sắt trước khi đi.</p>
<!--hh-img:img/da-nang/song-han-toan-canh-flycam-hai-bo-hai-chau-son-tra.jpg|Sun Saphia Residence đi ga Đà Nẵng phải qua sông Hàn vào khu trung tâm (ảnh flycam tư liệu)-->
<h2>Kế hoạch dời ga Đà Nẵng</h2>
<p>Theo <a href="https://thanhnien.vn/ga-da-nang-se-duoc-di-doi-den-dau-185241116175221702.htm">Thanh Niên</a> (16/11/2024), thành phố đề xuất dời ga hành khách giai đoạn 1 về khu vực hồ Trung Nghĩa, phường Hòa Minh (Liên Chiểu cũ), cách ga hiện tại khoảng 4,2 km về phía tây, cách Bến xe Trung tâm khoảng 1 km; tổng vốn giai đoạn 1 hơn 2.290 tỷ đồng, đề xuất thi công từ quý 3/2026 đến năm 2030. VnExpress cho biết giai đoạn 2 xây ga hành khách mới ở xã Hòa Sơn (Hòa Vang cũ), vốn hơn 3.810 tỷ đồng.</p>
<p>Đây là các đề xuất, chưa phải quyết định đầu tư cuối cùng. Khi ga dời xa hơn về phía tây, quãng đường Sun Saphia Residence đi ga Đà Nẵng sẽ dài hơn hiện nay, nhưng trục giao thông công cộng (xe buýt, đường sắt đô thị) có thể được tổ chức lại để kết nối. Hướng phát triển đô thị quanh nhà ga đã có ở bài <a href="/da-nang-du-thao-nghi-quyet-tod-quanh-ga-duong-sat/">dự thảo nghị quyết TOD quanh ga đường sắt</a>.</p>
<h2>Mẹo khi Sun Saphia Residence đi ga Đà Nẵng</h2>
<ul>
<li><strong>Đi sớm:</strong> trung tâm hay kẹt giờ cao điểm sáng – chiều, nên dư thời gian ra ga.</li>
<li><strong>Taxi công nghệ:</strong> tiện nhất với hành lý; xe buýt kết thúc khoảng 18 giờ.</li>
<li><strong>Kết hợp sân bay:</strong> khách bay đến rồi đi tàu ra Huế có thể ghé trung tâm trước – xem bài <a href="/sun-saphia-residence-di-san-bay/">Sun Saphia Residence đi sân bay</a>.</li>
<li><strong>Sổ tay căn hộ:</strong> chủ căn nên ghi sẵn địa chỉ ga và gợi ý chuyến tàu di sản.</li>
</ul>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Hiệp thấy con số 440.000 lượt khách của tàu di sản cho thấy tàu hỏa đang trở lại thành trải nghiệm du lịch chứ không chỉ là phương tiện. Với căn hộ ven biển, Sun Saphia Residence đi ga Đà Nẵng xa hơn đi sân bay, nhưng chính chuyến tàu Huế lại là "tour" khách thuê dài ngày hay đặt, nên chủ căn nên chuẩn bị thông tin này.</p>
<p>Cần tư vấn căn hộ cho thuê ven biển tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: VnExpress (hiện trạng ga Đà Nẵng 21/10/2024; ưu đãi vé di tích Huế 3/11/2026), Thanh Niên (đề xuất dời ga, 16/11/2024), Báo Chính phủ (tàu di sản, 26/3/2026); thông tin dự án theo tài liệu chủ đầu tư. Kế hoạch dời ga là đề xuất, có thể thay đổi.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Sun Saphia Residence đi ga Đà Nẵng: ga 1902, dời 4,2 km',
			'desc'      => 'Sun Saphia Residence đi ga Đà Nẵng: ga trên đường Hải Phòng khánh thành 1902, tàu di sản hơn 440.000 lượt khách, đề xuất dời ga khoảng 4,2 km về phía tây.',
			'points'    => array(
				'Sun Saphia Residence đi ga Đà Nẵng: ga nằm trên đường Hải Phòng (Thanh Khê cũ), khánh thành năm 1902',
				'Tàu Hành trình kết nối di sản miền Trung phục vụ hơn 440.000 lượt khách sau 2 năm',
				'Đề xuất dời ga hành khách giai đoạn 1 về khu hồ Trung Nghĩa, cách ga cũ khoảng 4,2 km, vốn hơn 2.290 tỷ đồng',
			),
			'faq'       => array(
				array( 'Sun Saphia Residence đi ga Đà Nẵng đi đường nào?', 'Đi theo hướng vào trung tâm, qua sông Hàn rồi sang đường Hải Phòng (Thanh Khê cũ); nên dùng taxi công nghệ nếu mang hành lý.' ),
				array( 'Ga Đà Nẵng có dời đi không?', 'Thành phố đề xuất dời ga hành khách giai đoạn 1 về khu hồ Trung Nghĩa, cách ga hiện tại khoảng 4,2 km; đây vẫn là đề xuất. Khi đó quãng Sun Saphia Residence đi ga Đà Nẵng sẽ dài hơn.' ),
				array( 'Đi tàu di sản từ ga Đà Nẵng có ưu đãi gì?', 'Từ 3/11 đến hết năm 2026, khách có vé tàu hợp lệ được giảm 50% phí tham quan Đại Nội Huế và 4 điểm di tích khác.' ),
			),
		),
		'sources'  => array(
			'https://vnexpress.net/hien-trang-ga-duong-sat-da-nang-4797860.html',
			'https://thanhnien.vn/ga-da-nang-se-duoc-di-doi-den-dau-185241116175221702.htm',
			'https://baochinhphu.vn/khoac-ao-moi-cho-doan-tau-hanh-trinh-ket-noi-di-san-mien-trung-102260326102640599.htm',
		),
	);

	/* ---------------- 13/12 18:30 – Tăng trưởng Đà Nẵng ---------------- */
	$posts[] = array(
		'slug'     => 'tang-truong-da-nang-va-sun-saphia-residence',
		'title'    => 'Tăng trưởng Đà Nẵng và Sun Saphia Residence: GRDP 2026 tăng 11,29%, mục tiêu 2027 trên 11,5% và ý nghĩa với căn hộ ven biển',
		'excerpt'  => 'GRDP Đà Nẵng 2026 tăng 11,29%, thu ngân sách gần 91.000 tỷ đồng, FDI hơn 1,05 tỷ USD, mục tiêu 2027 trên 11,5%. Tăng trưởng Đà Nẵng và Sun Saphia Residence: con số nào thật sự liên quan tới căn hộ ven biển.',
		'keyword'  => 'tăng trưởng Đà Nẵng và Sun Saphia Residence',
		'keywords_extra' => array( 'GRDP Đà Nẵng 2026', 'kinh tế Đà Nẵng 2027' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-12-13 18:30',
		'category' => 'Thị trường',
		'tags'     => array( 'Sun Saphia Residence', 'Kinh tế Đà Nẵng', 'Thị trường' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-cdt-toa-thap-dem.jpg',
		'image_alt' => 'Tăng trưởng Đà Nẵng và Sun Saphia Residence – tòa tháp về đêm (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p>Cuối năm là lúc các con số kinh tế được công bố, và câu hỏi <strong>tăng trưởng Đà Nẵng và Sun Saphia Residence</strong> liên quan thế nào được nhiều nhà đầu tư đặt ra. GRDP tăng nhanh không tự động làm căn hộ tăng giá, nhưng nó cho biết thành phố có thêm nguồn lực cho hạ tầng, việc làm và du lịch – ba yếu tố nuôi nhu cầu ở và thuê căn hộ ven biển.</p>
<!--hh-featured-->
<h2>Tăng trưởng Đà Nẵng và Sun Saphia Residence: năm 2026 qua các con số</h2>
<p>Theo <a href="https://tuoitre.vn/tang-truong-nam-2026-la-1129-da-nang-tinh-khai-thac-du-dia-phia-nam-100261204102546212.htm">Tuổi Trẻ</a> (4/12/2026), GRDP năm 2026 của Đà Nẵng tăng 11,29%, xếp thứ 8/34 tỉnh, thành phố và vượt mục tiêu Chính phủ giao 11,22%. Tổng thu ngân sách nhà nước ước gần 91.000 tỷ đồng, bằng 137,1% dự toán; giải ngân vốn đầu tư công đến 27/11 đạt 93,2% kế hoạch; vốn FDI hơn 1,05 tỷ USD, gấp 3 lần cùng kỳ. Năm 2027, thành phố đặt mục tiêu GRDP tăng trên 11,5%, quy mô kinh tế trên 420.000 tỷ đồng.</p>
<table>
<thead><tr><th>Tăng trưởng Đà Nẵng và Sun Saphia Residence</th><th>Năm 2026 (theo Tuổi Trẻ 4/12/2026)</th></tr></thead>
<tbody>
<tr><td>Tăng trưởng GRDP</td><td>11,29% (thứ 8/34)</td></tr>
<tr><td>Thu ngân sách</td><td>Gần 91.000 tỷ đồng, 137,1% dự toán</td></tr>
<tr><td>Giải ngân đầu tư công (đến 27/11)</td><td>93,2% kế hoạch</td></tr>
<tr><td>Vốn FDI</td><td>Hơn 1,05 tỷ USD, gấp 3 lần cùng kỳ</td></tr>
<tr><td>Mục tiêu GRDP 2027</td><td>Trên 11,5%, quy mô trên 420.000 tỷ đồng</td></tr>
</tbody>
</table>
<h2>Tăng trưởng Đà Nẵng và Sun Saphia Residence: kênh tác động nào?</h2>
<p>Có ba kênh nối các con số vĩ mô với một tòa căn hộ ven biển. Thứ nhất là ngân sách và đầu tư công: thu vượt dự toán giúp thành phố có nguồn cho các dự án như mở rộng trục Võ Nguyên Giáp – Trường Sa – xem bài <a href="/dau-tu-cong-da-nang-2027/">đầu tư công Đà Nẵng 2027</a>. Thứ hai là FDI và việc làm: chuyên gia, kỹ sư nước ngoài là nhóm thuê căn hộ dài hạn ổn định. Thứ ba là du lịch và dịch vụ – nguồn khách chính của studio ven biển.</p>
<p>Theo <a href="https://baoxaydung.vn/da-nang-xem-xet-quy-dinh-quy-hoach-khu-phat-trien-do-thi-ha-tang-giao-thong-192261208094908854.htm">Báo Xây dựng</a> (8/12/2026), doanh thu dịch vụ kinh doanh bất động sản của thành phố đạt 19.521 tỷ đồng, tăng 24,2% so với cùng kỳ 2025 – nhanh hơn tốc độ GRDP. Khi phân tích tăng trưởng Đà Nẵng và Sun Saphia Residence, đây là con số gần nhất với thị trường nhà ở.</p>
<!--hh-img:img/da-nang/song-han-cau-quay-trung-tam-ve-dem.jpg|Tăng trưởng Đà Nẵng và Sun Saphia Residence – khu trung tâm sông Hàn về đêm (ảnh tư liệu)-->
<h2>Khu vực phía nam và trục biển</h2>
<p>Tuổi Trẻ cũng cho biết thành phố tính khai thác dư địa phía nam, với tuyến cao tốc nội thị đi qua 17 xã, phường, dự kiến tháng 10/2027 hoàn thành đấu thầu. Với tăng trưởng Đà Nẵng và Sun Saphia Residence, khu biển Ngũ Hành Sơn nằm giữa trung tâm và vùng phía nam, nên khi trục này hình thành, vị trí của dự án được hưởng lợi kép: gần biển, gần cửa ngõ đi Hội An – Tam Kỳ. Bối cảnh rộng hơn có ở bài <a href="/trien-vong-bat-dong-san-da-nang-10-nam-toi/">triển vọng bất động sản Đà Nẵng 10 năm tới</a>.</p>
<h2>Đọc tăng trưởng Đà Nẵng và Sun Saphia Residence thế nào cho đúng?</h2>
<ul>
<li><strong>Tăng trưởng không bằng tăng giá:</strong> giá căn hộ còn phụ thuộc nguồn cung, lãi suất, pháp lý từng dự án.</li>
<li><strong>Nhìn số liệu theo năm:</strong> mục tiêu 2027 trên 11,5% là kế hoạch, cần theo dõi kết quả thực tế.</li>
<li><strong>Ưu tiên kênh gần:</strong> hạ tầng trục biển, khách du lịch, chuyên gia nước ngoài liên quan trực tiếp hơn con số GRDP chung.</li>
<li><strong>So sánh mặt bằng giá:</strong> xem bài <a href="/mat-bang-gia-can-ho-da-nang-11-2026/">mặt bằng giá căn hộ Đà Nẵng 11/2026</a> trước khi quyết định.</li>
</ul>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Trong các con số năm nay, Hiệp chú ý nhất là FDI hơn 1,05 tỷ USD, gấp 3 lần cùng kỳ: dòng vốn nước ngoài kéo theo chuyên gia, mà chuyên gia là khách thuê dài hạn tốt nhất của căn 1PN+ và 2PN ven biển. Câu chuyện tăng trưởng Đà Nẵng và Sun Saphia Residence nên được nhìn qua nhu cầu thuê thật, không phải qua kỳ vọng giá ngắn hạn.</p>
<p>Cần tư vấn căn hộ ven biển tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: Tuổi Trẻ (kinh tế – xã hội Đà Nẵng 2026, 4/12/2026), Báo Xây dựng (doanh thu kinh doanh bất động sản, 8/12/2026); thông tin dự án theo tài liệu chủ đầu tư. Số liệu năm 2026 là ước tính, mục tiêu 2027 là kế hoạch.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Tăng trưởng Đà Nẵng và Sun Saphia Residence: GRDP 11,29%',
			'desc'      => 'Tăng trưởng Đà Nẵng và Sun Saphia Residence: GRDP 2026 tăng 11,29%, thu ngân sách gần 91.000 tỷ, FDI hơn 1,05 tỷ USD, mục tiêu 2027 trên 11,5%.',
			'points'    => array(
				'Tăng trưởng Đà Nẵng và Sun Saphia Residence: GRDP 2026 tăng 11,29%, vượt mục tiêu 11,22%',
				'Thu ngân sách gần 91.000 tỷ đồng (137,1% dự toán), FDI hơn 1,05 tỷ USD, gấp 3 lần cùng kỳ',
				'Doanh thu dịch vụ kinh doanh bất động sản 19.521 tỷ đồng, tăng 24,2% – con số gần nhất khi xét tăng trưởng Đà Nẵng và Sun Saphia Residence',
			),
			'faq'       => array(
				array( 'Tăng trưởng Đà Nẵng và Sun Saphia Residence liên quan thế nào?', 'Qua ba kênh: ngân sách cho hạ tầng trục biển, FDI kéo chuyên gia thuê dài hạn, và du lịch – nguồn khách của căn hộ ven biển.' ),
				array( 'GRDP Đà Nẵng năm 2026 tăng bao nhiêu?', 'Theo Tuổi Trẻ (4/12/2026), GRDP năm 2026 tăng 11,29%, xếp thứ 8/34 tỉnh, thành phố.' ),
				array( 'Mục tiêu kinh tế Đà Nẵng năm 2027 là gì?', 'GRDP tăng trên 11,5%, quy mô kinh tế trên 420.000 tỷ đồng.' ),
			),
		),
		'sources'  => array(
			'https://tuoitre.vn/tang-truong-nam-2026-la-1129-da-nang-tinh-khai-thac-du-dia-phia-nam-100261204102546212.htm',
			'https://baoxaydung.vn/da-nang-xem-xet-quy-dinh-quy-hoach-khu-phat-trien-do-thi-ha-tang-giao-thong-192261208094908854.htm',
		),
	);

	return $posts;
}
