<?php
/**
 * Penthouse S-Light Tower – trang dự án con của S-Light Tower (/du-an/penthouse-s-light-tower/).
 * Nguồn: mặt bằng tầng 22 S-Light Tower của chủ đầu tư (bộ layout penthouse anh Hiệp chuyển 11/2026, ghi diện tích
 * thông thủy từng căn và ba hướng sông), chính sách bán hàng 01/SL (cọc penthouse 300 triệu), dữ liệu S-Light trên web
 * (nhận nhà dự kiến 30/06/2028, vay 70% hỗ trợ lãi 24 tháng).
 * Không ghi mã căn: mô tả theo nhóm diện tích, hướng. Bản vẽ không ghi số phòng ngủ, không có mặt bằng tầng lửng →
 * không tự thêm. Chưa có giá penthouse → "Liên hệ".
 * Anh Hiệp duyệt "đăng" 25/12/2026. Chiều 25/12: thêm 2 mặt bằng gợi ý duplex từ bộ layout penthouse CĐT gửi đại lý (anh Hiệp duyệt "đăng").
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'hh_project_dataset', 'hh_dataset_penthouse_s_light_tower', 52 );
function hh_dataset_penthouse_s_light_tower( $projects ) {
	$i   = static fn( $f, $alt, $where, $title = '' ) => "plugin:img/s-light-tower/$f.jpg | $alt | $where" . ( $title ? " | $title" : '' );
	$img = array(
		$i( 's-light-tower-phoi-canh-dem-phao-hoa-song-han', 'Penthouse S-Light Tower – tầng 22 trên cùng hai tòa SL1, SL2 bên sông Hàn đêm pháo hoa (phối cảnh chủ đầu tư)', 'đại diện' ),
		$i( 's-light-tower-phoi-canh-ven-song-cau-hoa-xuan', 'Hai tòa SL1, SL2 S-Light Tower ven sông, cầu Hòa Xuân (phối cảnh chủ đầu tư)', 'tổng thể' ),
		$i( 's-light-tower-ban-cong-view-song-han-ngay', 'Ban công tầng cao S-Light Tower nhìn sông Hàn ban ngày (phối cảnh chủ đầu tư)', 'thư viện' ),
		$i( 's-light-tower-ban-cong-view-phao-hoa-dem', 'Ban công tầng cao S-Light Tower nhìn pháo hoa DIFF trên sông Hàn (phối cảnh chủ đầu tư)', 'thư viện' ),
		$i( 's-light-tower-tien-do-11-2026-flycam-ven-song-han', 'Khu đất hai tòa S-Light Tower bên sông Hàn – flycam tiến độ 11/2026 (ảnh thực tế)', 'tiến độ', 'Tiến độ 11/2026' ),
		$i( 'penthouse-s-light-tower-mat-bang-tang-22', 'Mặt bằng tầng 22 penthouse S-Light Tower hai tòa SL1, SL2 – view sông Hàn, Cẩm Lệ, Đô Tỏa (bản vẽ chủ đầu tư)', 'mặt bằng', 'Tầng 22 – hai tòa' ),
		$i( 'penthouse-s-light-tower-tang-22-toa-sl1', 'Mặt bằng tầng 22 penthouse tòa SL1 S-Light Tower, phía sông Cẩm Lệ (bản vẽ chủ đầu tư)', 'mặt bằng', 'Tầng 22 – tòa SL1' ),
		$i( 'penthouse-s-light-tower-tang-22-toa-sl2', 'Mặt bằng tầng 22 penthouse tòa SL2 S-Light Tower, phía sông Đô Tỏa (bản vẽ chủ đầu tư)', 'mặt bằng', 'Tầng 22 – tòa SL2' ),
	);
	$img_old = $img;
	$img[]   = $i( 'penthouse-s-light-tower-duplex-tang-duoi', 'Gợi ý duplex penthouse S-Light Tower – tầng dưới (tầng 1 duplex): phòng khách, bếp, cầu thang lên tầng lửng (bản vẽ chủ đầu tư)', 'mặt bằng', 'Gợi ý duplex – tầng dưới' );
	$img[]   = $i( 'penthouse-s-light-tower-duplex-tang-lung', 'Gợi ý duplex penthouse S-Light Tower – tầng lửng (tầng 2 duplex): bố trí phòng ngủ (bản vẽ chủ đầu tư)', 'mặt bằng', 'Gợi ý duplex – tầng lửng' );

	$content = <<<'HTML'
<p><strong>Penthouse S-Light Tower</strong> là 32 căn trên tầng 22 – tầng cao nhất của hai tòa SL1 và SL2 thuộc <a href="/du-an/s-light-tower/">S-Light Tower</a>, dự án căn hộ Sun Group tại ngã tư Nguyễn Đình Thi – đường 29/3, khu đô thị <a href="/du-an/sun-neo-city/">Sun NeO City</a> (Hòa Xuân, Đà Nẵng). Đây là dự án duy nhất ở Sun NeO City mà bản vẽ tầng đỉnh ghi rõ ba hướng nhìn sông: sông Hàn, sông Cẩm Lệ và sông Đô Tỏa.</p>
<p>Trang này tổng hợp số căn, diện tích, hướng nhìn và cách thanh toán của penthouse S-Light Tower theo mặt bằng tầng 22 của chủ đầu tư, để anh chị chọn trước nhóm căn rồi mới hỏi giá.</p>

<h2>Penthouse S-Light Tower: thông tin nhanh</h2>
<table>
<tr><th>Hạng mục</th><th>Thông tin</th></tr>
<tr><td>Vị trí</td><td>Tầng 22 (tầng trên cùng) tòa SL1, SL2 – ngã tư Nguyễn Đình Thi – đường 29/3, Sun NeO City</td></tr>
<tr><td>Số căn</td><td>32 căn: mỗi tòa 16 căn, diện tích hai tòa giống nhau</td></tr>
<tr><td>Diện tích</td><td>57,6 – 95,1 m² thông thủy, không có studio</td></tr>
<tr><td>Hướng nhìn</td><td>Sông Hàn (phía Nguyễn Đình Thi), sông Cẩm Lệ (phía SL1), sông Đô Tỏa (phía SL2)</td></tr>
<tr><td>Đặt cọc</td><td>300 triệu/căn (chính sách bán hàng 01/SL)</td></tr>
<tr><td>Vay</td><td>Tối đa 70%, hỗ trợ lãi suất 24 tháng</td></tr>
<tr><td>Nhận nhà</td><td>Dự kiến 30/06/2028 (theo S-Light Tower), thanh toán đủ 70% là nhận nhà</td></tr>
<tr><td>Pháp lý</td><td>Sở hữu lâu dài</td></tr>
<tr><td>Giá</td><td>Liên hệ (giá theo từng căn, hướng và đợt bán)</td></tr>
</table>

<h2>Diện tích penthouse S-Light Tower theo nhóm căn</h2>
<p>Bản vẽ tầng 22 ghi diện tích thông thủy từng căn nhưng không ghi số phòng ngủ, nên Hiệp chia theo nhóm diện tích. Hai tòa có cùng cách bố trí:</p>
<table>
<tr><th>Nhóm diện tích (thông thủy)</th><th>Mỗi tòa</th><th>Hai tòa</th><th>Vị trí trên mặt bằng</th></tr>
<tr><td>57,6 m²</td><td>4</td><td>8</td><td>Dãy căn giữa, hai đầu dãy</td></tr>
<tr><td>59,0 m²</td><td>4</td><td>8</td><td>Dãy căn giữa</td></tr>
<tr><td>69,3 m²</td><td>1</td><td>2</td><td>Mặt đường Nguyễn Đình Thi</td></tr>
<tr><td>76,0 m²</td><td>3</td><td>6</td><td>Hai đầu tòa</td></tr>
<tr><td>85,4 m²</td><td>3</td><td>6</td><td>Hai đầu tòa</td></tr>
<tr><td>95,1 m²</td><td>1</td><td>2</td><td>Góc tòa, phía Nguyễn Đình Thi</td></tr>
</table>
<p>Theo bảng loại căn của cả dự án, nhóm 57,6 – 59 m² là căn 2 phòng ngủ, nhóm 76 m² là căn 3 phòng ngủ góc và 95,1 m² là căn lớn nhất dự án. Loại phòng của nhóm 69,3 m² và 85,4 m² anh chị hỏi Hiệp để nhận layout từng căn. Xem thêm <a href="/mat-bang-s-light-tower-loai-can-dien-tich/">mặt bằng S-Light Tower</a> các tầng điển hình.</p>

<h2>Ba hướng nhìn sông của penthouse S-Light Tower</h2>
<p>Mặt bằng tầng 22 ghi: phía đường Nguyễn Đình Thi nhìn sông Hàn; cạnh ngoài tòa SL1 (đường Trưng Lương 17) nhìn sông Cẩm Lệ; cạnh ngoài tòa SL2 (đường Trưng Lương 15) nhìn sông Đô Tỏa. Đường 29/3 chạy giữa hai tòa.</p>
<ul>
<li><strong>Thích nhìn sông Hàn, pháo hoa DIFF:</strong> chọn căn ở mặt Nguyễn Đình Thi, gồm căn 95,1 m² góc và các căn 69,3 – 85,4 m².</li>
<li><strong>Thích nhìn sông Cẩm Lệ:</strong> chọn dãy căn phía ngoài tòa SL1.</li>
<li><strong>Thích nhìn sông Đô Tỏa, hướng Nam Hòa Xuân:</strong> chọn dãy căn phía ngoài tòa SL2.</li>
</ul>
<p>Nhóm 76 m² và 85,4 m² có căn ở cả hai đầu tòa, nên cùng diện tích nhưng hướng nhìn khác nhau. Khi gửi layout, Hiệp khoanh vị trí căn trên mặt bằng tổng để anh chị thấy căn nhìn về con sông nào.</p>

<h2>Chính sách và thanh toán penthouse S-Light Tower</h2>
<p>Penthouse S-Light Tower áp dụng chính sách bán hàng 01/SL (từ 17/8/2026): đặt cọc 300 triệu, vay tối đa 70% có hỗ trợ lãi suất 24 tháng, thanh toán đủ 70% là nhận nhà (Sun Early Key). Mức chiết khấu thanh toán sớm thay đổi theo tháng, chi tiết tại <a href="/chinh-sach-ban-hang-s-light-tower-thang-11-2026/">chính sách bán hàng S-Light Tower</a>. Đơn giá chung của dự án xem tại <a href="/gia-s-light-tower-bao-nhieu/">giá S-Light Tower bao nhiêu</a>; căn tầng đỉnh thường cao hơn căn cùng diện tích ở tầng thấp.</p>

<h2>So sánh penthouse S-Light Tower với Spana và Cora</h2>
<table>
<tr><th>Dự án</th><th>Tầng penthouse</th><th>Số căn</th><th>Điểm khác</th></tr>
<tr><td>S-Light Tower</td><td>Tầng 22</td><td>32 căn</td><td>Ba hướng sông Hàn – Cẩm Lệ – Đô Tỏa</td></tr>
<tr><td><a href="/du-an/penthouse-spana-tower/">Penthouse Spana Tower</a></td><td>Tầng 22</td><td>52 căn</td><td>Trần 7 m, làm thêm tầng lửng thành duplex</td></tr>
<tr><td><a href="/du-an/penthouse-cora-tower/">Penthouse Cora Tower</a></td><td>Tầng 25</td><td>48 căn</td><td>Có mặt bằng tầng lửng gợi ý</td></tr>
</table>
<p>Tổng hợp chung ba dự án: <a href="/penthouse-spana-cora-s-light-sun-neo-city/">penthouse Sun NeO City</a>. Bài phân tích riêng từng nhóm căn tầng đỉnh: <a href="/can-tang-22-s-light-tower/">căn tầng 22 S-Light Tower</a>.</p>

<h2>Ai hợp với penthouse S-Light Tower?</h2>
<ul>
<li>Người muốn tầm nhìn sông rộng nhất Sun NeO City, xem pháo hoa DIFF ngay tại nhà.</li>
<li>Gia đình cần căn từ 57,6 m² trở lên, mua để ở lâu dài hoặc giữ tài sản.</li>
<li>Người chưa cần nhận nhà sớm: S-Light nhận nhà dự kiến 30/06/2028, muộn hơn Spana và Cora, đổi lại có thời gian giãn thanh toán dài hơn.</li>
</ul>
<p>Cần hỏi thêm trước khi chọn: loại phòng từng căn, chênh giá so với tầng thấp, chống nóng – chống thấm tầng mái, phí quản lý.</p>
<p>Nguồn: mặt bằng tầng 22 S-Light Tower của chủ đầu tư; chính sách bán hàng 01/SL. Thông số trong bản vẽ chỉ mang tính tương đối, thông số chính thức theo hợp đồng mua bán.</p>
HTML;

	// 25/12/2026 chiều: bộ layout chủ đầu tư có thêm 2 mặt bằng gợi ý duplex tầng 22 (anh Hiệp gửi).
	$content_old = $content;
	$dup         = <<<'HTML'
<h2>Gợi ý duplex penthouse S-Light Tower</h2>
<p>Bộ layout penthouse chủ đầu tư gửi đại lý có thêm 2 mặt bằng gợi ý duplex cho tầng 22: cả 32 căn của hai tòa SL1, SL2 đều có phương án làm thêm tầng lửng. Theo bản vẽ, tầng dưới (tầng 1 duplex) bố trí phòng khách, bếp, bàn ăn và cầu thang trong căn; tầng lửng (tầng 2 duplex) bố trí các phòng ngủ.</p>
<p>Tài liệu đào tạo penthouse – shop khối đế Nam Đà Nẵng của chủ đầu tư (28/7/2026) chia 32 căn penthouse S-Light thành 3 loại: loại 2 (16 căn), loại 3 (14 căn) và loại 4 (2 căn). Số căn mỗi loại trùng với 3 nhóm diện tích trên mặt bằng: 57,6 – 59 m² (16 căn), 69,3 – 85,4 m² (14 căn) và 95,1 m² (2 căn).</p>
<p>Bản vẽ gợi ý duplex chỉ ghi diện tích thông thủy tầng 22 (57,6 – 95,1 m²), chưa ghi diện tích tầng lửng của từng căn. Anh chị cần diện tích tầng lửng và chi phí làm thêm, Hiệp gửi kèm khi gửi layout căn.</p>
HTML;
	$content = str_replace( "\n<h2>Chính sách và thanh toán penthouse S-Light Tower</h2>", "\n" . $dup . "\n<h2>Chính sách và thanh toán penthouse S-Light Tower</h2>", $content );
	$content = str_replace( '<td>Ba hướng sông Hàn – Cẩm Lệ – Đô Tỏa</td></tr>', '<td>Ba hướng sông Hàn – Cẩm Lệ – Đô Tỏa, có gợi ý duplex</td></tr>', $content );

	$fix_meta = array(
		'hh_p_type'        => 'Penthouse tầng 22 view ba sông',
		'hh_p_highlights'  => "32 căn trên tầng 22 – tầng cao nhất hai tòa SL1, SL2\nBản vẽ ghi ba hướng nhìn: sông Hàn, sông Cẩm Lệ, sông Đô Tỏa\nKhông có studio, căn từ 57,6 m² đến 95,1 m²\nXem pháo hoa DIFF trên sông Hàn",
		'hh_p_faq'         => "Penthouse S-Light Tower có bao nhiêu căn? | 32 căn trên tầng 22: mỗi tòa SL1, SL2 16 căn, diện tích hai tòa giống nhau.\nPenthouse S-Light Tower rộng bao nhiêu? | Thông thủy 57,6 – 95,1 m², gồm các nhóm 57,6; 59,0; 69,3; 76,0; 85,4 và 95,1 m².\nPenthouse S-Light Tower nhìn ra đâu? | Mặt bằng chủ đầu tư ghi ba hướng: sông Hàn phía Nguyễn Đình Thi, sông Cẩm Lệ phía tòa SL1, sông Đô Tỏa phía tòa SL2.\nĐặt cọc penthouse S-Light Tower bao nhiêu? | 300 triệu theo chính sách bán hàng 01/SL; vay tối đa 70%, hỗ trợ lãi 24 tháng.\nKhi nào nhận nhà penthouse S-Light Tower? | Dự kiến 30/06/2028, khi thanh toán đủ 70%.",
		'hh_p_image_links' => implode( "\n", $img_old ),
	);

	$projects[] = array(
		'slug'    => 'penthouse-s-light-tower',
		'title'   => 'Penthouse S-Light Tower – 32 căn tầng 22 tòa SL1, SL2',
		'type'    => 'can-ho-so-huu-lau-dai',
		'area'    => 'cam-le',
		'parent'  => 's-light-tower',
		'order'   => 2,
		'excerpt' => 'Penthouse S-Light Tower: 32 căn tầng 22 hai tòa SL1, SL2 tại ngã tư Nguyễn Đình Thi – 29/3, Sun NeO City. Thông thủy 57,6 – 95,1 m², ba hướng nhìn sông Hàn, Cẩm Lệ, Đô Tỏa; cọc 300 triệu, vay 70%.',
		'meta'    => array(
			'hh_p_status'       => 'dang-mo-ban',
			'hh_p_developer'    => 'Tập đoàn Sun Group (Sun Property phát triển)',
			'hh_p_type'         => 'Penthouse tầng 22 view ba sông, có gợi ý duplex',
			'hh_p_address'      => 'Tầng 22 tòa SL1, SL2 S-Light Tower, ngã tư Nguyễn Đình Thi – đường 29/3, Sun NeO City, Hòa Xuân, Đà Nẵng',
			'hh_p_map_coords'   => '16.024741, 108.234726', // tọa độ S-Light Tower (Google Maps, 23/12/2026)
			'hh_p_blocks'       => 'Tầng 22 của 2 tòa SL1 (16 căn) và SL2 (16 căn)',
			'hh_p_units'        => '32 căn penthouse',
			'hh_p_unit_area'    => '57,6 – 95,1 m² thông thủy',
			'hh_p_floors'       => 'Tầng 22 – tầng cao nhất hai tòa',
			'hh_p_ownership'    => 'Sở hữu lâu dài',
			'hh_p_handover'     => '30/06/2028 (dự kiến, theo S-Light Tower)',
			'hh_p_loan'         => 'Vay tối đa 70%, hỗ trợ lãi suất 24 tháng',
			'hh_p_policy'       => "Đặt cọc penthouse 300 triệu (CSBH 01/SL)\nVay tối đa 70%, hỗ trợ lãi 24 tháng\nThanh toán đủ 70% là nhận nhà",
			'hh_p_unit_types'   => "Căn 57,6 – 59 m² (2PN theo bảng loại căn dự án) | 57,6 – 59,0 m² | 2 | Liên hệ\nCăn 69,3 m² | 69,3 m² | – | Liên hệ\nCăn 76 m² (3PN góc theo bảng loại căn dự án) | 76,0 m² | 3 | Liên hệ\nCăn 85,4 m² | 85,4 m² | – | Liên hệ\nCăn lớn nhất | 95,1 m² | – | Liên hệ",
			'hh_p_highlights'   => "32 căn trên tầng 22 – tầng cao nhất hai tòa SL1, SL2\nBản vẽ ghi ba hướng nhìn: sông Hàn, sông Cẩm Lệ, sông Đô Tỏa\nKhông có studio, căn từ 57,6 m² đến 95,1 m²\nXem pháo hoa DIFF trên sông Hàn\nCó mặt bằng gợi ý duplex: làm thêm tầng lửng cho phòng ngủ",
			'hh_p_duplex_desc'  => 'Cả 32 căn penthouse tầng 22 (tòa SL1, SL2) có mặt bằng gợi ý duplex của chủ đầu tư: tầng dưới phòng khách, bếp; làm thêm tầng lửng bố trí phòng ngủ. Liên hệ để nhận layout và diện tích tầng lửng từng căn.',
			'hh_p_image_links'  => implode( "\n", $img ),
			'hh_p_faq'          => "Penthouse S-Light Tower có bao nhiêu căn? | 32 căn trên tầng 22: mỗi tòa SL1, SL2 16 căn, diện tích hai tòa giống nhau.\nPenthouse S-Light Tower rộng bao nhiêu? | Thông thủy 57,6 – 95,1 m², gồm các nhóm 57,6; 59,0; 69,3; 76,0; 85,4 và 95,1 m².\nPenthouse S-Light Tower nhìn ra đâu? | Mặt bằng chủ đầu tư ghi ba hướng: sông Hàn phía Nguyễn Đình Thi, sông Cẩm Lệ phía tòa SL1, sông Đô Tỏa phía tòa SL2.\nĐặt cọc penthouse S-Light Tower bao nhiêu? | 300 triệu theo chính sách bán hàng 01/SL; vay tối đa 70%, hỗ trợ lãi 24 tháng.\nKhi nào nhận nhà penthouse S-Light Tower? | Dự kiến 30/06/2028, khi thanh toán đủ 70%.\nPenthouse S-Light Tower có làm duplex được không? | Có. Chủ đầu tư có 2 mặt bằng gợi ý duplex tầng 22: tầng dưới là phòng khách, bếp; tầng lửng bố trí phòng ngủ. Diện tích tầng lửng từng căn liên hệ Hoàng Hiệp.",
			'rank_math_title'         => 'Penthouse S-Light Tower: 32 căn tầng 22 view 3 sông',
			'rank_math_description'   => 'Penthouse S-Light Tower tại Sun NeO City, Hòa Xuân Đà Nẵng: 32 căn tầng 22 tòa SL1, SL2, 57,6 – 95,1 m², nhìn sông Hàn, Cẩm Lệ, Đô Tỏa. Xem mặt bằng, cọc.',
			'rank_math_focus_keyword' => 'penthouse S-Light Tower,S-Light Tower tầng 22,penthouse view sông Hàn',
		),
		'fix_meta' => $fix_meta,
		'content'  => $content,
		// Bản trước (chưa có gợi ý duplex) – web lưu "&" thành "&amp;" nên khai cả hai dạng.
		'fix_content' => array( $content_old, preg_replace( '/&(?![a-z#0-9]+;)/', '&amp;', $content_old ) ),
		'sources' => array( 'https://cafef.vn/sun-property-ra-mat-s-light-tower-tam-diem-vuong-khi-trung-tam-nam-da-nang-188260622082242751.chn' ),
	);
	return $projects;
}

/**
 * 25/12/2026: thêm 2 ảnh gợi ý duplex vào trang đã đăng (danh sách ảnh trên web khác bản gốc nên fix_meta không khớp).
 * Chạy một lần: nối dòng còn thiếu vào cuối hh_p_image_links rồi đưa dự án vào hàng chờ tải ảnh.
 */
function hh_penthouse_s_light_duplex_img_apply() {
	if ( get_option( 'hh_ph_sl_duplex_img' ) ) {
		return;
	}
	$p = get_page_by_path( 'penthouse-s-light-tower', OBJECT, 'du-an' );
	if ( ! $p ) {
		return;
	}
	$cur   = (string) get_post_meta( $p->ID, 'hh_p_image_links', true );
	$lines = array(
		'plugin:img/s-light-tower/penthouse-s-light-tower-duplex-tang-duoi.jpg | Gợi ý duplex penthouse S-Light Tower – tầng dưới (tầng 1 duplex): phòng khách, bếp, cầu thang lên tầng lửng (bản vẽ chủ đầu tư) | mặt bằng | Gợi ý duplex – tầng dưới',
		'plugin:img/s-light-tower/penthouse-s-light-tower-duplex-tang-lung.jpg | Gợi ý duplex penthouse S-Light Tower – tầng lửng (tầng 2 duplex): bố trí phòng ngủ (bản vẽ chủ đầu tư) | mặt bằng | Gợi ý duplex – tầng lửng',
	);
	$add = array();
	foreach ( $lines as $l ) {
		$file = strtok( $l, ' ' );
		if ( false === strpos( $cur, $file ) ) {
			$add[] = $l;
		}
	}
	if ( $add ) {
		update_post_meta( $p->ID, 'hh_p_image_links', rtrim( $cur ) . "\n" . implode( "\n", $add ) );
		if ( function_exists( 'hh_img_links_queue' ) ) {
			hh_img_links_queue( $p->ID );
		}
		if ( function_exists( 'hh_cache_purge_ids' ) ) {
			hh_cache_purge_ids( array( $p->ID ), 'ảnh gợi ý duplex S-Light' );
		}
	}
	update_option( 'hh_ph_sl_duplex_img', 1, false );
}
add_action( 'init', 'hh_penthouse_s_light_duplex_img_apply', 120 );
