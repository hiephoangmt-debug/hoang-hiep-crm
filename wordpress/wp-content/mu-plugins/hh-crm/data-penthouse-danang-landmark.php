<?php
/**
 * Penthouse Danang Landmark – trang dự án con của Danang Landmark (/du-an/penthouse-danang-landmark/).
 * Nguồn: catalogue "Bản vẽ kỹ thuật" của chủ đầu tư Cosmos Housing (trang căn hộ loại V, PE tầng 31 tháp Phoenix;
 * căn hộ Duplex 01 – 03 tầng 38 – 39 tháp Dragon: diện tích thông thủy từng tầng và tổng), mặt bằng tầng 31 đã vẽ lại
 * trên web, dữ liệu dự án Danang Landmark (pháp lý 03/03/2026, bàn giao dự kiến 2027, quy định thanh toán).
 * Giá penthouse, duplex chưa có → "Liên hệ" (không tự thêm giá).
 * NHÁP: chưa require trong plugin – chờ anh Hiệp trả lời "đăng".
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'hh_project_dataset', 'hh_dataset_penthouse_danang_landmark', 52 );
function hh_dataset_penthouse_danang_landmark( $projects ) {
	$i   = static fn( $f, $alt, $where, $title = '' ) => "plugin:img/danang-landmark/danang-landmark-$f.jpg | $alt | $where" . ( $title ? " | $title" : '' );
	$img = array(
		$i( 'thap-doi-cau-rong-hoang-hon', 'Penthouse Danang Landmark – tháp đôi Phoenix, Dragon bên sông Hàn và cầu Rồng lúc hoàng hôn (phối cảnh chủ đầu tư)', 'đại diện' ),
		$i( 'thap-doi-ve-dem-ben-song', 'Tháp đôi Danang Landmark về đêm bên sông Hàn (phối cảnh chủ đầu tư)', 'tổng thể' ),
		$i( 'view-huong-song-han', 'Tầm nhìn hướng sông Hàn từ tầng cao Danang Landmark (ảnh minh họa chủ đầu tư)', 'thư viện' ),
		$i( 'view-huong-cau-rong', 'Tầm nhìn hướng cầu Rồng từ tầng cao Danang Landmark (ảnh minh họa chủ đầu tư)', 'thư viện' ),
		$i( 'can-mau-phong-khach-view-song', 'Phòng khách căn mẫu Danang Landmark nhìn ra sông Hàn (ảnh căn hộ mẫu)', 'thư viện' ),
		$i( 'mb-dung-tang-31', 'Mặt bằng tầng 31 Danang Landmark: penthouse V và PE tháp Phoenix (vẽ lại theo mặt bằng chủ đầu tư)', 'mặt bằng', 'Tầng 31 – penthouse Phoenix' ),
		$i( 'layout-phoenix-can-v', 'Layout penthouse V tầng 31 tháp Phoenix Danang Landmark – 3 phòng ngủ, thông thủy 167,40 m² (phối cảnh minh họa)', 'mặt bằng', 'Penthouse V – 167,40 m²' ),
		$i( 'layout-phoenix-can-pe', 'Layout penthouse PE tầng 31 tháp Phoenix Danang Landmark – 2 phòng ngủ, thông thủy 145,72 m² (phối cảnh minh họa)', 'mặt bằng', 'Penthouse PE – 145,72 m²' ),
		$i( 'layout-duplex-dpu1-tang-38', 'Duplex 01 tháp Dragon Danang Landmark – tầng 38 (phối cảnh minh họa layout)', 'mặt bằng', 'Duplex 01 – tầng 38' ),
		$i( 'layout-duplex-dpu1-tang-39', 'Duplex 01 tháp Dragon Danang Landmark – tầng 39 (phối cảnh minh họa layout)', 'mặt bằng', 'Duplex 01 – tầng 39' ),
		$i( 'layout-duplex-dpu2-tang-38', 'Duplex 02 tháp Dragon Danang Landmark – tầng 38 (phối cảnh minh họa layout)', 'mặt bằng', 'Duplex 02 – tầng 38' ),
		$i( 'layout-duplex-dpu2-tang-39', 'Duplex 02 tháp Dragon Danang Landmark – tầng 39 (phối cảnh minh họa layout)', 'mặt bằng', 'Duplex 02 – tầng 39' ),
		$i( 'layout-duplex-dpu3-tang-38', 'Duplex 03 tháp Dragon Danang Landmark – tầng 38, 3 phòng ngủ (phối cảnh minh họa layout)', 'mặt bằng', 'Duplex 03 – tầng 38' ),
		$i( 'layout-duplex-dpu3-tang-39', 'Duplex 03 tháp Dragon Danang Landmark – tầng 39, phòng bi-a, quầy bar, thông tầng (phối cảnh minh họa layout)', 'mặt bằng', 'Duplex 03 – tầng 39' ),
	);

	$content = <<<'HTML'
<p><strong>Penthouse Danang Landmark</strong> là 5 căn ở các tầng cao nhất của tháp đôi <a href="/du-an/danang-landmark/">Danang Landmark</a> trên đường Bạch Đằng nối dài, cạnh công viên APEC và cầu Rồng (Hải Châu, Đà Nẵng): 2 căn penthouse ở tầng 31 tháp Phoenix và 3 căn duplex thông hai tầng 38 – 39 tháp Dragon. Đây là nhóm căn lớn nhất dự án, từ 145,72 m² đến 390,47 m².</p>
<p>Trang này tổng hợp diện tích, số phòng ngủ và layout từng căn theo catalogue bản vẽ kỹ thuật của chủ đầu tư Cosmos Housing, để anh chị so sánh trước khi hỏi giá.</p>

<h2>Penthouse Danang Landmark: thông tin nhanh</h2>
<table>
<tr><th>Hạng mục</th><th>Thông tin</th></tr>
<tr><td>Vị trí</td><td>Tầng 31 tháp Phoenix (31 tầng) và tầng 38 – 39 tháp Dragon (39 tầng), Bạch Đằng nối dài, cạnh công viên APEC</td></tr>
<tr><td>Số căn</td><td>5 căn: 2 penthouse (V, PE) và 3 duplex (Duplex 01, 02, 03)</td></tr>
<tr><td>Diện tích</td><td>145,72 – 390,47 m² thông thủy</td></tr>
<tr><td>Phòng ngủ</td><td>2 – 3 phòng ngủ</td></tr>
<tr><td>Pháp lý</td><td>Sở Xây dựng xác nhận đủ điều kiện kinh doanh nhà ở hình thành trong tương lai (03/03/2026); sở hữu lâu dài</td></tr>
<tr><td>Bàn giao</td><td>Dự kiến năm 2027 (theo Danang Landmark)</td></tr>
<tr><td>Giá</td><td>Liên hệ (giá theo từng căn)</td></tr>
</table>

<h2>Penthouse tầng 31 tháp Phoenix: căn V và PE</h2>
<p>Tầng 31 là tầng trên cùng của tháp Phoenix và chỉ có 2 căn. Theo catalogue chủ đầu tư:</p>
<table>
<tr><th>Căn</th><th>Phòng ngủ</th><th>Thông thủy</th><th>Trong căn</th><th>Ban công</th></tr>
<tr><td>Penthouse V</td><td>3</td><td>167,40 m²</td><td>152,01 m²</td><td>15,39 m²</td></tr>
<tr><td>Penthouse PE</td><td>2</td><td>145,72 m²</td><td>134,96 m²</td><td>10,76 m²</td></tr>
</table>
<p>Trên mặt bằng tầng 31, căn V nằm ở góc phía núi – cầu Rồng, căn PE ở góc phía sông Hàn – cầu Trần Thị Lý. Hai căn chiếm trọn một tầng, mỗi căn có hai mặt thoáng.</p>

<h2>Duplex tầng 38 – 39 tháp Dragon: Duplex 01, 02, 03</h2>
<p>Ba căn duplex thông hai tầng 38 – 39 trên đỉnh tháp Dragon, cũng là ba căn trên cao nhất dự án. Catalogue ghi diện tích thông thủy từng tầng như sau:</p>
<table>
<tr><th>Căn</th><th>Phòng ngủ</th><th>Tầng 38</th><th>Tầng 39</th><th>Tổng thông thủy</th></tr>
<tr><td>Duplex 01</td><td>2</td><td>108,97 m²</td><td>119,86 m² (ban công 32,48 m²)</td><td>228,83 m²</td></tr>
<tr><td>Duplex 02</td><td>2</td><td>111,60 m²</td><td>105,40 m² (ban công 29,46 m²)</td><td>217,00 m²</td></tr>
<tr><td>Duplex 03</td><td>3</td><td>205,17 m²</td><td>185,30 m² (ban công 5,77 m²)</td><td>390,47 m²</td></tr>
</table>
<p>Theo phối cảnh layout, Duplex 01 và 02 đặt phòng khách, bếp ở một tầng và phòng ngủ ở tầng còn lại, có ban công lớn ở tầng 39. Duplex 03 là căn rộng nhất dự án: tầng 39 có khoảng thông tầng, quầy bar và phòng bi-a.</p>

<h2>Thanh toán và chính sách</h2>
<p>Danang Landmark thanh toán theo Luật Kinh doanh bất động sản 2023: đặt cọc không quá 5% giá bán, thanh toán lần đầu không quá 30% giá trị hợp đồng (gồm tiền cọc), tổng thanh toán trước bàn giao không quá 70%. Chủ đầu tư phải giải chấp trước khi ký hợp đồng mua bán. Bảng giá đợt 4 (15/12/2026) của các căn điển hình khoảng 100 – 168 triệu/m², chưa gồm VAT và 2% kinh phí bảo trì; penthouse và duplex báo giá riêng từng căn.</p>

<h2>So sánh penthouse Danang Landmark với penthouse khác ven sông Hàn</h2>
<p>Penthouse Danang Landmark ít căn nhất trong nhóm dự án ven sông Hàn: chỉ 5 căn. Anh chị có thể so sánh thêm với <a href="/penthouse-thap-aurora-da-nang-downtown/">penthouse tháp Aurora Đà Nẵng Downtown</a>, <a href="/penthouse-nobu-residences-da-nang/">penthouse Nobu Residences Đà Nẵng</a> và <a href="/penthouse-the-filmore-da-nang/">penthouse The Filmore Đà Nẵng</a>. Tổng quan dự án, giá và pháp lý xem tại bài <a href="/danang-landmark-can-ho-canh-cau-rong/">Danang Landmark căn hộ cạnh cầu Rồng</a>.</p>

<h2>Ai hợp với penthouse Danang Landmark?</h2>
<ul>
<li>Gia đình cần căn rộng ở trung tâm Hải Châu, nhìn sông Hàn, cầu Rồng và pháo hoa DIFF.</li>
<li>Người muốn duplex thông tầng ở vị trí cao nhất dự án, ít người ở chung tầng.</li>
<li>Người mua giữ tài sản lâu dài: căn số lượng ít, sở hữu lâu dài, dự án thuộc danh sách được bán cho người nước ngoài.</li>
</ul>
<p>Cần hỏi thêm trước khi chọn: giá từng căn, tình trạng giải chấp, phí quản lý căn diện tích lớn, chỗ đậu xe đi kèm.</p>
<p>Nguồn: catalogue bản vẽ kỹ thuật Danang Landmark của chủ đầu tư; Sở Xây dựng Đà Nẵng (03/03/2026). Thông số chính thức theo hợp đồng mua bán.</p>
HTML;

	$projects[] = array(
		'slug'    => 'penthouse-danang-landmark',
		'title'   => 'Penthouse Danang Landmark – 2 penthouse tầng 31, 3 duplex tầng 38 – 39',
		'type'    => 'can-ho-so-huu-lau-dai',
		'area'    => 'hai-chau',
		'parent'  => 'danang-landmark',
		'order'   => 2,
		'excerpt' => 'Penthouse Danang Landmark: 2 căn penthouse V, PE tầng 31 tháp Phoenix và 3 căn duplex tầng 38 – 39 tháp Dragon, 145,72 – 390,47 m², 2 – 3 phòng ngủ, cạnh công viên APEC và cầu Rồng, Hải Châu.',
		'meta'    => array(
			'hh_p_status'       => 'dang-mo-ban',
			'hh_p_developer'    => 'Công ty CP Cosmos Housing',
			'hh_p_type'         => 'Penthouse và duplex thông tầng',
			'hh_p_address'      => 'Tầng 31 tháp Phoenix, tầng 38 – 39 tháp Dragon, Danang Landmark, đường Bạch Đằng nối dài, cạnh công viên APEC, Hải Châu, Đà Nẵng',
			'hh_p_map_coords'   => '16.057265, 108.223556', // tọa độ Danang Landmark (Google Maps, 23/12/2026)
			'hh_p_blocks'       => 'Tầng 31 tháp Phoenix (2 penthouse) và tầng 38 – 39 tháp Dragon (3 duplex)',
			'hh_p_units'        => '5 căn: 2 penthouse, 3 duplex',
			'hh_p_unit_area'    => '145,72 – 390,47 m² thông thủy',
			'hh_p_floors'       => 'Tầng 31 (trên cùng tháp Phoenix), tầng 38 – 39 (trên cùng tháp Dragon)',
			'hh_p_ownership'    => 'Sở hữu lâu dài',
			'hh_p_legal'        => 'Sở Xây dựng Đà Nẵng xác nhận đủ điều kiện kinh doanh nhà ở hình thành trong tương lai (03/03/2026); chủ đầu tư phải giải chấp trước khi ký hợp đồng mua bán',
			'hh_p_handover'     => 'Dự kiến năm 2027 (theo Danang Landmark)',
			'hh_p_policy'       => "Đặt cọc không quá 5% giá bán\nThanh toán lần đầu không quá 30% (gồm cọc)\nTrước bàn giao không quá 70% (Luật Kinh doanh BĐS 2023)",
			'hh_p_unit_types'   => "Penthouse PE tầng 31 Phoenix | 145,72 m² | 2 | Liên hệ\nPenthouse V tầng 31 Phoenix | 167,40 m² | 3 | Liên hệ\nDuplex 02 tầng 38 – 39 Dragon | 217,00 m² | 2 | Liên hệ\nDuplex 01 tầng 38 – 39 Dragon | 228,83 m² | 2 | Liên hệ\nDuplex 03 tầng 38 – 39 Dragon | 390,47 m² | 3 | Liên hệ",
			'hh_p_highlights'   => "Chỉ 5 căn trên các tầng cao nhất tháp đôi\n2 penthouse tầng 31 Phoenix chiếm trọn một tầng\n3 duplex thông tầng 38 – 39 Dragon, căn lớn nhất 390,47 m²\nCạnh công viên APEC, cầu Rồng, sông Hàn",
			'hh_p_image_links'  => implode( "\n", $img ),
			'hh_p_faq'          => "Penthouse Danang Landmark có bao nhiêu căn? | 5 căn: 2 penthouse V, PE ở tầng 31 tháp Phoenix và 3 duplex ở tầng 38 – 39 tháp Dragon.\nPenthouse Danang Landmark rộng bao nhiêu? | Penthouse PE 145,72 m², V 167,40 m²; duplex 217,00 – 390,47 m² thông thủy.\nDuplex Danang Landmark có mấy phòng ngủ? | Duplex 01 và 02 có 2 phòng ngủ, Duplex 03 có 3 phòng ngủ.\nPenthouse Danang Landmark giá bao nhiêu? | Chủ đầu tư báo giá riêng từng căn – liên hệ Hoàng Hiệp để nhận giá.\nKhi nào bàn giao penthouse Danang Landmark? | Dự kiến năm 2027 theo tiến độ dự án.",
			'rank_math_title'         => 'Penthouse Danang Landmark: 5 căn, duplex 390 m²',
			'rank_math_description'   => 'Penthouse Danang Landmark cạnh cầu Rồng, Hải Châu Đà Nẵng: 2 penthouse tầng 31, 3 duplex tầng 38 – 39, 145 – 390 m². Xem diện tích, layout từng căn.',
			'rank_math_focus_keyword' => 'penthouse Danang Landmark,duplex Danang Landmark,Danang Landmark tầng 31',
		),
		'content' => $content,
		'sources' => array( 'https://tuoitre.vn/du-an-2-toa-thap-doi-danang-landmark-duoc-phep-ban-so-do-dang-the-chap-xu-ly-the-nao-2026030412353236.htm' ),
	);
	return $projects;
}
