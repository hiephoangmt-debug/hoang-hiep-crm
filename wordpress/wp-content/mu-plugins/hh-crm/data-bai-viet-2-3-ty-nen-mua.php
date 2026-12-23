<?php
/**
 * NHÁP – Bài phân tích "Có 2-3 tỷ nên mua căn hộ nào ở Đà Nẵng" (nghiêng về FourS Tower).
 * Số liệu lấy từ dữ liệu trên web: data-fours-f1-f5.php, data-sun-group-da-nang.php, data-fours-tien-do-12-2026.php,
 * data-camellia-11-2026.php, data-gio-hang-cora-symphony5-11-2026.php, data-sun-symphony-5-11-2026.php, data-sun-saphia.php,
 * bài can-ho-duoi-3-ty-da-nang-du-an-dang-ban (giá 11/2026), bài tien-ich-noi-khu-fpt-plaza-4. Không thêm số mới.
 * Chờ anh Hiệp trả lời "đăng" – 'schedule' để 2099.
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'hh_news_posts', 'hh_posts_nhap_2_3_ty_nen_mua' );
function hh_posts_nhap_2_3_ty_nen_mua( $posts ) {
	$sign = '<p><small>Tổng hợp: Hoàng Hiệp – môi giới bất động sản Đà Nẵng hơn 15 năm, từ giỏ hàng và tài liệu chủ đầu tư · giá tham khảo 11/2026. Giá thay đổi theo đợt mở bán.</small></p>';
	$cta  = static fn( $name ) => '<p>Cần bảng giá từng căn, mặt bằng tầng và phiếu tính dòng tiền ' . $name . ', liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo). Hiệp gửi giỏ hàng mới nhất và so sánh với các dự án cùng tầm giá.</p>';

	$posts[] = array(
		'slug'     => '2-3-ty-nen-mua-can-ho-nao-da-nang',
		'title'    => 'Có 2-3 tỷ nên mua căn hộ nào ở Đà Nẵng? Hiệp chọn FourS Tower và lý do (giá 11/2026)',
		'excerpt'  => 'Có 2-3 tỷ nên mua căn hộ nào ở Đà Nẵng: so sánh FourS Tower, The Camellia, FPT Plaza 4, Cora Tower, Symphony 5, Sun Saphia theo giá 11/2026, sở hữu, bàn giao. Vì sao Hiệp nghiêng về FourS Tower.',
		'keyword'  => '2-3 tỷ nên mua căn hộ nào',
		'keywords_extra' => array( 'có 2-3 tỷ mua căn hộ Đà Nẵng', 'FourS Tower 2-3 tỷ', 'căn hộ sở hữu lâu dài dưới 3 tỷ' ),
		'project'  => 'fours-tower',
		'schedule' => '2099-01-01 00:00', // NHÁP – chờ anh Hiệp trả lời "đăng".
		'category' => 'Thị trường',
		'tags'     => array( 'Căn hộ Đà Nẵng', 'Giá căn hộ Đà Nẵng', 'FourS Tower', 'Ngũ Hành Sơn' ),
		'image'    => 'plugin:img/fours-tower/fours-tower-phoi-canh-ban-ngay.jpg',
		'image_alt' => '2-3 tỷ nên mua căn hộ nào ở Đà Nẵng: cụm tháp FourS Tower ban ngày, Ngũ Hành Sơn (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<div class="hh-answer">
<p><strong>Có 2-3 tỷ nên mua căn hộ nào ở Đà Nẵng?</strong> Theo giá tham khảo 11/2026, nếu mua để ở lâu dài hoặc cho thuê dài hạn, Hiệp nghiêng về <strong>FourS Tower</strong> (Sun Group, Ngũ Hành Sơn): sở hữu lâu dài, studio từ khoảng 1,77 tỷ (Tòa F1, thanh toán sớm), có cả căn 1PN+ dưới 3 tỷ, chỉ cần đóng 70% là nhận nhà. Muốn gần trung tâm thì xem Sơn Trà; muốn sát biển thì xem nhóm ven biển Sơn Thủy.</p>
{$sign}
</div>
<p>Câu hỏi "2-3 tỷ nên mua căn hộ nào" Hiệp nhận gần như mỗi ngày. Tầm tiền này ở Đà Nẵng hiện mua được studio hoặc căn 1 phòng ngủ ở dự án mới, nên cái cần chọn không chỉ là giá mà là sở hữu bao lâu, khi nào nhận nhà và cần thêm bao nhiêu tiền hoàn thiện. Bài này đặt các lựa chọn cạnh nhau rồi giải thích vì sao Hiệp chọn FourS Tower.</p>
<!--hh-featured-->
<!--hh-img:img/ban-do/ban-do-can-ho-2-3-ty-da-nang.jpg|Bản đồ vị trí căn hộ 2-3 tỷ Đà Nẵng: FourS Tower ở Ngũ Hành Sơn, các dự án gần trung tâm, gần biển và dự án trên 3 tỷ (Hoàng Hiệp vẽ trên nền OpenStreetMap)-->
<p><em>Bản đồ trên giúp anh chị hình dung nhanh: FourS Tower nằm giữa Hòa Xuân và biển Sơn Thủy, nhóm gần trung tâm ở Sơn Trà và Hòa Xuân, nhóm gần biển ở Sơn Thủy và FPT City; các dự án sát cầu Rồng đều trên 3 tỷ.</em></p>

<h2>Có 2-3 tỷ nên mua căn hộ nào: bảng so sánh nhanh</h2>
<p>Để trả lời 2-3 tỷ nên mua căn hộ nào, Hiệp so 7 dự án đang bán. Giá dưới đây là giá tham khảo 11/2026 theo giỏ hàng và tài liệu chủ đầu tư, chưa trừ chiết khấu riêng từng đợt.</p>
<table>
<thead><tr><th>Dự án</th><th>Căn trong tầm 2-3 tỷ</th><th>Giá tham khảo 11/2026</th><th>Sở hữu</th><th>Nhận nhà (dự kiến)</th></tr></thead>
<tbody>
<tr><td><a href="/du-an/fours-tower-f1-thap-tung/">FourS Tower F1</a></td><td>Studio 30,5 m²</td><td>1,77 – 2,58 tỷ</td><td>Lâu dài</td><td>31/3/2028</td></tr>
<tr><td><a href="/du-an/fours-tower-f5-thap-cuc/">FourS Tower F5</a></td><td>Studio 34,9 m²; 1PN+ 45,2 m²; 1PN 46,7 m²</td><td>1,96 – 2,34 tỷ; 1PN+ từ 2,69 tỷ; 1PN khoảng 2,91 tỷ</td><td>Lâu dài</td><td>31/3/2028</td></tr>
<tr><td><a href="/du-an/the-camellia-son-tra/">The Camellia Sơn Trà</a></td><td>Studio 27,8 – 31,4 m²</td><td>1,98 – 2,64 tỷ</td><td>Lâu dài</td><td>Quý 1/2028</td></tr>
<tr><td><a href="/du-an/fpt-plaza-4/">FPT Plaza 4</a></td><td>1PN, 1PN+1 45,5 – 50,1 m²</td><td>Từ khoảng 2,1 tỷ</td><td>Lâu dài</td><td>Quý IV/2027</td></tr>
<tr><td><a href="/du-an/cora-tower/">Cora Tower</a></td><td>Studio 32,3 m²</td><td>2,42 – 2,74 tỷ</td><td>Lâu dài</td><td>30/07/2027</td></tr>
<tr><td><a href="/du-an/symphony-5-sun-symphony-residence/">Symphony 5</a></td><td>Studio 30 – 33 m²</td><td>Từ khoảng 2,50 tỷ</td><td>50 năm</td><td>30/06/2028</td></tr>
<tr><td><a href="/du-an/sun-saphia-residence/">Sun Saphia Residence</a></td><td>Studio 30 m² tầng 15</td><td>2,13 – 2,85 tỷ (giá dự kiến 28/10/2026, chưa VAT, bảo trì)</td><td>50 năm</td><td>11/2028</td></tr>
</tbody>
</table>
<p>FourS Tower F1, F5: giá thấp là phương án thanh toán sớm, giá cao là phương án vay; đã gồm VAT và kinh phí bảo trì. Danh sách đầy đủ 7 dự án có căn dưới 3 tỷ xem tại bài <a href="/can-ho-duoi-3-ty-da-nang-du-an-dang-ban/">căn hộ dưới 3 tỷ Đà Nẵng</a>.</p>

<h2>2-3 tỷ nên mua căn hộ nào: vì sao Hiệp nghiêng về FourS Tower</h2>
<p>Khi khách hỏi 2-3 tỷ nên mua căn hộ nào để giữ lâu, Hiệp thường bắt đầu từ FourS Tower vì dự án gom được nhiều điểm cộng nhất trong cùng một tầm tiền.</p>
<h3>1. Sở hữu lâu dài, pháp lý rõ</h3>
<p>FourS Tower là căn hộ sở hữu lâu dài. Theo hồ sơ chủ đầu tư, dự án đã đủ điều kiện bán (văn bản Sở Xây dựng ngày 19/9/2026), có sổ đỏ từng lô và bảo lãnh ngân hàng Techcombank. Với người mua để ở hoặc để lại cho con, đây là tiêu chí đầu tiên khi xét 2-3 tỷ nên mua căn hộ nào, và là điểm khác lớn so với nhóm 50 năm như Symphony 5, Sun Saphia.</p>
<h3>2. Nhiều loại căn nằm trong tầm 2-3 tỷ</h3>
<p>Ít dự án có cả studio lẫn căn có phòng ngủ riêng dưới 3 tỷ, nên với người đang phân vân 2-3 tỷ nên mua căn hộ nào, FourS Tower cho nhiều lựa chọn hơn. Ở FourS Tower, Tòa F1 có studio 30,5 m² khoảng 1,77 – 2,58 tỷ; Tòa F5 có studio 34,9 m² khoảng 1,96 – 2,34 tỷ, căn 1PN+ 45,2 m² từ khoảng 2,69 tỷ và căn 1PN 46,7 m² khoảng 2,91 tỷ. Căn 1PN+1 53,8 m² cũng chỉ từ khoảng 2,81 – 2,89 tỷ nếu thanh toán sớm.</p>
<h3>3. Dòng tiền nhẹ, đóng 70% là nhận nhà</h3>
<p>Theo chính sách bán hàng 01/FT/SPG/04-2026: đặt cọc 100 triệu, trả 15% khi ký, sau đó mỗi đợt khoảng 5%; đủ 70% là nhận nhà (dự kiến 31/3/2028), 30% còn lại giãn tới năm 2030. Ngân hàng cho vay tối đa 70%, chủ đầu tư hỗ trợ lãi suất tới 30 tháng (không muộn hơn 30/4/2029), ân hạn nợ gốc. Không vay thì được chiết khấu 5%, trả trước hạn được tính 8%/năm. Chi tiết tại bài <a href="/chinh-sach-fours-tower-thanh-toan-vay-ngan-hang/">chính sách thanh toán FourS Tower</a>.</p>
<!--hh-img:img/fours-tower/fours-tower-f2-view-song-bien.jpg|Có 2-3 tỷ nên mua căn hộ nào: từ FourS Tower nhìn ra sông Cổ Cò và biển (phối cảnh chủ đầu tư)-->
<h3>4. Vị trí trung tâm khu Nam Đà Nẵng</h3>
<p>Bốn tháp Mai, Trúc, Cúc, Tùng cao 20 tầng, tổng 2.394 căn, nằm ở ngã tư Nguyễn Phước Lan – Minh Mạng, thuộc đại đô thị Sun Riverpolis (Hòa Quý cũ, Ngũ Hành Sơn). Từ dự án ra sông Cổ Cò vài phút, đi biển và danh thắng Ngũ Hành Sơn thuận tiện. Tiện ích nội khu có hồ bơi bốn mùa, gym, yoga, spa, khu vui chơi trẻ em và thương mại tầng đế.</p>

<h2>FourS Tower: những điểm cần biết trước khi xuống tiền</h2>
<p>Để trả lời đúng câu hỏi 2-3 tỷ nên mua căn hộ nào, Hiệp cũng nói rõ các điểm trừ của FourS Tower:</p>
<ul>
<li><strong>Giá thấp nhất là giá thanh toán sớm.</strong> Ví dụ studio rẻ nhất Tòa F1: khoảng 1,77 tỷ khi trả sớm, khoảng 2,12 tỷ khi vay.</li>
<li><strong>Bàn giao hoàn thiện cơ bản.</strong> Khách tự trang bị tủ bếp, thiết bị bếp, thiết bị vệ sinh, bình nóng lạnh và đồ rời, nên cần để riêng một khoản.</li>
<li><strong>Nhận nhà muộn hơn vài dự án khác.</strong> Cora Tower dự kiến 30/07/2027, FPT Plaza 4 quý IV/2027, còn FourS F1, F5 là 31/3/2028 và Tòa F2 là 31/5/2028.</li>
<li><strong>Đang thi công.</strong> Ảnh flycam 12/2026 cho thấy công trường thi công đồng loạt với nhiều cẩu tháp, một tòa đang dựng khung cột các tầng thấp, các khu khác đang làm móng, sàn tầng 1.</li>
</ul>
<!--hh-img:img/fours-tower/fours-tower-tien-do-12-2026-toan-canh-song-co-co.jpg|Tiến độ FourS Tower tháng 12/2026 – công trường nhiều cẩu tháp, phía xa là sông và trung tâm Đà Nẵng (ảnh thực tế)-->
<p>Anh chị đang cân nhắc kỹ hơn thì đọc thêm bài <a href="/co-nen-mua-can-ho-fours-tower/">có nên mua FourS Tower</a>.</p>

<h2>Khi nào không nên chọn FourS Tower</h2>
<p>Không phải ai hỏi 2-3 tỷ nên mua căn hộ nào cũng hợp FourS Tower. Hiệp sẽ gợi ý dự án khác trong ba trường hợp:</p>
<ul>
<li><strong>Cần nhận nhà sớm:</strong> Cora Tower (Hòa Xuân, studio 32,3 m² khoảng 2,42 – 2,74 tỷ, dự kiến 30/07/2027) hoặc FPT Plaza 4 (1PN từ khoảng 2,1 tỷ, quý IV/2027).</li>
<li><strong>Cần gần trung tâm, sông Hàn:</strong> The Camellia hoặc Symphony 5 ở Sơn Trà – xem bài <a href="/can-ho-2-3-ty-gan-trung-tam-da-nang/">căn hộ 2-3 tỷ gần trung tâm Đà Nẵng</a>.</li>
<li><strong>Cần sát biển để cho thuê ngắn ngày:</strong> Sun Saphia Residence ở biển Sơn Thủy – xem bài <a href="/can-ho-2-3-ty-gan-bien-da-nang/">căn hộ 2-3 tỷ gần biển Đà Nẵng</a>.</li>
</ul>

<h2>Có 2-3 tỷ nên mua căn hộ nào theo mục đích</h2>
<table>
<thead><tr><th>Mục đích</th><th>Gợi ý của Hiệp</th><th>Lý do</th></tr></thead>
<tbody>
<tr><td>Ở lâu dài, để lại cho con</td><td>FourS Tower F5 (1PN+, 1PN)</td><td>Sở hữu lâu dài, có phòng ngủ riêng dưới 3 tỷ</td></tr>
<tr><td>Vốn ít, cần dòng tiền nhẹ</td><td>FourS Tower F1 (studio)</td><td>Tổng tiền thấp, đóng 70% là nhận nhà</td></tr>
<tr><td>Cần nhà sớm</td><td>Cora Tower, FPT Plaza 4</td><td>Dự kiến bàn giao trong năm 2027</td></tr>
<tr><td>Gần trung tâm</td><td>The Camellia, Symphony 5</td><td>Sơn Trà, bờ Đông sông Hàn</td></tr>
<tr><td>Cho thuê ngắn ngày ven biển</td><td>Sun Saphia Residence</td><td>Sát biển Sơn Thủy, nhưng sở hữu 50 năm</td></tr>
</tbody>
</table>

<h2>Tính vốn tự có cho căn 2-3 tỷ</h2>
<p>Trước khi chốt 2-3 tỷ nên mua căn hộ nào, anh chị nên tính vốn tự có. Ví dụ một căn 2,5 tỷ, vay 70% (khoảng 1,75 tỷ) thì vốn tự có khoảng 750 triệu, đóng dần theo tiến độ (Hiệp tự tính, chưa trừ chiết khấu). Với FourS Tower, giai đoạn hỗ trợ lãi suất giúp người mua chưa phải gánh lãi ngay. Cộng thêm chi phí hoàn thiện bếp, thiết bị vệ sinh vì dự án bàn giao hoàn thiện cơ bản. Các khoản ngoài giá bán khác xem tại bài <a href="/chi-phi-khi-mua-can-ho-moi-ngoai-gia-ban/">chi phí khi mua căn hộ mới</a>.</p>
<p>Việc ra mắt bốn tháp FourS Tower từng được <a href="https://tuoitre.vn/bon-thap-can-ho-thuoc-du-an-sun-group-nam-da-nang-ra-mat-20260319112111814.htm">Tuổi Trẻ</a> đưa tin ngày 19/3/2026. Thông tin từng tòa, mặt bằng và giỏ hàng xem tại trang <a href="/du-an/fours-tower/">FourS Tower</a>.</p>

<h2>Kết luận: 2-3 tỷ nên mua căn hộ nào</h2>
<p>Nếu ưu tiên sở hữu lâu dài, tổng tiền vừa sức và lịch thanh toán nhẹ, câu trả lời của Hiệp cho câu hỏi 2-3 tỷ nên mua căn hộ nào là FourS Tower: studio Tòa F1 cho người vốn ít, căn 1PN+ Tòa F5 cho người cần phòng ngủ riêng. Nếu cần gần trung tâm hoặc sát biển, hai bài liên quan ở trên sẽ giúp anh chị so tiếp.</p>
<p>Giá trong bài là giá tham khảo 11/2026; câu trả lời 2-3 tỷ nên mua căn hộ nào có thể khác đi khi giỏ hàng thay đổi theo từng đợt mở bán.</p>
{$cta('FourS Tower và các dự án 2-3 tỷ')}
HTML
		,
		'seo'      => array(
			'seo_title' => '2-3 tỷ nên mua căn hộ nào ở Đà Nẵng? Chọn FourS (11/2026)',
			'desc'      => '2-3 tỷ nên mua căn hộ nào ở Đà Nẵng? So FourS Tower, The Camellia, Cora, Symphony 5, Sun Saphia theo giá 11/2026, sở hữu, bàn giao – vì sao chọn FourS.',
			'points'    => array(
				'2-3 tỷ nên mua căn hộ nào: Hiệp nghiêng về FourS Tower (sở hữu lâu dài, Sun Group, Ngũ Hành Sơn)',
				'FourS F1 studio 30,5 m² 1,77 – 2,58 tỷ; F5 studio 1,96 – 2,34 tỷ, 1PN+ từ 2,69 tỷ (giá tham khảo 11/2026)',
				'Đóng 70% là nhận nhà (dự kiến 31/3/2028), vay 70% hỗ trợ lãi suất tới 30 tháng',
			),
			'faq'       => array(
				array( 'Có 2-3 tỷ nên mua căn hộ nào ở Đà Nẵng?', 'Nếu mua để ở lâu dài, Hiệp nghiêng về FourS Tower: sở hữu lâu dài, studio từ khoảng 1,77 tỷ (Tòa F1, thanh toán sớm), 1PN+ Tòa F5 từ khoảng 2,69 tỷ (giá tham khảo 11/2026).' ),
				array( '2-3 tỷ mua được căn 1 phòng ngủ ở Đà Nẵng không?', 'Được: FourS Tower F5 (1PN+ 45,2 m² từ khoảng 2,69 tỷ, 1PN 46,7 m² khoảng 2,91 tỷ) và FPT Plaza 4 (1PN từ khoảng 2,1 tỷ).' ),
				array( 'FourS Tower bao giờ nhận nhà?', 'Với người hỏi 2-3 tỷ nên mua căn hộ nào và cần mốc nhận nhà: Tòa F1, F5 dự kiến 31/3/2028 khi thanh toán đủ 70%; Tòa F2 dự kiến 31/5/2028.' ),
				array( 'Căn hộ 2-3 tỷ nào nhận nhà sớm nhất?', 'Cora Tower dự kiến 30/07/2027, FPT Plaza 4 dự kiến quý IV/2027.' ),
			),
		),
		'sources'  => array( 'https://tuoitre.vn/bon-thap-can-ho-thuoc-du-an-sun-group-nam-da-nang-ra-mat-20260319112111814.htm', 'https://tuoitre.vn/fours-tower-an-cu-dau-tu-tai-trung-tam-nam-da-nang-20260410181212744.htm' ),
	);
	return $posts;
}
