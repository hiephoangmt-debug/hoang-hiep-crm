<?php
/**
 * Penthouse Spana Tower – trang dự án con của Spana Tower (/du-an/penthouse-spana-tower/).
 * Nguồn: hồ sơ "Profile Penthouse Spana Tower" anh Hiệp gửi 24/12/2026 (tài liệu bán hàng, Q&A shophouse – penthouse 8/2026,
 * CSƯĐ 04/Spana Tower/SPG/07-2026, phiếu tính giá 12/2026, mặt bằng tầng 22 và layout duplex gợi ý của chủ đầu tư).
 * Không ghi mã căn: mô tả theo loại căn, diện tích, hướng. Giá chỉ ghi khoảng triệu/m² theo phiếu tính giá (tham khảo).
 * Anh Hiệp duyệt "đăng" 24/12/2026.
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'hh_project_dataset', 'hh_dataset_penthouse_spana_tower', 52 );
function hh_dataset_penthouse_spana_tower( $projects ) {
	$i   = static fn( $f, $alt, $where, $title = '' ) => "plugin:img/spana-tower/penthouse-spana-tower-$f.jpg | $alt | $where" . ( $title ? " | $title" : '' );
	$img = array(
		$i( 'phong-khach-thong-tang', 'Penthouse Spana Tower – phòng khách thông hai tầng, trần 7 m nhìn sông Cẩm Lệ (hình dựng minh họa)', 'đại diện' ),
		$i( 'phoi-canh-hai-toa-ven-song', 'Hai tòa S1, S2 Spana Tower bên sông Cẩm Lệ, chân cầu Hòa Xuân (phối cảnh chủ đầu tư)', 'tổng thể' ),
		$i( 'phong-khach-nhin-tu-tang-lung', 'Phòng khách penthouse Spana Tower nhìn từ tầng lửng (hình dựng minh họa)', 'thư viện' ),
		$i( 'ban-cong-huong-dong-bac', 'Ban công penthouse Spana Tower hướng Đông Bắc, nhìn sông và Đà Nẵng Downtown (phối cảnh)', 'thư viện' ),
		$i( 'huong-tay-nam-song-cam-le', 'Hướng Tây Nam từ Spana Tower: sông Cẩm Lệ phía thượng nguồn (flycam thực tế 16/12/2026)', 'thư viện' ),
		$i( 'huong-dong-nam-hoa-xuan', 'Hướng Đông Nam từ Spana Tower: đường Nguyễn Phước Lan, khu Hòa Xuân (flycam thực tế 16/12/2026)', 'thư viện' ),
		$i( 'cong-truong-16-12-2026', 'Công trường Spana Tower 16/12/2026: tòa S1, S2 đang thi công phần thân (flycam thực tế)', 'tiến độ', 'Tiến độ 16/12/2026' ),
		$i( '1pn-plus-duplex-tang-duoi', 'Penthouse Spana Tower căn 1PN+ 52,3 m² – tầng dưới (hình dựng theo mặt bằng chủ đầu tư)', 'mặt bằng', '1PN+ duplex – tầng dưới' ),
		$i( '1pn-plus-duplex-tang-lung', 'Penthouse Spana Tower căn 1PN+ – tầng lửng gợi ý 36 m²', 'mặt bằng', '1PN+ duplex – tầng lửng' ),
		$i( '2pn-duplex-tang-duoi', 'Penthouse Spana Tower căn 2PN đầu hồi 75,6 m² – tầng dưới', 'mặt bằng', '2PN duplex – tầng dưới' ),
		$i( '2pn-duplex-tang-lung', 'Penthouse Spana Tower căn 2PN – tầng lửng gợi ý 52,3 m²', 'mặt bằng', '2PN duplex – tầng lửng' ),
		$i( '3pn-goc-duplex-tang-duoi', 'Penthouse Spana Tower căn 3PN góc đầu sông 74,7 m² – tầng dưới', 'mặt bằng', '3PN góc – tầng dưới' ),
		$i( '3pn-goc-duplex-tang-lung', 'Penthouse Spana Tower căn 3PN góc – tầng lửng gợi ý 50,5 m²', 'mặt bằng', '3PN góc – tầng lửng' ),
		$i( '3pn-lon-duplex-tang-duoi', 'Penthouse Spana Tower căn 3PN 90,1 m² rộng nhất tòa S2 – tầng dưới', 'mặt bằng', '3PN lớn – tầng dưới' ),
		$i( '3pn-lon-duplex-tang-lung', 'Penthouse Spana Tower căn 3PN lớn – tầng lửng gợi ý 66 m²', 'mặt bằng', '3PN lớn – tầng lửng' ),
		'plugin:img/spana-tower/spana-tower-penthouse-tang-22-toa-s1.jpg | Mặt bằng tầng 22 penthouse tòa S1 Spana Tower (bản vẽ chủ đầu tư) | mặt bằng | Mặt bằng tầng 22 – S1',
		'plugin:img/spana-tower/spana-tower-penthouse-tang-22-toa-s2.jpg | Mặt bằng tầng 22 penthouse tòa S2 Spana Tower (bản vẽ chủ đầu tư) | mặt bằng | Mặt bằng tầng 22 – S2',
	);

	$content = <<<'HTML'
<p><strong>Penthouse Spana Tower</strong> là 52 căn trên tầng 22 – tầng cao nhất của hai tòa S1 (27 căn) và S2 (25 căn) thuộc <a href="/du-an/spana-tower/">Spana Tower</a>, dự án căn hộ Sun Group ngay chân cầu Hòa Xuân, ven sông Cẩm Lệ, Đà Nẵng. Khác căn hộ bên dưới, mỗi căn penthouse có trần cao 7 m (thông thủy khoảng 6,5 m), bàn giao thô để chủ nhà tự làm thêm tầng lửng thành căn duplex.</p>
<p>Trong tổng khoảng 1.281 căn hộ của dự án, chỉ tầng 22 có chiều cao này. Theo tài liệu bán hàng của chủ đầu tư, cả ba dự án phía Nam trung tâm (Cora, Spana, S-Light) cộng lại chỉ khoảng 132 căn penthouse.</p>

<h2>Penthouse Spana Tower: thông tin nhanh</h2>
<table>
<tr><th>Hạng mục</th><th>Thông tin</th></tr>
<tr><td>Vị trí</td><td>Tầng 22, tòa S1 và S2, hai bên cầu Hòa Xuân, đường Nguyễn Phước Lan</td></tr>
<tr><td>Số căn</td><td>52 căn: S1 27 căn, S2 25 căn</td></tr>
<tr><td>Chiều cao</td><td>Trần 7 m (tim sàn), thông thủy khoảng 6,5 m – gấp đôi căn tầng 3 – 21 (3,5 m)</td></tr>
<tr><td>Diện tích tính giá</td><td>33,7 – 96,5 m² thông thủy tầng dưới</td></tr>
<tr><td>Diện tích khi làm duplex</td><td>Thêm tầng lửng gợi ý khoảng 28 – 66 m²</td></tr>
<tr><td>Bàn giao</td><td>Thô, không ngăn tường; dự kiến nhận căn để sử dụng 30/6/2027</td></tr>
<tr><td>Sở hữu</td><td>Lâu dài</td></tr>
</table>

<h2>Trần 7 m: một sàn mua, hai sàn dùng</h2>
<!--hh-img:img/spana-tower/penthouse-spana-tower-phong-khach-thong-tang.jpg|Penthouse Spana Tower: phòng khách thông hai tầng, kính nhìn sông Cẩm Lệ (hình dựng minh họa)-->
<p>Chiều cao gấp đôi cho phép bố trí phòng khách thông tầng và làm thêm một sàn lửng cho phòng ngủ. Chủ đầu tư có sẵn layout duplex gợi ý cho từng căn. Ví dụ căn 1PN+ phổ biến 52,3 m² tính giá, làm thêm tầng lửng 36 m² thì dùng được khoảng 88,3 m².</p>
<p>Một số điểm kỹ thuật theo Q&A của chủ đầu tư (8/2026): tầng lửng do chủ nhà tự làm sau khi nhận căn, nộp hồ sơ cho ban quản lý duyệt khoảng 1 – 2 tuần; vách chịu lực 30 cm giữ nguyên, tường ngăn 10 – 20 cm có thể tháo khi được duyệt; nhà vệ sinh tầng trên đặt theo trục kỹ thuật.</p>

<h2>Loại căn và diện tích penthouse Spana Tower</h2>
<table>
<tr><th>Loại căn</th><th>Số căn</th><th>Diện tích tính giá</th><th>Tổng khi làm duplex</th><th>Bố trí duplex gợi ý</th></tr>
<tr><td>1PN+</td><td>39</td><td>44,5 – 70,4 m²</td><td>78,8 – 118 m²</td><td>2 phòng ngủ và 1 phòng nhỏ</td></tr>
<tr><td>2PN</td><td>7</td><td>60,5 – 75,6 m²</td><td>105,9 – 127,9 m²</td><td>3 phòng ngủ và 1 phòng nhỏ</td></tr>
<tr><td>3PN</td><td>5</td><td>74,7 – 96,5 m²</td><td>125,2 – 158,7 m²</td><td>3 phòng ngủ trở lên</td></tr>
<tr><td>Studio</td><td>1</td><td>33,7 m²</td><td>–</td><td>1 phòng ngủ, khách, bếp</td></tr>
</table>
<p>Nhóm 1PN+ chiếm phần lớn và có tổng tiền dễ vào nhất. Căn 3PN ít nhất, phần nhiều là căn góc đầu sông thoáng hai mặt. Lưu ý phòng nhỏ trên tầng lửng của một số căn 1PN+ không có cửa sổ.</p>

<h2>Bốn mẫu penthouse duplex tiêu biểu</h2>
<p><strong>1PN+ – mẫu phổ biến nhất:</strong> tầng dưới 52,3 m², tầng lửng 36 m², tổng 88,3 m². Sau khi làm lửng có 2 phòng ngủ, 1 phòng nhỏ, 2 WC, ban công dài; mặt Đông Bắc tòa S2 nhìn sông, Đà Nẵng Downtown và biển. Hợp với vợ chồng trẻ, chuyên gia hoặc mua cho thuê.</p>
<!--hh-img:img/spana-tower/penthouse-spana-tower-1pn-plus-duplex-tang-duoi.jpg|Penthouse Spana Tower căn 1PN+ – tầng dưới 52,3 m² (hình dựng theo mặt bằng chủ đầu tư)-->
<!--hh-img:img/spana-tower/penthouse-spana-tower-1pn-plus-duplex-tang-lung.jpg|Căn 1PN+ – tầng lửng gợi ý 36 m² với phòng ngủ master và phòng nhỏ-->
<p><strong>2PN – căn đầu hồi:</strong> tầng dưới 75,6 m², lửng 52,3 m², tổng 127,9 m², bố trí 3 phòng ngủ, 1 phòng nhỏ, 2 WC và phòng thay đồ. Hướng Đông Bắc và Đông Nam, hợp gia đình có con nhỏ.</p>
<!--hh-img:img/spana-tower/penthouse-spana-tower-2pn-duplex-tang-duoi.jpg|Penthouse Spana Tower căn 2PN đầu hồi – tầng dưới 75,6 m²-->
<!--hh-img:img/spana-tower/penthouse-spana-tower-2pn-duplex-tang-lung.jpg|Căn 2PN – tầng lửng gợi ý 52,3 m²-->
<p><strong>3PN – căn góc đầu sông:</strong> tầng dưới 74,7 m², lửng 50,5 m², tổng 125,2 m²; 3 phòng ngủ, 3 WC, đảo bếp, thư phòng; nhìn sông Cẩm Lệ, Downtown, biển và hướng sân bay. Dành cho người ưu tiên tầm nhìn.</p>
<!--hh-img:img/spana-tower/penthouse-spana-tower-3pn-goc-duplex-tang-duoi.jpg|Penthouse Spana Tower căn 3PN góc đầu sông – tầng dưới 74,7 m²-->
<!--hh-img:img/spana-tower/penthouse-spana-tower-3pn-goc-duplex-tang-lung.jpg|Căn 3PN góc – tầng lửng gợi ý 50,5 m²-->
<p><strong>3PN – rộng nhất tòa S2:</strong> tầng dưới 90,1 m², lửng 66 m², tổng 156,1 m²; 3 phòng ngủ, 1 góc ngủ, 4 WC, phòng làm việc. Hợp gia đình nhiều thế hệ.</p>
<!--hh-img:img/spana-tower/penthouse-spana-tower-3pn-lon-duplex-tang-duoi.jpg|Penthouse Spana Tower căn 3PN 90,1 m² – tầng dưới-->
<!--hh-img:img/spana-tower/penthouse-spana-tower-3pn-lon-duplex-tang-lung.jpg|Căn 3PN lớn – tầng lửng gợi ý 66 m²-->
<p>Nội thất trong hình là phương án gợi ý; penthouse bàn giao thô.</p>

<h2>Mỗi hướng một tầm nhìn</h2>
<ul>
<li><strong>Tây Bắc và Bắc</strong> (các căn góc đầu sông): sông Cẩm Lệ, trung tâm thành phố, Đà Nẵng Downtown.</li>
<li><strong>Đông Bắc và Đông</strong> (phần lớn mặt dài tòa S2): ngã ba sông, biển Mỹ Khê, Ngũ Hành Sơn.</li>
<li><strong>Tây Nam</strong> (mặt dài tòa S1): sông Cẩm Lệ phía thượng nguồn, cầu Cẩm Lệ, hướng sân bay; nắng chiều nên dùng kính và rèm cách nhiệt.</li>
<li><strong>Đông Nam</strong> (căn đầu hồi): đường Nguyễn Phước Lan, khu đô thị Hòa Xuân.</li>
</ul>
<!--hh-img:img/spana-tower/penthouse-spana-tower-huong-tay-nam-song-cam-le.jpg|Hướng Tây Nam từ penthouse Spana Tower: sông Cẩm Lệ phía thượng nguồn (flycam thực tế 16/12/2026)-->
<p>Spana Tower cách Cầu Rồng khoảng 4,2 km, sân bay quốc tế khoảng 4,2 km, biển Mỹ Khê khoảng 4 km (đường chim bay); theo chủ đầu tư, đi xe khoảng 10 phút tới trung tâm và sân bay.</p>

<h2>Giá penthouse Spana Tower tham khảo</h2>
<p>Theo phiếu tính giá tháng 12/2026, penthouse Spana Tower khoảng <strong>67 – 76 triệu/m²</strong> diện tích thông thủy tầng dưới (đã gồm VAT và kinh phí bảo trì), tùy căn và phương án thanh toán. Tầng lửng không tính vào giá. Giá chính thức theo bảng giá của chủ đầu tư từng đợt; xem thêm phân tích tại bài <a href="/penthouse-spana-tower/">giá penthouse Spana Tower</a>.</p>

<h2>Ba cách thanh toán</h2>
<ul>
<li><strong>Thanh toán giãn (không vay):</strong> đóng 70% trong 13 tháng đầu là được nhận căn hộ để sử dụng (dự kiến 30/6/2027), 25% chia 5 đợt, 5% cuối khi bàn giao chính thức.</li>
<li><strong>Vay ngân hàng:</strong> vay tối đa 70%, hỗ trợ lãi suất tối đa 24 tháng, không muộn hơn 30/6/2028; trả nợ trước hạn miễn phí trong thời gian hỗ trợ.</li>
<li><strong>Thanh toán sớm 95%:</strong> chiết khấu sâu nhất, mức ưu đãi giảm dần theo quý.</li>
</ul>
<p>Đặt cọc 100 triệu với Studio, 1PN+, 2PN và 150 triệu với 3PN. Miễn phí quản lý 1 năm từ ngày bàn giao chính thức. Chi tiết: <a href="/chinh-sach-ban-hang-spana-tower-thang-11-2026/">chính sách bán hàng Spana Tower</a>.</p>

<h2>Tiến độ công trường</h2>
<!--hh-img:img/spana-tower/penthouse-spana-tower-cong-truong-16-12-2026.jpg|Công trường Spana Tower ngày 16/12/2026: tòa S1 (trái) và S2 (phải) đang thi công phần thân (flycam thực tế)-->
<p>Ngày 16/12/2026, hai tòa S1 và S2 đang thi công phần thân. Cầu Hòa Xuân mở rộng thêm một cầu mới dài 303,5 m, rộng 14 m, khởi công 25/8/2026, thời gian thi công 730 ngày; trong lúc thi công, giờ cao điểm qua cầu có thể chậm hơn.</p>

<h2>Penthouse Spana Tower hợp với ai?</h2>
<p>Hợp với người mua để ở lâu dài, muốn không gian riêng và tầm nhìn không bị che (không có căn nào phía trên), hoặc người muốn giữ tài sản số lượng ít. Chưa hợp nếu cần vào ở ngay với ngân sách gọn: căn bàn giao thô, phải dự trù chi phí làm lửng, điện nước, nội thất và hoàn thiện trong 12 tháng từ ngày bàn giao (quá hạn phải đóng phí bằng 8% giá trị căn hộ).</p>
<p>So sánh thêm với <a href="/du-an/penthouse-cora-tower/">penthouse Cora Tower</a> (48 căn tầng 25) và penthouse các dự án khác tại <a href="/penthouse-spana-cora-s-light-sun-neo-city/">penthouse Sun NeO City</a>.</p>

<h2>Nhận định của Hoàng Hiệp</h2>
<p>Penthouse Spana Tower là cách hiếm hoi để có căn trần 7 m ở Đà Nẵng với tổng tiền vài tỷ. Hiệp khuyên anh chị chọn hướng trước, diện tích sau: các căn góc đầu sông và mặt Đông Bắc tòa S2 được giữ chỗ nhiều nhất. Trước khi ký nên hỏi rõ và ghi vào hợp đồng: cách ghi diện tích tầng lửng trên giấy tờ, chiều cao thông thủy chính thức và quyền sử dụng sân vườn, mái.</p>
<p>Nhận mặt bằng tầng 22, layout duplex từng căn, bảng dòng tiền ba phương án và căn còn trống trong ngày: <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: tài liệu bán hàng, Q&A shophouse – penthouse (8/2026), CSƯĐ 04/Spana Tower/SPG/07-2026 và phiếu tính giá 12/2026 của chủ đầu tư; ảnh flycam thực tế 16/12/2026; tiến độ cầu Hòa Xuân theo VietTimes, Nhà Đầu Tư. Thông tin tham khảo, số chính thức theo văn bản ký kết.</p>
HTML;
	// Bản đang trên web (25/12/2026) – để trang được cập nhật chính sách tháng 01/2027.
	$content_2512 = $content;
	// Chính sách bán hàng penthouse Spana Tower tháng 01/2027 (Sun Property, anh Hiệp gửi 26/12/2026).
	$content = strtr(
		$content,
		array(
			'vay tối đa 70%, hỗ trợ lãi suất tối đa 24 tháng, không muộn hơn 30/6/2028; trả nợ trước hạn miễn phí trong thời gian hỗ trợ.' => 'vay tối đa 70%, hỗ trợ lãi suất 22 tháng (chính sách tháng 01/2027); trả nợ trước hạn miễn phí trong thời gian hỗ trợ.',
			'<li><strong>Thanh toán sớm 95%:</strong> chiết khấu sâu nhất, mức ưu đãi giảm dần theo quý.</li>' => '<li><strong>Thanh toán sớm 95%:</strong> chiết khấu sâu nhất; tháng 01/2027 chiết khấu thêm 5%, chậm nhất 25/01/2027.</li>',
			'<p>Đặt cọc 100 triệu với Studio, 1PN+, 2PN và 150 triệu với 3PN.' => '<p>Chính sách tháng 01/2027 cho penthouse Spana Tower: quà tặng an cư 3%, chiết khấu không vay 5%, thanh toán sớm 95% chiết khấu thêm 5% (chậm nhất 25/01/2027), Sun Early Key thanh toán 70% nhận nhà, hỗ trợ lãi suất 22 tháng. Cộng dồn: vay ngân hàng được 3%, thanh toán theo tiến độ 8%, thanh toán sớm 95% tổng 13%. Giá penthouse chỉ từ khoảng 3,7 tỷ, booking 100 triệu/vị trí.</p>' . "\n" . '<p>Đặt cọc 100 triệu với Studio, 1PN+, 2PN và 150 triệu với 3PN.',
		)
	);
	$meta_2512 = array(
		'hh_p_loan'   => 'Vay tối đa 70%, hỗ trợ lãi suất tối đa 24 tháng (không muộn hơn 30/6/2028)',
		'hh_p_policy' => "Đặt cọc 100 triệu (Studio, 1PN+, 2PN) · 150 triệu (3PN)\nThanh toán giãn: đủ 70% trong 13 tháng là nhận căn\nThanh toán sớm 95%: chiết khấu sâu nhất\nMiễn phí quản lý 1 năm",
	);

	$projects[] = array(
		'slug'    => 'penthouse-spana-tower',
		'title'   => 'Penthouse Spana Tower – 52 căn trần 7 m tầng 22',
		'type'    => 'can-ho-so-huu-lau-dai',
		'area'    => 'cam-le',
		'parent'  => 'spana-tower',
		'order'   => 2,
		'excerpt' => 'Penthouse Spana Tower: 52 căn tầng 22 hai tòa S1, S2 chân cầu Hòa Xuân, trần 7 m, làm thêm tầng lửng thành duplex. 1PN+ đến 3PN, 33,7 – 96,5 m², khoảng 67 – 76 triệu/m² (phiếu tính giá 12/2026).',
		'meta'    => array(
			'hh_p_status'       => 'dang-mo-ban',
			'hh_p_developer'    => 'Tập đoàn Sun Group (Sun Property phát triển)',
			'hh_p_type'         => 'Penthouse duplex trần 7 m',
			'hh_p_address'      => 'Tầng 22 tòa S1, S2 Spana Tower, chân cầu Hòa Xuân, đường Nguyễn Phước Lan, Sun NeO City, Đà Nẵng',
			'hh_p_blocks'       => 'Tầng 22 của 2 tòa S1 (27 căn) và S2 (25 căn)',
			'hh_p_units'        => '52 căn penthouse',
			'hh_p_unit_area'    => '33,7 – 96,5 m² (thêm tầng lửng 28 – 66 m²)',
			'hh_p_floors'       => 'Tầng 22 – tầng cao nhất, trần 7 m (thông thủy khoảng 6,5 m)',
			'hh_p_map_coords'   => '16.023083, 108.224361', // tọa độ Spana Tower (bảng Tọa độ các dự án)
			'hh_p_ownership'    => 'Sở hữu lâu dài',
			'hh_p_handover'     => 'Nhận căn để sử dụng dự kiến 30/6/2027 (đóng đủ 70%)',
			'hh_p_handover_std' => 'Bàn giao thô, không ngăn tường',
			'hh_p_legal'        => 'Đủ điều kiện bán nhà ở hình thành trong tương lai (Sở Xây dựng 05/5/2026), sở hữu lâu dài',
			'hh_p_loan'         => 'Vay tối đa 70%, hỗ trợ lãi suất 22 tháng (chính sách 01/2027)',
			'hh_p_policy'       => "Booking 100 triệu/vị trí · đặt cọc 100 triệu (Studio, 1PN+, 2PN) · 150 triệu (3PN)\nQuà tặng an cư: chiết khấu 3%\nKhông vay: chiết khấu 5%\nThanh toán sớm 95%: chiết khấu thêm 5% (chậm nhất 25/01/2027)\nSun Early Key: thanh toán 70% nhận nhà\nHỗ trợ lãi suất 22 tháng\nMiễn phí quản lý 1 năm\nThông tin tham khảo 01/2027 – chính sách thay đổi theo từng đợt",
			'hh_p_price_m2'     => 'Khoảng 67 – 76 triệu/m² thông thủy tầng dưới (phiếu tính giá 12/2026, gồm VAT & KPBT)',
			'hh_p_unit_types'   => "Studio | 33,7 m² | 1 | Liên hệ\nPenthouse 1PN+ | 44,5 – 70,4 m² (duplex 78,8 – 118 m²) | 1 + phòng nhỏ | Liên hệ\nPenthouse 2PN | 60,5 – 75,6 m² (duplex 105,9 – 127,9 m²) | 2 | Liên hệ\nPenthouse 3PN | 74,7 – 96,5 m² (duplex 125,2 – 158,7 m²) | 3 | Liên hệ",
			'hh_p_highlights'   => "Chỉ 52 căn trên tổng khoảng 1.281 căn Spana Tower, chỉ có ở tầng 22\nTrần 7 m, làm thêm tầng lửng 28 – 66 m² thành duplex\nKhông có căn nào phía trên, căn góc đầu sông thoáng hai mặt\nChân cầu Hòa Xuân, khoảng 10 phút tới trung tâm và sân bay",
			'hh_p_image_links'  => implode( "\n", $img ),
			'hh_p_faq'          => "Penthouse Spana Tower có bao nhiêu căn? | 52 căn trên tầng 22: tòa S1 27 căn, tòa S2 25 căn.\nPenthouse Spana Tower cao bao nhiêu? | Trần 7 m (tim sàn), thông thủy khoảng 6,5 m – gấp đôi căn tầng 3 – 21.\nTầng lửng có tính vào giá không? | Không. Giá tính theo diện tích thông thủy tầng dưới; tầng lửng do chủ nhà tự làm theo layout gợi ý của chủ đầu tư.\nGiá penthouse Spana Tower bao nhiêu? | Theo phiếu tính giá 12/2026, khoảng 67 – 76 triệu/m² (gồm VAT và kinh phí bảo trì), tùy căn và phương án thanh toán.\nPenthouse Spana Tower bàn giao thế nào? | Bàn giao thô, không ngăn tường; đóng đủ 70% được nhận căn để sử dụng, dự kiến 30/6/2027.",
			'rank_math_title'         => 'Penthouse duplex Spana Tower: 52 căn trần 7 m tầng 22',
			'rank_math_description'   => 'Penthouse duplex Spana Tower chân cầu Hòa Xuân, Đà Nẵng: 52 căn tầng 22 trần 7 m, rộng 78 – 158 m² khi làm lửng. Xem layout 4 mẫu căn, giá 12/2026.',
			'rank_math_focus_keyword' => 'penthouse duplex Spana Tower,Spana Tower tầng 22,layout penthouse Spana',
		),
		'content' => $content,
		'fix_meta' => array_map( static fn( $v ) => array( $v ), $meta_2512 ),
		// Bản trước 25/12 (chưa có link penthouse Cora Tower) – để trang đã đăng được cập nhật.
		// Web lưu "&" thành "&amp;" (kses) nên khai cả hai dạng.
		'fix_content' => array_map(
			static fn( $c ) => str_replace( '<p>So sánh thêm với <a href="/du-an/penthouse-cora-tower/">penthouse Cora Tower</a> (48 căn tầng 25) và penthouse', '<p>So sánh thêm với penthouse', $c ),
			array( $content_2512, preg_replace( '/&(?![a-z#0-9]+;)/', '&amp;', $content_2512 ) )
		) + array( 2 => $content_2512, 3 => preg_replace( '/&(?![a-z#0-9]+;)/', '&amp;', $content_2512 ) ),
		'sources' => array( 'https://dantri.com.vn/bat-dong-san/sun-property-ra-mat-dong-penthouse-shophouse-khoi-de-gioi-han-tai-nam-trung-tam-da-nang-20260811094649419.htm' ),
	);
	return $projects;
}
