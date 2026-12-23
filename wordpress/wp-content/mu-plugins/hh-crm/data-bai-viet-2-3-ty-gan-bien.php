<?php
/**
 * NHÁP – "Căn hộ 2-3 tỷ gần biển Đà Nẵng".
 * Số liệu: data-sun-saphia.php (vị trí, quy mô, giá dự kiến 28/10/2026, thời hạn 50 năm, bàn giao 11/2028),
 * data-camellia-11-2026.php, data-du-an-moi-a.php, bài tien-ich-noi-khu-fpt-plaza-4 (3 phút bãi tắm Tân Trà theo sơ đồ CĐT),
 * data-fours-f1-f5.php, data-bai-viet-tuan-03-04.php (FourS cách biển vài phút), bài can-ho-duoi-3-ty-da-nang-du-an-dang-ban.
 * Chờ anh Hiệp trả lời "đăng" – 'schedule' để 2099.
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'hh_news_posts', 'hh_posts_nhap_can_ho_2_3_ty_gan_bien' );
function hh_posts_nhap_can_ho_2_3_ty_gan_bien( $posts ) {
	$sign = '<p><small>Tổng hợp: Hoàng Hiệp – môi giới bất động sản Đà Nẵng hơn 15 năm, từ giỏ hàng và tài liệu chủ đầu tư · giá tham khảo 11/2026. Giá thay đổi theo đợt mở bán.</small></p>';
	$cta  = static fn( $name ) => '<p>Cần bảng giá từng căn, mặt bằng tầng và phiếu tính dòng tiền ' . $name . ', liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo). Hiệp gửi giỏ hàng mới nhất và so sánh với các dự án cùng tầm giá.</p>';

	$posts[] = array(
		'slug'     => 'can-ho-2-3-ty-gan-bien-da-nang',
		'title'    => 'Căn hộ 2-3 tỷ gần biển Đà Nẵng: Sun Saphia Residence, The Camellia, FPT Plaza 4 (giá 11/2026)',
		'excerpt'  => 'Căn hộ 2-3 tỷ gần biển Đà Nẵng tháng 11/2026: Sun Saphia Residence sát biển Sơn Thủy (studio giá dự kiến 2,13 – 2,85 tỷ, 50 năm), The Camellia chân bán đảo Sơn Trà, FPT Plaza 4, FourS Tower sở hữu lâu dài.',
		'keyword'  => 'căn hộ 2-3 tỷ gần biển',
		'keywords_extra' => array( 'studio gần biển Đà Nẵng 2-3 tỷ', 'căn hộ biển Sơn Thủy giá', 'căn hộ gần biển sở hữu lâu dài' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2099-01-01 00:00', // NHÁP – chờ anh Hiệp trả lời "đăng".
		'category' => 'Thị trường',
		'tags'     => array( 'Căn hộ Đà Nẵng', 'Căn hộ ven biển', 'Giá căn hộ Đà Nẵng', 'Sun Saphia Residence' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-cdt-ven-bien-son-thuy-ho-nuoc.jpg',
		'image_alt' => 'Căn hộ 2-3 tỷ gần biển Đà Nẵng: Sun Saphia Residence bên biển Sơn Thủy lúc hoàng hôn (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<div class="hh-answer">
<p><strong>Căn hộ 2-3 tỷ gần biển Đà Nẵng</strong> tháng 11/2026 có hai nhóm. Sát biển nhất là <strong>Sun Saphia Residence</strong> ở biển Sơn Thủy: studio 30 m² tầng 15 giá dự kiến khoảng 2,13 – 2,85 tỷ (chưa VAT, bảo trì), thời hạn 50 năm. Nếu cần sở hữu lâu dài thì xem <strong>The Camellia Sơn Trà</strong> (studio 1,98 – 2,64 tỷ, chân bán đảo Sơn Trà), <strong>FPT Plaza 4</strong> (1PN từ khoảng 2,1 tỷ) hoặc <strong>FourS Tower</strong> (studio từ khoảng 1,77 tỷ) – lùi vào trong vài phút đi biển.</p>
{$sign}
</div>
<p>Khách mua căn hộ 2-3 tỷ gần biển thường có hai mục đích: cho thuê khách du lịch hoặc có chỗ nghỉ ven biển cho gia đình. Với hai mục đích này, điều cần cân nhắc nhất là đánh đổi giữa vị trí sát biển và thời hạn sở hữu. Bài này đặt các lựa chọn cạnh nhau theo giá tham khảo 11/2026 để anh chị chọn nhanh.</p>
<!--hh-featured-->
<!--hh-img:img/ban-do/ban-do-can-ho-2-3-ty-gan-bien.jpg|Bản đồ căn hộ 2-3 tỷ gần biển Đà Nẵng: Sun Saphia, The Camellia, FPT Plaza 4 và FourS Tower so với các bãi biển (Hoàng Hiệp vẽ trên nền OpenStreetMap)-->
<p><em>Bản đồ cho thấy Sun Saphia gần bãi tắm Sơn Thủy, FPT Plaza 4 ở FPT City phía Nam, The Camellia ở Sơn Trà và FourS Tower bên sông Cổ Cò, cách biển vài phút.</em></p>

<h2>Bảng căn hộ 2-3 tỷ gần biển Đà Nẵng</h2>
<table>
<thead><tr><th>Dự án</th><th>Gần biển</th><th>Căn trong tầm</th><th>Giá tham khảo 11/2026</th><th>Sở hữu</th><th>Nhận nhà (dự kiến)</th></tr></thead>
<tbody>
<tr><td><a href="/du-an/sun-saphia-residence/">Sun Saphia Residence</a></td><td>Đường Trường Sa, đối diện công viên bãi tắm Sơn Thủy</td><td>Studio 30 m² tầng 15</td><td>2,13 – 2,85 tỷ (giá dự kiến 28/10/2026, có vay, chưa VAT và 2% bảo trì)</td><td>50 năm</td><td>11/2028</td></tr>
<tr><td><a href="/du-an/the-camellia-son-tra/">The Camellia Sơn Trà</a></td><td>Dưới chân bán đảo Sơn Trà, thuận tiện ra biển</td><td>Studio 27,8 – 31,4 m²</td><td>1,98 – 2,64 tỷ</td><td>Lâu dài</td><td>Quý 1/2028</td></tr>
<tr><td><a href="/du-an/fpt-plaza-4/">FPT Plaza 4</a></td><td>Khoảng 3 phút tới bãi tắm Tân Trà (sơ đồ chủ đầu tư)</td><td>1PN, 1PN+1 45,5 – 50,1 m²</td><td>Từ khoảng 2,1 tỷ</td><td>Lâu dài</td><td>Quý IV/2027</td></tr>
<tr><td><a href="/du-an/fours-tower/">FourS Tower</a></td><td>Gần sông Cổ Cò, cách biển vài phút</td><td>Studio 30,5 – 34,9 m²; 1PN+ 45,2 m²</td><td>Studio 1,77 – 2,58 tỷ; 1PN+ từ 2,69 tỷ</td><td>Lâu dài</td><td>31/3/2028</td></tr>
</tbody>
</table>
<p>Giá căn hộ 2-3 tỷ gần biển trong bảng chưa trừ chiết khấu riêng từng đợt. FourS Tower: giá thấp là phương án thanh toán sớm, giá cao là phương án vay, đã gồm VAT và kinh phí bảo trì. The Camellia: giá định hướng theo phương án vay, đã gồm VAT và kinh phí bảo trì.</p>

<h2>Sun Saphia Residence: căn hộ 2-3 tỷ gần biển nhất</h2>
<p>Sun Saphia Residence (Sun Group) nằm phía Tây đường Trường Sa, giao lộ Võ Nguyên Giáp – Nguyễn Đức Thuận – Trường Sa, khu bãi tắm Sơn Thủy – đoạn biển giữa Mỹ Khê và Non Nước. Phía trước là công viên công cộng khoảng 2,45 ha trên phần đất thu hồi từ dự án Hòn Ngọc Á Châu; cách ga LRT 09 (dự kiến) khoảng 500 m, cách Sun Galaxy, Đà Nẵng Downtown khoảng 4 km.</p>
<!--hh-img:img/sun-saphia/sun-saphia-so-do-vi-tri.jpg|Căn hộ 2-3 tỷ gần biển Đà Nẵng: sơ đồ vị trí Sun Saphia Residence, đường Trường Sa, công viên bãi tắm Sơn Thủy (Hoàng Hiệp vẽ minh hoạ)-->
<p>Tháp 30 tầng có 782 căn, trong đó 513 căn studio 30 – 31 m². Theo thông tin chủ đầu tư ngày 28/10/2026, studio 30 m² tầng 15 có giá dự kiến khoảng 2,13 tỷ (dãy phía sau), 2,37 tỷ (cánh bên) và 2,85 tỷ (dãy mặt biển) – giá phương án có vay, chưa gồm VAT và 2% kinh phí bảo trì. Cộng hai khoản này, tổng tiền thực trả cao hơn con số trên; căn dãy mặt biển có thể vượt 3 tỷ. Bảng giá chính thức theo từng đợt mở bán.</p>
<h3>Sun Saphia: 50 năm, không phải sở hữu lâu dài</h3>
<p>Đây là điểm cần nói thẳng khi chọn căn hộ 2-3 tỷ gần biển. Sun Saphia Residence có thời hạn 50 năm kể từ 17/09/2026 (thời hạn dự án); công trình cấp I, niên hạn sử dụng 100 năm. Bàn giao dự kiến 11/2028, hoàn thiện cơ bản. Đổi lại thời hạn ngắn hơn là vị trí sát biển, hợp cho thuê ngắn ngày. Đọc thêm bài <a href="/co-nen-mua-sun-saphia-residence-uu-nhuoc-diem/">có nên mua Sun Saphia Residence</a> và <a href="/phap-ly-symphony-5-so-huu-50-nam/">sở hữu 50 năm nghĩa là gì</a>.</p>

<h2>The Camellia: căn hộ 2-3 tỷ gần biển Sơn Trà, sở hữu lâu dài</h2>
<p>The Camellia là tòa 25 tầng, 469 căn hộ sở hữu lâu dài ở góc Lê Văn Lương – Lê Đức Thọ, phường Sơn Trà, dưới chân bán đảo Sơn Trà, thuận tiện ra biển. Studio 27,8 – 31,4 m² khoảng 1,98 – 2,64 tỷ, thanh toán sớm 95% còn khoảng 1,72 – 2,30 tỷ – tổng tiền thấp hơn Sun Saphia.</p>
<p>Dự án đã được Sở Xây dựng xác nhận đủ điều kiện bán (13/7/2026), dự kiến bàn giao quý 1/2028, có hồ bơi trong nhà, phòng gym, yoga và công viên trên cao. Với người cần căn hộ 2-3 tỷ gần biển mà vẫn muốn sở hữu lâu dài, đây là lựa chọn Hiệp hay giới thiệu.</p>
<!--hh-img:img/the-camellia/the-camellia-phoi-canh-ben-bai-bien-hoang-hon.jpg|Căn hộ 2-3 tỷ gần biển ở Sơn Trà: The Camellia dưới chân bán đảo Sơn Trà lúc hoàng hôn (phối cảnh chủ đầu tư)-->

<h2>FPT Plaza 4 và FourS Tower: lùi vào trong, giá mềm hơn</h2>
<p>Nếu căn hộ 2-3 tỷ gần biển không bắt buộc phải nhìn thẳng ra biển, có thể xem thêm hai dự án này. Chúng không sát biển nhưng đi biển chỉ vài phút, sở hữu lâu dài và có căn có phòng ngủ riêng dưới 3 tỷ:</p>
<ul>
<li><strong>FPT Plaza 4</strong> (FPT City, Ngũ Hành Sơn): theo sơ đồ chủ đầu tư, khoảng 3 phút tới bãi tắm Tân Trà. Căn 1PN từ khoảng 2,1 tỷ, đã gồm hoàn thiện nội thất liền tường; bàn giao dự kiến quý IV/2027.</li>
<li><strong>FourS Tower</strong> (ngã tư Nguyễn Phước Lan – Minh Mạng, Sun Riverpolis): gần sông Cổ Cò, cách biển vài phút. Studio 30,5 – 34,9 m² khoảng 1,77 – 2,58 tỷ, 1PN+ 45,2 m² từ khoảng 2,69 tỷ; đóng 70% là nhận nhà, dự kiến 31/3/2028.</li>
</ul>
<p>Vì sao Hiệp xếp FourS Tower là lựa chọn chính cho tầm tiền này, xem bài <a href="/2-3-ty-nen-mua-can-ho-nao-da-nang/">có 2-3 tỷ nên mua căn hộ nào</a>.</p>

<h2>Chọn căn hộ 2-3 tỷ gần biển theo mục đích</h2>
<table>
<thead><tr><th>Mục đích</th><th>Gợi ý</th><th>Đánh đổi</th></tr></thead>
<tbody>
<tr><td>Cho thuê khách du lịch ngắn ngày</td><td>Sun Saphia Residence</td><td>Sát biển, nhưng thời hạn 50 năm, giá chưa VAT</td></tr>
<tr><td>Nhà nghỉ biển, sở hữu lâu dài</td><td>The Camellia</td><td>Tổng tiền thấp, nhưng chủ yếu là studio</td></tr>
<tr><td>Ở gia đình, cần phòng ngủ riêng</td><td>FPT Plaza 4, FourS Tower</td><td>Lùi vào trong, đi biển vài phút</td></tr>
</tbody>
</table>
<p>Giá mua, giá thuê studio ven biển các khu Mỹ Khê, Sơn Thủy, Non Nước có trong bài <a href="/studio-ven-bien-da-nang-gia-mua-gia-thue-2026/">studio ven biển Đà Nẵng</a>. Muốn so hai dự án studio 50 năm ven biển và ven sông, đọc bài <a href="/sun-saphia-hay-symphony-5-mua-studio-cho-thue/">Sun Saphia hay Symphony 5</a>.</p>

<h2>Lưu ý khi mua căn hộ 2-3 tỷ gần biển</h2>
<ol>
<li>So theo tổng tiền thực trả: giá Sun Saphia hiện là giá dự kiến chưa VAT và bảo trì, giá FourS, The Camellia đã gồm.</li>
<li>Hỏi rõ thời hạn sở hữu trong hợp đồng: 50 năm hay lâu dài.</li>
<li>Căn bàn giao hoàn thiện cơ bản cần thêm tiền làm bếp, thiết bị vệ sinh, nội thất cho thuê.</li>
<li>Căn hộ ven biển cần tính chi phí bảo trì do hơi muối.</li>
</ol>
<p>Kế hoạch đường sắt đô thị qua khu ven biển từng được <a href="https://tuoitre.vn/tuyen-duong-sat-do-thi-da-nang-se-khoi-cong-vao-thang-2-2027-20260420182515178.htm">Tuổi Trẻ</a> đưa tin. Nếu ưu tiên gần trung tâm hơn gần biển, xem bài <a href="/can-ho-2-3-ty-gan-trung-tam-da-nang/">căn hộ 2-3 tỷ gần trung tâm Đà Nẵng</a>; danh sách đủ 7 dự án có căn dưới 3 tỷ có trong bài <a href="/can-ho-duoi-3-ty-da-nang-du-an-dang-ban/">căn hộ dưới 3 tỷ Đà Nẵng</a>.</p>
<p>Giá căn hộ 2-3 tỷ gần biển trong bài là giá tham khảo 11/2026, thay đổi theo tầng, hướng và đợt mở bán.</p>
{$cta('căn hộ 2-3 tỷ gần biển')}
HTML
		,
		'seo'      => array(
			'seo_title' => 'Căn hộ 2-3 tỷ gần biển Đà Nẵng: 4 lựa chọn (11/2026)',
			'desc'      => 'Căn hộ 2-3 tỷ gần biển Đà Nẵng: Sun Saphia sát biển Sơn Thủy từ 2,13 tỷ (50 năm), The Camellia Sơn Trà từ 1,98 tỷ sở hữu lâu dài – so giá 11/2026.',
			'points'    => array(
				'Căn hộ 2-3 tỷ gần biển sát nhất: Sun Saphia Residence, studio 30 m² giá dự kiến 2,13 – 2,85 tỷ (chưa VAT, bảo trì), 50 năm',
				'Sở hữu lâu dài: The Camellia studio 1,98 – 2,64 tỷ; FPT Plaza 4 1PN từ 2,1 tỷ; FourS Tower studio từ 1,77 tỷ',
				'Giá tham khảo 11/2026; Sun Saphia bàn giao dự kiến 11/2028',
			),
			'faq'       => array(
				array( 'Căn hộ 2-3 tỷ gần biển Đà Nẵng có những dự án nào?', 'Theo giá tham khảo 11/2026: Sun Saphia Residence (biển Sơn Thủy), The Camellia Sơn Trà, FPT Plaza 4 và FourS Tower.' ),
				array( 'Sun Saphia Residence studio giá bao nhiêu?', 'Theo thông tin chủ đầu tư ngày 28/10/2026, studio 30 m² tầng 15 giá dự kiến khoảng 2,13 – 2,85 tỷ (phương án có vay, chưa VAT và 2% bảo trì).' ),
				array( 'Sun Saphia Residence sở hữu bao lâu?', 'Thời hạn 50 năm kể từ 17/09/2026; công trình cấp I, niên hạn sử dụng 100 năm.' ),
				array( 'Căn hộ 2-3 tỷ gần biển nào sở hữu lâu dài?', 'The Camellia Sơn Trà, FPT Plaza 4 và FourS Tower là căn hộ sở hữu lâu dài.' ),
			),
		),
		'sources'  => array( 'https://www.vietnamplus.vn/da-nang-xay-cong-vien-tren-dien-tich-dat-thu-hoi-tu-du-an-hon-ngoc-a-chau-post1122567.vnp', 'https://tuoitre.vn/tuyen-duong-sat-do-thi-da-nang-se-khoi-cong-vao-thang-2-2027-20260420182515178.htm' ),
	);
	return $posts;
}
