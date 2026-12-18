<?php
/**
 * Dự án mới 18/12/2026 (anh Hiệp: lấy ảnh cho dự án chưa có trên web – "lên luôn"):
 * The Sang Residence (57 Phạm Kiệt, Ngũ Hành Sơn) và M Landmark Residences (58 Bạch Đằng, Hải Châu).
 * Thông tin lấy từ trang dự án tương ứng trên hoanggiaminh.com (trang của anh Hiệp), viết lại; bỏ tên đơn vị phân phối,
 * bỏ số điện thoại khác. Giá là mức chào bán tham khảo. Ảnh đã lọc trùng, bỏ mặt bằng có số căn.
 * Kèm 6 ảnh bổ sung cho Times Square Đà Nẵng (cùng dự án mà hoanggiaminh gọi là FUTA Residence: Kim Long Nam, 196 – 198 Võ Nguyên Giáp, tháp CT3 & CT7).
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'hh_project_dataset', 'hh_dataset_the_sang_m_landmark', 20 );
function hh_dataset_the_sang_m_landmark( $projects ) {
	$ts = 'plugin:img/the-sang/';
	$ml = 'plugin:img/m-landmark/';

	$projects[] = array(
		'slug'    => 'the-sang-residence-da-nang',
		'title'   => 'The Sang Residence Đà Nẵng',
		'type'    => 'can-ho-so-huu-lau-dai',
		'area'    => 'ngu-hanh-son',
		'excerpt' => 'Tòa căn hộ sở hữu lâu dài 28 tầng tại 57 Phạm Kiệt (Ngũ Hành Sơn, Đà Nẵng), cách biển Mỹ Khê vài phút đi bộ: 298 căn 1 – 3 phòng ngủ, 62 – 105,5 m², đã bàn giao, giá chuyển nhượng tham khảo khoảng 50 – 75 triệu/m².',
		'meta'    => array(
			'hh_p_status'        => 'da-ban-giao',
			'hh_p_developer'     => 'Công ty Cổ phần Đầu tư và Xây dựng The Sang',
			'hh_p_type'          => 'Căn hộ chung cư sở hữu lâu dài (1 – 3 phòng ngủ) gần biển Mỹ Khê',
			'hh_p_address'       => '57 Phạm Kiệt, phường Ngũ Hành Sơn (Khuê Mỹ cũ), Đà Nẵng',
			'hh_p_scale'         => 'Đất 2.854 m², tổng sàn khoảng 40.936 m²',
			'hh_p_blocks'        => '1 tòa',
			'hh_p_floors'        => '28 tầng nổi, 1 tầng kỹ thuật, 2 tầng hầm (cao khoảng 100 m)',
			'hh_p_units'         => '298 căn',
			'hh_p_unit_area'     => 'Khoảng 62 – 105,5 m²',
			'hh_p_price_m2'      => 'Khoảng 50 – 75 triệu/m² (giá chuyển nhượng tham khảo, tin chào bán 2026)',
			'hh_p_price_from'    => 3250,
			'hh_p_ownership'     => 'Sở hữu lâu dài (người Việt Nam)',
			'hh_p_legal'         => 'Quy hoạch chi tiết 1/500 (1/11/2019); Giấy phép xây dựng số 128/GPXD (Sở Xây dựng, 28/5/2020); Công văn 2152/SXD-QLN (7/4/2022) xác nhận căn hộ đủ điều kiện bán đợt đầu, các đợt sau được xác nhận 2022 – 2023',
			'hh_p_handover'      => 'Đã bàn giao (theo tin rao thị trường, từ đầu năm 2026)',
			'hh_p_highlights'    => "Cách bãi biển Mỹ Khê 2 – 3 phút đi bộ, khu dân cư đã ổn định giữa Võ Nguyên Giáp và Ngũ Hành Sơn\nKhoảng 80% số căn nhìn ra biển Mỹ Khê (theo chủ đầu tư)\nSở hữu lâu dài, đã bàn giao – mua ở hoặc cho thuê ngay\nCơ cấu căn 1 – 2 phòng ngủ hợp cho thuê khách du lịch, chuyên gia",
			'hh_p_location_desc' => 'The Sang Residence nằm trên đường Phạm Kiệt, trong khu dân cư nhà máy cao su cũ giữa đường ven biển Võ Nguyên Giáp và đường Ngũ Hành Sơn. Từ tòa nhà đi bộ vài phút là tới bãi biển Mỹ Khê; xung quanh nhiều khách sạn, nhà hàng hải sản và quán cà phê.',
			'hh_p_connections'   => "2 – 3 phút đi bộ | Bãi biển Mỹ Khê\n5 phút | Đại học Kinh tế Đà Nẵng\n10 phút | Cầu Rồng, cầu sông Hàn\n10 phút | Danh thắng Ngũ Hành Sơn\n15 phút | Sân bay quốc tế Đà Nẵng\n40 phút | Phố cổ Hội An",
			'hh_p_amenities_in'  => "Hồ bơi vô cực, có khu riêng cho trẻ em\nCông viên trên cao Sky Park, đường dạo, vườn hoa\nPhòng gym, yoga, spa\nNhà hàng, bar, cà phê, cửa hàng tiện lợi\nNhà trẻ, mẫu giáo\nĐại sảnh thông tầng, phòng họp đa năng\nBãi đỗ xe thông minh 2 tầng hầm",
			'hh_p_amenities_out' => "Bãi biển Mỹ Khê\nĐường ven biển Võ Nguyên Giáp\nĐại học Kinh tế Đà Nẵng\nDanh thắng Ngũ Hành Sơn",
			'hh_p_unit_types'    => "Căn 1PN | Khoảng 62 m² (thông thủy khoảng 58 m²) | 1 | Khoảng 3,25 – 3,7 tỷ (chuyển nhượng, tham khảo)\nCăn 2PN | Khoảng 72 – 82,5 m² | 2 | Khoảng 3,3 – 4,9 tỷ (chuyển nhượng, tham khảo)\nCăn 3PN | Đến khoảng 105,5 m² | 3 | Liên hệ",
			'hh_p_progress'      => "1/11/2019 | Phê duyệt quy hoạch chi tiết 1/500\n4 – 5/2020 | Chấp thuận chủ trương đầu tư, công nhận chủ đầu tư\n28/5/2020 | Giấy phép xây dựng số 128/GPXD\n20/6/2020 | Khởi công\n7/4/2022 | Sở Xây dựng xác nhận căn hộ đủ điều kiện bán (đợt đầu)\n24/9/2022 | Ra mắt căn hộ mẫu\n5/2025 | Hoàn thành kết cấu toàn tòa nhà\nĐầu 2026 | Bàn giao căn hộ (theo tin rao thị trường)",
			'hh_p_rental'        => 'Tin rao năm 2026 có căn 2PN 82,5 m² nhìn biển chào thuê khoảng 25 triệu/tháng (giá chào, chưa phải giá chốt). Khi tính lợi nhuận cho thuê nên trừ phí quản lý và chi phí vận hành.',
			'hh_p_faq'           => "The Sang Residence của chủ đầu tư nào? | Công ty Cổ phần Đầu tư và Xây dựng The Sang.\nThe Sang Residence ở đâu? | Số 57 Phạm Kiệt, phường Ngũ Hành Sơn (Khuê Mỹ cũ), Đà Nẵng, cách biển Mỹ Khê vài phút đi bộ.\nThe Sang Residence có bao nhiêu căn? | 298 căn hộ 1 – 3 phòng ngủ, diện tích khoảng 62 – 105,5 m².\nCăn hộ The Sang sở hữu bao lâu? | Sở hữu lâu dài với người Việt Nam, theo công bố của chủ đầu tư.\nThe Sang Residence đã bàn giao chưa? | Tòa nhà xong kết cấu từ 5/2025; theo tin rao thị trường, căn hộ bàn giao từ đầu năm 2026. Với từng căn nên xem biên bản bàn giao.\nGiá The Sang Residence bao nhiêu? | Tham khảo khoảng 50 – 75 triệu/m² theo tin chào bán năm 2026; căn 1PN khoảng 3,25 – 3,7 tỷ.",
			'hh_p_image_links'   => $ts . 'the-sang-toa-thap-thuc-te.jpg | Tòa tháp The Sang Residence 28 tầng trên đường Phạm Kiệt (ảnh thực tế) | đại diện' . "\n"
				. $ts . 'the-sang-flycam-bien-my-khe.jpg | The Sang Residence nhìn từ trên cao, phía sau là biển Mỹ Khê (ảnh thực tế) | tổng thể' . "\n"
				. $ts . 'the-sang-sky-park.jpg | Công viên trên cao Sky Park The Sang Residence (phối cảnh minh họa) | tiện ích' . "\n"
				. $ts . 'the-sang-khu-vui-choi-tre-em.jpg | Khu vui chơi trẻ em The Sang Residence (phối cảnh minh họa) | tiện ích' . "\n"
				. $ts . 'the-sang-noi-that-can-1pn.jpg | Nội thất căn 1 phòng ngủ The Sang Residence (phối cảnh minh họa) | thư viện',
			'rank_math_title'       => 'The Sang Residence Đà Nẵng: căn hộ gần biển Mỹ Khê',
			'rank_math_description' => 'The Sang Residence 57 Phạm Kiệt, Ngũ Hành Sơn, Đà Nẵng: 298 căn hộ sở hữu lâu dài gần biển Mỹ Khê, đã bàn giao. Xem giá chuyển nhượng, loại căn, pháp lý.',
		),
		'content' => '<p><strong>The Sang Residence Đà Nẵng</strong> là tòa căn hộ sở hữu lâu dài tại số 57 Phạm Kiệt, phường Ngũ Hành Sơn (Khuê Mỹ cũ), cách bãi biển Mỹ Khê vài phút đi bộ. Chủ đầu tư là Công ty Cổ phần Đầu tư và Xây dựng The Sang. Tòa nhà cao 28 tầng nổi trên khu đất 2.854 m², có 298 căn hộ 1 – 3 phòng ngủ, diện tích khoảng 62 – 105,5 m². Kết cấu hoàn thành từ tháng 5/2025, căn hộ được bàn giao từ đầu năm 2026 theo tin rao thị trường.</p>
<p>Đang so sánh căn hộ gần biển cùng khu? Xem <a href="/du-an/the-poet-residence-da-nang/">The Poet Residence</a>, <a href="/du-an/newtown-diamond-da-nang/">Newtown Diamond</a> hoặc các căn đang bán tại <a href="/mua-ban/ngu-hanh-son/">khu vực Ngũ Hành Sơn</a>.</p>
<h2>Vị trí The Sang Residence</h2>
<p>Đường Phạm Kiệt nằm trong khu dân cư đã ổn định giữa đường ven biển Võ Nguyên Giáp và đường Ngũ Hành Sơn. Chủ đầu tư cho biết khoảng 80% số căn nhìn ra biển Mỹ Khê, phần còn lại nhìn về sông Hàn, trung tâm thành phố và núi Ngũ Hành Sơn. Xung quanh dày khách sạn, nhà hàng hải sản, quán cà phê nên nhu cầu thuê của khách du lịch và chuyên gia khá ổn định.</p>
<h2>Quy mô và loại căn</h2>
<ul>
<li>1 tòa 28 tầng nổi, 1 tầng kỹ thuật, 2 tầng hầm, tổng sàn khoảng 40.936 m².</li>
<li>Căn 1 phòng ngủ khoảng 62 m² (thông thủy khoảng 58 m²).</li>
<li>Căn 2 phòng ngủ khoảng 72 – 82,5 m².</li>
<li>Căn 3 phòng ngủ đến khoảng 105,5 m².</li>
</ul>
<p>Căn mẫu ra mắt năm 2022 có 2 ban công, cửa kính lớn, bàn giao kèm nội thất liền tường. Mức hoàn thiện cụ thể của từng căn đối chiếu theo hợp đồng và biên bản bàn giao.</p>
<h2>Giá mua bán và cho thuê</h2>
<p>Dự án đã qua giai đoạn chủ đầu tư mở bán, giao dịch hiện chủ yếu là chuyển nhượng. Theo tin chào bán năm 2026, giá tham khảo khoảng 50 – 75 triệu/m²: căn 1PN khoảng 3,25 – 3,7 tỷ, căn 2PN khoảng 3,3 – 4,9 tỷ tùy tầng và hướng nhìn biển. Năm 2022 chủ đầu tư công bố giá từ 58 triệu/m². Trước khi mua lại, nên kiểm tra hợp đồng gốc, biên bản bàn giao, tình trạng sổ hồng và số tiền còn phải đóng cho chủ đầu tư.</p>
<h2>Pháp lý và tiến độ</h2>
<p>Dự án có quy hoạch 1/500 (11/2019), giấy phép xây dựng số 128/GPXD (5/2020), khởi công 20/6/2020. Ngày 7/4/2022, Sở Xây dựng Đà Nẵng có Công văn 2152/SXD-QLN xác nhận căn hộ đủ điều kiện bán đợt đầu, các đợt sau tiếp tục được xác nhận trong 2022 – 2023. Tiến độ bàn giao từng chậm so với kế hoạch ban đầu (năm 2022 dự kiến bàn giao 2023).</p>
<p>Liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> để nhận danh sách căn đang chuyển nhượng và giá đúng căn The Sang Residence.</p>',
		'sources' => array(),
		'fix_content' => array( '<p><strong>The Sang Residence Đà Nẵng</strong> là tòa căn hộ sở hữu lâu dài tại số 57 Phạm Kiệt, phường Ngũ Hành Sơn (Khuê Mỹ cũ), cách bãi biển Mỹ Khê vài phút đi bộ. Chủ đầu tư là Công ty Cổ phần Đầu tư và Xây dựng The Sang. Tòa nhà cao 28 tầng nổi trên khu đất 2.854 m², có 298 căn hộ 1 – 3 phòng ngủ, diện tích khoảng 62 – 105,5 m². Kết cấu hoàn thành từ tháng 5/2025, căn hộ được bàn giao từ đầu năm 2026 theo tin rao thị trường.</p>
<h2>Vị trí The Sang Residence</h2>
<p>Đường Phạm Kiệt nằm trong khu dân cư đã ổn định giữa đường ven biển Võ Nguyên Giáp và đường Ngũ Hành Sơn. Chủ đầu tư cho biết khoảng 80% số căn nhìn ra biển Mỹ Khê, phần còn lại nhìn về sông Hàn, trung tâm thành phố và núi Ngũ Hành Sơn. Xung quanh dày khách sạn, nhà hàng hải sản, quán cà phê nên nhu cầu thuê của khách du lịch và chuyên gia khá ổn định. Xem thêm các căn đang bán tại <a href="/mua-ban/ngu-hanh-son/">khu vực Ngũ Hành Sơn</a>.</p>
<h2>Quy mô và loại căn</h2>
<ul>
<li>1 tòa 28 tầng nổi, 1 tầng kỹ thuật, 2 tầng hầm, tổng sàn khoảng 40.936 m².</li>
<li>Căn 1 phòng ngủ khoảng 62 m² (thông thủy khoảng 58 m²).</li>
<li>Căn 2 phòng ngủ khoảng 72 – 82,5 m².</li>
<li>Căn 3 phòng ngủ đến khoảng 105,5 m².</li>
</ul>
<p>Căn mẫu ra mắt năm 2022 có 2 ban công, cửa kính lớn, bàn giao kèm nội thất liền tường. Mức hoàn thiện cụ thể của từng căn đối chiếu theo hợp đồng và biên bản bàn giao.</p>
<h2>Giá mua bán và cho thuê</h2>
<p>Dự án đã qua giai đoạn chủ đầu tư mở bán, giao dịch hiện chủ yếu là chuyển nhượng. Theo tin chào bán năm 2026, giá tham khảo khoảng 50 – 75 triệu/m²: căn 1PN khoảng 3,25 – 3,7 tỷ, căn 2PN khoảng 3,3 – 4,9 tỷ tùy tầng và hướng nhìn biển. Năm 2022 chủ đầu tư công bố giá từ 58 triệu/m². Trước khi mua lại, nên kiểm tra hợp đồng gốc, biên bản bàn giao, tình trạng sổ hồng và số tiền còn phải đóng cho chủ đầu tư.</p>
<h2>Pháp lý và tiến độ</h2>
<p>Dự án có quy hoạch 1/500 (11/2019), giấy phép xây dựng số 128/GPXD (5/2020), khởi công 20/6/2020. Ngày 7/4/2022, Sở Xây dựng Đà Nẵng có Công văn 2152/SXD-QLN xác nhận căn hộ đủ điều kiện bán đợt đầu, các đợt sau tiếp tục được xác nhận trong 2022 – 2023. Tiến độ bàn giao từng chậm so với kế hoạch ban đầu (năm 2022 dự kiến bàn giao 2023).</p>
<p>Đang so sánh căn hộ gần biển cùng khu? Xem <a href="/du-an/the-poet-residence-da-nang/">The Poet Residence</a> hoặc <a href="/du-an/newtown-diamond-da-nang/">Newtown Diamond</a>.</p>
<p>Liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> để nhận danh sách căn đang chuyển nhượng và giá đúng căn The Sang Residence.</p>' ),
	);

	$projects[] = array(
		'slug'    => 'm-landmark-residences-da-nang',
		'title'   => 'M Landmark Residences Đà Nẵng',
		'type'    => 'can-ho-so-huu-lau-dai',
		'area'    => 'hai-chau',
		'excerpt' => 'Khối căn hộ cao cấp trong tòa tháp M Landmark 45 tầng tại 58 Bạch Đằng (Hải Châu), mặt sông Hàn, chung tòa với khách sạn Courtyard by Marriott: 224 căn studio – 2PN từ tầng 30 đến 43, 43,1 – 88,8 m².',
		'meta'    => array(
			'hh_p_status'        => 'dang-mo-ban',
			'hh_p_developer'     => 'Công ty Cổ phần Địa ốc Foodinco (Tập đoàn Alphanam)',
			'hh_p_type'          => 'Căn hộ cao cấp chung tòa khách sạn Courtyard by Marriott (studio, 1PN, 2PN, 2PN góc)',
			'hh_p_builder'       => 'Delta (tổng thầu thi công)',
			'hh_p_manager'       => 'Marriott International vận hành Courtyard by Marriott và Marriott Executive Apartments trong tòa nhà; thiết kế DP Architects (Singapore), nội thất Pro-Fit (Hong Kong)',
			'hh_p_address'       => '58 Bạch Đằng, phường Hải Châu, Đà Nẵng – mặt sông Hàn, gần ngã tư Bạch Đằng – Nguyễn Văn Linh',
			'hh_p_scale'         => 'Đất khoảng 2.473 m², diện tích xây dựng khoảng 1.608 m²',
			'hh_p_blocks'        => '1 tòa',
			'hh_p_floors'        => '45 tầng nổi, 5 tầng hầm',
			'hh_p_units'         => '224 căn (tầng 30 – 43)',
			'hh_p_unit_area'     => 'Khoảng 43,1 – 89,6 m²',
			'hh_p_price_m2'      => 'Khoảng 148 – 258 triệu/m² (tin chào bán 2026, tham khảo)',
			'hh_p_price_from'    => 6400,
			'hh_p_ownership'     => 'Sở hữu lâu dài (theo trang giới thiệu dự án – đối chiếu hợp đồng mua bán)',
			'hh_p_legal'         => 'Quy hoạch hạ tầng kỹ thuật 1/500 (Quyết định 192/QĐ-SXD, 20/7/2018); Giấy phép xây dựng số 1926/GPXD (12/11/2018)',
			'hh_p_handover'      => 'Tòa nhà đã hoàn thiện; căn hộ dự kiến bàn giao quý III/2027 (theo chính sách bán hàng từ 1/10/2026)',
			'hh_p_highlights'    => "Mặt sông Hàn, cách cầu Rồng vài trăm mét – đoạn đẹp nhất bờ tây sông Hàn\nChung tòa khách sạn Courtyard by Marriott, dịch vụ chuẩn khách sạn\nCăn hộ ở tầng cao 30 – 43, nhìn sông Hàn, cầu Rồng, hướng biển Mỹ Khê\nQuỹ đất ven sông trung tâm Hải Châu gần như không còn",
			'hh_p_location_desc' => 'M Landmark nằm trên đường Bạch Đằng, gần ngã tư Bạch Đằng – Nguyễn Văn Linh. Phía trước là sông Hàn và cầu Rồng, phía sau là khu phố trung tâm với ngân hàng, văn phòng, nhà hàng. Các tối có pháo hoa hoặc lễ hội, đường Bạch Đằng thường được phân luồng.',
			'hh_p_connections'   => "2 phút | Cầu quay sông Hàn, chợ Hàn, Trung tâm Hành chính (khoảng 600 m)\n5 phút | Cầu Rồng (khoảng 1,3 km), công viên APEC, Bảo tàng Điêu khắc Chăm\n10 phút | Sân bay quốc tế Đà Nẵng (khoảng 4,4 km), bãi biển Mỹ Khê\n15 phút | Ga Đà Nẵng, Đại học Kinh tế Đà Nẵng\n25 phút | Sân golf BRG, sân golf Montgomerie Links",
			'hh_p_amenities_in'  => "Bể bơi trong nhà, kính lớn nhìn ra trung tâm thành phố\nPhòng gym\nSảnh đón tiếp và sảnh lounge phong cách khách sạn\nNhà hàng The Landmark, quầy cà phê The Chill Bean\nPhòng hội nghị, phòng họp\nSảnh thang máy riêng cho khối căn hộ tầng 30 – 43\nHầm để xe\nChính sách bán hàng hiện hành tặng gói bơi và gym cho 2 người trong 24 tháng kể từ bàn giao",
			'hh_p_amenities_out' => "Sông Hàn, cầu Rồng\nChợ Hàn\nVincom Plaza Ngô Quyền\nBiển Mỹ Khê",
			'hh_p_unit_types'    => "Studio | Khoảng 43,1 – 44,2 m² | – | Từ khoảng 6,4 tỷ (tin chào bán 2026)\nCăn 1PN | Khoảng 54,9 – 55,1 m² | 1 | Liên hệ\nCăn 2PN | Khoảng 75,6 – 77,7 m² | 2 | Từ khoảng 14 tỷ (tin chào bán 2026)\nCăn 2PN góc (hai mặt kính) | Khoảng 88,6 – 89,6 m² | 2 | Liên hệ",
			'hh_p_progress'      => "20/7/2018 | Phê duyệt quy hoạch hạ tầng kỹ thuật 1/500 (Quyết định 192/QĐ-SXD)\n12/11/2018 | Giấy phép xây dựng số 1926/GPXD\n28/5/2025 | Khách sạn Courtyard by Marriott trong tòa nhà đi vào vận hành\nQuý III/2027 | Căn hộ dự kiến bàn giao (chính sách bán hàng từ 1/10/2026)",
			'hh_p_faq'           => "M Landmark Residences của chủ đầu tư nào? | Công ty Cổ phần Địa ốc Foodinco, thành viên Tập đoàn Alphanam; khối khách sạn mang thương hiệu Courtyard by Marriott.\nM Landmark và Danang Diamond Tower có phải một công trình? | Đúng. Danang Diamond Tower là tên trên hồ sơ, M Landmark là tên thương mại của tòa tháp, M Landmark Residences là khối căn hộ để bán ở tầng 30 – 43.\nM Landmark Residences ở đâu? | 58 Bạch Đằng, phường Hải Châu, Đà Nẵng, mặt sông Hàn, gần ngã tư Bạch Đằng – Nguyễn Văn Linh và cầu Rồng.\nDự án có bao nhiêu căn hộ? | 224 căn: studio 43,1 – 44,2 m², 1PN 54,9 – 55,1 m², 2PN 75,6 – 77,7 m² và 2PN góc 88,6 – 89,6 m².\nKhi nào nhận nhà? | Tòa nhà đã hoàn thiện; theo chính sách bán hàng từ 1/10/2026, căn hộ dự kiến bàn giao quý III/2027, thời hạn cụ thể ghi trong hợp đồng.\nGiá M Landmark Residences bao nhiêu? | Theo tin chào bán năm 2026 khoảng 148 – 258 triệu/m², studio từ khoảng 6,4 tỷ.",
			'hh_p_image_links'   => $ml . 'm-landmark-toa-thap-ben-song-han.jpg | Tòa tháp M Landmark bên sông Hàn nhìn từ trên cao | đại diện' . "\n"
				. $ml . 'm-landmark-toa-thap-duong-bach-dang.jpg | Tòa tháp M Landmark 45 tầng trên đường Bạch Đằng | thư viện' . "\n"
				. $ml . 'm-landmark-ho-boi-vo-cuc.jpg | Hồ bơi vô cực tầng cao M Landmark nhìn ra sông Hàn lúc hoàng hôn | tiện ích' . "\n"
				. $ml . 'm-landmark-phong-gym.jpg | Phòng gym M Landmark nhìn ra thành phố | tiện ích' . "\n"
				. $ml . 'm-landmark-toa-thap-ve-dem.jpg | Tòa tháp M Landmark 45 tầng về đêm bên sông Hàn (phối cảnh minh họa) | thư viện' . "\n"
				. $ml . 'm-landmark-song-han-dem-phao-hoa.jpg | M Landmark bên sông Hàn và cầu quay trong đêm pháo hoa | thư viện' . "\n"
				. $ml . 'm-landmark-hoang-hon-song-han.jpg | M Landmark và bờ tây sông Hàn lúc hoàng hôn | thư viện' . "\n"
				. $ml . 'm-landmark-ngam-phao-hoa-diff.jpg | Ngắm pháo hoa DIFF từ tầng cao M Landmark (phối cảnh minh họa) | thư viện' . "\n"
				. $ml . 'm-landmark-phoi-canh-can-2pn.jpg | Căn 2 phòng ngủ M Landmark Residences (75,6 – 77,7 m²) (phối cảnh minh họa) | thư viện' . "\n"
				. $ml . 'm-landmark-phoi-canh-can-2pn-goc.jpg | Căn 2 phòng ngủ góc M Landmark Residences (88,6 – 89,6 m²) (phối cảnh minh họa) | thư viện' . "\n"
				. $ml . 'm-landmark-phoi-canh-can-1pn.jpg | Căn 1 phòng ngủ M Landmark Residences nhìn ra sông Hàn (54,9 – 55,1 m²) (phối cảnh minh họa) | thư viện' . "\n"
				. $ml . 'm-landmark-phoi-canh-can-studio.jpg | Căn studio M Landmark Residences (43,1 – 44,2 m²) (phối cảnh minh họa) | thư viện' . "\n"
				. $ml . 'm-landmark-can-ho-mau-bep-ban-an.jpg | Bếp và bàn ăn căn hộ mẫu M Landmark Residences | thư viện' . "\n"
				. $ml . 'm-landmark-be-boi-trong-nha.jpg | Bể bơi trong nhà tòa M Landmark (phối cảnh minh họa) | tiện ích' . "\n"
				. $ml . 'm-landmark-phong-gym-2.jpg | Phòng gym tòa M Landmark (phối cảnh minh họa) | tiện ích' . "\n"
				. $ml . 'm-landmark-sanh-don-tiep.jpg | Sảnh đón tiếp phong cách khách sạn M Landmark (phối cảnh minh họa) | tiện ích' . "\n"
				. $ml . 'm-landmark-sanh-lounge.jpg | Sảnh lounge M Landmark (phối cảnh minh họa) | tiện ích' . "\n"
				. $ml . 'm-landmark-sanh-thang-may.jpg | Sảnh thang máy khối căn hộ tầng 30 – 43 M Landmark (phối cảnh minh họa) | tiện ích' . "\n"
				. $ml . 'm-landmark-loi-vao-duong-bach-dang.jpg | Lối vào M Landmark Residences từ đường Bạch Đằng (phối cảnh minh họa) | tiện ích',
			'rank_math_title'       => 'M Landmark Residences Đà Nẵng: căn hộ bên sông Hàn',
			'rank_math_description' => 'M Landmark Residences 58 Bạch Đằng, Hải Châu, Đà Nẵng: 224 căn hộ chung tòa Courtyard by Marriott, mặt sông Hàn. Xem loại căn, giá tham khảo, pháp lý.',
		),
		'content' => '<p><strong>M Landmark Residences Đà Nẵng</strong> là khối căn hộ cao cấp trong tòa tháp M Landmark tại 58 Bạch Đằng, phường Hải Châu – ngay mặt sông Hàn, cách cầu Rồng vài trăm mét. Chủ đầu tư là Công ty Cổ phần Địa ốc Foodinco (Tập đoàn Alphanam). Tòa nhà 45 tầng, 5 tầng hầm đã hoàn thiện và đưa khách sạn Courtyard by Marriott vào vận hành; phần căn hộ gồm 224 căn từ tầng 30 đến tầng 43.</p>
<p>Đang so sánh căn hộ ven sông Hàn? Xem <a href="/du-an/masteri-da-nang/">Masteri Rivera Danang</a>, <a href="/du-an/the-filmore-da-nang/">The Filmore</a>, <a href="/du-an/sun-ponte-residence/">Sun Ponte Residence</a> ở bờ đông cầu Rồng hoặc các căn đang bán tại <a href="/mua-ban/hai-chau/">khu vực Hải Châu</a>.</p>
<h2>Tên dự án và mô hình</h2>
<p>Trên hồ sơ, công trình là tổ hợp khách sạn, căn hộ dịch vụ Marriott và nhà ở để bán, thường gọi là Danang Diamond Tower. M Landmark là tên thương mại của tòa tháp, còn M Landmark Residences là khối căn hộ để bán ở các tầng cao. Điểm khác biệt là căn hộ chung tòa với khách sạn mang thương hiệu Marriott, cư dân dùng chung hệ dịch vụ và tiện ích chuẩn khách sạn.</p>
<h2>Vị trí M Landmark Residences</h2>
<p>Tòa nhà nằm trên đường Bạch Đằng, gần ngã tư Bạch Đằng – Nguyễn Văn Linh, đoạn đẹp nhất của bờ tây sông Hàn. Từ các tầng căn hộ nhìn ra sông Hàn, cầu Rồng và hướng biển Mỹ Khê.</p>
<h2>Loại căn và giá tham khảo</h2>
<ul>
<li>Studio khoảng 43,1 – 44,2 m², từ khoảng 6,4 tỷ.</li>
<li>Căn 1 phòng ngủ khoảng 55,1 m².</li>
<li>Căn 2 phòng ngủ khoảng 75,6 – 88,8 m², từ khoảng 14 tỷ.</li>
</ul>
<p>Chủ đầu tư chưa công bố bảng giá công khai. Theo tin chào bán năm 2026, giá khoảng 148 – 258 triệu/m², chênh lệch lớn giữa tầng 30 và tầng 43, giữa căn nhìn thẳng sông và căn hướng phố. Căn hộ được giới thiệu bàn giao hoàn thiện kèm nội thất.</p>
<h2>Pháp lý và tiến độ</h2>
<p>Ngày 20/7/2018, Sở Xây dựng Đà Nẵng phê duyệt quy hoạch hạ tầng kỹ thuật 1/500 (Quyết định 192/QĐ-SXD); ngày 12/11/2018 cấp giấy phép xây dựng số 1926/GPXD. Khách sạn trong tòa nhà đi vào vận hành từ 28/5/2025. Theo chính sách bán hàng từ 1/10/2026, căn hộ dự kiến bàn giao quý III/2027. Trang giới thiệu dự án ghi sở hữu lâu dài – nên đối chiếu điều khoản này, quyền dùng tiện ích và phí dịch vụ trong hợp đồng mua bán.</p>
<p>Liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> để nhận giá đúng căn và chính sách đang áp dụng của M Landmark Residences.</p>',
		'sources' => array(),
		'fix_content' => array( '<p><strong>M Landmark Residences Đà Nẵng</strong> là khối căn hộ cao cấp trong tòa tháp M Landmark tại 58 Bạch Đằng, phường Hải Châu – ngay mặt sông Hàn, cách cầu Rồng vài trăm mét. Chủ đầu tư là Công ty Cổ phần Địa ốc Foodinco (Tập đoàn Alphanam). Tòa nhà 45 tầng, 5 tầng hầm đã hoàn thiện và đưa khách sạn Courtyard by Marriott vào vận hành; phần căn hộ gồm 224 căn từ tầng 30 đến tầng 43.</p>
<h2>Tên dự án và mô hình</h2>
<p>Trên hồ sơ, công trình là tổ hợp khách sạn, căn hộ dịch vụ Marriott và nhà ở để bán, thường gọi là Danang Diamond Tower. M Landmark là tên thương mại của tòa tháp, còn M Landmark Residences là khối căn hộ để bán ở các tầng cao. Điểm khác biệt là căn hộ chung tòa với khách sạn mang thương hiệu Marriott, cư dân dùng chung hệ dịch vụ và tiện ích chuẩn khách sạn.</p>
<h2>Vị trí M Landmark Residences</h2>
<p>Tòa nhà nằm trên đường Bạch Đằng, gần ngã tư Bạch Đằng – Nguyễn Văn Linh, đoạn đẹp nhất của bờ tây sông Hàn. Từ các tầng căn hộ nhìn ra sông Hàn, cầu Rồng và hướng biển Mỹ Khê. Xem thêm các căn đang bán ở <a href="/mua-ban/hai-chau/">khu vực Hải Châu</a>.</p>
<h2>Loại căn và giá tham khảo</h2>
<ul>
<li>Studio khoảng 43,1 – 44,2 m², từ khoảng 6,4 tỷ.</li>
<li>Căn 1 phòng ngủ khoảng 55,1 m².</li>
<li>Căn 2 phòng ngủ khoảng 75,6 – 88,8 m², từ khoảng 14 tỷ.</li>
</ul>
<p>Chủ đầu tư chưa công bố bảng giá công khai. Theo tin chào bán năm 2026, giá khoảng 148 – 258 triệu/m², chênh lệch lớn giữa tầng 30 và tầng 43, giữa căn nhìn thẳng sông và căn hướng phố. Căn hộ được giới thiệu bàn giao hoàn thiện kèm nội thất.</p>
<h2>Pháp lý và tiến độ</h2>
<p>Ngày 20/7/2018, Sở Xây dựng Đà Nẵng phê duyệt quy hoạch hạ tầng kỹ thuật 1/500 (Quyết định 192/QĐ-SXD); ngày 12/11/2018 cấp giấy phép xây dựng số 1926/GPXD. Khách sạn trong tòa nhà đi vào vận hành từ 28/5/2025. Theo chính sách bán hàng từ 1/10/2026, căn hộ dự kiến bàn giao quý III/2027. Trang giới thiệu dự án ghi sở hữu lâu dài – nên đối chiếu điều khoản này, quyền dùng tiện ích và phí dịch vụ trong hợp đồng mua bán.</p>
<p>Đang so sánh căn hộ ven sông Hàn? Xem <a href="/du-an/masteri-da-nang/">Masteri Rivera Danang</a>, <a href="/du-an/the-filmore-da-nang/">The Filmore</a> hoặc <a href="/du-an/sun-ponte-residence/">Sun Ponte Residence</a> ở bờ đông cầu Rồng.</p>
<p>Liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> để nhận giá đúng căn và chính sách đang áp dụng của M Landmark Residences.</p>' ),
	);
	return $projects;
}

/* Ảnh bổ sung Times Square Đà Nẵng. */
function hh_ts_anh_1812_lines() {
	$i = 'plugin:img/times-square/';
	return array(
		$i . 'times-square-phoi-canh-hai-thap-ct3-ct7.jpg | Hai tháp căn hộ CT3, CT7 Times Square Đà Nẵng (phối cảnh minh họa) | thư viện',
		$i . 'times-square-can-2pn-phong-khach.jpg | Phòng khách căn 2 phòng ngủ Times Square Đà Nẵng (phối cảnh minh họa) | thư viện',
		$i . 'times-square-can-studio-phong-ngu.jpg | Phòng ngủ căn studio Times Square Đà Nẵng (phối cảnh minh họa) | thư viện',
		$i . 'times-square-ho-boi-tang-4-thuc-te.jpg | Hồ bơi tầng 4 Times Square Đà Nẵng (ảnh thực tế) | tiện ích',
		$i . 'times-square-phong-gym-thuc-te.jpg | Phòng gym Times Square Đà Nẵng (ảnh thực tế) | tiện ích',
		$i . 'times-square-sanh-don-thuc-te.jpg | Sảnh đón Times Square Đà Nẵng (ảnh thực tế) | tiện ích',
	);
}

function hh_ts_anh_1812_merge( $cur ) {
	$cur = (string) $cur;
	$add = array_filter( hh_ts_anh_1812_lines(), static fn( $l ) => false === strpos( $cur, explode( ' | ', $l )[0] ) );
	return $add ? trim( $cur . "\n" . implode( "\n", $add ) ) : $cur;
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		foreach ( $projects as $i => $p ) {
			if ( 'times-square-da-nang' === ( $p['slug'] ?? '' ) ) {
				$projects[ $i ]['meta']['hh_p_image_links'] = hh_ts_anh_1812_merge( $p['meta']['hh_p_image_links'] ?? '' );
			}
		}
		return $projects;
	},
	99
);

function hh_ts_anh_1812_apply() {
	if ( get_option( 'hh_ts_anh_1812' ) ) {
		return;
	}
	$p = get_page_by_path( 'times-square-da-nang', OBJECT, 'du-an' );
	if ( $p ) {
		$links = (string) get_post_meta( $p->ID, 'hh_p_image_links', true );
		$new   = hh_ts_anh_1812_merge( $links );
		if ( $new !== $links ) {
			update_post_meta( $p->ID, 'hh_p_image_links', $new );
			if ( function_exists( 'hh_img_links_queue' ) ) {
				hh_img_links_queue( $p->ID );
			}
			if ( function_exists( 'hh_cache_purge_ids' ) ) {
				hh_cache_purge_ids( array( $p->ID ), 'ảnh bổ sung Times Square 18/12/2026' );
			}
		}
	}
	update_option( 'hh_ts_anh_1812', 1, false );
}
add_action( 'init', 'hh_ts_anh_1812_apply', 99 );

/* 18/12/2026: 15 ảnh bổ sung M Landmark Residences – chắc chắn thêm vào bài đã nhập (nếu bộ nhập giữ meta cũ). */
function hh_mlm_anh_1812_apply() {
	if ( get_option( 'hh_mlm_anh_1812' ) ) {
		return;
	}
	$p = get_page_by_path( 'm-landmark-residences-da-nang', OBJECT, 'du-an' );
	if ( ! $p ) {
		return;
	}
	$want = '';
	foreach ( hh_dataset_the_sang_m_landmark( array() ) as $x ) {
		if ( 'm-landmark-residences-da-nang' === $x['slug'] ) {
			$want = (string) $x['meta']['hh_p_image_links'];
		}
	}
	$cur = (string) get_post_meta( $p->ID, 'hh_p_image_links', true );
	$add = array_filter( preg_split( '/\r\n|\n/', $want ), static fn( $l ) => '' !== trim( $l ) && false === strpos( $cur, explode( ' | ', $l )[0] ) );
	if ( $add ) {
		update_post_meta( $p->ID, 'hh_p_image_links', trim( $cur . "\n" . implode( "\n", $add ) ) );
		if ( function_exists( 'hh_img_links_queue' ) ) {
			hh_img_links_queue( $p->ID );
		}
		if ( function_exists( 'hh_cache_purge_ids' ) ) {
			hh_cache_purge_ids( array( $p->ID ), 'ảnh M Landmark 18/12/2026' );
		}
	}
	update_option( 'hh_mlm_anh_1812', 1, false );
}
add_action( 'init', 'hh_mlm_anh_1812_apply', 130 );
