<?php
/**
 * NHÁP – "Căn hộ 2-3 tỷ gần trung tâm Đà Nẵng".
 * Số liệu: data-gio-hang-cora-symphony5-11-2026.php, data-sun-symphony-5-11-2026.php, data-bai-viet-tu-khoa-tim-kiem-11-2026.php
 * (vị trí Symphony 5), data-camellia-11-2026.php, data-du-an-moi-a.php, data-sun-group-da-nang.php (Sun NeO City 10 phút),
 * data-m-riverside.php, data-landmark-gia-1812.php, data-peninsula-11-2026.php, bài can-ho-duoi-3-ty-da-nang-du-an-dang-ban.
 * Chờ anh Hiệp trả lời "đăng" – 'schedule' để 2099.
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'hh_news_posts', 'hh_posts_nhap_can_ho_2_3_ty_gan_trung_tam' );
function hh_posts_nhap_can_ho_2_3_ty_gan_trung_tam( $posts ) {
	$sign = '<p><small>Tổng hợp: Hoàng Hiệp – môi giới bất động sản Đà Nẵng hơn 15 năm, từ giỏ hàng và tài liệu chủ đầu tư · giá tham khảo 11/2026. Giá thay đổi theo đợt mở bán.</small></p>';
	$cta  = static fn( $name ) => '<p>Cần bảng giá từng căn, mặt bằng tầng và phiếu tính dòng tiền ' . $name . ', liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo). Hiệp gửi giỏ hàng mới nhất và so sánh với các dự án cùng tầm giá.</p>';

	$posts[] = array(
		'slug'     => 'can-ho-2-3-ty-gan-trung-tam-da-nang',
		'title'    => 'Căn hộ 2-3 tỷ gần trung tâm Đà Nẵng: Symphony 5, The Camellia, Cora Tower (giá 11/2026)',
		'excerpt'  => 'Căn hộ 2-3 tỷ gần trung tâm Đà Nẵng tháng 11/2026: Symphony 5 bên sông Hàn, The Camellia Sơn Trà, Cora Tower Hòa Xuân – giá, sở hữu, bàn giao. Vì sao Hải Châu gần như không còn căn dưới 3 tỷ.',
		'keyword'  => 'căn hộ 2-3 tỷ gần trung tâm',
		'keywords_extra' => array( 'căn hộ gần trung tâm Đà Nẵng giá rẻ', 'căn hộ Sơn Trà dưới 3 tỷ', 'căn hộ bên sông Hàn 2-3 tỷ' ),
		'project'  => 'symphony-5-sun-symphony-residence',
		'schedule' => '2099-01-01 00:00', // NHÁP – chờ anh Hiệp trả lời "đăng".
		'category' => 'Thị trường',
		'tags'     => array( 'Căn hộ Đà Nẵng', 'Giá căn hộ Đà Nẵng', 'Sơn Trà', 'Sông Hàn' ),
		'image'    => 'plugin:img/sun-symphony-5/sun-symphony-5-pc-07-tang-19-view-song-cau.jpg',
		'image_alt' => 'Căn hộ 2-3 tỷ gần trung tâm Đà Nẵng: căn tầng 19 Symphony 5 nhìn sông Hàn và cầu Thuận Phước (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<div class="hh-answer">
<p><strong>Căn hộ 2-3 tỷ gần trung tâm Đà Nẵng</strong> hiện chủ yếu là studio ở Sơn Trà, bờ Đông sông Hàn. Theo giá tham khảo 11/2026: <strong>The Camellia Sơn Trà</strong> studio 27,8 – 31,4 m² khoảng 1,98 – 2,64 tỷ (sở hữu lâu dài), <strong>Symphony 5</strong> studio 30 – 33 m² từ khoảng 2,50 tỷ (50 năm), cách cầu Rồng 1,5 km. Muốn sở hữu lâu dài và nhận nhà sớm thì có <strong>Cora Tower</strong> ở Hòa Xuân, khoảng 10 phút vào trung tâm. Ở lõi Hải Châu, dự án mới đang bán đều từ khoảng 3,5 tỷ trở lên.</p>
{$sign}
</div>
<p>Nhiều khách hỏi Hiệp tìm căn hộ 2-3 tỷ gần trung tâm để ở cho tiện đi làm hoặc cho thuê người đi làm. Thực tế tháng 11/2026, căn hộ mới ở trung tâm Hải Châu đã vượt 3 tỷ, nên lựa chọn hợp lý là sang bờ Đông sông Hàn (Sơn Trà) hoặc xuống phía Nam (Hòa Xuân). Bài này so ba dự án đang bán, kèm giá, sở hữu và mốc nhận nhà.</p>
<!--hh-featured-->
<!--hh-img:img/ban-do/ban-do-can-ho-2-3-ty-gan-trung-tam.jpg|Bản đồ căn hộ 2-3 tỷ gần trung tâm Đà Nẵng: Symphony 5, The Camellia, Cora Tower so với cầu Rồng và các dự án trên 3 tỷ (Hoàng Hiệp vẽ trên nền OpenStreetMap)-->
<p><em>Trên bản đồ, Symphony 5 nằm bờ Đông sông Hàn, The Camellia ở Sơn Trà, Cora Tower ở Hòa Xuân; M Riverside và Danang Landmark sát cầu Rồng nhưng trên 3 tỷ.</em></p>

<h2>Bảng căn hộ 2-3 tỷ gần trung tâm Đà Nẵng</h2>
<table>
<thead><tr><th>Dự án</th><th>Vị trí</th><th>Căn trong tầm</th><th>Giá tham khảo 11/2026</th><th>Sở hữu</th><th>Nhận nhà (dự kiến)</th></tr></thead>
<tbody>
<tr><td><a href="/du-an/the-camellia-son-tra/">The Camellia Sơn Trà</a></td><td>Góc Lê Văn Lương – Lê Đức Thọ, Sơn Trà</td><td>Studio 27,8 – 31,4 m²</td><td>1,98 – 2,64 tỷ</td><td>Lâu dài</td><td>Quý 1/2028</td></tr>
<tr><td><a href="/du-an/symphony-5-sun-symphony-residence/">Symphony 5</a></td><td>Đường Lê Văn Duyệt, bờ Đông sông Hàn</td><td>Studio 30 – 33 m²</td><td>2,50 – 3,30 tỷ</td><td>50 năm</td><td>30/06/2028</td></tr>
<tr><td><a href="/du-an/cora-tower/">Cora Tower</a></td><td>Nguyễn Phước Lan – 29/3, Sun NeO City (Hòa Xuân)</td><td>Studio 32,3 m²</td><td>2,42 – 2,74 tỷ</td><td>Lâu dài</td><td>30/07/2027</td></tr>
</tbody>
</table>
<p>Symphony 5 và Cora Tower: giá giỏ hàng 11/2026, đã gồm VAT và phí bảo trì, chưa trừ chiết khấu. The Camellia: giá định hướng theo phương án vay hỗ trợ lãi suất, đã gồm VAT và kinh phí bảo trì.</p>

<h2>The Camellia Sơn Trà: căn hộ 2-3 tỷ gần trung tâm, sở hữu lâu dài</h2>
<p>The Camellia là tòa 25 tầng, 469 căn hộ ở góc ngã tư Lê Văn Lương – Lê Đức Thọ, phường Sơn Trà, dưới chân bán đảo Sơn Trà; MBLand phát triển, tổng thầu Delta. Đây là dự án có tổng tiền thấp nhất trong nhóm căn hộ 2-3 tỷ gần trung tâm: studio 27,8 – 31,4 m² khoảng 1,98 – 2,64 tỷ, nếu thanh toán sớm 95% còn khoảng 1,72 – 2,30 tỷ.</p>
<p>Căn 1PN+1 (1,5PN) 47 – 47,3 m² khoảng 3,28 – 4,11 tỷ theo phương án vay; thanh toán sớm 95% còn khoảng 2,85 – 3,58 tỷ, nên một phần căn 1,5PN cũng lọt tầm dưới 3 tỷ. Căn hộ sở hữu lâu dài, Sở Xây dựng đã xác nhận đủ điều kiện bán (công văn 13/7/2026), dự kiến bàn giao quý 1/2028. Vay đến 70%, hỗ trợ lãi suất 0% trong 18 tháng.</p>
<!--hh-img:img/the-camellia/the-camellia-phoi-canh-mat-tien-ngay.jpg|Căn hộ 2-3 tỷ gần trung tâm Đà Nẵng: tòa tháp The Camellia, góc Lê Văn Lương – Lê Đức Thọ, Sơn Trà (phối cảnh chủ đầu tư)-->

<h2>Symphony 5: sát sông Hàn, cách cầu Rồng 1,5 km</h2>
<p>Symphony 5 là mảnh ghép cuối của tổ hợp Sun Symphony Residence trên đường Lê Văn Duyệt, phường Sơn Trà (Nại Hiên Đông cũ), bờ Đông sông Hàn: cách cầu Rồng 1,5 km, biển Mỹ Khê 2,5 km, sân bay 6 km. Trong ba dự án, đây là căn hộ 2-3 tỷ gần trung tâm nhất tính theo khoảng cách tới cầu Rồng.</p>
<p>Tháp 31 tầng có 1.228 căn, trong đó 725 căn studio 30 – 33 m², giá giỏ hàng 11/2026 khoảng 2,50 – 3,30 tỷ – nghĩa là chỉ phần studio giá thấp nằm dưới 3 tỷ. Căn 1PN 46,4 – 47,8 m² đã khoảng 3,09 – 3,30 tỷ.</p>
<p>Hai điểm cần biết: Symphony 5 nằm trên đất thương mại dịch vụ, thời hạn 50 năm; căn bàn giao thô, muốn hoàn thiện liền tường thì cộng khoảng 10,1 triệu/m² với căn studio (theo đơn giá tuỳ chọn của chủ đầu tư). Nhận căn sử dụng dự kiến 30/06/2028 khi thanh toán tối thiểu 70%. Đọc thêm <a href="/phap-ly-symphony-5-so-huu-50-nam/">sở hữu 50 năm Symphony 5 nghĩa là gì</a> và <a href="/sun-symphony-5-o-dau-vi-tri/">Symphony 5 ở đâu</a>.</p>
<!--hh-img:img/sun-symphony-5/sun-symphony-5-tien-do-12-2026-toan-canh-ben-song-han.jpg|Công trường Symphony 5 tháng 12/2026 cạnh các tòa Sun Symphony đã xây, phía sau là sông Hàn và cầu Thuận Phước (ảnh thực tế)-->

<h2>Cora Tower: căn hộ 2-3 tỷ gần trung tâm, nhận nhà sớm nhất</h2>
<p>Cora Tower không nằm ở trung tâm mà ở giao lộ Nguyễn Phước Lan – đường 29/3, giữa khu đô thị Sun NeO City (Hòa Xuân). Bù lại, từ Sun NeO City vào trung tâm thành phố, cầu Rồng khoảng 10 phút qua cầu Hòa Xuân. Studio 32,3 m² khoảng 2,42 – 2,74 tỷ, sở hữu lâu dài, nhận nhà dự kiến 30/07/2027 – sớm nhất trong nhóm.</p>
<p>Với người cần căn hộ 2-3 tỷ gần trung tâm nhưng không muốn mua đất 50 năm và muốn có nhà ở ngay năm 2027, Cora Tower là phương án đáng cân nhắc. Giá từng loại căn xem bài <a href="/gia-cora-tower-da-nang-bao-nhieu/">giá Cora Tower bao nhiêu</a>.</p>

<h2>Vì sao Hải Châu không có căn hộ 2-3 tỷ gần trung tâm</h2>
<p>Lý do phải tìm căn hộ 2-3 tỷ gần trung tâm ở Sơn Trà hay Hòa Xuân là các dự án mới ở lõi Hải Châu và ven sông Hàn đều trên 3 tỷ:</p>
<ul>
<li><a href="/du-an/m-riverside-da-nang/">M Riverside</a> (số 6 đường 2/9, cách cầu Rồng khoảng 300 m): giá từ khoảng 3,5 tỷ.</li>
<li><a href="/du-an/peninsula-da-nang/">Peninsula Đà Nẵng</a> (Sơn Trà, ven sông Hàn): căn 2PN 77,6 m² khoảng 5,21 tỷ khi thanh toán nhanh, theo giá niêm yết 25/07/2026.</li>
<li><a href="/du-an/danang-landmark/">Danang Landmark</a>: căn 2PN chỉ từ khoảng 6,17 tỷ theo bảng giá đợt 4 ngày 15/12/2026, chưa gồm VAT và 2% kinh phí bảo trì.</li>
</ul>
<p>Nghĩa là với ngân sách 2-3 tỷ, muốn ở gần trung tâm thì phải chấp nhận căn nhỏ ở Sơn Trà, hoặc lùi xuống Hòa Xuân. Các dự án view sông Hàn ở tầm giá cao hơn có trong bài <a href="/can-ho-view-song-han-du-an-va-gia/">căn hộ view sông Hàn</a>.</p>

<h2>Chọn căn hộ 2-3 tỷ gần trung tâm theo nhu cầu</h2>
<table>
<thead><tr><th>Nhu cầu</th><th>Gợi ý</th><th>Lý do</th></tr></thead>
<tbody>
<tr><td>Ở lâu dài, sở hữu lâu dài</td><td>The Camellia</td><td>Studio từ khoảng 1,98 tỷ, hoàn thiện liền tường (căn 1PN+1 trở lên)</td></tr>
<tr><td>Cho thuê, cần sát sông Hàn</td><td>Symphony 5</td><td>Cách cầu Rồng 1,5 km, gần điểm ngắm pháo hoa DIFF</td></tr>
<tr><td>Cần nhà năm 2027</td><td>Cora Tower</td><td>Dự kiến bàn giao 30/07/2027, sở hữu lâu dài</td></tr>
</tbody>
</table>
<p>Nếu không bắt buộc ở gần trung tâm, anh chị nên xem thêm bài <a href="/2-3-ty-nen-mua-can-ho-nao-da-nang/">có 2-3 tỷ nên mua căn hộ nào</a> – Hiệp phân tích vì sao FourS Tower ở Ngũ Hành Sơn có nhiều loại căn dưới 3 tỷ hơn. Ai thích sát biển thì đọc bài <a href="/can-ho-2-3-ty-gan-bien-da-nang/">căn hộ 2-3 tỷ gần biển Đà Nẵng</a>.</p>

<h2>Nhận định của Hoàng Hiệp</h2>
<p>Trong nhóm căn hộ 2-3 tỷ gần trung tâm, Hiệp đánh giá The Camellia hợp người mua để ở nhờ sở hữu lâu dài và tổng tiền thấp; Symphony 5 hợp người mua cho thuê nhờ vị trí sông Hàn, nhưng cần tính thêm tiền hoàn thiện và chấp nhận thời hạn 50 năm. Hai dự án ra mắt và tiến độ đã được báo <a href="https://baodanang.vn/mbland-lua-chon-son-tra-phat-trien-du-an-the-camellia-son-tra-da-nang-3352846.html">Đà Nẵng</a> và <a href="https://vnexpress.net/tiem-nang-thuong-mai-tai-thuong-cang-sun-symphony-residence-da-nang-4776875.html">VnExpress</a> đưa tin.</p>
<p>Danh sách đủ 7 dự án có căn dưới 3 tỷ ở mọi khu vực xem tại bài <a href="/can-ho-duoi-3-ty-da-nang-du-an-dang-ban/">căn hộ dưới 3 tỷ Đà Nẵng</a>. Giá trong bài là giá tham khảo 11/2026, thay đổi theo tầng, hướng và đợt bán.</p>
{$cta('căn hộ 2-3 tỷ gần trung tâm')}
HTML
		,
		'seo'      => array(
			'seo_title' => 'Căn hộ 2-3 tỷ gần trung tâm Đà Nẵng: 3 dự án (11/2026)',
			'desc'      => 'Căn hộ 2-3 tỷ gần trung tâm Đà Nẵng: The Camellia Sơn Trà từ 1,98 tỷ, Symphony 5 bên sông Hàn từ 2,50 tỷ, Cora Tower – so giá, sở hữu, bàn giao 11/2026.',
			'points'    => array(
				'Căn hộ 2-3 tỷ gần trung tâm chủ yếu là studio ở Sơn Trà, bờ Đông sông Hàn',
				'The Camellia studio 1,98 – 2,64 tỷ (lâu dài); Symphony 5 studio 2,50 – 3,30 tỷ (50 năm); Cora Tower studio 2,42 – 2,74 tỷ',
				'Lõi Hải Châu: M Riverside từ khoảng 3,5 tỷ, Danang Landmark 2PN từ khoảng 6,17 tỷ',
			),
			'faq'       => array(
				array( 'Căn hộ 2-3 tỷ gần trung tâm Đà Nẵng có những dự án nào?', 'Theo giá tham khảo 11/2026: The Camellia Sơn Trà (studio 1,98 – 2,64 tỷ), Symphony 5 (studio từ khoảng 2,50 tỷ) và Cora Tower ở Hòa Xuân (studio 2,42 – 2,74 tỷ, khoảng 10 phút vào trung tâm).' ),
				array( 'Hải Châu còn căn hộ mới dưới 3 tỷ không?', 'Trong các dự án mới đang bán thì không: M Riverside từ khoảng 3,5 tỷ, Danang Landmark 2PN từ khoảng 6,17 tỷ (chưa VAT, bảo trì).' ),
				array( 'Symphony 5 sở hữu bao lâu?', 'Symphony 5 nằm trên đất thương mại dịch vụ, thời hạn 50 năm; The Camellia và Cora Tower sở hữu lâu dài.' ),
				array( 'Căn hộ 2-3 tỷ gần trung tâm nào nhận nhà sớm nhất?', 'Cora Tower dự kiến 30/07/2027; The Camellia quý 1/2028; Symphony 5 dự kiến 30/06/2028 khi thanh toán 70%.' ),
			),
		),
		'sources'  => array( 'https://baodanang.vn/mbland-lua-chon-son-tra-phat-trien-du-an-the-camellia-son-tra-da-nang-3352846.html', 'https://vnexpress.net/tiem-nang-thuong-mai-tai-thuong-cang-sun-symphony-residence-da-nang-4776875.html', 'https://cafeland.vn/du-an/du-an-sun-symphony-residence-da-nang-4336.html' ),
	);
	return $posts;
}
