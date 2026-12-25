<?php
/**
 * Penthouse Cora Tower – trang dự án con của Cora Tower (/du-an/penthouse-cora-tower/).
 * Nguồn: bộ layout penthouse của chủ đầu tư (mặt bằng tầng 25 và mặt bằng tầng lửng gợi ý tòa A1, A2 – anh Hiệp chuyển 04/11/2026),
 * chính sách bán hàng Cora Tower 11/2026 (cọc penthouse 300 triệu, vay 70%, hỗ trợ lãi 24 tháng).
 * Không ghi mã căn: mô tả theo loại căn, diện tích. Chưa có giá penthouse → "Liên hệ" (không tự thêm giá).
 * NHÁP: chưa require trong plugin – chờ anh Hiệp trả lời "đăng".
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'hh_project_dataset', 'hh_dataset_penthouse_cora_tower', 52 );
function hh_dataset_penthouse_cora_tower( $projects ) {
	$i   = static fn( $f, $alt, $where, $title = '' ) => "plugin:img/sun-neo-city/$f.jpg | $alt | $where" . ( $title ? " | $title" : '' );
	$img = array(
		$i( 'sun-neo-city-cora-tower-hoang-hon', 'Penthouse Cora Tower – tầng 25 trên cùng hai tòa A1, A2 lúc hoàng hôn (phối cảnh chủ đầu tư)', 'đại diện' ),
		$i( 'sun-neo-city-cora-tower-ban-ngay', 'Cora Tower ban ngày tại giao lộ Nguyễn Phước Lan – 29/3, Sun NeO City (phối cảnh)', 'tổng thể' ),
		$i( 'sun-neo-city-cora-tower-ve-dem', 'Cora Tower về đêm (phối cảnh chủ đầu tư)', 'thư viện' ),
		$i( 'penthouse-cora-tower-mat-bang-tang-25-toa-a1', 'Mặt bằng tầng 25 penthouse tòa A1 Cora Tower (bản vẽ chủ đầu tư)', 'mặt bằng', 'Tầng 25 – tòa A1' ),
		$i( 'penthouse-cora-tower-tang-lung-25-toa-a1', 'Mặt bằng tầng lửng gợi ý penthouse tòa A1 Cora Tower (bản vẽ chủ đầu tư)', 'mặt bằng', 'Tầng lửng – tòa A1' ),
		$i( 'penthouse-cora-tower-mat-bang-tang-25-toa-a2', 'Mặt bằng tầng 25 penthouse tòa A2 Cora Tower (bản vẽ chủ đầu tư)', 'mặt bằng', 'Tầng 25 – tòa A2' ),
		$i( 'penthouse-cora-tower-tang-lung-25-toa-a2', 'Mặt bằng tầng lửng gợi ý penthouse tòa A2 Cora Tower (bản vẽ chủ đầu tư)', 'mặt bằng', 'Tầng lửng – tòa A2' ),
	);

	$content = <<<'HTML'
<p><strong>Penthouse Cora Tower</strong> là 48 căn trên tầng 25 – tầng cao nhất của hai tòa A1 và A2 thuộc <a href="/du-an/cora-tower/">Cora Tower</a>, dự án căn hộ Sun Group tại giao lộ Nguyễn Phước Lan – đường 29/3, trung tâm khu đô thị Sun NeO City (Hòa Xuân, Đà Nẵng). Mỗi tòa có 24 căn penthouse, và chủ đầu tư đưa kèm mặt bằng tầng lửng gợi ý để chủ nhà làm thêm một sàn trong căn.</p>
<p>Trang này tổng hợp số căn, loại căn, diện tích và cách thanh toán của penthouse Cora Tower theo bộ bản vẽ của chủ đầu tư, để anh chị so sánh trước khi hỏi giá từng căn.</p>

<h2>Penthouse Cora Tower: thông tin nhanh</h2>
<table>
<tr><th>Hạng mục</th><th>Thông tin</th></tr>
<tr><td>Vị trí</td><td>Tầng 25, tòa A1 và A2 Cora Tower, giao lộ Nguyễn Phước Lan – 29/3, Sun NeO City</td></tr>
<tr><td>Số căn</td><td>48 căn: tòa A1 24 căn, tòa A2 24 căn</td></tr>
<tr><td>Loại căn (tầng chính)</td><td>1PN, 1PN+1, 2PN, 2PN+1</td></tr>
<tr><td>Diện tích thông thủy</td><td>Khoảng 51,9 – 88,6 m²</td></tr>
<tr><td>Tầng lửng</td><td>Có mặt bằng tầng lửng gợi ý cho từng căn</td></tr>
<tr><td>Bàn giao Cora Tower</td><td>Dự kiến 30/07/2027</td></tr>
<tr><td>Sở hữu</td><td>Lâu dài</td></tr>
</table>
<!--hh-img:img/sun-neo-city/sun-neo-city-cora-tower-hoang-hon.jpg|Penthouse Cora Tower nằm ở tầng 25 – tầng trên cùng của hai tòa A1, A2 (phối cảnh chủ đầu tư)-->

<h2>Loại căn và diện tích penthouse Cora Tower</h2>
<p>Theo mặt bằng tầng 25 của chủ đầu tư, hai tòa có tổng cộng 48 căn penthouse. Diện tích dưới đây là diện tích thông thủy ghi trên bản vẽ; số chính thức theo văn bản ký kết.</p>
<table>
<tr><th>Loại căn</th><th>Tòa A1</th><th>Tòa A2</th><th>Diện tích thông thủy</th></tr>
<tr><td>1PN</td><td>16 căn</td><td>18 căn</td><td>51,9 – 88,6 m²</td></tr>
<tr><td>1PN+1</td><td>3 căn</td><td>1 căn</td><td>52,5 – 67,1 m²</td></tr>
<tr><td>2PN</td><td>4 căn</td><td>4 căn</td><td>59,3 – 71,3 m²</td></tr>
<tr><td>2PN+1</td><td>1 căn</td><td>1 căn</td><td>81,8 m²</td></tr>
</table>
<p>Phần lớn penthouse Cora Tower là căn 1PN khoảng 53 – 54 m², hợp người mua lần đầu vào phân khúc tầng đỉnh với tổng tiền gọn. Một số căn 1PN ở đầu hồi rộng tới 87 – 88 m². Mỗi tòa chỉ có 1 căn 2PN+1 khoảng 81,8 m², nằm ở góc tòa.</p>

<h2>Gợi ý duplex: một căn thêm phòng nhờ tầng lửng</h2>
<p>Bộ bản vẽ có mặt bằng tầng lửng gợi ý cho từng căn penthouse Cora Tower. Khi làm thêm tầng lửng theo gợi ý, số phòng ngủ tăng lên như sau:</p>
<ul>
<li>Căn 1PN khoảng 53 – 54 m² → bố trí thành <strong>2PN+1</strong>.</li>
<li>Căn 1PN nhỏ nhất khoảng 51,9 m² → thành <strong>2PN</strong>.</li>
<li>Căn 1PN đầu hồi khoảng 64 m² → thành <strong>3PN</strong>; căn 1PN rộng 87 – 88 m² → thành <strong>3PN+1</strong>.</li>
<li>Căn 1PN+1 → <strong>2PN+1</strong>; căn 2PN → <strong>3PN</strong>; căn 2PN+1 → <strong>3PN+1</strong>.</li>
</ul>
<!--hh-img:img/sun-neo-city/penthouse-cora-tower-tang-lung-25-toa-a1.jpg|Penthouse Cora Tower tòa A1 – mặt bằng tầng lửng gợi ý: căn 1PN thành 2PN+1, căn 2PN thành 3PN (bản vẽ chủ đầu tư)-->
<p>Tầng lửng do chủ nhà tự làm sau khi nhận căn theo phương án được ban quản lý duyệt. Chiều cao thông thủy chính thức và cách ghi diện tích tầng lửng trên giấy tờ cần hỏi rõ chủ đầu tư trước khi ký.</p>

<h2>Mặt bằng tầng 25 hai tòa A1, A2</h2>
<!--hh-img:img/sun-neo-city/penthouse-cora-tower-mat-bang-tang-25-toa-a1.jpg|Mặt bằng tầng 25 penthouse Cora Tower tòa A1: 24 căn 1PN, 1PN+1, 2PN, 2PN+1 (bản vẽ chủ đầu tư)-->
<!--hh-img:img/sun-neo-city/penthouse-cora-tower-mat-bang-tang-25-toa-a2.jpg|Mặt bằng tầng 25 penthouse Cora Tower tòa A2: 24 căn (bản vẽ chủ đầu tư)-->
<p>Tòa A1 có nhiều căn 1PN+1 hơn (3 căn), tòa A2 có nhiều căn 1PN hơn (18 căn). Căn 2PN và 2PN+1 nằm ở hai đầu tòa, thoáng hai mặt.</p>

<h2>Đặt cọc và thanh toán penthouse Cora Tower</h2>
<ul>
<li><strong>Đặt cọc:</strong> 300 triệu với căn penthouse (theo chính sách bán hàng Cora Tower 11/2026).</li>
<li><strong>Vay ngân hàng:</strong> tối đa 70%, chủ đầu tư hỗ trợ lãi suất 24 tháng (không muộn hơn 30/9/2028), ân hạn gốc cùng thời gian, miễn phí trả nợ trước hạn trong thời gian hỗ trợ.</li>
<li><strong>Không vay:</strong> có chiết khấu thêm theo chính sách từng đợt.</li>
</ul>
<p>Giá penthouse Cora Tower tính theo từng căn và từng đợt ra hàng. Chi tiết chính sách: <a href="/chinh-sach-ban-hang-cora-tower-thang-11-2026/">chính sách bán hàng Cora Tower</a>.</p>

<h2>Penthouse Cora Tower hay Spana Tower?</h2>
<p>Cả hai cùng khu Sun NeO City. <a href="/du-an/penthouse-spana-tower/">Penthouse Spana Tower</a> nằm ở tầng 22 chân cầu Hòa Xuân, sát sông Cẩm Lệ, có 52 căn từ Studio đến 3PN. Penthouse Cora Tower ở tầng 25 – cao hơn, nằm giữa khu đô thị tại giao lộ Nguyễn Phước Lan – 29/3, phần lớn là căn 1PN dễ vào tiền. Xem tổng quan ba dự án tại <a href="/penthouse-spana-cora-s-light-sun-neo-city/">penthouse Sun NeO City</a>.</p>

<h2>Nhận định của Hoàng Hiệp</h2>
<p>Penthouse Cora Tower hợp với người muốn ở tầng cao nhất của một dự án Sun Group trong khu Nam Hòa Xuân, ngân sách cho căn 1PN, và sẵn sàng tự làm tầng lửng để có thêm phòng. Trước khi chọn căn, anh chị nên hỏi rõ: chiều cao thông thủy chính thức, diện tích tầng lửng được ghi thế nào trên giấy tờ, chi phí và thời hạn hoàn thiện tầng lửng, và căn nhìn về hướng nào.</p>
<p>Nhận mặt bằng tầng 25, layout tầng lửng từng căn, giá và căn còn trống: <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: bộ layout penthouse của chủ đầu tư (mặt bằng tầng 25 và tầng lửng gợi ý tòa A1, A2); chính sách bán hàng Cora Tower 11/2026. Thông tin tham khảo, thông số chính thức theo văn bản ký kết.</p>
HTML;

	$projects[] = array(
		'slug'    => 'penthouse-cora-tower',
		'title'   => 'Penthouse Cora Tower – 48 căn tầng 25 tòa A1, A2',
		'type'    => 'can-ho-so-huu-lau-dai',
		'area'    => 'cam-le',
		'parent'  => 'cora-tower',
		'order'   => 2,
		'excerpt' => 'Penthouse Cora Tower: 48 căn tầng 25 hai tòa A1, A2 tại giao lộ Nguyễn Phước Lan – 29/3, Sun NeO City. Căn 1PN, 1PN+1, 2PN, 2PN+1 khoảng 51,9 – 88,6 m², có mặt bằng tầng lửng gợi ý. Cọc 300 triệu, vay 70%.',
		'meta'    => array(
			'hh_p_status'       => 'dang-mo-ban',
			'hh_p_developer'    => 'Tập đoàn Sun Group (Sun Property phát triển)',
			'hh_p_type'         => 'Penthouse tầng 25, có gợi ý tầng lửng',
			'hh_p_address'      => 'Tầng 25 tòa A1, A2 Cora Tower, giao lộ Nguyễn Phước Lan – đường 29/3, Sun NeO City, Hòa Xuân, Đà Nẵng',
			'hh_p_map_coords'   => '16.018472, 108.229944', // tọa độ Cora Tower (bảng Tọa độ các dự án: 16°01'06.5"N 108°13'47.8"E)
			'hh_p_blocks'       => 'Tầng 25 của 2 tòa A1 (24 căn) và A2 (24 căn)',
			'hh_p_units'        => '48 căn penthouse',
			'hh_p_unit_area'    => 'Khoảng 51,9 – 88,6 m² thông thủy',
			'hh_p_ownership'    => 'Sở hữu lâu dài',
			'hh_p_handover'     => '30/07/2027 (dự kiến, theo Cora Tower)',
			'hh_p_loan'         => 'Vay tối đa 70%, hỗ trợ lãi suất 24 tháng (không muộn hơn 30/9/2028)',
			'hh_p_policy'       => "Đặt cọc penthouse 300 triệu\nVay tối đa 70%, hỗ trợ lãi 24 tháng, ân hạn gốc\nKhông vay: chiết khấu thêm theo chính sách từng đợt",
			'hh_p_unit_types'   => "Penthouse 1PN | 51,9 – 88,6 m² | 1 | Liên hệ\nPenthouse 1PN+1 | 52,5 – 67,1 m² | 1 + phòng đa năng | Liên hệ\nPenthouse 2PN | 59,3 – 71,3 m² | 2 | Liên hệ\nPenthouse 2PN+1 | 81,8 m² | 2 + phòng đa năng | Liên hệ",
			'hh_p_highlights'   => "48 căn trên tầng 25 – tầng cao nhất hai tòa A1, A2\nCó mặt bằng tầng lửng gợi ý: căn 1PN thành 2PN+1, căn 2PN thành 3PN\nGiao lộ Nguyễn Phước Lan – 29/3, trung tâm Sun NeO City\nCọc 300 triệu, vay 70% hỗ trợ lãi 24 tháng",
			'hh_p_image_links'  => implode( "\n", $img ),
			'hh_p_faq'          => "Penthouse Cora Tower có bao nhiêu căn? | 48 căn trên tầng 25: tòa A1 24 căn, tòa A2 24 căn.\nPenthouse Cora Tower có những loại căn nào? | Căn 1PN, 1PN+1, 2PN và 2PN+1, diện tích thông thủy khoảng 51,9 – 88,6 m².\nPenthouse Cora Tower làm duplex được không? | Chủ đầu tư có mặt bằng tầng lửng gợi ý cho từng căn: căn 1PN khoảng 54 m² thành 2PN+1, căn 2PN thành 3PN, căn 2PN+1 thành 3PN+1.\nĐặt cọc penthouse Cora Tower bao nhiêu? | 300 triệu theo chính sách bán hàng 11/2026; vay tối đa 70%, hỗ trợ lãi suất 24 tháng.",
			'rank_math_title'         => 'Penthouse Cora Tower: 48 căn tầng 25, layout tầng lửng',
			'rank_math_description'   => 'Penthouse Cora Tower tại Sun NeO City, Hòa Xuân Đà Nẵng: 48 căn tầng 25 tòa A1, A2, căn 1PN đến 2PN+1 có tầng lửng gợi ý. Xem diện tích, cọc, vay.',
			'rank_math_focus_keyword' => 'penthouse Cora Tower,Cora Tower tầng 25,duplex Cora Tower',
		),
		'content' => $content,
		'sources' => array( 'https://dantri.com.vn/bat-dong-san/sun-property-ra-mat-dong-penthouse-shophouse-khoi-de-gioi-han-tai-nam-trung-tam-da-nang-20260811094649419.htm' ),
	);
	return $projects;
}
