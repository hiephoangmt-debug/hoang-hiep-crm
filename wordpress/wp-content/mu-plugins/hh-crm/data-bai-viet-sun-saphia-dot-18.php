<?php
/**
 * Sun Saphia Residence đợt 18 – 9 bài NHÁP (soạn 16/12/2026), dự kiến 17/12 – 19/12/2026 khung 11:30 / 16:30 / 18:30:
 * cầu Rồng phun lửa, khách Trung Quốc, bảo tàng Chăm, khách Nhật, làng chài Mân Thái, ngắm hoàng hôn,
 * khách tàu biển, chùa Linh Ứng, khách Singapore.
 * Theo quy tắc nội dung 15/12/2026 (CLAUDE.md): mọi bài để 'schedule' => '2099-01-01 00:00' cho tới khi anh Hiệp trả lời "đăng";
 * giờ dự kiến ghi trong chú thích cạnh 'schedule'.
 * Không nạp trong plugin – xuất vào wordpress/tu-dong/ bằng scripts/xuat-bai-tu-dong.php.
 * Số liệu theo báo chí nêu trong từng bài (tra cứu 16/12/2026). Bài không nêu giá, diện tích, pháp lý, tiến độ dự án.
 * Ba bài có một liên kết tham khảo tới cẩm nang danangstay.com.vn (cầu Rồng, ngắm hoàng hôn, chùa Linh Ứng).
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'hh_news_posts', 'hh_posts_sun_saphia_dot_18' );
function hh_posts_sun_saphia_dot_18( $posts ) {
	$saphia = '<a href="/du-an/sun-saphia-residence/">Sun Saphia Residence</a>';

	/* ---------------- dự kiến 17/12 11:30 – Cầu Rồng phun lửa ---------------- */
	$posts[] = array(
		'slug'     => 'cau-rong-phun-lua-gan-sun-saphia-residence',
		'title'    => 'Cầu Rồng phun lửa gần Sun Saphia Residence: lịch 21h cuối tuần, 15 phút lửa và nước, đêm giao thừa 0h 1/1/2027',
		'excerpt'  => 'Cầu Rồng phun lửa gần Sun Saphia Residence: thường 21h thứ Sáu, thứ Bảy, Chủ nhật, mỗi lần khoảng 15 phút; đúng 0h ngày 1/1/2027 cầu Rồng phun lửa, phun nước chào năm mới.',
		'keyword'  => 'cầu Rồng phun lửa gần Sun Saphia Residence',
		'keywords_extra' => array( 'cầu Rồng phun lửa', 'lịch cầu Rồng phun lửa', 'giờ cầu Rồng phun lửa' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2099-01-01 00:00', // NHÁP – dự kiến 2026-12-17 11:30, chờ anh Hiệp trả lời "đăng".
		'category' => 'Vị trí – tiện ích',
		'tags'     => array( 'Sun Saphia Residence', 'Du lịch Đà Nẵng', 'Sự kiện Đà Nẵng' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-cdt-dem-tren-cao-bien.jpg',
		'image_alt' => 'Cầu Rồng phun lửa gần Sun Saphia Residence – tòa tháp ven biển Sơn Thủy về đêm (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p>Xem <strong>cầu Rồng phun lửa gần Sun Saphia Residence</strong> là hoạt động buổi tối dễ sắp xếp nhất cho khách ở khu biển Sơn Thủy: cầu Rồng thường phun lửa, phun nước lúc 21h các tối thứ Sáu, thứ Bảy và Chủ nhật, mỗi lần khoảng 15 phút. Bài này gom lịch đã được báo chí đưa tin, cách xem và gợi ý cho chủ căn khi giới thiệu cho khách thuê.</p>
<!--hh-featured-->
<h2>Lịch cầu Rồng phun lửa gần Sun Saphia Residence</h2>
<p>Theo <a href="https://tuoitre.vn/cau-rong-da-nang-phun-lua-lien-tiep-6-dem-trong-dip-le-quoc-khanh-100260824164014057.htm">Tuổi Trẻ</a> (24/8/2026), ông Võ Thành Được, Giám đốc Công ty cổ phần Cầu đường Đà Nẵng (đơn vị vận hành cầu Rồng), cho biết thông thường cầu phun nước và lửa vào thứ Sáu, thứ Bảy và Chủ nhật hằng tuần, lúc 21h. Mỗi lần cầu phun lửa trước (2 lượt, mỗi lượt 9 lần), sau đó chuyển sang phun nước (3 lượt), thường kéo dài khoảng 15 phút.</p>
<table>
<thead><tr><th>Nội dung</th><th>Theo đơn vị vận hành (Tuổi Trẻ 24/8/2026)</th></tr></thead>
<tbody>
<tr><td>Ngày thường lệ</td><td>Thứ Sáu, thứ Bảy, Chủ nhật</td></tr>
<tr><td>Giờ bắt đầu</td><td>21h</td></tr>
<tr><td>Phun lửa</td><td>2 lượt, mỗi lượt 9 lần</td></tr>
<tr><td>Phun nước</td><td>3 lượt</td></tr>
<tr><td>Thời lượng</td><td>Khoảng 15 phút</td></tr>
</tbody>
</table>
<p>Dịp lễ, thành phố có thể cho phun thêm. Ví dụ dịp Quốc khánh 2026, cầu phun lửa, phun nước liên tục 6 đêm từ tối 28/8 đến hết tối 2/9. Vì vậy khi tư vấn cầu Rồng phun lửa gần Sun Saphia Residence cho khách, nên dặn khách xem lại thông báo mới nhất của thành phố trước khi đi.</p>
<h2>Đêm giao thừa: cầu Rồng phun lửa đúng 0h ngày 1/1/2027</h2>
<p>Theo <a href="https://tuoitre.vn/cau-rong-da-nang-se-phun-lua-thoi-khac-don-nam-moi-2027-100261111113510925.htm">Tuổi Trẻ</a> (11/11/2026), Lễ hội Chào năm mới Đà Nẵng 2027 kéo dài 5 ngày, từ 30/12/2026 đến 3/1/2027. Đúng 0h ngày 1/1/2027, cầu Rồng sẽ phun lửa, phun nước; trên sông Hàn có 15 – 20 thuyền hoa diễu hành từ 23h ngày 31/12. Đây là đêm cầu Rồng phun lửa gần Sun Saphia Residence đáng chờ nhất trong năm, nhưng cũng đông nhất.</p>
<!--hh-img:img/sun-saphia/sun-saphia-cdt-toa-thap-dem.jpg|Cầu Rồng phun lửa gần Sun Saphia Residence – tòa tháp về đêm, từ khu biển Sơn Thủy vào trung tâm qua các cầu sông Hàn (phối cảnh chủ đầu tư)-->
<h2>Đi xem cầu Rồng phun lửa từ khu Sơn Thủy thế nào</h2>
<p>Cầu Rồng nằm ở trung tâm, nối hai bờ sông Hàn. Từ khu biển Sơn Thủy, phường Ngũ Hành Sơn, khách đi vào trung tâm theo các trục ven biển rồi qua cầu; cách di chuyển chi tiết có trong bài <a href="/sun-saphia-residence-di-trung-tam-da-nang/">Sun Saphia Residence đi trung tâm Đà Nẵng</a>. Tối cuối tuần đường quanh cầu đông, nên đến sớm khoảng 20h30 để chọn chỗ đứng.</p>
<p>Theo cẩm nang <a href="https://danangstay.com.vn/vi/diem-check-in-da-nang/">điểm check-in Đà Nẵng của DanangStay</a>, cầu Rồng, Cá chép hóa rồng, Cầu Tình Yêu và biển Mỹ Khê đều không thu vé. Như vậy một tối xem cầu Rồng phun lửa gần Sun Saphia Residence gần như không tốn chi phí, ngoài tiền xe và ăn uống.</p>
<h2>Gợi ý cho chủ căn về cầu Rồng phun lửa gần Sun Saphia Residence</h2>
<ul>
<li><strong>Sổ tay căn hộ:</strong> ghi rõ 21h thứ Sáu, thứ Bảy, Chủ nhật và lưu ý lịch có thể đổi theo dịp lễ.</li>
<li><strong>Lịch trình buổi tối:</strong> gợi ý ăn tối sớm, xem cầu Rồng phun lửa rồi dạo bờ sông Hàn; các điểm vui chơi khác có trong bài <a href="/vui-choi-buoi-toi-gan-sun-saphia-residence/">vui chơi buổi tối gần Sun Saphia Residence</a>.</li>
<li><strong>Đêm giao thừa:</strong> nhắc khách đi sớm và tham khảo bài <a href="/don-giao-thua-gan-sun-saphia-residence/">đón giao thừa gần Sun Saphia Residence</a>.</li>
</ul>
<h2>Hỏi nhanh về cầu Rồng phun lửa gần Sun Saphia Residence</h2>
<p><strong>Cầu Rồng phun lửa gần Sun Saphia Residence mấy giờ?</strong> Thường 21h các tối thứ Sáu, thứ Bảy, Chủ nhật, theo đơn vị vận hành. Một lần cầu Rồng phun lửa gần Sun Saphia Residence kéo dài khoảng 15 phút.</p>
<p><strong>Có mất vé xem không?</strong> Không. Cầu Rồng là công trình công cộng; khách đứng hai bên bờ sông hoặc trên cầu để xem.</p>
<p><strong>Ngày thường trong tuần có phun không?</strong> Thông thường chỉ cuối tuần. Dịp lễ lớn thành phố có thể cho phun thêm, nên kiểm tra thông báo trước.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Hiệp thấy cầu Rồng phun lửa gần Sun Saphia Residence là "tiết mục" dễ giới thiệu cho khách thuê ngắn ngày: có lịch cố định, miễn phí, gắn với hình ảnh Đà Nẵng mà khách nước ngoài thường đã biết trước khi đến. Với người ở thật, đây là một trong những lý do cuối tuần ở Đà Nẵng ít khi nhàm. Dự án đang trong giai đoạn xây dựng; bài này chỉ nói về tiện ích quanh khu vực, không phải cam kết về giá thuê hay doanh thu.</p>
<p>Cần tư vấn căn hộ ven biển tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: Tuổi Trẻ (24/8/2026 – lịch phun lửa thường lệ; 11/11/2026 – Lễ hội Chào năm mới 2027); cẩm nang DanangStay (điểm check-in không thu vé). Lịch có thể thay đổi theo thông báo của thành phố.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Cầu Rồng phun lửa gần Sun Saphia Residence: lịch 21h',
			'desc'      => 'Cầu Rồng phun lửa gần Sun Saphia Residence: 21h thứ Sáu, Bảy, Chủ nhật, khoảng 15 phút; 0h 1/1/2027 phun lửa chào năm mới. Xem lịch và cách đi.',
			'points'    => array(
				'Cầu Rồng thường phun lửa, phun nước lúc 21h thứ Sáu, thứ Bảy, Chủ nhật, khoảng 15 phút (Tuổi Trẻ 24/8/2026)',
				'Đúng 0h ngày 1/1/2027 cầu Rồng phun lửa, phun nước chào năm mới (Tuổi Trẻ 11/11/2026)',
				'Xem cầu Rồng không thu vé',
			),
			'faq'       => array(
				array( 'Cầu Rồng phun lửa mấy giờ?', 'Theo đơn vị vận hành, thường lúc 21h các tối thứ Sáu, thứ Bảy, Chủ nhật, mỗi lần khoảng 15 phút.' ),
				array( 'Đêm giao thừa 2027 cầu Rồng có phun lửa không?', 'Có. Theo kế hoạch Lễ hội Chào năm mới Đà Nẵng 2027, đúng 0h ngày 1/1/2027 cầu Rồng phun lửa, phun nước.' ),
				array( 'Xem cầu Rồng phun lửa có mất phí không?', 'Không, cầu Rồng là công trình công cộng, khách xem miễn phí từ hai bên bờ sông Hàn.' ),
			),
		),
		'sources'  => array(
			'https://tuoitre.vn/cau-rong-da-nang-phun-lua-lien-tiep-6-dem-trong-dip-le-quoc-khanh-100260824164014057.htm',
			'https://tuoitre.vn/cau-rong-da-nang-se-phun-lua-thoi-khac-don-nam-moi-2027-100261111113510925.htm',
			'https://danangstay.com.vn/vi/diem-check-in-da-nang/',
		),
	);

	/* ---------------- dự kiến 17/12 16:30 – Khách Trung Quốc ---------------- */
	$posts[] = array(
		'slug'     => 'khach-trung-quoc-va-sun-saphia-residence',
		'title'    => 'Khách Trung Quốc và Sun Saphia Residence: gần 1 triệu lượt đến Đà Nẵng 11 tháng 2026, tăng 86%',
		'excerpt'  => 'Khách Trung Quốc và Sun Saphia Residence: 11 tháng 2026 Đà Nẵng đón gần 1 triệu lượt khách Trung Quốc, tăng 86%, thị trường lớn thứ hai sau Hàn Quốc. Cả nước đón 4,82 triệu lượt, vượt Thái Lan.',
		'keyword'  => 'khách Trung Quốc và Sun Saphia Residence',
		'keywords_extra' => array( 'khách Trung Quốc đến Đà Nẵng', 'thị trường khách Trung Quốc 2026', 'cho khách Trung Quốc thuê căn hộ' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2099-01-01 00:00', // NHÁP – dự kiến 2026-12-17 16:30, chờ anh Hiệp trả lời "đăng".
		'category' => 'Đầu tư cho thuê',
		'tags'     => array( 'Sun Saphia Residence', 'Khách quốc tế', 'Cho thuê căn hộ' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-cdt-khoi-de-pho-bien.jpg',
		'image_alt' => 'Khách Trung Quốc và Sun Saphia Residence – khối đế phố biển của dự án (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p>Nhìn <strong>khách Trung Quốc và Sun Saphia Residence</strong> cùng lúc giúp chủ căn đọc đúng một xu hướng lớn của năm 2026: theo Sở Văn hóa, Thể thao và Du lịch được CafeF dẫn, 11 tháng đầu năm Đà Nẵng đón gần 1 triệu lượt khách Trung Quốc, tăng 86% so với cùng kỳ, trở thành thị trường quốc tế lớn thứ hai của thành phố sau Hàn Quốc.</p>
<!--hh-featured-->
<h2>Khách Trung Quốc và Sun Saphia Residence: các con số 2026</h2>
<table>
<thead><tr><th>Chỉ số</th><th>Số liệu</th><th>Nguồn</th></tr></thead>
<tbody>
<tr><td>Khách Trung Quốc đến Đà Nẵng, 11 tháng 2026</td><td>Gần 1 triệu lượt, tăng 86%</td><td>CafeF 6/12/2026, dẫn Sở VH-TT-DL</td></tr>
<tr><td>Tỷ trọng trong khách quốc tế đến Đà Nẵng</td><td>13,1%, đứng thứ hai sau Hàn Quốc</td><td>CafeF 6/12/2026</td></tr>
<tr><td>Cả năm 2025</td><td>Hơn 530.000 lượt</td><td>CafeF 6/12/2026</td></tr>
<tr><td>Khách Trung Quốc đến Việt Nam, 11 tháng 2026</td><td>4,82 triệu lượt (Thái Lan: 4,51 triệu)</td><td>VnExpress 10/12/2026</td></tr>
</tbody>
</table>
<p>Theo <a href="https://cafef.vn/gan-1-trieu-luot-khach-trung-quoc-du-lich-da-nang-188261206105852433.chn">CafeF</a>, mức tăng này diễn ra trong bối cảnh nhiều đường bay trực tiếp từ các thành phố lớn của Trung Quốc đến Đà Nẵng chưa được khôi phục. Nói cách khác, dư địa của thị trường khách Trung Quốc và Sun Saphia Residence vẫn còn nếu đường bay thẳng mở lại.</p>
<h2>Việt Nam vượt Thái Lan về khách Trung Quốc</h2>
<p>Theo <a href="https://vnexpress.net/viet-nam-vuot-thai-lan-ve-thi-phan-khach-trung-quoc-5154193.html">VnExpress</a> (10/12/2026), 11 tháng năm 2026 Việt Nam đón 4,82 triệu lượt khách Trung Quốc, vượt Thái Lan với 4,51 triệu lượt. Bài báo dẫn ý kiến của Hiệp hội Đại lý Du lịch Thái Lan rằng nhiều công ty lữ hành Trung Quốc từng khai thác Thái Lan đã chuyển hướng sang Việt Nam; khách đi theo tour chiếm khoảng 30 – 40% lượng khách Trung Quốc đến Việt Nam.</p>
<p>Điều này có nghĩa phần lớn khách Trung Quốc đến Việt Nam là khách tự túc, nhóm thường tự đặt chỗ ở qua ứng dụng. Đây là điểm đáng chú ý khi nói tới khách Trung Quốc và Sun Saphia Residence, vì căn hộ du lịch chủ yếu tiếp cận khách qua các nền tảng đặt phòng.</p>
<!--hh-img:img/sun-saphia/sun-saphia-cdt-ven-bien-son-thuy-ho-nuoc.jpg|Khách Trung Quốc và Sun Saphia Residence – không gian ven biển Sơn Thủy, gần trục biển Võ Nguyên Giáp (phối cảnh chủ đầu tư)-->
<h2>Khách Trung Quốc và Sun Saphia Residence: chủ căn cần chuẩn bị gì</h2>
<ul>
<li><strong>Kênh đặt phòng:</strong> ngoài các nền tảng quen thuộc, khách Trung Quốc dùng nhiều ứng dụng riêng; chủ căn nên hỏi đơn vị vận hành về kênh phù hợp – xem bài <a href="/don-vi-van-hanh-cho-thue-can-ho-sun-saphia/">đơn vị vận hành cho thuê căn hộ Sun Saphia</a>.</li>
<li><strong>Thông tin song ngữ:</strong> sổ tay căn hộ, hướng dẫn thiết bị nên có bản tiếng Trung đơn giản.</li>
<li><strong>Thanh toán:</strong> hỏi trước đơn vị vận hành về các hình thức thanh toán khách quen dùng.</li>
<li><strong>Khai báo lưu trú:</strong> thực hiện đúng quy định cho khách nước ngoài – xem bài <a href="/khai-bao-luu-tru-sun-saphia-residence/">khai báo lưu trú Sun Saphia Residence</a>.</li>
</ul>
<h2>So với các thị trường khác</h2>
<p>Hàn Quốc vẫn là thị trường số một của Đà Nẵng; Hiệp đã viết riêng về nhóm này trong bài <a href="/khach-han-quoc-thue-sun-saphia-residence/">khách Hàn Quốc thuê Sun Saphia Residence</a>. Khách Nga cũng tăng mạnh năm 2026, xem bài <a href="/khach-nga-va-sun-saphia-residence/">khách Nga và Sun Saphia Residence</a>. Khi nhiều thị trường cùng tăng, rủi ro phụ thuộc một nguồn khách giảm đi – đó là điểm tích cực khi xét khách Trung Quốc và Sun Saphia Residence trong bức tranh chung.</p>
<h2>Hỏi nhanh về khách Trung Quốc và Sun Saphia Residence</h2>
<p><strong>Khách Trung Quốc đến Đà Nẵng năm 2026 nhiều không?</strong> Theo CafeF, 11 tháng đầu năm gần 1 triệu lượt, tăng 86%, chiếm 13,1% khách quốc tế đến thành phố.</p>
<p><strong>Có đường bay thẳng từ Trung Quốc đến Đà Nẵng không?</strong> Theo CafeF, nhiều đường bay trực tiếp từ các thành phố lớn chưa được khôi phục. Khi đường bay mở lại, khách Trung Quốc và Sun Saphia Residence có thể gặp nhau dễ hơn.</p>
<p><strong>Khách Trung Quốc đi tour hay tự túc?</strong> Theo VnExpress, khách theo tour chiếm khoảng 30 – 40%; phần còn lại là khách tự túc.</p>
<p>Một lưu ý thực tế: khách Trung Quốc đi theo nhóm gia đình, bạn bè khá phổ biến, nên căn nhiều phòng ngủ có thể hợp hơn studio. Khi tính phương án khách Trung Quốc và Sun Saphia Residence, chủ căn nên hỏi đơn vị vận hành về cơ cấu đặt phòng thực tế theo loại căn.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Hiệp xem khách Trung Quốc và Sun Saphia Residence là một câu chuyện "thêm nguồn khách", chưa phải cam kết doanh thu. Mức tăng 86% trong 11 tháng là tín hiệu tốt cho căn hộ du lịch ven biển, nhưng thị trường này nhạy với đường bay và chính sách đi lại. Dự án đang xây dựng, nên người mua nên xem đây là dữ liệu tham khảo cho kế hoạch cho thuê sau bàn giao.</p>
<p>Cần tư vấn căn hộ ven biển tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: CafeF 6/12/2026 (dẫn Sở Văn hóa, Thể thao và Du lịch Đà Nẵng); VnExpress 10/12/2026. Số liệu thị trường mang tính tham khảo.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Khách Trung Quốc và Sun Saphia Residence: tăng 86%',
			'desc'      => 'Khách Trung Quốc và Sun Saphia Residence: Đà Nẵng đón gần 1 triệu lượt khách Trung Quốc 11 tháng 2026, tăng 86%. Chủ căn cho thuê cần chuẩn bị gì?',
			'points'    => array(
				'11 tháng 2026 Đà Nẵng đón gần 1 triệu lượt khách Trung Quốc, tăng 86% (CafeF dẫn Sở VH-TT-DL)',
				'Trung Quốc là thị trường lớn thứ hai của Đà Nẵng, chiếm 13,1% khách quốc tế',
				'Cả nước đón 4,82 triệu lượt khách Trung Quốc, vượt Thái Lan (VnExpress)',
			),
			'faq'       => array(
				array( 'Đà Nẵng đón bao nhiêu khách Trung Quốc năm 2026?', 'Theo CafeF dẫn Sở VH-TT-DL, 11 tháng đầu năm 2026 Đà Nẵng đón gần 1 triệu lượt khách Trung Quốc, tăng 86%.' ),
				array( 'Khách Trung Quốc đứng thứ mấy tại Đà Nẵng?', 'Thứ hai sau Hàn Quốc, chiếm 13,1% tổng lượng khách quốc tế đến thành phố.' ),
				array( 'Chủ căn Sun Saphia Residence cần chuẩn bị gì cho khách Trung Quốc?', 'Kênh đặt phòng phù hợp, sổ tay căn hộ song ngữ, hình thức thanh toán quen dùng và khai báo lưu trú đúng quy định.' ),
			),
		),
		'sources'  => array(
			'https://cafef.vn/gan-1-trieu-luot-khach-trung-quoc-du-lich-da-nang-188261206105852433.chn',
			'https://vnexpress.net/viet-nam-vuot-thai-lan-ve-thi-phan-khach-trung-quoc-5154193.html',
		),
	);

	/* ---------------- dự kiến 17/12 18:30 – Bảo tàng Chăm ---------------- */
	$posts[] = array(
		'slug'     => 'bao-tang-cham-gan-sun-saphia-residence',
		'title'    => 'Bảo tàng Chăm gần Sun Saphia Residence: 12 bảo vật quốc gia, vé 60.000 đồng, mở 7h – 17h',
		'excerpt'  => 'Bảo tàng Chăm gần Sun Saphia Residence: Bảo tàng Điêu khắc Chăm Đà Nẵng ở số 2 đường 2/9 sở hữu 12 bảo vật quốc gia, vé người lớn 60.000 đồng; điểm dừng quen của khách tàu biển quốc tế.',
		'keyword'  => 'bảo tàng Chăm gần Sun Saphia Residence',
		'keywords_extra' => array( 'Bảo tàng Điêu khắc Chăm Đà Nẵng', 'bảo vật quốc gia Đà Nẵng', 'văn hóa Chăm Pa' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2099-01-01 00:00', // NHÁP – dự kiến 2026-12-17 18:30, chờ anh Hiệp trả lời "đăng".
		'category' => 'Vị trí – tiện ích',
		'tags'     => array( 'Sun Saphia Residence', 'Du lịch Đà Nẵng' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-cdt-toa-thap-ngay.jpg',
		'image_alt' => 'Bảo tàng Chăm gần Sun Saphia Residence – tòa tháp dự án ban ngày (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p>Ghé <strong>bảo tàng Chăm gần Sun Saphia Residence</strong> là cách nhanh nhất để khách ở khu biển Sơn Thủy hiểu thêm về lịch sử miền Trung: Bảo tàng Điêu khắc Chăm Đà Nẵng ở số 2 đường 2/9, phường Hải Châu, đang sở hữu 12 bảo vật quốc gia – nhiều nhất tại thành phố, theo Tuổi Trẻ.</p>
<!--hh-featured-->
<h2>Bảo tàng Chăm gần Sun Saphia Residence có gì</h2>
<p>Theo <a href="https://tuoitre.vn/le-2-9-bao-tang-co-nhieu-bao-vat-quoc-gia-nhat-da-nang-mo-cua-mien-phi-100260831121235207.htm">Tuổi Trẻ</a> (31/8/2026), bảo tàng lưu giữ nhiều cổ vật có niên đại hơn 1.200 năm như Đài thờ Trà Kiệu (thế kỷ VII – VIII, sa thạch), Đài thờ Mỹ Sơn E1 (thế kỷ VII – VIII), tượng thần Ganesha, phù điêu Apsara Trà Kiệu (thế kỷ X) và tượng Bồ tát Tara (Đồng Dương). Đại diện bảo tàng cho biết giá vé người lớn hiện là 60.000 đồng/người/lượt.</p>
<table>
<thead><tr><th>Thông tin</th><th>Theo Tuổi Trẻ 31/8/2026</th></tr></thead>
<tbody>
<tr><td>Địa chỉ</td><td>Số 2 đường 2/9, phường Hải Châu</td></tr>
<tr><td>Bảo vật quốc gia</td><td>12 bảo vật, nhiều nhất Đà Nẵng</td></tr>
<tr><td>Vé người lớn</td><td>60.000 đồng/người/lượt</td></tr>
<tr><td>Khung giờ (ngày 2/9 mở miễn phí)</td><td>7h – 17h</td></tr>
</tbody>
</table>
<p>Giờ mở cửa và giá vé có thể thay đổi, nên khi gợi ý bảo tàng Chăm gần Sun Saphia Residence cho khách, chủ căn nên dặn khách kiểm tra lại trước khi đi.</p>
<h2>Điểm dừng quen của khách quốc tế</h2>
<p>Theo <a href="https://vnexpress.net/hang-nghin-khach-quoc-te-den-da-nang-bang-tau-bien-5042323.html">VnExpress</a> (20/2/2026), du khách trên du thuyền Seabourn Encore cập cảng Tiên Sa dịp Tết đã tham quan Bảo tàng Điêu khắc Chăm, danh thắng Ngũ Hành Sơn và phố cổ Hội An trong ngày lưu lại thành phố. Điều này cho thấy bảo tàng Chăm gần Sun Saphia Residence là một mắt xích quen thuộc trong lịch trình của khách nước ngoài.</p>
<!--hh-img:img/sun-saphia/sun-saphia-cdt-hoang-hon-bien-tren-cao.jpg|Bảo tàng Chăm gần Sun Saphia Residence – khu biển Sơn Thủy nhìn từ trên cao lúc hoàng hôn (phối cảnh chủ đầu tư)-->
<h2>Một ngày văn hóa từ khu biển Sơn Thủy</h2>
<p>Bảo tàng nằm ở trung tâm, gần sông Hàn; khách ở Sơn Thủy có thể đi theo hướng dẫn trong bài <a href="/sun-saphia-residence-di-trung-tam-da-nang/">Sun Saphia Residence đi trung tâm Đà Nẵng</a>. Một lịch trình gợi ý:</p>
<ol>
<li><strong>Buổi sáng:</strong> bảo tàng Chăm gần Sun Saphia Residence, dành khoảng 1 – 2 giờ.</li>
<li><strong>Buổi chiều:</strong> về lại khu Ngũ Hành Sơn – xem bài <a href="/danh-thang-ngu-hanh-son-gan-sun-saphia-residence/">danh thắng Ngũ Hành Sơn gần Sun Saphia Residence</a>.</li>
<li><strong>Ngày khác:</strong> đi thánh địa Mỹ Sơn để xem các đền tháp gốc – xem bài <a href="/sun-saphia-residence-di-my-son/">Sun Saphia Residence đi Mỹ Sơn</a>.</li>
</ol>
<h2>Gợi ý cho chủ căn về bảo tàng Chăm gần Sun Saphia Residence</h2>
<ul>
<li>Đưa bảo tàng Chăm gần Sun Saphia Residence vào danh sách "ngày mưa nên đi đâu", vì tham quan trong nhà.</li>
<li>Nhắc khách các dịp lễ lớn bảo tàng có thể mở cửa miễn phí, như ngày 2/9/2026.</li>
<li>Kết hợp với bài viết về <a href="/kien-truc-sun-saphia-residence/">kiến trúc Sun Saphia Residence</a> nếu khách quan tâm đến cảm hứng thiết kế.</li>
</ul>
<h2>Hỏi nhanh về bảo tàng Chăm gần Sun Saphia Residence</h2>
<p><strong>Vé vào bảo tàng Chăm gần Sun Saphia Residence bao nhiêu?</strong> Theo Tuổi Trẻ, vé người lớn 60.000 đồng/người/lượt.</p>
<p><strong>Bảo tàng có bao nhiêu bảo vật quốc gia?</strong> 12 bảo vật, nhiều nhất tại Đà Nẵng, theo Tuổi Trẻ ngày 31/8/2026.</p>
<p><strong>Nên đi bảo tàng Chăm gần Sun Saphia Residence lúc nào?</strong> Buổi sáng hoặc ngày mưa là hợp lý nhất, vì toàn bộ không gian trưng bày nằm trong nhà.</p>
<h2>Bảo tàng Chăm gần Sun Saphia Residence hợp với ai</h2><p>Bảo tàng hợp với khách gia đình có con đang học lịch sử, khách nước ngoài muốn hiểu văn hóa Chăm Pa trước khi đi Mỹ Sơn, và người lớn tuổi thích tham quan nhẹ nhàng trong nhà. Với khách thuê dài ngày, bảo tàng Chăm gần Sun Saphia Residence là điểm có thể quay lại nhiều lần khi bảo tàng tổ chức các hoạt động văn hóa vào dịp lễ, như chương trình biểu diễn "Vũ điệu Champa" mà Tuổi Trẻ đưa tin dịp 2/9/2026.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Hiệp thấy bảo tàng Chăm gần Sun Saphia Residence là "điểm cộng mềm" cho khu vực: không trực tiếp quyết định giá thuê, nhưng làm lịch trình của khách phong phú hơn, nhất là mùa mưa khi biển kém đẹp. Bài này chỉ nói về tiện ích văn hóa quanh khu vực, không phải cam kết về giá thuê hay doanh thu.</p>
<p>Cần tư vấn căn hộ ven biển tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: Tuổi Trẻ 31/8/2026 (bảo vật quốc gia, giá vé); VnExpress 20/2/2026 (khách tàu biển tham quan bảo tàng). Giờ mở cửa, giá vé có thể thay đổi.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Bảo tàng Chăm gần Sun Saphia Residence: 12 bảo vật',
			'desc'      => 'Bảo tàng Chăm gần Sun Saphia Residence: 12 bảo vật quốc gia, vé người lớn 60.000 đồng, điểm dừng của khách quốc tế ở Đà Nẵng. Xem lịch trình gợi ý.',
			'points'    => array(
				'Bảo tàng Điêu khắc Chăm Đà Nẵng ở số 2 đường 2/9, sở hữu 12 bảo vật quốc gia (Tuổi Trẻ 31/8/2026)',
				'Vé người lớn 60.000 đồng/người/lượt',
				'Khách tàu biển quốc tế thường tham quan bảo tàng, Ngũ Hành Sơn và Hội An (VnExpress)',
			),
			'faq'       => array(
				array( 'Bảo tàng Điêu khắc Chăm Đà Nẵng ở đâu?', 'Số 2 đường 2/9, phường Hải Châu, gần sông Hàn.' ),
				array( 'Giá vé Bảo tàng Chăm là bao nhiêu?', 'Theo Tuổi Trẻ ngày 31/8/2026, vé người lớn 60.000 đồng/người/lượt.' ),
				array( 'Bảo tàng Chăm có bao nhiêu bảo vật quốc gia?', '12 bảo vật quốc gia, nhiều nhất tại thành phố Đà Nẵng.' ),
			),
		),
		'sources'  => array(
			'https://tuoitre.vn/le-2-9-bao-tang-co-nhieu-bao-vat-quoc-gia-nhat-da-nang-mo-cua-mien-phi-100260831121235207.htm',
			'https://vnexpress.net/hang-nghin-khach-quoc-te-den-da-nang-bang-tau-bien-5042323.html',
		),
	);

	/* ---------------- dự kiến 18/12 11:30 – Khách Nhật ---------------- */
	$posts[] = array(
		'slug'     => 'khach-nhat-thue-sun-saphia-residence',
		'title'    => 'Khách Nhật thuê Sun Saphia Residence: Vietjet mở đường bay Đà Nẵng – Osaka từ 20/12, 4 chuyến khứ hồi mỗi tuần',
		'excerpt'  => 'Khách Nhật thuê Sun Saphia Residence: Vietjet dự kiến mở đường bay Đà Nẵng – Osaka từ 20/12/2026, 4 chuyến khứ hồi mỗi tuần, đón Năm Hợp tác Du lịch Việt Nam – Nhật Bản 2027 – 2028.',
		'keyword'  => 'khách Nhật thuê Sun Saphia Residence',
		'keywords_extra' => array( 'đường bay Đà Nẵng Osaka', 'khách Nhật đến Đà Nẵng', 'Năm Hợp tác Du lịch Việt Nam Nhật Bản' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2099-01-01 00:00', // NHÁP – dự kiến 2026-12-18 11:30, chờ anh Hiệp trả lời "đăng".
		'category' => 'Đầu tư cho thuê',
		'tags'     => array( 'Sun Saphia Residence', 'Khách quốc tế', 'Cho thuê căn hộ' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-cdt-ven-bien-son-thuy-ho-nuoc.jpg',
		'image_alt' => 'Khách Nhật thuê Sun Saphia Residence – không gian ven biển Sơn Thủy (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p>Chuyện <strong>khách Nhật thuê Sun Saphia Residence</strong> có thêm một lý do để bàn: theo VnExpress, Vietjet dự kiến khai thác đường bay Đà Nẵng – Osaka từ ngày 20/12/2026 với 4 chuyến khứ hồi mỗi tuần, vào thứ Ba, thứ Năm, thứ Bảy và Chủ nhật, dùng tàu bay Airbus A321.</p>
<!--hh-featured-->
<h2>Đường bay mới đưa khách Nhật đến gần Sun Saphia Residence</h2>
<p>Theo <a href="https://vnexpress.net/vietjet-mo-duong-bay-da-nang-osaka-5142593.html">VnExpress</a> (9/11/2026), đường bay mới giúp tăng kết nối trực tiếp giữa Đà Nẵng và Osaka, hai trung tâm du lịch, kinh tế của Việt Nam và Nhật Bản. Vietjet hiện vận hành 138 chuyến bay mỗi tuần giữa hai nước trên 22 đường bay, kết nối Việt Nam với 6 thành phố lớn của Nhật Bản gồm Tokyo, Osaka, Nagoya, Fukuoka, Hiroshima và Shizuoka.</p>
<table>
<thead><tr><th>Đường bay Đà Nẵng – Osaka (Vietjet)</th><th>Theo VnExpress 9/11/2026</th></tr></thead>
<tbody>
<tr><td>Ngày khai thác dự kiến</td><td>20/12/2026</td></tr>
<tr><td>Tần suất</td><td>4 chuyến khứ hồi/tuần</td></tr>
<tr><td>Ngày bay</td><td>Thứ Ba, thứ Năm, thứ Bảy, Chủ nhật</td></tr>
<tr><td>Tàu bay</td><td>Airbus A321</td></tr>
</tbody>
</table>
<p>Tại sự kiện công bố, lãnh đạo Vietjet bày tỏ kỳ vọng vào Năm Hợp tác Du lịch Việt Nam – Nhật Bản 2027 – 2028. Với người tính chuyện khách Nhật thuê Sun Saphia Residence, đây là mốc thời gian đáng theo dõi.</p>
<h2>Vì sao khách Nhật thuê Sun Saphia Residence là nhóm đáng chú ý</h2>
<p>Khách Nhật thường quan tâm sự sạch sẽ, yên tĩnh và thông tin rõ ràng. Một căn hộ ven biển được chuẩn bị chu đáo, có hướng dẫn dễ hiểu và vận hành chuyên nghiệp là lợi thế khi phục vụ nhóm khách này. Bên cạnh khách du lịch, người Nhật làm việc dài hạn tại Đà Nẵng cũng là nhóm thuê tiềm năng – xem bài <a href="/chuyen-gia-nuoc-ngoai-thue-sun-saphia-residence/">chuyên gia nước ngoài thuê Sun Saphia Residence</a>.</p>
<!--hh-img:img/sun-saphia/sun-saphia-cdt-khoi-de-pho-bien.jpg|Khách Nhật thuê Sun Saphia Residence – khối đế phố biển và khu dịch vụ của dự án (phối cảnh chủ đầu tư)-->
<h2>Khách Nhật thuê Sun Saphia Residence: chuẩn bị gì</h2>
<ul>
<li><strong>Hướng dẫn rõ ràng:</strong> sổ tay căn hộ có bản tiếng Anh, tốt hơn nữa là vài dòng tiếng Nhật cơ bản.</li>
<li><strong>Đi lại từ sân bay:</strong> ghi sẵn cách về khu biển Sơn Thủy – xem bài <a href="/sun-saphia-residence-di-san-bay/">Sun Saphia Residence đi sân bay</a>.</li>
<li><strong>Lịch bay:</strong> các chuyến rơi vào thứ Ba, Năm, Bảy, Chủ nhật; lịch dọn phòng, nhận – trả phòng nên linh hoạt theo giờ hạ cánh.</li>
<li><strong>Khai báo lưu trú:</strong> thực hiện đúng quy định cho khách nước ngoài.</li>
</ul>
<h2>Đặt trong bức tranh đường bay quốc tế</h2>
<p>Đường bay Osaka là một phần của làn sóng mở đường bay quốc tế đến Đà Nẵng. Trước đó, Hiệp đã viết về <a href="/duong-bay-bangkok-va-sun-saphia-residence/">đường bay Bangkok và Sun Saphia Residence</a>, và thị trường số một là Hàn Quốc trong bài <a href="/khach-han-quoc-thue-sun-saphia-residence/">khách Hàn Quốc thuê Sun Saphia Residence</a>. Khi các thị trường châu Á cùng có đường bay thẳng, nguồn khách Nhật thuê Sun Saphia Residence chỉ là một trong nhiều lựa chọn.</p>
<h2>Hỏi nhanh về khách Nhật thuê Sun Saphia Residence</h2>
<p><strong>Đường bay Đà Nẵng – Osaka của Vietjet bắt đầu khi nào?</strong> Theo VnExpress, dự kiến từ 20/12/2026, 4 chuyến khứ hồi mỗi tuần.</p>
<p><strong>Khách Nhật thuê Sun Saphia Residence thường cần gì?</strong> Căn hộ sạch, yên tĩnh, hướng dẫn rõ ràng và vận hành chuyên nghiệp.</p>
<p><strong>Ngoài Osaka còn đường bay Nhật nào đến Đà Nẵng?</strong> Lịch bay thay đổi theo mùa; khách nên kiểm tra trực tiếp với các hãng.</p>
<p>Thêm một điểm cần tính: khách Nhật thường lên kế hoạch chuyến đi sớm và đọc kỹ đánh giá trước khi đặt. Vì vậy với nhóm khách Nhật thuê Sun Saphia Residence, những đánh giá tốt đầu tiên sau bàn giao có ý nghĩa lớn; chủ căn nên đầu tư cho trải nghiệm ngay từ những đợt khách đầu.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Hiệp xem đường bay Osaka là tín hiệu tích cực cho nhóm khách Nhật thuê Sun Saphia Residence, nhưng tần suất 4 chuyến/tuần còn khiêm tốn và mới ở mức dự kiến. Người mua nên xem đây là thông tin tham khảo cho kế hoạch cho thuê sau bàn giao, không phải cam kết về công suất hay doanh thu.</p>
<p>Cần tư vấn căn hộ ven biển tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: VnExpress 9/11/2026 (Vietjet mở đường bay Đà Nẵng – Osaka). Lịch bay có thể thay đổi, nên kiểm tra với hãng trước khi đặt vé.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Khách Nhật thuê Sun Saphia Residence: bay Osaka 20/12',
			'desc'      => 'Khách Nhật thuê Sun Saphia Residence: Vietjet mở đường bay Đà Nẵng – Osaka từ 20/12/2026, 4 chuyến mỗi tuần. Chủ căn cần chuẩn bị gì để đón khách?',
			'points'    => array(
				'Vietjet dự kiến khai thác Đà Nẵng – Osaka từ 20/12/2026, 4 chuyến khứ hồi/tuần (VnExpress)',
				'Bay thứ Ba, Năm, Bảy, Chủ nhật bằng Airbus A321',
				'Năm Hợp tác Du lịch Việt Nam – Nhật Bản 2027 – 2028',
			),
			'faq'       => array(
				array( 'Đường bay Đà Nẵng – Osaka mở khi nào?', 'Vietjet dự kiến khai thác từ 20/12/2026 với 4 chuyến khứ hồi mỗi tuần.' ),
				array( 'Đường bay Đà Nẵng – Osaka bay những ngày nào?', 'Thứ Ba, thứ Năm, thứ Bảy và Chủ nhật, theo VnExpress.' ),
				array( 'Khách Nhật thuê căn hộ cần lưu ý gì?', 'Căn hộ sạch, yên tĩnh, hướng dẫn rõ ràng, giờ nhận – trả phòng linh hoạt theo chuyến bay và khai báo lưu trú đúng quy định.' ),
			),
		),
		'sources'  => array(
			'https://vnexpress.net/vietjet-mo-duong-bay-da-nang-osaka-5142593.html',
		),
	);

	/* ---------------- dự kiến 18/12 16:30 – Làng chài Mân Thái ---------------- */
	$posts[] = array(
		'slug'     => 'lang-chai-man-thai-gan-sun-saphia-residence',
		'title'    => 'Làng chài Mân Thái gần Sun Saphia Residence: chợ cá họp từ 5h sáng, kéo lưới cùng ngư dân, du lịch cộng đồng',
		'excerpt'  => 'Làng chài Mân Thái gần Sun Saphia Residence: chợ cá trên bãi cát họp từ khoảng 5h, tan sau chừng hai giờ; du khách có thể xem kéo lưới, chèo SUP đón bình minh và ăn hải sản.',
		'keyword'  => 'làng chài Mân Thái gần Sun Saphia Residence',
		'keywords_extra' => array( 'chợ cá Mân Thái', 'làng chài Đà Nẵng', 'du lịch cộng đồng Mân Thái' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2099-01-01 00:00', // NHÁP – dự kiến 2026-12-18 16:30, chờ anh Hiệp trả lời "đăng".
		'category' => 'Vị trí – tiện ích',
		'tags'     => array( 'Sun Saphia Residence', 'Du lịch Đà Nẵng' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-cdt-hoang-hon-bien-tren-cao.jpg',
		'image_alt' => 'Làng chài Mân Thái gần Sun Saphia Residence – bờ biển Đà Nẵng nhìn từ trên cao (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p>Ghé <strong>làng chài Mân Thái gần Sun Saphia Residence</strong> lúc bình minh là trải nghiệm "rất Đà Nẵng" mà nhiều khách thuê căn hộ ven biển thích: theo Tuổi Trẻ, chợ cá ven biển thường họp từ khoảng 5h sáng và kết thúc sau chừng hai giờ, mua bán ngay trên bãi cát cạnh thuyền thúng.</p>
<!--hh-featured-->
<h2>Làng chài Mân Thái gần Sun Saphia Residence có gì</h2>
<p>Mân Thái nằm ở chân bán đảo Sơn Trà, phường Sơn Trà. Theo <a href="https://tuoitre.vn/du-khach-thich-thu-trai-nghiem-keo-luoi-don-nhip-cho-ca-binh-minh-100260724124723194.htm">Tuổi Trẻ</a> (24/7/2026), chương trình "Đón nhịp chợ cá bình minh" thuộc Lễ hội Tận hưởng Đà Nẵng 2026 đã đưa du khách cùng kéo lưới với ngư dân, tham quan chợ cá buổi sớm và chèo SUP tại bãi biển Mân Thái, từ 5h đến 8h sáng hằng ngày tới hết 25/7. Chương trình đã kết thúc, nhưng nhịp chợ cá thì vẫn diễn ra quanh năm.</p>
<table>
<thead><tr><th>Hoạt động</th><th>Ghi chú</th></tr></thead>
<tbody>
<tr><td>Chợ cá bình minh</td><td>Họp từ khoảng 5h, kết thúc sau chừng hai giờ</td></tr>
<tr><td>Xem kéo lưới</td><td>Giao dịch ngay trên bãi cát, không có quầy cố định</td></tr>
<tr><td>Chèo SUP đón bình minh</td><td>Nhiều người chọn khung 5h30 – 6h30</td></tr>
<tr><td>Ăn hải sản</td><td>Khu Mân Thái có nhiều quán hải sản</td></tr>
</tbody>
</table>
<h2>Mân Thái trong định hướng du lịch cộng đồng</h2>
<p>Theo <a href="https://tuoitre.vn/chua-linh-ung-noi-co-tuong-bo-tat-quan-the-am-cao-67m-se-la-diem-nhan-du-lich-tam-linh-2025041209510714.htm">Tuổi Trẻ</a> (12/4/2025), định hướng không gian du lịch của khu vực Sơn Trà có mô hình du lịch cộng đồng tập trung ở Thọ Quang – Mân Thái, như làng tranh bích họa Mân Thái, dịch vụ ngắm san hô, câu cá ngoài khơi, câu mực đêm. Như vậy làng chài Mân Thái gần Sun Saphia Residence không chỉ là chợ cá mà còn là cụm trải nghiệm biển đang được định hướng phát triển.</p>
<!--hh-img:img/sun-saphia/sun-saphia-cdt-ven-bien-son-thuy-ho-nuoc.jpg|Làng chài Mân Thái gần Sun Saphia Residence – từ khu biển Sơn Thủy đi dọc trục biển lên phía Sơn Trà (phối cảnh chủ đầu tư)-->
<h2>Đi làng chài Mân Thái từ khu Sơn Thủy</h2>
<p>Từ Sơn Thủy, khách đi dọc trục biển lên phía bắc về hướng bán đảo Sơn Trà; cách đi chi tiết có trong bài <a href="/sun-saphia-residence-di-son-tra/">Sun Saphia Residence đi Sơn Trà</a>. Vì chợ họp sớm, khách nên xuất phát trước 5h30 để còn thấy cảnh tàu thúng vào bờ.</p>
<p>Ghép thêm các hoạt động gần đó: <a href="/cheo-sup-gan-sun-saphia-residence/">chèo SUP gần Sun Saphia Residence</a> hay <a href="/lan-ngam-san-ho-gan-sun-saphia-residence/">lặn ngắm san hô gần Sun Saphia Residence</a>. Sau buổi sáng ở làng chài Mân Thái gần Sun Saphia Residence, khách có thể ăn sáng hải sản rồi về nghỉ trưa.</p>
<h2>Gợi ý cho chủ căn về làng chài Mân Thái gần Sun Saphia Residence</h2>
<ul>
<li>Ghi giờ chợ cá vào sổ tay căn hộ, kèm lưu ý chợ "họp nhanh, tan nhanh".</li>
<li>Nhắc khách tôn trọng nhịp làm việc của ngư dân, không đứng chắn lối kéo lưới.</li>
<li>Gợi ý quán hải sản theo bài <a href="/an-uong-quanh-sun-saphia-residence/">ăn uống quanh Sun Saphia Residence</a>.</li>
</ul>
<h2>Hỏi nhanh về làng chài Mân Thái gần Sun Saphia Residence</h2>
<p><strong>Chợ cá ở làng chài Mân Thái gần Sun Saphia Residence họp mấy giờ?</strong> Theo Tuổi Trẻ, thường từ khoảng 5h sáng và kết thúc sau chừng hai giờ.</p>
<p><strong>Có thể mua hải sản về căn hộ nấu không?</strong> Có, đây là lý do nhiều khách ở căn hộ có bếp thích đi chợ cá sáng.</p>
<p><strong>Chương trình kéo lưới cùng ngư dân còn không?</strong> Chương trình "Đón nhịp chợ cá bình minh" 2026 đã kết thúc ngày 25/7; các năm sau tùy kế hoạch của thành phố.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Hiệp thấy làng chài Mân Thái gần Sun Saphia Residence là trải nghiệm hợp với khách ở căn hộ có bếp: sáng đi chợ cá, trưa tự nấu – điều khách sạn khó cho được. Đây là điểm cộng của căn hộ du lịch ven biển, nhưng chỉ là tiện ích quanh khu vực, không phải cam kết về giá thuê hay doanh thu.</p>
<p>Cần tư vấn căn hộ ven biển tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: Tuổi Trẻ (24/7/2026 – chương trình "Đón nhịp chợ cá bình minh"; 28/9/2025 – chợ cá bình minh ven biển; 12/4/2025 – định hướng du lịch Sơn Trà). Giờ chợ mang tính tham khảo.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Làng chài Mân Thái gần Sun Saphia Residence: chợ 5h',
			'desc'      => 'Làng chài Mân Thái gần Sun Saphia Residence: chợ cá bình minh họp từ 5h trên bãi cát, xem kéo lưới, chèo SUP, ăn hải sản ở Sơn Trà. Xem gợi ý đi.',
			'points'    => array(
				'Chợ cá ven biển họp từ khoảng 5h, kết thúc sau chừng hai giờ (Tuổi Trẻ)',
				'Chương trình "Đón nhịp chợ cá bình minh" 2026 cho du khách kéo lưới cùng ngư dân',
				'Thọ Quang – Mân Thái được định hướng là cụm du lịch cộng đồng',
			),
			'faq'       => array(
				array( 'Chợ cá Mân Thái họp mấy giờ?', 'Theo Tuổi Trẻ, thường từ khoảng 5h sáng và kết thúc sau chừng hai giờ.' ),
				array( 'Làng chài Mân Thái ở đâu?', 'Ở chân bán đảo Sơn Trà, phường Sơn Trà, TP Đà Nẵng.' ),
				array( 'Ở Mân Thái có hoạt động gì cho du khách?', 'Xem chợ cá, kéo lưới, chèo SUP đón bình minh, ăn hải sản; khu vực còn được định hướng phát triển du lịch cộng đồng.' ),
			),
		),
		'sources'  => array(
			'https://tuoitre.vn/du-khach-thich-thu-trai-nghiem-keo-luoi-don-nhip-cho-ca-binh-minh-100260724124723194.htm',
			'https://tuoitre.vn/cho-ca-luc-binh-minh-ven-bien-da-nang-2025092809473394.htm',
			'https://tuoitre.vn/chua-linh-ung-noi-co-tuong-bo-tat-quan-the-am-cao-67m-se-la-diem-nhan-du-lich-tam-linh-2025041209510714.htm',
		),
	);

	/* ---------------- dự kiến 18/12 18:30 – Ngắm hoàng hôn ---------------- */
	$posts[] = array(
		'slug'     => 'ngam-hoang-hon-gan-sun-saphia-residence',
		'title'    => 'Ngắm hoàng hôn gần Sun Saphia Residence: biển phía đông đẹp lúc bình minh, hoàng hôn nên ra sông Hàn và cầu Thuận Phước',
		'excerpt'  => 'Ngắm hoàng hôn gần Sun Saphia Residence: biển Sơn Thủy quay về hướng đông nên đẹp lúc bình minh; hoàng hôn nên ra bờ kè cầu Thuận Phước, các cầu sông Hàn hoặc đường Hoàng Sa.',
		'keyword'  => 'ngắm hoàng hôn gần Sun Saphia Residence',
		'keywords_extra' => array( 'ngắm hoàng hôn Đà Nẵng', 'điểm ngắm hoàng hôn sông Hàn', 'cầu Thuận Phước hoàng hôn' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2099-01-01 00:00', // NHÁP – dự kiến 2026-12-18 18:30, chờ anh Hiệp trả lời "đăng".
		'category' => 'Vị trí – tiện ích',
		'tags'     => array( 'Sun Saphia Residence', 'Du lịch Đà Nẵng' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-cdt-hoang-hon-bien-tren-cao.jpg',
		'image_alt' => 'Ngắm hoàng hôn gần Sun Saphia Residence – khu biển Sơn Thủy lúc chiều tà (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p>Muốn <strong>ngắm hoàng hôn gần Sun Saphia Residence</strong>, khách nên biết một điều người địa phương hay nhắc: các bãi biển Mỹ Khê, Non Nước quay về hướng đông, nên đẹp nhất lúc bình minh; còn hoàng hôn thì nên ra sông Hàn, bờ kè cầu Thuận Phước hoặc các cung đường trên bán đảo Sơn Trà.</p>
<!--hh-featured-->
<h2>Vì sao ngắm hoàng hôn gần Sun Saphia Residence cần đổi hướng</h2>
<p>Khu Sơn Thủy, phường Ngũ Hành Sơn, nằm trên dải biển phía đông thành phố. Theo cẩm nang <a href="https://danangstay.com.vn/vi/diem-ngam-hoang-hon-da-nang/">điểm ngắm hoàng hôn Đà Nẵng của DanangStay</a>, biển Mỹ Khê, Non Nước, An Bàng đều quay về hướng đông, đẹp lúc 5 – 6 giờ sáng, còn buổi chiều chủ yếu chỉ thấy ánh hồng phản chiếu trên mây. Vì vậy với khách ở căn hộ ven biển, buổi sáng ngắm bình minh tại chỗ, buổi chiều đi vài cây số để ngắm hoàng hôn gần Sun Saphia Residence.</p>
<h2>Các điểm ngắm hoàng hôn gần Sun Saphia Residence</h2>
<table>
<thead><tr><th>Điểm</th><th>Đặc điểm</th><th>Nguồn</th></tr></thead>
<tbody>
<tr><td>Bờ kè chân cầu Thuận Phước</td><td>Giới trẻ tụ tập ngắm hoàng hôn trên sông Hàn</td><td>Tuổi Trẻ 10/9/2025</td></tr>
<tr><td>Cầu Trần Thị Lý, cầu Nguyễn Văn Trỗi</td><td>Nhìn về phía tây, mặt sông Hàn chuyển màu vàng</td><td>DanangStay</td></tr>
<tr><td>Đường Hoàng Sa (Sơn Trà)</td><td>Cung đường ven núi, nên xuống núi khi trời còn sáng</td><td>DanangStay</td></tr>
</tbody>
</table>
<p>Theo <a href="https://tuoitre.vn/toa-do-ngam-hoang-hon-cuc-chill-cua-gioi-tre-da-nang-20250910234353064.htm">Tuổi Trẻ</a> (10/9/2025), mỗi chiều bờ kè dưới chân cầu Thuận Phước được phủ kín bởi dòng người tìm đến ngắm hoàng hôn, check-in; khi mặt trời xuống, sông Hàn lấp lánh những vệt sáng vàng cam. Đây là điểm ngắm hoàng hôn gần Sun Saphia Residence dễ đi nhất cho khách không muốn lên núi.</p>
<!--hh-img:img/sun-saphia/sun-saphia-cdt-dem-tren-cao-bien.jpg|Ngắm hoàng hôn gần Sun Saphia Residence – sau hoàng hôn, khu biển Sơn Thủy lên đèn (phối cảnh chủ đầu tư)-->
<h2>Lưu ý giờ khi lên bán đảo Sơn Trà</h2>
<p>Cẩm nang DanangStay lưu ý các tuyến lên núi Sơn Trà có giờ mở cửa theo mùa, và vào mùa đông mặt trời lặn gần giờ đóng tuyến, nên không nên lên đỉnh cao để chờ hoàng hôn. Cách đi lên Sơn Trà từ khu biển Sơn Thủy có trong bài <a href="/sun-saphia-residence-di-son-tra/">Sun Saphia Residence đi Sơn Trà</a>.</p>
<h2>Bình minh tại chỗ, hoàng hôn trên sông</h2>
<p>Lợi thế của căn hộ hướng biển là đón bình minh ngay tại ban công – Hiệp đã viết trong bài <a href="/ngam-binh-minh-o-sun-saphia-residence/">ngắm bình minh ở Sun Saphia Residence</a>. Khi chọn căn, hướng nhìn ảnh hưởng nhiều đến trải nghiệm này; xem thêm bài <a href="/huong-can-ho-sun-saphia-residence/">hướng căn hộ Sun Saphia Residence</a>. Còn để ngắm hoàng hôn gần Sun Saphia Residence, khách chỉ cần một chuyến xe ngắn vào sông Hàn.</p>
<h2>Hỏi nhanh về ngắm hoàng hôn gần Sun Saphia Residence</h2>
<p><strong>Ngắm hoàng hôn gần Sun Saphia Residence ở đâu dễ nhất?</strong> Bờ kè chân cầu Thuận Phước hoặc các cầu trên sông Hàn.</p>
<p><strong>Ngồi ở biển Sơn Thủy có thấy hoàng hôn không?</strong> Biển quay về hướng đông nên chủ yếu thấy ánh hồng trên mây; bình minh mới là thời điểm đẹp nhất ở đây.</p>
<p><strong>Có nên lên đỉnh Sơn Trà chờ hoàng hôn mùa đông?</strong> Không nên, vì mặt trời lặn gần giờ đóng tuyến lên núi, theo cẩm nang DanangStay.</p>
<p>Gợi ý thêm cho chủ căn: in một tấm thẻ nhỏ "sáng biển – chiều sông" đặt ở bàn khách, ghi giờ bình minh, giờ hoàng hôn tham khảo theo mùa và hai, ba điểm ngắm hoàng hôn gần Sun Saphia Residence kèm cách đi. Những chi tiết nhỏ như vậy thường được khách nhắc lại trong đánh giá sau chuyến đi.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Hiệp hay gợi ý khách thuê theo kiểu "sáng biển, chiều sông": bình minh ở ban công, rồi ngắm hoàng hôn gần Sun Saphia Residence trên sông Hàn và ăn tối trong trung tâm. Lịch trình này giúp khách thấy được cả hai mặt của Đà Nẵng. Bài chỉ nói về trải nghiệm quanh khu vực, không phải cam kết về giá thuê hay doanh thu.</p>
<p>Cần tư vấn căn hộ ven biển tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: Tuổi Trẻ 10/9/2025 (bờ kè cầu Thuận Phước); cẩm nang DanangStay (điểm ngắm hoàng hôn, hướng các bãi biển, giờ tuyến Sơn Trà).</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Ngắm hoàng hôn gần Sun Saphia Residence: 3 điểm đẹp',
			'desc'      => 'Ngắm hoàng hôn gần Sun Saphia Residence: biển Sơn Thủy đẹp lúc bình minh, hoàng hôn nên ra cầu Thuận Phước, cầu sông Hàn, Sơn Trà. Xem gợi ý giờ đi.',
			'points'    => array(
				'Biển Mỹ Khê, Non Nước quay hướng đông, đẹp lúc bình minh',
				'Bờ kè chân cầu Thuận Phước là điểm ngắm hoàng hôn quen của giới trẻ (Tuổi Trẻ)',
				'Mùa đông không nên lên đỉnh Sơn Trà chờ hoàng hôn vì gần giờ đóng tuyến',
			),
			'faq'       => array(
				array( 'Ngắm hoàng hôn ở Đà Nẵng ở đâu đẹp?', 'Bờ kè chân cầu Thuận Phước, các cầu trên sông Hàn như Trần Thị Lý, Nguyễn Văn Trỗi và đường Hoàng Sa trên bán đảo Sơn Trà.' ),
				array( 'Biển Mỹ Khê có ngắm hoàng hôn được không?', 'Biển quay về hướng đông nên đẹp nhất lúc bình minh; buổi chiều chủ yếu thấy ánh hồng phản chiếu trên mây.' ),
				array( 'Mùa đông có nên lên Sơn Trà ngắm hoàng hôn?', 'Không nên lên đỉnh cao chờ hoàng hôn vì mặt trời lặn gần giờ đóng tuyến lên núi.' ),
			),
		),
		'sources'  => array(
			'https://tuoitre.vn/toa-do-ngam-hoang-hon-cuc-chill-cua-gioi-tre-da-nang-20250910234353064.htm',
			'https://danangstay.com.vn/vi/diem-ngam-hoang-hon-da-nang/',
		),
	);

	/* ---------------- dự kiến 19/12 11:30 – Khách tàu biển ---------------- */
	$posts[] = array(
		'slug'     => 'khach-tau-bien-va-sun-saphia-residence',
		'title'    => 'Khách tàu biển và Sun Saphia Residence: Đà Nẵng dự kiến đón 59 chuyến tàu, hơn 64.000 khách năm 2026',
		'excerpt'  => 'Khách tàu biển và Sun Saphia Residence: năm 2025 Đà Nẵng đón 47 chuyến tàu biển, 57.600 lượt khách; năm 2026 dự kiến 59 chuyến, hơn 64.000 lượt. Khách thường đi Ngũ Hành Sơn, Hội An.',
		'keyword'  => 'khách tàu biển và Sun Saphia Residence',
		'keywords_extra' => array( 'khách tàu biển Đà Nẵng', 'cảng Tiên Sa', 'du lịch tàu biển 2026' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2099-01-01 00:00', // NHÁP – dự kiến 2026-12-19 11:30, chờ anh Hiệp trả lời "đăng".
		'category' => 'Thị trường',
		'tags'     => array( 'Sun Saphia Residence', 'Khách quốc tế', 'Du lịch Đà Nẵng' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-cdt-toa-thap-ngay.jpg',
		'image_alt' => 'Khách tàu biển và Sun Saphia Residence – tòa tháp dự án ven biển Sơn Thủy ban ngày (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p>Nói về <strong>khách tàu biển và Sun Saphia Residence</strong>, con số đáng chú ý là: theo VnExpress, năm 2025 Đà Nẵng đón 47 chuyến tàu biển với 57.600 lượt khách, tăng 37,1%; năm 2026 thành phố dự kiến đón 59 chuyến với hơn 64.000 lượt khách, tăng khoảng 11%.</p>
<!--hh-featured-->
<h2>Khách tàu biển và Sun Saphia Residence: các con số</h2>
<table>
<thead><tr><th>Năm</th><th>Số chuyến tàu</th><th>Lượt khách</th><th>Nguồn</th></tr></thead>
<tbody>
<tr><td>2025</td><td>47 chuyến</td><td>57.600 lượt (tăng 37,1%)</td><td>VnExpress 20/2/2026</td></tr>
<tr><td>2026 (dự kiến)</td><td>59 chuyến</td><td>Hơn 64.000 lượt (tăng khoảng 11%)</td><td>VnExpress 20/2/2026</td></tr>
<tr><td>Dịp Tết 2026</td><td>–</td><td>Khoảng 4.200 khách quốc tế</td><td>VnExpress 20/2/2026</td></tr>
</tbody>
</table>
<p>Theo <a href="https://vnexpress.net/hang-nghin-khach-quoc-te-den-da-nang-bang-tau-bien-5042323.html">VnExpress</a> (20/2/2026), du thuyền Seabourn Encore cập cảng Tiên Sa sáng 19/2 với 580 du khách đến từ Anh, Pháp, Mỹ cùng khoảng 500 thuyền viên. Trong ngày lưu lại, du khách tham quan Bảo tàng Điêu khắc Chăm, danh thắng Ngũ Hành Sơn và phố cổ Hội An.</p>
<h2>Khu Sơn Thủy nằm trên lịch trình của khách tàu biển</h2>
<p>Danh thắng Ngũ Hành Sơn – một điểm dừng của khách tàu biển – nằm cùng phường với khu Sơn Thủy; xem bài <a href="/danh-thang-ngu-hanh-son-gan-sun-saphia-residence/">danh thắng Ngũ Hành Sơn gần Sun Saphia Residence</a>. Hội An ở phía nam theo đường ven biển – xem bài <a href="/sun-saphia-residence-di-hoi-an-bao-xa/">Sun Saphia Residence đi Hội An</a>. Như vậy khách tàu biển và Sun Saphia Residence "đi qua" cùng một trục, dù khách tàu biển thường ngủ trên tàu.</p>
<!--hh-img:img/sun-saphia/sun-saphia-cdt-ven-bien-son-thuy-ho-nuoc.jpg|Khách tàu biển và Sun Saphia Residence – trục ven biển Sơn Thủy, trên đường từ trung tâm đi Ngũ Hành Sơn, Hội An (phối cảnh chủ đầu tư)-->
<h2>Khách tàu biển có thuê căn hộ không?</h2>
<p>Phần lớn khách tàu biển ngủ trên tàu, nên đây không phải nhóm thuê căn hộ trực tiếp. Giá trị của khách tàu biển và Sun Saphia Residence nằm ở chỗ khác: khách tàu biển là "người xem thử" điểm đến. Một số người quay lại Đà Nẵng cho chuyến nghỉ dài hơn, khi đó họ mới tìm chỗ ở – nhóm khách quốc tế dài ngày mà Hiệp đã phân tích trong bài <a href="/khach-quoc-te-thue-can-ho-da-nang-2026/">khách quốc tế thuê căn hộ Đà Nẵng 2026</a>.</p>
<p>Thêm vào đó, mỗi chuyến tàu lớn đưa hàng nghìn người vào thành phố trong một ngày, làm nhộn nhịp dịch vụ, nhà hàng, điểm tham quan quanh trục biển Ngũ Hành Sơn.</p>
<h2>Gợi ý cho chủ căn về khách tàu biển và Sun Saphia Residence</h2>
<ul>
<li>Theo dõi lịch tàu cập cảng mùa cao điểm để dự báo thời điểm khu vực đông khách.</li>
<li>Giới thiệu lịch trình "một ngày như khách tàu biển" (bảo tàng Chăm – Ngũ Hành Sơn – Hội An) cho khách thuê ngắn ngày.</li>
<li>Xây dựng hình ảnh căn hộ trên các nền tảng quốc tế để khách quay lại có thể tìm thấy.</li>
</ul>
<h2>Hỏi nhanh về khách tàu biển và Sun Saphia Residence</h2>
<p><strong>Năm 2026 Đà Nẵng đón bao nhiêu khách tàu biển?</strong> Theo VnExpress, dự kiến 59 chuyến với hơn 64.000 lượt khách.</p>
<p><strong>Khách tàu biển thường đi đâu ở Đà Nẵng?</strong> Bảo tàng Điêu khắc Chăm, danh thắng Ngũ Hành Sơn và phố cổ Hội An.</p>
<p><strong>Khách tàu biển và Sun Saphia Residence liên quan thế nào?</strong> Khách tàu biển ít thuê căn hộ trực tiếp, nhưng làm khu vực nhộn nhịp và là nguồn khách quay lại tiềm năng.</p>
<h2>Mùa tàu biển và mùa du lịch Đà Nẵng</h2><p>Các chuyến tàu biển dịp Tết 2026 cho thấy khách châu Âu – Mỹ chọn Đà Nẵng vào giai đoạn đầu năm, khi thời tiết dễ chịu. Với chủ căn, mùa này trùng với giai đoạn khách quốc tế đến đông, nên câu chuyện khách tàu biển và Sun Saphia Residence là thêm một dấu hiệu để chuẩn bị lịch giá theo mùa. Xem thêm bài <a href="/cong-suat-phong-da-nang-mua-du-lich-sun-saphia/">công suất phòng Đà Nẵng mùa du lịch</a>.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Hiệp xem khách tàu biển và Sun Saphia Residence là mối liên hệ gián tiếp: không phải nguồn doanh thu thuê phòng, nhưng là dấu hiệu Đà Nẵng đang có mặt trên bản đồ du lịch cao cấp quốc tế. Dự án đang xây dựng; số liệu chỉ để tham khảo, không phải cam kết về giá thuê hay doanh thu.</p>
<p>Cần tư vấn căn hộ ven biển tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: VnExpress 20/2/2026 (dẫn Sở Văn hóa, Thể thao và Du lịch Đà Nẵng). Số liệu năm 2026 là dự kiến.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Khách tàu biển và Sun Saphia Residence: 59 chuyến 2026',
			'desc'      => 'Khách tàu biển và Sun Saphia Residence: Đà Nẵng dự kiến đón 59 chuyến tàu, hơn 64.000 khách năm 2026; khách đi Ngũ Hành Sơn, Hội An. Xem phân tích.',
			'points'    => array(
				'Năm 2025 Đà Nẵng đón 47 chuyến tàu biển, 57.600 lượt khách, tăng 37,1% (VnExpress)',
				'Năm 2026 dự kiến 59 chuyến, hơn 64.000 lượt khách',
				'Khách tàu biển thường tham quan Bảo tàng Chăm, Ngũ Hành Sơn, Hội An',
			),
			'faq'       => array(
				array( 'Đà Nẵng đón bao nhiêu chuyến tàu biển năm 2026?', 'Theo VnExpress dẫn Sở VH-TT-DL, dự kiến 59 chuyến với hơn 64.000 lượt khách.' ),
				array( 'Dịp Tết 2026 Đà Nẵng đón bao nhiêu khách tàu biển?', 'Khoảng 4.200 khách tàu biển quốc tế.' ),
				array( 'Khách tàu biển có thuê căn hộ không?', 'Phần lớn ngủ trên tàu; giá trị với căn hộ cho thuê là gián tiếp, qua lượng khách quay lại và sự nhộn nhịp của khu vực.' ),
			),
		),
		'sources'  => array(
			'https://vnexpress.net/hang-nghin-khach-quoc-te-den-da-nang-bang-tau-bien-5042323.html',
		),
	);

	/* ---------------- dự kiến 19/12 16:30 – Chùa Linh Ứng ---------------- */
	$posts[] = array(
		'slug'     => 'chua-linh-ung-gan-sun-saphia-residence',
		'title'    => 'Chùa Linh Ứng gần Sun Saphia Residence: tượng Quán Thế Âm 67m ở Sơn Trà, điểm nhấn du lịch tâm linh Đà Nẵng',
		'excerpt'  => 'Chùa Linh Ứng gần Sun Saphia Residence: chùa Linh Ứng Bãi Bụt trên bán đảo Sơn Trà có tượng Quán Thế Âm cao 67m, được định hướng là điểm nhấn du lịch tâm linh; vào chùa không thu vé.',
		'keyword'  => 'chùa Linh Ứng gần Sun Saphia Residence',
		'keywords_extra' => array( 'chùa Linh Ứng Sơn Trà', 'tượng Quán Thế Âm 67m', 'du lịch tâm linh Đà Nẵng' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2099-01-01 00:00', // NHÁP – dự kiến 2026-12-19 16:30, chờ anh Hiệp trả lời "đăng".
		'category' => 'Vị trí – tiện ích',
		'tags'     => array( 'Sun Saphia Residence', 'Du lịch Đà Nẵng' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-cdt-toa-thap-dem.jpg',
		'image_alt' => 'Chùa Linh Ứng gần Sun Saphia Residence – tòa tháp dự án về đêm (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p>Viếng <strong>chùa Linh Ứng gần Sun Saphia Residence</strong> là lịch trình nửa ngày quen thuộc của khách ở khu biển Đà Nẵng: chùa Linh Ứng Bãi Bụt trên bán đảo Sơn Trà nổi tiếng với tượng Bồ Tát Quán Thế Âm cao 67m, được thành phố định hướng là điểm nhấn của mô hình du lịch tâm linh, theo Tuổi Trẻ.</p>
<!--hh-featured-->
<h2>Chùa Linh Ứng gần Sun Saphia Residence trong định hướng du lịch Sơn Trà</h2>
<p>Theo <a href="https://tuoitre.vn/chua-linh-ung-noi-co-tuong-bo-tat-quan-the-am-cao-67m-se-la-diem-nhan-du-lich-tam-linh-2025041209510714.htm">Tuổi Trẻ</a> (12/4/2025), định hướng không gian du lịch khu vực Sơn Trà xác định bán đảo Sơn Trà là khu du lịch quốc gia, gồm các điểm đến tâm linh và khu nghỉ dưỡng sinh thái. Trong 4 mô hình du lịch được chú trọng, mô hình du lịch tâm linh lấy điểm nhấn là chùa Linh Ứng.</p>
<table>
<thead><tr><th>Mô hình du lịch Sơn Trà</th><th>Điểm nhấn (Tuổi Trẻ 12/4/2025)</th></tr></thead>
<tbody>
<tr><td>Du lịch tâm linh</td><td>Chùa Linh Ứng</td></tr>
<tr><td>Du lịch biển, nghỉ dưỡng, mạo hiểm</td><td>Biển Mỹ Khê, bán đảo Sơn Trà</td></tr>
<tr><td>Kết nối tuyến du lịch biển</td><td>Phát triển các bến thủy nội địa</td></tr>
<tr><td>Du lịch cộng đồng</td><td>Thọ Quang – Mân Thái</td></tr>
</tbody>
</table>
<h2>Không thu vé vào chùa</h2>
<p>Theo cẩm nang <a href="https://danangstay.com.vn/vi/diem-check-in-da-nang/">điểm check-in Đà Nẵng của DanangStay</a>, chùa Linh Ứng nằm trong nhóm điểm tham quan không thu vé, cùng với cầu Rồng, biển Mỹ Khê, Công viên Biển Đông và đường Hoàng Sa. Khi viếng chùa Linh Ứng gần Sun Saphia Residence, khách nên mặc trang phục kín đáo, giữ trật tự nơi thờ tự.</p>
<!--hh-img:img/sun-saphia/sun-saphia-cdt-hoang-hon-bien-tren-cao.jpg|Chùa Linh Ứng gần Sun Saphia Residence – từ khu biển Sơn Thủy đi dọc trục biển lên bán đảo Sơn Trà (phối cảnh chủ đầu tư)-->
<h2>Đi chùa Linh Ứng từ khu Sơn Thủy</h2>
<p>Từ Sơn Thủy, khách đi dọc trục biển lên phía bắc rồi theo đường lên bán đảo Sơn Trà; hướng đi chi tiết có trong bài <a href="/sun-saphia-residence-di-son-tra/">Sun Saphia Residence đi Sơn Trà</a>. Nên đi buổi sáng khi trời mát và đường vắng.</p>
<p>Đà Nẵng còn một chùa Linh Ứng khác ngay trong danh thắng Ngũ Hành Sơn, gần khu Sơn Thủy hơn – xem bài <a href="/danh-thang-ngu-hanh-son-gan-sun-saphia-residence/">danh thắng Ngũ Hành Sơn gần Sun Saphia Residence</a> và <a href="/le-hoi-quan-the-am-gan-sun-saphia-residence/">lễ hội Quán Thế Âm gần Sun Saphia Residence</a>. Khách có thể ghép hai điểm này thành một ngày du lịch tâm linh.</p>
<h2>Gợi ý cho chủ căn về chùa Linh Ứng gần Sun Saphia Residence</h2>
<ul>
<li>Ghi lưu ý trang phục, giờ đi hợp lý vào sổ tay căn hộ.</li>
<li>Gợi ý ghép lịch trình chùa Linh Ứng gần Sun Saphia Residence với làng chài Mân Thái hoặc các bãi biển trên Sơn Trà.</li>
<li>Dịp lễ, Tết chùa thường đông, nên nhắc khách đi sớm.</li>
</ul>
<h2>Hỏi nhanh về chùa Linh Ứng gần Sun Saphia Residence</h2>
<p><strong>Chùa Linh Ứng gần Sun Saphia Residence có thu vé không?</strong> Theo cẩm nang DanangStay, chùa nằm trong nhóm điểm không thu vé.</p>
<p><strong>Tượng Quán Thế Âm ở chùa Linh Ứng cao bao nhiêu?</strong> 67m, theo Tuổi Trẻ.</p>
<p><strong>Nên đi chùa Linh Ứng gần Sun Saphia Residence lúc nào?</strong> Buổi sáng sớm, tránh nắng gắt và giờ đông khách.</p>
<h2>Ghép lịch trình nửa ngày trên Sơn Trà</h2><p>Một buổi sáng có thể bắt đầu bằng viếng chùa Linh Ứng gần Sun Saphia Residence, sau đó xuống làng chài Mân Thái ăn hải sản, rồi về lại khu biển Sơn Thủy nghỉ trưa. Lịch trình này hợp với gia đình có người lớn tuổi, vì quãng đường không quá dài và có nhiều điểm dừng. Trên đường, khách đi qua bờ biển Mỹ Khê – nơi Tuổi Trẻ nhắc là điểm nhấn của mô hình du lịch biển, nghỉ dưỡng của Sơn Trà.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Hiệp thấy chùa Linh Ứng gần Sun Saphia Residence là điểm "phải đi" trong lịch trình của khách gia đình và khách lớn tuổi. Việc thành phố định hướng Sơn Trà thành khu du lịch quốc gia với điểm nhấn tâm linh giúp khu vực ven biển phía đông có thêm sức hút lâu dài. Bài chỉ nói về tiện ích quanh khu vực, không phải cam kết về giá thuê hay doanh thu.</p>
<p>Cần tư vấn căn hộ ven biển tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: Tuổi Trẻ 12/4/2025 (định hướng du lịch Sơn Trà, tượng Quán Thế Âm 67m); cẩm nang DanangStay (điểm không thu vé).</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Chùa Linh Ứng gần Sun Saphia Residence: tượng 67m',
			'desc'      => 'Chùa Linh Ứng gần Sun Saphia Residence: tượng Quán Thế Âm 67m trên bán đảo Sơn Trà, điểm nhấn du lịch tâm linh Đà Nẵng, không thu vé. Xem cách đi.',
			'points'    => array(
				'Chùa Linh Ứng Bãi Bụt có tượng Quán Thế Âm cao 67m (Tuổi Trẻ)',
				'Chùa Linh Ứng là điểm nhấn mô hình du lịch tâm linh của Sơn Trà',
				'Chùa nằm trong nhóm điểm tham quan không thu vé (DanangStay)',
			),
			'faq'       => array(
				array( 'Chùa Linh Ứng Sơn Trà có thu vé không?', 'Theo cẩm nang DanangStay, chùa Linh Ứng nằm trong nhóm điểm tham quan không thu vé.' ),
				array( 'Tượng Quán Thế Âm ở chùa Linh Ứng cao bao nhiêu?', 'Tượng Bồ Tát Quán Thế Âm cao 67m.' ),
				array( 'Đà Nẵng có mấy chùa Linh Ứng?', 'Ngoài chùa Linh Ứng Bãi Bụt trên Sơn Trà, còn chùa Linh Ứng trong danh thắng Ngũ Hành Sơn và ở Bà Nà.' ),
			),
		),
		'sources'  => array(
			'https://tuoitre.vn/chua-linh-ung-noi-co-tuong-bo-tat-quan-the-am-cao-67m-se-la-diem-nhan-du-lich-tam-linh-2025041209510714.htm',
			'https://danangstay.com.vn/vi/diem-check-in-da-nang/',
		),
	);

	/* ---------------- dự kiến 19/12 18:30 – Khách Singapore ---------------- */
	$posts[] = array(
		'slug'     => 'khach-singapore-thue-sun-saphia-residence',
		'title'    => 'Khách Singapore thuê Sun Saphia Residence: Vietnam Airlines bay thẳng Đà Nẵng – Singapore mỗi ngày từ 17/11/2026',
		'excerpt'  => 'Khách Singapore thuê Sun Saphia Residence: từ 17/11/2026 Vietnam Airlines khai thác đường bay thẳng Đà Nẵng – Singapore mỗi ngày bằng Airbus A321, thời gian bay khoảng ba giờ.',
		'keyword'  => 'khách Singapore thuê Sun Saphia Residence',
		'keywords_extra' => array( 'đường bay Đà Nẵng Singapore', 'khách Singapore đến Đà Nẵng', 'Vietnam Airlines Đà Nẵng Singapore' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2099-01-01 00:00', // NHÁP – dự kiến 2026-12-19 18:30, chờ anh Hiệp trả lời "đăng".
		'category' => 'Đầu tư cho thuê',
		'tags'     => array( 'Sun Saphia Residence', 'Khách quốc tế', 'Cho thuê căn hộ' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-cdt-dem-tren-cao-bien.jpg',
		'image_alt' => 'Khách Singapore thuê Sun Saphia Residence – khu biển Sơn Thủy về đêm nhìn từ trên cao (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p>Câu chuyện <strong>khách Singapore thuê Sun Saphia Residence</strong> có thêm cơ sở từ ngày 17/11/2026: theo VnExpress, Vietnam Airlines chính thức khai thác đường bay thẳng Đà Nẵng – Singapore mỗi ngày một chuyến, bằng tàu bay Airbus A321, thời gian bay khoảng ba giờ.</p>
<!--hh-featured-->
<h2>Đường bay thẳng đưa khách Singapore đến gần Sun Saphia Residence</h2>
<p>Theo <a href="https://vnexpress.net/vietnam-airlines-mo-duong-bay-thang-da-nang-singapore-5136203.html">VnExpress</a>, chuyến bay xuất phát từ Đà Nẵng lúc 15h và từ Singapore lúc 19h45 (giờ địa phương). Sau khi có đường bay này, tổng tần suất giữa Việt Nam và Singapore của hãng đạt 42 chuyến khứ hồi mỗi tuần. Theo Tuổi Trẻ, chuyến khai trương chở 169 khách, tỷ lệ lấp đầy gần 92%.</p>
<table>
<thead><tr><th>Đường bay Đà Nẵng – Singapore (Vietnam Airlines)</th><th>Thông tin</th></tr></thead>
<tbody>
<tr><td>Ngày khai thác</td><td>17/11/2026</td></tr>
<tr><td>Tần suất</td><td>Mỗi ngày một chuyến</td></tr>
<tr><td>Tàu bay</td><td>Airbus A321, bay khoảng ba giờ</td></tr>
<tr><td>Giờ cất cánh</td><td>Đà Nẵng 15h; Singapore 19h45 (giờ địa phương)</td></tr>
<tr><td>Chuyến khai trương</td><td>169 khách, lấp đầy gần 92% (Tuổi Trẻ)</td></tr>
</tbody>
</table>
<p>Với chuyến từ Singapore cất cánh 19h45, khách thường đến Đà Nẵng vào buổi tối. Đây là chi tiết nhỏ nhưng quan trọng khi tính đến khách Singapore thuê Sun Saphia Residence: chủ căn cần sẵn sàng nhận phòng muộn.</p>
<h2>Khách Singapore thuê Sun Saphia Residence: đặc điểm cần biết</h2>
<p>Khách Singapore quen với tiêu chuẩn dịch vụ cao, thường đặt chỗ qua các nền tảng quốc tế và giao tiếp tốt bằng tiếng Anh. Một chuyến bay khoảng ba giờ phù hợp với kỳ nghỉ cuối tuần dài hoặc nghỉ lễ ngắn. Nhóm người làm việc dài hạn tại Đà Nẵng cũng là khách thuê tiềm năng – xem bài <a href="/chuyen-gia-nuoc-ngoai-thue-sun-saphia-residence/">chuyên gia nước ngoài thuê Sun Saphia Residence</a>.</p>
<!--hh-img:img/sun-saphia/sun-saphia-cdt-khoi-de-pho-bien.jpg|Khách Singapore thuê Sun Saphia Residence – khối đế phố biển và tiện ích dịch vụ của dự án (phối cảnh chủ đầu tư)-->
<h2>Chuẩn bị gì cho khách Singapore thuê Sun Saphia Residence</h2>
<ul>
<li><strong>Nhận phòng muộn:</strong> chuyến từ Singapore cất cánh 19h45, nên có quy trình nhận phòng buổi tối rõ ràng.</li>
<li><strong>Đi lại từ sân bay:</strong> ghi sẵn cách về khu biển – xem bài <a href="/sun-saphia-residence-di-san-bay/">Sun Saphia Residence đi sân bay</a>.</li>
<li><strong>Thông tin tiếng Anh:</strong> sổ tay, hướng dẫn thiết bị, danh sách quán ăn quanh khu vực.</li>
<li><strong>Khai báo lưu trú:</strong> thực hiện đúng quy định cho khách nước ngoài.</li>
</ul>
<h2>Một mảnh ghép trong bức tranh đường bay châu Á</h2>
<p>Đường bay Singapore nằm trong làn sóng mở đường bay quốc tế đến Đà Nẵng năm 2026, cùng với Bangkok và Osaka. Hiệp đã viết về <a href="/duong-bay-bangkok-va-sun-saphia-residence/">đường bay Bangkok và Sun Saphia Residence</a>. Khi nhiều đường bay thẳng cùng mở, khách Singapore thuê Sun Saphia Residence chỉ là một trong nhiều nguồn khách giúp giảm phụ thuộc vào một thị trường.</p>
<h2>Hỏi nhanh về khách Singapore thuê Sun Saphia Residence</h2>
<p><strong>Có đường bay thẳng Đà Nẵng – Singapore không?</strong> Có. Từ 17/11/2026 Vietnam Airlines bay mỗi ngày một chuyến, theo VnExpress.</p>
<p><strong>Bay từ Singapore đến Đà Nẵng mất bao lâu?</strong> Khoảng ba giờ, bằng Airbus A321.</p>
<p><strong>Khách Singapore thuê Sun Saphia Residence cần lưu ý gì?</strong> Chuẩn bị nhận phòng buổi tối, thông tin tiếng Anh rõ ràng và khai báo lưu trú đúng quy định.</p>
<p>Một điểm cộng khác là giờ bay thuận: chuyến từ Đà Nẵng cất cánh 15h, nên khách có thể trả phòng buổi trưa, ăn trưa rồi ra sân bay mà không phải dậy sớm. Khi tính phương án khách Singapore thuê Sun Saphia Residence, chủ căn nên để giờ trả phòng hợp với lịch bay này để tăng đánh giá tốt từ khách.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Hiệp thấy đường bay mỗi ngày là tín hiệu tốt hơn nhiều so với các đường bay vài chuyến mỗi tuần, vì khách có thể đi linh hoạt. Tuy vậy, khách Singapore thuê Sun Saphia Residence vẫn là kịch bản cho giai đoạn sau bàn giao; dự án đang xây dựng, và số liệu chỉ để tham khảo, không phải cam kết về công suất hay doanh thu.</p>
<p>Cần tư vấn căn hộ ven biển tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: VnExpress (Vietnam Airlines mở đường bay thẳng Đà Nẵng – Singapore); Tuổi Trẻ (chuyến khai trương 17/11/2026). Lịch bay có thể thay đổi, nên kiểm tra với hãng.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Khách Singapore thuê Sun Saphia Residence: bay thẳng 3 giờ',
			'desc'      => 'Khách Singapore thuê Sun Saphia Residence: Vietnam Airlines bay thẳng Đà Nẵng – Singapore mỗi ngày từ 17/11/2026, khoảng ba giờ. Chủ căn chuẩn bị gì?',
			'points'    => array(
				'Từ 17/11/2026 Vietnam Airlines bay thẳng Đà Nẵng – Singapore mỗi ngày (VnExpress)',
				'Airbus A321, thời gian bay khoảng ba giờ; từ Singapore cất cánh 19h45',
				'Chuyến khai trương 169 khách, lấp đầy gần 92% (Tuổi Trẻ)',
			),
			'faq'       => array(
				array( 'Đường bay Đà Nẵng – Singapore khai thác khi nào?', 'Vietnam Airlines khai thác từ 17/11/2026, mỗi ngày một chuyến.' ),
				array( 'Bay Singapore – Đà Nẵng mất bao lâu?', 'Khoảng ba giờ, bằng tàu bay Airbus A321.' ),
				array( 'Chủ căn cần chuẩn bị gì cho khách Singapore?', 'Quy trình nhận phòng buổi tối, thông tin tiếng Anh, hướng dẫn đi lại từ sân bay và khai báo lưu trú đúng quy định.' ),
			),
		),
		'sources'  => array(
			'https://vnexpress.net/vietnam-airlines-mo-duong-bay-thang-da-nang-singapore-5136203.html',
			'https://news.tuoitre.vn/vietnam-airlines-launches-da-nangsingapore-route-103261118134049707.htm',
		),
	);

	return $posts;
}
