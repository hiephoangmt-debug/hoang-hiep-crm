<?php
/**
 * Bài tin lẻ cho mục Tự đăng bài (không nạp trong plugin – xuất bằng scripts/xuat-bai-tu-dong.php vào wordpress/tu-dong/).
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'hh_news_posts', 'hh_posts_tu_dong_le' );
function hh_posts_tu_dong_le( $posts ) {
	$saphia = '<a href="/du-an/sun-saphia-residence/">Sun Saphia Residence</a>';
	$cta    = '<p>Cần bảng giá, mặt bằng ' . $saphia . ' hoặc so sánh căn hộ, đất nền dọc trục Đà Nẵng – Chu Lai, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>';

	/* ---------------- 19/10 – Cao tốc nội thị Đà Nẵng – Chu Lai ---------------- */
	$posts[] = array(
		'slug'     => 'cao-toc-noi-thi-da-nang-chu-lai-huong-tuyen',
		'old_slug' => array( 'cao-toc-noi-thi-da-nang-chu-lai-huong-tuyen-tien-do' ),
		'title'    => 'Cao tốc nội thị Đà Nẵng – Chu Lai gần 90 km: hướng tuyến, quy mô, tiến độ và tác động tới Sun Saphia Residence',
		'excerpt'  => 'Cao tốc nội thị Đà Nẵng – Chu Lai dài gần 90 km, tốc độ 80 km/h, đi từ nút Hồ Xuân Hương theo Lê Văn Hiến về sân bay Chu Lai. Hướng tuyến, vốn 15.000 – 30.800 tỷ, tiến độ và bất động sản hưởng lợi.',
		'keyword'  => 'cao tốc nội thị Đà Nẵng',
		'keywords_extra' => array( 'Sun Saphia Residence', 'cao tốc nội thị Đà Nẵng', 'đường Lê Văn Hiến mở rộng', 'hạ tầng Đà Nẵng 2026' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-10-19 15:00',
		'rev'      => 5, // 22/10: thêm phần mặt cắt, quỹ đất; 15/11: chuẩn SEO 100/100; 08/12: mốc mặt bằng, khởi công 3/2027.
		'category' => 'Thị trường',
		'tags'     => array( 'Hạ tầng Đà Nẵng', 'Cao tốc nội thị', 'Sun Saphia Residence' ),
		'image'    => 'plugin:img/tin-tuc/cao-toc-noi-thi-da-nang-chu-lai.jpg',
		'image_alt' => 'Sơ đồ minh hoạ hướng tuyến cao tốc nội thị Đà Nẵng – Chu Lai',
		'content'  => <<<HTML
<p><strong>Cao tốc nội thị Đà Nẵng – Chu Lai</strong> là tuyến đường đô thị tốc độ cao dài gần 90 km, nối trung tâm thành phố (nút giao Hồ Xuân Hương – cầu Tiên Sơn) với sân bay Chu Lai. Tuyến đi theo đường Lê Văn Hiến qua Ngũ Hành Sơn – cách khu biển Sơn Thủy, nơi Sun Group ra mắt {$saphia}, chỉ vài phút chạy xe. Dưới đây là thông tin đã được báo chí công bố và những điểm còn chờ phê duyệt.</p>
<!--hh-featured-->
<h2>Hướng tuyến cao tốc nội thị Đà Nẵng – Chu Lai</h2>
<table>
<thead><tr><th>Đoạn</th><th>Hướng tuyến</th><th>Chiều dài</th></tr></thead>
<tbody>
<tr><td>Đoạn 1</td><td>Từ nút Hồ Xuân Hương theo đường Lê Văn Hiến hiện trạng (khoảng 9,5 km trùng tuyến) đến nút Phạm Như Xương; từ đây mở tuyến mới phía Tây sông Trường Giang đến nút Bình Sa, nối ĐT 619</td><td>Khoảng 46,9 km</td></tr>
<tr><td>Đoạn 2</td><td>Bám ĐT 619 (đường ven biển 129) hiện trạng, nâng cấp thành đường đô thị tốc độ cao về sân bay Chu Lai</td><td>Khoảng 41,8 km</td></tr>
</tbody>
</table>
<p>Tuyến đi qua 17 xã, phường; tốc độ thiết kế dự kiến <strong>80 km/h</strong>; Ban Quản lý các dự án đầu tư cơ sở hạ tầng ưu tiên thành phố được giao làm chủ đầu tư (Thanh Niên, Tiền Phong, Pháp Luật TP.HCM, 3 – 5/2026).</p>
<!--hh-img:img/sun-saphia/sun-saphia-so-do-vi-tri.jpg|Sơ đồ vị trí Sun Saphia Residence – biển Sơn Thủy, đường Trường Sa (Hoàng Hiệp vẽ minh hoạ)-->
<h2>Quy mô và vốn đầu tư</h2>
<ul>
<li><strong>Giai đoạn đầu</strong>: thông tuyến 4 – 6 làn xe; khi lưu lượng lớn sẽ đầu tư đồng bộ toàn mặt cắt.</li>
<li>Theo Sở Xây dựng Đà Nẵng: nếu giải tỏa đủ <strong>mặt cắt 138 m</strong> và làm trước mỗi bên 3 làn, vốn gần <strong>15.000 tỷ đồng</strong>; nếu thu hồi thêm 100 m hai bên để khai thác quỹ đất, tổng mức đầu tư hơn <strong>30.800 tỷ đồng</strong>.</li>
<li>Thành phố cân nhắc hai hình thức: đầu tư công hoặc hợp tác công tư (PPP).</li>
</ul>
<p>Một số trang cộng đồng đang chia sẻ phương án chi tiết hơn cho cao tốc nội thị Đà Nẵng: đoạn Hồ Xuân Hương – Phạm Như Xương giữ mặt cắt hiện trạng 48 m (đường chính 4 làn, đường gom mỗi bên 2 làn, dành dải giữa cho đường sắt đô thị), đoạn Phạm Như Xương – cầu Diêm Trà (xã Tam Anh) mặt cắt 138 m với 8 – 10 làn cao tốc, đoạn cầu Diêm Trà – sân bay Chu Lai 66 – 75 m, toàn tuyến 17 nút giao.</p>
<p>Đến ngày đăng bài, Hoàng Hiệp chưa thấy văn bản chính thức công bố các số liệu này – xem như thông tin tham khảo.</p>
<!--hh-img:img/sun-saphia/sun-saphia-ban-do-ket-noi.jpg|Bản đồ kết nối Sun Saphia Residence với trung tâm Đà Nẵng, sân bay, Hội An (tài liệu chủ đầu tư)-->
<h2>Tiến độ dự kiến cao tốc nội thị Đà Nẵng</h2>
<ul>
<li>Lộ trình đề xuất: phê duyệt báo cáo tiền khả thi 9/2026, báo cáo khả thi 2/2027, khởi công 10/2027, hoàn thành 2031.</li>
<li>Chủ tịch UBND thành phố cho rằng mốc 2031 là quá chậm và yêu cầu tính phương án rút ngắn thi công còn 1 – 2 năm (5/2026).</li>
<li>Dự án đi song song với tuyến đường sắt đô thị nối sân bay Đà Nẵng về phía Nam.</li>
</ul>
<h2>Cập nhật 12/2026: chốt mốc mặt bằng và khởi công cao tốc nội thị Đà Nẵng</h2>
<p>Theo <a href="https://viettimes.vn/da-nang-chot-moc-ban-giao-mat-bang-dot-dau-tuyen-duong-noi-trung-tam-thanh-pho-den-chu-lai-post208850.html" target="_blank" rel="noopener">Viettimes</a>, thành phố đã chốt lộ trình cho tuyến dài khoảng 87,6 km (từ nút giao Hồ Xuân Hương đến sân bay Chu Lai, kèm nhánh nối Nam Kỳ Khởi Nghĩa khoảng 4,3 km), tổng mức đầu tư khoảng 15.000 tỷ đồng: bàn giao mặt bằng chia 4 đợt, đợt đầu trước ngày 25/3/2027; khởi công trước ngày 29/3/2027 – sớm hơn mốc 10/2027 đề xuất trước đây; đưa toàn tuyến vào vận hành trước ngày 30/6/2030. Sở Tài chính và Ban Quản lý các dự án đầu tư cơ sở hạ tầng ưu tiên được giao hoàn thiện hồ sơ 7 khu tái định cư phục vụ dự án (chưa công bố vị trí cụ thể).</p>
<p>Với người mua dọc cao tốc nội thị Đà Nẵng, mốc khởi công sớm hơn khoảng nửa năm nghĩa là giai đoạn giải tỏa, tái định cư sẽ diễn ra ngay trong năm 2027 – nên kiểm tra kỹ thửa đất có nằm trong phạm vi thu hồi hoặc khu tái định cư dự kiến hay không trước khi xuống tiền.</p>
<h2>Bất động sản nào hưởng lợi?</h2>
<p><strong>Căn hộ ven biển Ngũ Hành Sơn</strong>: Lê Văn Hiến là trục song song đường biển Trường Sa. Khi tuyến hoàn thành, cư dân và khách thuê ở khu Sơn Thủy – Non Nước đi nhanh về Hội An, Tam Kỳ, Chu Lai, trong khi vẫn gần trung tâm. Đây là lợi thế cộng thêm cho các dự án mới như {$saphia} (30 tầng, 782 căn, bàn giao dự kiến 11/2028), bên cạnh dự án mở rộng đường ven biển Võ Nguyên Giáp – Trường Sa.</p>
<p><strong>Đất nền phía Nam</strong>: các khu đô thị dọc trục như <a href="/du-an/khu-do-thi-1a-1b-dien-ngoc/">Khu đô thị 1A 1B Điện Ngọc</a>, <a href="/du-an/nam-hoi-an-city/">Nam Hội An City</a> và <a href="/du-an/vinh-an-hoa-city/">Vịnh An Hòa City</a> cạnh sân bay Chu Lai được rút ngắn thời gian về trung tâm Đà Nẵng.</p>
<h2>Cập nhật 22/10: hai mặt cắt điển hình và quỹ đất dọc tuyến</h2>
<p>Bản đồ mô phỏng mới chia sẻ trên mạng xã hội cho thấy cao tốc nội thị Đà Nẵng có hai dạng mặt cắt: đoạn mở mới qua cánh đồng phía Tây sông Trường Giang đo khoảng <strong>138 m</strong> (khớp phương án giải tỏa 138 m của Sở Xây dựng), đoạn bám ĐT 619 đo khoảng <strong>170 m</strong> – phù hợp chủ trương mở rộng nền đường hai bên để dự trữ đất, làm đường gom và dải cây xanh cách ly.</p>
<p>Bản đồ cũng khoanh nhiều khu đất dọc sông Trường Giang, từ Thăng An đến gần Tam Hải, tương ứng định hướng khai thác quỹ đất và khu TOD mà thành phố đã nêu. Chi tiết: <a href="/mat-cat-cao-toc-noi-thi-da-nang-quy-dat-tod/">mặt cắt và quỹ đất dọc cao tốc nội thị</a>.</p>
<h2>Vì sao cao tốc nội thị Đà Nẵng quan trọng với thị trường?</h2>
<p>Hiện nay, từ trung tâm Đà Nẵng về Tam Kỳ, Chu Lai chủ yếu đi theo Quốc lộ 1 hoặc đường ven biển, qua nhiều đoạn đông dân cư. Cao tốc nội thị Đà Nẵng được thiết kế 80 km/h, ít giao cắt đồng mức, nên khi hoàn thành sẽ biến vùng ven biển phía Nam thành "ngoại ô" của trung tâm thay vì một khu vực tách biệt. Với bất động sản, khoảng cách tính bằng phút quan trọng hơn khoảng cách tính bằng km: nơi nào về trung tâm nhanh hơn thì nhu cầu ở thật, cho thuê và du lịch thường tăng theo.</p>
<p>Tuy vậy, Hoàng Hiệp lưu ý ba điểm khi đọc tin về cao tốc nội thị Đà Nẵng: (1) dự án mới ở bước chuẩn bị đầu tư, chưa có quyết định đầu tư; (2) hình thức đầu tư công hay PPP sẽ quyết định tốc độ thi công; (3) lợi ích tập trung ở nút giao và khu đô thị có đường kết nối ra tuyến, không phải mọi lô đất "gần cao tốc" đều hưởng lợi như nhau.</p>
<h2>Lưu ý khi mua dọc cao tốc nội thị Đà Nẵng</h2>
<ul>
<li>Dự án đang ở giai đoạn chuẩn bị đầu tư; hướng tuyến và mặt cắt có thể điều chỉnh khi phê duyệt.</li>
<li>Đất nằm trong phạm vi 138 m (và có thể thêm 100 m hai bên) có nguy cơ bị thu hồi – cần kiểm tra quy hoạch trước khi đặt cọc.</li>
<li>Cẩn thận tin rao "sát cao tốc" dùng để đẩy giá khi chưa có quyết định đầu tư.</li>
</ul>
<p>Thông tin chính thức về cao tốc nội thị Đà Nẵng được <a href="https://tuoitre.vn/cao-toc-noi-thi-tu-trung-tam-da-nang-den-chu-lai-se-di-qua-17-xa-phuong-20260506190504808.htm">Tuổi Trẻ</a> và <a href="https://thanhnien.vn/cao-toc-noi-thi-dai-90-km-ma-da-nang-sap-dau-tu-co-gi-dac-biet-185260313105559431.htm">Thanh Niên</a> đăng tải; Hoàng Hiệp sẽ cập nhật khi báo cáo nghiên cứu khả thi được phê duyệt.</p>
<p>Xem thêm: <a href="/gia-dat-ven-bien-da-nang-vo-nguyen-giap-hoang-sa/">giá đất ven biển Đà Nẵng</a>, <a href="/duong-tranh-nam-hai-van-6-lan-lien-chieu/">đường tránh Nam Hải Vân 6 làn</a>.</p>
{$cta}
HTML
		,
		'seo'      => array(
			'seo_title' => 'Cao tốc nội thị Đà Nẵng 90 km: hướng tuyến, vốn, tiến độ',
			'desc'      => 'Cao tốc nội thị Đà Nẵng – Chu Lai gần 90 km, 80 km/h, vốn 15.000 – 30.800 tỷ: hướng tuyến qua Lê Văn Hiến, tiến độ và bất động sản hưởng lợi.',
			'points'    => array(
				'Cao tốc nội thị Đà Nẵng dài gần 90 km, tốc độ thiết kế 80 km/h, giai đoạn đầu 4 – 6 làn',
				'Vốn gần 15.000 tỷ (mặt cắt 138 m) đến hơn 30.800 tỷ nếu thu hồi thêm quỹ đất',
				'Dự kiến khởi công 10/2027; thành phố yêu cầu rút ngắn tiến độ',
			),
			'faq'       => array(
				array( 'Cao tốc nội thị Đà Nẵng – Chu Lai dài bao nhiêu km?', 'Gần 90 km: đoạn 1 khoảng 46,9 km từ nút Hồ Xuân Hương theo Lê Văn Hiến đến nút Bình Sa; đoạn 2 khoảng 41,8 km bám ĐT 619 về sân bay Chu Lai.' ),
				array( 'Khi nào khởi công cao tốc nội thị Đà Nẵng?', 'Theo lộ trình đề xuất (5/2026), dự kiến khởi công 10/2027 và hoàn thành 2031; thành phố đang yêu cầu rút ngắn tiến độ.' ),
				array( 'Cao tốc nội thị Đà Nẵng đầu tư theo hình thức nào?', 'Thành phố đang cân nhắc hai phương án: đầu tư công hoặc hợp tác công tư (PPP); tổng mức từ gần 15.000 tỷ đến hơn 30.800 tỷ đồng tùy phạm vi thu hồi đất.' ),
				array( 'Cao tốc nội thị có đi qua Sun Saphia Residence không?', 'Tuyến đi theo đường Lê Văn Hiến, song song đường biển Trường Sa; Sun Saphia Residence ở khu biển Sơn Thủy gần đầu tuyến, nên kết nối về phía Nam thuận tiện hơn.' ),
			),
		),
		'sources'  => array(
			'https://thanhnien.vn/cao-toc-noi-thi-dai-90-km-ma-da-nang-sap-dau-tu-co-gi-dac-biet-185260313105559431.htm',
			'https://tienphong.vn/tuyen-cao-toc-noi-thi-4-6-lan-xe-ket-noi-trung-tam-da-nang-den-chu-lai-chay-qua-nhung-khu-vuc-nao-post1827072.tpo',
			'https://plo.vn/cao-toc-noi-thanh-da-nang-co-van-toc-thiet-ke-80-kmgio-post908251.html',
			'https://tuoitre.vn/cao-toc-noi-thi-tu-trung-tam-da-nang-den-chu-lai-se-di-qua-17-xa-phuong-20260506190504808.htm',
			'https://cafef.vn/cao-toc-noi-thi-da-nang-du-kien-moc-2031-chu-tich-thanh-pho-noi-thang-qua-cham-18826050618550502.chn',
		),
	);

	/* ---------------- 22/10 – Mặt cắt, quỹ đất cao tốc nội thị ---------------- */
	$posts[] = array(
		'slug'     => 'mat-cat-cao-toc-noi-thi-da-nang-quy-dat-tod',
		'old_slug' => array( 'mat-cat-cao-toc-noi-thi-da-nang-chu-lai-quy-dat-tod' ),
		'title'    => 'Mặt cắt cao tốc nội thị Đà Nẵng – Chu Lai: đoạn 138 m, đoạn khoảng 170 m và quỹ đất dọc sông Trường Giang',
		'excerpt'  => 'Hai mặt cắt điển hình cao tốc nội thị Đà Nẵng – Chu Lai: tuyến mới phía Tây sông Trường Giang giải tỏa 138 m, đoạn bám ĐT 619 mở rộng hai bên. Quỹ đất, khu TOD và lưu ý khi mua đất dọc tuyến.',
		'keyword'  => 'mặt cắt cao tốc nội thị',
		'keywords_extra' => array( 'cao tốc nội thị Đà Nẵng Chu Lai', 'quỹ đất cao tốc nội thị', 'TOD Đà Nẵng', 'đất dọc sông Trường Giang' ),
		'project'  => 'vinh-an-hoa-city',
		'schedule' => '2026-10-22 11:00',
		'rev'      => 2, // 15/11: chuẩn SEO 100/100.
		'category' => 'Thị trường',
		'tags'     => array( 'Hạ tầng Đà Nẵng', 'Cao tốc nội thị' ),
		'image'    => 'plugin:img/tin-tuc/cao-toc-noi-thi-mat-cat-quy-dat.jpg',
		'image_alt' => 'Sơ đồ hai mặt cắt cao tốc nội thị Đà Nẵng – Chu Lai: 138 m và đoạn bám ĐT 619',
		'content'  => <<<HTML
<p><strong>Mặt cắt cao tốc nội thị</strong> Đà Nẵng – Chu Lai là câu hỏi tiếp theo sau hướng tuyến: đường rộng bao nhiêu và đất hai bên sẽ ra sao. Một bản đồ mô phỏng vừa được chia sẻ trên mạng xã hội cho thấy hai mặt cắt điển hình và các khu đất được khoanh dọc tuyến. Hoàng Hiệp đối chiếu với thông tin chính thức đã công bố để tách phần chắc chắn và phần còn là mô phỏng.</p>
<!--hh-featured-->
<h2>Mặt cắt cao tốc nội thị đoạn mở mới phía Tây sông Trường Giang – 138 m</h2>
<p>Đoạn 1 (khoảng 46,9 km) đi theo đường Lê Văn Hiến đến nút Phạm Như Xương, rồi mở tuyến mới về phía Tây sông Trường Giang đến nút Bình Sa. Theo Sở Xây dựng Đà Nẵng, phương án giai đoạn 1 <strong>giải tỏa đủ 138 m mặt cắt ngang</strong>, làm trước mặt đường mỗi bên 3 làn, vốn gần 15.000 tỷ đồng. Trên bản đồ mô phỏng, khoảng cách giữa hai mép tuyến qua cánh đồng đo được 138,1 m – khớp với con số này.</p>
<p>Một mặt cắt cao tốc nội thị rộng 138 m không có nghĩa toàn bộ là mặt đường. Theo cách bố trí phổ biến của đường đô thị tốc độ cao, bề rộng này thường gồm phần xe chạy chính ở giữa, dải phân cách, đường gom hai bên phục vụ dân cư, vỉa hè, dải cây xanh và hành lang kỹ thuật. Giai đoạn đầu chỉ làm mỗi bên 3 làn; phần còn lại giữ làm quỹ đất để mở rộng khi lưu lượng tăng.</p>
<h2>Mặt cắt cao tốc nội thị đoạn bám ĐT 619 – mở rộng hai bên</h2>
<p>Đoạn 2 (khoảng 41,8 km) bám ĐT 619 (đường ven biển 129) hiện trạng. Phương án đã công bố: <strong>mở rộng nền đường hai bên để dự trữ quỹ đất</strong> cho nâng cấp sau này, bố trí đường gom và dải cây xanh cách ly. Trên bản đồ mô phỏng, phạm vi đoạn qua vùng cát ven biển đo khoảng 170 m. Con số này là đo trên hình mô phỏng, chưa phải mặt cắt cao tốc nội thị theo thiết kế chính thức.</p>
<table>
<thead><tr><th></th><th>Đoạn mở mới</th><th>Đoạn bám ĐT 619</th></tr></thead>
<tbody>
<tr><td>Chiều dài</td><td>Khoảng 46,9 km</td><td>Khoảng 41,8 km</td></tr>
<tr><td>Mặt cắt</td><td>138 m (phương án Sở Xây dựng)</td><td>Mở rộng hai bên; khoảng 170 m trên bản đồ mô phỏng</td></tr>
<tr><td>Địa hình</td><td>Cánh đồng, khu dân cư phía Tây sông Trường Giang</td><td>Vùng cát ven biển, đường hiện hữu</td></tr>
</tbody>
</table>
<!--hh-img:img/sun-saphia/sun-saphia-ban-do-ket-noi.jpg|Bản đồ kết nối khu biển Sơn Thủy về phía Nam – nơi bắt đầu mặt cắt cao tốc nội thị theo đường Lê Văn Hiến (tài liệu chủ đầu tư)-->
<h2>Quỹ đất và khu TOD dọc tuyến</h2>
<ul>
<li>Phương án hoàn chỉnh: hai bên vệt tuyến <strong>thu hồi thêm 100 m</strong> chiều ngang, đền bù sạch – tổng mức đầu tư hơn <strong>30.800 tỷ đồng</strong>.</li>
<li>Lãnh đạo thành phố kỳ vọng giá trị khai thác quỹ đất dọc tuyến có thể vượt tổng mức đầu tư; các khu TOD (đô thị quanh nút giao thông) sẽ tính theo địa hình và dân cư hiện trạng.</li>
<li>Bản đồ mô phỏng khoanh nhiều khu đất dọc sông Trường Giang, quanh Thăng An, Bản Thạch đến gần Tam Hải – ranh giới cụ thể chưa có văn bản công bố.</li>
</ul>
<h2>Mặt cắt cao tốc nội thị ảnh hưởng thế nào tới giá đất?</h2>
<p>Với người mua, mặt cắt cao tốc nội thị quyết định ba điều: phần đất nào bị thu hồi, phần đất nào trở thành mặt tiền đường gom và phần đất nào nằm sau dải cây xanh cách ly. Lô đất mặt tiền đường gom gần nút giao thường có giá trị kinh doanh cao nhất; lô nằm sát tuyến chính nhưng không có lối ra đường gom thì chỉ hưởng lợi gián tiếp. Vì thế, trước khi so giá, anh chị nên hỏi rõ vị trí lô so với ranh mặt cắt chứ không chỉ khoảng cách tới tuyến.</p>
<h2>Người mua đất dọc tuyến cần lưu ý</h2>
<ol>
<li><strong>Đất trong phạm vi 138 m</strong> (và có thể thêm 100 m mỗi bên) có khả năng bị thu hồi theo giá bồi thường, không phải giá thị trường.</li>
<li>Đất nông nghiệp trong khu khoanh quỹ đất <strong>khó chuyển đổi</strong> khi Nhà nước đã định hướng khai thác.</li>
<li>Đất ở ngoài phạm vi thu hồi, gần nút giao mới là nhóm hưởng lợi rõ nhất khi tuyến hoàn thành.</li>
<li>Tin rao "sát cao tốc" khi dự án còn ở bước chuẩn bị đầu tư cần kiểm tra quy hoạch tại xã, phường trước khi đặt cọc.</li>
</ol>
<h2>Dự án hưởng lợi ở hai đầu tuyến</h2>
<p>Đầu phía Nam, <a href="/du-an/vinh-an-hoa-city/">Vịnh An Hòa City</a> ven vịnh An Hòa – sông Trường Giang, cạnh sân bay Chu Lai, và <a href="/du-an/nam-hoi-an-city/">Nam Hội An City</a> được rút ngắn đường về trung tâm. Đầu phía Bắc, tuyến bắt đầu từ Lê Văn Hiến – song song đường biển Trường Sa, gần dự án <a href="/du-an/sun-saphia-residence/">Sun Saphia Residence</a> tại khu biển Sơn Thủy.</p>
<p>Đọc thêm: <a href="/cao-toc-noi-thi-da-nang-chu-lai-huong-tuyen/">hướng tuyến, vốn và tiến độ cao tốc nội thị Đà Nẵng – Chu Lai</a>. Số liệu mặt cắt cao tốc nội thị 138 m theo phương án của Sở Xây dựng được <a href="https://tienphong.vn/tuyen-cao-toc-noi-thi-4-6-lan-xe-ket-noi-trung-tam-da-nang-den-chu-lai-chay-qua-nhung-khu-vuc-nao-post1827072.tpo">Tiền Phong</a> và <a href="https://tuoitre.vn/cao-toc-noi-thi-tu-trung-tam-da-nang-den-chu-lai-se-di-qua-17-xa-phuong-20260506190504808.htm">Tuổi Trẻ</a> đưa tin.</p>
<p>Cần kiểm tra một lô đất có nằm trong phạm vi tuyến hay không, hoặc tìm sản phẩm dọc trục Đà Nẵng – Chu Lai, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Mặt cắt cao tốc nội thị Đà Nẵng 138 m và quỹ đất dọc tuyến',
			'desc'      => 'Mặt cắt cao tốc nội thị Đà Nẵng – Chu Lai: tuyến mới 138 m phía Tây sông Trường Giang, đoạn ĐT 619 mở rộng hai bên. Quỹ đất, TOD, lưu ý mua đất.',
			'points'    => array(
				'Mặt cắt cao tốc nội thị đoạn mở mới phía Tây sông Trường Giang: giải tỏa 138 m (Sở Xây dựng Đà Nẵng)',
				'Đoạn bám ĐT 619: mở rộng hai bên dự trữ đất; khoảng 170 m trên bản đồ mô phỏng',
				'Thu hồi thêm 100 m mỗi bên để khai thác quỹ đất – tổng mức hơn 30.800 tỷ',
			),
			'faq'       => array(
				array( 'Mặt cắt cao tốc nội thị Đà Nẵng – Chu Lai rộng bao nhiêu mét?', 'Đoạn mở mới phía Tây sông Trường Giang theo phương án giải tỏa 138 m; đoạn bám ĐT 619 mở rộng hai bên, bản đồ mô phỏng đo khoảng 170 m – chưa phải thiết kế chính thức.' ),
				array( 'Đất hai bên cao tốc nội thị có bị thu hồi không?', 'Phương án hoàn chỉnh thu hồi thêm 100 m mỗi bên để khai thác quỹ đất; ranh giới cụ thể chờ quy hoạch và quyết định thu hồi chính thức.' ),
				array( 'Mặt cắt cao tốc nội thị đoạn Lê Văn Hiến rộng bao nhiêu?', 'Theo phương án đang được chia sẻ, đoạn Hồ Xuân Hương – Phạm Như Xương giữ mặt cắt hiện trạng khoảng 48 m; đây chưa phải số liệu từ văn bản phê duyệt.' ),
			),
		),
		'sources'  => array(
			'https://tienphong.vn/tuyen-cao-toc-noi-thi-4-6-lan-xe-ket-noi-trung-tam-da-nang-den-chu-lai-chay-qua-nhung-khu-vuc-nao-post1827072.tpo',
			'https://plo.vn/cao-toc-noi-thanh-da-nang-co-van-toc-thiet-ke-80-kmgio-post908251.html',
			'https://danviet.vn/da-nang-tinh-lam-cao-toc-noi-thi-gan-90-km-noi-thang-chu-lai-d1409821.html',
			'https://tuoitre.vn/cao-toc-noi-thi-tu-trung-tam-da-nang-den-chu-lai-se-di-qua-17-xa-phuong-20260506190504808.htm',
		),
	);

	/* ---------------- 22/10 – Cải tạo cảnh quan hai bờ sông Hàn ---------------- */
	$posts[] = array(
		'slug'     => 'cai-tao-canh-quan-hai-bo-song-han-29-ha',
		'title'    => 'Cải tạo cảnh quan hai bờ sông Hàn khoảng 29,22 ha: 5 phường, các khu vực dự kiến và căn hộ ven sông hưởng lợi',
		'excerpt'  => 'Dự án đầu tư, cải tạo cảnh quan hai bờ sông Hàn dự kiến khoảng 29,22 ha qua 5 phường Sơn Trà, An Hải, Hải Châu, Hòa Cường, Ngũ Hành Sơn: bến thủy, tuyến đi bộ, chiếu sáng. Các khu vực và tác động tới căn hộ ven sông.',
		'keyword'  => 'cảnh quan hai bờ sông Hàn',
		'keywords_extra' => array( 'cảnh quan hai bờ sông Hàn', 'căn hộ ven sông Hàn', 'bờ Đông sông Hàn', 'Capital Square Đà Nẵng' ),
		'project'  => 'capital-square-da-nang',
		'schedule' => '2026-10-22 10:30',
		'rev'      => 2, // 15/11: chuẩn SEO 100/100.
		'category' => 'Thị trường',
		'tags'     => array( 'Hạ tầng Đà Nẵng', 'Sông Hàn', 'Căn hộ ven sông Hàn' ),
		'image'    => 'plugin:img/tin-tuc/cai-tao-canh-quan-hai-bo-song-han.jpg',
		'image_alt' => 'Sơ đồ minh hoạ các khu vực dự kiến cải tạo cảnh quan hai bờ sông Hàn, từ cầu Thuận Phước đến cầu Tiên Sơn',
		'content'  => <<<HTML
<p>Dự án cải tạo <strong>cảnh quan hai bờ sông Hàn</strong> đang được Đà Nẵng chuẩn bị đầu tư. Theo thông tin đang được chia sẻ, phạm vi dự kiến khoảng <strong>292.194 m² (khoảng 29,22 ha)</strong>, trải trên 5 phường Sơn Trà, An Hải, Hải Châu, Hòa Cường và Ngũ Hành Sơn – từ khu cầu Thuận Phước đến cầu Tiên Sơn. Hoàng Hiệp tổng hợp các khu vực dự kiến, mục tiêu dự án và tác động tới nhà ở ven sông.</p>
<!--hh-featured-->
<h2>Dự án cảnh quan hai bờ sông Hàn làm gì?</h2>
<p>Mục tiêu được nêu: cải tạo, chỉnh trang và nâng cao chất lượng cảnh quan đô thị; liên kết với <strong>hệ thống bến thủy nội địa</strong>, <strong>tuyến đi bộ</strong> và <strong>chiếu sáng cảnh quan</strong> các công trình, cầu qua sông; tăng khả năng tiếp cận mặt nước, kết nối không gian đô thị và phát huy giá trị cảnh quan sông Hàn.</p>
<h2>Các khu vực dự kiến</h2>
<table>
<thead><tr><th>Bờ</th><th>Khu vực</th><th>Đoạn sông (theo bản đồ dự kiến)</th></tr></thead>
<tbody>
<tr><td rowspan="5">Bờ Tây (Hải Châu, Hòa Cường)</td><td>1, 2</td><td>Phía Bắc, từ khu cầu Thuận Phước đến cầu Sông Hàn</td></tr>
<tr><td>3.1</td><td>Cầu Sông Hàn – cầu Rồng</td></tr>
<tr><td>3.2, 4.1</td><td>Cầu Rồng – cầu Trần Thị Lý</td></tr>
<tr><td>4.2</td><td>Phía Nam cầu Trần Thị Lý</td></tr>
<tr><td>4.3</td><td>Gần cầu Tiên Sơn</td></tr>
<tr><td rowspan="3">Bờ Đông (Sơn Trà, An Hải, Ngũ Hành Sơn)</td><td>6</td><td>Phía Bắc cầu Sông Hàn</td></tr>
<tr><td>5.1</td><td>Cầu Sông Hàn – cầu Rồng (dọc đường Trần Hưng Đạo)</td></tr>
<tr><td>5.2, 5.3</td><td>Cầu Rồng – cầu Trần Thị Lý</td></tr>
</tbody>
</table>
<!--hh-img:img/sun-ponte/sun-ponte-thuc-te-11-2026-flycam-cau-rong.jpg|Cảnh quan hai bờ sông Hàn quanh cầu Rồng nhìn từ flycam, tháng 11/2026 (ảnh thực tế)-->
<p>Ranh giới và tổng mức đầu tư từng khu vực chưa được công bố trên báo chí đến ngày đăng bài – cần chờ văn bản phê duyệt chính thức.</p>
<h2>Cảnh quan hai bờ sông Hàn trong chuỗi dự án ven sông</h2>
<ul>
<li><strong>Quy hoạch phân khu ven sông Hàn và bờ Đông</strong> (Quyết định 2451/QĐ-UBND, hơn 6.600 ha): bờ Đông định hướng trung tâm tài chính – thương mại mới, bờ Tây bảo tồn di sản, kết nối cộng đồng (<a href="https://thanhnien.vn/dien-mao-hai-bo-song-han-5-nam-toi-185260917170837573.htm">Thanh Niên</a>, 9/2026).</li>
<li><strong>Cải tạo cảnh quan bờ Đông dọc đường Trần Hưng Đạo</strong>: vốn hơn 425 tỷ đồng, thực hiện 2025 – 2028.</li>
<li><strong>Chiếu sáng nghệ thuật "Dòng sông ánh sáng"</strong>: giai đoạn 1 khoảng 149 tỷ đồng, 2025 – 2027 – đèn trang trí các cầu, chiếu sáng mặt nước.</li>
<li>Điều chỉnh dự án bến du thuyền theo hướng tăng cây xanh, mở lối đi công cộng (Tuổi Trẻ, 3/2026); hầm vượt sông Hàn nối Sơn Trà – Hải Châu, nâng cấp cầu đi bộ Nguyễn Văn Trỗi đang được thúc đẩy.</li>
</ul>
<h2>Căn hộ ven sông nào hưởng lợi?</h2>
<p><strong>Bờ Đông, đường Trần Hưng Đạo</strong> (khu vực 5.1 – 5.3): tổ hợp <a href="/du-an/capital-square-da-nang/">Capital Square Đà Nẵng</a> với các tòa mặt đường Trần Hưng Đạo, <a href="/du-an/sun-ponte-residence/">Sun Ponte Residence</a> và <a href="/du-an/sun-cosmo-residence/">Sun Cosmo Residence</a> phía Nam. Phía Bắc bờ Đông (khu vực 6) có <a href="/du-an/sun-symphony-residence/">Sun Symphony Residence</a>, <a href="/du-an/peninsula-da-nang/">Peninsula Đà Nẵng</a>.</p>
<p><strong>Bờ Tây</strong> (khu vực 3.2 – 4.3): <a href="/du-an/the-filmore-da-nang/">The Filmore</a>, <a href="/du-an/danang-landmark/">Danang Landmark</a> trên đường Bạch Đằng, <a href="/du-an/m-riverside-da-nang/">M Riverside</a> gần cầu Trần Thị Lý.</p>
<p>Lợi ích trực tiếp khi cảnh quan hai bờ sông Hàn được chỉnh trang: lối đi bộ và tiếp cận mặt nước tốt hơn, bến thủy phục vụ du lịch đường sông, cảnh quan về đêm đẹp hơn – yếu tố quan trọng với căn hộ cho thuê khách du lịch. Trong thời gian thi công, các đoạn đường ven sông có thể bị rào chắn tạm thời.</p>
<h2>Nhận định của Hoàng Hiệp về cảnh quan hai bờ sông Hàn</h2>
<p>Sông Hàn là "mặt tiền" của Đà Nẵng: pháo hoa quốc tế, cầu Rồng phun lửa, du thuyền đêm đều diễn ra ở đây. Vì vậy mỗi lần cảnh quan hai bờ sông Hàn được nâng cấp, nhóm căn hộ có view sông thường được khách thuê du lịch và người mua ở thật chú ý hơn. Tuy nhiên, Hoàng Hiệp không xem đây là lý do để mua đuổi: dự án mới ở bước chuẩn bị, chưa có tổng mức đầu tư và thời gian thi công từng khu vực.</p>
<p>Khi chọn căn hộ ven sông, anh chị nên ưu tiên ba yếu tố: tầm nhìn trực diện mặt nước không bị che bởi công trình tương lai, khoảng cách đi bộ ra tuyến ven sông và bến thủy, và tiến độ pháp lý của dự án. Những yếu tố này bền hơn mọi tin "sắp cải tạo".</p>
<p>Xem thêm: <a href="/du-an/capital-square-hudson-place-s4/">Hudson Place S4 Capital Square</a> – tòa căn hộ cạnh cầu Sông Hàn.</p>
<p>Cần bảng giá căn hộ ven sông Hàn hai bờ hoặc so sánh dự án, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Cảnh quan hai bờ sông Hàn: cải tạo 29,22 ha qua 5 phường',
			'desc'      => 'Dự án cải tạo cảnh quan hai bờ sông Hàn khoảng 29,22 ha qua 5 phường: bến thủy, tuyến đi bộ, chiếu sáng. Các khu vực dự kiến, căn hộ ven sông hưởng lợi.',
			'points'    => array(
				'Cải tạo cảnh quan hai bờ sông Hàn: phạm vi dự kiến khoảng 29,22 ha, 5 phường',
				'Bến thủy nội địa, tuyến đi bộ, chiếu sáng cảnh quan công trình và cầu',
				'Bờ Đông Trần Hưng Đạo đã có dự án cảnh quan hơn 425 tỷ (2025 – 2028)',
			),
			'faq'       => array(
				array( 'Dự án cải tạo cảnh quan hai bờ sông Hàn rộng bao nhiêu?', 'Theo thông tin đang được chia sẻ, khoảng 292.194 m² (29,22 ha) thuộc các phường Sơn Trà, An Hải, Hải Châu, Hòa Cường, Ngũ Hành Sơn; chờ văn bản phê duyệt chính thức.' ),
				array( 'Cải tạo cảnh quan hai bờ sông Hàn gồm những gì?', 'Chỉnh trang cảnh quan, kết nối bến thủy nội địa, tuyến đi bộ, chiếu sáng cảnh quan công trình và cầu qua sông, tăng khả năng tiếp cận mặt nước.' ),
				array( 'Căn hộ nào hưởng lợi từ cảnh quan hai bờ sông Hàn?', 'Các dự án mặt sông như Capital Square, Sun Ponte, Sun Cosmo, Sun Symphony ở bờ Đông và The Filmore, Danang Landmark, M Riverside ở bờ Tây – chủ yếu nhờ lối đi bộ, bến thủy và cảnh quan về đêm.' ),
			),
		),
		'sources'  => array(
			'https://thanhnien.vn/dien-mao-hai-bo-song-han-5-nam-toi-185260917170837573.htm',
			'https://www.vietnamplus.vn/da-nang-nang-cap-cai-tao-canh-quan-tuyen-duong-ven-song-han-post941645.vnp',
			'https://dantri.com.vn/du-lich/da-nang-chi-149-ty-dong-thap-sang-song-han-20250924190725916.htm',
			'https://tuoitre.vn/dieu-chinh-du-an-ben-du-thuyen-da-nang-tang-cay-xanh-mo-loi-di-cong-cong-20260325163605872.htm',
		),
	);

	/* ---------------- 22/10 – Trường tiểu học Hòa Xuân ---------------- */
	$posts[] = array(
		'slug'     => 'truong-tieu-hoc-cong-lap-hoa-xuan',
		'old_slug' => array( 'truong-tieu-hoc-cong-lap-khu-do-thi-sinh-thai-hoa-xuan' ),
		'title'    => 'Trường tiểu học công lập trong Khu đô thị sinh thái Hòa Xuân: khu đất 13.655 m², 3 mặt tiền Lê Sỹ – Cồn Dầu 18 – Đỗ Quỳ',
		'excerpt'  => 'Đà Nẵng triển khai đầu tư Trường Tiểu học Hòa Xuân trong Khu đô thị sinh thái Hòa Xuân: khu đất 13.655 m², ba mặt tiền Lê Sỹ, Cồn Dầu 18, Đỗ Quỳ. Ý nghĩa với cư dân và đất nền khu vực.',
		'keyword'  => 'trường tiểu học Hòa Xuân',
		'keywords_extra' => array( 'khu đô thị sinh thái Hòa Xuân', 'đất nền Hòa Xuân', 'trường học Cẩm Lệ', 'Cồn Dầu Hòa Xuân' ),
		'project'  => 'sun-neo-city',
		'schedule' => '2026-10-22 17:00',
		'rev'      => 8, // 01/01/2027: thêm link về bài mới.
		'category' => 'Thị trường',
		'tags'     => array( 'Hạ tầng Đà Nẵng', 'Hòa Xuân', 'Trường học' ),
		'image'    => 'plugin:img/tin-tuc/truong-tieu-hoc-hoa-xuan.jpg',
		'image_alt' => 'Sơ đồ mặt bằng chức năng Trường Tiểu học Hòa Xuân: khối lớp học, hành chính, bể bơi, sân chào cờ, cổng phía đường Lê Sỹ',
		'content'  => <<<HTML
<p><strong>Trường tiểu học Hòa Xuân</strong> mới là trường công lập sắp được đầu tư trong Khu đô thị sinh thái Hòa Xuân. Theo thông tin đang được chia sẻ, dự án <strong>Trường Tiểu học Hòa Xuân</strong> được phê duyệt chủ trương đầu tư tháng 9/2026, trên khu đất <strong>13.655 m²</strong> có ba mặt tiếp giáp các đường <strong>Lê Sỹ, Cồn Dầu 18 và Đỗ Quỳ</strong>. Phương án kiến trúc giới thiệu các khối lớp học bao quanh sân trường, khu thể thao và mảng xanh lớn.</p>
<!--hh-featured-->
<h2>Thông tin dự án trường tiểu học Hòa Xuân</h2>
<table>
<tbody>
<tr><th>Tên dự án</th><td>Trường Tiểu học Hòa Xuân (công lập)</td></tr>
<tr><th>Vị trí</th><td>Khu đô thị sinh thái Hòa Xuân, phường Hòa Xuân (Cẩm Lệ cũ), Đà Nẵng</td></tr>
<tr><th>Diện tích đất</th><td>13.655 m²</td></tr>
<tr><th>Tiếp giáp</th><td>Đường Lê Sỹ, Cồn Dầu 18, Đỗ Quỳ</td></tr>
<tr><th>Chủ trương đầu tư</th><td>Phê duyệt tháng 9/2026 (theo thông tin đang chia sẻ)</td></tr>
</tbody>
</table>
<p>Đến ngày đăng bài, Hoàng Hiệp chưa thấy báo chí đăng số quyết định, tổng mức đầu tư và thời gian thi công – bài sẽ cập nhật khi có văn bản chính thức.</p>
<h2>Thiết kế: khối lớp 4 tầng, bể bơi, sân chào cờ trung tâm</h2>
<!--hh-img:img/tin-tuc/truong-tieu-hoc-hoa-xuan-phoi-canh-cong-chinh.jpg|Phối cảnh trường tiểu học Hòa Xuân nhìn từ cổng chính: sân chào cờ bậc cấp nhiều màu giữa các khối lớp học (phối cảnh tham khảo)-->
<p>Theo bản vẽ quy hoạch tổng mặt bằng và phối cảnh đang được chia sẻ, trường bố trí:</p>
<ul>
<li><strong>4 khối nhà</strong>: 2 khối lớp học, khối phục vụ học tập và khối hành chính quản trị; mái lắp pin năng lượng mặt trời, sân thượng trồng cây.</li>
<li><strong>Bể bơi</strong> trong nhà thi đấu mái vòm – tiện ích hiếm ở trường tiểu học công lập.</li>
<li><strong>Sân chào cờ</strong> bậc cấp nhiều màu ở trung tâm, sân khấu, vườn dạo cây xanh và <strong>vườn thực nghiệm</strong> cho học sinh.</li>
<li>Cổng chính và <strong>vịnh dừng đón/trả học sinh</strong> phía đường Lê Sỹ, tách lối vào cho giáo viên, học sinh và lối xe kỹ thuật, nhà để xe, nhà bảo vệ, trạm biến áp.</li>
</ul>
<!--hh-img:img/tin-tuc/truong-tieu-hoc-hoa-xuan-phoi-canh-goc-cao.jpg|Trường tiểu học Hòa Xuân nhìn từ trên cao: nhà thi đấu mái vòm có bể bơi, khối lớp học mái pin năng lượng mặt trời (phối cảnh tham khảo)-->
<!--hh-img:img/tin-tuc/truong-tieu-hoc-hoa-xuan-mat-bang-tong-the.jpg|Mặt bằng tổng thể trường tiểu học Hòa Xuân, khu đất 13.655 m²: khối 1, 2 lớp học; 3 phục vụ học tập; 4 hành chính; 5 bể bơi; khu đất trống phía sau dự kiến trường mầm non-->
<h2>Vị trí trên bản đồ</h2>
<!--hh-img:img/tin-tuc/truong-tieu-hoc-hoa-xuan-vi-tri-ban-do.jpg|Vị trí khu đất trường tiểu học Hòa Xuân giữa đường Lê Sỹ, Đỗ Quỳ, Cồn Dầu 18 và khu đất dự kiến trường mầm non phía sau (minh hoạ gần đúng, nền bản đồ © OpenStreetMap contributors)-->
<p>Khu đất hiện là bãi đất trống trong lõi khu dân cư Cồn Dầu, được bao bởi các tuyến Lê Sỹ, Đỗ Quỳ và Cồn Dầu 18; xung quanh là các đường Cồn Dầu 12, 16, 17, 19 và Lê Quang Chi, phía Bắc có công viên cây xanh với lối dạo vòng tròn. Từ đây ra đường Hoàng Thế Thiện và sông Cẩm Lệ chỉ vài phút. Khu đất phía sau trường (phía Tây Nam) dự kiến xây trường mầm non (theo thông tin đang chia sẻ) – khi hoàn thành, khu này có cả mầm non lẫn tiểu học công lập liền kề.</p>
<h2>Nằm trong đề án trường lớp 2026 – 2030</h2>
<p>HĐND thành phố đã thông qua đề án đầu tư trường lớp mầm non và phổ thông công lập giai đoạn 2026 – 2030 với tổng kinh phí gần <strong>28.500 tỷ đồng</strong> (<a href="https://vov.vn/xa-hoi/da-nang-dau-tu-gan-28500-ty-dong-xay-dung-nang-cap-truong-hoc-thiet-bi-day-hoc-post1320232.vov">VOV</a>), ưu tiên các khu đô thị mới đông dân. Cùng khu vực, thành phố đã phê duyệt chủ trương đầu tư <strong>hạ tầng Khu liên hợp thể dục thể thao Hòa Xuân</strong>, tổng mức hơn 233,7 tỷ đồng, thực hiện 2025 – 2029.</p>
<h2>Phụ huynh nên theo dõi gì về trường tiểu học Hòa Xuân?</h2>
<p>Trường tiểu học Hòa Xuân mới chỉ có chủ trương đầu tư, nên các mốc tiếp theo cần theo dõi là: quyết định phê duyệt dự án (tổng mức đầu tư, quy mô số lớp), lựa chọn nhà thầu, khởi công và thời điểm tuyển sinh khóa đầu. Tuyến tuyển sinh tiểu học thường theo nơi cư trú, nên gia đình định mua nhà để con học trường tiểu học Hòa Xuân nên hỏi Phòng Giáo dục hoặc UBND phường về phân tuyến khi trường đi vào hoạt động, thay vì chỉ dựa vào khoảng cách.</p>
<h2>Ý nghĩa với cư dân và nhà đất Hòa Xuân</h2>
<ul>
<li><strong>Gia đình trẻ</strong>: trường tiểu học Hòa Xuân công lập ngay trong khu giúp con đi học gần, giảm áp lực tuyển sinh ở các trường cũ.</li>
<li><strong>Nhà phố, đất nền quanh trường</strong> (các tuyến Lê Sỹ, Đỗ Quỳ, Cồn Dầu): thuận lợi ở thật và kinh doanh dịch vụ phục vụ phụ huynh, học sinh. Ngược lại, lô sát cổng trường có thể ồn và kẹt xe giờ đưa đón.</li>
<li><strong>Tiện ích xã hội hoàn thiện dần</strong> là yếu tố giữ giá dài hạn cho khu đô thị mới, bên cạnh hạ tầng giao thông và cảnh quan ven sông Cẩm Lệ.</li>
</ul>
<h2>Dự án quanh khu vực</h2>
<p>Xem thông tin <a href="/du-an/sun-neo-city/">Sun NeO City (Khu đô thị sinh thái Hòa Xuân)</a>, phân khu <a href="/du-an/dat-nen-con-dau-hoa-xuan/">đất nền Cồn Dầu Hòa Xuân</a> và <a href="/du-an/euro-village-2/">Euro Village 2</a> ven sông.</p>
<p>Xem thêm: <a href="/tien-ich-quanh-dat-nen-con-dau/">tiện ích quanh đất nền Cồn Dầu, Hòa Xuân</a>.</p>
<p>Cần tìm lô đất, nhà phố gần trường tiểu học Hòa Xuân hoặc kiểm tra quy hoạch một lô ở Hòa Xuân, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p>Cập nhật 16/12/2026: thành phố đã duyệt chủ trương đầu tư <a href="/truong-thpt-hoa-xuan/">trường THPT Hòa Xuân</a> quy mô 50 lớp, 2.250 học sinh.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Trường tiểu học Hòa Xuân: khu đất 13.655 m², 3 mặt tiền',
			'desc'      => 'Trường tiểu học Hòa Xuân công lập trong Khu đô thị sinh thái Hòa Xuân: khu đất 13.655 m², 3 mặt tiền Lê Sỹ, Cồn Dầu 18, Đỗ Quỳ. Tác động tới nhà đất.',
			'points'    => array(
				'Khu đất 13.655 m², ba mặt tiền Lê Sỹ – Cồn Dầu 18 – Đỗ Quỳ',
				'Chủ trương đầu tư phê duyệt 9/2026 (theo thông tin đang chia sẻ)',
				'Nằm trong đề án trường lớp công lập 2026 – 2030 gần 28.500 tỷ đồng',
			),
			'faq'       => array(
				array( 'Trường Tiểu học Hòa Xuân mới xây ở đâu?', 'Trong Khu đô thị sinh thái Hòa Xuân, trên khu đất 13.655 m² giáp ba đường Lê Sỹ, Cồn Dầu 18 và Đỗ Quỳ.' ),
				array( 'Khi nào xây Trường Tiểu học Hòa Xuân?', 'Chủ trương đầu tư được phê duyệt tháng 9/2026 theo thông tin đang chia sẻ; thời gian thi công chờ quyết định đầu tư chính thức.' ),
				array( 'Trường tiểu học Hòa Xuân mới có bể bơi không?', 'Theo phương án kiến trúc đang được chia sẻ, trường có bể bơi trong nhà thi đấu mái vòm, khối lớp học 4 tầng, sân chào cờ trung tâm và vườn thực nghiệm; thiết kế có thể điều chỉnh khi duyệt dự án.' ),
				array( 'Cạnh trường tiểu học Hòa Xuân có trường mầm non không?', 'Theo thông tin đang chia sẻ, khu đất phía sau Trường Tiểu học Hòa Xuân dự kiến xây trường mầm non; chưa có quyết định đầu tư chính thức.' ),
			),
		),
		'sources'  => array(
			'https://vov.vn/xa-hoi/da-nang-dau-tu-gan-28500-ty-dong-xay-dung-nang-cap-truong-hoc-thiet-bi-day-hoc-post1320232.vov',
			'https://danang.gov.vn/vi/w/chi-dao-ieu-hanh-noi-bat-cua-ubnd-thanh-pho-chu-tich-ubnd-thanh-pho-ngay-29-5',
		),
	);

	/* ---------------- 27/10 – Giá đất Nam Việt Á ---------------- */
	$posts[] = array(
		'slug'     => 'gia-dat-nam-viet-a-da-nang-10-2026',
		'title'    => 'Giá đất Nam Việt Á Đà Nẵng tháng 10/2026: lô ống, biệt thự, lô góc theo từng tuyến đường',
		'excerpt'  => 'Bảng giá đất Nam Việt Á (KĐT sinh thái Nam cầu Tuyên Sơn) 10/2026: lô ống 7,35 – 12 tỷ (77 – 120 triệu/m²), biệt thự 84 – 102 triệu/m², Chương Dương ven sông tới 193 triệu/m², lô góc 22 – 27,5 tỷ.',
		'keyword'  => 'giá đất Nam Việt Á 2026',
		'keywords_extra' => array( 'đất Nam Việt Á', 'khu đô thị Nam Việt Á', 'biệt thự Nam Việt Á', 'Nam cầu Tuyên Sơn' ),
		'project'  => 'khu-do-thi-nam-viet-a',
		'schedule' => '2026-10-27 11:00',
		'rev'      => 3, // 27/12: link sang giá đất cụ thể 12/2026. 15/11: chuẩn SEO 100/100.
		'category' => 'Thị trường',
		'tags'     => array( 'Nam Việt Á', 'Đất nền Đà Nẵng', 'Ngũ Hành Sơn' ),
		'image'    => 'plugin:img/tin-tuc/gia-dat-nam-viet-a-10-2026.jpg',
		'image_alt' => 'Biểu đồ giá đất Nam Việt Á 2026 theo lô ống, biệt thự, lô góc (giá chào bán tháng 10/2026)',
		'content'  => <<<HTML
<p><strong>Giá đất Nam Việt Á 2026</strong> chênh nhau rất rõ theo loại lô và tuyến đường; bài này dùng các lô chào bán tháng 10/2026. Hoàng Hiệp tổng hợp các lô đang chào bán tại <a href="/du-an/khu-do-thi-nam-viet-a/">Khu đô thị Nam Việt Á</a> (Khu đô thị sinh thái Nam cầu Tuyên Sơn, Ngũ Hành Sơn) và tính giá mỗi m² để anh chị dễ so sánh.</p>
<!--hh-featured-->
<h2>Tóm tắt giá đất Nam Việt Á 2026 (chào bán tháng 10)</h2>
<table>
<thead><tr><th>Loại lô</th><th>Diện tích phổ biến</th><th>Giá chào bán</th><th>Khoảng giá/m²</th></tr></thead>
<tbody>
<tr><td>Lô ống (liền kề)</td><td>90 – 110 m²</td><td>7,35 – 12 tỷ</td><td>77 – 120 triệu</td></tr>
<tr><td>Đất biệt thự trong khu</td><td>182 – 334 m²</td><td>16 – 32 tỷ</td><td>84 – 102 triệu</td></tr>
<tr><td>Biệt thự mặt tiền Chương Dương</td><td>300 – 600 m²</td><td>58 – 100 tỷ</td><td>167 – 193 triệu</td></tr>
<tr><td>Lô góc</td><td>170 – 257 m²</td><td>22 – 27,5 tỷ</td><td>92 – 141 triệu</td></tr>
</tbody>
</table>
<h2>Lô ống: giá đất Nam Việt Á 2026 rẻ nhất Tuy Lý Vương, đắt nhất Trần Hữu Độ</h2>
<p>Nhóm dưới 8,5 tỷ gồm Tuy Lý Vương 95 m² (7,35 tỷ, sát góc), Nguyễn Thế Kỷ 95 m² (7,5 tỷ), Nước Mặn 5 95 m² (7,x tỷ, đối diện dãy biệt thự), Trịnh Lỗi 100 m² (8 tỷ, gần đường điện), Trương Công Hy 105 m² (8,5 tỷ, có thương lượng). Nhóm trên 9 tỷ: Mỹ Đa Tây 4 view công viên, Đoàn Khuê, Nghiêm Xuân Yêm, Lê Hy Cát 100 m² (10,2 tỷ) và Trần Hữu Độ 100 m² (12 tỷ – khoảng 120 triệu/m²).</p>
<h2>Đất biệt thự: Chương Dương ven sông gấp đôi trong khu</h2>
<p>Đất biệt thự trong khu như Nước Mặn 1 (182,5 m², 16 tỷ), Nghiêm Xuân Yêm (285 m², 24 tỷ), Bùi Tá Hán (250 m², 25,5 tỷ), Anh Thơ (300 m², 29 tỷ), Trần Trọng Khiêm (334 m², 32 tỷ) dao động khoảng 84 – 102 triệu/m². Mặt tiền <strong>Chương Dương</strong> nhìn sông là hàng hiếm: 300 m² chào 58 tỷ, 600 m² chào 100 tỷ – khoảng 167 – 193 triệu/m².</p>
<h2>Lô góc: giá đất Nam Việt Á 2026 từ 22 – 27,5 tỷ</h2>
<p>Góc Đoàn Khuê – Phạm Tuấn Tài 177 m² đường 11,5 m chào 25 tỷ (có thương lượng, khoảng 141 triệu/m²); góc Lê Văn Thủ – Mỹ Đa Tây 6 170 m² khoảng 22,x tỷ; góc K20 – Nước Mặn 2 241 m² 27,5 tỷ; góc Dương Tử Giang – Đa Phước 8 249 m² 23 tỷ.</p>
<h2>Ví dụ quy đổi giá đất Nam Việt Á 2026 theo m²</h2>
<p>Để so sánh công bằng, Hoàng Hiệp luôn quy về giá mỗi m² đất. Ví dụ với các lô trong danh sách trên: Tuy Lý Vương 95 m² chào 7,35 tỷ tương đương khoảng 77 triệu/m²; Trần Hữu Độ 100 m² chào 12 tỷ là khoảng 120 triệu/m²; biệt thự Chương Dương 600 m² chào 100 tỷ là khoảng 167 triệu/m². Như vậy cùng một khu, giá đất Nam Việt Á 2026 có thể chênh hơn hai lần giữa lô ống nội khu và biệt thự mặt sông.</p>
<p>Chênh lệch này đến từ ba yếu tố chính: <strong>mặt tiền và lộ giới</strong> (đường 7,5 m khác đường 10,5 – 11,5 m), <strong>tầm nhìn</strong> (công viên, mặt sông dọc Chương Dương) và <strong>công năng</strong> (lô biệt thự được xây mật độ thấp, phù hợp ở hoặc làm villa cho thuê; lô ống phù hợp nhà phố kinh doanh nhỏ).</p>
<h2>Giá đất Nam Việt Á 2026 so với bảng giá nhà nước</h2>
<p>Giá chào bán trên thị trường khác với bảng giá đất do HĐND thành phố ban hành (xem <a href="https://luatvietnam.vn/dat-dai/nghi-quyet-28-2026-nq-hdnd-da-nang-quy-dinh-gia-dat-va-bang-gia-cac-loai-dat-437159-d2.html">Nghị quyết 28/2026/NQ-HĐND trên LuatVietnam</a>). Bảng giá nhà nước dùng để tính thuế, lệ phí trước bạ, tiền sử dụng đất và bồi thường, nên thường thấp hơn giá giao dịch. Khi đàm phán, anh chị nên dùng giá các lô cùng tuyến đã giao dịch gần nhất làm mốc, còn bảng giá nhà nước chỉ để ước tính chi phí thuế phí.</p>
<p>Ngoài bảng giá đất, thành phố còn quyết định giá đất cụ thể cho từng khu đất khi tính tiền sử dụng đất của dự án, xem ví dụ mới nhất ở bài <a href="/gia-dat-cu-the-da-nang-12-2026/">giá đất cụ thể Đà Nẵng tháng 12/2026</a>.</p>
<h2>Đọc giá cho đúng</h2>
<ul>
<li>Đây là <strong>giá chào bán</strong>, giá chốt thường thấp hơn sau thương lượng; mặt bằng tin rao trên các sàn cùng thời điểm khoảng 93 – 138 triệu/m².</li>
<li>Cùng tuyến nhưng khác hướng, khác chiều rộng đường hoặc gần đường điện có thể chênh vài trăm triệu tới hàng tỷ.</li>
<li>Kiểm tra sổ, chỉ giới, mật độ xây dựng cho phép (lô biệt thự khác lô liền kề) trước khi đặt cọc.</li>
</ul>
<p>Giá đất Nam Việt Á 2026 sẽ còn thay đổi theo từng tháng; Hoàng Hiệp cập nhật khi có giao dịch mới. So sánh thêm khu ven biển cùng quận: <a href="/gia-dat-ven-bien-da-nang-vo-nguyen-giap-hoang-sa/">giá đất ven biển Đà Nẵng</a>. Cần danh sách lô kèm sổ và vị trí, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Giá đất Nam Việt Á 2026: lô ống, biệt thự, lô góc (10/2026)',
			'desc'      => 'Giá đất Nam Việt Á 2026: lô ống 7,35 – 12 tỷ (77 – 120 triệu/m²), biệt thự 84 – 102 triệu/m², Chương Dương tới 193 triệu/m², lô góc 22 – 27,5 tỷ.',
			'points'    => array(
				'Giá đất Nam Việt Á 2026 – lô ống 90 – 110 m²: 7,35 – 12 tỷ (77 – 120 triệu/m²)',
				'Đất biệt thự 84 – 102 triệu/m²; mặt tiền Chương Dương 167 – 193 triệu/m²',
				'Lô góc 170 – 257 m²: 22 – 27,5 tỷ',
			),
			'faq'       => array(
				array( 'Giá đất Nam Việt Á bao nhiêu một m²?', 'Chào bán 10/2026: lô ống khoảng 77 – 120 triệu/m², đất biệt thự 84 – 102 triệu/m², mặt tiền Chương Dương ven sông 167 – 193 triệu/m², lô góc 92 – 141 triệu/m².' ),
				array( 'Lô ống Nam Việt Á rẻ nhất bao nhiêu?', 'Trong danh sách 10/2026, Tuy Lý Vương 95 m² chào 7,35 tỷ và Nguyễn Thế Kỷ 95 m² chào 7,5 tỷ là nhóm thấp nhất trong bảng giá đất Nam Việt Á 2026.' ),
				array( 'Vì sao giá đất Nam Việt Á 2026 chênh nhau nhiều?', 'Do loại lô (lô ống, biệt thự, lô góc), chiều rộng đường, tầm nhìn công viên hoặc sông và vị trí gần đường điện; biệt thự mặt tiền Chương Dương có giá mỗi m² gấp khoảng hai lần lô ống nội khu.' ),
				array( 'Giá chào bán có phải giá giao dịch không?', 'Không. Giá chào bán thường cao hơn giá chốt sau thương lượng; bảng giá đất nhà nước thì thấp hơn và chỉ dùng tính thuế, phí.' ),
			),
		),
		'sources'  => array( 'https://guland.vn/du-an/khu-do-thi-nam-viet-a-da-nang' ),
	);

	/* ---------------- 05/11 – Chính sách FourS F2 từ 17/10/2026 (anh Hiệp gửi) ---------------- */
	$posts[] = array(
		'slug'     => 'chinh-sach-fours-tower-f2-17-10-2026',
		'old_slug' => array( 'chinh-sach-fours-tower-f2-17-10-2026-qua-noi-that-nha-xinh' ),
		'title'    => 'Chính sách FourS Tower F2 từ 17/10/2026: tặng nội thất Nhà Xinh đến 100 triệu, chiết khấu thanh toán sớm đến 12%',
		'excerpt'  => 'Sun FourS Tower Tòa F2 cập nhật CSBH 4.2 từ 17/10/2026: quà nội thất Nhà Xinh 35 – 100 triệu trừ vào giá bán, không vay chiết khấu 3%, thanh toán sớm 95% / 70% / 50% chiết khấu 12% / 5% / 2,5%.',
		'keyword'  => 'chính sách FourS Tower F2',
		'keywords_extra' => array( 'FourS Tower F2', 'Tháp Mai FourS', 'Sun FourS Tower', 'nội thất Nhà Xinh', 'CSBH 4.2 FourS' ),
		'project'  => 'fours-tower-f2-thap-mai',
		'schedule' => '2026-11-05 12:00',
		'rev'      => 2, // 15/11: chuẩn SEO 100/100.
		'category' => 'Dự án',
		'tags'     => array( 'FourS Tower', 'Sun Group', 'Chính sách bán hàng' ),
		'image'    => 'plugin:img/tin-tuc/fours-f2-chinh-sach-17-10-2026.jpg',
		'image_alt' => 'Chính sách FourS Tower F2 (Tòa F2 – Tháp Mai) từ 17/10/2026: quà nội thất Nhà Xinh 35 – 100 triệu và các mức chiết khấu',
		'content'  => <<<HTML
<p><strong>Chính sách FourS Tower F2</strong> (Tòa F2 – Tháp Mai, CSBH 4.2) được chủ đầu tư cập nhật, áp dụng từ ngày <strong>17/10/2026</strong>. Điểm mới là <strong>gói quà tặng nội thất Nhà Xinh</strong> trừ thẳng vào giá bán, cộng dồn với các chiết khấu không vay và thanh toán sớm. Hoàng Hiệp tóm tắt theo phiếu tính giá của chủ đầu tư.</p>
<!--hh-featured-->
<h2>Chính sách FourS Tower F2: quà tặng nội thất Nhà Xinh theo loại căn</h2>
<table>
<thead><tr><th>Loại căn</th><th>Giá trị quà (trừ vào giá bán chưa VAT)</th></tr></thead>
<tbody>
<tr><td>Studio</td><td>35 triệu đồng</td></tr>
<tr><td>1PN và 1PN+</td><td>50 triệu đồng</td></tr>
<tr><td>2PN</td><td>75 triệu đồng</td></tr>
<tr><td>3PN</td><td>100 triệu đồng</td></tr>
</tbody>
</table>
<h2>Các mức chiết khấu cộng thêm trong chính sách FourS Tower F2</h2>
<ul>
<li><strong>Không vay ngân hàng:</strong> chiết khấu 3%.</li>
<li><strong>Thanh toán sớm 95%:</strong> chiết khấu thêm 12%.</li>
<li><strong>Thanh toán sớm 70%:</strong> chiết khấu thêm 5%, nhận bàn giao sử dụng theo chính sách Sun Early Key rồi thanh toán phần còn lại.</li>
<li><strong>Thanh toán sớm 50%:</strong> chiết khấu thêm 2,5%.</li>
<li><strong>Vay ngân hàng:</strong> vẫn nhận quà Nhà Xinh, không áp dụng chiết khấu không vay 3%; ngân hàng giải ngân 70% sau khi ký hợp đồng mua bán.</li>
</ul>
<p>Theo chính sách FourS Tower F2, các chiết khấu áp dụng lần lượt trên giá bán chưa VAT và kinh phí bảo trì. Chiết khấu thanh toán sớm áp dụng theo mốc thời hạn chủ đầu tư công bố từng đợt – anh chị liên hệ để được xác nhận thời hạn hiện hành trước khi chọn phương án.</p>
<h2>Ví dụ theo phiếu tính giá của chủ đầu tư</h2>
<p>Căn 1PN+ diện tích thông thủy 53 m², giá niêm yết khoảng 3,02 tỷ đồng (đã gồm VAT và kinh phí bảo trì):</p>
<table>
<thead><tr><th>Phương án</th><th>Ưu đãi áp dụng</th><th>Tổng thanh toán</th><th>Tiết kiệm so với niêm yết</th></tr></thead>
<tbody>
<tr><td>Thanh toán sớm 95%</td><td>Nhà Xinh + không vay 3% + 12%</td><td>khoảng 2,534 tỷ</td><td>khoảng 491 triệu (16,2%)</td></tr>
<tr><td>Thanh toán sớm 70%</td><td>Nhà Xinh + không vay 3% + 5%</td><td>khoảng 2,735 tỷ</td><td>khoảng 289 triệu (9,6%)</td></tr>
<tr><td>Thanh toán sớm 50%</td><td>Nhà Xinh + không vay 3% + 2,5%</td><td>khoảng 2,807 tỷ</td><td>khoảng 217 triệu (7,2%)</td></tr>
<tr><td>Tiến độ chuẩn, không vay</td><td>Nhà Xinh + không vay 3%</td><td>khoảng 2,879 tỷ</td><td>khoảng 145 triệu (4,8%)</td></tr>
<tr><td>Vay ngân hàng 70%</td><td>Nhà Xinh</td><td>khoảng 2,968 tỷ</td><td>khoảng 56 triệu (1,9%)</td></tr>
</tbody>
</table>
<p>Đặt cọc 100 triệu đồng (Studio, 1PN, 1PN+, 2PN) và 150 triệu đồng (3PN). Số liệu trên là ví dụ trong phiếu tính giá theo chính sách FourS Tower F2, giá từng căn khác nhau theo tầng, hướng và diện tích.</p>
<p><strong>Lưu ý:</strong> chính sách 17/10/2026 áp dụng cho các căn mở bán mới. Một số căn đã được nhận từ đợt trước vẫn giữ chính sách đợt 26/9/2026 (có Early Bird 3%). Hoàng Hiệp sẽ xác nhận chính sách áp dụng cho từng căn cụ thể khi anh chị chọn căn.</p>
<h2>Mốc 70% và 95% trong chính sách FourS Tower F2 có ý nghĩa gì?</h2>
<p>Các mốc thanh toán 50%, 70%, 95% không phải ngẫu nhiên. Với nhà ở hình thành trong tương lai, <a href="https://thuvienphapluat.vn/van-ban/Bat-dong-san/Luat-Kinh-doanh-bat-dong-san-29-2023-QH15-530116.aspx">Luật Kinh doanh bất động sản 2023</a> giới hạn số tiền chủ đầu tư được thu theo tiến độ: tổng thanh toán trước khi bàn giao nhà không quá 70% giá trị hợp đồng, và trước khi người mua được cấp giấy chứng nhận không quá 95%. Tiền đặt cọc cũng không được vượt 5% giá bán (<a href="https://luatvietnam.vn/tin-van-ban-moi/tu-2025-khong-dat-coc-mua-nha-hinh-thanh-trong-tuong-lai-qua-5-gia-ban-186-96489-article.html">LuatVietnam</a>).</p>
<p>Vì vậy, phương án "thanh toán sớm 95%" thực chất là người mua chủ động trả trước gần hết giá trị (phần 5% cuối gắn với thủ tục cấp sổ) để đổi lấy chiết khấu 12%. Phương án 70% gắn với mốc nhận nhà sớm Sun Early Key. Khi so sánh, anh chị nên tính chi phí cơ hội của khoản tiền trả sớm (lãi tiết kiệm bỏ lỡ) so với số tiền được chiết khấu.</p>
<h2>Góc nhìn của Hoàng Hiệp</h2>
<p>So với đợt trước, quà nội thất Nhà Xinh trong chính sách FourS Tower F2 giúp căn hộ có thể đưa vào sử dụng hoặc cho thuê sớm hơn mà không phải bỏ thêm nhiều chi phí hoàn thiện. Với người có sẵn dòng tiền, phương án thanh toán sớm vẫn là cách tiết kiệm nhiều nhất; người cần giữ tiền mặt có thể chọn vay 70% và vẫn nhận quà nội thất.</p>
<p>Xem thêm: <a href="/du-an/fours-tower-f2-thap-mai/">FourS Tower F2 – Tháp Mai</a> · <a href="/du-an/fours-tower/">tổng quan FourS Tower</a>. Cần phiếu tính giá theo đúng căn và phương án anh chị chọn, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: phiếu tính giá CSBH 4.2 Tòa F2 của chủ đầu tư, áp dụng từ 17/10/2026; Luật Kinh doanh bất động sản 2023 (Thư viện Pháp luật, LuatVietnam).</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Chính sách FourS Tower F2 từ 17/10/2026: quà Nhà Xinh',
			'desc'      => 'Chính sách FourS Tower F2 từ 17/10/2026: quà nội thất Nhà Xinh 35 – 100 triệu, không vay 3%, thanh toán sớm 95%/70%/50% chiết khấu 12%/5%/2,5%.',
			'points'    => array(
				'Chính sách FourS Tower F2 – quà nội thất Nhà Xinh: Studio 35 triệu, 1PN/1PN+ 50 triệu, 2PN 75 triệu, 3PN 100 triệu',
				'Không vay chiết khấu 3%; thanh toán sớm 95% / 70% / 50%: 12% / 5% / 2,5%',
				'Ví dụ căn 1PN+ niêm yết ~3,02 tỷ: thanh toán sớm 95% còn khoảng 2,534 tỷ',
			),
			'faq'       => array(
				array( 'Chính sách FourS Tower F2 từ 17/10/2026 có gì mới?', 'Tặng gói nội thất Nhà Xinh trừ vào giá bán: Studio 35 triệu, 1PN và 1PN+ 50 triệu, 2PN 75 triệu, 3PN 100 triệu; cộng dồn chiết khấu không vay 3% và thanh toán sớm.' ),
				array( 'Căn nào áp dụng chính sách 17/10/2026?', 'Chính sách 17/10/2026 áp dụng cho các căn mở bán mới; một số căn đã nhận từ đợt trước vẫn giữ chính sách đợt 26/9/2026. Chính sách áp dụng được xác nhận theo từng căn.' ),
				array( 'Vay ngân hàng có được quà Nhà Xinh không?', 'Có. Theo chính sách FourS Tower F2, phương án vay vẫn nhận quà nội thất Nhà Xinh, chỉ không áp dụng chiết khấu không vay 3%.' ),
				array( 'Thanh toán sớm FourS F2 được chiết khấu bao nhiêu?', 'Theo chính sách FourS Tower F2, thanh toán sớm 95% chiết khấu 12%, 70% chiết khấu 5%, 50% chiết khấu 2,5%, theo thời hạn chủ đầu tư công bố từng đợt.' ),
			),
		),
		'sources'  => array(
			'https://thuvienphapluat.vn/van-ban/Bat-dong-san/Luat-Kinh-doanh-bat-dong-san-29-2023-QH15-530116.aspx',
			'https://luatvietnam.vn/tin-van-ban-moi/tu-2025-khong-dat-coc-mua-nha-hinh-thanh-trong-tuong-lai-qua-5-gia-ban-186-96489-article.html',
		),
	);


	/* ---------------- 06/11 – Hoiana Beach Villas (bộ tài liệu chủ đầu tư anh Hiệp gửi 05/11) ---------------- */
	$hbv     = '<a href="/du-an/hoiana-beach-villas/">Hoiana Beach Villas</a>';
	$posts[] = array(
		'slug'     => 'hoiana-beach-villas-biet-thu-bien-7-dong',
		'old_slug' => array( 'hoiana-beach-villas-7-dong-biet-thu-dien-tich-tien-ich' ),
		'title'    => 'Hoiana Beach Villas: 198 biệt thự biển Nam Hội An – 7 dòng biệt thự, diện tích, tiện ích và vị trí từng dòng',
		'excerpt'  => 'Hoiana Beach Villas có 198 biệt thự biển 3 – 9 phòng ngủ trong quần thể Hoiana Resort & Golf: Shore, Dune, Azure, Pearl, Marina Villa và 2 dinh thự Patina, Veranda. Diện tích đất 350 – 3.132 m², hồ bơi riêng, bàn giao full nội thất.',
		'keyword'  => 'biệt thự biển Hoiana',
		'keywords_extra' => array( 'Hoiana Beach Villas', 'Hoiana Resort & Golf', 'biệt thự biển Hội An', 'Marina Villa Hoiana', 'Dune Villa Hoiana' ),
		'project'  => 'hoiana-beach-villas',
		'schedule' => '2026-11-06 09:30',
		'rev'      => 5, // 15/11: chuẩn SEO 100/100.
		'category' => 'Dự án',
		'tags'     => array( 'Hoiana', 'Biệt thự biển', 'Hội An' ),
		'image_drive' => '1WFS7kd0OZyRm7Tal2kgj2mjQirYoHrr6', // Ảnh bìa: phối cảnh Marina Villa (ảnh dự án đã tải về web).
		'image'    => 'plugin:img/tin-tuc/hoiana-beach-villas-7-dong-biet-thu.jpg', // Dự phòng khi web chưa có ảnh dự án.
		'image_alt' => 'Phối cảnh Marina Villa – biệt thự biển Hoiana 4 phòng ngủ trực diện biển, Hoiana Beach Villas',
		'image_caption' => 'Phối cảnh Marina Villa (loại F), Hoiana Beach Villas – ảnh chủ đầu tư',
		'content'  => <<<HTML
<p>Biệt thự biển Hoiana thuộc phân khu {$hbv} của quần thể <a href="/du-an/hoiana-resort-golf/">Hoiana Resort &amp; Golf</a> tại Nam Hội An (Duy Xuyên, Quảng Nam cũ – nay thuộc TP. Đà Nẵng), cách phố cổ Hội An khoảng 15 phút. Phân khu gồm <strong>198 biệt thự 3 – 9 phòng ngủ</strong>, mỗi căn có hồ bơi riêng, garage riêng và bàn giao đầy đủ nội thất. Bài viết tổng hợp từ tài liệu thông tin dự án của chủ đầu tư (05/2026).</p>
<!--hh-featured-->
<h2>Chủ đầu tư và quần thể Hoiana</h2>
<p>Chủ đầu tư là <strong>Công ty TNHH Phát triển Nam Hội An (HASD)</strong>, thành lập năm 2010, 100% vốn nước ngoài, trong đó 75% cổ phần thuộc VMS Group (Hồng Kông); New World Development (Hồng Kông) là đối tác tham gia phát triển. Hoiana là khu nghỉ dưỡng tích hợp tổng vốn khoảng <strong>4 tỷ USD</strong> (đã giải ngân khoảng 1,4 tỷ USD), trải trên gần 1.000 ha với <strong>4 km bờ biển</strong>.</p>
<p>Tiện ích đã vận hành trong quần thể: hơn 1.200 phòng khách sạn, hơn 25 nhà hàng và beach club, 5 spa, 3 hồ bơi lớn, 8 sân pickleball, sân golf Hoiana Shores 18 hố (7.004 yards, par 71, clubhouse 6.000 m²) do Robert Trent Jones Jr. thiết kế, trung tâm giải trí (KTV, bowling, bi-a, golf giả lập, khu trẻ em) mở từ 02/2026.</p>
<!--hh-dimg:1hHYHOYbTciyVJ5pcJYsK6mUAVXdN5dOE|Phối cảnh Marina Villa (loại F) – biệt thự 4 phòng ngủ trực diện biển (ảnh chủ đầu tư)-->
<h2>7 dòng biệt thự biển Hoiana Beach Villas</h2>
<table>
<thead><tr><th>Dòng biệt thự</th><th>Phòng ngủ</th><th>Đất (m²)</th><th>Sàn (m²)</th><th>Vườn mở rộng (m²)</th><th>Số căn</th></tr></thead>
<tbody>
<tr><td>Shore Villa (loại A)</td><td>3</td><td>350</td><td>263</td><td>100</td><td>36</td></tr>
<tr><td>Dune Villa (loại C)</td><td>3</td><td>544</td><td>352</td><td>170</td><td>70</td></tr>
<tr><td>Azure Villa (loại D)</td><td>4</td><td>630</td><td>398</td><td>270</td><td>46</td></tr>
<tr><td>Pearl Villa (loại E)</td><td>4</td><td>702</td><td>478</td><td>270</td><td>21</td></tr>
<tr><td>Marina Villa (loại F)</td><td>4</td><td>840</td><td>553</td><td>400</td><td>23</td></tr>
<tr><td>Patina Mansion (loại B)</td><td>7</td><td>2.208</td><td>1.655</td><td>1.345</td><td>1</td></tr>
<tr><td>Veranda Mansion (loại G)</td><td>9</td><td>3.132</td><td>2.329</td><td>1.600</td><td>1</td></tr>
</tbody>
</table>
<p>Diện tích vườn mở rộng có thể thay đổi theo vị trí từng căn. Biệt thự cao tối đa 2 tầng.</p>
<p>Nhìn vào bảng, biệt thự biển Hoiana chia thành ba nhóm rõ ràng: nhóm 3 phòng ngủ (Shore, Dune – 106 căn, chiếm hơn một nửa), nhóm 4 phòng ngủ (Azure, Pearl, Marina – 90 căn) và hai dinh thự độc bản. Diện tích sàn tăng gần tương ứng diện tích đất: Marina Villa có đất 840 m² gấp 2,4 lần Shore Villa 350 m², sàn 553 m² so với 263 m².</p>
<h2>Vị trí từng dòng biệt thự biển Hoiana</h2>
<ul>
<li><strong>Trực diện biển:</strong> Marina Villa, Patina Mansion và Veranda Mansion nằm dọc đường bờ biển riêng. Patina (7 phòng ngủ, gần 20 không gian chức năng, hồ bơi vô cực riêng) và Veranda (9 phòng ngủ, căn góc nhìn biển và sân golf, duy nhất có tầng mái rooftop) là hai dinh thự độc bản.</li>
<li><strong>Lùi phía sau, giữa vườn:</strong> Dune Villa và Azure Villa – không gian yên tĩnh giữa các khu vườn riêng.</li>
<li><strong>Kế biển, giáp sân golf:</strong> Pearl Villa, tầm nhìn hướng biển và thảm cỏ sân golf.</li>
<li><strong>Giữa mảng xanh nội khu:</strong> Shore Villa – dòng có mức giá tiếp cận tốt nhất.</li>
</ul>
<!--hh-dimg:1nqByEUObXTmBT82wWzPW6030AesKSUly|Sân vườn sau và hồ bơi riêng Azure Villa (loại D) (ảnh chủ đầu tư)-->
<!--hh-dimg:1DqIQXSNcuPYHfagIFaDg-gYumDWW2iJw|Phối cảnh Dune Villa (loại C) – biệt thự 3 phòng ngủ giữa vườn (ảnh chủ đầu tư)-->
<h2>Thiết kế biệt thự biển Hoiana: nhiệt đới đương đại, cảm hứng Hội An</h2>
<p>Kiến trúc theo phong cách nhiệt đới đương đại, lấy cảm hứng từ di sản Hội An và Chùa Cầu: các không gian sinh hoạt nối liền, mở ra vườn và hồ bơi. Nội thất tối giản với gỗ, đá tự nhiên, bề mặt đan thủ công và bảng màu trung tính. Cảnh quan theo ý tưởng năm giác quan – vườn hương liệu, cây bản địa, mặt nước và lối dạo.</p>
<!--hh-dimg:1TDX1HxC-PagWaNpcE67ID691Z8ZaXDtB|Phòng khách Azure Villa (loại D) (ảnh chủ đầu tư)-->
<!--hh-dimg:16CMsBN0-9IqWtqUBkFRsQrZ_P__j-Hxz|Sảnh vào nhìn ra hồ bơi riêng – Azure Villa (loại D) (ảnh chủ đầu tư)-->
<h2>Tiện ích riêng của phân khu biệt thự biển Hoiana</h2>
<ul>
<li>Hồ bơi riêng và garage riêng trong từng biệt thự.</li>
<li>Beach club với hồ bơi vô cực dọc bờ biển, nhà hàng The Garden.</li>
<li>Trung tâm chăm sóc sức khỏe: gym, yoga, spa; Kid's club.</li>
<li>Sảnh đón, lối vào riêng; concierge và an ninh 24/7; đơn vị vận hành chuyên nghiệp.</li>
<li>Cư dân dùng toàn bộ tiện ích của Hoiana Resort &amp; Golf: sân golf, nhà hàng, giải trí, chăm sóc sức khỏe.</li>
</ul>
<!--hh-dimg:1Ei1XH_OJtqdO36Pc4Jc8m-R5JTQILKZM|Marina Villa (loại F) – góc phối cảnh khác (ảnh chủ đầu tư)-->
<h2>Chọn dòng biệt thự biển Hoiana theo nhu cầu</h2>
<ul>
<li><strong>Gia đình 4 – 6 người nghỉ dưỡng vài tuần mỗi năm:</strong> Shore hoặc Dune Villa 3 phòng ngủ là đủ, chi phí vận hành, bảo trì hồ bơi và vườn thấp hơn.</li>
<li><strong>Đại gia đình nhiều thế hệ hoặc nhóm bạn:</strong> Azure, Pearl Villa 4 phòng ngủ với vườn mở rộng khoảng 270 m² cho sinh hoạt ngoài trời.</li>
<li><strong>Ưu tiên tầm nhìn biển, cho thuê phân khúc cao:</strong> Marina Villa trực diện biển; số lượng chỉ 23 căn nên quỹ căn hạn chế.</li>
<li><strong>Khách cần không gian tổ chức sự kiện riêng:</strong> Patina hoặc Veranda Mansion – mỗi loại chỉ 1 căn, cần trao đổi trực tiếp với chủ đầu tư.</li>
</ul>
<p>Nếu thích biệt thự cạnh sân golf hơn mặt biển, xem bài <a href="/vi-tri-hoiana-shores-golf-villas/">vị trí Hoiana Shores Golf Villas</a> ở Nam Hội An.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Biệt thự biển Hoiana phù hợp khách mua để nghỉ dưỡng và cho thuê trong một quần thể đã vận hành thật – khách sạn, golf, nhà hàng, beach club đều đang hoạt động, không phải chờ tiện ích hình thành. Số lượng chỉ 198 căn, mật độ xây dựng thấp, mỗi căn có hồ bơi và vườn riêng. Khi chọn căn, anh chị nên cân nhắc giữa nhóm trực diện biển (Marina) và nhóm giữa vườn (Dune, Azure) theo ngân sách và nhu cầu khai thác; hỏi kỹ phương án vận hành cho thuê, phí quản lý và tiến độ bàn giao trước khi xuống tiền.</p>
<p>Xem thêm ảnh phối cảnh, bảng loại căn tại <a href="/du-an/hoiana-beach-villas/">trang dự án Hoiana Beach Villas</a>. Nhận bảng giá, chính sách và hồ sơ dự án: <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p>Thông tin tổng quan về quần thể có thể tham khảo thêm tại <a href="https://cafeland.vn/du-an/khu-phuc-hop-hoiana-1382.html">CafeLand</a>; số liệu biệt thự biển Hoiana trong bài theo tài liệu chủ đầu tư.</p>
<p class="src">Nguồn: tài liệu thông tin dự án Hoiana Beach Villas của chủ đầu tư (05/2026), hoiana.com. Ảnh: phối cảnh của chủ đầu tư, mang tính minh họa.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Biệt thự biển Hoiana: 7 dòng villa, 198 căn, diện tích',
			'desc'      => 'Biệt thự biển Hoiana (Hoiana Beach Villas): 198 căn 3 – 9 phòng ngủ, đất 350 – 3.132 m², hồ bơi riêng, full nội thất. Vị trí từng dòng, tiện ích.',
			'points'    => array(
				'Biệt thự biển Hoiana gồm 198 căn 3 – 9 phòng ngủ: Shore, Dune, Azure, Pearl, Marina Villa, Patina và Veranda Mansion',
				'Đất 350 – 3.132 m², mỗi căn có hồ bơi riêng, garage riêng, bàn giao full nội thất',
				'Nằm trong Hoiana Resort & Golf gần 1.000 ha, 4 km bờ biển, cách phố cổ Hội An khoảng 15 phút',
			),
			'faq'       => array(
				array( 'Biệt thự biển Hoiana có bao nhiêu căn?', 'Hoiana Beach Villas có 198 biệt thự: Shore Villa 36 căn, Dune Villa 70, Azure Villa 46, Pearl Villa 21, Marina Villa 23, Patina Mansion 1 và Veranda Mansion 1.' ),
				array( 'Diện tích biệt thự biển Hoiana bao nhiêu?', 'Đất từ 350 m² (Shore Villa, 3 phòng ngủ) đến 840 m² (Marina Villa, 4 phòng ngủ); hai dinh thự Patina 2.208 m² và Veranda 3.132 m².' ),
				array( 'Dòng biệt thự biển Hoiana nào trực diện biển?', 'Marina Villa, Patina Mansion và Veranda Mansion nằm dọc bờ biển; Pearl Villa kế biển, giáp sân golf.' ),
				array( 'Ai là chủ đầu tư biệt thự biển Hoiana?', 'Công ty TNHH Phát triển Nam Hội An (HASD), 100% vốn nước ngoài, 75% cổ phần thuộc VMS Group (Hồng Kông).' ),
			),
		),
		'sources'  => array( 'https://www.hoiana.com/hoiana-beach-villas', 'https://cafeland.vn/du-an/khu-phuc-hop-hoiana-1382.html' ),
	);

	/* ---------------- 09/11 – Mặt bằng giá căn hộ Đà Nẵng: bảng hàng CĐT + giá rao + Biggee.vn ---------------- */
	$posts[] = array(
		'slug'     => 'mat-bang-gia-can-ho-da-nang-11-2026',
		'title'    => 'Mặt bằng giá căn hộ Đà Nẵng 11/2026: từ 21 đến gần 190 triệu/m² – bảng giá 30 dự án',
		'excerpt'  => 'Bảng giá căn hộ 30 dự án Đà Nẵng theo triệu/m²: bảng hàng chủ đầu tư The Legend 119 – 188, Capital Square 92 – 146, Newtown Diamond 67 – 120; dự án Sun từ FourS 45 – 68 đến Sun Solar 117 – 178; Liên Chiểu dưới 40 triệu/m².',
		'keyword'  => 'mặt bằng giá căn hộ Đà Nẵng',
		'keywords_extra' => array( 'giá căn hộ Đà Nẵng 2026', 'giá căn hộ Đà Nẵng theo m2', 'bảng giá chung cư Đà Nẵng', 'căn hộ ven sông Hàn giá bao nhiêu' ),
		'schedule' => '2026-11-09 14:00',
		'rev'      => 4, // 16/12: thêm link về bài cất nóc nhà đỗ xe Times Square.
		'category' => 'Thị trường',
		'tags'     => array( 'Giá căn hộ', 'Thị trường Đà Nẵng' ),
		'image'    => 'plugin:img/tin-tuc/mat-bang-gia-can-ho-da-nang-11-2026.jpg',
		'image_alt' => 'Biểu đồ mặt bằng giá căn hộ Đà Nẵng theo triệu/m², tháng 11/2026',
		'content'  => <<<HTML
<p><strong>Mặt bằng giá căn hộ Đà Nẵng</strong> tháng 11/2026 trải từ khoảng <strong>21 triệu/m²</strong> (nhà ở xã hội Liên Chiểu) đến gần <strong>190 triệu/m²</strong> (căn hộ hạng sang ven sông Hàn). Hoàng Hiệp tổng hợp từ 3 nguồn, ưu tiên theo thứ tự: <strong>bảng hàng / bảng giá chủ đầu tư</strong> mới nhất, <strong>giá rao thứ cấp</strong> tháng 7 – 10/2026, và <strong>bản đồ giá Biggee.vn</strong> cho các dự án còn lại.</p>
<!--hh-featured-->
<h2>Mặt bằng giá căn hộ Đà Nẵng theo dự án (triệu/m² thông thủy)</h2>
<table>
<thead><tr><th>Dự án</th><th>Khu vực</th><th>Giá (tr/m²)</th><th>Nguồn</th></tr></thead>
<tbody>
<tr><td><a href="/du-an/the-legend-da-nang/">The Legend</a></td><td>Ven sông Hàn, Hải Châu</td><td>119 – 188</td><td>Bảng hàng CĐT 09/2026, gồm VAT &amp; KPBT</td></tr>
<tr><td><a href="/du-an/times-square-da-nang/">Times Square</a></td><td>Võ Nguyên Giáp, Sơn Trà</td><td>150 – 181</td><td>Bảng giá tầng 5 – 15</td></tr>
<tr><td><a href="/du-an/sun-solar-residence/">Sun Solar</a></td><td>Ven sông Hàn, Sơn Trà</td><td>117 – 178</td><td>Bảng hàng quỹ đại lý tầng 7 – 19</td></tr>
<tr><td><a href="/du-an/nobu-da-nang/">Nobu Residences</a></td><td>Võ Nguyên Giáp, Sơn Trà</td><td>151 – 171</td><td>Giá rao 7 – 10/2026</td></tr>
<tr><td><a href="/du-an/capital-square-da-nang/">Capital Square</a></td><td>Ven sông Hàn, Sơn Trà</td><td>92 – 146</td><td>Bảng hàng CĐT 09/2026, gồm VAT &amp; KPBT</td></tr>
<tr><td><a href="/du-an/the-poet-residence-da-nang/">The Poet</a></td><td>Ven sông Hàn, Sơn Trà</td><td>92 – 139</td><td>Bảng hàng CĐT 01/09/2026, gồm VAT</td></tr>
<tr><td><a href="/du-an/sun-cosmo-residence/">Sun Cosmo</a></td><td>Ven sông Hàn, Ngũ Hành Sơn</td><td>83 – 130</td><td>Giá rao (ít tin)</td></tr>
<tr><td><a href="/du-an/sun-ponte-residence/">Sun Ponte</a></td><td>Cầu Rồng, Sơn Trà</td><td>83 – 130</td><td>Giá rao 7 – 10/2026</td></tr>
<tr><td><a href="/du-an/wyndham-soleil-da-nang/">Wyndham Soleil</a></td><td>Biển Mỹ Khê, Sơn Trà</td><td>74 – 130</td><td>Giá rao 7 – 10/2026</td></tr>
<tr><td><a href="/du-an/newtown-diamond-da-nang/">Newtown Diamond</a></td><td>Biển Ngũ Hành Sơn</td><td>67 – 120</td><td>Bảng hàng CĐT 09/2026, gồm VAT &amp; KPBT</td></tr>
<tr><td><a href="/du-an/sun-symphony-residence/">Sun Symphony</a></td><td>Ven sông Hàn, Sơn Trà</td><td>60 – 120</td><td>Giá rao trên sàn 21/10/2026</td></tr>
<tr><td><a href="/du-an/sun-costa-residence/">Sun Costa</a></td><td>Biển Mỹ Khê, Sơn Trà</td><td>70 – 105</td><td>Giá rao 7 – 10/2026</td></tr>
<tr><td><a href="/du-an/the-meridian-da-nang/">The Meridian</a></td><td>Hải Châu – Hòa Cường</td><td>86 – 89</td><td>Biggee.vn</td></tr>
<tr><td><a href="/du-an/peninsula-da-nang/">Peninsula</a></td><td>Ven sông Hàn, Sơn Trà</td><td>75 – 83</td><td>Niêm yết CĐT 25/07/2026</td></tr>
<tr><td><a href="/du-an/cora-tower/">Cora Tower</a></td><td>Hòa Xuân, Cẩm Lệ</td><td>59 – 83</td><td>Bảng hàng 10/2026, gồm VAT &amp; KPBT</td></tr>
<tr><td><a href="/du-an/spana-tower/">Spana Tower</a></td><td>Hòa Xuân, Cẩm Lệ</td><td>65 – 73</td><td>Bảng hàng 10/2026, gồm VAT &amp; KPBT</td></tr>
<tr><td><a href="/du-an/the-monarchy-da-nang/">The Monarchy</a></td><td>Ven sông Hàn, Sơn Trà</td><td>59 – 70</td><td>Biggee.vn</td></tr>
<tr><td><a href="/du-an/s-light-tower/">S-Light Tower</a></td><td>Hòa Xuân, Cẩm Lệ</td><td>58 – 69</td><td>Bảng hàng 10/2026, gồm VAT &amp; KPBT</td></tr>
<tr><td><a href="/du-an/regal-complex-da-nang/">Regal Complex</a></td><td>Khu Nam, Ngũ Hành Sơn</td><td>62 – 68</td><td>Biggee.vn</td></tr>
<tr><td>F.Home Apartment</td><td>Hải Châu</td><td>63 – 66</td><td>Biggee.vn</td></tr>
<tr><td><a href="/du-an/muong-thanh-luxury-da-nang-can-ho/">Chung cư Mường Thanh</a></td><td>Biển Võ Nguyên Giáp</td><td>60 – 64</td><td>Biggee.vn</td></tr>
<tr><td><a href="/du-an/ariyana-beach-resort-suites-da-nang/">Furama Condotel</a></td><td>Biển Ngũ Hành Sơn</td><td>59 – 155</td><td>Biggee.vn</td></tr>
<tr><td><a href="/du-an/fours-tower/">FourS Tower</a></td><td>Sun Riverpolis, Ngũ Hành Sơn</td><td>45 – 68</td><td>Giá rao 7 – 10/2026</td></tr>
<tr><td><a href="/du-an/fpt-plaza-4/">FPT Plaza 4</a></td><td>FPT City, Ngũ Hành Sơn</td><td>56 – 58</td><td>Biggee.vn</td></tr>
<tr><td><a href="/du-an/mia-center-point-da-nang/">MIA Center Point</a></td><td>Hòa Khánh, Liên Chiểu</td><td>48 – 57</td><td>Giỏ hàng CĐT 1/2026, gồm VAT</td></tr>
<tr><td><a href="/du-an/fpt-plaza-3/">FPT Plaza 3</a></td><td>FPT City, Ngũ Hành Sơn</td><td>51 – 55</td><td>Biggee.vn</td></tr>
<tr><td>Blue House</td><td>Sơn Trà</td><td>45 – 48</td><td>Biggee.vn</td></tr>
<tr><td><a href="/du-an/fpt-plaza-2/">FPT Plaza 2</a></td><td>FPT City, Ngũ Hành Sơn</td><td>45 – 46</td><td>Biggee.vn</td></tr>
<tr><td><a href="/du-an/hoa-binh-green-da-nang/">Hòa Bình Green</a></td><td>Sơn Trà</td><td>35 – 45</td><td>Biggee.vn</td></tr>
<tr><td>Hoàng Anh Gia Lai</td><td>Thanh Khê</td><td>34 – 39</td><td>Biggee.vn</td></tr>
<tr><td><a href="/du-an/the-ori-garden/">The Ori Garden</a></td><td>Liên Chiểu</td><td>35 – 37</td><td>Biggee.vn</td></tr>
<tr><td><a href="/du-an/ecohome-hoa-hiep-da-nang/">Ecohome Hòa Hiệp</a></td><td>Liên Chiểu</td><td>21 – 35</td><td>Biggee.vn</td></tr>
</tbody>
</table>
<p><strong>Cách đọc bảng mặt bằng giá căn hộ Đà Nẵng:</strong> giá bảng hàng chủ đầu tư là giá niêm yết (gồm VAT, phần lớn gồm 2% kinh phí bảo trì), chưa trừ chiết khấu – giá thực trả sau chính sách thường thấp hơn. Giá rao thứ cấp là giá người bán đưa ra, chưa phải giá giao dịch. Sun Saphia Residence đang chờ chủ đầu tư công bố giá nên chưa có trong bảng.</p>
<!--hh-img:img/sun-ponte/sun-ponte-thuc-te-11-2026-flycam-cau-rong.jpg|Ảnh thực tế flycam 11/2026: sông Hàn – cầu Rồng, nơi mặt bằng giá căn hộ Đà Nẵng cao nhất-->
<h2>Mặt bằng giá căn hộ Đà Nẵng chia theo 5 nhóm</h2>
<ul>
<li><strong>Trên 100 triệu/m²:</strong> căn hộ hạng sang ven sông Hàn và trục Võ Nguyên Giáp – The Legend, Times Square, Nobu, Sun Solar, phần căn cao cấp của Capital Square, The Poet, Sun Ponte, Sun Cosmo.</li>
<li><strong>80 – 100 triệu/m²:</strong> phần lớn căn của Newtown Diamond, Sun Symphony, Sun Costa, Wyndham Soleil, The Meridian.</li>
<li><strong>60 – 80 triệu/m²:</strong> Hòa Xuân (Cora, Spana, S-Light), Peninsula, The Monarchy, Regal Complex.</li>
<li><strong>40 – 60 triệu/m²:</strong> FourS Tower, FPT City, MIA Center Point, một số chung cư Sơn Trà.</li>
<li><strong>Dưới 40 triệu/m²:</strong> Liên Chiểu, Thanh Khê và nhà ở xã hội.</li>
</ul>
<h2>Vì sao mặt bằng giá căn hộ Đà Nẵng chênh lệch lớn?</h2>
<p>Khoảng cách từ dưới 40 đến gần 190 triệu/m² phản ánh bốn yếu tố. Thứ nhất là <strong>vị trí</strong>: dải ven sông Hàn và trục biển Võ Nguyên Giáp gần như hết quỹ đất mới, nên giá cao nhất. Thứ hai là <strong>thương hiệu và tiêu chuẩn bàn giao</strong>: căn hộ hàng hiệu, bàn giao nội thất cao cấp có giá mỗi m² cao hơn nhiều. Thứ ba là <strong>loại sản phẩm</strong>: căn hộ du lịch, condotel khác căn hộ chung cư để ở. Thứ tư là <strong>nguồn giá</strong>: bảng hàng mới của chủ đầu tư thường cao hơn giá chuyển nhượng các dự án đã bàn giao lâu năm.</p>
<p>Vì vậy, khi nói mặt bằng giá căn hộ Đà Nẵng "tăng" hay "giảm", anh chị nên hỏi đang so nhóm nào với nhóm nào. Một dự án mới ven sông Hàn mở bán giá cao không có nghĩa căn hộ Liên Chiểu cũng tăng theo cùng tốc độ.</p>
<h2>Nhận định của Hoàng Hiệp về mặt bằng giá căn hộ Đà Nẵng</h2>
<ul>
<li><strong>Sun Group có hàng ở mọi tầm giá:</strong> từ FourS Tower 45 – 68 triệu/m², Hòa Xuân 58 – 83, đến Sun Ponte, Sun Cosmo, Sun Solar trên 100 triệu/m² – anh chị có thể chọn theo ngân sách mà vẫn cùng một chủ đầu tư.</li>
<li><strong>Ven sông Hàn tiếp tục kéo mặt bằng giá căn hộ Đà Nẵng lên:</strong> bảng hàng mới của The Legend, Capital Square đều có căn trên 140 triệu/m², cao hơn rõ so với mặt bằng rao bán 6 – 12 tháng trước.</li>
<li><strong>So cùng loại giá:</strong> giá chủ đầu tư (chưa chiết khấu) nên so với giá chủ đầu tư; giá rao chuyển nhượng so với giá rao. Chênh 10 – 20 triệu/m² trong cùng dự án thường do tầng, view, nội thất.</li>
<li><strong>Kiểm tra dự án trước khi xuống tiền:</strong> dù mặt bằng giá căn hộ Đà Nẵng hấp dẫn đến đâu, anh chị nên tra cứu dự án trên <a href="https://thongtinbds.moc.gov.vn/">Hệ thống thông tin nhà ở và thị trường bất động sản của Bộ Xây dựng</a> và xem văn bản đủ điều kiện bán (xem <a href="/tra-cuu-ma-dinh-danh-bat-dong-san/">cách tra cứu</a>).</li>
</ul>
<p>Hoàng Hiệp cập nhật mặt bằng giá căn hộ Đà Nẵng định kỳ khi có bảng hàng mới. Anh chị cần bảng hàng chi tiết đúng tầm giá, hoặc so sánh 2 – 3 dự án cụ thể, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p>Xem thêm: <a href="/mat-bang-can-ho-mia-center-point/">mặt bằng căn hộ MIA Center Point: căn 2PN, Dual Key và duplex</a>.</p>
<p class="src">Nguồn: bảng hàng chủ đầu tư The Legend, Capital Square, Newtown Diamond (cập nhật 09/2026), bảng hàng / bảng giá các dự án Sun Group, The Poet, Times Square, Peninsula, MIA Center Point mà Hoàng Hiệp đang theo dõi; giá rao thứ cấp trên Batdongsan, Guland, Muaban, Cafeland, Thư viện Pháp luật (7 – 10/2026); bản đồ mặt bằng giá căn hộ Đà Nẵng của Biggee.vn (nhận 09/11/2026). Biểu đồ do Hoàng Hiệp vẽ.</p>
<p>Tin liên quan: <a href="/cat-noc-nha-do-xe-times-square/">cất nóc nhà đỗ xe Times Square</a> ngày 16/12/2026.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Mặt bằng giá căn hộ Đà Nẵng 11/2026: bảng giá 30 dự án',
			'desc'      => 'Mặt bằng giá căn hộ Đà Nẵng 11/2026 khoảng 21 – 188 triệu/m²: bảng hàng The Legend, Capital Square, Newtown Diamond, dự án Sun Group, Hòa Xuân.',
			'points'    => array(
				'Mặt bằng giá căn hộ Đà Nẵng khoảng 21 – 188 triệu/m² tùy khu vực và nguồn giá',
				'Bảng hàng CĐT 09/2026: The Legend 119 – 188, Capital Square 92 – 146, Newtown Diamond 67 – 120 triệu/m²',
				'Dự án Sun: FourS 45 – 68, Hòa Xuân 58 – 83, Sun Ponte, Sun Cosmo 83 – 130, Sun Solar 117 – 178 triệu/m²',
			),
			'faq'       => array(
				array( 'Mặt bằng giá căn hộ Đà Nẵng hiện bao nhiêu một m²?', 'Tháng 11/2026 khoảng 21 – 188 triệu/m²: dưới 40 triệu ở Liên Chiểu và nhà ở xã hội, 45 – 83 triệu ở FourS, FPT City, Hòa Xuân, và từ 90 đến gần 190 triệu ven sông Hàn, trục Võ Nguyên Giáp.' ),
				array( 'Dự án căn hộ nào đắt nhất Đà Nẵng?', 'Trong mặt bằng giá căn hộ Đà Nẵng, theo bảng hàng chủ đầu tư 09/2026, The Legend ven sông Hàn ở mức 119 – 188 triệu/m²; Times Square, Nobu Residences và Sun Solar cũng trên 150 triệu/m² ở nhóm căn cao nhất.' ),
				array( 'Căn hộ Hòa Xuân giá bao nhiêu?', 'Theo bảng hàng 10/2026 (gồm VAT và phí bảo trì): Cora Tower 59 – 83, Spana Tower 65 – 73, S-Light Tower 58 – 69 triệu/m².' ),
				array( 'Mặt bằng giá căn hộ Đà Nẵng trong bài lấy từ đâu?', 'Ưu tiên bảng hàng, bảng giá chủ đầu tư mới nhất; tiếp theo là giá rao thứ cấp tháng 7 – 10/2026 và bản đồ giá Biggee.vn cho các dự án còn lại. Đây là giá tham khảo, chưa phải giá giao dịch.' ),
			),
		),
		'sources'  => array( 'https://biggee.vn/', 'https://thongtinbds.moc.gov.vn/' ),
	);

	/* ---------------- 11/11 18:30 – Sự kiện giới thiệu Sun Saphia Residence 15/11 ---------------- */
	$posts[] = array(
		'slug'     => 'su-kien-gioi-thieu-sun-saphia-residence-15-11-2026',
		'title'    => 'Sự kiện giới thiệu Sun Saphia Residence Chủ nhật 15/11/2026 tại Sun Gallery Đà Nẵng: chương trình, quà bốc thăm, đăng ký tham dự',
		'excerpt'  => 'Sự kiện giới thiệu dự án Sun Saphia Residence diễn ra 09:00 Chủ nhật 15/11/2026 tại Sun Gallery Đà Nẵng, 01 Phan Đăng Lưu: giới thiệu Sun Group, dự án, tư vấn chuyên sâu và bốc thăm 5 phần quà. Chương trình chi tiết và cách đăng ký.',
		'keyword'  => 'sự kiện giới thiệu Sun Saphia Residence',
		'keywords_extra' => array( 'Sun Saphia Residence', 'Sun Gallery Đà Nẵng', 'sự kiện Sun Saphia 15/11', 'Chất sống tinh hoa giao hòa nắng biển' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-11-11 18:30',
		'rev'      => 2, // 15/11: chuẩn SEO 100/100.
		'category' => 'Tin dự án',
		'tags'     => array( 'Sun Saphia Residence', 'Sự kiện dự án', 'Sun Group' ),
		'image'    => 'plugin:img/tin-tuc/su-kien-sun-saphia-15-11.jpg',
		'image_alt' => 'Thư mời sự kiện giới thiệu Sun Saphia Residence 15/11/2026 tại Sun Gallery Đà Nẵng',
		'content'  => <<<HTML
<p>Chủ đầu tư tổ chức <strong>sự kiện giới thiệu Sun Saphia Residence</strong> với chủ đề <em>"Chất sống tinh hoa – Giao hòa nắng biển"</em> vào <strong>09:00 Chủ nhật 15/11/2026</strong> tại <strong>Sun Gallery Đà Nẵng, 01 Phan Đăng Lưu, Hòa Cường</strong>. Đây là buổi đầu tiên khách hàng được nghe trực tiếp giới thiệu tổng thể về {$saphia} – dự án căn hộ mặt biển đầu tiên của Sun Group tại Đà Nẵng – trước sự kiện bán hàng dự kiến ngày 05/12/2026.</p>
<!--hh-featured-->
<h2>Thông tin sự kiện giới thiệu Sun Saphia Residence</h2>
<table>
<tbody>
<tr><th>Thời gian</th><td>08:30 – 11:00, Chủ nhật 15/11/2026 (khai mạc 09:00)</td></tr>
<tr><th>Địa điểm</th><td>Sun Gallery Đà Nẵng – 01 Phan Đăng Lưu, Hòa Cường, Đà Nẵng</td></tr>
<tr><th>Chủ đề</th><td>Chất sống tinh hoa – Giao hòa nắng biển</td></tr>
<tr><th>Nội dung chính</th><td>Giới thiệu Sun Group, giới thiệu dự án, tư vấn chuyên sâu, bốc thăm trúng thưởng</td></tr>
<tr><th>Đăng ký</th><td>Gọi/Zalo Hoàng Hiệp 0904 567 009 để giữ chỗ và nhận tài liệu trước</td></tr>
</tbody>
</table>
<h2>Chương trình chi tiết</h2>
<table>
<thead><tr><th>Giờ</th><th>Nội dung</th></tr></thead>
<tbody>
<tr><td>08:30 – 09:00</td><td>Đón khách, tea break</td></tr>
<tr><td>09:00 – 09:15</td><td>Khai mạc</td></tr>
<tr><td>09:15 – 09:25</td><td>Giới thiệu về Tập đoàn Sun Group</td></tr>
<tr><td>09:25 – 10:15</td><td>Giới thiệu dự án Sun Saphia Residence</td></tr>
<tr><td>10:15 – 10:45</td><td>Tư vấn chuyên sâu</td></tr>
<tr><td>10:45 – 11:00</td><td>Bốc thăm trúng thưởng</td></tr>
<tr><td>11:00</td><td>Kết thúc</td></tr>
</tbody>
</table>
<!--hh-img:img/sun-saphia/sun-saphia-cdt-toa-thap-ngay.jpg|Phối cảnh tòa tháp 30 tầng được trình bày tại sự kiện giới thiệu Sun Saphia Residence, bên biển Sơn Thủy (ảnh chủ đầu tư)-->
<h2>Quà bốc thăm tại sự kiện giới thiệu Sun Saphia Residence</h2>
<ul>
<li><strong>01 giải Nhất:</strong> máy lọc không khí Sharp FP-J40E-W.</li>
<li><strong>02 giải Nhì:</strong> máy massage cổ Philips PPM3308.</li>
<li><strong>02 giải Ba:</strong> tai nghe Bluetooth chụp tai Sony WH-CH530.</li>
</ul>
<p>Quà dành cho khách tham dự sự kiện giới thiệu Sun Saphia Residence, bốc thăm lúc 10:45 – nên ở lại đến cuối chương trình.</p>
<h2>Nội dung dự án được trình bày tại sự kiện giới thiệu Sun Saphia Residence</h2>
<p>Theo tài liệu chủ đầu tư đã công bố tới tháng 11/2026, đây là những thông tin chính anh chị sẽ được giới thiệu:</p>
<ul>
<li><strong>Vị trí:</strong> giao lộ Võ Nguyên Giáp – Nguyễn Đức Thuận – Trường Sa, khu bãi tắm Sơn Thủy, phường Ngũ Hành Sơn; đối diện công viên, bãi tắm 2,45 ha thành phố đang đầu tư.</li>
<li><strong>Quy mô:</strong> 1 tòa 30 tầng, cao 114 m, 2 tầng hầm, 782 căn – 513 studio, 108 căn 1PN+, 133 căn 2PN; tầng 30 penthouse.</li>
<li><strong>Pháp lý:</strong> căn hộ thương mại dịch vụ, thời hạn 50 năm kể từ 17/09/2026; công trình cấp I, niên hạn 100 năm.</li>
<li><strong>Bàn giao:</strong> dự kiến 11/2028, liền tường trừ tủ bếp và thiết bị bếp; chiều cao tầng 3,5 m.</li>
<li><strong>Tiện ích:</strong> bể bơi view biển, gym, yoga, pilates, khối đế thương mại.</li>
<li><strong>Giá:</strong> giá dự kiến studio 30 m² tầng 15 khoảng 2,13 – 2,85 tỷ tùy dãy (chưa VAT, chưa 2% bảo trì); bảng giá chính thức công bố khi mở bán.</li>
</ul>
<!--hh-img:img/sun-saphia/sun-saphia-mat-bang-tang-3a-28-dien-tich.jpg|Mặt bằng tầng điển hình 3A – 28 Sun Saphia Residence: 28 căn mỗi sàn (bản vẽ chủ đầu tư, tham khảo)-->
<h2>Nên chuẩn bị gì trước sự kiện giới thiệu Sun Saphia Residence?</h2>
<ol>
<li><strong>Xác định mục đích mua</strong>: để ở, nghỉ dưỡng gia đình hay cho thuê – mỗi mục đích hợp loại căn và dãy căn khác nhau (xem <a href="/chon-can-sun-saphia-residence-day-mat-bien/">chọn dãy căn</a>, <a href="/tang-cao-hay-tang-thap-sun-saphia-residence/">chọn tầng</a>).</li>
<li><strong>Tính trước ngân sách</strong>: tổng tiền gồm VAT, 2% bảo trì, nội thất; nếu vay, hỏi trước hạn mức với ngân hàng (xem <a href="/vay-mua-sun-saphia-residence-tra-gop-hang-thang/">vay mua Sun Saphia Residence</a>).</li>
<li><strong>Ghi sẵn câu hỏi</strong>: phí quản lý, chính sách cho thuê, tiến độ thanh toán, điều kiện hoàn tiền giữ chỗ (xem <a href="/hoi-dap-sun-saphia-residence-ban-giao-cho-thue/">hỏi đáp Sun Saphia Residence</a>).</li>
<li><strong>Người nước ngoài</strong> lưu ý: chủ đầu tư không bán cho trường hợp có yếu tố nước ngoài (xem <a href="/nguoi-nuoc-ngoai-mua-can-ho-sun-saphia/">bài chi tiết</a>).</li>
<li><strong>Tra cứu thông tin dự án</strong> trên <a href="https://thongtinbds.moc.gov.vn/">hệ thống thông tin bất động sản của Bộ Xây dựng</a> và hỏi chủ đầu tư về các văn bản pháp lý đã có (xem <a href="/tra-cuu-ma-dinh-danh-bat-dong-san/">cách tra cứu</a>).</li>
</ol>
<h2>Sự kiện giới thiệu khác sự kiện bán hàng thế nào?</h2>
<p>Sự kiện giới thiệu Sun Saphia Residence ngày 15/11 tập trung vào thông tin tổng thể: thương hiệu chủ đầu tư, vị trí, quy mô, thiết kế, tiện ích và pháp lý dự kiến. Bảng giá chính thức, chính sách thanh toán và giỏ căn cụ thể thường chỉ được công bố tại sự kiện bán hàng (dự kiến 05/12/2026). Vì vậy, buổi 15/11 là lúc phù hợp để đặt câu hỏi, xem mặt bằng và khoanh vùng loại căn; còn quyết định chọn căn nên để sau khi có bảng giá và chính sách chính thức.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Sự kiện giới thiệu Sun Saphia Residence là dịp tốt để nghe trực tiếp chủ đầu tư và xem mô hình, tài liệu, trước khi bảng giá chính thức ra ở sự kiện bán hàng. Anh chị chưa cần quyết định ngay tại buổi này; nên ghi lại thông tin, so sánh dòng tiền và chọn trước 2 – 3 căn ưng ý. Hoàng Hiệp có mặt tại sự kiện, có thể đón và đi cùng anh chị để giải thích từng mục. Xem thêm <a href="/danh-gia-sun-saphia-residence-chi-tiet/">đánh giá chi tiết Sun Saphia Residence</a> và <a href="/chuan-bi-su-kien-ban-hang-sun-saphia/">7 việc nên chuẩn bị trước sự kiện bán hàng</a>.</p>
<p>Đăng ký tham dự, nhận tài liệu và bảng tính trước sự kiện: <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: thư mời sự kiện của chủ đầu tư (thời gian, địa điểm, chương trình, quà tặng); thông tin dự án theo tài liệu và buổi giải đáp của chủ đầu tư 10 – 11/2026. Chương trình có thể thay đổi theo thông báo của ban tổ chức.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Sự kiện giới thiệu Sun Saphia Residence 15/11/2026',
			'desc'      => 'Sự kiện giới thiệu Sun Saphia Residence 09:00 Chủ nhật 15/11/2026 tại Sun Gallery Đà Nẵng, 01 Phan Đăng Lưu: chương trình, quà bốc thăm, cách đăng ký.',
			'points'    => array(
				'Sự kiện giới thiệu Sun Saphia Residence: 09:00 Chủ nhật 15/11/2026 (đón khách từ 08:30), Sun Gallery Đà Nẵng – 01 Phan Đăng Lưu',
				'Giới thiệu Sun Group, giới thiệu dự án, tư vấn chuyên sâu',
				'Bốc thăm 5 phần quà cho khách tham dự lúc 10:45',
				'Sự kiện bán hàng dự kiến 05/12/2026 – bảng giá chính thức công bố khi mở bán',
			),
			'faq'       => array(
				array( 'Sự kiện giới thiệu Sun Saphia Residence diễn ra khi nào, ở đâu?', '09:00 Chủ nhật 15/11/2026 (đón khách từ 08:30) tại Sun Gallery Đà Nẵng, 01 Phan Đăng Lưu, Hòa Cường, Đà Nẵng.' ),
				array( 'Tham dự sự kiện giới thiệu Sun Saphia Residence có quà không?', 'Có bốc thăm trúng thưởng lúc 10:45 cho khách tham dự: 1 máy lọc không khí Sharp, 2 máy massage cổ Philips, 2 tai nghe Sony.' ),
				array( 'Đăng ký tham dự sự kiện giới thiệu Sun Saphia Residence thế nào?', 'Gọi hoặc nhắn Zalo Hoàng Hiệp 0904 567 009 để giữ chỗ và nhận tài liệu dự án trước sự kiện.' ),
			),
		),
		'sources'  => array( 'https://thongtinbds.moc.gov.vn/' ),
	);


	/* ---------------- 13/11 – Tra cứu thông tin dự án, mã định danh trên Hệ thống thông tin nhà ở và thị trường BĐS (Bộ Xây dựng) – anh Hiệp gửi nguồn ---------------- */
	$posts[] = array(
		'slug'     => 'tra-cuu-ma-dinh-danh-bat-dong-san',
		'old_slug' => array( 'tra-cuu-du-an-ma-dinh-danh-bat-dong-san-thongtinbds-moc-gov-vn' ),
		'title'    => 'Cách tra cứu dự án, mã định danh bất động sản trên cổng thông tin của Bộ Xây dựng trước khi đặt cọc',
		'excerpt'  => 'Hệ thống thông tin về nhà ở và thị trường bất động sản của Bộ Xây dựng (thongtinbds.moc.gov.vn) cho tra cứu mã định danh bất động sản, dự án được chủ đầu tư công khai trước khi kinh doanh, tổ chức dịch vụ và môi giới có chứng chỉ. Quý II/2026 hệ thống ghi nhận 1.938 dự án, 131 dự án đủ điều kiện bán nhà ở hình thành trong tương lai.',
		'keyword'  => 'tra cứu mã định danh bất động sản',
		'keywords_extra' => array( 'thongtinbds.moc.gov.vn', 'hệ thống thông tin nhà ở và thị trường bất động sản', 'kiểm tra dự án đủ điều kiện bán', 'Nghị định 357/2025/NĐ-CP', 'tra cứu chứng chỉ môi giới bất động sản' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-11-13 19:00',
		'rev'      => 2, // 15/11: chuẩn SEO 100/100.
		'category' => 'Pháp lý nhà đất',
		'tags'     => array( 'Pháp lý nhà đất', 'Mã định danh bất động sản', 'Kinh nghiệm mua nhà' ),
		'image'    => 'plugin:img/tin-tuc/tra-cuu-thong-tin-bds-bo-xay-dung.jpg',
		'image_alt' => 'Tra cứu mã định danh bất động sản và dự án trên Hệ thống thông tin nhà ở và thị trường bất động sản của Bộ Xây dựng',
		'content'  => <<<HTML
<p><strong>Tra cứu mã định danh bất động sản</strong> và thông tin dự án là bước nên làm trước khi đặt cọc. Nhiều anh chị hỏi Hoàng Hiệp: <em>"Làm sao biết dự án này đã được phép bán chưa?"</em>. Ngoài việc xem giấy tờ chủ đầu tư cung cấp, hiện nay người mua có thêm một kênh chính thức để đối chiếu: <strong>Hệ thống thông tin về nhà ở và thị trường bất động sản</strong> của Bộ Xây dựng tại địa chỉ <strong>thongtinbds.moc.gov.vn</strong>. Bài viết dưới đây giải thích hệ thống này là gì, cách tra cứu mã định danh bất động sản, dự án, môi giới và nên dùng thế nào khi mua nhà ở Đà Nẵng.</p>
<!--hh-featured-->
<h2>Hệ thống thông tin về nhà ở và thị trường bất động sản là gì?</h2>
<p>Đây là hệ thống do Bộ Xây dựng quản lý, theo báo chí đưa tin được đưa vào vận hành từ ngày 30/7/2026 theo <strong>Nghị định 357/2025/NĐ-CP</strong> ngày 31/12/2025 (hiệu lực từ 01/3/2026), thay cho hệ thống cũ theo Nghị định 94/2024/NĐ-CP. Hệ thống dùng để công khai thông tin dự án bất động sản, bất động sản đủ điều kiện đưa vào kinh doanh, giao dịch bất động sản, thông tin về tổ chức, cá nhân hoạt động trong lĩnh vực này, và cấp <strong>mã định danh điện tử</strong> cho bất động sản. Hệ thống cũng kết nối dữ liệu với các cơ sở dữ liệu đất đai, công chứng, xây dựng.</p>
<p>Theo các trang pháp luật tóm tắt Nghị định 357/2025/NĐ-CP (<a href="https://thuvienphapluat.vn/phap-luat-doanh-nghiep/bai-viet/tom-tat-nghi-dinh-357-ve-dinh-danh-bat-dong-san-tu-01-03-2026-nghi-dinh-357-2025-nd-cp-18049.html">Thư viện Pháp luật</a>), mã định danh là chuỗi ký tự số và chữ, tối đa 40 ký tự, cấp cho từng nhà ở hoặc phần diện tích sàn xây dựng; với nhà ở, mã được tạo tự động trên hệ thống. Nhờ đó, việc tra cứu mã định danh bất động sản giúp người mua biết tài sản đã được xác thực trên dữ liệu quốc gia hay chưa.</p>
<h2>Số liệu tổng quan trên hệ thống (quý II/2026, toàn quốc)</h2>
<table>
<thead><tr><th>Chỉ tiêu</th><th>Số liệu hiển thị trên trang chủ</th></tr></thead>
<tbody>
<tr><td>Tổng số dự án bất động sản</td><td>1.938 dự án</td></tr>
<tr><td>Bất động sản hình thành trong tương lai đủ điều kiện</td><td>59.073 bất động sản</td></tr>
<tr><td>Số lượng giao dịch bất động sản</td><td>100.005 giao dịch</td></tr>
<tr><td>Dự án nhà ở thương mại / nhà ở xã hội / du lịch, nghỉ dưỡng</td><td>1.580 / 875 / 63 dự án</td></tr>
<tr><td>Nhà ở thương mại: dự án đang triển khai xây dựng</td><td>1.297 dự án</td></tr>
<tr><td>Nhà ở thương mại: đủ điều kiện bán nhà ở hình thành trong tương lai</td><td>131 dự án</td></tr>
<tr><td>Nhà ở thương mại: số lượng bất động sản</td><td>867.583 căn/lô (388.863 nhà ở riêng lẻ, 478.720 căn chung cư)</td></tr>
</tbody>
</table>
<p>Một số ô (tổng mức đầu tư, giá trị giao dịch) hiện để trống trên hệ thống. Số liệu là tổng toàn quốc, phụ thuộc mức độ các địa phương và chủ đầu tư cập nhật; các tỉnh, thành vẫn đang được yêu cầu chuẩn hóa dữ liệu, nên chưa phản ánh đầy đủ thị trường.</p>
<h2>Tra cứu mã định danh bất động sản và những mục khác trên cổng</h2>
<table>
<thead><tr><th>Mục trên cổng</th><th>Dùng để làm gì</th></tr></thead>
<tbody>
<tr><td>Mã định danh điện tử</td><td>Tra cứu mã định danh bất động sản: danh sách tài sản đã được xác thực và gán mã định danh. Tra theo loại hình và khu vực; kết quả gồm mã dự án/công trình, mã thửa đất, loại hình, khu vực, chủ đầu tư</td></tr>
<tr><td>Bất động sản thương mại</td><td>Danh sách dự án bất động sản thương mại được chủ đầu tư công khai trước khi đưa vào kinh doanh</td></tr>
<tr><td>Nhà ở xã hội</td><td>Danh sách dự án nhà ở xã hội được chủ đầu tư công khai trước khi đưa vào kinh doanh</td></tr>
<tr><td>Tổ chức kinh doanh dịch vụ bất động sản</td><td>Lọc theo tỉnh/thành phố, loại hình, tình trạng – kiểm tra sàn giao dịch, công ty môi giới</td></tr>
<tr><td>Chứng chỉ hành nghề môi giới</td><td>Kiểm tra cá nhân môi giới có chứng chỉ hành nghề</td></tr>
<tr><td>Cá nhân được thụ hưởng chính sách hỗ trợ nhà ở</td><td>Tra cứu liên quan đối tượng mua, thuê nhà ở xã hội</td></tr>
<tr><td>Văn bản quy phạm pháp luật</td><td>Luật, nghị định, thông tư, quyết định liên quan nhà ở và kinh doanh bất động sản</td></tr>
</tbody>
</table>
<!--hh-img:img/da-nang/song-han-cau-quay-trung-tam-ve-dem.jpg|Sông Hàn và trung tâm Đà Nẵng về đêm – người mua căn hộ nên tra cứu mã định danh bất động sản và dự án trên hệ thống của Bộ Xây dựng trước khi đặt cọc (ảnh thực tế)-->
<h2>Tra cứu mã định danh bất động sản khi mua nhà ở Đà Nẵng: 5 bước Hoàng Hiệp hay làm</h2>
<ol>
<li><strong>Vào đúng địa chỉ:</strong> để tra cứu mã định danh bất động sản, gõ trực tiếp <a href="https://thongtinbds.moc.gov.vn/">thongtinbds.moc.gov.vn</a> (tên miền .gov.vn của Bộ Xây dựng). Không bấm link lạ gửi qua tin nhắn.</li>
<li><strong>Tra dự án:</strong> vào mục "Bất động sản thương mại" (hoặc "Nhà ở xã hội"), chọn khu vực Đà Nẵng, tìm theo tên dự án hoặc chủ đầu tư. Dự án được công khai trước khi kinh doanh là tín hiệu tốt; chưa thấy thì hỏi lại chủ đầu tư, không vội kết luận vì dữ liệu còn đang cập nhật.</li>
<li><strong>Đối chiếu với văn bản đủ điều kiện bán:</strong> với nhà ở hình thành trong tương lai, cần thêm văn bản của Sở Xây dựng thông báo nhà ở đủ điều kiện được bán – Sở Xây dựng Đà Nẵng cũng công bố danh sách này định kỳ.</li>
<li><strong>Kiểm tra người tư vấn:</strong> tra tên công ty dịch vụ bất động sản và chứng chỉ hành nghề môi giới của người đang tư vấn cho mình.</li>
<li><strong>Giữ lại kết quả tra cứu:</strong> chụp màn hình kèm ngày tra cứu, lưu cùng hồ sơ cọc để đối chiếu khi ký hợp đồng.</li>
</ol>
<h2>Cách tra cứu mã định danh bất động sản trên cổng</h2>
<p>Để tra cứu mã định danh bất động sản, anh chị vào mục "Mã định danh điện tử" trên trang chủ, chọn loại hình (nhà ở riêng lẻ, căn hộ chung cư, công trình…) và khu vực (tỉnh/thành, phường/xã), rồi xem danh sách tài sản đã được xác thực. Mỗi dòng kết quả cho biết mã dự án hoặc công trình, mã thửa đất, loại hình, khu vực và chủ đầu tư. Nếu căn hộ anh chị định mua thuộc một dự án đã có trong danh sách, đó là dữ liệu tốt để đối chiếu với hợp đồng.</p>
<p>Khi tra cứu mã định danh bất động sản không ra kết quả, chưa nên kết luận dự án có vấn đề: hệ thống mới vận hành từ 30/7/2026, nhiều địa phương và chủ đầu tư vẫn đang nhập dữ liệu. Khi đó, hãy hỏi chủ đầu tư dự án đã được cập nhật lên hệ thống chưa, và yêu cầu xem bản gốc các văn bản pháp lý.</p>
<h2>Lưu ý quan trọng khi tra cứu mã định danh bất động sản</h2>
<ul>
<li><strong>Kết quả tra cứu mã định danh bất động sản không thay hồ sơ pháp lý:</strong> vẫn cần xem quyết định chủ trương đầu tư, giấy phép xây dựng, văn bản đủ điều kiện bán, bảo lãnh ngân hàng (với nhà hình thành trong tương lai) và hợp đồng mẫu.</li>
<li><strong>Căn hộ thương mại dịch vụ, condotel</strong> như Sun Saphia Residence không phải "nhà ở" theo Luật Nhà ở, nên thủ tục và danh sách công khai có thể khác căn hộ chung cư – xem thêm <a href="/phap-ly-sun-saphia-residence-so-huu-bao-lau/">pháp lý Sun Saphia Residence</a>.</li>
<li><strong>Quy định bắt buộc dùng mã định danh trong mọi giao dịch</strong> (thay vì chỉ khuyến khích tra cứu mã định danh bất động sản) theo một số báo vẫn đang nằm trong dự thảo Luật Kinh doanh bất động sản sửa đổi, chưa phải quy định đã áp dụng cho mọi giao dịch nhà đất.</li>
<li><strong>Dữ liệu đang được cập nhật:</strong> TP Đà Nẵng đã có văn bản triển khai cơ sở dữ liệu nhà ở và thị trường bất động sản; theo báo chí, Sở Xây dựng đã cấp hơn 300 tài khoản cho cơ quan, đơn vị cập nhật dữ liệu.</li>
</ul>
<p>Xem thêm: <a href="/kiem-tra-phap-ly-quy-hoach-nha-dat-da-nang/">cách kiểm tra pháp lý, quy hoạch nhà đất Đà Nẵng</a>.</p>
<h2>Dự án Hoàng Hiệp hỗ trợ kiểm tra hồ sơ</h2>
<ul>
<li><a href="/du-an/sun-saphia-residence/">Sun Saphia Residence</a> – căn hộ thương mại dịch vụ mặt biển của Sun Group, sắp giới thiệu chính thức.</li>
<li><a href="/du-an/spana-tower/">Spana Tower Hòa Xuân</a> và <a href="/du-an/cora-tower/">Cora Tower</a> – căn hộ Sun Group ở Hòa Xuân, Hải Châu.</li>
<li><a href="/du-an/nobu-da-nang/">Nobu Residences Đà Nẵng</a> – căn hộ hàng hiệu ven biển Mỹ Khê.</li>
</ul>
<p>Anh chị cần Hiệp tra cứu mã định danh bất động sản giúp, tra một dự án, đối chiếu văn bản đủ điều kiện bán hoặc kiểm tra hồ sơ trước khi đặt cọc, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: Hệ thống thông tin về nhà ở và thị trường bất động sản – Bộ Xây dựng (thongtinbds.moc.gov.vn, số liệu trang chủ "Tổng quan thị trường quý II 2026", xem ngày 13/11/2026); Nghị định 357/2025/NĐ-CP theo tóm tắt của Thư viện Pháp luật, LuatVietnam, Cổng thông tin Chính phủ; thông tin vận hành hệ thống theo Tiền Phong, Báo Xây dựng; Đà Nẵng triển khai cơ sở dữ liệu theo VnEconomy.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Tra cứu mã định danh bất động sản 2026: cách làm 5 bước',
			'desc'      => 'Cách tra cứu mã định danh bất động sản, dự án công khai, môi giới có chứng chỉ trên thongtinbds.moc.gov.vn trước khi đặt cọc mua nhà ở Đà Nẵng.',
			'points'    => array(
				'Tra cứu mã định danh bất động sản trên thongtinbds.moc.gov.vn – Hệ thống Hệ thống thông tin về nhà ở và thị trường bất động sản của Bộ Xây dựng, vận hành theo Nghị định 357/2025/NĐ-CP',
				'Ngoài tra cứu mã định danh bất động sản, cổng cho xem dự án thương mại và nhà ở xã hội công khai trước khi kinh doanh, tổ chức dịch vụ, chứng chỉ môi giới',
				'Quý II/2026: 1.938 dự án, 131 dự án đủ điều kiện bán nhà ở hình thành trong tương lai, 100.005 giao dịch (toàn quốc)',
				'Kết quả tra cứu không thay hồ sơ pháp lý; vẫn cần văn bản đủ điều kiện bán của Sở Xây dựng',
			),
			'faq'       => array(
				array( 'Tra cứu mã định danh bất động sản ở đâu?', 'Tra cứu mã định danh bất động sản trên Hệ thống thông tin về nhà ở và thị trường bất động sản của Bộ Xây dựng tại thongtinbds.moc.gov.vn, mục "Mã định danh điện tử", lọc theo loại hình và khu vực.' ),
				array( 'Làm sao biết dự án đã được phép bán?', 'Tra danh sách dự án được chủ đầu tư công khai trước khi kinh doanh trên thongtinbds.moc.gov.vn và đối chiếu văn bản thông báo đủ điều kiện bán nhà ở hình thành trong tương lai của Sở Xây dựng.' ),
				array( 'Tra cứu mã định danh bất động sản không ra kết quả thì sao?', 'Dữ liệu đang được các địa phương và chủ đầu tư cập nhật, nên chưa có kết quả không có nghĩa dự án sai phạm. Hãy hỏi chủ đầu tư và xem bản gốc văn bản pháp lý, văn bản đủ điều kiện bán của Sở Xây dựng.' ),
				array( 'Mã định danh bất động sản là gì?', 'Theo Nghị định 357/2025/NĐ-CP, là chuỗi ký tự số và chữ tối đa 40 ký tự cấp cho từng nhà ở hoặc phần diện tích sàn xây dựng; với nhà ở, mã được tạo tự động trên hệ thống.' ),
				array( 'Có kiểm tra được môi giới bất động sản không?', 'Có. Cổng có mục tra cứu tổ chức kinh doanh dịch vụ bất động sản và danh sách cá nhân có chứng chỉ hành nghề môi giới.' ),
			),
		),
		'sources'  => array(
			'https://thongtinbds.moc.gov.vn/',
			'https://thuvienphapluat.vn/phap-luat-doanh-nghiep/bai-viet/tom-tat-nghi-dinh-357-ve-dinh-danh-bat-dong-san-tu-01-03-2026-nghi-dinh-357-2025-nd-cp-18049.html',
			'https://xaydungchinhsach.chinhphu.vn/tu-2026-gan-ma-dinh-danh-dien-tu-cho-bat-dong-san-119260120154236385.htm',
			'https://tienphong.vn/tiep-nhan-120-du-an-900-ho-so-bat-dong-san-tren-he-thong-moi-post1876224.tpo',
			'https://batdongsan.baoxaydung.vn/tung-buoc-hoan-thien-he-thong-du-lieu-nha-o-va-thi-truong-bat-dong-san-192260913200230575.htm',
			'https://vneconomy.vn/da-nang-lap-co-so-du-lieu-nha-o-va-thi-truong-bat-dong-san.htm',
		),
	);

	/* ---------------- 13/11 – FPT Plaza 3 hoàn thành cấp sổ hồng 100% căn hộ (anh Hiệp gửi thông báo CĐT + 6 ảnh) ---------------- */
	$posts[] = array(
		'slug'     => 'fpt-plaza-3-hoan-thanh-cap-so-hong-100-can-ho',
		'title'    => 'FPT Plaza 3 hoàn thành cấp sổ hồng cho 100% căn hộ sau khoảng 7 tháng bàn giao',
		'excerpt'  => 'Ngày 13/11/2026, Công ty CP Đô thị FPT Đà Nẵng (FPT City) thông báo hoàn thành cấp Giấy chứng nhận quyền sở hữu cho 100% căn hộ FPT Plaza 3, khoảng 7 tháng sau khi bàn giao (17/4/2026). Căn hộ đã có sổ có thể công chứng mua bán, thế chấp vay ngân hàng.',
		'keyword'  => 'sổ hồng FPT Plaza 3',
		'keywords_extra' => array( 'FPT Plaza 3', 'FPT City Đà Nẵng', 'căn hộ có sổ hồng Đà Nẵng', 'mua lại căn hộ FPT Plaza 3' ),
		'project'  => 'fpt-plaza-3',
		'schedule' => '2026-11-13 21:00',
		'rev'      => 2, // 15/11: chuẩn SEO 100/100.
		'category' => 'Tin dự án',
		'tags'     => array( 'FPT Plaza 3', 'FPT City', 'Pháp lý nhà đất' ),
		'image'    => 'plugin:img/tin-tuc/fpt-plaza-3-100-can-co-so-hong-11-2026.jpg',
		'image_alt' => 'Sổ hồng FPT Plaza 3: hoàn thành cấp cho 100% căn hộ ngày 13/11/2026',
		'content'  => <<<HTML
<p><strong>Sổ hồng FPT Plaza 3</strong> đã được cấp xong: ngày 13/11/2026, Công ty Cổ phần Đô thị FPT Đà Nẵng (FPT City) thông báo đã hoàn thành cấp Giấy chứng nhận quyền sở hữu cho 100% căn hộ FPT Plaza 3, khoảng 7 tháng sau khi dự án khánh thành và bàn giao căn hộ (17/4/2026). Với người đã mua, đây là mốc pháp lý cuối cùng: căn hộ đã có sổ riêng, đứng tên chủ sở hữu.</p>
<!--hh-featured-->
<!--hh-img:img/fpt-plaza-3/fpt-plaza-3-trao-so-11-2026-gia-dinh-3.jpg|Cư dân FPT Plaza 3 nhận Giấy chứng nhận quyền sở hữu căn hộ ngày 13/11/2026 (ảnh thực tế)-->
<h2>Các mốc pháp lý dẫn tới sổ hồng FPT Plaza 3</h2>
<table>
<thead><tr><th>Thời gian</th><th>Mốc</th></tr></thead>
<tbody>
<tr><td>25/09/2024</td><td>Sở Xây dựng Đà Nẵng có Thông báo 7190/SXD-QLN: nhà ở hình thành trong tương lai đủ điều kiện được bán</td></tr>
<tr><td>17/4/2026</td><td>Khánh thành và bàn giao căn hộ</td></tr>
<tr><td>13/11/2026</td><td>Chủ đầu tư thông báo hoàn thành cấp sổ hồng FPT Plaza 3 (Giấy chứng nhận quyền sở hữu) cho 100% căn hộ</td></tr>
</tbody>
</table>
<p>FPT Plaza 3 gồm 2 tháp W và E cao 25 tầng nổi, khoảng 837 căn hộ và shophouse khối đế, nằm ở trung tâm Khu đô thị FPT City (Ngũ Hành Sơn), cạnh quảng trường – công viên trung tâm. Khách Việt Nam được sở hữu lâu dài.</p>
<!--hh-img:img/fpt-plaza-3/fpt-plaza-3-trao-so-11-2026-thu-tuc-2.jpg|Quầy làm thủ tục trao Giấy chứng nhận cho cư dân FPT Plaza 3 tại văn phòng FPT City (ảnh thực tế 13/11/2026)-->
<h2>Có sổ hồng FPT Plaza 3, người mua được gì?</h2>
<ul>
<li><strong>Mua bán, chuyển nhượng qua công chứng:</strong> giao dịch thực hiện bằng hợp đồng công chứng và sang tên tại văn phòng đăng ký đất đai, không còn phải chuyển nhượng hợp đồng mua bán qua chủ đầu tư.</li>
<li><strong>Thế chấp vay ngân hàng bằng chính căn hộ:</strong> người mua lại có thể vay theo hạn mức ngân hàng định giá; chủ nhà cũng có thể dùng sổ để vay vốn.</li>
<li><strong>Cho thuê, đăng ký cư trú thuận lợi hơn:</strong> có giấy tờ sở hữu rõ ràng khi ký hợp đồng thuê, đăng ký tạm trú cho người thuê.</li>
<li><strong>Giảm rủi ro pháp lý:</strong> nhiều dự án tại Đà Nẵng phải chờ nhiều năm mới có sổ; với căn hộ đã có sổ, người mua kiểm tra được ngay thông tin trên giấy chứng nhận.</li>
</ul>
<h2>Kiểm tra sổ hồng FPT Plaza 3 khi mua lại</h2>
<p>Khi mua lại một căn đã có sổ hồng FPT Plaza 3, Hoàng Hiệp thường kiểm tra theo thứ tự sau:</p>
<ol>
<li><strong>Bản gốc giấy chứng nhận:</strong> đúng tên chủ sở hữu, số căn, diện tích, thời hạn sở hữu; đối chiếu với căn thực tế.</li>
<li><strong>Tình trạng thế chấp:</strong> nếu căn đang thế chấp ngân hàng, cần phương án giải chấp rõ ràng trước khi công chứng.</li>
<li><strong>Nghĩa vụ còn lại:</strong> phí quản lý, phí bảo trì, điện nước còn nợ; xác nhận của ban quản lý tòa nhà.</li>
<li><strong>Thuế, phí chuyển nhượng:</strong> thỏa thuận rõ bên nào nộp thuế thu nhập cá nhân, lệ phí trước bạ, phí công chứng.</li>
</ol>
<p>Theo <a href="https://thuvienphapluat.vn/van-ban/Bat-dong-san/Luat-Kinh-doanh-bat-dong-san-29-2023-QH15-530116.aspx">Luật Kinh doanh bất động sản 2023</a>, chủ đầu tư có trách nhiệm làm thủ tục để cơ quan nhà nước cấp giấy chứng nhận cho người mua nhà trong dự án. Vì thế, tiến độ sổ hồng FPT Plaza 3 là thước đo khá rõ về năng lực hoàn thiện pháp lý của chủ đầu tư.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<ul>
<li><strong>Tiến độ sổ hồng FPT Plaza 3 nhanh là điểm cộng lớn:</strong> khoảng 7 tháng từ bàn giao đến cấp sổ cho toàn bộ căn hộ là mốc tốt so với mặt bằng chung, giúp củng cố niềm tin với các dự án tiếp theo cùng chủ đầu tư tại FPT City.</li>
<li><strong>Thị trường mua lại FPT Plaza 3 sẽ minh bạch hơn:</strong> khi đã có sổ hồng FPT Plaza 3, giao dịch thứ cấp làm thủ tục như căn hộ hoàn thiện pháp lý; người mua nên kiểm tra sổ gốc, tình trạng thế chấp và nghĩa vụ tài chính còn lại trước khi đặt cọc.</li>
<li><strong>Phù hợp người mua để ở và cho thuê dài hạn:</strong> khu FPT City gần Đại học FPT, trường quốc tế, khu công nghệ – nhu cầu thuê từ sinh viên, chuyên gia, gia đình trẻ khá ổn định.</li>
</ul>
<h2>Dự án liên quan</h2>
<ul>
<li><a href="/du-an/fpt-plaza-3/">FPT Plaza 3</a> – xem pháp lý, mặt bằng, ảnh thực tế căn hộ bàn giao.</li>
<li><a href="/du-an/fpt-plaza-4/">FPT Plaza 4</a> – dự án căn hộ tiếp theo của FPT City.</li>
<li><a href="/du-an/fpt-city-da-nang/">Khu đô thị FPT City Đà Nẵng</a> – tổng quan khu đô thị.</li>
</ul>
<p>Xem thêm: <a href="/tra-cuu-ma-dinh-danh-bat-dong-san/">cách tra cứu dự án, mã định danh bất động sản trên cổng của Bộ Xây dựng</a> và <a href="/kiem-tra-phap-ly-quy-hoach-nha-dat-da-nang/">kiểm tra pháp lý nhà đất Đà Nẵng</a>.</p>
<p>Anh chị cần tìm căn FPT Plaza 3 đã có sổ để mua ở hoặc cho thuê, hoặc cần định giá căn đang sở hữu, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: thông báo của Công ty Cổ phần Đô thị FPT Đà Nẵng – FPT City ngày 13/11/2026 và ảnh sự kiện trao Giấy chứng nhận cho cư dân; Thông báo 7190/SXD-QLN ngày 25/09/2024 của Sở Xây dựng Đà Nẵng; thông tin dự án từ tài liệu chủ đầu tư.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Sổ hồng FPT Plaza 3: đã cấp cho 100% căn hộ (13/11/2026)',
			'desc'      => 'Sổ hồng FPT Plaza 3 đã cấp cho 100% căn hộ ngày 13/11/2026, khoảng 7 tháng sau bàn giao. Người mua được gì, cần kiểm tra gì khi mua lại căn có sổ.',
			'points'    => array(
				'13/11/2026: FPT City hoàn thành cấp sổ hồng FPT Plaza 3 cho 100% căn hộ',
				'Khoảng 7 tháng sau khánh thành, bàn giao (17/4/2026)',
				'Căn hộ có sổ: mua bán qua công chứng, thế chấp vay ngân hàng, sở hữu lâu dài với khách Việt Nam',
			),
			'faq'       => array(
				array( 'FPT Plaza 3 đã có sổ hồng chưa?', 'Có. Ngày 13/11/2026, chủ đầu tư FPT City thông báo đã hoàn thành cấp Giấy chứng nhận quyền sở hữu cho 100% căn hộ FPT Plaza 3.' ),
				array( 'FPT Plaza 3 bàn giao khi nào?', 'Dự án khánh thành và bàn giao căn hộ ngày 17/4/2026; sổ hồng FPT Plaza 3 được cấp xong khoảng 7 tháng sau.' ),
				array( 'Có sổ hồng FPT Plaza 3 thì vay ngân hàng được không?', 'Được. Căn hộ đã có giấy chứng nhận có thể thế chấp vay vốn theo hạn mức ngân hàng định giá, cả với chủ nhà hiện tại lẫn người mua lại.' ),
				array( 'Mua lại căn FPT Plaza 3 đã có sổ cần lưu ý gì?', 'Kiểm tra sổ gốc, tình trạng thế chấp, nghĩa vụ tài chính và phí quản lý còn nợ; giao dịch bằng hợp đồng công chứng và sang tên tại văn phòng đăng ký đất đai.' ),
			),
		),
		'sources'  => array(
			'https://hiephoangmt.com/du-an/fpt-plaza-3/',
			'https://thuvienphapluat.vn/van-ban/Bat-dong-san/Luat-Kinh-doanh-bat-dong-san-29-2023-QH15-530116.aspx',
		),
	);
	/* ---------------- 14/11 – Bài tiếng Anh (khách nước ngoài) – Nobu Residences Đà Nẵng ---------------- */
	$nobu_en = '<a href="/du-an/nobu-da-nang/en/">Nobu Residences Da Nang</a>';
	$cta_en  = '<p>For floor plans, current availability and an official price sheet for <a href="/du-an/nobu-da-nang/en/">Nobu Residences Da Nang</a>, contact <strong>Hoang Hiep – +84 904 567 009</strong> (phone, WhatsApp or Zalo). Private viewings at the sales gallery in Da Nang can be arranged on request.</p>';
	$posts[] = array(
		'slug'     => 'nobu-residences-da-nang-buyers-guide',
		'title'    => 'Nobu Residences Da Nang: A Buyer’s Guide to the Branded Residences on My Khe Beach',
		'excerpt'  => 'A clear guide to Nobu Residences Da Nang – the 43-storey beachfront tower by VCRE and Nobu Hospitality: residence types and sizes, indicative pricing, floor stacking, interiors, construction progress and what to check before you reserve.',
		'keyword'  => 'Nobu Residences Da Nang guide',
		'keywords_extra' => array( 'Nobu Residences Da Nang', 'Nobu Da Nang', 'branded residences Da Nang', 'My Khe Beach apartments', 'luxury condos Da Nang' ),
		'project'  => 'nobu-da-nang',
		'schedule' => '2026-11-14 19:00',
		'rev'      => 3, // 15/11: chuẩn SEO 100/100; 08/12: thời hạn đến 31/12/2060.
		'category' => 'Tin dự án',
		'tags'     => array( 'Nobu Đà Nẵng', 'English', 'Căn hộ hạng sang' ),
		'image'    => 'plugin:img/tin-tuc/nobu-residences-da-nang-buyers-guide.jpg',
		'image_alt' => 'Nobu Residences Da Nang guide – key figures for buyers',
		'content'  => <<<HTML
<div lang="en">
<p><strong>Nobu Residences Da Nang</strong> is the first Nobu-branded residential address in Vietnam: a 43-storey tower on the corner of Vo Van Kiet and Vo Nguyen Giap, directly facing My Khe Beach. Developed by VCRE (Viet Capital Real Estate) under licence from Nobu Hospitality – the lifestyle group founded by Robert De Niro, Chef Nobu Matsuhisa and Meir Teper – the tower combines 264 branded residences with a Nobu Hotel, the Nobu Restaurant and a rooftop sky bar. This Nobu Residences Da Nang guide sets out what is being built, what is for sale and what an international buyer should verify before committing.</p>
<!--hh-featured-->
<h2>Nobu Residences Da Nang guide: the project at a glance</h2>
<ul>
<li><strong>Developer:</strong> VCRE, through the project company Circle Point Real Estate JSC; main contractor Newtecons.</li>
<li><strong>Brand and operator:</strong> Nobu Hospitality.</li>
<li><strong>Address:</strong> 01 Vo Van Kiet Street, An Hai Ward, Da Nang – one minute from the sand.</li>
<li><strong>Scale:</strong> a site of approximately 3,000 m², around 48,510 m² of gross floor area, 43 storeys (approximately 186 m) above two basement levels.</li>
<li><strong>Components:</strong> 264 branded residences; a Nobu Hotel of approximately 200 keys including 18 suites; Nobu Restaurant; spa, wellness, conference and dining venues.</li>
<li><strong>Timing:</strong> construction began in Q2 2024; completion and handover are expected in 2027.</li>
</ul>

<h2>Why the location matters</h2>
<p>Beachfront land on Vo Nguyen Giap is effectively finite. The boulevard is lined with established five-star hotels, and new freehold-style residential towers directly on the beach are rare. From the tower, the Dragon Bridge and the Han River are around five minutes away, the Hai Chau city centre about ten and Da Nang International Airport roughly fifteen. For owners who intend to spend part of the year in the city – or to place the residence in a rental programme – that combination of beach, city and airport access is the core of the proposition.</p>

<h2>Nobu Residences Da Nang guide to residence types, sizes and pricing</h2>
<p>The collection is deliberately broad, from compact pieds-à-terre to full-floor-style homes in the sky:</p>
<table>
<thead><tr><th>Residence type</th><th>Indicative size</th></tr></thead>
<tbody>
<tr><td>Studio</td><td>approx. 42 – 43 m²</td></tr>
<tr><td>One Bedroom</td><td>approx. 62.5 – 71.1 m²</td></tr>
<tr><td>Two Bedroom</td><td>approx. 99.7 – 118.7 m²</td></tr>
<tr><td>Three Bedroom Dual Key</td><td>approx. 130.1 – 166.2 m²</td></tr>
<tr><td>Sky Villa (6 residences, private pool)</td><td>approx. 254 – 288 m²</td></tr>
<tr><td>Penthouse (2 residences)</td><td>approx. 372 m²</td></tr>
</tbody>
</table>
<p>Published figures place one-bedroom residences at approximately VND 6.6 – 9.1 billion, with a reference range of around VND 145 – 205 million per square metre depending on floor, view and layout. These numbers are indicative only; the developer issues an official price sheet for a specific residence at the time of reservation, and pricing for Sky Villas and penthouses is released privately.</p>
<p>The <strong>Dual Key</strong> layout deserves a particular mention. A three-bedroom residence can be lived in as one home or separated into two self-contained units with their own entrances – useful for multi-generational families, or for owners who wish to occupy one part while the other is let.</p>

<h2>Nobu Residences Da Nang guide to the tower layout</h2>
<p>The stacking places the private residences above the hotel, so residents enjoy the widest views and a separate address within the building:</p>
<ul>
<li><strong>Levels 1 – 6:</strong> arrival lobby and offices, spa and wellness (levels 3 – 4), conference (level 5) and the Taste of Asia restaurant (level 6).</li>
<li><strong>Levels 7 – 16:</strong> Nobu Hotel.</li>
<li><strong>Level 18:</strong> amenity floor with a heated infinity pool.</li>
<li><strong>Levels 19 – 36:</strong> branded residences.</li>
<li><strong>Levels 38 – 41:</strong> Sky Villas and penthouses.</li>
<li><strong>Levels 42 – 43:</strong> Nobu Restaurant and the Tsukimidai sky bar.</li>
</ul>
<p>Levels 17 and 37 are refuge floors. The full floor-by-floor allocation and diagram are on the {$nobu_en} page.</p>

<h2>Nobu Residences Da Nang guide: interiors and specification</h2>
<p>Residences are delivered fully finished in a Japandi palette – the meeting point of Japanese restraint and Scandinavian warmth that runs through every Nobu property. According to the project’s interior presentation, the specification includes herringbone timber flooring, a Wendelbo sofa set or equivalent, Serta Simmons mattresses, headboards upholstered in washi paper, imported marble kitchen countertops, a built-in coffee machine, Kohler sanitaryware and a Smeg refrigerator. As with any off-plan purchase, the binding specification is the one attached to your Sale and Purchase Agreement, so ask to see that appendix rather than relying on brochures.</p>

<h2>Nobu Residences Da Nang guide: construction progress</h2>
<p>Construction started in Q2 2024. The transfer slab was completed in early 2026, and by October 2026 the structure had reached level 22, with glass façade installation under way on levels 7 – 13 and mechanical, electrical and fire-protection works progressing to level 17. On that trajectory the developer continues to guide for completion in 2027. Monthly site photographs are published on the project page.</p>

<h2>Ownership and the rental programme</h2>
<p>This is the part of any Nobu Residences Da Nang guide that requires the most care. The project sits on commercial–service land with a land-use term running to 31 December 2060, so residences are owned for a fixed term, not freehold. Before you reserve, ask for written confirmation of:</p>
<ol>
<li>your eligibility to buy as a foreign individual or company, and the ownership certificate you will receive;</li>
<li>the ownership term that applies to your specific residence;</li>
<li>the payment schedule, handover standard and annual service charges;</li>
<li>the terms of the rental programme operated by Nobu Hospitality – revenue share, owner-use nights and exit provisions.</li>
</ol>
<p>For the general rules, the English translation of <a href="https://thuvienphapluat.vn/van-ban/EN/Bat-dong-san/Law-27-2023-QH15-Housing/597446/tieng-anh.aspx">Vietnam’s Housing Law 2023</a> is published by Thu Vien Phap Luat; background on the brand’s arrival in the city was reported by <a href="https://vnexpress.net/huyen-thoai-hollywood-dua-thuong-hieu-nobu-den-da-nang-4761311.html">VnExpress</a>.</p>
<p>Some sales materials cite an indicative rental yield of around 6% per year. Treat any such figure as an illustration until you have read the programme agreement itself. Our companion article, <a href="/branded-residences-da-nang-foreign-buyers/">Branded Residences in Da Nang: What Buyers Should Know</a>, explains the general legal framework for foreign purchasers in more detail.</p>

<h2>A reservation checklist from this Nobu Residences Da Nang guide</h2>
<ul>
<li><strong>Choose the stack before the price:</strong> residences on levels 19 – 36 differ mainly by view (direct sea, city and river, or corner), so shortlist two or three positions first.</li>
<li><strong>Ask for the official price sheet:</strong> figures in this Nobu Residences Da Nang guide are indicative; only the developer’s sheet for a named residence is binding.</li>
<li><strong>Read the payment schedule against progress:</strong> instalments should follow construction milestones, with the largest payment at handover.</li>
<li><strong>Get the rental programme in writing:</strong> revenue share, owner-use nights and exit terms belong in a signed agreement, not a brochure.</li>
</ul>
<h2>Who Nobu Residences Da Nang suits</h2>
<p>The project is best suited to buyers who value a globally recognised hospitality brand, a beachfront address and hotel-grade services, and who are comfortable with an off-plan timeline to 2027. Buyers seeking the lowest price per square metre in Da Nang, or immediate rental income, may find better-fitting options among completed buildings.</p>
{$cta_en}
<p>We update this Nobu Residences Da Nang guide as new construction milestones and official price sheets are released.</p>
<p class="src">Sources: developer project materials and interior presentation; developer construction updates to October 2026; project page at hiephoangmt.com. All figures are indicative and subject to change. This article is general information and not legal or financial advice.</p>
</div>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Nobu Residences Da Nang Guide 2026: Prices & Floor Plans',
			'desc'      => 'Nobu Residences Da Nang guide: 264 branded residences on My Khe Beach, studios to Sky Villas, indicative prices, floor stacking, progress, ownership.',
			'points'    => array(
				'Nobu Residences Da Nang guide: a 43-storey beachfront tower by VCRE and Nobu Hospitality, expected completion 2027',
				'264 residences from approx. 42 m² studios to 372 m² penthouses; six Sky Villas with private pools',
				'Key Nobu Residences Da Nang guide advice: confirm ownership term, foreign eligibility and rental programme terms in the SPA before reserving',
			),
			'faq'       => array(
				array( 'Where is Nobu Residences Da Nang?', 'As this Nobu Residences Da Nang guide explains, the tower stands at 01 Vo Van Kiet Street, on the corner of Vo Nguyen Giap, An Hai Ward, Da Nang – directly on My Khe Beach.' ),
				array( 'How much is a residence at Nobu Da Nang?', 'In this Nobu Residences Da Nang guide, published figures place one-bedroom residences at approximately VND 6.6 – 9.1 billion. Prices are indicative; an official price sheet is issued for each residence at reservation.' ),
				array( 'When will Nobu Residences Da Nang be completed?', 'Construction began in Q2 2024 and completion is expected in 2027. By October 2026 the structure had reached level 22.' ),
				array( 'Can foreigners buy at Nobu Residences Da Nang?', 'Foreign buyers may purchase within the quota allowed by the Housing Law 2023, but eligibility, quota availability and the ownership term must be confirmed in writing for the specific residence – the key point of this Nobu Residences Da Nang guide.' ),
			),
		),
		'sources'  => array(
			'https://hiephoangmt.com/du-an/nobu-da-nang/en/',
			'https://vnexpress.net/huyen-thoai-hollywood-dua-thuong-hieu-nobu-den-da-nang-4761311.html',
			'https://thuvienphapluat.vn/van-ban/EN/Bat-dong-san/Law-27-2023-QH15-Housing/597446/tieng-anh.aspx',
		),
	);

	$posts[] = array(
		'slug'     => 'branded-residences-da-nang-foreign-buyers',
		'title'    => 'Branded Residences in Da Nang: What International Buyers Should Know',
		'excerpt'  => 'How foreigners can own property in Vietnam, what a branded residence offers beyond a conventional condominium, how hotel rental programmes work and the due-diligence checklist we use with international clients in Da Nang.',
		'keyword'  => 'branded residences Da Nang',
		'keywords_extra' => array( 'foreigners buy property Vietnam', 'Da Nang property for foreigners', 'Nobu Residences Da Nang', 'Vietnam Housing Law 2023 foreign ownership' ),
		'project'  => 'nobu-da-nang',
		'schedule' => '2026-11-14 21:00',
		'rev'      => 2, // 15/11: chuẩn SEO 100/100.
		'category' => 'Thị trường',
		'tags'     => array( 'English', 'Pháp lý nhà đất', 'Nobu Đà Nẵng' ),
		'image'    => 'plugin:img/tin-tuc/branded-residences-da-nang-foreign-buyers.jpg',
		'image_alt' => 'Branded residences Da Nang – what international buyers should know',
		'content'  => <<<HTML
<div lang="en">
<p><strong>Branded residences Da Nang</strong> buyers are arriving in one of Southeast Asia’s most watched coastal cities: a modern airport with direct regional connections, a 30-kilometre urban beachfront and a steady pipeline of international hotel brands. The newest chapter is the <strong>branded residence</strong> – private homes that carry the name, design language and services of a luxury hospitality group. With {$nobu_en} now rising on My Khe Beach, international buyers are asking the same questions. This guide to branded residences Da Nang answers them in plain terms.</p>
<!--hh-featured-->
<h2>What are branded residences Da Nang buyers are looking at?</h2>
<p>A branded residence is a home developed in partnership with a hospitality or lifestyle brand. The brand licenses its name and design standards to the developer and, in most cases, its hotel company operates the building’s services – concierge, housekeeping, dining and, where offered, a rental programme. Owners pay a premium over comparable unbranded homes in exchange for three things: consistent quality, professional management and the resale appeal of a recognised name.</p>
<p>The market for branded residences Da Nang offers is still young. Most beachfront product to date has been either conventional condominiums or hotel apartments sold with a guaranteed-return scheme. A branded residence sits between the two: it is a home first, with the option to place it into a professionally managed rental pool.</p>

<h2>Can foreigners buy branded residences Da Nang developers offer?</h2>
<p>Yes – within limits. Under the <a href="https://thuvienphapluat.vn/van-ban/EN/Bat-dong-san/Law-27-2023-QH15-Housing/597446/tieng-anh.aspx">Housing Law 2023</a>, which took effect on 1 August 2024, foreign individuals with a valid visa and foreign-invested organisations may own housing in commercial housing projects outside areas restricted for defence and security. The key rules are:</p>
<ul>
<li><strong>Quota:</strong> foreigners may own no more than 30% of the apartments in a single apartment building, and no more than 250 landed houses within a ward-level administrative area.</li>
<li><strong>Term:</strong> individual foreign owners hold title for up to 50 years from the date the ownership certificate is issued, with the possibility of one extension of up to 50 years if requested before expiry.</li>
<li><strong>Purchase route:</strong> foreigners buy primary units from the developer or secondary units from other foreign owners; payment is made through a Vietnamese bank account.</li>
</ul>
<p>Two practical points follow. First, the quota is building-specific, so the developer must confirm that foreign allocation remains available for the residence you choose. Second, the rules for apartments on residential land differ from those for units built on commercial–service land, which is common for hotel-branded towers. In the latter case the ownership term is generally tied to the project’s land-use term, so it is essential to see what the project’s land documents actually say.</p>

<h2>Understanding rental programmes at branded residences Da Nang</h2>
<p>Many branded residences offer owners the option to place their home into a rental pool managed by the hotel operator. When it works well, the owner receives a share of net rental revenue while the operator handles marketing, guest services and maintenance. Before committing, read the programme agreement for:</p>
<ul>
<li>how revenue is shared and which costs are deducted before the split;</li>
<li>the number of nights owners may use their residence each year, and blackout dates;</li>
<li>furniture, fixtures and equipment reserves and who funds them;</li>
<li>the term of the programme and how an owner can exit.</li>
</ul>
<p>Be cautious with headline yields. A figure such as “6% per year” in sales materials is an illustration, not a contract, unless it is written into the agreement you sign and backed by an identified party.</p>

<h2>A due-diligence checklist for branded residences Da Nang</h2>
<p>For international clients considering branded residences Da Nang, we work through the following before any reservation deposit:</p>
<ol>
<li><strong>Project legal status:</strong> investment approval, land-use rights, construction permit and – for off-plan sales – the provincial housing authority’s notice that the project is eligible to sell future housing.</li>
<li><strong>Bank guarantee:</strong> for off-plan purchases, confirm the bank guarantee that protects buyers if the developer fails to deliver.</li>
<li><strong>Foreign eligibility and quota:</strong> written confirmation for the specific residence.</li>
<li><strong>Ownership term and certificate:</strong> what term applies and when the certificate is expected after handover.</li>
<li><strong>Payment schedule:</strong> instalments tied to construction milestones, and the handover payment.</li>
<li><strong>Specification:</strong> the finishes appendix attached to the Sale and Purchase Agreement.</li>
<li><strong>Running costs:</strong> service charges, sinking fund and rental-programme deductions.</li>
<li><strong>Exit:</strong> resale rules, including selling to foreign or Vietnamese buyers and the tax position.</li>
</ol>
<p>An independent Vietnamese lawyer can review the documents in English; we are happy to coordinate that process.</p>
<h2>Branded residences Da Nang versus a conventional condominium</h2>
<table>
<thead><tr><th></th><th>Branded residence</th><th>Conventional condominium</th></tr></thead>
<tbody>
<tr><td>Price per m²</td><td>Premium for brand, design and services</td><td>Set mainly by location and finishes</td></tr>
<tr><td>Management</td><td>Hotel operator or brand-approved manager</td><td>Building management company</td></tr>
<tr><td>Services</td><td>Concierge, housekeeping, dining, often a rental programme</td><td>Security, cleaning of common areas</td></tr>
<tr><td>Running costs</td><td>Higher service charges</td><td>Lower service charges</td></tr>
<tr><td>Resale appeal</td><td>Supported by a recognised name, if the brand stays</td><td>Depends on the building’s condition and location</td></tr>
</tbody>
</table>
<p>The comparison is not a verdict. For an owner who lives abroad and wants the home looked after, branded residences Da Nang projects offer convenience that a conventional building rarely matches. For a buyer focused on the lowest entry price, a well-located conventional condominium may be the better fit.</p>

<h2>Where Nobu Residences Da Nang fits among branded residences Da Nang</h2>
<p>Nobu Residences Da Nang is the clearest example of the branded-residence model in the city: 264 residences above a Nobu Hotel, with Nobu Restaurant on level 42 and a sky bar on level 43, directly on My Khe Beach. Residences range from approximately 42 m² studios to 372 m² penthouses, including six Sky Villas with private pools. Construction reached level 22 in October 2026, with completion expected in 2027. Published sources differ on the ownership term for this project, so the checklist above applies in full. Our <a href="/nobu-residences-da-nang-buyers-guide/">Nobu Residences Da Nang buyer’s guide</a> covers residence types, indicative pricing and the floor stacking in detail.</p>

<h2>The bottom line</h2>
<p>Buying branded residences Da Nang as a foreigner is entirely possible and increasingly common; background on the Nobu project was reported by <a href="https://vnexpress.net/huyen-thoai-hollywood-dua-thuong-hieu-nobu-den-da-nang-4761311.html">VnExpress</a>. The difference between a good purchase and a disappointing one usually lies in the documents rather than the view: confirm eligibility, tenure and rental terms in writing, and buy into a project whose developer and operator you can hold to account.</p>
{$cta_en}
<p class="src">Sources: Vietnam Housing Law 2023 (Law No. 27/2023/QH15), effective 1 August 2024; Real Estate Business Law 2023; developer materials for Nobu Residences Da Nang. This article is general information and not legal advice; regulations may change and their application depends on each project.</p>
</div>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Branded Residences Da Nang 2026: Guide for Foreign Buyers',
			'desc'      => 'Branded residences Da Nang for foreign buyers: ownership quotas and terms under the Housing Law 2023, rental programmes and a due-diligence checklist.',
			'points'    => array(
				'Branded residences Da Nang: foreigners may own up to 30% of apartments in a building, for up to 50 years with one possible extension',
				'Units on commercial–service land follow the project’s land-use term – check the land documents',
				'Read the rental programme agreement: revenue share, owner-use nights, reserves and exit terms',
			),
			'faq'       => array(
				array( 'Can foreigners buy an apartment in Da Nang?', 'Yes. Under the Housing Law 2023, foreign individuals with a valid visa may buy apartments in commercial housing projects outside restricted areas, within a 30% quota per building.' ),
				array( 'How long can a foreigner own property in Vietnam?', 'Up to 50 years from the date the ownership certificate is issued, with the possibility of one extension of up to 50 years.' ),
				array( 'Are rental yields guaranteed at branded residences Da Nang?', 'Only if a guarantee is written into the agreement you sign and backed by an identified party. Figures in sales materials are illustrations.' ),
			),
		),
		'sources'  => array(
			'https://hiephoangmt.com/du-an/nobu-da-nang/en/',
			'https://thuvienphapluat.vn/van-ban/EN/Bat-dong-san/Law-27-2023-QH15-Housing/597446/tieng-anh.aspx',
			'https://vnexpress.net/huyen-thoai-hollywood-dua-thuong-hieu-nobu-den-da-nang-4761311.html',
		),
	);
	/* ---------------- 18/11 – Casamia Balanca: phân tích giá trị ở, sự khác biệt của khu biệt thự compound tại Hội An (anh Hiệp yêu cầu) ---------------- */
	$casa = '<a href="/du-an/casamia-balanca-hoi-an/">Casamia Balanca</a>';
	$posts[] = array(
		'slug'     => 'biet-thu-compound-hoi-an-casamia-balanca',
		'title'    => 'Biệt thự compound Hội An: Casamia Balanca khác biệt ở đâu khi mua để ở?',
		'excerpt'  => 'Phân tích sâu Casamia Balanca theo từng hạng mục – vị trí sông Cổ Cò, quy hoạch compound 31,1 ha chỉ 363 sản phẩm, 5 công viên, clubhouse, kiến trúc, từng dòng biệt thự, pháp lý và chi phí – dưới góc nhìn giá trị ở cao cấp tại Hội An.',
		'keyword'  => 'biệt thự compound Hội An',
		'keywords_extra' => array( 'Casamia Balanca', 'biệt thự Hội An để ở', 'khu đô thị sinh thái Hội An', 'biệt thự ven sông Cổ Cò' ),
		'project'  => 'casamia-balanca-hoi-an',
		'schedule' => '2026-11-18 07:30',
		'rev'      => 2, // 18/11: thêm phân khu, số căn, thông số xây dựng, mật độ.
		'category' => 'Tin dự án',
		'tags'     => array( 'Casamia Balanca', 'Biệt thự Hội An', 'Compound' ),
		'image'    => 'plugin:img/casamia-balanca/casamia-balanca-toan-canh.jpg',
		'image_alt' => 'Toàn cảnh Casamia Balanca – biệt thự compound Hội An bên sông Cổ Cò',
		'content'  => <<<HTML
<p>Nói tới <strong>biệt thự compound Hội An</strong>, nhiều người nghĩ ngay tới căn nghỉ dưỡng trong resort để cho thuê. {$casa} của Tập đoàn Đạt Phương đi hướng khác: một khu đô thị sinh thái khép kín 31,1 ha bên sông Cổ Cò, đất ở tại đô thị đã có sổ hồng từng lô, thiết kế cho người <strong>ở thật</strong> – gia đình sống quanh năm, người làm việc từ xa, hoặc gia đình có ngôi nhà thứ hai ở Hội An. Bài này phân tích từng hạng mục để thấy sự khác biệt nằm ở đâu, kèm những điểm cần cân nhắc.</p>
<!--hh-featured-->
<h2>1. Vị trí biệt thự compound Hội An: giữa sông, rừng dừa và biển</h2>
<p>Dự án nằm ở khu Cồn Tiến, phường Hội An Đông (xã Cẩm Thanh cũ), thành phố Đà Nẵng: một mặt giáp sông Cổ Cò, hướng ra vịnh Cửa Đại, gần rừng dừa Bảy Mẫu – vùng thuộc Khu dự trữ sinh quyển Cù Lao Chàm – Hội An, và đi về phố cổ Hội An – di sản văn hóa thế giới được <a href="https://whc.unesco.org/en/list/948">UNESCO</a> công nhận. Lối vào chính là cổng chào hoa giấy từ đường Võ Chí Công, trục nối về sân bay Đà Nẵng và sân bay Chu Lai.</p>
<p>Điểm khác biệt của vị trí biệt thự compound Hội An này so với biệt thự trong phố là <strong>cảnh quan nước và cây xanh có sẵn</strong> – sông, kênh, rừng dừa – thay vì nhà liền kề san sát. Đổi lại, đây không phải khu trung tâm: đi chợ phố cổ, bệnh viện lớn, trường phổ thông vẫn phải đi xe, anh chị nên tự chạy thử quãng đường thực tế từ dự án tới nơi làm việc, trường học của con.</p>
<!--hh-img:img/casamia-balanca/casamia-balanca-toan-canh.jpg|Toàn cảnh Casamia Balanca – biệt thự compound Hội An bên sông Cổ Cò, hướng vịnh Cửa Đại (phối cảnh chủ đầu tư)-->
<h2>2. Quy hoạch biệt thự compound Hội An: 31,1 ha, chỉ 363 sản phẩm</h2>
<p>Theo thông tin chủ đầu tư, cả khu 31,1 ha chỉ có <strong>363 sản phẩm thấp tầng</strong>: 173 biệt thự đơn lập, 116 biệt thự song lập và 74 shophouse – bình quân khoảng 12 sản phẩm mỗi ha, dành phần lớn diện tích cho đường, kênh, công viên và tiện ích. Đây là khác biệt cốt lõi của một <strong>biệt thự compound Hội An</strong> so với dãy nhà phố chia lô: cư dân dùng chung một hệ cảnh quan rộng, không bị chèn bởi công trình cao tầng.</p>
<p>Mô hình compound còn thể hiện ở cách vận hành: một cổng chào chính, xe điện nội khu, bảo vệ, đường dạo bộ – đạp xe chạy giữa các công viên. Với gia đình có trẻ nhỏ hoặc người lớn tuổi, việc con đi xe đạp, ông bà đi bộ quanh hồ trong khu yên tĩnh là giá trị sống khó tìm ở phố.</p>
<!--hh-img:img/casamia-balanca/casamia-balanca-xe-dien-cong-bao-ve.jpg|Xe điện nội khu và cổng bảo vệ – vận hành khép kín của biệt thự compound Hội An Casamia Balanca-->
<h2>3. Ba phân khu của biệt thự compound Hội An và số căn từng dòng</h2>
<p>Tổng 363 sản phẩm của biệt thự compound Hội An này chia thành 3 phân khu (theo báo chí và tài liệu phân phối; một số trang ghi lệch vài căn giữa các dòng):</p>
<table>
<thead><tr><th>Phân khu</th><th>Số căn</th><th>Dòng sản phẩm</th><th>Vị trí trong khu</th></tr></thead>
<tbody>
<tr><td>La Suna Park</td><td>190</td><td>Park Home (97 căn), Park Villa và The Boutique (khoảng 46 – 47 căn mỗi dòng)</td><td>Bao quanh các công viên chủ đề, gần clubhouse</td></tr>
<tr><td>La Palma</td><td>106</td><td>Forestside Villa – biệt thự rừng dừa</td><td>Phía rừng dừa, yên tĩnh nhất khu</td></tr>
<tr><td>La Riva</td><td>67</td><td>Waterside Villa – biệt thự ven kênh, ven sông</td><td>Dọc kênh nội khu và sông Cổ Cò</td></tr>
</tbody>
</table>
<p>Cộng 190 + 106 + 67 = 363 căn, khớp quy mô 363 sản phẩm chủ đầu tư công bố khi khởi động dự án (<a href="https://baodautu.vn/tap-doan-dat-phuong-kick-off-du-an-casamia-balanca-hoi-an-d300612.html">Báo Đầu tư</a>).</p>
<h2>4. Thông số xây dựng biệt thự compound Hội An: lô, tầng, mật độ</h2>
<table>
<thead><tr><th>Hạng mục</th><th>Thông số (tham khảo)</th><th>Ghi chú</th></tr></thead>
<tbody>
<tr><td>Biệt thự song lập điển hình</td><td>Đất 178 m² (8 × 22,25 m)</td><td>Ví dụ lô 16 khu SL3, 178 m² trên sổ cấp tháng 8/2026</td></tr>
<tr><td>Biệt thự đơn lập điển hình</td><td>Đất 250 – 260 m² (10 × 25 m hoặc 10 × 26 m)</td><td>Lô góc, lô ven kênh – sông rộng hơn, tới khoảng 400 m²</td></tr>
<tr><td>Park Home</td><td>Đất 178 m², sàn 316,09 m², 3 phòng ngủ</td><td>Sân vườn quanh nhà; full nội thất chỉ từ 13,86 tỷ</td></tr>
<tr><td>Forestside Villa (mẫu BT1)</td><td>Đất 260 m², sàn khoảng 341 m², 4 phòng ngủ, 5 WC</td><td>Theo hồ sơ thiết kế công bố</td></tr>
<tr><td>Waterside Villa (La Riva)</td><td>Đất khoảng 178 – 424 m², sàn khoảng 300 – 330 m²</td><td>Hồ bơi riêng, bến thuyền trước nhà theo phối cảnh</td></tr>
<tr><td>Số tầng</td><td>3 tầng + 1 tầng kỹ thuật</td><td>Đồng bộ chiều cao toàn khu, không có cao tầng xen kẽ</td></tr>
<tr><td>Mật độ xây dựng</td><td>Phổ biến được công bố khoảng 37,5 – 38%</td><td>Các trang ghi khác nhau – nên đối chiếu quy hoạch 1/500 được duyệt</td></tr>
<tr><td>Hiện trạng bàn giao</td><td>Thô hoàn thiện mặt ngoài, hoặc kèm nội thất cơ bản</td><td>Theo phương án khách chọn trong chính sách 09/2026</td></tr>
</tbody>
</table>
<p>Với mật độ xây dựng tầm 38%, khoảng 62% diện tích còn lại dành cho đường, kênh, công viên, cây xanh – đây là nền tảng của một biệt thự compound Hội An đúng nghĩa: nhà không san sát, mỗi căn đều có sân vườn, các dãy nhà nhìn ra công viên hoặc mặt nước. Các thông số trên tổng hợp từ báo chí và hồ sơ thiết kế công bố; diện tích chính xác của từng lô theo bảng hàng và giấy chứng nhận.</p>
<h2>5. Năm công viên và clubhouse – tiện ích biệt thự compound Hội An dùng hằng ngày</h2>
<table>
<thead><tr><th>Hạng mục</th><th>Có gì (theo chủ đầu tư)</th><th>Giá trị khi ở</th></tr></thead>
<tbody>
<tr><td>Grand Central Park</td><td>Quảng trường, hồ vô cực, trạm đọc, co-working, coffee &amp; bistro, gym &amp; fitness, khu trò chơi</td><td>Nơi làm việc từ xa, gặp gỡ hàng xóm ngay trong khu</td></tr>
<tr><td>Bể bơi tiêu chuẩn Olympic</td><td>Kèm khu vui chơi trẻ em, gym ngoài trời</td><td>Trẻ học bơi, người lớn tập luyện quanh năm</td></tr>
<tr><td>Wellness Park</td><td>Vườn yoga, đường dạo sinh thái</td><td>Thói quen sống chậm, tập buổi sáng</td></tr>
<tr><td>Sport Park</td><td>Sân bóng rổ, hệ thống sân Pickleball</td><td>Thể thao cộng đồng cho cả gia đình</td></tr>
<tr><td>Floral Park, Nipa Park</td><td>Công viên hoa giấy; đường dạo rừng dừa, cầu cảng, lầu vọng cảnh</td><td>Không gian dạo bộ, chụp ảnh, ngắm sông</td></tr>
</tbody>
</table>
<p>Ngoài ra, quy hoạch biệt thự compound Hội An này còn có trung tâm thương mại, trường mầm non quốc tế, bungalow ven sông, khách sạn 5 sao, sky bar, trung tâm hội nghị và bến du thuyền. Đây là các hạng mục theo quy hoạch của chủ đầu tư; anh chị nên hỏi rõ hạng mục nào đã vận hành, hạng mục nào còn đang triển khai trước khi quyết định.</p>
<!--hh-img:img/casamia-balanca/casamia-balanca-yoga-bai-co.jpg|Yoga trên bãi cỏ trong công viên nội khu – nhịp sống cư dân Casamia Balanca (ảnh minh hoạ chủ đầu tư)-->
<h2>6. Kiến trúc và không gian sống trong biệt thự compound Hội An</h2>
<p>Dự án do VTN Architects / ENCITY thiết kế theo thông tin chủ đầu tư. Tinh thần chung là nhà mở ra sân vườn: phòng khách, bếp và phòng ăn nhìn ra vườn, ban công tầng trên đón gió sông, nhiều cây xanh quanh nhà. Với dòng Park Home, mỗi căn có <strong>đất 178 m², sàn 316,09 m²</strong> – đủ cho gia đình 3 thế hệ, có phòng làm việc riêng và sân vườn.</p>
<p>So với căn hộ hay biệt thự nghỉ dưỡng có nội thất "kiểu khách sạn", biệt thự compound Hội An cho phép chủ nhà tự hoàn thiện theo nếp sống của mình. Chủ đầu tư có cả phương án <strong>bàn giao thô</strong> (tự làm nội thất) và <strong>bàn giao nội thất cơ bản</strong>.</p>
<!--hh-img:img/casamia-balanca/casamia-balanca-phong-khach-view-vuon.jpg|Phòng khách nhìn ra vườn – không gian sống của biệt thự Casamia Balanca (ảnh minh hoạ chủ đầu tư)-->
<h2>7. Từng dòng biệt thự compound Hội An: chọn theo cách sống</h2>
<table>
<thead><tr><th>Dòng sản phẩm</th><th>Đặc điểm</th><th>Phù hợp</th></tr></thead>
<tbody>
<tr><td>Park Home (La Suna Park)</td><td>Nhà phố vườn 3 phòng ngủ ven các công viên chủ đề; đất 178 m², sàn 316,09 m²</td><td>Gia đình ở quanh năm, cần gần tiện ích chung</td></tr>
<tr><td>Park Villa, The Boutique (La Suna Park)</td><td>Biệt thự vườn, nhà phố kinh doanh trong lõi tiện ích</td><td>Gia đình muốn sân vườn rộng hơn; kết hợp kinh doanh nhỏ</td></tr>
<tr><td>Waterside Villa (La Riva)</td><td>Biệt thự ven kênh – sông, hồ bơi riêng, bến thuyền trước nhà (theo phối cảnh)</td><td>Người thích riêng tư, sống gần nước</td></tr>
<tr><td>Forestside Villa (La Palma)</td><td>Biệt thự rừng dừa 4 phòng ngủ, đất từ 260 m²</td><td>Người tìm sự yên tĩnh, gần thiên nhiên, ngôi nhà thứ hai</td></tr>
</tbody>
</table>
<!--hh-img:img/casamia-balanca/casamia-balanca-biet-thu-ven-kenh.jpg|Biệt thự ven kênh có hồ bơi riêng – dòng sản phẩm nổi bật của biệt thự compound Hội An Casamia Balanca (phối cảnh)-->
<h2>8. Pháp lý biệt thự compound Hội An: đất ở đô thị, sổ hồng từng lô</h2>
<p>Điểm khác biệt lớn nhất so với nhiều biệt thự nghỉ dưỡng ven biển (đất thương mại dịch vụ, thời hạn 50 năm) là Casamia Balanca thuộc <strong>đất ở tại đô thị</strong>. Tháng 8/2026, giấy chứng nhận quyền sử dụng đất đã được cấp cho các lô (ví dụ lô 16 khu SL3, 178 m², đất ở tại đô thị, sử dụng riêng). Trên sổ đứng tên chủ đầu tư, thời hạn ghi đến 18/06/2069; thời hạn khi sang tên cho người mua theo quy định hiện hành – anh chị nên kiểm tra cùng luật sư hoặc cùng Hiệp trước khi ký (xem thêm <a href="/phap-ly-so-hong-casamia-balanca/">pháp lý sổ hồng Casamia Balanca</a>).</p>
<h2>9. Chi phí sở hữu biệt thự compound Hội An và chính sách hiện hành</h2>
<ul>
<li><strong>Giá:</strong> Park Home full nội thất chỉ từ 13,86 tỷ (đã VAT); các dòng khác theo bảng hàng từng thời điểm.</li>
<li><strong>Chi phí sống ban đầu:</strong> miễn phí 2 năm phí quản lý khu đô thị và 1 năm Fitness &amp; Pool tại Clubhouse.</li>
<li><strong>Tài chính:</strong> phương án vay hỗ trợ 70%, hỗ trợ lãi suất 0% trong 24 tháng, ân hạn nợ gốc 24 tháng.</li>
<li><strong>Nếu chưa ở ngay:</strong> có chương trình chủ đầu tư thuê lại hoặc ủy thác vận hành (chi tiết tại <a href="/chinh-sach-ban-hang-casamia-balanca/">chính sách bán hàng Casamia Balanca</a>).</li>
</ul>
<h2>Sự khác biệt so với các lựa chọn khác ở Hội An</h2>
<table>
<thead><tr><th>Tiêu chí</th><th>Biệt thự compound Hội An (Casamia Balanca)</th><th>Biệt thự nghỉ dưỡng trong resort</th><th>Nhà phố trong phố cổ / ven phố</th></tr></thead>
<tbody>
<tr><td>Mục đích chính</td><td>Ở thật, ngôi nhà thứ hai</td><td>Cho thuê, nghỉ dưỡng ngắn ngày</td><td>Ở, kinh doanh nhỏ</td></tr>
<tr><td>Loại đất</td><td>Đất ở tại đô thị, có sổ từng lô</td><td>Thường là đất thương mại dịch vụ có thời hạn</td><td>Đất ở</td></tr>
<tr><td>Không gian chung</td><td>5 công viên, clubhouse, kênh – sông trong khu</td><td>Tiện ích resort, ưu tiên khách lưu trú</td><td>Ít không gian xanh, phố đông</td></tr>
<tr><td>Tự chủ khi ở</td><td>Cao – tự hoàn thiện, tự dùng quanh năm</td><td>Bị giới hạn bởi hợp đồng vận hành</td><td>Cao nhưng ồn, chật</td></tr>
</tbody>
</table>
<p>Xem thêm phần so sánh chi tiết với các dự án biệt thự nghỉ dưỡng tại <a href="/casamia-balanca-so-sanh-biet-thu-hoi-an/">so sánh biệt thự Hội An</a>.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<ul>
<li><strong>Giá trị nằm ở "cách sống" hơn là "dòng tiền":</strong> nếu mục tiêu chính là cho thuê ngắn ngày, nên so sánh kỹ với biệt thự nghỉ dưỡng có thương hiệu vận hành. Nếu mục tiêu là một ngôi nhà rộng, xanh, an toàn cho gia đình tại Hội An, mô hình biệt thự compound Hội An như Casamia Balanca là lựa chọn hiếm trên thị trường hiện nay.</li>
<li><strong>Đất ở có sổ là lợi thế dài hạn:</strong> dễ thế chấp, dễ chuyển nhượng hơn sản phẩm có thời hạn – nhưng vẫn cần kiểm tra kỹ thời hạn ghi trên sổ khi sang tên.</li>
<li><strong>Chọn vị trí lô kỹ:</strong> trong biệt thự compound Hội An, lô ven công viên tiện sinh hoạt, lô ven kênh – rừng dừa yên tĩnh, riêng tư; nên đi xem thực tế cả ban ngày lẫn buổi tối.</li>
<li><strong>Hỏi rõ tiến độ tiện ích:</strong> khách sạn, trung tâm thương mại, trường mầm non theo quy hoạch – nên biết hạng mục nào có trước khi dọn về ở.</li>
</ul>
<p>Muốn đi xem thực tế khu biệt thự compound Hội An này, nhận bảng hàng từng dòng sản phẩm, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: thông tin dự án và chính sách bán hàng của chủ đầu tư Tập đoàn Đạt Phương (<a href="https://casamiabalanca.com/">casamiabalanca.com</a>, chính sách áp dụng từ 09/09/2026); giấy chứng nhận quyền sử dụng đất cấp tháng 8/2026; Báo Đầu tư, CafeLand, hồ sơ thiết kế công bố (phân khu, diện tích, mật độ – các nguồn có chênh lệch nhỏ); UNESCO về Phố cổ Hội An. Ảnh: phối cảnh và ảnh minh hoạ của chủ đầu tư. Các hạng mục tiện ích theo quy hoạch, cần kiểm tra tiến độ thực tế.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Biệt thự compound Hội An: Casamia Balanca 31,1 ha',
			'desc'      => 'Biệt thự compound Hội An Casamia Balanca: 31,1 ha chỉ 363 sản phẩm, 5 công viên, clubhouse, đất ở có sổ từng lô – phân tích giá trị ở theo từng hạng mục.',
			'points'    => array(
				'Biệt thự compound Hội An Casamia Balanca: 31,1 ha bên sông Cổ Cò, chỉ 363 sản phẩm thấp tầng',
				'5 công viên chủ đề, bể bơi tiêu chuẩn Olympic, clubhouse, xe điện và bảo vệ nội khu',
				'Đất ở tại đô thị, sổ hồng từng lô cấp tháng 8/2026; Park Home full nội thất chỉ từ 13,86 tỷ',
			),
			'faq'       => array(
				array( 'Biệt thự compound Hội An Casamia Balanca có bao nhiêu sản phẩm?', '363 sản phẩm thấp tầng trên 31,1 ha: 173 biệt thự đơn lập, 116 biệt thự song lập và 74 shophouse, theo thông tin chủ đầu tư.' ),
				array( 'Casamia Balanca là đất ở hay đất nghỉ dưỡng?', 'Đất ở tại đô thị, giấy chứng nhận cấp cho từng lô tháng 8/2026. Thời hạn khi sang tên cho người mua theo quy định hiện hành – nên kiểm tra trước khi ký.' ),
				array( 'Tiện ích trong biệt thự compound Hội An này gồm những gì?', '5 công viên chủ đề (Wellness, Sport Park, Grand Central Park, Floral Park, Nipa Park), bể bơi tiêu chuẩn Olympic, hồ vô cực, gym, co-working, coffee; theo quy hoạch có thêm trung tâm thương mại, trường mầm non quốc tế, khách sạn 5 sao.' ),
				array( 'Casamia Balanca có mấy phân khu, mật độ xây dựng bao nhiêu?', '3 phân khu: La Suna Park (190 căn), La Palma (106 biệt thự rừng dừa) và La Riva (67 biệt thự ven kênh – sông). Mật độ xây dựng được công bố phổ biến khoảng 37,5 – 38%, nhà cao 3 tầng + 1 tầng kỹ thuật; nên đối chiếu quy hoạch 1/500 được duyệt.' ),
				array( 'Giá biệt thự compound Hội An Casamia Balanca từ bao nhiêu?', 'Park Home full nội thất chỉ từ 13,86 tỷ (đã VAT) theo chính sách từ 09/09/2026; các dòng khác theo bảng hàng từng thời điểm.' ),
			),
		),
		'sources'  => array(
			'https://casamiabalanca.com/',
			'https://whc.unesco.org/en/list/948',
			'https://baodautu.vn/tap-doan-dat-phuong-kick-off-du-an-casamia-balanca-hoi-an-d300612.html',
			'https://cafeland.vn/du-an/casamia-balanca-hoi-an-khu-do-thi-tai-da-nang-4680.html',
			'https://cvr.com.vn/project/casamia-balanca-hoi-an',
		),
	);
	/* ---------------- 18/11 – Masteri Rivera Danang: phân tích vị trí, sản phẩm, pháp lý, cách thanh toán (anh Hiệp yêu cầu; giá chỉ ghi tham khảo – liên hệ) ---------------- */
	$mas = '<a href="/du-an/masteri-da-nang/">Masteri Rivera Danang</a>';
	$posts[] = array(
		'slug'     => 'can-ho-masteri-rivera-danang-phan-tich',
		'title'    => 'Căn hộ Masteri Rivera Danang: phân tích vị trí, sản phẩm, pháp lý và cách thanh toán',
		'excerpt'  => 'Phân tích căn hộ Masteri Rivera Danang – dự án đầu tiên của Masterise Homes tại Đà Nẵng: vị trí Quy Mỹ nhìn sông Cẩm Lệ, 2 tháp 39 tầng, cơ cấu căn 1PN+ đến Dual Key, pháp lý và các phương án thanh toán.',
		'keyword'  => 'căn hộ Masteri Rivera Danang',
		'keywords_extra' => array( 'Masteri Đà Nẵng', 'Masterise Homes Đà Nẵng', 'căn hộ Hải Châu', 'căn hộ Dual Key Đà Nẵng' ),
		'project'  => 'masteri-da-nang',
		'schedule' => '2026-11-18 09:45',
		'rev'      => 3, // 28/11: tên đường Trần Đăng Ninh. 19/11: nạp lại ảnh chèn giữa bài sau khi cài 2.20.319.
		'category' => 'Tin dự án',
		'tags'     => array( 'Masteri Rivera Danang', 'Masterise Homes', 'Căn hộ Hải Châu' ),
		'image'    => 'plugin:img/masteri-rivera-danang/masteri-rivera-danang-ho-boi-phoi-canh.jpg',
		'image_alt' => 'Hồ bơi resort căn hộ Masteri Rivera Danang (phối cảnh Masterise Homes)',
		'content'  => <<<HTML
<p><strong>Căn hộ Masteri Rivera Danang</strong> là sản phẩm đầu tiên Masterise Homes đưa ra tại Đà Nẵng, sau chuỗi dự án Masteri ở Hà Nội và TP.HCM. Bài này Hoàng Hiệp phân tích theo bốn câu hỏi người mua hay đặt ra nhất: vị trí có gì, sản phẩm gồm những loại căn nào, pháp lý tới đâu và thanh toán theo cách nào. Giá bán thay đổi theo từng đợt nên chỉ ghi tham khảo – cần bảng giá đang áp dụng, anh chị liên hệ trực tiếp.</p>
<!--hh-featured-->
<h2>1. Vị trí căn hộ Masteri Rivera Danang: Quy Mỹ, nhìn sông Cẩm Lệ</h2>
<p>Dự án nằm ở số 50 Quy Mỹ, khu Hòa Cường Nam (Hải Châu), có ba mặt tiền Quy Mỹ – Trần Đăng Ninh – Nguyễn Lộ Trạch. Theo phối cảnh chủ đầu tư, hai tháp A và B nhìn ra sông Cẩm Lệ, ngay cạnh Cung thể thao Tiên Sơn. Khu vực quanh căn hộ Masteri Rivera Danang là khu dân cư đã hình thành lâu, đường sá, trường học, chợ đều có sẵn – khác với nhiều dự án mới ở ven đô phải chờ hạ tầng.</p>
<p>Từ căn hộ Masteri Rivera Danang, đi Lotte Mart và Asia Park (Sun World Đà Nẵng Wonders) chỉ vài phút; ra đường 2/9, cầu Rồng và trung tâm Hải Châu khoảng 10 phút; sân bay quốc tế Đà Nẵng cũng khoảng 10 phút (ước tính theo bản đồ, giờ bình thường). Với người làm việc ở trung tâm hoặc gia đình có con đi học trong quận Hải Châu, đây là điểm cộng lớn.</p>
<p>Điểm cần lưu ý: hướng nhìn sông Cẩm Lệ phụ thuộc tháp và vị trí căn. Căn nhìn sông, nhìn Cung thể thao Tiên Sơn hay nhìn vào nội khu có trải nghiệm khác nhau, nên khi chọn căn nên xem mặt bằng tầng và đứng tại công trường để hình dung hướng nhìn thực tế.</p>
<!--hh-img:img/masteri-rivera-danang/masteri-rivera-danang-ho-boi-phoi-canh.jpg|Hồ bơi resort trên tầng 4 – tiện ích nổi bật của căn hộ Masteri Rivera Danang (phối cảnh chủ đầu tư Masterise Homes)-->
<h2>2. Quy mô và tên pháp lý của dự án</h2>
<p>Theo thông tin công bố khi ra mắt (tháng 5/2025), dự án rộng khoảng 18.296 m², vốn đầu tư hơn 3.300 tỷ đồng, gồm 2 tòa tháp 39 tầng nổi và 2 tầng hầm, gần 1.200 căn hộ. Khối đế tầng 1 – 3 là thương mại (shophouse, trung tâm thương mại khoảng 2.500 m²), tầng 4 dành cho hồ bơi resort, vườn dạo bộ và sân chơi trẻ em, tổng cộng khoảng 31 tiện ích nội khu.</p>
<p>Trên hồ sơ pháp lý, dự án có tên "Dự án khu chung cư cao tầng, văn phòng thương mại và nhà ở Tuyên Sơn"; pháp nhân chủ đầu tư là Công ty CP Phát triển Nhà Tuyên Sơn, còn Masteri Rivera Danang là tên thương mại do Masterise Homes phát triển. Khi đọc hợp đồng mua bán căn hộ Masteri Rivera Danang, anh chị sẽ thấy tên pháp nhân này – không phải tên thương hiệu.</p>
<h2>3. Sản phẩm căn hộ Masteri Rivera Danang gồm những loại nào?</h2>
<p>Cơ cấu căn trải từ nhỏ tới lớn, diện tích khoảng 47 – 113 m², phù hợp cả người mua lần đầu lẫn gia đình nhiều thế hệ:</p>
<table>
<thead><tr><th>Loại căn</th><th>Diện tích tham khảo</th><th>Phù hợp</th></tr></thead>
<tbody>
<tr><td>1PN+</td><td>Khoảng 47 m²</td><td>Người trẻ, vợ chồng mới cưới, cho thuê dài hạn</td></tr>
<tr><td>2PN và 2PN+</td><td>Khoảng 67 – 68 m² trở lên</td><td>Gia đình 3 – 4 người, nhu cầu ở thực phổ biến nhất</td></tr>
<tr><td>3PN</td><td>Lớn hơn 2PN+</td><td>Gia đình đông người, cần phòng làm việc riêng</td></tr>
<tr><td>Dual Key</td><td>Khoảng 101 m² thông thủy</td><td>Ở một phần, cho thuê một phần; gia đình ở cùng ông bà</td></tr>
</tbody>
</table>
<p>Trong các dòng căn hộ Masteri Rivera Danang, đáng chú ý nhất là căn Dual Key: một căn hộ có hai cửa vào riêng, chia thành hai không gian độc lập. Gia đình có thể ở phần lớn và cho thuê phần nhỏ, hoặc để bố mẹ ở riêng mà vẫn gần nhau. Đây là kiểu sản phẩm còn ít tại Đà Nẵng, nên căn hộ Masteri Rivera Danang loại Dual Key thường được hỏi nhiều.</p>
<p>Về tiêu chuẩn bàn giao, chủ đầu tư công bố hoàn thiện sàn, trần, tường và nội thất cơ bản. Danh mục vật liệu cụ thể từng loại căn nên xin bản phụ lục kèm hợp đồng để đối chiếu khi nhận nhà.</p>
<h2>4. Pháp lý và tiến độ xây dựng</h2>
<ul>
<li><strong>Đủ điều kiện bán:</strong> dự án đã có văn bản đủ điều kiện bán nhà ở hình thành trong tương lai của Sở Xây dựng Đà Nẵng trước khi mở bán.</li>
<li><strong>Hình thức sở hữu:</strong> người Việt Nam sở hữu lâu dài; người nước ngoài sở hữu tối đa 50 năm theo Luật Nhà ở (trong giới hạn số căn được phép).</li>
<li><strong>Tiến độ:</strong> ra mắt tháng 5/2025, tổng thầu Central (Centralcons), cất nóc 2 tòa tháp tháng 12/2025; bàn giao dự kiến quý III/2026 (một số nguồn ghi quý IV/2026).</li>
</ul>
<p>Người mua căn hộ Masteri Rivera Danang nên hỏi rõ thời điểm bàn giao thực tế của tháp mình chọn và lộ trình cấp sổ hồng, vì đây là hai mốc ảnh hưởng trực tiếp tới dòng tiền thanh toán đợt cuối.</p>
<h2>5. Cách thanh toán căn hộ Masteri Rivera Danang</h2>
<p>Qua các đợt chính sách đã áp dụng, chủ đầu tư thường cho chọn ba phương án:</p>
<ul>
<li><strong>Thanh toán theo tiến độ chuẩn:</strong> đặt trước, ký thỏa thuận rồi chia nhiều đợt theo tiến độ xây dựng, đợt lớn cuối cùng khi nhận nhà. Phù hợp người có dòng tiền đều.</li>
<li><strong>Thanh toán sớm:</strong> trả phần lớn giá trị trong vài đợt đầu để nhận mức chiết khấu cao hơn. Phù hợp người có sẵn vốn và muốn giảm tổng chi phí.</li>
<li><strong>Kết hợp vay ngân hàng:</strong> khách trả phần đầu, ngân hàng giải ngân phần còn lại, chủ đầu tư hỗ trợ lãi suất trong một thời gian nhất định. Phù hợp người mua ở thực cần đòn bẩy.</li>
</ul>
<p>Ngoài ra, các đợt chính sách thường có ưu đãi thêm cho khách hàng là người Đà Nẵng. Mức đặt cọc, tỷ lệ chiết khấu, tỷ lệ vay và thời gian hỗ trợ lãi suất <strong>thay đổi theo từng đợt</strong>, nên trước khi quyết định, anh chị nên yêu cầu phiếu tính giá theo đúng căn và đúng phương án mình chọn để so sánh tổng tiền thực trả.</p>
<h2>6. Giá căn hộ Masteri Rivera Danang: tham khảo, liên hệ</h2>
<p>Giá căn hộ Masteri Rivera Danang phụ thuộc loại căn, tầng, hướng nhìn và phương án thanh toán; mỗi đợt chính sách lại khác nhau. Vì vậy Hoàng Hiệp không ghi con số cố định trong bài này. Để có giá tham khảo đang áp dụng và giỏ hàng căn còn lại, anh chị xem trang dự án {$mas} hoặc gọi/Zalo trực tiếp. Bài <a href="/masteri-da-nang-gia-tien-do-ban-giao/">tiến độ Masteri Đà Nẵng</a> có thêm mốc xây dựng các giai đoạn trước.</p>
<h2>7. Nhận định của Hoàng Hiệp</h2>
<ul>
<li><strong>Điểm mạnh:</strong> thương hiệu chủ đầu tư lớn, vị trí trong lõi Hải Châu đã có hạ tầng, sản phẩm đa dạng có Dual Key, tiến độ xây dựng nhanh (cất nóc sau khoảng 7 tháng kể từ ra mắt).</li>
<li><strong>Cần cân nhắc:</strong> mật độ căn hộ cao (gần 1.200 căn trên khoảng 1,8 ha) nên chọn tầng, hướng kỹ; hướng nhìn sông chỉ có ở một số căn; chi phí quản lý dự án thương hiệu thường cao hơn mặt bằng chung.</li>
<li><strong>Hợp với ai:</strong> gia đình mua để ở trong trung tâm, người muốn căn Dual Key vừa ở vừa cho thuê, người ưu tiên thương hiệu vận hành.</li>
</ul>
<p>So sánh thêm với các dự án cùng khu vực tại mục <a href="/du-an/">dự án căn hộ Đà Nẵng</a>. Cần xem nhà mẫu, nhận phiếu tính giá căn hộ Masteri Rivera Danang theo phương án của mình, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: <a href="https://vnexpress.net/masterise-homes-ra-mat-du-an-can-ho-dau-tien-tai-da-nang-4888365.html">VnExpress</a>, <a href="https://cafef.vn/masterise-homes-chinh-thuc-cat-noc-du-an-masteri-rivera-danang-188251202103820178.chn">CafeF</a>, <a href="https://masterisehomes.com/masteri-rivera-danang/en/">Masterise Homes</a>, tài liệu bán hàng của chủ đầu tư. Số liệu, giá mang tính tham khảo.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Căn hộ Masteri Rivera Danang: 4 điều cần biết',
			'desc'      => 'Căn hộ Masteri Rivera Danang: vị trí Quy Mỹ nhìn sông Cẩm Lệ, 2 tháp 39 tầng, loại căn 1PN+ đến Dual Key, pháp lý và 3 cách thanh toán.',
			'points'    => array(
				'Căn hộ Masteri Rivera Danang ở 50 Quy Mỹ (Hải Châu), 2 tháp A – B nhìn sông Cẩm Lệ, cạnh Cung thể thao Tiên Sơn',
				'Gần 1.200 căn 47 – 113 m²: 1PN+, 2PN, 2PN+, 3PN và Dual Key khoảng 101 m²',
				'Đủ điều kiện bán, sở hữu lâu dài cho người Việt; 3 cách thanh toán: tiến độ, trả sớm, vay ngân hàng',
			),
			'faq'       => array(
				array( 'Căn hộ Masteri Rivera Danang nằm ở đâu?', 'Số 50 Quy Mỹ, khu Hòa Cường Nam (Hải Châu), ba mặt tiền Quy Mỹ – Trần Đăng Ninh – Nguyễn Lộ Trạch, nhìn ra sông Cẩm Lệ, cạnh Cung thể thao Tiên Sơn.' ),
				array( 'Chủ đầu tư Masteri Rivera Danang là ai?', 'Dự án do Masterise Homes phát triển; pháp nhân chủ đầu tư là Công ty CP Phát triển Nhà Tuyên Sơn, tên pháp lý Dự án khu chung cư cao tầng, văn phòng thương mại và nhà ở Tuyên Sơn.' ),
				array( 'Căn Dual Key Masteri Rivera Danang rộng bao nhiêu?', 'Khoảng 101 m² thông thủy, có hai cửa vào riêng, có thể vừa ở vừa cho thuê.' ),
				array( 'Mua căn hộ Masteri Rivera Danang thanh toán thế nào?', 'Thường có ba phương án: theo tiến độ chuẩn, thanh toán sớm nhận chiết khấu cao hơn, hoặc vay ngân hàng có hỗ trợ lãi suất; mức cụ thể thay đổi theo từng đợt chính sách.' ),
				array( 'Giá căn hộ Masteri Rivera Danang bao nhiêu?', 'Giá thay đổi theo loại căn, tầng, hướng và phương án thanh toán; liên hệ Hoàng Hiệp 0904 567 009 để nhận giá tham khảo và phiếu tính giá đang áp dụng.' ),
			),
		),
		'sources'  => array(
			'https://vnexpress.net/masterise-homes-ra-mat-du-an-can-ho-dau-tien-tai-da-nang-4888365.html',
			'https://cafef.vn/masterise-homes-cong-bo-masteri-rivera-danang-du-an-dau-tien-tai-da-nang-188250521110118437.chn',
			'https://cafef.vn/masterise-homes-chinh-thuc-cat-noc-du-an-masteri-rivera-danang-188251202103820178.chn',
			'https://masterisehomes.com/masteri-rivera-danang/en/',
		),
	);
	/* ---------------- 19/11 – Tổng hợp căn hộ Đà Nẵng đã / sắp bàn giao 2026 – 2027 (anh Hiệp yêu cầu) ---------------- */
	$d = static fn( $slug, $name ) => '<a href="/du-an/' . $slug . '/">' . $name . '</a>';
	$posts[] = array(
		'slug'     => 'can-ho-da-nang-sap-ban-giao-2026-2027',
		'title'    => 'Căn hộ Đà Nẵng sắp bàn giao 2026 – 2027: hơn 20 dự án, mốc nhận nhà từng dự án',
		'excerpt'  => 'Tổng hợp căn hộ Đà Nẵng sắp bàn giao, đang và đã bàn giao trong 2026 – 2027: Sun Ponte, Sun Symphony, FPT Plaza 3, Masteri, MIA Center Point, Capital Square 2, Nobu, Peninsula, Sun Solar, Spana, Cora, The Poet, Hiyori Aqua, The Meridian… kèm mốc nhận nhà và lưu ý khi mua.',
		'keyword'  => 'căn hộ Đà Nẵng sắp bàn giao',
		'keywords_extra' => array( 'dự án bàn giao 2026 Đà Nẵng', 'dự án bàn giao 2027 Đà Nẵng', 'căn hộ nhận nhà sớm Đà Nẵng', 'căn hộ có sổ Đà Nẵng' ),
		'project'  => 'sun-solar-residence',
		'schedule' => '2026-11-19 09:15',
		'rev'      => 5, // 19/11: Newtown, Vinhomes Hải Vân Bay chưa bàn giao; Sun Symphony, Sun Ponte đang bàn giao; cập nhật nhóm 2027, thêm nhóm 2028 (anh Hiệp sửa).
		'category' => 'Tin dự án',
		'tags'     => array( 'Bàn giao', 'Căn hộ Đà Nẵng', 'Thị trường' ),
		'image'    => 'plugin:img/sun-ponte/sun-ponte-thuc-te-11-2026-flycam-cau-rong.jpg',
		'image_alt' => 'Căn hộ Đà Nẵng sắp bàn giao và đã bàn giao ven sông Hàn, cầu Rồng (ảnh flycam thực tế)',
		'content'  => <<<HTML
<p>Danh sách <strong>căn hộ Đà Nẵng sắp bàn giao</strong> trong 2026 – 2027 là thông tin người mua để ở lẫn người mua cho thuê hỏi nhiều nhất: nhận nhà sớm là có chỗ ở, có dòng tiền cho thuê sớm và ít rủi ro tiến độ hơn. Hoàng Hiệp tổng hợp hơn 20 dự án theo ba nhóm – đã và đang bàn giao trong 2026, sắp bàn giao cuối 2026 và bàn giao trong 2027 – kèm mốc nhận nhà theo tài liệu chủ đầu tư và báo chí (cập nhật 19/11/2026).</p>
<!--hh-featured-->
<h2>1. Đã và đang bàn giao trong năm 2026</h2>
<p>Trước khi xem danh sách căn hộ Đà Nẵng sắp bàn giao, đây là các dự án đã hoặc đang bàn giao trong năm 2026 – lựa chọn an toàn nhất cho người cần ở hoặc cho thuê ngay.</p>
<table>
<thead><tr><th>Dự án</th><th>Khu vực</th><th>Tình trạng</th></tr></thead>
<tbody>
<tr><td>{$d('sun-ponte-residence','Sun Ponte Residence')}</td><td>Trần Hưng Đạo, ven sông Hàn</td><td><strong>Đang bàn giao</strong> – bắt đầu từ tháng 3/2026, đã có căn khai thác cho thuê</td></tr>
<tr><td>{$d('sun-symphony-residence','Sun Symphony Residence')}</td><td>Ven sông Hàn, Sơn Trà</td><td><strong>Đang bàn giao</strong> căn hộ các tòa S1 – S3, bắt đầu từ tháng 5/2026</td></tr>
<tr><td>{$d('sun-cosmo-residence','Sun Cosmo Residence')}</td><td>Trần Thị Lý, Ngũ Hành Sơn</td><td>Tòa The Panoma đã bàn giao, đang cấp sổ (theo báo chí)</td></tr>
<tr><td>{$d('fpt-plaza-3','FPT Plaza 3')}</td><td>FPT City, Ngũ Hành Sơn</td><td>Đã bàn giao từ 17/4/2026, đã có sổ hồng</td></tr>
<tr><td>{$d('vista-residence-da-nang','Vista Residence')}</td><td>Xô Viết Nghệ Tĩnh, Hải Châu</td><td>Bàn giao từ tháng 8/2026</td></tr>
<tr><td>{$d('the-filmore-da-nang','The Filmore Đà Nẵng')}</td><td>Bạch Đằng, Hải Châu</td><td>Đã hoàn thiện, nhận nhà ngay</td></tr>
</tbody>
</table>
<p>So với căn hộ Đà Nẵng sắp bàn giao, nhóm này hợp với người cần ở ngay hoặc muốn có dòng tiền cho thuê từ đầu: mua là xem được căn thật, kiểm tra được chất lượng hoàn thiện, nhiều dự án đã hoặc đang ra sổ.</p>
<!--hh-img:img/sun-ponte/sun-ponte-thuc-te-11-2026-flycam-cau-rong.jpg|Ven sông Hàn – cầu Rồng, nơi có nhiều căn hộ Đà Nẵng sắp bàn giao và đã bàn giao trong 2026 (ảnh flycam thực tế 11/2026)-->
<h2>2. Căn hộ Đà Nẵng sắp bàn giao cuối 2026</h2>
<table>
<thead><tr><th>Dự án</th><th>Khu vực</th><th>Mốc bàn giao</th></tr></thead>
<tbody>
<tr><td>{$d('masteri-da-nang','Masteri Rivera Danang')}</td><td>Quy Mỹ, Hải Châu</td><td>Dự kiến quý III – IV/2026 (cất nóc 12/2025); chờ thông báo chính thức của chủ đầu tư</td></tr>
<tr><td>{$d('mia-center-point-da-nang','MIA Center Point')}</td><td>Ngô Thì Nhậm, Liên Chiểu</td><td>Tài liệu chủ đầu tư ghi quý II/2026; một số tin rao ghi nhận nhà từ tháng 8/2026</td></tr>
</tbody>
</table>
<p>Căn hộ Đà Nẵng sắp bàn giao cuối năm 2026 chỉ còn vài dự án. Nhóm căn hộ Đà Nẵng sắp bàn giao cuối năm 2026 thường còn ít căn chủ đầu tư; giao dịch chủ yếu là chuyển nhượng hợp đồng, giá đã phản ánh phần nào tiến độ. Nên hỏi kỹ lịch bàn giao từng tòa, tình trạng thế chấp sổ và chi phí sang tên hợp đồng.</p>
<h2>3. Căn hộ Đà Nẵng sắp bàn giao trong năm 2027</h2>
<table>
<thead><tr><th>Dự án</th><th>Khu vực</th><th>Mốc bàn giao dự kiến</th></tr></thead>
<tbody>
<tr><td>{$d('capital-square-da-nang','Capital Square 2')}</td><td>Ngô Quyền – Trần Hưng Đạo, ven sông Hàn</td><td>Quý I/2027</td></tr>
<tr><td>{$d('capital-square-hudson-place-s4','Capital Square – Hudson Place (tòa S4)')}</td><td>Nguyễn Công Trứ, An Hải</td><td>Quý III/2027, bàn giao bán hoàn thiện (đang thi công phần thân 9/2026)</td></tr>
<tr><td>{$d('peninsula-da-nang','Peninsula Đà Nẵng')}</td><td>Lê Văn Duyệt, Sơn Trà</td><td>Từ 30/3/2027</td></tr>
<tr><td>{$d('nobu-da-nang','Nobu Residences Đà Nẵng')}</td><td>Võ Văn Kiệt – Võ Nguyên Giáp, An Hải</td><td>Năm 2027 (các nguồn ghi quý I – III/2027)</td></tr>
<tr><td>{$d('sun-solar-residence','Sun Solar Residence')}</td><td>9 Lê Duẩn, Hải Châu</td><td>Nhận căn sớm từ 28/4/2027 (chương trình Sun Early Key)</td></tr>
<tr><td>{$d('hiyori-aqua-tower','Hiyori Aqua Tower')}</td><td>Lê Đức Thọ – Ngô Cao Lãng, Sơn Trà</td><td>Quý II/2027</td></tr>
<tr><td>{$d('the-poet-residence-da-nang','The Poet Residence')}</td><td>Hồ Xuân Hương, Ngũ Hành Sơn</td><td>Năm 2027 (lịch thanh toán dự kiến thông báo bàn giao tháng 9/2027)</td></tr>
<tr><td>{$d('danang-landmark','Danang Landmark')}</td><td>Bạch Đằng nối dài, Hải Châu</td><td>Hoàn thành khoảng quý II/2027</td></tr>
<tr><td>{$d('spana-tower','Spana Tower')}</td><td>Hòa Xuân, ven sông Cẩm Lệ</td><td>30/6/2027</td></tr>
<tr><td>{$d('cora-tower','Cora Tower')}</td><td>Nguyễn Phước Lan – 29/3, Hòa Xuân</td><td>30/7/2027</td></tr>
<tr><td>{$d('sun-costa-residence','Sun Costa Residence')}</td><td>Hồ Nghinh – Vương Thừa Vũ, Sơn Trà</td><td>Năm 2027 (có nguồn ghi quý IV/2026 – cần đối chiếu chủ đầu tư)</td></tr>
<tr><td>{$d('the-meridian-da-nang','The Meridian Đà Nẵng')}</td><td>Quy Mỹ, Hải Châu</td><td>Năm 2027 (các nguồn ghi quý II hoặc quý IV/2027)</td></tr>
<tr><td>{$d('fpt-plaza-4','FPT Plaza 4')}</td><td>FPT City, Ngũ Hành Sơn</td><td>Dự kiến quý IV/2027</td></tr>
<tr><td>{$d('wyndham-soleil-da-nang','Wyndham Soleil – tòa A1')}</td><td>Phạm Văn Đồng, Sơn Trà</td><td>Quý IV/2027</td></tr>
<tr><td>{$d('viet-huong-lakeside-hoa-xuan','Việt Hương Lakeside (nhà ở xã hội)')}</td><td>Hòa Xuân</td><td>Cuối năm 2027</td></tr>
</tbody>
</table>
<p>Danh sách căn hộ Đà Nẵng sắp bàn giao năm 2027 dài nhất trong ba nhóm. Với căn hộ Đà Nẵng sắp bàn giao trong 2027, người mua vẫn còn chọn được căn chủ đầu tư với chính sách thanh toán giãn, hỗ trợ lãi suất. Bù lại cần chấp nhận rủi ro tiến độ – nên ưu tiên dự án đã cất nóc hoặc có chủ đầu tư, tổng thầu uy tín.</p>
<!--hh-img:img/fpt-plaza-3/fpt-plaza-3-ban-giao-1pn-plus-phong-khach-bep.jpg|Căn hộ thực tế lúc bàn giao tại FPT Plaza 3 – một trong các căn hộ Đà Nẵng đã nhận nhà năm 2026-->
<h2>4. Xa hơn: các dự án bàn giao năm 2028</h2>
<p>Nếu không cần nhận nhà ngay, sau các căn hộ Đà Nẵng sắp bàn giao 2026 – 2027 là nhóm bàn giao 2028 – thường còn nhiều căn chủ đầu tư, chính sách thanh toán giãn và giá vào sớm. Mốc dưới đây theo tài liệu chủ đầu tư:</p>
<table>
<thead><tr><th>Dự án</th><th>Khu vực</th><th>Mốc bàn giao dự kiến</th></tr></thead>
<tbody>
<tr><td>{$d('the-camellia-son-tra','The Camellia Sơn Trà')}</td><td>Lê Văn Lương – Lê Đức Thọ, Sơn Trà</td><td>Quý I/2028</td></tr>
<tr><td>{$d('fours-tower','FourS Tower')}</td><td>Nguyễn Phước Lan – Minh Mạng, Hòa Quý</td><td>Nhận nhà sử dụng từ 31/3/2028 (Sun Early Key, thanh toán 70%); tòa F2 từ 31/5/2028</td></tr>
<tr><td>{$d('symphony-5-sun-symphony-residence','Symphony 5 – Sun Symphony Residence')}</td><td>Bờ Đông sông Hàn, Sơn Trà</td><td>Nhận căn sử dụng 30/6/2028 (Sun Early Key, thanh toán tối thiểu 70%)</td></tr>
<tr><td>{$d('sun-saphia-residence','Sun Saphia Residence')}</td><td>Trường Sa – Võ Nguyên Giáp, khu Sơn Thủy</td><td>Tháng 11/2028, hoàn thiện cơ bản</td></tr>
</tbody>
</table>
<h2>5. Đang thi công, chưa có lịch bàn giao chính thức</h2>
<ul>
<li>{$d('newtown-diamond-da-nang','Newtown Diamond')} (Trường Sa – Nam Kỳ Khởi Nghĩa): tòa The Ruby cất nóc khoảng tháng 4/2026, đang hoàn thiện – <strong>chưa bàn giao</strong>, chủ đầu tư chưa công bố mốc nhận nhà mới.</li>
<li>{$d('vinhomes-hai-van-bay','Vinhomes Hải Vân Bay')} (chân đèo Hải Vân): đang thi công các phân khu – <strong>chưa bàn giao</strong>; lịch nhận nhà theo thông báo từng phân khu của chủ đầu tư.</li>
</ul>
<p>Hai dự án này chưa xếp vào nhóm căn hộ Đà Nẵng sắp bàn giao; nên theo dõi thông báo bàn giao chính thức của chủ đầu tư thay vì mốc trên tin rao.</p>
<h2>6. Chọn căn hộ Đà Nẵng sắp bàn giao thế nào cho đúng?</h2>
<ul>
<li><strong>Xem mốc trong hợp đồng, không chỉ mốc quảng cáo:</strong> hợp đồng mua bán ghi thời hạn bàn giao và mức phạt chậm – đây mới là căn cứ.</li>
<li><strong>Kiểm tra pháp lý và thế chấp:</strong> với mọi căn hộ Đà Nẵng sắp bàn giao, xem dự án đủ điều kiện bán chưa; sổ dự án có đang thế chấp ngân hàng không, chủ đầu tư giải chấp thế nào.</li>
<li><strong>Tính dòng tiền đợt cuối:</strong> đợt bàn giao thường thu thêm 20 – 30% giá trị cùng 2% phí bảo trì; vay ngân hàng cần duyệt trước.</li>
<li><strong>Đi xem công trường hoặc căn thực tế:</strong> với căn hộ Đà Nẵng sắp bàn giao, xem tận mắt tiến độ hoàn thiện, hướng nhìn, tầng – tránh mua theo hình ảnh.</li>
<li><strong>Muốn cho thuê ngay:</strong> trong các căn hộ Đà Nẵng sắp bàn giao, ưu tiên dự án ven sông Hàn, gần biển Mỹ Khê, có bàn giao nội thất – cho thuê sớm, ít chi phí làm thêm.</li>
</ul>
<h2>7. Nhận định của Hoàng Hiệp</h2>
<p>Năm 2026 là năm Đà Nẵng nhận nguồn cung căn hộ đã hoàn thiện lớn nhất nhiều năm qua, tập trung ven sông Hàn (Sun Ponte, Sun Symphony) và khu FPT City. Sang 2027, các tháp hàng hiệu và dự án ven biển (Nobu, Peninsula, Sun Solar, Spana, Cora, The Poet, Capital Square) lần lượt bàn giao; từ 2028 là lượt của FourS, Symphony 5, Sun Saphia và The Camellia. Nguồn căn hộ Đà Nẵng sắp bàn giao và đã hoàn thiện tăng giúp người mua dễ so sánh, dễ đàm phán giá chuyển nhượng; nhưng căn đẹp – view sông, view biển, tầng cao – vẫn ít và giữ giá tốt.</p>
<p>Mốc của các căn hộ Đà Nẵng sắp bàn giao có thể thay đổi theo thông báo của chủ đầu tư. Để nhận lịch bàn giao từng tòa, giỏ hàng căn còn lại hoặc căn chuyển nhượng giá tốt của các dự án căn hộ Đà Nẵng sắp bàn giao, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo). Xem thêm toàn bộ <a href="/du-an/">dự án Đà Nẵng</a>.</p>
<p>Xem thêm: <a href="/cac-loai-can-ho-danang-landmark/">các loại căn hộ Danang Landmark: 2PN, căn lớn, penthouse và duplex</a>.</p>
<p class="src">Nguồn: tài liệu, thông báo của các chủ đầu tư; <a href="https://daibieunhandan.vn/to-hop-can-ho-sun-ponte-residence-noi-bat-ben-song-han-10418448.html">Đại biểu Nhân dân</a>; <a href="https://tuoitre.vn/da-nang-du-an-capital-square-2-duoc-mo-ban-hang-ngan-can-ho-so-do-the-chap-xu-ly-sao-20260514151105868.htm">Tuổi Trẻ</a>; <a href="https://nguoiquansat.vn/vinhomes-cap-nhat-tien-do-trien-khai-loat-du-an-quy-mo-lon-320505.html">Người Quan Sát</a>. Mốc bàn giao là dự kiến, cập nhật 19/11/2026.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Căn hộ Đà Nẵng sắp bàn giao 2026 – 2027: 20+ dự án',
			'desc'      => 'Căn hộ Đà Nẵng sắp bàn giao và đã bàn giao 2026 – 2027: Sun Ponte, Sun Symphony, Masteri, Capital Square 2, Nobu, Sun Solar, Spana, Cora – mốc nhận nhà.',
			'points'    => array(
				'Đang bàn giao: Sun Ponte (từ 3/2026), Sun Symphony S1 – S3 (từ 5/2026); đã bàn giao 2026: FPT Plaza 3, Vista, Sun Cosmo The Panoma',
				'Cuối 2026: Masteri Rivera, MIA Center Point; Newtown Diamond, Vinhomes Hải Vân Bay chưa bàn giao, chưa có lịch chính thức',
				'2027: Capital Square 2 và Hudson Place S4, Peninsula, Nobu, Sun Solar, Hiyori Aqua, The Poet, Spana, Cora, The Meridian, FPT Plaza 4; 2028: FourS, Symphony 5, Sun Saphia, The Camellia',
			),
			'faq'       => array(
				array( 'Căn hộ Đà Nẵng nào đã và đang bàn giao năm 2026?', 'Đang bàn giao: Sun Ponte (từ 3/2026), Sun Symphony S1 – S3 (từ 5/2026). Đã bàn giao: FPT Plaza 3 (từ 17/4/2026), Vista Residence, Sun Cosmo tòa The Panoma, The Filmore.' ),
				array( 'Dự án nào bàn giao năm 2027?', 'Capital Square 2 (quý I), Peninsula Đà Nẵng (từ 30/3), Sun Solar (nhận sớm 28/4), Hiyori Aqua (quý II), Danang Landmark (khoảng giữa năm), Spana (30/6), Cora (30/7), Capital Square – Hudson Place S4 (quý III), The Poet (dự kiến thông báo bàn giao 9/2027), FPT Plaza 4, Wyndham Soleil A1 (quý IV), The Meridian, Nobu, Sun Costa, Việt Hương Lakeside (trong năm 2027).' ),
				array( 'Dự án nào bàn giao năm 2028?', 'The Camellia Sơn Trà (quý I/2028), FourS Tower (nhận nhà từ 31/3/2028, tòa F2 từ 31/5/2028), Symphony 5 – Sun Symphony Residence (30/6/2028), Sun Saphia Residence (tháng 11/2028) – theo tài liệu chủ đầu tư.' ),
				array( 'Mua căn sắp bàn giao cần lưu ý gì?', 'Đọc mốc bàn giao và mức phạt chậm trong hợp đồng, kiểm tra pháp lý – thế chấp, chuẩn bị tiền đợt cuối và phí bảo trì 2%, đi xem căn thực tế.' ),
				array( 'Mốc bàn giao có thay đổi không?', 'Có thể. Các mốc trong bài là dự kiến theo tài liệu chủ đầu tư và báo chí đến 19/11/2026; nên đối chiếu thông báo mới nhất trước khi giao dịch.' ),
			),
		),
		'sources'  => array(
			'https://daibieunhandan.vn/to-hop-can-ho-sun-ponte-residence-noi-bat-ben-song-han-10418448.html',
			'https://tuoitre.vn/da-nang-du-an-capital-square-2-duoc-mo-ban-hang-ngan-can-ho-so-do-the-chap-xu-ly-sao-20260514151105868.htm',
			'https://nguoiquansat.vn/vinhomes-cap-nhat-tien-do-trien-khai-loat-du-an-quy-mo-lon-320505.html',
			'https://doanhnghiephoinhap.vn/loat-du-an-can-ho-cao-cap-ven-song-han-ve-dich-dung-mua-cao-diem-du-lich-137675.html',
		),
	);
	/* ================= 20/11 – Cụm bài The Poet Residence (anh Hiệp yêu cầu: nội thất, vị trí, tiện ích, mặt bằng, giá) ================= */
	$poet   = '<a href="/du-an/the-poet-residence-da-nang/">The Poet Residence</a>';
	$poetcta = '<p>Cần bảng hàng, mặt bằng tầng và chính sách đang áp dụng của The Poet Residence, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>';
	$poetsrc = '<p class="src">Nguồn: tài liệu chủ đầu tư Phúc Thanh An; <a href="https://thuvienphapluat.vn/phap-luat-nha-dat/du-an-the-poet-residence-da-nang-gia-ban-hien-nay-bao-nhieu-8667.html">Thư viện Pháp luật</a>; <a href="https://www.centralcons.vn/?p=13782">Central (tổng thầu)</a>. Phối cảnh mang tính minh họa; số liệu cập nhật 11/2026.</p>';
	$poetsources = array( 'https://thuvienphapluat.vn/phap-luat-nha-dat/du-an-the-poet-residence-da-nang-gia-ban-hien-nay-bao-nhieu-8667.html', 'https://www.centralcons.vn/?p=13782', 'https://thuvienphapluat.vn/phap-luat-nha-dat/he-thong-tien-ich-du-an-the-poet-residence-co-gi-thu-hut-15044.html' );

	/* ---------------- The Poet – Nội thất bàn giao ---------------- */
	$posts[] = array(
		'slug'     => 'noi-that-the-poet-residence',
		'rev'            => 2, // 22/11: giọng văn thương hiệu Hiệp.
		'title'    => 'Nội thất The Poet Residence: bàn giao những gì trong căn hộ 2027?',
		'excerpt'  => 'Nội thất The Poet Residence bàn giao hoàn thiện: sàn porcelain 800×800, kính hộp Low-E, điều hòa âm trần Samsung, khóa điện tử, bếp Teka/Malloca, thiết bị vệ sinh Grohe/Toto – chi tiết từng phòng và lưu ý khi nhận nhà.',
		'keyword'  => 'nội thất The Poet Residence',
		'keywords_extra' => array( 'bàn giao The Poet Residence', 'căn hộ mẫu The Poet', 'tiêu chuẩn bàn giao căn hộ Đà Nẵng' ),
		'project'  => 'the-poet-residence-da-nang',
		'schedule' => '2026-11-21 08:15',
		'category' => 'Tin dự án',
		'tags'     => array( 'The Poet Residence', 'Nội thất', 'Bàn giao' ),
		'image'    => 'plugin:img/the-poet/the-poet-can-mau-phong-khach-view-bien.jpg',
		'image_alt' => 'Nội thất The Poet Residence – phòng khách căn hộ mẫu nhìn ra biển (phối cảnh)',
		'content'  => <<<HTML
<p><strong>Nội thất The Poet Residence</strong> được bàn giao hoàn thiện theo danh mục vật tư của chủ đầu tư Phúc Thanh An: người mua nhận căn hộ có sàn, trần, cửa, điều hòa, bếp và thiết bị vệ sinh, chỉ cần bổ sung đồ rời là vào ở hoặc cho thuê. Bài này đi qua từng phòng để anh chị biết nội thất The Poet Residence gồm những gì và nên kiểm tra gì khi nhận nhà năm 2027.</p>
<!--hh-featured-->
<h2>Tổng quan nội thất The Poet Residence khi bàn giao</h2>
<p>Theo danh mục chủ đầu tư công bố, {$poet} bàn giao căn hộ hoàn thiện cao cấp. Thương hiệu ghi trong danh mục có thể được thay bằng loại tương đương khi thi công, vì vậy khi ký hợp đồng mua bán nên đối chiếu phụ lục vật tư đính kèm.</p>
<table>
<thead><tr><th>Hạng mục</th><th>Vật liệu, thiết bị bàn giao</th></tr></thead>
<tbody>
<tr><td>Sàn</td><td>Gạch porcelain khổ lớn 800×800</td></tr>
<tr><td>Trần, tường</td><td>Trần thạch cao Vĩnh Tường / Gyproc, sơn Jotun</td></tr>
<tr><td>Cửa sổ, cửa logia</td><td>Nhôm Xingfa, kính hộp Low-E giảm nóng và cách âm</td></tr>
<tr><td>Cửa chính</td><td>Khóa điện tử Sharp</td></tr>
<tr><td>Điều hòa</td><td>Điều hòa âm trần Samsung</td></tr>
<tr><td>Thiết bị điện</td><td>Legrand</td></tr>
<tr><td>Bếp</td><td>Bếp Teka / Malloca, tủ bếp An Cường / Suofeiya</td></tr>
<tr><td>Phòng tắm</td><td>Thiết bị vệ sinh Innoci / Grohe / Toto</td></tr>
</tbody>
</table>
<!--hh-img:img/the-poet/the-poet-can-mau-phong-khach-view-bien.jpg|Nội thất The Poet Residence: phòng khách căn hộ mẫu với kính lớn nhìn ra biển Mỹ Khê (phối cảnh chủ đầu tư)-->
<h2>Phòng khách và bếp: kính lớn, bếp liền khối</h2>
<p>Phòng khách căn hộ The Poet dùng kính lớn kịch trần, tận dụng hướng nhìn biển Mỹ Khê (căn phía Đông Bắc) hoặc sông Hàn (căn phía Tây Nam). Sàn porcelain sáng màu giúp không gian rộng hơn. Bếp bố trí liền phòng khách, tủ bếp gỗ công nghiệp phủ chống ẩm, mặt bếp đá, bếp từ và hút mùi theo danh mục.</p>
<!--hh-img:img/the-poet/the-poet-can-mau-phong-khach-bep.jpg|Phòng khách liền bếp – căn hộ mẫu The Poet Residence (phối cảnh)-->
<p>Đồ rời trong ảnh căn mẫu như sofa, bàn ăn, tranh, thảm là đồ trang trí minh họa, không nằm trong danh mục nội thất The Poet Residence bàn giao. Ngân sách đồ rời cho căn 2PN thường khoảng vài trăm triệu tùy phong cách.</p>
<h2>Phòng ngủ và phòng tắm có cửa sổ riêng</h2>
<p>Điểm cộng của nội thất The Poet Residence là phòng tắm có cửa sổ riêng, thoáng và khô hơn phòng tắm kín. Phòng ngủ master có tủ áo, bàn trang điểm trong căn mẫu; điều hòa âm trần Samsung giữ trần phẳng, gọn.</p>
<!--hh-img:img/the-poet/the-poet-can-mau-phong-ngu-master.jpg|Phòng ngủ master – nội thất The Poet Residence căn mẫu (phối cảnh)-->
<!--hh-img:img/the-poet/the-poet-can-mau-phong-tam.jpg|Phòng tắm căn hộ mẫu The Poet Residence, thiết bị vệ sinh Grohe / Toto hoặc tương đương (phối cảnh)-->
<h2>Kiểm tra gì khi nhận nội thất The Poet Residence?</h2>
<ul>
<li><strong>Đối chiếu phụ lục vật tư:</strong> thương hiệu, mã sản phẩm từng hạng mục so với hợp đồng mua bán.</li>
<li><strong>Sàn và tường:</strong> gõ thử gạch tìm chỗ bộp, kiểm tra vết nứt, mạch ron, độ phẳng tường.</li>
<li><strong>Cửa kính Low-E:</strong> đóng mở cửa logia, kiểm tra gioăng chống nước khi mưa lớn.</li>
<li><strong>Điện nước, điều hòa:</strong> bật thử toàn bộ, kiểm tra thoát nước sàn tắm, bếp, logia.</li>
<li><strong>Bảo hành:</strong> căn hộ bảo hành 60 tháng – ghi rõ lỗi vào biên bản để chủ đầu tư khắc phục.</li>
</ul>
<h2>Nội thất The Poet Residence có hợp để cho thuê?</h2>
<p>Với vị trí cách biển Mỹ Khê khoảng 300 m, căn hộ bàn giao sẵn điều hòa, bếp và thiết bị vệ sinh giúp chủ nhà chỉ cần thêm giường, sofa, rèm là cho thuê được. Hiệp thấy nội thất The Poet Residence theo hướng hiện đại, sáng màu, dễ phối đồ và dễ bảo trì – phù hợp khách thuê dài hạn lẫn ngắn ngày. Xem thêm {$poet} để biết loại căn và giá tham khảo, hoặc bài <a href="/can-ho-da-nang-sap-ban-giao-2026-2027/">căn hộ Đà Nẵng sắp bàn giao 2026 – 2027</a>.</p>
{$poetcta}
{$poetsrc}
HTML
		,
		'seo'      => array(
			'seo_title' => 'Nội thất The Poet Residence: bàn giao 8 hạng mục 2027',
			'desc'      => 'Nội thất The Poet Residence bàn giao hoàn thiện: sàn porcelain, kính Low-E, điều hòa Samsung, bếp Teka, thiết bị Grohe/Toto, khóa điện tử – chi tiết từng phòng.',
			'points'    => array(
				'Bàn giao hoàn thiện: sàn porcelain 800×800, trần Vĩnh Tường, sơn Jotun, cửa Xingfa kính hộp Low-E',
				'Điều hòa âm trần Samsung, điện Legrand, khóa điện tử Sharp, bếp Teka/Malloca, tủ bếp An Cường/Suofeiya',
				'Phòng tắm có cửa sổ riêng, thiết bị Innoci/Grohe/Toto; bảo hành căn hộ 60 tháng',
			),
			'faq'       => array(
				array( 'Nội thất The Poet Residence bàn giao những gì?', 'Sàn porcelain, trần thạch cao, sơn, cửa nhôm kính Low-E, khóa điện tử, điều hòa âm trần, thiết bị điện, bếp và tủ bếp, thiết bị vệ sinh – theo danh mục vật tư chủ đầu tư.' ),
				array( 'Có bàn giao sofa, giường, tủ đồ rời không?', 'Không. Đồ rời trong ảnh căn hộ mẫu chỉ để minh họa; người mua tự bổ sung theo nhu cầu.' ),
				array( 'Thương hiệu có thể thay đổi không?', 'Có thể thay bằng loại tương đương; nên đối chiếu phụ lục vật tư trong hợp đồng mua bán.' ),
				array( 'Căn hộ bảo hành bao lâu?', 'Theo chủ đầu tư, căn hộ The Poet Residence bảo hành 60 tháng.' ),
			),
		),
		'sources'  => $poetsources,
	);

	/* ---------------- The Poet – Vị trí ---------------- */
	$posts[] = array(
		'slug'     => 'vi-tri-the-poet-residence',
		'rev'            => 2, // 22/11: giọng văn thương hiệu Hiệp.
		'title'    => 'Vị trí The Poet Residence: 300 m ra biển Mỹ Khê, kết nối trung tâm thế nào?',
		'excerpt'  => 'Vị trí The Poet Residence tại 95 – 99 Hồ Xuân Hương (Ngũ Hành Sơn): cách biển Mỹ Khê khoảng 300 m, cầu Tiên Sơn 1,5 km, Lotte Mart 2 km, sân bay 6,5 km – phân tích ưu nhược điểm vị trí.',
		'keyword'  => 'vị trí The Poet Residence',
		'keywords_extra' => array( 'The Poet Residence ở đâu', 'căn hộ gần biển Mỹ Khê', 'căn hộ Hồ Xuân Hương Đà Nẵng' ),
		'project'  => 'the-poet-residence-da-nang',
		'schedule' => '2026-11-22 08:15',
		'category' => 'Tin dự án',
		'tags'     => array( 'The Poet Residence', 'Vị trí', 'Ngũ Hành Sơn' ),
		'image'    => 'plugin:img/the-poet/the-poet-toan-canh-bien-my-khe.jpg',
		'image_alt' => 'Vị trí The Poet Residence nhìn ra biển Mỹ Khê và bán đảo Sơn Trà (phối cảnh)',
		'content'  => <<<HTML
<p><strong>Vị trí The Poet Residence</strong> nằm tại 95 – 97 – 99 Hồ Xuân Hương, phường Ngũ Hành Sơn, Đà Nẵng – trên trục đường nối thẳng ra biển Mỹ Khê, cách bãi biển khoảng 300 m. Đây là lý do chính khiến dự án được người mua để ở lẫn đầu tư cho thuê quan tâm. Bài viết phân tích vị trí The Poet Residence: kết nối, tiện ích xung quanh và điểm cần cân nhắc.</p>
<!--hh-featured-->
<h2>Vị trí The Poet Residence trên bản đồ Đà Nẵng</h2>
<p>{$poet} thuộc khu Mỹ An cũ, giữa hai trục du lịch lớn là biển Mỹ Khê (phía Đông) và sông Hàn (phía Tây). Hồ Xuân Hương là đường nối từ cầu Tiên Sơn ra biển, hai bên là khách sạn, nhà hàng và khu phố du lịch.</p>
<!--hh-img:img/the-poet/the-poet-toan-canh-bien-my-khe.jpg|Vị trí The Poet Residence gần biển Mỹ Khê, nhìn về bán đảo Sơn Trà (phối cảnh chủ đầu tư)-->
<h2>Khoảng cách từ The Poet Residence tới các điểm chính</h2>
<table>
<thead><tr><th>Điểm đến</th><th>Khoảng cách (ước tính)</th></tr></thead>
<tbody>
<tr><td>Biển Mỹ Khê</td><td>Khoảng 300 m – đi bộ vài phút</td></tr>
<tr><td>Cầu Tiên Sơn</td><td>Khoảng 1,5 km</td></tr>
<tr><td>Lotte Mart Đà Nẵng</td><td>Khoảng 2 km</td></tr>
<tr><td>Đà Nẵng Downtown</td><td>Khoảng 3,5 km</td></tr>
<tr><td>Sân bay quốc tế Đà Nẵng</td><td>Khoảng 6,5 km</td></tr>
</tbody>
</table>
<p>Với vị trí The Poet Residence, qua cầu Tiên Sơn là vào Hải Châu; theo Võ Nguyên Giáp lên Sơn Trà hoặc xuống Non Nước, Hội An. Khu vực ít ngập, đường rộng, gần trường học và chợ dân sinh khu Mỹ An.</p>
<h2>Hai hướng view: biển Mỹ Khê và sông Hàn</h2>
<p>Do vị trí The Poet Residence nằm giữa biển và sông, tòa tháp 25 tầng có hai hướng nhìn rõ ràng: căn phía Đông Bắc nhìn biển Mỹ Khê và bán đảo Sơn Trà; căn phía Tây Nam nhìn sông Hàn, cầu Rồng và pháo hoa DIFF mỗi mùa lễ hội. Tầng mái có quảng trường ngắm pháo hoa dành cho cư dân.</p>
<!--hh-img:img/the-poet/the-poet-toan-canh-dem-song-han.jpg|The Poet Residence về đêm nhìn về sông Hàn, cầu Rồng – hướng view Tây Nam (phối cảnh)-->
<h2>Vị trí The Poet Residence hợp với ai?</h2>
<ul>
<li><strong>Gia đình mua để ở:</strong> gần biển để tập thể dục buổi sáng, gần siêu thị, trường học, vào trung tâm chỉ một cây cầu.</li>
<li><strong>Nhà đầu tư cho thuê:</strong> khu Mỹ Khê – Hồ Xuân Hương đông khách du lịch quanh năm, nhu cầu thuê ngắn ngày và dài hạn đều ổn định.</li>
<li><strong>Người làm việc tự do, chuyên gia:</strong> sống cạnh biển nhưng vẫn gần khu văn phòng, sân bay.</li>
</ul>
<h2>Điểm cần cân nhắc</h2>
<p>Đường Hồ Xuân Hương đông xe giờ cao điểm và mùa du lịch; căn tầng thấp phía mặt đường sẽ ồn hơn căn tầng cao. Khu đất 2.009 m² nên sân vườn mặt đất hạn chế – bù lại tiện ích tập trung ở tầng 3 và tầng mái. Khi giúp khách chọn căn, Hiệp thường ưu tiên tầng cao và hướng view hợp nhu cầu.</p>
<p>So sánh thêm: căn hộ ven biển phía Nam như <a href="/du-an/sun-saphia-residence/">Sun Saphia Residence</a> (Trường Sa) hay dự án bên kia cầu Tiên Sơn <a href="/du-an/masteri-da-nang/">Masteri Rivera Danang</a> – mỗi nơi một lợi thế. Vị trí The Poet Residence nổi bật ở chỗ vừa sát biển vừa gần trung tâm.</p>
<h2>Hạ tầng quanh vị trí The Poet Residence đang thay đổi</h2>
<p>Khu bờ Đông sông Hàn và trục ven biển đang được thành phố đầu tư mạnh: chỉnh trang tuyến Võ Nguyên Giáp – Trường Sa, các dự án quanh cầu Tiên Sơn và khu Đà Nẵng Downtown. Khi hạ tầng hoàn thiện, giá trị của vị trí The Poet Residence – nằm ngay giữa biển và sông – càng rõ hơn. Theo dõi các tin hạ tầng mới trong mục tin tức Hạ tầng &amp; quy hoạch trên web Hoàng Hiệp.</p>
<p>Một lợi thế ít người để ý: từ dự án đi bộ được tới biển, nên cư dân ít phụ thuộc xe máy, ô tô cho nhu cầu hằng ngày như tắm biển, chạy bộ, ăn uống. Với khách thuê du lịch, "đi bộ ra biển" là tiêu chí lọc phòng đầu tiên trên các ứng dụng đặt phòng.</p>
{$poetcta}
{$poetsrc}
HTML
		,
		'seo'      => array(
			'seo_title' => 'Vị trí The Poet Residence: cách biển Mỹ Khê 300 m',
			'desc'      => 'Vị trí The Poet Residence tại 95 – 99 Hồ Xuân Hương: cách biển Mỹ Khê khoảng 300 m, cầu Tiên Sơn 1,5 km, sân bay 6,5 km, view biển hoặc sông Hàn.',
			'points'    => array(
				'Địa chỉ 95 – 97 – 99 Hồ Xuân Hương, phường Ngũ Hành Sơn – cách biển Mỹ Khê khoảng 300 m',
				'Khoảng 1,5 km tới cầu Tiên Sơn, 2 km Lotte Mart, 3,5 km Đà Nẵng Downtown, 6,5 km sân bay',
				'Hai hướng view: biển Mỹ Khê – Sơn Trà (Đông Bắc) và sông Hàn – pháo hoa (Tây Nam)',
			),
			'faq'       => array(
				array( 'The Poet Residence ở đâu?', 'Tại 95 – 97 – 99 Hồ Xuân Hương, phường Ngũ Hành Sơn, Đà Nẵng, cách biển Mỹ Khê khoảng 300 m.' ),
				array( 'Từ dự án ra sân bay bao xa?', 'Khoảng 6,5 km, đi qua cầu Tiên Sơn khoảng 15 phút.' ),
				array( 'Căn nào view biển, căn nào view sông?', 'Căn phía Đông Bắc nhìn biển Mỹ Khê và Sơn Trà; căn phía Tây Nam nhìn sông Hàn, cầu Rồng và pháo hoa.' ),
				array( 'Vị trí The Poet Residence có hợp cho thuê không?', 'Có. Khu Mỹ Khê – Hồ Xuân Hương đông khách du lịch, nhu cầu thuê ngắn ngày và dài hạn ổn định.' ),
			),
		),
		'sources'  => $poetsources,
	);

	/* ---------------- The Poet – Tiện ích ---------------- */
	$posts[] = array(
		'slug'     => 'tien-ich-the-poet-residence',
		'title'    => 'Tiện ích The Poet Residence: hồ bơi trong nhà, gym, tầng mái ngắm pháo hoa',
		'excerpt'  => 'Tiện ích The Poet Residence theo từng tầng: café, mini mart tầng 1; nhà trẻ tầng 2; hồ bơi trong nhà khoảng 231 m², bể sục, gym, yoga tầng 3; vườn trà, bar, quảng trường ngắm pháo hoa trên tầng mái.',
		'keyword'  => 'tiện ích The Poet Residence',
		'keywords_extra' => array( 'hồ bơi The Poet Residence', 'tầng mái ngắm pháo hoa Đà Nẵng', 'căn hộ có hồ bơi trong nhà Đà Nẵng' ),
		'project'  => 'the-poet-residence-da-nang',
		'schedule' => '2026-11-23 08:15',
		'category' => 'Tin dự án',
		'tags'     => array( 'The Poet Residence', 'Tiện ích' ),
		'image'    => 'plugin:img/the-poet/the-poet-ho-boi.jpg',
		'image_alt' => 'Tiện ích The Poet Residence – hồ bơi trong nhà tầng 3 (phối cảnh)',
		'content'  => <<<HTML
<p><strong>Tiện ích The Poet Residence</strong> được bố trí theo tầng: tầng 1 thương mại, tầng 2 cho trẻ em và sinh hoạt cộng đồng, tầng 3 là hồ bơi trong nhà cùng gym – yoga, và tầng mái dành cho vườn, bar, ngắm pháo hoa sông Hàn. Với tòa tháp 25 tầng, 263 căn, mật độ cư dân vừa phải giúp tiện ích ít đông đúc hơn các tổ hợp lớn.</p>
<!--hh-featured-->
<h2>Tiện ích The Poet Residence theo từng tầng</h2>
<table>
<thead><tr><th>Tầng</th><th>Tiện ích</th></tr></thead>
<tbody>
<tr><td>Tầng 1</td><td>Sảnh đón, café, mini mart, văn phòng cho thuê</td></tr>
<tr><td>Tầng 2</td><td>2 nhà trẻ, 2 phòng sinh hoạt cộng đồng</td></tr>
<tr><td>Tầng 3</td><td>Hồ bơi trong nhà người lớn khoảng 231 m² và hồ trẻ em, bể sục, gym – aerobic – yoga, khu thư giãn</td></tr>
<tr><td>Tầng mái</td><td>Vườn trà, bar coffee, quảng trường ngắm pháo hoa, khu vui chơi trẻ em, khu VIP</td></tr>
<tr><td>Hầm</td><td>Khoảng 92 chỗ ô tô, 353 chỗ xe máy</td></tr>
</tbody>
</table>
<h2>Hồ bơi trong nhà – dùng được quanh năm</h2>
<p>Khác nhiều dự án ven biển dùng hồ bơi ngoài trời, tiện ích The Poet Residence có hồ bơi trong nhà ở tầng 3, dùng được cả mùa mưa và mùa đông Đà Nẵng. Bên cạnh là bể sục và khu ghế thư giãn, phù hợp gia đình có trẻ nhỏ và người lớn tuổi.</p>
<!--hh-img:img/the-poet/the-poet-ho-boi.jpg|Tiện ích The Poet Residence: hồ bơi trong nhà tầng 3 dùng được quanh năm (phối cảnh)-->
<!--hh-img:img/the-poet/the-poet-be-suc.jpg|Bể sục cạnh hồ bơi trong nhà The Poet Residence (phối cảnh)-->
<h2>Gym, yoga và lounge cư dân</h2>
<p>Phòng gym nhìn ra phố, phòng yoga riêng và lounge sinh hoạt giúp cư dân không phải ra ngoài để tập luyện. Tầng 2 có nhà trẻ và phòng cộng đồng – điểm cộng cho gia đình trẻ.</p>
<!--hh-img:img/the-poet/the-poet-gym.jpg|Phòng gym – tiện ích The Poet Residence (phối cảnh)-->
<h2>Tầng mái ngắm pháo hoa sông Hàn</h2>
<p>Điểm riêng của tiện ích The Poet Residence là tầng mái thiết kế thành không gian ngoài trời: vườn trà, bar coffee, khu VIP và quảng trường ngắm pháo hoa. Mỗi mùa Lễ hội pháo hoa quốc tế Đà Nẵng (DIFF), cư dân có chỗ xem pháo hoa ngay trên nóc nhà.</p>
<!--hh-img:img/the-poet/the-poet-tang-mai-phao-hoa-song-han.jpg|Tầng mái The Poet Residence – bar, vườn, quảng trường ngắm pháo hoa sông Hàn (phối cảnh)-->
<h2>Tiện ích xung quanh dự án</h2>
<p>Ngoài nội khu, cư dân đi bộ khoảng 300 m ra biển Mỹ Khê, vài phút tới Lotte Mart, nhà hàng hải sản và phố du lịch Hồ Xuân Hương. Tiện ích The Poet Residence vì vậy gồm cả "tiện ích mượn" của khu biển – thứ mà các dự án xa biển khó có. An ninh: kiểm soát thẻ xe hầm, thang máy, thang bộ, camera toàn tòa, 4 thang máy Schindler.</p>
<h2>Phí tiện ích, phí quản lý</h2>
<p>Chủ đầu tư chưa công bố phí quản lý và phí sử dụng tiện ích; tư vấn vận hành dự kiến là CBRE. Khi ký hợp đồng nên hỏi rõ tiện ích nào miễn phí cho cư dân, tiện ích nào tính phí. Xem thêm trang {$poet} và bài <a href="/vi-tri-the-poet-residence/">vị trí The Poet Residence</a>.</p>
<h2>So sánh tiện ích The Poet Residence với căn hộ ven biển khác</h2>
<p>Theo kinh nghiệm dẫn khách đi xem nhiều dự án ven biển, Hiệp thấy tiện ích là yếu tố khách thuê và khách ở đều so sánh rất kỹ.</p>
<p>Các tổ hợp lớn thường có hồ bơi ngoài trời rộng, công viên nội khu; đổi lại số căn rất nhiều, tiện ích đông vào cuối tuần. Tiện ích The Poet Residence gọn hơn nhưng dành cho 263 căn, dùng trong nhà được quanh năm, và có tầng mái ngắm pháo hoa – điểm hiếm ở khu Mỹ Khê. Với người mua để ở, tiện ích The Poet Residence đáp ứng nhu cầu hằng ngày: bơi, tập, chỗ cho trẻ chơi, cà phê ngay dưới nhà.</p>
<p>Với nhà đầu tư cho thuê, hồ bơi trong nhà, gym và tầng mái là điểm cộng khi đăng phòng: khách du lịch ưu tiên căn hộ có hồ bơi và chỗ ngắm cảnh. Kết hợp vị trí cách biển khoảng 300 m, tiện ích The Poet Residence giúp căn hộ dễ cho thuê cả mùa thấp điểm.</p>
{$poetcta}
{$poetsrc}
HTML
		,
		'seo'      => array(
			'seo_title' => 'Tiện ích The Poet Residence: hồ bơi 231 m², tầng mái',
			'desc'      => 'Tiện ích The Poet Residence: hồ bơi trong nhà khoảng 231 m², bể sục, gym, yoga, nhà trẻ, tầng mái ngắm pháo hoa sông Hàn, 92 chỗ ô tô – chi tiết từng tầng.',
			'points'    => array(
				'Tầng 3: hồ bơi trong nhà khoảng 231 m², hồ trẻ em, bể sục, gym – aerobic – yoga',
				'Tầng mái: vườn trà, bar coffee, quảng trường ngắm pháo hoa sông Hàn, khu VIP',
				'Tầng 1 café, mini mart; tầng 2 nhà trẻ, phòng cộng đồng; hầm khoảng 92 chỗ ô tô',
			),
			'faq'       => array(
				array( 'The Poet Residence có hồ bơi không?', 'Có hồ bơi trong nhà người lớn khoảng 231 m² và hồ trẻ em ở tầng 3, kèm bể sục.' ),
				array( 'Tầng mái có gì?', 'Vườn trà, bar coffee, quảng trường ngắm pháo hoa sông Hàn, khu vui chơi trẻ em và khu VIP.' ),
				array( 'Có chỗ đỗ ô tô không?', 'Khoảng 92 chỗ ô tô và 353 chỗ xe máy ở tầng hầm và tầng 1.' ),
				array( 'Tiện ích The Poet Residence có tính phí không?', 'Chủ đầu tư chưa công bố; nên hỏi rõ khi ký hợp đồng. Tư vấn vận hành dự kiến là CBRE.' ),
			),
		),
		'sources'  => $poetsources,
	);

	/* ---------------- The Poet – Mặt bằng, layout ---------------- */
	$posts[] = array(
		'slug'     => 'mat-bang-the-poet-residence',
		'title'    => 'Mặt bằng The Poet Residence: layout 1PN+1 đến 3PN góc, chọn căn nào?',
		'excerpt'  => 'Mặt bằng The Poet Residence: mỗi tầng điển hình 12 căn gồm 1PN+1 45,8 m², 2PN 64,4 – 80,6 m², 3PN góc 89,4 m²; căn Đông Bắc view biển Mỹ Khê, căn Tây Nam view sông Hàn – cách chọn căn theo nhu cầu.',
		'keyword'  => 'mặt bằng The Poet Residence',
		'keywords_extra' => array( 'layout The Poet Residence', 'căn 2PN The Poet', 'căn 3PN view biển Mỹ Khê' ),
		'project'  => 'the-poet-residence-da-nang',
		'schedule' => '2026-11-24 08:15',
		'category' => 'Tin dự án',
		'tags'     => array( 'The Poet Residence', 'Mặt bằng', 'Layout căn hộ' ),
		'image'    => 'plugin:img/the-poet/the-poet-layout-3pn-89.jpg',
		'image_alt' => 'Mặt bằng The Poet Residence – layout căn 3PN góc 89,4 m²',
		'content'  => <<<HTML
<p>Trước khi chọn căn, nên xem kỹ <strong>mặt bằng The Poet Residence</strong>: tòa nhà gồm 25 tầng nổi và 2 tầng hầm; từ tầng 4 đến 23 mỗi tầng điển hình có 12 căn, từ 1PN+1 khoảng 45,8 m² tới 3PN góc 89,4 m², trên cùng là 5 penthouse thông tầng 190 – 235 m². Bài viết đọc mặt bằng The Poet Residence theo từng loại căn để anh chị chọn căn hợp nhu cầu ở hoặc cho thuê.</p>
<p>Toàn bộ layout dưới đây là bản vẽ của chủ đầu tư; diện tích là thông thủy, có thể chênh nhẹ giữa các tầng.</p>
<!--hh-featured-->
<h2>Cơ cấu mặt bằng The Poet Residence</h2>
<table>
<thead><tr><th>Loại căn</th><th>Diện tích thông thủy</th><th>Hướng view chính</th></tr></thead>
<tbody>
<tr><td>1PN+1</td><td>Khoảng 45,8 – 46,7 m²</td><td>Biển Mỹ Khê</td></tr>
<tr><td>2PN</td><td>Khoảng 64,4 – 66,2 m²</td><td>Biển Mỹ Khê (logia Đông Bắc)</td></tr>
<tr><td>2PN góc</td><td>Khoảng 74,9 – 80,6 m²</td><td>Sông Hàn, pháo hoa (logia Tây Nam)</td></tr>
<tr><td>3PN góc</td><td>Khoảng 89,4 – 91,4 m²</td><td>Biển Mỹ Khê, 2 logia</td></tr>
<tr><td>Penthouse thông tầng</td><td>190 – 235 m² (5 căn)</td><td>Toàn cảnh</td></tr>
</tbody>
</table>
<p>Tầng căn hộ cao 3,3 m, hành lang rộng 1,8 m, 4 thang máy; mỗi tầng có phòng rác riêng.</p>
<h2>Căn 1PN+1 45,8 m²: dễ cho thuê</h2>
<p>Căn 1PN+1 có phòng ngủ chính và một góc phụ làm phòng làm việc hoặc giường phụ. Đây là căn có tổng giá thấp nhất, hợp người độc thân, cặp vợ chồng trẻ hoặc nhà đầu tư cho thuê khách du lịch.</p>
<!--hh-img:img/the-poet/the-poet-layout-1pn-46.jpg|Mặt bằng The Poet Residence: layout căn 1PN+1 khoảng 45,8 m² view biển-->
<h2>Căn 2PN: view biển hay view sông?</h2>
<p>Căn 2PN 64,4 – 66,2 m² nằm phía Đông Bắc, logia nhìn biển Mỹ Khê, đón gió biển và nắng sáng. Căn 2PN góc 74,9 – 80,6 m² nằm phía Tây Nam, nhìn sông Hàn và pháo hoa, diện tích lớn hơn nên phòng khách rộng. Gia đình 3 – 4 người nên ưu tiên căn góc.</p>
<!--hh-img:img/the-poet/the-poet-layout-2pn-80.jpg|Layout căn 2PN góc 80,6 m² The Poet Residence – view sông Hàn, logia hướng Tây Nam-->
<!--hh-img:img/the-poet/the-poet-layout-2pn-64.jpg|Layout căn 2PN 64,4 m² The Poet Residence – view biển Mỹ Khê, logia hướng Đông Bắc-->
<h2>Căn 3PN góc 89,4 m²: hai logia nhìn biển</h2>
<p>Căn 3PN góc là căn lớn nhất ở tầng điển hình, có 2 logia và view biển Mỹ Khê. Số lượng ít trên mỗi tầng nên thường được chọn sớm; phù hợp gia đình nhiều thế hệ.</p>
<!--hh-img:img/the-poet/the-poet-layout-3pn-89.jpg|Mặt bằng The Poet Residence: căn 3PN góc 89,4 m², 2 logia view biển Mỹ Khê-->
<h2>Đọc mặt bằng The Poet Residence để chọn căn</h2>
<ul>
<li><strong>Ưu tiên tầng cao</strong> cho view thoáng và ít tiếng ồn đường Hồ Xuân Hương.</li>
<li><strong>Hướng Đông Bắc</strong> mát buổi chiều, đón gió biển; <strong>hướng Tây Nam</strong> ngắm hoàng hôn, pháo hoa nhưng nắng chiều – kính Low-E giúp giảm nóng.</li>
<li><strong>Kiểm tra vị trí</strong> so với thang máy, phòng rác trên mặt bằng The Poet Residence của từng tầng.</li>
<li><strong>Căn cho thuê</strong>: 1PN+1 và 2PN view biển thường dễ cho thuê nhất.</li>
</ul>
<p>Xem toàn bộ layout trên trang {$poet} và bài <a href="/noi-that-the-poet-residence/">nội thất The Poet Residence</a> để biết căn bàn giao những gì.</p>
<h2>Mặt bằng The Poet Residence: tiện ích nằm ở đâu?</h2>
<p>Ngoài các tầng căn hộ, mặt bằng The Poet Residence dành tầng 1 cho sảnh, café, mini mart; tầng 2 cho nhà trẻ và phòng cộng đồng; tầng 3 cho hồ bơi trong nhà, gym, yoga; tầng mái cho vườn, bar và quảng trường ngắm pháo hoa. Hai tầng hầm có khoảng 92 chỗ ô tô và 353 chỗ xe máy. Nhờ tiện ích tập trung ở khối đế và mái, các tầng căn hộ yên tĩnh hơn.</p>
<!--hh-img:img/the-poet/the-poet-mat-bang-tien-ich-tang-3.jpg|Mặt bằng The Poet Residence tầng 3: hồ bơi người lớn, hồ trẻ em, khu thư giãn, cà phê bar-->
<h2>Chọn căn theo ngân sách và mục đích</h2>
<p>Khi tư vấn chọn căn, Hiệp thường hỏi khách hai câu: mua để ở hay cho thuê, và ngân sách thực tế là bao nhiêu – từ đó mới khoanh vùng tầng, hướng phù hợp.</p>
<p>Ngân sách vừa phải, mua cho thuê: căn 1PN+1. Gia đình trẻ: 2PN 64 – 66 m² view biển. Gia đình đông người, cần phòng khách rộng: 2PN góc view sông hoặc 3PN góc view biển. Khách tìm sản phẩm hiếm: penthouse thông tầng. Hoàng Hiệp có thể gửi mặt bằng The Poet Residence từng tầng kèm danh sách căn còn trống để anh chị so sánh trực tiếp.</p>
{$poetcta}
{$poetsrc}
HTML
		,
		'seo'      => array(
			'seo_title' => 'Mặt bằng The Poet Residence: 12 căn/tầng, 1PN+1 – 3PN',
			'desc'      => 'Mặt bằng The Poet Residence: mỗi tầng 12 căn, 1PN+1 45,8 m², 2PN 64,4 – 80,6 m², 3PN góc 89,4 m², 5 penthouse – cách chọn căn view biển hay sông Hàn.',
			'points'    => array(
				'Tầng 4 – 23 mỗi tầng 12 căn; 5 penthouse thông tầng 190 – 235 m² trên cùng',
				'1PN+1 khoảng 45,8 m²; 2PN 64,4 – 66,2 m² view biển; 2PN góc 74,9 – 80,6 m² view sông Hàn; 3PN góc 89,4 m²',
				'Tầng cao 3,3 m, hành lang 1,8 m, 4 thang máy, mỗi tầng có phòng rác riêng',
			),
			'faq'       => array(
				array( 'Mỗi tầng The Poet Residence có bao nhiêu căn?', 'Tầng điển hình (4 – 23) có 12 căn.' ),
				array( 'Căn nhỏ nhất bao nhiêu m²?', 'Theo mặt bằng The Poet Residence, căn 1PN+1 khoảng 45,8 – 46,7 m² thông thủy là căn nhỏ nhất.' ),
				array( 'Căn nào view biển Mỹ Khê?', 'Các căn phía Đông Bắc: 1PN+1, 2PN 64 – 66 m² và 3PN góc 89,4 m².' ),
				array( 'Có penthouse không?', 'Có 5 căn penthouse thông tầng 190 – 235 m² ở các tầng trên cùng.' ),
			),
		),
		'sources'  => $poetsources,
	);

	/* ---------------- The Poet – Giá và thanh toán ---------------- */
	$posts[] = array(
		'slug'     => 'gia-the-poet-residence-thanh-toan',
		'title'    => 'Giá The Poet Residence 11/2026: chỉ từ khoảng 4,94 tỷ, thanh toán và vay thế nào?',
		'excerpt'  => 'Giá The Poet Residence tham khảo 11/2026 chỉ từ khoảng 4,94 tỷ (đã gồm VAT) cho căn 1PN+1; đặt cọc 200 triệu, ký hợp đồng 15%, các phương thức thanh toán theo tiến độ, thanh toán sớm 70%, vay 50 – 70% hỗ trợ lãi suất.',
		'keyword'  => 'giá The Poet Residence',
		'keywords_extra' => array( 'bảng giá The Poet Residence', 'thanh toán The Poet Residence', 'vay mua căn hộ The Poet' ),
		'project'  => 'the-poet-residence-da-nang',
		'schedule' => '2026-11-25 08:15',
		'category' => 'Tin dự án',
		'tags'     => array( 'The Poet Residence', 'Giá căn hộ', 'Thanh toán' ),
		'image'    => 'plugin:img/the-poet/the-poet-phoi-canh-goc-duong.jpg',
		'image_alt' => 'Giá The Poet Residence – tòa tháp 25 tầng trên đường Hồ Xuân Hương (phối cảnh)',
		'content'  => <<<HTML
<p><strong>Giá The Poet Residence</strong> tham khảo tháng 11/2026 chỉ từ khoảng 4,94 tỷ đồng (đã gồm VAT) cho căn 1PN+1 khoảng 45,8 m²; giá các căn lớn hơn thay đổi theo tầng, hướng view và phương thức thanh toán. Bài viết tóm tắt giá The Poet Residence và các cách thanh toán, vay ngân hàng để anh chị tính dòng tiền trước khi chọn căn.</p>
<!--hh-featured-->
<h2>Giá The Poet Residence tham khảo 11/2026</h2>
<p>Theo bảng hàng các tầng thấp (tháng 11/2026), căn 1PN+1 có giá chỉ từ khoảng 4,94 tỷ đồng, đã gồm VAT, chưa gồm kinh phí bảo trì. Đơn giá tham khảo khoảng 92 – 107 triệu/m² thông thủy; tầng cao, căn góc và căn view biển cao hơn. Giá từng căn cụ thể và căn còn trống thay đổi theo từng đợt – liên hệ để nhận bảng giá mới nhất.</p>
<!--hh-img:img/the-poet/the-poet-phoi-canh-goc-duong.jpg|Giá The Poet Residence chỉ từ khoảng 4,94 tỷ – tòa tháp 25 tầng trên đường Hồ Xuân Hương (phối cảnh)-->
<h2>Lịch thanh toán tiêu chuẩn</h2>
<table>
<thead><tr><th>Đợt</th><th>Thời điểm</th><th>Tỷ lệ</th></tr></thead>
<tbody>
<tr><td>Đặt cọc</td><td>Ký thỏa thuận đặt cọc</td><td>200 triệu</td></tr>
<tr><td>Đợt 1</td><td>Trong 10 ngày, ký hợp đồng mua bán</td><td>15% (gồm cọc)</td></tr>
<tr><td>Đợt 2 – 7</td><td>Theo tiến độ xây dựng (sàn tầng 15, 20, 25, cất nóc)</td><td>55%</td></tr>
<tr><td>Đợt 8</td><td>Nhận thông báo bàn giao</td><td>25% + kinh phí bảo trì</td></tr>
<tr><td>Đợt 9</td><td>Nhận giấy chứng nhận</td><td>5%</td></tr>
</tbody>
</table>
<h2>Các phương thức thanh toán khác</h2>
<ul>
<li><strong>Thanh toán sớm 70%</strong> trong 30 ngày sau ký hợp đồng mua bán – mức ưu đãi cao nhất.</li>
<li><strong>Nhận nhà ưu việt:</strong> thanh toán khoảng 45% trước bàn giao, 25% khi nhận nhà, 25% sau 12 tháng.</li>
<li><strong>Vay ngân hàng</strong> 50 – 70% giá trị căn; chủ đầu tư hỗ trợ lãi suất 100% đến khi nhận nhà, 50% thêm 12 tháng (tối đa 24 tháng); ân hạn gốc 18 – 36 tháng tùy ngân hàng.</li>
</ul>
<p>Ngân hàng bảo lãnh là VietinBank; cho vay có VietinBank, Vietcombank, MB. Mức chiết khấu theo từng phương thức thay đổi theo đợt chính sách.</p>
<h2>Giá The Poet Residence có hợp lý?</h2>
<p>Đây là câu nhiều khách hỏi Hiệp nhất; dưới đây là góc nhìn của Hiệp khi so với mặt bằng giá khu vực.</p>
<p>So với mặt bằng căn hộ ven biển Mỹ Khê, giá The Poet Residence nằm ở phân khúc cao cấp nhưng đi kèm vị trí cách biển khoảng 300 m, pháp lý đã đủ điều kiện bán (Sở Xây dựng xác nhận 263 căn ngày 24/6/2026), tổng thầu Central và bàn giao hoàn thiện. Người mua nên so sánh tổng chi phí sở hữu: giá căn, phí bảo trì 2%, chi phí đồ rời và lãi vay sau thời gian hỗ trợ.</p>
<h2>Ví dụ dòng tiền khi mua theo tiến độ</h2>
<p>Lấy căn 1PN+1 có giá chỉ từ khoảng 4,94 tỷ làm ví dụ: đặt cọc 200 triệu, khi ký hợp đồng thanh toán đủ 15% (khoảng 741 triệu gồm cọc), sau đó 55% chia theo các mốc xây dựng, 25% khi nhận nhà và 5% khi có sổ. Nếu vay ngân hàng, khách chỉ cần chuẩn bị phần vốn tự có ban đầu; lãi được chủ đầu tư hỗ trợ đến khi nhận nhà. Số tiền cụ thể tùy căn và chính sách tại thời điểm ký – giá The Poet Residence ở ví dụ chỉ để tham khảo.</p>
<h2>Giá The Poet Residence đã gồm những gì?</h2>
<p>Giá The Poet Residence trong bảng hàng đã gồm VAT và nội thất bàn giao hoàn thiện (sàn, trần, cửa, điều hòa, bếp, thiết bị vệ sinh), chưa gồm 2% kinh phí bảo trì và lệ phí trước bạ khi làm sổ. Khi so sánh giá với dự án khác, nên quy về cùng một chuẩn: cùng có VAT, cùng tiêu chuẩn bàn giao.</p>
<p>Đọc thêm <a href="/mat-bang-the-poet-residence/">mặt bằng The Poet Residence</a>, <a href="/chi-phi-khi-mua-can-ho-moi-ngoai-gia-ban/">chi phí khi mua căn hộ mới ngoài giá bán</a> và trang {$poet}.</p>
{$poetcta}
{$poetsrc}
HTML
		,
		'seo'      => array(
			'seo_title' => 'Giá The Poet Residence 11/2026: chỉ từ 4,94 tỷ',
			'desc'      => 'Giá The Poet Residence tham khảo 11/2026 chỉ từ khoảng 4,94 tỷ (gồm VAT); cọc 200 triệu, ký HĐMB 15%, thanh toán sớm 70%, vay 50 – 70% hỗ trợ lãi suất.',
			'points'    => array(
				'Giá chỉ từ khoảng 4,94 tỷ (căn 1PN+1, đã gồm VAT) – tham khảo 11/2026',
				'Đặt cọc 200 triệu, ký hợp đồng mua bán 15%, 55% theo tiến độ, 25% khi nhận nhà, 5% khi có sổ',
				'Thanh toán sớm 70% ưu đãi cao nhất; vay 50 – 70%, hỗ trợ lãi suất tối đa 24 tháng',
			),
			'faq'       => array(
				array( 'Giá The Poet Residence bao nhiêu?', 'Tham khảo 11/2026: chỉ từ khoảng 4,94 tỷ đồng cho căn 1PN+1, đã gồm VAT; căn lớn, tầng cao giá cao hơn.' ),
				array( 'Đặt cọc bao nhiêu?', '200 triệu đồng; trong 10 ngày ký hợp đồng mua bán và thanh toán đủ 15% (gồm cọc).' ),
				array( 'Vay ngân hàng được bao nhiêu?', '50 – 70% giá trị căn; chủ đầu tư hỗ trợ lãi suất tối đa 24 tháng; ngân hàng VietinBank, Vietcombank, MB.' ),
				array( 'Người nước ngoài có mua được không?', 'Chưa – Sở Xây dựng yêu cầu chủ đầu tư không bán cho tổ chức, cá nhân nước ngoài.' ),
			),
		),
		'sources'  => $poetsources,
	);

	/* ---------------- 22/11 – Sun Saphia: Early Bird 3%, 938 booking (ảnh anh Hiệp chụp tại sự kiện) ---------------- */
	$posts[] = array(
		'slug'     => 'early-bird-sun-saphia-residence-chiet-khau-3',
		'title'    => 'Early Bird Sun Saphia Residence chiết khấu 3%: chủ đầu tư công bố tại sự kiện, ghi nhận 938 booking',
		'excerpt'  => 'Sun Property chính thức công bố Early Bird Sun Saphia Residence chiết khấu 3% cho khách hàng tiên phong và ghi nhận 938 booking tại sự kiện Radiance of Heritage ở Đà Nẵng. Ý nghĩa với người đang giữ chỗ và cách chuẩn bị trước ngày mở bán.',
		'keyword'  => 'Early Bird Sun Saphia Residence',
		'keywords_extra' => array( 'Sun Saphia Residence chiết khấu 3%', 'Sun Saphia Residence 938 booking', 'Radiance of Heritage', 'Sun Saphia Residence' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-11-22 11:15',
		'category' => 'Tin dự án',
		'tags'     => array( 'Sun Saphia Residence', 'Chính sách bán hàng', 'Sun Group' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-su-kien-938-booking.jpg',
		'image_alt' => 'Early Bird Sun Saphia Residence – màn hình sự kiện Radiance of Heritage chúc mừng 938 booking',
		'content'  => <<<'HTML'
<p><strong>Early Bird Sun Saphia Residence</strong> đã được Sun Property (thành viên Tập đoàn Sun Group) chính thức công bố: chiết khấu 3% dành cho "chủ nhân tiên phong". Cũng tại sự kiện Radiance of Heritage – Kiệt tác giữa biển trời ở Đà Nẵng, màn hình sân khấu chúc mừng con số 938 booking cho dự án <a href="/du-an/sun-saphia-residence/">Sun Saphia Residence</a>. Hiệp có mặt tại hội trường và ghi lại các thông tin dưới đây để khách đang giữ chỗ nắm nhanh.</p>
<!--hh-featured-->
<h2>Early Bird Sun Saphia Residence: chiết khấu 3% cho khách tiên phong</h2>
<p>Slide công bố tại sự kiện ghi rõ "Đặc quyền cho chủ nhân tiên phong – Early Bird – Chiết khấu 3%". Poster chính thức của chủ đầu tư cũng dùng đúng thông điệp "Chính thức công bố Early Bird 3%". Early Bird Sun Saphia Residence là mức ưu đãi dành cho nhóm khách vào sớm, cộng vào chính sách bán hàng chung sẽ công bố khi mở bán.</p>
<!--hh-img:img/sun-saphia/sun-saphia-su-kien-early-bird-chiet-khau-3.jpg|Slide Early Bird Sun Saphia Residence chiết khấu 3% – đặc quyền cho chủ nhân tiên phong tại sự kiện-->
<p>Chủ đầu tư chưa công bố trên slide các điều kiện chi tiết như thời hạn áp dụng, nhóm khách được hưởng (khách đã có booking hay khách ký trong khung thời gian nhất định) và cách cộng dồn với các ưu đãi khác. Những điểm này sẽ nằm trong văn bản chính sách bán hàng chính thức; Hiệp sẽ cập nhật ngay khi nhận được bản của chủ đầu tư.</p>
<h2>Early Bird Sun Saphia Residence 3% tương đương bao nhiêu tiền?</h2>
<p>Bảng dưới tính thử Early Bird Sun Saphia Residence 3% trên giá dự kiến studio 30 m² tầng 15 mà chủ đầu tư đưa ra trước đây (giá có vay, chưa VAT và 2% bảo trì). Đây chỉ là phép tính minh họa, chưa phải bảng giá chính thức và chưa trừ các ưu đãi khác.</p>
<table>
<thead><tr><th>Căn tham khảo</th><th>Giá dự kiến</th><th>3% Early Bird (ước tính)</th></tr></thead>
<tbody>
<tr><td>Studio 30 m² – dãy phía sau</td><td>Khoảng 2,13 tỷ</td><td>Khoảng 64 triệu</td></tr>
<tr><td>Studio 30 m² – cánh bên</td><td>Khoảng 2,37 tỷ</td><td>Khoảng 71 triệu</td></tr>
<tr><td>Studio 30 m² – dãy mặt biển</td><td>Khoảng 2,85 tỷ</td><td>Khoảng 86 triệu</td></tr>
</tbody>
</table>
<p>Với căn 1PN+ hoặc 2PN có tổng giá cao hơn, số tiền Early Bird Sun Saphia Residence tương ứng sẽ lớn hơn. Khi chủ đầu tư công bố bảng giá chính thức, con số thực tế có thể khác bảng trên.</p>
<h2>938 booking cho 782 căn: con số này nói lên điều gì?</h2>
<!--hh-img:img/sun-saphia/sun-saphia-su-kien-938-booking.jpg|Sự kiện Radiance of Heritage công bố Early Bird Sun Saphia Residence và chúc mừng 938 booking-->
<p>Sun Saphia Residence có 782 căn trong tòa 30 tầng cao 114 m tại khu Sơn Thủy, Ngũ Hành Sơn. Con số 938 booking mà chủ đầu tư công bố đã vượt tổng số căn, tức trung bình khoảng 1,2 booking trên mỗi căn. Booking là đăng ký giữ chỗ để được tham gia chọn căn, chưa phải hợp đồng mua bán, nên không phải tất cả booking sẽ chuyển thành giao dịch.</p>
<p>Điều Hiệp để ý nhất là sự chênh lệch giữa các loại căn: 513 studio chiếm phần lớn quỹ căn, trong khi 2PN chỉ có 133 căn và 1PN+ chỉ 108 căn. Nếu nhiều khách cùng nhắm căn 2PN góc hoặc studio dãy mặt biển, những căn đó sẽ hết trước. Khách đang có booking và muốn hưởng Early Bird Sun Saphia Residence nên chuẩn bị sẵn 2 – 3 phương án căn thay vì chỉ một mã căn duy nhất.</p>
<h2>Khách đã giữ chỗ cần làm gì trước ngày mở bán?</h2>
<ul>
<li><strong>Xác nhận điều kiện Early Bird Sun Saphia Residence:</strong> hỏi rõ thời hạn và việc ưu đãi 3% có áp dụng cho booking của mình hay không.</li>
<li><strong>Chốt ngân sách và phương án vay:</strong> tài liệu dự án nêu ngân hàng hỗ trợ gồm Vietcombank, BIDV, NCB; nên làm hồ sơ sơ bộ trước để không lỡ thời gian ký.</li>
<li><strong>Chọn trước nhóm căn:</strong> xem mặt bằng tầng, hướng nắng và view; bài <a href="/studio-hay-1pn-sun-saphia-residence/">studio hay 1PN+ Sun Saphia Residence</a> so sánh chi tiết hai loại căn phổ biến.</li>
<li><strong>Đọc kỹ pháp lý cọc:</strong> theo <a href="https://thuvienphapluat.vn/van-ban/Bat-dong-san/Luat-Kinh-doanh-bat-dong-san-29-2023-QH15-530116.aspx" target="_blank" rel="noopener">Luật Kinh doanh bất động sản 2023</a>, chủ đầu tư chỉ được thu tiền đặt cọc không quá 5% giá bán khi nhà ở hình thành trong tương lai đã đủ điều kiện đưa vào kinh doanh.</li>
</ul>
<h2>Lịch mở bán và nhận định của Hoàng Hiệp</h2>
<p>Sau đợt công bố Early Bird Sun Saphia Residence, theo lịch triển khai cập nhật gần nhất, sự kiện bán hàng chính thức của chủ đầu tư dự kiến ngày 05/12/2026 tại Đà Nẵng; bảng giá chính thức sẽ công bố vào thời điểm đó. Dự án có thời hạn 50 năm kể từ 17/09/2026 và dự kiến bàn giao tháng 11/2028. Thông tin về chủ đầu tư xem bài <a href="/chu-dau-tu-sun-saphia-residence-la-ai/">chủ đầu tư Sun Saphia Residence là ai</a>.</p>
<p>Ở góc nhìn của Hiệp, Early Bird Sun Saphia Residence 3% có ý nghĩa nhất với người đã chắc chắn mua: số tiền tiết kiệm được với một studio đã tương đương vài tháng tiền thuê. Còn với người đang cân nhắc, đừng để chữ "tiên phong" làm vội: hãy đặt bài toán dòng tiền và khả năng vay lên trước, rồi mới quyết định giữ hay nhả booking.</p>
<p>Cần cập nhật điều kiện Early Bird Sun Saphia Residence, mặt bằng tầng và tư vấn chọn căn Sun Saphia Residence trước ngày mở bán, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: thông tin công bố tại sự kiện Radiance of Heritage của Sun Property (ảnh Hoàng Hiệp chụp tại sự kiện) và poster Early Bird của chủ đầu tư; tài liệu giới thiệu dự án 10/2026 (quy mô, giá dự kiến, ngân hàng); Luật Kinh doanh bất động sản 2023 (Thư viện Pháp luật). Giá và ưu đãi là tham khảo, áp dụng theo chính sách chính thức của chủ đầu tư.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Early Bird Sun Saphia Residence: chiết khấu 3%, 938 booking',
			'desc'      => 'Early Bird Sun Saphia Residence chiết khấu 3% cho khách tiên phong, chủ đầu tư công bố 938 booking cho 782 căn. Số tiền ưu đãi ước tính và việc cần làm.',
			'points'    => array(
				'Early Bird Sun Saphia Residence: chiết khấu 3% cho chủ nhân tiên phong, Sun Property chính thức công bố',
				'Sự kiện Radiance of Heritage chúc mừng 938 booking – vượt 782 căn của dự án',
				'Với studio giá dự kiến 2,13 – 2,85 tỷ, 3% tương đương khoảng 64 – 86 triệu (ước tính)',
				'Sự kiện bán hàng chính thức dự kiến 05/12/2026; điều kiện Early Bird theo chính sách chủ đầu tư',
			),
			'faq'       => array(
				array( 'Early Bird Sun Saphia Residence là gì?', 'Là ưu đãi chiết khấu 3% dành cho khách hàng tiên phong, được Sun Property chính thức công bố tại sự kiện Radiance of Heritage ở Đà Nẵng.' ),
				array( 'Ai được hưởng chiết khấu 3%?', 'Điều kiện cụ thể (thời hạn, nhóm khách, cách cộng dồn) theo văn bản chính sách bán hàng của chủ đầu tư. Liên hệ Hoàng Hiệp để kiểm tra booking của anh chị có được áp dụng không.' ),
				array( 'Sun Saphia Residence có bao nhiêu booking?', 'Tại sự kiện, chủ đầu tư công bố 938 booking, trong khi dự án có 782 căn hộ.' ),
				array( 'Khi nào Sun Saphia Residence mở bán chính thức?', 'Theo lịch cập nhật gần nhất, sự kiện bán hàng của chủ đầu tư dự kiến ngày 05/12/2026 tại Đà Nẵng, bảng giá chính thức công bố khi mở bán.' ),
			),
		),
		'sources'  => array(
			'https://thuvienphapluat.vn/van-ban/Bat-dong-san/Luat-Kinh-doanh-bat-dong-san-29-2023-QH15-530116.aspx',
		),
	);

	/* ---------------- 23/11 – Sun Group khởi công Khu đô thị số 1 Măng Đen (thông cáo Sun Group, ảnh anh Hiệp gửi) ---------------- */
	$posts[] = array(
		'slug'     => 'khoi-cong-khu-do-thi-so-1-mang-den-sun-group',
		'title'    => 'Sun Group khởi công Khu đô thị số 1 Măng Đen: 264,4 ha, gần 6.700 tỷ đồng, "rừng trong thị trấn"',
		'excerpt'  => 'Ngày 23/11/2026, Sun Group khởi công Khu đô thị số 1 tại xã Măng Đen, tỉnh Quảng Ngãi: 264,4 ha, vốn gần 6.700 tỷ đồng, mật độ xây dựng tối đa 23,2%, 4 tiểu khu thể thao, nghỉ dưỡng – chăm sóc sức khỏe, biệt thự rừng thông và vui chơi giải trí.',
		'keyword'  => 'Khu đô thị số 1 Măng Đen',
		'keywords_extra' => array( 'Sun Group Măng Đen', 'khởi công Măng Đen 2026', 'bất động sản Măng Đen', 'thị trấn nghỉ dưỡng cao nguyên' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-11-23 14:45',
		'category' => 'Tin dự án',
		'tags'     => array( 'Sun Group', 'Măng Đen', 'Quảng Ngãi' ),
		'image'    => 'plugin:img/tin-tuc/mang-den-khu-do-thi-so-1-phoi-canh-ho-rung-thong.jpg',
		'image_alt' => 'Khu đô thị số 1 Măng Đen của Sun Group – phối cảnh hồ và rừng thông',
		'content'  => <<<'HTML'
<p><strong>Khu đô thị số 1 Măng Đen</strong> chính thức được Sun Group khởi công ngày 23/11/2026 tại xã Măng Đen, tỉnh Quảng Ngãi. Theo thông cáo của tập đoàn, dự án rộng 264,4 ha, tổng vốn đầu tư gần 6.700 tỷ đồng, định hướng thành một thị trấn nghỉ dưỡng cao nguyên theo tinh thần "rừng trong thị trấn, thị trấn trong rừng".</p>
<!--hh-featured-->
<h2>Khu đô thị số 1 Măng Đen: thông tin chính</h2>
<table>
<thead><tr><th>Nội dung</th><th>Thông tin</th></tr></thead>
<tbody>
<tr><td>Chủ đầu tư</td><td>Sun Group (pháp nhân thực hiện: Sun World, theo báo chí)</td></tr>
<tr><td>Vị trí</td><td>Xã Măng Đen, tỉnh Quảng Ngãi; tiếp giáp Quốc lộ 24</td></tr>
<tr><td>Quy mô</td><td>264,4 ha</td></tr>
<tr><td>Tổng vốn</td><td>Gần 6.700 tỷ đồng</td></tr>
<tr><td>Mật độ xây dựng</td><td>Tối đa 23,2% toàn khu</td></tr>
<tr><td>Khởi công</td><td>23/11/2026</td></tr>
</tbody>
</table>
<!--hh-img:img/tin-tuc/mang-den-khu-do-thi-so-1-le-khoi-cong-23-11-2026.jpg|Lễ khởi công Khu đô thị số 1 Măng Đen ngày 23/11/2026-->
<h2>4 tiểu khu của Khu đô thị số 1 Măng Đen</h2>
<ul>
<li><strong>Tiểu khu đô thị thể thao:</strong> bên danh thắng hồ Toong Đam, gồm chuỗi công viên thể thao đa năng, tổ hợp giải trí 24/7, phố thương mại và ẩm thực.</li>
<li><strong>Tiểu khu nghỉ dưỡng và chăm sóc sức khỏe:</strong> bên hồ sinh thái, điểm nhấn là tổ hợp y tế, trị liệu rộng hơn 16 ha theo mô hình làng an dưỡng.</li>
<li><strong>Khu ở sinh thái giữa rừng thông:</strong> biệt thự kiến trúc sinh thái bám theo địa hình, nằm dưới tán rừng.</li>
<li><strong>Khu ở sinh thái gắn với vui chơi giải trí:</strong> công viên giải trí ngoài trời, quảng trường sự kiện và phố thương mại trải nghiệm.</li>
</ul>
<!--hh-img:img/tin-tuc/mang-den-khu-do-thi-so-1-phoi-canh-the-thao.jpg|Phối cảnh tiểu khu đô thị thể thao, Khu đô thị số 1 Măng Đen-->
<p>Trước lễ khởi công, báo chí từng đưa tin dự án đã được tháo gỡ thủ tục đất đai, giao đất đợt đầu hơn 200 ha. Đây là dự án đầu tiên trong ba khu đô thị lớn được quy hoạch tại Măng Đen, theo <a href="https://cafef.vn/du-an-khu-do-thi-hon-6700-ty-dong-rong-264-ha-cua-sun-group-tai-noi-duoc-vi-nhu-da-lat-thu-hai-cua-tay-nguyen-co-dien-bien-moi-18826073107101667.chn" target="_blank" rel="noopener">CafeF</a>.</p>
<h2>Hạ tầng kết nối và mục tiêu du lịch</h2>
<p>Khu đô thị số 1 Măng Đen nằm cạnh Quốc lộ 24, đón đầu tuyến cao tốc nối Kon Tum và Quảng Ngãi cùng quy hoạch Cảng hàng không Măng Đen. Theo Sun Group, dự án góp phần đưa Măng Đen tới mục tiêu Khu du lịch quốc gia, đón khoảng 2,5 triệu lượt khách mỗi năm vào năm 2030.</p>
<!--hh-img:img/tin-tuc/mang-den-khu-do-thi-so-1-flycam-hien-trang.jpg|Hiện trạng khu vực khởi công Khu đô thị số 1 Măng Đen nhìn từ trên cao-->
<h2>Khu đô thị số 1 Măng Đen khác gì các dự án nghỉ dưỡng biển?</h2>
<p>Khác với căn hộ, biệt thự ven biển ở Đà Nẵng hay Phú Quốc, Khu đô thị số 1 Măng Đen dựa vào khí hậu mát quanh năm của cao nguyên, rừng thông và hồ tự nhiên. Khách du lịch tới đây chủ yếu để nghỉ ngơi, chữa lành, cắm trại, nên tổ hợp chăm sóc sức khỏe hơn 16 ha và các công viên thể thao là điểm nhấn của dự án. Nhịp khai thác của Khu đô thị số 1 Măng Đen vì vậy phụ thuộc nhiều vào tiến độ cao tốc và sân bay, khi việc đi lại hiện vẫn chủ yếu bằng Quốc lộ 24 qua đèo.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Với Khu đô thị số 1 Măng Đen, Sun Group đang đi đúng con đường Sun Group từng làm ở Bà Nà, Phú Quốc hay Sa Pa: đi trước bằng du lịch, hạ tầng giải trí, sau đó mới tới bất động sản nghỉ dưỡng. Hiệp thấy điểm khác ở đây là mật độ xây dựng chỉ 23,2%, nghĩa là phần lớn diện tích giữ lại cho rừng, hồ và cảnh quan – yếu tố quyết định giá trị lâu dài của một thị trấn cao nguyên.</p>
<p>Với khách đang để dành tiền cho bất động sản Sun Group, Hiệp khuyên chưa vội xuống tiền ở Măng Đen khi chưa có thông tin sản phẩm, giá và pháp lý chính thức. Trong lúc chờ, các dự án Sun Group đã mở bán tại Đà Nẵng như <a href="/du-an/sun-saphia-residence/">Sun Saphia Residence</a> hay <a href="/du-an/sun-symphony-residence/">Sun Symphony Residence</a> có thông tin rõ ràng hơn để so sánh.</p>
<p>Cần cập nhật thông tin dự án Sun Group tại Đà Nẵng và các khu vực lân cận, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: thông cáo Tập đoàn Sun Group ngày 23/11/2026 (quy mô, vốn, các tiểu khu, mục tiêu du lịch); CafeF (giao đất, ba khu đô thị tại Măng Đen). Ảnh: Sun Group.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Khu đô thị số 1 Măng Đen: Sun Group khởi công 264,4 ha',
			'desc'      => 'Khu đô thị số 1 Măng Đen được Sun Group khởi công 23/11/2026: 264,4 ha, vốn gần 6.700 tỷ đồng, mật độ xây dựng 23,2%, 4 tiểu khu nghỉ dưỡng cao nguyên.',
			'points'    => array(
				'Khu đô thị số 1 Măng Đen khởi công ngày 23/11/2026 tại xã Măng Đen, tỉnh Quảng Ngãi',
				'Quy mô 264,4 ha, tổng vốn gần 6.700 tỷ đồng, mật độ xây dựng tối đa 23,2%',
				'4 tiểu khu: thể thao, nghỉ dưỡng – chăm sóc sức khỏe, biệt thự rừng thông, vui chơi giải trí',
				'Mục tiêu đưa Măng Đen đón khoảng 2,5 triệu lượt khách mỗi năm vào 2030',
			),
			'faq'       => array(
				array( 'Khu đô thị số 1 Măng Đen ở đâu?', 'Tại xã Măng Đen, tỉnh Quảng Ngãi, tiếp giáp Quốc lộ 24.' ),
				array( 'Quy mô và vốn đầu tư bao nhiêu?', 'Rộng 264,4 ha, tổng vốn gần 6.700 tỷ đồng, mật độ xây dựng tối đa 23,2%.' ),
				array( 'Dự án có những phân khu nào?', 'Bốn tiểu khu: đô thị thể thao bên hồ Toong Đam, nghỉ dưỡng và chăm sóc sức khỏe, khu ở sinh thái giữa rừng thông, khu ở gắn với vui chơi giải trí.' ),
				array( 'Đã có giá bán chưa?', 'Chưa. Sun Group mới khởi công, chưa công bố sản phẩm, giá và chính sách bán hàng.' ),
			),
		),
		'sources'  => array(
			'https://cafef.vn/du-an-khu-do-thi-hon-6700-ty-dong-rong-264-ha-cua-sun-group-tai-noi-duoc-vi-nhu-da-lat-thu-hai-cua-tay-nguyen-co-dien-bien-moi-18826073107101667.chn',
		),
	);

	/* ---------------- 23/11 – Masteri Rivera Danang bàn giao căn hộ 29/11/2026 (thông báo Masterise Homes, anh Hiệp gửi) ---------------- */
	$posts[] = array(
		'slug'     => 'ban-giao-masteri-rivera-danang-29-11-2026',
		'title'    => 'Bàn giao Masteri Rivera Danang ngày 29/11/2026: Masterise Homes đón cư dân đầu tiên tại Đà Nẵng',
		'excerpt'  => 'Masterise Homes tổ chức lễ bàn giao căn hộ Masteri Rivera Danang "Trọn vẹn nhịp sống giao hòa" lúc 10:00 Chủ nhật 29/11/2026 tại 50 Quy Mỹ, Hòa Cường. Dự án đầu tiên của chủ đầu tư tại Đà Nẵng: 2 tháp, gần 1.200 căn, 31 tiện ích.',
		'keyword'  => 'bàn giao Masteri Rivera Danang',
		'keywords_extra' => array( 'Masteri Rivera Danang', 'Masterise Homes Đà Nẵng', 'căn hộ bàn giao Đà Nẵng 2026', 'căn hộ ven sông Cẩm Lệ' ),
		'project'  => 'masteri-da-nang',
		'schedule' => '2026-11-23 16:00',
		'category' => 'Tin dự án',
		'tags'     => array( 'Masteri Rivera Danang', 'Masterise Homes', 'Bàn giao' ),
		'image'    => 'plugin:img/masteri-rivera-danang/masteri-rivera-danang-le-ban-giao-29-11-2026.jpg',
		'image_alt' => 'Bàn giao Masteri Rivera Danang ngày 29/11/2026 – lễ bàn giao căn hộ Masterise Homes',
		'content'  => <<<'HTML'
<p><strong>Bàn giao Masteri Rivera Danang</strong> sẽ chính thức diễn ra vào 10:00 Chủ nhật, ngày 29/11/2026: Masterise Homes tổ chức lễ bàn giao căn hộ với chủ đề "Trọn vẹn nhịp sống giao hòa" tại văn phòng bán hàng số 50 Quy Mỹ, phường Hòa Cường, Đà Nẵng. Đây là dự án đầu tiên của chủ đầu tư tại Đà Nẵng và cũng là thời điểm những cư dân đầu tiên nhận nhà.</p>
<!--hh-featured-->
<h2>Lịch bàn giao Masteri Rivera Danang</h2>
<table>
<thead><tr><th>Nội dung</th><th>Thông tin</th></tr></thead>
<tbody>
<tr><td>Sự kiện</td><td>Lễ bàn giao căn hộ "Trọn vẹn nhịp sống giao hòa"</td></tr>
<tr><td>Thời gian</td><td>10:00, Chủ nhật 29/11/2026</td></tr>
<tr><td>Địa điểm</td><td>Văn phòng bán hàng Masterise Homes, 50 Quy Mỹ, phường Hòa Cường, Đà Nẵng</td></tr>
<tr><td>Chủ đầu tư</td><td>Masterise Homes</td></tr>
</tbody>
</table>
<p>Trước khi bàn giao Masteri Rivera Danang, dự án đã cất nóc hai tòa tháp vào tháng 12/2025. Lễ bàn giao cho thấy dự án về đích sau khoảng một năm hoàn thiện, đúng giai đoạn cuối năm 2026 mà thị trường chờ đợi.</p>
<h2>Masteri Rivera Danang có gì?</h2>
<p>Dự án gồm hai tháp A và B cao 39 tầng, gần 1.200 căn hộ từ 1PN+ đến 3PN và căn Dual Key, nằm trên đường Quy Mỹ, khu Hòa Cường Nam, nhìn ra sông Cẩm Lệ, cạnh Cung thể thao Tiên Sơn. Theo chủ đầu tư, cư dân có hệ thống 31 tiện ích nội khu khép kín từ tầng 1 đến tầng 4, trong đó có hồ bơi resort, vườn dạo bộ và sân chơi trẻ em. Thông tin chi tiết xem trang <a href="/du-an/masteri-da-nang/">dự án Masteri Rivera Danang</a>.</p>
<!--hh-img:img/masteri-rivera-danang/masteri-rivera-danang-ho-boi-phoi-canh.jpg|Hồ bơi resort – tiện ích cư dân nhận khi bàn giao Masteri Rivera Danang (phối cảnh chủ đầu tư)-->
<h2>Khi nhận nhà bàn giao Masteri Rivera Danang, cần kiểm tra gì?</h2>
<ul>
<li><strong>Đối chiếu hợp đồng:</strong> diện tích thông thủy thực tế, sai số cho phép, danh mục vật liệu và thiết bị bàn giao.</li>
<li><strong>Kiểm tra kỹ thuật:</strong> thấm dột ở ban công, cửa sổ, nhà vệ sinh; điện, nước, điều hòa, ổ cắm; độ phẳng sàn, tường.</li>
<li><strong>Thủ tục tài chính:</strong> khoản thanh toán đợt nhận nhà, phí quản lý, kinh phí bảo trì 2% và lịch làm sổ.</li>
<li><strong>Lập biên bản tồn tại:</strong> ghi rõ hạng mục cần sửa và thời hạn khắc phục trước khi ký biên bản bàn giao.</li>
</ul>
<p>Chi tiết các bước, có thể tham khảo bài <a href="/masteri-da-nang-gia-tien-do-ban-giao/">giá, tiến độ và bàn giao Masteri Đà Nẵng</a>.</p>
<h2>Ý nghĩa của việc bàn giao Masteri Rivera Danang với thị trường</h2>
<p>Bàn giao Masteri Rivera Danang đưa thêm gần 1.200 căn hộ cao cấp vào khai thác ở khu Hòa Cường Nam, nơi trước đây chủ yếu là nhà phố và đất nền. Nguồn căn cho thuê dài hạn cho chuyên gia, gia đình trẻ làm việc ở trung tâm Hải Châu vì vậy sẽ dồi dào hơn. Với người mua, sau bàn giao Masteri Rivera Danang sẽ có thêm dữ liệu thật về giá thuê, phí quản lý và chất lượng vận hành để so sánh với các dự án khác cùng khu vực.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Với thị trường Đà Nẵng, một dự án căn hộ cao cấp bàn giao đúng hẹn là tín hiệu tốt cho người mua nhà hình thành trong tương lai. Hiệp để ý rằng sau bàn giao, giá thuê và giá chuyển nhượng thường "lộ" rõ hơn vì người mua nhìn được căn thật, tiện ích thật; đây là lúc nên so sánh căn đã hoàn thiện với các dự án còn đang xây cùng phân khúc như <a href="/du-an/sun-symphony-residence/">Sun Symphony Residence</a> ven sông Hàn.</p>
<p>Với khách đang cần căn nhận nhà ngay ở khu Hòa Cường Nam, bàn giao Masteri Rivera Danang mở thêm lựa chọn chuyển nhượng; nên xem trực tiếp căn và hướng view trước khi đặt cọc.</p>
<p>Cần xem căn chuyển nhượng hoặc tư vấn nhận nhà Masteri Rivera Danang, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: thông báo của Masterise Homes về Lễ bàn giao căn hộ Masteri Rivera Danang (29/11/2026); tài liệu chủ đầu tư (quy mô, tiện ích); quy định kinh phí bảo trì theo <a href="https://thuvienphapluat.vn/van-ban/Bat-dong-san/Luat-Nha-o-2023-27-2023-QH15-528669.aspx" target="_blank" rel="noopener">Luật Nhà ở 2023</a>.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Bàn giao Masteri Rivera Danang 29/11/2026: cần biết gì',
			'desc'      => 'Bàn giao Masteri Rivera Danang lúc 10:00 ngày 29/11/2026 tại 50 Quy Mỹ: dự án đầu tiên của Masterise Homes tại Đà Nẵng, 2 tháp, gần 1.200 căn, 31 tiện ích.',
			'points'    => array(
				'Bàn giao Masteri Rivera Danang: lễ "Trọn vẹn nhịp sống giao hòa" lúc 10:00 Chủ nhật 29/11/2026',
				'Địa điểm: văn phòng bán hàng Masterise Homes, 50 Quy Mỹ, phường Hòa Cường',
				'Dự án đầu tiên của Masterise Homes tại Đà Nẵng: 2 tháp 39 tầng, gần 1.200 căn, 31 tiện ích',
				'Khi nhận nhà: đối chiếu diện tích, kiểm tra thấm dột, thiết bị, lập biên bản tồn tại',
			),
			'faq'       => array(
				array( 'Masteri Rivera Danang bàn giao khi nào?', 'Lễ bàn giao căn hộ diễn ra lúc 10:00 Chủ nhật, ngày 29/11/2026, theo thông báo của Masterise Homes.' ),
				array( 'Lễ bàn giao tổ chức ở đâu?', 'Tại văn phòng bán hàng Masterise Homes, số 50 đường Quy Mỹ, phường Hòa Cường, Đà Nẵng.' ),
				array( 'Dự án có bao nhiêu căn và tiện ích?', 'Hai tháp A và B cao 39 tầng, gần 1.200 căn hộ, 31 tiện ích nội khu từ tầng 1 đến tầng 4.' ),
				array( 'Nhận nhà cần chuẩn bị gì?', 'Hợp đồng, giấy tờ tùy thân, khoản thanh toán đợt nhận nhà, phí quản lý, kinh phí bảo trì; kiểm tra kỹ căn và lập biên bản tồn tại nếu có.' ),
			),
		),
		'sources'  => array(
			'https://thuvienphapluat.vn/van-ban/Bat-dong-san/Luat-Nha-o-2023-27-2023-QH15-528669.aspx',
		),
	);

	/* ---------------- 27/11 – Hướng dẫn nhận mốc chỉ giới, bàn giao mặt bằng, cọc vỉa hè đất nền Hòa Xuân – Hòa Quý ---------------- */
	$posts[] = array(
		'slug'     => 'thu-tuc-nhan-moc-xay-dung-dat-nen-hoa-xuan',
		'title'    => 'Thủ tục nhận mốc xây dựng đất nền Hòa Xuân – Hòa Quý 2026: hồ sơ, cọc vỉa hè 200.000 – 400.000 đ/m², 7 – 10 ngày',
		'excerpt'  => 'Hướng dẫn chủ đất nền Hòa Xuân, Hòa Quý (Sun Group) nhận bàn giao mặt bằng, mốc chỉ giới xây dựng trước khi làm nhà: hồ sơ CCCD, sổ đỏ sao y 3 bản, 2 biểu mẫu, đặt cọc vỉa hè 200.000 – 400.000 đ/m², bàn giao trong 7 – 10 ngày làm việc và cách xin hoàn cọc.',
		'keyword'  => 'thủ tục nhận mốc xây dựng',
		'keywords_extra' => array( 'bàn giao mặt bằng đất nền Hòa Xuân', 'cọc vỉa hè Hòa Xuân', 'mốc chỉ giới xây dựng Hòa Quý', 'xây nhà đất nền Hòa Xuân' ),
		'project'  => 'sun-riverpolis',
		'schedule' => '2026-11-27 17:15',
		'category' => 'Pháp lý nhà đất',
		'tags'     => array( 'Hòa Xuân', 'Hòa Quý', 'Thủ tục xây nhà', 'Đất nền' ),
		'image'    => 'plugin:img/nam-hoa-xuan/nam-hoa-xuan-flycam-8-2025-phan-lo-ven-song-ngu-hanh-son.jpg',
		'image_alt' => 'Thủ tục nhận mốc xây dựng đất nền Hòa Xuân – Hòa Quý: khu phân lô ven sông nhìn từ trên cao (ảnh flycam thực tế)',
		'content'  => <<<'HTML'
<p><strong>Thủ tục nhận mốc xây dựng</strong> là bước bắt buộc trước khi chủ đất nền tại các dự án Hòa Xuân, Hòa Quý (Sun Group phát triển) khởi công làm nhà: chủ đất nộp hồ sơ, ký biên bản bàn giao mặt bằng, đặt cọc vỉa hè rồi nhận mốc chỉ giới xây dựng tại thực địa trong khoảng 7 – 10 ngày làm việc. Hướng dẫn dưới đây tổng hợp theo văn bản chủ đầu tư gửi các đơn vị bán hàng ngày 27/11/2026.</p>
<!--hh-featured-->
<h2>Thủ tục nhận mốc xây dựng gồm những bước nào?</h2>
<table>
<thead><tr><th>Bước</th><th>Chủ đất cần làm</th></tr></thead>
<tbody>
<tr><td>1. Chuẩn bị hồ sơ</td><td>CCCD sao y chứng thực 03 bản; sổ đỏ (hoặc hợp đồng chuyển nhượng quyền sử dụng đất) sao y chứng thực 03 bản</td></tr>
<tr><td>2. Ký 2 biểu mẫu</td><td>Đơn đề nghị hỗ trợ xác định mốc chỉ giới xây dựng (02 bản); biên bản bàn giao mặt bằng trước khi thi công (02 bản)</td></tr>
<tr><td>3. Đặt cọc vỉa hè</td><td>Chuyển khoản vào tài khoản công ty chủ đầu tư của đúng dự án ghi trên sổ đỏ</td></tr>
<tr><td>4. Nhận mốc tại thực địa</td><td>Trong 7 – 10 ngày làm việc kể từ khi đăng ký đặt lịch (không tính Chủ nhật, lễ, tết)</td></tr>
<tr><td>5. Xây nhà, hoàn cọc</td><td>Xây xong làm đơn đề nghị hoàn cọc, kèm ảnh hiện trạng vỉa hè</td></tr>
</tbody>
</table>
<p>Nơi tiếp nhận hồ sơ thủ tục nhận mốc xây dựng là Văn phòng Ban quản lý dự án trên đường Ánh Đ, phường Ngũ Hành Sơn, TP Đà Nẵng – gần cầu Đồng Nò, khu ven sông Hòa Xuân – Hòa Quý.</p>
<h2>Hồ sơ cần chuẩn bị khi làm thủ tục nhận mốc xây dựng</h2>
<p>Bộ hồ sơ cho thủ tục nhận mốc xây dựng khá gọn, nhưng nhiều chủ đất phải đi lại hai lần vì mang bản photo thường thay vì bản sao y chứng thực. Trước khi lên văn phòng, nên chuẩn bị đủ:</p>
<ul>
<li><strong>Căn cước công dân</strong> của chủ đất: 03 bản sao y chứng thực. Nếu sổ đứng tên hai vợ chồng, nên mang CCCD của cả hai.</li>
<li><strong>Sổ đỏ</strong> (Giấy chứng nhận quyền sử dụng đất) hoặc hợp đồng chuyển nhượng quyền sử dụng đất: 03 bản sao y chứng thực.</li>
<li>Thông tin lô đất ghi đúng như trên sổ: số lô, ký hiệu khu (ví dụ lô 15 B1.80), dự án Hòa Xuân hay Hòa Quý.</li>
</ul>
<p>Tại bộ phận tiếp nhận, chủ đất kê khai và ký 2 biểu mẫu: đơn đề nghị hỗ trợ xác định mốc chỉ giới xây dựng và biên bản bàn giao mặt bằng trước khi thi công. Trong thủ tục nhận mốc xây dựng, biên bản này ghi nhận hiện trạng lô đất, diện tích vỉa hè trước lô và số tiền cọc vỉa hè phải nộp.</p>
<!--hh-img:img/nam-hoa-xuan/nam-hoa-xuan-flycam-nha-pho-duong-ven-song.jpg|Nhà phố đã xây trên các lô đất nền ven sông – làm thủ tục nhận mốc xây dựng trước khi khởi công (ảnh flycam thực tế)-->
<h2>Cọc vỉa hè trong thủ tục nhận mốc xây dựng bao nhiêu?</h2>
<table>
<thead><tr><th>Hiện trạng vỉa hè trước lô</th><th>Đơn giá đặt cọc</th></tr></thead>
<tbody>
<tr><td>Đã hoàn thiện lát gạch</td><td>400.000 đồng/m²</td></tr>
<tr><td>Đã đổ bê tông, chưa lát gạch</td><td>200.000 đồng/m²</td></tr>
</tbody>
</table>
<p>Ví dụ minh họa: lô có 20 m² vỉa hè đã lát gạch thì khoản cọc khoảng 20 × 400.000 = 8 triệu đồng; diện tích vỉa hè chính xác lấy theo biên bản bàn giao mặt bằng.</p>
<p>Khi chuyển khoản tiền cọc trong thủ tục nhận mốc xây dựng, nội dung ghi theo cú pháp: <strong>TÊN CHỦ ĐẤT + SỐ CCCD + SỐ LÔ + TÊN DỰ ÁN</strong> (Hòa Xuân hoặc Hòa Quý, căn cứ thông tin trên sổ đỏ). Ví dụ: NGUYEN VAN A 0481880000xx LO 15 B1.80 HOA XUAN. Mỗi dự án có tài khoản nhận cọc riêng của công ty chủ đầu tư; chỉ chuyển vào đúng tài khoản ghi trên hướng dẫn chính thức hoặc do văn phòng Ban quản lý dự án cung cấp, không chuyển qua tài khoản cá nhân.</p>
<h2>Bao lâu thì nhận mốc chỉ giới xây dựng?</h2>
<p>Theo hướng dẫn thủ tục nhận mốc xây dựng, mặt bằng và mốc chỉ giới xây dựng được bàn giao tại thực địa trong vòng 7 – 10 ngày làm việc, tính từ lúc cán bộ phụ trách nhận đăng ký đặt lịch của chủ đất (không tính Chủ nhật, ngày lễ, tết). Nên đặt lịch nhận mốc sớm, trước khi chốt ngày khởi công với nhà thầu, để không bị dồn tiến độ.</p>
<p>Lưu ý: thủ tục nhận mốc xây dựng chỉ xác định ranh, cốt xây dựng của lô; chủ đất vẫn cần làm hồ sơ xin giấy phép xây dựng (hoặc thông báo khởi công nếu thuộc diện miễn phép) theo quy định, có thể tra cứu và nộp trên <a href="https://dichvucong.danang.gov.vn/">Cổng dịch vụ công TP Đà Nẵng</a>.</p>
<h2>Hoàn cọc vỉa hè – bước cuối của thủ tục nhận mốc xây dựng</h2>
<ul>
<li>Sau khi hoàn thành thi công, chủ đất làm <strong>đơn đề nghị hoàn trả cọc</strong>, đính kèm hình ảnh hiện trạng vỉa hè.</li>
<li>Chủ đầu tư kiểm tra, nghiệm thu hiện trạng vỉa hè rồi làm thủ tục hoàn trả tiền cọc.</li>
<li>Trong lúc xây, yêu cầu nhà thầu che chắn, không để vật liệu, xe cơ giới làm vỡ gạch, bó vỉa; vỉa hè hư hỏng có thể bị trừ chi phí sửa chữa khi hoàn cọc.</li>
</ul>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Hiệp thấy khoản cọc vỉa hè không lớn so với chi phí xây một căn nhà phố 4 – 5 tầng, nhưng là bước nhiều chủ đất bỏ quên vì nghĩ có sổ đỏ là xây được ngay. Đi đúng thủ tục nhận mốc xây dựng giúp xây đúng ranh, đúng chỉ giới, tránh phải đập sửa và được hoàn đủ tiền cọc khi xong.</p>
<p>Thủ tục nhận mốc xây dựng cũng là điều nên hỏi khi mua lại lô đất. Với người đang tìm mua đất nền Hòa Xuân, Hòa Quý để xây ở, các lô đã hoàn thiện vỉa hè và có hạ tầng đồng bộ thường xây nhanh hơn; nên hỏi rõ hiện trạng vỉa hè và tình trạng nhận mốc của lô trước khi đặt cọc mua.</p>
<h2>Dự án liên quan</h2>
<ul>
<li><a href="/du-an/sun-riverpolis/">Sun Riverpolis</a> – khu đô thị ven sông Hòa Quý (xem thêm <a href="/sun-riverpolis-khu-do-thi-ven-song-hoa-quy/">bài giới thiệu khu đô thị ven sông Hòa Quý</a>).</li>
<li><a href="/du-an/dat-nen-dam-sen-sun-riverpolis/">Đất nền Đầm Sen – Sun Riverpolis</a> và <a href="/du-an/dat-nen-con-dau-hoa-xuan/">đất nền Cồn Dầu – Hòa Xuân</a>.</li>
<li><a href="/du-an/euro-village-2/">Euro Village 2</a> – khu biệt thự ven sông Hòa Xuân; xem thêm <a href="/dat-nen-hoa-xuan-2026-gia-theo-khu/">giá đất nền Hòa Xuân 2026 theo từng khu</a>.</li>
</ul>
<p>Cần hướng dẫn chi tiết thủ tục nhận mốc xây dựng, số tài khoản đặt cọc đúng dự án hoặc tìm lô đất nền Hòa Xuân – Hòa Quý sẵn sàng xây, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: hướng dẫn thủ tục bàn giao mốc chỉ giới xây dựng, bàn giao mặt bằng và đặt cọc vỉa hè dự án Hòa Xuân, Hòa Quý do chủ đầu tư gửi các đơn vị bán hàng (27/11/2026). Đơn giá và thời gian có thể thay đổi theo thông báo mới của chủ đầu tư.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Thủ tục nhận mốc xây dựng đất Hòa Xuân 2026: hồ sơ, cọc',
			'desc'      => 'Thủ tục nhận mốc xây dựng đất nền Hòa Xuân – Hòa Quý: hồ sơ CCCD, sổ đỏ sao y 3 bản, cọc vỉa hè 200.000 – 400.000 đ/m², nhận mốc trong 7 – 10 ngày.',
			'points'    => array(
				'Thủ tục nhận mốc xây dựng: nộp CCCD và sổ đỏ sao y chứng thực mỗi loại 03 bản, ký 2 biểu mẫu',
				'Cọc vỉa hè khi làm thủ tục nhận mốc xây dựng: 400.000 đ/m² (đã lát gạch) hoặc 200.000 đ/m² (mới đổ bê tông)',
				'Nhận mặt bằng, mốc chỉ giới trong 7 – 10 ngày làm việc kể từ khi đặt lịch',
				'Xây xong làm đơn kèm ảnh hiện trạng vỉa hè để chủ đầu tư nghiệm thu, hoàn cọc',
			),
			'faq'       => array(
				array( 'Thủ tục nhận mốc xây dựng đất nền Hòa Xuân cần giấy tờ gì?', 'CCCD sao y chứng thực 03 bản và sổ đỏ (hoặc hợp đồng chuyển nhượng QSDĐ) sao y chứng thực 03 bản; tại văn phòng ký thêm đơn đề nghị xác định mốc chỉ giới và biên bản bàn giao mặt bằng.' ),
				array( 'Cọc vỉa hè Hòa Xuân, Hòa Quý bao nhiêu tiền?', '400.000 đồng/m² với vỉa hè đã lát gạch, 200.000 đồng/m² với vỉa hè mới đổ bê tông; diện tích tính theo biên bản bàn giao mặt bằng.' ),
				array( 'Thủ tục nhận mốc xây dựng mất bao lâu?', 'Thủ tục nhận mốc xây dựng hoàn tất trong 7 – 10 ngày làm việc (không tính Chủ nhật, lễ, tết) kể từ khi đăng ký đặt lịch nhận bàn giao tại thực địa.' ),
				array( 'Khi nào được hoàn tiền cọc vỉa hè?', 'Sau khi làm xong thủ tục nhận mốc xây dựng và xây xong nhà, chủ đất làm đơn đề nghị hoàn cọc kèm ảnh hiện trạng vỉa hè; chủ đầu tư nghiệm thu rồi hoàn tiền.' ),
				array( 'Có cần xin giấy phép xây dựng sau khi nhận mốc không?', 'Có. Nhận mốc chỉ giới chỉ xác định ranh, cốt xây dựng; chủ đất vẫn làm hồ sơ giấy phép xây dựng hoặc thông báo khởi công theo quy định.' ),
			),
		),
		'sources'  => array(
			'https://dichvucong.danang.gov.vn/',
		),
	);

	/* ---------------- 28/11 – Bài cho khách thuê các dự án đã bàn giao (anh Hiệp yêu cầu: kéo khách thuê về web) ---------------- */
	$posts[] = array(
		'slug'           => 'thue-can-ho-fpt-plaza-da-nang',
		'title'          => 'Thuê căn hộ FPT Plaza Đà Nẵng 2026: giá thuê 1PN – 3PN, so sánh FPT Plaza 1, 2, 3 và ai nên thuê',
		'excerpt'        => 'Thuê căn hộ FPT Plaza ở FPT City (Ngũ Hành Sơn): 1PN từ khoảng 6,5 triệu/tháng, 2PN khoảng 10 – 13 triệu, 3PN khoảng 15,5 – 17 triệu. So sánh FPT Plaza 1, 2, 3, tiện ích, chi phí phát sinh và kinh nghiệm thuê.',
		'keyword'        => 'thuê căn hộ FPT Plaza',
		'keywords_extra' => array( 'cho thuê căn hộ FPT City Đà Nẵng', 'giá thuê FPT Plaza 3', 'thuê căn hộ Ngũ Hành Sơn' ),
		'project'        => 'fpt-plaza-3',
		'schedule'       => '2026-11-28 17:45',
		'rev'      => 6, // 1/12/2026: chuẩn SEO 100/100 (mật độ từ khoá, nguồn uy tín).
		'category'       => 'Thị trường',
		'tags'           => array( 'Cho thuê', 'FPT City', 'Ngũ Hành Sơn', 'FPT Plaza' ),
		'image'          => 'plugin:img/fpt-plaza-3/fpt-plaza-3-flycam-cac-toa-fpt-plaza.jpg',
		'image_alt'      => 'Thuê căn hộ FPT Plaza – các tòa FPT Plaza trong khu đô thị FPT City nhìn từ trên cao',
		'content'        => <<<HTML
<p><strong>Thuê căn hộ FPT Plaza</strong> là lựa chọn quen thuộc của giảng viên, kỹ sư, sinh viên năm cuối và gia đình trẻ làm việc ở phía nam Đà Nẵng. Ba tòa FPT Plaza 1, 2, 3 đều nằm trong Khu đô thị công nghệ FPT City (Ngũ Hành Sơn), đã bàn giao và có người ở, nên nguồn căn cho thuê nhiều, giá dễ chịu hơn hẳn khu ven biển Mỹ Khê.</p>
<!--hh-featured-->
<p>Bài này tổng hợp giá thuê căn hộ FPT Plaza theo loại căn, khác biệt giữa ba tòa, tiện ích, các khoản phí ngoài tiền nhà và kinh nghiệm xem căn để anh chị chọn nhanh, khỏi mất công đi nhiều lần.</p>
<h2>Giá thuê căn hộ FPT Plaza 2026</h2>
<table>
<thead><tr><th>Loại căn</th><th>Giá thuê tham khảo</th><th>Hợp với ai</th></tr></thead>
<tbody>
<tr><td>1PN (khoảng 42 – 64 m²)</td><td>Từ khoảng 6,5 triệu/tháng</td><td>Người đi làm một mình, cặp đôi</td></tr>
<tr><td>2PN (khoảng 55 – 75 m²)</td><td>Khoảng 10 – 13 triệu/tháng</td><td>Gia đình trẻ, 2 – 3 người ở ghép</td></tr>
<tr><td>3PN (khoảng 72 – 86 m²)</td><td>Khoảng 15,5 – 17 triệu/tháng</td><td>Gia đình có con nhỏ, ông bà ở cùng</td></tr>
</tbody>
</table>
<p>Giá trên là mặt bằng chung của chuỗi FPT Plaza theo tin cho thuê công khai, thay đổi theo tầng, hướng, mức nội thất và thời hạn hợp đồng. Căn đủ nội thất, tầng cao nhìn biển hoặc quảng trường thường cao hơn; căn nội thất cơ bản, ký dài hạn từ 12 tháng thường dễ thương lượng hơn.</p>
<!--hh-img:img/fpt-plaza-3/fpt-plaza-3-can-mau-2pn-phong-khach.jpg|Thuê căn hộ FPT Plaza 2PN – phòng khách căn mẫu FPT Plaza 3 (ảnh chủ đầu tư)-->
<h2>FPT Plaza 1, 2 hay 3: thuê tòa nào?</h2>
<table>
<thead><tr><th>Tòa</th><th>Quy mô, bàn giao</th><th>Điểm đáng chú ý khi thuê</th></tr></thead>
<tbody>
<tr><td><a href="/du-an/fpt-plaza-1/">FPT Plaza 1</a></td><td>15 tầng, 586 căn 1 – 3PN; bàn giao 3/2022</td><td>Tòa đầu tiên của FPT City, đường Võ Quý Huân; đông cư dân ở thật, nhiều căn đã có nội thất</td></tr>
<tr><td><a href="/du-an/fpt-plaza-2/">FPT Plaza 2</a></td><td>25 tầng, 700 căn 2 – 3PN; bàn giao 6/2023</td><td>Đường Võ Chí Công; bể bơi bốn mùa, gym – yoga, cafe; 23 shophouse khối đế với siêu thị, nhà hàng</td></tr>
<tr><td><a href="/du-an/fpt-plaza-3/">FPT Plaza 3</a></td><td>25 tầng, 837 căn từ 1PN đến 3PN+1; bàn giao từ 17/4/2026</td><td>Mới nhất, cạnh quảng trường – công viên khoảng 30.000 m²; bể bơi trong nhà tầng 3, sky garden; hoàn thành cấp sổ hồng 100% căn ngày 13/11/2026</td></tr>
</tbody>
</table>
<p>Nếu cần căn 1PN giá mềm, FPT Plaza 3 có nhiều lựa chọn nhất vì cơ cấu căn đa dạng (1PN, 1PN+1, 2PN+1, 3PN+1). Muốn căn đã ở ổn định, nội thất sẵn, FPT Plaza 1 và 2 thường có nhiều căn hơn.</p>
<!--hh-img:img/fpt-plaza-3/fpt-plaza-3-flycam-quang-truong-fpt-city.jpg|Quảng trường trung tâm FPT City cạnh FPT Plaza 3 – không gian đi bộ, sinh hoạt cho cư dân thuê căn hộ-->
<h2>Thuê căn hộ FPT Plaza: ở FPT City tiện những gì?</h2>
<ul>
<li><strong>Trường học:</strong> hệ thống trường FPT từ mầm non đến đại học ngay trong khu – thuận cho gia đình có con và người làm việc tại trường.</li>
<li><strong>Đi lại:</strong> trục Lê Văn Hiến, Trường Sa nối trung tâm và Hội An; khoảng 10 phút tới sân bay; bãi tắm Tân Trà khoảng 800 m từ FPT Plaza 3.</li>
<li><strong>Không gian xanh:</strong> công viên, quảng trường, đường dạo ven sông Cổ Cò; khu BBQ, sân thể thao.</li>
<li><strong>Tiện ích tòa:</strong> bể bơi trong nhà, gym, sân chơi trẻ em, shophouse khối đế; hầm xe ô tô, xe máy.</li>
</ul>
<h2>Thuê căn hộ FPT Plaza: ngoài tiền nhà cần tính thêm gì?</h2>
<ul>
<li><strong>Phí quản lý:</strong> FPT Plaza 3 dự kiến 13.000 đồng/m²/tháng (chưa VAT) – hỏi rõ bên nào trả, thường chủ nhà chịu khi thuê dài hạn.</li>
<li><strong>Điện, nước, internet:</strong> tính theo đồng hồ riêng từng căn.</li>
<li><strong>Gửi xe:</strong> phí xe máy, ô tô theo bảng giá ban quản lý tòa nhà.</li>
<li><strong>Đặt cọc:</strong> thường 1 – 2 tháng tiền nhà, trả theo tháng hoặc quý tùy thỏa thuận.</li>
</ul>
<p>Hợp đồng nên ghi rõ danh sách nội thất bàn giao, chỉ số điện nước, thời hạn, điều kiện trả cọc và việc đăng ký tạm trú. Xem thêm <a href="/cho-thue-can-ho-da-nang-hop-dong-thue-tam-tru/">kinh nghiệm hợp đồng thuê và tạm trú</a>.</p>
<h2>Kinh nghiệm thuê căn hộ FPT Plaza nhanh, đúng giá</h2>
<ul>
<li>Chốt trước ngân sách, số phòng ngủ và thời điểm dọn vào – căn đẹp thường có người giữ trong 1 – 2 tuần.</li>
<li>Xem căn ban ngày để biết hướng nắng, tiếng ồn; hỏi tầng có bể bơi, sân chơi nếu nhà có trẻ nhỏ.</li>
<li>Kiểm tra máy lạnh, bình nóng lạnh, bếp, khóa cửa ngay khi nhận; chụp ảnh hiện trạng gửi chủ nhà.</li>
<li>Ký thuê dài hạn 12 tháng trở lên thường được giá tốt hơn thuê theo quý.</li>
</ul>
<h2>Cần thuê căn hộ FPT Plaza?</h2>
<p>Hiệp đang nhận căn cho thuê ở cả ba tòa FPT Plaza từ chủ nhà. Anh chị nhắn ngân sách, số phòng ngủ và ngày dọn vào, Hiệp gửi danh sách căn phù hợp kèm ảnh thật, hẹn xem trong ngày: <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo), hoặc bấm "Nhận căn cho thuê" ở <a href="/du-an/fpt-plaza-3/#giao-dich">mục Thuê · Mua bán FPT Plaza 3</a>. Chủ nhà muốn gửi cho thuê cũng liên hệ cùng số.</p>
<p>Khu FPT City vẫn đang mở rộng: báo <a href="https://thanhnien.vn/khoi-cong-du-an-toa-nha-chung-cu-fpt-plaza-4-185250321084843137.htm">Thanh Niên</a> đã đưa tin khởi công tòa chung cư FPT Plaza 4, nghĩa là nguồn căn để thuê căn hộ FPT Plaza sẽ còn tăng trong vài năm tới.</p>
<p>Với tòa mới FPT Plaza 4, xem chi tiết <a href="/tien-ich-noi-khu-fpt-plaza-4/">tiện ích nội khu FPT Plaza 4</a>: công viên 5.400 m², hồ bơi tầng 1 và tầng 20.</p>
<p>Xem thêm: <a href="/song-o-fpt-city-da-nang-hop-ai/">sống ở FPT City Đà Nẵng: trường học, tiện ích và ai hợp an cư</a>.</p>
<p class="src">Nguồn: giá thuê tổng hợp từ tin cho thuê công khai căn hộ FPT Plaza (11/2026); <a href="https://thanhnien.vn/khoi-cong-du-an-toa-nha-chung-cu-fpt-plaza-4-185250321084843137.htm">Thanh Niên</a>; thông tin tòa nhà theo chủ đầu tư Công ty CP Đô thị FPT Đà Nẵng. Giá tham khảo, thay đổi theo từng căn.</p>
HTML
		,
		'seo'            => array(
			'seo_title' => 'Thuê căn hộ FPT Plaza Đà Nẵng: giá 1PN – 3PN 2026',
			'desc'      => 'Thuê căn hộ FPT Plaza (FPT City): 1PN từ 6,5 triệu, 2PN 10 – 13 triệu, 3PN 15,5 – 17 triệu/tháng. So sánh FPT Plaza 1, 2, 3, phí và kinh nghiệm thuê.',
			'points'    => array(
				'Thuê căn hộ FPT Plaza: 1PN từ khoảng 6,5 triệu, 2PN 10 – 13 triệu, 3PN 15,5 – 17 triệu/tháng (tham khảo)',
				'Ba tòa FPT Plaza 1, 2, 3 đều đã bàn giao trong FPT City, Ngũ Hành Sơn; FPT Plaza 3 có sổ hồng 100% căn',
				'Tính thêm phí quản lý, điện nước, gửi xe; cọc thường 1 – 2 tháng',
			),
			'faq'       => array(
				array( 'Thuê căn hộ FPT Plaza giá bao nhiêu?', 'Mặt bằng thuê căn hộ FPT Plaza khoảng 6,5 triệu/tháng trở lên với 1PN, 10 – 13 triệu với 2PN và 15,5 – 17 triệu với 3PN, tùy tầng, hướng và nội thất.' ),
				array( 'Nên thuê FPT Plaza 1, 2 hay 3?', 'FPT Plaza 3 mới nhất, nhiều căn 1PN và có quảng trường lớn bên cạnh; FPT Plaza 1 và 2 đã ở ổn định, nhiều căn có sẵn nội thất. Chọn theo ngân sách và số phòng ngủ.' ),
				array( 'Thuê căn hộ FPT Plaza có phải trả phí quản lý không?', 'Có phí quản lý theo m² (FPT Plaza 3 dự kiến 13.000 đồng/m²/tháng chưa VAT). Thuê dài hạn thường chủ nhà trả, cần ghi rõ trong hợp đồng.' ),
				array( 'Từ FPT Plaza đi sân bay, ra biển bao xa?', 'Khoảng 10 phút tới sân bay Đà Nẵng; từ FPT Plaza 3 ra bãi tắm Tân Trà khoảng 800 m.' ),
			),
		),
		'sources'        => array(
			'https://thanhnien.vn/khoi-cong-du-an-toa-nha-chung-cu-fpt-plaza-4-185250321084843137.htm',
			'https://hiephoangmt.com/du-an/fpt-plaza-3/',
		),
	);

	$posts[] = array(
		'slug'           => 'thue-can-ho-sun-ponte-residence',
		'title'          => 'Thuê căn hộ Sun Ponte Residence 2026: giá thuê studio đến 3PN full nội thất bên sông Hàn, cạnh cầu Rồng',
		'excerpt'        => 'Thuê căn hộ Sun Ponte Residence (Trần Hưng Đạo, Sơn Trà): studio 11 – 17 triệu/tháng, 1PN+ 18 – 27 triệu, 2PN 25 – 38 triệu, căn 91 m² 45 – 50 triệu, full nội thất. Ai nên thuê, tiện ích và kinh nghiệm chọn căn.',
		'keyword'        => 'thuê căn hộ Sun Ponte',
		'keywords_extra' => array( 'cho thuê căn hộ Sun Ponte Residence', 'thuê căn hộ view sông Hàn', 'thuê căn hộ Sơn Trà full nội thất' ),
		'project'        => 'sun-ponte-residence',
		'schedule'       => '2026-11-29 08:15',
		'rev'            => 8, // 27/12/2026: thêm link sổ hồng Sun Ponte.  // 1/12/2026: chuẩn SEO 100/100 (mật độ từ khoá, nguồn uy tín).
		'category'       => 'Thị trường',
		'tags'           => array( 'Cho thuê', 'Sun Ponte Residence', 'Sông Hàn', 'Sơn Trà' ),
		'image'          => 'plugin:img/sun-ponte/sun-ponte-thuc-te-11-2026-flycam-cau-rong.jpg',
		'image_alt'      => 'Thuê căn hộ Sun Ponte Residence – tòa tháp bên sông Hàn cạnh cầu Rồng, ảnh flycam thực tế 11/2026',
		'content'        => <<<HTML
<p><strong>Thuê căn hộ Sun Ponte</strong> đang là lựa chọn mới cho người muốn ở ngay trung tâm, nhìn sông Hàn và cầu Rồng. Tòa tháp The Ponte 26 tầng của Sun Group trên đường Trần Hưng Đạo (Sơn Trà) bắt đầu bàn giao căn hộ từ tháng 3/2026; nhiều chủ nhà đã làm xong nội thất và đưa căn ra cho thuê.</p>
<!--hh-featured-->
<p>Theo bảng căn cho thuê Hiệp tổng hợp tháng 11/2026 (khoảng 40 căn, đều <strong>full nội thất</strong>), giá thuê căn hộ Sun Ponte trải từ khoảng 11 triệu/tháng với studio đến khoảng 50 triệu/tháng với căn 91 m² view sông. Dưới đây là chi tiết theo loại căn, ai nên thuê và kinh nghiệm chọn căn.</p>
<h2>Giá thuê căn hộ Sun Ponte theo loại căn</h2>
<table>
<thead><tr><th>Loại căn</th><th>Diện tích</th><th>Giá thuê tham khảo (full nội thất)</th></tr></thead>
<tbody>
<tr><td>Studio</td><td>26 – 30 m²</td><td>11 – 17 triệu/tháng</td></tr>
<tr><td>1PN+</td><td>49 – 50 m²</td><td>18 – 27 triệu/tháng</td></tr>
<tr><td>2PN</td><td>68 – 78 m²</td><td>25 – 38 triệu/tháng</td></tr>
<tr><td>2PN lớn</td><td>91 m²</td><td>45 – 50 triệu/tháng</td></tr>
<tr><td>3PN</td><td>91 m²</td><td>Khoảng 48 triệu/tháng</td></tr>
</tbody>
</table>
<p>Chênh lệch trong cùng loại căn chủ yếu do tầng, hướng nhìn (sông Hàn – cầu Rồng hay phía thành phố), mức nội thất và thời hạn thuê. Giá có thể thay đổi theo mùa du lịch và lễ hội pháo hoa.</p>
<!--hh-img:img/sun-ponte/sun-ponte-nhin-tu-song-han.jpg|Thuê căn hộ Sun Ponte – tòa tháp The Ponte nhìn từ sông Hàn (phối cảnh chủ đầu tư)-->
<h2>Ai nên thuê căn hộ Sun Ponte?</h2>
<ul>
<li><strong>Chuyên gia, quản lý làm việc ở trung tâm:</strong> 1 phút tới cầu Rồng, 2 phút tới cầu sông Hàn, khoảng 10 phút ra sân bay.</li>
<li><strong>Khách nước ngoài, người làm việc từ xa:</strong> studio và 1PN+ full nội thất, dọn vào ở ngay, gần biển Mỹ Khê (3 – 5 phút).</li>
<li><strong>Gia đình cần căn rộng, view đẹp:</strong> 2PN, 3PN 91 m² nhìn sông Hàn, xem pháo hoa ngay tại nhà.</li>
<li><strong>Khách thuê ngắn hạn vài tháng:</strong> công tác, dự án – hỏi Hiệp căn nhận thuê theo quý.</li>
</ul>
<!--hh-img:img/sun-ponte/sun-ponte-ve-dem-phao-hoa.jpg|Sun Ponte về đêm mùa pháo hoa – lợi thế view sông Hàn khi thuê căn hộ (phối cảnh chủ đầu tư)-->
<h2>Tiện ích khi thuê căn hộ Sun Ponte</h2>
<ul>
<li>Hồ bơi vô cực nhìn toàn cảnh thành phố, bể jacuzzi, phòng gym – yoga, spa, xông hơi.</li>
<li>Kids club, khu thể thao, BBQ ngoài trời; công viên ven sông, đường chạy bộ.</li>
<li>Phố thương mại khối đế, nhà hàng, cafe ngay dưới tòa; an ninh 24/7.</li>
<li>Xung quanh: Vincom Plaza Ngô Quyền, chợ đêm Sơn Trà, bán đảo Sơn Trà.</li>
</ul>
<h2>Kinh nghiệm thuê căn hộ Sun Ponte</h2>
<ul>
<li><strong>Hỏi rõ giá đã gồm gì:</strong> phí quản lý, internet, dọn phòng (nếu có) – mỗi chủ nhà một kiểu.</li>
<li><strong>Kiểm tra danh sách nội thất:</strong> căn "full nội thất" vẫn khác nhau ở máy giặt, lò vi sóng, rèm, bộ chăn ga.</li>
<li><strong>Chọn hướng theo nhu cầu:</strong> mặt sông đẹp nhưng nắng chiều, mặt phố yên tĩnh hơn – nên xem tận nơi.</li>
<li><strong>Hợp đồng và tạm trú:</strong> ghi rõ thời hạn, cọc, điều kiện trả trước hạn; khách nước ngoài cần chủ nhà khai báo lưu trú. Xem thêm <a href="/cho-thue-can-ho-da-nang-hop-dong-thue-tam-tru/">kinh nghiệm hợp đồng thuê và tạm trú</a>.</li>
<li><strong>Hỏi căn đã có sổ chưa:</strong> Sun Ponte đã được cấp sổ từ 10/12/2026, căn có sổ làm hợp đồng thuê và khai báo lưu trú rõ ràng hơn. Xem <a href="/sun-ponte-residence-co-so-hong/">sổ hồng Sun Ponte Residence</a>.</li>
</ul>
<p>So sánh thêm giá thuê các dự án ven sông Hàn khác trong bài <a href="/gia-thue-can-ho-da-nang-moi-thang/">giá thuê căn hộ Đà Nẵng mỗi tháng</a>.</p>
<h2>Cần thuê căn hộ Sun Ponte?</h2>
<p>Hiệp đang giữ danh sách căn Sun Ponte cho thuê từ chủ nhà, có ảnh thật từng căn. Anh chị nhắn loại căn, ngân sách, ngày dọn vào – Hiệp gửi căn phù hợp và hẹn xem trong ngày: <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo), hoặc bấm "Nhận căn cho thuê" ở <a href="/du-an/sun-ponte-residence/#giao-dich">mục Thuê · Mua bán Sun Ponte Residence</a>. Chủ nhà có căn muốn cho thuê cũng gửi về cùng số.</p>
<p>Ảnh và tình hình dự án sau 2 năm thi công được <a href="https://vnexpress.net/to-hop-sun-ponte-residence-mat-song-han-sau-2-nam-thi-cong-5078528.html">VnExpress</a> đăng tải – tham khảo thêm trước khi đi xem căn và thuê căn hộ Sun Ponte.</p>
<p>Nếu muốn nhà phố để ở kết hợp kinh doanh cạnh cầu Rồng, xem bài <a href="/nha-pho-the-rio-sun-ponte/">nhà phố The Rio Sun Ponte</a>.</p>
<p class="src">Nguồn: bảng căn cho thuê Sun Ponte Residence tháng 11/2026 do Hoàng Hiệp tổng hợp (khoảng 40 căn, full nội thất); <a href="https://vnexpress.net/to-hop-sun-ponte-residence-mat-song-han-sau-2-nam-thi-cong-5078528.html">VnExpress</a>; thông tin dự án theo chủ đầu tư Sun Group. Giá tham khảo, không ghi mã căn.</p>
HTML
		,
		'seo'            => array(
			'seo_title' => 'Thuê căn hộ Sun Ponte 2026: giá studio – 3PN view sông Hàn',
			'desc'      => 'Thuê căn hộ Sun Ponte Residence full nội thất: studio 11 – 17 triệu, 1PN+ 18 – 27 triệu, 2PN 25 – 38 triệu, căn 91 m² 45 – 50 triệu/tháng, cạnh cầu Rồng.',
			'points'    => array(
				'Thuê căn hộ Sun Ponte: studio 11 – 17 triệu, 1PN+ 18 – 27 triệu, 2PN 25 – 38 triệu/tháng, full nội thất (11/2026)',
				'Tòa The Ponte 26 tầng, đường Trần Hưng Đạo, bàn giao căn hộ từ 3/2026, cạnh cầu Rồng',
				'Hồ bơi vô cực, gym, spa, kids club, phố thương mại khối đế',
			),
			'faq'       => array(
				array( 'Thuê căn hộ Sun Ponte giá bao nhiêu?', 'Theo bảng cho thuê 11/2026, thuê căn hộ Sun Ponte khoảng 11 – 17 triệu/tháng với studio, 18 – 27 triệu với 1PN+, 25 – 38 triệu với 2PN và 45 – 50 triệu với căn 91 m², đều full nội thất.' ),
				array( 'Sun Ponte Residence đã có người ở chưa?', 'Có. Tòa tháp The Ponte bắt đầu bàn giao căn hộ từ tháng 3/2026; nhiều căn đã hoàn thiện nội thất và đưa ra cho thuê.' ),
				array( 'Thuê căn hộ Sun Ponte có view sông Hàn không?', 'Nhiều căn nhìn sông Hàn và cầu Rồng; giá cao hơn căn hướng thành phố. Nên xem tận nơi để chọn hướng phù hợp.' ),
				array( 'Có thuê căn hộ Sun Ponte theo tháng ngắn hạn được không?', 'Một số chủ nhà nhận thuê theo quý hoặc vài tháng; giá theo tháng ngắn hạn thường cao hơn ký 12 tháng. Liên hệ Hoàng Hiệp để có danh sách cụ thể.' ),
			),
		),
		'sources'        => array(
			'https://hiephoangmt.com/du-an/sun-ponte-residence/',
			'https://vnexpress.net/to-hop-sun-ponte-residence-mat-song-han-sau-2-nam-thi-cong-5078528.html',
		),
	);

	$posts[] = array(
		'slug'           => 'thue-can-ho-masteri-rivera-danang',
		'title'          => 'Thuê căn hộ Masteri Rivera Danang: bàn giao từ 29/11/2026, giá thuê dự kiến và những điều người thuê đầu tiên cần biết',
		'excerpt'        => 'Masteri Rivera Danang (50 Quy Mỹ, Hải Châu) bàn giao từ 29/11/2026 – nguồn căn cho thuê đầu tiên sắp ra thị trường. Giá thuê ước tính 1PN+ khoảng 18 – 25 triệu, 2PN khoảng 20 – 25 triệu/tháng; tiện ích, vị trí và kinh nghiệm thuê căn mới bàn giao.',
		'keyword'        => 'thuê căn hộ Masteri Rivera Danang',
		'keywords_extra' => array( 'cho thuê căn hộ Masteri Đà Nẵng', 'thuê căn hộ Hải Châu view sông', 'giá thuê Masteri Đà Nẵng' ),
		'project'        => 'masteri-da-nang',
		'schedule'       => '2026-11-29 10:15',
		'rev'            => 3, // 1/12/2026: chuẩn SEO 100/100 (mật độ từ khoá, nguồn uy tín).
		'category'       => 'Thị trường',
		'tags'           => array( 'Cho thuê', 'Masteri Rivera Danang', 'Hải Châu', 'Sông Cẩm Lệ' ),
		'image'          => 'plugin:img/masteri-rivera-danang/masteri-rivera-danang-phoi-canh-tren-cao-song-cam-le.jpg',
		'image_alt'      => 'Thuê căn hộ Masteri Rivera Danang – hai tòa tháp bên sông Cẩm Lệ, Hải Châu (phối cảnh chủ đầu tư)',
		'content'        => <<<HTML
<p><strong>Thuê căn hộ Masteri Rivera Danang</strong> sắp có thêm lựa chọn: chủ đầu tư Masterise Homes tổ chức lễ bàn giao căn hộ ngày <strong>29/11/2026</strong>. Sau khi chủ nhà nhận căn và làm nội thất, nguồn căn cho thuê đầu tiên của dự án sẽ ra thị trường trong vài tháng tới.</p>
<!--hh-featured-->
<p>Dự án gồm 2 tháp 39 tầng với gần 1.200 căn hộ tại 50 Quy Mỹ, khu Hòa Cường Nam (Hải Châu), nhìn ra sông Cẩm Lệ, cạnh Cung thể thao Tiên Sơn. Bài viết giúp người muốn thuê sớm hình dung giá thuê, loại căn, tiện ích và những lưu ý khi thuê một dự án vừa bàn giao.</p>
<h2>Giá thuê căn hộ Masteri Rivera Danang (ước tính)</h2>
<table>
<thead><tr><th>Loại căn</th><th>Diện tích thông thủy</th><th>Giá thuê ước tính</th></tr></thead>
<tbody>
<tr><td>1PN+</td><td>Khoảng 47 – 48 m²</td><td>Khoảng 18 – 25 triệu/tháng</td></tr>
<tr><td>2PN</td><td>Khoảng 67 – 68 m²</td><td>Khoảng 20 – 25 triệu/tháng</td></tr>
<tr><td>2PN+, 3PN, Dual Key</td><td>Lớn hơn</td><td>Chưa đủ dữ liệu – báo giá theo từng căn</td></tr>
</tbody>
</table>
<p>Đây là <strong>mức ước tính theo khu vực</strong>, chưa phải giá giao dịch thực tế vì dự án mới bàn giao. Giá thật sẽ phụ thuộc mức nội thất chủ nhà làm, tầng, hướng nhìn sông và thời điểm. Những tháng đầu thường có nhiều căn ra cùng lúc, người thuê sớm có lợi thế chọn căn và thương lượng.</p>
<p>Dự án đã <a href="https://cafef.vn/masterise-homes-chinh-thuc-cat-noc-du-an-masteri-rivera-danang-188251202103820178.chn">cất nóc từ tháng 12/2025</a> theo CafeF, nên khi bàn giao, người thuê căn hộ Masteri Rivera Danang nhận căn trong tòa nhà đã hoàn thiện phần kết cấu từ khá sớm.</p>
<!--hh-img:img/masteri-rivera-danang/masteri-rivera-danang-le-ban-giao-29-11-2026.jpg|Thuê căn hộ Masteri Rivera Danang: lễ bàn giao căn hộ ngày 29/11/2026 – mốc mở nguồn căn cho thuê (ảnh chủ đầu tư)-->
<h2>Thuê căn hộ Masteri Rivera Danang: vị trí trung tâm Hải Châu, nhìn sông</h2>
<ul>
<li>Khoảng 1 phút tới Lotte Mart; 5 phút tới Asia Park, Cung thể thao Tiên Sơn, Quảng trường 2/9.</li>
<li>Khoảng 10 phút ra biển Mỹ Khê, cầu Rồng, Vinmec; 15 phút tới sân bay, chợ Hàn, chợ Cồn (theo chủ đầu tư).</li>
<li>3 mặt tiền Quy Mỹ – Trần Đăng Ninh – Nguyễn Lộ Trạch, khu dân cư hiện hữu, trường học, chợ có sẵn.</li>
</ul>
<h2>Tiện ích khi thuê căn hộ Masteri Rivera Danang: 31 hạng mục nội khu</h2>
<p>Tầng 4 là "công viên trên cao" với bể bơi resort, bể bơi trẻ em, sân pickleball, vườn BBQ, vườn yoga; trong nhà có gym – yoga, không gian làm việc chung (business hub), khu vui chơi trẻ em; tầng 1 – 3 là khối đế thương mại. Với người thuê làm việc từ xa hoặc gia đình có con nhỏ, đây là điểm cộng lớn so với nhiều tòa căn hộ cũ ở Hải Châu.</p>
<!--hh-img:img/masteri-rivera-danang/masteri-rivera-danang-ho-boi-resort-huong-song.jpg|Hồ bơi resort hướng sông của Masteri Rivera Danang (phối cảnh chủ đầu tư)-->
<h2>Thuê căn hộ Masteri Rivera Danang mới bàn giao: cần lưu ý gì?</h2>
<ul>
<li><strong>Hỏi rõ tình trạng nội thất:</strong> căn bàn giao có hoàn thiện cơ bản; nội thất rời (giường, sofa, máy giặt…) do chủ nhà bổ sung – ghi danh sách vào hợp đồng.</li>
<li><strong>Thời gian hoàn thiện:</strong> nhiều căn cần 1 – 2 tháng làm nội thất; nếu cần dọn vào ngay, nên chọn căn chủ nhà đã làm xong.</li>
<li><strong>Thẻ cư dân, gửi xe, phí quản lý:</strong> hỏi ban quản lý về đăng ký thẻ, bãi xe và mức phí; ghi rõ bên nào chịu.</li>
<li><strong>Tạm trú:</strong> chủ nhà cần hỗ trợ đăng ký tạm trú hoặc khai báo lưu trú với khách nước ngoài.</li>
</ul>
<p>Muốn so sánh với các khu khác, xem <a href="/gia-thue-can-ho-da-nang-moi-thang/">giá thuê căn hộ Đà Nẵng mỗi tháng</a> và <a href="/thue-can-ho-sun-ponte-residence/">giá thuê căn hộ Sun Ponte</a>.</p>
<p>Giá thuê Masteri Rivera chào trong tháng 12/2026 theo từng loại căn có trong <a href="/bang-gia-nha-dat-da-nang-thang-12-2026/">bảng giá nhà đất Đà Nẵng tháng 12/2026</a>.</p>
<h2>Muốn thuê căn hộ Masteri Rivera Danang sớm?</h2>
<p>Hiệp đang ghi danh khách thuê và nhận căn từ chủ nhà Masteri Rivera Danang. Anh chị nhắn loại căn, ngân sách và tháng muốn dọn vào, Hiệp báo ngay khi có căn phù hợp: <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo), hoặc bấm "Nhận căn cho thuê" ở <a href="/du-an/masteri-da-nang/#giao-dich">mục Thuê · Mua bán Masteri</a>. Chủ nhà vừa nhận căn muốn cho thuê, Hiệp hỗ trợ định giá và tìm khách.</p>
<p class="src">Nguồn: thông tin dự án và lễ bàn giao 29/11/2026 theo chủ đầu tư Masterise Homes; giá thuê ước tính theo mặt bằng khu vực và tin cho thuê công khai, chưa phải giá giao dịch thực tế.</p>
HTML
		,
		'seo'            => array(
			'seo_title' => 'Thuê căn hộ Masteri Rivera Danang 2026: giá thuê dự kiến',
			'desc'      => 'Thuê căn hộ Masteri Rivera Danang (50 Quy Mỹ, Hải Châu) bàn giao từ 29/11/2026: giá thuê ước tính 1PN+ 18 – 25 triệu, 2PN 20 – 25 triệu/tháng, 31 tiện ích.',
			'points'    => array(
				'Thuê căn hộ Masteri Rivera Danang: chủ đầu tư bàn giao từ 29/11/2026 – nguồn căn cho thuê đầu tiên sắp ra thị trường',
				'Giá thuê ước tính: 1PN+ khoảng 18 – 25 triệu, 2PN khoảng 20 – 25 triệu/tháng (chưa phải giá giao dịch)',
				'2 tháp 39 tầng, gần 1.200 căn, 31 tiện ích nội khu, nhìn sông Cẩm Lệ, trung tâm Hải Châu',
			),
			'faq'       => array(
				array( 'Khi nào thuê được căn hộ Masteri Rivera Danang?', 'Chủ đầu tư bàn giao căn hộ từ 29/11/2026. Sau khi chủ nhà nhận căn và làm nội thất, căn cho thuê sẽ ra dần trong các tháng tiếp theo.' ),
				array( 'Thuê căn hộ Masteri Rivera Danang giá bao nhiêu?', 'Ước tính theo khu vực: 1PN+ khoảng 18 – 25 triệu/tháng, 2PN khoảng 20 – 25 triệu/tháng. Giá thực tế tùy nội thất, tầng và hướng.' ),
				array( 'Masteri Rivera Danang có những tiện ích gì?', 'Dự án có 31 tiện ích nội khu: bể bơi resort, sân pickleball, vườn BBQ, vườn yoga, gym – yoga, không gian làm việc chung, khu vui chơi trẻ em và khối đế thương mại.' ),
				array( 'Làm sao để thuê căn hộ Masteri Rivera Danang sớm?', 'Muốn thuê căn hộ Masteri Rivera Danang sớm, liên hệ Hoàng Hiệp – 0904 567 009 để ghi danh nhu cầu; Hiệp báo khi có căn phù hợp từ chủ nhà.' ),
			),
		),
		'sources'        => array(
			'https://cafef.vn/masterise-homes-chinh-thuc-cat-noc-du-an-masteri-rivera-danang-188251202103820178.chn',
			'https://cafef.vn/masterise-homes-cong-bo-masteri-rivera-danang-du-an-dau-tien-tai-da-nang-188250521110118437.chn',
		),
	);

	/* ---------------- 28/11 – Nội thất studio Sun Saphia phong cách Modern Asian Luxury (anh Hiệp gửi ảnh ý tưởng) ---------------- */
	$posts[] = array(
		'slug'           => 'noi-that-studio-sun-saphia-modern-asian-luxury',
		'title'          => 'Nội thất studio Sun Saphia Residence phong cách Modern Asian Luxury: gỗ tự nhiên, be – kem, xanh navy cho căn 30 m²',
		'excerpt'        => 'Ý tưởng nội thất studio Sun Saphia Residence theo phong cách Modern Asian Luxury: gỗ tự nhiên, gam be – kem, điểm nhấn xanh navy và vải dệt. Cách bố trí giường, tivi, bếp, tủ áo trong căn 30 m² trần 3,5 m để ở hoặc cho thuê nghỉ dưỡng.',
		'keyword'        => 'nội thất studio Sun Saphia',
		'keywords_extra' => array( 'Modern Asian Luxury', 'thiết kế studio 30m2 cho thuê', 'nội thất căn hộ nghỉ dưỡng Đà Nẵng' ),
		'project'        => 'sun-saphia-residence',
		'schedule'       => '2026-11-28 20:15',
		'rev'            => 2, // 1/12/2026: chuẩn SEO 100/100 (mật độ từ khoá, nguồn uy tín).
		'category'       => 'Tin dự án',
		'tags'           => array( 'Sun Saphia Residence', 'Nội thất', 'Studio', 'Cho thuê' ),
		'image'          => 'plugin:img/sun-saphia/noi-that/sun-saphia-studio-modern-asian-luxury-giuong-tivi.jpg',
		'image_alt'      => 'Nội thất studio Sun Saphia phong cách Modern Asian Luxury – giường, vách tivi bọc vải và tủ áo kẻ caro (phối cảnh ý tưởng)',
		'content'        => <<<HTML
<p><strong>Nội thất studio Sun Saphia</strong> theo phong cách <strong>Modern Asian Luxury</strong> – sang trọng đương đại pha nét ấm áp Á Đông – đang được nhiều chủ căn quan tâm khi chuẩn bị làm nội thất để ở hoặc cho thuê nghỉ dưỡng. Đây là một ý tưởng thiết kế cho căn studio khoảng 30 m² của Sun Saphia Residence: gỗ tự nhiên, gam be – kem, điểm nhấn xanh navy và các chi tiết vải dệt.</p>
<!--hh-featured-->
<p>Sun Saphia Residence có 513 căn studio trong tổng số 782 căn, trần cao 3,5 m, <strong>bàn giao hoàn thiện cơ bản</strong> – nghĩa là chủ căn tự chọn phong cách nội thất. Bài dưới đây phân tích ý tưởng Modern Asian Luxury qua từng góc của căn: khu ngủ, vách tivi, bếp, tủ áo và góc cửa sổ.</p>
<h2>Nội thất studio Sun Saphia kiểu Modern Asian Luxury là gì?</h2>
<p>Phong cách lấy nền hiện đại, tối giản (đường nét gọn, ít đồ rời) rồi thêm chất liệu và họa tiết Á Đông: gỗ sáng màu, vải dệt thô, mây tre, họa tiết hình học. Mục tiêu là không gian <strong>tinh tế, có gu nhưng không phô trương</strong> – hợp với căn hộ nghỉ dưỡng ven biển, nơi khách thuê cần cảm giác thư thái hơn là xa hoa.</p>
<table>
<thead><tr><th>Thành phần</th><th>Gợi ý trong ý tưởng</th></tr></thead>
<tbody>
<tr><td>Màu nền</td><td>Be – kem cho tường, trần; sàn gỗ màu sáng</td></tr>
<tr><td>Điểm nhấn</td><td>Xanh navy ở tủ bếp trên, vách tivi bọc vải, tủ áo kẻ caro</td></tr>
<tr><td>Chất liệu</td><td>Gỗ tự nhiên, vải dệt, đá mặt bếp, đèn hắt trần</td></tr>
<tr><td>Họa tiết</td><td>Tranh treo đầu giường họa tiết Á Đông, thảm vân sóng, gối thổ cẩm</td></tr>
</tbody>
</table>
<h2>Nội thất studio Sun Saphia: khu ngủ và vách tivi chung một mặt tường</h2>
<p>Trong căn 30 m², giường và tivi thường đối diện nhau. Ý tưởng dùng một mảng vách bọc vải xám xanh làm nền tivi, kết hợp hộc gỗ trang trí và bàn tròn nhỏ – vừa là kệ, vừa là bàn làm việc nhanh. Trần thạch cao có hắt đèn giúp căn trông cao và mềm hơn, tận dụng lợi thế trần 3,5 m.</p>
<!--hh-img:img/sun-saphia/noi-that/sun-saphia-studio-modern-asian-luxury-phong-ngu.jpg|Đầu giường gỗ, tranh họa tiết Á Đông, đèn ngủ đôi – nội thất studio Sun Saphia phong cách Modern Asian Luxury (phối cảnh ý tưởng)-->
<h2>Bếp và tủ áo trong nội thất studio Sun Saphia</h2>
<p>Bếp chữ I với tủ dưới gỗ sáng, tủ trên xanh navy, mặt đá và gạch ốp thẻ dọc màu kem; tủ lạnh âm vào hốc tủ để không lấn diện tích. Ngay cạnh là tủ áo cửa kẻ caro xanh – trắng, tay nắm gỗ tròn – một chi tiết vải dệt "Á Đông" làm căn khác hẳn kiểu căn cho thuê đại trà.</p>
<!--hh-img:img/sun-saphia/noi-that/sun-saphia-studio-modern-asian-luxury-bep-tu-ao.jpg|Bếp chữ I tủ trên xanh navy, tủ dưới gỗ sáng, tủ áo cửa kẻ caro – ý tưởng nội thất studio Sun Saphia (phối cảnh ý tưởng)-->
<h2>Góc cửa sổ: để view biển dẫn dắt nội thất studio Sun Saphia</h2>
<p>Ý tưởng giữ khu cửa sổ thoáng, chỉ đặt ghế dài hoặc đệm ngồi, rèm hai lớp màu kem. Studio Sun Saphia có nhiều hướng nhìn (biển, cánh bên, phía sau nhìn thành phố – sân bay), nên khoảng trống cạnh cửa sổ là "điểm bán" khi chụp ảnh cho thuê.</p>
<!--hh-img:img/sun-saphia/noi-that/sun-saphia-studio-modern-asian-luxury-cua-so-view.jpg|Góc cửa sổ studio với giường, vách tivi bọc vải và rèm hai lớp – phong cách Modern Asian Luxury (phối cảnh ý tưởng)-->
<h2>Nhận định của Hoàng Hiệp: có nên làm nội thất studio Sun Saphia kiểu này để cho thuê?</h2>
<ul>
<li><strong>Hợp cho thuê nghỉ dưỡng:</strong> khách du lịch, nhất là khách Hàn Quốc, Nhật, khách gia đình, thích không gian ấm, sạch, có chi tiết riêng để chụp ảnh – dễ nổi bật trên Booking, Airbnb.</li>
<li><strong>Chi phí:</strong> vách vải, hộc gỗ, tủ áo cửa vải là hạng mục làm riêng nên cao hơn gói nội thất phổ thông; tham khảo các gói 80 – 300 triệu trong bài <a href="/noi-that-studio-sun-saphia-residence-30m2/">làm nội thất studio 30 m² hết bao nhiêu</a>.</li>
<li><strong>Bền và dễ vệ sinh:</strong> căn cho thuê ngắn ngày nên chọn vải bọc chống bám bẩn, gỗ công nghiệp phủ chống ẩm (căn ven biển), tránh quá nhiều đồ trang trí rời dễ hỏng, thất lạc.</li>
<li><strong>Đúng tiêu chuẩn tòa nhà:</strong> phần thay đổi trần, điện, nước cần theo quy định của ban quản lý; nên chốt bản vẽ trước khi nhận bàn giao.</li>
</ul>
<p>Nếu làm nội thất studio Sun Saphia để cho thuê ngắn ngày, lưu ý thêm quy định mới: theo <a href="https://vnexpress.net/cho-thue-can-ho-ngan-ngay-trong-chung-cu-phai-dang-ky-hoat-dong-5062683.html">VnExpress</a>, cho thuê căn hộ ngắn ngày trong chung cư phải đăng ký hoạt động, nên tính khoản này vào kế hoạch trước khi trang trí.</p>
<p>Xem thêm: <a href="/studio-hay-1pn-sun-saphia-residence/">studio hay 1PN+ Sun Saphia Residence</a> và <a href="/dau-tu-sun-saphia-residence-cho-thue-dong-tien/">3 kịch bản dòng tiền cho thuê studio</a>.</p>
<h2>Cần tư vấn chọn căn và nội thất Sun Saphia?</h2>
<p>Hiệp hỗ trợ chọn căn theo hướng nhìn, tính chi phí nội thất vào dòng tiền và kết nối đơn vị thi công: <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo), hoặc xem <a href="/du-an/sun-saphia-residence/">trang dự án Sun Saphia Residence</a>.</p>
<p class="src">Hình ảnh: phối cảnh ý tưởng nội thất studio phong cách Modern Asian Luxury (tham khảo, không phải căn mẫu hay tiêu chuẩn bàn giao của chủ đầu tư). Thông tin dự án theo tài liệu chủ đầu tư Sun Property: 782 căn, 513 studio, trần 3,5 m, bàn giao hoàn thiện cơ bản.</p>
HTML
		,
		'seo'            => array(
			'seo_title' => 'Nội thất studio Sun Saphia 30 m² kiểu Modern Asian Luxury',
			'desc'      => 'Ý tưởng nội thất studio Sun Saphia Residence 30 m² phong cách Modern Asian Luxury: gỗ tự nhiên, be – kem, xanh navy, vải dệt – để ở hay cho thuê nghỉ dưỡng.',
			'points'    => array(
				'Nội thất studio Sun Saphia phong cách Modern Asian Luxury: gỗ tự nhiên, gam be – kem, điểm nhấn xanh navy, vải dệt',
				'Căn studio khoảng 30 m², trần 3,5 m, bàn giao hoàn thiện cơ bản – chủ căn tự làm nội thất',
				'Bố trí gọn: vách tivi bọc vải, bếp chữ I tủ lạnh âm, tủ áo cửa kẻ caro, góc cửa sổ để view',
			),
			'faq'       => array(
				array( 'Studio Sun Saphia Residence bàn giao nội thất gì?', 'Sun Saphia Residence bàn giao hoàn thiện cơ bản; nội thất rời và các hạng mục trang trí như trong ý tưởng Modern Asian Luxury do chủ căn tự làm.' ),
				array( 'Nội thất studio Sun Saphia kiểu Modern Asian Luxury có hợp cho thuê không?', 'Nội thất studio Sun Saphia theo phong cách này hợp với cho thuê nghỉ dưỡng vì không gian ấm, có chi tiết riêng để chụp ảnh; nên chọn vật liệu chống ẩm, dễ vệ sinh cho căn ven biển.' ),
				array( 'Làm nội thất studio Sun Saphia hết bao nhiêu tiền?', 'Tùy mức đầu tư; tham khảo các gói khoảng 80 – 300 triệu cho studio 30 m² trong bài phân tích chi phí nội thất của Hoàng Hiệp. Thiết kế riêng như vách vải, tủ áo cửa vải thường ở mức cao hơn gói phổ thông.' ),
			),
		),
		'sources'        => array(
			'https://vnexpress.net/cho-thue-can-ho-ngan-ngay-trong-chung-cu-phai-dang-ky-hoat-dong-5062683.html',
			'https://hiephoangmt.com/du-an/sun-saphia-residence/',
		),
	);

	/* ---------------- 28/11 – Bài nhận định: Đà Nẵng – thị trường BĐS có triển vọng hàng đầu 10 năm tới (anh Hiệp viết) ---------------- */
	$posts[] = array(
		'slug'           => 'trien-vong-bat-dong-san-da-nang-10-nam-toi',
		'image_replace' => true, // Nền thẻ ảnh đại diện đổi sang ảnh biển Mỹ Khê đã chỉnh màu (28/12/2026).
		'title'          => 'Triển vọng bất động sản Đà Nẵng 10 năm tới: 8 luận điểm để tin đây là thị trường hàng đầu Việt Nam',
		'excerpt'        => 'Vì sao Hoàng Hiệp nghiêng về Đà Nẵng khi chọn một thị trường bất động sản cho 10 năm tới: hội tụ nhiều ngành kinh tế, dân số tăng nhờ mở rộng không gian, hạ tầng và cực đô thị mới, chất lượng sống, công nghệ – và 3 nhóm bất động sản đáng quan tâm.',
		'keyword'        => 'triển vọng bất động sản Đà Nẵng',
		'keywords_extra' => array( 'đầu tư bất động sản Đà Nẵng 10 năm tới', 'thị trường bất động sản Đà Nẵng sau hợp nhất', 'Đà Nẵng trung tâm tài chính quốc tế' ),
		'project'        => 'sun-saphia-residence',
		'schedule'       => '2026-11-28 16:30',
		'rev'            => 3, // 1/12/2026: chuẩn SEO 100/100 (mật độ từ khoá, nguồn uy tín).
		'category'       => 'Thị trường',
		'tags'           => array( 'Thị trường', 'Đầu tư', 'Quy hoạch', 'Đà Nẵng' ),
		'image'          => 'plugin:img/da-nang/bien-my-khe-vo-nguyen-giap-toan-canh-tren-cao.jpg',
		'image_alt'      => 'Triển vọng bất động sản Đà Nẵng – bờ biển Mỹ Khê và trục Võ Nguyên Giáp nhìn từ trên cao',
		'content'        => <<<HTML
<p>Nếu phải chọn một địa phương có tiềm năng phát triển mạnh về kinh tế và bất động sản trong 10 năm tới, Hiệp nghiêng về <strong>Đà Nẵng</strong>. Đánh giá <strong>triển vọng bất động sản Đà Nẵng</strong> ở đây không dựa vào vẻ đẹp thành phố biển, sức hút du lịch hay kỳ vọng tăng giá, mà dựa vào sự thay đổi trong cấu trúc kinh tế, quy mô dân số, không gian đô thị và vị thế của Đà Nẵng trên bản đồ kinh tế Việt Nam.</p>
<!--hh-featured-->
<p>Có ít nhất 8 luận điểm cho triển vọng bất động sản Đà Nẵng như vậy.</p>
<h2>1. Nhiều ngành kinh tế cùng hội tụ, không phụ thuộc một động lực</h2>
<p>Đây là yếu tố quan trọng nhất. Thị trường bất động sản muốn bền vững cần nhiều nguồn tạo ra thu nhập, việc làm và nhu cầu sử dụng thực tế. Đà Nẵng đang có cơ hội hội tụ đồng thời:</p>
<ul>
<li><strong>Du lịch quốc tế:</strong> biển, cảnh quan, hệ thống khách sạn – nghỉ dưỡng – vui chơi, di sản văn hóa và kết nối hàng không quốc tế; không gian du lịch sau hợp nhất mở rộng với Hội An, Mỹ Sơn, Cù Lao Chàm và nhiều điểm đến phía Nam.</li>
<li><strong>Thương mại và logistics:</strong> cảng Liên Chiểu, hệ thống cảng phía Nam, sân bay Đà Nẵng, sân bay Chu Lai và các tuyến liên vùng; kết nối hành lang kinh tế Đông – Tây với Lào, Thái Lan, ASEAN.</li>
<li><strong>Khu thương mại tự do:</strong> động lực mới thu hút sản xuất, thương mại quốc tế, kho vận, phân phối – kéo theo nhu cầu nhà ở, văn phòng, khách sạn, kho bãi, dịch vụ. Xem thêm <a href="/ftz-da-nang-tac-dong-can-ho-ven-bien-2026/">Khu thương mại tự do Đà Nẵng tác động gì tới căn hộ ven biển</a>.</li>
<li><strong>Tài chính quốc tế:</strong> <a href="/trung-tam-tai-chinh-quoc-te-da-nang/">Trung tâm tài chính quốc tế</a> mở ra cơ hội thu hút ngân hàng, quỹ đầu tư, fintech và chuyên gia – nguồn cầu mới cho văn phòng, nhà ở chất lượng cao.</li>
<li><strong>Công nghiệp và sản xuất:</strong> không gian công nghiệp rộng từ Quảng Nam cũ; Chu Lai – Núi Thành với nền tảng cơ khí, ô tô, công nghiệp hỗ trợ, logistics là sự kế thừa năng lực có sẵn.</li>
</ul>
<p>Các ngành này bổ trợ nhau: du lịch tạo nhu cầu lưu trú, công nghiệp tạo việc làm và dân cư, logistics thúc đẩy thương mại, tài chính hút vốn và chuyên gia. Thị trường bất động sản vì thế có <strong>nhiều chân đế</strong>, ít phụ thuộc một nguồn cầu.</p>
<p>Đó là nền móng đầu tiên cho triển vọng bất động sản Đà Nẵng: nhiều nguồn thu nhập thì nhu cầu nhà ở, văn phòng, lưu trú cùng tăng, không lệ thuộc một ngành.</p>
<h2>2. Dân số có thể tăng mạnh nhờ mở rộng không gian và làn sóng di dân</h2>
<p>Sau hợp nhất với Quảng Nam, Đà Nẵng không còn là đô thị nhỏ về địa lý và dân số. Một thành phố nhiều việc làm, môi trường sống tốt, hạ tầng hoàn thiện dần sẽ thu hút:</p>
<ul>
<li>Lao động, kỹ sư, chuyên gia cho các khu công nghiệp.</li>
<li>Doanh nhân, nhà đầu tư, nhân sự tài chính – thương mại.</li>
<li>Người nước ngoài làm việc trong doanh nghiệp quốc tế.</li>
<li>Người có tài sản, thu nhập cao từ Hà Nội, TP.HCM chuyển đến sống.</li>
<li>Người nghỉ hưu, kinh doanh tự do, gia đình đặt chất lượng sống lên trước.</li>
</ul>
<p>Bất động sản không chỉ tăng nhờ dòng tiền đầu cơ. <strong>Dân số thực tăng</strong> mới tạo nhu cầu thực về nhà ở, căn hộ, trường học, bệnh viện, mặt bằng kinh doanh và dịch vụ cho thuê.</p>
<!--hh-img:img/da-nang/song-han-toan-canh-flycam-hai-bo-hai-chau-son-tra.jpg|Trung tâm Đà Nẵng hai bờ sông Hàn – khu vực đô thị lõi, tài chính, thương mại-->
<p>Với triển vọng bất động sản Đà Nẵng, dân số thực là biến số quan trọng nhất cần theo dõi, vì nó quyết định nhu cầu thuê và mua để ở.</p>
<h2>3. Hạ tầng giao thông và các cực đô thị mới</h2>
<p>Sau hợp nhất, Đà Nẵng có điều kiện tổ chức lại không gian phát triển trên quy mô rộng hơn, hình thành các cực với chức năng khác nhau:</p>
<table>
<thead><tr><th>Khu vực</th><th>Định hướng</th></tr></thead>
<tbody>
<tr><td>Phía Bắc</td><td>Đô thị trung tâm, tài chính, thương mại, cảng biển, logistics</td></tr>
<tr><td>Sơn Trà, Ngũ Hành Sơn, Hội An</td><td>Du lịch, nghỉ dưỡng, dịch vụ, bất động sản chất lượng cao</td></tr>
<tr><td>Phía Nam: Chu Lai, Núi Thành, Tam Kỳ</td><td>Công nghiệp, sản xuất, logistics, đô thị mới</td></tr>
<tr><td>Phía Tây</td><td>Công nghiệp, nông nghiệp công nghệ cao, sinh thái, khu đô thị hỗ trợ</td></tr>
</tbody>
</table>
<p>Khi các cực được nối bằng giao thông đồng bộ, bất động sản không còn bó hẹp trong trung tâm cũ. Cảng Liên Chiểu, đường sắt, các tuyến liên vùng, hạ tầng sân bay và trục giao thông chiến lược sẽ tái định hình giá trị đất – lịch sử đô thị cho thấy khu vực hưởng lợi từ hạ tầng thường hình thành <strong>mặt bằng giá mới</strong>. Xem thêm <a href="/bat-dong-san-lien-chieu-cang-lien-chieu/">bất động sản Liên Chiểu và cảng Liên Chiểu</a>.</p>
<p>Hạ tầng nối các cực vì vậy mở rộng bản đồ triển vọng bất động sản Đà Nẵng ra ngoài trung tâm cũ, tới các khu đô thị mới phía Bắc, phía Nam và phía Tây.</p>
<h2>4. Chất lượng sống thu hút dòng người có tài sản</h2>
<p>Biển, núi, sông, khí hậu ven biển và khoảng cách thuận tiện giữa các khu chức năng giúp Đà Nẵng đáp ứng cùng lúc nhu cầu sống, làm việc, kinh doanh và nghỉ dưỡng. Khi nhiều đô thị lớn chịu áp lực mật độ, giao thông, ô nhiễm và chi phí sinh hoạt, thành phố sống tốt sẽ ngày càng hút tầng lớp trung lưu, thượng lưu. Xu hướng làm việc từ xa, kinh doanh độc lập tạo thêm nhóm khách mua <strong>căn nhà thứ hai</strong>, bất động sản nghỉ dưỡng, căn hộ cho thuê và tài sản tích lũy dài hạn.</p>
<!--hh-img:img/da-nang/bien-my-khe-vo-nguyen-giap-toan-canh-tren-cao.jpg|Bờ biển Mỹ Khê – trục Võ Nguyên Giáp: lợi thế chất lượng sống hiếm đô thị lớn nào có-->
<p>Chất lượng sống cũng là lý do triển vọng bất động sản Đà Nẵng không chỉ đến từ người địa phương mà còn từ người ở xa chọn nơi sống thứ hai.</p>
<h2>5. Giáo dục, y tế, dịch vụ chất lượng cao lớn lên theo quy mô đô thị</h2>
<p>Một trung tâm kinh tế lớn cần trường học, bệnh viện, đại học, trung tâm nghiên cứu. Đà Nẵng có Đại học Đà Nẵng, các cơ sở đào tạo ở khu vực Quảng Nam và định hướng y tế chất lượng cao. Khi dân số, lực lượng lao động tăng, các ngành này mở rộng theo – tạo nhu cầu bất động sản ổn định hơn: nhà ở, căn hộ cho thuê, nhà phố thương mại, lưu trú cho chuyên gia.</p>
<p>Khi trường học, bệnh viện tốt hơn, triển vọng bất động sản Đà Nẵng mở rộng sang nhóm gia đình trẻ cần định cư lâu dài.</p>
<h2>6. Ngành kinh tế mới: công nghệ, bán dẫn, AI, đổi mới sáng tạo</h2>
<p>Đà Nẵng định hướng phát triển công nghệ thông tin, vi mạch bán dẫn, trí tuệ nhân tạo và công nghiệp công nghệ cao. Đây là những ngành tạo lao động chất lượng cao, thu nhập tốt, kéo theo nhu cầu văn phòng hiện đại, căn hộ chất lượng cao, không gian nghiên cứu, trung tâm dữ liệu. Nếu thành công, thành phố sẽ có một tầng lớp cư dân mới với khả năng chi trả tốt hơn – nâng chất lượng cầu của thị trường.</p>
<p>Nhóm việc làm công nghệ thu nhập cao là phần cầu mới cho triển vọng bất động sản Đà Nẵng ở phân khúc căn hộ cho thuê và nhà ở chất lượng.</p>
<h2>7. Dòng vốn có thêm lý do dịch chuyển về Đà Nẵng</h2>
<p>Không chỉ nhà đầu tư bất động sản, mà cả doanh nghiệp sản xuất, nhà đầu tư hạ tầng, tổ chức tài chính, doanh nghiệp logistics, tập đoàn du lịch và dịch vụ quốc tế. Đà Nẵng có thể trở thành điểm nối dòng vốn trong nước với hoạt động kinh doanh quốc tế ở miền Trung. Vốn doanh nghiệp tăng thì nhu cầu thuê đất công nghiệp, kho bãi, văn phòng, nhà ở, mặt bằng thương mại tăng – thị trường phát triển <strong>theo chiều sâu</strong>, không chỉ tăng giá nhờ kỳ vọng quy hoạch.</p>
<p>Dòng vốn đi trước, nhu cầu mặt bằng và nhà ở đi sau – đó là cách triển vọng bất động sản Đà Nẵng chuyển từ kỳ vọng thành giao dịch thực.</p>
<h2>8. Một chu kỳ phát triển đô thị hoàn toàn mới</h2>
<p>Những thị trường bất động sản bứt phá thường gắn với thay đổi lớn về vị thế kinh tế, quy hoạch, hạ tầng và dân số. Đà Nẵng đang có nhiều điều kiện cùng lúc:</p>
<ul>
<li>Không gian địa lý mở rộng, thị trường tiêu dùng lớn hơn.</li>
<li>Cảng biển, sân bay, giao thông liên vùng.</li>
<li>Định hướng trung tâm tài chính quốc tế và khu thương mại tự do.</li>
<li>Nền tảng công nghiệp, sản xuất từ Quảng Nam cũ.</li>
<li>Du lịch quốc tế, hệ sinh thái dịch vụ, công nghệ cao, giáo dục, y tế.</li>
</ul>
<p><a href="/quy-hoach-chung-da-nang-2050/">Quy hoạch chung thành phố đến năm 2050</a> đặt mục tiêu rất lớn về dân số, kinh tế và không gian đô thị – một định hướng dài hạn cho triển vọng bất động sản Đà Nẵng, không phải câu chuyện vài năm.</p>
<p>Đặt cạnh các bước đã triển khai như <a href="https://tuoitre.vn/ra-mat-trung-tam-tai-chinh-quoc-te-viet-nam-tai-da-nang-20260109161629181.htm">ra mắt Trung tâm tài chính quốc tế Việt Nam tại Đà Nẵng</a> (Tuổi Trẻ) hay <a href="https://tuoitre.vn/lo-dien-nha-dau-tu-rot-3525-ti-dong-vao-khu-thuong-mai-tu-do-da-nang-100261019115924845.htm">nhà đầu tư rót vốn vào khu thương mại tự do</a>, triển vọng bất động sản Đà Nẵng có cơ sở là việc đã làm, không chỉ là định hướng.</p>
<h2>Triển vọng bất động sản Đà Nẵng: mạnh nhưng phân hóa</h2>
<p>Trong 10 năm tới, Hiệp cho rằng Đà Nẵng có cơ hội trở thành một trong những thị trường bất động sản phát triển mạnh nhất Việt Nam. Nhưng <strong>không phải bất động sản nào ở Đà Nẵng cũng tăng giá</strong>: thị trường càng phát triển thì phân hóa giữa khu vực, loại hình và chất lượng sản phẩm càng lớn. Hiệp đặc biệt quan tâm 3 nhóm:</p>
<ol>
<li><strong>Bất động sản phục vụ ở thực</strong> tại khu vực dân số và việc làm tăng nhanh – căn hộ trung tâm đã bàn giao như <a href="/du-an/masteri-da-nang/">Masteri Rivera Danang</a>, <a href="/du-an/sun-ponte-residence/">Sun Ponte Residence</a>, hay khu đô thị công nghệ như <a href="/du-an/fpt-plaza-3/">FPT Plaza 3</a> (FPT City).</li>
<li><strong>Bất động sản thương mại, khách sạn, căn hộ dịch vụ</strong> ở khu có hoạt động kinh doanh và du lịch thực chất – dải biển Mỹ Khê – Sơn Thủy – Non Nước, như <a href="/du-an/sun-saphia-residence/">Sun Saphia Residence</a>.</li>
<li><strong>Bất động sản gắn với cực công nghiệp, logistics, hạ tầng giao thông</strong> – phía Bắc quanh cảng Liên Chiểu và phía Nam Chu Lai – Núi Thành.</li>
</ol>
<p>Tóm lại, triển vọng bất động sản Đà Nẵng 10 năm tới là tích cực nhưng không đồng đều giữa các khu vực và loại hình.</p>
<p>Chọn đúng nhóm, đúng vị trí, đúng sản phẩm quan trọng hơn chọn "đúng thành phố". Cần Hiệp lọc dự án theo mục tiêu ở, cho thuê hay tích lũy dài hạn, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Bài nhận định về triển vọng bất động sản Đà Nẵng của Hoàng Hiệp (28/11/2026) – quan điểm cá nhân, không phải khuyến nghị đầu tư. Các định hướng quy hoạch, khu thương mại tự do, trung tâm tài chính quốc tế theo văn bản và thông tin công bố của TP Đà Nẵng.</p>
HTML
		,
		'seo'            => array(
			'seo_title' => 'Triển vọng bất động sản Đà Nẵng 10 năm tới: 8 luận điểm',
			'desc'      => 'Triển vọng bất động sản Đà Nẵng 10 năm tới: 8 luận điểm – kinh tế đa ngành, dân số tăng, cực đô thị mới, chất lượng sống – và 3 nhóm tài sản đáng chú ý.',
			'points'    => array(
				'Triển vọng bất động sản Đà Nẵng đến từ nhiều ngành cùng lúc: du lịch, logistics, khu thương mại tự do, tài chính quốc tế, công nghiệp',
				'Sau hợp nhất, triển vọng bất động sản Đà Nẵng có thêm không gian và dân số; các cực đô thị Bắc – Nam – Tây – ven biển được nối bằng hạ tầng',
				'Triển vọng bất động sản Đà Nẵng mạnh nhưng phân hóa: ưu tiên nhà ở thực, bất động sản du lịch – dịch vụ thực chất, tài sản gắn công nghiệp – logistics',
			),
			'faq'       => array(
				array( 'Vì sao triển vọng bất động sản Đà Nẵng được đánh giá cao trong 10 năm tới?', 'Vì Đà Nẵng hội tụ nhiều động lực cùng lúc: du lịch quốc tế, logistics và cảng biển, khu thương mại tự do, trung tâm tài chính quốc tế, công nghiệp Chu Lai – Núi Thành, cùng dân số và không gian mở rộng sau hợp nhất.' ),
				array( 'Có phải bất động sản nào ở Đà Nẵng cũng tăng giá?', 'Không. Triển vọng bất động sản Đà Nẵng tích cực nhưng thị trường càng phát triển càng phân hóa theo khu vực, loại hình và chất lượng sản phẩm; cần chọn đúng vị trí và sản phẩm có nhu cầu thực.' ),
				array( 'Triển vọng bất động sản Đà Nẵng có rủi ro gì?', 'Rủi ro của triển vọng bất động sản Đà Nẵng nằm ở tiến độ hạ tầng, quy hoạch chậm hơn kỳ vọng và nguồn cung dồn vào một thời điểm; nên ưu tiên dự án pháp lý rõ, vị trí có nhu cầu thực.' ),
				array( 'Theo dõi gì để đánh giá triển vọng bất động sản Đà Nẵng?', 'Theo dõi tiến độ cảng Liên Chiểu, khu thương mại tự do, trung tâm tài chính quốc tế, các tuyến giao thông liên vùng và số liệu dân số, việc làm hằng năm.' ),
				array( 'Nên quan tâm nhóm bất động sản nào ở Đà Nẵng?', 'Theo triển vọng bất động sản Đà Nẵng, Hoàng Hiệp quan tâm 3 nhóm: nhà ở thực ở khu dân số, việc làm tăng; bất động sản thương mại, khách sạn, căn hộ dịch vụ ở khu du lịch thực chất; tài sản gắn cực công nghiệp, logistics, hạ tầng.' ),
			),
		),
		'sources'        => array(
			'https://hiephoangmt.com/quy-hoach-chung-da-nang-2050/',
			'https://tuoitre.vn/ra-mat-trung-tam-tai-chinh-quoc-te-viet-nam-tai-da-nang-20260109161629181.htm',
			'https://tuoitre.vn/lo-dien-nha-dau-tu-rot-3525-ti-dong-vao-khu-thuong-mai-tu-do-da-nang-100261019115924845.htm',
		),
	);

	/* ---------------- 02/12 11:15 – Sự kiện Sun Saphia Residence 05/12/2026 "Nâng tầm phong vị sống" tại Royal Lotus (anh Hiệp gửi thư mời 02/12) ---------------- */
	$posts[] = array(
		'slug'     => 'su-kien-sun-saphia-residence-05-12-2026',
		'title'    => 'Sự kiện Sun Saphia Residence 05/12/2026 "Nâng tầm phong vị sống": ca sĩ Tùng Dương, 8 phần quà quay số, đăng ký tham dự',
		'excerpt'  => 'Sự kiện giới thiệu dự án Sun Saphia Residence "Nâng tầm phong vị sống" diễn ra 08:30 thứ Bảy 05/12/2026 tại Royal Lotus Đà Nẵng, 120A Nguyễn Văn Thoại: ca sĩ Tùng Dương biểu diễn, 8 phần quà quay số may mắn. Thông tin và cách đăng ký.',
		'keyword'  => 'sự kiện Sun Saphia Residence',
		'keywords_extra' => array( 'Nâng tầm phong vị sống', 'Sun Saphia Residence Royal Lotus', 'Sun Saphia Residence Tùng Dương' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-12-02 11:15',
		'category' => 'Tin dự án',
		'tags'     => array( 'Sun Saphia Residence', 'Sự kiện dự án', 'Sun Group' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-cdt-hoang-hon-bien-tren-cao.jpg',
		'image_alt' => 'Sự kiện Sun Saphia Residence 05/12/2026 – phối cảnh tòa tháp bên biển Sơn Thủy lúc hoàng hôn',
		'content'  => <<<HTML
<p><strong>Sự kiện Sun Saphia Residence</strong> với chủ đề <em>"Nâng tầm phong vị sống"</em> diễn ra lúc <strong>08:30 thứ Bảy, ngày 05/12/2026</strong> tại <strong>Royal Lotus Đà Nẵng – 120A Nguyễn Văn Thoại, Ngũ Hành Sơn</strong>. Theo thư mời, đây là sự kiện giới thiệu dự án kết hợp biểu diễn âm nhạc của ca sĩ <strong>Tùng Dương</strong> và chương trình quay số may mắn với 8 phần quà cho khách tham dự.</p>
<!--hh-featured-->
<p>Sau buổi giới thiệu đầu tiên ngày 15/11 tại Sun Gallery, sự kiện Sun Saphia Residence lần này dời về khách sạn ven biển Mỹ Khê, gần dự án hơn, để khách vừa nghe giới thiệu vừa hình dung được khu bãi tắm Sơn Thủy nơi tòa tháp đang hình thành.</p>
<h2>Thông tin sự kiện Sun Saphia Residence 05/12/2026</h2>
<table>
<tbody>
<tr><th>Chủ đề</th><td>Nâng tầm phong vị sống – Thăng hoa cùng âm nhạc, đón lộc cùng Saphia</td></tr>
<tr><th>Thời gian</th><td>08:30, thứ Bảy 05/12/2026</td></tr>
<tr><th>Địa điểm</th><td>Royal Lotus Đà Nẵng – 120A Nguyễn Văn Thoại, phường Ngũ Hành Sơn</td></tr>
<tr><th>Khách mời</th><td>Ca sĩ Tùng Dương</td></tr>
<tr><th>Quà tặng</th><td>8 phần quà quay số may mắn cho khách tham dự</td></tr>
<tr><th>Đăng ký</th><td>Gọi/Zalo Hoàng Hiệp 0904 567 009 để giữ chỗ và nhận tài liệu trước</td></tr>
</tbody>
</table>
<p>Royal Lotus nằm trên đường Nguyễn Văn Thoại, đoạn gần biển Mỹ Khê. Từ đây đi về phía Nam theo Võ Nguyên Giáp – Trường Sa khoảng vài km là tới khu bãi tắm Sơn Thủy, vị trí của dự án.</p>
<h2>Ca sĩ Tùng Dương tại sự kiện Sun Saphia Residence</h2>
<p>Điểm nhấn nghệ thuật của sự kiện Sun Saphia Residence ngày 05/12 là phần biểu diễn của Tùng Dương – một trong những giọng ca nội lực hàng đầu làng nhạc Việt. Ban tổ chức đặt tên phần này là "Thăng hoa cùng âm nhạc", kết hợp phần giới thiệu dự án với không khí một buổi hòa nhạc buổi sáng cuối tuần.</p>
<p>Với khách đi cùng gia đình, đây là dịp vừa nghe nhạc vừa tìm hiểu dự án mà không mang cảm giác một buổi chào bán khô cứng. Hiệp gợi ý anh chị đến sớm khoảng 15 – 20 phút để làm thủ tục, nhận số quay thưởng và có chỗ ngồi gần sân khấu.</p>
<h2>8 phần quà quay số may mắn</h2>
<ul>
<li><strong>01 giải Nhất:</strong> Smart Tivi LG UHD 4K 75 inch.</li>
<li><strong>02 giải Nhì:</strong> máy lọc không khí kết hợp quạt Dyson Pure Cool Tower.</li>
<li><strong>05 giải Ba:</strong> nồi chiên không dầu Philips.</li>
</ul>
<p>Quà dành cho khách tham dự sự kiện Sun Saphia Residence, quay số trong chương trình – nên ở lại đến cuối buổi để không lỡ phần quay thưởng. Thể lệ chi tiết do ban tổ chức công bố tại sự kiện.</p>
<!--hh-img:img/sun-saphia/sun-saphia-cdt-toa-thap-ngay.jpg|Phối cảnh tòa tháp 30 tầng được giới thiệu tại sự kiện Sun Saphia Residence 05/12/2026, bên biển Sơn Thủy (ảnh chủ đầu tư)-->
<h2>Dự án được giới thiệu tại sự kiện Sun Saphia Residence</h2>
<p>Theo tài liệu chủ đầu tư đã công bố, đây là những thông tin chính của dự án anh chị sẽ được nghe tại sự kiện:</p>
<ul>
<li><strong>Vị trí:</strong> giao lộ Võ Nguyên Giáp – Nguyễn Đức Thuận – Trường Sa, khu bãi tắm Sơn Thủy, phường Ngũ Hành Sơn; đối diện công viên, bãi tắm 2,45 ha thành phố đang đầu tư.</li>
<li><strong>Quy mô:</strong> 1 tòa 30 tầng, cao 114 m, 2 tầng hầm, 782 căn – 513 studio, 108 căn 1PN+, 133 căn 2PN; tầng 30 penthouse.</li>
<li><strong>Pháp lý:</strong> căn hộ thương mại dịch vụ, thời hạn 50 năm kể từ 17/09/2026.</li>
<li><strong>Bàn giao:</strong> dự kiến 11/2028, liền tường trừ tủ bếp và thiết bị bếp; chiều cao tầng 3,5 m.</li>
<li><strong>Tiện ích:</strong> bể bơi view biển, gym, yoga, pilates, kid club, khối đế thương mại.</li>
</ul>
<p>Xem đầy đủ mặt bằng, loại căn và mô hình 4D trên trang <a href="/du-an/sun-saphia-residence/">Sun Saphia Residence</a>; chương trình buổi giới thiệu trước ở bài <a href="/su-kien-gioi-thieu-sun-saphia-residence-15-11-2026/">sự kiện giới thiệu ngày 15/11</a>.</p>
<!--hh-img:img/sun-saphia/sun-saphia-tien-ich-ho-boi-1.jpg|Hồ bơi nhìn biển – tiện ích được trình bày tại sự kiện Sun Saphia Residence (phối cảnh chủ đầu tư)-->
<h2>Nên chuẩn bị gì trước sự kiện Sun Saphia Residence?</h2>
<ol>
<li><strong>Xác định mục đích mua</strong>: để ở, nghỉ dưỡng gia đình hay cho thuê – mỗi mục đích hợp loại căn và dãy căn khác nhau (xem <a href="/chon-can-sun-saphia-residence-day-mat-bien/">chọn dãy căn</a>, <a href="/tang-cao-hay-tang-thap-sun-saphia-residence/">chọn tầng</a>).</li>
<li><strong>Tính trước ngân sách</strong>: tổng tiền gồm VAT, 2% bảo trì, nội thất; nếu vay, hỏi trước hạn mức với ngân hàng (xem <a href="/vay-mua-sun-saphia-residence-tra-gop-hang-thang/">vay mua Sun Saphia Residence</a>).</li>
<li><strong>Ghi sẵn câu hỏi</strong>: phí quản lý, chính sách cho thuê, tiến độ thanh toán, điều kiện hoàn tiền giữ chỗ (xem <a href="/hoi-dap-sun-saphia-residence-ban-giao-cho-thue/">hỏi đáp Sun Saphia Residence</a>).</li>
<li><strong>Tra cứu thông tin dự án</strong> trên <a href="https://thongtinbds.moc.gov.vn/">hệ thống thông tin bất động sản của Bộ Xây dựng</a> trước khi đặt chỗ hay ký giấy tờ.</li>
</ol>
<p>Chuẩn bị kỹ giúp anh chị tận dụng phần tư vấn ở sự kiện Sun Saphia Residence, hỏi đúng chỗ mình còn băn khoăn thay vì chỉ nghe giới thiệu chung.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Sự kiện Sun Saphia Residence ngày 05/12 là dịp tốt để cả gia đình cùng nghe giới thiệu dự án trong không khí thoải mái, có âm nhạc và quà tặng. Anh chị chưa cần quyết định ngay tại buổi này; nên ghi lại thông tin, so sánh dòng tiền và chọn trước 2 – 3 căn ưng ý. Khách hay hỏi Hiệp nên chọn studio hay 2PN: nếu mục tiêu là cho thuê du lịch, studio và 1PN+ dễ lấp phòng hơn; nếu để gia đình nghỉ dưỡng, căn 2PN hướng biển đáng cân nhắc.</p>
<p>Đăng ký tham dự, nhận tài liệu và bảng tính trước sự kiện: <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: thư mời sự kiện của chủ đầu tư (thời gian, địa điểm, khách mời, quà tặng); thông tin dự án theo tài liệu chủ đầu tư 10 – 11/2026. Chương trình có thể thay đổi theo thông báo của ban tổ chức.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Sự kiện Sun Saphia Residence 05/12/2026: Tùng Dương, 8 quà',
			'desc'      => 'Sự kiện Sun Saphia Residence 08:30 thứ Bảy 05/12/2026 tại Royal Lotus Đà Nẵng: ca sĩ Tùng Dương, 8 phần quà quay số may mắn, cách đăng ký tham dự.',
			'points'    => array(
				'Sự kiện Sun Saphia Residence "Nâng tầm phong vị sống": 08:30 thứ Bảy 05/12/2026 tại Royal Lotus Đà Nẵng, 120A Nguyễn Văn Thoại',
				'Ca sĩ Tùng Dương biểu diễn',
				'8 phần quà quay số: 1 Smart Tivi LG 75 inch, 2 máy lọc không khí Dyson, 5 nồi chiên không dầu Philips',
				'Đăng ký giữ chỗ qua Hoàng Hiệp 0904 567 009',
			),
			'faq'       => array(
				array( 'Sự kiện Sun Saphia Residence ngày 05/12 diễn ra ở đâu?', '08:30 thứ Bảy 05/12/2026 tại Royal Lotus Đà Nẵng, 120A Nguyễn Văn Thoại, phường Ngũ Hành Sơn.' ),
				array( 'Sự kiện Sun Saphia Residence có ca sĩ nào?', 'Theo thư mời, ca sĩ khách mời là Tùng Dương.' ),
				array( 'Tham dự sự kiện Sun Saphia Residence có quà gì?', '8 phần quà quay số may mắn: 1 Smart Tivi LG UHD 4K 75 inch, 2 máy lọc không khí kết hợp quạt Dyson Pure Cool Tower, 5 nồi chiên không dầu Philips.' ),
				array( 'Đăng ký tham dự sự kiện Sun Saphia Residence thế nào?', 'Gọi hoặc nhắn Zalo Hoàng Hiệp 0904 567 009 để giữ chỗ và nhận tài liệu dự án trước sự kiện.' ),
			),
		),
		'sources'  => array( 'https://thongtinbds.moc.gov.vn/' ),
	);

	/* ---------------- 02/12 12:00 – Hồ sơ ký hợp đồng chuyển nhượng đất nền (anh Hiệp gửi lưu ý ký HĐCN 02/12; bỏ phần nội bộ) ---------------- */
	$posts[] = array(
		'slug'     => 'ho-so-chuyen-nhuong-dat-nen',
		'title'    => 'Hồ sơ chuyển nhượng đất nền 2026: giấy tờ cần mang khi ký hợp đồng, lưu ý lô vay ngân hàng',
		'excerpt'  => 'Nhận thông báo mời ký hợp đồng chuyển nhượng đất nền cần chuẩn bị gì? Danh sách giấy tờ cho người đã kết hôn và độc thân, hạn 6 tháng của bản sao công chứng, lưu ý ký đúng hạn và giải ngân trong ngày với lô vay ngân hàng.',
		'keyword'  => 'hồ sơ chuyển nhượng đất nền',
		'keywords_extra' => array( 'ký hợp đồng chuyển nhượng đất nền', 'thông báo mời ký', 'giải ngân lô đất vay ngân hàng' ),
		'project'  => 'dat-nen-vo-chi-cong',
		'schedule' => '2026-12-02 12:00',
		'category' => 'Pháp lý nhà đất',
		'tags'     => array( 'Đất nền', 'Pháp lý', 'Kinh nghiệm mua nhà' ),
		'image'    => 'plugin:img/vo-chi-cong/dat-nen-vo-chi-cong-02-dai-lo-vo-chi-cong.jpg',
		'image_alt' => 'Hồ sơ chuyển nhượng đất nền – đất nền mặt tiền đại lộ Võ Chí Công, Đà Nẵng (ảnh thực tế)',
		'content'  => <<<HTML
<p>Chuẩn bị <strong>hồ sơ chuyển nhượng đất nền</strong> đầy đủ trước ngày ký là việc nhiều khách hay để sát giờ mới lo, dẫn tới phải hẹn lại, ký trễ hạn và có thể phát sinh lãi phạt. Bài này tổng hợp giấy tờ cần mang khi ký hợp đồng chuyển nhượng (HĐCN) đất nền với chủ đầu tư, chia theo người đã kết hôn và người độc thân, kèm các lưu ý riêng cho lô đất mua bằng vốn vay ngân hàng.</p>
<!--hh-featured-->
<h2>Khi nào cần chuẩn bị hồ sơ chuyển nhượng đất nền?</h2>
<p>Sau khi thanh toán đủ các đợt theo hợp đồng mua bán, chủ đầu tư gửi <strong>thông báo mời ký (TBMK)</strong> hợp đồng chuyển nhượng quyền sử dụng đất, kèm thời hạn ký. Ngay khi nhận TBMK, anh chị nên liên hệ người tư vấn để kiểm tra lô đã đủ điều kiện đặt lịch ký chưa, rồi bắt tay chuẩn bị hồ sơ chuyển nhượng đất nền theo danh sách bên dưới.</p>
<p>Nguyên tắc quan trọng nhất: <strong>ký đúng hạn</strong> ghi trong TBMK. Ký trễ hạn có thể phát sinh lãi phạt chậm ký theo hợp đồng, nhất là với lô vay ngân hàng.</p>
<h2>Hồ sơ chuyển nhượng đất nền cho người đã kết hôn</h2>
<p>Đất mua trong thời kỳ hôn nhân thường là tài sản chung, nên cả hai vợ chồng cùng đứng tên và cùng có mặt ký. Hồ sơ gồm:</p>
<table>
<thead><tr><th>Giấy tờ</th><th>Chồng</th><th>Vợ</th></tr></thead>
<tbody>
<tr><td>Căn cước công dân (CCCD)</td><td>Bản gốc + 02 bản sao y công chứng</td><td>Bản gốc + 02 bản sao y công chứng</td></tr>
<tr><td>Thông tin cư trú trên VNeID</td><td>02 bản photo</td><td>02 bản photo</td></tr>
<tr><td>Giấy chứng nhận đăng ký kết hôn</td><td colspan="2">Bản gốc + 02 bản sao y công chứng</td></tr>
</tbody>
</table>
<p>Hồ sơ chuyển nhượng đất nền của vợ chồng cần đủ giấy tờ của cả hai người, thiếu một bản là chưa ký được.</p>
<p>Trường hợp muốn đứng tên lô đất là tài sản riêng của một người, cần thêm văn bản thỏa thuận tài sản riêng – anh chị nên hỏi trước để được hướng dẫn mẫu giấy tờ cụ thể.</p>
<!--hh-img:img/vo-chi-cong/dat-nen-vo-chi-cong-08-toan-canh-hai-ben-duong.jpg|Hồ sơ chuyển nhượng đất nền chuẩn bị sẵn giúp ký đúng hạn – toàn cảnh đất nền hai bên đại lộ Võ Chí Công (ảnh thực tế)-->
<h2>Hồ sơ chuyển nhượng đất nền cho người độc thân</h2>
<table>
<thead><tr><th>Giấy tờ</th><th>Số lượng</th></tr></thead>
<tbody>
<tr><td>Căn cước công dân (CCCD)</td><td>Bản gốc + 02 bản sao y công chứng</td></tr>
<tr><td>Thông tin cư trú trên VNeID</td><td>02 bản photo</td></tr>
<tr><td>Giấy xác nhận tình trạng hôn nhân (độc thân)</td><td>Bản gốc + 02 bản sao y công chứng</td></tr>
</tbody>
</table>
<p>Giấy xác nhận tình trạng hôn nhân xin tại UBND phường, xã nơi cư trú; nên xin sớm vì thường mất vài ngày làm việc. Hồ sơ chuyển nhượng đất nền của người độc thân gọn hơn, nhưng giấy xác nhận độc thân phải đúng thời điểm ký nên đừng dùng lại giấy đã xin cho việc khác từ lâu.</p>
<h2>Lưu ý: bản sao công chứng phải còn hạn 6 tháng</h2>
<p>Khi ký HĐCN, tất cả bản sao y công chứng trong hồ sơ chuyển nhượng đất nền cần còn trong vòng 6 tháng kể từ ngày chứng thực. Bản sao cũ hơn sẽ phải làm lại, nên anh chị kiểm tra ngày trên dấu công chứng trước khi đi ký. Theo Luật Đất đai 2024, hợp đồng chuyển nhượng quyền sử dụng đất được công chứng hoặc chứng thực theo quy định (xem giải thích của <a href="https://thuvienphapluat.vn/phap-luat-nha-dat/hop-dong-chuyen-nhuong-quyen-su-dung-dat-la-gi-co-bat-buoc-phai-cong-chung-chung-thuc-khong-5072.html">Thư viện Pháp luật</a>).</p>
<h2>Lô đất vay ngân hàng: thêm 3 việc phải làm</h2>
<ol>
<li><strong>Ký đúng hạn TBMK:</strong> lô vay càng cần ký đúng hạn, vì trễ hạn sẽ phát sinh lãi phạt chậm ký.</li>
<li><strong>Giải ngân trong ngày ký HĐCN:</strong> ngân hàng cần giải ngân ngay trong ngày ký hợp đồng chuyển nhượng; giải ngân trễ sẽ bị tính lãi phạt trên số tiền giải ngân chậm. Anh chị giữ lại chứng từ giải ngân để đối chiếu.</li>
<li><strong>Làm việc với ngân hàng trước ngày ký:</strong> đề nghị cán bộ tín dụng cập nhật thông tin, hình ảnh sổ mới nhất của lô đất và rà lại hồ sơ vay, để đủ điều kiện giải ngân ngay khi ký xong HĐCN.</li>
</ol>
<p>Với lô vay, hồ sơ chuyển nhượng đất nền và hồ sơ vay phải khớp nhau về tên người đứng tên, tình trạng hôn nhân và thông tin lô đất – lệch một chi tiết là ngân hàng có thể chưa giải ngân trong ngày.</p>
<h2>Nên tự làm thủ tục sang sổ hay nhờ dịch vụ?</h2>
<p>Sau khi ký HĐCN, người mua làm thủ tục đăng ký biến động để được cấp sổ đứng tên mình. Hiệp thường khuyên khách đăng ký tự làm sổ: anh chị chủ động theo dõi hồ sơ tại văn phòng đăng ký đất đai và biết rõ từng khoản phí, thuế phải nộp. Khách bận hoặc ở xa có thể hỏi thêm phương án hỗ trợ.</p>
<h2>Checklist trước ngày ký</h2>
<ul>
<li>Đã nhận TBMK và xác nhận lịch ký.</li>
<li>CCCD gốc, bản sao y công chứng còn hạn 6 tháng.</li>
<li>Bản photo thông tin cư trú VNeID.</li>
<li>Giấy đăng ký kết hôn hoặc giấy xác nhận độc thân (gốc + sao y).</li>
<li>Lô vay: ngân hàng đã xác nhận đủ điều kiện giải ngân trong ngày ký.</li>
</ul>
<p>Đánh dấu đủ 5 mục trên là hồ sơ chuyển nhượng đất nền của anh chị đã sẵn sàng; Hiệp vẫn khuyên chụp lại toàn bộ giấy tờ gửi người tư vấn xem trước một ngày cho chắc.</p>
<p>Các trường hợp khác như ký tài sản riêng, ủy quyền cho người khác ký thay cần hồ sơ riêng – anh chị liên hệ để được hướng dẫn trước, tránh đến nơi mới thiếu giấy tờ. Xem thêm các lô đất nền đang có sổ: <a href="/du-an/dat-nen-vo-chi-cong/">đất nền Võ Chí Công</a>, <a href="/du-an/dat-nen-con-dau-hoa-xuan/">đất nền Cồn Dầu Hòa Xuân</a>.</p>
<p>Cần kiểm tra hồ sơ chuyển nhượng đất nền trước ngày ký hoặc nhờ rà hồ sơ vay: <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Hồ sơ chuyển nhượng đất nền 2026: giấy tờ cần mang khi ký',
			'desc'      => 'Hồ sơ chuyển nhượng đất nền gồm CCCD, VNeID, giấy kết hôn hoặc xác nhận độc thân, bản sao công chứng còn hạn 6 tháng; lưu ý ký đúng hạn và giải ngân lô vay.',
			'points'    => array(
				'Nhận thông báo mời ký (TBMK) là kiểm tra lịch ký ngay – ký trễ hạn có thể phát sinh lãi phạt',
				'Đã kết hôn: CCCD vợ và chồng (gốc + 02 sao y), 02 photo VNeID mỗi người, giấy đăng ký kết hôn (gốc + 02 sao y)',
				'Độc thân: CCCD (gốc + 02 sao y), 02 photo VNeID, giấy xác nhận độc thân (gốc + 02 sao y)',
				'Bản sao công chứng phải còn trong 6 tháng',
				'Lô vay: giải ngân trong ngày ký HĐCN, làm việc trước với ngân hàng',
			),
			'faq'       => array(
				array( 'Hồ sơ chuyển nhượng đất nền gồm những gì?', 'Người đã kết hôn: CCCD của vợ và chồng (bản gốc + 02 bản sao y công chứng mỗi người), 02 bản photo VNeID mỗi người, giấy đăng ký kết hôn (gốc + 02 sao y). Người độc thân: CCCD (gốc + 02 sao y), 02 bản photo VNeID, giấy xác nhận độc thân (gốc + 02 sao y).' ),
				array( 'Bản sao công chứng trong hồ sơ chuyển nhượng đất nền có thời hạn không?', 'Khi ký hợp đồng chuyển nhượng, các bản sao y công chứng cần còn trong vòng 6 tháng kể từ ngày chứng thực.' ),
				array( 'Lô đất vay ngân hàng cần lưu ý gì khi ký hợp đồng chuyển nhượng?', 'Ký đúng hạn thông báo mời ký, ngân hàng giải ngân ngay trong ngày ký hợp đồng chuyển nhượng (trễ sẽ bị tính lãi phạt), và làm việc trước với ngân hàng để hồ sơ vay đủ điều kiện giải ngân.' ),
				array( 'Ủy quyền hoặc ký tài sản riêng cần hồ sơ gì?', 'Các trường hợp này cần giấy tờ riêng như hợp đồng ủy quyền hoặc văn bản thỏa thuận tài sản riêng; nên liên hệ trước để được hướng dẫn cụ thể.' ),
			),
		),
		'sources'  => array( 'https://thuvienphapluat.vn/phap-luat-nha-dat/hop-dong-chuyen-nhuong-quyen-su-dung-dat-la-gi-co-bat-buoc-phai-cong-chung-chung-thuc-khong-5072.html' ),
	);

	return $posts;
}

/* ---------- Bài vệ tinh 12/2026 nhóm A (đẩy trang dự án lên top 10 theo GSC 02/12/2026) ---------- */
/**
 * Bài vệ tinh đẩy trang dự án Cora Tower và The Legend Đà Nẵng lên top 10 (GSC 11/2026: Cora vị trí ~13,7, The Legend ~10,8).
 * Mỗi bài dẫn ≥ 3 lần về trang dự án với anchor khác nhau, kèm liên kết nội bộ tới bài cùng cụm và 1 nguồn báo uy tín.
 * Số liệu lấy từ dữ liệu dự án trên web (giỏ hàng, chính sách 11/2026 của Cora Tower; CSBH 17/7/2025 và bảng vật liệu bàn giao của The Legend).
 */

add_filter( 'hh_news_posts', 'hh_posts_ve_tinh_a' );
function hh_posts_ve_tinh_a( $posts ) {

	/* ---------------- 03/12 09:30 – Vay mua Cora Tower ---------------- */
	$posts[] = array(
		'slug'     => 'vay-mua-cora-tower-ho-tro-lai-suat',
		'title'    => 'Vay mua Cora Tower 2026: vay 70%, hỗ trợ lãi suất 24 tháng, Sun Early Key nhận nhà khi đóng 70%',
		'excerpt'  => 'Vay mua Cora Tower (Sun NeO City, Hòa Xuân) theo chính sách 11/2026: đặt cọc 100 triệu, vay tối đa 70%, chủ đầu tư hỗ trợ lãi suất và ân hạn gốc 24 tháng, nhận nhà khi thanh toán đủ 70%. Ví dụ tính với căn studio chỉ từ khoảng 2,42 tỷ.',
		'keyword'  => 'vay mua Cora Tower',
		'keywords_extra' => array( 'hỗ trợ lãi suất Cora Tower', 'Sun Early Key Cora Tower' ),
		'project'  => 'cora-tower',
		'schedule' => '2026-12-03 09:30',
		'rev'      => 3, // 02/01/2027: link bài penthouse Cora Tower A1 hay A2. (2 – 26/12: chiết khấu tháng 01/2027.)
		'category' => 'Kinh nghiệm mua nhà',
		'tags'     => array( 'Cora Tower', 'Sun NeO City', 'Vay mua nhà' ),
		'image'    => 'plugin:img/hoa-xuan/hoa-xuan-flycam-8-2025-toan-canh-ven-song-cam-le.jpg',
		'image_alt' => 'Vay mua Cora Tower – toàn cảnh khu Hòa Xuân ven sông Cẩm Lệ, nơi có Cora Tower Sun NeO City (ảnh thực tế)',
		'content'  => <<<HTML
<p><strong>Vay mua Cora Tower</strong> là phương án nhiều khách chọn khi muốn sở hữu căn hộ Sun Group ở Hòa Xuân mà không phải bỏ hết vốn một lần. Theo chính sách 11/2026 của <a href="/du-an/cora-tower/">dự án Cora Tower Đà Nẵng</a>, người mua được vay tối đa 70%, chủ đầu tư hỗ trợ lãi suất 24 tháng và cho nhận nhà sớm khi đã thanh toán đủ 70%. Bài này tóm tắt cách vay, các mốc cần đóng tiền và một ví dụ tính cụ thể.</p>
<!--hh-featured-->
<h2>Vay mua Cora Tower: chính sách chính theo 11/2026</h2>
<table>
<tbody>
<tr><th>Đặt cọc</th><td>100 triệu/căn (3PN 150 triệu, penthouse 300 triệu)</td></tr>
<tr><th>Tỷ lệ vay</th><td>Tối đa 70% giá trị căn hộ</td></tr>
<tr><th>Hỗ trợ lãi suất</th><td>24 tháng, không muộn hơn 30/9/2028; ân hạn gốc cùng thời gian</td></tr>
<tr><th>Giãn tiến độ</th><td>Phần vốn tự có đóng giãn đến 40 tháng</td></tr>
<tr><th>Nhận nhà</th><td>Sun Early Key: thanh toán đủ 70% là nhận nhà sử dụng</td></tr>
<tr><th>Bàn giao dự kiến</th><td>30/07/2027, hoàn thiện trần, tường, sàn</td></tr>
</tbody>
</table>
<p>Giá giỏ hàng đã gồm VAT và phí bảo trì. Ngoài vay mua Cora Tower, khách không vay được chiết khấu thêm 5% trên giá chưa VAT và phí bảo trì, nên cần so cả hai phương án trước khi chọn.</p>
<!--hh-img:img/hoa-xuan/hoa-xuan-flycam-8-2025-song-cam-le-nhin-ve-trung-tam.jpg|Vay mua Cora Tower để ở hoặc cho thuê – khu Hòa Xuân ven sông Cẩm Lệ nhìn về trung tâm Đà Nẵng (ảnh thực tế)-->
<h2>Ví dụ vay mua Cora Tower với căn studio</h2>
<p>Hoàng Hiệp tự tính theo chính sách 11/2026 để anh chị hình dung, chưa phải phiếu tính giá của chủ đầu tư. Căn studio 32,3 m² có giá chỉ từ khoảng 2,42 tỷ (gồm VAT và phí bảo trì):</p>
<ul>
<li><strong>Đặt cọc:</strong> 100 triệu.</li>
<li><strong>Phần vay tối đa 70%:</strong> khoảng 1,69 tỷ; 24 tháng đầu được chủ đầu tư hỗ trợ lãi suất và ân hạn gốc.</li>
<li><strong>Vốn tự có 30%:</strong> khoảng 0,73 tỷ, đóng theo tiến độ giãn đến 40 tháng.</li>
<li><strong>Nhận nhà:</strong> khi đã thanh toán đủ 70% theo Sun Early Key.</li>
</ul>
<p>Với căn 1PN+ 53,2 – 54,2 m² giá khoảng 3,45 – 3,84 tỷ, cách tính tương tự: vay mua Cora Tower 70% thì phần vốn tự có khoảng 1,04 – 1,15 tỷ. Bảng giá từng loại căn xem tại bài <a href="/gia-cora-tower-da-nang-bao-nhieu/">giá Cora Tower bao nhiêu</a>.</p>
<h2>Các mốc đóng tiền khi vay mua Cora Tower</h2>
<ol>
<li><strong>Đặt cọc 100 triệu</strong> để giữ căn đã chọn.</li>
<li><strong>Ký hợp đồng mua bán</strong> và đóng phần vốn tự có theo từng đợt, giãn đến 40 tháng.</li>
<li><strong>Ngân hàng giải ngân</strong> phần vay theo tiến độ; trong 24 tháng hỗ trợ, chủ đầu tư trả lãi thay và người mua chưa phải trả gốc.</li>
<li><strong>Đủ 70%</strong>: nhận nhà sử dụng (Sun Early Key), có thể vào ở hoặc cho thuê sớm.</li>
<li><strong>Hết thời gian hỗ trợ</strong> (không muộn hơn 30/9/2028): người mua bắt đầu trả lãi và gốc theo hợp đồng tín dụng.</li>
</ol>
<p>Ai trả trước hạn từng đợt (từ 10 ngày) được hưởng 8%/năm trên số tiền trả trước; 5% cuối đóng khi bàn giao và chủ đầu tư trả lãi 8%/năm. Đây là điểm cộng khi vay mua Cora Tower mà vẫn có dòng tiền nhàn rỗi.</p>
<!--hh-dimg:1v4t7lNiDJAClwLbcoTY1637kgnKRUGsC|Phối cảnh hai tòa A1, A2 Cora Tower (ảnh chủ đầu tư)-->
<h2>Nên vay hay không vay khi mua Cora Tower?</h2>
<table>
<thead><tr><th>Phương án</th><th>Ưu điểm</th><th>Lưu ý</th></tr></thead>
<tbody>
<tr><td>Vay 70%</td><td>Vốn ban đầu thấp, 24 tháng chưa trả lãi, gốc; nhận nhà khi đủ 70%</td><td>Sau hỗ trợ trả lãi theo ngân hàng; cần chứng minh thu nhập</td></tr>
<tr><td>Không vay</td><td>Chiết khấu thêm 5%; không lo lãi suất sau ân hạn</td><td>Cần dòng tiền lớn hơn trong 40 tháng</td></tr>
<tr><td>Thanh toán sớm 95% (đợt 01/2027)</td><td>Chiết khấu thêm 6,5%, hạn 25/01/2027</td><td>Phù hợp khách có sẵn vốn</td></tr>
</tbody>
</table>
<p>Khách hay hỏi Hiệp nên chọn cách nào: nếu căn mua để cho thuê và tiền thuê đủ trả lãi sau ân hạn, vay mua Cora Tower giúp giữ vốn cho việc khác; nếu đã có sẵn tiền, chiết khấu 5% khi không vay thường lợi hơn.</p>
<h2>Giấy tờ chuẩn bị khi vay mua Cora Tower</h2>
<ul>
<li>CCCD, giấy đăng ký kết hôn hoặc xác nhận độc thân.</li>
<li>Chứng minh thu nhập: hợp đồng lao động, sao kê lương, hoặc giấy tờ kinh doanh, cho thuê tài sản.</li>
<li>Hợp đồng mua bán căn hộ và các chứng từ đã thanh toán.</li>
</ul>
<p>Hồ sơ đủ sớm thì ngân hàng giải ngân đúng mốc, không ảnh hưởng tiến độ và quyền lợi hỗ trợ lãi suất. Xem thêm so sánh lãi suất các ngân hàng ở bài <a href="/vay-mua-can-ho-da-nang-2026-lai-suat/">vay mua căn hộ Đà Nẵng 2026</a> và thông tin tổng quan dự án trên <a href="https://cafeland.vn/du-an/sun-cora-tower-du-an-can-ho-tai-da-nang-4728.html">CafeLand</a>.</p>
<h2>Cora Tower có gì để yên tâm vay dài hạn?</h2>
<p>Cora Tower gồm hai tòa A1, A2 tại giao lộ Nguyễn Phước Lan – đường 29/3, trung tâm khu đô thị Sun NeO City (Hòa Xuân). Mỗi tòa 616 căn hộ điển hình, căn hộ sở hữu lâu dài, bàn giao dự kiến 30/07/2027. Mặt bằng từng tầng, loại căn và tiện ích có trên <a href="/du-an/cora-tower/">trang Cora Tower Sun NeO City</a>; mốc bàn giao chi tiết ở bài <a href="/cora-tower-spana-tower-khi-nao-ban-giao/">Cora Tower khi nào bàn giao</a>. Khách vay mua căn tầng đỉnh (đặt cọc 300 triệu) xem thêm bài <a href="/penthouse-cora-tower-a1-hay-a2/">penthouse Cora Tower A1 hay A2</a>.</p>
<p>Muốn nhận phiếu tính vay mua Cora Tower cho đúng căn mình chọn (vay và không vay), anh chị nhắn <a href="/du-an/cora-tower/">Hoàng Hiệp – tư vấn Cora Tower</a> hoặc gọi/Zalo <strong>0904 567 009</strong>.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Vay mua Cora Tower 2026: vay 70%, hỗ trợ lãi 24 tháng',
			'desc'      => 'Vay mua Cora Tower theo chính sách 11/2026: cọc 100 triệu, vay tối đa 70%, hỗ trợ lãi suất và ân hạn gốc 24 tháng, nhận nhà khi đóng 70%.',
			'points'    => array(
				'Vay mua Cora Tower tối đa 70%, chủ đầu tư hỗ trợ lãi suất 24 tháng (không muộn hơn 30/9/2028), ân hạn gốc cùng thời gian',
				'Đặt cọc 100 triệu, vốn tự có giãn đến 40 tháng',
				'Sun Early Key: thanh toán đủ 70% là nhận nhà',
				'Không vay được chiết khấu thêm 5%',
			),
			'faq'       => array(
				array( 'Vay mua Cora Tower được tối đa bao nhiêu?', 'Theo chính sách 11/2026, người mua vay tối đa 70% giá trị căn hộ, chủ đầu tư hỗ trợ lãi suất 24 tháng (không muộn hơn 30/9/2028) và ân hạn gốc cùng thời gian.' ),
				array( 'Vay mua Cora Tower thì khi nào được nhận nhà?', 'Theo chương trình Sun Early Key, khi đã thanh toán đủ 70% là được nhận nhà sử dụng. Bàn giao dự kiến 30/07/2027.' ),
				array( 'Không vay mua Cora Tower có lợi hơn không?', 'Khách không vay được chiết khấu thêm 5% trên giá chưa VAT và phí bảo trì; nên so phiếu tính giá vay và không vay cho căn cụ thể.' ),
			),
		),
		'sources'  => array( 'https://cafeland.vn/du-an/sun-cora-tower-du-an-can-ho-tai-da-nang-4728.html' ),
	);

	/* ---------------- 04/12 09:30 – Căn studio Cora Tower ---------------- */
	$posts[] = array(
		'slug'     => 'can-studio-cora-tower-32-m2',
		'title'    => 'Căn studio Cora Tower 32,3 m²: giá chỉ từ 2,42 tỷ, 132 căn mỗi tòa, hợp ở một mình hay cho thuê?',
		'excerpt'  => 'Căn studio Cora Tower tại Sun NeO City (Hòa Xuân) rộng 32,3 m², giá chỉ từ khoảng 2,42 tỷ đã gồm VAT và phí bảo trì; mỗi tầng 6 căn, mỗi tòa 132 căn. Ai hợp mua studio, cách chọn căn và chính sách áp dụng.',
		'keyword'  => 'căn studio Cora Tower',
		'keywords_extra' => array( 'studio Cora Tower giá', 'studio Sun NeO City' ),
		'project'  => 'cora-tower',
		'schedule' => '2026-12-04 09:30',
		'category' => 'Dự án',
		'tags'     => array( 'Cora Tower', 'Sun NeO City', 'Căn hộ studio' ),
		'image'    => 'plugin:img/hoa-xuan/hoa-xuan-flycam-8-2025-song-cam-le-va-trung-tam-da-nang.jpg',
		'image_alt' => 'Căn studio Cora Tower – khu Hòa Xuân bên sông Cẩm Lệ và trung tâm Đà Nẵng (ảnh thực tế)',
		'content'  => <<<HTML
<p><strong>Căn studio Cora Tower</strong> là loại căn có giá vào thấp nhất của <a href="/du-an/cora-tower/">Cora Tower Đà Nẵng</a> – tòa căn hộ Sun Group tại giao lộ Nguyễn Phước Lan – đường 29/3, trung tâm khu đô thị Sun NeO City (Hòa Xuân). Theo giỏ hàng 11/2026, studio rộng 32,3 m², giá chỉ từ khoảng 2,42 tỷ, đã gồm VAT và phí bảo trì. Bài này giúp anh chị xem căn studio có hợp nhu cầu của mình không.</p>
<!--hh-featured-->
<h2>Căn studio Cora Tower: thông số chính</h2>
<table>
<tbody>
<tr><th>Diện tích</th><td>32,3 m²</td></tr>
<tr><th>Giá tham khảo</th><td>Khoảng 2,42 – 2,74 tỷ (gồm VAT, phí bảo trì; chưa trừ chiết khấu)</td></tr>
<tr><th>Số lượng</th><td>6 căn mỗi tầng, 132 căn mỗi tòa (2 tòa A1, A2)</td></tr>
<tr><th>Sở hữu</th><td>Lâu dài</td></tr>
<tr><th>Bàn giao</th><td>Dự kiến 30/07/2027, hoàn thiện trần, tường, sàn (chưa gồm nội thất rời)</td></tr>
</tbody>
</table>
<p>Mỗi tầng điển hình có 28 căn: 6 studio, 16 căn 1PN+, 5 căn 2PN và 1 căn 3PN. Như vậy căn studio Cora Tower chiếm khoảng một phần năm số căn mỗi tòa – đủ nhiều để chọn hướng, nhưng các căn tầng đẹp thường hết sớm.</p>
<!--hh-dimg:1oulS9J32GRh9HDGp4mcH3_OhQejkCP1s|Layout căn Studio Cora Tower (bản vẽ chủ đầu tư)-->
<h2>Ai hợp mua căn studio Cora Tower?</h2>
<ul>
<li><strong>Người trẻ, người đi làm ở một mình</strong> cần căn hộ sở hữu lâu dài với vốn ban đầu thấp.</li>
<li><strong>Nhà đầu tư cho thuê</strong> muốn tổng tiền vừa phải, dễ xoay vòng.</li>
<li><strong>Gia đình mua thêm một căn nhỏ</strong> cho con đi học, cho người thân hoặc để dành.</li>
</ul>
<p>Hiệp thấy khách mua căn studio Cora Tower để cho thuê thường ưu tiên tầng trung, hướng thoáng; khách mua để ở lại chọn căn gần thang máy để tiện đi lại.</p>
<h2>Chính sách áp dụng cho căn studio Cora Tower</h2>
<ul>
<li><strong>Đặc quyền hoàn thiện nội thất 7%</strong> cho căn hộ tòa A1, A2.</li>
<li><strong>Không vay ngân hàng:</strong> chiết khấu thêm 5% trên giá chưa VAT và phí bảo trì.</li>
<li><strong>Thanh toán sớm đợt 12/2026</strong> (hạn 25/12): 95% chiết khấu 7%; 70% chiết khấu 1%.</li>
<li><strong>Đặt cọc 100 triệu</strong>, giãn tiến độ đến 40 tháng; vay tối đa 70%, hỗ trợ lãi suất 24 tháng.</li>
<li><strong>Sun Early Key:</strong> thanh toán đủ 70% là nhận nhà; miễn phí quản lý 1 năm.</li>
</ul>
<p>Cách tính vay cho căn studio Cora Tower có ví dụ chi tiết ở bài <a href="/vay-mua-cora-tower-ho-tro-lai-suat/">vay mua Cora Tower</a>.</p>
<!--hh-img:img/hoa-xuan/hoa-xuan-flycam-8-2025-bo-song-hoa-xuan-asia-park.jpg|Căn studio Cora Tower ở khu Hòa Xuân – bờ sông Cẩm Lệ nhìn về phía Asia Park (ảnh thực tế)-->
<h2>So căn studio Cora Tower với căn 1PN+</h2>
<table>
<thead><tr><th>Tiêu chí</th><th>Studio</th><th>1PN+</th></tr></thead>
<tbody>
<tr><td>Diện tích</td><td>32,3 m²</td><td>53,2 – 54,2 m²</td></tr>
<tr><td>Giá tham khảo</td><td>Khoảng 2,42 – 2,74 tỷ</td><td>Khoảng 3,45 – 3,84 tỷ</td></tr>
<tr><td>Số căn mỗi tầng</td><td>6</td><td>16</td></tr>
<tr><td>Hợp với</td><td>1 người, cho thuê ngắn – trung hạn</td><td>Cặp vợ chồng trẻ, gia đình nhỏ</td></tr>
</tbody>
</table>
<p>Chênh khoảng 1 tỷ, căn 1PN+ có thêm không gian đa năng; căn studio Cora Tower lợi thế ở tổng tiền thấp và dễ tìm khách thuê một người. Layout các loại căn xem ở bài <a href="/mat-bang-can-ho-cora-tower/">mặt bằng căn hộ Cora Tower</a>.</p>
<h2>Kinh nghiệm chọn căn studio Cora Tower</h2>
<ol>
<li><strong>Xem hướng và tầng</strong> trên mặt bằng tầng điển hình trước khi đặt cọc.</li>
<li><strong>Hỏi rõ phần bàn giao</strong>: hoàn thiện trần, tường, sàn, chưa gồm nội thất rời; đặc quyền nội thất 7% dùng thế nào.</li>
<li><strong>So phiếu tính giá</strong> vay và không vay vì chiết khấu khác nhau.</li>
<li><strong>Tính chi phí sau nhận nhà</strong>: phí quản lý từ năm thứ hai, nội thất rời nếu cho thuê.</li>
</ol>
<h2>Vị trí căn studio Cora Tower trong Sun NeO City</h2>
<p>Hai tòa Cora Tower nằm hai bên đường 29/3, sát vòng xoay giao Nguyễn Phước Lan, giữa khu đô thị Sun NeO City (Nam Hòa Xuân). Sun Group giới thiệu các tháp căn hộ khu Nam Đà Nẵng trong đợt ra mắt được <a href="https://tuoitre.vn/bon-thap-can-ho-thuoc-du-an-sun-group-nam-da-nang-ra-mat-20260319112111814.htm">Tuổi Trẻ</a> đưa tin. Xem thêm vị trí, tiện ích và giỏ hàng mới trên <a href="/du-an/cora-tower/">trang dự án Cora Tower Sun NeO City</a>.</p>
<p>Cần danh sách căn studio Cora Tower còn trống theo tầng, hướng: <a href="/du-an/cora-tower/">Hoàng Hiệp – tư vấn Cora Tower</a>, gọi/Zalo <strong>0904 567 009</strong>.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Căn studio Cora Tower 32,3 m²: giá chỉ từ 2,42 tỷ (2026)',
			'desc'      => 'Căn studio Cora Tower 32,3 m² giá chỉ từ khoảng 2,42 tỷ gồm VAT, phí bảo trì; 6 căn mỗi tầng, 132 căn mỗi tòa, sở hữu lâu dài, bàn giao 7/2027.',
			'points'    => array(
				'Căn studio Cora Tower rộng 32,3 m², giá khoảng 2,42 – 2,74 tỷ (gồm VAT, phí bảo trì)',
				'Mỗi tầng 6 studio, mỗi tòa 132 studio; sở hữu lâu dài',
				'Đặc quyền nội thất 7%, không vay chiết khấu thêm 5%, vay tối đa 70%',
				'Bàn giao dự kiến 30/07/2027',
			),
			'faq'       => array(
				array( 'Căn studio Cora Tower rộng bao nhiêu, giá bao nhiêu?', 'Theo giỏ hàng 11/2026, căn studio Cora Tower rộng 32,3 m², giá khoảng 2,42 – 2,74 tỷ, đã gồm VAT và phí bảo trì, chưa trừ chiết khấu.' ),
				array( 'Mỗi tòa Cora Tower có bao nhiêu căn studio?', 'Mỗi tầng điển hình có 6 căn studio; mỗi tòa có 132 căn studio trong tổng 616 căn hộ.' ),
				array( 'Căn studio Cora Tower bàn giao thế nào?', 'Dự kiến bàn giao 30/07/2027, hoàn thiện trần, tường, sàn (chưa gồm nội thất rời); có đặc quyền hoàn thiện nội thất 7%.' ),
			),
		),
		'sources'  => array( 'https://tuoitre.vn/bon-thap-can-ho-thuoc-du-an-sun-group-nam-da-nang-ra-mat-20260319112111814.htm' ),
	);

	/* ---------------- 03/12 15:30 – Vay mua The Legend Đà Nẵng ---------------- */
	$posts[] = array(
		'slug'     => 'vay-mua-the-legend-da-nang-lai-suat-0',
		'title'    => 'Vay mua The Legend Đà Nẵng: vay 70%, lãi suất 0% 24 tháng, ân hạn gốc đến 36 tháng – ví dụ căn 1PN',
		'excerpt'  => 'Vay mua The Legend Đà Nẵng (chân cầu Rồng) theo chính sách 17/7/2025: vay đến 70% tại MSB, Vietcombank, MB, hỗ trợ lãi suất 0% 24 tháng, ân hạn gốc đến 36 tháng, vốn tự có tối thiểu 25% trước giải ngân. Tiến độ đóng tiền và ví dụ căn 1PN.',
		'keyword'  => 'vay mua The Legend Đà Nẵng',
		'keywords_extra' => array( 'lãi suất 0% The Legend', 'tiến độ thanh toán The Legend' ),
		'project'  => 'the-legend-da-nang',
		'schedule' => '2026-12-03 15:30',
		'category' => 'Kinh nghiệm mua nhà',
		'tags'     => array( 'The Legend Đà Nẵng', 'Vay mua nhà', 'Căn hộ cầu Rồng' ),
		'image'    => 'plugin:img/the-legend/the-legend-da-nang-toan-canh-hoang-hon-song-han-cau-rong.jpg',
		'image_alt' => 'Vay mua The Legend Đà Nẵng – hai tòa tháp bên sông Hàn, chân cầu Rồng lúc hoàng hôn (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p><strong>Vay mua The Legend Đà Nẵng</strong> giúp người mua chỉ cần chuẩn bị khoảng 30% vốn tự có cho một căn hộ sở hữu lâu dài ngay chân cầu Rồng. Theo chính sách chủ đầu tư ban hành 17/7/2025, <a href="/du-an/the-legend-da-nang/">dự án The Legend Đà Nẵng</a> liên kết MSB, Vietcombank và MB cho vay đến 70%, hỗ trợ lãi suất 0% trong 24 tháng. Dưới đây là các điều kiện chính, tiến độ đóng tiền và ví dụ tính với căn 1PN.</p>
<!--hh-featured-->
<h2>Vay mua The Legend Đà Nẵng: điều kiện chính</h2>
<table>
<tbody>
<tr><th>Ngân hàng</th><td>MSB, Vietcombank, MB</td></tr>
<tr><th>Tỷ lệ vay</th><td>Đến 70% giá trị căn hộ (gồm VAT)</td></tr>
<tr><th>Hỗ trợ lãi suất</th><td>0% trong 24 tháng do chủ đầu tư hỗ trợ</td></tr>
<tr><th>Ân hạn nợ gốc</th><td>36 tháng (MSB) hoặc 24 tháng (Vietcombank, MB)</td></tr>
<tr><th>Vốn tự có</th><td>Tối thiểu 25% trước khi ngân hàng giải ngân</td></tr>
<tr><th>Sau hỗ trợ</th><td>Lãi suất theo ngân hàng từng thời điểm</td></tr>
</tbody>
</table>
<p>Chính sách áp dụng đến khi chủ đầu tư ban hành chính sách thay thế, nên trước khi vay mua The Legend Đà Nẵng anh chị nên hỏi lại bản mới nhất.</p>
<!--hh-img:img/the-legend/the-legend-da-nang-ban-cong-nhin-cau-rong-song-han.jpg|Vay mua The Legend Đà Nẵng – ban công căn hộ nhìn thẳng cầu Rồng và sông Hàn (phối cảnh chủ đầu tư)-->
<h2>Tiến độ đóng tiền khi vay mua The Legend Đà Nẵng</h2>
<table>
<thead><tr><th>Mốc</th><th>Tỷ lệ</th><th>Thời điểm</th></tr></thead>
<tbody>
<tr><td>Giữ chỗ</td><td>200 triệu/căn</td><td>Ký thỏa thuận giữ chỗ</td></tr>
<tr><td>Ký HĐ nguyên tắc</td><td>10% (gồm tiền giữ chỗ)</td><td>Trong 15 ngày từ ngày giữ chỗ</td></tr>
<tr><td>Đợt 2</td><td>15%</td><td>Trong 90 ngày từ ngày ký HĐ nguyên tắc</td></tr>
<tr><td>Ký HĐ mua bán</td><td>Bổ sung đủ 30%</td><td>Theo thông báo của chủ đầu tư</td></tr>
<tr><td>Các đợt tiếp</td><td>5%/đợt, mỗi 30 ngày (7 đợt)</td><td>Từ ngày ký HĐ mua bán</td></tr>
<tr><td>Cất nóc</td><td>5%</td><td>Dự kiến 31/12/2026</td></tr>
<tr><td>Nhận nhà</td><td>25% + kinh phí bảo trì</td><td>Dự kiến 31/3/2028</td></tr>
<tr><td>Nhận sổ</td><td>5%</td><td>Khi bàn giao giấy chứng nhận</td></tr>
</tbody>
</table>
<p>Khi vay mua The Legend Đà Nẵng, phần ngân hàng giải ngân sẽ đóng thay các đợt sau khi anh chị đã thanh toán tối thiểu 25% bằng vốn tự có.</p>
<h2>Ví dụ vay mua The Legend Đà Nẵng với căn 1PN</h2>
<p>Hiệp tự tính để anh chị hình dung, chưa phải phiếu tính giá của chủ đầu tư. Căn 1PN 54,4 – 60,3 m² có giá chỉ từ khoảng 7,65 tỷ (gồm VAT và kinh phí bảo trì, chưa trừ ưu đãi):</p>
<ul>
<li><strong>Quà nội thất 1PN:</strong> 300 triệu trừ thẳng vào giá.</li>
<li><strong>Phần vay tối đa 70%:</strong> khoảng 5,36 tỷ trên giá 7,65 tỷ; 24 tháng đầu lãi suất 0%.</li>
<li><strong>Vốn tự có:</strong> khoảng 2,3 tỷ, trong đó tối thiểu 25% đóng trước khi giải ngân.</li>
<li><strong>Chiết khấu thanh toán theo tiến độ:</strong> 3%.</li>
</ul>
<p>Với căn 2PN 74,9 – 84,5 m² giá khoảng 8,96 – 14,60 tỷ, quà nội thất là 500 triệu. Bảng giá đầy đủ ở bài <a href="/gia-the-legend-da-nang-bao-nhieu/">giá The Legend bao nhiêu</a>.</p>
<!--hh-img:img/the-legend/the-legend-da-nang-tien-do-12-2026-flycam-cau-rong-song-han.jpg|Công trường The Legend tháng 12/2026 – kết cấu thân đã lên trên tầng 11 (ảnh flycam thực tế)-->
<h2>Vay hay thanh toán sớm khi mua The Legend?</h2>
<table>
<thead><tr><th>Phương án</th><th>Chiết khấu</th></tr></thead>
<tbody>
<tr><td>Thanh toán theo tiến độ (có thể vay)</td><td>3%</td></tr>
<tr><td>Thanh toán sớm 50%</td><td>6%</td></tr>
<tr><td>Thanh toán sớm 70%</td><td>8%</td></tr>
<tr><td>Thanh toán sớm 95% linh hoạt</td><td>9%</td></tr>
<tr><td>Thanh toán sớm 95%</td><td>12%</td></tr>
</tbody>
</table>
<p>Người có sẵn vốn được chiết khấu cao hơn; người muốn giữ dòng tiền thì vay mua The Legend Đà Nẵng với 24 tháng lãi suất 0%. Ngoài ra, trả từng đợt sớm hơn hạn được chiết khấu thêm 6,5%/năm trên số tiền trả trước.</p>
<h2>Vì sao ngân hàng cho vay mua The Legend Đà Nẵng?</h2>
<p>Dự án có giấy chứng nhận quyền sử dụng đất (25/9/2020), Sở Xây dựng Đà Nẵng xác nhận đủ điều kiện huy động vốn (công văn 674/SXD-QLN ngày 19/3/2025) và thông báo 800 căn hộ đủ điều kiện bán nhà ở hình thành trong tương lai. Chi tiết pháp lý ở bài <a href="/phap-ly-the-legend-da-nang-so-huu-lau-dai/">pháp lý The Legend Đà Nẵng</a>. Tiến độ thi công được <a href="https://dantri.com.vn/bat-dong-san/tien-do-du-an-the-legend-danang-20251114105051807.htm">Dân trí</a> đưa tin; tháng 12/2026 kết cấu thân đã lên trên tầng 11.</p>
<p>Muốn nhận phiếu tính vay mua The Legend Đà Nẵng cho đúng căn (vay và thanh toán sớm), xem giỏ hàng trên <a href="/du-an/the-legend-da-nang/">trang The Legend Đà Nẵng chân cầu Rồng</a> hoặc nhắn <a href="/du-an/the-legend-da-nang/">Hoàng Hiệp – tư vấn The Legend</a>, gọi/Zalo <strong>0904 567 009</strong>.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Vay mua The Legend Đà Nẵng: vay 70%, lãi 0% 24 tháng',
			'desc'      => 'Vay mua The Legend Đà Nẵng: vay đến 70% tại MSB, Vietcombank, MB, lãi suất 0% 24 tháng, ân hạn gốc đến 36 tháng; tiến độ đóng tiền, ví dụ căn 1PN.',
			'points'    => array(
				'Vay mua The Legend Đà Nẵng đến 70% giá trị căn hộ tại MSB, Vietcombank, MB',
				'Lãi suất 0% trong 24 tháng; ân hạn gốc 36 tháng (MSB) hoặc 24 tháng',
				'Vốn tự có tối thiểu 25% trước khi ngân hàng giải ngân; giữ chỗ 200 triệu',
				'Cất nóc dự kiến 31/12/2026, nhận nhà dự kiến 31/3/2028',
			),
			'faq'       => array(
				array( 'Vay mua The Legend Đà Nẵng được bao nhiêu phần trăm?', 'Theo chính sách 17/7/2025, ngân hàng MSB, Vietcombank, MB cho vay đến 70% giá trị căn hộ (gồm VAT); chủ đầu tư hỗ trợ lãi suất 0% trong 24 tháng.' ),
				array( 'Vay mua The Legend Đà Nẵng cần vốn tự có bao nhiêu?', 'Người mua thanh toán tối thiểu 25% bằng vốn tự có trước khi ngân hàng giải ngân; với mức vay 70%, tổng vốn tự có khoảng 30% giá căn.' ),
				array( 'Ân hạn nợ gốc khi vay mua The Legend Đà Nẵng bao lâu?', 'Ân hạn gốc 36 tháng nếu vay MSB, 24 tháng nếu vay Vietcombank hoặc MB.' ),
			),
		),
		'sources'  => array( 'https://dantri.com.vn/bat-dong-san/tien-do-du-an-the-legend-danang-20251114105051807.htm' ),
	);

	/* ---------------- 04/12 15:30 – Bàn giao căn hộ The Legend ---------------- */
	$posts[] = array(
		'slug'     => 'ban-giao-can-ho-the-legend-tieu-chuan',
		'title'    => 'Bàn giao căn hộ The Legend Đà Nẵng: tiêu chuẩn hoàn thiện cao cấp, smarthome, nhận nhà dự kiến 31/3/2028',
		'excerpt'  => 'Bàn giao căn hộ The Legend Đà Nẵng theo bảng vật liệu của chủ đầu tư: sàn gỗ kỹ thuật sồi châu Âu, gạch nhập khẩu, thiết bị bếp Teka/Smeg, vệ sinh Bagnodesign/Axent, điều hòa Daikin/Mitsubishi, smarthome. Mốc cất nóc, nhận nhà và việc cần kiểm tra khi nhận.',
		'keyword'  => 'bàn giao căn hộ The Legend',
		'keywords_extra' => array( 'tiêu chuẩn bàn giao The Legend', 'vật liệu bàn giao The Legend' ),
		'project'  => 'the-legend-da-nang',
		'schedule' => '2026-12-04 15:30',
		'category' => 'Dự án',
		'tags'     => array( 'The Legend Đà Nẵng', 'Bàn giao căn hộ', 'Căn hộ cầu Rồng' ),
		'image'    => 'plugin:img/the-legend/the-legend-da-nang-hai-toa-thap-ben-cau-rong.jpg',
		'image_alt' => 'Bàn giao căn hộ The Legend Đà Nẵng – hai tòa tháp bên cầu Rồng, sông Hàn (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p><strong>Bàn giao căn hộ The Legend</strong> là câu hỏi khách quan tâm nhiều khi so sánh với các dự án căn hộ cao cấp khác ở Đà Nẵng: nhận nhà khi nào, căn hộ có sẵn những gì. Theo bảng vật liệu của chủ đầu tư, <a href="/du-an/the-legend-da-nang/">The Legend Đà Nẵng</a> bàn giao hoàn thiện cao cấp, tích hợp smarthome; nhận nhà dự kiến 31/3/2028. Bài này liệt kê chi tiết từng hạng mục và những việc nên kiểm tra khi nhận căn.</p>
<!--hh-featured-->
<h2>Mốc bàn giao căn hộ The Legend</h2>
<table>
<thead><tr><th>Mốc</th><th>Thời điểm</th></tr></thead>
<tbody>
<tr><td>Khởi công</td><td>28/2/2025</td></tr>
<tr><td>Kết cấu thân trên tầng 11</td><td>1/12/2026 (ảnh flycam thực tế)</td></tr>
<tr><td>Cất nóc</td><td>Dự kiến 31/12/2026 (theo chính sách bán hàng)</td></tr>
<tr><td>Hoàn thành</td><td>Dự kiến quý IV/2027</td></tr>
<tr><td>Bàn giao căn hộ</td><td>Dự kiến 31/3/2028</td></tr>
</tbody>
</table>
<p>Tiến độ từng tháng có ở bài <a href="/tien-do-the-legend-da-nang-cat-noc-ban-giao/">tiến độ The Legend Đà Nẵng</a>.</p>
<!--hh-img:img/the-legend/the-legend-da-nang-tien-do-12-2026-flycam-mat-tien-vo-van-kiet.jpg|Bàn giao căn hộ The Legend dự kiến 31/3/2028 – công trường mặt tiền Võ Văn Kiệt tháng 12/2026 (ảnh flycam thực tế)-->
<h2>Tiêu chuẩn bàn giao căn hộ The Legend: phần hoàn thiện</h2>
<ul>
<li><strong>Sàn phòng khách, ăn, ngủ:</strong> gỗ kỹ thuật sồi châu Âu dày 12 mm (Pergo, Imondi, Kronoswiss).</li>
<li><strong>Gạch vệ sinh, bếp, logia:</strong> nhập khẩu Florim, Porcelanosa, Vietceramic.</li>
<li><strong>Cửa chính:</strong> gỗ chống cháy EI30, khóa thông minh Igloohome/Yale.</li>
<li><strong>Trần, sơn:</strong> thạch cao Vĩnh Tường, sơn Jotun/TOA.</li>
<li><strong>Cửa kính, lan can:</strong> nhôm Xingfa, kính dán an toàn.</li>
</ul>
<h2>Thiết bị bàn giao căn hộ The Legend</h2>
<table>
<thead><tr><th>Hạng mục</th><th>Thiết bị</th></tr></thead>
<tbody>
<tr><td>Điều hòa</td><td>Multi âm trần nối ống gió Daikin/Mitsubishi</td></tr>
<tr><td>Điện, smarthome</td><td>Đèn Philips; công tắc, ổ cắm Legrand/Schneider màu gold kết nối smarthome; chuông hình camera IP</td></tr>
<tr><td>Bếp</td><td>Mặt đá Vicostone/Caesarstone, tủ Fomica/AICA, bếp từ 3 vùng, hút mùi, máy rửa bát Teka/Smeg</td></tr>
<tr><td>Vệ sinh</td><td>Bồn cầu treo, sen vòi Bagnodesign/Axent, bồn tắm cho căn 3PN, bình nóng lạnh Ariston/Ferroli</td></tr>
<tr><td>Tủ quần áo</td><td>Phòng ngủ, phụ kiện Hafele/Blum</td></tr>
</tbody>
</table>
<p>Với danh sách này, bàn giao căn hộ The Legend gần như đủ để dọn vào ở: người mua chủ yếu bổ sung đồ rời như sofa, giường, rèm. Ngoài ra, chính sách bán hàng tặng gói nội thất trừ thẳng vào giá (1PN 300 triệu, 2PN 500 triệu, 3PN 700 triệu, penthouse 1,8 tỷ).</p>
<!--hh-img:img/the-legend/the-legend-da-nang-ban-cong-nhin-cau-rong-song-han.jpg|Ban công căn hộ The Legend nhìn cầu Rồng – phần lan can nhôm Xingfa kính dán an toàn trong tiêu chuẩn bàn giao (phối cảnh chủ đầu tư)-->
<h2>Loại căn được bàn giao</h2>
<table>
<thead><tr><th>Loại căn</th><th>Diện tích</th><th>Số căn</th></tr></thead>
<tbody>
<tr><td>1PN</td><td>40 – 60 m²</td><td>308</td></tr>
<tr><td>1PN+1</td><td>58 – 63 m²</td><td>88</td></tr>
<tr><td>2PN</td><td>73 – 85 m²</td><td>308</td></tr>
<tr><td>3PN</td><td>112 – 117 m²</td><td>88</td></tr>
<tr><td>Penthouse duplex</td><td>256 – 415 m²</td><td>8</td></tr>
</tbody>
</table>
<p>Mặt bằng từng cánh Legacy (phía sông Hàn) và Infinity (phía biển Mỹ Khê) xem ở bài <a href="/mat-bang-can-ho-the-legend-da-nang/">mặt bằng The Legend Đà Nẵng</a>.</p>
<h2>Kiểm tra gì khi nhận bàn giao căn hộ The Legend?</h2>
<ol>
<li><strong>Đối chiếu bảng vật liệu</strong> trong phụ lục hợp đồng với thực tế: thương hiệu sàn, thiết bị bếp, vệ sinh.</li>
<li><strong>Thử smarthome và điện:</strong> công tắc, ổ cắm, chuông hình, khóa thông minh.</li>
<li><strong>Chạy thử điều hòa</strong> từng phòng, kiểm tra thoát nước ngưng.</li>
<li><strong>Kiểm tra chống thấm</strong> khu vệ sinh, logia, ban công.</li>
<li><strong>Ghi biên bản</strong> các điểm cần sửa và hẹn thời hạn khắc phục.</li>
</ol>
<p>Hiệp khuyên khách đi nhận nhà mang theo phụ lục vật liệu và chụp ảnh từng hạng mục, vì bàn giao căn hộ The Legend có nhiều thiết bị thương hiệu, đối chiếu kỹ sẽ tránh nhầm chủng loại.</p>
<h2>Phí khi nhận bàn giao căn hộ The Legend</h2>
<p>Theo tiến độ thanh toán, khi nhận nhà người mua đóng 25% cùng kinh phí bảo trì; 5% cuối đóng khi nhận giấy chứng nhận. Chủ đầu tư miễn phí quản lý vận hành 24 tháng từ khi nhận nhà. Thông tin thi công được <a href="https://baodautu.vn/batdongsan/chu-dau-tu-the-legend-danang-day-nhanh-tien-do-thi-cong-du-an-d433621.html">Báo Đầu tư</a> đưa tin. Xem giỏ hàng và chính sách mới trên <a href="/du-an/the-legend-da-nang/">trang dự án The Legend chân cầu Rồng</a>.</p>
<p>Cần bảng vật liệu bàn giao căn hộ The Legend bản đầy đủ hoặc xem căn mẫu: <a href="/du-an/the-legend-da-nang/">Hoàng Hiệp – tư vấn The Legend Đà Nẵng</a>, gọi/Zalo <strong>0904 567 009</strong>.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Bàn giao căn hộ The Legend: chuẩn cao cấp, nhận nhà 3/2028',
			'desc'      => 'Bàn giao căn hộ The Legend Đà Nẵng: sàn gỗ sồi châu Âu, bếp Teka/Smeg, vệ sinh Bagnodesign/Axent, điều hòa Daikin, smarthome; nhận nhà dự kiến 31/3/2028.',
			'points'    => array(
				'Bàn giao căn hộ The Legend hoàn thiện cao cấp, tích hợp smarthome',
				'Sàn gỗ kỹ thuật sồi châu Âu 12 mm, gạch nhập khẩu, bếp Teka/Smeg, vệ sinh Bagnodesign/Axent',
				'Cất nóc dự kiến 31/12/2026, bàn giao dự kiến 31/3/2028',
				'Miễn phí quản lý vận hành 24 tháng từ khi nhận nhà',
			),
			'faq'       => array(
				array( 'Khi nào bàn giao căn hộ The Legend Đà Nẵng?', 'Theo chính sách bán hàng, cất nóc dự kiến 31/12/2026 và bàn giao căn hộ dự kiến 31/3/2028.' ),
				array( 'Bàn giao căn hộ The Legend gồm những gì?', 'Hoàn thiện cao cấp: sàn gỗ kỹ thuật sồi châu Âu, gạch nhập khẩu, cửa chống cháy và khóa thông minh, điều hòa Multi Daikin/Mitsubishi, bếp từ, hút mùi, máy rửa bát Teka/Smeg, thiết bị vệ sinh Bagnodesign/Axent, tủ quần áo, smarthome.' ),
				array( 'Nhận bàn giao căn hộ The Legend phải đóng bao nhiêu?', 'Khi nhận nhà đóng 25% cùng kinh phí bảo trì; 5% cuối đóng khi nhận giấy chứng nhận. Miễn phí quản lý vận hành 24 tháng.' ),
			),
		),
		'sources'  => array( 'https://baodautu.vn/batdongsan/chu-dau-tu-the-legend-danang-day-nhanh-tien-do-thi-cong-du-an-d433621.html' ),
	);

	return $posts;
}

/* ---------- Bài vệ tinh 12/2026 nhóm B (đẩy trang dự án lên top 10 theo GSC 02/12/2026) ---------- */
/**
 * Bài vệ tinh đẩy trang dự án Peninsula Private và Symphony 5 (GSC 11/2026: Peninsula Private vị trí ~19,7; Symphony 5 ~16,8).
 * Số liệu lấy từ dữ liệu dự án trên web (data-peninsula-private-11-2026.php, data-peninsula-private-ban-giao.php,
 * data-du-an-moi-a.php, data-sun-symphony-5-11-2026.php, data-gio-hang-cora-symphony5-11-2026.php). Giá ghi "chỉ từ", tham khảo.
 * Không mã căn, không tên đơn vị phân phối.
 */

add_filter( 'hh_news_posts', 'hh_posts_ve_tinh_b' );
function hh_posts_ve_tinh_b( $posts ) {
	$pp  = '/du-an/peninsula-private-da-nang/';
	$s5  = '/du-an/symphony-5-sun-symphony-residence/';

	/* ---------------- 03/12 11:30 – Giá căn hộ Peninsula Private ---------------- */
	$posts[] = array(
		'slug'     => 'gia-can-ho-peninsula-private',
		'title'    => 'Giá căn hộ Peninsula Private 2026: chỉ từ 2,42 tỷ, đơn giá 65 – 71 triệu/m², chiết khấu tới 12%',
		'excerpt'  => 'Giá căn hộ Peninsula Private (phường Hòa Cường, Đà Nẵng) theo giá dự kiến tầng 11: đơn giá khoảng 65 – 71 triệu/m² đã gồm VAT, studio chỉ từ khoảng 2,42 tỷ. Các mức chiết khấu 12%, 6%, 2% và hỗ trợ lãi suất 0% trong 24 tháng.',
		'keyword'  => 'giá căn hộ Peninsula Private',
		'keywords_extra' => array( 'Peninsula Private Đà Nẵng', 'chiết khấu Peninsula Private', 'căn hộ Hòa Cường' ),
		'project'  => 'peninsula-private-da-nang',
		'schedule' => '2026-12-03 11:30',
		'category' => 'Tin dự án',
		'tags'     => array( 'Peninsula Private', 'Giá căn hộ', 'Hòa Cường' ),
		'image'    => 'plugin:img/peninsula-private/peninsula-private-phoi-canh-toa-thap-hoang-hon.jpg',
		'image_alt' => 'Giá căn hộ Peninsula Private – tòa tháp 40 tầng tại Hòa Cường lúc hoàng hôn (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p><strong>Giá căn hộ Peninsula Private</strong> là câu khách hỏi Hiệp nhiều nhất từ khi tòa tháp 40 tầng ở phường Hòa Cường mở nhận đăng ký. Theo giá dự kiến tầng 11 (đã gồm VAT), đơn giá khoảng 65 – 71 triệu/m², căn studio chỉ từ khoảng 2,42 tỷ. Bài này tổng hợp mức giá tham khảo, các khoản chiết khấu và cách tính tổng tiền để anh chị so sánh trước khi xem chi tiết trên trang <a href="{$pp}">dự án Peninsula Private Đà Nẵng</a>.</p>
<!--hh-featured-->
<h2>Giá căn hộ Peninsula Private theo loại căn</h2>
<p>Peninsula Private có 624 căn, từ Deluxe Studio đến Grand Residence 3PN và dòng Sky Villa trên tầng cao. Giá dự kiến được công bố theo tầng 11 làm mốc; tầng cao hơn, hướng sông Hàn rõ hơn thường có giá cao hơn.</p>
<table>
<thead><tr><th>Loại căn</th><th>Diện tích</th><th>Giá tham khảo</th></tr></thead>
<tbody>
<tr><td>Deluxe Studio</td><td>Khoảng 36 – 40 m²</td><td>Chỉ từ khoảng 2,42 tỷ (gồm VAT)</td></tr>
<tr><td>Premier Suite 1PN</td><td>52,3 – 54,6 m²</td><td>Liên hệ</td></tr>
<tr><td>Executive Residence 2PN</td><td>81,3 – 86,7 m²</td><td>Liên hệ</td></tr>
<tr><td>Grand Residence 3PN</td><td>134,3 m²</td><td>Liên hệ</td></tr>
</tbody>
</table>
<p>Đơn giá chung khoảng 65 – 71 triệu/m² đã gồm VAT là giá dự kiến, chưa phải bảng giá chính thức. Giá căn hộ Peninsula Private chính thức theo bảng giá chủ đầu tư tại thời điểm ký hợp đồng.</p>
<!--hh-img:img/peninsula-private/peninsula-private-phoi-canh-toan-canh-song-han.jpg|Giá căn hộ Peninsula Private gắn với vị trí: tòa tháp nhìn từ trên cao hướng sông Hàn (phối cảnh chủ đầu tư)-->
<h2>Chiết khấu ảnh hưởng giá căn hộ Peninsula Private thế nào?</h2>
<p>Theo chính sách bán hàng 11/2026, số tiền thực trả phụ thuộc nhiều vào cách thanh toán:</p>
<ul>
<li><strong>Thanh toán nhanh:</strong> chiết khấu 12%.</li>
<li><strong>Thanh toán theo tiến độ:</strong> chiết khấu 6%.</li>
<li><strong>Thanh toán vay ưu đãi:</strong> chiết khấu 2%, ngân hàng hỗ trợ vay đến 70% giá trị căn hộ.</li>
<li><strong>Hỗ trợ lãi suất 0% trong 24 tháng</strong> theo chương trình vay của chủ đầu tư.</li>
</ul>
<p>Ví dụ Hiệp hay tính cho khách: căn studio giá chỉ từ khoảng 2,42 tỷ, nếu chọn thanh toán nhanh được chiết khấu 12% thì số tiền giảm khoảng 290 triệu (tính tròn, tham khảo). Cùng căn đó, thanh toán theo tiến độ được giảm 6%. Khi so giá căn hộ Peninsula Private với dự án khác, anh chị nên so giá sau chiết khấu, không so giá niêm yết.</p>
<p>Điều kiện cụ thể của từng chương trình thay đổi theo đợt bán – nên hỏi chính sách hiện hành trước khi ký.</p>
<h2>Vì sao giá căn hộ Peninsula Private ở mức này?</h2>
<p>Ba yếu tố chính tạo nên mặt bằng giá căn hộ Peninsula Private:</p>
<ol>
<li><strong>Vị trí:</strong> mặt tiền Vũ Duy Thanh – Doãn Khuê – Nại Nam, phường Hòa Cường, cạnh LOTTE Mart và khu Đà Nẵng Downtown, hướng nhìn sông Hàn.</li>
<li><strong>Chiều cao và tiện ích:</strong> tòa tháp cao khoảng 149,9 m, 40 tầng nổi, 3 tầng hầm; tầng 5 có hồ bơi người lớn 301 m² và khu gym – spa – yoga 585 m²; tầng 40 có hồ bơi vô cực, Sky Bar, Sky Garden.</li>
<li><strong>Tiêu chuẩn bàn giao:</strong> hoàn thiện nội thất liền tường với vật liệu, thiết bị thương hiệu (xem bài <a href="/ban-giao-peninsula-private-noi-that/">bàn giao Peninsula Private</a>).</li>
</ol>
<p>So với các tòa căn hộ ven sông Hàn khác, anh chị có thể đọc thêm bài <a href="/so-sanh-can-ho-ven-song-han/">so sánh căn hộ ven sông Hàn</a> để thấy mức giá từng khu vực.</p>
<!--hh-img:img/peninsula-private/peninsula-private-mat-bang-tang-5-tien-ich.jpg|Tầng tiện ích 5 – một phần giá trị trong giá căn hộ Peninsula Private: hồ bơi 301 m², gym – spa – yoga 585 m²-->
<h2>Pháp lý cần biết trước khi chốt giá</h2>
<p>Theo Quyết định 1476/QĐ-UBND ngày 15/7/2026 của UBND phường Hòa Cường, công trình là căn hộ dịch vụ, khách sạn kết hợp thương mại dịch vụ, sở hữu có thời hạn 50 năm. Dự án khởi công ngày 2/8/2025, tháng 10/2026 đang thi công cọc và móng. Thông tin tổng quan dự án cũng được <a href="https://cafeland.vn/du-an/peninsula-private-du-an-can-ho-tai-da-nang-5743.html">CafeLand</a> giới thiệu.</p>
<p>Vì là căn hộ dịch vụ 50 năm, giá căn hộ Peninsula Private nên được so với các dự án cùng loại hình (căn hộ có thời hạn) để đánh giá đúng.</p>
<h2>Cách tính tổng tiền khi mua</h2>
<ul>
<li>Giá căn theo bảng giá chính thức (đã gồm VAT theo giá dự kiến tầng 11).</li>
<li>Trừ chiết khấu theo phương thức thanh toán đã chọn.</li>
<li>Cộng kinh phí bảo trì theo hợp đồng mua bán.</li>
<li>Nếu vay: tính lãi sau thời gian hỗ trợ 0%.</li>
</ul>
<p>Muốn nhận bảng giá căn hộ Peninsula Private từng tầng, mặt bằng và bảng tính dòng tiền, anh chị xem trang <a href="{$pp}">Peninsula Private</a> hoặc liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: dữ liệu dự án và chính sách bán hàng 11/2026 của chủ đầu tư; Quyết định 1476/QĐ-UBND ngày 15/7/2026. Giá dự kiến, tham khảo – giá chính thức theo bảng giá chủ đầu tư khi ký.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Giá căn hộ Peninsula Private 2026: chỉ từ 2,42 tỷ',
			'desc'      => 'Giá căn hộ Peninsula Private Đà Nẵng: đơn giá khoảng 65 – 71 triệu/m² gồm VAT, studio chỉ từ 2,42 tỷ, chiết khấu 12% thanh toán nhanh, lãi 0% 24 tháng.',
			'points'    => array(
				'Giá căn hộ Peninsula Private dự kiến tầng 11: khoảng 65 – 71 triệu/m², đã gồm VAT',
				'Studio chỉ từ khoảng 2,42 tỷ; căn 1PN, 2PN, 3PN liên hệ nhận giá từng căn',
				'Chiết khấu 12% thanh toán nhanh, 6% theo tiến độ, 2% vay ưu đãi; lãi suất 0% trong 24 tháng',
				'Căn hộ dịch vụ sở hữu 50 năm, tòa 40 tầng tại phường Hòa Cường',
			),
			'faq'       => array(
				array( 'Giá căn hộ Peninsula Private bao nhiêu?', 'Theo giá dự kiến tầng 11 (đã gồm VAT), đơn giá khoảng 65 – 71 triệu/m²; căn studio chỉ từ khoảng 2,42 tỷ. Giá chính thức theo bảng giá chủ đầu tư khi ký.' ),
				array( 'Mua Peninsula Private được chiết khấu bao nhiêu?', 'Theo chính sách 11/2026: thanh toán nhanh chiết khấu 12%, thanh toán theo tiến độ 6%, thanh toán vay ưu đãi 2%, kèm hỗ trợ lãi suất 0% trong 24 tháng.' ),
				array( 'Peninsula Private sở hữu bao lâu?', 'Căn hộ dịch vụ trên đất thương mại dịch vụ, sở hữu có thời hạn 50 năm theo Quyết định 1476/QĐ-UBND ngày 15/7/2026.' ),
			),
		),
		'sources'  => array( 'https://cafeland.vn/du-an/peninsula-private-du-an-can-ho-tai-da-nang-5743.html' ),
	);

	/* ---------------- 05/12 09:30 – Bàn giao Peninsula Private ---------------- */
	$posts[] = array(
		'slug'     => 'ban-giao-peninsula-private-noi-that',
		'title'    => 'Bàn giao Peninsula Private: nội thất liền tường, 5 khu vực và thương hiệu vật liệu theo tài liệu chủ đầu tư',
		'excerpt'  => 'Căn hộ Peninsula Private Đà Nẵng bàn giao hoàn thiện nội thất liền tường. Chi tiết vật liệu, thiết bị ở phòng khách, bếp, phòng ngủ, vệ sinh, logia và những gì người mua cần tự sắm thêm.',
		'keyword'  => 'bàn giao Peninsula Private',
		'keywords_extra' => array( 'tiêu chuẩn bàn giao Peninsula Private', 'nội thất Peninsula Private', 'Peninsula Private Đà Nẵng' ),
		'project'  => 'peninsula-private-da-nang',
		'schedule' => '2026-12-05 09:30',
		'category' => 'Kinh nghiệm mua nhà',
		'tags'     => array( 'Peninsula Private', 'Bàn giao', 'Nội thất' ),
		'image'    => 'plugin:img/peninsula-private/peninsula-private-ban-giao-phong-khach.jpg',
		'image_alt' => 'Bàn giao Peninsula Private – phòng khách hoàn thiện liền tường (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p>Tiêu chuẩn <strong>bàn giao Peninsula Private</strong> là hoàn thiện nội thất liền tường: sàn, trần, tủ bếp, thiết bị vệ sinh, điều hòa, cửa và khóa điện tử đều có sẵn khi nhận căn. Bài này đi qua từng khu vực theo bộ tài liệu "Chất liệu tinh tuyển" của chủ đầu tư để anh chị biết mình nhận được gì và cần chuẩn bị thêm gì. Thông tin tổng quan dự án xem tại trang <a href="{$pp}">Peninsula Private Đà Nẵng</a>.</p>
<!--hh-featured-->
<h2>Bàn giao Peninsula Private: tổng quan</h2>
<p>Peninsula Private là tòa căn hộ dịch vụ 40 tầng nổi tại phường Hòa Cường, gồm Deluxe Studio, căn 1PN, 2PN, 3PN và Sky Villa. Toàn bộ căn hộ bàn giao liền tường với thương hiệu vật liệu "hoặc tương đương". Đồ rời như sofa, giường, bàn ăn trong ảnh phối cảnh chỉ mang tính minh họa, không thuộc danh mục bàn giao nếu chủ đầu tư không ghi.</p>
<h2>Phòng khách và phòng bếp</h2>
<table>
<thead><tr><th>Hạng mục</th><th>Thương hiệu (hoặc tương đương)</th></tr></thead>
<tbody>
<tr><td>Trần thạch cao khung xương chìm, sơn hoàn thiện</td><td>Vĩnh Tường; Dulux/Jotun</td></tr>
<tr><td>Sàn gạch nung kết vân đá marble (căn từ 70 m²)</td><td>Vasta Stone</td></tr>
<tr><td>Cửa gỗ chống cháy, khóa điện tử 5 chức năng</td><td>Woodsland/An Cường; Häfele</td></tr>
<tr><td>Full hệ tủ bếp gỗ, mặt đá nung kết dày 18 mm</td><td>An Cường; Vasta Stone</td></tr>
<tr><td>Bếp từ nhập khẩu, đèn downlight</td><td>Häfele/Bosch; Panasonic/Philips</td></tr>
</tbody>
</table>
<p>Khóa điện tử 5 chức năng mở bằng vân tay, mật khẩu, thẻ từ và khóa cơ – tiện cho chủ căn muốn cho thuê, không phải giao chìa tận tay. Đây là điểm khách thuê ngắn ngày đánh giá cao trong bàn giao Peninsula Private.</p>
<!--hh-img:img/peninsula-private/peninsula-private-ban-giao-phong-bep.jpg|Bàn giao Peninsula Private – phòng bếp: full tủ bếp gỗ, mặt đá nung kết 18 mm, bếp từ nhập khẩu (phối cảnh chủ đầu tư)-->
<h2>Phòng ngủ, phòng vệ sinh và logia</h2>
<table>
<thead><tr><th>Khu vực</th><th>Hạng mục bàn giao</th><th>Thương hiệu</th></tr></thead>
<tbody>
<tr><td>Phòng ngủ</td><td>Điều hòa multi âm trần; cửa sổ nhôm kính hộp phủ Low-E 3 lớp; cửa gỗ thông phòng; thiết bị điện</td><td>Mitsubishi/Daikin; Kibing, Cmech; An Cường; Schneider</td></tr>
<tr><td>Phòng vệ sinh</td><td>Thiết bị vệ sinh và phụ kiện; bình nóng lạnh; quạt thông gió</td><td>Hansgrohe/Grohe/Kohler; Ferroli/Ariston; Mitsubishi/Panasonic</td></tr>
<tr><td>Logia</td><td>Cửa nhôm kính trượt; lan can kính; sàn đá nung kết vân marble</td><td>Kibing/Cmech; Vasta Stone</td></tr>
</tbody>
</table>
<p>Kính hộp Low-E 3 lớp giúp giảm nắng nóng và tiếng ồn – hữu ích với tòa tháp cao gần 150 m nhìn sông Hàn. Với căn studio và 1PN, sàn logia dùng mẫu Travertino Sand; căn 2PN trở lên dùng mẫu Apuan Luxe.</p>
<!--hh-img:img/peninsula-private/peninsula-private-ban-giao-logia.jpg|Bàn giao Peninsula Private – logia cửa nhôm kính trượt, lan can kính, sàn đá vân marble (phối cảnh chủ đầu tư)-->
<h2>Sau bàn giao Peninsula Private cần sắm thêm gì?</h2>
<p>Vì đã có phần liền tường, chi phí hoàn thiện sau khi nhận căn chủ yếu là đồ rời:</p>
<ul>
<li>Sofa, bàn ăn, giường, nệm, tủ quần áo rời (nếu chưa có tủ âm).</li>
<li>Rèm cửa, đèn trang trí, tranh và đồ decor.</li>
<li>Máy giặt, tủ lạnh, lò vi sóng và đồ gia dụng nhỏ.</li>
<li>Nếu cho thuê: bộ chăn ga, khăn tắm, đồ dùng phòng tắm theo chuẩn lưu trú.</li>
</ul>
<p>Khi khách nhờ Hiệp tính chi phí, phần đồ rời cho studio thường thấp hơn nhiều so với dự án bàn giao thô, vì không phải làm trần, sàn, tủ bếp và thiết bị vệ sinh. Đó là lý do nên cộng cả tiêu chuẩn bàn giao Peninsula Private khi so sánh với <a href="/gia-can-ho-peninsula-private/">giá căn hộ Peninsula Private</a> và dự án khác.</p>
<h2>Kiểm tra gì khi nhận bàn giao?</h2>
<ol>
<li>Đối chiếu danh mục vật liệu, thiết bị trong phụ lục hợp đồng với thực tế từng phòng.</li>
<li>Thử khóa điện tử, điều hòa, bình nóng lạnh, vòi nước, thoát sàn.</li>
<li>Kiểm tra kính, cửa trượt logia, lan can và các mối nối sàn.</li>
<li>Ghi lại lỗi bằng biên bản, chụp ảnh và hẹn lịch sửa trước khi ký nhận.</li>
</ol>
<p>Thời điểm bàn giao Peninsula Private chưa được chủ đầu tư công bố chính thức; dự án khởi công ngày 2/8/2025 và tháng 10/2026 đang thi công cọc, móng. Thông tin dự án cũng có trên <a href="https://cafeland.vn/du-an/peninsula-private-du-an-can-ho-tai-da-nang-5743.html">CafeLand</a>.</p>
<p>Nhận bảng tiêu chuẩn bàn giao chi tiết theo từng loại căn và mặt bằng tầng: xem trang <a href="{$pp}">dự án Peninsula Private</a> hoặc liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: bộ tài liệu "Chất liệu tinh tuyển" của chủ đầu tư (11/2026). Ảnh phối cảnh minh họa; danh mục bàn giao chính thức theo phụ lục hợp đồng mua bán.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Bàn giao Peninsula Private 2026: nội thất liền tường',
			'desc'      => 'Bàn giao Peninsula Private hoàn thiện liền tường: sàn vân marble, tủ bếp An Cường, điều hòa multi, kính Low-E 3 lớp, khóa 5 chức năng – và đồ cần sắm thêm.',
			'points'    => array(
				'Bàn giao Peninsula Private hoàn thiện nội thất liền tường, thương hiệu "hoặc tương đương"',
				'Phòng khách, bếp: trần thạch cao, sàn vân marble, tủ bếp gỗ, bếp từ nhập khẩu, khóa điện tử 5 chức năng',
				'Phòng ngủ, vệ sinh, logia: điều hòa multi âm trần, kính hộp Low-E 3 lớp, thiết bị Hansgrohe/Grohe/Kohler',
				'Sau nhận căn chủ yếu sắm đồ rời: sofa, giường, rèm, đồ gia dụng',
			),
			'faq'       => array(
				array( 'Peninsula Private bàn giao thô hay hoàn thiện?', 'Bàn giao hoàn thiện nội thất liền tường: trần, sàn, tủ bếp, thiết bị vệ sinh, điều hòa, cửa và khóa điện tử theo tài liệu chủ đầu tư.' ),
				array( 'Bàn giao Peninsula Private có sẵn nội thất rời không?', 'Không. Sofa, giường, bàn ăn trong ảnh phối cảnh chỉ minh họa, không thuộc danh mục bàn giao nếu chủ đầu tư không ghi.' ),
				array( 'Khi nào bàn giao Peninsula Private?', 'Chủ đầu tư chưa công bố chính thức thời điểm bàn giao; dự án khởi công 2/8/2025, tháng 10/2026 đang thi công cọc và móng.' ),
			),
		),
		'sources'  => array( 'https://cafeland.vn/du-an/peninsula-private-du-an-can-ho-tai-da-nang-5743.html' ),
	);

	/* ---------------- 03/12 17:30 – Bàn giao thô Symphony 5 ---------------- */
	$posts[] = array(
		'slug'     => 'ban-giao-tho-symphony-5-hoan-thien',
		'rev'      => 2, // 21/12: link về bài sổ hồng Sun Symphony.
		'title'    => 'Bàn giao thô Symphony 5: nhận gì, tùy chọn hoàn thiện liền tường khoảng 9,5 – 11 triệu/m²',
		'excerpt'  => 'Symphony 5 – Sun Symphony Residence bàn giao thô: mặt ngoài, cửa nhôm kính, logia hoàn thiện, bên trong để thô. Người mua có thể đăng ký gói hoàn thiện liền tường khi ký HĐMB với đơn giá khoảng 9,5 – 11 triệu/m².',
		'keyword'  => 'bàn giao thô Symphony 5',
		'keywords_extra' => array( 'hoàn thiện liền tường Symphony 5', 'Sun Symphony 5', 'Symphony 5 Đà Nẵng' ),
		'project'  => 'symphony-5-sun-symphony-residence',
		'schedule' => '2026-12-03 17:30',
		'category' => 'Kinh nghiệm mua nhà',
		'tags'     => array( 'Symphony 5', 'Sun Symphony Residence', 'Bàn giao' ),
		'image'    => 'plugin:img/sun-symphony-5/sun-symphony-5-pc-06-ban-cong-tang-10-song-han.jpg',
		'image_alt' => 'Bàn giao thô Symphony 5 – ban công tầng 10 nhìn sông Hàn (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p>Chính sách <strong>bàn giao thô Symphony 5</strong> khiến nhiều khách băn khoăn: nhận căn rồi phải làm những gì, tốn thêm bao nhiêu và có nên đăng ký gói hoàn thiện của chủ đầu tư không. Bài này giải thích tiêu chuẩn bàn giao theo tài liệu chủ đầu tư tháp Symphony 5 – mảnh ghép cuối của tổ hợp Sun Symphony Residence bên sông Hàn. Thông tin dự án đầy đủ xem tại trang <a href="{$s5}">Sun Symphony 5 Đà Nẵng</a>.</p>
<!--hh-featured-->
<h2>Bàn giao thô Symphony 5 gồm những gì?</h2>
<table>
<thead><tr><th>Hạng mục</th><th>Tình trạng khi nhận căn</th></tr></thead>
<tbody>
<tr><td>Mặt ngoài tòa nhà, cửa nhôm kính</td><td>Hoàn thiện</td></tr>
<tr><td>Logia</td><td>Hoàn thiện: sàn lát, lan can kính cường lực</td></tr>
<tr><td>Cửa chính căn hộ</td><td>Cửa gỗ chống cháy</td></tr>
<tr><td>Trần, sàn, tường bên trong</td><td>Để thô</td></tr>
<tr><td>Điện, nước, internet</td><td>Có đầu chờ</td></tr>
<tr><td>Điều hòa</td><td>Khách tự lắp</td></tr>
</tbody>
</table>
<p>Nói gọn, bàn giao thô Symphony 5 là phần vỏ căn hộ đã xong, còn toàn bộ không gian bên trong chủ căn tự thiết kế và thi công.</p>
<!--hh-img:img/sun-symphony-5/sun-symphony-5-lo-studio.jpg|Bàn giao thô Symphony 5 – layout căn studio 30,1 m² trước khi chủ căn tự hoàn thiện (bản vẽ chủ đầu tư)-->
<h2>Tùy chọn hoàn thiện liền tường của chủ đầu tư</h2>
<p>Thay vì bàn giao thô, người mua có thể đăng ký gói hoàn thiện liền tường ngay khi ký hợp đồng mua bán. Đơn giá tạm tính theo diện tích thông thủy, đã gồm VAT:</p>
<table>
<thead><tr><th>Loại căn</th><th>Đơn giá hoàn thiện</th><th>Ví dụ (Hoàng Hiệp tự tính, tham khảo)</th></tr></thead>
<tbody>
<tr><td>Studio</td><td>Khoảng 10,1 triệu/m²</td><td>Căn 30 m² ≈ 303 triệu</td></tr>
<tr><td>1PN / 1PN+</td><td>Khoảng 9,5 triệu/m²</td><td>Căn 50 m² ≈ 475 triệu</td></tr>
<tr><td>2PN / 3PN</td><td>Khoảng 11 triệu/m²</td><td>Căn 65 m² ≈ 715 triệu</td></tr>
</tbody>
</table>
<p>Phần ví dụ chỉ nhân đơn giá với diện tích để anh chị hình dung, số chính xác theo phụ lục hợp đồng.</p>
<h2>Nên chọn bàn giao thô Symphony 5 hay gói hoàn thiện?</h2>
<p><strong>Giữ bàn giao thô</strong> hợp với người muốn tự thiết kế theo gu riêng, có đội thi công quen, hoặc muốn giãn chi phí nội thất tới gần ngày nhận căn. Bù lại, chủ căn tự lo xin phép thi công với ban quản lý, giám sát tiến độ và chịu rủi ro phát sinh.</p>
<p><strong>Đăng ký hoàn thiện liền tường</strong> hợp với người ở xa, mua để cho thuê và muốn nhận căn là đưa vào khai thác. Hiệp thấy khách mua studio để cho thuê thường chọn phương án này vì đồng bộ, đỡ mất thời gian sau ngày nhận căn dự kiến 30/06/2028.</p>
<p>Dù chọn cách nào, anh chị nên cộng chi phí hoàn thiện vào tổng vốn khi so với dự án bàn giao sẵn nội thất. Mức giá căn tham khảo xem bài <a href="/gia-symphony-5-sun-symphony-residence-bao-nhieu/">giá Symphony 5 bao nhiêu</a> – studio chỉ từ khoảng 2,5 tỷ theo giỏ hàng 11/2026.</p>
<!--hh-img:img/sun-symphony-5/sun-symphony-5-pc-07-tang-19-view-song-cau.jpg|Sau bàn giao thô Symphony 5 và hoàn thiện: căn hộ tầng 19 nhìn sông Hàn, cầu Thuận Phước (phối cảnh chủ đầu tư)-->
<h2>Tự hoàn thiện sau bàn giao thô Symphony 5: cần lưu ý gì?</h2>
<p>Nếu giữ bàn giao thô Symphony 5, anh chị nên chuẩn bị bản vẽ nội thất trước ngày nhận căn khoảng 2 – 3 tháng, chọn đơn vị thi công có kinh nghiệm làm căn hộ cao tầng và hỏi ban quản lý quy định giờ thi công, vận chuyển vật liệu. Với bàn giao thô Symphony 5, các đầu chờ điện, nước, internet đã có sẵn nên cần bố trí bếp, vệ sinh đúng vị trí đầu chờ để tránh đục phá. Điều hòa khách tự lắp, nên tính trước vị trí cục nóng ở logia.</p>
<p>Một mẹo nhỏ: so báo giá của đội thi công ngoài với đơn giá gói hoàn thiện của chủ đầu tư theo cùng diện tích thông thủy. Bàn giao thô Symphony 5 chỉ thật sự tiết kiệm khi chi phí tự làm thấp hơn rõ và anh chị có thời gian giám sát.</p>
<p>Ở các tòa S1, S2, S3 đã bàn giao, chủ đầu tư đã gửi thông báo nhận sổ, xem bài <a href="/so-hong-sun-symphony-residence/">sổ hồng Sun Symphony Residence</a>.</p>
<h2>Mốc nhận căn liên quan bàn giao thô Symphony 5</h2>
<ul>
<li><strong>Nhận căn sử dụng (Sun Early Key):</strong> dự kiến 30/06/2028, khi đã thanh toán tối thiểu 70%.</li>
<li><strong>Bàn giao chính thức</strong> theo tiến độ không vay: dự kiến 30/06/2030.</li>
</ul>
<p>Chi tiết các đợt tiền xem bài <a href="/tien-do-thanh-toan-symphony-5/">tiến độ thanh toán Symphony 5</a>. Tháp Symphony 5 cao 31 tầng với 1.228 căn, phần lớn là studio và 1PN+, nằm trong tổ hợp <a href="/du-an/sun-symphony-residence/">Sun Symphony Residence</a> ở bờ Đông sông Hàn; dự án cũng được <a href="https://cafeland.vn/du-an/sun-symphony-5-toa-can-ho-thuoc-sun-symphony-residence-da-nang-5444.html">CafeLand</a> giới thiệu.</p>
<p>Cần bảng tính tổng vốn gồm giá căn và chi phí hoàn thiện theo từng phương án, anh chị xem trang <a href="{$s5}">Symphony 5 – Sun Symphony Residence</a> hoặc liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: tài liệu tiêu chuẩn bàn giao và CSBH 02/S5 của chủ đầu tư (áp dụng từ 20/07/2026); giỏ hàng 11/2026. Đơn giá tham khảo, chính thức theo hợp đồng.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Bàn giao thô Symphony 5: hoàn thiện 9,5 – 11 triệu/m² (2026)',
			'desc'      => 'Bàn giao thô Symphony 5: mặt ngoài, logia, cửa chống cháy hoàn thiện, bên trong để thô. Gói hoàn thiện liền tường khoảng 9,5 – 11 triệu/m² đăng ký khi ký HĐMB.',
			'points'    => array(
				'Bàn giao thô Symphony 5: mặt ngoài, cửa nhôm kính, logia hoàn thiện; trần, sàn, tường bên trong để thô',
				'Có đầu chờ điện, nước, internet; điều hòa khách tự lắp',
				'Gói hoàn thiện liền tường: studio khoảng 10,1 triệu/m², 1PN/1PN+ 9,5 triệu/m², 2PN/3PN 11 triệu/m² (gồm VAT)',
				'Nhận căn sử dụng dự kiến 30/06/2028 (Sun Early Key, thanh toán tối thiểu 70%)',
			),
			'faq'       => array(
				array( 'Symphony 5 bàn giao thô hay hoàn thiện?', 'Mặc định bàn giao thô: mặt ngoài, cửa nhôm kính, logia, cửa chính hoàn thiện; trần, sàn, tường bên trong để thô. Người mua có thể đăng ký gói hoàn thiện liền tường khi ký HĐMB.' ),
				array( 'Gói hoàn thiện Symphony 5 giá bao nhiêu?', 'Tạm tính theo diện tích thông thủy, đã gồm VAT: khoảng 10,1 triệu/m² với studio, 9,5 triệu/m² với 1PN/1PN+, 11 triệu/m² với 2PN/3PN.' ),
				array( 'Khi nào nhận căn Symphony 5?', 'Dự kiến 30/06/2028 theo chính sách Sun Early Key khi đã thanh toán tối thiểu 70%; bàn giao chính thức theo tiến độ không vay dự kiến 30/06/2030.' ),
			),
		),
		'sources'  => array( 'https://cafeland.vn/du-an/sun-symphony-5-toa-can-ho-thuoc-sun-symphony-residence-da-nang-5444.html' ),
	);

	/* ---------------- 05/12 15:30 – Vay mua Symphony 5 ---------------- */
	$posts[] = array(
		'slug'     => 'vay-mua-symphony-5-ho-tro-lai-suat',
		'title'    => 'Vay mua Symphony 5: vay tối đa 70%, hỗ trợ lãi suất đến 30 tháng, lịch giải ngân từng bước',
		'excerpt'  => 'Vay mua Symphony 5 – Sun Symphony Residence theo CSBH 02/S5: ngân hàng cho vay tối đa 70% giá trị căn hộ, chủ đầu tư hỗ trợ lãi suất tối đa 30 tháng, ân hạn nợ gốc. Lịch giải ngân, so sánh với phương án không vay chiết khấu 5%.',
		'keyword'  => 'vay mua Symphony 5',
		'keywords_extra' => array( 'hỗ trợ lãi suất Symphony 5', 'Sun Symphony 5', 'Symphony 5 Đà Nẵng' ),
		'project'  => 'symphony-5-sun-symphony-residence',
		'schedule' => '2026-12-05 15:30',
		'category' => 'Kinh nghiệm mua nhà',
		'tags'     => array( 'Symphony 5', 'Vay mua nhà', 'Sun Symphony Residence' ),
		'image'    => 'plugin:img/sun-symphony-5/sun-symphony-5-pc-11-hoang-hon.jpg',
		'image_alt' => 'Vay mua Symphony 5 – tháp Symphony 5 bên sông Hàn lúc hoàng hôn (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p>Với căn studio chỉ từ khoảng 2,5 tỷ theo giỏ hàng 11/2026, nhiều khách tính phương án <strong>vay mua Symphony 5</strong> để chỉ bỏ vốn tự có khoảng 15% lúc đầu. Theo chính sách bán hàng 02/S5 của chủ đầu tư (áp dụng từ 20/07/2026), ngân hàng cho vay tối đa 70% giá trị căn hộ và chủ đầu tư hỗ trợ lãi suất tối đa 30 tháng. Bài này giải thích lịch giải ngân, điều kiện hỗ trợ và cách so với phương án không vay. Thông tin dự án xem tại trang <a href="{$s5}">Sun Symphony 5 Đà Nẵng</a>.</p>
<!--hh-featured-->
<h2>Điều kiện vay mua Symphony 5 theo CSBH 02/S5</h2>
<ul>
<li><strong>Hạn mức:</strong> vay tối đa 70% giá trị căn hộ (gồm VAT) tại ngân hàng do chủ đầu tư chỉ định.</li>
<li><strong>Hỗ trợ lãi suất:</strong> tối đa 30 tháng kể từ lần giải ngân đầu tiên, không muộn hơn 31/03/2029.</li>
<li><strong>Ân hạn nợ gốc</strong> trong thời gian được hỗ trợ lãi suất; miễn phí trả nợ trước hạn trong thời gian này.</li>
<li><strong>Sau thời gian hỗ trợ:</strong> lãi suất tính theo lãi cơ sở cộng biên độ của ngân hàng.</li>
</ul>
<h2>Lịch giải ngân khi vay mua Symphony 5</h2>
<table>
<thead><tr><th>Bước</th><th>Thời điểm</th><th>Tỷ lệ</th></tr></thead>
<tbody>
<tr><td>Vốn tự có</td><td>Ký hợp đồng thực hiện nguyện vọng và đợt 2</td><td>15%</td></tr>
<tr><td>Ngân hàng giải ngân</td><td>Trong 15 ngày sau ký HĐMB</td><td>Đến 70%</td></tr>
<tr><td>Vốn tự có</td><td>Ngày 130</td><td>10%</td></tr>
<tr><td>Vốn tự có</td><td>Khi bàn giao</td><td>5%</td></tr>
</tbody>
</table>
<p>Như vậy khi vay mua Symphony 5, phần lớn giá trị căn được thanh toán sớm bằng tiền ngân hàng, còn người mua chỉ cần chuẩn bị khoảng 15% lúc đầu và 10% sau khoảng 4 tháng.</p>
<!--hh-img:img/sun-symphony-5/sun-symphony-5-pc-01-tong-the-1.jpg|Vay mua Symphony 5 – toàn cảnh tổ hợp Sun Symphony Residence bên sông Hàn (phối cảnh chủ đầu tư)-->
<h2>Vay hay không vay: so sánh nhanh</h2>
<table>
<thead><tr><th>Tiêu chí</th><th>Vay ngân hàng</th><th>Không vay</th></tr></thead>
<tbody>
<tr><td>Vốn ban đầu</td><td>Khoảng 15%</td><td>Theo tiến độ 15 đợt</td></tr>
<tr><td>Ưu đãi</td><td>Hỗ trợ lãi suất tối đa 30 tháng, ân hạn gốc</td><td>Chiết khấu 5% trên giá chưa VAT &amp; KPBT, giãn tiến độ đến 50 tháng</td></tr>
<tr><td>Rủi ro</td><td>Lãi thả nổi sau thời gian hỗ trợ</td><td>Phải tự chuẩn bị tiền từng đợt</td></tr>
</tbody>
</table>
<p>Người có dòng tiền đều từ lương hoặc kinh doanh thường hợp vay; người có sẵn vốn nhưng muốn giữ tiền lâu hơn có thể chọn không vay để lấy chiết khấu 5%. Ngoài ra, thanh toán sớm hơn tiến độ bằng vốn tự có được hưởng lãi 8%/năm trên số tiền và số ngày trả trước. Lịch 15 đợt chi tiết xem bài <a href="/tien-do-thanh-toan-symphony-5/">tiến độ thanh toán Symphony 5</a>.</p>
<h2>Tính trước lãi sau thời gian hỗ trợ</h2>
<p>Điểm Hiệp luôn nhắc khách khi vay mua Symphony 5: hết thời gian hỗ trợ (chậm nhất 31/03/2029) là bắt đầu trả cả gốc và lãi theo lãi suất thả nổi. Anh chị nên hỏi ngân hàng biên độ cụ thể và tự tính khoản trả hàng tháng với mức lãi cao hơn hiện tại 1 – 2 điểm phần trăm để có dư địa. Mặt bằng lãi vay mua nhà các ngân hàng được báo chí cập nhật thường xuyên, ví dụ <a href="https://dantri.com.vn/bat-dong-san/thang-9-cac-ngan-hang-dang-cho-vay-mua-nha-lai-suat-bao-nhieu-20260903083127075.htm">Dân trí (9/2026)</a>.</p>
<p>Nếu dự định cho thuê sau ngày nhận căn dự kiến 30/06/2028 (Sun Early Key), có thể dùng tiền thuê để trả bớt khoản vay; nhưng không nên tính chắc chắn tiền thuê ngay từ tháng đầu.</p>
<!--hh-img:img/sun-symphony-5/sun-symphony-5-pc-08-dem-phao-hoa.jpg|Vay mua Symphony 5 để ở hoặc cho thuê – tháp bên sông Hàn đêm pháo hoa DIFF (phối cảnh chủ đầu tư)-->
<h2>Hồ sơ vay mua Symphony 5 cần chuẩn bị</h2>
<ol>
<li>Giấy tờ nhân thân: CCCD, tình trạng hôn nhân, thông tin cư trú.</li>
<li>Chứng minh thu nhập: hợp đồng lao động, sao kê lương hoặc giấy tờ kinh doanh.</li>
<li>Hợp đồng mua bán căn hộ và các chứng từ đã thanh toán phần vốn tự có.</li>
</ol>
<p>Pháp lý dự án cũng ảnh hưởng tới việc ngân hàng cho vay – xem bài <a href="/phap-ly-symphony-5-so-huu-50-nam/">pháp lý Symphony 5</a> (sở hữu 50 năm trên đất thương mại dịch vụ).</p>
<p>Cần bảng tính dòng tiền khi vay mua Symphony 5 cho đúng căn anh chị chọn, xem trang <a href="{$s5}">Symphony 5 – Sun Symphony Residence</a> hoặc liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: CSBH 02/S5 của chủ đầu tư (áp dụng từ 20/07/2026); giỏ hàng 11/2026. Chính sách có thể thay đổi theo thông báo của chủ đầu tư.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Vay mua Symphony 5: vay 70%, hỗ trợ lãi 30 tháng (2026)',
			'desc'      => 'Vay mua Symphony 5 theo CSBH 02/S5: vay tối đa 70% giá trị căn hộ, hỗ trợ lãi suất đến 30 tháng, ân hạn gốc; lịch giải ngân, so sánh với không vay.',
			'points'    => array(
				'Vay mua Symphony 5: ngân hàng cho vay tối đa 70% giá trị căn hộ (gồm VAT)',
				'Chủ đầu tư hỗ trợ lãi suất tối đa 30 tháng, không muộn hơn 31/03/2029; ân hạn nợ gốc',
				'Vốn tự có khoảng 15% lúc đầu, 10% ngày 130, 5% khi bàn giao',
				'Không vay: chiết khấu 5%, giãn tiến độ đến 50 tháng',
			),
			'faq'       => array(
				array( 'Vay mua Symphony 5 được tối đa bao nhiêu?', 'Theo CSBH 02/S5, ngân hàng do chủ đầu tư chỉ định cho vay tối đa 70% giá trị căn hộ (gồm VAT).' ),
				array( 'Symphony 5 hỗ trợ lãi suất bao lâu?', 'Tối đa 30 tháng kể từ lần giải ngân đầu, không muộn hơn 31/03/2029; trong thời gian này được ân hạn nợ gốc và miễn phí trả nợ trước hạn.' ),
				array( 'Không vay mua Symphony 5 có ưu đãi gì?', 'Chiết khấu 5% trên giá chưa VAT và kinh phí bảo trì, giãn tiến độ thanh toán đến 50 tháng; thanh toán sớm bằng vốn tự có được hưởng lãi 8%/năm.' ),
			),
		),
		'sources'  => array( 'https://dantri.com.vn/bat-dong-san/thang-9-cac-ngan-hang-dang-cho-vay-mua-nha-lai-suat-bao-nhieu-20260903083127075.htm' ),
	);

	return $posts;
}

/* ---------- 02/12/2026 15:30 – Tiến độ S-Light Tower 11/2026 (6 ảnh flycam anh Hiệp gửi) ---------- */
add_filter( 'hh_news_posts', 'hh_posts_tien_do_s_light_1126' );
function hh_posts_tien_do_s_light_1126( $posts ) {
	$sl = '<a href="/du-an/s-light-tower/">S-Light Tower</a>';
	$posts[] = array(
		'slug'     => 'tien-do-s-light-tower-11-2026',
		'title'    => 'Tiến độ S-Light Tower 11/2026: thi công phần hầm hai tháp, 2 cẩu tháp đã dựng bên sông Hòa Xuân (ảnh flycam)',
		'excerpt'  => 'Cập nhật tiến độ S-Light Tower tháng 11/2026 bằng 6 ảnh flycam thực tế: công trường đang thi công phần ngầm hai tháp với hệ giằng chống thép, 2 cẩu tháp đã dựng. Mốc nhận nhà sớm dự kiến 30/06/2028 theo chính sách bán hàng.',
		'keyword'  => 'tiến độ S-Light Tower',
		'keywords_extra' => array( 'S-Light Tower Hòa Xuân', 'công trường S-Light Tower', 'S-Light Tower khi nào bàn giao' ),
		'project'  => 's-light-tower',
		'schedule' => '2026-12-02 15:30',
		'category' => 'Tin dự án',
		'tags'     => array( 'S-Light Tower', 'Sun NeO City', 'Tiến độ dự án' ),
		'image'    => 'plugin:img/s-light-tower/s-light-tower-tien-do-11-2026-flycam-phan-ham-hai-thap.jpg',
		'image_alt' => 'Tiến độ S-Light Tower 11/2026 – flycam phần hầm hai tháp với hệ giằng chống thép và 2 cẩu tháp',
		'content'  => <<<HTML
<p><strong>Tiến độ S-Light Tower</strong> tháng 11/2026 được ghi lại qua 6 ảnh flycam thực tế: công trường cặp tháp căn hộ của Sun Property tại khu đô thị Sun NeO City (Hòa Xuân) đang thi công phần ngầm, hố đào hai tháp đã có hệ giằng chống thép và 2 cẩu tháp đã được dựng. Bài này tổng hợp những gì nhìn thấy trên công trường, các mốc tiếp theo và ý nghĩa với người mua căn hộ {$sl}.</p>
<!--hh-featured-->
<h2>Tiến độ S-Light Tower tháng 11/2026 có gì mới?</h2>
<ul>
<li><strong>Phần ngầm hai tháp:</strong> hai hố đào lớn tương ứng hai tháp đang được thi công, bên trong là hệ giằng chống bằng thép (màu xanh, đỏ) giữ vách hố đào – giai đoạn chuẩn bị đổ móng và sàn tầng hầm.</li>
<li><strong>Cẩu tháp:</strong> 2 cẩu tháp đã dựng giữa công trường, sẵn sàng phục vụ thi công từ tầng hầm lên phần thân.</li>
<li><strong>Mặt bằng thi công:</strong> khu tập kết vật tư, lán trại đã bố trí dọc bờ sông; tường rào bao quanh dự án.</li>
</ul>
<p>Theo tài liệu dự án, S-Light Tower gồm 2 tháp, 22 tầng nổi và 3 tầng hầm, nên phần ngầm là hạng mục tốn nhiều thời gian nhất trước khi công trình "lên cao". Mỗi mốc tiến độ S-Light Tower sau giai đoạn này sẽ dễ thấy hơn qua từng tầng đổ sàn.</p>
<!--hh-img:img/s-light-tower/s-light-tower-tien-do-11-2026-flycam-ven-song-han.jpg|Tiến độ S-Light Tower 11/2026 – hai hố đào sát bờ sông trong khu đô thị Sun NeO City (ảnh flycam thực tế)-->
<h2>Vị trí công trường nhìn từ trên cao</h2>
<p>Ảnh flycam cho thấy rõ lợi thế vị trí của {$sl}: dự án nằm sát bờ sông ở Hòa Xuân, nơi giao ba dòng sông Hàn – Cẩm Lệ – Đô Toả. Từ công trường nhìn được về bán đảo Sơn Trà, Ngũ Hành Sơn và phía xa là cầu Rồng, trung tâm Hải Châu.</p>
<!--hh-img:img/s-light-tower/s-light-tower-tien-do-11-2026-flycam-nhin-ve-trung-tam-hai-chau.jpg|Công trường S-Light Tower bên sông, phía xa là cầu Rồng và trung tâm Hải Châu (ảnh flycam 11/2026)-->
<!--hh-img:img/s-light-tower/s-light-tower-tien-do-11-2026-flycam-nhin-ve-ngu-hanh-son.jpg|Tiến độ S-Light Tower nhìn về hướng Ngũ Hành Sơn (ảnh flycam 11/2026)-->
<p>Xung quanh công trường là khu nhà phố, biệt thự đã có người ở của Hòa Xuân – nghĩa là hạ tầng đường, điện, nước khu vực đã sẵn, cư dân S-Light Tower sau này không phải chờ hạ tầng như ở các khu mới san lấp.</p>
<h2>Các mốc tiến độ S-Light Tower cần theo dõi</h2>
<table>
<thead><tr><th>Mốc</th><th>Nội dung</th></tr></thead>
<tbody>
<tr><td>6/2026</td><td>Sun Property ra mắt S-Light Tower</td></tr>
<tr><td>11/2026</td><td>Thi công phần ngầm hai tháp, 2 cẩu tháp đã dựng (ảnh flycam thực tế)</td></tr>
<tr><td>Tiếp theo</td><td>Hoàn thiện tầng hầm, thi công phần thân từ tầng 1 lên 22</td></tr>
<tr><td>30/06/2028 (dự kiến)</td><td>Nhận nhà sớm theo chương trình Sun Early Key khi thanh toán từ 70% (theo chính sách bán hàng 01/SL)</td></tr>
</tbody>
</table>
<p>Hiệp sẽ cập nhật tiến độ S-Light Tower theo từng tháng bằng ảnh thực tế trên <a href="/du-an/s-light-tower/">trang dự án S-Light Tower Đà Nẵng</a>, để anh chị đối chiếu công trường với lịch thanh toán của mình.</p>
<!--hh-img:img/s-light-tower/s-light-tower-tien-do-11-2026-flycam-toan-canh-khu-do-thi.jpg|Toàn cảnh công trường S-Light Tower giữa khu dân cư Hòa Xuân (ảnh flycam 11/2026)-->
<h2>Tiến độ S-Light Tower ảnh hưởng gì tới người mua?</h2>
<p>Với dự án đang xây phần ngầm, người mua thường được lợi ở hai điểm: giá và chính sách ở giai đoạn đầu còn tốt, đồng thời tiền thanh toán chia theo tiến độ xây dựng nên áp lực dòng tiền nhẹ hơn mua căn đã hoàn thiện. Đổi lại, anh chị cần theo dõi tiến độ S-Light Tower định kỳ để chắc dự án đi đúng kế hoạch trước mỗi đợt đóng tiền.</p>
<ul>
<li><strong>Giá tham khảo:</strong> xem bài <a href="/gia-s-light-tower-bao-nhieu/">giá S-Light Tower bao nhiêu</a> – đơn giá và căn thấp nhất theo bảng hàng gần nhất.</li>
<li><strong>Loại căn:</strong> từ studio 33,3 m² đến căn 95,1 m², xem <a href="/mat-bang-s-light-tower-loai-can-dien-tich/">mặt bằng S-Light Tower</a>.</li>
<li><strong>Có nên mua:</strong> phân tích ưu nhược điểm trong bài <a href="/co-nen-mua-s-light-tower/">có nên mua S-Light Tower</a>.</li>
</ul>
<!--hh-img:img/s-light-tower/s-light-tower-tien-do-11-2026-flycam-song-han-son-tra.jpg|Tiến độ S-Light Tower 11/2026 – công trường bên sông, nhìn về bán đảo Sơn Trà (ảnh flycam thực tế)-->
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Ảnh flycam tháng 11 cho thấy công trường S-Light Tower đang làm thật, đủ cả hai hố đào và cẩu tháp – yếu tố khách hỏi Hiệp nhiều nhất trước khi xuống tiền. Khách mua để ở nên chọn tầng trung trở lên phía sông; khách mua cho thuê nên ưu tiên studio, 1PN+ vì vốn thấp, dễ cho thuê khi khu Sun NeO City đông dân hơn. Thông tin ra mắt dự án có thể xem thêm trên <a href="https://cafef.vn/sun-property-ra-mat-s-light-tower-tam-diem-vuong-khi-trung-tam-nam-da-nang-188260622082242751.chn">CafeF</a>.</p>
<p>Nhận ảnh tiến độ S-Light Tower mới nhất, bảng hàng và chính sách tháng 12: <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: ảnh flycam công trường tháng 11/2026; quy mô, mốc nhận nhà theo tài liệu và chính sách bán hàng của chủ đầu tư. Mô tả tiến độ dựa trên những gì thấy trong ảnh, không phải báo cáo chính thức của chủ đầu tư.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Tiến độ S-Light Tower 11/2026: thi công phần hầm 2 tháp',
			'desc'      => 'Tiến độ S-Light Tower 11/2026 qua 6 ảnh flycam: thi công phần ngầm hai tháp, hệ giằng chống thép, 2 cẩu tháp đã dựng; nhận nhà sớm dự kiến 30/06/2028.',
			'points'    => array(
				'Tiến độ S-Light Tower 11/2026: đang thi công phần ngầm hai tháp, hố đào có hệ giằng chống thép',
				'2 cẩu tháp đã dựng trên công trường bên sông, Sun NeO City Hòa Xuân',
				'Quy mô 2 tháp, 22 tầng nổi, 3 tầng hầm, gần 800 căn',
				'Nhận nhà sớm dự kiến 30/06/2028 theo Sun Early Key (thanh toán từ 70%)',
			),
			'faq'       => array(
				array( 'Tiến độ S-Light Tower tháng 11/2026 đến đâu?', 'Theo ảnh flycam tháng 11/2026, công trường đang thi công phần ngầm hai tháp, hố đào đã có hệ giằng chống thép và 2 cẩu tháp đã được dựng.' ),
				array( 'S-Light Tower khi nào bàn giao?', 'Theo chính sách bán hàng 01/SL, khách thanh toán từ 70% có thể nhận nhà sớm dự kiến 30/06/2028 (Sun Early Key); bàn giao chính thức theo hợp đồng từng căn.' ),
				array( 'S-Light Tower có bao nhiêu tầng hầm?', 'S-Light Tower gồm 2 tháp, 22 tầng nổi và 3 tầng hầm, gần 800 căn hộ.' ),
				array( 'Xem tiến độ S-Light Tower ở đâu?', 'Hoàng Hiệp cập nhật ảnh tiến độ S-Light Tower hằng tháng trên trang dự án tại hiephoangmt.com/du-an/s-light-tower/.' ),
			),
		),
		'sources'  => array( 'https://cafef.vn/sun-property-ra-mat-s-light-tower-tam-diem-vuong-khi-trung-tam-nam-da-nang-188260622082242751.chn' ),
	);
	return $posts;
}

/**
 * Loạt bài penthouse theo từng dự án (anh Hiệp 07/12/2026: "Thêm các bài về penhouse các dự án").
 * Chỉ dùng số liệu đã có trong dữ liệu dự án / bản vẽ chủ đầu tư; giá penthouse: liên hệ.
 */
add_filter( 'hh_news_posts', 'hh_posts_penthouse_du_an' );
function hh_posts_penthouse_du_an( $posts ) {
	$tong = '/penthouse-da-nang-du-an-va-gia/';
	$neo  = '/penthouse-spana-cora-s-light-sun-neo-city/';

	/* ---------------- 07/12 14:00 – Penthouse The Filmore ---------------- */
	$fm = '/du-an/the-filmore-da-nang/';
	$posts[] = array(
		'slug'     => 'penthouse-the-filmore-da-nang',
		'title'    => 'Penthouse The Filmore Đà Nẵng: 4 căn thông tầng 218,8 – 269,1 m² tầng 21 – 24 nhìn sông Hàn',
		'excerpt'  => 'Penthouse The Filmore Đà Nẵng chỉ có 4 căn thông tầng trên tầng 21 – 24, diện tích tim tường 218,8 – 269,1 m², nhìn sông Hàn, cầu Rồng và biển. Bố trí hai tầng, số phòng ngủ, tiêu chuẩn bàn giao và cách xem căn.',
		'keyword'  => 'penthouse The Filmore Đà Nẵng',
		'keywords_extra' => array( 'penthouse ven sông Hàn', 'căn hộ thông tầng Bạch Đằng', 'The Filmore Đà Nẵng' ),
		'project'  => 'the-filmore-da-nang',
		'schedule' => '2026-12-07 14:00',
		'category' => 'Tin dự án',
		'tags'     => array( 'The Filmore', 'Penthouse', 'Sông Hàn' ),
		'image'    => 'plugin:img/the-filmore/the-filmore-mat-dung-view-song-han.jpg',
		'image_alt' => 'Penthouse The Filmore Đà Nẵng – tòa 25 tầng mặt tiền Bạch Đằng nhìn sông Hàn (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p><strong>Penthouse The Filmore Đà Nẵng</strong> là nhóm căn hiếm nhất của tòa căn hộ 25 tầng mặt tiền Bạch Đằng: cả tòa 206 căn chỉ có 4 căn penthouse thông tầng, nằm trên tầng 21 – 24, diện tích tim tường 218,8 – 269,1 m² (thông thủy 206,4 – 254 m²). Bài này tổng hợp bố trí từng loại, hướng nhìn và những điểm cần xem trước khi hỏi giá, dựa trên mặt bằng chủ đầu tư. Thông tin chung của tòa xem tại trang <a href="{$fm}">dự án The Filmore Đà Nẵng</a>.</p>
<!--hh-featured-->
<h2>Penthouse The Filmore Đà Nẵng có mấy loại?</h2>
<p>Theo mặt bằng tầng 21 – 24 của chủ đầu tư, penthouse The Filmore Đà Nẵng chia hai loại, mỗi loại có 2 căn, đều là căn thông tầng có cầu thang riêng trong căn:</p>
<table>
<thead><tr><th>Loại</th><th>Tầng</th><th>Tim tường</th><th>Thông thủy</th><th>Phòng ngủ</th></tr></thead>
<tbody>
<tr><td>Penthouse lớn</td><td>21 – 22</td><td>269,1 m²</td><td>254 m²</td><td>4 (1 master tầng dưới + 3 tầng trên) và phòng làm việc</td></tr>
<tr><td>Penthouse nhỏ</td><td>23 – 24</td><td>218,8 m²</td><td>206,4 m²</td><td>4 (1 master tầng dưới + 3 tầng trên)</td></tr>
</tbody>
</table>
<p>Số căn trên mỗi tầng do chủ đầu tư công bố trong bộ mặt bằng; con số chính thức theo hợp đồng mua bán từng căn.</p>
<!--hh-img:img/the-filmore/the-filmore-layout-penthouse-ph1.jpg|Mặt bằng penthouse The Filmore Đà Nẵng loại lớn tầng 21 – 22: 269,1 m² tim tường, 254 m² thông thủy (bản vẽ chủ đầu tư)-->
<h2>Bố trí hai tầng trong căn</h2>
<p><strong>Loại lớn (tầng 21 – 22):</strong> tầng dưới là phòng khách liền bếp đảo và bàn ăn khoảng 8 chỗ, ban công góc, phòng ngủ master có phòng tắm bồn và một phòng làm việc riêng. Tầng trên có phòng junior master, hai phòng ngủ, hai phòng tắm và ban công; phía phòng khách để trống thông tầng nên trần phòng khách cao gấp đôi.</p>
<p><strong>Loại nhỏ (tầng 23 – 24):</strong> tầng dưới gồm phòng khách, bếp – ăn và phòng master; tầng trên có junior master và hai phòng ngủ. Cách chia này hợp gia đình nhiều thế hệ: ông bà ở tầng dưới, con cháu ở tầng trên, vẫn chung không gian sinh hoạt.</p>
<!--hh-img:img/the-filmore/the-filmore-layout-penthouse-ph2.jpg|Penthouse The Filmore Đà Nẵng loại tầng 23 – 24: 218,8 m² tim tường, phòng khách thông tầng (bản vẽ chủ đầu tư)-->
<h2>Hướng nhìn và vị trí</h2>
<p>Tòa The Filmore nằm ở góc Bạch Đằng – Bình Minh 5, phường Hải Châu, trực diện sông Hàn, gần phố đi bộ Bạch Đằng. Từ tầng 21 trở lên, penthouse The Filmore Đà Nẵng nhìn bao quát sông Hàn, cầu Rồng và hướng biển Mỹ Khê – đây là lợi thế khó có ở dự án mới ven sông vì quỹ đất mặt sông gần như không còn.</p>
<p>Tòa có tổng thầu Delta, quản lý vận hành CBRE, đã hoàn thiện và có thể nhận nhà ở ngay, sổ hồng sở hữu lâu dài theo dữ liệu dự án. Tổng quan dự án cũng được <a href="https://cafeland.vn/du-an/can-ho-the-filmore-da-nang-3101.html">CafeLand</a> giới thiệu.</p>
<h2>Tiện ích và bàn giao</h2>
<ul>
<li>Hồ bơi vô cực trên tầng thượng, khu Sky Lounge, phòng gym (hệ tiện ích Wellness by Well-tech).</li>
<li>Kính Low-E kịch trần giúp mở tầm nhìn sông.</li>
<li>Penthouse bàn giao hoàn thiện cơ bản theo bảng vật liệu riêng của chủ đầu tư; Hiệp gửi bảng chi tiết từng hạng mục khi anh chị cần.</li>
</ul>
<!--hh-img:img/the-filmore/the-filmore-ho-boi-vo-cuc-rooftop.jpg|Hồ bơi vô cực tầng thượng – tiện ích ngay trên penthouse The Filmore Đà Nẵng (ảnh chủ đầu tư)-->
<h2>Giá penthouse The Filmore Đà Nẵng</h2>
<p>Theo giỏ hàng tháng 12/2026, penthouse tầng 23 – 24 (218,8 m² tim tường, 206,4 m² thông thủy) có giá tham khảo khoảng 43,7 tỷ cho khách Việt và khoảng 45,9 tỷ cho khách nước ngoài (chưa VAT), đơn giá khoảng 200 triệu/m². Căn 2PN chỉ từ khoảng 9,89 tỷ (chưa VAT). Chính sách hiện hành: chiết khấu 6% khi thanh toán nhanh, hỗ trợ lãi suất 8 tháng khi vay VPBank, miễn phí quản lý 1 năm, đặt cọc 100 triệu/căn. Giá penthouse The Filmore Đà Nẵng từng căn: liên hệ.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Với 4 căn, penthouse The Filmore Đà Nẵng phù hợp người mua để ở lâu dài hoặc giữ tài sản ven sông Hàn hơn là lướt sóng. Khi khách nhờ Hiệp xem căn, hai điểm Hiệp luôn so trước là khoảng thông tầng (lấy sáng phòng khách) và vị trí ban công so với hướng cầu Rồng – hai căn cùng diện tích có thể khác nhau nhiều về tầm nhìn.</p>
<p>Muốn so với penthouse các dự án khác, anh chị đọc bài <a href="{$tong}">penthouse Đà Nẵng: dự án và giá</a>. Đặt lịch xem căn thực tế: <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: mặt bằng tầng 21 – 24 và chính sách bán hàng 11/2026 của chủ đầu tư; dữ liệu dự án The Filmore Đà Nẵng. Giá tham khảo, giá chính thức theo chủ đầu tư.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Penthouse The Filmore Đà Nẵng: 4 căn 218 – 269 m²',
			'desc'      => 'Penthouse The Filmore Đà Nẵng: 4 căn thông tầng tầng 21 – 24, 218,8 – 269,1 m², 4 phòng ngủ, nhìn sông Hàn – cầu Rồng. Bố trí, bàn giao, chính sách.',
			'points'    => array(
				'Penthouse The Filmore Đà Nẵng chỉ có 4 căn thông tầng trên tầng 21 – 24',
				'Diện tích tim tường 218,8 – 269,1 m², thông thủy 206,4 – 254 m², 4 phòng ngủ',
				'Nhìn sông Hàn, cầu Rồng và hướng biển; tòa đã hoàn thiện, sổ hồng lâu dài',
				'Chính sách: chiết khấu 6% thanh toán nhanh, hỗ trợ lãi 8 tháng khi vay; giá penthouse liên hệ',
			),
			'faq'       => array(
				array( 'Penthouse The Filmore Đà Nẵng có bao nhiêu căn?', 'Penthouse The Filmore Đà Nẵng có 4 căn thông tầng: 2 căn loại lớn tầng 21 – 22 (269,1 m²) và 2 căn loại tầng 23 – 24 (218,8 m²).' ),
				array( 'Penthouse The Filmore Đà Nẵng có mấy phòng ngủ?', 'Cả hai loại đều có 4 phòng ngủ: master ở tầng dưới, junior master và 2 phòng ngủ ở tầng trên; loại lớn có thêm phòng làm việc.' ),
				array( 'Giá penthouse The Filmore Đà Nẵng bao nhiêu?', 'Chủ đầu tư không công bố giá penthouse công khai. Liên hệ Hoàng Hiệp 0904 567 009 để nhận giá từng căn và chính sách hiện hành.' ),
				array( 'Penthouse The Filmore Đà Nẵng nhận nhà được chưa?', 'Tòa The Filmore đã hoàn thiện, có thể nhận nhà ở ngay theo dữ liệu dự án; sổ hồng sở hữu lâu dài.' ),
			),
		),
		'sources'  => array( 'https://cafeland.vn/du-an/can-ho-the-filmore-da-nang-3101.html', 'https://www.filmoredanang.vn/' ),
	);

	/* ---------------- 08/12 09:30 – Penthouse Nobu Residences ---------------- */
	$nb = '/du-an/nobu-da-nang/';
	$posts[] = array(
		'slug'     => 'penthouse-nobu-residences-da-nang',
		'title'    => 'Penthouse Nobu Residences Đà Nẵng: 2 căn khoảng 372 m² tầng 41 và 6 Sky Villa hồ bơi riêng',
		'excerpt'  => 'Penthouse Nobu Residences Đà Nẵng chỉ có 2 căn khoảng 372 m² trên tầng 41, ngay dưới nhà hàng Nobu; bên dưới là 6 căn Sky Villa có hồ bơi riêng 254 – 288 m². Vị trí trong tháp 43 tầng, tầm nhìn biển Mỹ Khê, đơn giá tham khảo và pháp lý cần hỏi.',
		'keyword'  => 'penthouse Nobu Residences Đà Nẵng',
		'keywords_extra' => array( 'Sky Villa Nobu Đà Nẵng', 'căn hộ hàng hiệu ven biển Mỹ Khê', 'Nobu Đà Nẵng' ),
		'project'  => 'nobu-da-nang',
		'schedule' => '2026-12-08 09:30',
		'rev'      => 2, // 08/12: thời hạn đến 31/12/2060.
		'category' => 'Tin dự án',
		'tags'     => array( 'Nobu Đà Nẵng', 'Penthouse', 'Căn hộ hàng hiệu' ),
		'image'    => 'plugin:img/nobu-da-nang/nobu-da-nang-phoi-canh-thap-ven-bien-my-khe.jpg',
		'image_alt' => 'Penthouse Nobu Residences Đà Nẵng – tháp 43 tầng ven biển Mỹ Khê (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p><strong>Penthouse Nobu Residences Đà Nẵng</strong> là hai căn ở vị trí cao nhất dành cho cư dân trong tháp 43 tầng góc Võ Văn Kiệt – Võ Nguyên Giáp: mỗi căn khoảng 372 m², nằm trên tầng 41, ngay dưới nhà hàng Nobu. Ngay bên dưới là 6 căn Sky Villa có hồ bơi riêng. Bài này gom lại những gì đã được công bố về dòng căn đỉnh tháp, để anh chị biết cần hỏi gì trước khi xem chi tiết trên trang <a href="{$nb}">dự án Nobu Residences Đà Nẵng</a>.</p>
<!--hh-featured-->
<h2>Penthouse Nobu Residences Đà Nẵng nằm ở đâu trong tháp?</h2>
<p>Theo sơ đồ phân bổ chức năng 43 tầng của chủ đầu tư, tòa tháp chia thành các khối rõ ràng:</p>
<table>
<thead><tr><th>Tầng</th><th>Chức năng</th></tr></thead>
<tbody>
<tr><td>42 – 43</td><td>Nhà hàng Nobu, bar trên không</td></tr>
<tr><td>41</td><td>Penthouse (2 căn)</td></tr>
<tr><td>38 – 40</td><td>Sky Villa có hồ bơi riêng (6 căn)</td></tr>
<tr><td>19 – 36</td><td>Căn hộ thương hiệu Nobu</td></tr>
<tr><td>18</td><td>Tầng tiện ích, hồ bơi vô cực nước ấm</td></tr>
<tr><td>7 – 16</td><td>Khách sạn Nobu</td></tr>
<tr><td>1 – 6</td><td>Khối đế dịch vụ</td></tr>
</tbody>
</table>
<p>Tầng 17 và 37 là tầng lánh nạn. Nghĩa là penthouse Nobu Residences Đà Nẵng tách hẳn khỏi khối khách sạn bên dưới, chỉ chung tầng trên với khu nhà hàng.</p>
<!--hh-img:img/nobu-da-nang/nobu-da-nang-phan-bo-chuc-nang-tang.jpg|Sơ đồ 43 tầng: penthouse Nobu Residences Đà Nẵng ở tầng 41, Sky Villa tầng 38 – 40 (tài liệu chủ đầu tư)-->
<h2>Diện tích penthouse và Sky Villa</h2>
<table>
<thead><tr><th>Dòng căn</th><th>Số căn</th><th>Diện tích tham khảo</th><th>Giá</th></tr></thead>
<tbody>
<tr><td>Penthouse</td><td>2</td><td>Khoảng 372 m²</td><td>Liên hệ</td></tr>
<tr><td>Sky Villa hồ bơi riêng</td><td>6</td><td>Khoảng 254 – 288 m²</td><td>Liên hệ</td></tr>
</tbody>
</table>
<p>Lưu ý: một số nguồn ghi diện tích penthouse khoảng 358,5 – 424 m². Con số chính xác của từng căn theo bản vẽ và hợp đồng chủ đầu tư; Hiệp sẽ gửi khi anh chị cần đối chiếu.</p>
<!--hh-img:img/nobu-da-nang/nobu-da-nang-sky-villa-ho-boi-rieng.jpg|Sky Villa có hồ bơi riêng ngay dưới penthouse Nobu Residences Đà Nẵng (phối cảnh chủ đầu tư)-->
<h2>Thương hiệu và thiết kế</h2>
<p>Nobu Đà Nẵng do VCRE (Viet Capital Real Estate) phát triển theo giấy phép thương hiệu của Nobu Hospitality – thương hiệu của Robert De Niro, đầu bếp Nobu Matsuhisa và Meir Teper. Đây là dự án Nobu Residences đầu tiên tại Đông Nam Á. Kiến trúc lấy cảm hứng quạt giấy Nhật Bản (Sensu), nội thất phong cách Japandi; Newtecons thi công.</p>
<p>Với penthouse Nobu Residences Đà Nẵng, cái người mua trả thêm không chỉ là mét vuông mà là dịch vụ vận hành theo tiêu chuẩn Nobu, nhà hàng Nobu ngay tầng trên và tầm nhìn biển Mỹ Khê – bán đảo Sơn Trà từ gần đỉnh tòa tháp cao khoảng 186 m. Thông tin tổng quan dự án cũng được <a href="https://cafeland.vn/du-an/to-hop-can-ho-khach-san-nobu-residences-da-nang-4356.html">CafeLand</a> giới thiệu.</p>
<h2>Giá penthouse Nobu Residences Đà Nẵng</h2>
<p>Chủ đầu tư chưa công bố giá penthouse công khai. Mặt bằng đơn giá căn hộ tham khảo khoảng 145 – 205 triệu/m² tùy tầng và hướng (một số nguồn ghi 150 – 250 triệu/m²); căn 1PN tham khảo khoảng 6,63 – 9,06 tỷ. Giá penthouse Nobu Residences Đà Nẵng: liên hệ để nhận theo từng căn. Bảng tổng hợp các loại căn xem bài <a href="/gia-nobu-residences-da-nang-bao-nhieu/">giá Nobu Residences Đà Nẵng</a>.</p>
<h2>Pháp lý và tiến độ cần hỏi kỹ</h2>
<ul>
<li><strong>Thời hạn sở hữu:</strong> đất thương mại dịch vụ, thời hạn đến 31/12/2060 – sở hữu có thời hạn, không phải lâu dài.</li>
<li><strong>Tiến độ:</strong> khởi công quý 2/2024; tháng 5/2026 đổ bê tông sàn tầng 8; dự kiến hoàn thiện, bàn giao năm 2027.</li>
<li><strong>Cho thuê:</strong> căn hộ có thể tham gia chương trình cho thuê do Nobu Hospitality vận hành; điều kiện cụ thể theo hợp đồng.</li>
</ul>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Khách hỏi Hiệp nên chọn penthouse hay Sky Villa, Hiệp thường hỏi lại một câu: anh chị cần hồ bơi riêng hay cần căn lớn nhất? Sky Villa nhỏ hơn khoảng 84 – 118 m² nhưng có hồ bơi riêng; penthouse Nobu Residences Đà Nẵng rộng hơn và chỉ có 2 căn. So với penthouse các dự án ven sông, xem bài <a href="{$tong}">penthouse Đà Nẵng: dự án và giá</a>.</p>
<p>Nhận bản vẽ, chính sách và lịch xem nhà mẫu: <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: sơ đồ phân bổ chức năng tầng và tài liệu dự án Nobu Residences Đà Nẵng; CafeLand. Diện tích, giá tham khảo – số chính thức theo chủ đầu tư.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Penthouse Nobu Residences Đà Nẵng: 2 căn 372 m² tầng 41',
			'desc'      => 'Penthouse Nobu Residences Đà Nẵng: 2 căn khoảng 372 m² tầng 41 dưới nhà hàng Nobu, 6 Sky Villa hồ bơi riêng 254 – 288 m², view biển Mỹ Khê.',
			'points'    => array(
				'Penthouse Nobu Residences Đà Nẵng: 2 căn khoảng 372 m² trên tầng 41',
				'Tầng 38 – 40 có 6 Sky Villa hồ bơi riêng khoảng 254 – 288 m²',
				'Đơn giá căn hộ tham khảo 145 – 205 triệu/m²; giá penthouse liên hệ',
				'Khởi công quý 2/2024, dự kiến bàn giao năm 2027; đất thương mại dịch vụ, thời hạn đến 31/12/2060',
			),
			'faq'       => array(
				array( 'Penthouse Nobu Residences Đà Nẵng có bao nhiêu căn?', 'Có 2 căn penthouse khoảng 372 m² trên tầng 41; bên dưới tầng 38 – 40 có 6 căn Sky Villa có hồ bơi riêng.' ),
				array( 'Penthouse Nobu Residences Đà Nẵng ở tầng mấy?', 'Theo sơ đồ chức năng của chủ đầu tư, penthouse ở tầng 41, ngay dưới nhà hàng Nobu và bar trên không ở tầng trên cùng.' ),
				array( 'Giá penthouse Nobu Residences Đà Nẵng bao nhiêu?', 'Chủ đầu tư chưa công bố công khai. Đơn giá căn hộ tham khảo khoảng 145 – 205 triệu/m²; liên hệ Hoàng Hiệp 0904 567 009 để nhận giá từng căn.' ),
				array( 'Khi nào penthouse Nobu Residences Đà Nẵng bàn giao?', 'Dự án khởi công quý 2/2024, dự kiến hoàn thiện và bàn giao trong năm 2027 theo kế hoạch chủ đầu tư.' ),
			),
		),
		'sources'  => array( 'https://cafeland.vn/du-an/to-hop-can-ho-khach-san-nobu-residences-da-nang-4356.html', 'https://newtecons.vn/newtecons-va-vcre-hop-tac-chien-luoc-kien-tao-sieu-pham-nobu-da-nang/' ),
	);

	/* ---------------- 08/12 14:00 – Penthouse Sun Ponte Residence ---------------- */
	$sp = '/du-an/sun-ponte-residence/';
	$posts[] = array(
		'slug'     => 'penthouse-sun-ponte-residence',
		'title'    => 'Penthouse Sun Ponte Residence: 7 căn tầng 25 – 26 trần cao 7 m, mặt tiền sông Hàn giữa cầu Rồng và cầu Trần Thị Lý',
		'excerpt'  => 'Penthouse Sun Ponte Residence chỉ có 7 căn trên tầng 25 – 26 của tòa tháp 26 tầng Sun Group, chiều cao tầng 7 m, nhìn trực diện sông Hàn. Vị trí trong tháp, hướng nhìn, tiến độ bàn giao và mức giá căn hộ tham khảo để so sánh.',
		'keyword'  => 'penthouse Sun Ponte Residence',
		'keywords_extra' => array( 'Sun Ponte Residence Đà Nẵng', 'penthouse Sun Group Đà Nẵng', 'căn hộ Trần Hưng Đạo' ),
		'project'  => 'sun-ponte-residence',
		'schedule' => '2026-12-08 14:00',
		'category' => 'Tin dự án',
		'tags'     => array( 'Sun Ponte Residence', 'Penthouse', 'Sun Group' ),
		'image'    => 'plugin:img/sun-ponte/sun-ponte-nhin-tu-song-han.jpg',
		'image_alt' => 'Penthouse Sun Ponte Residence – tòa tháp 26 tầng nhìn từ sông Hàn (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p><strong>Penthouse Sun Ponte Residence</strong> là dòng căn trên cùng của tòa tháp 26 tầng Sun Group trên đường Trần Hưng Đạo: cả tòa 495 căn hộ chỉ có 7 penthouse, đặt ở tầng 25 – 26, nơi chiều cao tầng lên tới 7 m theo sơ đồ của chủ đầu tư. Tòa nằm giữa cầu Rồng và cầu Trần Thị Lý, mặt trước nhìn trực diện sông Hàn. Thông tin đầy đủ của dự án xem tại trang <a href="{$sp}">Sun Ponte Residence</a>.</p>
<!--hh-featured-->
<h2>Penthouse Sun Ponte Residence nằm ở tầng nào?</h2>
<p>Theo sơ đồ chiều cao tầng của chủ đầu tư, tòa The Ponte gồm hai khối, nối với nhau ở các tầng cao:</p>
<table>
<thead><tr><th>Tầng</th><th>Công năng</th><th>Chiều cao tầng</th></tr></thead>
<tbody>
<tr><td>25 – 26</td><td>Penthouse</td><td>7 m</td></tr>
<tr><td>19 – 24</td><td>Tầng connection nối hai khối</td><td>3,5 – 3,8 m</td></tr>
<tr><td>18</td><td>Tầng loft</td><td>5 m</td></tr>
<tr><td>3A – 17</td><td>Căn hộ điển hình</td><td>3,5 m</td></tr>
<tr><td>3</td><td>Tiện ích: bể bơi ngoài trời, gym, yoga, xông hơi, kids club</td><td>5 m</td></tr>
<tr><td>1 – 2</td><td>Shophouse (26 căn)</td><td>7 m và 4,5 m</td></tr>
</tbody>
</table>
<p>Chiều cao tầng 7 m – gấp đôi tầng căn hộ thường – là khác biệt lớn nhất của penthouse Sun Ponte Residence: không gian sống thoáng và khác hẳn các tầng căn hộ bên dưới. Bố trí từng căn theo bản vẽ chủ đầu tư.</p>
<!--hh-img:img/sun-ponte/sun-ponte-chieu-cao-tang.jpg|Sơ đồ chiều cao tầng: penthouse Sun Ponte Residence ở tầng 25 – 26, cao 7 m (tài liệu chủ đầu tư)-->
<h2>Hướng nhìn từ tầng 25 – 26</h2>
<p>Mặt trước tòa tháp nhìn trực diện sông Hàn; đầu hồi một bên nhìn sông Hàn – cầu Trần Thị Lý, bên kia nhìn sông Hàn – cầu Rồng; mặt sau nhìn về biển Mỹ Khê và thành phố. Ở tầng 25 – 26, penthouse Sun Ponte Residence là một trong số ít căn trong tòa nhìn được cả sông lẫn biển. Từ dự án đi cầu Rồng khoảng 1 phút, biển Mỹ Khê 3 – 5 phút, sân bay khoảng 10 phút.</p>
<!--hh-img:img/sun-ponte/sun-ponte-toan-canh-cau-rong.jpg|Toàn cảnh cầu Rồng và sông Hàn – hướng nhìn của penthouse Sun Ponte Residence (ảnh chủ đầu tư)-->
<h2>Tiến độ và pháp lý</h2>
<ul>
<li>Khởi công quý 1/2024; tháng 3/2026 bắt đầu bàn giao căn hộ phân khu The Ponte, dự kiến hoàn tất quý 3/2026.</li>
<li>Ảnh flycam tháng 11/2026: tòa tháp đã hoàn thiện mặt ngoài, dãy nhà phố – biệt thự The Rio ven sông đang hoàn thiện.</li>
<li>Căn hộ sở hữu lâu dài theo dữ liệu dự án.</li>
</ul>
<p>Hai năm thi công của dự án từng được <a href="https://vnexpress.net/to-hop-sun-ponte-residence-mat-song-han-sau-2-nam-thi-cong-5078528.html">VnExpress</a> ghi lại bằng ảnh. Với người mua penthouse Sun Ponte Residence, việc tòa đã gần xong giúp xem được tầm nhìn thật thay vì chỉ nhìn phối cảnh.</p>
<!--hh-img:img/sun-ponte/sun-ponte-thuc-te-11-2026-flycam-cau-rong.jpg|Ảnh flycam thực tế 11/2026: tòa Sun Ponte hoàn thiện mặt ngoài bên cầu Rồng-->
<h2>Giá penthouse Sun Ponte Residence</h2>
<p>Chủ đầu tư chưa công bố giá penthouse công khai. Để tham chiếu, bảng giá căn hộ tầng 8 có đơn giá khoảng 64 – 96 triệu/m² tùy hướng: trực diện sông Hàn 86 – 96 triệu/m², hướng cầu Rồng khoảng 82 triệu/m², hướng cầu Trần Thị Lý 66 – 74 triệu/m², hướng biển – thành phố 64 – 72 triệu/m². Penthouse ở tầng cao và có chiều cao tầng lớn thường có đơn giá riêng. Giá penthouse Sun Ponte Residence từng căn: liên hệ.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>7 căn trên 495 căn hộ là tỷ lệ rất nhỏ, nên Hiệp khuyên anh chị quan tâm penthouse Sun Ponte Residence nên xem căn trực tiếp ở tầng 25 – 26 trước khi chọn hướng: căn nhìn cầu Rồng có pháo hoa dịp lễ hội, căn hướng biển đón gió và bình minh. Anh chị muốn khai thác cho thuê có thể tham khảo bài <a href="/thue-can-ho-sun-ponte-residence/">giá thuê căn hộ Sun Ponte Residence</a>; muốn so với penthouse dự án khác thì đọc bài <a href="{$tong}">penthouse Đà Nẵng: dự án và giá</a> hoặc <a href="{$neo}">penthouse Spana, Cora, S-Light</a>.</p>
<p>Đặt lịch xem penthouse: <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: sơ đồ chiều cao tầng, mặt bằng và bảng giá tầng 8 của chủ đầu tư; VnExpress; ảnh flycam 11/2026. Giá tham khảo, giá chính thức theo chủ đầu tư.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Penthouse Sun Ponte Residence: 7 căn tầng 25 – 26',
			'desc'      => 'Penthouse Sun Ponte Residence: 7 căn trên tầng 25 – 26, chiều cao tầng 7 m, nhìn sông Hàn giữa cầu Rồng và cầu Trần Thị Lý. Tiến độ, hướng, giá tham khảo.',
			'points'    => array(
				'Penthouse Sun Ponte Residence: 7 căn trên tầng 25 – 26 của tòa tháp 26 tầng',
				'Chiều cao tầng penthouse 7 m theo sơ đồ chủ đầu tư',
				'Mặt trước nhìn sông Hàn, đầu hồi nhìn cầu Rồng và cầu Trần Thị Lý, mặt sau hướng biển',
				'Bàn giao căn hộ từ 3/2026; đơn giá căn hộ tầng 8 tham khảo 64 – 96 triệu/m², giá penthouse liên hệ',
			),
			'faq'       => array(
				array( 'Penthouse Sun Ponte Residence có bao nhiêu căn?', 'Tòa tháp 26 tầng có 495 căn hộ, trong đó 7 căn penthouse trên tầng 25 – 26.' ),
				array( 'Penthouse Sun Ponte Residence cao bao nhiêu?', 'Theo sơ đồ chiều cao tầng của chủ đầu tư, tầng penthouse cao 7 m, gấp đôi tầng căn hộ điển hình 3,5 m.' ),
				array( 'Giá penthouse Sun Ponte Residence bao nhiêu?', 'Chủ đầu tư chưa công bố công khai. Đơn giá căn hộ tầng 8 tham khảo 64 – 96 triệu/m² tùy hướng; liên hệ Hoàng Hiệp 0904 567 009 để nhận giá penthouse.' ),
				array( 'Penthouse Sun Ponte Residence đã nhận nhà được chưa?', 'Phân khu The Ponte bắt đầu bàn giao căn hộ từ tháng 3/2026, dự kiến hoàn tất quý 3/2026; thời điểm từng căn theo hợp đồng.' ),
			),
		),
		'sources'  => array( 'https://vnexpress.net/to-hop-sun-ponte-residence-mat-song-han-sau-2-nam-thi-cong-5078528.html' ),
	);

	/* ---------------- 09/12 09:30 – Penthouse / Sky Villa Peninsula Private ---------------- */
	$pv = '/du-an/peninsula-private-da-nang/';
	$posts[] = array(
		'slug'     => 'penthouse-peninsula-private-da-nang',
		'title'    => 'Penthouse Peninsula Private Đà Nẵng: dòng Signature Sky Villa tầng 38 – 39, căn 4 phòng ngủ đến 282,1 m²',
		'excerpt'  => 'Penthouse Peninsula Private Đà Nẵng nằm ở nhóm tầng cao nhất của tòa 40 tầng tại Hòa Cường. Bản vẽ tầng 38 – 39 thể hiện 12 căn Signature Sky Villa mỗi tầng, từ 1PN 83 m² đến 4PN 282,1 m², nhìn sông Hàn – biển Đông, ngay dưới tầng tiện ích hồ bơi vô cực.',
		'keyword'  => 'penthouse Peninsula Private Đà Nẵng',
		'keywords_extra' => array( 'Signature Sky Villa Peninsula Private', 'căn hộ 4 phòng ngủ Hòa Cường', 'Peninsula Private' ),
		'project'  => 'peninsula-private-da-nang',
		'schedule' => '2026-12-09 09:30',
		'category' => 'Tin dự án',
		'tags'     => array( 'Peninsula Private', 'Penthouse', 'Sky Villa' ),
		'image'    => 'plugin:img/peninsula-private/peninsula-private-phoi-canh-toa-thap-tren-cao.jpg',
		'image_alt' => 'Penthouse Peninsula Private Đà Nẵng – tòa tháp 40 tầng nhìn từ trên cao (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p><strong>Penthouse Peninsula Private Đà Nẵng</strong> là nhóm căn ở các tầng cao nhất của tòa tháp khoảng 149,9 m tại mặt tiền Vũ Duy Thanh – Doãn Khuê – Nại Nam, phường Hòa Cường. Theo dữ liệu dự án, tòa có 40 tầng nổi (39 tầng và 1 tầng penthouse), 3 tầng hầm, 624 căn; bản vẽ tầng 38 và 39 của chủ đầu tư ghi dòng căn <strong>Signature Sky Villa</strong> từ 1 đến 4 phòng ngủ. Bài này tóm tắt những gì bản vẽ thể hiện; thông tin chung xem trang <a href="{$pv}">dự án Peninsula Private Đà Nẵng</a>.</p>
<!--hh-featured-->
<h2>Penthouse Peninsula Private Đà Nẵng gồm những căn nào?</h2>
<p>Mặt bằng tầng 38 và tầng 39 đều thể hiện 12 căn Signature Sky Villa với cùng cơ cấu và diện tích:</p>
<table>
<thead><tr><th>Loại căn</th><th>Số căn/tầng</th><th>Diện tích theo bản vẽ</th></tr></thead>
<tbody>
<tr><td>Signature Sky Villa 1PN</td><td>1</td><td>83,0 m²</td></tr>
<tr><td>Signature Sky Villa 2PN</td><td>1</td><td>110,0 m²</td></tr>
<tr><td>Signature Sky Villa 3PN</td><td>6</td><td>157,1 – 209,7 m²</td></tr>
<tr><td>Signature Sky Villa 4PN</td><td>4</td><td>258,3 – 282,1 m²</td></tr>
</tbody>
</table>
<p>Dữ liệu dự án ghi tòa có "1 tầng penthouse", nhưng chủ đầu tư chưa công bố riêng tên gọi, số căn penthouse và căn nào thông tầng. Hiệp ghi theo đúng bản vẽ tầng 38 – 39; khi có bảng hàng chính thức của dòng penthouse Peninsula Private Đà Nẵng, Hiệp sẽ cập nhật.</p>
<!--hh-img:img/peninsula-private/peninsula-private-mat-bang-tang-39.jpg|Mặt bằng tầng 39 – dòng Signature Sky Villa thuộc nhóm penthouse Peninsula Private Đà Nẵng (bản vẽ chủ đầu tư)-->
<h2>Hướng nhìn của căn tầng cao</h2>
<p>Tòa có mặt bằng chữ L, hai cánh ghi trên bản vẽ là P1 và P2. Theo chú thích của chủ đầu tư:</p>
<ul>
<li><strong>Phía đường Nại Nam 7:</strong> nhìn sông Hàn và biển Đông – nhóm căn 4PN lớn nhất (258,3 – 282,1 m²) nằm dọc mặt này.</li>
<li><strong>Phía Bắc:</strong> nhìn khu Đà Nẵng Downtown.</li>
<li><strong>Phía đường Vũ Duy Thanh:</strong> nhìn sân bay, Cung thể thao Tiên Sơn.</li>
<li><strong>Phía đường Doãn Khuê:</strong> nhìn LOTTE Mart và sông Cẩm Lệ.</li>
</ul>
<p>Với penthouse Peninsula Private Đà Nẵng, hướng sông Hàn – biển Đông là hướng được hỏi nhiều nhất vì vừa có sông vừa có biển trong cùng tầm nhìn.</p>
<!--hh-img:img/peninsula-private/peninsula-private-mat-bang-tang-40-tien-ich.jpg|Tầng 40 tiện ích ngay trên penthouse Peninsula Private Đà Nẵng: hồ bơi vô cực, Sky Bar, Sky Garden-->
<h2>Tiện ích sát tầng penthouse</h2>
<p>Ngay trên penthouse Peninsula Private Đà Nẵng, tầng 40 là tầng tiện ích trên mái với hồ bơi vô cực, Sky Bar & Cigar Lounge và Sky Garden. Tầng 21 có thư viện, khu vui chơi trong nhà và vườn trên cao; tầng 5 có hồ bơi, gym, yoga, spa và xông hơi. Khối đế tầng 1 – 3 là shophouse và thương mại dịch vụ, cạnh LOTTE Mart.</p>
<h2>Giá và chính sách</h2>
<p>Giá dự kiến tầng 11 (đã gồm VAT) khoảng 65 – 71 triệu/m², studio chỉ từ khoảng 2,42 tỷ; dòng Sky Villa và penthouse Peninsula Private Đà Nẵng chưa có giá công khai – liên hệ. Chính sách 11/2026: chiết khấu 12% thanh toán nhanh, 6% theo tiến độ, 2% khi vay ưu đãi; hỗ trợ lãi suất 0% trong 24 tháng, ngân hàng cho vay đến 70%. Chi tiết xem bài <a href="/gia-can-ho-peninsula-private/">giá căn hộ Peninsula Private</a>.</p>
<h2>Pháp lý cần nắm</h2>
<p>Theo Quyết định 1476/QĐ-UBND ngày 15/7/2026 của UBND phường Hòa Cường, công trình là căn hộ dịch vụ, khách sạn kết hợp thương mại dịch vụ, sở hữu có thời hạn 50 năm. Dự án khởi công ngày 2/8/2025. Tổng quan dự án cũng được <a href="https://cafeland.vn/du-an/peninsula-private-du-an-can-ho-tai-da-nang-5743.html">CafeLand</a> giới thiệu.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Căn 4PN gần 282 m² ở tầng 38 – 39 rộng tương đương penthouse nhiều dự án ven sông, nên Hiệp xếp penthouse Peninsula Private Đà Nẵng vào nhóm đáng so cùng <a href="{$tong}">các penthouse Đà Nẵng khác</a>. Điều Hiệp sẽ hỏi chủ đầu tư trước tiên cho khách là căn nào thông tầng và chiều cao trần thực tế, vì bản vẽ hiện chưa ghi.</p>
<p>Nhận mặt bằng tầng 38 – 39 bản rõ và chính sách mới nhất: <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: mặt bằng tầng 38, 39, 40 và chính sách bán hàng 11/2026 của chủ đầu tư; Quyết định 1476/QĐ-UBND ngày 15/7/2026; CafeLand. Giá tham khảo, giá chính thức theo chủ đầu tư.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Penthouse Peninsula Private Đà Nẵng: căn 4PN 282 m²',
			'desc'      => 'Penthouse Peninsula Private Đà Nẵng: Signature Sky Villa tầng 38 – 39, 12 căn/tầng từ 1PN 83 m² đến 4PN 282,1 m², view sông Hàn – biển, hồ bơi tầng 40.',
			'points'    => array(
				'Penthouse Peninsula Private Đà Nẵng thuộc nhóm tầng cao của tòa 40 tầng tại Hòa Cường',
				'Bản vẽ tầng 38 – 39: 12 căn Signature Sky Villa/tầng, 1PN 83 m² đến 4PN 282,1 m²',
				'Căn 4PN lớn nhất nhìn sông Hàn – biển Đông; tầng 40 có hồ bơi vô cực, Sky Bar',
				'Căn hộ dịch vụ 50 năm; giá Sky Villa và penthouse liên hệ',
			),
			'faq'       => array(
				array( 'Penthouse Peninsula Private Đà Nẵng ở tầng mấy?', 'Dữ liệu dự án ghi tòa có 40 tầng nổi gồm 39 tầng và 1 tầng penthouse; bản vẽ tầng 38 – 39 thể hiện dòng Signature Sky Villa. Chủ đầu tư chưa công bố riêng số căn penthouse.' ),
				array( 'Căn lớn nhất ở tầng cao Peninsula Private rộng bao nhiêu?', 'Theo bản vẽ tầng 38 – 39, căn Signature Sky Villa 4 phòng ngủ rộng 258,3 – 282,1 m².' ),
				array( 'Giá penthouse Peninsula Private Đà Nẵng bao nhiêu?', 'Chưa có giá công khai. Giá dự kiến căn hộ tầng 11 khoảng 65 – 71 triệu/m² gồm VAT; liên hệ Hoàng Hiệp 0904 567 009 để nhận giá dòng Sky Villa và penthouse.' ),
				array( 'Peninsula Private sở hữu bao lâu?', 'Theo Quyết định 1476/QĐ-UBND ngày 15/7/2026, công trình là căn hộ dịch vụ, sở hữu có thời hạn 50 năm.' ),
			),
		),
		'sources'  => array( 'https://cafeland.vn/du-an/peninsula-private-du-an-can-ho-tai-da-nang-5743.html' ),
	);

	/* ---------------- 09/12 14:00 – Penthouse tòa C3 Capital Square ---------------- */
	$c3 = '/du-an/capital-square-toa-c3/';
	$posts[] = array(
		'slug'     => 'penthouse-toa-c3-capital-square',
		'title'    => 'Penthouse tòa C3 Capital Square: 4 căn tầng 26 mặt tiền Trần Hưng Đạo nhìn sông Hàn',
		'excerpt'  => 'Penthouse tòa C3 Capital Square chỉ có 4 căn trên tầng 26 – tầng cao nhất của tòa căn hộ hàng đầu tiên sát sông Hàn trong tổ hợp Capital Square. Vị trí, phân tầng, hướng nhìn, cách so với căn 3PN góc gần 120 m² và mức giá tham khảo của tổ hợp.',
		'keyword'  => 'penthouse tòa C3 Capital Square',
		'keywords_extra' => array( 'tòa C3 Capital Square', 'penthouse ven sông Hàn', 'Capital Square Đà Nẵng' ),
		'project'  => 'capital-square-toa-c3',
		'schedule' => '2026-12-09 14:00',
		'category' => 'Tin dự án',
		'tags'     => array( 'Capital Square', 'Tòa C3', 'Penthouse' ),
		'image'    => 'plugin:img/capital-square-c3/capital-square-c3-phoi-canh-dem-ven-song-han.jpg',
		'image_alt' => 'Penthouse tòa C3 Capital Square – tòa 26 tầng mặt tiền Trần Hưng Đạo nhìn sông Hàn về đêm (phối cảnh)',
		'content'  => <<<HTML
<p><strong>Penthouse tòa C3 Capital Square</strong> là 4 căn trên tầng 26 – tầng cao nhất của tòa C3, nằm ở hàng tòa đầu tiên sát sông Hàn trong tổ hợp Capital Square Đà Nẵng, mặt tiền đường Trần Hưng Đạo. Cả tòa có khoảng 206 căn hộ và 16 shophouse theo mô tả phân tầng, nên 4 căn tầng đỉnh là nhóm sản phẩm ít nhất của tòa. Thông số chung xem tại trang <a href="{$c3}">tòa C3 Capital Square Đà Nẵng</a>.</p>
<!--hh-featured-->
<h2>Penthouse tòa C3 Capital Square nằm ở đâu trong tòa?</h2>
<p>Theo tài liệu phân tầng của tòa C3 (26 tầng, không có tầng 13, có tầng 12A):</p>
<table>
<thead><tr><th>Tầng</th><th>Công năng</th><th>Số căn/sàn</th></tr></thead>
<tbody>
<tr><td>26</td><td>Penthouse</td><td>4</td></tr>
<tr><td>14 – 25</td><td>Căn hộ điển hình</td><td>9</td></tr>
<tr><td>12A</td><td>Căn hộ</td><td>8</td></tr>
<tr><td>9 – 12</td><td>Căn hộ điển hình</td><td>9</td></tr>
<tr><td>5 – 8</td><td>Căn hộ điển hình</td><td>10</td></tr>
<tr><td>4</td><td>Căn hộ sân vườn</td><td>10</td></tr>
<tr><td>1 – 3</td><td>Shophouse</td><td>16 căn (cả khối)</td></tr>
</tbody>
</table>
<p>Tầng điển hình có 9 căn, còn tầng 26 chỉ chia 4 căn – nghĩa là mỗi penthouse tòa C3 Capital Square chiếm diện tích sàn lớn hơn nhiều so với căn thường. Diện tích từng căn penthouse chưa được công bố trong tài liệu Hiệp đang có; số chính thức theo bản vẽ và hợp đồng chủ đầu tư.</p>
<!--hh-img:img/capital-square-c3/capital-square-c3-phan-tang-va-layout.jpg|Phân tầng tòa C3: penthouse tòa C3 Capital Square ở tầng 26, căn hộ tầng 5 – 25, sân vườn tầng 4, shophouse tầng 1 – 3-->
<h2>Vị trí và hướng nhìn</h2>
<p>Tòa C3 nằm ở dãy mặt tiền Trần Hưng Đạo: phía Bắc là trục Con đường Ánh sáng, phía Nam là phố đi bộ Park Boulevard, phía Đông là Grand Central Mall và quảng trường nội khu. Nhìn từ sông Hàn về đêm, C3 đứng ở hàng tòa đầu tiên sát sông, cạnh tòa S4 Hudson Place. Từ tầng 26, penthouse tòa C3 Capital Square có lợi thế nhìn sông Hàn mà không bị tòa nào phía trước che.</p>
<!--hh-img:img/capital-square-c3/capital-square-c3-vi-tri-trong-to-hop.jpg|Vị trí tòa C3 trong tổ hợp Capital Square – hàng tòa đầu tiên sát sông Hàn-->
<h2>So với căn góc 3PN ở tầng thấp hơn</h2>
<p>Trên tầng điển hình, căn 3PN góc gần 120 m² (119,71 m² thông thủy) nằm ở góc sông Hàn – phố đi bộ Park Boulevard, là căn có tầm nhìn sông rõ nhất. Người không cần căn quá lớn có thể cân nhắc căn này ở tầng cao (tầng 20 – 25) thay vì penthouse tòa C3 Capital Square. Còn nếu cần không gian lớn, ít hàng xóm và tầng cao nhất, penthouse là lựa chọn duy nhất của tòa. Chi tiết chọn căn theo tầng xem bài <a href="/toa-c3-capital-square-phan-tang-chon-can/">tòa C3 Capital Square: phân tầng và chọn căn</a>.</p>
<h2>Tiện ích quanh tòa</h2>
<ul>
<li>Grand Central Mall, phố đi bộ Park Boulevard, Con đường Ánh sáng bao quanh tòa.</li>
<li>Bể bơi resort, sân vườn, sân chơi trẻ em, sân thể thao, BBQ, outdoor gym trong tổ hợp.</li>
<li>Liền kề Vincom Plaza, gần cầu sông Hàn, cầu Rồng; khoảng 5 phút ra biển Mỹ Khê theo chủ đầu tư.</li>
</ul>
<h2>Giá penthouse tòa C3 Capital Square</h2>
<p>Chưa có bảng giá công khai riêng cho tòa C3. Mặt bằng chào bán tham khảo chung của tổ hợp khoảng 74 – 90 triệu/m² tùy tòa, tầng và hướng nhìn sông Hàn. Penthouse tầng 26 có giá riêng theo từng căn – liên hệ. Các tòa trong tổ hợp lần lượt được Sở Xây dựng xác nhận đủ điều kiện bán nhà ở hình thành trong tương lai, như <a href="https://baodautu.vn/batdongsan/da-nang-khu-do-thi-capital-square-3-duoc-phep-mo-ban-hon-580-can-ho-d362936.html">Báo Đầu tư</a> từng đưa tin; khi mua penthouse tòa C3 Capital Square, anh chị nên yêu cầu văn bản xác nhận của chính tòa C3.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Hàng tòa đầu tiên sát sông Hàn gần như không còn quỹ đất mới, nên 4 căn tầng 26 của C3 hiếm theo đúng nghĩa. Hiệp sẽ xin bản vẽ tầng 26 và giá từng căn cho anh chị quan tâm; muốn so với penthouse ven sông khác, đọc bài <a href="{$tong}">penthouse Đà Nẵng: dự án và giá</a>.</p>
<p>Liên hệ: <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: tài liệu phân tầng và mặt bằng điển hình tòa C3 Capital Square; Báo Đầu tư. Giá tham khảo, giá chính thức theo chủ đầu tư.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Penthouse tòa C3 Capital Square: 4 căn tầng 26',
			'desc'      => 'Penthouse tòa C3 Capital Square: 4 căn tầng 26, tòa 26 tầng hàng đầu sát sông Hàn, mặt tiền Trần Hưng Đạo. Phân tầng, hướng nhìn, giá tham khảo tổ hợp.',
			'points'    => array(
				'Penthouse tòa C3 Capital Square: 4 căn trên tầng 26, tầng cao nhất của tòa',
				'Tòa C3 có khoảng 206 căn hộ và 16 shophouse, hàng tòa đầu tiên sát sông Hàn',
				'Tầng điển hình 9 căn; căn 3PN góc gần 120 m² là lựa chọn thay thế ở tầng thấp hơn',
				'Giá chào bán tham khảo tổ hợp 74 – 90 triệu/m²; giá penthouse liên hệ',
			),
			'faq'       => array(
				array( 'Penthouse tòa C3 Capital Square có bao nhiêu căn?', 'Theo tài liệu phân tầng, tầng 26 của tòa C3 có 4 căn penthouse.' ),
				array( 'Penthouse tòa C3 Capital Square rộng bao nhiêu?', 'Diện tích từng căn penthouse chưa được công bố trong tài liệu hiện có; liên hệ Hoàng Hiệp 0904 567 009 để nhận bản vẽ tầng 26.' ),
				array( 'Giá penthouse tòa C3 Capital Square bao nhiêu?', 'Chưa có bảng giá công khai riêng; mặt bằng chào bán tham khảo của tổ hợp khoảng 74 – 90 triệu/m², penthouse có giá riêng theo căn.' ),
				array( 'Tòa C3 Capital Square nằm ở đâu?', 'Tòa C3 ở mặt tiền đường Trần Hưng Đạo, hàng tòa đầu tiên sát sông Hàn, giữa Con đường Ánh sáng, phố đi bộ Park Boulevard và Grand Central Mall.' ),
			),
		),
		'sources'  => array( 'https://baodautu.vn/batdongsan/da-nang-khu-do-thi-capital-square-3-duoc-phep-mo-ban-hon-580-can-ho-d362936.html', 'https://www.capital-square.vn/' ),
	);

	/* ---------------- 10/12 09:30 – Penthouse tháp Aurora Đà Nẵng Downtown ---------------- */
	$dt = '/du-an/da-nang-downtown/';
	$posts[] = array(
		'slug'     => 'penthouse-thap-aurora-da-nang-downtown',
		'rev'      => 2, // 25/12: link trang Penthouse Danang Landmark.
		'title'    => 'Penthouse tháp Aurora Đà Nẵng Downtown: 2 căn tầng 68 – 69 trên tòa tháp 408 m cao nhất miền Trung',
		'excerpt'  => 'Penthouse tháp Aurora Đà Nẵng Downtown theo tài liệu giới thiệu chỉ có 2 căn, mỗi tầng 68 và 69 một căn, trên tòa tháp 69 tầng cao 408 m của Sun Group ven sông Hàn. Phân tầng tòa tháp, tiến độ dự án và những gì chưa được công bố.',
		'keyword'  => 'penthouse tháp Aurora Đà Nẵng Downtown',
		'keywords_extra' => array( 'tháp 69 tầng Đà Nẵng', 'tháp Aurora 408 m', 'Đà Nẵng Downtown Sun Group' ),
		'project'  => 'da-nang-downtown',
		'schedule' => '2026-12-10 09:30',
		'category' => 'Tin dự án',
		'tags'     => array( 'Đà Nẵng Downtown', 'Penthouse', 'Sun Group' ),
		'image'    => 'plugin:img/da-nang-downtown/da-nang-downtown-phoi-canh-tong-the-chu-thich.jpg',
		'image_alt' => 'Penthouse tháp Aurora Đà Nẵng Downtown – tòa 69 tầng bên sông Hàn trong phối cảnh tổng thể dự án',
		'content'  => <<<HTML
<p><strong>Penthouse tháp Aurora Đà Nẵng Downtown</strong> theo tài liệu giới thiệu dự án chỉ có 2 căn, mỗi tầng 68 và 69 một căn, trên tòa tháp biểu tượng 69 tầng cao 408 m của Sun Group – tòa nhà cao nhất miền Trung khi hoàn thành. Đây là thông tin tham khảo: chủ đầu tư chưa công bố chính thức tên gọi, cơ cấu và giá. Hiệp tổng hợp những gì đang có để anh chị theo dõi cùng trang <a href="{$dt}">dự án Đà Nẵng Downtown</a>.</p>
<!--hh-featured-->
<h2>Tháp Aurora và vị trí của penthouse</h2>
<p>Đà Nẵng Downtown là siêu tổ hợp văn hóa – giải trí – thương mại – đô thị 76,92 ha trên khu đất Công viên Châu Á cũ, ven bờ Tây sông Hàn giữa cầu Trần Thị Lý và cầu Tiên Sơn, tổng vốn khoảng 79.790 tỷ đồng, khởi công ngày 19/8/2025 (theo <a href="https://cafef.vn/sun-group-khoi-cong-sieu-du-an-80000-ty-dong-tai-da-nang-quyet-xay-toa-thap-cao-thu-2-viet-nam-188250819063225554.chn">CafeF</a>). Tòa tháp biểu tượng cao 408 m, 69 tầng, được tài liệu giới thiệu gọi là Aurora.</p>
<p>Penthouse tháp Aurora Đà Nẵng Downtown nằm ngay dưới tầng mái kỹ thuật, trên toàn bộ khối căn hộ và khối lưu trú du lịch – vị trí cao nhất có người ở của tòa tháp.</p>
<!--hh-img:img/da-nang-downtown/da-nang-downtown-thap-aurora-dang-toa-3.jpg|Phân tầng tháp Aurora: penthouse tháp Aurora Đà Nẵng Downtown ở tầng 68 – 69 (đồ hoạ Hoàng Hiệp vẽ lại theo tài liệu giới thiệu)-->
<h2>Phân tầng tháp Aurora (tham khảo)</h2>
<table>
<thead><tr><th>Tầng</th><th>Chức năng</th><th>Số lượng</th></tr></thead>
<tbody>
<tr><td>68 – 69</td><td>Căn hộ penthouse</td><td>2 căn (1 căn/tầng)</td></tr>
<tr><td>43 – 67</td><td>Phòng lưu trú du lịch, Sky Bar tầng 43 và 67</td><td>396 phòng</td></tr>
<tr><td>28 – 42</td><td>Căn hộ cao cấp</td><td>240 căn</td></tr>
<tr><td>24 – 27</td><td>Trung tâm mua sắm cao cấp</td><td>–</td></tr>
<tr><td>23</td><td>Nhà hàng ẩm thực</td><td>–</td></tr>
<tr><td>11 – 22</td><td>Căn hộ cao cấp</td><td>264 căn</td></tr>
<tr><td>1 – 10</td><td>Thương mại, hội nghị, rạp chiếu phim, gym, spa, nhà hàng</td><td>–</td></tr>
</tbody>
</table>
<p>Tổng cộng 504 căn hộ cao cấp và 396 phòng lưu trú. Với chỉ 2 căn, penthouse tháp Aurora Đà Nẵng Downtown chiếm trọn mỗi tầng – mặt sàn mỗi căn sẽ rất lớn, nhưng diện tích cụ thể chưa có trong tài liệu.</p>
<h2>Tầm nhìn từ tầng 68 – 69</h2>
<p>Tòa tháp đứng bên bờ Tây sông Hàn, gần cầu Tiên Sơn. Ở độ cao gần đỉnh tòa 408 m, penthouse tháp Aurora Đà Nẵng Downtown sẽ nhìn bao quát sông Hàn, biển Đà Nẵng, bán đảo Sơn Trà và khu khán đài pháo hoa quốc tế trong cùng tổ hợp. Đây là tầm nhìn mà các tòa căn hộ hiện có ở Đà Nẵng chưa có vì độ cao.</p>
<!--hh-img:img/da-nang-downtown/da-nang-downtown-phoi-canh-tong-the-chu-thich.jpg|Phối cảnh tổng thể Đà Nẵng Downtown: tòa 69 tầng, sông Hàn, khán đài pháo hoa – bối cảnh của penthouse tháp Aurora-->
<h2>Tiến độ và giá</h2>
<ul>
<li>19/8/2025: khởi công Đà Nẵng Downtown.</li>
<li>25/7/2026: khởi công phân khu Sun Galaxy Complex.</li>
<li>Tòa tháp 69 tầng đang thi công; chủ đầu tư chưa mở bán căn hộ trong tháp, nên chưa có hợp đồng hay bản vẽ chi tiết cho từng căn.</li>
</ul>
<p>Chủ đầu tư chưa công bố bảng giá chính thức cho căn hộ cũng như penthouse tháp Aurora Đà Nẵng Downtown. Mức thị trường đang lưu hành cho các phân khu khoảng 60 – 100 triệu/m², chỉ để tham khảo, không áp dụng cho penthouse. Giá penthouse tháp Aurora Đà Nẵng Downtown: chưa công bố.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Penthouse trên tòa cao nhất miền Trung chắc chắn là sản phẩm "một không hai", nhưng hiện mới ở mức tài liệu giới thiệu. Ai quan tâm có thể để lại thông tin để Hiệp báo khi chủ đầu tư mở bán tòa tháp; trong lúc chờ, anh chị có thể xem penthouse các dự án đã có bản vẽ ở bài <a href="{$tong}">penthouse Đà Nẵng: dự án và giá</a> hoặc <a href="{$neo}">penthouse Spana, Cora, S-Light</a> của Sun Group tại Hòa Xuân.</p>
<p>Penthouse đã có bản vẽ chủ đầu tư ngay bên sông Hàn, gần cầu Rồng: <a href="/du-an/penthouse-danang-landmark/">penthouse Danang Landmark</a> – 2 căn tầng 31 và 3 duplex tầng 38 – 39.</p>
<p>Đăng ký nhận thông tin: <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: tài liệu giới thiệu phân tầng tháp Aurora (tham khảo, chưa phải công bố chính thức); CafeF; dữ liệu dự án Đà Nẵng Downtown.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Penthouse tháp Aurora Đà Nẵng Downtown: 2 căn tầng 69',
			'desc'      => 'Penthouse tháp Aurora Đà Nẵng Downtown: 2 căn tầng 68 – 69 trên tòa 69 tầng cao 408 m của Sun Group ven sông Hàn. Phân tầng, tiến độ, giá (tham khảo).',
			'points'    => array(
				'Penthouse tháp Aurora Đà Nẵng Downtown: 2 căn, mỗi tầng 68 và 69 một căn (theo tài liệu giới thiệu)',
				'Tòa tháp 69 tầng cao 408 m, 504 căn hộ cao cấp và 396 phòng lưu trú',
				'Đà Nẵng Downtown 76,92 ha, vốn khoảng 79.790 tỷ, khởi công 19/8/2025',
				'Chủ đầu tư chưa mở bán căn hộ trong tháp, chưa công bố giá penthouse',
			),
			'faq'       => array(
				array( 'Penthouse tháp Aurora Đà Nẵng Downtown có mấy căn?', 'Theo tài liệu giới thiệu, có 2 căn penthouse ở tầng 68 và 69, mỗi tầng một căn. Chủ đầu tư chưa công bố chính thức.' ),
				array( 'Tháp Aurora Đà Nẵng Downtown cao bao nhiêu?', 'Tòa tháp biểu tượng của Đà Nẵng Downtown cao 408 m, 69 tầng và tầng mái kỹ thuật.' ),
				array( 'Giá penthouse tháp Aurora Đà Nẵng Downtown bao nhiêu?', 'Chưa công bố. Liên hệ Hoàng Hiệp 0904 567 009 để được báo khi chủ đầu tư mở bán căn hộ trong tháp.' ),
				array( 'Khi nào mở bán căn hộ tháp Aurora?', 'Chưa có lịch chính thức. Dự án khởi công ngày 19/8/2025; phân khu Sun Galaxy Complex khởi công 25/7/2026.' ),
			),
		),
		'sources'  => array( 'https://cafef.vn/sun-group-khoi-cong-sieu-du-an-80000-ty-dong-tai-da-nang-quyet-xay-toa-thap-cao-thu-2-viet-nam-188250819063225554.chn', 'https://baodautu.vn/batdongsan/da-nang-khoi-cong-sieu-du-an-da-nang-downtown-tong-von-gan-80000-ty-dong-d363815.html' ),
	);

	return $posts;
}

/**
 * Tầng đỉnh Spana – Cora – S-Light (số liệu đọc từ bộ layout penthouse chủ đầu tư 11/2026) và The Filmore cho khách nước ngoài
 * (anh Hiệp 07/12/2026: "Thêm các bài này, bên Filmore có bán cho ng nước ngoài thêm các bài chuẩn để lên kéo bán đối tượng khách này").
 * Không ghi mã căn; giá căn tầng đỉnh / penthouse: liên hệ.
 */
add_filter( 'hh_news_posts', 'hh_posts_tang_dinh_filmore_nuoc_ngoai' );
function hh_posts_tang_dinh_filmore_nuoc_ngoai( $posts ) {
	$neo    = '/penthouse-spana-cora-s-light-sun-neo-city/';
	$chon   = '/cora-spana-s-light-sun-neo-city-nen-chon-toa-nao/';
	$fm     = '/du-an/the-filmore-da-nang/';
	$fm_ph  = '/penthouse-the-filmore-da-nang/';
	$law_en = 'https://thuvienphapluat.vn/van-ban/EN/Bat-dong-san/Law-27-2023-QH15-Housing/597446/tieng-anh.aspx';
	$law_vn = 'https://thuvienphapluat.vn/van-ban/Bat-dong-san/Law-27-2023-QH15-housing-597446.aspx';
	$cta_fm_en = '<p>For the current price sheet, floor plans and a private viewing at The Filmore, contact <strong>Hoang Hiep via Zalo/WhatsApp +84 904 567 009</strong>. Viewings can be arranged in English on request; virtual tours are available for buyers who are still overseas.</p>';

	/* ---------------- 07/12 20:30 – The Filmore Da Nang for foreigners (EN) ---------------- */
	$posts[] = array(
		'slug'     => 'the-filmore-da-nang-for-foreigners',
		'title'    => 'The Filmore Da Nang for Foreigners: The Only Ready-to-Move-In Condo Foreigners Can Own in Da Nang',
		'excerpt'  => 'A practical guide to The Filmore Da Nang for foreigners: who may buy, the 30% quota and 50-year term under the Housing Law 2023, the payment schedule, what to check before a deposit and how a viewing works.',
		'keyword'  => 'The Filmore Da Nang for foreigners',
		'keywords_extra' => array( 'foreigners buy apartment Da Nang', 'Han River apartment Da Nang', 'Vietnam Housing Law 2023 foreign ownership', 'The Filmore Da Nang' ),
		'project'  => 'the-filmore-da-nang',
		'schedule' => '2026-12-07 20:30',
		'category' => 'Tin dự án',
		'tags'     => array( 'English', 'The Filmore', 'Người nước ngoài' ),
		'image'    => 'plugin:img/the-filmore/the-filmore-toan-canh-song-han-cau-rong.jpg',
		'image_alt' => 'The Filmore Da Nang for foreigners – riverfront tower on Bach Dang Street facing the Han River and Dragon Bridge',
		'content'  => <<<HTML
<div lang="en">
<p><strong>The Filmore Da Nang for foreigners</strong> is, as of December 2026, the only apartment project in Da Nang where a foreign buyer can both hold ownership and move in right away (Hoang Hiep market review, 12/2026).</p>
<p>The Filmore Da Nang for foreigners is also the simplest way for an international buyer to own a finished home on the Han River: the 25-storey tower on Bach Dang Street was completed in 2025, so there is no construction risk and owners can move in right after signing. This guide explains, in plain terms, who may buy, how much of the building foreigners may own, how long the title lasts and what the purchase looks like step by step. Project details are on our <a href="{$fm}">The Filmore Da Nang project page</a>.</p>
<!--hh-featured-->
<h2>Why The Filmore Da Nang for foreigners?</h2>
<p>The Filmore sits at the corner of Bach Dang, Tran Van Tru and Binh Minh 5 in Hai Chau, the city's central district. Residents walk to the Han River promenade, the APEC park, Han Market and the Dragon Bridge. Floor-to-ceiling Low-E glass opens most units to the river, and the rooftop has an infinity pool, a sky lounge and a gym.</p>
<ul>
<li><strong>The only one of its kind:</strong> The Filmore Da Nang for foreigners is the only condo in Da Nang today that foreigners can own and live in immediately; other projects open to foreign buyers are still under construction.</li>
<li><strong>Ready now:</strong> completed in 2025, handed over on signing; buyers see the actual apartment, not a show flat.</li>
<li><strong>Small building:</strong> 206 apartments in one tower, from about 48 m² one-bedroom units to four duplex penthouses.</li>
<li><strong>Professional management:</strong> the building is operated by an international property manager, which matters for owners who live abroad.</li>
</ul>
<!--hh-img:img/the-filmore/the-filmore-phong-khach-view-thanh-pho.jpg|The Filmore Da Nang for foreigners – living room with floor-to-ceiling glass overlooking the city (developer photo)-->
<h2>Is The Filmore Da Nang for foreigners legally possible?</h2>
<p>Yes. Under the <a href="{$law_en}">Housing Law 2023 (Law No. 27/2023/QH15)</a>, a foreign individual who is permitted to enter Vietnam may buy and own apartments in commercial housing projects, outside areas reserved for defence and security. Three rules matter most for The Filmore Da Nang for foreigners:</p>
<ul>
<li><strong>Quota:</strong> foreigners together may own no more than 30% of the apartments in one apartment building. With 206 units, that is at most 61 apartments in The Filmore, so availability for foreign buyers must be confirmed in writing for the unit you choose.</li>
<li><strong>Term:</strong> a foreign individual owns the apartment for up to 50 years from the date the ownership certificate is issued, and the term can be extended under the law.</li>
<li><strong>Marriage exception:</strong> a foreigner married to a Vietnamese citizen or to an overseas Vietnamese may own the home on a long-term basis, like a Vietnamese owner.</li>
</ul>
<p>Vietnamese citizens and overseas Vietnamese who hold Vietnamese nationality buy on the same terms as local buyers. Overseas Vietnamese of Vietnamese origin without nationality should have a lawyer confirm their position under the 2024 Land Law before paying a deposit.</p>
<h2>Buying The Filmore Da Nang for foreigners: step by step</h2>
<ol>
<li><strong>Choose and reserve:</strong> view the apartment in person or by virtual tour, then pay a reservation deposit of VND 100 million per unit.</li>
<li><strong>Deposit agreement:</strong> pay 10% and sign the deposit agreement within 7 days.</li>
<li><strong>Sale and Purchase Agreement:</strong> within 30 days, sign the SPA and pay 85% plus the 2% maintenance fund; the apartment is handed over at this stage.</li>
<li><strong>Ownership certificate:</strong> pay the final 5% when the certificate (the "pink book") is issued in your name.</li>
</ol>
<p>Under the developer's policy from November 2026, paying on this fast schedule earns a 6% discount, and building management is free for the first year. Foreign buyers usually pay from a Vietnamese bank account; your bank will explain the documents needed to bring funds into Vietnam.</p>
<!--hh-img:img/the-filmore/the-filmore-ho-boi-vo-cuc-rooftop.jpg|Rooftop infinity pool – a highlight of The Filmore Da Nang for foreigners who want resort-style living in the city centre-->
<h2>Prices and unit types at The Filmore Da Nang</h2>
<p>Prices for The Filmore Da Nang for foreigners are set in a separate column of the developer's price list for foreign buyers (December 2026 list, before VAT). Ask for the current The Filmore Da Nang for foreigners price sheet before choosing a unit.</p>
<table>
<thead><tr><th>Home</th><th>View</th><th>Gross / net area</th><th>Price for foreigners</th></tr></thead>
<tbody>
<tr><td>Two bedrooms</td><td>Mountain &amp; bay</td><td>75.5 / 71.3 m²</td><td>About VND 10.38 billion</td></tr>
<tr><td>Two bedrooms</td><td>Mountain &amp; bay</td><td>75.5 / 71.5 m²</td><td>About VND 10.65 billion</td></tr>
<tr><td>Two bedrooms, corner</td><td>River &amp; sea</td><td>74.8 / 71.1 m²</td><td>About VND 13.82 billion</td></tr>
<tr><td>Four bedrooms (two units combined)</td><td>River &amp; sea</td><td>152.6 / 144.8 m²</td><td>About VND 26.91 billion</td></tr>
<tr><td>Duplex penthouse, levels 23 – 24</td><td>River &amp; sea</td><td>218.8 / 206.4 m²</td><td>About VND 45.88 billion</td></tr>
</tbody>
</table>
<p>These are the homes available in the December 2026 list, from about VND 10.38 billion for a two-bedroom apartment facing the Son Tra mountain and the bay. One-bedroom units are sold out; the larger penthouses on levels 21 – 22 are quoted on request. All prices exclude VAT and change with each release – we send the current sheet on request.</p>
<h2>What we check before a deposit at The Filmore Da Nang for foreigners</h2>
<p>Hiệp walks every foreign client of The Filmore Da Nang through the same short checklist, because most problems come from paperwork rather than the apartment itself:</p>
<ul>
<li>written confirmation from the developer that the foreign quota is still open for the chosen unit;</li>
<li>the ownership term that will be printed on the certificate, and how an extension is requested;</li>
<li>the handover specification and the management fee per m²;</li>
<li>how rental income will be declared and taxed if the apartment is leased out;</li>
<li>an independent review of the SPA by a Vietnamese lawyer – we can introduce English-speaking firms.</li>
</ul>
<h2>Living at The Filmore Da Nang as a foreigner</h2>
<p>For expatriates working in Da Nang, The Filmore Da Nang for foreigners offers something rare in the city centre: a new, fully managed building on the river with services usually found in hotels. For owners who live abroad, the professional management makes leasing easier, while the central address supports resale to both Vietnamese and international buyers. Penthouse buyers can read our <a href="{$fm_ph}">guide to the four duplex penthouses</a>.</p>
{$cta_fm_en}
<p class="src">Sources: Housing Law 2023 (Law No. 27/2023/QH15); developer floor plans and sales policy (November 2026); project overview on <a href="https://cafeland.vn/du-an/can-ho-the-filmore-da-nang-3101.html">CafeLand</a>. General information only, not legal advice.</p>
</div>
HTML
		,
		'seo'      => array(
			'seo_title' => 'The Filmore Da Nang for Foreigners: 2026 Buying Guide',
			'desc'      => 'The Filmore Da Nang for foreigners: 30% quota, 50-year ownership under the Housing Law 2023, payment steps, prices from VND 10.38bn and a deposit checklist.',
			'points'    => array(
				'The Filmore Da Nang for foreigners: the only condo in Da Nang foreigners can own and move into now (12/2026)',
				'A completed 25-storey Han River tower, ready to move in',
				'Foreigners may own up to 30% of the 206 apartments, for up to 50 years, extendable',
				'Payment: VND 100m reservation, 10%, 85% + 2% maintenance at handover, 5% on certificate',
				'Fast payment earns a 6% discount; two-bedroom units from about VND 10.38 billion before VAT',
			),
			'faq'       => array(
				array( 'Is The Filmore the only condo foreigners can own and move into now in Da Nang?', 'Yes – as of December 2026, The Filmore is the only apartment project in Da Nang that is both open to foreign ownership and already completed, so a foreign buyer can sign and move in right away. Other projects accepting foreign buyers are still under construction.' ),
				array( 'Can foreigners buy The Filmore Da Nang?', 'Yes. The Filmore Da Nang for foreigners is open to foreign individuals permitted to enter Vietnam, within the 30% foreign quota of the building, under the Housing Law 2023.' ),
				array( 'How long can a foreigner own an apartment at The Filmore Da Nang?', 'Up to 50 years from the date the ownership certificate is issued, extendable under the law; foreigners married to Vietnamese citizens may own long term.' ),
				array( 'How much is The Filmore Da Nang for foreigners?', 'Foreign buyers have their own price column. In December 2026, two-bedroom units started from about VND 10.38 billion and a penthouse on levels 23 – 24 was about VND 45.9 billion for foreigners, before VAT.' ),
				array( 'Can I view The Filmore Da Nang from overseas?', 'Yes. We arrange virtual tours and video calls, and private viewings in English when you are in Da Nang. Contact Hoang Hiep via Zalo/WhatsApp +84 904 567 009.' ),
			),
		),
		'sources'  => array( $law_en, 'https://cafeland.vn/du-an/can-ho-the-filmore-da-nang-3101.html' ),
	);

	/* ---------------- 08/12 20:30 – Căn duplex Spana Tower ---------------- */
	$sp = '/du-an/spana-tower/';
	$posts[] = array(
		'slug'     => 'can-duplex-spana-tower',
		'rev'      => 3, // 17/12: thêm link về trang Penthouse Spana Tower.
		'title'    => 'Căn duplex Spana Tower tầng 22: thêm tầng lửng, 1PN+ thành khoảng 90 m², 3PN đến 173 m²',
		'excerpt'  => 'Căn duplex Spana Tower là gợi ý thiết kế của chủ đầu tư cho tầng 22 – tầng trên cùng tòa S1: làm thêm tầng lửng 36 – 69 m² trong căn. Diện tích từng loại, cách bố trí và những điều cần hỏi trước khi chọn.',
		'keyword'  => 'căn duplex Spana Tower',
		'keywords_extra' => array( 'duplex tầng lửng Sun NeO City', 'tầng 22 Spana Tower', 'Spana Tower Hòa Xuân' ),
		'project'  => 'spana-tower',
		'schedule' => '2026-12-08 20:30',
		'category' => 'Tin dự án',
		'tags'     => array( 'Spana Tower', 'Penthouse', 'Sun NeO City' ),
		'image'    => 'plugin:img/spana-tower/spana-tower-toan-canh-ven-song-cau-hoa-xuan.jpg',
		'image_alt' => 'Căn duplex Spana Tower tầng 22 – hai tòa S1, S2 ven sông Cẩm Lệ, chân cầu Hòa Xuân (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p><strong>Căn duplex Spana Tower</strong> là phương án chủ đầu tư gợi ý cho tầng 22 – tầng trên cùng của tòa S1: giữ mặt bằng căn hộ ở tầng chính và làm thêm một tầng lửng bên trong căn. Theo bản vẽ gợi ý, tầng lửng rộng khoảng 36 – 69 m², đưa tổng diện tích sử dụng của căn 1PN+ lên khoảng 90 m² và căn 3 phòng ngủ lên 161 – 173 m². Bài này tổng hợp số liệu từ bộ layout penthouse chủ đầu tư gửi tháng 11/2026; thông tin chung xem tại trang <a href="{$sp}">dự án Spana Tower</a>.</p>
<!--hh-featured-->
<h2>Căn duplex Spana Tower nằm ở đâu?</h2>
<p>Spana Tower gồm hai tòa S1, S2 cao 22 tầng tại lô A1-3, A1-4 khu đô thị Sun NeO City, chân cầu Hòa Xuân, ven sông Cẩm Lệ. Tầng 22 là tầng cao nhất của mỗi tòa: tòa S1 có 27 căn, tòa S2 có 25 căn. Bộ gợi ý duplex hiện có cho tòa S1, gồm mặt bằng tầng chính và mặt bằng tầng lửng riêng cho từng căn.</p>
<p>Lưu ý về số đo: bản vẽ ghi hai con số cho mỗi căn mà không ghi tên. Đối chiếu với layout căn hộ điển hình của chủ đầu tư (ghi rõ tim tường và thông thủy), số lớn là tim tường, số nhỏ là thông thủy; bài này dùng số thông thủy.</p>
<!--hh-img:img/spana-tower/spana-tower-phoi-canh-tren-cao-ven-song.jpg|Căn duplex Spana Tower ở tầng 22 – tầng trên cùng, nhìn sông Cẩm Lệ và cầu Hòa Xuân (phối cảnh chủ đầu tư)-->
<h2>Diện tích căn duplex Spana Tower theo bản vẽ gợi ý</h2>
<table>
<thead><tr><th>Loại căn</th><th>Số căn (S1)</th><th>Tầng chính (thông thủy)</th><th>Tầng lửng</th><th>Tổng sử dụng</th></tr></thead>
<tbody>
<tr><td>1PN+</td><td>15 – 16</td><td>54,2 m²</td><td>36 m²</td><td>Khoảng 90,2 m²</td></tr>
<tr><td>1PN+ (căn lớn)</td><td>3</td><td>65,9 m²</td><td>41,6 m²</td><td>Khoảng 107,5 m²</td></tr>
<tr><td>2PN</td><td>5</td><td>62,2 – 75,1 m²</td><td>45,4 – 52,6 m²</td><td>Khoảng 107,6 – 127,7 m²</td></tr>
<tr><td>3PN</td><td>3</td><td>95,5 – 104,6 m²</td><td>62,2 – 68,6 m²</td><td>Khoảng 160,7 – 173,2 m²</td></tr>
</tbody>
</table>
<p>Cột "tổng sử dụng" là Hiệp cộng tầng chính với tầng lửng; bản vẽ không ghi con số tổng. Một căn trên bản vẽ ghi nhầm ô loại căn nên số căn 1PN+ để khoảng 15 – 16.</p>
<h2>Tầng lửng dùng để làm gì?</h2>
<p>Bản vẽ không ghi chữ công năng cho tầng lửng. Nhìn hình vẽ, mỗi căn có cầu thang riêng lên lửng, phần lớn phía trên phòng khách để trống thông tầng, phần còn lại bố trí phòng ngủ và phòng vệ sinh. Như vậy căn duplex Spana Tower vẫn giữ phòng khách trần cao, đồng thời có thêm một phòng ngủ tách biệt – hợp gia đình có con lớn, hoặc người cần phòng làm việc riêng.</p>
<p>Với căn 3PN, phần lửng 62 – 69 m² gần bằng một căn 1PN, đủ làm khu riêng cho ông bà hoặc phòng cho thuê dài hạn nếu quy định tòa nhà cho phép.</p>
<!--hh-img:img/spana-tower/spana-tower-tien-do-11-2026-2-toa-ven-song-cau-hoa-xuan.jpg|Tiến độ Spana Tower tháng 11/2026 – hai tòa ven sông bên cầu Hòa Xuân (ảnh thực tế)-->
<h2>Cần hỏi gì trước khi chọn căn duplex Spana Tower?</h2>
<p>Bản vẽ là gợi ý thiết kế, chưa phải cam kết trong hợp đồng. Khi khách nhờ Hiệp xin thông tin căn duplex Spana Tower, Hiệp luôn hỏi chủ đầu tư bốn điểm sau bằng văn bản:</p>
<ul>
<li>Chiều cao thông thủy tầng 22 là bao nhiêu – bản vẽ chưa ghi.</li>
<li>Tầng lửng do chủ đầu tư làm sẵn hay chủ nhà tự làm sau bàn giao; chi phí và thủ tục thế nào.</li>
<li>Diện tích tầng lửng có được ghi vào hợp đồng và giấy chứng nhận không.</li>
<li>Giá căn tầng 22 chênh bao nhiêu so với căn cùng loại ở tầng thấp hơn.</li>
</ul>
<h2>Giá và thanh toán</h2>
<p>Giá căn duplex Spana Tower từng căn: liên hệ. Chính sách hiện hành của Spana Tower (CSƯĐ 03) có quà an cư 3% và chiết khấu thêm khi không vay ngân hàng; dự án đủ điều kiện bán nhà hình thành trong tương lai từ 05/5/2026, có bảo lãnh ngân hàng, bàn giao dự kiến 30/6/2027. Tầng 22 thuộc đợt mở bán penthouse – shophouse giới hạn của Sun Property được <a href="https://dantri.com.vn/bat-dong-san/sun-property-ra-mat-dong-penthouse-shophouse-khoi-de-gioi-han-tai-nam-trung-tam-da-nang-20260811094649419.htm">Dân trí</a> đưa tin từ tháng 8/2026.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Căn duplex Spana Tower hợp người muốn diện tích lớn ở Sun NeO City mà vẫn mua theo tổng giá của căn hộ thường cộng phần chênh tầng đỉnh. So sánh với Cora và S-Light, anh chị xem bài <a href="{$neo}">penthouse Sun NeO City</a> và bài <a href="{$chon}">nên chọn tòa nào ở Sun NeO City</a>. Nhận mặt bằng tầng chính và tầng lửng từng căn: <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p>Xem thêm: <a href="/huong-view-penthouse-spana-tower/">hướng view penthouse Spana Tower: chọn tòa S1 hay S2</a>.</p>
<p class="src">Nguồn: bộ layout penthouse và gợi ý duplex tòa S1 Spana Tower của chủ đầu tư (11/2026); dữ liệu dự án Spana Tower. Thông số chính thức theo hợp đồng mua bán.</p>
<p>Số căn, loại căn và giá từng tòa xem trang tổng hợp <a href="/penthouse-spana-tower/">penthouse Spana Tower</a>.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Căn duplex Spana Tower tầng 22: 90 – 173 m² sử dụng',
			'desc'      => 'Căn duplex Spana Tower tầng 22: gợi ý tầng lửng 36 – 69 m² của chủ đầu tư, 1PN+ khoảng 90 m², 3PN 161 – 173 m². Bố trí, câu hỏi cần làm rõ, giá.',
			'points'    => array(
				'Căn duplex Spana Tower là gợi ý thêm tầng lửng cho tầng 22 tòa S1 – tầng trên cùng',
				'Tầng lửng 36 – 69 m²: 1PN+ khoảng 90 – 107 m², 2PN 108 – 128 m², 3PN 161 – 173 m² sử dụng',
				'Bản vẽ chưa ghi chiều cao tầng – cần chủ đầu tư xác nhận bằng văn bản',
				'Giá căn tầng 22: liên hệ; chính sách CSƯĐ 03 có quà an cư 3%',
			),
			'faq'       => array(
				array( 'Căn duplex Spana Tower ở tầng mấy?', 'Căn duplex Spana Tower là gợi ý cho tầng 22 – tầng trên cùng của tòa S1 Spana Tower, chân cầu Hòa Xuân.' ),
				array( 'Căn duplex Spana Tower rộng bao nhiêu?', 'Theo bản vẽ gợi ý: tầng lửng 36 – 69 m²; tổng sử dụng khoảng 90 m² (1PN+), 108 – 128 m² (2PN) và 161 – 173 m² (3PN).' ),
				array( 'Tầng lửng căn duplex Spana Tower có ghi vào sổ không?', 'Chưa có văn bản xác nhận. Cần hỏi chủ đầu tư diện tích lửng có ghi vào hợp đồng, giấy chứng nhận và ai thi công.' ),
				array( 'Giá căn duplex Spana Tower bao nhiêu?', 'Chủ đầu tư chưa công bố công khai. Liên hệ Hoàng Hiệp 0904 567 009 để nhận giá và mặt bằng từng căn.' ),
			),
		),
		'sources'  => array( 'https://dantri.com.vn/bat-dong-san/sun-property-ra-mat-dong-penthouse-shophouse-khoi-de-gioi-han-tai-nam-trung-tam-da-nang-20260811094649419.htm' ),
	);

	/* ---------------- 09/12 20:30 – Người nước ngoài mua căn hộ The Filmore (VN) ---------------- */
	$posts[] = array(
		'slug'     => 'nguoi-nuoc-ngoai-mua-can-ho-the-filmore',
		'title'    => 'Người nước ngoài mua căn hộ The Filmore: dự án duy nhất ở Đà Nẵng vừa được sở hữu vừa ở ngay',
		'excerpt'  => 'Người nước ngoài mua căn hộ The Filmore cần biết: ai được mua, hạn mức 30% số căn của tòa, thời hạn sở hữu 50 năm theo Luật Nhà ở 2023, các bước thanh toán và giấy tờ. Dành cho người giới thiệu bạn bè, đối tác nước ngoài và Việt kiều.',
		'keyword'  => 'người nước ngoài mua căn hộ The Filmore',
		'keywords_extra' => array( 'người nước ngoài mua nhà Đà Nẵng', 'Việt kiều mua căn hộ Đà Nẵng', 'The Filmore Đà Nẵng' ),
		'project'  => 'the-filmore-da-nang',
		'schedule' => '2026-12-09 20:30',
		'category' => 'Tin dự án',
		'tags'     => array( 'The Filmore', 'Người nước ngoài', 'Pháp lý nhà đất' ),
		'image'    => 'plugin:img/the-filmore/the-filmore-phoi-canh-ven-song-han.jpg',
		'image_alt' => 'Người nước ngoài mua căn hộ The Filmore – tòa căn hộ ven sông Hàn trên đường Bạch Đằng',
		'content'  => <<<HTML
<p><strong>Người nước ngoài mua căn hộ The Filmore</strong> được không? Được – và hiện The Filmore là dự án căn hộ duy nhất tại Đà Nẵng mà người nước ngoài vừa được sở hữu vừa nhận nhà ở ngay (Hoàng Hiệp tổng hợp, 12/2026).</p>
<p>The Filmore là dự án nhà ở thương mại tại trung tâm Hải Châu, nằm ngoài khu vực hạn chế, và người nước ngoài được mua trong hạn mức luật cho phép. Bài này tóm tắt điều kiện, hạn mức, thời hạn sở hữu và các bước thanh toán, để anh chị giới thiệu cho bạn bè, đối tác nước ngoài hoặc người thân Việt kiều. Thông tin chung của dự án xem tại trang <a href="{$fm}">The Filmore Đà Nẵng</a>; bản tiếng Anh gửi khách nước ngoài: <a href="/the-filmore-da-nang-for-foreigners/">The Filmore Da Nang for foreigners</a>.</p>
<!--hh-featured-->
<h2>Vì sao người nước ngoài mua căn hộ The Filmore?</h2>
<p>The Filmore là tòa 25 tầng, 3 tầng hầm, 206 căn ở góc Bạch Đằng – Trần Văn Trứ – Bình Minh 5, nhìn thẳng sông Hàn, gần cầu Rồng. Tòa đã hoàn thiện năm 2025, nhận nhà ngay sau khi ký, có hồ bơi vô cực tầng thượng, sky lounge, phòng gym và đơn vị quản lý vận hành chuyên nghiệp. Với khách ở nước ngoài, điểm quan trọng nhất là không phải chờ xây và có người quản lý căn hộ thay mình.</p>
<!--hh-img:img/the-filmore/the-filmore-ven-song-han-cau-rong-ve-dem.jpg|Người nước ngoài mua căn hộ The Filmore chủ yếu vì vị trí ven sông Hàn, gần cầu Rồng (ảnh chủ đầu tư)-->
<h2>Điều kiện để người nước ngoài mua căn hộ The Filmore</h2>
<p>Theo <a href="{$law_vn}">Luật Nhà ở 2023</a> (hiệu lực từ 01/8/2024), cá nhân nước ngoài được phép nhập cảnh vào Việt Nam được mua, sở hữu căn hộ trong dự án nhà ở thương mại, trừ khu vực bảo đảm quốc phòng, an ninh. Ba điểm cần nhớ:</p>
<ul>
<li><strong>Hạn mức:</strong> tổ chức, cá nhân nước ngoài sở hữu không quá 30% số căn hộ của một tòa chung cư. The Filmore có 206 căn trong một tòa, tức tối đa 61 căn cho người nước ngoài – cần chủ đầu tư xác nhận còn suất cho căn khách chọn.</li>
<li><strong>Thời hạn:</strong> cá nhân nước ngoài sở hữu tối đa 50 năm kể từ ngày được cấp giấy chứng nhận, được gia hạn theo quy định.</li>
<li><strong>Kết hôn với người Việt:</strong> cá nhân nước ngoài kết hôn với công dân Việt Nam hoặc người Việt Nam định cư ở nước ngoài được sở hữu ổn định, lâu dài như người Việt.</li>
</ul>
<h2>Việt kiều mua căn hộ The Filmore thì sao?</h2>
<p>Người Việt Nam định cư ở nước ngoài còn quốc tịch Việt Nam mua như công dân trong nước, sổ hồng sở hữu lâu dài. Người gốc Việt không còn quốc tịch Việt Nam được mua nhà gắn với đất ở trong dự án theo Luật Đất đai 2024; trường hợp này nên nhờ luật sư xem hồ sơ cụ thể trước khi đặt cọc. Khi người nước ngoài mua căn hộ The Filmore qua giới thiệu của người thân, Hiệp hay gặp nhất là trường hợp vợ hoặc chồng là người Việt – khi đó nên đứng tên theo cách được sở hữu lâu dài.</p>
<h2>Các bước thanh toán khi người nước ngoài mua căn hộ The Filmore</h2>
<table>
<thead><tr><th>Bước</th><th>Số tiền</th><th>Thời điểm</th></tr></thead>
<tbody>
<tr><td>Đặt cọc giữ căn</td><td>100 triệu đồng/căn</td><td>Khi chọn căn</td></tr>
<tr><td>Đợt 1</td><td>10%</td><td>Ký hợp đồng đặt cọc trong 7 ngày</td></tr>
<tr><td>Đợt 2</td><td>85% + 2% phí bảo trì</td><td>Ký hợp đồng mua bán trong 30 ngày, nhận bàn giao</td></tr>
<tr><td>Đợt cuối</td><td>5%</td><td>Khi nhận giấy chứng nhận</td></tr>
</tbody>
</table>
<p>Thanh toán nhanh theo lịch trên được chiết khấu 6% và miễn phí quản lý 1 năm (chính sách chủ đầu tư từ 01/11/2026). Người nước ngoài mua căn hộ The Filmore thường chuyển tiền qua tài khoản mở tại ngân hàng ở Việt Nam; ngân hàng sẽ hướng dẫn giấy tờ chuyển tiền vào. Phương án vay ngân hàng với người nước ngoài tùy chính sách từng ngân hàng.</p>
<!--hh-img:img/the-filmore/the-filmore-sanh-le-tan.jpg|Sảnh lễ tân The Filmore – nơi người nước ngoài mua căn hộ The Filmore làm thủ tục nhận nhà (ảnh chủ đầu tư)-->
<h2>Giấy tờ và lưu ý khi người nước ngoài mua căn hộ The Filmore</h2>
<ul>
<li>Hộ chiếu còn hiệu lực, được phép nhập cảnh Việt Nam; chủ đầu tư và cơ quan cấp sổ sẽ yêu cầu bản sao theo quy định.</li>
<li>Văn bản xác nhận căn đã chọn còn trong hạn mức 30% dành cho người nước ngoài.</li>
<li>Hợp đồng mua bán có bản dịch tiếng Anh để khách đọc trước; nên nhờ luật sư độc lập xem.</li>
<li>Phí quản lý, quy định cho thuê căn hộ và nghĩa vụ thuế khi cho thuê.</li>
</ul>
<h2>Giá căn hộ The Filmore</h2>
<p>Khi người nước ngoài mua căn hộ The Filmore, bảng giá của chủ đầu tư có cột giá riêng, cao hơn giá cho người Việt khoảng 5%. Theo giỏ hàng tháng 12/2026 (chưa VAT): căn 2PN chỉ từ khoảng 10,38 tỷ với khách nước ngoài (9,89 tỷ với khách Việt); căn ghép 4 phòng ngủ 144,8 m² thông thủy khoảng 26,9 tỷ và penthouse tầng 23 – 24 khoảng 45,9 tỷ (giá cho khách nước ngoài). Người nước ngoài mua căn hộ The Filmore nên xin bảng giá mới nhất trước khi chọn căn; chi tiết penthouse xem bài <a href="{$fm_ph}">penthouse The Filmore Đà Nẵng</a>. Nhận bảng giá, video căn thực tế để gửi khách nước ngoài: <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo/WhatsApp).</p>
<p class="src">Nguồn: Luật Nhà ở 2023 (Luật số 27/2023/QH15); mặt bằng và chính sách bán hàng chủ đầu tư (11/2026). Thông tin tham khảo, không phải tư vấn pháp lý.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Người nước ngoài mua căn hộ The Filmore: 30%, 50 năm',
			'desc'      => 'Người nước ngoài mua căn hộ The Filmore Đà Nẵng: điều kiện theo Luật Nhà ở 2023, hạn mức 30% số căn, sở hữu 50 năm, Việt kiều, các bước thanh toán.',
			'points'    => array(
				'The Filmore là dự án căn hộ duy nhất tại Đà Nẵng người nước ngoài vừa sở hữu được vừa ở ngay (12/2026)',
				'Người nước ngoài mua căn hộ The Filmore được, trong hạn mức 30% số căn của tòa (tối đa 61/206 căn)',
				'Cá nhân nước ngoài sở hữu tối đa 50 năm kể từ ngày cấp sổ, được gia hạn; kết hôn với người Việt được sở hữu lâu dài',
				'Thanh toán: cọc 100 triệu, 10%, 85% + 2% phí bảo trì khi nhận nhà, 5% khi nhận sổ; thanh toán nhanh chiết khấu 6%',
				'Giá cho người nước ngoài cao hơn khoảng 5%: căn 2PN chỉ từ khoảng 10,38 tỷ (chưa VAT, 12/2026)',
			),
			'faq'       => array(
				array( 'Ở Đà Nẵng có căn hộ nào người nước ngoài mua được và ở ngay?', 'Hiện (12/2026) The Filmore là dự án căn hộ duy nhất tại Đà Nẵng vừa cho người nước ngoài sở hữu vừa đã hoàn thiện, ký là nhận nhà ở ngay; các dự án khác cho người nước ngoài mua đều đang xây.' ),
				array( 'Người nước ngoài mua căn hộ The Filmore được không?', 'Được. Cá nhân nước ngoài được phép nhập cảnh Việt Nam được mua căn hộ The Filmore trong hạn mức 30% số căn của tòa theo Luật Nhà ở 2023.' ),
				array( 'Người nước ngoài mua căn hộ The Filmore được sở hữu bao lâu?', 'Tối đa 50 năm kể từ ngày cấp giấy chứng nhận, được gia hạn; nếu kết hôn với công dân Việt Nam thì được sở hữu ổn định lâu dài.' ),
				array( 'Việt kiều mua căn hộ The Filmore có được sở hữu lâu dài không?', 'Việt kiều còn quốc tịch Việt Nam mua như công dân trong nước, sở hữu lâu dài. Người gốc Việt không còn quốc tịch nên nhờ luật sư xác nhận theo Luật Đất đai 2024.' ),
				array( 'Người nước ngoài mua căn hộ The Filmore có phải trả giá cao hơn không?', 'Có, cao hơn khoảng 5%: bảng giá chủ đầu tư có cột riêng cho người nước ngoài (VD căn 2PN chỉ từ khoảng 10,38 tỷ so với 9,89 tỷ cho khách Việt, chưa VAT, 12/2026). Liên hệ Hoàng Hiệp 0904 567 009 để nhận bảng giá hiện hành.' ),
			),
		),
		'sources'  => array( $law_vn, $law_en ),
	);

	/* ---------------- 10/12 14:00 – Căn tầng 25 Cora Tower ---------------- */
	$cr = '/du-an/cora-tower/';
	$posts[] = array(
		'slug'     => 'can-tang-25-cora-tower',
		'title'    => 'Căn tầng 25 Cora Tower: 48 căn tầng đỉnh hai tòa A1, A2, diện tích 51,9 – 88,6 m²',
		'excerpt'  => 'Căn tầng 25 Cora Tower là tầng trên cùng của hai tòa A1, A2 tại giao lộ Nguyễn Phước Lan – 29/3: 48 căn 1PN đến 2PN+1, thông thủy 51,9 – 88,6 m², có bản gợi ý thêm phòng ngủ. Cơ cấu căn, cách chọn và chính sách.',
		'keyword'  => 'căn tầng 25 Cora Tower',
		'keywords_extra' => array( 'tầng đỉnh Cora Tower', 'penthouse Cora Tower', 'Cora Tower Sun NeO City' ),
		'project'  => 'cora-tower',
		'schedule' => '2026-12-10 14:00',
		'rev'      => 2, // 02/01/2027: link bài penthouse Cora Tower A1 hay A2.
		'category' => 'Tin dự án',
		'tags'     => array( 'Cora Tower', 'Penthouse', 'Sun NeO City' ),
		'image'    => 'plugin:img/tin-tuc/gia-cora-tower-sun-neo-city.jpg',
		'image_alt' => 'Căn tầng 25 Cora Tower – hai tòa A1, A2 tại trung tâm Sun NeO City, Hòa Xuân (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p><strong>Căn tầng 25 Cora Tower</strong> là nhóm căn ở tầng trên cùng của hai tòa A1, A2 – vị trí cao nhất của dự án nằm giữa khu đô thị Sun NeO City, giao lộ Nguyễn Phước Lan – đường 29/3. Theo bộ layout penthouse chủ đầu tư gửi tháng 11/2026, tầng 25 có 48 căn (mỗi tòa 24 căn), từ 1PN đến 2PN+1, diện tích thông thủy 51,9 – 88,6 m². Thông tin chung xem tại trang <a href="{$cr}">dự án Cora Tower</a>.</p>
<!--hh-featured-->
<h2>Cơ cấu căn tầng 25 Cora Tower</h2>
<p>Bản vẽ Cora ghi hai số cho mỗi căn mà không ghi tên; theo cách ghi của chủ đầu tư ở các layout khác, số nhỏ là thông thủy và số lớn là tim tường. Bảng dưới dùng số thông thủy.</p>
<table>
<thead><tr><th>Loại căn</th><th>Tòa A1</th><th>Tòa A2</th><th>Thông thủy</th></tr></thead>
<tbody>
<tr><td>1PN</td><td>16 căn</td><td>18 căn</td><td>51,9 – 88,6 m²</td></tr>
<tr><td>1PN+1</td><td>3 căn</td><td>1 căn</td><td>52,5 – 67,1 m²</td></tr>
<tr><td>2PN</td><td>4 căn</td><td>4 căn</td><td>59,3 – 71,3 m²</td></tr>
<tr><td>2PN+1</td><td>1 căn</td><td>1 căn</td><td>81,8 m²</td></tr>
</tbody>
</table>
<p>Điểm đáng chú ý: căn tầng 25 Cora Tower có một số căn 1PN rất rộng, 87 – 88,6 m² thông thủy – lớn hơn nhiều căn 2PN. Đây thường là căn góc, phù hợp người ở một mình hoặc cặp đôi muốn phòng khách lớn.</p>
<!--hh-img:img/tin-tuc/mat-bang-cora-tower.jpg|Mặt bằng tổng thể hai tòa A1, A2 – vị trí căn tầng 25 Cora Tower ở giao lộ Nguyễn Phước Lan – 29/3 (bản vẽ chủ đầu tư)-->
<h2>Bản gợi ý thêm phòng ngủ cho căn tầng 25 Cora Tower</h2>
<p>Chủ đầu tư gửi kèm một bản gợi ý cho tầng 25 tòa A1: giữ nguyên diện tích từng căn nhưng mỗi căn tăng thêm một phòng ngủ, có vẽ cầu thang trong căn. Theo bản này, căn 1PN thành 2PN+1, căn 2PN thành 3PN, căn 2PN+1 và các căn 1PN lớn thành 3PN+1. Hiện chưa có bản vẽ tầng lửng của Cora, nên chưa biết phòng tăng thêm nằm ở tầng lửng rộng bao nhiêu.</p>
<p>Khi khách hỏi Hiệp về căn tầng 25 Cora Tower, Hiệp đề nghị xin chủ đầu tư bản tầng lửng và chiều cao tầng trước, vì đó là phần quyết định căn có thật sự thêm được phòng hay không.</p>
<h2>Vị trí và tầm nhìn</h2>
<p>Cora Tower nằm ở trung tâm Sun NeO City, khu đô thị ven sông Cẩm Lệ phía Nam Đà Nẵng, kết nối trung tâm qua cầu Hòa Xuân và trục Nguyễn Phước Lan, 29/3. Ở tầng 25 – tầng cao nhất của dự án – tầm nhìn mở về phía sông, núi Ngũ Hành Sơn và biển; hướng cụ thể từng căn xem trên mặt bằng tầng.</p>
<!--hh-img:img/hoa-xuan/hoa-xuan-flycam-8-2025-toan-canh-ven-song-cam-le.jpg|Toàn cảnh ven sông Cẩm Lệ khu Hòa Xuân – tầm nhìn từ căn tầng 25 Cora Tower (ảnh flycam 8/2025)-->
<h2>Giá và chính sách căn tầng 25 Cora Tower</h2>
<p>Giá căn tầng 25 Cora Tower từng căn: liên hệ. Theo chính sách tháng 11/2026, căn tầng đỉnh Cora đặt cọc 300 triệu, vay tối đa 70% có hỗ trợ lãi suất 24 tháng và chương trình Sun Early Key – thanh toán đủ 70% là nhận nhà; mức chiết khấu thanh toán sớm thay đổi theo tháng, Hiệp gửi bản hiện hành khi anh chị cần. Bàn giao dự kiến 30/7/2027. Dòng penthouse – shophouse giới hạn của Sun Property được <a href="https://dantri.com.vn/bat-dong-san/sun-property-ra-mat-dong-penthouse-shophouse-khoi-de-gioi-han-tai-nam-trung-tam-da-nang-20260811094649419.htm">Dân trí</a> đưa tin từ tháng 8/2026.</p>
<h2>Có nên chọn căn tầng đỉnh?</h2>
<ul>
<li><strong>Hợp:</strong> người mua để ở lâu dài muốn tầm nhìn thoáng, ít căn chung tầng hơn tầng điển hình; người cần thêm phòng nếu phương án gợi ý được chủ đầu tư xác nhận.</li>
<li><strong>Cân nhắc:</strong> phần chênh giá so với căn cùng loại tầng thấp, khả năng chống nóng, chống thấm của tầng mái.</li>
</ul>
<p>So sánh với Spana và S-Light, anh chị xem bài <a href="{$neo}">penthouse Sun NeO City</a>; nên chọn tòa A1 hay A2 xem ở bài <a href="/penthouse-cora-tower-a1-hay-a2/">penthouse Cora Tower A1 hay A2</a>. Nhận mặt bằng tầng 25 hai tòa và bảng giá: <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: bộ layout tầng 25 tòa A1, A2 Cora Tower của chủ đầu tư (11/2026); chính sách bán hàng Cora Tower 11/2026. Thông số chính thức theo hợp đồng mua bán.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Căn tầng 25 Cora Tower: 48 căn, 51,9 – 88,6 m²',
			'desc'      => 'Căn tầng 25 Cora Tower: 48 căn tầng đỉnh tòa A1, A2, 1PN đến 2PN+1, thông thủy 51,9 – 88,6 m², bản gợi ý thêm phòng ngủ, đặt cọc 300 triệu.',
			'points'    => array(
				'Căn tầng 25 Cora Tower: 48 căn trên tầng cao nhất hai tòa A1, A2 (24 căn mỗi tòa)',
				'1PN 51,9 – 88,6 m², 1PN+1 52,5 – 67,1 m², 2PN 59,3 – 71,3 m², 2PN+1 81,8 m² thông thủy',
				'Có bản gợi ý thêm một phòng ngủ mỗi căn; chưa có bản vẽ tầng lửng',
				'Đặt cọc 300 triệu, vay 70% hỗ trợ lãi 24 tháng; giá từng căn liên hệ',
			),
			'faq'       => array(
				array( 'Căn tầng 25 Cora Tower có bao nhiêu căn?', 'Căn tầng 25 Cora Tower có 48 căn: tòa A1 24 căn, tòa A2 24 căn, theo bộ layout chủ đầu tư tháng 11/2026.' ),
				array( 'Căn tầng 25 Cora Tower rộng bao nhiêu?', 'Thông thủy 51,9 – 88,6 m²: căn 1PN đến 88,6 m², 2PN 59,3 – 71,3 m², 2PN+1 81,8 m².' ),
				array( 'Căn tầng 25 Cora Tower có làm duplex được không?', 'Chủ đầu tư có bản gợi ý thêm một phòng ngủ mỗi căn tòa A1, có cầu thang trong căn; chưa có bản vẽ tầng lửng, cần chủ đầu tư xác nhận.' ),
				array( 'Đặt cọc căn tầng 25 Cora Tower bao nhiêu?', 'Theo chính sách tháng 11/2026, đặt cọc 300 triệu; vay tối đa 70% với hỗ trợ lãi suất 24 tháng.' ),
			),
		),
		'sources'  => array( 'https://dantri.com.vn/bat-dong-san/sun-property-ra-mat-dong-penthouse-shophouse-khoi-de-gioi-han-tai-nam-trung-tam-da-nang-20260811094649419.htm' ),
	);

	/* ---------------- 10/12 20:30 – The Filmore Da Nang penthouse (EN) ---------------- */
	$posts[] = array(
		'slug'     => 'the-filmore-da-nang-penthouse',
		'title'    => 'The Filmore Da Nang Penthouse: Four Duplex Homes Above the Han River',
		'excerpt'  => 'The Filmore Da Nang penthouse collection: four duplex penthouses on levels 21 – 24, 218.8 – 269.1 m² with four bedrooms, views of the Han River, Dragon Bridge and My Khe Beach, ready to move in. Layouts, rules for foreign buyers and how to arrange a viewing.',
		'keyword'  => 'The Filmore Da Nang penthouse',
		'keywords_extra' => array( 'Da Nang penthouse for sale', 'Han River penthouse', 'luxury apartment Da Nang' ),
		'project'  => 'the-filmore-da-nang',
		'schedule' => '2026-12-10 20:30',
		'category' => 'Tin dự án',
		'tags'     => array( 'English', 'The Filmore', 'Penthouse' ),
		'image'    => 'plugin:img/the-filmore/the-filmore-ven-song-han-cau-rong-ve-dem.jpg',
		'image_alt' => 'The Filmore Da Nang penthouse – tower on the Han River near the Dragon Bridge at night',
		'content'  => <<<HTML
<div lang="en">
<p><strong>The Filmore Da Nang penthouse</strong> collection sits in the only apartment project in Da Nang that foreigners can own and move into immediately (Hoang Hiep market review, 12/2026), and it is one of the smallest in the city: just four duplex homes on levels 21 to 24 of a completed 25-storey tower on Bach Dang Street, directly facing the Han River. Each has four bedrooms across two floors, a double-height living room and views over the river, the Dragon Bridge and towards My Khe Beach. The building was finished in 2025, so buyers inspect the actual home and can move in after signing. More on the building: <a href="{$fm}">The Filmore Da Nang project page</a>.</p>
<!--hh-featured-->
<h2>The Filmore Da Nang penthouse at a glance</h2>
<table>
<thead><tr><th>Type</th><th>Levels</th><th>Gross area</th><th>Net area</th><th>Bedrooms</th></tr></thead>
<tbody>
<tr><td>Large penthouse (2 homes)</td><td>21 – 22</td><td>269.1 m²</td><td>254 m²</td><td>4 + study</td></tr>
<tr><td>Penthouse (2 homes)</td><td>23 – 24</td><td>218.8 m²</td><td>206.4 m²</td><td>4</td></tr>
</tbody>
</table>
<p>Figures come from the developer's floor plans; the areas in the Sale and Purchase Agreement are the official ones.</p>
<!--hh-img:img/the-filmore/the-filmore-layout-penthouse-ph1.jpg|The Filmore Da Nang penthouse floor plan, levels 21 – 22: 269.1 m² gross, 254 m² net (developer drawing)-->
<h2>Inside a The Filmore Da Nang penthouse</h2>
<p><strong>Large penthouse (levels 21 – 22).</strong> The lower floor holds the living room with a kitchen island and a dining table for about eight, a corner balcony, the master bedroom with a bathtub and a separate study. Upstairs are a junior master, two further bedrooms, two bathrooms and a balcony. Above the living room the upper floor is left open, giving a double-height space with river light.</p>
<p><strong>Penthouse (levels 23 – 24).</strong> Living, kitchen-dining and the master bedroom are on the lower floor; the junior master and two bedrooms are upstairs. The split works well for multi-generation families, or for owners who host guests while keeping a private floor.</p>
<!--hh-img:img/the-filmore/the-filmore-layout-penthouse-ph2.jpg|The Filmore Da Nang penthouse plan, levels 23 – 24: 218.8 m² gross with a double-height living room (developer drawing)-->
<h2>Building and services</h2>
<ul>
<li>Address: Bach Dang – Tran Van Tru – Binh Minh 5, Hai Chau, the commercial heart of Da Nang.</li>
<li>Rooftop infinity pool, sky lounge and gym; floor-to-ceiling Low-E glazing.</li>
<li>Professional building management; one year of free management fees under the November 2026 policy.</li>
<li>Penthouses are handed over with a basic fit-out according to the developer's specification sheet, which we send on request.</li>
</ul>
<!--hh-img:img/the-filmore/the-filmore-ho-boi-vo-cuc-rooftop.jpg|Rooftop infinity pool just above The Filmore Da Nang penthouse floors (developer photo)-->
<h2>Can foreigners buy a The Filmore Da Nang penthouse?</h2>
<p>Yes. Under Vietnam's <a href="{$law_en}">Housing Law 2023</a>, foreign individuals permitted to enter Vietnam may own apartments in commercial projects such as The Filmore, within the building's 30% foreign quota and for up to 50 years from the issue of the ownership certificate, extendable under the law. Foreigners married to Vietnamese citizens may own long term. Because the quota is counted per building, the developer must confirm in writing that a foreign allocation is available for the penthouse you choose. Our full guide: <a href="/the-filmore-da-nang-for-foreigners/">The Filmore Da Nang for foreigners</a>.</p>
<h2>Price and payment</h2>
<p>In the December 2026 price list, a The Filmore Da Nang penthouse on levels 23 – 24 (218.8 m² gross, 206.4 m² net) is about VND 45.9 billion for foreign buyers, before VAT. The larger penthouses on levels 21 – 22 are quoted on request. The fast-payment schedule – VND 100 million reservation, 10% within 7 days, 85% plus the 2% maintenance fund at handover, 5% on the certificate – earns a 6% discount.</p>
<h2>Our view</h2>
<p>With only four homes, a The Filmore Da Nang penthouse suits buyers who want a finished, managed home on the river rather than a short-term trade. When Hiệp shows these homes, two things are compared first: how much daylight the double-height void brings into the living room, and how each balcony lines up with the Dragon Bridge – two penthouses of the same size can feel very different. Vietnamese-speaking family members can read our <a href="{$fm_ph}">Vietnamese article on these penthouses</a>.</p>
{$cta_fm_en}
<p class="src">Sources: developer floor plans for levels 21 – 24 and sales policy (November 2026); Housing Law 2023 (Law No. 27/2023/QH15); project overview on <a href="https://cafeland.vn/du-an/can-ho-the-filmore-da-nang-3101.html">CafeLand</a>. Prices on request; general information only.</p>
</div>
HTML
		,
		'seo'      => array(
			'seo_title' => 'The Filmore Da Nang Penthouse: 4 Duplex Homes 2026',
			'desc'      => 'The Filmore Da Nang penthouse: four duplex homes on levels 21 – 24, 218.8 – 269.1 m², four bedrooms, Han River and Dragon Bridge views, ready to move in.',
			'points'    => array(
				'The Filmore Da Nang penthouse: only four duplex homes on levels 21 – 24',
				'218.8 – 269.1 m² gross (206.4 – 254 m² net), four bedrooms, double-height living room',
				'Views of the Han River, Dragon Bridge and towards My Khe Beach; building completed in 2025',
				'Open to foreign buyers within the 30% quota; price on request',
			),
			'faq'       => array(
				array( 'How many units are in The Filmore Da Nang penthouse collection?', 'Four duplex penthouses: two on levels 21 – 22 (269.1 m² gross) and two on levels 23 – 24 (218.8 m² gross).' ),
				array( 'How many bedrooms does a The Filmore Da Nang penthouse have?', 'Four bedrooms across two floors; the larger penthouses on levels 21 – 22 also have a study.' ),
				array( 'Can a foreigner buy a The Filmore Da Nang penthouse?', 'Yes, within the building’s 30% foreign quota and for up to 50 years, extendable, under the Housing Law 2023.' ),
				array( 'What is the price of a The Filmore Da Nang penthouse?', 'Prices are on request. Contact Hoang Hiep via Zalo/WhatsApp +84 904 567 009 for the current quote and a private viewing.' ),
			),
		),
		'sources'  => array( $law_en, 'https://cafeland.vn/du-an/can-ho-the-filmore-da-nang-3101.html' ),
	);

	/* ---------------- 11/12 09:30 – Căn tầng 22 S-Light Tower ---------------- */
	$sl = '/du-an/s-light-tower/';
	$posts[] = array(
		'slug'     => 'can-tang-22-s-light-tower',
		'rev'      => 3, // 26/12: chiết khấu thanh toán sớm tháng 01/2027. // 25/12: link trang Penthouse S-Light Tower.
		'title'    => 'Căn tầng 22 S-Light Tower: 32 căn tầng đỉnh nhìn ba sông Hàn – Cẩm Lệ – Đô Tỏa',
		'excerpt'  => 'Căn tầng 22 S-Light Tower là tầng trên cùng hai tòa SL1, SL2: 32 căn thông thủy 57,6 – 95,1 m², bản vẽ ghi rõ ba hướng nhìn sông Hàn, sông Cẩm Lệ và sông Đô Tỏa. Diện tích từng nhóm căn, hướng nhìn, chính sách.',
		'keyword'  => 'căn tầng 22 S-Light Tower',
		'keywords_extra' => array( 'tầng đỉnh S-Light Tower', 'penthouse S-Light Tower', 'view ba sông Đà Nẵng' ),
		'project'  => 's-light-tower',
		'schedule' => '2026-12-11 09:30',
		'category' => 'Tin dự án',
		'tags'     => array( 'S-Light Tower', 'Penthouse', 'Sun NeO City' ),
		'image'    => 'plugin:img/s-light-tower/s-light-tower-tien-do-11-2026-flycam-ven-song-han.jpg',
		'image_alt' => 'Căn tầng 22 S-Light Tower – khu đất hai tòa SL1, SL2 bên sông Hàn nhìn từ flycam (ảnh thực tế 11/2026)',
		'content'  => <<<HTML
<p><strong>Căn tầng 22 S-Light Tower</strong> là nhóm căn ở tầng trên cùng của hai tòa SL1, SL2 – dự án duy nhất ở Sun NeO City mà bản vẽ chủ đầu tư ghi rõ ba hướng nhìn sông: sông Hàn, sông Cẩm Lệ và sông Đô Tỏa. Theo bộ layout penthouse tháng 11/2026, tầng 22 có 32 căn (mỗi tòa 16 căn), diện tích thông thủy 57,6 – 95,1 m². Thông tin chung xem tại trang <a href="{$sl}">dự án S-Light Tower</a>.</p>
<!--hh-featured-->
<h2>Căn tầng 22 S-Light Tower có bao nhiêu căn, rộng bao nhiêu?</h2>
<p>Bản vẽ S-Light ghi rõ "thông thủy" cho từng căn; hai tòa có diện tích giống hệt nhau. Bản vẽ không ghi loại phòng ngủ, nên bảng dưới chia theo nhóm diện tích:</p>
<table>
<thead><tr><th>Nhóm diện tích (thông thủy)</th><th>Số căn mỗi tòa</th><th>Tổng hai tòa</th></tr></thead>
<tbody>
<tr><td>57,6 m²</td><td>4</td><td>8</td></tr>
<tr><td>59,0 m²</td><td>4</td><td>8</td></tr>
<tr><td>69,3 m²</td><td>1</td><td>2</td></tr>
<tr><td>76,0 m²</td><td>3</td><td>6</td></tr>
<tr><td>85,4 m²</td><td>3</td><td>6</td></tr>
<tr><td>95,1 m²</td><td>1</td><td>2</td></tr>
</tbody>
</table>
<p>So với cả dự án (căn từ 33,3 m²), căn tầng 22 S-Light Tower không có studio; căn nhỏ nhất 57,6 m² và căn lớn nhất 95,1 m² – trùng với căn 3PN góc lớn nhất của dự án.</p>
<!--hh-img:img/s-light-tower/s-light-tower-tien-do-11-2026-flycam-song-han-son-tra.jpg|Hướng sông Hàn – một trong ba hướng nhìn ghi trên bản vẽ căn tầng 22 S-Light Tower (ảnh flycam 11/2026)-->
<h2>Ba hướng nhìn sông</h2>
<p>Bản vẽ tầng 22 ghi: phía đường Nguyễn Đình Thi nhìn sông Hàn; cạnh tòa SL1 nhìn sông Cẩm Lệ; cạnh tòa SL2 nhìn sông Đô Tỏa. Đường 29/3 chạy giữa hai tòa. Như vậy cùng là căn tầng 22 S-Light Tower, căn ở mỗi tòa có hướng sông riêng – khách thích hoàng hôn trên sông Cẩm Lệ nên xem căn phía SL1, khách muốn nhìn về trung tâm qua sông Hàn nên xem căn phía Nguyễn Đình Thi.</p>
<p>Khi gửi mặt bằng căn tầng 22 S-Light Tower cho khách, Hiệp luôn khoanh thêm vị trí căn trên bản vẽ tổng để khách thấy căn đó hướng về con sông nào, vì nhóm 76 m² và 85,4 m² có căn ở cả hai phía.</p>
<!--hh-img:img/s-light-tower/s-light-tower-tien-do-11-2026-flycam-toan-canh-khu-do-thi.jpg|Toàn cảnh khu đô thị quanh căn tầng 22 S-Light Tower – ngã ba sông Hàn, Cẩm Lệ, Đô Tỏa (ảnh flycam 11/2026)-->
<h2>Tiến độ và chính sách</h2>
<p>Tháng 11/2026, S-Light Tower đang thi công phần ngầm hai tháp: hố đào có hệ giằng chống thép, đã dựng 2 cẩu tháp. Dự án gồm hai tòa 22 tầng nổi, 3 tầng hầm, gần 800 căn hộ, ra mắt tháng 6/2026 như <a href="https://cafef.vn/sun-property-ra-mat-s-light-tower-tam-diem-vuong-khi-trung-tam-nam-da-nang-188260622082242751.chn">CafeF</a> đưa tin.</p>
<p>Căn tầng đỉnh S-Light áp dụng chính sách bán hàng 01/SL (từ 17/8/2026), đặt cọc 300 triệu; chương trình hiện có Early Bird 3%, chiết khấu thêm khi không vay và thanh toán sớm 95% chiết khấu 8,5% (hạn 25/01/2027, các mức trừ nối tiếp theo điều kiện). Giá căn tầng 22 S-Light Tower từng căn: liên hệ; căn hộ thường của dự án chỉ từ khoảng 3,01 tỷ (căn 1PN+ 49,3 m², gồm VAT và phí bảo trì, trước chiết khấu).</p>
<h2>Có nên chọn căn tầng 22 S-Light Tower?</h2>
<p>Căn tầng đỉnh thường ít căn chung tầng hơn tầng điển hình và không bị tòa khác che tầm nhìn. Đổi lại, giá thường cao hơn căn cùng diện tích ở tầng thấp, và tầng mái cần được chống nóng, chống thấm tốt. Vì vậy trước khi chọn căn tầng 22 S-Light Tower, anh chị nên so tổng giá với căn cùng nhóm diện tích ở tầng 15 – 20 để thấy rõ phần trả thêm cho tầm nhìn.</p>
<ul>
<li><strong>Hợp:</strong> người muốn tầm nhìn sông rộng nhất dự án, diện tích từ 57,6 m² trở lên; người mua để ở lâu dài hoặc giữ tài sản.</li>
<li><strong>Cần hỏi thêm:</strong> loại phòng ngủ từng căn (bản vẽ chưa ghi), chênh giá so với tầng thấp, chống nóng – chống thấm tầng mái, phí quản lý.</li>
</ul>
<p>Số căn, diện tích, hướng nhìn và mặt bằng từng tòa SL1, SL2 tổng hợp tại trang <a href="/du-an/penthouse-s-light-tower/">penthouse S-Light Tower</a>.</p>
<p>So sánh với tầng đỉnh Spana và Cora, anh chị xem bài <a href="{$neo}">penthouse Sun NeO City</a>. Nhận mặt bằng tầng 22 và vị trí từng căn: <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: bộ layout tầng 22 S-Light Tower của chủ đầu tư (11/2026); chính sách bán hàng 01/SL; ảnh flycam tiến độ 11/2026. Thông số chính thức theo hợp đồng mua bán.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Căn tầng 22 S-Light Tower: 32 căn view 3 sông',
			'desc'      => 'Căn tầng 22 S-Light Tower: 32 căn tầng đỉnh tòa SL1, SL2, thông thủy 57,6 – 95,1 m², ba hướng sông Hàn, Cẩm Lệ, Đô Tỏa; cọc 300 triệu.',
			'points'    => array(
				'Căn tầng 22 S-Light Tower: 32 căn trên tầng cao nhất hai tòa SL1, SL2 (16 căn mỗi tòa)',
				'Thông thủy 57,6 – 95,1 m², không có studio; hai tòa diện tích giống nhau',
				'Bản vẽ ghi ba hướng nhìn: sông Hàn, sông Cẩm Lệ, sông Đô Tỏa',
				'CSBH 01/SL, đặt cọc 300 triệu; giá từng căn liên hệ',
			),
			'faq'       => array(
				array( 'Căn tầng 22 S-Light Tower có bao nhiêu căn?', 'Căn tầng 22 S-Light Tower có 32 căn: mỗi tòa SL1, SL2 có 16 căn, diện tích hai tòa giống nhau.' ),
				array( 'Căn tầng 22 S-Light Tower rộng bao nhiêu?', 'Thông thủy 57,6 – 95,1 m², gồm các nhóm 57,6; 59,0; 69,3; 76,0; 85,4 và 95,1 m².' ),
				array( 'Căn tầng 22 S-Light Tower nhìn ra đâu?', 'Bản vẽ chủ đầu tư ghi ba hướng: sông Hàn phía đường Nguyễn Đình Thi, sông Cẩm Lệ phía tòa SL1, sông Đô Tỏa phía tòa SL2.' ),
				array( 'Đặt cọc căn tầng 22 S-Light Tower bao nhiêu?', 'Theo chính sách bán hàng 01/SL, đặt cọc 300 triệu; liên hệ Hoàng Hiệp 0904 567 009 để nhận giá từng căn.' ),
			),
		),
		'sources'  => array( 'https://cafef.vn/sun-property-ra-mat-s-light-tower-tam-diem-vuong-khi-trung-tam-nam-da-nang-188260622082242751.chn' ),
	);

	return $posts;
}

/* =========================================================================
 * Shophouse / shop khối đế theo từng dự án (anh Hiệp 07/12/2026: "Thêm các bài về khối đế").
 * Số liệu lấy từ dữ liệu dự án trên web (giỏ hàng, chính sách, bản vẽ chủ đầu tư, báo chí); không mã căn,
 * không đăng nguyên bảng giá, giá ghi "khoảng / chỉ từ / tham khảo".
 * ========================================================================= */
add_filter( 'hh_news_posts', 'hh_posts_shop_khoi_de_du_an' );
function hh_posts_shop_khoi_de_du_an( $posts ) {
	$tong   = '/shop-khoi-de-da-nang-co-nen-dau-tu/';
	$dantri = 'https://dantri.com.vn/bat-dong-san/sun-property-ra-mat-dong-penthouse-shophouse-khoi-de-gioi-han-tai-nam-trung-tam-da-nang-20260811094649419.htm';
	$cta    = '<p>Nhận mặt bằng, danh sách shop còn trống và chính sách mới nhất: <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>';
	$hoi    = '<ul>
<li><strong>Thời hạn sở hữu shop:</strong> sở hữu lâu dài hay có thời hạn – ghi rõ trong hợp đồng mua bán và giấy chứng nhận.</li>
<li><strong>Ngành nghề được kinh doanh:</strong> có hạn chế nhà hàng nấu nướng, karaoke, quán bar hay không; có được đặt biển hiệu ra mặt đường không.</li>
<li><strong>Phí quản lý:</strong> đơn giá phí quản lý shop thường khác căn hộ; hỏi luôn phí điện nước kinh doanh, phí gửi xe cho khách.</li>
<li><strong>Lối đi và giờ mở cửa:</strong> shop có cửa riêng ra mặt đường hay chỉ mở vào sảnh, khung giờ hoạt động theo nội quy tòa nhà.</li>
<li><strong>Bàn giao:</strong> bàn giao thô hay hoàn thiện, đã có sẵn đường cấp thoát nước, hút mùi, điện 3 pha chưa.</li>
</ul>';

	/* ---------------- 11/12 14:00 – Shop khối đế Cora Tower ---------------- */
	$posts[] = array(
		'slug'     => 'shop-khoi-de-cora-tower',
		'rev'      => 3, // 25/12 tối: số shop theo tài liệu đào tạo CĐT. // 25/12: link bài Shop khối đế S-Light Tower.
		'title'    => 'Shop khối đế Cora Tower: 5 shop tầng 1 tòa A2, 43,8 – 87,3 m², khoảng 5,17 – 9,12 tỷ',
		'excerpt'  => 'Shop khối đế Cora Tower tại giao lộ Nguyễn Phước Lan – đường 29/3, trung tâm Sun NeO City: giỏ hàng 5 shop tầng 1 tòa A2, diện tích, giá tham khảo, chính sách CSƯĐ 06, tiến độ thanh toán và những điều cần hỏi trước khi mua.',
		'keyword'  => 'shop khối đế Cora Tower',
		'keywords_extra' => array( 'shophouse Sun NeO City', 'shop tầng 1 Cora Tower', 'kinh doanh khối đế Hòa Xuân' ),
		'project'  => 'cora-tower',
		'schedule' => '2026-12-11 14:00',
		'category' => 'Tin dự án',
		'tags'     => array( 'Cora Tower', 'Shophouse', 'Sun NeO City' ),
		'image'    => 'plugin:img/tin-tuc/chinh-sach-cora-tower-11-2026.jpg',
		'image_alt' => 'Shop khối đế Cora Tower – tầng đế tòa tháp tại giao lộ Nguyễn Phước Lan – đường 29/3, Sun NeO City',
		'content'  => <<<HTML
<p><strong>Shop khối đế Cora Tower</strong> là dòng sản phẩm kinh doanh ở tầng 1 của hai tòa A1, A2, nằm đúng giao lộ Nguyễn Phước Lan – đường 29/3, trung tâm khu đô thị Sun NeO City (Hòa Xuân). Giỏ hàng tháng 11/2026 có 5 shop tầng 1 tòa A2, diện tích thông thủy 43,8 – 87,3 m², giá khoảng 5,17 – 9,12 tỷ đã gồm VAT và phí bảo trì. Bài này tóm tắt thông số, chính sách và những câu cần hỏi trước khi xuống cọc. Thông tin chung của dự án xem tại trang <a href="/du-an/cora-tower/">Cora Tower</a>.</p>
<!--hh-featured-->
<h2>Shop khối đế Cora Tower nằm ở đâu?</h2>
<p>Cora Tower gồm hai tòa A1, A2, mỗi tòa 616 căn hộ điển hình (28 căn mỗi tầng), dự kiến bàn giao 30/7/2027. Tầng đế mỗi tòa dành cho shop mặt đường. Vị trí giao lộ hai trục chính của Sun NeO City giúp shop nhận cả hai nguồn khách: cư dân trong hơn 1.200 căn hộ của hai tòa và người đi lại trên trục Nguyễn Phước Lan nối cầu Hòa Xuân với khu Nam Hòa Xuân.</p>
<p>Sun Property đưa shop khối đế Cora Tower vào đợt mở bán penthouse – shophouse khối đế giới hạn từ tháng 8/2026, cùng với Spana Tower và S-Light Tower, theo <a href="{$dantri}">Dân trí</a>.</p>
<!--hh-img:img/tin-tuc/gia-cora-tower-sun-neo-city.jpg|Shop khối đế Cora Tower nằm ở tầng đế hai tòa A1, A2 tại trung tâm Sun NeO City (phối cảnh chủ đầu tư)-->
<p>Theo tài liệu đào tạo shop khối đế – penthouse Nam Đà Nẵng của chủ đầu tư (28/7/2026), shop khối đế Cora Tower có tổng 62 shop, nhiều nhất trong ba dự án Cora, Spana, S-Light:</p>
<table>
<thead><tr><th>Tòa</th><th>Mặt đường Nguyễn Phước Lan và 29/3</th><th>Nội khu</th><th>Tổng</th></tr></thead>
<tbody>
<tr><td>A1</td><td>19</td><td>13</td><td>32</td></tr>
<tr><td>A2</td><td>18</td><td>12</td><td>30</td></tr>
<tr><td>Tổng</td><td>37</td><td>25</td><td>62</td></tr>
</tbody>
</table>
<h2>Giỏ hàng shop khối đế Cora Tower tháng 11/2026</h2>
<table>
<thead><tr><th>Diện tích thông thủy</th><th>Giá tham khảo (gồm VAT &amp; phí bảo trì)</th><th>Đơn giá quy đổi</th></tr></thead>
<tbody>
<tr><td>Khoảng 44 – 53 m²</td><td>Chỉ từ khoảng 5,17 tỷ</td><td>Khoảng 98 – 134 triệu/m²</td></tr>
<tr><td>Khoảng 73 m²</td><td>Khoảng 8,0 tỷ</td><td>Khoảng 110 triệu/m²</td></tr>
<tr><td>Khoảng 87 m²</td><td>Khoảng 9,1 tỷ</td><td>Khoảng 104 triệu/m²</td></tr>
</tbody>
</table>
<p>Đơn giá chênh nhau khá nhiều giữa các shop vì mặt tiền, vị trí góc và chiều sâu khác nhau – shop nhỏ nhất không phải shop rẻ nhất. Giỏ hàng thay đổi theo từng đợt; số shop còn lại cần kiểm tra lại trước khi tư vấn.</p>
<h2>Chính sách shop khối đế Cora Tower (CSƯĐ 06)</h2>
<p>Theo chính sách ưu đãi CSƯĐ 06 áp dụng cho shop khối đế A1, A2 từ 17/8/2026:</p>
<ul>
<li>Early Bird 3% (có thời hạn – cần hỏi còn áp dụng không) và hỗ trợ nội thất kinh doanh 4%.</li>
<li>Đặt cọc 300 triệu đồng mỗi shop.</li>
<li>Tiến độ chuẩn: cọc → 15% → mỗi quý 10% đến 70% (nhận nhà dự kiến 31/10/2027) → 5% mỗi 4 tháng → 5% khi nhận sổ.</li>
<li>Không vay ngân hàng được chiết khấu thêm theo chính sách tháng; mức thanh toán sớm thay đổi theo từng tháng.</li>
</ul>
<p>Chi tiết các mức chiết khấu căn hộ và shop xem bài <a href="/chinh-sach-ban-hang-cora-tower-thang-11-2026/">chính sách bán hàng Cora Tower tháng 11/2026</a>. Chính sách có hạn theo tháng, Hiệp luôn hỏi lại chủ đầu tư trước khi báo khách.</p>
<h2>Ai nên mua shop khối đế Cora Tower?</h2>
<p>Shop khối đế Cora Tower hợp hai nhóm khách. Nhóm thứ nhất là người muốn tự kinh doanh dịch vụ phục vụ cư dân: cà phê, cửa hàng tiện lợi, nhà thuốc, phòng khám nha khoa, tiệm giặt, salon. Hơn 1.200 hộ trong hai tòa là lượng khách ổn định ngay dưới chân nhà. Nhóm thứ hai là nhà đầu tư cho thuê dài hạn: khách thuê thường là chuỗi bán lẻ, F&amp;B, ngân hàng – nhưng dòng tiền chỉ ổn khi khu đô thị đông dân, nên cần tính giai đoạn trống mặt bằng 1 – 2 năm đầu sau bàn giao.</p>
<h2>So với mua căn hộ Cora Tower</h2>
<p>Cùng khoảng 5 – 6 tỷ, khách có thể mua căn 2PN hoặc một shop nhỏ. Căn hộ dễ cho thuê ở, thanh khoản rộng hơn; shop khối đế Cora Tower có giá thuê theo m² cao hơn nhưng phụ thuộc mật độ cư dân và mặt tiền. Hiệp thường khuyên khách chưa có kinh nghiệm cho thuê mặt bằng nên bắt đầu từ shop diện tích nhỏ, mặt tiền rộng, gần lối vào chính của tòa.</p>
<h2>Câu cần hỏi chủ đầu tư trước khi đặt cọc</h2>
{$hoi}
<p>Cùng khu Sun NeO City, S-Light Tower có 38 shop tầng 1 ở ngã tư Nguyễn Đình Thi – 29/3, xem mặt bằng và diện tích tại bài <a href="/shop-khoi-de-s-light-tower/">shop khối đế S-Light Tower</a>.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Shop khối đế Cora Tower có lợi thế vị trí giao lộ trung tâm Sun NeO City và chính sách hỗ trợ nội thất kinh doanh, nhưng là sản phẩm dài hạn: tiền thuê chỉ thật sự ổn khi hai tòa và các dự án xung quanh đã có người ở. Muốn so với shop khối đế các dự án khác ở Đà Nẵng, xem bài <a href="{$tong}">shop khối đế Đà Nẵng có nên đầu tư</a>.</p>
{$cta}
<p class="src">Nguồn: giỏ hàng shop khối đế Cora Tower 11/2026; chính sách CSƯĐ 06 của chủ đầu tư (từ 17/8/2026); Dân trí 11/8/2026. Giá và chính sách tham khảo, chính thức theo hợp đồng.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Shop khối đế Cora Tower: 5 shop từ 5,17 tỷ, 43 – 87 m²',
			'desc'      => 'Shop khối đế Cora Tower: 5 shop tầng 1 tòa A2, 43,8 – 87,3 m², khoảng 5,17 – 9,12 tỷ (gồm VAT), cọc 300 triệu, CSƯĐ 06 hỗ trợ nội thất 4%.',
			'points'    => array(
				'Shop khối đế Cora Tower ở tầng đế tòa A1, A2, giao lộ Nguyễn Phước Lan – đường 29/3',
				'Giỏ hàng 11/2026: 5 shop tòa A2, 43,8 – 87,3 m², khoảng 5,17 – 9,12 tỷ (gồm VAT & phí bảo trì)',
				'CSƯĐ 06: Early Bird 3%, hỗ trợ nội thất kinh doanh 4%, đặt cọc 300 triệu',
				'Nhận nhà dự kiến 31/10/2027; nên tính 1 – 2 năm đầu để khu đô thị đông dân',
			),
			'faq'       => array(
				array( 'Shop khối đế Cora Tower giá bao nhiêu?', 'Giỏ hàng 11/2026: khoảng 5,17 – 9,12 tỷ mỗi shop (gồm VAT và phí bảo trì), tương đương khoảng 98 – 134 triệu/m² tùy vị trí.' ),
				array( 'Cora Tower có bao nhiêu shop khối đế?', 'Theo tài liệu đào tạo của chủ đầu tư, Cora Tower có 62 shop tầng 1: tòa A1 32 shop (19 mặt đường Nguyễn Phước Lan và 29/3, 13 nội khu), tòa A2 30 shop (18 mặt đường, 12 nội khu).' ),
				array( 'Shop khối đế Cora Tower rộng bao nhiêu?', 'Các shop tầng 1 tòa A2 trong giỏ hàng 11/2026 có diện tích thông thủy 43,8 – 87,3 m².' ),
				array( 'Đặt cọc shop khối đế Cora Tower bao nhiêu?', 'Theo CSƯĐ 06, đặt cọc 300 triệu đồng mỗi shop; tiến độ 15% rồi mỗi quý 10% đến 70% khi nhận nhà.' ),
				array( 'Shop khối đế Cora Tower hợp kinh doanh gì?', 'Hợp dịch vụ phục vụ cư dân: cà phê, cửa hàng tiện lợi, nhà thuốc, phòng khám, giặt ủi, salon. Cần hỏi chủ đầu tư danh mục ngành nghề được phép.' ),
			),
		),
		'sources'  => array( $dantri ),
	);

	/* ---------------- 11/12 20:30 – Shophouse khối đế Spana Tower ---------------- */
	$posts[] = array(
		'slug'     => 'shophouse-khoi-de-spana-tower',
		'rev'      => 3, // 25/12 tối: số shop theo tài liệu đào tạo CĐT. // 25/12: link bài Shop khối đế S-Light Tower.
		'title'    => 'Shophouse khối đế Spana Tower: mặt tiền 6,2 – 7,5 m, diện tích 46 – 148 m² chân cầu Hòa Xuân',
		'excerpt'  => 'Shophouse khối đế Spana Tower nằm ở tầng 1 hai tòa S1, S2 chân cầu Hòa Xuân: mặt tiền, diện tích điển hình theo bản vẽ chủ đầu tư, tiện ích tầng 2, chính sách và những điều cần hỏi trước khi mua để kinh doanh hay cho thuê.',
		'keyword'  => 'shophouse khối đế Spana Tower',
		'keywords_extra' => array( 'shop tầng 1 Spana Tower', 'shophouse chân cầu Hòa Xuân', 'Spana Tower Sun NeO City' ),
		'project'  => 'spana-tower',
		'schedule' => '2026-12-11 20:30',
		'category' => 'Tin dự án',
		'tags'     => array( 'Spana Tower', 'Shophouse', 'Sun NeO City' ),
		'image'    => 'plugin:img/spana-tower/spana-tower-hoang-hon-khoi-de-thuong-mai.jpg',
		'image_alt' => 'Shophouse khối đế Spana Tower – dãy shop tầng 1 hai tòa S1, S2 chân cầu Hòa Xuân lúc hoàng hôn (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p><strong>Shophouse khối đế Spana Tower</strong> là dãy shop tầng 1 của hai tòa S1, S2 cao 22 tầng tại lô A1-3, A1-4 Sun NeO City, ngay chân cầu Hòa Xuân, mặt tiền Nguyễn Phước Lan. Theo mặt bằng kích thước của chủ đầu tư, căn điển hình rộng khoảng 88 m² với mặt tiền khoảng 6,2 m; căn góc mặt tiền khoảng 7,5 m; diện tích cả dãy từ khoảng 46 m² đến gần 148 m². Thông tin chung của dự án xem tại trang <a href="/du-an/spana-tower/">Spana Tower</a>.</p>
<!--hh-featured-->
<h2>Shophouse khối đế Spana Tower có những loại nào?</h2>
<p>Theo tài liệu đào tạo shop khối đế – penthouse Nam Đà Nẵng của chủ đầu tư (28/7/2026), shophouse khối đế Spana Tower có tổng 50 shop:</p>
<table>
<thead><tr><th>Tòa</th><th>Mặt đường Nguyễn Phước Lan</th><th>Nội khu</th><th>Tổng</th></tr></thead>
<tbody>
<tr><td>S1</td><td>14</td><td>12</td><td>26</td></tr>
<tr><td>S2</td><td>12</td><td>12</td><td>24</td></tr>
<tr><td>Tổng</td><td>26</td><td>24</td><td>50</td></tr>
</tbody>
</table>
<p>Từ bản vẽ kích thước tầng 1 của chủ đầu tư:</p>
<table>
<thead><tr><th>Loại shop</th><th>Mặt tiền</th><th>Diện tích</th></tr></thead>
<tbody>
<tr><td>Shop điển hình</td><td>Khoảng 6,2 m</td><td>Khoảng 88 m² (thông thủy khoảng 82,8 m²)</td></tr>
<tr><td>Shop góc</td><td>Khoảng 7,5 m</td><td>Theo từng căn</td></tr>
<tr><td>Dãy shop lớn tòa S1</td><td>Theo bản vẽ</td><td>Khoảng 120,7 m² (thông thủy khoảng 113,2 m²)</td></tr>
<tr><td>Cả dãy</td><td>–</td><td>Từ khoảng 46 m² đến gần 148 m²</td></tr>
</tbody>
</table>
<p>Tầng 2 phía trên là tiện ích nội khu: bể bơi, gym &amp; spa, co-working, cafe và khu trẻ em – lượng cư dân đi lên tầng tiện ích cũng đi ngang khu shop, giúp tăng lượt khách.</p>
<!--hh-img:img/spana-tower/spana-tower-mat-bang-s1-tang-1-shophouse.jpg|Mặt bằng tầng 1 shophouse khối đế Spana Tower tòa S1 (bản vẽ chủ đầu tư, tham khảo)-->
<h2>Vì sao vị trí shophouse khối đế Spana Tower đáng chú ý?</h2>
<p>Hai tòa nằm hai bên đường dẫn cầu Hòa Xuân, nơi mọi luồng xe từ trung tâm Hải Châu đi Nam Hòa Xuân đều đi qua. Spana Tower có khoảng 1.237 – 1.281 căn hộ, dự án đủ điều kiện bán nhà hình thành trong tương lai từ 05/5/2026, có bảo lãnh ngân hàng, bàn giao dự kiến 30/6/2027. Shophouse khối đế Spana Tower vì vậy có hai nguồn khách: cư dân hai tòa và người đi đường qua cầu.</p>
<p>Spana Tower nằm trong đợt mở bán penthouse – shophouse khối đế giới hạn của Sun Property từ tháng 8/2026, theo <a href="{$dantri}">Dân trí</a>.</p>
<!--hh-img:img/spana-tower/spana-tower-toan-canh-ven-song-cau-hoa-xuan.jpg|Shophouse khối đế Spana Tower ở chân hai tòa S1, S2 bên cầu Hòa Xuân, ven sông Cẩm Lệ (phối cảnh chủ đầu tư)-->
<h2>Giá và chính sách</h2>
<p>Giá shophouse khối đế Spana Tower từng căn: liên hệ – chủ đầu tư báo theo vị trí, mặt tiền và đợt mở bán. Chính sách chung của Spana Tower (CSƯĐ 03, từ 03/6/2026) có quà an cư 3% và chiết khấu thêm khi không vay ngân hàng; mức thanh toán sớm thay đổi theo tháng. Riêng dòng shop có thể có chính sách khác căn hộ – Hiệp sẽ gửi bản áp dụng cho shop khi khách quan tâm.</p>
<h2>Ai nên mua shophouse khối đế Spana Tower?</h2>
<ul>
<li><strong>Người tự kinh doanh</strong> cần mặt tiền rộng 6 – 7,5 m: showroom nhỏ, cà phê, nhà hàng gia đình, phòng tập, văn phòng giao dịch.</li>
<li><strong>Nhà đầu tư cho thuê</strong> muốn tài sản gắn với cầu Hòa Xuân – trục có lưu lượng đi lại lớn của phía Nam Đà Nẵng.</li>
<li><strong>Khách mua kết hợp</strong>: mua căn hộ ở tầng trên và shop ở tầng 1 để vừa ở vừa kinh doanh.</li>
</ul>
<h2>So với căn hộ Spana Tower</h2>
<p>Căn hộ Spana Tower dễ cho thuê ở và dễ bán lại hơn; shophouse khối đế Spana Tower cần vốn lớn hơn nhưng giá thuê mặt bằng thường tính theo mặt tiền và lưu lượng khách. Nếu mục tiêu là dòng tiền ổn định trong 1 – 2 năm đầu, căn hộ an toàn hơn; nếu mục tiêu là tài sản kinh doanh lâu dài ở cửa ngõ Nam Hòa Xuân, shop đáng cân nhắc.</p>
<h2>Câu cần hỏi chủ đầu tư</h2>
{$hoi}
<p>So sánh thêm với 38 shop tầng 1 của S-Light Tower, ngã tư Nguyễn Đình Thi – 29/3: <a href="/shop-khoi-de-s-light-tower/">shop khối đế S-Light Tower</a>.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Shophouse khối đế Spana Tower có điểm mạnh hiếm: mặt tiền rộng và nằm đúng chân cầu. Điểm cần cân nhắc là chưa có giá công khai và khu vực còn đang hình thành dân cư. So sánh với shop khối đế Cora và các dự án khác, xem bài <a href="{$tong}">shop khối đế Đà Nẵng có nên đầu tư</a> và bài <a href="/cora-spana-s-light-sun-neo-city-nen-chon-toa-nao/">nên chọn tòa nào ở Sun NeO City</a>.</p>
{$cta}
<p class="src">Nguồn: mặt bằng kích thước shophouse tầng 1 tòa S1, S2 của chủ đầu tư (11/2026); dữ liệu dự án Spana Tower; Dân trí 11/8/2026. Thông số chính thức theo hợp đồng.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Shophouse khối đế Spana Tower: mặt tiền 6,2 – 7,5 m',
			'desc'      => 'Shophouse khối đế Spana Tower chân cầu Hòa Xuân: shop điển hình 88 m², mặt tiền 6,2 m, căn góc 7,5 m, diện tích 46 – 148 m²; vị trí, chính sách, lưu ý.',
			'points'    => array(
				'Shophouse khối đế Spana Tower: 50 shop tầng 1 – tòa S1 26 shop, tòa S2 24 shop (26 mặt đường Nguyễn Phước Lan, 24 nội khu)',
				'Shop điển hình khoảng 88 m², mặt tiền 6,2 m; căn góc mặt tiền 7,5 m; cả dãy 46 – 148 m²',
				'Chân cầu Hòa Xuân, mặt tiền Nguyễn Phước Lan; tầng 2 là tiện ích nội khu',
				'Giá từng shop: liên hệ; bàn giao dự kiến 30/6/2027',
			),
			'faq'       => array(
				array( 'Shophouse khối đế Spana Tower rộng bao nhiêu?', 'Theo bản vẽ chủ đầu tư: shop điển hình khoảng 88 m² (thông thủy 82,8 m²), cả dãy từ khoảng 46 m² đến gần 148 m².' ),
				array( 'Mặt tiền shophouse khối đế Spana Tower bao nhiêu?', 'Căn điển hình mặt tiền khoảng 6,2 m, căn góc khoảng 7,5 m.' ),
				array( 'Spana Tower có bao nhiêu shophouse?', 'Theo tài liệu đào tạo của chủ đầu tư, Spana Tower có 50 shop tầng 1: tòa S1 26 shop (14 mặt đường Nguyễn Phước Lan, 12 nội khu), tòa S2 24 shop (12 mặt đường, 12 nội khu).' ),
				array( 'Giá shophouse khối đế Spana Tower?', 'Chủ đầu tư chưa công bố công khai; liên hệ Hoàng Hiệp 0904 567 009 để nhận giá từng shop.' ),
			),
		),
		'sources'  => array( $dantri ),
	);

	/* ---------------- 12/12 09:30 – Shophouse khối đế Capital Square ---------------- */
	$posts[] = array(
		'slug'     => 'shophouse-khoi-de-capital-square',
		'title'    => 'Shophouse khối đế Capital Square: shop 3 tầng mặt Trần Hưng Đạo, phố đi bộ giữa 88+ tiện ích',
		'excerpt'  => 'Shophouse khối đế Capital Square nằm ở tầng 1 – 3 các tòa căn hộ ven sông Hàn trên đường Trần Hưng Đạo: tòa C3 có 16 shop, phố đi bộ và quảng trường nội khu, quy mô 14 tòa căn hộ, ai nên mua và câu cần hỏi trước khi cọc.',
		'keyword'  => 'shophouse khối đế Capital Square',
		'keywords_extra' => array( 'shop Capital Square Đà Nẵng', 'shophouse Trần Hưng Đạo', 'phố đi bộ Capital Square' ),
		'project'  => 'capital-square-da-nang',
		'schedule' => '2026-12-12 09:30',
		'category' => 'Tin dự án',
		'tags'     => array( 'Capital Square', 'Shophouse', 'Sông Hàn' ),
		'image'    => 'plugin:img/capital-square/capital-square-tien-ich-khoi-de-thuong-mai.jpg',
		'image_alt' => 'Shophouse khối đế Capital Square – khối đế thương mại dọc tuyến phố nội khu (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p><strong>Shophouse khối đế Capital Square</strong> là các shop ở tầng 1 – 3 của những tòa căn hộ thuộc đại đô thị Capital Square, mặt tiền đường Trần Hưng Đạo và phố đi bộ nội khu, phường An Hải, ven sông Hàn. Riêng tòa C3 có 16 shop khối đế tầng 1 – 3; cả dự án rộng 61.368 m² với 14 tòa căn hộ 24 – 29 tầng và một tòa thương mại dịch vụ 7 tầng. Thông tin chung xem tại trang <a href="/du-an/capital-square-da-nang/">Capital Square Đà Nẵng</a>.</p>
<!--hh-featured-->
<h2>Shophouse khối đế Capital Square nằm ở đâu?</h2>
<p>Capital Square chiếm khu đất ba mặt tiền Trần Hưng Đạo – Ngô Quyền – Nguyễn Công Trứ, gồm hai phân khu Capital State (chủ đầu tư Công ty TNHH Mega Assets) và Square District (chủ đầu tư Công ty TNHH SIH). Khối đế các tòa được thiết kế thành dãy shop nối với tuyến phố đi bộ trung tâm, quảng trường và sân khấu ngoài trời của dự án – nơi tập trung dòng người của hơn 3.000 căn hộ.</p>
<!--hh-img:img/capital-square/capital-square-tien-ich-pho-di-bo-noi-khu.jpg|Shophouse khối đế Capital Square mở ra phố đi bộ nội khu (phối cảnh chủ đầu tư)-->
<h2>Tòa C3: 16 shophouse tầng 1 – 3 mặt Trần Hưng Đạo</h2>
<p>Theo phân tầng tòa C3, tầng 1 – 3 là 16 shophouse khối đế, tầng 4 là căn hộ sân vườn, tầng 5 – 25 là căn hộ, tầng 26 là penthouse. Shop C3 nằm hàng tòa đầu tiên nhìn sông Hàn, mặt đường Trần Hưng Đạo và phố đi bộ Park Boulevard, gần Con đường Ánh sáng và trung tâm thương mại liền kề. Chi tiết tòa xem bài <a href="/toa-c3-capital-square-phan-tang-chon-can/">phân tầng tòa C3 Capital Square</a>.</p>
<p>Các tòa ra hàng đầu của phân khu Capital State (The King, The Queen) cũng có khối đế 3 tầng shophouse theo thông tin giới thiệu đợt mở bán đầu.</p>
<!--hh-img:img/capital-square/capital-square-tien-ich-quang-truong-thuong-mai.jpg|Quảng trường thương mại khối đế Capital Square (phối cảnh chủ đầu tư)-->
<h2>Tiện ích quanh shophouse khối đế Capital Square</h2>
<ul>
<li>Hơn 88 tiện ích nội khu (theo chủ đầu tư): tuyến phố đi bộ trung tâm, quảng trường, sân khấu ngoài trời, cổng vòm âm nhạc, sân thể thao, chòi nghỉ cảnh quan.</li>
<li>Khu hồ bơi rộng 1.800 m² với 550 m² mặt nước, khu vui chơi trẻ em, phố ẩm thực ngoài trời.</li>
<li>Hai tầng hầm liên thông rộng khoảng 118.000 m² – điểm cộng lớn cho shop cần chỗ đỗ xe cho khách.</li>
</ul>
<p>Pháp lý dự án: báo chí đưa tin các phân khu lần lượt đủ điều kiện mở bán căn hộ hình thành trong tương lai, ví dụ <a href="https://baodautu.vn/da-nang-khu-do-thi-capital-square-3-tiep-tuc-duoc-phep-mo-ban-250-can-ho-d605920.html">Báo Đầu tư</a> về Capital Square 3.</p>
<h2>Giá shophouse khối đế Capital Square</h2>
<p>Chủ đầu tư báo giá shop theo từng căn; Hiệp chưa có bảng giá shop công khai để đăng. Căn hộ cùng dự án đang chào bán theo từng tòa – xem bài <a href="/bang-gia-capital-square-da-nang-theo-toa/">bảng giá Capital Square theo tòa</a> để có mặt bằng giá chung. Shop tầng 1 thường có đơn giá cao hơn căn hộ vì gắn với mặt tiền kinh doanh.</p>
<h2>Ai nên mua shophouse khối đế Capital Square?</h2>
<p>Shophouse khối đế Capital Square hợp người kinh doanh nhắm vào cư dân trung tâm và khách du lịch dọc sông Hàn: nhà hàng, cà phê view sông, cửa hàng thời trang, spa, phòng khám, văn phòng đại diện. Shop 3 tầng cho phép tầng 1 bán hàng, tầng 2 – 3 làm kho, phòng tư vấn hoặc khu ngồi. Với nhà đầu tư cho thuê, vị trí trung tâm An Hải và lượng cư dân lớn là nền tảng, nhưng cần thời gian để các tòa bàn giao và lấp đầy.</p>
<h2>Câu cần hỏi chủ đầu tư</h2>
{$hoi}
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Shophouse khối đế Capital Square là một trong số ít sản phẩm shop mặt Trần Hưng Đạo có phố đi bộ nội khu đi kèm. Khách nên chọn shop theo luồng người: mặt đường lớn cho thương hiệu cần nhận diện, mặt phố đi bộ cho F&amp;B và dịch vụ. So sánh với shop khối đế dự án khác, xem bài <a href="{$tong}">shop khối đế Đà Nẵng có nên đầu tư</a>.</p>
{$cta}
<p class="src">Nguồn: thông tin dự án Capital Square chủ đầu tư cập nhật 12/2026; phân tầng tòa C3; Báo Đầu tư. Thông số chính thức theo hợp đồng.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Shophouse khối đế Capital Square: 16 shop tòa C3',
			'desc'      => 'Shophouse khối đế Capital Square: shop tầng 1 – 3 mặt Trần Hưng Đạo và phố đi bộ, tòa C3 có 16 shop, dự án 61.368 m², 14 tòa, 88+ tiện ích. Lưu ý khi mua.',
			'points'    => array(
				'Shophouse khối đế Capital Square ở tầng 1 – 3 các tòa, mặt Trần Hưng Đạo và phố đi bộ nội khu',
				'Tòa C3 có 16 shophouse tầng 1 – 3, hàng tòa đầu nhìn sông Hàn',
				'Dự án 61.368 m², 14 tòa căn hộ, 1 tòa TMDV 7 tầng, 2 tầng hầm khoảng 118.000 m²',
				'Giá shop theo từng căn: liên hệ',
			),
			'faq'       => array(
				array( 'Capital Square có shophouse không?', 'Có. Shophouse khối đế Capital Square nằm ở tầng 1 – 3 các tòa; riêng tòa C3 có 16 shop.' ),
				array( 'Shophouse khối đế Capital Square mặt đường nào?', 'Mặt đường Trần Hưng Đạo và phố đi bộ nội khu, phường An Hải, ven sông Hàn.' ),
				array( 'Giá shophouse khối đế Capital Square bao nhiêu?', 'Chủ đầu tư báo giá theo từng shop; liên hệ Hoàng Hiệp 0904 567 009 để nhận giá.' ),
				array( 'Shop Capital Square hợp kinh doanh gì?', 'Hợp nhà hàng, cà phê view sông, thời trang, spa, phòng khám, văn phòng đại diện – cần hỏi chủ đầu tư danh mục ngành nghề được phép.' ),
			),
		),
		'sources'  => array( 'https://baodautu.vn/da-nang-khu-do-thi-capital-square-3-tiep-tuc-duoc-phep-mo-ban-250-can-ho-d605920.html' ),
	);

	/* ---------------- 12/12 14:00 – Shophouse khối đế Sun Ponte ---------------- */
	$posts[] = array(
		'slug'     => 'shophouse-khoi-de-sun-ponte',
		'rev'      => 4, // 23/12/2026: gỡ link về bài chưa đăng.
		'title'    => 'Shophouse khối đế Sun Ponte: 26 shop 2 tầng, tầng 1 cao 7 m bên cầu Rồng',
		'excerpt'  => 'Shophouse khối đế Sun Ponte Residence trên đường Trần Hưng Đạo: 26 shop 2 tầng, tầng 1 cao 7 m, diện tích 40 – 150 m², shop mặt tiền đến khoảng 308 m²; giá chào bán tham khảo, ai nên mua và câu cần hỏi.',
		'keyword'  => 'shophouse khối đế Sun Ponte',
		'keywords_extra' => array( 'shop Sun Ponte Residence', 'shophouse Trần Hưng Đạo cầu Rồng', 'Sun Ponte Đà Nẵng' ),
		'project'  => 'sun-ponte-residence',
		'schedule' => '2026-12-12 14:00',
		'category' => 'Tin dự án',
		'tags'     => array( 'Sun Ponte Residence', 'Shophouse', 'Sông Hàn' ),
		'image'    => 'plugin:img/sun-ponte/sun-ponte-shophouse-khoi-de-ve-dem.jpg',
		'image_alt' => 'Shophouse khối đế Sun Ponte về đêm – dãy shop 2 tầng chân tòa tháp ven sông Hàn (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p><strong>Shophouse khối đế Sun Ponte</strong> là 26 shop nằm ở tầng 1 – 2 của tòa tháp The Ponte 26 tầng trên đường Trần Hưng Đạo, ven sông Hàn, gần cầu Rồng. Theo sơ đồ chiều cao tầng của chủ đầu tư, tầng 1 cao 7 m và tầng 2 cao 4,5 m – chiều cao hiếm có ở shop chân đế căn hộ. Thông tin chung xem tại trang <a href="/du-an/sun-ponte-residence/">Sun Ponte Residence</a>.</p>
<!--hh-featured-->
<h2>Shophouse khối đế Sun Ponte có gì đặc biệt?</h2>
<p>Sun Ponte Residence của Sun Group gồm tòa tháp 26 tầng (495 căn hộ, 7 penthouse, 26 shophouse) và phân khu thấp tầng The Rio với 41 nhà phố, 16 biệt thự; sở hữu lâu dài. Khối đế hai tầng dành cho shop, tầng 3 là tầng tiện ích cao 5 m với bể bơi ngoài trời, gym, kids club. Shophouse khối đế Sun Ponte vì vậy vừa có mặt đường Trần Hưng Đạo, vừa đón cư dân của gần 500 căn hộ đi qua mỗi ngày.</p>
<!--hh-img:img/sun-ponte/sun-ponte-pho-thuong-mai-khoi-de.jpg|Phố thương mại khối đế Sun Ponte trên đường Trần Hưng Đạo (phối cảnh chủ đầu tư)-->
<h2>Diện tích và chiều cao shophouse khối đế Sun Ponte</h2>
<table>
<thead><tr><th>Loại shop</th><th>Diện tích</th><th>Ghi chú</th></tr></thead>
<tbody>
<tr><td>Shop nhỏ</td><td>Khoảng 40 – 56 m²</td><td>Tầng 1 cao 7 m, có thể làm thêm gác lửng</td></tr>
<tr><td>Shop thường</td><td>Đến khoảng 150 m²</td><td>Hai tầng (tầng 2 cao 4,5 m)</td></tr>
<tr><td>Shop mặt tiền Trần Hưng Đạo</td><td>Khoảng 101,8 – 308,2 m²</td><td>Nhìn sông Hàn</td></tr>
</tbody>
</table>
<p>Với trần tầng 1 cao 7 m, shop nhỏ khoảng 40 m² có thể làm gác thành khoảng 80 m² sử dụng – theo mô tả chào bán trên thị trường; việc làm gác cần chủ đầu tư cho phép bằng văn bản.</p>
<h2>Giá shophouse khối đế Sun Ponte</h2>
<p>Mức chào bán tham khảo đợt 10/2026: shop nhỏ khoảng 40,7 m² khoảng 4,6 tỷ, shop khoảng 56 m² khoảng 5,5 tỷ, shop mặt tiền Trần Hưng Đạo 101,8 – 308,2 m² khoảng 13 – 64,6 tỷ. Đây là mức tham khảo, cần đối chiếu bảng giá chủ đầu tư từng đợt; bàn giao thô theo thông tin chào bán.</p>
<!--hh-img:img/sun-ponte/sun-ponte-toan-canh-cau-rong.jpg|Shophouse khối đế Sun Ponte nằm bên sông Hàn, gần cầu Rồng (phối cảnh chủ đầu tư)-->
<h2>Tiến độ dự án</h2>
<p>Tòa tháp Sun Ponte đã thi công khoảng hai năm, theo <a href="https://vnexpress.net/to-hop-sun-ponte-residence-mat-song-han-sau-2-nam-thi-cong-5078528.html">VnExpress</a>; bàn giao dự kiến quý 3/2026 theo kế hoạch đã công bố. Shop gần bàn giao giúp người mua rút ngắn thời gian chờ có dòng tiền so với dự án mới khởi công.</p>
<h2>Ai nên mua shophouse khối đế Sun Ponte?</h2>
<ul>
<li><strong>F&amp;B và thương hiệu cần nhận diện</strong>: trần cao 7 m tạo mặt tiền đẹp, hợp nhà hàng, cà phê, showroom.</li>
<li><strong>Nhà đầu tư cho thuê</strong> ở trục Trần Hưng Đạo – nơi giá thuê mặt bằng ven sông Hàn thuộc nhóm cao của Đà Nẵng.</li>
<li><strong>Người mua để giữ tài sản</strong>: số shop ít (26 căn), sở hữu lâu dài.</li>
</ul>
<h2>So với căn hộ Sun Ponte</h2>
<p>Penthouse và căn hộ Sun Ponte phù hợp để ở hoặc cho thuê lưu trú; shophouse khối đế Sun Ponte là tài sản kinh doanh, giá trị phụ thuộc mặt tiền và loại khách thuê. Khách cân nhắc giữa hai dòng có thể xem thêm bài <a href="/penthouse-sun-ponte-residence/">penthouse Sun Ponte Residence</a>.</p>
<h2>Câu cần hỏi chủ đầu tư</h2>
{$hoi}
<p>Ngoài shophouse khối đế, Sun Ponte còn phân khu thấp tầng, xem bài <a href="/nha-pho-the-rio-sun-ponte/">nhà phố The Rio Sun Ponte</a>: 41 căn 6,5 tầng mặt tiền 7,5 m.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Shophouse khối đế Sun Ponte có hai điểm mạnh khó tìm: trần tầng 1 cao 7 m và vị trí Trần Hưng Đạo gần cầu Rồng. Giá shop mặt tiền chênh rất lớn so với shop nhỏ, nên chọn theo ngành kinh doanh dự định thay vì chọn theo giá. So sánh với các dự án khác, xem bài <a href="{$tong}">shop khối đế Đà Nẵng có nên đầu tư</a>.</p>
{$cta}
<p class="src">Nguồn: sơ đồ chiều cao tầng Sun Ponte của chủ đầu tư; mức chào bán shop tham khảo 10/2026; VnExpress. Giá và thông số chính thức theo bảng giá, hợp đồng của chủ đầu tư.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Shophouse khối đế Sun Ponte: 26 shop, tầng 1 cao 7 m',
			'desc'      => 'Shophouse khối đế Sun Ponte trên Trần Hưng Đạo: 26 shop 2 tầng, tầng 1 cao 7 m, 40 – 150 m², shop mặt tiền đến 308 m²; giá tham khảo từ khoảng 4,6 tỷ.',
			'points'    => array(
				'Shophouse khối đế Sun Ponte: 26 shop ở tầng 1 – 2 tòa tháp 26 tầng ven sông Hàn',
				'Tầng 1 cao 7 m, tầng 2 cao 4,5 m (sơ đồ chiều cao tầng chủ đầu tư)',
				'Diện tích 40 – 150 m²; shop mặt tiền Trần Hưng Đạo 101,8 – 308,2 m²',
				'Giá chào bán tham khảo 10/2026 từ khoảng 4,6 tỷ; sở hữu lâu dài',
			),
			'faq'       => array(
				array( 'Sun Ponte có bao nhiêu shophouse?', 'Shophouse khối đế Sun Ponte gồm 26 shop ở tầng 1 – 2 tòa tháp 26 tầng.' ),
				array( 'Shophouse khối đế Sun Ponte cao bao nhiêu?', 'Theo sơ đồ chủ đầu tư, tầng 1 cao 7 m, tầng 2 cao 4,5 m.' ),
				array( 'Giá shophouse khối đế Sun Ponte?', 'Mức chào bán tham khảo 10/2026 từ khoảng 4,6 tỷ cho shop nhỏ, shop mặt tiền Trần Hưng Đạo khoảng 13 – 64,6 tỷ; cần đối chiếu bảng giá chủ đầu tư.' ),
				array( 'Shop Sun Ponte sở hữu bao lâu?', 'Thông tin dự án ghi sở hữu lâu dài; cần xác nhận lại trong hợp đồng mua bán shop.' ),
			),
		),
		'sources'  => array( 'https://vnexpress.net/to-hop-sun-ponte-residence-mat-song-han-sau-2-nam-thi-cong-5078528.html' ),
	);

	/* ---------------- 12/12 20:30 – Shophouse khối đế Peninsula Đà Nẵng ---------------- */
	$posts[] = array(
		'slug'     => 'shophouse-khoi-de-peninsula-da-nang',
		'title'    => 'Shophouse khối đế Peninsula Đà Nẵng: 10 căn 2 tầng hai mặt tiền, 199 – 269 m², từ 79 triệu/m²',
		'excerpt'  => 'Shophouse khối đế Peninsula Đà Nẵng trên đường Lê Văn Duyệt: 10 căn 2 tầng, hai mặt tiền (mặt đường và công viên nội khu), 199 – 269 m², giá từ khoảng 79 triệu/m² theo báo chí; ai nên mua và cần hỏi gì.',
		'keyword'  => 'shophouse khối đế Peninsula Đà Nẵng',
		'keywords_extra' => array( 'shophouse Lê Văn Duyệt', 'shop Peninsula sông Hàn', 'Peninsula Đà Nẵng Đông Đô' ),
		'project'  => 'peninsula-da-nang',
		'schedule' => '2026-12-12 20:30',
		'category' => 'Tin dự án',
		'tags'     => array( 'Peninsula Đà Nẵng', 'Shophouse', 'Sông Hàn' ),
		'image'    => 'plugin:img/peninsula/peninsula-da-nang-tien-ich-khoi-de-ve-dem.jpg',
		'image_alt' => 'Shophouse khối đế Peninsula Đà Nẵng – khối đế tòa tháp ven sông Hàn về đêm (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p><strong>Shophouse khối đế Peninsula Đà Nẵng</strong> là 10 căn shop 2 tầng ở chân tòa tháp Peninsula Đà Nẵng, khu A2-1 đường Lê Văn Duyệt, ven sông Hàn. Mỗi căn có hai mặt tiền: một mặt ra đường Lê Văn Duyệt, Hồ Hán Thương, Bùi Dương Lịch hoặc Nại Hưng 1, một mặt ra công viên nội khu; tổng diện tích 199 – 269 m², giá từ khoảng 79 triệu/m² theo báo chí. Thông tin chung xem tại trang <a href="/du-an/peninsula-da-nang/">Peninsula Đà Nẵng</a>.</p>
<!--hh-featured-->
<h2>Shophouse khối đế Peninsula Đà Nẵng nằm ở đâu?</h2>
<p>Peninsula Đà Nẵng của Tập đoàn Đông Đô (Công ty TNHH Đông Đô Peninsula Đà Nẵng) là tòa tháp 30 tầng, 3 tầng hầm, khoảng 941 căn hộ, sở hữu lâu dài, mặt sông Hàn phía Sơn Trà. Khối đế bao quanh tòa tháp bởi bốn tuyến đường, nên 10 shop chia đều các mặt, căn nào cũng có một mặt nhìn vào công viên nội khu – nơi cư dân đi dạo, trẻ em vui chơi.</p>
<!--hh-img:img/peninsula/peninsula-da-nang-phoi-canh-tong-the-ben-song.jpg|Shophouse khối đế Peninsula Đà Nẵng ở chân tòa tháp ven sông Hàn (phối cảnh chủ đầu tư)-->
<h2>Thông số shophouse khối đế Peninsula Đà Nẵng</h2>
<table>
<thead><tr><th>Hạng mục</th><th>Thông tin</th></tr></thead>
<tbody>
<tr><td>Số căn</td><td>10 shophouse khối đế</td></tr>
<tr><td>Số tầng</td><td>2 tầng</td></tr>
<tr><td>Mặt tiền</td><td>Hai mặt: đường bao quanh và công viên nội khu</td></tr>
<tr><td>Tổng diện tích</td><td>Khoảng 199 – 269 m²</td></tr>
<tr><td>Giá tham khảo</td><td>Từ khoảng 79 triệu/m² (theo báo chí)</td></tr>
</tbody>
</table>
<p>Với đơn giá từ khoảng 79 triệu/m² và diện tích 199 – 269 m², tổng giá một căn vào khoảng từ 15,7 tỷ trở lên – con số tính nhẩm để hình dung, giá thật theo bảng giá và chính sách của chủ đầu tư từng thời điểm.</p>
<h2>Chính sách</h2>
<p>Báo <a href="https://thoibaonganhang.vn/shophouse-peninsula-da-nang-tung-chinh-sach-uu-dai-voi-gia-ban-chi-tu-79-trieum2-169394.html">Thời báo Ngân hàng</a> đưa tin chủ đầu tư tung chính sách ưu đãi cho shophouse khối đế Peninsula Đà Nẵng với giá chỉ từ 79 triệu/m². Mức chiết khấu, tiến độ thanh toán và hỗ trợ vay thay đổi theo đợt – Hiệp sẽ gửi bản chính sách đang áp dụng khi khách cần.</p>
<!--hh-img:img/peninsula/peninsula-da-nang-phoi-canh-ven-song-han-ban-ngay.jpg|Peninsula Đà Nẵng nhìn từ sông Hàn – khối đế shophouse hai mặt tiền (phối cảnh chủ đầu tư)-->
<h2>Ai nên mua shophouse khối đế Peninsula Đà Nẵng?</h2>
<ul>
<li><strong>Kinh doanh phục vụ cư dân</strong>: gần 1.000 căn hộ phía trên là nguồn khách cho siêu thị mini, cà phê, nhà hàng gia đình, trung tâm học thêm, phòng khám.</li>
<li><strong>Thương hiệu cần mặt bằng lớn</strong>: shop 2 tầng gần 200 – 270 m² đủ cho showroom, nhà hàng có khu ngồi tầng 2.</li>
<li><strong>Nhà đầu tư cho thuê dài hạn</strong>: hai mặt tiền giúp dễ chia mặt bằng hoặc cho thuê nguyên căn.</li>
</ul>
<h2>So với căn hộ Peninsula Đà Nẵng</h2>
<p>Căn hộ phù hợp để ở và cho thuê ở với vốn nhỏ hơn nhiều; shophouse khối đế Peninsula Đà Nẵng cần vốn từ khoảng 15 tỷ trở lên nhưng là loại tài sản có số lượng rất ít (10 căn) ở một tòa ven sông Hàn. Người mua nên tính đủ chi phí hoàn thiện mặt bằng kinh doanh trước khi so lợi suất.</p>
<h2>Câu cần hỏi chủ đầu tư</h2>
{$hoi}
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Điểm mạnh nhất của shophouse khối đế Peninsula Đà Nẵng là hai mặt tiền và số căn ít. Điểm cần kiểm tra kỹ là giá trên từng căn cụ thể (báo chí mới nêu mức "từ") và thời điểm bàn giao. So sánh với shop khối đế các dự án khác, xem bài <a href="{$tong}">shop khối đế Đà Nẵng có nên đầu tư</a>.</p>
{$cta}
<p class="src">Nguồn: Thời báo Ngân hàng; Báo Nông nghiệp và Môi trường; dữ liệu dự án Peninsula Đà Nẵng. Giá và chính sách tham khảo, chính thức theo hợp đồng.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Shophouse khối đế Peninsula Đà Nẵng: 10 căn từ 79 tr/m²',
			'desc'      => 'Shophouse khối đế Peninsula Đà Nẵng: 10 căn 2 tầng hai mặt tiền ven sông Hàn, 199 – 269 m², giá từ khoảng 79 triệu/m²; ai nên mua, cần hỏi gì.',
			'points'    => array(
				'Shophouse khối đế Peninsula Đà Nẵng: 10 căn 2 tầng chân tòa tháp 30 tầng ven sông Hàn',
				'Hai mặt tiền: đường bao quanh và công viên nội khu',
				'Diện tích 199 – 269 m², giá từ khoảng 79 triệu/m² (báo chí)',
				'Chủ đầu tư Tập đoàn Đông Đô; khoảng 941 căn hộ phía trên',
			),
			'faq'       => array(
				array( 'Peninsula Đà Nẵng có bao nhiêu shophouse?', 'Shophouse khối đế Peninsula Đà Nẵng có 10 căn 2 tầng ở chân tòa tháp.' ),
				array( 'Shophouse khối đế Peninsula Đà Nẵng rộng bao nhiêu?', 'Tổng diện tích mỗi căn khoảng 199 – 269 m², hai mặt tiền.' ),
				array( 'Giá shophouse khối đế Peninsula Đà Nẵng?', 'Báo chí đưa tin giá từ khoảng 79 triệu/m²; giá từng căn liên hệ Hoàng Hiệp 0904 567 009.' ),
				array( 'Shophouse Peninsula Đà Nẵng mặt đường nào?', 'Một mặt ra Lê Văn Duyệt, Hồ Hán Thương, Bùi Dương Lịch hoặc Nại Hưng 1, mặt còn lại ra công viên nội khu.' ),
			),
		),
		'sources'  => array( 'https://thoibaonganhang.vn/shophouse-peninsula-da-nang-tung-chinh-sach-uu-dai-voi-gia-ban-chi-tu-79-trieum2-169394.html', 'https://nongnghiepmoitruong.vn/tiem-nang-dau-tu-doc-ton-cua-shophouse-khoi-de-peninsula-da-nang-d769657.html' ),
	);


	/* ---------------- 10/12 14:30 – So sánh căn hộ ven biển Võ Nguyên Giáp ---------------- */
	$posts[] = array(
		'slug'     => 'can-ho-ven-bien-vo-nguyen-giap',
		'rev'      => 3, // 16/12: thêm link về bài cất nóc nhà đỗ xe Times Square.
		'title'    => 'Căn hộ ven biển Võ Nguyên Giáp 2026: so sánh 7 dự án mặt biển Mỹ Khê – pháp lý, giá từ, giá thuê',
		'excerpt'  => 'Căn hộ ven biển Võ Nguyên Giáp cuối 2026: so sánh 7 dự án dọc biển Mỹ Khê – Newtown Diamond, Sun Saphia Residence, Nobu, À La Carte, Times Square, Soleil Ánh Dương, Altara Suites – theo pháp lý, loại hình, giá từ và giá thuê tham khảo.',
		'keyword'  => 'căn hộ ven biển Võ Nguyên Giáp',
		'keywords_extra' => array( 'căn hộ mặt biển Mỹ Khê', 'so sánh căn hộ ven biển Đà Nẵng', 'căn hộ sở hữu lâu dài ven biển' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-12-10 14:30',
		'category' => 'Tin dự án',
		'tags'     => array( 'Căn hộ ven biển', 'Võ Nguyên Giáp', 'Biển Mỹ Khê', 'Sun Saphia Residence', 'Nobu Residences' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-phoi-canh-thap-bien-hoang-hon.jpg',
		'image_alt' => 'Căn hộ ven biển Võ Nguyên Giáp – tòa tháp Sun Saphia Residence nhìn biển Mỹ Khê lúc hoàng hôn (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p><strong>Căn hộ ven biển Võ Nguyên Giáp</strong> là nhóm sản phẩm được hỏi nhiều nhất ở Đà Nẵng cuối năm 2026: các tòa tháp nằm ngay trục đường biển Võ Nguyên Giáp, nhìn thẳng ra biển Mỹ Khê. Hiệp tổng hợp 7 dự án đang có hàng dọc tuyến này, từ phía Nam (Newtown Diamond) lên phía Bắc (Altara Suites), so theo bốn tiêu chí khách hay hỏi: pháp lý, loại hình, giá từ và giá thuê tham khảo.</p>
<!--hh-featured-->
<!--hh-img:img/da-nang/so-do-can-ho-ven-bien-vo-nguyen-giap.jpg|Sơ đồ vị trí 7 dự án căn hộ ven biển Võ Nguyên Giáp, từ Newtown Diamond đến Altara Suites (sơ đồ minh hoạ Hoàng Hiệp, không theo tỷ lệ)-->
<h2>Bảng so sánh căn hộ ven biển Võ Nguyên Giáp</h2>
<table>
<thead><tr><th>Dự án</th><th>Pháp lý</th><th>Loại hình</th><th>Giá từ (tham khảo)</th><th>Giá thuê tham khảo</th></tr></thead>
<tbody>
<tr><td><a href="/du-an/newtown-diamond-da-nang/">Newtown Diamond</a></td><td>Sở hữu lâu dài</td><td>Căn hộ chung cư 1 – 3PN</td><td>Từ 70 triệu/m², 1PN từ 3,5 tỷ</td><td>20 – 35 triệu/tháng (dự kiến)</td></tr>
<tr><td><a href="/du-an/sun-saphia-residence/">Sun Saphia Residence</a></td><td>50 năm, đến 09/2076</td><td>Căn hộ thương mại dịch vụ studio, 1PN+, 2PN</td><td>Từ 70 triệu/m², từ 2,13 tỷ</td><td>15 – 25 triệu/tháng (dự kiến từ 11/2028)</td></tr>
<tr><td><a href="/du-an/nobu-da-nang/">Nobu Residences</a></td><td>Đến 31/12/2060</td><td>Căn hộ khách sạn hàng hiệu studio – 3PN, Sky Villa</td><td>Từ 145 triệu/m², từ 5,6 tỷ</td><td>Cam kết 6%/năm 2 năm đầu, sau đó chia 40% doanh thu</td></tr>
<tr><td>À La Carte</td><td>Sở hữu lâu dài</td><td>Căn hộ khách sạn 1 – 3PN</td><td>Từ 80 triệu/m², từ 5,4 tỷ</td><td>15 – 26 triệu/tháng</td></tr>
<tr><td><a href="/du-an/times-square-da-nang/">Times Square</a></td><td>Sở hữu lâu dài (4 tòa CT1, CT2, CT3, CT7)</td><td>Căn hộ cao cấp studio – 3PN, penthouse</td><td>Từ 135 triệu/m²</td><td>25 – 55 triệu/tháng (dự kiến)</td></tr>
<tr><td><a href="/du-an/wyndham-soleil-da-nang/">Soleil Ánh Dương</a></td><td>Đến khoảng 10/2067</td><td>Căn hộ khách sạn studio, 1PN, 2PN</td><td>Từ 85 triệu/m², từ 2,5 tỷ</td><td>18 – 35 triệu/tháng</td></tr>
<tr><td>Altara Suites</td><td>Sở hữu lâu dài (sổ hồng)</td><td>Căn hộ chung cư / dịch vụ 1PN+, 2PN</td><td>Từ 85 triệu/m², từ 5,3 tỷ</td><td>22 – 32 triệu/tháng</td></tr>
</tbody>
</table>
<p>Giá căn hộ ven biển Võ Nguyên Giáp trong bảng là mức "giá từ" tham khảo trên thị trường tháng 12/2026, thay đổi theo giỏ hàng, tầng, hướng nhìn và chính sách từng thời điểm. Giá thuê là mức kỳ vọng tham khảo, chưa trừ phí quản lý, phí vận hành và thuế.</p>
<!--hh-img:img/newtown/newtown-diamond-toa-thap-ven-bien-truong-sa.jpg|Căn hộ ven biển Võ Nguyên Giáp phía Nam – tòa tháp Newtown Diamond (phối cảnh chủ đầu tư)-->
<h2>Pháp lý căn hộ ven biển Võ Nguyên Giáp: lâu dài hay có thời hạn?</h2>
<p>Đây là khác biệt lớn nhất giữa các dự án căn hộ ven biển Võ Nguyên Giáp. Newtown Diamond, Times Square, À La Carte và Altara Suites được giới thiệu là sở hữu lâu dài. Ba dự án còn lại trên đất thương mại dịch vụ, có thời hạn: Nobu Residences đến 31/12/2060, Soleil Ánh Dương đến khoảng tháng 10/2067, Sun Saphia Residence 50 năm từ 17/09/2026, tức đến khoảng 09/2076.</p>
<p>Với dự án có thời hạn, người mua không đăng ký thường trú, chỉ đăng ký tạm trú – xem bài <a href="/dang-ky-thuong-tru-sun-saphia-residence/">đăng ký thường trú Sun Saphia Residence</a>. Đổi lại, giá vào thường thấp hơn và phù hợp mục đích nghỉ dưỡng, cho thuê.</p>
<h2>Giá căn hộ ven biển Võ Nguyên Giáp: ba nhóm rõ rệt</h2>
<ul>
<li><strong>Nhóm vốn vừa (từ khoảng 2 – 3,5 tỷ):</strong> Sun Saphia Residence (từ 2,13 tỷ), Soleil Ánh Dương (từ 2,5 tỷ), Newtown Diamond (1PN từ 3,5 tỷ).</li>
<li><strong>Nhóm trung cao (từ khoảng 5 tỷ):</strong> Altara Suites, À La Carte.</li>
<li><strong>Nhóm hàng hiệu, cao cấp (từ 135 triệu/m² trở lên):</strong> Nobu Residences, Times Square.</li>
</ul>
<!--hh-img:img/sun-saphia/sun-saphia-phoi-canh-dem-toa-thap-ven-bien.jpg|Sun Saphia Residence – căn hộ ven biển Võ Nguyên Giáp có mức vào thấp nhất nhóm, từ 2,13 tỷ (phối cảnh chủ đầu tư)-->
<h2>Cho thuê: căn hộ ven biển Võ Nguyên Giáp nào hợp?</h2>
<p>Nobu Residences là dự án duy nhất trong nhóm có chương trình cam kết rõ: 6%/năm trong 2 năm đầu, từ năm thứ 3 chia 40% doanh thu, ủy thác vận hành bắt buộc 10 năm – hợp người muốn thu nhập thụ động và không tự quản lý. Các dự án còn lại để chủ căn tự cho thuê hoặc chọn đơn vị vận hành, giá thuê tham khảo 15 – 55 triệu/tháng tùy loại căn và vị trí. Studio, 1PN vốn nhỏ thường dễ lấp đầy hơn với khách du lịch ngắn ngày.</p>
<!--hh-img:img/nobu-da-nang/nobu-da-nang-phoi-canh-thap-ven-bien-my-khe.jpg|Nobu Residences – căn hộ hàng hiệu ven biển Mỹ Khê, có chương trình cam kết cho thuê (phối cảnh chủ đầu tư)-->
<h2>Chọn căn hộ ven biển Võ Nguyên Giáp theo mục đích</h2>
<ul>
<li><strong>Mua để ở lâu dài, cần sổ hồng:</strong> Newtown Diamond, Times Square, Altara Suites.</li>
<li><strong>Vốn từ 2 – 3 tỷ, đầu tư cho thuê:</strong> Sun Saphia Residence, Soleil Ánh Dương.</li>
<li><strong>Tài sản hàng hiệu, thu nhập thụ động:</strong> Nobu Residences.</li>
</ul>
<p>Khách đang cân nhắc cũng có thể xem thêm bài <a href="/nobu-hay-the-legend-can-ho-cao-cap-da-nang/">Nobu hay The Legend</a> và <a href="/dau-tu-cho-thue-da-nang-so-sanh-loai-hinh/">đầu tư cho thuê Đà Nẵng nên chọn loại hình nào</a>.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Trục căn hộ ven biển Võ Nguyên Giáp đã gần kín quỹ đất mặt biển, nên mỗi dự án mới ra hàng đều được so trực tiếp với hàng xóm. Hiệp khuyên khách đừng chỉ so giá trên mét vuông: hãy đặt cạnh nhau thời hạn sở hữu, tổng tiền một căn, chi phí vận hành và cách cho thuê. Một căn 2 tỷ có thời hạn 50 năm và một căn 5 tỷ sở hữu lâu dài phục vụ hai mục đích rất khác nhau.</p>
<p>Cần bảng giá, giỏ hàng và chính sách đang áp dụng của từng dự án, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: tổng hợp thông tin thị trường tháng 12/2026 và dữ liệu dự án trên hiephoangmt.com; thời hạn sở hữu Nobu theo <a href="https://noburesidencesdanang.vn/">trang chính thức dự án</a>. Giá và giá thuê mang tính tham khảo, có thể thay đổi theo giỏ hàng, tầng, hướng và chính sách từng thời điểm.</p>
<p>Cập nhật 16/12/2026: <a href="/cat-noc-nha-do-xe-times-square/">nhà đỗ xe thông minh Times Square</a> (348 chỗ ô tô tự động) đã cất nóc.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Căn hộ ven biển Võ Nguyên Giáp 2026: so sánh 7 dự án',
			'desc'      => 'Căn hộ ven biển Võ Nguyên Giáp 2026: so sánh 7 dự án mặt biển Mỹ Khê theo pháp lý lâu dài hay có thời hạn, loại hình, giá từ và giá thuê tham khảo.',
			'points'    => array(
				'Căn hộ ven biển Võ Nguyên Giáp: 7 dự án dọc biển Mỹ Khê, từ Newtown Diamond đến Altara Suites',
				'4 dự án sở hữu lâu dài; Nobu đến 2060, Soleil đến 2067, Sun Saphia đến 2076',
				'Giá vào thấp nhất: Sun Saphia Residence từ 2,13 tỷ; cao nhất: Nobu từ 145 triệu/m²',
				'Nobu có cam kết 6%/năm 2 năm đầu, ủy thác vận hành 10 năm',
			),
			'faq'       => array(
				array( 'Căn hộ ven biển Võ Nguyên Giáp nào sở hữu lâu dài?', 'Newtown Diamond, Times Square, À La Carte và Altara Suites được giới thiệu là sở hữu lâu dài; Nobu, Soleil Ánh Dương, Sun Saphia Residence có thời hạn.' ),
				array( 'Căn hộ ven biển Võ Nguyên Giáp giá rẻ nhất bao nhiêu?', 'Theo giá tham khảo tháng 12/2026, Sun Saphia Residence có mức vào từ khoảng 2,13 tỷ, tiếp theo là Soleil Ánh Dương từ 2,5 tỷ.' ),
				array( 'Dự án nào có cam kết cho thuê?', 'Nobu Residences cam kết 6%/năm trong 2 năm đầu, từ năm 3 chia 40% doanh thu, ủy thác bắt buộc 10 năm.' ),
				array( 'Mua căn hộ ven biển có đăng ký thường trú được không?', 'Dự án sở hữu lâu dài đăng ký thường trú được; dự án trên đất thương mại dịch vụ có thời hạn chỉ đăng ký tạm trú.' ),
			),
		),
		'sources'  => array( 'https://noburesidencesdanang.vn/' ),
	);

	/* ---------------- 14/12 21:45 – Giá penthouse Spana Tower tầng 22 tòa S1 (bảng giá CĐT 12/2026; không ghi mã căn) ---------------- */
	$posts[] = array(
		'slug'     => 'gia-penthouse-spana-tower-tang-22',
		'rev'      => 4, // 26/12: hạn thanh toán sớm tháng 01/2027. // 17/12: thêm link về trang Penthouse Spana Tower.
		'title'    => 'Giá penthouse Spana Tower tầng 22 tòa S1: 1PN chỉ từ khoảng 3,72 tỷ, 2PN gần 97 m² khoảng 7,43 – 8,81 tỷ',
		'excerpt'  => 'Bảng giá tầng 22 (tầng penthouse) tòa S1 Spana Tower tháng 12/2026 có 3 mức theo cách thanh toán: vay, thanh toán theo tiến độ và thanh toán sớm. Căn 1PN 53,3 m² thông thủy chỉ từ khoảng 3,72 tỷ (thanh toán sớm); căn 2PN lớn nhất 96,5 m² khoảng 7,43 – 8,40 tỷ. Hiệp tổng hợp theo loại căn, không ghi mã căn.',
		'keyword'  => 'giá penthouse Spana Tower',
		'keywords_extra' => array( 'Spana Tower tầng 22', 'bảng giá Spana Tower tháng 12', 'căn hộ Sun NeO City Hòa Xuân' ),
		'project'  => 'spana-tower',
		'schedule' => '2026-12-14 21:45',
		'category' => 'Tin dự án',
		'tags'     => array( 'Spana Tower', 'Sun NeO City', 'Hòa Xuân', 'Bảng giá' ),
		'image'    => 'plugin:img/spana-tower/spana-tower-phoi-canh-tren-cao-ven-song.jpg',
		'image_alt' => 'Giá penthouse Spana Tower – phối cảnh 2 tòa S1, S2 ven sông Cẩm Lệ, Hòa Xuân',
		'content'  => <<<HTML
<p><strong>Giá penthouse Spana Tower</strong> tầng 22 tòa S1 vừa có bảng giá tháng 12/2026. Đây là tầng trên cùng của tòa (tầng penthouse), gồm căn 1 phòng ngủ và 2 phòng ngủ, diện tích thông thủy từ 52,3 m² đến 96,5 m². Giá penthouse Spana Tower mỗi căn có <strong>3 mức</strong> tuỳ cách thanh toán: vay ngân hàng, thanh toán theo tiến độ và thanh toán sớm.</p>
<p>Hiệp tổng hợp theo loại căn và diện tích, không ghi mã căn. Giá là giá tham khảo (dấu "~" trên bảng giá), giá chính thức theo phiếu tính giá từng căn tại thời điểm đặt chỗ.</p>
<!--hh-featured-->
<h2>Bảng giá penthouse Spana Tower tầng 22 tòa S1 (12/2026)</h2>
<p>Bảng dưới tóm tắt giá penthouse Spana Tower theo loại căn, mỗi dòng gồm các căn cùng diện tích và mức giá tương đương.</p>
<table>
<thead><tr><th>Loại căn</th><th>Diện tích (tim tường / thông thủy)</th><th>Số căn</th><th>Giá vay</th><th>Giá theo tiến độ</th><th>Giá thanh toán sớm</th></tr></thead>
<tbody>
<tr><td>1PN – dãy phía Đông Bắc</td><td>57,8 / 53,3 m²</td><td>6</td><td>~4,21 tỷ</td><td>~4,00 tỷ</td><td>~3,72 tỷ</td></tr>
<tr><td>1PN – đầu dãy Đông Bắc</td><td>57,8 / 53,3 m²</td><td>2</td><td>~4,80 tỷ</td><td>~4,56 tỷ</td><td>~4,24 tỷ</td></tr>
<tr><td>1PN – dãy phía Tây Nam</td><td>57,0 – 57,8 / 52,3 – 53,3 m²</td><td>8</td><td>~5,57 tỷ</td><td>~5,30 tỷ</td><td>~4,93 tỷ</td></tr>
<tr><td>1PN lớn</td><td>70,1 / 65,3 m²</td><td>3</td><td>~5,41 – 6,99 tỷ</td><td>~5,14 – 6,65 tỷ</td><td>~4,78 – 6,19 tỷ</td></tr>
<tr><td>2PN</td><td>67,4 – 71,1 / 61,5 – 64,6 m²</td><td>3</td><td>~5,63 – 6,75 tỷ</td><td>~5,34 – 6,42 tỷ</td><td>~4,97 – 5,97 tỷ</td></tr>
<tr><td>2PN</td><td>74,2 – 79,0 / 66,8 – 72,4 m²</td><td>2</td><td>~7,33 – 7,94 tỷ</td><td>~6,97 – 7,56 tỷ</td><td>~6,49 – 7,03 tỷ</td></tr>
<tr><td>2PN góc lớn</td><td>101,2 – 104,5 / 93,2 – 96,5 m²</td><td>2</td><td>~8,40 – 8,81 tỷ</td><td>~7,98 – 8,37 tỷ</td><td>~7,43 – 7,78 tỷ</td></tr>
</tbody>
</table>
<p>Bảng giá ghi 26 căn có giá trên tầng 22; một căn 1PN 60,5 m² thông thủy không ghi giá. Hướng Đông Bắc / Tây Nam theo la bàn trên mặt bằng tầng.</p>
<h2>Giá penthouse Spana Tower: 3 mức giá khác nhau thế nào?</h2>
<ul>
<li><strong>Giá vay:</strong> mức cao nhất, áp dụng khi khách vay ngân hàng (vay tối đa 70%, có hỗ trợ lãi suất theo chính sách).</li>
<li><strong>Giá theo tiến độ:</strong> thấp hơn giá vay khoảng 5%, áp dụng khi tự thanh toán theo các đợt (không vay).</li>
<li><strong>Giá thanh toán sớm:</strong> thấp hơn giá vay khoảng 11 – 12% theo bảng giá 12/2026, áp dụng khi thanh toán sớm 95% trong hạn chính sách; tháng 01/2027 chiết khấu thanh toán sớm 95% là 5% (tháng 12 là 5,5%), hạn 25/01/2027 – xem <a href="/chinh-sach-ban-hang-spana-tower-thang-11-2026/">chính sách bán hàng Spana Tower</a>.</li>
</ul>
<p>Ví dụ căn 1PN 53,3 m² dãy Đông Bắc: vay khoảng 4,21 tỷ, theo tiến độ khoảng 4,00 tỷ, thanh toán sớm khoảng 3,72 tỷ – chênh gần 500 triệu giữa mức cao nhất và thấp nhất. Chi tiết các đợt thanh toán xem trên <a href="/du-an/spana-tower/">trang dự án Spana Tower</a>.</p>
<!--hh-img:img/spana-tower/spana-tower-tien-do-11-2026-2-toa-ven-song-cau-hoa-xuan.jpg|Tiến độ Spana Tower tháng 11/2026: 2 tòa bên sông Cẩm Lệ, chân cầu Hòa Xuân (ảnh thực tế)-->
<h2>Vì sao cùng diện tích mà giá penthouse Spana Tower chênh nhau?</h2>
<p>Cùng căn 1PN 53,3 m² thông thủy nhưng dãy phía Tây Nam có giá vay khoảng 5,57 tỷ, cao hơn dãy phía Đông Bắc (khoảng 4,21 tỷ) khoảng 1,36 tỷ, tức gần 32%. Mức chênh lớn như vậy thường đến từ hướng nhìn và vị trí căn trên tầng. Bảng giá không ghi lý do, nên khi chọn căn anh chị nên hỏi rõ view thực tế của từng dãy (sông, cầu, nội khu) trước khi quyết định.</p>
<p>Với căn 1PN 70,1 m², giá dao động từ khoảng 5,41 tỷ đến 6,99 tỷ – cũng do vị trí căn. Các căn 2PN góc gần 100 m² là nhóm giá cao nhất tầng, khoảng 7,43 – 8,81 tỷ tuỳ cách thanh toán.</p>
<h2>Đơn giá penthouse Spana Tower tính theo m² thông thủy</h2>
<table>
<thead><tr><th>Loại căn</th><th>Giá thanh toán sớm</th><th>Đơn giá (khoảng, triệu/m² thông thủy)</th></tr></thead>
<tbody>
<tr><td>1PN 53,3 m² dãy Đông Bắc</td><td>~3,72 tỷ</td><td>~70</td></tr>
<tr><td>1PN 53,3 m² dãy Tây Nam</td><td>~4,93 tỷ</td><td>~92</td></tr>
<tr><td>2PN 64,6 m²</td><td>~4,97 – 5,40 tỷ</td><td>~77 – 84</td></tr>
<tr><td>2PN 96,5 m² góc</td><td>~7,43 tỷ</td><td>~77</td></tr>
</tbody>
</table>
<p>Tính theo m² thông thủy, giá penthouse Spana Tower dãy Đông Bắc rẻ nhất tầng. Đơn giá do Hiệp tự tính từ bảng giá (giá chia diện tích thông thủy), làm tròn, chỉ để so sánh.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Giá penthouse Spana Tower tầng 22 cho thấy chênh lệch theo dãy rất lớn: cùng diện tích, dãy rẻ hơn có thể tiết kiệm hơn 1 tỷ. Người mua ở thật nên ưu tiên căn hợp hướng nắng, gió; người mua cho thuê nên so tiền chênh với mức giá thuê có thể tăng thêm nhờ view.</p>
<p>Nếu có sẵn tiền, thanh toán sớm 95% trước 25/01/2027 vẫn giảm khoảng 10,5 – 11,5% so với giá vay (chiết khấu tháng 01/2027 thấp hơn tháng 12 0,5%). Khi so giá penthouse Spana Tower với các tầng thấp hơn, nên so cùng cách thanh toán. Hợp đồng mua bán căn hộ hình thành trong tương lai thực hiện theo <a href="https://thuvienphapluat.vn/van-ban/Bat-dong-san/Luat-Kinh-doanh-bat-dong-san-29-2023-QH15-530116.aspx" target="_blank" rel="noopener">Luật Kinh doanh bất động sản</a>; nên đối chiếu phiếu tính giá và tiến độ thanh toán từng căn trước khi ký.</p>
<p>Tổng quan 52 căn, loại căn từng tòa và mặt bằng tầng 22 xem trang <a href="/penthouse-spana-tower/">penthouse Spana Tower</a>.</p>
<p>Xem thêm: <a href="/huong-view-penthouse-spana-tower/">hướng view penthouse Spana Tower: chọn tòa S1 hay S2</a>.</p>

HTML
		,
		'seo'      => array(
			'seo_title' => 'Giá penthouse Spana Tower tầng 22: 1PN từ ~3,72 tỷ',
			'desc'      => 'Giá penthouse Spana Tower tầng 22 tòa S1 (12/2026): 1PN 53,3 m² từ ~3,72 tỷ, 2PN góc 96,5 m² ~7,43 – 8,81 tỷ; 3 mức giá vay, tiến độ, thanh toán sớm.',
			'points'    => array(
				'Tầng 22 tòa S1 là tầng penthouse: 1PN và 2PN, 52,3 – 96,5 m² thông thủy',
				'3 mức giá: vay, theo tiến độ (thấp hơn ~5%), thanh toán sớm (thấp hơn ~11 – 12%)',
				'1PN 53,3 m² chỉ từ ~3,72 tỷ (thanh toán sớm)',
				'Cùng diện tích, dãy Tây Nam cao hơn dãy Đông Bắc khoảng 32%',
			),
			'faq'       => array(
				array( 'Giá penthouse Spana Tower tầng 22 bao nhiêu?', 'Theo bảng giá tháng 12/2026, căn 1PN 53,3 m² thông thủy từ khoảng 3,72 tỷ (thanh toán sớm) đến khoảng 5,57 tỷ (vay); căn 2PN góc 93,2 – 96,5 m² khoảng 7,43 – 8,81 tỷ.' ),
				array( 'Vì sao mỗi căn có 3 mức giá?', 'Giá thay đổi theo cách thanh toán: vay ngân hàng (cao nhất), thanh toán theo tiến độ (thấp hơn khoảng 5%) và thanh toán sớm 95% (thấp hơn khoảng 11 – 12%).' ),
				array( 'Tầng penthouse Spana Tower có những loại căn nào?', 'Tầng 22 tòa S1 có căn 1 phòng ngủ (52,3 – 65,3 m² thông thủy) và 2 phòng ngủ (61,5 – 96,5 m² thông thủy).' ),
				array( 'Hạn thanh toán sớm tháng 01/2027 là khi nào?', 'Theo chính sách tháng 01/2027, hạn thanh toán sớm 95% là 25/01/2027, chiết khấu 5% (tháng 12/2026 là 5,5%).' ),
			),
		),
		'sources'  => array( 'https://thuvienphapluat.vn/van-ban/Bat-dong-san/Luat-Kinh-doanh-bat-dong-san-29-2023-QH15-530116.aspx' ),
	);

	/* ---------------- 15/12 09:30 – Bếp Park Home Casamia Balanca: quầy cong ốp gạch thẻ đỏ đất nung (ảnh CĐT 14/12) ---------------- */
	$posts[] = array(
		'slug'     => 'bep-park-home-casamia-balanca',
		'rev'      => 2, // 21/12: link tới bài M Village.
		'title'    => 'Bếp Park Home Casamia Balanca: quầy đảo cong ốp gạch thẻ đỏ đất nung giữa nền gỗ trung tính',
		'excerpt'  => 'Chủ đầu tư Casamia Balanca vừa công bố hình ảnh bếp Park Home: tủ và kệ gỗ tông trung tính, điểm nhấn là quầy đảo bo cong ốp gạch thẻ nhỏ màu đỏ đất nung, hoàn thiện thủ công. Hiệp tóm tắt chi tiết thiết kế và những điều nên hỏi khi chọn gói nội thất.',
		'keyword'  => 'bếp Park Home Casamia Balanca',
		'keywords_extra' => array( 'Park Home Casamia Balanca nội thất', 'gạch thẻ đỏ đất nung', 'biệt thự song lập Hội An' ),
		'project'  => 'casamia-balanca-hoi-an',
		'schedule' => '2026-12-15 09:30',
		'category' => 'Tin dự án',
		'tags'     => array( 'Casamia Balanca', 'Park Home', 'Nội thất', 'Biệt thự Hội An' ),
		'image'    => 'plugin:img/casamia-balanca/casamia-balanca-park-home-quay-bep-gach-the-do.jpg',
		'image_alt' => 'Bếp Park Home Casamia Balanca với quầy đảo cong ốp gạch thẻ đỏ đất nung (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p><strong>Bếp Park Home Casamia Balanca</strong> vừa được chủ đầu tư công bố bộ hình ảnh mới (14/12/2026). Tổng thể bếp dùng gam gỗ sáng và màu trung tính; điểm nhấn là <strong>quầy đảo bo cong ốp gạch thẻ nhỏ màu đỏ đất nung</strong> – vật liệu quen thuộc nhưng được phối màu và ốp theo đường cong để tạo nét riêng cho không gian.</p>
<p>Park Home là dòng song lập với 97 căn, đất 178 m², nằm ven các công viên chủ đề của <a href="/du-an/casamia-balanca-hoi-an/">Casamia Balanca Hội An</a>. Bài này tóm tắt chi tiết bếp theo hình ảnh chủ đầu tư công bố.</p>
<!--hh-featured-->
<h2>Bếp Park Home Casamia Balanca có gì?</h2>
<table>
<thead><tr><th>Hạng mục</th><th>Theo hình ảnh chủ đầu tư</th></tr></thead>
<tbody>
<tr><td>Tông màu chủ đạo</td><td>Gỗ sáng, trung tính (be, kem)</td></tr>
<tr><td>Tủ bếp</td><td>Tủ dưới và tủ cao mặt gỗ, kệ treo trần và kệ âm tường có đèn hắt</td></tr>
<tr><td>Quầy đảo</td><td>Bo cong một đầu, ốp gạch thẻ nhỏ màu đỏ đất nung, có chỗ ngồi ăn nhanh</td></tr>
<tr><td>Mặt bếp</td><td>Mặt đá sáng màu, chậu rửa và vòi tông vàng đồng</td></tr>
<tr><td>Kết nối</td><td>Vách kính lớn nhìn ra sân vườn</td></tr>
</tbody>
</table>
<!--hh-img:img/casamia-balanca/casamia-balanca-park-home-quay-bep-view-vuon.jpg|Quầy bếp gạch thẻ đỏ đất nung Park Home nhìn ra vườn qua vách kính (phối cảnh chủ đầu tư)-->
<h2>Gạch thẻ đỏ đất nung: vì sao là điểm nhấn của bếp Park Home Casamia Balanca?</h2>
<p>Giữa nền gỗ và màu trung tính, sắc đỏ đất nung tạo điểm nhìn ấm cho khu bếp – nơi gia đình tụ họp nhiều nhất. Theo chủ đầu tư, đây là gạch thẻ thủ công, đòi hỏi tỉ mỉ khi hoàn thiện: từ màu, hình dáng viên gạch đến cách ốp theo đường cong của quầy. Màu đỏ đất nung cũng gợi chất liệu ngói, gạch quen thuộc của phố cổ Hội An.</p>
<!--hh-img:img/casamia-balanca/casamia-balanca-park-home-quay-bep-duong-cong.jpg|Đường cong quầy bếp Park Home ốp gạch thẻ thủ công, mặt đá sáng màu (ảnh chủ đầu tư)-->
<h2>Quầy đảo cong của bếp Park Home Casamia Balanca dùng thế nào?</h2>
<ul>
<li><strong>Nấu cùng nhau:</strong> quầy đảo đặt giữa bếp, người nấu, người sơ chế đứng hai phía.</li>
<li><strong>Ăn sáng nhanh:</strong> có ghế quầy, không cần bày bàn ăn chính.</li>
<li><strong>Đường cong:</strong> bo tròn một đầu, đi lại quanh quầy thoáng và an toàn hơn với trẻ nhỏ.</li>
</ul>
<!--hh-img:img/casamia-balanca/casamia-balanca-park-home-bep-gia-dinh.jpg|Gia đình nấu ăn bên quầy đảo gạch thẻ trong bếp Park Home Casamia Balanca (ảnh chủ đầu tư)-->
<h2>Bếp Park Home Casamia Balanca trong tổng thể căn nhà</h2>
<p>Bếp Park Home Casamia Balanca nằm ở tầng trệt, nối liền phòng ăn và mở ra sân vườn bằng vách kính lớn. Cách bố trí này giúp người nấu vẫn nhìn thấy trẻ chơi ngoài sân và đón ánh sáng tự nhiên cả ngày. Với nhà song lập đất 178 m², khu bếp – ăn là không gian sinh hoạt chung lớn nhất, nên việc chọn vật liệu có điểm nhấn như gạch thẻ đỏ đất nung giúp căn nhà có dấu ấn riêng mà không cần nhiều đồ trang trí.</p>
<table>
<thead><tr><th>Dòng sản phẩm</th><th>Loại hình</th><th>Số căn</th><th>Diện tích đất</th></tr></thead>
<tbody>
<tr><td>Park Home</td><td>Song lập</td><td>97</td><td>178 m²</td></tr>
<tr><td>The Boutique</td><td>Liền kề</td><td>46</td><td>169 – 178 m²</td></tr>
<tr><td>Park Villa</td><td>Song lập</td><td>47</td><td>208 – 218 m²</td></tr>
<tr><td>Forestside Villa</td><td>Song lập / đơn lập</td><td>106</td><td>250 – 336 m²</td></tr>
<tr><td>Waterside Villa</td><td>Song lập / đơn lập</td><td>67</td><td>250 – 336 m²</td></tr>
</tbody>
</table>
<p>Park Home là dòng có số căn nhiều nhất trong 363 sản phẩm của dự án, diện tích vừa phải nên phù hợp gia đình 3 thế hệ ở thật hoặc khách mua để cho thuê nghỉ dưỡng dài ngày tại Cẩm Thanh – ngôi làng được <a href="https://tuoitre.vn/nld/print/cam-thanh-celebrated-as-one-of-the-worlds-50-most-stunning-tourist-villages-196251007122135376.htm" target="_blank" rel="noopener">Forbes xếp vào Top 50 làng du lịch đẹp nhất thế giới 2025</a>. Khách thuê dài ngày thường nấu ăn tại nhà, nên bếp Park Home Casamia Balanca rộng, đủ tiện nghi là lợi thế khi cho thuê.</p>
<h2>Bếp Park Home Casamia Balanca: lưu ý khi sử dụng gạch thẻ</h2>
<ul>
<li><strong>Vệ sinh mạch gạch:</strong> gạch thẻ nhỏ có nhiều đường ron; nên lau định kỳ ở khu vực gần chậu rửa và bếp nấu.</li>
<li><strong>Mặt quầy:</strong> mặt đá sáng màu dễ thấy vết bẩn từ dầu, cà phê; nên lau ngay sau khi dùng.</li>
<li><strong>Giữ đồng bộ:</strong> nếu muốn thay đổi bếp sau này, nên giữ quầy gạch thẻ làm điểm nhấn vì đó là chi tiết khó thay thế.</li>
</ul>
<p>Phòng ngủ, phòng khách Park Home theo định hướng lưu trú cùng M Village xem ở bài <a href="/m-village-park-home-casamia-balanca/">M Village và Park Home Casamia Balanca</a>.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Bếp Park Home Casamia Balanca theo hướng ấm, mộc, hợp với gia đình ở thật hoặc cho thuê nghỉ dưỡng dài ngày. Hình ảnh trong bài là phối cảnh và ảnh chủ đầu tư công bố. Khi chọn căn, anh chị nên hỏi rõ gói bàn giao: căn <strong>bàn giao thô</strong> hay <strong>có nội thất</strong>, quầy đảo gạch thẻ và thiết bị bếp có nằm trong gói hay không, và thương hiệu thiết bị cụ thể. Chính sách Park Home hiện có cả phương án nhận thô và phương án full nội thất – xem chi tiết trên <a href="/du-an/casamia-balanca-hoi-an/">trang dự án Casamia Balanca</a>.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Bếp Park Home Casamia Balanca 2026: quầy gạch thẻ đỏ',
			'desc'      => 'Bếp Park Home Casamia Balanca: tủ gỗ trung tính, quầy đảo bo cong ốp gạch thẻ đỏ đất nung thủ công, view vườn. Những điều nên hỏi về gói nội thất.',
			'points'    => array(
				'Bếp Park Home Casamia Balanca: gỗ sáng, màu trung tính',
				'Quầy đảo bo cong ốp gạch thẻ đỏ đất nung thủ công',
				'Vách kính lớn nhìn ra sân vườn',
				'Nên hỏi rõ gói bàn giao thô hay có nội thất',
			),
			'faq'       => array(
				array( 'Bếp Park Home Casamia Balanca có điểm gì nổi bật?', 'Quầy đảo bo cong ốp gạch thẻ nhỏ màu đỏ đất nung, đặt giữa tổng thể tủ gỗ và màu trung tính, theo hình ảnh chủ đầu tư công bố 14/12/2026.' ),
				array( 'Park Home Casamia Balanca có bao nhiêu căn?', 'Park Home là dòng song lập gồm 97 căn, đất 178 m², ven các công viên chủ đề của dự án.' ),
				array( 'Mua Park Home có kèm nội thất bếp không?', 'Tuỳ phương án: chính sách Park Home có cả nhận thô và full nội thất. Nên hỏi rõ quầy đảo và thiết bị bếp có trong gói bàn giao hay không.' ),
			),
		),
		'sources'  => array(),
	);

	/* ---------------- 12/12 19:30 – Rừng dừa Casamia Balanca: 3,72 ha đất dừa nước, ~9 ha cây xanh – mặt nước (QĐ 553/QĐ-UBND, Q&A CĐT) ---------------- */
	$posts[] = array(
		'slug'     => 'rung-dua-casamia-balanca',
		'title'    => 'Rừng dừa Casamia Balanca: 3,72 ha đất dừa nước được bảo tồn, khoảng 9 ha cây xanh – mặt nước theo quy hoạch 1/500',
		'excerpt'  => 'Theo quy hoạch 1/500 (Quyết định 553/QĐ-UBND), Casamia Balanca có 37.193,47 m² đất dừa nước được bảo tồn toàn bộ và khoảng 9 ha cây xanh – mặt nước (gần 29% diện tích), liền kề rừng dừa Bảy Mẫu gần 100 ha.',
		'keyword'  => 'rừng dừa Casamia Balanca',
		'keywords_extra' => array( 'Casamia Balanca cây xanh mặt nước', 'rừng dừa Bảy Mẫu', 'biệt thự sinh thái Hội An' ),
		'project'  => 'casamia-balanca-hoi-an',
		'schedule' => '2026-12-12 21:30',
		'category' => 'Tin dự án',
		'tags'     => array( 'Casamia Balanca', 'Rừng dừa Bảy Mẫu', 'Cẩm Thanh', 'Biệt thự Hội An' ),
		'image'    => 'plugin:img/casamia-balanca/casamia-balanca-flycam-toan-canh-thi-cong.jpg',
		'image_alt' => 'Rừng dừa Casamia Balanca – flycam thực tế khu đô thị bên sông, nhìn ra vịnh Cửa Đại',
		'content'  => <<<HTML
<p><strong>Rừng dừa Casamia Balanca</strong> là điểm khác biệt lớn nhất của khu đô thị sinh thái 31,1 ha tại Cẩm Thanh, Hội An. Theo quy hoạch chi tiết 1/500 (Quyết định 553/QĐ-UBND ngày 04/3/2019), dự án có <strong>37.193,47 m² đất dừa nước (khoảng 3,72 ha)</strong> – quy hoạch yêu cầu bảo tồn toàn bộ dừa nước hiện trạng – và tổng cộng <strong>khoảng 9 ha cây xanh – mặt nước</strong>, gần 29% diện tích. Ranh dự án nằm liền kề rừng dừa Bảy Mẫu – vùng đệm Khu dự trữ sinh quyển thế giới Cù Lao Chàm – Hội An.</p>
<p>Hiệp lấy số liệu theo văn bản quy hoạch và bộ Q&amp;A của chủ đầu tư (4/2026), không dùng số làm tròn trên tài liệu quảng cáo: khoảng 9 ha cây xanh – mặt nước và 3,72 ha đất dừa nước.</p>
<!--hh-featured-->
<h2>Rừng dừa Casamia Balanca: các thông số chính</h2>
<table>
<thead><tr><th>Hạng mục</th><th>Thông số</th></tr></thead>
<tbody>
<tr><td>Quy mô dự án</td><td>311.073,73 m² (31,1 ha) – Khu đô thị Cồn Tiến, phường Hội An Đông (xã Cẩm Thanh cũ)</td></tr>
<tr><td>Đất cây xanh</td><td>47.935,89 m² (15,4%)</td></tr>
<tr><td>Mặt nước</td><td>42.272,33 m² (13,6%)</td></tr>
<tr><td>Cây xanh – mặt nước (Q&amp;A chủ đầu tư)</td><td>90.613,8 m² (~29,1%)</td></tr>
<tr><td>Rừng dừa Casamia Balanca (đất dừa nước)</td><td>37.193,47 m² – bảo tồn toàn bộ dừa nước hiện trạng</td></tr>
<tr><td>Liền kề</td><td>Rừng dừa Bảy Mẫu, gần 100 ha</td></tr>
<tr><td>Phía Đông Nam</td><td>Vịnh Cửa Đại, sông Cổ Cò</td></tr>
<tr><td>Pháp lý</td><td>Đã cấp giấy chứng nhận cho các lô đất ở (tháng 8/2026)</td></tr>
</tbody>
</table>
<h2>Vì sao rừng dừa Casamia Balanca được giữ lại?</h2>
<p>Rừng dừa nước là hệ sinh thái nước lợ đặc trưng của vùng cửa sông Cẩm Thanh, nơi sông Thu Bồn, sông Trường Giang và sông Lộ Cảnh Giang gặp biển. Theo <a href="https://tuoitre.vn/nld/print/cam-thanh-celebrated-as-one-of-the-worlds-50-most-stunning-tourist-villages-196251007122135376.htm" target="_blank" rel="noopener">Báo Người Lao Động</a>, rừng dừa Bảy Mẫu rộng gần 100 ha, giữ nhiều nét của hệ sinh thái rừng ngập mặn cửa sông, được xem như "lá phổi" điều hòa khí hậu cho Hội An.</p>
<p>Thay vì san lấp, quy hoạch 1/500 ghi rõ: bảo tồn toàn bộ diện tích dừa nước hiện trạng, gồm rừng dừa tập trung tại ô F5, và trồng bổ sung dừa nước ở phía Tây Bắc, Tây Nam (ô F1 – F4). Phần rừng dừa Casamia Balanca này nối liền về mặt cảnh quan với rừng dừa Bảy Mẫu bên ngoài, nên cư dân nhìn thấy dừa nước, kênh rạch và mặt nước ngay trong khu ở chứ không phải đi xa.</p>
<!--hh-img:img/casamia-balanca/casamia-balanca-flycam-toan-canh-thi-cong.jpg|Rừng dừa Casamia Balanca nhìn từ flycam thực tế: dãy nhà vườn, kênh nội khu, phía xa là vịnh Cửa Đại và biển-->
<h2>Quanh rừng dừa Casamia Balanca: 9 ha cây xanh – mặt nước gồm những gì?</h2>
<ul>
<li><strong>Nipa Park:</strong> đường dạo trong rừng dừa Casamia Balanca, cầu cảng, lầu vọng cảnh.</li>
<li><strong>Floral Park:</strong> công viên hoa giấy, cổng chào hoa giấy ở lối vào chính.</li>
<li><strong>Hill Park, Sport Park:</strong> công viên chủ đề, sân bóng rổ, cụm 7 sân pickleball.</li>
<li><strong>Grand Central Park:</strong> quảng trường, không gian trung tâm của khu đô thị.</li>
<li><strong>Kênh nội khu và sông Cổ Cò:</strong> biệt thự ven kênh có bến thuyền trước nhà.</li>
</ul>
<p>Danh sách tiện ích chi tiết theo từng công viên xem tại bài <a href="/tien-ich-casamia-balanca-5-cong-vien/">tiện ích Casamia Balanca 5 công viên</a>. Trong bài này Hiệp chỉ tập trung vào phần mảng xanh và mặt nước.</p>
<!--hh-img:img/casamia-balanca/casamia-balanca-ho-boi-vuon-dua.jpg|Hồ bơi giữa hàng dừa và trụ hoa giấy – một phần mảng xanh – mặt nước khoảng 9 ha của Casamia Balanca (ảnh thực tế)-->
<h2>Rừng dừa Casamia Balanca và không gian sống thực tế</h2>
<p>Casamia Balanca đã có hạ tầng, nhà vườn và tiện ích hiện hữu. Ảnh flycam thực tế cho thấy các dãy nhà vườn, kênh nội khu, sân thể thao và phần rừng dừa Casamia Balanca nằm sát sông, phía xa là vịnh Cửa Đại. Cư dân có thể chơi pickleball, đạp xe, chạy bộ trên đường nội khu rợp bóng cây và dùng fitness &amp; pool tại Clubhouse.</p>
<!--hh-img:img/casamia-balanca/casamia-balanca-san-pickleball.jpg|Sân pickleball nội khu Casamia Balanca (ảnh thực tế)-->
<h2>Tác động / nhận định của Hoàng Hiệp</h2>
<p>Ở Hội An, đất ở có rừng dừa tự nhiên và mặt nước ngay trong khu là thứ không thể tạo thêm. Vì vậy rừng dừa Casamia Balanca và mảng xanh – mặt nước khoảng 9 ha là lợi thế dài hạn: giữ nhiệt độ mát hơn, giảm bê tông hóa, và tạo trải nghiệm "ở trong thiên nhiên" mà khách thuê nghỉ dưỡng sẵn sàng trả giá cao hơn.</p>
<p>Với người mua để ở, nên ưu tiên căn gần rừng dừa Casamia Balanca (Nipa Park) hoặc ven kênh nếu thích yên tĩnh; căn gần Grand Central Park nếu muốn đi bộ tới bể bơi, gym. Với người mua cho thuê, các căn view rừng dừa hoặc mặt nước thường dễ chụp ảnh, dễ bán phòng hơn trên các nền tảng lưu trú.</p>
<p>Đọc thêm: <a href="/chinh-sach-ban-hang-casamia-balanca/">chính sách bán hàng Casamia Balanca</a> và <a href="/phap-ly-so-hong-casamia-balanca/">pháp lý sổ hồng Casamia Balanca</a>.</p>
<h2>Dự án liên quan</h2>
<ul>
<li><a href="/du-an/casamia-balanca-hoi-an/">Casamia Balanca Hội An</a> – trang dự án: bảng hàng Park Home, Forestside Villa, chính sách mới nhất.</li>
<li><a href="/du-an/casamia-hoi-an/">Casamia Hội An</a> – khu biệt thự sinh thái đã bàn giao cùng vùng rừng dừa Cẩm Thanh.</li>
</ul>
<p class="src">Nguồn: Quyết định 553/QĐ-UBND ngày 04/3/2019 của UBND tỉnh Quảng Nam (cơ cấu sử dụng đất 1/500); Q&amp;A Casamia Balanca của chủ đầu tư (21/4/2026); Báo Người Lao Động (rừng dừa Bảy Mẫu gần 100 ha). Ảnh: flycam và ảnh tiện ích thực tế tại dự án.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Rừng dừa Casamia Balanca: 3,72 ha dừa nước, 9 ha xanh',
			'desc'      => 'Rừng dừa Casamia Balanca: 3,72 ha đất dừa nước bảo tồn, khoảng 9 ha cây xanh – mặt nước theo quy hoạch 1/500, liền kề rừng dừa Bảy Mẫu tại Cẩm Thanh.',
			'points'    => array(
				'Rừng dừa Casamia Balanca: 37.193,47 m² đất dừa nước, bảo tồn toàn bộ theo quy hoạch 1/500',
				'Khoảng 9 ha cây xanh – mặt nước (gần 29% diện tích)',
				'Liền kề rừng dừa Bảy Mẫu gần 100 ha – vùng đệm Khu dự trữ sinh quyển',
				'Phía Đông Nam là vịnh Cửa Đại, sông Cổ Cò',
			),
			'faq'       => array(
				array( 'Casamia Balanca có bao nhiêu ha cây xanh – mặt nước?', 'Theo quy hoạch 1/500, đất cây xanh 47.935,89 m² và mặt nước 42.272,33 m² – khoảng 9 ha, gần 29% diện tích; trong đó đất dừa nước 37.193,47 m².' ),
				array( 'Casamia Balanca có gần rừng dừa Bảy Mẫu không?', 'Có. Dự án nằm liền kề rừng dừa Bảy Mẫu, rộng gần 100 ha, vùng đệm Khu dự trữ sinh quyển thế giới Cù Lao Chàm – Hội An.' ),
				array( 'Rừng dừa trong dự án dùng làm gì?', 'Là lõi xanh Nipa Park với đường dạo rừng dừa nước, cầu cảng, lầu vọng cảnh cho cư dân.' ),
				array( 'Dự án đã có tiện ích thực tế chưa?', 'Đã có hạ tầng, nhà vườn, hồ bơi, sân pickleball, đường nội khu và Clubhouse hiện hữu.' ),
			),
		),
		'sources'  => array(
			'https://tuoitre.vn/nld/print/cam-thanh-celebrated-as-one-of-the-worlds-50-most-stunning-tourist-villages-196251007122135376.htm',
		),
	);

	/* ---------------- 12/12 15:00 – Cẩm Thanh Top 50 làng đẹp nhất thế giới (Forbes 2025) ---------------- */
	$posts[] = array(
		'slug'     => 'cam-thanh-top-50-lang-dep-nhat-the-gioi',
		'title'    => 'Cẩm Thanh top 50 làng đẹp nhất thế giới: không chỉ rừng dừa, thuyền thúng – mà là đồng lúa, lũy tre, nếp sống làng quê',
		'excerpt'  => 'Cẩm Thanh (Hội An) đứng hạng 20 trong Top 50 làng đẹp nhất thế giới 2025 do Forbes bình chọn – ngôi làng duy nhất của Việt Nam. Ngoài rừng dừa Bảy Mẫu, Cẩm Thanh còn có đồng lúa, lũy tre, đường làng và nhịp sống chậm.',
		'keyword'  => 'Cẩm Thanh top 50 làng đẹp nhất',
		'keywords_extra' => array( 'làng Cẩm Thanh Hội An', 'Forbes làng đẹp nhất thế giới 2025', 'sống ở Cẩm Thanh' ),
		'project'  => 'casamia-balanca-hoi-an',
		'schedule' => '2026-12-13 15:00',
		'category' => 'Tin dự án',
		'tags'     => array( 'Cẩm Thanh', 'Hội An', 'Casamia Balanca', 'Du lịch cộng đồng' ),
		'image'    => 'plugin:img/casamia-hoi-an/casamia-hoi-an-duong-noi-khu-hang-dua.jpg',
		'image_alt' => 'Cẩm Thanh top 50 làng đẹp nhất thế giới – đường hàng dừa trong khu Casamia tại Cẩm Thanh, Hội An (ảnh thực tế)',
		'content'  => <<<HTML
<p>Thông tin <strong>Cẩm Thanh top 50 làng đẹp nhất</strong> thế giới đã khiến ngôi làng ven Hội An được chú ý trở lại. Theo <a href="https://tuoitre.vn/nld/print/cam-thanh-celebrated-as-one-of-the-worlds-50-most-stunning-tourist-villages-196251007122135376.htm" target="_blank" rel="noopener">Báo Người Lao Động</a>, tháng 9/2025 tạp chí Forbes công bố danh sách 50 làng đẹp nhất thế giới năm 2025, trong đó Cẩm Thanh xếp hạng 20 và là ngôi làng duy nhất của Việt Nam được vinh danh.</p>
<p>Nhắc đến Cẩm Thanh, nhiều người chỉ nghĩ đến rừng dừa và thuyền thúng. Nhưng điều làm nên một ngôi làng top 50 là cả một nếp sống: đồng lúa, lũy tre, đường làng, miếu thờ và những con người sống chậm bên sông.</p>
<!--hh-featured-->
<h2>Cẩm Thanh top 50 làng đẹp nhất: vì sao được chọn?</h2>
<table>
<thead><tr><th>Đặc điểm</th><th>Nội dung</th></tr></thead>
<tbody>
<tr><td>Cẩm Thanh top 50 làng đẹp nhất – xếp hạng</td><td>Hạng 20/50 làng đẹp nhất thế giới 2025 (Forbes), đại diện duy nhất của Việt Nam</td></tr>
<tr><td>Địa hình</td><td>"Cuối sông đầu biển" – nơi sông Thu Bồn, Trường Giang, Lộ Cảnh Giang đổ ra biển</td></tr>
<tr><td>Hệ sinh thái</td><td>Nước lợ, vùng đệm Khu dự trữ sinh quyển thế giới Cù Lao Chàm – Hội An</td></tr>
<tr><td>Rừng dừa Bảy Mẫu</td><td>Gần 100 ha, được bao quanh bởi cồn cát, cù lao</td></tr>
<tr><td>Cảnh quan làng</td><td>Sông, đồng lúa, lũy tre, cụm dừa, đình miếu, đường làng</td></tr>
<tr><td>Du lịch cộng đồng</td><td>Thuyền thúng, lớp nấu ăn, homestay, sản phẩm từ dừa, hải sản gần bờ</td></tr>
</tbody>
</table>
<h2>Cẩm Thanh top 50 làng đẹp nhất không chỉ nhờ rừng dừa: đồng lúa, lũy tre, nếp sống</h2>
<p>Theo mô tả của địa phương, sông nước, ruộng lúa, lũy tre, cụm dừa, nơi thờ tự truyền thống và những con đường làng đã cùng nhau dệt nên Cẩm Thanh như một bức tranh thủy mặc. Sáng sớm, người dân ra đồng, ra sông; chiều xuống, xe đạp chậm rãi trên đường làng giữa hai bên lúa xanh. Đây là nhịp sống làm nên Cẩm Thanh top 50 làng đẹp nhất, và là thứ khách nước ngoài tìm đến để trải nghiệm.</p>
<p>Rừng dừa Bảy Mẫu và thuyền thúng chỉ là một phần. Khi giới thiệu Cẩm Thanh top 50 làng đẹp nhất thế giới với khách mua nhà, Hiệp thường nhấn mạnh phần "làng": không khí trong lành, không gian thấp tầng, cộng đồng gắn bó, cách phố cổ Hội An một quãng ngắn nhưng yên tĩnh hơn hẳn.</p>
<!--hh-img:img/casamia-hoi-an/casamia-hoi-an-duong-noi-khu-hang-dua.jpg|Cẩm Thanh top 50 làng đẹp nhất thế giới – đường hàng dừa trong khu biệt thự sinh thái tại Cẩm Thanh (ảnh thực tế)-->
<h2>Du lịch cộng đồng giữ Cẩm Thanh top 50 làng đẹp nhất</h2>
<p>Các mô hình du lịch cộng đồng như thuyền thúng, lớp học nấu ăn, homestay cùng sản phẩm từ dừa và hải sản gần bờ đã biến hệ sinh thái rừng dừa thành nguồn thu nhập lâu dài cho người dân. Nhờ đó áp lực khai thác thiên nhiên giảm đi so với mô hình du lịch đại trà.</p>
<p>Ngày 22/9/2025, UBND phường Hội An Đông công bố đưa vào hoạt động bến thủy nội địa du lịch Thanh Tam, phục vụ lượng khách ngày càng tăng đến khu di tích Cẩm Thanh – rừng dừa Bảy Mẫu. Danh hiệu Cẩm Thanh top 50 làng đẹp nhất thế giới được kỳ vọng giúp địa phương xây dựng thương hiệu điểm đến "xanh – di sản – bền vững".</p>
<h2>Sống ở Cẩm Thanh top 50 làng đẹp nhất: chọn bất động sản nào?</h2>
<p>Cẩm Thanh nằm trong vùng đệm sinh quyển nên đất ở mới rất hạn chế, chủ yếu trong các khu đô thị sinh thái đã có quy hoạch. Khu đô thị Cồn Tiến – <a href="/du-an/casamia-balanca-hoi-an/">Casamia Balanca</a> rộng 31,1 ha, có khoảng 9 ha cây xanh – mặt nước và 3,72 ha đất dừa nước được bảo tồn (theo quy hoạch 1/500), liền kề rừng dừa Bảy Mẫu. Đây là lựa chọn cho ai muốn sống giữa không gian làng quê Cẩm Thanh nhưng vẫn có tiện ích đô thị như Clubhouse, sân pickleball, bể bơi, trường mầm non.</p>
<!--hh-img:img/casamia-balanca/casamia-balanca-dap-xe-quang-truong.jpg|Đạp xe quanh quảng trường hồ nước cổng chào Casamia Balanca tại Cẩm Thanh (ảnh thực tế)-->
<h2>Tác động / nhận định của Hoàng Hiệp</h2>
<p>Danh hiệu Cẩm Thanh top 50 làng đẹp nhất thế giới là "chứng nhận" quốc tế cho chất lượng sống và giá trị du lịch của khu vực. Với bất động sản, nó có hai tác động: lượng khách lưu trú dài ngày tăng, kéo theo nhu cầu thuê biệt thự, nhà vườn; và quỹ đất ở bị giới hạn vì vùng đệm sinh quyển phải được bảo vệ.</p>
<p>Hiệp khuyên khách chọn sản phẩm có pháp lý rõ (đã có sổ), nằm trong khu quy hoạch đồng bộ, tránh mua đất nhỏ lẻ chưa rõ quy hoạch trong vùng đệm. Đọc thêm: <a href="/rung-dua-casamia-balanca/">rừng dừa Casamia Balanca</a> và <a href="/tien-ich-casamia-balanca-5-cong-vien/">tiện ích Casamia Balanca 5 công viên</a>.</p>
<h2>Dự án liên quan</h2>
<ul>
<li><a href="/du-an/casamia-balanca-hoi-an/">Casamia Balanca Hội An</a> – khu đô thị sinh thái đang mở bán tại Cẩm Thanh, liền kề rừng dừa Bảy Mẫu.</li>
<li><a href="/du-an/casamia-hoi-an/">Casamia Hội An</a> – khu biệt thự sinh thái đã bàn giao tại Võng Nhi, Cẩm Thanh.</li>
</ul>
<p class="src">Nguồn: Báo Người Lao Động (theo UBND phường Hội An Đông) về danh sách Top 50 làng đẹp nhất thế giới 2025 của Forbes; thông số dự án theo Quyết định 553/QĐ-UBND (quy hoạch 1/500) và Q&amp;A của chủ đầu tư. Ảnh thực tế tại các khu Casamia ở Cẩm Thanh.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Cẩm Thanh top 50 làng đẹp nhất: hạng 20 Forbes 2025',
			'desc'      => 'Cẩm Thanh top 50 làng đẹp nhất thế giới 2025, hạng 20 theo Forbes: không chỉ rừng dừa Bảy Mẫu mà còn đồng lúa, lũy tre, nếp sống làng quê Hội An.',
			'points'    => array(
				'Cẩm Thanh top 50 làng đẹp nhất thế giới 2025, hạng 20 (Forbes)',
				'Ngôi làng duy nhất của Việt Nam trong danh sách',
				'Rừng dừa Bảy Mẫu gần 100 ha, cùng đồng lúa, lũy tre, đường làng',
				'Casamia Balanca: khoảng 9 ha cây xanh – mặt nước, 3,72 ha đất dừa nước bảo tồn tại Cẩm Thanh',
			),
			'faq'       => array(
				array( 'Cẩm Thanh xếp hạng bao nhiêu trong Top 50 làng đẹp nhất thế giới?', 'Hạng 20 trong danh sách năm 2025 của Forbes và là ngôi làng duy nhất của Việt Nam.' ),
				array( 'Cẩm Thanh có gì ngoài rừng dừa?', 'Đồng lúa, lũy tre, đình miếu, đường làng, nơi ba con sông gặp biển và các mô hình du lịch cộng đồng.' ),
				array( 'Rừng dừa Bảy Mẫu rộng bao nhiêu?', 'Gần 100 ha, là vùng đệm Khu dự trữ sinh quyển thế giới Cù Lao Chàm – Hội An.' ),
				array( 'Muốn sống ở Cẩm Thanh nên chọn dự án nào?', 'Nên chọn khu quy hoạch đồng bộ, pháp lý rõ như Casamia Balanca, liền kề rừng dừa Bảy Mẫu.' ),
			),
		),
		'sources'  => array(
			'https://tuoitre.vn/nld/print/cam-thanh-celebrated-as-one-of-the-worlds-50-most-stunning-tourist-villages-196251007122135376.htm',
		),
	);

	/* ---------------- 13/12 09:00 – Vị trí Casamia Balanca trên hành lang du lịch ven biển ---------------- */
	$posts[] = array(
		'slug'     => 'vi-tri-casamia-balanca-hanh-lang-ven-bien',
		'title'    => 'Vị trí Casamia Balanca trên hành lang du lịch ven biển Đà Nẵng – Hội An – Chu Lai: sát Bảy Mẫu, hướng vịnh Cửa Đại',
		'excerpt'  => 'Vị trí Casamia Balanca: liền kề rừng dừa Bảy Mẫu, phía Đông Nam là vịnh Cửa Đại – sông Cổ Cò, nằm giữa chuỗi điểm đến ven biển từ Đà Nẵng qua Hội An, Hoiana, Vinpearl Nam Hội An đến biển Tam Thanh, nối sân bay Đà Nẵng và sân bay Chu Lai.',
		'keyword'  => 'vị trí Casamia Balanca',
		'keywords_extra' => array( 'hành lang du lịch ven biển Đà Nẵng Hội An', 'Casamia Balanca sân bay Chu Lai', 'đường Võ Chí Công' ),
		'project'  => 'casamia-balanca-hoi-an',
		'schedule' => '2026-12-13 09:00',
		'category' => 'Tin dự án',
		'tags'     => array( 'Casamia Balanca', 'Hội An', 'Võ Chí Công', 'Hành lang ven biển' ),
		'image'    => 'plugin:img/casamia-balanca/so-do-hanh-lang-ven-bien-casamia-balanca.jpg',
		'image_alt' => 'Vị trí Casamia Balanca trên sơ đồ hành lang du lịch ven biển Đà Nẵng – Hội An – Chu Lai (sơ đồ minh hoạ)',
		'content'  => <<<HTML
<p><strong>Vị trí Casamia Balanca</strong> nằm ở điểm giữa của dải du lịch ven biển dài nhất miền Trung: từ biển Mỹ Khê, Ngũ Hành Sơn, qua phố cổ Hội An, Cẩm Thanh, xuống Hoiana, Vinpearl Nam Hội An, biển Tam Thanh và sân bay Chu Lai. Dự án thuộc Khu đô thị Cồn Tiến, phường Hội An Đông (xã Cẩm Thanh cũ), liền kề rừng dừa Bảy Mẫu, phía Đông Nam là vịnh Cửa Đại và sông Cổ Cò.</p>
<p>Hiệp vẽ lại sơ đồ dưới đây để khách thấy rõ chuỗi điểm đến kéo dài suốt bờ biển, thay vì chỉ nhìn một khu đất trên ảnh vệ tinh.</p>
<!--hh-featured-->
<!--hh-img:img/casamia-balanca/so-do-hanh-lang-ven-bien-casamia-balanca.jpg|Vị trí Casamia Balanca trên hành lang du lịch ven biển Đà Nẵng – Hội An – Chu Lai (sơ đồ minh hoạ, không theo tỷ lệ)-->
<h2>Vị trí Casamia Balanca: xung quanh có gì?</h2>
<table>
<thead><tr><th>Hướng</th><th>Điểm kết nối</th></tr></thead>
<tbody>
<tr><td>Liền kề vị trí Casamia Balanca</td><td>Rừng dừa Bảy Mẫu gần 100 ha – vùng đệm Khu dự trữ sinh quyển thế giới Cù Lao Chàm – Hội An</td></tr>
<tr><td>Đông Nam</td><td>Vịnh Cửa Đại, sông Cổ Cò – bến thuyền, cầu cảng, ra biển Cửa Đại, An Bàng</td></tr>
<tr><td>Tây Bắc</td><td>Phố cổ Hội An – Di sản văn hóa thế giới UNESCO</td></tr>
<tr><td>Phía Bắc</td><td>Trục ven biển Võ Chí Công – Trường Sa về Ngũ Hành Sơn, biển Mỹ Khê, trung tâm và sân bay quốc tế Đà Nẵng</td></tr>
<tr><td>Phía Nam</td><td>Qua cầu Cửa Đại tới Hoiana (Duy Xuyên), Vinpearl Nam Hội An (Thăng Bình), biển Tam Thanh (Tam Kỳ), sân bay Chu Lai</td></tr>
<tr><td>Ngoài khơi</td><td>Cù Lao Chàm</td></tr>
</tbody>
</table>
<h2>Vị trí Casamia Balanca giữa hành lang du lịch ven biển</h2>
<p>Dải ven biển từ Đà Nẵng xuống Chu Lai tập trung dày đặc các khu nghỉ dưỡng, sân golf và điểm đến: dải resort Non Nước – Ngũ Hành Sơn, phố cổ Hội An, rừng dừa Bảy Mẫu, quần thể Hoiana ở Duy Xuyên, Vinpearl Nam Hội An ở Thăng Bình, làng bích họa Tam Thanh ở Tam Kỳ. Khách du lịch thường di chuyển dọc trục này trong một chuyến đi, nên một căn nhà nằm giữa chuỗi sẽ dễ khai thác cho thuê hơn.</p>
<p>Vị trí Casamia Balanca ở ngay "nút giữa": lên phía Bắc là Hội An và Đà Nẵng, xuống phía Nam qua cầu Cửa Đại là Hoiana và các khu nghỉ dưỡng mới. Hai đầu chuỗi là hai sân bay: sân bay quốc tế Đà Nẵng và sân bay Chu Lai.</p>
<h2>Giao thông tới vị trí Casamia Balanca: Võ Chí Công và cao tốc nội thị</h2>
<p>Với vị trí Casamia Balanca, trục đường ven biển Võ Chí Công là lối vào chính, cổng chào hoa giấy của dự án mở ra trục này. Theo <a href="https://thanhnien.vn/bao-gio-khoi-cong-tuyen-duong-ket-noi-toc-do-cao-o-da-nang-185261203173747256.htm" target="_blank" rel="noopener">Thanh Niên</a>, thành phố đang chuẩn bị tuyến đường kết nối tốc độ cao từ trung tâm Đà Nẵng đến Chu Lai dài khoảng 87,6 km, yêu cầu khởi công trước ngày 29/3/2027 và hoàn thành trước ngày 30/6/2030. Đoạn phía Nam cơ bản nâng cấp đường ven biển 129 hiện trạng.</p>
<p>Khi tuyến này hoàn thành, thời gian từ vị trí Casamia Balanca về trung tâm Đà Nẵng hay xuống sân bay Chu Lai đều được rút ngắn. Chi tiết xem bài <a href="/tai-dinh-cu-cao-toc-noi-thi-da-nang/">tái định cư cao tốc nội thị Đà Nẵng – Chu Lai</a> và <a href="/cao-toc-noi-thi-da-nang-chu-lai-huong-tuyen/">hướng tuyến cao tốc nội thị</a>.</p>
<!--hh-img:img/casamia-balanca/casamia-balanca-flycam-toan-canh-thi-cong.jpg|Flycam thực tế Casamia Balanca: dự án bên sông, phía xa là vịnh Cửa Đại và biển-->
<h2>Tác động / nhận định của Hoàng Hiệp</h2>
<p>Nhiều video, tài liệu chỉ nói Casamia Balanca "gần phố cổ". Thực ra lợi thế lớn hơn là vị trí nằm giữa cả một hành lang du lịch ven biển, sát rừng dừa Bảy Mẫu và hướng vịnh Cửa Đại. Từ vị trí Casamia Balanca, người mua để nghỉ dưỡng có thể đi phố cổ, ra biển An Bàng, chơi golf Hoiana trong cùng một ngày; người mua cho thuê có tệp khách du lịch đi dọc cả chuỗi.</p>
<p>Điểm cần lưu ý: khoảng cách thực tế đến từng điểm phụ thuộc giờ cao điểm và tuyến đường; Hiệp khuyên khách đến xem vị trí Casamia Balanca một lần, chạy thử từ sân bay Đà Nẵng xuống Cẩm Thanh để tự cảm nhận.</p>
<h2>Dự án liên quan</h2>
<ul>
<li><a href="/du-an/casamia-balanca-hoi-an/">Casamia Balanca Hội An</a> – trang dự án, bảng hàng và chính sách mới nhất.</li>
<li><a href="/du-an/hoiana-resort-golf/">Hoiana Resort &amp; Golf</a> – quần thể nghỉ dưỡng phía Nam cầu Cửa Đại.</li>
<li><a href="/du-an/vinpearl-nam-hoi-an-villa/">Vinpearl Nam Hội An</a> – khu nghỉ dưỡng ven biển Thăng Bình trên cùng hành lang.</li>
</ul>
<p class="src">Nguồn: thông số và vị trí dự án theo chủ đầu tư Đạt Phương; Thanh Niên ngày 3/12/2026 (tuyến đường kết nối tốc độ cao Đà Nẵng – Chu Lai). Sơ đồ do Hoàng Hiệp vẽ minh hoạ, không theo tỷ lệ.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Vị trí Casamia Balanca: nối 2 sân bay, sát Bảy Mẫu',
			'desc'      => 'Vị trí Casamia Balanca: liền kề rừng dừa Bảy Mẫu, Đông Nam là vịnh Cửa Đại – sông Cổ Cò, giữa hành lang du lịch ven biển Đà Nẵng – Hội An – Chu Lai.',
			'points'    => array(
				'Vị trí Casamia Balanca: liền kề rừng dừa Bảy Mẫu, Đông Nam là vịnh Cửa Đại – sông Cổ Cò',
				'Nằm giữa chuỗi điểm đến Mỹ Khê – Hội An – Hoiana – Vinpearl Nam Hội An – Tam Thanh',
				'Hai đầu hành lang: sân bay quốc tế Đà Nẵng và sân bay Chu Lai',
				'Cao tốc nội thị Đà Nẵng – Chu Lai dự kiến khởi công trước 29/3/2027',
			),
			'faq'       => array(
				array( 'Casamia Balanca nằm ở đâu?', 'Tại Khu đô thị Cồn Tiến, phường Hội An Đông (xã Cẩm Thanh cũ), liền kề rừng dừa Bảy Mẫu, bên sông Cổ Cò.' ),
				array( 'Phía Đông Nam dự án là gì?', 'Là vịnh Cửa Đại và sông Cổ Cò, có bến thuyền, cầu cảng ra biển Cửa Đại, An Bàng.' ),
				array( 'Từ Casamia Balanca đi sân bay nào?', 'Theo trục ven biển lên sân bay quốc tế Đà Nẵng ở phía Bắc hoặc xuống sân bay Chu Lai ở phía Nam.' ),
				array( 'Gần dự án có khu nghỉ dưỡng nào?', 'Hoiana ở Duy Xuyên, Vinpearl Nam Hội An ở Thăng Bình, dải resort Ngũ Hành Sơn và biển Tam Thanh.' ),
			),
		),
		'sources'  => array(
			'https://thanhnien.vn/bao-gio-khoi-cong-tuyen-duong-ket-noi-toc-do-cao-o-da-nang-185261203173747256.htm',
		),
	);

	/* ---------------- 12/12 10:30 – Phân tích quy hoạch 1/500 Casamia Balanca (QĐ 553/QĐ-UBND 2019 + Q&A CĐT 4/2026) ---------------- */
	$posts[] = array(
		'slug'     => 'quy-hoach-1-500-casamia-balanca',
		'title'    => 'Quy hoạch 1/500 Casamia Balanca: đọc kỹ từng con số – 311.073 m², 29% cây xanh mặt nước, 363 sản phẩm và những điểm khác biệt',
		'excerpt'  => 'Phân tích quy hoạch 1/500 Casamia Balanca theo Quyết định 553/QĐ-UBND (2019) và bộ Q&A của chủ đầu tư (4/2026): cơ cấu đất, thay đổi so với bản 2017, mật độ, tầng cao, 363 sản phẩm, nhà ở xã hội 684 căn và các con số cần đối chiếu.',
		'keyword'  => 'quy hoạch 1/500 Casamia Balanca',
		'keywords_extra' => array( 'khu đô thị Cồn Tiến', 'Quyết định 553/QĐ-UBND Cồn Tiến', 'mật độ xây dựng Casamia Balanca', 'cơ cấu sản phẩm Casamia Balanca' ),
		'project'  => 'casamia-balanca-hoi-an',
		'schedule' => '2026-12-12 10:30',
		'category' => 'Tin dự án',
		'tags'     => array( 'Casamia Balanca', 'Quy hoạch 1/500', 'Cồn Tiến', 'Hội An' ),
		'image'    => 'plugin:img/casamia-balanca/co-cau-su-dung-dat-quy-hoach-1-500-casamia-balanca.jpg',
		'image_alt' => 'Quy hoạch 1/500 Casamia Balanca – biểu đồ cơ cấu sử dụng đất bản 2017 và điều chỉnh 2019',
		'content'  => <<<HTML
<p><strong>Quy hoạch 1/500 Casamia Balanca</strong> (tên pháp lý: Khu đô thị Cồn Tiến, xã Cẩm Thanh cũ, nay là phường Hội An Đông) được UBND tỉnh Quảng Nam phê duyệt lần đầu bằng Quyết định 3534/QĐ-UBND ngày 03/10/2017 và điều chỉnh cục bộ bằng Quyết định 553/QĐ-UBND ngày 04/3/2019. Bài này Hiệp đọc lại toàn bộ con số trong quyết định 2019, đối chiếu với bộ Q&amp;A chủ đầu tư phát hành ngày 21/4/2026, để anh chị có một bộ số liệu chuẩn theo văn bản – thay vì các con số làm tròn trên tài liệu quảng cáo.</p>
<!--hh-featured-->
<h2>Cơ cấu đất trong quy hoạch 1/500 Casamia Balanca</h2>
<table>
<thead><tr><th>Loại đất (QĐ 553/QĐ-UBND)</th><th>Diện tích</th><th>Tỷ lệ</th></tr></thead>
<tbody>
<tr><td>Đất ở – trong đó đất nhà ở xã hội 23.934,36 m², liền kề 1: 6.170,91 m², liền kề 2: 27.636,70 m², biệt thự: 61.822,89 m²</td><td>119.564,86 m²</td><td>38,4%</td></tr>
<tr><td>Đất cây xanh – trong đó dừa nước 37.193,47 m², cây xanh 10.742,42 m²</td><td>47.935,89 m²</td><td>15,4%</td></tr>
<tr><td>Mặt nước</td><td>42.272,33 m²</td><td>13,6%</td></tr>
<tr><td>Thương mại – dịch vụ (D1 – D4)</td><td>28.009,34 m²</td><td>9,0%</td></tr>
<tr><td>Hạ tầng kỹ thuật chung</td><td>53.240,06 m²</td><td>17,1%</td></tr>
<tr><td>Đất chỉnh trang (khu dân cư hiện trạng)</td><td>11.751,38 m²</td><td>3,8%</td></tr>
<tr><td>Nhà trẻ / bãi đỗ xe / đất chuyên dùng</td><td>3.352,55 / 3.119,38 / 1.827,94 m²</td><td>1,1 / 1,0 / 0,6%</td></tr>
<tr><td><strong>Tổng</strong></td><td><strong>311.073,73 m²</strong></td><td><strong>100%</strong></td></tr>
</tbody>
</table>
<p>Cộng đất cây xanh và mặt nước được 90.208,22 m² – khoảng <strong>9 ha, gần 29%</strong> diện tích. Bộ Q&amp;A của chủ đầu tư ghi 90.613,8 m² (~29,1%) và đất ở 119.307,3 m² (~38,3%), lệch vài trăm m² so với quyết định 2019 – nhiều khả năng do đo đạc, cắm mốc hoặc điều chỉnh nhỏ sau này.</p>
<!--hh-img:img/casamia-balanca/co-cau-su-dung-dat-quy-hoach-1-500-casamia-balanca.jpg|Quy hoạch 1/500 Casamia Balanca: cơ cấu sử dụng đất bản duyệt 2017 so với điều chỉnh 2019 (biểu đồ Hoàng Hiệp vẽ từ QĐ 553/QĐ-UBND)-->
<h2>Đối chiếu số liệu Q&amp;A với quy hoạch 1/500 Casamia Balanca</h2>
<p>Hiệp lấy bộ Q&amp;A của chủ đầu tư (21/4/2026) làm số liệu chính, rồi kiểm từng con số với quy hoạch 1/500 Casamia Balanca (Quyết định 553/QĐ-UBND):</p>
<table>
<thead><tr><th>Chỉ tiêu</th><th>Q&amp;A chủ đầu tư</th><th>Quy hoạch 1/500 (QĐ 553)</th><th>Kết quả</th></tr></thead>
<tbody>
<tr><td>Diện tích dự án</td><td>31,1 ha</td><td>311.073,73 m²</td><td>Khớp</td></tr>
<tr><td>Đất ở</td><td>119.307,3 m² (~38,3%)</td><td>119.564,86 m² (38,4%)</td><td>Lệch 257,56 m² (0,2%)</td></tr>
<tr><td>Cây xanh, mặt nước</td><td>90.613,8 m² (~29,1%)</td><td>47.935,89 + 42.272,33 = 90.208,22 m² (29,0%)</td><td>Lệch 405,58 m² (0,4%)</td></tr>
<tr><td>Mật độ xây dựng</td><td>Gộp khoảng 23,1%</td><td>Không ghi mật độ gộp, chỉ ghi từng lô</td><td>Chưa đối chiếu được</td></tr>
<tr><td>Rừng dừa</td><td>Không ghi diện tích</td><td>Đất dừa nước 37.193,47 m², bảo tồn toàn bộ</td><td>Dùng số quy hoạch</td></tr>
<tr><td>Số sản phẩm</td><td>363</td><td>319 lô thương mại (52 + 106 + 161)</td><td>Khác – cách chia lô đã đổi</td></tr>
<tr><td>Diện tích lô</td><td>169 – 336 m²</td><td>110 – 135 / 200 – 350 / 360 – 500 m²</td><td>Khác</td></tr>
<tr><td>Tầng cao</td><td>2 – 3 tầng + tầng kỹ thuật</td><td>Tối đa 3 tầng, tính cả tầng kỹ thuật</td><td>Cần hỏi rõ</td></tr>
<tr><td>Độ sâu mặt nước</td><td>Trung bình 2 m (theo thủy triều)</td><td>Trung bình 1,5 m</td><td>Lệch</td></tr>
<tr><td>Điện, nước, cây đường phố</td><td>Điện, viễn thông đi ngầm; nước nhà máy Hội An; cây cách lề 0,6 – 1 m</td><td>Lưới điện đi ngầm; nước nhà máy Hội An; cây cách lề 0,6 – 1 m</td><td>Khớp</td></tr>
<tr><td>Trường mầm non, khách sạn – hội nghị</td><td>Mầm non đã xong; khách sạn 5*, hội nghị dự kiến 2027</td><td>Đất nhà trẻ 3.352,55 m²; đất thương mại – dịch vụ 28.009,34 m²</td><td>Khớp quỹ đất</td></tr>
<tr><td>Nhà ở xã hội</td><td>Không nhắc</td><td>23.934,36 m² (ô X1 – X3)</td><td>Đã khởi công 684 căn (7/2026)</td></tr>
</tbody>
</table>
<p>Theo quy hoạch 1/500 Casamia Balanca, hai chỉ tiêu quan trọng nhất – đất ở và cây xanh, mặt nước – lệch dưới 0,5% so với Q&amp;A, có thể do đo đạc, cắm mốc. Phần khác thật sự là cách chia lô và số sản phẩm: Q&amp;A phản ánh phương án bán hàng hiện nay, khác quy hoạch 1/500 Casamia Balanca bản 2019.</p>
<h2>Quy hoạch 1/500 Casamia Balanca: bản 2017 và bản điều chỉnh 2019 khác nhau thế nào?</h2>
<ul>
<li><strong>Mặt nước trong quy hoạch 1/500 Casamia Balanca giảm 1,49 ha</strong> (57.208,61 → 42.272,33 m², từ 18,4% xuống 13,6%) – thay đổi lớn nhất.</li>
<li><strong>Thêm 2,39 ha đất nhà ở xã hội</strong> (ô X1 – X3) – bản 2017 không có. Đây chính là dự án nhà ở xã hội 684 căn khởi công ngày 14/7/2026.</li>
<li><strong>Bỏ 0,85 ha đất tái định cư</strong>, thêm 1,18 ha đất chỉnh trang cho khu dân cư hiện trạng.</li>
<li><strong>Đất biệt thự giảm 1,15 ha</strong> (73.345,77 → 61.822,89 m²); thêm nhóm liền kề 1 (6.170,91 m²).</li>
<li><strong>Thương mại – dịch vụ tăng 0,55 ha</strong> (lên 28.009,34 m², 9%) – quỹ đất cho khách sạn, hội nghị, thương mại.</li>
<li><strong>Đất dừa nước tăng nhẹ</strong> (36.742,20 → 37.193,47 m²); quy hoạch yêu cầu bảo tồn toàn bộ dừa nước hiện trạng (ô F5) và trồng bổ sung ở ô F1 – F4.</li>
</ul>
<h2>Mật độ, tầng cao, kích thước lô theo quy hoạch 1/500 Casamia Balanca</h2>
<table>
<thead><tr><th>Chỉ tiêu</th><th>Quy hoạch 1/500 Casamia Balanca (2019)</th><th>Q&amp;A chủ đầu tư (2026)</th></tr></thead>
<tbody>
<tr><td>Mật độ xây dựng</td><td>Theo từng lô: biệt thự 42 – 53%, liền kề 2: 47 – 63%, liền kề 1: 78 – 83%</td><td>Gộp toàn khu khoảng 23,1%; Park Villa 40,25 – 52,68%, Forestside/Waterside 46,28 – 51,5%, Park Home 59,92%, The Boutique 69 – 71%</td></tr>
<tr><td>Tầng cao</td><td>Tối đa 3 tầng (quy định tính cả tầng kỹ thuật)</td><td>2 – 3 tầng + tầng kỹ thuật, cao 10,2 – 13,5 m</td></tr>
<tr><td>Diện tích lô</td><td>Liền kề 1: 110 – 135 m²; liền kề 2: 200 – 350 m²; biệt thự: 360 – 500 m²</td><td>169 – 336 m² tùy dòng sản phẩm</td></tr>
<tr><td>Số lô / sản phẩm</td><td>319 lô thương mại (52 + 106 + 161) + nhà ở xã hội</td><td>363 sản phẩm</td></tr>
<tr><td>Kiến trúc</td><td>Mái dốc, hoặc mái dốc kết hợp mái bằng phủ cây xanh</td><td>Mid-century / Modern Tropical Minimalism</td></tr>
</tbody>
</table>
<p>Hai cột cho thấy cách chia lô hiện nay khác quy hoạch 1/500 Casamia Balanca bản 2019: lô nhỏ hơn, nhiều sản phẩm hơn. Lấy 119.307,3 m² đất ở trừ 23.934,36 m² nhà ở xã hội còn khoảng 95.373 m²; chia cho 363 sản phẩm được trung bình khoảng 263 m²/lô – khớp với dải 169 – 336 m² trong Q&amp;A. Hiệp chưa thấy văn bản điều chỉnh sau năm 2019 trong hồ sơ được cung cấp, nên khi mua căn cụ thể anh chị nên xem bản vẽ tổng mặt bằng và giấy chứng nhận của chính lô đó.</p>
<h2>363 sản phẩm trên nền quy hoạch 1/500 Casamia Balanca</h2>
<table>
<thead><tr><th>Dòng</th><th>Loại hình</th><th>Số căn</th><th>Tỷ trọng</th><th>Diện tích đất</th></tr></thead>
<tbody>
<tr><td>Forestside Villa</td><td>Song lập / đơn lập</td><td>106</td><td>29,2%</td><td>250 – 336 m²</td></tr>
<tr><td>Park Home</td><td>Song lập</td><td>97</td><td>26,7%</td><td>178 m²</td></tr>
<tr><td>Waterside Villa</td><td>Song lập / đơn lập</td><td>67</td><td>18,5%</td><td>250 – 336 m²</td></tr>
<tr><td>Park Villa</td><td>Song lập</td><td>47</td><td>12,9%</td><td>208 – 218 m²</td></tr>
<tr><td>The Boutique</td><td>Liền kề</td><td>46</td><td>12,7%</td><td>169 – 178 m²</td></tr>
</tbody>
</table>
<p>Gần một nửa sản phẩm (173 căn, 47,7%) là biệt thự cạnh rừng dừa hoặc ven nước (Forestside, Waterside). Theo Q&amp;A, dự án chia 3 phân khu La Suna, La Palma, La Riva; lòng sông giữa hai dãy nhà rộng trung bình khoảng 20 m, sâu khoảng 2 m (lên xuống theo thủy triều).</p>
<h2>Liên tưởng để dễ hình dung quy hoạch 1/500 Casamia Balanca</h2>
<ul>
<li><strong>9 ha cây xanh – mặt nước</strong> trong quy hoạch 1/500 Casamia Balanca tương đương khoảng 12 – 13 sân bóng đá tiêu chuẩn (105 × 68 m).</li>
<li><strong>Đất dừa nước 3,72 ha</strong> ≈ 5 sân bóng; bằng khoảng 3,7% diện tích rừng dừa Bảy Mẫu (gần 100 ha) liền kề.</li>
<li><strong>Bình quân mỗi sản phẩm</strong> thương mại có khoảng 250 m² cây xanh – mặt nước của khu (90.613,8 m² chia 363) – gần bằng diện tích một lô biệt thự.</li>
<li><strong>Quy mô so với các dự án cùng chủ đầu tư:</strong> Casamia Balanca (31,1 ha) gấp đôi <a href="/du-an/casamia-hoi-an/">Casamia Hội An</a> (15,6 ha, đất ở khoảng 6 ha – cùng tỷ lệ đất ở khoảng 38%) và gần gấp 5 lần <a href="/du-an/casamia-calm-hoi-an/">Casamia Calm</a> (khoảng 6,4 ha, đất ở khoảng 36%, cây xanh – mặt nước khoảng 25%).</li>
</ul>
<h2>Hạ tầng kỹ thuật trong quy hoạch 1/500 Casamia Balanca</h2>
<ul>
<li><strong>Giao thông:</strong> trục nối đường đối ngoại rộng 24 m, phố chính 17,5 m, tuyến nhánh 9,5 – 13,5 m; đấu nối đường dẫn cầu Cửa Đại (nay là trục Võ Chí Công); thêm lối vào du thuyền bằng đường thủy (theo Q&amp;A).</li>
<li><strong>San nền:</strong> cao độ trung bình +2,30 m, cao nhất +2,50 m; quy hoạch ghi chiều sâu mặt nước trung bình 1,5 m.</li>
<li><strong>Điện:</strong> nhu cầu khoảng 3.800 kVA, 8 trạm biến áp, toàn bộ lưới điện đi ngầm.</li>
<li><strong>Nước:</strong> cấp khoảng 650 m³/ngày đêm từ nhà máy nước Hội An; nước thải khoảng 245 m³/ngày đêm, thu gom về trạm xử lý; rác khoảng 1,61 tấn/ngày đêm.</li>
</ul>
<h2>Quy hoạch 1/500 Casamia Balanca: những con số cần đối chiếu</h2>
<table>
<thead><tr><th>Nội dung</th><th>Quy hoạch 1/500 Casamia Balanca / hồ sơ</th><th>Tài liệu bán hàng</th></tr></thead>
<tbody>
<tr><td>Cây xanh – mặt nước</td><td>~9,02 ha (QĐ 553) · 9,06 ha (Q&amp;A)</td><td>Có tài liệu ghi "8 ha"</td></tr>
<tr><td>Rừng dừa bảo tồn</td><td>Đất dừa nước 3,72 ha (QĐ 553)</td><td>Có tài liệu ghi "3,6 ha"</td></tr>
<tr><td>Tên sông phía Đông, Nam</td><td>Quyết định ghi "sông Đế Võng"; có hành lang luồng sông Cổ Cò</td><td>Sông Cổ Cò, vịnh Cửa Đại</td></tr>
<tr><td>Độ sâu mặt nước</td><td>Trung bình 1,5 m (QĐ 553)</td><td>Khoảng 2 m theo thủy triều (Q&amp;A)</td></tr>
<tr><td>Thời hạn sử dụng đất</td><td>Giấy chứng nhận lô SL3 (8/2026) đứng tên chủ đầu tư ghi đến 18/6/2069</td><td>Q&amp;A ghi "lâu dài"</td></tr>
<tr><td>Tầng cao</td><td>Tối đa 3 tầng, tính cả tầng kỹ thuật</td><td>2 – 3 tầng + tầng kỹ thuật</td></tr>
</tbody>
</table>
<p>Con số "3,6 ha" có thể là riêng ô rừng dừa tập trung F5; quyết định không ghi diện tích từng ô nên Hiệp chưa kiểm chứng được. Thời hạn ghi trên sổ khi sang tên cho người mua phụ thuộc quy định hiện hành – nên hỏi rõ trước khi ký.</p>
<h2>Nhà ở xã hội 684 căn trong quy hoạch 1/500 Casamia Balanca</h2>
<p>Ô đất nhà ở xã hội khoảng 23.935 m² trong quy hoạch 1/500 Casamia Balanca bản 2019 đã được triển khai: theo <a href="https://baodanang.vn/khoi-cong-du-an-nha-o-xa-hoi-quy-mo-dau-tu-700-ty-dong-tai-khu-do-thi-con-tien-3344256.html" target="_blank" rel="noopener">Báo Đà Nẵng</a>, ngày 14/7/2026 dự án nhà ở xã hội tại Khu đô thị Cồn Tiến khởi công, gồm 4 khối chung cư 7 tầng, khoảng 684 căn, tổng vốn khoảng 700 tỷ đồng, thực hiện từ quý III/2026 đến quý IV/2028. Với cư dân biệt thự, khối nhà ở xã hội mang lại cộng đồng đông hơn, dịch vụ quanh khu sầm uất hơn; ngược lại, ai muốn sự riêng tư tuyệt đối nên chọn dãy xa ô X1 – X3.</p>
<h2>Tác động / nhận định của Hoàng Hiệp</h2>
<p>Đọc kỹ quy hoạch 1/500 Casamia Balanca, điểm mạnh nhất là tỷ lệ gần 29% cây xanh – mặt nước, mật độ gộp khoảng 23,1% và quy định bảo tồn toàn bộ dừa nước – những chỉ tiêu khó tìm ở khu đô thị ven biển. Điểm cần lưu ý là cách chia lô thực tế khác bản 2019 và vài con số trên tài liệu bán hàng chưa khớp văn bản. Khi tư vấn, Hiệp dùng số theo quy hoạch 1/500 Casamia Balanca và Q&amp;A, đồng thời gửi khách bản vẽ lô cụ thể để đối chiếu.</p>
<p>Đọc thêm: <a href="/phap-ly-so-hong-casamia-balanca/">pháp lý sổ hồng Casamia Balanca</a>, <a href="/chinh-sach-ban-hang-casamia-balanca/">chính sách bán hàng Casamia Balanca</a> và <a href="/tien-ich-casamia-balanca-5-cong-vien/">tiện ích Casamia Balanca 5 công viên</a>.</p>
<h2>Dự án liên quan</h2>
<ul>
<li><a href="/du-an/casamia-balanca-hoi-an/">Casamia Balanca Hội An</a> – bảng thông số theo quy hoạch 1/500 Casamia Balanca, 5 dòng sản phẩm, chính sách mới nhất.</li>
<li><a href="/du-an/casamia-hoi-an/">Casamia Hội An</a> và <a href="/du-an/casamia-calm-hoi-an/">Casamia Calm</a> – hai dự án đã bàn giao của cùng chủ đầu tư.</li>
</ul>
<p class="src">Nguồn: Quyết định 553/QĐ-UBND ngày 04/3/2019 của UBND tỉnh Quảng Nam (điều chỉnh cục bộ và Quy định quản lý xây dựng theo quy hoạch chi tiết 1/500 Khu đô thị Cồn Tiến); Q&amp;A dự án Casamia Balanca của chủ đầu tư (21/4/2026); Báo Đà Nẵng ngày 14/7/2026. Số liệu Casamia Hội An, Casamia Calm theo trang dự án trên hiephoangmt.com.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Quy hoạch 1/500 Casamia Balanca: 29% xanh, 363 căn',
			'desc'      => 'Quy hoạch 1/500 Casamia Balanca theo QĐ 553/QĐ-UBND: 311.073 m², gần 29% cây xanh – mặt nước, mật độ gộp 23,1%, 363 sản phẩm và các số cần đối chiếu.',
			'points'    => array(
				'Quy hoạch 1/500 Casamia Balanca: 311.073,73 m², đất ở 38,4%, cây xanh 15,4%, mặt nước 13,6%',
				'Điều chỉnh 2019: mặt nước giảm 1,49 ha, thêm 2,39 ha nhà ở xã hội, bỏ đất tái định cư',
				'Q&A 2026: 363 sản phẩm, 5 dòng, mật độ gộp khoảng 23,1%',
				'Đất dừa nước 37.193,47 m² – bảo tồn toàn bộ dừa nước hiện trạng',
				'Nhà ở xã hội 684 căn trong khu Cồn Tiến khởi công 14/7/2026',
			),
			'faq'       => array(
				array( 'Quy hoạch 1/500 Casamia Balanca được duyệt khi nào?', 'Lần đầu theo Quyết định 3534/QĐ-UBND ngày 03/10/2017, điều chỉnh cục bộ theo Quyết định 553/QĐ-UBND ngày 04/3/2019 của UBND tỉnh Quảng Nam.' ),
				array( 'Casamia Balanca có bao nhiêu cây xanh – mặt nước?', 'Đất cây xanh 47.935,89 m² và mặt nước 42.272,33 m² – khoảng 9 ha, gần 29% diện tích.' ),
				array( 'Mật độ xây dựng Casamia Balanca là bao nhiêu?', 'Mật độ gộp toàn khu khoảng 23,1% theo chủ đầu tư; mật độ từng lô từ khoảng 40% (biệt thự) đến 71% (liền kề).' ),
				array( 'Casamia Balanca có bao nhiêu sản phẩm?', '363 sản phẩm: Forestside Villa 106, Park Home 97, Waterside Villa 67, Park Villa 47, The Boutique 46.' ),
				array( 'Trong khu có nhà ở xã hội không?', 'Có. Ô đất khoảng 2,39 ha, dự án khoảng 684 căn, 4 khối 7 tầng, khởi công 14/7/2026.' ),
			),
		),
		'sources'  => array(
			'https://baodanang.vn/khoi-cong-du-an-nha-o-xa-hoi-quy-mo-dau-tu-700-ty-dong-tai-khu-do-thi-con-tien-3344256.html',
		),
	);


	/* ---------------- 17/12 10:15 – Penthouse Spana Tower: trang tổng hợp 52 căn tầng 22 (tài liệu đào tạo CĐT 28/7/2026, mặt bằng tầng 22 S1, S2 – đã xoá mã căn). Chờ anh Hiệp trả lời "đăng". ---------------- */
	$posts[] = array(
		'slug'     => 'penthouse-spana-tower',
		'rev'      => 3, // 26/12: chiết khấu thanh toán sớm tháng 01/2027. // 24/12: link tới trang dự án Penthouse Spana Tower.
		'title'    => 'Penthouse Spana Tower: 52 căn tầng 22 hai tòa S1, S2 – loại căn, diện tích, duplex và giá',
		'excerpt'  => 'Penthouse Spana Tower gồm 52 căn trên tầng 22 – tầng trên cùng của hai tòa S1 (27 căn) và S2 (25 căn) ở chân cầu Hòa Xuân. Hiệp tổng hợp loại căn, diện tích, gợi ý duplex tầng lửng, giá tham khảo và cách thanh toán.',
		'keyword'  => 'penthouse Spana Tower',
		'keywords_extra' => array( 'Spana Tower tầng 22', 'penthouse Hòa Xuân', 'penthouse Sun NeO City' ),
		'project'  => 'spana-tower',
		'schedule' => '2026-12-17 10:15',
		'category' => 'Tin dự án',
		'tags'     => array( 'Spana Tower', 'Penthouse', 'Sun NeO City' ),
		'image'    => 'plugin:img/spana-tower/spana-tower-phoi-canh-tren-cao-ven-song.jpg',
		'image_alt' => 'Penthouse Spana Tower – tầng 22 hai tòa S1, S2 ven sông Cẩm Lệ, chân cầu Hòa Xuân (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p><strong>Penthouse Spana Tower</strong> là 52 căn nằm trên tầng 22 – tầng trên cùng của hai tòa S1 và S2, dự án căn hộ Sun Group ngay chân cầu Hòa Xuân, ven sông Cẩm Lệ (Đà Nẵng). Số căn ít so với tổng 1.237 căn của dự án, tầm nhìn thoáng nhất tòa và có thể làm thêm tầng lửng thành duplex.</p>
<p>Bài này gom mọi thông tin về penthouse Spana Tower vào một chỗ: số căn từng tòa, loại căn và diện tích, gợi ý duplex, giá tham khảo và cách thanh toán. Thông tin dự án chung xem tại <a href="/du-an/spana-tower/">trang dự án Spana Tower</a>.</p>
<!--hh-featured-->
<h2>Penthouse Spana Tower có bao nhiêu căn?</h2>
<p>Theo tài liệu đào tạo shop khối đế – penthouse Nam Đà Nẵng của chủ đầu tư (28/7/2026), penthouse Spana Tower có <strong>52 căn</strong>, nhiều nhất trong ba dự án căn hộ Sun Group ở Hòa Xuân. Đếm trên mặt bằng tầng 22: tòa S1 có 27 căn, tòa S2 có 25 căn.</p>
<table>
<thead><tr><th>Dự án (Sun NeO City)</th><th>Tầng penthouse</th><th>Số căn penthouse</th></tr></thead>
<tbody>
<tr><td>Spana Tower</td><td>Tầng 22, tòa S1 và S2</td><td>52</td></tr>
<tr><td>Cora Tower</td><td>Tầng 25, tòa A1 và A2</td><td>48</td></tr>
<tr><td>S-Light Tower</td><td>Tầng 22, tòa SL1 và SL2</td><td>32</td></tr>
</tbody>
</table>
<p>Chủ đầu tư chia 52 căn penthouse Spana Tower thành 4 nhóm: nhóm 1 có 1 căn, nhóm 2 có 39 căn, nhóm 3 có 7 căn, nhóm 4 có 5 căn. So sánh chung ba dự án xem bài <a href="/penthouse-spana-cora-s-light-sun-neo-city/">penthouse Spana, Cora, S-Light</a>.</p>
<h2>Loại căn và diện tích penthouse Spana Tower từng tòa</h2>
<p>Hai tòa có cơ cấu căn khác nhau. Diện tích dưới đây là diện tích thông thủy ghi trên mặt bằng tầng 22, làm tròn theo nhóm, không ghi mã căn.</p>
<table>
<thead><tr><th>Tòa</th><th>Số căn</th><th>Loại căn</th><th>Diện tích thông thủy</th></tr></thead>
<tbody>
<tr><td>S1</td><td>27</td><td>1PN</td><td>52,3 – 65,3 m²</td></tr>
<tr><td>S1</td><td>(trong 27)</td><td>2PN, gồm 2 căn góc lớn</td><td>61,5 – 96,5 m²</td></tr>
<tr><td>S2</td><td>25</td><td>Studio, 1PN, 1PN+</td><td>33,7 – 74,7 m²</td></tr>
<tr><td>S2</td><td>(trong 25)</td><td>2PN</td><td>74,4 – 90,1 m²</td></tr>
</tbody>
</table>
<!--hh-img:img/spana-tower/spana-tower-penthouse-tang-22-toa-s1.jpg|Mặt bằng tầng 22 tòa S1 – tầng penthouse Spana Tower (đã ẩn mã căn; số liệu tham khảo theo chủ đầu tư)-->
<p>Tòa S1 nhiều căn 1PN cùng cỡ khoảng 53 m² chạy dọc hai dãy, căn 2PN nằm ở các đầu hồi. Tòa S2 đa dạng hơn: có cả studio khoảng 33,7 m² và căn 2PN góc khoảng 90 m².</p>
<!--hh-img:img/spana-tower/spana-tower-penthouse-tang-22-toa-s2.jpg|Mặt bằng tầng 22 tòa S2 – penthouse Spana Tower có studio, 1PN, 1PN+ và 2PN (đã ẩn mã căn)-->
<h2>Duplex penthouse Spana Tower: thêm tầng lửng trong căn</h2>
<p>Theo hỏi đáp của chủ đầu tư cho penthouse khu Hòa Xuân, trần penthouse cao tới khoảng 7 m nên khách có thể làm thêm tầng lửng thành căn duplex. Chủ đầu tư có bản gợi ý duplex cho từng căn: căn 1PN bố trí thành 1PN+, căn 2PN góc thành 3PN.</p>
<p>Layout duplex tầng dưới và tầng lửng của 4 mẫu căn, tầm nhìn từng hướng và bảng loại căn có tại trang <a href="/du-an/penthouse-spana-tower/">penthouse duplex Spana Tower</a>.</p>
<ul>
<li><strong>Giá tính theo căn</strong>, không tính thêm tiền cho diện tích tầng lửng.</li>
<li>Tầng lửng do khách <strong>tự hoàn thiện</strong>, không được ảnh hưởng kết cấu, cơ điện, kiến trúc tòa nhà.</li>
<li>Khách nộp hồ sơ phương án thi công để ban quản lý duyệt như căn hộ thông thường.</li>
</ul>
<!--hh-img:img/spana-tower/spana-tower-penthouse-duplex-goi-y-toa-s1.jpg|Gợi ý duplex penthouse Spana Tower tầng 22 tòa S1 – 1PN thành 1PN+, 2PN góc thành 3PN (đã ẩn mã căn)-->
<p>Diện tích tầng lửng và cách bố trí từng loại căn xem bài <a href="/can-duplex-spana-tower/">căn duplex Spana Tower</a>.</p>
<h2>Giá penthouse Spana Tower tham khảo</h2>
<p>Theo bảng giá tầng 22 tòa S1 tháng 12/2026, căn 1PN khoảng 53 m² thông thủy <strong>chỉ từ khoảng 3,72 tỷ</strong> (thanh toán sớm); căn 2PN góc khoảng 93 – 96,5 m² khoảng 7,43 – 8,81 tỷ tùy cách thanh toán. Mỗi căn có 3 mức giá: vay, theo tiến độ và thanh toán sớm. Bảng chi tiết theo loại căn xem bài <a href="/gia-penthouse-spana-tower-tang-22/">giá penthouse Spana Tower tầng 22</a>.</p>
<p>Giá penthouse Spana Tower tòa S2 chưa có trong bảng Hiệp nhận; anh chị cần giá căn cụ thể, nhắn Zalo để Hiệp gửi phiếu tính giá từng căn.</p>
<h2>Thanh toán khi mua penthouse Spana Tower</h2>
<p>Theo chính sách bán hàng Spana Tower tháng 12/2026:</p>
<ul>
<li><strong>Không vay:</strong> giãn thanh toán 38 tháng, đóng đủ 70% là nhận nhà sử dụng sớm (Sun Early Key).</li>
<li><strong>Vay ngân hàng 70%:</strong> hỗ trợ lãi suất 22 tháng (chính sách tháng 01/2027), ân hạn gốc cùng thời gian.</li>
<li><strong>Thanh toán sớm 95%:</strong> chậm nhất 25/01/2027, chiết khấu thêm 5% (tháng 01/2027) cộng chiết khấu không vay 5% và quà tặng an cư 3%, tổng 13%. Booking 100 triệu/vị trí.</li>
</ul>
<p>Bàn giao dự kiến 30/6/2027, sở hữu lâu dài. Chi tiết từng mốc xem <a href="/chinh-sach-ban-hang-spana-tower-thang-11-2026/">chính sách bán hàng Spana Tower</a>.</p>
<h2>Penthouse Spana Tower hợp với ai?</h2>
<ul>
<li><strong>Gia đình muốn ở rộng:</strong> căn 2PN góc làm thêm tầng lửng thành 3PN để có thêm phòng ngủ; nên so tổng giá và chi phí làm tầng lửng với căn 3PN tầng thấp.</li>
<li><strong>Người mua cho thuê:</strong> căn 1PN tầng cao, view sông Cẩm Lệ, có thể tách khu ngủ trên tầng lửng.</li>
<li><strong>Người mua giữ tài sản:</strong> penthouse Spana Tower là dòng căn số lượng giới hạn, chỉ 52 căn trên toàn dự án.</li>
</ul>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Penthouse Spana Tower có giá chênh lệch giữa các dãy rất lớn: cùng diện tích, dãy view đẹp có thể cao hơn trên 1 tỷ. Hiệp khuyên xem thực tế hướng nắng, view sông của từng căn và tính cả chi phí làm tầng lửng trước khi chọn.</p>
<p>Thông tin dòng penthouse Sun Group Hòa Xuân cũng được báo <a href="https://dantri.com.vn/bat-dong-san/sun-property-ra-mat-dong-penthouse-shophouse-khoi-de-gioi-han-tai-nam-trung-tam-da-nang-20260811094649419.htm">Dân trí</a> đưa tin. Nhận mặt bằng từng căn penthouse Spana Tower, giá và chính sách mới nhất: Zalo Hoàng Hiệp 0904 567 009.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Penthouse Spana Tower: 52 căn tầng 22, duplex trần 7 m',
			'desc'      => 'Penthouse Spana Tower Hòa Xuân, Đà Nẵng: 52 căn tầng 22 tòa S1, S2, studio đến 2PN 96,5 m², làm duplex trần 7 m, giá chỉ từ ~3,72 tỷ. Xem mặt bằng.',
			'points'    => array(
				'Penthouse Spana Tower có 52 căn trên tầng 22: tòa S1 27 căn, tòa S2 25 căn',
				'Loại căn: studio, 1PN, 1PN+ và 2PN, thông thủy 33,7 – 96,5 m²',
				'Trần khoảng 7 m, có gợi ý duplex tầng lửng; giá tính theo căn',
				'Giá tầng 22 tòa S1 (12/2026): 1PN chỉ từ khoảng 3,72 tỷ (thanh toán sớm)',
			),
			'faq'       => array(
				array( 'Penthouse Spana Tower có bao nhiêu căn?', 'Penthouse Spana Tower có 52 căn trên tầng 22 – tòa S1 27 căn, tòa S2 25 căn (theo tài liệu chủ đầu tư 28/7/2026 và mặt bằng tầng 22).' ),
				array( 'Penthouse Spana Tower có những loại căn nào?', 'Tòa S1 có căn 1PN (52,3 – 65,3 m²) và 2PN (61,5 – 96,5 m²); tòa S2 có studio, 1PN, 1PN+ và 2PN (33,7 – 90,1 m² thông thủy).' ),
				array( 'Có làm duplex penthouse Spana Tower được không?', 'Được. Trần penthouse cao khoảng 7 m, chủ đầu tư có gợi ý duplex; khách tự hoàn thiện tầng lửng và nộp phương án để ban quản lý duyệt.' ),
				array( 'Giá penthouse Spana Tower bao nhiêu?', 'Theo bảng giá tầng 22 tòa S1 tháng 12/2026, căn 1PN chỉ từ khoảng 3,72 tỷ (thanh toán sớm), căn 2PN góc khoảng 7,43 – 8,81 tỷ tùy cách thanh toán.' ),
			),
		),
		'sources'  => array( 'https://dantri.com.vn/bat-dong-san/sun-property-ra-mat-dong-penthouse-shophouse-khoi-de-gioi-han-tai-nam-trung-tam-da-nang-20260811094649419.htm' ),
	);

	/* ---------------- Ảnh thực tế căn hộ hoàn thiện Sun Costa Residence (15 ảnh anh Hiệp gửi 17–18/12/2026). anh Hiệp duyệt "đăng" 18/12/2026. ---------------- */
	$posts[] = array(
		'slug'     => 'ban-giao-sun-costa-residence',
		'title'    => 'Bàn giao Sun Costa Residence: ảnh thực tế căn hộ hoàn thiện, hai màu nhấn xanh lá và vàng',
		'excerpt'  => 'Ảnh thực tế căn hộ hoàn thiện bàn giao Sun Costa Residence (Sơn Trà, Đà Nẵng) tháng 12/2026: sàn vân gỗ, tường nhấn xanh lá, bếp mặt đá, phòng tắm vách kính. Hiệp ghi lại từng khu để anh chị hình dung căn hộ khi nhận nhà.',
		'keyword'  => 'bàn giao Sun Costa',
		'keywords_extra' => array( 'Sun Costa Residence', 'căn hộ Sun Costa', 'căn hộ Mỹ Khê Sun Group', 'tiêu chuẩn bàn giao căn hộ Sun Group' ),
		'project'  => 'sun-costa-residence',
		'schedule' => '2026-12-18 13:40', // anh Hiệp duyệt "đăng" 18/12/2026.
		'category' => 'Tin dự án',
		'tags'     => array( 'Sun Group', 'Căn hộ ven biển', 'Sơn Trà', 'Tiến độ dự án' ),
		'image'    => 'plugin:img/sun-costa-residence/sun-costa-ban-giao-12-2026-phong-khach-tuong-xanh.jpg',
		'image_alt' => 'Bàn giao Sun Costa Residence: phòng khách hoàn thiện, tường nhấn xanh lá, sàn vân gỗ (ảnh thực tế 12/2026)',
		'content'  => <<<HTML
<p><strong>Bàn giao Sun Costa</strong> Residence giờ đã có hình ảnh thực tế. Tháng 12/2026, Hiệp nhận được bộ ảnh căn hộ đã hoàn thiện tại tòa tháp Sun Costa Residence ở nút giao Hồ Nghinh – Vương Thừa Vũ, Sơn Trà, cách biển Mỹ Khê vài trăm mét. Căn hộ được làm theo hai màu nhấn chủ đạo là xanh lá và vàng, nền trắng, sàn vân gỗ sáng màu.</p>
<p>Bài này đi lần lượt từng khu trong căn hộ: phòng khách, phòng ngủ, bếp, phòng tắm. Hiệp chỉ ghi những gì nhìn thấy trong ảnh. Danh mục vật tư chính thức (thương hiệu, mã sản phẩm) anh chị xem theo phụ lục hợp đồng mua bán của chủ đầu tư.</p>
<!--hh-featured-->
<h2>Bàn giao Sun Costa: tổng quan căn hộ hoàn thiện</h2>
<p>Ảnh chụp trong lúc mặt ngoài tòa nhà vẫn còn giàn giáo và kính cửa còn dán màng bảo vệ, nên đây là căn hộ đã hoàn thiện phần bên trong, chưa phải ngày nhận nhà. Dù vậy, bộ ảnh cho thấy khá rõ tiêu chuẩn bàn giao Sun Costa:</p>
<table>
<tr><th>Khu</th><th>Thấy trong ảnh thực tế</th></tr>
<tr><td>Sàn</td><td>Sàn vân gỗ sáng màu, len chân tường gỗ</td></tr>
<tr><td>Trần</td><td>Trần thạch cao phẳng, đèn âm trần, đầu báo khói, đầu phun chữa cháy</td></tr>
<tr><td>Điều hòa</td><td>Điều hòa âm trần thổi qua miệng gió dài</td></tr>
<tr><td>Tường</td><td>Sơn trắng, mảng tường nhấn xanh lá ở phòng khách và phòng ngủ</td></tr>
<tr><td>Bếp</td><td>Tủ bếp trên dưới màu xanh lá – trắng, mặt đá, bếp từ, chậu rửa inox hai hộc</td></tr>
<tr><td>Phòng tắm</td><td>Vách kính tắm đứng, sen cây, lavabo đặt trên tủ gỗ, gương viền xanh lá, bồn cầu liền khối</td></tr>
<tr><td>Cửa sổ</td><td>Cửa kính lớn khung nhôm màu đồng</td></tr>
</table>
<p>Thông tin dự án: Sun Costa Residence gồm 2 tòa tháp 25 tầng, căn hộ bàn giao hoàn thiện nội thất liền tường (theo <a href="https://congly.com.vn/sun-costa-residence-can-ho-can-bien-my-khe-tam-diem-du-lich-da-nang/" target="_blank" rel="noopener">báo Công lý</a>). Dự án có khoảng 640 căn, phần lớn là studio, diện tích khoảng 33,8 – 72 m², sở hữu có thời hạn (căn hộ thương mại dịch vụ). Thời điểm bàn giao Sun Costa dự kiến năm 2027; các nguồn ghi khác nhau, anh chị nên đối chiếu với chủ đầu tư khi ký hợp đồng. Xem đủ thông tin tại trang <a href="/du-an/sun-costa-residence/">dự án Sun Costa Residence</a>.</p>

<h2>Phòng khách bàn giao Sun Costa: tường nhấn xanh lá, sàn vân gỗ</h2>
<p>Phòng khách là nơi thấy rõ nhất hai màu chủ đạo. Một mảng tường sơn xanh lá làm điểm nhấn, các mảng còn lại trắng, sàn vân gỗ sáng. Trần thạch cao phẳng có đèn âm trần và điều hòa âm trần, nên khi bày đồ không phải lo dàn lạnh treo tường.</p>
<!--hh-img:img/sun-costa-residence/sun-costa-ban-giao-12-2026-phong-khach-tuong-xanh.jpg|Phòng khách căn hộ bàn giao Sun Costa Residence: tường nhấn xanh lá, sàn vân gỗ (ảnh thực tế 12/2026)-->
<p>Ảnh phòng khách chưa đặt nội thất cho thấy ổ cắm, công tắc và dây chờ đã đi sẵn trên tường. Chủ nhà chỉ cần thêm sofa, tivi, rèm là ở được hoặc đưa vào cho thuê.</p>
<!--hh-img:img/sun-costa-residence/sun-costa-ban-giao-12-2026-phong-khach-tran-dieu-hoa.jpg|Phòng khách Sun Costa: trần thạch cao, đèn âm trần, điều hòa âm trần (ảnh thực tế 12/2026)-->

<h2>Phòng ngủ bàn giao Sun Costa: cửa kính lớn, mảng tường màu</h2>
<p>Các phòng ngủ trong ảnh đều có cửa kính lớn khung nhôm, đón nhiều sáng. Một phòng ngủ có mảng tường xanh lá phía sau khung cửa, tạo cảm giác tươi, hợp phong cách nghỉ dưỡng biển. Sàn vân gỗ và len chân tường giống phòng khách, nên toàn căn liền một mạch màu.</p>
<!--hh-img:img/sun-costa-residence/sun-costa-ban-giao-12-2026-phong-ngu-tuong-xanh-cua-kinh.jpg|Phòng ngủ Sun Costa Residence với mảng tường xanh lá và cửa kính lớn (ảnh thực tế 12/2026)-->
<!--hh-img:img/sun-costa-residence/sun-costa-ban-giao-12-2026-phong-ngu-cua-ban-cong.jpg|Phòng ngủ căn hộ Sun Costa, cửa kính ra ban công (ảnh thực tế 12/2026)-->

<h2>Bếp bàn giao Sun Costa: tủ xanh lá – trắng, mặt đá, bếp từ</h2>
<p>Khu bếp lặp lại màu xanh lá ở cánh tủ, kết hợp tủ trắng. Mặt bếp bằng đá, có bếp từ và chậu rửa inox hai hộc. Với căn studio hay 1 phòng ngủ cho khách thuê ngắn ngày, bếp như vậy đủ để nấu ăn nhẹ mà không phải sắm thêm.</p>
<!--hh-img:img/sun-costa-residence/sun-costa-ban-giao-12-2026-tu-bep-xanh-trang.jpg|Tủ bếp xanh lá – trắng trong căn hộ bàn giao Sun Costa (ảnh thực tế 12/2026)-->
<!--hh-img:img/sun-costa-residence/sun-costa-ban-giao-12-2026-bep-chau-doi-bep-tu.jpg|Bếp căn hộ Sun Costa: mặt đá, chậu rửa đôi và bếp từ (ảnh thực tế 12/2026)-->

<h2>Phòng tắm bàn giao Sun Costa: vách kính tắm đứng, gương viền xanh</h2>
<p>Phòng tắm ốp gạch thẻ trắng phía trên, mảng đá hạt phía dưới. Khu tắm đứng có vách kính và sen cây gồm bát sen trên cao và tay sen. Lavabo đặt trên tủ gỗ, gương viền xanh lá – lại là màu chủ đạo của căn hộ. Phòng vệ sinh có quạt hút trên trần và bồn cầu liền khối.</p>
<!--hh-img:img/sun-costa-residence/sun-costa-ban-giao-12-2026-lavabo-guong-vien-xanh.jpg|Phòng tắm Sun Costa Residence: lavabo, gương viền xanh lá, vách kính tắm đứng (ảnh thực tế 12/2026)-->
<!--hh-img:img/sun-costa-residence/sun-costa-ban-giao-12-2026-phong-ve-sinh.jpg|Phòng vệ sinh căn hộ Sun Costa: gạch thẻ trắng, bồn cầu liền khối (ảnh thực tế 12/2026)-->

<h2>Căn hộ bàn giao Sun Costa hợp với ai?</h2>
<p>Từ ảnh thực tế bàn giao Sun Costa, Hiệp thấy căn hộ được làm sẵn phần cứng: sàn, trần, điều hòa, bếp, phòng tắm. Người mua chỉ cần thêm đồ rời. Điều này hợp với hai nhóm:</p>
<ul>
<li><strong>Mua để cho thuê:</strong> khu Hồ Nghinh – Vương Thừa Vũ gần biển Mỹ Khê, đông khách du lịch. Căn đã hoàn thiện giúp rút ngắn thời gian từ lúc nhận nhà đến lúc đón khách. Anh chị có thể tham khảo thêm bài <a href="/studio-ven-bien-da-nang-gia-mua-gia-thue-2026/">studio ven biển Đà Nẵng: giá mua, giá thuê</a> và <a href="/cho-thue-ngan-ngay-can-ho-da-nang-phap-ly-thue/">cho thuê ngắn ngày căn hộ: pháp lý và thuế</a>.</li>
<li><strong>Mua để ở hoặc nghỉ dưỡng:</strong> màu xanh lá – vàng trên nền trắng tạo không khí biển, nhẹ nhàng. Người thích phong cách khác vẫn có thể đổi bằng rèm, sofa, tranh.</li>
</ul>
<p>Muốn so sánh với các dự án khác cùng chủ đầu tư, anh chị xem bài <a href="/du-an-can-ho-sun-group-da-nang-2026/">các dự án căn hộ Sun Group Đà Nẵng 2026</a>.</p>

<h2>Lưu ý khi xem ảnh bàn giao Sun Costa</h2>
<ul>
<li>Ảnh chụp căn hộ đã hoàn thiện bên trong, không phải ảnh phối cảnh. Mỗi loại căn có bố trí khác nhau.</li>
<li>Thương hiệu thiết bị và vật liệu theo phụ lục hợp đồng mua bán, Hiệp không ghi trong bài.</li>
<li>Thời điểm bàn giao Sun Costa dự kiến năm 2027; mốc chính thức theo thông báo của chủ đầu tư.</li>
</ul>
<p>Anh chị muốn xem thêm ảnh từng loại căn hoặc hỏi giá, chính sách tháng này, nhắn Zalo 0904 567 009 để Hiệp gửi thông tin.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Bàn giao Sun Costa: ảnh thực tế căn hộ hoàn thiện 12/2026',
			'desc'      => 'Bàn giao Sun Costa Residence Sơn Trà, Đà Nẵng: ảnh thực tế căn hộ hoàn thiện 12/2026, tường xanh lá, bếp mặt đá, phòng tắm vách kính. Xem từng khu.',
			'points'    => array(
				'Ảnh thực tế căn hộ hoàn thiện Sun Costa Residence tháng 12/2026',
				'Hai màu nhấn chủ đạo xanh lá và vàng trên nền trắng, sàn vân gỗ',
				'Bếp mặt đá, bếp từ, chậu inox đôi; phòng tắm vách kính, sen cây',
				'Bàn giao dự kiến năm 2027, đối chiếu mốc chính thức với chủ đầu tư',
			),
			'faq'       => array(
				array( 'Sun Costa Residence bàn giao hoàn thiện những gì?', 'Theo ảnh thực tế 12/2026, căn hộ hoàn thiện sàn vân gỗ, trần thạch cao đèn âm trần, điều hòa âm trần, tủ bếp mặt đá có bếp từ và chậu inox đôi, phòng tắm vách kính tắm đứng, sen cây, lavabo và bồn cầu. Danh mục chính thức theo phụ lục hợp đồng.' ),
				array( 'Màu chủ đạo căn hộ Sun Costa là gì?', 'Căn hộ dùng hai màu nhấn chủ đạo xanh lá và vàng trên nền tường trắng, sàn vân gỗ sáng màu.' ),
				array( 'Khi nào bàn giao Sun Costa Residence?', 'Dự kiến năm 2027. Các nguồn ghi khác nhau, anh chị nên đối chiếu mốc chính thức với chủ đầu tư khi ký hợp đồng.' ),
			),
		),
		'sources'  => array( 'https://congly.com.vn/sun-costa-residence-can-ho-can-bien-my-khe-tam-diem-du-lich-da-nang/' ),
	);


	/* ---------------- Bảng thống kê giá từ 102 tin rao Zalo 17–20/12/2026 (bảng "Giá BĐS từ Zalo" anh Hiệp gửi). NHÁP chờ anh Hiệp trả lời "đăng". ---------------- */
	$posts[] = array(
		'slug'     => 'bang-gia-nha-dat-da-nang-thang-12-2026',
		'title'    => 'Bảng giá nhà đất Đà Nẵng tháng 12/2026: đất Hòa Xuân, căn hộ thuê và chuyển nhượng từ hơn 100 tin rao',
		'excerpt'  => 'Bảng giá nhà đất Đà Nẵng tháng 12/2026 tổng hợp từ 102 tin rao 17–20/12: đất Hòa Xuân B1, B2, giá thuê căn hộ Masteri, Sun Ponte, giá chuyển nhượng Sun Cosmo, FourS, shophouse Cora.',
		'keyword'  => 'giá nhà đất Đà Nẵng',
		'keywords_extra' => array( 'bảng giá nhà đất Đà Nẵng tháng 12/2026', 'giá đất Hòa Xuân tháng 12/2026', 'giá thuê căn hộ Masteri Rivera Đà Nẵng', 'giá chuyển nhượng căn hộ Đà Nẵng', 'giá đất Nam Hòa Xuân B2' ),
		'project'  => '',
		'schedule' => '2026-12-20 18:15', // anh Hiệp duyệt "đăng" 20/12/2026.
		'category' => 'Thị trường',
		'tags'     => array( 'Hòa Xuân', 'Giá căn hộ Đà Nẵng', 'Cho thuê căn hộ' ),
		'image'    => 'plugin:img/spana-tower/spana-tower-toan-canh-ven-song-cau-hoa-xuan.jpg',
		'image_alt' => 'Bảng giá nhà đất Đà Nẵng tháng 12/2026: khu Hòa Xuân ven sông Cẩm Lệ nhìn từ cầu Hòa Xuân',
		'content'  => <<<HTML
<p><strong>Bảng giá nhà đất Đà Nẵng tháng 12/2026</strong> dưới đây được Hiệp tổng hợp từ 102 tin rao có ghi giá, đăng trong các nhóm môi giới Đà Nẵng từ ngày 17 đến 20/12/2026. Mỗi tin là giá chào của người bán hoặc người cho thuê, chưa phải giá giao dịch thành công.</p>
<p>Để giá nhà đất Đà Nẵng dễ so sánh, Hiệp gom các tin theo khu và theo loại sản phẩm, lấy giá thấp nhất – cao nhất trong mỗi nhóm và quy ra giá trên m² khi tin có ghi diện tích. Bảng không ghi tên người đăng, không ghi mã căn, mã lô. Tin chỉ ghi kiểu "8,x tỷ" hay "cắt lỗ 300 triệu" không đưa vào phần tính khoảng giá.</p>
<!--hh-featured-->
<h2>Giá nhà đất Đà Nẵng tháng 12/2026: bảng tóm tắt</h2>
<table>
<tr><th>Nhóm sản phẩm</th><th>Khoảng giá chào (tham khảo)</th><th>Số tin</th></tr>
<tr><td>Đất Hòa Xuân B1, lô đơn khoảng 100 m²</td><td>5 – 5,5 tỷ; khu đảo 6 – 7,6 tỷ</td><td>14</td></tr>
<tr><td>Đất Hòa Xuân B1, cặp lô 200 m²</td><td>10,5 – 13,5 tỷ</td><td>8</td></tr>
<tr><td>Đất Hòa Xuân B1, lô góc 2 mặt tiền 178 – 185 m²</td><td>13,5 – 14 tỷ</td><td>3</td></tr>
<tr><td>Đất Nam Hòa Xuân B2, lô đơn</td><td>4,15 – 5,15 tỷ</td><td>12</td></tr>
<tr><td>Đất khu dân cư Hòa Xuân, 80 – 100 m²</td><td>3,4 – 6,1 tỷ</td><td>6</td></tr>
<tr><td>Thuê căn hộ Masteri Rivera Đà Nẵng</td><td>15 – 42 triệu/tháng</td><td>12</td></tr>
<tr><td>Thuê căn hộ Sun Ponte Residence</td><td>16 – 50 triệu/tháng</td><td>9</td></tr>
<tr><td>Chuyển nhượng Sun Cosmo Residence</td><td>Studio 3,5 – 4,1 tỷ; 1PN+ 5 tỷ</td><td>3</td></tr>
<tr><td>Chuyển nhượng Sun Ponte Residence</td><td>1PN+ 4,05 – 4,1 tỷ; 3PN 8,8 tỷ</td><td>3</td></tr>
<tr><td>Sun FourS Tower (giá chủ đầu tư)</td><td>1,835 – 2,514 tỷ</td><td>3</td></tr>
<tr><td>Shophouse khối đế Cora Tower (giá chủ đầu tư)</td><td>9,73 – 9,84 tỷ</td><td>2</td></tr>
</table>
<p>Các con số giá nhà đất Đà Nẵng trong bảng là giá chào ở thời điểm đăng tin. Khi thương lượng, giá chốt thường thấp hơn. Lô cùng đường nhưng khác hướng, khác vị trí trong dãy có thể chênh vài trăm triệu.</p>

<h2>Giá nhà đất Đà Nẵng khu Hòa Xuân B1 và khu đảo</h2>
<p>Khu B1 có nhiều tin nhất trong đợt khảo sát giá nhà đất Đà Nẵng này. Lô đơn khoảng 100 m² trên các tuyến Thanh Lương, Cồn Dầu, Mạc Đăng Dung chào khoảng 5 – 5,5 tỷ, tương đương khoảng 50 – 55 triệu/m². Một lô 100 m² đường Thanh Lương 19, hướng Tây Bắc, view công viên, chào 5,49 tỷ.</p>
<p>Khu đảo trong B1 (các tuyến Trung Lương, Huỳnh Văn Gấm) chào cao hơn rõ: lô đơn khoảng 6 – 7,6 tỷ. Một lô 121 m² đường Huỳnh Văn Gấm chào 6,5 tỷ, khoảng 53,7 triệu/m².</p>
<table>
<tr><th>Loại lô khu B1</th><th>Diện tích</th><th>Giá chào</th><th>Quy ra triệu/m²</th></tr>
<tr><td>Lô đơn khu thường</td><td>Khoảng 100 m²</td><td>5 – 5,5 tỷ</td><td>Khoảng 50 – 55</td></tr>
<tr><td>Lô đơn khu đảo</td><td>100 – 121 m²</td><td>6 – 7,6 tỷ</td><td>Tùy diện tích từng lô</td></tr>
<tr><td>Cặp lô</td><td>200 m²</td><td>10,5 – 13,5 tỷ</td><td>52,5 – 67,5</td></tr>
<tr><td>Cặp lô</td><td>250 m²</td><td>12,9 tỷ</td><td>51,6</td></tr>
<tr><td>Lô góc 2 mặt tiền</td><td>178,6 – 184,6 m²</td><td>13,5 – 14 tỷ</td><td>75 – 78</td></tr>
</table>
<p>Theo giá nhà đất Đà Nẵng đợt này, lô góc hai mặt tiền đắt hơn lô thường khoảng 20 – 25 triệu/m². Cặp lô hướng Đông Nam (Trung Lương 12, đường 10 Mai Chí Thọ) chào 13,5 tỷ, cặp lô hướng Tây Bắc trên Cồn Dầu chào 10,5 – 10,6 tỷ. Muốn xem khung giá nhà đất Đà Nẵng theo từng khu, anh chị đọc thêm bài <a href="/dat-nen-hoa-xuan-2026-gia-theo-khu/">đất nền Hòa Xuân 2026 giá theo khu</a>.</p>
<!--hh-img:img/spana-tower/spana-tower-toan-canh-ven-song-cau-hoa-xuan.jpg|Giá nhà đất Đà Nẵng tháng 12/2026: khu Hòa Xuân ven sông Cẩm Lệ, nơi tập trung nhiều tin rao đất nền-->

<h2>Giá nhà đất Đà Nẵng khu Nam Hòa Xuân B2 và khu dân cư Hòa Xuân</h2>
<p>Ở khu B2, giá nhà đất Đà Nẵng có 12 tin ghi rõ, lô đơn chào 4,15 – 5,15 tỷ. Các tuyến Đồng Khoa, Hói Kiểng, Đồng Sỹ Nguyên ở mức 4,15 – 4,3 tỷ; tuyến Bờ Quan, đường 10 lên 4,85 – 5,15 tỷ. Một lô 125 m² chào 5,1 tỷ, khoảng 40,8 triệu/m², thấp hơn khu B1 khoảng 10 – 15 triệu/m².</p>
<p>Ở khu dân cư Hòa Xuân (ngoài B1, B2), lô 100 m² đường 5,5 m chào 3,4 – 3,5 tỷ, lô 80 m² gần chợ Hòa Xuân chào 4,05 tỷ. Lô 100 m² đường 10,5 m (Bùi Trang Chước, Văn Tiến Dũng) chào 5,85 – 6,1 tỷ. Như vậy, xét giá nhà đất Đà Nẵng khu Hòa Xuân, đường 10,5 m cao hơn đường 5,5 m khoảng 2,5 tỷ mỗi lô 100 m².</p>

<h2>Giá thuê căn hộ Masteri Rivera Đà Nẵng và Sun Ponte</h2>
<p>Với căn hộ cho thuê, giá nhà đất Đà Nẵng tuần này có điểm mới: Masteri Rivera Đà Nẵng mới bàn giao từ cuối tháng 11/2026 nên nguồn căn cho thuê tăng nhanh. Trong 12 tin có giá, căn full nội thất chào 22 – 38 triệu/tháng, căn không nội thất 15 – 16 triệu/tháng, căn dualkey 42 triệu/tháng. Chi tiết từng loại căn có trong bài <a href="/thue-can-ho-masteri-rivera-danang/">thuê căn hộ Masteri Rivera Danang</a>.</p>
<!--hh-img:img/masteri-rivera-danang/masteri-rivera-danang-ho-boi-phoi-canh.jpg|Giá thuê căn hộ Masteri Rivera Đà Nẵng tháng 12/2026 khoảng 15 – 42 triệu/tháng (phối cảnh hồ bơi, chủ đầu tư)-->
<table>
<tr><th>Dự án</th><th>Loại căn</th><th>Giá thuê chào (triệu/tháng)</th></tr>
<tr><td>Masteri Rivera</td><td>1PN+ full nội thất</td><td>25</td></tr>
<tr><td>Masteri Rivera</td><td>2PN, 2PN+</td><td>22 – 30</td></tr>
<tr><td>Masteri Rivera</td><td>3PN</td><td>20 (nội thất bàn giao) – 38</td></tr>
<tr><td>Masteri Rivera</td><td>Không nội thất</td><td>15 – 16</td></tr>
<tr><td>Sun Ponte Residence</td><td>Studio 29 m²</td><td>16</td></tr>
<tr><td>Sun Ponte Residence</td><td>1PN 48 m²</td><td>23 (đã cho thuê)</td></tr>
<tr><td>Sun Ponte Residence</td><td>2PN 70 – 77 m²</td><td>30 – 35</td></tr>
<tr><td>Sun Ponte Residence</td><td>3PN 90 – 95 m²</td><td>50</td></tr>
<tr><td>Sun Symphony Residence</td><td>Studio 35 m²</td><td>15</td></tr>
<tr><td>Sun Symphony 2</td><td>2PN full nội thất</td><td>25</td></tr>
</table>
<p>Tin cho thuê Sun Ponte phần lớn yêu cầu hợp đồng tối thiểu 3 tháng, full nội thất. Ba căn 1PN, 2PN báo đã cho thuê ngay trong tuần, cho thấy căn ven sông Hàn vẫn dễ cho thuê. So sánh thêm các dự án khác trong bài <a href="/gia-thue-can-ho-da-nang-moi-thang/">giá thuê căn hộ Đà Nẵng mỗi tháng</a> và trang <a href="/du-an/sun-ponte-residence/">Sun Ponte Residence</a>.</p>

<h2>Giá chuyển nhượng căn hộ Đà Nẵng: Sun Cosmo, Sun Ponte, Panoma 2</h2>
<p>Ở mảng căn hộ, giá nhà đất Đà Nẵng tại Sun Cosmo Residence: studio 28,3 m² view biển chào 3,5 tỷ, studio 39,3 m² view sông chào 4,1 tỷ, tức khoảng 104 – 124 triệu/m². Căn 1PN+ 50 m² full nội thất chào 5 tỷ, khoảng 100 triệu/m².</p>
<p>Ở Sun Ponte Residence, căn 1PN+ chào 4,05 – 4,1 tỷ (có căn đang cho thuê 20 triệu/tháng). Căn 3PN 91 m² view sông chào 8,8 tỷ, khoảng 96,7 triệu/m². Ở Panoma 2, một căn có nội thất chào 5 tỷ. Bảng giá chuyển nhượng theo từng dự án có ở bài <a href="/gia-chuyen-nhuong-can-ho-da-nang-2026-theo-du-an/">giá chuyển nhượng căn hộ Đà Nẵng 2026 theo dự án</a>.</p>

<h2>Sun FourS Tower và shophouse Cora Tower: giá chủ đầu tư trong tin rao</h2>
<p>Ba tin <a href="/du-an/fours-tower/">Sun FourS Tower</a> ghi giá thanh toán sớm theo chính sách chủ đầu tư: studio 30,5 m² có sân vườn 1,835 tỷ, 1PN 41,8 m² 1,968 tỷ, 1PN+ 53 m² 2,514 tỷ, tức khoảng 47 – 60 triệu/m². Hai tin chuyển nhượng cắt lỗ chỉ ghi "2,2x tỷ" (1PN 45,2 m²) và "2,5x tỷ" (2PN 54 m²), không có số chính xác.</p>
<!--hh-img:img/fours-tower/fours-f2-can-ho-mau-3d-xem-truoc.jpg|Sun FourS Tower trong bảng giá nhà đất Đà Nẵng tháng 12/2026: giá chủ đầu tư khoảng 47 – 60 triệu/m² (căn hộ mẫu 3D)-->
<p>Hai căn shophouse khối đế tầng 1 <a href="/du-an/cora-tower/">Cora Tower</a> diện tích 105 – 106,4 m² chào 9,73 – 9,84 tỷ, khoảng 91 – 94 triệu/m², hướng Bắc, nhìn ra vòng xoay Nguyễn Phước Lan.</p>

<h2>Giá nhà đất Đà Nẵng ở các khu khác</h2>
<p>Ngoài Hòa Xuân, số tin giá nhà đất Đà Nẵng ở các khu khác còn ít nên Hiệp chỉ liệt kê để anh chị tham khảo, chưa đủ để rút ra mặt bằng giá.</p>
<table>
<tr><th>Khu vực</th><th>Sản phẩm</th><th>Giá chào</th></tr>
<tr><td>Liên Chiểu</td><td>Đất 100 m² đường 5,5 m gần bến xe</td><td>3,85 tỷ</td></tr>
<tr><td>Liên Chiểu</td><td>Đất tái định cư 110 m² đường 7,5 m</td><td>2,799 tỷ</td></tr>
<tr><td>Liên Chiểu (Hòa Minh)</td><td>Tòa căn hộ dịch vụ 6 tầng, 14 phòng, 107,5 m²</td><td>11 tỷ</td></tr>
<tr><td>Thanh Khê</td><td>Nhà 2 tầng kiệt ô tô 5 m, 81 m²</td><td>6,19 tỷ</td></tr>
<tr><td>Sơn Trà (An Hải)</td><td>Nhà 2 mê, 3PN, 100 m²</td><td>11 tỷ</td></tr>
<tr><td>Ngũ Hành Sơn</td><td>Đất góc 2 mặt tiền khu biển Non Nước, 185 m²</td><td>17 tỷ</td></tr>
<tr><td>Điện Bàn Đông</td><td>Đất 157 m² đường 10,5 m</td><td>2,35 tỷ</td></tr>
<tr><td>Hòa Xuân</td><td>Cho thuê nhà 2 mặt tiền 160 m²</td><td>18 triệu/tháng</td></tr>
<tr><td>Hòa Xuân (khu đảo)</td><td>Cho thuê biệt thự 6PN, sàn 650 m²</td><td>125 triệu/tháng</td></tr>
</table>

<h2>Cách đọc giá nhà đất Đà Nẵng trong tin rao</h2>
<p>Giá nhà đất Đà Nẵng trong tin rao là giá người bán mong muốn. Khi đi xem thực tế, anh chị nên hỏi kỹ ba điều: lô đất đã có sổ riêng chưa, hướng và vị trí trong dãy, và giá đã gồm phí sang tên hay chưa. Với căn hộ chuyển nhượng, cần xem hợp đồng mua bán, tiến độ thanh toán còn lại và nội thất bàn giao.</p>
<p>Khác với giá nhà đất Đà Nẵng trên thị trường, giá nhà nước dùng để tính thuế, phí là bảng giá đất do thành phố ban hành, thấp hơn nhiều so với giá thị trường. Thông tin bảng giá đất chính thức xem tại <a href="https://danang.gov.vn" target="_blank" rel="noopener">cổng thông tin TP Đà Nẵng</a>.</p>
<p>Hiệp sẽ cập nhật bảng giá nhà đất Đà Nẵng này khi có đợt tin mới. Cần xem tận nơi lô đất hay căn hộ trong bảng, anh chị nhắn Zalo 0904 567 009 để Hiệp kiểm tra còn hàng và pháp lý trước khi đi xem.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Giá nhà đất Đà Nẵng tháng 12/2026: bảng giá 102 tin rao',
			'desc'      => 'Giá nhà đất Đà Nẵng tháng 12/2026 từ 102 tin rao: đất Hòa Xuân B1, B2, giá thuê Masteri, Sun Ponte, chuyển nhượng Sun Cosmo, FourS. Xem trước khi mua.',
			'points'    => array(
				'Đất Hòa Xuân B1 lô đơn 100 m² chào 5 – 5,5 tỷ, khu đảo 6 – 7,6 tỷ',
				'Đất Nam Hòa Xuân B2 lô đơn chào 4,15 – 5,15 tỷ',
				'Thuê Masteri Rivera full nội thất 22 – 38 triệu/tháng; Sun Ponte 2PN 30 – 35 triệu/tháng',
			),
			'faq'       => array(
				array( 'Giá đất Hòa Xuân B1 tháng 12/2026 khoảng bao nhiêu?', 'Theo tin rao 17–20/12/2026, lô đơn khoảng 100 m² chào 5 – 5,5 tỷ, khu đảo 6 – 7,6 tỷ, cặp lô 200 m² 10,5 – 13,5 tỷ.' ),
				array( 'Giá thuê căn hộ Masteri Rivera Đà Nẵng bao nhiêu?', 'Căn full nội thất chào 22 – 38 triệu/tháng, căn không nội thất 15 – 16 triệu/tháng, căn dualkey 42 triệu/tháng.' ),
				array( 'Giá trong bảng có phải giá giao dịch không?', 'Không. Đây là giá chào trong tin rao, giá chốt thường thấp hơn sau thương lượng.' ),
			),
		),
		'sources'  => array( 'https://danang.gov.vn' ),
	);

	/* ---------------- Sổ hồng Sun Symphony Residence: thông báo nhận Giấy chứng nhận (ảnh thông báo anh Hiệp gửi 20/12/2026). Đăng 20/12 18:45 nhầm là Sun Ponte; 21/12 anh Hiệp báo đúng là Sun Symphony, Sun Ponte sắp có sổ → sửa bài, đổi đường dẫn (301 từ link cũ). ---------------- */
	$posts[] = array(
		'slug'     => 'so-hong-sun-symphony-residence',
		'old_slug' => array( 'so-hong-sun-ponte-residence' ),
		'rev'      => 4, // 27/12/2026: link sang bài sổ hồng Sun Ponte (anh Hiệp duyệt "đăng").
		'title'    => 'Sổ hồng Sun Symphony Residence: chủ đầu tư gửi thông báo nhận Giấy chứng nhận, lịch tiếp nhận và hồ sơ cần chuẩn bị',
		'excerpt'  => 'Sổ hồng Sun Symphony Residence: chủ đầu tư đã gửi thông báo nhận Giấy chứng nhận cho khách hàng, nhận tại 1 Phan Đăng Lưu, Đà Nẵng. Lịch tiếp nhận, nghĩa vụ tài chính và lưu ý khi mua chuyển nhượng.',
		'keyword'  => 'sổ hồng Sun Symphony Residence',
		'keywords_extra' => array( 'nhận sổ hồng Sun Symphony', 'Giấy chứng nhận Sun Symphony Residence', 'pháp lý Sun Symphony Residence', 'mua chuyển nhượng Sun Symphony có sổ' ),
		'project'  => 'sun-symphony-residence',
		'schedule' => '2026-12-20 18:45', // anh Hiệp duyệt "đăng" 20/12/2026; sửa dự án 21/12.
		'category' => 'Tin dự án',
		'tags'     => array( 'Sun Group', 'Sông Hàn', 'Pháp lý', 'Sun Symphony Residence' ),
		'image'    => 'plugin:img/sun-symphony/sun-symphony-rp-1.jpg',
		'image_alt' => 'Sổ hồng Sun Symphony Residence: lối dạo ven sông Hàn của dự án (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p><strong>Sổ hồng Sun Symphony Residence</strong> đã bắt đầu đến tay khách hàng. Hiệp vừa nhận được một thông báo của chủ đầu tư gửi khách hàng mua căn hộ Sun Symphony, mời khách hoàn thành nghĩa vụ tài chính và đến nhận Giấy chứng nhận (sổ hồng). Thông báo này dành cho khách ký hợp đồng mua bán ngày 25/09/2024.</p>
<p>Sun Symphony Residence bắt đầu bàn giao căn hộ các tòa S1, S2, S3 từ tháng 5/2026. Việc trả sổ hồng Sun Symphony Residence là mốc pháp lý quan trọng với cả người đang ở, người cho thuê và người định bán lại. Bài này tóm tắt nội dung thông báo về sổ hồng Sun Symphony Residence và những việc anh chị nên làm.</p>
<!--hh-featured-->
<h2>Sổ hồng Sun Symphony Residence: thông báo nói gì?</h2>
<p>Thông báo nhận sổ hồng Sun Symphony Residence gồm ba phần: nghĩa vụ tài chính, thủ tục nhận Giấy chứng nhận và các lưu ý. Hiệp tóm tắt hai phần đầu như sau:</p>
<table>
<tr><th>Mục</th><th>Nội dung trong thông báo</th></tr>
<tr><td>Nghĩa vụ tài chính</td><td>Hoàn thành nghĩa vụ tài chính theo hợp đồng mua bán, thanh toán các khoản phí liên quan đến việc cấp Giấy chứng nhận theo Phụ lục A kèm thông báo</td></tr>
<tr><td>Hạn trong thông báo Hiệp xem</td><td>Chậm nhất ngày 07/12/2026 (khách đã thanh toán thì bỏ qua mục này)</td></tr>
<tr><td>Hồ sơ khi đến nhận</td><td>Chuẩn bị giấy tờ theo hướng dẫn chi tiết tại Phụ lục A</td></tr>
<tr><td>Giờ tiếp nhận</td><td>Thứ Hai, thứ Ba: 9h00 – 11h30 và 13h30 – 17h00; sáng thứ Bảy: 9h00 – 12h00</td></tr>
<tr><td>Nơi nhận tại Đà Nẵng</td><td>Số 1 Phan Đăng Lưu, phường Hòa Cường, TP Đà Nẵng</td></tr>
<tr><td>Nơi nhận tại Hà Nội</td><td>Tầng 1, tòa T1 Sun Grand City Ancora Residence, số 3 Lương Yên, phường Hai Bà Trưng</td></tr>
</table>
<p>Mỗi khách hàng nhận thông báo sổ hồng Sun Symphony Residence theo hợp đồng của mình, nên hạn chót và danh mục phí có thể khác nhau. Anh chị nên đọc đúng thông báo và Phụ lục A gửi cho căn của mình, không dựa vào thông báo của căn khác.</p>
<!--hh-img:img/sun-symphony/sun-symphony-rp-4.jpg|Sổ hồng Sun Symphony Residence: chủ đầu tư gửi thông báo nhận Giấy chứng nhận cho khách hàng (phối cảnh ven sông Hàn)-->

<h2>Nhận sổ hồng Sun Symphony Residence: các bước nên làm</h2>
<p>Từ nội dung thông báo, Hiệp gợi ý anh chị đi theo thứ tự sau để nhận sổ hồng Sun Symphony Residence cho gọn:</p>
<ol>
<li>Kiểm tra thông báo và Phụ lục A: xem khoản phí nào cần nộp, hạn nộp, tài khoản nhận tiền.</li>
<li>Đối chiếu với hợp đồng mua bán: đợt thanh toán cuối đã đóng đủ chưa, có khoản phí nào còn treo không.</li>
<li>Nộp các khoản theo thông báo, giữ lại chứng từ chuyển tiền.</li>
<li>Chuẩn bị bản gốc giấy tờ theo Phụ lục A, đặc biệt giấy tờ tùy thân của người đứng tên hợp đồng.</li>
<li>Đến văn phòng nhận sổ đúng giờ tiếp nhận; kiểm tra kỹ tên, diện tích, số căn trên sổ trước khi ký nhận.</li>
</ol>
<p>Nếu người đứng tên không tự đến được, anh chị nên hỏi trước chủ đầu tư về giấy ủy quyền cần có, tránh phải đi lại nhiều lần.</p>

<h2>Sổ hồng Sun Symphony Residence giúp gì cho chủ căn?</h2>
<p>Khi đã có sổ hồng Sun Symphony Residence, việc bán lại không còn phải chuyển nhượng hợp đồng qua chủ đầu tư mà làm hợp đồng công chứng và sang tên như nhà đất thông thường. Sổ cũng là giấy tờ ngân hàng cần khi chủ căn muốn thế chấp vay vốn.</p>
<p>Với khách thuê dài hạn hoặc khách nước ngoài, căn có sổ giúp chủ nhà làm hợp đồng thuê, khai báo lưu trú rõ ràng hơn. Giá thuê, giá chuyển nhượng theo từng loại căn có ở bài <a href="/sun-symphony-da-nang-gia-chuyen-nhuong-cho-thue/">Sun Symphony Đà Nẵng giá chuyển nhượng, cho thuê</a>.</p>

<h2>Mua chuyển nhượng Sun Symphony: hỏi gì về sổ hồng?</h2>
<p>Người mua lại căn trong giai đoạn này nên hỏi rõ căn đã nhận sổ hồng Sun Symphony Residence chưa. Có hai trường hợp:</p>
<table>
<tr><th>Tình trạng căn</th><th>Cách giao dịch</th><th>Cần kiểm tra</th></tr>
<tr><td>Đã nhận sổ</td><td>Hợp đồng chuyển nhượng công chứng, sang tên tại cơ quan đăng ký đất đai</td><td>Bản gốc sổ, sổ có đang thế chấp ngân hàng không</td></tr>
<tr><td>Chưa nhận sổ</td><td>Chuyển nhượng hợp đồng mua bán, có xác nhận của chủ đầu tư</td><td>Đợt thanh toán còn lại, thông báo nhận sổ đã có chưa, ai nộp các khoản phí cấp sổ</td></tr>
</table>
<p>Với căn chưa nhận sổ nhưng đã có thông báo, hai bên nên thỏa thuận rõ ai nộp các khoản theo Phụ lục A và ai đứng tên nhận sổ. Quy trình giấy tờ chi tiết có trong bài <a href="/mua-can-ho-chuyen-nhuong-da-nang-quy-trinh-giay-to/">mua căn hộ chuyển nhượng Đà Nẵng: quy trình, giấy tờ</a>.</p>

<h2>Sổ hồng Sun Symphony Residence và các dự án Sun Group khác</h2>
<p>Sun Symphony Residence rộng khoảng 8 ha bên sông Hàn, gồm 3 tòa căn hộ S1, S2, S3 với 1.313 căn hộ, 77 shop khối đế và 200 sản phẩm thấp tầng (theo <a href="https://cafeland.vn/du-an/du-an-sun-symphony-residence-da-nang-4336.html" target="_blank" rel="noopener">CafeLand</a>). Toàn bộ thông tin dự án, mặt bằng, giá xem tại trang <a href="/du-an/sun-symphony-residence/">Sun Symphony Residence</a>.</p>
<p>Tổ hợp <a href="/du-an/sun-ponte-residence/">Sun Ponte Residence</a> cạnh cầu Rồng cũng đã có sổ: Giấy chứng nhận cấp từ ngày 10/12/2026, chi tiết trong bài <a href="/sun-ponte-residence-co-so-hong/">sổ hồng Sun Ponte Residence đã được cấp</a>. Quy trình cấp sổ ở dự án đang bàn giao khác có thể tham khảo bài <a href="/thu-tuc-cap-so-hong-sun-saphia-residence/">thủ tục cấp sổ hồng Sun Saphia Residence</a>.</p>
<p>Anh chị đang có căn cần hỏi về sổ hồng Sun Symphony Residence, hoặc muốn mua lại căn đã có sổ, nhắn Zalo 0904 567 009 để Hiệp hỗ trợ kiểm tra giấy tờ.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Sổ hồng Sun Symphony Residence: lịch nhận sổ, 2 nơi nhận',
			'desc'      => 'Sổ hồng Sun Symphony Residence: chủ đầu tư gửi thông báo nhận sổ tại 1 Phan Đăng Lưu, Đà Nẵng. Giờ tiếp nhận, hồ sơ cần chuẩn bị, lưu ý khi mua lại căn.',
			'points'    => array(
				'Chủ đầu tư gửi thông báo nhận Giấy chứng nhận cho khách ký hợp đồng 25/09/2024',
				'Tiếp nhận thứ Hai, thứ Ba và sáng thứ Bảy tại 1 Phan Đăng Lưu, Đà Nẵng',
				'Mua lại căn đã có sổ: hợp đồng công chứng và sang tên',
			),
			'faq'       => array(
				array( 'Sun Symphony Residence đã có sổ hồng chưa?', 'Chủ đầu tư đã gửi thông báo nhận Giấy chứng nhận cho khách hàng; mỗi căn nhận theo thông báo riêng của hợp đồng.' ),
				array( 'Nhận sổ hồng Sun Symphony ở đâu?', 'Tại Đà Nẵng: số 1 Phan Đăng Lưu, phường Hòa Cường. Tại Hà Nội: tầng 1 tòa T1 Sun Grand City Ancora Residence, số 3 Lương Yên.' ),
				array( 'Giờ tiếp nhận nhận sổ Sun Symphony?', 'Thứ Hai, thứ Ba 9h00 – 11h30 và 13h30 – 17h00; sáng thứ Bảy 9h00 – 12h00.' ),
			),
		),
		'sources'  => array( 'https://cafeland.vn/du-an/du-an-sun-symphony-residence-da-nang-4336.html' ),
	);

	/* ---------------- Park Home Casamia Balanca hợp tác M Village (bài + 4 ảnh chủ đầu tư anh Hiệp gửi 21/12/2026). NHÁP chờ anh Hiệp trả lời "đăng". ---------------- */
	$posts[] = array(
		'slug'     => 'm-village-park-home-casamia-balanca',
		'title'    => 'M Village và Park Home Casamia Balanca: mô hình lưu trú mới cho căn nhà ở Hội An',
		'excerpt'  => 'Casamia Balanca hợp tác M Village đưa mô hình lưu trú thế hệ mới vào Park Home: thiết kế tối giản, tối ưu công năng, trải nghiệm cá nhân hóa, từ nội thất đến định hướng vận hành.',
		'keyword'  => 'M Village Casamia Balanca',
		'keywords_extra' => array( 'Park Home Casamia Balanca', 'M Village Hội An', 'nhà nghỉ dưỡng cho thuê Hội An', 'Casamia Balanca khai thác lưu trú' ),
		'project'  => 'casamia-balanca-hoi-an',
		'schedule' => '2026-12-21 19:30', // anh Hiệp duyệt "đăng" 21/12/2026.
		'rev'      => 3, // 26/12 chiều: đồng bộ lại để hiện ảnh trải nghiệm (ảnh có từ 2.20.598). 26/12: thêm mục "Vì sao Park Home chọn M Village" (anh Hiệp duyệt "đăng" 26/12).
		'category' => 'Tin dự án',
		'tags'     => array( 'Casamia Balanca', 'Park Home', 'Nội thất', 'Biệt thự Hội An' ),
		'image'    => 'plugin:img/casamia-balanca/park-home-m-village-phong-khach.jpg',
		'image_alt' => 'M Village Casamia Balanca: phòng khách Park Home nhìn ra sân vườn (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p><strong>M Village Casamia Balanca</strong> là cái tên mới xuất hiện trong thông tin chủ đầu tư công bố tháng 12/2026: dòng nhà Park Home tại Casamia Balanca Hội An được phát triển cùng M Village, một thương hiệu theo mô hình lưu trú (hospitality) thế hệ mới. Hợp tác này đi từ thiết kế nội thất, lựa chọn vật liệu, cách tổ chức không gian đến định hướng vận hành.</p>
<p>Bài này tóm tắt những gì chủ đầu tư đã công bố về M Village Casamia Balanca, và những câu hỏi anh chị nên đặt ra nếu mua Park Home để vừa ở vừa cho thuê.</p>
<!--hh-featured-->
<h2>M Village Casamia Balanca: hợp tác này là gì?</h2>
<p>Theo chủ đầu tư, trong hợp tác M Village Casamia Balanca, M Village phát triển mô hình lưu trú kết hợp bốn yếu tố: thiết kế tối giản, chú trọng công năng, trải nghiệm cá nhân hóa và tinh thần kết nối cộng đồng. Mỗi điểm lưu trú được định hình không chỉ bởi tiện nghi cần thiết, mà còn bởi cách tổ chức không gian, dịch vụ và trải nghiệm tạo cảm giác gần gũi cho khách.</p>
<p>Với M Village Casamia Balanca, định hướng đó được đưa vào Park Home. Chủ đầu tư cho biết Park Home được đầu tư để đáp ứng nhu cầu lưu trú, nghỉ dưỡng và trải nghiệm tại Hội An, nơi khách có xu hướng ở dài ngày hơn và sống linh hoạt hơn.</p>
<table>
<tr><th>Hạng mục</th><th>Nội dung chủ đầu tư công bố</th></tr>
<tr><td>Đơn vị hợp tác</td><td>M Village – mô hình lưu trú thế hệ mới</td></tr>
<tr><td>Sản phẩm áp dụng</td><td>Park Home tại Casamia Balanca Hội An</td></tr>
<tr><td>Phạm vi</td><td>Thiết kế nội thất, vật liệu, tổ chức không gian, định hướng vận hành</td></tr>
<tr><td>Tinh thần thiết kế</td><td>Tối giản, tối ưu công năng, cá nhân hóa trải nghiệm, kết nối cộng đồng</td></tr>
<tr><td>Thông điệp</td><td>"An nhàn khai thác – an tâm sinh lời"</td></tr>
</table>

<h2>Vì sao Park Home chọn M Village?</h2>
<p>Trong thông tin công bố cuối tháng 12/2026, chủ đầu tư giải thích lý do Park Home chọn đồng hành cùng M Village: một sản phẩm lưu trú không chỉ được định hình bởi kiến trúc hay không gian, mà còn bởi cách vận hành và trải nghiệm dành cho khách. Muốn khai thác tốt, mỗi căn nhà cần một định hướng vận hành phù hợp với nhu cầu lưu trú ngày càng đa dạng. Theo chủ đầu tư, M Village Casamia Balanca dựa trên bốn ý chính:</p>
<ul>
<li><strong>Lấy con người làm trung tâm:</strong> M Village hướng đến trải nghiệm lưu trú mang tính nhân văn, mỗi nơi ghé lại không chỉ là chỗ dừng chân mà là một phần của chuyến đi.</li>
<li><strong>Hệ sinh thái đa thương hiệu, đa trải nghiệm:</strong> M Village phát triển nhiều thương hiệu lưu trú, đề cao sự kết nối và giá trị riêng của từng hành trình.</li>
<li><strong>Kết hợp hai lợi thế:</strong> không gian sinh thái, thiết kế và tiện ích của Casamia Balanca cộng với định hướng vận hành lưu trú hiện đại của M Village. Đây là điểm cốt lõi của M Village Casamia Balanca.</li>
<li><strong>Đón xu hướng lưu trú linh hoạt:</strong> khách đến Hội An ngày càng ở dài ngày và muốn tận hưởng thành phố theo nhiều cách khác nhau.</li>
</ul>
<!--hh-img:img/casamia-balanca/park-home-m-village-trai-nghiem.jpg|M Village Casamia Balanca: khách nhận nhà, bữa tối ngoài sân vườn và nhân viên chuẩn bị phòng tại Park Home (ảnh chủ đầu tư)-->
<p>Bộ ảnh M Village Casamia Balanca đi kèm cho thấy cách chủ đầu tư hình dung trải nghiệm ở Park Home: khách đến nhận nhà trước cổng phủ cây xanh, bữa tối ngoài sân vườn, nhân viên chuẩn bị phòng trước khi khách đến. Với chủ nhà, đón khách và dọn phòng là phần việc đơn vị vận hành làm thay; điều cần hỏi là phạm vi dịch vụ và chi phí cụ thể (xem các câu hỏi bên dưới).</p>

<h2>Nội thất Park Home theo tinh thần M Village Casamia Balanca</h2>
<p>Bộ phối cảnh M Village Casamia Balanca do chủ đầu tư công bố cho thấy một ngôn ngữ thiết kế khá nhất quán: tường sáng màu, sàn gỗ, đồ gỗ tông trung tính, điểm nhấn bằng tranh màu cam, xanh rêu và vàng. Không gian không chất nhiều đồ, mỗi món đều có công dụng rõ.</p>
<!--hh-img:img/casamia-balanca/park-home-m-village-phong-ngu.jpg|M Village Casamia Balanca: phòng ngủ Park Home giường gỗ thấp, tranh màu cam, tủ âm tường (phối cảnh chủ đầu tư)-->
<p>Phòng ngủ dùng giường gỗ chân thấp, đầu giường bọc vải xanh, hai bàn đầu giường có ngăn kéo và đèn đọc sách riêng. Tủ áo âm tường nằm sát lối vào, phù hợp khách ở dài ngày cần chỗ cất đồ. Góc đọc sách đặt ghế lười, kệ gỗ thấp chạy dọc tường và cửa kính lớn mở ra sân vườn.</p>
<!--hh-img:img/casamia-balanca/park-home-m-village-goc-doc-sach.jpg|Góc đọc sách Park Home Casamia Balanca: ghế lười xanh rêu, kệ gỗ thấp, cửa kính ra sân vườn (phối cảnh chủ đầu tư)-->
<p>Phòng khách bố trí sofa, ghế bành, bàn trà gỗ và rèm voan hai lớp, nhìn ra khoảng xanh bên ngoài. Điều hòa âm trần giúp trần nhà gọn. Cách bày trí này hợp với khách gia đình, nhóm bạn hay người làm việc từ xa ở dài ngày.</p>
<p>Trước đó chủ đầu tư cũng công bố hình ảnh khu bếp với quầy đảo cong ốp gạch thẻ đỏ đất nung, anh chị xem thêm trong bài <a href="/bep-park-home-casamia-balanca/">bếp Park Home Casamia Balanca</a>.</p>

<h2>M Village Casamia Balanca có ý nghĩa gì với người mua?</h2>
<p>Với người mua để ở, căn nhà được thiết kế sẵn theo hướng nghỉ dưỡng giúp tiết kiệm thời gian hoàn thiện. Với người mua để cho thuê, điểm đáng chú ý là chủ đầu tư nói đến "định hướng vận hành" ngay từ đầu, tức căn nhà được nghĩ để khai thác lưu trú chứ không chỉ để ở.</p>
<p>Tuy vậy, thông tin M Village Casamia Balanca công bố chưa nêu các điều khoản cụ thể. Trước khi xuống tiền, anh chị nên hỏi rõ chủ đầu tư:</p>
<ul>
<li>Có hợp đồng quản lý vận hành với M Village không, thời hạn bao lâu, chủ nhà có bắt buộc tham gia hay không.</li>
<li>Doanh thu chia theo cách nào, chi phí vận hành, phí quản lý tính ra sao.</li>
<li>Chủ nhà được tự ở bao nhiêu đêm mỗi năm khi đã đưa căn vào khai thác.</li>
<li>Gói nội thất trong phối cảnh có nằm trong giá bán hay là tùy chọn thêm.</li>
</ul>
<p>Thông điệp "an nhàn khai thác – an tâm sinh lời" là của chủ đầu tư. Hiệp chưa có số liệu doanh thu hay cam kết lợi nhuận nào cho Park Home, nên không đưa con số trong bài này.</p>
<!--hh-img:img/casamia-balanca/park-home-m-village-phong-khach.jpg|Phòng khách Park Home Casamia Balanca theo định hướng lưu trú cùng M Village (phối cảnh chủ đầu tư)-->

<h2>Park Home trong tổng thể Casamia Balanca Hội An</h2>
<p>Casamia Balanca nằm ven sông, cạnh rừng dừa Bảy Mẫu, trên hành lang du lịch ven biển Đà Nẵng – Hội An. Vị trí này là lý do mô hình M Village Casamia Balanca được đưa vào: khách đến Hội An thường ở nhiều ngày và tìm nơi yên tĩnh, có không gian xanh. Chi tiết vị trí có ở bài <a href="/vi-tri-casamia-balanca-hanh-lang-ven-bien/">vị trí Casamia Balanca trên hành lang ven biển</a>, tiện ích nội khu ở bài <a href="/tien-ich-casamia-balanca-5-cong-vien/">tiện ích Casamia Balanca</a>.</p>
<p>Dự án từng nhận giải Bạc Quy hoạch đô thị quốc gia 2022 (theo <a href="https://baodautu.vn/casamia-balanca-hoi-an-nhan-giai-bac-quy-hoach-do-thi-quoc-gia-2022-d198882.html" target="_blank" rel="noopener">Báo Đầu tư</a>). Thông tin dự án, mặt bằng, chính sách bán hàng xem tại trang <a href="/du-an/casamia-balanca-hoi-an/">Casamia Balanca Hội An</a>.</p>
<p>Anh chị muốn nhận thông tin về hợp tác M Village Casamia Balanca, điều khoản vận hành và giỏ hàng Park Home, nhắn Zalo 0904 567 009 để Hiệp gửi tài liệu.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'M Village Casamia Balanca: Park Home cho lưu trú 2026',
			'desc'      => 'M Village Casamia Balanca: Park Home Hội An được thiết kế, vận hành theo mô hình lưu trú mới. Xem nội thất và các câu hỏi cần hỏi trước khi mua cho thuê.',
			'points'    => array(
				'Park Home hợp tác M Village từ nội thất, vật liệu đến định hướng vận hành',
				'Thiết kế tối giản, tối ưu công năng, cá nhân hóa trải nghiệm',
				'Chưa công bố điều khoản vận hành, chia doanh thu – cần hỏi rõ trước khi mua',
			),
			'faq'       => array(
				array( 'M Village hợp tác gì với Casamia Balanca?', 'Theo chủ đầu tư, M Village tham gia thiết kế nội thất, lựa chọn vật liệu, tổ chức không gian và định hướng vận hành dòng Park Home.' ),
				array( 'Vì sao Park Home chọn M Village?', 'Theo chủ đầu tư, sản phẩm lưu trú cần cả không gian lẫn cách vận hành; M Village lấy con người làm trung tâm, có hệ sinh thái lưu trú đa thương hiệu, kết hợp với không gian sinh thái và tiện ích của Casamia Balanca – đó là mô hình M Village Casamia Balanca.' ),
				array( 'Park Home có cam kết lợi nhuận không?', 'Thông tin công bố chưa nêu cam kết lợi nhuận hay điều khoản chia doanh thu; người mua nên hỏi rõ chủ đầu tư.' ),
				array( 'Park Home phù hợp với ai?', 'Người mua để ở kết hợp cho thuê lưu trú dài ngày tại Hội An: khách gia đình, nhóm bạn, người làm việc từ xa.' ),
			),
		),
		'sources'  => array( 'https://baodautu.vn/casamia-balanca-hoi-an-nhan-giai-bac-quy-hoach-do-thi-quoc-gia-2022-d198882.html' ),
	);
		$posts[] = array(
		'slug'     => 'biet-thu-va-shophouse-newtown-legend',
		'title'    => 'Biệt thự và shophouse Newtown Legend: 24 biệt thự golf, 36 shophouse trên trục biển Trường Sa – chọn loại nào?',
		'excerpt'  => 'Newtown Legend có 60 căn thấp tầng sở hữu lâu dài: 24 biệt thự golf và 36 shophouse 4 tầng tại ngã tư Trường Sa – Nam Kỳ Khởi Nghĩa. So sánh quy cách, giá tham khảo và nhu cầu phù hợp từng loại.',
		'keyword'  => 'biệt thự và shophouse Newtown Legend',
		'keywords_extra' => array( 'biệt thự golf Newtown Legend', 'shophouse Newtown Legend', 'Premier Shop Residence', 'thấp tầng Trường Sa Đà Nẵng' ),
		'project'  => 'newtown-legend',
		'schedule' => '2026-12-23 11:30', // anh Hiệp duyệt đăng 23/12/2026
		'category' => 'Tin dự án',
		'tags'     => array( 'Shophouse', 'Biệt thự Đà Nẵng', 'Ngũ Hành Sơn', 'Kinh nghiệm mua nhà' ),
		'image'    => 'plugin:img/newtown/newtown-diamond-toan-canh-bien-san-golf-cu-lao-cham.jpg',
		'image_alt' => 'Biệt thự và shophouse Newtown Legend: toàn cảnh tổ hợp Newtown bên sân golf và biển Trường Sa (ảnh minh họa)',
		'content'  => <<<HTML
<p><strong>Biệt thự và shophouse Newtown Legend</strong> là hai dòng sản phẩm của phân khu thấp tầng thuộc tổ hợp Newtown, tại ngã tư Trường Sa – Nam Kỳ Khởi Nghĩa (Ngũ Hành Sơn, Đà Nẵng). Phân khu chỉ có 60 căn: 24 biệt thự hướng sân golf 36 lỗ và 36 shophouse 4 tầng, tất cả sở hữu lâu dài.</p>
<p>Quỹ căn ít, mỗi loại lại hợp một kiểu nhu cầu khác nhau. Bài này đặt biệt thự và shophouse Newtown Legend cạnh nhau: quy cách, giá chào bán tham khảo, cách sử dụng, để anh chị biết nên hỏi kỹ loại nào trước khi xem nhà mẫu.</p>
<!--hh-featured-->
<h2>Biệt thự và shophouse Newtown Legend gồm những loại nào?</h2>
<p>Theo thông tin dự án, Newtown Legend chia thành hai trục Legacy Street và Newtown Avenue, cả hai đều có biệt thự và shophouse đang mở bán. Chủ đầu tư là Công ty TNHH Phát triển New Town, cũng là đơn vị phát triển 3 tòa căn hộ Newtown Diamond ngay bên cạnh.</p>
<table>
<tr><th>Loại sản phẩm</th><th>Số căn</th><th>Quy cách</th><th>Giá tham khảo</th></tr>
<tr><td>Grand Golf Villa – biệt thự song lập</td><td>22 căn</td><td>3 tầng + 1 hầm, sàn 416 – 485 m²</td><td>Chỉ từ khoảng 50 tỷ</td></tr>
<tr><td>Biệt thự đơn lập</td><td>2 căn</td><td>3 tầng + 1 hầm, sàn khoảng 485 m²</td><td>Liên hệ</td></tr>
<tr><td>Golfside Shop Villa</td><td>–</td><td>Biệt thự kết hợp kinh doanh</td><td>Chỉ từ khoảng 42 tỷ</td></tr>
<tr><td>Premier Shop Residence – shophouse</td><td>36 căn</td><td>4 tầng, đất khoảng 140 m², sàn khoảng 379 m²</td><td>Chỉ từ khoảng 20 tỷ</td></tr>
</table>
<p>Giá trong bảng là mức chào bán tham khảo, thay đổi theo đợt mở bán và vị trí căn; anh chị nên hỏi rõ đã gồm VAT hay chưa. Bảng giá từng căn và chính sách hiện hành xem tại trang <a href="/du-an/newtown-legend/">Newtown Legend Đà Nẵng</a>.</p>

<h2>Biệt thự golf Newtown Legend: không gian riêng, hướng sân golf</h2>
<p>Trong hai dòng biệt thự và shophouse Newtown Legend, dòng biệt thự có 24 căn, gồm 22 căn song lập và 2 căn đơn lập. Mỗi căn cao 3 tầng và có 1 tầng hầm, diện tích sàn khoảng 416 – 485 m², hướng nhìn sân golf 36 lỗ liền kề. Đây là nhóm sản phẩm hiếm trên trục Trường Sa, nơi phần lớn quỹ đất ven biển đã thuộc các resort.</p>
<p>Với diện tích sàn trên 400 m², biệt thự hợp gia đình nhiều thế hệ cần phòng ngủ riêng cho từng người, hoặc khách mua làm nhà nghỉ dưỡng thứ hai ở Đà Nẵng. Tầng hầm có thể dùng làm gara, phòng giải trí hay kho, tùy thiết kế chủ đầu tư bàn giao.</p>
<p>Golfside Shop Villa là biến thể kết hợp ở và kinh doanh, giá chào bán tham khảo chỉ từ khoảng 42 tỷ, thấp hơn Grand Golf Villa. Dự án đã có biệt thự mẫu "The Legendary" để khách tham quan thực tế không gian trước khi chọn căn.</p>
<!--hh-img:img/newtown/newtown-diamond-toa-thap-ven-bien-truong-sa.jpg|Biệt thự và shophouse Newtown Legend dọc trục Trường Sa, nhìn từ sân golf về 3 tòa Newtown Diamond (phối cảnh chủ đầu tư)-->

<h2>Shophouse Newtown Legend: mặt tiền kinh doanh trên trục biển</h2>
<p>Ở nhóm biệt thự và shophouse Newtown Legend, dòng shophouse mang tên Premier Shop Residence, gồm 36 căn cao 4 tầng, đất khoảng 140 m², sàn xây dựng khoảng 379 m². Tầng trệt dành cho kinh doanh, các tầng trên để ở hoặc cho thuê riêng. Giá chào bán tham khảo chỉ từ khoảng 20 tỷ, là mức vào thấp nhất của phân khu.</p>
<p>Lợi thế của shophouse đến từ dòng khách đi qua trục Trường Sa, nối trung tâm Đà Nẵng với Hội An, cùng cư dân 3 tòa căn hộ Newtown Diamond (1.733 căn) và khối đế thương mại 6 tầng của tổ hợp. Những ngành hợp với mặt bằng kiểu này thường là cà phê, nhà hàng, cửa hàng tiện lợi, spa, dịch vụ du lịch.</p>
<p>Báo Tiền Phong có bài phân tích về vị thế phân khu thấp tầng này trên trục biển, anh chị đọc thêm tại <a href="https://tienphong.vn/newtown-legend-da-nang-tai-san-blue-chip-tai-toa-do-di-san-post1880313.tpo" target="_blank" rel="noopener">Tiền Phong</a>.</p>

<h2>Vị trí chung của biệt thự và shophouse Newtown Legend</h2>
<p>Biệt thự và shophouse Newtown Legend dùng chung một vị trí: cạnh sân golf 36 lỗ, đối diện Sheraton Grand Đà Nẵng Resort, sát các tòa căn hộ Newtown Diamond. Từ dự án, khoảng 1 phút ra bãi biển, 5 phút tới danh thắng Ngũ Hành Sơn, 15 phút về trung tâm thành phố và cầu Rồng, 25 phút tới phố cổ Hội An.</p>
<p>Chủ nhà biệt thự và shophouse Newtown Legend dùng chung tiện ích của tổ hợp: trung tâm thương mại 6 tầng, hồ bơi, gym, spa tại Newtown Diamond, cùng cảnh quan nội khu và đường dạo bộ. Thông tin từng tòa căn hộ có trong bài <a href="/newtown-diamond-3-toa-va-newtown-legend/">Newtown Diamond: 3 tòa căn hộ và Newtown Legend</a>, tổng quan tổ hợp xem tại trang <a href="/du-an/newtown-diamond-da-nang/">Tổ hợp Newtown Diamond Đà Nẵng</a>.</p>

<h2>Chọn biệt thự hay shophouse Newtown Legend?</h2>
<p>Hai dòng biệt thự và shophouse Newtown Legend khác nhau ở mục đích sử dụng nhiều hơn ở vị trí. Bảng dưới tóm tắt theo nhu cầu khách hay đặt ra:</p>
<table>
<tr><th>Nhu cầu</th><th>Nên xem</th><th>Lý do</th></tr>
<tr><td>Ở gia đình, nghỉ dưỡng, cần riêng tư</td><td>Grand Golf Villa, biệt thự đơn lập</td><td>Sàn 416 – 485 m², hướng sân golf, có tầng hầm</td></tr>
<tr><td>Vừa ở vừa mở dịch vụ cao cấp</td><td>Golfside Shop Villa</td><td>Biệt thự kết hợp kinh doanh, giá vào thấp hơn Grand Golf Villa</td></tr>
<tr><td>Kinh doanh hoặc cho thuê mặt bằng</td><td>Premier Shop Residence</td><td>Tầng trệt kinh doanh trên trục Trường Sa, giá vào thấp nhất phân khu</td></tr>
</table>
<p>Ai muốn so sánh thêm với các dự án khác cùng quận, bài <a href="/bat-dong-san-ngu-hanh-son-2026/">bất động sản Ngũ Hành Sơn 2026</a> tổng hợp các lựa chọn theo từng tầm tiền.</p>

<h2>Nhận định của Hoàng Hiệp</h2>
<p>Khi khách có tầm 20 – 25 tỷ hỏi Hiệp về biệt thự và shophouse Newtown Legend, Hiệp thường gợi ý xem shophouse trước: căn đất khoảng 140 m² với sàn gần 379 m² cho phép tách tầng trệt cho thuê kinh doanh, các tầng trên vẫn để ở. Biệt thự golf hợp người đã có nhà chính và muốn một căn nghỉ dưỡng sở hữu lâu dài sát biển.</p>
<p>Dù chọn loại nào, trước khi đặt cọc anh chị nên hỏi rõ chủ đầu tư mấy điểm:</p>
<ul>
<li>Bản sao văn bản pháp lý của phân khu, thời điểm cấp sổ hồng từng căn.</li>
<li>Tiến độ xây dựng và thời gian bàn giao dự kiến của trục Legacy Street và Newtown Avenue.</li>
<li>Giá đã gồm VAT, phí bảo trì chưa; lịch thanh toán và hỗ trợ vay ngân hàng.</li>
<li>Với shophouse: ngành nghề kinh doanh nào được phép, giờ hoạt động, chỗ đỗ xe cho khách.</li>
</ul>
<p>Những mục này dự án chưa công bố đầy đủ trên trang tổng quan, nên Hiệp không ghi con số trong bài; khi có văn bản, Hiệp sẽ gửi anh chị bản sao để đối chiếu.</p>
<p>Anh chị cần bảng giá từng căn, lịch xem biệt thự mẫu hay so sánh biệt thự và shophouse Newtown Legend theo ngân sách, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi hoặc Zalo).</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Biệt thự và shophouse Newtown Legend: 60 căn, chọn loại nào',
			'desc'      => 'Biệt thự và shophouse Newtown Legend trên trục Trường Sa, Ngũ Hành Sơn, Đà Nẵng: quy cách 60 căn, giá chỉ từ tham khảo và loại nào hợp ở hay kinh doanh.',
			'points'    => array(
				'Biệt thự và shophouse Newtown Legend: 60 căn thấp tầng sở hữu lâu dài, gồm 24 biệt thự và 36 shophouse',
				'Biệt thự 3 tầng + 1 hầm, sàn 416 – 485 m², hướng sân golf 36 lỗ',
				'Shophouse 4 tầng, đất khoảng 140 m², tầng trệt kinh doanh, giá tham khảo chỉ từ khoảng 20 tỷ',
			),
			'faq'       => array(
				array( 'Biệt thự và shophouse Newtown Legend có bao nhiêu căn?', 'Phân khu có 60 căn: 24 biệt thự (22 song lập, 2 đơn lập) và 36 shophouse Premier Shop Residence.' ),
				array( 'Giá biệt thự và shophouse Newtown Legend bao nhiêu?', 'Giá chào bán tham khảo: shophouse chỉ từ khoảng 20 tỷ, Golfside Shop Villa từ khoảng 42 tỷ, Grand Golf Villa từ khoảng 50 tỷ; giá thay đổi theo đợt và vị trí căn.' ),
				array( 'Newtown Legend sở hữu bao lâu?', 'Biệt thự và shophouse Newtown Legend đều sở hữu lâu dài.' ),
			),
		),
		'sources'  => array( 'https://tienphong.vn/newtown-legend-da-nang-tai-san-blue-chip-tai-toa-do-di-san-post1880313.tpo' ),
	);
	/* ---------------- Chọn căn hộ M Riverside Đà Nẵng: studio, 1PN hay 2PN theo nhu cầu ở / cho thuê. NHÁP chờ anh Hiệp trả lời "đăng". ---------------- */
	$posts[] = array(
		'slug'     => 'chon-can-ho-m-riverside-da-nang',
		'rev'      => 2, // 31/12/2026: thêm link về bài mới.
		'title'    => 'Chọn căn hộ M Riverside Đà Nẵng: studio, 1PN hay 2PN hợp nhu cầu ở và cho thuê ven sông Hàn',
		'excerpt'  => 'Chọn căn hộ M Riverside Đà Nẵng thế nào: 89 căn studio, 129 căn 1PN, 89 căn 2PN ven sông Hàn tại số 6 đường 2/9. So sánh diện tích, đơn giá tham khảo, view và nhu cầu ở hay cho thuê.',
		'keyword'  => 'chọn căn hộ M Riverside Đà Nẵng',
		'keywords_extra' => array( 'căn studio M Riverside', 'căn 1PN M Riverside', 'căn 2PN M Riverside', 'mặt bằng M Riverside Đà Nẵng' ),
		'project'  => 'm-riverside-da-nang',
		'schedule' => '2026-12-23 17:30', // anh Hiệp duyệt đăng 23/12/2026
		'category' => 'Tin dự án',
		'tags'     => array( 'Sông Hàn', 'Mặt bằng căn hộ', 'Cho thuê căn hộ', 'Kinh nghiệm mua nhà' ),
		'image'    => 'plugin:img/m-riverside/m-riverside-da-nang-ho-boi.jpg',
		'image_alt' => 'Chọn căn hộ M Riverside Đà Nẵng: hồ bơi tầng thượng nhìn sông Hàn (phối cảnh minh họa)',
		'content'  => <<<HTML
<p>Chọn căn hộ M Riverside Đà Nẵng là câu hỏi Hiệp nhận nhiều nhất từ khi dự án mở bán tháng 9/2026: tòa 25 tầng ở số 6 đường 2/9 có tới 312 căn, chia thành studio, 1 phòng ngủ, 2 phòng ngủ và 5 căn đặc biệt. Mỗi loại hợp một nhu cầu khác nhau, từ người mua để ở một mình, gia đình nhỏ đến nhà đầu tư cho thuê.</p>
<p>Bài này đặt các loại căn cạnh nhau theo diện tích, đơn giá tham khảo, tầm nhìn và đối tượng thuê, để anh chị chọn căn hộ M Riverside Đà Nẵng đúng với số vốn và mục đích của mình. Mọi số liệu lấy từ thông tin chủ đầu tư và báo chí đã công bố, giá chỉ mang tính tham khảo.</p>
<!--hh-featured-->
<h2>Tổng quan 312 căn trước khi chọn căn hộ M Riverside Đà Nẵng</h2>
<p>M Riverside là tòa căn hộ dịch vụ thương mại do Kyoritsu Maintenance Việt Nam (Nhật Bản) phát triển cùng CTCP Sao Mai Việt, trên khu đất khoảng 1.853 m², ba mặt tiền 2/9 – Bình Hiên – Đào Tấn, đối diện công viên APEC. Tòa nhà cao 25 tầng nổi, 3 tầng hầm, theo mô hình Work – Live – Resort.</p>
<table>
<tr><th>Loại căn</th><th>Số căn</th><th>Diện tích</th><th>Đơn giá tham khảo</th></tr>
<tr><td>Studio</td><td>89</td><td>31,9 – 45,7 m²</td><td>Khoảng 117 triệu/m²</td></tr>
<tr><td>1 phòng ngủ</td><td>129</td><td>35,5 – 69,6 m²</td><td>Khoảng 126 triệu/m²</td></tr>
<tr><td>2 phòng ngủ</td><td>89</td><td>76,8 – 99,3 m²</td><td>Khoảng 128 triệu/m²</td></tr>
<tr><td>Căn đặc biệt</td><td>5</td><td>–</td><td>Liên hệ</td></tr>
</table>
<p>Đơn giá chung dao động khoảng 104 – 136 triệu/m² tùy hướng nhìn thành phố, sông Hàn hay trực diện sông – biển; giá chỉ từ khoảng 3,5 tỷ/căn (tham khảo, trước chiết khấu). Căn 1PN chiếm số lượng lớn nhất, nên đây cũng là loại có nhiều lựa chọn tầng và hướng nhất.</p>

<h2>Căn studio: vốn thấp, dễ cho thuê</h2>
<p>Studio M Riverside rộng 31,9 – 45,7 m², đơn giá tham khảo khoảng 117 triệu/m², thấp nhất trong ba loại căn. Đây là lựa chọn vốn thấp nhất của dự án, hợp người mua lần đầu muốn có căn hộ ngay trung tâm Hải Châu hoặc nhà đầu tư nhắm khách thuê ngắn hạn.</p>
<!--hh-img:img/m-riverside/m-riverside-da-nang-layout-can-studio.jpg|Chọn căn hộ M Riverside Đà Nẵng: layout căn studio với giường đôi, sofa và bếp gọn (minh họa bố trí nội thất)-->
<p>Bản minh họa bố trí cho thấy căn studio gói gọn giường đôi, sofa, bàn trà, khu bếp chữ L và phòng tắm đứng trong một không gian mở. Cách bố trí này hợp khách công tác, khách du lịch ở vài đêm đến vài tuần, hoặc người trẻ làm việc ở trung tâm. Khi chọn căn hộ M Riverside Đà Nẵng loại studio, anh chị nên ưu tiên căn có cửa sổ lớn và hướng nhìn sông, vì khách thuê ngắn ngày trả giá theo view.</p>

<h2>Căn 1PN: cân bằng giữa ở và cho thuê</h2>
<p>Căn 1 phòng ngủ có 129 căn, rộng 35,5 – 69,6 m², đơn giá tham khảo khoảng 126 triệu/m². Biên độ diện tích khá rộng nên cùng là 1PN nhưng có căn nhỏ gần bằng studio, có căn gần 70 m² đủ chỗ cho phòng khách tách riêng.</p>
<p>Loại căn này hợp cặp vợ chồng trẻ, chuyên gia nước ngoài ở dài hạn hoặc người mua vừa ở vừa cho thuê theo mùa. Phòng ngủ tách khỏi phòng khách giúp khách thuê dài hạn thoải mái hơn studio, trong khi tổng tiền vẫn thấp hơn nhiều so với 2PN. Khi chọn căn hộ M Riverside Đà Nẵng loại 1PN, Hiệp thường khuyên khách so sánh căn dưới 45 m² với căn studio lớn, vì chênh lệch tổng tiền có khi không nhiều.</p>

<h2>Căn 2PN và căn đặc biệt: cho gia đình, khách ở dài</h2>
<p>Căn 2 phòng ngủ có 89 căn, rộng 76,8 – 99,3 m², đơn giá tham khảo khoảng 128 triệu/m². Đây là lựa chọn hợp gia đình 3 – 4 người, hoặc nhà đầu tư nhắm khách thuê là gia đình chuyên gia, nhóm bạn đi du lịch cần hai phòng ngủ riêng.</p>
<p>Khi chọn căn hộ M Riverside Đà Nẵng cho gia đình, anh chị nên xem kỹ mặt bằng để biết hai phòng ngủ có cùng hướng sáng hay không. 5 căn đặc biệt chưa công bố diện tích và giá; anh chị quan tâm cần liên hệ để nhận thông tin riêng. Với ngân sách lớn hơn, chọn căn hộ M Riverside Đà Nẵng loại 2PN ở tầng cao hướng sông Hàn là phương án vừa để ở thoải mái, vừa giữ giá tốt khi bán lại nhờ số lượng ít.</p>

<h2>Chọn căn hộ M Riverside Đà Nẵng theo view và vị trí</h2>
<p>Đơn giá chênh nhau tới khoảng 32 triệu/m² giữa căn rẻ nhất và đắt nhất (104 – 136 triệu/m²), phần lớn do hướng nhìn. Vì vậy, chọn căn hộ M Riverside Đà Nẵng không chỉ là chọn loại căn mà còn là chọn view: thành phố, sông Hàn hay trực diện sông – biển.</p>
<p>Dự án nằm đối diện công viên APEC, cách cầu Rồng khoảng 300 m, 5 – 10 phút tới khu trung tâm tài chính quốc tế Đà Nẵng. Vị trí này giúp cả căn view thành phố vẫn có lợi thế đi lại, nhưng căn nhìn sông Hàn và cầu Rồng thường dễ cho thuê ngắn hạn hơn, đặc biệt dịp lễ hội pháo hoa và cuối tuần cầu Rồng phun lửa.</p>
<!--hh-img:img/da-nang/song-han-du-thuyen-cau-rong-ve-dem.jpg|Sông Hàn và cầu Rồng về đêm – tầm nhìn cần cân nhắc khi chọn căn hộ M Riverside Đà Nẵng-->
<p>Theo <a href="https://dantri.com.vn/bat-dong-san/m-riverside-danang-tien-phong-ung-dung-mo-hinh-urban-resort-20260622090058293.htm" target="_blank" rel="noopener">Dân trí</a>, M Riverside theo đuổi mô hình urban resort, kết hợp làm việc, sinh sống và nghỉ dưỡng ngay trong lõi đô thị. Tiện ích nội khu gồm hồ bơi vô cực tầng thượng nhìn sông Hàn, rooftop lounge, co-working, lounge thương gia, gym, sauna, yoga và nhà hàng.</p>

<h2>Nhận định của Hoàng Hiệp khi chọn căn</h2>
<p>Hiệp chia khách thành ba nhóm. Vốn khoảng 3,5 – 5 tỷ, mục tiêu cho thuê ngắn hạn: ưu tiên studio hoặc 1PN nhỏ, hướng sông. Vừa ở vừa cho thuê dài hạn chuyên gia: 1PN diện tích lớn. Mua để gia đình ở: 2PN tầng cao.</p>
<p>Có ba điểm anh chị cần kiểm tra trước khi chọn căn hộ M Riverside Đà Nẵng. Thứ nhất, đây là căn hộ dịch vụ thương mại; chủ đầu tư công bố đất sử dụng lâu dài và cấp giấy chứng nhận khi đủ điều kiện, nhưng cần đối chiếu kỹ điều khoản sở hữu trong hợp đồng. Thứ hai, dự án có giấy phép xây dựng số 18/GPXD (8/2024) và dự kiến thi công phần thân từ quý IV/2026, nên cần tính thời gian chờ nhận nhà. Thứ ba, giá và chiết khấu áp dụng theo từng thời điểm.</p>
<p>Chi tiết chiết khấu, phương án thanh toán xem ở bài <a href="/m-riverside-da-nang-gia-chinh-sach/">chính sách M Riverside Đà Nẵng</a>. Nếu muốn so sánh với căn hộ chung cư ven sông cùng khu, anh chị có thể xem <a href="/danang-landmark-can-ho-canh-cau-rong/">Danang Landmark cạnh cầu Rồng</a>. Thông tin đầy đủ về dự án có tại trang <a href="/du-an/m-riverside-da-nang/">M Riverside Đà Nẵng</a>.</p>
<p>Xem thêm: <a href="/cac-loai-can-ho-danang-landmark/">các loại căn hộ Danang Landmark: 2PN, căn lớn, penthouse và duplex</a>.</p>
<p class="src">Nguồn: thông tin dự án do chủ đầu tư công bố; <a href="https://dantri.com.vn/bat-dong-san/m-riverside-danang-tien-phong-ung-dung-mo-hinh-urban-resort-20260622090058293.htm" target="_blank" rel="noopener">Dân trí</a>.</p>
<p>Anh chị cần tư vấn chọn căn hộ M Riverside Đà Nẵng theo đúng ngân sách, view và mục đích, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo) để nhận mặt bằng, giá tham khảo từng loại căn và chính sách mới nhất.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Chọn căn hộ M Riverside Đà Nẵng: studio, 1PN hay 2PN',
			'desc'      => 'Chọn căn hộ M Riverside Đà Nẵng ven sông Hàn, Hải Châu: so sánh 312 căn studio, 1PN, 2PN theo diện tích, view, giá tham khảo để ở hay cho thuê.',
			'points'    => array(
				'Chọn căn hộ M Riverside Đà Nẵng trong 312 căn: 89 studio, 129 căn 1PN, 89 căn 2PN và 5 căn đặc biệt',
				'Đơn giá tham khảo khoảng 104 – 136 triệu/m² tùy view, chỉ từ khoảng 3,5 tỷ/căn',
				'Chọn căn hộ M Riverside Đà Nẵng để cho thuê: studio, 1PN nhỏ; để ở gia đình: 2PN tầng cao',
			),
			'faq'       => array(
				array( 'Chọn căn hộ M Riverside Đà Nẵng loại nào để cho thuê?', 'Studio (31,9 – 45,7 m²) hoặc 1PN nhỏ hướng sông Hàn hợp cho thuê ngắn hạn; 1PN diện tích lớn hợp khách chuyên gia thuê dài hạn.' ),
				array( 'M Riverside có bao nhiêu loại căn?', 'Gồm 89 căn studio, 129 căn 1PN, 89 căn 2PN và 5 căn đặc biệt, tổng 312 căn.' ),
				array( 'Giá căn hộ M Riverside khoảng bao nhiêu?', 'Đơn giá tham khảo khoảng 104 – 136 triệu/m² tùy view, chỉ từ khoảng 3,5 tỷ/căn trước chiết khấu.' ),
				array( 'Chọn căn hộ M Riverside Đà Nẵng cần lưu ý pháp lý gì?', 'Đây là căn hộ dịch vụ thương mại; cần đối chiếu điều khoản sở hữu và cấp giấy chứng nhận trong hợp đồng với chủ đầu tư.' ),
			),
		),
		'sources'  => array(
			'https://dantri.com.vn/bat-dong-san/m-riverside-danang-tien-phong-ung-dung-mo-hinh-urban-resort-20260622090058293.htm',
		),
	);
	/* ---------------- Tiện ích nội khu FPT Plaza 4 (số liệu theo data-fpt-plaza-4-11-2026.php – bảng hỏi đáp chủ đầu tư 04/12/2025; Thanh Niên 21/3/2025). NHÁP chờ anh Hiệp trả lời "đăng". ---------------- */
	$posts[] = array(
		'slug'     => 'tien-ich-noi-khu-fpt-plaza-4',
		'rev'      => 2, // 30/12/2026: thêm link về bài mới.
		'title'    => 'Tiện ích nội khu FPT Plaza 4: công viên 5.400 m², hồ bơi tầng 1 và tầng 20, vườn thượng uyển tầng 17',
		'excerpt'  => 'Tiện ích nội khu FPT Plaza 4 tại FPT City Đà Nẵng: công viên 5.400 m² với hồ bơi 335 m², hồ bơi tầng thượng 128 m², vườn thượng uyển tầng 17, 808 chỗ ô tô. Tiện ích nào miễn phí, phí quản lý dự kiến bao nhiêu.',
		'keyword'  => 'tiện ích nội khu FPT Plaza 4',
		'keywords_extra' => array( 'hồ bơi tầng 20 FPT Plaza 4', 'công viên nội khu FPT Plaza 4', 'phí quản lý FPT Plaza 4', 'căn hộ FPT City Đà Nẵng' ),
		'project'  => 'fpt-plaza-4',
		'schedule' => '2026-12-24 11:30', // anh Hiệp duyệt đăng 23/12/2026
		'category' => 'Tin dự án',
		'tags'     => array( 'FPT City', 'FPT Plaza', 'Ngũ Hành Sơn', 'Tiện ích dự án' ),
		'image'    => 'plugin:img/fpt-plaza-4/fpt-plaza-4-ho-boi-tang-20.jpg',
		'image_alt' => 'Tiện ích nội khu FPT Plaza 4: hồ bơi tầng 20 và cầu ngắm cảnh (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p><strong>Tiện ích nội khu FPT Plaza 4</strong> là phần nhiều khách hỏi nhất khi xem dự án căn hộ mới của khu đô thị FPT City, Ngũ Hành Sơn, Đà Nẵng. Dự án gồm 2 tòa The Nimbus và The Sunrise cao 20 tầng, 1.395 căn hộ, trên khu đất khoảng 18.905 m² với mật độ xây dựng 43%, nên phần đất còn lại dành khá nhiều cho cây xanh và tiện ích.</p>
<p>Bài này tổng hợp tiện ích nội khu FPT Plaza 4 theo từng tầng, theo tài liệu chủ đầu tư công bố (bảng hỏi đáp 12/2025), kèm chi phí dự kiến và vài lưu ý cho người mua để ở hoặc cho thuê.</p>
<!--hh-featured-->
<h2>Tiện ích nội khu FPT Plaza 4 gồm những gì?</h2>
<p>Có thể chia tiện ích nội khu FPT Plaza 4 thành bốn nhóm: công viên và hồ bơi ở tầng 1, vườn thượng uyển tầng 17, hồ bơi tầng thượng (tầng 20) và nhóm dịch vụ – hạ tầng như sảnh, hầm xe, trường mầm non, shophouse khối đế.</p>
<table>
<tr><th>Vị trí</th><th>Tiện ích (theo chủ đầu tư)</th></tr>
<tr><td>Tầng 1 – công viên nội khu 5.400 m²</td><td>Hồ bơi 335 m², hồ bơi trẻ em, foodcourt, vườn nghỉ mát, hồ tiểu cảnh, vườn nhiệt đới, khu vui chơi trẻ em, khu thể thao ngoài trời</td></tr>
<tr><td>Tầng 1 – sảnh</td><td>Sảnh đón 2 tòa, sảnh hộp thư, sảnh thang máy</td></tr>
<tr><td>Tầng 17</td><td>Vườn thượng uyển: khu thiền, khu đọc sách</td></tr>
<tr><td>Tầng 20</td><td>Hồ bơi tầng thượng 128 m², cầu ngắm cảnh</td></tr>
<tr><td>Khối đế và dịch vụ</td><td>Shophouse, nhà hàng, trường mầm non, phòng sinh hoạt cộng đồng</td></tr>
<tr><td>3 tầng hầm</td><td>808 chỗ đỗ ô tô, có vị trí chờ lắp trạm sạc xe điện</td></tr>
</table>
<p>Ngoài danh sách trên, tiện ích nội khu FPT Plaza 4 còn được bổ trợ bởi hạ tầng chung của FPT City như quảng trường, công viên trung tâm và hệ thống trường FPT Schools ngay cạnh dự án.</p>

<h2>Công viên 5.400 m² và hồ bơi tầng 1</h2>
<p>Phần lớn nhất trong tiện ích nội khu FPT Plaza 4 là công viên nội khu 5.400 m² nằm giữa hai tòa. Hồ bơi chính rộng 335 m² đặt trong công viên, đi kèm hồ bơi trẻ em riêng. Xung quanh là foodcourt, vườn nhiệt đới, hồ tiểu cảnh và lối dạo bộ.</p>
<p>Khu vui chơi trẻ em và khu thể thao ngoài trời cũng nằm ở tầng 1, nên gia đình có con nhỏ không cần ra khỏi dự án để cho bé chơi buổi chiều. Theo chủ đầu tư, hồ bơi tầng 1 được miễn phí trong 2 năm đầu, còn công viên, phòng sinh hoạt cộng đồng và lễ tân là tiện ích miễn phí.</p>
<!--hh-img:img/fpt-plaza-4/fpt-plaza-4-phoi-canh-quang-truong-ve-dem.jpg|Tiện ích nội khu FPT Plaza 4 nằm giữa hai tòa The Nimbus và The Sunrise, nhìn từ quảng trường FPT City (phối cảnh chủ đầu tư)-->

<h2>Vườn thượng uyển tầng 17 và hồ bơi tầng 20</h2>
<p>Tiện ích nội khu FPT Plaza 4 không chỉ nằm ở tầng 1 mà còn có hai tầng tiện ích trên cao. Tầng 17 có vườn thượng uyển với khu thiền và khu đọc sách, hợp với người lớn tuổi hoặc người làm việc tại nhà muốn có chỗ yên tĩnh ngoài căn hộ.</p>
<p>Tầng 20 là hồ bơi tầng thượng rộng 128 m² cùng cầu ngắm cảnh. Hồ bơi tầng thượng nhỏ hơn hồ tầng 1, nên phù hợp để thư giãn, ngắm hoàng hôn hơn là bơi tập.</p>
<!--hh-img:img/fpt-plaza-4/fpt-plaza-4-ho-boi-tang-20-cau-ngam-canh.jpg|Tiện ích nội khu FPT Plaza 4: hồ bơi tầng thượng 128 m² và cầu ngắm cảnh tầng 20 (phối cảnh chủ đầu tư)-->

<h2>Hầm xe, trường mầm non và shophouse khối đế</h2>
<p>Nhóm tiện ích nội khu FPT Plaza 4 thứ ba phục vụ sinh hoạt hằng ngày: chỗ để xe, nơi gửi trẻ và dịch vụ ở chân đế.</p>
<p>Với 1.395 căn hộ, chỗ đỗ xe là điều cần hỏi kỹ. Dự án có 3 tầng hầm với 808 chỗ đỗ ô tô và có vị trí chờ lắp trạm sạc xe điện. Báo <a href="https://thanhnien.vn/khoi-cong-du-an-toa-nha-chung-cu-fpt-plaza-4-185250321084843137.htm" target="_blank" rel="noopener">Thanh Niên</a> cũng đưa tin dự án gồm 20 tầng nổi, 3 tầng hầm, tổng mức đầu tư 2.790 tỉ đồng khi khởi công ngày 19/3/2025.</p>
<p>Trường mầm non, nhà hàng và phòng sinh hoạt cộng đồng nằm trong khối tiện ích nội khu FPT Plaza 4. Shophouse khối đế cung cấp dịch vụ hằng ngày; theo chủ đầu tư, dịch vụ ở khối đế là phần trả phí.</p>

<h2>Chi phí sử dụng tiện ích nội khu FPT Plaza 4</h2>
<p>Theo bảng hỏi đáp của chủ đầu tư, phí quản lý dự kiến khoảng 13.000 đồng/m²/tháng, chưa gồm VAT. Như vậy một căn 2PN khoảng 70 m² sẽ có phí quản lý tham khảo khoảng 910.000 đồng/tháng trước VAT. Mức phí chính thức sẽ theo hợp đồng và quy chế quản lý tòa nhà khi bàn giao.</p>
<table>
<tr><th>Nhóm tiện ích</th><th>Chi phí (theo chủ đầu tư)</th></tr>
<tr><td>Công viên, sinh hoạt cộng đồng, lễ tân</td><td>Miễn phí</td></tr>
<tr><td>Hồ bơi tầng 1</td><td>Miễn phí 2 năm đầu</td></tr>
<tr><td>Dịch vụ ở shophouse khối đế</td><td>Trả phí theo đơn vị cung cấp</td></tr>
<tr><td>Phí quản lý</td><td>Dự kiến 13.000 đồng/m²/tháng, chưa gồm VAT</td></tr>
</table>
<p>Nhìn chung, chi phí để dùng tiện ích nội khu FPT Plaza 4 trong giai đoạn đầu khá nhẹ vì phần lớn tiện ích không thu thêm phí.</p>
<p>Một lưu ý về nội quy: theo quy định của chủ đầu tư, cư dân không được nuôi thú cưng. Gia đình đang nuôi chó, mèo nên cân nhắc điểm này trước khi chọn căn.</p>

<h2>Tiện ích ngoại khu quanh FPT Plaza 4</h2>
<p>Bên cạnh tiện ích nội khu FPT Plaza 4, vị trí lô B5-3 giữa FPT City cho thời gian di chuyển khá ngắn tới các tiện ích bên ngoài (theo sơ đồ chủ đầu tư):</p>
<ul>
<li>Khoảng 1 phút: công viên trung tâm, quảng trường, FPT Schools.</li>
<li>Khoảng 3 phút: bãi tắm Tân Trà, Đại học FPT, trường quốc tế SIS, APU, Legend Danang Golf Resort.</li>
<li>Khoảng 5 phút: danh thắng Ngũ Hành Sơn, sân golf Montgomerie Links, chợ Non Nước, bệnh viện.</li>
<li>Khoảng 10 phút: sân bay quốc tế Đà Nẵng, Lotte Mart.</li>
</ul>
<p>Toàn cảnh khu đô thị, các dự án đã bàn giao và quy hoạch xem tại trang <a href="/du-an/fpt-city-da-nang/">FPT City Đà Nẵng</a>.</p>

<h2>Nhận định của Hoàng Hiệp về tiện ích nội khu FPT Plaza 4</h2>
<p>Khách có con nhỏ hỏi Hiệp nhiều nhất là bé chơi ở đâu khi chung cư đông người. Với công viên 5.400 m², khu vui chơi, hồ bơi trẻ em và trường mầm non ngay trong dự án, tiện ích nội khu FPT Plaza 4 trả lời khá trọn câu hỏi này. Hiệp thấy căn ở tầng thấp hướng vào công viên sẽ hợp gia đình trẻ, còn tầng cao gần vườn tầng 17 và hồ bơi tầng 20 hợp người thích yên tĩnh.</p>
<p>Với người mua cho thuê, hồ bơi, hầm xe và trường mầm non trong dự án là những điểm dễ giới thiệu với khách thuê gia đình. Mức giá thuê các tòa đã vận hành có trong bài <a href="/thue-can-ho-fpt-plaza-da-nang/">thuê căn hộ FPT Plaza Đà Nẵng</a>.</p>
<p>Lưu ý: hình ảnh tiện ích nội khu FPT Plaza 4 hiện là phối cảnh. Tháng 12/2026 các tòa đang thi công phần thân, đã lên khoảng tầng 16; bàn giao dự kiến quý IV/2027. Người mua nên đối chiếu danh mục tiện ích ghi trong hợp đồng mua bán, không chỉ dựa vào ảnh phối cảnh.</p>

<h2>Giá và thông tin dự án</h2>
<p>Giá mở bán giai đoạn 1 (12/2025) chỉ từ khoảng 2,1 tỷ đồng cho căn 1PN, đã gồm hoàn thiện nội thất liền tường; giá tham khảo, thay đổi theo tầng, hướng và đợt bán. Mặt bằng, loại căn, tiến độ thanh toán và ngân hàng hỗ trợ xem tại trang <a href="/du-an/fpt-plaza-4/">FPT Plaza 4</a>. Dự án kế tiếp trong khu là <a href="/du-an/fpt-plaza-5/">FPT Plaza 5</a>.</p>
<p>Anh chị muốn xem kỹ tiện ích nội khu FPT Plaza 4 trên mặt bằng tầng, chọn căn hướng công viên hoặc nhận bảng giá từng căn, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p>Xem thêm: <a href="/song-o-fpt-city-da-nang-hop-ai/">sống ở FPT City Đà Nẵng: trường học, tiện ích và ai hợp an cư</a>.</p>
<p class="src">Nguồn: tài liệu chủ đầu tư Công ty CP Đô thị FPT Đà Nẵng (bảng hỏi đáp 04/12/2025, phối cảnh, sơ đồ vị trí); <a href="https://thanhnien.vn/khoi-cong-du-an-toa-nha-chung-cu-fpt-plaza-4-185250321084843137.htm" target="_blank" rel="noopener">Thanh Niên</a> (21/3/2025). Giá, phí là số tham khảo, có thể thay đổi.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Tiện ích nội khu FPT Plaza 4: công viên 5.400 m², hồ bơi',
			'desc'      => 'Tiện ích nội khu FPT Plaza 4 ở FPT City, Ngũ Hành Sơn, Đà Nẵng: công viên 5.400 m², hồ bơi tầng 20. Xem tiện ích nào miễn phí, phí quản lý dự kiến.',
			'points'    => array(
				'Công viên nội khu 5.400 m² với hồ bơi 335 m², hồ bơi trẻ em, foodcourt, khu vui chơi',
				'Vườn thượng uyển tầng 17 và hồ bơi tầng thượng 128 m² ở tầng 20',
				'808 chỗ ô tô ở 3 tầng hầm; phí quản lý dự kiến 13.000 đồng/m²/tháng chưa VAT',
			),
			'faq'       => array(
				array( 'Tiện ích nội khu FPT Plaza 4 có mất phí không?', 'Theo chủ đầu tư, công viên, sinh hoạt cộng đồng, lễ tân miễn phí; hồ bơi tầng 1 miễn phí 2 năm đầu; dịch vụ ở shophouse khối đế trả phí.' ),
				array( 'FPT Plaza 4 có mấy hồ bơi?', 'Có hồ bơi 335 m² và hồ bơi trẻ em trong công viên tầng 1, cùng hồ bơi tầng thượng 128 m² ở tầng 20.' ),
				array( 'FPT Plaza 4 có bao nhiêu chỗ đỗ ô tô?', 'Trong tiện ích nội khu FPT Plaza 4 có 808 chỗ đỗ ô tô ở 3 tầng hầm, có vị trí chờ lắp trạm sạc xe điện.' ),
				array( 'Phí quản lý FPT Plaza 4 bao nhiêu?', 'Dự kiến 13.000 đồng/m²/tháng, chưa gồm VAT (theo chủ đầu tư).' ),
			),
		),
		'sources'  => array( 'https://thanhnien.vn/khoi-cong-du-an-toa-nha-chung-cu-fpt-plaza-4-185250321084843137.htm' ),
	);
	/* ---------------- Chọn loại căn Newtown Diamond (1PN, 1PN+1, 2PN, 3PN) theo nhu cầu ở / cho thuê. NHÁP chờ anh Hiệp trả lời "đăng". ---------------- */
	$posts[] = array(
		'slug'     => 'chon-can-ho-newtown-diamond-1pn-2pn-3pn',
		'title'    => 'Chọn căn hộ Newtown Diamond: 1PN, 1PN+1, 2PN hay 3PN cho nhu cầu ở và cho thuê ven biển Trường Sa',
		'excerpt'  => 'Chọn căn hộ Newtown Diamond theo nhu cầu: so sánh 4 loại căn 1PN, 1PN+1, 2PN, 3PN về diện tích thông thủy, giá chỉ từ, kiểu bàn giao và nhóm khách phù hợp tại tổ hợp ven biển Trường Sa, Ngũ Hành Sơn.',
		'keyword'  => 'chọn căn hộ Newtown Diamond',
		'keywords_extra' => array( 'loại căn Newtown Diamond', 'mặt bằng căn hộ Newtown Diamond', 'căn 2PN Newtown Diamond', 'căn 3PN Newtown Diamond' ),
		'project'  => 'newtown-diamond-da-nang',
		'schedule' => '2026-12-24 17:30', // anh Hiệp duyệt đăng 23/12/2026
		'category' => 'Tin dự án',
		'tags'     => array( 'Ngũ Hành Sơn', 'Căn hộ ven biển', 'Mặt bằng căn hộ', 'Kinh nghiệm mua nhà' ),
		'image'    => 'plugin:img/newtown/newtown-diamond-da-nang-layout-can-2pn.jpg',
		'image_alt' => 'Chọn căn hộ Newtown Diamond: layout căn 2 phòng ngủ (minh họa bố trí nội thất)',
		'content'  => <<<HTML
<p><strong>Chọn căn hộ Newtown Diamond</strong> bắt đầu từ câu hỏi anh chị mua để ở, để cho thuê hay vừa ở vừa cho thuê. Tổ hợp tại ngã tư Trường Sa – Nam Kỳ Khởi Nghĩa (Ngũ Hành Sơn, Đà Nẵng) có 3 tòa 36 tầng với 1.733 căn hộ, chia thành 4 loại chính: 1PN, 1PN+1, 2PN và 3PN, diện tích thông thủy khoảng 34,7 – 131,5 m².</p>
<p>Bài này đặt 4 loại căn cạnh nhau theo diện tích, giá chỉ từ (tham khảo 12/2026) và nhóm khách phù hợp, để việc chọn căn hộ Newtown Diamond nhanh và đúng nhu cầu hơn.</p>
<!--hh-featured-->
<h2>4 loại căn khi chọn căn hộ Newtown Diamond</h2>
<p>Giá dưới đây là giá chỉ từ, đã gồm VAT và phí bảo trì, chưa trừ chiết khấu; giá từng căn thay đổi theo tòa, tầng, hướng nhìn và từng đợt mở bán.</p>
<table>
<tr><th>Loại căn</th><th>Diện tích thông thủy</th><th>Giá chỉ từ (tham khảo)</th><th>Hợp với</th></tr>
<tr><td>1PN</td><td>34,7 – 45,7 m²</td><td>Khoảng 3,50 tỷ</td><td>Người độc thân, cặp đôi, khách mua cho thuê ngắn ngày</td></tr>
<tr><td>1PN+1</td><td>68,1 m²</td><td>Khoảng 5,46 tỷ</td><td>Cặp vợ chồng trẻ cần thêm phòng làm việc hoặc phòng cho con nhỏ</td></tr>
<tr><td>2PN</td><td>73,3 – 94,4 m²</td><td>Khoảng 5,74 tỷ</td><td>Gia đình 3 – 4 người, khách thuê nhóm hoặc gia đình đi du lịch</td></tr>
<tr><td>3PN</td><td>88,1 – 131,5 m²</td><td>Khoảng 7,22 tỷ</td><td>Gia đình nhiều thế hệ, khách mua căn lớn để ở lâu dài</td></tr>
</table>
<p>Giữa hai tòa đang có hàng, mức chỉ từ cũng khác nhau. Tòa The Ruby (đã cất nóc 18/4/2026): 1PN từ khoảng 3,71 tỷ, 2PN bàn giao hoàn thiện từ khoảng 5,74 tỷ, 3PN từ khoảng 7,22 tỷ. Tòa The Diamond: 1PN từ khoảng 3,50 tỷ, 1PN+1 từ khoảng 5,46 tỷ, 2PN từ khoảng 6,53 tỷ, 3PN từ khoảng 9,39 tỷ. Tòa The Sapphire hiện liên hệ để nhận giá.</p>

<h2>Căn 1PN và 1PN+1: vốn vừa, dễ cho thuê</h2>
<p>Căn 1PN là cửa vào thấp nhất khi chọn căn hộ Newtown Diamond, diện tích từ khoảng 34,7 m². Với khu vực ven biển gần Sheraton Grand Đà Nẵng và sân golf BRG, nhóm khách du lịch cặp đôi, khách công tác thường cần căn gọn, đủ bếp, đủ ban công. Đây là lý do căn 1PN hay được khách mua cho thuê hỏi trước khi chọn căn hộ Newtown Diamond.</p>
<p>Căn 1PN+1 rộng khoảng 68,1 m², có thêm một phòng đa năng. Phòng này có thể làm phòng làm việc, phòng cho con nhỏ hoặc phòng ngủ phụ cho khách. Nếu anh chị làm việc từ xa hoặc dự định sinh con trong vài năm tới, chọn căn hộ Newtown Diamond loại 1PN+1 giúp khỏi phải đổi căn sớm.</p>

<h2>Căn 2PN Newtown Diamond: lựa chọn cân bằng</h2>
<p>Căn 2PN rộng khoảng 73,3 – 94,4 m², phù hợp gia đình 3 – 4 người. Layout minh họa của chủ đầu tư cho thấy phòng khách và bàn ăn liền một khối, nối ra ban công; hai phòng ngủ tách hai phía, căn có hai phòng vệ sinh, bếp đặt giữa căn.</p>
<!--hh-img:img/newtown/newtown-diamond-da-nang-phong-khach-can-2pn.jpg|Chọn căn hộ Newtown Diamond: phòng khách căn 2PN nhìn ra biển qua cửa kính lớn (phối cảnh minh họa)-->
<p>Với người vừa ở vừa cho thuê, chọn căn hộ Newtown Diamond loại 2PN thường dễ xoay hơn: gia đình tự ở vào mùa thấp điểm, cho khách gia đình hoặc nhóm bạn thuê vào mùa du lịch. Tòa The Ruby có căn 2PN bàn giao hoàn thiện, gồm thiết bị vệ sinh Toto/American Standard hoặc tương đương, mặt lavabo đá, tủ bếp An Cường hoặc tương đương.</p>

<h2>Căn 3PN: không gian lớn và ưu đãi riêng</h2>
<p>Căn 3PN rộng khoảng 88,1 – 131,5 m². Nếu chọn căn hộ Newtown Diamond cho gia đình có ông bà ở cùng hoặc có hai con, đây là loại nên xem trước. Layout căn 3PN minh họa có ba phòng ngủ xếp cùng một phía, cửa kính lớn, phòng khách – bàn ăn – bếp nằm chung không gian mở, ban công dài.</p>
<!--hh-img:img/newtown/newtown-diamond-da-nang-layout-can-3pn.jpg|Chọn căn hộ Newtown Diamond: layout căn 3 phòng ngủ (minh họa bố trí nội thất)-->
<p>Theo chính sách áp dụng từ 28/10 đến 31/12/2026, căn 3PN thuộc quỹ chủ đầu tư tòa The Diamond có quà hoàn thiện không gian sống 380 triệu trừ vào giá; căn có giá từ 8 tỷ được quyền dùng 1 chỗ đỗ ô tô, miễn phí gửi xe 5 năm. Chính sách thay đổi theo từng đợt, anh chị nên hỏi lại trước khi đặt cọc.</p>

<h2>Bàn giao, pháp lý và tiện ích dùng chung</h2>
<p>Tùy căn, dự án bàn giao thô hoặc hoàn thiện. Bản thô có khóa điện tử, cửa gỗ chống cháy, cửa nhôm kính hộp, lan can kính cường lực, đầu chờ điện nước và internet. Khi chọn căn hộ Newtown Diamond, anh chị nên hỏi rõ căn mình nhắm là thô hay hoàn thiện, vì chi phí làm nội thất sau đó chênh nhau đáng kể.</p>
<p>Về pháp lý, loại căn nào cũng như nhau nên không phải yếu tố quyết định khi chọn căn hộ Newtown Diamond: căn hộ có sổ hồng sở hữu lâu dài cho người Việt Nam; người nước ngoài chỉ mua trực tiếp từ chủ đầu tư trong hạn mức được phép. Mọi loại căn dùng chung tiện ích tổ hợp: hai hồ bơi vô cực tầng 6, gym, spa, Sky Bar, vườn trên mái, khu vui chơi trẻ em và 6 tầng trung tâm thương mại khối đế. Tổng quan 3 tòa xem ở bài <a href="/newtown-diamond-3-toa-va-newtown-legend/">Newtown Diamond: 3 tòa căn hộ và Newtown Legend</a>.</p>
<p>Theo <a href="https://vnexpress.net/newtown-diamond-cat-noc-toa-can-ho-dau-tien-5065074.html" target="_blank" rel="noopener">VnExpress</a>, trục Trường Sa nơi dự án tọa lạc nối Đà Nẵng với Hội An và được định hướng tích hợp với mạng lưới giao thông đô thị tương lai, trong đó có tuyến MRT.</p>
<p class="src">Nguồn: VnExpress – Newtown Diamond cất nóc tòa căn hộ đầu tiên; dữ liệu loại căn, giá chỉ từ, chính sách: tài liệu bán hàng dự án 12/2026.</p>

<h2>Nhận định của Hoàng Hiệp khi chọn căn</h2>
<p>Câu khách hỏi Hiệp nhiều nhất ở dự án này là với khoảng 5,5 – 6 tỷ nên lấy 1PN+1 tòa The Diamond hay 2PN hoàn thiện tòa The Ruby. Hai mức chỉ từ chỉ cách nhau khoảng 280 triệu. Nếu ưu tiên nhận nhà sớm và không muốn tự làm nội thất, 2PN The Ruby hợp lý hơn; nếu chờ được tòa The Diamond đang xây và thích tự hoàn thiện theo ý mình, 1PN+1 vẫn đáng cân nhắc.</p>
<p>Với khách mua cho thuê, Hiệp khuyên so mặt bằng giá thuê căn ven biển trước khi chọn căn hộ Newtown Diamond, tham khảo bài <a href="/thue-can-ho-bien-my-khe-gia-theo-du-an/">thuê căn hộ biển Mỹ Khê: giá theo dự án</a>. Nếu dùng vốn vay, đọc thêm <a href="/vay-mua-can-ho-da-nang-2026-lai-suat/">vay mua căn hộ Đà Nẵng 2026</a> để tính dòng tiền trả nợ.</p>
<p>Mặt bằng từng tòa, giá và chính sách mới nhất xem tại trang <a href="/du-an/newtown-diamond-da-nang/">Newtown Diamond Đà Nẵng</a>, hoặc trang riêng <a href="/du-an/newtown-the-ruby/">tòa The Ruby</a> và <a href="/du-an/newtown-the-diamond/">tòa The Diamond</a>. Anh chị cần hỗ trợ chọn căn hộ Newtown Diamond theo ngân sách, gọi hoặc nhắn Zalo <strong>Hoàng Hiệp – 0904 567 009</strong> để nhận giá từng căn và layout chi tiết.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Chọn căn hộ Newtown Diamond: so sánh 4 loại căn 2026',
			'desc'      => 'Chọn căn hộ Newtown Diamond ở Ngũ Hành Sơn, Đà Nẵng: so sánh 1PN, 1PN+1, 2PN, 3PN theo diện tích, giá chỉ từ, nhu cầu ở và cho thuê trước khi xuống tiền.',
			'points'    => array(
				'Chọn căn hộ Newtown Diamond trong 4 loại 1PN, 1PN+1, 2PN, 3PN, diện tích thông thủy khoảng 34,7 – 131,5 m²',
				'Giá chỉ từ khoảng 3,50 tỷ (gồm VAT, phí bảo trì, chưa trừ chiết khấu)',
				'Căn 2PN tòa The Ruby có loại bàn giao hoàn thiện; căn 3PN có ưu đãi riêng đến 31/12/2026',
			),
			'faq'       => array(
				array( 'Chọn căn hộ Newtown Diamond loại nào để cho thuê?', 'Căn 1PN hợp khách cặp đôi, khách công tác; căn 2PN hợp khách gia đình, nhóm bạn đi du lịch và linh hoạt hơn khi vừa ở vừa cho thuê.' ),
				array( 'Chọn căn hộ Newtown Diamond với vốn thấp nhất cần bao nhiêu?', 'Căn 1PN chỉ từ khoảng 3,50 tỷ (tham khảo 12/2026, gồm VAT và phí bảo trì, chưa trừ chiết khấu).' ),
				array( 'Newtown Diamond có sổ hồng không?', 'Căn hộ có sổ hồng sở hữu lâu dài cho người Việt Nam; người nước ngoài mua trực tiếp từ chủ đầu tư trong hạn mức được phép.' ),
			),
		),
		'sources'  => array( 'https://vnexpress.net/newtown-diamond-cat-noc-toa-can-ho-dau-tien-5065074.html' ),
	);
	/* ---------------- Nhà phố The Rio Sun Ponte: loại căn, mặt tiền, cách khai thác kinh doanh. NHÁP chờ anh Hiệp trả lời "đăng". ---------------- */
	$posts[] = array(
		'slug'     => 'nha-pho-the-rio-sun-ponte',
		'title'    => 'Nhà phố The Rio Sun Ponte: 41 căn 6,5 tầng mặt tiền 7,5 m bên sông Hàn, nên ở, kinh doanh hay chọn biệt thự?',
		'excerpt'  => 'Nhà phố The Rio Sun Ponte cạnh cầu Rồng: 41 căn 6,5 tầng, diện tích 135 – 245,8 m², mặt tiền khoảng 7,5 m. So sánh với biệt thự The Rio, cách khai thác tầng trệt và các câu cần hỏi trước khi chọn căn.',
		'keyword'  => 'nhà phố The Rio Sun Ponte',
		'keywords_extra' => array( 'biệt thự The Rio Sun Ponte', 'phân khu The Rio', 'nhà phố ven sông Hàn', 'nhà phố cạnh cầu Rồng' ),
		'project'  => 'the-rio-sun-ponte',
		'schedule' => '2026-12-25 11:30', // anh Hiệp duyệt đăng 23/12/2026
		'category' => 'Tin dự án',
		'tags'     => array( 'Sun Ponte Residence', 'Sun Group', 'Sông Hàn', 'Sơn Trà', 'Shophouse' ),
		'image'    => 'plugin:img/sun-ponte/sun-ponte-nha-pho-the-rio.jpg',
		'image_alt' => 'Nhà phố The Rio Sun Ponte cạnh tòa tháp căn hộ, mặt đường Trần Hưng Đạo (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p><strong>Nhà phố The Rio Sun Ponte</strong> là dòng sản phẩm thấp tầng hiếm hoi còn lại ngay bờ Đông sông Hàn, sát chân cầu Rồng. Theo dữ liệu dự án, phân khu The Rio có 41 nhà phố cao 6,5 tầng, diện tích 135 – 245,8 m², cùng các căn biệt thự đơn lập, song lập 180 – 369,3 m², do Aedas thiết kế và ra mắt tháng 7/2025.</p>
<p>Bài này tập trung vào câu khách hỏi nhiều nhất: nhà phố The Rio Sun Ponte hợp với ai, khai thác tầng trệt ra sao, và khi nào nên chọn biệt thự thay vì nhà phố. Hiệp chỉ dùng số liệu chủ đầu tư và báo chí đã công bố; giá từng căn anh chị liên hệ để nhận theo đợt.</p>
<!--hh-featured-->
<h2>Nhà phố The Rio Sun Ponte nằm ở đâu?</h2>
<p>The Rio là phân khu thấp tầng của tổ hợp <a href="/du-an/sun-ponte-residence/">Sun Ponte Residence</a>, nằm trên trục Trần Hưng Đạo, Sơn Trà, một mặt nhìn ra sông Hàn. Theo <a href="https://vietnambiz.vn/sun-group-ra-mat-phan-khu-thap-tang-cao-cap-the-rio-can-ke-cau-rong-da-nang-20257411933324.htm" target="_blank" rel="noopener">VietnamBiz</a>, phân khu nằm giữa cầu Rồng và cầu Trần Thị Lý, từ dự án đi bộ chưa đầy 5 phút là tới cầu Rồng.</p>
<p>Vị trí này cho nhà phố The Rio Sun Ponte hai mặt giá trị: phía sông là cảnh quan và không khí thoáng, phía đường Trần Hưng Đạo là dòng xe, dòng khách qua lại. Từ đây đi biển Mỹ Khê khoảng 5 phút, sân bay quốc tế Đà Nẵng khoảng 15 phút, bán đảo Sơn Trà và chùa Linh Ứng khoảng 20 phút (thời gian tham khảo theo trang dự án).</p>
<table>
<tr><th>Hạng mục</th><th>Nhà phố The Rio Sun Ponte</th></tr>
<tr><td>Chủ đầu tư</td><td>Tập đoàn Sun Group (Sun Property)</td></tr>
<tr><td>Thiết kế</td><td>Aedas</td></tr>
<tr><td>Số lượng</td><td>41 nhà phố (theo dữ liệu dự án)</td></tr>
<tr><td>Chiều cao</td><td>6,5 tầng</td></tr>
<tr><td>Diện tích</td><td>135 – 245,8 m²</td></tr>
<tr><td>Mặt tiền</td><td>Khoảng 7,5 m, vỉa hè rộng (theo VietnamBiz)</td></tr>
<tr><td>Pháp lý</td><td>Sở hữu lâu dài</td></tr>
<tr><td>Tình trạng</td><td>Đang mở bán; ảnh flycam 11/2026 cho thấy dãy nhà phố, biệt thự ven sông đang hoàn thiện</td></tr>
</table>
<!--hh-img:img/sun-ponte/sun-ponte-nhin-tu-cau-rong.jpg|Nhà phố The Rio Sun Ponte và tòa tháp căn hộ nhìn từ cầu Rồng, phía xa là cầu Trần Thị Lý (phối cảnh chủ đầu tư)-->

<h2>Thiết kế và công năng nhà phố The Rio</h2>
<p>Aedas lấy cảm hứng kiến trúc Hội An đương đại cho cả phân khu: mái ngói dốc, ban công nhiều cây xanh, mặt đứng sáng màu. Mỗi nhà phố The Rio Sun Ponte có mặt tiền khoảng 7,5 m, đủ rộng để tầng trệt mở thành một mặt bằng kinh doanh liền mạch, trong khi các tầng trên dành cho gia đình ở.</p>
<p>Theo các bài báo lúc ra mắt, tầng trệt nhà phố được định hướng làm showroom, cà phê sân vườn, nhà hàng, studio nghệ thuật hoặc văn phòng cho thuê. Cách chia này hợp với chủ nhà muốn "ở trên, kinh doanh dưới" mà không phải tách hai tài sản ở hai nơi.</p>
<p>Với 6,5 tầng, nhà phố The Rio Sun Ponte có nhiều sàn hơn hẳn một căn hộ trên tháp. Chủ nhà có thể giữ tầng trệt kinh doanh, một hai tầng làm văn phòng, phần còn lại ở. Khi xem bản vẽ, anh chị nên hỏi kỹ vị trí thang máy, lối đi riêng lên tầng ở và chỗ để xe, vì đây là ba điểm quyết định có tách được khách kinh doanh với sinh hoạt gia đình hay không.</p>

<h2>Nhà phố The Rio Sun Ponte hay biệt thự The Rio?</h2>
<p>Phân khu The Rio có hai dòng chính. Hiệp tóm tắt khác biệt theo số liệu đã công bố để anh chị dễ so:</p>
<table>
<tr><th>Tiêu chí</th><th>Nhà phố The Rio</th><th>Biệt thự The Rio</th></tr>
<tr><td>Loại</td><td>Nhà phố liền kề</td><td>Đơn lập, song lập</td></tr>
<tr><td>Diện tích</td><td>135 – 245,8 m²</td><td>180 – 369,3 m²</td></tr>
<tr><td>Chiều cao</td><td>6,5 tầng</td><td>3,5 tầng</td></tr>
<tr><td>Mặt tiền</td><td>Khoảng 7,5 m</td><td>Lên tới khoảng 15 m</td></tr>
<tr><td>Hợp với</td><td>Ở kết hợp kinh doanh tầng trệt, văn phòng</td><td>Ở rộng rãi, boutique hotel, homestay, spa, phòng khám</td></tr>
</table>
<p>Nói gọn: nhà phố The Rio Sun Ponte mạnh về số sàn và mặt tiền thương mại, biệt thự mạnh về đất rộng, ít tầng, riêng tư hơn. Khách hỏi Hiệp nên chọn loại nào, câu đầu tiên Hiệp hỏi lại là anh chị định tự kinh doanh hay cho thuê nguyên căn, vì hai cách khai thác này dẫn tới hai lựa chọn khác nhau.</p>
<p>Về số lượng, dữ liệu dự án ghi 41 nhà phố và 16 biệt thự, còn bài báo lúc ra mắt nêu tổng 55 sản phẩm. Con số có thể thay đổi theo đợt công bố, nên anh chị cần hỏi số căn còn trống tại thời điểm xem nhà.</p>

<h2>Khai thác cho thuê, kinh doanh nhà phố ven sông Hàn</h2>
<p>Lợi thế của nhà phố The Rio Sun Ponte là nguồn khách có sẵn: cư dân tòa tháp căn hộ ngay bên cạnh, khu đô thị Euro Village kề bên và khách du lịch đổ về khu vực cầu Rồng mỗi tối cuối tuần. Ngay trong tổ hợp, tầng 1 – 2 tòa tháp cũng có dãy <a href="/shophouse-khoi-de-sun-ponte/">shophouse khối đế Sun Ponte</a>, tạo thành một trục thương mại liền nhau.</p>
<p>Khi tính phương án cho thuê, anh chị nên tách hai phần: mặt bằng tầng trệt cho thuê kinh doanh và các tầng trên cho thuê văn phòng hoặc ở dài hạn. Giá thuê căn hộ cùng tổ hợp có thể tham khảo ở bài <a href="/thue-can-ho-sun-ponte-residence/">thuê căn hộ Sun Ponte Residence</a> để hình dung mức khách sẵn sàng trả ở vị trí này.</p>
<p>Hiệp chưa có số liệu doanh thu thực tế của nhà phố The Rio Sun Ponte vì dãy nhà vẫn đang hoàn thiện, nên không đưa tỷ suất cho thuê trong bài. Ai hứa trước một con số lợi nhuận cụ thể, anh chị nên hỏi lại cơ sở tính.</p>

<h2>Nhận định của Hoàng Hiệp: lưu ý khi chọn nhà phố The Rio</h2>
<ul>
<li><strong>Chọn mặt nhìn:</strong> căn sát sông và căn mặt đường Trần Hưng Đạo khác nhau về cảnh quan lẫn lượng khách đi qua; hãy quyết định ưu tiên ở hay ưu tiên kinh doanh trước khi chọn vị trí.</li>
<li><strong>Hỏi quy định kinh doanh:</strong> ngành nghề nào được mở ở tầng trệt, giờ hoạt động, biển hiệu, chỗ dừng đỗ xe cho khách.</li>
<li><strong>Đối chiếu pháp lý:</strong> sản phẩm sở hữu lâu dài; xin bản sao văn bản pháp lý và hợp đồng mẫu để xem kỹ trước khi đặt cọc.</li>
<li><strong>Tiến độ bàn giao:</strong> hỏi thời điểm bàn giao dự kiến và tình trạng hoàn thiện mặt ngoài khi nhận nhà.</li>
</ul>
<p>Nếu anh chị đang cân nhắc thêm các khu khác ở bờ Đông, bài <a href="/bat-dong-san-son-tra-2026/">bất động sản Sơn Trà 2026</a> có bức tranh chung của quận. Với người mua để ở lâu dài mà vẫn muốn có thu nhập từ tầng trệt, nhà phố The Rio Sun Ponte là lựa chọn đáng xem vì quỹ đất ven sông trung tâm gần như không còn bổ sung.</p>

<h2>Xem thông tin và giá nhà phố The Rio Sun Ponte</h2>
<p>Mặt bằng, pháp lý, chính sách và các loại căn được cập nhật tại trang <a href="/du-an/the-rio-sun-ponte/">The Rio – Sun Ponte Residence</a>. Giá nhà phố The Rio Sun Ponte thay đổi theo vị trí, diện tích và từng đợt mở bán, nên Hiệp gửi giá tham khảo theo căn khi anh chị cho biết nhu cầu.</p>
<p>Anh chị muốn nhận giá, mặt bằng, hẹn xem nhà phố The Rio Sun Ponte hoặc biệt thự The Rio, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo) để được tư vấn trực tiếp.</p>
<p class="src">Nguồn: dữ liệu dự án The Rio – Sun Ponte Residence do Hoàng Hiệp tổng hợp; <a href="https://vietnambiz.vn/sun-group-ra-mat-phan-khu-thap-tang-cao-cap-the-rio-can-ke-cau-rong-da-nang-20257411933324.htm" target="_blank" rel="noopener">VietnamBiz</a>, <a href="https://congly.com.vn/the-rio-phan-khu-thap-tang-gioi-han-cua-sun-group-canh-cau-rong-da-nang/" target="_blank" rel="noopener">Báo Công lý</a> (thông tin ra mắt 7/2025). Hình ảnh phối cảnh chủ đầu tư, mang tính tham khảo.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Nhà phố The Rio Sun Ponte: 41 căn 6,5 tầng bên sông Hàn',
			'desc'      => 'Nhà phố The Rio Sun Ponte cạnh cầu Rồng, Sơn Trà, Đà Nẵng: 41 căn 6,5 tầng, mặt tiền 7,5 m. So sánh biệt thự, cách khai thác kinh doanh và lưu ý khi chọn.',
			'points'    => array(
				'Nhà phố The Rio Sun Ponte: 41 căn 6,5 tầng, diện tích 135 – 245,8 m², mặt tiền khoảng 7,5 m',
				'Biệt thự The Rio đơn lập, song lập 180 – 369,3 m², 3,5 tầng',
				'Vị trí giữa cầu Rồng và cầu Trần Thị Lý, mặt đường Trần Hưng Đạo, nhìn sông Hàn',
			),
			'faq'       => array(
				array( 'Nhà phố The Rio Sun Ponte có bao nhiêu căn?', 'Theo dữ liệu dự án, phân khu The Rio có 41 nhà phố 6,5 tầng và 16 biệt thự; số căn còn trống thay đổi theo đợt mở bán.' ),
				array( 'Nhà phố The Rio Sun Ponte rộng bao nhiêu?', 'Diện tích nhà phố The Rio Sun Ponte khoảng 135 – 245,8 m², mặt tiền khoảng 7,5 m theo thông tin công bố.' ),
				array( 'Nhà phố The Rio có kinh doanh được không?', 'Tầng trệt được định hướng làm showroom, cà phê, nhà hàng, văn phòng; các tầng trên để ở. Nên hỏi chủ đầu tư quy định ngành nghề cụ thể.' ),
				array( 'Pháp lý The Rio thế nào?', 'Sản phẩm The Rio thuộc Sun Ponte Residence, hình thức sở hữu lâu dài.' ),
			),
		),
		'sources'  => array(
			'https://vietnambiz.vn/sun-group-ra-mat-phan-khu-thap-tang-cao-cap-the-rio-can-ke-cau-rong-da-nang-20257411933324.htm',
			'https://congly.com.vn/the-rio-phan-khu-thap-tang-gioi-han-cua-sun-group-canh-cau-rong-da-nang/',
		),
	);
	/* ---------------- Vị trí Hoiana Shores Golf Villas: kết nối, sân golf, tiện ích quần thể. NHÁP chờ anh Hiệp trả lời "đăng". ---------------- */
	$posts[] = array(
		'slug'     => 'vi-tri-hoiana-shores-golf-villas',
		'title'    => 'Vị trí Hoiana Shores Golf Villas: bên sân golf 18 hố ven biển Nam Hội An, 15 – 20 phút tới phố cổ',
		'excerpt'  => 'Vị trí Hoiana Shores Golf Villas trong quần thể Hoiana Resort & Golf khoảng 985 ha ở Nam Hội An: sát sân golf Hoiana Shores 18 hố, 15 – 20 phút tới phố cổ Hội An, 45 – 50 phút tới sân bay Đà Nẵng, tiện ích quần thể đã vận hành.',
		'keyword'  => 'vị trí Hoiana Shores Golf Villas',
		'keywords_extra' => array( 'biệt thự sân golf Hoiana', 'sân golf Hoiana Shores', 'Hoiana Resort & Golf', 'biệt thự sân golf Nam Hội An' ),
		'project'  => 'hoiana-shores-golf-villas',
		'schedule' => '2026-12-25 17:30', // anh Hiệp duyệt đăng 23/12/2026
		'category' => 'Tin dự án',
		'tags'     => array( 'Hoiana', 'Biệt thự Hội An', 'Hội An', 'Vị trí' ),
		'image'    => 'plugin:img/hoiana/hoiana-shores-golf-villas-thong-tin.jpg',
		'image_alt' => 'Vị trí Hoiana Shores Golf Villas: 88 biệt thự sân golf 3 – 5 phòng ngủ bên sân golf Hoiana Shores 18 hố',
		'content'  => <<<HTML
<p><strong>Vị trí Hoiana Shores Golf Villas</strong> là điểm khác biệt lớn nhất của dòng biệt thự này: 88 căn biệt thự sân golf nằm ngay bên sân golf Hoiana Shores 18 hố, trong quần thể Hoiana Resort &amp; Golf rộng khoảng 985 ha tại Duy Xuyên (Quảng Nam cũ, nay thuộc TP Đà Nẵng). Từ đây đi phố cổ Hội An khoảng 15 – 20 phút, ra sân bay quốc tế Đà Nẵng khoảng 45 – 50 phút.</p>
<p>Bài này phân tích vị trí Hoiana Shores Golf Villas theo ba lớp: vị trí trong quần thể, kết nối ra bên ngoài và tiện ích đã vận hành xung quanh, để anh chị hình dung rõ căn biệt thự sẽ được sống và khai thác như thế nào.</p>
<!--hh-featured-->
<h2>Vị trí Hoiana Shores Golf Villas trong quần thể Hoiana</h2>
<p>Hoiana Shores Golf Villas là một phân khu của <a href="/du-an/hoiana-resort-golf/">Hoiana Resort &amp; Golf</a>, khu nghỉ dưỡng tích hợp trải dọc bờ biển Nam Hội An. Khác với phân khu biệt thự biển, vị trí Hoiana Shores Golf Villas bám theo sân golf Hoiana Shores, nên tầm nhìn chính của các căn là thảm cỏ, đồi cát và mặt nước của sân.</p>
<p>Theo thông tin dự án, phân khu có 88 biệt thự 3 – 5 phòng ngủ, diện tích đất khoảng 710 – 1.500 m², pháp lý sổ đỏ từng căn, sở hữu lâu dài. Chủ đầu tư là Hoiana (Công ty Phát triển Nam Hội An). Với diện tích đất lớn như vậy, mật độ xây dựng của phân khu thấp, mỗi căn có khoảng vườn rộng.</p>
<table>
<tr><th>Hạng mục</th><th>Thông tin</th></tr>
<tr><td>Vị trí</td><td>Quần thể Hoiana, Duy Xuyên (Quảng Nam cũ), Đà Nẵng</td></tr>
<tr><td>Quy mô quần thể</td><td>Khoảng 985 ha</td></tr>
<tr><td>Số căn</td><td>88 biệt thự sân golf</td></tr>
<tr><td>Phòng ngủ</td><td>3 – 5 phòng ngủ</td></tr>
<tr><td>Diện tích đất</td><td>Khoảng 710 – 1.500 m²</td></tr>
<tr><td>Pháp lý</td><td>Sổ đỏ từng căn, sở hữu lâu dài</td></tr>
</table>
<!--hh-img:img/hoiana/hoiana-quy-hoach-tong-the-nam-hoi-an.jpg|Vị trí Hoiana Shores Golf Villas trong quy hoạch tổng thể khu Nam Hội An: khu sân golf nằm sát dải bờ biển (ảnh quy hoạch tổng thể)-->

<h2>Sân golf Hoiana Shores: lõi của vị trí</h2>
<p>Giá trị vị trí Hoiana Shores Golf Villas gắn chặt với sân golf bên cạnh. Theo <a href="https://tuoitre.vn/hoiana-shores-duoc-chon-dang-cai-giai-golf-nghiep-du-nam-chau-a-thai-binh-duong-100261031082742624.htm" target="_blank" rel="noopener">Tuổi Trẻ</a>, Hoiana Shores Golf Club đi vào hoạt động từ năm 2019, là sân 18 hố dài hơn 7.000 yard theo phong cách links, địa hình cồn cát ven biển, nhìn ra đại dương và Cù Lao Chàm, do kiến trúc sư Robert Trent Jones Jr. thiết kế.</p>
<p>Sân từng được Golf Digest vinh danh "Sân golf tốt nhất Việt Nam" năm 2022, có tên trong danh sách 100 sân golf hàng đầu châu Á của Golf Travel năm 2026. Ngày 29/10/2026, sân được chọn đăng cai Giải vô địch golf nghiệp dư nam châu Á – Thái Bình Dương (AAC) lần thứ 18, diễn ra từ 28 đến 31/10/2027, lần đầu tổ chức tại Việt Nam.</p>
<p>Clubhouse của sân rộng khoảng 6.000 m², kèm nhà hàng Shores Café. Với chủ biệt thự, điều này có nghĩa là sân golf chuẩn thi đấu quốc tế nằm ngay trước cửa, không phải lái xe đi xa mỗi lần ra sân.</p>

<h2>Kết nối từ vị trí Hoiana Shores Golf Villas</h2>
<p>Ra khỏi quần thể, vị trí Hoiana Shores Golf Villas kết nối với các điểm chính trong vùng theo thời gian di chuyển tham khảo như sau:</p>
<table>
<tr><th>Điểm đến</th><th>Thời gian tham khảo</th></tr>
<tr><td>Phố cổ Hội An</td><td>Khoảng 15 – 20 phút</td></tr>
<tr><td>Thánh địa Mỹ Sơn (di sản UNESCO)</td><td>Khoảng 45 phút</td></tr>
<tr><td>Sân bay quốc tế Đà Nẵng</td><td>Khoảng 45 – 50 phút</td></tr>
</table>
<p>Khoảng 15 – 20 phút tới phố cổ là đủ gần để khách nghỉ tại biệt thự đi ăn tối, dạo đèn lồng rồi về trong ngày. Quãng 45 – 50 phút ra sân bay quốc tế Đà Nẵng giúp khách quốc tế, nhất là golfer, đi chuyến bay thẳng rồi về thẳng biệt thự.</p>
<!--hh-img:img/hoiana/hoiana-ket-noi-hang-khong.jpg|Kết nối hàng không từ vị trí Hoiana Shores Golf Villas qua sân bay quốc tế Đà Nẵng tới các thành phố châu Á (bản đồ minh họa)-->
<p>Tuyến đường ven biển Đà Nẵng – Hội An cũng đang được tính chuyện mở rộng, chi tiết trong bài <a href="/mo-rong-duong-ven-bien-da-nang-hoi-an/">mở rộng đường ven biển Đà Nẵng – Hội An</a>. Khi tuyến này hoàn thành, kết nối từ vị trí Hoiana Shores Golf Villas lên trung tâm Đà Nẵng sẽ thuận hơn.</p>

<h2>Tiện ích quanh vị trí Hoiana Shores Golf Villas</h2>
<p>Ưu điểm lớn của vị trí Hoiana Shores Golf Villas là tiện ích quần thể đã hoạt động, không phải chờ hình thành. Theo Tuổi Trẻ, tổ hợp Hoiana có bốn khách sạn, hơn 25 nhà hàng và quầy bar, khu vui chơi trẻ em cùng nhiều hoạt động ngoài trời. Trong quần thể có các khách sạn Hoiana Hotel &amp; Suites, New World Hoiana, Rosewood Hội An.</p>
<ul>
<li>Sân golf Hoiana Shores 18 hố, clubhouse 6.000 m², nhà hàng Shores Café.</li>
<li>Bãi biển, hồ bơi, beach club của quần thể.</li>
<li>Nhà hàng, trung tâm mua sắm, tiện ích thể thao và giải trí.</li>
<li>Trung tâm giải trí (KTV, bowling, bi-a, golf giả lập, khu trẻ em) mở từ 02/2026.</li>
</ul>
<p>Cạnh phân khu sân golf là phân khu <a href="/du-an/hoiana-beach-villas/">Hoiana Beach Villas</a> với 198 biệt thự biển; anh chị muốn so sánh hai dòng có thể đọc thêm bài <a href="/hoiana-beach-villas-biet-thu-bien-7-dong/">Hoiana Beach Villas: 7 dòng biệt thự biển</a>.</p>

<h2>Vị trí Hoiana Shores Golf Villas hợp với ai?</h2>
<p>Hiệp thấy vị trí Hoiana Shores Golf Villas hợp nhất với ba nhóm khách:</p>
<ul>
<li><strong>Người chơi golf thường xuyên:</strong> sân 18 hố chuẩn thi đấu nằm sát nhà, có thể chơi nhiều vòng mỗi chuyến nghỉ.</li>
<li><strong>Gia đình nhiều thế hệ:</strong> căn 4 – 5 phòng ngủ trên đất rộng, đủ chỗ cho ông bà, con cháu nghỉ cùng nhau.</li>
<li><strong>Người mua để cho thuê nghỉ dưỡng:</strong> nhắm nhóm khách golf và khách gia đình ở dài ngày, nhất là dịp có giải đấu như AAC 2027.</li>
</ul>
<p>Ngược lại, nếu anh chị cần ở thường xuyên và đi làm hằng ngày ở trung tâm Đà Nẵng thì quãng 45 – 50 phút là điểm phải cân nhắc. Khi đó có thể tham khảo thêm các dự án khác trên trang <a href="/biet-thu-hoi-an/">biệt thự Hội An</a>.</p>

<h2>Nhận định của Hoàng Hiệp</h2>
<p>Câu khách hỏi Hiệp nhiều nhất về dòng này là "biệt thự sân golf xa biển có thiệt không". Với vị trí Hoiana Shores Golf Villas, thứ người mua trả tiền là tầm nhìn sân golf links ven biển đã có thứ hạng châu Á, cộng với hệ tiện ích quần thể đang chạy thật. Biển vẫn nằm trong quần thể, chỉ là căn không trực diện bờ.</p>
<p>Trước khi chọn căn, anh chị nên hỏi rõ ba điều: căn nhìn ra hố golf nào và có bị che tầm nhìn sau này không; phí quản lý, bảo trì vườn rộng 710 – 1.500 m² mỗi năm; phương án vận hành cho thuê nếu không tự ở quanh năm. Giá bán chỉ mang tính tham khảo theo từng đợt mở bán, xem thêm trên trang <a href="/du-an/hoiana-shores-golf-villas/">Hoiana Shores Golf Villas</a>.</p>
<p>Anh chị cần bản đồ vị trí Hoiana Shores Golf Villas, mặt bằng và chính sách mới nhất, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: <a href="https://tuoitre.vn/hoiana-shores-duoc-chon-dang-cai-giai-golf-nghiep-du-nam-chau-a-thai-binh-duong-100261031082742624.htm" target="_blank" rel="noopener">Tuổi Trẻ (31/10/2026)</a>; thông tin dự án Hoiana Shores Golf Villas, tài liệu chủ đầu tư. Thời gian di chuyển mang tính tham khảo.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Vị trí Hoiana Shores Golf Villas: sân golf 18 hố, 20 phút',
			'desc'      => 'Vị trí Hoiana Shores Golf Villas ở Nam Hội An, Đà Nẵng: sát sân golf 18 hố top châu Á, 15 – 20 phút tới phố cổ. Xem kết nối, tiện ích trước khi mua.',
			'points'    => array(
				'Vị trí Hoiana Shores Golf Villas: 88 biệt thự bên sân golf Hoiana Shores 18 hố, trong quần thể khoảng 985 ha',
				'Khoảng 15 – 20 phút tới phố cổ Hội An, 45 – 50 phút tới sân bay quốc tế Đà Nẵng',
				'Sân golf đăng cai giải nghiệp dư châu Á – Thái Bình Dương AAC 28 – 31/10/2027',
			),
			'faq'       => array(
				array( 'Vị trí Hoiana Shores Golf Villas ở đâu?', 'Trong quần thể Hoiana Resort & Golf, Duy Xuyên (Quảng Nam cũ), nay thuộc TP Đà Nẵng, ngay bên sân golf Hoiana Shores.' ),
				array( 'Từ Hoiana Shores Golf Villas đi phố cổ Hội An bao lâu?', 'Khoảng 15 – 20 phút; ra sân bay quốc tế Đà Nẵng khoảng 45 – 50 phút; tới Thánh địa Mỹ Sơn khoảng 45 phút.' ),
				array( 'Sân golf cạnh Hoiana Shores Golf Villas có gì đặc biệt?', 'Sân links 18 hố dài hơn 7.000 yard do Robert Trent Jones Jr. thiết kế, sẽ đăng cai giải AAC lần thứ 18 vào tháng 10/2027.' ),
				array( 'Hoiana Shores Golf Villas có bao nhiêu căn?', '88 biệt thự 3 – 5 phòng ngủ, đất khoảng 710 – 1.500 m², sổ đỏ từng căn.' ),
			),
		),
		'sources'  => array( 'https://tuoitre.vn/hoiana-shores-duoc-chon-dang-cai-giai-golf-nghiep-du-nam-chau-a-thai-binh-duong-100261031082742624.htm' ),
	);
		/* ---------------- 24/12 12:30 – Giáng sinh Casamia Hội An: bộ ảnh anh Hiệp gửi 24/12/2026 (resort Nhaan, lối đi, biệt thự ven hồ, dãy shophouse). Chờ anh Hiệp trả lời "đăng". */
	$posts[] = array(
		'slug'     => 'giang-sinh-casamia-hoi-an',
		'rev'      => 2, // 24/12: nạp lại sau khi web tải xong ảnh trong bài.
		'title'    => 'Giáng sinh ở Casamia Hội An: đèn lồng, cây thông mây tre và resort Nhaan trang trí Noel',
		'excerpt'  => 'Giáng sinh Casamia Hội An năm nay mang màu riêng: cây thông ghép đèn lồng, nơ nhung đỏ trên lồng tre, lối đi treo đèn mây giữa vườn. Hiệp chia sẻ bộ ảnh thực tế và vài điều về cuộc sống ở khu biệt thự sinh thái Võng Nhi.',
		'keyword'  => 'Giáng sinh Casamia Hội An',
		'keywords_extra' => array( 'Noel Casamia Hội An', 'resort Nhaan Hội An', 'biệt thự Casamia Hội An' ),
		'project'  => 'casamia-hoi-an',
		'schedule' => '2026-12-24 12:30',
		'category' => 'Tin dự án',
		'tags'     => array( 'Casamia', 'Hội An' ),
		'image'    => 'plugin:img/casamia-hoi-an/casamia-hoi-an-resort-nhaan-tapestry-collection-by-hilton.jpg',
		'image_alt' => 'Giáng sinh Casamia Hội An – cổng resort Nhaan thắt nơ đỏ như hộp quà Noel (ảnh thực tế 12/2026)',
		'content'  => <<<HTML
<p><strong>Giáng sinh Casamia Hội An</strong> năm 2026 không có tuyết giả hay cây thông nhựa cao vút. Thay vào đó là cây thông ghép từ đèn lồng đỏ vàng, nơ nhung đỏ thắt trên lồng tre, lối đi treo đèn mây giữa vườn cây xanh. Bộ ảnh dưới đây chụp thực tế tại khu nghỉ dưỡng Nhaan và khu biệt thự Casamia ở Võng Nhi, Cẩm Thanh, cách phố cổ Hội An chừng 5 km.</p>
<p>Hiệp gom lại bộ ảnh, kèm vài thông tin về khu này cho anh chị đang tìm một nơi nghỉ lễ cuối năm, hoặc đang cân nhắc một căn biệt thự sinh thái gần phố cổ.</p>
<!--hh-featured-->

<h2>Giáng sinh Casamia Hội An: Noel theo kiểu làng quê Việt</h2>
<p>Điểm dễ nhận ra nhất của Giáng sinh Casamia Hội An là chất liệu. Ban trang trí dùng mây tre, đèn lồng, quả châu nhung và nơ đỏ, đặt cạnh tường bê tông trần và mảng cây xanh phủ kín ban công. Không khí Giáng sinh Casamia Hội An vì thế ấm nhưng không lòe loẹt, hợp với kiến trúc xanh của khu.</p>
<!--hh-img:img/casamia-hoi-an/giang-sinh-casamia-hoi-an-cay-thong-long-den-sanh.jpg|Giáng sinh Casamia Hội An: cây thông ghép đèn lồng đỏ vàng ở sảnh, phía trước là cụm lồng tre thắt nơ nhung (ảnh thực tế)-->
<p>Trong sảnh, biểu tượng của Giáng sinh Casamia Hội An là cây thông cao nhiều tầng được ghép hoàn toàn bằng đèn lồng đỏ và vàng, mỗi tầng quấn dây xanh và thắt nơ nhung. Phía trước là cụm lồng tre đan, đầu mỗi lồng cài một chiếc nơ đỏ, trên cùng là ngôi sao đèn LED. Đứng ở góc nào trong sảnh cũng chụp được một tấm ảnh đẹp.</p>
<!--hh-img:img/casamia-hoi-an/giang-sinh-casamia-hoi-an-cay-thong-den-long-do-vang.jpg|Cây thông đèn lồng nhìn qua khung cửa – điểm chụp ảnh được khách thích nhất mùa Giáng sinh-->

<h2>Lối đi đèn mây và quầy bar mùa Giáng sinh Casamia Hội An</h2>
<p>Ra ngoài vườn, lối lát đá nhỏ dẫn vào khu phòng được cắm hai hàng cột tre, mỗi cột treo một chiếc đèn mây đan thắt khăn đỏ. Hai bên là hoa ban tím, hoa giấy và thảm cây bụi xanh mướt. Buổi tối khi đèn bật lên, cả lối đi – góc đẹp nhất của Giáng sinh Casamia Hội An – thành một đường hầm ánh vàng.</p>
<!--hh-img:img/casamia-hoi-an/giang-sinh-casamia-hoi-an-loi-di-den-long-den-may.jpg|Lối đi treo đèn mây và khăn đỏ giữa vườn cây, dẫn vào khu phòng (ảnh thực tế)-->
<p>Ở quầy bar, Giáng sinh Casamia Hội An chọn tông trắng kem: nhà bánh gừng, hai cây thông trắng trang trí quả châu, chú người tuyết đội mũ đỏ và dải kim tuyến xanh chạy dọc mặt quầy. Ngoài sân, cây sứ được treo quả châu nhung cam và trái thông khô – chi tiết nhỏ nhưng đủ để nhận ra mùa lễ đã về.</p>
<!--hh-img:img/casamia-hoi-an/giang-sinh-casamia-hoi-an-quay-bar-trang-tri-noel.jpg|Quầy bar trang trí Noel tông trắng kem với nhà bánh gừng, cây thông trắng và người tuyết-->
<!--hh-img:img/casamia-hoi-an/giang-sinh-casamia-hoi-an-qua-chau-trang-tri-cay-xanh.jpg|Quả châu nhung và trái thông treo trên cành sứ, phía sau là mặt tòa nhà phủ cây xanh-->

<h2>Resort Nhaan: khách sạn Tapestry Collection by Hilton đầu tiên tại Việt Nam</h2>
<p>Phần lớn ảnh trang trí trong bài chụp ở Nhaan Resort &amp; Spa Hội An. Theo thông cáo của Hilton, đây là khách sạn đầu tiên tại Việt Nam thuộc thương hiệu Tapestry Collection by Hilton, gồm 174 phòng nằm bên sông nước Võng Nhi. Kiến trúc do KTS Võ Trọng Nghĩa thiết kế theo hướng đưa cây xanh vào công trình: mỗi ban công là một bồn cây, mảng xanh rủ xuống phủ kín mặt tiền.</p>
<!--hh-img:img/casamia-hoi-an/casamia-hoi-an-resort-nhaan-tapestry-collection-by-hilton.jpg|Cổng resort Nhaan Hội An thắt nơ đỏ như hộp quà mùa Giáng sinh, mặt tiền phủ cây xanh-->
<p>Resort cách phố cổ Hội An khoảng 5 km và cách biển Cửa Đại khoảng 750 m, có hồ bơi vô cực, spa trên mái và bốn nhà hàng. Ngày thường, khu này đã là chỗ nghỉ yên tĩnh cho khách muốn tránh đám đông phố cổ; mùa Giáng sinh Casamia Hội An, cổng chính được bọc nơ đỏ như một hộp quà lớn.</p>
<!--hh-img:img/casamia-hoi-an/giang-sinh-casamia-hoi-an-loi-vao-resort-nhaan.jpg|Lối vào resort Nhaan: bãi xe đạp cho khách, vườn cây nhiệt đới và tường cổng thắt nơ Giáng sinh-->

<h2>Biệt thự và shophouse Casamia Hội An quanh resort</h2>
<p>Bước ra khỏi resort là khu ở của <a href="/du-an/casamia-hoi-an/">Casamia Hội An</a>: quần thể biệt thự sinh thái khoảng 15,6 ha với 216 căn gồm shophouse, biệt thự song lập, đơn lập và biệt thự VIP, nằm trong vùng lõi khu dự trữ sinh quyển thế giới Cù Lao Chàm – Hội An. Dự án đã bàn giao, nhiều căn đã có người ở.</p>
<!--hh-img:img/casamia-hoi-an/casamia-hoi-an-biet-thu-ven-ho-loi-di-dao.jpg|Biệt thự Casamia Hội An mái ngói dốc bên hồ, lối đi dạo có ban công ngắm cảnh (ảnh thực tế)-->
<p>Biệt thự mái ngói dốc lấy cảm hứng nhà phố cổ, xếp dọc mặt hồ, có lối đi dạo và ban công nhìn ra nước. Dọc trục đường chính là dãy shophouse ba tầng đã có cửa hàng tiện lợi và nhiều mặt bằng kinh doanh, đủ cho nhu cầu mua sắm hằng ngày của cư dân và khách nghỉ.</p>
<!--hh-img:img/casamia-hoi-an/casamia-hoi-an-day-shophouse-mat-duong.jpg|Dãy shophouse Casamia Hội An mặt đường chính, tầng trệt đã có cửa hàng tiện lợi-->
<p>Cùng chủ đầu tư còn có hai dự án đang mở bán ở Hội An: <a href="/du-an/casamia-balanca-hoi-an/">Casamia Balanca</a> với chuỗi công viên nội khu (xem <a href="/tien-ich-casamia-balanca-5-cong-vien/">tiện ích Casamia Balanca</a>) và <a href="/du-an/casamia-calm-hoi-an/">Casamia Calm</a>. Ai thích không khí ở Casamia Hội An có thể xem hai dự án này nếu muốn mua mới.</p>

<h2>Đón Giáng sinh ở Casamia Hội An: vài gợi ý</h2>
<ul>
<li><strong>Chụp ảnh:</strong> đến dự Giáng sinh Casamia Hội An nên đi buổi sáng khi trời dịu, lối đi đèn mây và vườn hoa ban lên màu đẹp; tối nên quay lại sảnh để chụp cây thông đèn lồng.</li>
<li><strong>Đi lại:</strong> từ phố cổ đi xe khoảng 10 – 15 phút, có thể đạp xe men theo đường làng Cẩm Thanh.</li>
<li><strong>Kết hợp:</strong> buổi chiều ra biển Cửa Đại, tối về phố cổ thả đèn hoa đăng.</li>
</ul>
<!--hh-img:img/casamia-hoi-an/casamia-hoi-an-hoa-ban-tim.jpg|Hoa ban tím nở trong khu Casamia Hội An dịp cuối năm-->
<p>So với Giáng sinh Casamia Hội An, không khí Noel ở Đà Nẵng lại khác hẳn – sôi động, nhiều ánh đèn hơn. Anh chị có thể so sánh với bài <a href="/giang-sinh-gan-sun-saphia-residence/">Giáng sinh gần Sun Saphia Residence</a>.</p>

<h2>Nhận định của Hoàng Hiệp</h2>
<p>Hiệp thích Giáng sinh Casamia Hội An vì nó cho thấy đúng tinh thần của khu: sống chậm, gần thiên nhiên, dùng vật liệu địa phương thay vì đồ trang trí đại trà. Với người mua biệt thự nghỉ dưỡng, một khu đã vận hành thật – có resort thương hiệu quốc tế, có cư dân, có cửa hàng – là điểm cộng lớn so với dự án còn trên giấy.</p>
<p>Anh chị muốn xem biệt thự Casamia Hội An chuyển nhượng, hoặc so sánh với Casamia Balanca và Casamia Calm đang mở bán, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: ảnh thực tế tại Casamia Hội An và resort Nhaan tháng 12/2026; <a href="https://stories.hilton.com/apac/releases/tapestry-collection-by-hilton-debuts-in-vietnam-with-nhaan-resort-spa-hoi-an" target="_blank" rel="noopener">thông cáo Hilton về Nhaan Resort &amp; Spa Hội An</a>; <a href="https://www.euronews.com/2026/08/10/now-open-a-gorgeous-new-resort-overlooking-the-waterways-of-hoi-an" target="_blank" rel="noopener">Euronews (10/8/2026)</a>.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Giáng sinh Casamia Hội An 2026: đèn lồng, resort Nhaan',
			'desc'      => 'Giáng sinh Casamia Hội An 2026: cây thông đèn lồng, lối đi đèn mây ở resort Nhaan, biệt thự ven hồ tại Võng Nhi gần phố cổ. Xem bộ ảnh thực tế.',
			'points'    => array(
				'Giáng sinh Casamia Hội An: cây thông ghép đèn lồng, lồng tre thắt nơ nhung, lối đi treo đèn mây',
				'Resort Nhaan – Tapestry Collection by Hilton đầu tiên tại Việt Nam, 174 phòng, KTS Võ Trọng Nghĩa thiết kế',
				'Casamia Hội An: 15,6 ha, 216 căn biệt thự và shophouse, đã bàn giao, cách phố cổ khoảng 5 km',
			),
			'faq'       => array(
				array( 'Giáng sinh Casamia Hội An trang trí ở đâu đẹp nhất?', 'Sảnh resort Nhaan với cây thông ghép đèn lồng đỏ vàng, lối đi treo đèn mây ngoài vườn và cổng chính thắt nơ đỏ như hộp quà.' ),
				array( 'Casamia Hội An ở đâu?', 'Thôn Võng Nhi, Cẩm Thanh (nay thuộc phường Hội An Đông, TP Đà Nẵng), cách phố cổ khoảng 5 km, gần biển Cửa Đại.' ),
				array( 'Resort Nhaan Hội An thuộc thương hiệu nào?', 'Tapestry Collection by Hilton – khách sạn đầu tiên của thương hiệu này tại Việt Nam, 174 phòng.' ),
				array( 'Có mua được biệt thự Casamia Hội An không?', 'Dự án đã bàn giao, có căn chuyển nhượng. Hai dự án cùng chủ đầu tư đang mở bán là Casamia Balanca và Casamia Calm.' ),
			),
		),
		'sources'  => array( 'https://stories.hilton.com/apac/releases/tapestry-collection-by-hilton-debuts-in-vietnam-with-nhaan-resort-spa-hoi-an', 'https://www.euronews.com/2026/08/10/now-open-a-gorgeous-new-resort-overlooking-the-waterways-of-hoi-an' ),
	);

	/* ---------------- 25/12 17:15 – Shop khối đế S-Light Tower (anh Hiệp duyệt "đăng") ---------------- */
	// Nguồn: mặt bằng tầng 1 S-Light Tower (bộ layout shophouse khối đế CĐT gửi đại lý) và tài liệu đào tạo
	// "Shop khối đế, Penthouse Nam Đà Nẵng" 28/7/2026 của CĐT. Không ghi mã căn, không đăng giá rumor.
	$posts[] = array(
		'slug'     => 'shop-khoi-de-s-light-tower',
		'title'    => 'Shop khối đế S-Light Tower: 38 shop tầng 1 hai tòa SL1, SL2, 42,1 – 107,9 m²',
		'excerpt'  => 'Shop khối đế S-Light Tower tại ngã tư Nguyễn Đình Thi – đường 29/3, Sun NeO City: 38 shop tầng 1 hai tòa SL1, SL2, diện tích thông thủy 42,1 – 107,9 m², 27 shop mặt đường và 11 shop nội khu, ngành hàng gợi ý của chủ đầu tư.',
		'keyword'  => 'shop khối đế S-Light Tower',
		'keywords_extra' => array( 'shophouse S-Light Tower', 'shop tầng 1 S-Light Tower', 'shophouse Sun NeO City' ),
		'project'  => 's-light-tower',
		'schedule' => '2026-12-25 17:15',
		'category' => 'Tin dự án',
		'tags'     => array( 'S-Light Tower', 'Shophouse', 'Sun NeO City' ),
		'image'    => 'plugin:img/s-light-tower/s-light-tower-phoi-canh-ven-song-cau-hoa-xuan.jpg',
		'image_alt' => 'Shop khối đế S-Light Tower – tầng đế hai tòa SL1, SL2 ven sông, cầu Hòa Xuân (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p><strong>Shop khối đế S-Light Tower</strong> là 38 shop ở tầng 1 của hai tòa SL1, SL2 thuộc <a href="/du-an/s-light-tower/">S-Light Tower</a>, nằm ở ngã tư Nguyễn Đình Thi – đường 29/3, khu đô thị Sun NeO City (Hòa Xuân, Đà Nẵng). Mặt bằng tầng 1 của chủ đầu tư ghi diện tích thông thủy từng shop từ 42,1 đến 107,9 m²; mỗi tòa 19 shop bao quanh sảnh căn hộ.</p>
<!--hh-featured-->
<h2>Shop khối đế S-Light Tower nằm ở đâu?</h2>
<p>S-Light Tower gồm hai tòa 22 tầng, gần 800 căn hộ, đường 29/3 chạy giữa hai tòa. Tầng 1 mỗi tòa là dãy shop bao quanh, mặt trước nhìn đường Nguyễn Đình Thi phía sông Hàn, hai bên là đường 29/3 và các tuyến Trưng Lương 15, Trưng Lương 17. Sun Property đưa shop khối đế S-Light vào đợt mở bán penthouse – shophouse khối đế giới hạn cùng Spana Tower và Cora Tower, theo <a href="{$dantri}">Dân trí</a>.</p>
<!--hh-img:img/s-light-tower/shop-khoi-de-s-light-tower-mat-bang-tang-1.jpg|Mặt bằng tầng 1 S-Light Tower: 38 shop khối đế hai tòa SL1, SL2 (bản vẽ chủ đầu tư)-->
<h2>Số shop và diện tích shop khối đế S-Light Tower</h2>
<p>Theo tài liệu đào tạo shop khối đế – penthouse Nam Đà Nẵng của chủ đầu tư (28/7/2026), S-Light Tower có 38 shop:</p>
<table>
<thead><tr><th>Tòa</th><th>Mặt đường Nguyễn Đình Thi và 29/3</th><th>Nội khu</th><th>Tổng</th></tr></thead>
<tbody>
<tr><td>SL1</td><td>14</td><td>5</td><td>19</td></tr>
<tr><td>SL2</td><td>13</td><td>6</td><td>19</td></tr>
<tr><td>Tổng</td><td>27</td><td>11</td><td>38</td></tr>
</tbody>
</table>
<p>Diện tích shop khối đế S-Light Tower theo mặt bằng tầng 1:</p>
<ul>
<li>Tòa SL1: 45,1 – 105,3 m². Nhiều shop nhỏ khoảng 45 – 50 m² ở dãy mặt Nguyễn Đình Thi; dãy mặt đường 29/3 có các shop lớn khoảng 89,8 – 102,7 m².</li>
<li>Tòa SL2: 42,1 – 107,9 m². Dãy mặt đường 29/3 có các shop khoảng 85,4 – 97,1 m²; shop lớn nhất 107,9 m² nằm phía đường Trưng Lương 15.</li>
</ul>
<p>Bản vẽ thể hiện mỗi shop có khu kinh doanh phía trước và khu phòng ở phía sau, hợp mô hình vừa ở vừa kinh doanh. Thông số trong bản vẽ chỉ mang tính tương đối, thông số chính thức theo hợp đồng mua bán.</p>
<!--hh-img:img/s-light-tower/shop-khoi-de-s-light-tower-tang-1-toa-sl1.jpg|Shop khối đế tòa SL1 S-Light Tower – 19 shop tầng 1, mặt đường Nguyễn Đình Thi, 29/3 và Trưng Lương 17 (bản vẽ chủ đầu tư)-->
<!--hh-img:img/s-light-tower/shop-khoi-de-s-light-tower-tang-1-toa-sl2.jpg|Shop khối đế tòa SL2 S-Light Tower – 19 shop tầng 1, mặt đường Nguyễn Đình Thi, 29/3 và Trưng Lương 15 (bản vẽ chủ đầu tư)-->
<h2>Ngành hàng gợi ý cho shop khối đế S-Light Tower</h2>
<p>Tài liệu đào tạo của chủ đầu tư gợi ý nhóm ngành hàng cho shop khối đế các dự án Nam Đà Nẵng:</p>
<ul>
<li>Bán lẻ phục vụ cư dân: siêu thị mini, cửa hàng tiện lợi, thực phẩm sạch, hoa quả nhập khẩu, mẹ &amp; bé, điện máy mini, nội thất, thời trang.</li>
<li>Dịch vụ: ngân hàng, ATM, chuyển phát nhanh, giặt là, dịch vụ vệ sinh, coworking space.</li>
</ul>
<p>Gần 800 căn hộ S-Light và các tòa Spana, Cora xung quanh là nguồn khách ngay dưới chân shop khối đế S-Light Tower. Shop mặt đường 29/3 – trục chính của khu đô thị – hợp ngành cần khách vãng lai; shop nội khu hợp dịch vụ cho cư dân tòa nhà.</p>
<h2>Shop khối đế S-Light Tower so với Spana, Cora</h2>
<table>
<thead><tr><th>Dự án</th><th>Số shop</th><th>Vị trí</th></tr></thead>
<tbody>
<tr><td>S-Light Tower</td><td>38</td><td>Ngã tư Nguyễn Đình Thi – 29/3, phía sông Hàn</td></tr>
<tr><td><a href="/shophouse-khoi-de-spana-tower/">Spana Tower</a></td><td>50</td><td>Mặt đường Nguyễn Phước Lan, chân cầu Hòa Xuân</td></tr>
<tr><td><a href="/shop-khoi-de-cora-tower/">Cora Tower</a></td><td>62</td><td>Giao lộ Nguyễn Phước Lan – 29/3, trung tâm Sun NeO City</td></tr>
</tbody>
</table>
<p>Shop khối đế S-Light Tower ít nhất trong ba dự án, nên mỗi shop chịu ít cạnh tranh cùng tòa hơn. Đổi lại S-Light nhận nhà muộn nhất (căn hộ dự kiến 30/6/2028), nên lượng cư dân về ở cũng đến sau Spana và Cora.</p>
<h2>Câu cần hỏi chủ đầu tư trước khi đặt cọc</h2>
{$hoi}
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Shop khối đế S-Light Tower có lợi thế số lượng giới hạn và vị trí ngã tư nhìn về sông Hàn, nhưng là sản phẩm dài hạn: nên tính 1 – 2 năm sau khi nhận nhà để hai tòa và khu đô thị đông dân. Muốn so với shop khối đế các dự án khác ở Đà Nẵng, xem bài <a href="{$tong}">shop khối đế Đà Nẵng có nên đầu tư</a>; penthouse cùng dự án xem tại <a href="/du-an/penthouse-s-light-tower/">penthouse S-Light Tower</a>, mặt bằng căn hộ xem bài <a href="/mat-bang-s-light-tower-loai-can-dien-tich/">mặt bằng S-Light Tower</a>.</p>
{$cta}
<p class="src">Nguồn: mặt bằng tầng 1 S-Light Tower và tài liệu đào tạo shop khối đế – penthouse Nam Đà Nẵng (28/7/2026) của chủ đầu tư; Dân trí 11/8/2026. Giá và chính sách liên hệ, chính thức theo hợp đồng.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Shop khối đế S-Light Tower: 38 shop, 42 – 108 m²',
			'desc'      => 'Shop khối đế S-Light Tower tại Sun NeO City, Hòa Xuân: 38 shop tầng 1 tòa SL1, SL2, 42,1 – 107,9 m², 27 shop mặt đường. Xem mặt bằng, ngành hàng.',
			'points'    => array(
				'Shop khối đế S-Light Tower: 38 shop tầng 1 hai tòa SL1, SL2 (19 shop mỗi tòa)',
				'Diện tích thông thủy 42,1 – 107,9 m², 27 shop mặt đường Nguyễn Đình Thi và 29/3, 11 shop nội khu',
				'Ngã tư Nguyễn Đình Thi – đường 29/3, phía sông Hàn, Sun NeO City',
				'Ít shop nhất trong ba dự án Spana (50), Cora (62), S-Light (38)',
			),
			'faq'       => array(
				array( 'Shop khối đế S-Light Tower có bao nhiêu shop?', '38 shop ở tầng 1: tòa SL1 19 shop (14 mặt đường, 5 nội khu), tòa SL2 19 shop (13 mặt đường, 6 nội khu).' ),
				array( 'Shop khối đế S-Light Tower rộng bao nhiêu?', 'Diện tích thông thủy theo mặt bằng tầng 1 từ 42,1 đến 107,9 m².' ),
				array( 'Shop khối đế S-Light Tower nằm ở đâu?', 'Tầng 1 hai tòa SL1, SL2 tại ngã tư Nguyễn Đình Thi – đường 29/3, khu đô thị Sun NeO City, Hòa Xuân, Đà Nẵng.' ),
				array( 'Shop khối đế S-Light Tower giá bao nhiêu?', 'Giá theo từng shop và đợt bán, liên hệ Hoàng Hiệp 0904 567 009 để nhận giá và chính sách mới nhất.' ),
			),
		),
		'sources'  => array( $dantri ),
	);
	/* ---------------- 27/12 – loạt bài dự án đang mở bán: fpt-city-da-nang (NHÁP chờ anh Hiệp "đăng") ---------------- */
	/* ---------------- Sống ở FPT City Đà Nẵng: trường học, tiện ích, kết nối, ai hợp (số liệu: data-du-an.php, data-du-an-chi-tiet.php, bài FPT Plaza đã đăng; VnExpress 23/4/2026). NHÁP chờ anh Hiệp trả lời "đăng". ---------------- */
	$posts[] = array(
		'slug'     => 'song-o-fpt-city-da-nang-hop-ai',
		'title'    => 'Sống ở FPT City Đà Nẵng: trường học, tiện ích, kết nối và ai hợp an cư trong khu đô thị 181 ha',
		'excerpt'  => 'Sống ở FPT City Đà Nẵng ra sao: khu đô thị hơn 181 ha bên sông Cổ Cò, hơn 100 ha cây xanh, mặt nước, trường FPT từ mầm non đến đại học, cách biển khoảng 800 m. Chọn căn hộ hay đất nền, ai hợp ở đây.',
		'keyword'  => 'sống ở FPT City Đà Nẵng',
		'keywords_extra' => array( 'khu đô thị FPT City', 'trường FPT Đà Nẵng', 'căn hộ FPT Plaza', 'an cư Ngũ Hành Sơn' ),
		'project'  => 'fpt-city-da-nang',
		'schedule' => '2026-12-28 11:30', // anh Hiệp duyệt "đăng" 27/12/2026.
		'category' => 'Vị trí – tiện ích',
		'tags'     => array( 'FPT City', 'Ngũ Hành Sơn', 'Tiện ích', 'Kinh nghiệm mua nhà' ),
		'image'    => 'plugin:img/fpt-city/fpt-city-quy-hoach-phan-khu-chuc-nang.jpg',
		'image_alt' => 'Sống ở FPT City Đà Nẵng: quy hoạch phân khu chức năng với khu trung tâm, trường học, campus và biệt thự ven sông Cổ Cò (tài liệu chủ đầu tư)',
		'content'  => <<<'HTML'
<p>Sống ở FPT City Đà Nẵng là câu hỏi Hiệp hay nhận từ các gia đình trẻ, giảng viên và kỹ sư đang tìm chỗ an cư phía Nam thành phố. Khu đô thị rộng khoảng 181,6 ha trên đường Võ Chí Công, Ngũ Hành Sơn, có hơn 3 km mặt sông Cổ Cò và hơn 100 ha dành cho công viên, cây xanh, mặt nước.</p>
<p>Bài này không bàn giá từng tòa mà trả lời chuyện ở thật: trường học, tiện ích, đi lại, loại sản phẩm nào đang có, và ai hợp sống ở FPT City Đà Nẵng. Số liệu lấy từ tài liệu chủ đầu tư Công ty CP Đô thị FPT Đà Nẵng và báo chí đã công bố.</p>
<!--hh-featured-->
<h2>Sống ở FPT City Đà Nẵng: bức tranh tổng quan</h2>
<p>FPT City nằm ở phường Hòa Hải (cũ), quận Ngũ Hành Sơn, giáp ranh Quảng Nam (cũ), kết nối các trục Lê Văn Hiến, Trần Đại Nghĩa, Nam Kỳ Khởi Nghĩa và Võ Chí Công. Chủ đầu tư định hướng đây là khu đô thị xanh thông minh, kết hợp nơi ở, nơi học và nơi làm việc trong cùng một khu.</p>
<table>
<tr><th>Hạng mục</th><th>Thông tin (theo chủ đầu tư)</th></tr>
<tr><td>Quy mô</td><td>Khoảng 181,6 ha</td></tr>
<tr><td>Cây xanh, mặt nước</td><td>Hơn 100 ha công viên, kênh đào, hồ nhân tạo</td></tr>
<tr><td>Mặt sông</td><td>Hơn 3 km ven sông Cổ Cò</td></tr>
<tr><td>Loại sản phẩm</td><td>Đất nền, shophouse, căn hộ, biệt thự</td></tr>
<tr><td>Giáo dục</td><td>Hệ thống trường FPT từ mầm non đến đại học</td></tr>
</table>
<p>Điểm khác của sống ở FPT City Đà Nẵng so với nhiều khu đô thị khác là mật độ cây xanh lớn và cộng đồng gắn với giáo dục, công nghệ. Phần lớn cư dân là người làm việc ở FPT, giảng viên, chuyên gia và gia đình có con đi học trong khu.</p>
<!--hh-img:img/fpt-city/fpt-city-quy-hoach-phan-khu-chuc-nang.jpg|Sống ở FPT City Đà Nẵng: các phân khu trung tâm, trường học, campus, khu thể thao, làng ở và biệt thự ven sông (tài liệu chủ đầu tư)-->

<h2>Trường học từ mầm non đến đại học trong khu</h2>
<p>Với gia đình có con nhỏ, lợi thế lớn nhất khi sống ở FPT City Đà Nẵng là trường học nằm ngay trong khu đô thị. Hệ thống trường FPT có đủ cấp từ mầm non, tiểu học, THCS, THPT đến Đại học FPT, nên con có thể học liên tục mà không phải đưa đón vào trung tâm.</p>
<p>Theo <a href="https://vnexpress.net/fpt-mo-rong-quy-mo-dao-tao-tai-da-nang-len-7-000-hoc-sinh-5066277.html" target="_blank" rel="noopener">VnExpress</a>, ngày 23/4/2026 FPT khánh thành tòa Zeta, cơ sở thứ 3 của trường liên cấp FPT tại Đà Nẵng, đặt trong Khu đô thị công nghệ FPT City. Tòa nhà có tổng diện tích sàn hơn 8.472 m² với 106 phòng học và phòng chức năng, nâng quy mô đào tạo của FPT tại Đà Nẵng lên 7.000 học sinh.</p>
<p>Ngoài trường, khu đô thị còn có FPT Complex, nơi làm việc của nhiều kỹ sư công nghệ. Người đi làm ở đây có thể đi bộ hoặc đi xe vài phút từ nhà tới văn phòng, một điểm cộng rõ khi sống ở FPT City Đà Nẵng.</p>

<h2>Tiện ích sống hằng ngày trong FPT City</h2>
<p>Không gian xanh là thứ cư dân dùng nhiều nhất: công viên, quảng trường trung tâm, kênh đào, hồ nhân tạo và đường dạo ven sông Cổ Cò. Buổi chiều, trẻ con chơi ở quảng trường, người lớn đi bộ hoặc chạy bộ ven sông mà không phải ra khỏi khu.</p>
<p>Các tòa căn hộ FPT Plaza có hồ bơi, phòng gym và thương mại khối đế với siêu thị, nhà hàng, cà phê. Dự án mới như FPT Plaza 4 còn có công viên nội khu, hồ bơi tầng thượng và trường mầm non riêng; chi tiết xem bài <a href="/tien-ich-noi-khu-fpt-plaza-4/">tiện ích nội khu FPT Plaza 4</a>.</p>
<!--hh-img:img/fpt-city/fpt-city-anh-thuc-te-can-ho-phong-khach.jpg|Phòng khách và bàn ăn một căn hộ đã hoàn thiện nội thất – không gian thường gặp khi sống ở FPT City Đà Nẵng (ảnh thực tế)-->
<p>Bên ngoài khu đô thị là sân golf The Dunes, Montgomerie Links, các resort ven biển, trường quốc tế và bệnh viện đa khoa. Nhờ vậy, sống ở FPT City Đà Nẵng vẫn có đủ dịch vụ dù cách xa lõi trung tâm Hải Châu.</p>

<h2>Kết nối: biển, sân bay, trung tâm và Hội An</h2>
<p>Theo sơ đồ chủ đầu tư, từ FPT City ra biển Non Nước khoảng 800 m (khoảng 3 phút), tới sân bay quốc tế Đà Nẵng khoảng 10 phút và tới phố cổ Hội An khoảng 20 phút. Khu đô thị nằm trên trục Đà Nẵng – Hội An, nên đi về hai đầu đều thuận.</p>
<table>
<tr><th>Điểm đến</th><th>Thời gian tham khảo</th></tr>
<tr><td>Biển Non Nước</td><td>Khoảng 3 phút (800 m)</td></tr>
<tr><td>Sân bay quốc tế Đà Nẵng</td><td>Khoảng 10 phút</td></tr>
<tr><td>Phố cổ Hội An</td><td>Khoảng 20 phút</td></tr>
</table>
<p>Điểm cần cân nhắc: người làm việc ở Hải Châu hay Sơn Trà sẽ đi xa hơn so với ở trung tâm, nhất là giờ cao điểm. Ai sống ở FPT City Đà Nẵng nhưng làm việc trong khu hoặc ở phía Nam thì gần như không gặp vấn đề này.</p>

<h2>Chọn loại sản phẩm nào khi sống ở FPT City Đà Nẵng?</h2>
<p>Khu đô thị có cả căn hộ, đất nền, shophouse và biệt thự, nên mỗi nhóm khách có lựa chọn khác nhau.</p>
<ul>
<li><strong>Căn hộ FPT Plaza:</strong> <a href="/du-an/fpt-plaza-1/">FPT Plaza 1</a> (15 tầng, 586 căn, bàn giao 3/2022), FPT Plaza 2 (25 tầng, 700 căn, bàn giao 6/2023) và <a href="/du-an/fpt-plaza-3/">FPT Plaza 3</a> (837 căn, bàn giao từ 17/4/2026) đã có người ở. <a href="/du-an/fpt-plaza-4/">FPT Plaza 4</a> (1.395 căn) đang thi công, còn <a href="/du-an/fpt-plaza-5/">FPT Plaza 5</a> sắp mở bán.</li>
<li><strong>Đất nền, nhà phố:</strong> hợp gia đình muốn tự xây nhà theo ý, có sân, có chỗ để ô tô.</li>
<li><strong>Shophouse:</strong> vừa ở vừa kinh doanh, phục vụ cư dân, học sinh, sinh viên trong khu.</li>
<li><strong>Biệt thự:</strong> các phân khu ven sông, ven hồ cho người cần không gian rộng và yên tĩnh.</li>
</ul>
<!--hh-img:img/fpt-city/fpt-city-anh-thuc-te-can-ho-bep.jpg|Khu bếp căn hộ hoàn thiện – lựa chọn căn hộ khi sống ở FPT City Đà Nẵng (ảnh thực tế)-->
<p>Căn hộ là cách vào khu với vốn thấp nhất: giá mở bán FPT Plaza 4 giai đoạn đầu chỉ từ khoảng 2,1 tỷ đồng cho căn 1PN (tham khảo, theo đợt bán 12/2025). Nếu muốn ở thử trước khi mua, anh chị có thể thuê; giá thuê 1PN từ khoảng 6,5 triệu/tháng, xem bài <a href="/thue-can-ho-fpt-plaza-da-nang/">thuê căn hộ FPT Plaza Đà Nẵng</a>.</p>

<h2>Ai hợp sống ở FPT City Đà Nẵng?</h2>
<p>Hiệp chia khách quan tâm thành bốn nhóm, mỗi nhóm có lý do riêng để chọn khu này:</p>
<ul>
<li><strong>Gia đình có con đi học:</strong> trường FPT từ mầm non đến THPT ngay trong khu, công viên rộng cho trẻ chơi.</li>
<li><strong>Người làm việc ở FPT, giảng viên, kỹ sư:</strong> nhà gần nơi làm, ít phải đi xa.</li>
<li><strong>Người lớn tuổi, người thích yên tĩnh:</strong> hơn 100 ha cây xanh, mặt nước, gần biển, ít ồn hơn trung tâm.</li>
<li><strong>Người mua cho thuê:</strong> nhu cầu thuê từ giảng viên, chuyên gia và gia đình học sinh khá ổn định.</li>
</ul>
<p>Ngược lại, ai cần đi lại hằng ngày vào trung tâm Hải Châu, hoặc thích nhịp sống sôi động ven sông Hàn, có thể thấy sống ở FPT City Đà Nẵng hơi xa và yên. Khi đó nên so sánh thêm các khu khác trong bài <a href="/bat-dong-san-ngu-hanh-son-2026/">bất động sản Ngũ Hành Sơn 2026</a>.</p>

<h2>Nhận định của Hoàng Hiệp</h2>
<p>Khách có con chuẩn bị vào lớp 1 thường hỏi Hiệp: ở FPT City thì con học trường nào, đi bao xa. Với tòa Zeta mới khánh thành cùng hệ thống trường liên cấp trong khu, câu trả lời khá gọn: con đi bộ hoặc đi xe vài phút là tới lớp. Đây là lý do lớn nhất khiến nhiều gia đình chọn sống ở FPT City Đà Nẵng thay vì khu trung tâm.</p>
<p>Lưu ý: tiến độ, giá và pháp lý của từng tòa khác nhau. Các tòa đã bàn giao hợp người cần ở ngay; tòa đang thi công hợp người có thời gian chờ. Anh chị nên xem bản đồ phân khu để biết căn hay lô mình chọn gần trường, công viên hay trục đường lớn. Tổng quan khu đô thị có tại trang <a href="/du-an/fpt-city-da-nang/">FPT City Đà Nẵng</a>.</p>
<p class="src">Nguồn: tài liệu chủ đầu tư Công ty CP Đô thị FPT Đà Nẵng (quy hoạch, sơ đồ vị trí); <a href="https://vnexpress.net/fpt-mo-rong-quy-mo-dao-tao-tai-da-nang-len-7-000-hoc-sinh-5066277.html" target="_blank" rel="noopener">VnExpress</a> (23/4/2026). Giá là số tham khảo, có thể thay đổi.</p>
<p>Anh chị đang cân nhắc sống ở FPT City Đà Nẵng và muốn xem căn hộ, lô đất gần trường, gần công viên, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo) để nhận mặt bằng và danh sách căn đang có.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Sống ở FPT City Đà Nẵng: 181 ha xanh, trường FPT, ai hợp?',
			'desc'      => 'Sống ở FPT City Đà Nẵng, Ngũ Hành Sơn: hơn 100 ha cây xanh, trường FPT từ mầm non tới đại học, biển 800 m. Xem tiện ích, kết nối và ai hợp an cư.',
			'points'    => array(
				'Sống ở FPT City Đà Nẵng: khu đô thị khoảng 181,6 ha, hơn 100 ha cây xanh, mặt nước, hơn 3 km ven sông Cổ Cò',
				'Trường FPT từ mầm non đến đại học trong khu; tòa Zeta khánh thành 23/4/2026 nâng quy mô lên 7.000 học sinh',
				'Biển Non Nước khoảng 800 m, sân bay khoảng 10 phút, Hội An khoảng 20 phút (theo chủ đầu tư)',
			),
			'faq'       => array(
				array( 'Sống ở FPT City Đà Nẵng có tiện cho con đi học không?', 'Có. Trong khu có hệ thống trường FPT từ mầm non, tiểu học, THCS, THPT đến Đại học FPT; tòa Zeta khánh thành tháng 4/2026 có 106 phòng học và phòng chức năng.' ),
				array( 'Từ FPT City ra biển và sân bay mất bao lâu?', 'Theo chủ đầu tư, ra biển Non Nước khoảng 800 m (khoảng 3 phút), tới sân bay quốc tế Đà Nẵng khoảng 10 phút, tới phố cổ Hội An khoảng 20 phút.' ),
				array( 'Muốn sống ở FPT City Đà Nẵng nên chọn căn hộ hay đất nền?', 'Căn hộ FPT Plaza hợp vốn thấp, cần ở ngay hoặc cho thuê; đất nền, biệt thự hợp gia đình muốn tự xây nhà, có sân và chỗ để ô tô.' ),
			),
		),
		'sources'  => array(
			'https://vnexpress.net/fpt-mo-rong-quy-mo-dao-tao-tai-da-nang-len-7-000-hoc-sinh-5066277.html',
			'https://fptcity.vn/vi-tri/',
		),
	);

	/* ---------------- 27/12 – loạt bài dự án đang mở bán: grand-marina-da-nang (NHÁP chờ anh Hiệp "đăng") ---------------- */
	/* ---------------- Chọn căn hộ Grand Marina Đà Nẵng: 7 layout 1PN – 3PN, view vịnh hay sông Cu Đê. NHÁP chờ anh Hiệp trả lời "đăng". ---------------- */
	$posts[] = array(
		'slug'     => 'chon-can-ho-grand-marina-da-nang',
		'title'    => 'Chọn căn hộ Grand Marina Đà Nẵng: 1PN, 2PN hay 3PN, view vịnh Đà Nẵng hay sông Cu Đê trên trục Nguyễn Tất Thành',
		'excerpt'  => 'Chọn căn hộ Grand Marina Đà Nẵng thế nào: 7 mặt bằng căn 1PN 41,29 m², 2PN 64,93 – 79,9 m², 3PN 84,07 m² trong tòa 34 tầng trên đường Nguyễn Tất Thành. So sánh diện tích, hướng nhìn vịnh hay sông Cu Đê và nhu cầu ở, cho thuê.',
		'keyword'  => 'chọn căn hộ Grand Marina Đà Nẵng',
		'keywords_extra' => array( 'mặt bằng căn hộ Grand Marina', 'căn 2PN Grand Marina', 'căn hộ view vịnh Đà Nẵng', 'căn hộ Nguyễn Tất Thành' ),
		'project'  => 'grand-marina-da-nang',
		'schedule' => '2026-12-28 17:30', // anh Hiệp duyệt "đăng" 27/12/2026.
		'category' => 'Tin dự án',
		'tags'     => array( 'Liên Chiểu', 'Căn hộ ven biển', 'Mặt bằng căn hộ', 'Kinh nghiệm mua nhà' ),
		'image'    => 'plugin:img/grand-marina-da-nang/grand-marina-da-nang-phoi-canh-toa-thap-va-vinh-da-nang.jpg',
		'image_alt' => 'Chọn căn hộ Grand Marina Đà Nẵng: tòa tháp 34 tầng bên vịnh Đà Nẵng (phối cảnh chủ đầu tư)',
		'content'  => <<<'HTML'
<p>Chọn căn hộ Grand Marina Đà Nẵng nên bắt đầu từ hai câu hỏi: anh chị cần bao nhiêu phòng ngủ, và muốn mở cửa ra là thấy biển vịnh Đà Nẵng hay dòng sông Cu Đê. Tòa căn hộ 34 tầng nổi, 3 tầng hầm của Công ty Cổ phần BNC Land nằm trên đường ven biển Nguyễn Tất Thành, khu dân cư Hòa Hiệp 2 (nay thuộc phường Hải Vân, Liên Chiểu cũ), có 379 căn được Sở Xây dựng xác nhận đủ điều kiện bán.</p>
<p>Bài này đặt 7 mặt bằng căn hộ điển hình cạnh nhau theo diện tích thông thủy, hướng nhìn và nhóm khách phù hợp, để việc chọn căn hộ Grand Marina Đà Nẵng nhanh và đúng nhu cầu hơn. Số liệu lấy từ hồ sơ dự án đã công bố; dự án chưa có bảng giá công khai nên bài không nêu giá.</p>
<!--hh-featured-->
<h2>7 mặt bằng khi chọn căn hộ Grand Marina Đà Nẵng</h2>
<p>Để chọn căn hộ Grand Marina Đà Nẵng đúng hướng, cần hiểu cách bố trí tầng. Mỗi tầng căn hộ điển hình chia hai cánh, hành lang rộng khoảng 1,8 m. Căn phía trước nhìn ra biển Nguyễn Tất Thành, căn phía sau nhìn sông Cu Đê, hai đầu hồi hướng đèo Hải Vân – Nam Ô và phía thành phố.</p>
<table>
<tr><th>Loại căn</th><th>Diện tích thông thủy</th><th>Ghi chú trên mặt bằng</th><th>Hợp với</th></tr>
<tr><td>1PN</td><td>41,29 m²</td><td>Căn gọn, một phòng ngủ</td><td>Người độc thân, cặp đôi, khách mua cho thuê</td></tr>
<tr><td>2PN</td><td>64,93 m²</td><td>View sông Cu Đê</td><td>Gia đình trẻ, ưu tiên yên tĩnh</td></tr>
<tr><td>2PN</td><td>69,48 m²</td><td>Hai phòng ngủ tiêu chuẩn</td><td>Gia đình 3 – 4 người</td></tr>
<tr><td>2PN</td><td>73,1 m²</td><td>View biển</td><td>Gia đình muốn nhìn vịnh, khách thuê du lịch</td></tr>
<tr><td>2PN</td><td>73,8 m²</td><td>View biển</td><td>Gia đình muốn nhìn vịnh, khách thuê du lịch</td></tr>
<tr><td>2PN góc</td><td>79,9 m²</td><td>Căn góc, hai mặt thoáng</td><td>Người cần căn 2PN rộng nhất</td></tr>
<tr><td>3PN</td><td>84,07 m²</td><td>Ba phòng ngủ</td><td>Gia đình nhiều thế hệ, có hai con</td></tr>
</table>
<p>Nhìn vào bảng, căn 2PN có nhiều lựa chọn nhất với 5 mặt bằng từ 64,93 đến 79,9 m², trong khi 1PN và 3PN mỗi loại chỉ có một mặt bằng điển hình. Vì vậy khi chọn căn hộ Grand Marina Đà Nẵng, nhóm 2PN là nơi anh chị có nhiều cách cân đối giữa diện tích và hướng nhìn hơn cả.</p>

<h2>Căn 1PN 41,29 m²: vốn gọn, dễ cho thuê</h2>
<p>Căn 1 phòng ngủ 41,29 m² là loại nhỏ nhất khi chọn căn hộ Grand Marina Đà Nẵng. Mặt bằng cho thấy phòng khách, bếp và phòng ngủ xếp liền nhau, đủ cho một hoặc hai người ở. Khu vực phía Bắc Đà Nẵng đang có cảng Liên Chiểu, Khu công nghệ cao và các vị trí Khu thương mại tự do, nên nhóm khách thuê là kỹ sư, chuyên gia, người đi làm dài hạn có thể quan tâm loại căn này.</p>
<!--hh-img:img/grand-marina-da-nang/grand-marina-da-nang-layout-can-1pn-41-29m2.jpg|Chọn căn hộ Grand Marina Đà Nẵng: mặt bằng căn 1 phòng ngủ 41,29 m² thông thủy-->
<p>Nếu mua để cho thuê, chọn căn hộ Grand Marina Đà Nẵng loại 1PN giúp vốn ban đầu thấp hơn các loại khác. Anh chị nên so mặt bằng giá thuê khu vực trước khi quyết, tham khảo bài <a href="/gia-thue-can-ho-da-nang-moi-thang/">giá thuê căn hộ Đà Nẵng mỗi tháng</a>.</p>

<h2>Căn 2PN Grand Marina: chọn view biển hay view sông</h2>
<p>Đây là nhóm Hiệp thấy khách hỏi nhiều nhất ở dự án, vì cùng hai phòng ngủ nhưng có tới 5 mặt bằng. Căn 73,1 m² và 73,8 m² nằm phía trước, nhìn ra biển vịnh Đà Nẵng; căn 64,93 m² nằm phía sau, nhìn sông Cu Đê; căn góc 79,9 m² rộng nhất nhóm.</p>
<!--hh-img:img/grand-marina-da-nang/grand-marina-da-nang-layout-can-2pn-73-1m2.jpg|Chọn căn hộ Grand Marina Đà Nẵng: mặt bằng căn 2 phòng ngủ 73,1 m² view biển-->
<p>Căn view biển hợp với người muốn nhìn vịnh mỗi sáng và khách mua cho thuê du lịch. Căn view sông Cu Đê thường yên tĩnh hơn, ít gió biển trực diện, hợp gia đình có trẻ nhỏ hoặc người lớn tuổi. Khi chọn căn hộ Grand Marina Đà Nẵng loại 2PN, anh chị nên xem tận nơi hướng nắng chiều và tiếng ồn từ đường Nguyễn Tất Thành ở tầng mình nhắm.</p>
<!--hh-img:img/grand-marina-da-nang/grand-marina-da-nang-layout-can-2pn-64-93m2.jpg|Mặt bằng căn 2 phòng ngủ 64,93 m² nhìn sông Cu Đê, Grand Marina Đà Nẵng-->
<p>Căn góc 79,9 m² có thêm mặt thoáng ở đầu hồi, là phương án đáng xem khi chọn căn hộ Grand Marina Đà Nẵng cho gia đình cần không gian. Theo hồ sơ thiết kế, hai đầu hồi tòa tháp hướng về đèo Hải Vân – Nam Ô và phía thành phố, nên căn góc có góc nhìn rộng hơn căn giữa.</p>

<h2>Căn 3PN 84,07 m² cho gia đình đông người</h2>
<p>Căn 3 phòng ngủ 84,07 m² là loại lớn nhất trong các mặt bằng điển hình. Nếu chọn căn hộ Grand Marina Đà Nẵng cho gia đình có ông bà ở cùng hoặc có hai con, đây là loại nên xem trước. Diện tích chỉ hơn căn 2PN góc khoảng 4 m² nhưng có thêm một phòng ngủ, nên phòng khách và bếp sẽ gọn hơn.</p>
<!--hh-img:img/grand-marina-da-nang/grand-marina-da-nang-layout-can-3pn-84-07m2.jpg|Chọn căn hộ Grand Marina Đà Nẵng: mặt bằng căn 3 phòng ngủ 84,07 m² thông thủy-->
<p>Khi chọn căn hộ Grand Marina Đà Nẵng, gia đình ưu tiên phòng khách rộng có thể cân nhắc căn 2PN góc 79,9 m² thay cho 3PN. Gia đình cần đủ phòng riêng cho mỗi thành viên thì 3PN vẫn là lựa chọn hợp lý hơn.</p>

<h2>Sống trên trục ven vịnh Nguyễn Tất Thành</h2>
<p>Khác với dải biển Mỹ Khê, đoạn Nguyễn Tất Thành chạy dọc vịnh Đà Nẵng ở phía Bắc thành phố nhìn về hướng dãy Hải Vân. Chiều chiều, mặt trời lặn sau rặng núi đổ xuống biển, đây là điểm ngắm hoàng hôn quen thuộc của người Đà Nẵng. Theo cẩm nang <a href="https://danangstay.com.vn/vi/diem-ngam-hoang-hon-da-nang/" target="_blank" rel="noopener">điểm ngắm hoàng hôn Đà Nẵng</a>, vào tháng 11 – 12 mặt trời lặn khoảng 17 giờ 10 – 17 giờ 20; dọc đường có công viên ven biển, gần đó là các quán hải sản khu Xuân Thiều – Nam Ô.</p>
<!--hh-img:img/grand-marina-da-nang/grand-marina-da-nang-phoi-canh-nhin-ra-bien-nguyen-tat-thanh.jpg|Grand Marina Đà Nẵng nhìn ra biển Nguyễn Tất Thành (phối cảnh chủ đầu tư)-->
<p>Trong tòa nhà, tầng 1 có sảnh đón, mini mart, cơ sở giáo dục mầm non và sân vườn; tầng 5 có hồ bơi và khu tắm nắng; 3 tầng hầm để xe. Mọi loại căn dùng chung các tiện ích này, nên khi chọn căn hộ Grand Marina Đà Nẵng, tiện ích không phải yếu tố phân biệt giữa các loại căn.</p>
<p>Về hạ tầng, theo <a href="https://tuoitre.vn/da-nang-nghien-cuu-mo-rong-tuyen-duong-bien-nguyen-tat-thanh-vo-nguyen-giap-20260313110801128.htm" target="_blank" rel="noopener">Tuổi Trẻ</a>, thành phố giao Sở Xây dựng nghiên cứu tổng thể tuyến Nguyễn Tất Thành, xác định lại quy mô, vai trò kết nối, mặt cắt ngang và cảnh quan, gắn với dự án đô thị lấn biển quy mô khoảng 1.500 ha ở vịnh Đà Nẵng. Đây mới là bước nghiên cứu, anh chị nên theo dõi thêm trước khi tính vào kỳ vọng. Tác động của khu thương mại tự do lên căn hộ ven biển có ở bài <a href="/ftz-da-nang-tac-dong-can-ho-ven-bien-2026/">FTZ Đà Nẵng tác động căn hộ ven biển 2026</a>, còn cảng nước sâu gần dự án xem ở bài <a href="/cang-lien-chieu-45268-ty-tau-18000-teu/">cảng Liên Chiểu</a>.</p>
<p class="src">Nguồn: Tuổi Trẻ – Đà Nẵng nghiên cứu mở rộng tuyến đường biển Nguyễn Tất Thành, Võ Nguyên Giáp (13/3/2026); dữ liệu mặt bằng, pháp lý: hồ sơ dự án Grand Marina Da Nang.</p>

<h2>Pháp lý và lưu ý trước khi đặt chỗ</h2>
<p>Pháp lý không phải yếu tố phân biệt khi chọn căn hộ Grand Marina Đà Nẵng vì giống nhau cho mọi loại căn: Sở Xây dựng xác nhận 379 căn đủ điều kiện bán nhà ở hình thành trong tương lai (Công văn 17683/SXD-QLN); quy hoạch tổng mặt bằng duyệt theo Quyết định 151/QĐ-UBND ngày 15/01/2025; ngày 08/7/2026 thành phố ban hành Quyết định 3023/QĐ-UBND phê duyệt giá đất cụ thể. Căn hộ là chung cư thương mại sở hữu lâu dài. Dự án nhận đặt chỗ từ 26/10/2026.</p>
<p>Trước khi chọn căn hộ Grand Marina Đà Nẵng, anh chị nên xin mặt bằng tầng cụ thể, vì các tầng điển hình chia thành hai nhóm bố trí khác nhau (tầng 7, 9, 11… và tầng 8, 10, 12…); tầng 12B là tầng lánh nạn, không bố trí căn hộ.</p>

<h2>Nhận định của Hoàng Hiệp khi chọn căn</h2>
<p>Khi khách nhờ Hiệp so hai căn 2PN 73,1 m² view biển và 64,93 m² view sông, Hiệp thường hỏi lại: anh chị ở hằng ngày hay chủ yếu cho thuê? Chọn căn hộ Grand Marina Đà Nẵng để ở lâu dài, cần yên tĩnh thì phía sông Cu Đê đáng cân nhắc; cho thuê khách du lịch thì căn nhìn vịnh dễ giới thiệu hơn.</p>
<p>Các dự án khác trong khu vực xem tại trang <a href="/khu-vuc/lien-chieu/">dự án Liên Chiểu</a>. Mặt bằng tầng, layout từng loại căn và thông tin pháp lý đầy đủ xem tại trang <a href="/du-an/grand-marina-da-nang/">Grand Marina Da Nang</a>. Anh chị cần hỗ trợ chọn căn hộ Grand Marina Đà Nẵng theo ngân sách, gọi hoặc nhắn Zalo <strong>Hoàng Hiệp – 0904 567 009</strong> để nhận bảng giá từng căn và chính sách bán hàng mới nhất.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Chọn căn hộ Grand Marina Đà Nẵng: 7 layout 1PN – 3PN',
			'desc'      => 'Chọn căn hộ Grand Marina Đà Nẵng trên biển Nguyễn Tất Thành, Liên Chiểu: so 7 layout 1PN – 3PN 41 – 84 m², view vịnh hay sông Cu Đê trước khi đặt chỗ.',
			'points'    => array(
				'Chọn căn hộ Grand Marina Đà Nẵng trong 7 mặt bằng điển hình: 1PN 41,29 m², 2PN 64,93 – 79,9 m², 3PN 84,07 m² thông thủy',
				'Căn phía trước nhìn biển vịnh Đà Nẵng, căn phía sau nhìn sông Cu Đê, đầu hồi hướng Hải Vân – Nam Ô',
				'379 căn được Sở Xây dựng xác nhận đủ điều kiện bán; nhận đặt chỗ từ 26/10/2026',
			),
			'faq'       => array(
				array( 'Chọn căn hộ Grand Marina Đà Nẵng loại nào để cho thuê?', 'Căn 1PN 41,29 m² vốn gọn, hợp khách thuê đi làm dài hạn; căn 2PN view biển 73,1 – 73,8 m² hợp khách gia đình, khách du lịch.' ),
				array( 'Grand Marina Đà Nẵng có căn nào nhìn sông Cu Đê?', 'Có. Căn phía sau tòa tháp nhìn sông Cu Đê, ví dụ mặt bằng căn 2PN 64,93 m² thông thủy.' ),
				array( 'Giá căn hộ Grand Marina Đà Nẵng bao nhiêu?', 'Dự án chưa có bảng giá công khai. Liên hệ Hoàng Hiệp – 0904 567 009 để nhận giá từng căn và chính sách bán hàng.' ),
			),
		),
		'sources'  => array( 'https://tuoitre.vn/da-nang-nghien-cuu-mo-rong-tuyen-duong-bien-nguyen-tat-thanh-vo-nguyen-giap-20260313110801128.htm' ),
	);

	/* ---------------- 27/12 – loạt bài dự án đang mở bán: mia-center-point-da-nang (NHÁP chờ anh Hiệp "đăng") ---------------- */
	/* ---------------- Mặt bằng căn hộ MIA Center Point: căn A, B, C, Dual Key D, duplex E/G (số liệu theo data-mia-center-point-11-2026.php – tài liệu chủ đầu tư, giỏ hàng 1/2026). NHÁP chờ anh Hiệp trả lời "đăng". ---------------- */
	$posts[] = array(
		'slug'     => 'mat-bang-can-ho-mia-center-point',
		'title'    => 'Mặt bằng căn hộ MIA Center Point: căn A, B, C 2PN, Dual Key 97,7 m² và duplex – loại nào hợp anh chị?',
		'excerpt'  => 'Mặt bằng căn hộ MIA Center Point (Hòa Khánh Bắc, Liên Chiểu): căn 2PN A, B, C 63,3 – 67,2 m², căn D Dual Key 97,7 m², duplex E, G tầng 24 – 25. Bố trí từng tầng và loại căn hợp từng nhu cầu.',
		'keyword'  => 'mặt bằng căn hộ MIA Center Point',
		'keywords_extra' => array( 'căn Dual Key MIA Center Point', 'căn duplex MIA Center Point', 'căn 2PN MIA Center Point', 'layout căn hộ Liên Chiểu' ),
		'project'  => 'mia-center-point-da-nang',
		'schedule' => '2026-12-29 11:30', // anh Hiệp duyệt "đăng" 27/12/2026.
		'category' => 'Tin dự án',
		'tags'     => array( 'Mặt bằng căn hộ', 'Liên Chiểu', 'Căn hộ Đà Nẵng', 'Kinh nghiệm mua nhà' ),
		'image'    => 'plugin:img/mia-center-point/mia-center-point-layout-can-d-dual-key-97-7m2.jpg',
		'image_alt' => 'Mặt bằng căn hộ MIA Center Point: layout 3D căn D 3PN Dual Key 97,7 m² (phối cảnh chủ đầu tư)',
		'content'  => <<<'HTML'
<p>Mặt bằng căn hộ MIA Center Point là thứ khách hỏi đầu tiên khi xem tòa 25 tầng ở 61 Ngô Thì Nhậm, phường Hòa Khánh Bắc, Liên Chiểu. Dự án có 335 căn, sở hữu lâu dài, nhưng không phải căn nào cũng giống nhau: có căn 2 phòng ngủ tiêu chuẩn, căn Dual Key tách đôi và căn duplex hai tầng trên đỉnh tòa nhà.</p>
<p>Bài này đi qua từng loại căn theo layout 3D của chủ đầu tư, cách chia căn theo tầng và nhóm khách hợp với mỗi loại. Diện tích và giá lấy từ tài liệu chủ đầu tư và giỏ hàng tháng 1/2026, giá chỉ để tham khảo.</p>
<!--hh-featured-->
<h2>Tổng quan mặt bằng căn hộ MIA Center Point theo tầng</h2>
<p>Tòa nhà cao 89,9 m, gồm 1 tầng hầm và 25 tầng nổi. Từ tầng hầm đến tầng 4 là khối đế: ô tô để ở hầm và tầng 4, xe máy ở tầng 2 – 3; tầng 1 có sảnh đón, khu sinh hoạt cộng đồng, nhà trẻ và sân chơi. Căn hộ bắt đầu từ tầng 5, tức cao từ khoảng 18 m trở lên.</p>
<table>
<tr><th>Tầng</th><th>Số căn mỗi tầng</th><th>Ghi chú</th></tr>
<tr><td>Tầng 5 – 20</td><td>17 căn</td><td>Tầng căn hộ điển hình, chủ yếu căn 2PN</td></tr>
<tr><td>Tầng 21 – 23</td><td>16 căn</td><td>Có căn D Dual Key</td></tr>
<tr><td>Tầng 24 – 25</td><td>15 căn</td><td>Căn duplex, penthouse; hồ bơi ở tầng 25</td></tr>
</table>
<p>Theo chủ đầu tư, khoảng 95% sản phẩm là căn 2PN tiêu chuẩn 63,3 – 67,2 m²; phần còn lại là 8 căn Dual Key 97,7 m² và các căn duplex, penthouse. Điểm chung của mặt bằng căn hộ MIA Center Point là 100% căn có 2 mặt thoáng, từ 2 lô gia trở lên, phòng khách và bếp đều thông ra lô gia.</p>
<table>
<tr><th>Loại căn</th><th>Phòng ngủ</th><th>Diện tích</th><th>Giá tham khảo (giỏ hàng 1/2026)</th></tr>
<tr><td>Căn A (căn góc)</td><td>2PN 2WC</td><td>67,2 m²</td><td>Liên hệ</td></tr>
<tr><td>Căn B</td><td>2PN 2WC</td><td>63,3 m²</td><td>Khoảng 3,02 – 3,36 tỷ</td></tr>
<tr><td>Căn C</td><td>2PN 2WC</td><td>64,9 m²</td><td>Khoảng 3,46 tỷ (tầng 24)</td></tr>
<tr><td>Căn D Dual Key</td><td>3PN</td><td>97,7 m²</td><td>Khoảng 5,04 tỷ (tầng 21 – 22)</td></tr>
<tr><td>Duplex E, G</td><td>3PN</td><td>138 – 138,9 m²</td><td>Khoảng 7,93 tỷ (tầng 24 – 25)</td></tr>
<tr><td>Duplex F, penthouse P</td><td>–</td><td>215,2 – 259,5 m²</td><td>Liên hệ</td></tr>
</table>
<p>Giá đã gồm VAT, chưa gồm 2% phí bảo trì; đơn giá chung khoảng 47,7 – 57,1 triệu/m² thông thủy. Giỏ hàng thay đổi theo thời điểm; bảng trên chỉ tóm tắt mặt bằng căn hộ MIA Center Point theo loại căn để anh chị dễ so sánh.</p>

<h2>Căn A, B, C: ba kiểu 2PN 2WC</h2>
<p>Ba loại căn này chiếm gần trọn mặt bằng căn hộ MIA Center Point, cùng là 2 phòng ngủ 2 WC nhưng khác nhau về diện tích và vị trí trên tầng. Căn A rộng nhất (67,2 m²) và là căn góc; căn B nhỏ nhất (63,3 m²) nên tổng tiền thấp nhất; căn C ở giữa với 64,9 m².</p>
<!--hh-img:img/mia-center-point/mia-center-point-layout-can-a-67-2m2.jpg|Mặt bằng căn hộ MIA Center Point: layout 3D căn A góc 2PN 2WC 67,2 m² (chủ đầu tư)-->
<p>Căn A hợp gia đình 3 – 4 người muốn thêm chút không gian và thích căn góc. Căn B là mức vào cửa của dự án, giá tham khảo chỉ từ khoảng 3,02 tỷ, hợp người mua nhà lần đầu, giảng viên, kỹ sư làm việc ở khu Hòa Khánh hoặc nhà đầu tư cho thuê cần tổng vốn thấp.</p>
<!--hh-img:img/mia-center-point/mia-center-point-layout-can-b-63-3m2.jpg|Layout 3D căn B 2PN 2WC 63,3 m² – căn có tổng tiền thấp nhất dự án (chủ đầu tư)-->
<p>Căn C 64,9 m² là lựa chọn ở giữa: rộng hơn căn B khoảng 1,6 m², giá tham khảo khoảng 3,46 tỷ ở tầng 24. Khi so ba căn trên mặt bằng căn hộ MIA Center Point, anh chị nên đặt cạnh nhau hướng lô gia và vị trí trên tầng, vì chênh diện tích chỉ vài mét vuông nhưng view có thể khác nhiều.</p>
<!--hh-img:img/mia-center-point/mia-center-point-layout-can-c-64-9m2.jpg|Layout 3D căn C 2PN 2WC 64,9 m², phòng khách và bếp thông lô gia (chủ đầu tư)-->

<h2>Căn D Dual Key 97,7 m² trong mặt bằng căn hộ MIA Center Point</h2>
<p>Căn D là loại hiếm nhất trong mặt bằng căn hộ MIA Center Point: chỉ 8 căn, rộng 97,7 m², 3 phòng ngủ. Điểm khác là thiết kế Dual Key – một căn lớn có thể tách thành hai căn có cửa riêng, gồm căn chính và căn nhỏ.</p>
<p>Layout 3D cho thấy căn chính có phòng khách, bàn ăn, bếp và các phòng ngủ thông ra lô gia rộng; phần căn nhỏ có phòng ngủ và khu vệ sinh riêng. Cách chia này hợp gia đình nhiều thế hệ muốn ở gần nhưng vẫn riêng tư, hoặc người mua vừa ở vừa cho thuê phần căn nhỏ. Giá tham khảo khoảng 5,04 tỷ ở tầng 21 – 22.</p>
<p>Hiệp hay gợi ý căn D cho khách có bố mẹ lớn tuổi ở cùng: hai cửa riêng nhưng chung một sổ, khi con cái ra ở riêng thì cho thuê căn nhỏ mà không phải sửa lại tường.</p>

<h2>Duplex E và G ở tầng 24 – 25</h2>
<p>Hai tầng trên cùng là phần đặc biệt của mặt bằng căn hộ MIA Center Point. Căn duplex E và G rộng khoảng 138 – 138,9 m², 3 phòng ngủ, trải trên hai tầng nối bằng cầu thang trong căn. Giá tham khảo căn duplex 138,9 m² khoảng 7,93 tỷ.</p>
<!--hh-img:img/mia-center-point/mia-center-point-layout-duplex-e-tang-duoi.jpg|Mặt bằng căn hộ MIA Center Point: tầng dưới căn duplex E với phòng khách, bếp, phòng ngủ và cầu thang (chủ đầu tư)-->
<p>Theo layout 3D, tầng dưới căn duplex E bố trí phòng khách, bếp – bàn ăn, một phòng ngủ có phòng tắm và cầu thang lên tầng trên. Tầng trên dành cho các phòng ngủ còn lại, tách hẳn khu sinh hoạt chung với khu nghỉ ngơi. Căn duplex G có cách chia tương tự, khác hình dáng mặt bằng.</p>
<!--hh-img:img/mia-center-point/mia-center-point-layout-duplex-g-tang-tren.jpg|Layout 3D tầng trên căn duplex G MIA Center Point (chủ đầu tư)-->
<p>Trong mặt bằng căn hộ MIA Center Point, duplex hợp gia đình đông người, người muốn ở tầng cao gần hồ bơi tầng 25, hoặc người tìm căn có trần thoáng và nhiều phòng mà không phải mua nhà phố. Duplex F và penthouse P lớn hơn (215,2 – 259,5 m²), giá cần liên hệ.</p>

<h2>Chọn loại căn nào trong mặt bằng căn hộ MIA Center Point?</h2>
<ul>
<li><strong>Vốn khoảng 3 tỷ, mua để ở hoặc cho thuê:</strong> căn B 63,3 m² hoặc căn C 64,9 m².</li>
<li><strong>Gia đình 4 người, thích căn góc:</strong> căn A 67,2 m².</li>
<li><strong>Nhà nhiều thế hệ hoặc vừa ở vừa cho thuê:</strong> căn D Dual Key 97,7 m².</li>
<li><strong>Gia đình đông người, thích tầng cao:</strong> duplex E, G tầng 24 – 25.</li>
</ul>
<p>Dù chọn loại nào, anh chị nên xem mặt bằng căn hộ MIA Center Point cùng mặt bằng tầng để biết căn nằm ở góc nào, nhìn ra núi hay vịnh Đà Nẵng, và cách bao xa thang máy. Tòa nhà có 6 thang máy (4 thang cư dân, 2 thang hàng).</p>

<h2>Pháp lý và tiến độ cần biết trước khi chọn căn</h2>
<p>Trước khi chốt căn trên mặt bằng căn hộ MIA Center Point, anh chị nên nắm vài điểm pháp lý. Dự án có giấy phép xây dựng số 11/GPXD ngày 12/6/2024 của Sở Xây dựng Đà Nẵng, Nam A Bank bảo lãnh nghĩa vụ tài chính của chủ đầu tư. Tháng 10/2025, Sở Xây dựng công bố 167 căn đủ điều kiện bán nhà ở hình thành trong tương lai, theo <a href="https://tienphong.vn/cong-bo-bang-danh-sach-10-du-an-du-dieu-kien-ban-nha-o-tai-da-nang-post1786144.html" target="_blank" rel="noopener">báo Tiền Phong</a>.</p>
<p>Tài liệu chủ đầu tư ghi bàn giao dự kiến quý 2/2026; anh chị nên hỏi tình trạng bàn giao thực tế của căn mình chọn và kiểm tra việc giải chấp (nếu có) trước khi ký hợp đồng mua bán. Căn hộ bàn giao nội thất: sàn gỗ, tủ bếp, bếp từ, máy hút mùi, thiết bị vệ sinh, khóa vân tay.</p>
<p>Xem đầy đủ giá, chính sách và thư viện ảnh tại trang <a href="/du-an/mia-center-point-da-nang/">MIA Center Point Đà Nẵng</a>. Muốn so với các dự án khác cùng tầm giá, xem bài <a href="/mat-bang-gia-can-ho-da-nang-11-2026/">mặt bằng giá căn hộ Đà Nẵng 11/2026</a>; còn bức tranh chung của khu vực có ở bài <a href="/bat-dong-san-lien-chieu-cang-lien-chieu/">bất động sản Liên Chiểu</a>.</p>
<p class="src">Nguồn: tài liệu chủ đầu tư Công ty CP Đầu tư MIA (brochure, layout 3D, mặt bằng tầng, giỏ hàng 1/2026); <a href="https://tienphong.vn/cong-bo-bang-danh-sach-10-du-an-du-dieu-kien-ban-nha-o-tai-da-nang-post1786144.html" target="_blank" rel="noopener">Tiền Phong</a>. Giá là số tham khảo, có thể thay đổi.</p>
<p>Anh chị cần bản mặt bằng căn hộ MIA Center Point từng tầng, giỏ hàng còn lại và chính sách mới nhất, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Mặt bằng căn hộ MIA Center Point: 2PN, Dual Key 97,7 m²',
			'desc'      => 'Mặt bằng căn hộ MIA Center Point ở Liên Chiểu, Đà Nẵng: căn 2PN A, B, C, Dual Key 97,7 m², duplex E, G. Xem loại căn nào hợp nhu cầu, giá tham khảo.',
			'points'    => array(
				'Mặt bằng căn hộ MIA Center Point: 335 căn, khoảng 95% là căn 2PN A, B, C 63,3 – 67,2 m²',
				'8 căn D Dual Key 97,7 m² tách được hai căn; duplex E, G 138 – 138,9 m² ở tầng 24 – 25',
				'Giá tham khảo chỉ từ khoảng 3,02 tỷ (giỏ hàng 1/2026, gồm VAT, chưa gồm 2% phí bảo trì)',
			),
			'faq'       => array(
				array( 'Mặt bằng căn hộ MIA Center Point có những loại căn nào?', 'Gồm căn 2PN 2WC A (67,2 m²), B (63,3 m²), C (64,9 m²), căn D 3PN Dual Key 97,7 m², duplex E, G 138 – 138,9 m² và duplex F, penthouse P 215,2 – 259,5 m².' ),
				array( 'Căn Dual Key MIA Center Point là gì?', 'Căn D 97,7 m² có thể tách thành hai căn có cửa riêng (căn chính và căn nhỏ); dự án có 8 căn loại này, giá tham khảo khoảng 5,04 tỷ.' ),
				array( 'Mỗi tầng MIA Center Point có bao nhiêu căn?', 'Theo mặt bằng căn hộ MIA Center Point, tầng 5 – 20 có 17 căn/tầng, tầng 21 – 23 có 16 căn/tầng, tầng 24 – 25 có 15 căn/tầng.' ),
			),
		),
		'sources'  => array(
			'https://tienphong.vn/cong-bo-bang-danh-sach-10-du-an-du-dieu-kien-ban-nha-o-tai-da-nang-post1786144.html',
		),
	);

	/* ---------------- 27/12 – loạt bài dự án đang mở bán: dat-nen-dam-sen-sun-riverpolis (NHÁP chờ anh Hiệp "đăng") ---------------- */
	/* ---------------- Dự kiến 29/12/2026 17:30 – Công viên Đầm Sen Sun Riverpolis (NHÁP, chờ anh Hiệp trả lời "đăng") ---------------- */
	// Nguồn: dữ liệu dự án (data-sun-group-da-nang.php, data-dam-sen-anh.php – mặt bằng, tiện ích CĐT anh Hiệp gửi 13/10/2026);
	// VnExpress (công viên ven sông 50 ha, ba dòng sông). Không ghi mã lô, không nêu đơn vị phân phối.
	$posts[] = array(
		'slug'     => 'cong-vien-dam-sen-sun-riverpolis',
		'title'    => 'Công viên Đầm Sen Sun Riverpolis: sống cạnh đường chạy bộ ven sông, đọc mặt bằng block trước khi chọn lô',
		'excerpt'  => 'Công viên Đầm Sen Sun Riverpolis (Hòa Quý, Đà Nẵng): đường chạy bộ, sân tập, đường dạo ven sông đã hoàn thiện; cách đọc mặt bằng các block 100 – 150 m² và những điều nên kiểm tra trước khi mua đất nền cạnh công viên.',
		'keyword'  => 'công viên Đầm Sen Sun Riverpolis',
		'keywords_extra' => array( 'đất nền cạnh công viên Đầm Sen', 'đường chạy bộ ven sông Sun Riverpolis', 'mặt bằng block Đầm Sen' ),
		'project'  => 'dat-nen-dam-sen-sun-riverpolis',
		'schedule' => '2026-12-29 17:30', // anh Hiệp duyệt "đăng" 27/12/2026.
		'category' => 'Vị trí – tiện ích',
		'tags'     => array( 'Sun Riverpolis', 'Đất nền', 'Hòa Quý' ),
		'image'    => 'plugin:img/dam-sen/dam-sen-duong-chay-bo-ven-cong-vien.jpg',
		'image_alt' => 'Công viên Đầm Sen Sun Riverpolis – đường chạy bộ cạnh công viên, hàng dừa (ảnh chủ đầu tư)',
		'content'  => <<<'HTML'
<p>Công viên Đầm Sen Sun Riverpolis là dải công viên, đường dạo và đường chạy bộ ven sông bao quanh phân khu <a href="/du-an/dat-nen-dam-sen-sun-riverpolis/">đất nền Đầm Sen</a> ở phường Hòa Quý (cũ), Ngũ Hành Sơn, Đà Nẵng. Bài này không bàn giá hay pháp lý mà trả lời câu khác: sống cạnh công viên ở đây thực tế ra sao, đọc mặt bằng block thế nào để biết lô mình gần công viên đến đâu, và cần kiểm tra gì trước khi xuống tiền.</p>
<!--hh-featured-->
<h2>Công viên Đầm Sen Sun Riverpolis gồm những gì?</h2>
<p>Đầm Sen là một phân khu của khu đô thị <a href="/du-an/sun-riverpolis/">Sun Riverpolis</a> do Sun Group phát triển ở Nam Hòa Xuân. Theo <a href="https://vnexpress.net/sun-riverpolis-khu-do-thi-ven-song-tai-da-nang-4504158.html" target="_blank" rel="noopener">VnExpress</a>, khu đô thị được bao quanh bởi sông Hàn, sông Đô Tỏa và sông Cổ Cò, cách biển chưa đầy 2 km, và có hệ thống công viên ven sông quy mô 50 ha chia thành nhiều công viên chủ đề.</p>
<p>Theo danh mục tiện ích nội khu của chủ đầu tư, quanh công viên Đầm Sen Sun Riverpolis có:</p>
<ul>
<li>Công viên ven sông, công viên bến du thuyền, công viên nghệ thuật, công viên cảnh quan và công viên Cổ Cò.</li>
<li>Đồi ánh sáng, đồi hoa, đồi biển tên.</li>
<li>Đường dạo bộ, đường chạy bộ, sân tập thể dục ngoài trời.</li>
<li>Sân bóng đá 11 người, sân bóng đá mini, nhà hàng ven sông và hồ sinh thái.</li>
<li>Khu phát triển giáo dục với trường mầm non, tiểu học, cấp 2, THPT theo quy hoạch.</li>
</ul>
<p>Phần trường học vẫn là quy hoạch; phần đường nội khu, đường dạo và công viên ven sông thì ảnh chủ đầu tư cho thấy đã làm xong. Anh chị nên phân biệt hai nhóm này khi nghe giới thiệu.</p>

<h2>Đường chạy bộ và đường dạo ven sông</h2>
<p>Điểm khiến nhiều gia đình để ý đến công viên Đầm Sen Sun Riverpolis là tuyến đường chạy bộ chạy dọc công viên, hai bên trồng dừa, nối với đường dạo sát mép sông. Buổi sáng và chiều mát, đây là chỗ chạy bộ, đạp xe, dắt trẻ con đi dạo mà không phải ra tận bờ biển.</p>
<!--hh-img:img/dam-sen/dam-sen-duong-chay-bo-ven-cong-vien.jpg|Đường chạy bộ công viên Đầm Sen Sun Riverpolis, hai bên hàng dừa (ảnh chủ đầu tư)-->
<p>Đường dạo ven sông lát gạch, hai bên bồn cây bụi, chạy sát mép nước nên đứng tập buổi sáng nhìn được cả bờ sông bên kia. Xen giữa là đường dạo bộ dưới hàng cây xanh, hợp người lớn tuổi đi bộ buổi chiều.</p>
<!--hh-img:img/dam-sen/dam-sen-duong-dao-ven-song.jpg|Đường dạo ven sông thuộc công viên Đầm Sen Sun Riverpolis-->
<!--hh-img:img/dam-sen/dam-sen-duong-dao-bo-cay-xanh.jpg|Đường dạo bộ giữa hàng cây xanh khu Đầm Sen-->

<h2>Sân tập, giàn hoa và chỗ cho trẻ con</h2>
<p>Dọc sông, công viên Đầm Sen Sun Riverpolis có sân tập thể dục ngoài trời với máy tập đơn giản, hợp người lớn tuổi tập buổi sáng. Trong công viên cảnh quan có giàn hoa và ghế nghỉ, đủ chỗ để gia đình ngồi chơi cuối tuần. Hai sân bóng (11 người và mini) theo danh mục tiện ích là điểm hẹn của thanh niên và các đội bóng phong trào.</p>
<!--hh-img:img/dam-sen/dam-sen-san-tap-the-duc-ven-song.jpg|Sân tập thể dục ngoài trời ven sông khu Đầm Sen-->
<!--hh-img:img/dam-sen/dam-sen-cong-vien-gian-hoa.jpg|Giàn hoa, ghế nghỉ trong công viên cảnh quan Đầm Sen-->
<p>Khác với công viên trong khu đô thị đã đông dân, công viên Đầm Sen Sun Riverpolis hiện còn vắng. Với người mua để ở, đó là lợi thế yên tĩnh; với người mua để kinh doanh, cần tính thời gian chờ cư dân về ở.</p>

<h2>Đọc mặt bằng block: lô nào gần công viên Đầm Sen Sun Riverpolis?</h2>
<p>Mặt bằng các block mở bán quanh công viên Đầm Sen Sun Riverpolis của chủ đầu tư chia quỹ đất nền theo diện tích. Nhìn bản vẽ, anh chị nên dò theo ba lớp:</p>
<ol>
<li><strong>Diện tích phân khu:</strong> phân khu 100 m² chiếm nhiều block nhất (169 lô theo bảng quỹ lô); phân khu 125 m² có 101 lô, nằm dọc đường Nguyễn Phước Lan; phân khu 150 m² chỉ có 9 lô, nằm gần sân bóng.</li>
<li><strong>Mặt đường:</strong> lô mặt tiền Nguyễn Phước Lan, Minh Mạng khoảng 200 m²; lô nội khu nằm trên đường 7,5 m.</li>
<li><strong>Mép công viên và mép sông:</strong> các dãy biệt thự ven sông Đô Tỏa nằm trên các tuyến Đầm Sen, Đông Khoa, Thượng Đức; cầu Đông Khoa nối sang bờ Tây.</li>
</ol>
<!--hh-img:img/dam-sen/dam-sen-mat-bang-block-mo-ban.jpg|Mặt bằng các block mở bán công viên Đầm Sen Sun Riverpolis: phân khu 100 m², 125 m², 150 m² (bản vẽ chủ đầu tư)-->
<p>Bản vẽ chỉ mang tính minh họa. Vị trí, kích thước từng lô chính thức theo hồ sơ và hợp đồng của chủ đầu tư, nên anh chị cần đối chiếu số lô trên hợp đồng với bản đồ phân lô được duyệt chứ không chỉ nhìn ảnh phối cảnh.</p>

<h2>Sống cạnh công viên Đầm Sen Sun Riverpolis: được gì, đánh đổi gì</h2>
<p><strong>Được:</strong> không gian xanh ngay trước nhà, chỗ tập thể dục miễn phí, không khí mát nhờ mặt nước của ba dòng sông, và tầm nhìn ít bị che vì phía công viên không xây nhà cao.</p>
<p><strong>Đánh đổi:</strong> lô sát công viên có người qua lại nhiều hơn, nhất là chiều tối và cuối tuần; lô gần sân bóng có tiếng ồn giờ đá bóng. Gió sông mùa mưa bão cũng mạnh hơn lô nằm sâu trong khu.</p>
<p>Khi khách nhờ Hiệp xem lô quanh công viên Đầm Sen Sun Riverpolis, câu Hiệp hỏi lại đầu tiên là cả nhà có hay đi bộ buổi tối không. Gia đình có ông bà và trẻ nhỏ thường chọn lô cách công viên một dãy: vẫn đi bộ vài phút là tới đường chạy bộ, nhưng trước cửa yên hơn. Người làm kinh doanh nhỏ lại thích lô nhìn thẳng ra công viên vì có khách đi dạo.</p>

<h2>Kiểm tra gì trước khi mua đất nền cạnh công viên?</h2>
<ul>
<li><strong>Quy hoạch phần công viên:</strong> hỏi rõ đoạn công viên Đầm Sen Sun Riverpolis trước lô đã hoàn thiện hay còn trên bản vẽ, có hạng mục nào (nhà hàng, bến thuyền) sẽ xây ngay trước mặt không.</li>
<li><strong>Chỉ giới xây dựng:</strong> lô góc, lô giáp công viên có thể có khoảng lùi khác lô thường. Xem quy định xây dựng của phân khu trước khi vẽ nhà.</li>
<li><strong>Cao độ nền và thoát nước:</strong> lô ven sông nên xem cao độ thiết kế so với đường dạo, đặc biệt mùa mưa.</li>
<li><strong>Pháp lý:</strong> đọc thêm bài <a href="/dat-nen-dam-sen-sun-riverpolis-gia-phap-ly/">pháp lý đất nền Đầm Sen</a> để biết cần xem giấy tờ gì.</li>
</ul>
<p>Muốn hiểu bức tranh lớn của cả khu, anh chị xem bài <a href="/sun-riverpolis-khu-do-thi-ven-song-hoa-quy/">khu đô thị Sun Riverpolis ven sông Hòa Quý</a>; dự án đảo <a href="/du-an/sunneva-island/">Sunneva Island</a> nằm ngay bờ đối diện các dãy biệt thự ven sông.</p>

<h2>Nhận định của Hoàng Hiệp</h2>
<p>Công viên Đầm Sen Sun Riverpolis là phần hạ tầng đã có hình hài thật, không còn là phối cảnh, và đó là lý do nên đi xem tận nơi trước khi chọn lô. Quỹ lô có khoảng 900 lô 100 – 150 m², giá tham khảo khi mở bán chỉ từ khoảng 4,8 tỷ/lô; giá từng lô thay đổi theo vị trí so với công viên, hướng và đợt bán. Lô đang chào xem thêm tại <a href="/mua-ban/dat-nen/">mua bán đất nền Đà Nẵng</a>.</p>
<p>Anh chị muốn đi xem công viên Đầm Sen Sun Riverpolis và nhận danh sách lô còn trống, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: mặt bằng các block mở bán và danh mục tiện ích khu Đầm Sen của chủ đầu tư; <a href="https://vnexpress.net/sun-riverpolis-khu-do-thi-ven-song-tai-da-nang-4504158.html" target="_blank" rel="noopener">VnExpress – Sun Riverpolis, khu đô thị ven sông tại Đà Nẵng</a>; <a href="https://dantri.com.vn/kinh-doanh/sun-riverpolis-khu-do-thi-ven-song-co-vi-tri-dac-dia-o-da-nang-20220907113809563.htm" target="_blank" rel="noopener">Dân trí</a>. Giá tham khảo, chính thức theo chính sách từng đợt bán.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Công viên Đầm Sen Sun Riverpolis: sống ven sông 2026',
			'desc'      => 'Công viên Đầm Sen Sun Riverpolis ở Hòa Quý, Đà Nẵng: đường chạy bộ, sân tập ven sông, cách đọc mặt bằng block 100 – 150 m². Xem ảnh trước khi chọn lô.',
			'points'    => array(
				'Công viên Đầm Sen Sun Riverpolis: đường chạy bộ hàng dừa, đường dạo ven sông, sân tập, giàn hoa đã hoàn thiện',
				'Mặt bằng block: phân khu 100 m² (169 lô), 125 m² dọc Nguyễn Phước Lan (101 lô), 150 m² gần sân bóng (9 lô)',
				'Trường học trong khu vẫn theo quy hoạch; kiểm tra công viên trước lô, chỉ giới, cao độ nền trước khi mua',
			),
			'faq'       => array(
				array( 'Công viên Đầm Sen Sun Riverpolis có những tiện ích gì?', 'Công viên Đầm Sen Sun Riverpolis có đường chạy bộ, đường dạo ven sông, sân tập thể dục ngoài trời, giàn hoa, sân bóng 11 người và mini; xa hơn có công viên bến du thuyền, công viên nghệ thuật và hồ sinh thái.' ),
				array( 'Lô đất nào gần công viên Đầm Sen nhất?', 'Theo mặt bằng chủ đầu tư, các dãy biệt thự ven sông Đô Tỏa và các lô giáp mép công viên gần nhất; phân khu 150 m² nằm gần sân bóng. Vị trí chính thức theo bản đồ phân lô và hợp đồng.' ),
				array( 'Đất nền Đầm Sen giá bao nhiêu?', 'Giá tham khảo khi mở bán chỉ từ khoảng 4,8 tỷ/lô 100 m², thay đổi theo vị trí, hướng và đợt bán. Liên hệ Hoàng Hiệp 0904 567 009 để nhận danh sách lô.' ),
			),
		),
		'sources'  => array( 'https://vnexpress.net/sun-riverpolis-khu-do-thi-ven-song-tai-da-nang-4504158.html', 'https://dantri.com.vn/kinh-doanh/sun-riverpolis-khu-do-thi-ven-song-co-vi-tri-dac-dia-o-da-nang-20220907113809563.htm' ),
	);

	/* ---------------- 27/12 – loạt bài dự án đang mở bán: futa-kim-an-da-nang (NHÁP chờ anh Hiệp "đăng") ---------------- */
	/* ---------------- Dự kiến 30/12/2026 11:30 – FUTA Kim An gần biển Mỹ Khê (vị trí Võ Văn Kiệt, An Thượng, cầu Rồng, cho thuê). Chờ anh Hiệp trả lời "đăng". */
	// Số liệu dự án theo data-futa-kim-an.php (Tạp chí Công Thương, Phước Thành). Không ghi giá, không mã căn.
	$posts[] = array(
		'slug'     => 'futa-kim-an-gan-bien-my-khe',
		'title'    => 'FUTA Kim An gần biển Mỹ Khê: sống trên trục Võ Văn Kiệt, giữa bãi biển và cầu Rồng',
		'excerpt'  => 'FUTA Kim An gần biển Mỹ Khê khoảng 300 m, mặt tiền Võ Văn Kiệt, phường An Hải: quanh dự án có gì – bãi biển, phố du lịch An Thượng, cầu Rồng, sông Hàn – và vị trí này hợp mua ở hay mua cho thuê.',
		'keyword'  => 'FUTA Kim An gần biển Mỹ Khê',
		'keywords_extra' => array( 'vị trí FUTA Kim An', 'H&A Residence Võ Văn Kiệt', 'căn hộ gần biển Mỹ Khê' ),
		'project'  => 'futa-kim-an-da-nang',
		'schedule' => '2026-12-30 11:30', // anh Hiệp duyệt "đăng" 27/12/2026.
		'category' => 'Vị trí – tiện ích',
		'tags'     => array( 'Căn hộ ven biển', 'Sơn Trà', 'Cho thuê căn hộ' ),
		'image'    => 'plugin:img/futa-kim-an/futa-kim-an-da-nang-phoi-canh-vo-van-kiet-bien-my-khe.jpg',
		'image_alt' => 'FUTA Kim An gần biển Mỹ Khê – tòa tháp 25 tầng trên đường Võ Văn Kiệt, phía sau là biển và bán đảo Sơn Trà (phối cảnh chủ đầu tư)',
		'content'  => <<<'HTML'
<p><strong>FUTA Kim An gần biển Mỹ Khê</strong> là lợi thế được khách hỏi nhiều nhất về dự án này: tòa tháp 25 tầng nằm ở lô 05 – A19 đường Võ Văn Kiệt, phường An Hải, cách biển khoảng 300 m theo thông tin dự án. Trục đường này nối cầu Rồng với bãi biển, nên từ căn hộ có thể ra biển buổi sáng và qua sông Hàn vào trung tâm Hải Châu chỉ trong vài phút.</p>
<p>Bài này đi lần lượt từng điểm quanh FUTA Kim An gần biển Mỹ Khê – bãi biển, khu phố An Thượng, cầu Rồng – và nhìn vị trí từ góc độ người mua để ở lẫn người mua cho thuê. Số liệu lấy từ thông tin dự án và báo chí; giá bán chưa có công bố chính thức.</p>
<!--hh-featured-->

<h2>FUTA Kim An gần biển Mỹ Khê: vị trí trên trục Võ Văn Kiệt</h2>
<p>Dự án có tên H&amp;A Residence, do Công ty CP Đầu tư Bất động sản H&amp;A làm chủ đầu tư, FUTA Land phát triển và Công ty CP Xây dựng Phước Thành thi công. Khu đất khoảng 1.200 m², tổng diện tích sàn khoảng 17.000 m², gồm 25 tầng nổi và 2 tầng hầm. Dự án khởi công ngày 06/09/2025.</p>
<p>Điểm đáng chú ý của FUTA Kim An gần biển Mỹ Khê là mặt tiền Võ Văn Kiệt – đoạn đường nối cầu Rồng với bãi biển, thuộc phường An Hải (trước là quận Sơn Trà). Khu đất nhỏ nên dự án chỉ có một tòa tháp, khoảng 133 căn hộ từ 1 đến 3 phòng ngủ (theo thông tin bán hàng).</p>
<!--hh-img:img/da-nang/bien-my-khe-vo-nguyen-giap-toan-canh-tren-cao.jpg|FUTA Kim An gần biển Mỹ Khê: bãi biển Mỹ Khê và dải cao tầng ven đường Võ Nguyên Giáp nhìn từ trên cao (ảnh minh họa khu vực)-->

<h2>Ra biển Mỹ Khê khoảng 300 m</h2>
<p>Theo thông tin dự án, quãng đường từ FUTA Kim An gần biển Mỹ Khê ra bãi tắm khoảng 300 m. Với người ở, khoảng cách này đủ để đi bộ ra biển tắm sáng hay dạo chiều mà không cần lấy xe. Với khách du lịch, "đi bộ ra biển được không" thường là câu hỏi đầu tiên khi tìm chỗ ở.</p>
<p>Bãi biển Mỹ Khê cũng đang được thành phố tính chuyện khai thác thêm về đêm. <a href="https://tuoitre.vn/mbland-da-nang-de-xuat-lam-to-hop-kinh-te-dem-5000-ti-dong-mo-loi-tu-an-thuong-ra-bien-my-khe-100261019184042721.htm" target="_blank" rel="noopener">Tuổi Trẻ (19/10/2026)</a> đưa tin một doanh nghiệp đề xuất tổ hợp kinh tế đêm khoảng 5.000 tỉ đồng tại khu đất 268 Võ Nguyên Giáp, đối diện biển Mỹ Khê và phố du lịch An Thượng, kèm tuyến đường mở lối từ An Thượng ra biển. Đề xuất đang được lãnh đạo thành phố xem xét. Nếu được triển khai, cư dân FUTA Kim An gần biển Mỹ Khê có thêm một lựa chọn vui chơi buổi tối trên cùng dải biển.</p>

<h2>Phố An Thượng: quán ăn, cà phê và khách quốc tế</h2>
<p>Phía sau dải khách sạn trên đường Võ Nguyên Giáp là khu phố An Thượng – những con đường bàn cờ dày quán cà phê, tiệm bánh, spa và nhà hàng đủ nền ẩm thực. Trong bài <a href="https://danangstay.com.vn/vi/o-dau-khi-den-da-nang-so-sanh-cac-khu-vuc-vi/" target="_blank" rel="noopener">so sánh các khu vực lưu trú ở Đà Nẵng</a>, DanangStay xếp cụm Mỹ Khê – An Thượng là lựa chọn hợp nhất cho người lần đầu tới thành phố, vì biển, chỗ ăn và chỗ uống đều trong tầm đi bộ.</p>
<p>Cư dân FUTA Kim An gần biển Mỹ Khê vì thế có sẵn một khu dịch vụ du lịch sôi động cùng dải biển, không phải chờ tiện ích xung quanh hình thành. Đây cũng là nguồn khách thuê tiềm năng: người nước ngoài ở dài ngày thường tìm căn hộ gần biển và gần các quán quen ở An Thượng.</p>

<h2>Cầu Rồng và sông Hàn chỉ vài phút</h2>
<p>Đầu kia của trục Võ Văn Kiệt là cầu Rồng. Theo thông tin dự án, từ FUTA Kim An gần biển Mỹ Khê qua cầu Rồng vào trung tâm Hải Châu chỉ mất vài phút. Bờ tây sông Hàn có phố đi bộ Bạch Đằng, chợ Hàn và các tuyến du thuyền đêm – những điểm hầu như khách du lịch nào cũng ghé.</p>
<!--hh-img:img/da-nang/song-han-du-thuyen-cau-rong-ve-dem.jpg|Du thuyền trên sông Hàn và cầu Rồng về đêm – đầu kia trục Võ Văn Kiệt (ảnh minh họa khu vực)-->
<p>Dịp cuối năm, khu vực này càng đông. Theo kế hoạch Lễ hội Chào năm mới Đà Nẵng 2027 được <a href="https://tuoitre.vn/cau-rong-da-nang-se-phun-lua-thoi-khac-don-nam-moi-2027-100261111113510925.htm" target="_blank" rel="noopener">Tuổi Trẻ</a> đưa tin, chuỗi hoạt động kéo dài từ 30/12/2026 đến 3/1/2027; đúng 0h ngày 1/1/2027 cầu Rồng phun lửa, phun nước, còn phố đi bộ Bạch Đằng là địa điểm chính. Ở FUTA Kim An gần biển Mỹ Khê, những dịp lễ hội như vậy chỉ cách vài phút di chuyển.</p>

<h2>Tiềm năng cho thuê của FUTA Kim An gần biển Mỹ Khê</h2>
<p>Căn hộ cho thuê ở Đà Nẵng thường được khách cân nhắc qua ba yếu tố: gần biển, gần trung tâm và dễ đi lại. FUTA Kim An gần biển Mỹ Khê có cả ba nhờ nằm giữa bãi biển và cầu Rồng. Căn 1 phòng ngủ hợp khách du lịch ngắn ngày và người đi làm độc thân; căn 2 – 3 phòng ngủ hợp gia đình hoặc nhóm khách thuê theo tháng.</p>
<p>Quy mô khoảng 133 căn của FUTA Kim An gần biển Mỹ Khê cũng là điểm cần tính. Ít căn thì ít cạnh tranh cho thuê trong cùng tòa, thang máy và tiện ích đỡ quá tải mùa cao điểm. Đổi lại, phí quản lý và quy định cho thuê ngắn ngày cần hỏi kỹ khi dự án hoàn thiện. Giá thuê tham khảo các dự án ven biển, anh chị xem bài <a href="/thue-can-ho-bien-my-khe-gia-theo-du-an/">thuê căn hộ biển Mỹ Khê theo dự án</a>.</p>
<p>Về đơn vị phát triển, FUTA Land từng phát triển FUTA Residence (tòa CT3 và CT7 thuộc <a href="/du-an/times-square-da-nang/">Times Square Đà Nẵng</a>) trên đường Võ Nguyên Giáp, đối diện biển Mỹ Khê. Theo <a href="https://tuoitre.vn/futa-residence-hoan-tat-nghiem-thu-chinh-thuc-ban-giao-can-ho-tai-tam-diem-bien-da-nang-20260514132041285.htm" target="_blank" rel="noopener">Tuổi Trẻ</a>, ngày 12/5/2026 dự án này nhận thông báo kết quả kiểm tra công tác nghiệm thu hoàn thành từ Bộ Xây dựng và bước vào giai đoạn bàn giao; quy mô 560 căn hộ và 15 shophouse khối đế.</p>

<h2>Những điều nên hỏi trước khi đặt chỗ</h2>
<p>Trước khi giữ chỗ ở FUTA Kim An gần biển Mỹ Khê, anh chị nên hỏi rõ năm điều sau:</p>
<ul>
<li><strong>Giá và thanh toán:</strong> chủ đầu tư chưa công bố giá chính thức; chỉ nên xuống tiền khi có chính sách bán hàng bằng văn bản.</li>
<li><strong>Pháp lý mở bán:</strong> hỏi giấy phép xây dựng, điều kiện huy động vốn và mẫu hợp đồng mua bán.</li>
<li><strong>Tầm nhìn từng căn:</strong> dự án cách biển khoảng 300 m, nên căn nào nhìn được biển phải đối chiếu mặt bằng và hướng thực tế.</li>
<li><strong>Thời gian bàn giao:</strong> dự án khởi công 06/09/2025; mốc bàn giao cần ghi rõ trong hợp đồng.</li>
<li><strong>Nội quy cho thuê:</strong> tòa nhà có cho phép cho thuê ngắn ngày hay không, phí dịch vụ tính thế nào.</li>
</ul>

<h2>Nhận định của Hoàng Hiệp</h2>
<p>Câu khách hỏi Hiệp nhiều nhất về dự án này là: cách biển 300 m thì có thấy biển không? Với một tòa 25 tầng, Hiệp nghĩ các tầng cao có lợi thế tầm nhìn, nhưng hướng nhìn từng căn vẫn phải đối chiếu mặt bằng chính thức trước khi chọn. FUTA Kim An gần biển Mỹ Khê hợp người muốn một căn vừa phải, sống được cả nhịp biển lẫn nhịp phố, và có thể cho thuê khi chưa dùng tới.</p>
<p>Thông tin tổng quan dự án xem tại trang <a href="/du-an/futa-kim-an-da-nang/">FUTA Kim An Đà Nẵng</a>; muốn so sánh với các dự án khác dọc bờ biển, xem danh sách <a href="/can-ho-view-bien-da-nang-my-khe/">căn hộ view biển Đà Nẵng</a>.</p>
<p>Anh chị muốn nhận mặt bằng, giá và chính sách FUTA Kim An khi chủ đầu tư công bố, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: thông tin dự án H&amp;A Residence (chủ đầu tư, nhà thầu Phước Thành, Tạp chí Công Thương); Tuổi Trẻ 14/5/2026, 19/10/2026 và 11/11/2026. Giá và chính sách chính thức theo chủ đầu tư.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'FUTA Kim An gần biển Mỹ Khê: cách biển 300 m, 25 tầng',
			'desc'      => 'FUTA Kim An gần biển Mỹ Khê, mặt tiền Võ Văn Kiệt, phường An Hải, Đà Nẵng: cách biển khoảng 300 m, gần An Thượng, cầu Rồng. Xem tiềm năng cho thuê.',
			'points'    => array(
				'FUTA Kim An gần biển Mỹ Khê: mặt tiền Võ Văn Kiệt, phường An Hải, cách biển khoảng 300 m',
				'1 tòa 25 tầng nổi, 2 tầng hầm, khoảng 133 căn hộ 1 – 3 phòng ngủ trên khu đất khoảng 1.200 m²',
				'Gần phố du lịch An Thượng; qua cầu Rồng vào trung tâm Hải Châu chỉ vài phút',
			),
			'faq'       => array(
				array( 'FUTA Kim An gần biển Mỹ Khê bao xa?', 'Theo thông tin dự án, khoảng 300 m tính từ lô 05 – A19 đường Võ Văn Kiệt, phường An Hải ra biển Mỹ Khê.' ),
				array( 'FUTA Kim An có bao nhiêu căn hộ?', 'Khoảng 133 căn từ 1 đến 3 phòng ngủ (theo thông tin bán hàng), trong 1 tòa 25 tầng nổi và 2 tầng hầm.' ),
				array( 'Giá FUTA Kim An bao nhiêu?', 'Chủ đầu tư chưa công bố giá chính thức. Liên hệ Hoàng Hiệp 0904 567 009 để nhận giá và chính sách khi có.' ),
			),
		),
		'sources'  => array(
			'https://tuoitre.vn/futa-residence-hoan-tat-nghiem-thu-chinh-thuc-ban-giao-can-ho-tai-tam-diem-bien-da-nang-20260514132041285.htm',
			'https://tuoitre.vn/mbland-da-nang-de-xuat-lam-to-hop-kinh-te-dem-5000-ti-dong-mo-loi-tu-an-thuong-ra-bien-my-khe-100261019184042721.htm',
			'https://tuoitre.vn/cau-rong-da-nang-se-phun-lua-thoi-khac-don-nam-moi-2027-100261111113510925.htm',
		),
	);

	/* ---------------- 27/12 – loạt bài dự án đang mở bán: sunneva-island (NHÁP chờ anh Hiệp "đăng") ---------------- */
	/* ---------------- Các loại biệt thự Sunneva Island: đơn lập, song lập, townhouse – chọn loại nào. NHÁP chờ anh Hiệp trả lời "đăng". ---------------- */
	$posts[] = array(
		'slug'     => 'cac-loai-biet-thu-sunneva-island',
		'title'    => 'Các loại biệt thự Sunneva Island: đơn lập, song lập hay townhouse – khác nhau ở đâu, hợp với ai?',
		'excerpt'  => 'Sunneva Island trên đảo Đồng Nò có khoảng 390 sản phẩm chia 3 phân khu Habora, Centria, Rivera. So sánh biệt thự đơn lập, song lập và townhouse: vị trí trên đảo, giá tham khảo và nhu cầu phù hợp.',
		'keyword'  => 'các loại biệt thự Sunneva Island',
		'keywords_extra' => array( 'biệt thự đơn lập Sunneva Island', 'biệt thự song lập Sunneva Island', 'townhouse Sunneva Island', 'phân khu Habora Centria Rivera' ),
		'project'  => 'sunneva-island',
		'schedule' => '2026-12-30 17:30', // anh Hiệp duyệt "đăng" 27/12/2026.
		'category' => 'Tin dự án',
		'tags'     => array( 'Biệt thự Đà Nẵng', 'Sun Group', 'Ngũ Hành Sơn', 'Kinh nghiệm mua nhà' ),
		'image'    => 'plugin:img/sunneva-island/sunneva-island-phoi-canh-biet-thu-goc.jpg',
		'image_alt' => 'Các loại biệt thự Sunneva Island: phối cảnh biệt thự góc ven sông (chủ đầu tư)',
		'content'  => <<<'HTML'
<p><strong>Các loại biệt thự Sunneva Island</strong> gồm ba dòng chính: biệt thự đơn lập, biệt thự song lập và townhouse, cùng nằm trên đảo Đồng Nò, phường Hòa Quý (cũ), quận Ngũ Hành Sơn, Đà Nẵng. Dự án do Công ty Cổ phần Địa Cầu, thành viên Sun Group, làm chủ đầu tư; tên trong văn bản của thành phố là Khu đô thị ven sông Hòa Quý – Đồng Nò.</p>
<p>Ba dòng sản phẩm dùng chung một hòn đảo bốn mặt giáp sông, nhưng khác nhau về vị trí, cách ở và mức tiền. Bài này đặt các loại biệt thự Sunneva Island cạnh nhau để anh chị biết nên hỏi kỹ dòng nào trước khi đi xem thực tế.</p>
<!--hh-featured-->
<h2>Các loại biệt thự Sunneva Island gồm những gì?</h2>
<p>Theo các nguồn công khai, dự án rộng khoảng 26 ha (có nguồn ghi 22 ha), gồm khoảng 390 sản phẩm: khoảng 335 biệt thự đơn lập, song lập và 55 townhouse, kiến trúc Indochine. Các nguồn ghi tổng số căn từ 387 đến 390, nên con số chính xác anh chị cần đối chiếu với chủ đầu tư. Theo <a href="https://cafeland.vn/du-an/sunneva-island-khu-do-thi-sinh-thai-ven-song-tai-da-nang-3409.html" target="_blank" rel="noopener">CafeLand</a>, trong các loại biệt thự Sunneva Island, căn song lập có diện tích khoảng 240 – 250 m², căn đơn lập trên 300 m².</p>
<table>
<tr><th>Dòng sản phẩm</th><th>Nằm ở phân khu</th><th>Vị trí trên đảo</th><th>Giá tham khảo các đợt trước</th></tr>
<tr><td>Biệt thự đơn lập</td><td>Habora, Rivera</td><td>Dãy ven sông, mũi đảo phía Đông quanh công viên</td><td>Chỉ từ khoảng 35 tỷ</td></tr>
<tr><td>Biệt thự song lập</td><td>Habora, Centria, Rivera</td><td>Ven sông và nội khu</td><td>Chỉ từ khoảng 32 tỷ</td></tr>
<tr><td>Townhouse</td><td>Centria</td><td>Hai dãy dọc trục giữa đảo</td><td>Chỉ từ khoảng 31 tỷ</td></tr>
</table>
<p>Giá các loại biệt thự Sunneva Island trong bảng là mặt bằng chào bán các đợt trước, chỉ để tham khảo. Giá chuyển nhượng hiện tại thay đổi theo vị trí, view sông và diện tích đất của từng căn. Tổng quan dự án, mặt bằng và tiện ích xem tại trang <a href="/du-an/sunneva-island/">Sunneva Island Đà Nẵng</a>.</p>

<h2>Biệt thự đơn lập: riêng tư nhất, nhiều mặt thoáng</h2>
<p>Trong các loại biệt thự Sunneva Island, đơn lập là dòng đứng riêng trên lô đất, không chung tường với căn bên cạnh. Theo mặt bằng phân khu, biệt thự đơn lập tập trung ở Habora (phía Tây – Bắc đảo, có dãy ven sông phía Bắc) và Rivera (phía Đông). Đặc biệt, mũi đảo phía Đông là một vòng biệt thự đơn lập bao quanh công viên nội khu.</p>
<p>Căn đơn lập hợp gia đình nhiều thế hệ cần không gian riêng cho từng người, hoặc khách muốn một căn nhà thứ hai yên tĩnh bên sông. Đây cũng là dòng có giá vào cao nhất trong các loại biệt thự Sunneva Island, mức chào bán các đợt trước chỉ từ khoảng 35 tỷ (tham khảo), tùy căn giáp sông hay nằm trong nội khu.</p>
<!--hh-img:img/sunneva-island/sunneva-island-phoi-canh-biet-thu-xanh.jpg|Các loại biệt thự Sunneva Island mang kiến trúc Indochine: phối cảnh mặt tiền biệt thự (chủ đầu tư)-->

<h2>Biệt thự song lập: phổ biến nhất trên đảo</h2>
<p>Song lập là hai căn ghép chung một bức tường, mỗi căn vẫn có lối vào và sân riêng. Dòng này có mặt ở cả ba phân khu Habora, Centria và Rivera, cả ở dãy ven sông lẫn nội khu, nên anh chị có nhiều lựa chọn vị trí nhất khi so các loại biệt thự Sunneva Island với nhau.</p>
<p>Trong các loại biệt thự Sunneva Island, mức chào bán các đợt trước của song lập chỉ từ khoảng 32 tỷ (tham khảo), thấp hơn đơn lập. Song lập hợp gia đình muốn ở biệt thự ven sông nhưng cân đối ngân sách, hoặc hai gia đình thân quen muốn mua cạnh nhau. Khi xem căn, anh chị nên để ý căn bên kia bức tường chung đã có chủ hay chưa và hướng mặt tiền của từng căn.</p>

<h2>Townhouse trục Centria: vào tiền thấp nhất</h2>
<p>Townhouse là nhà phố liền kề, theo dữ liệu dự án có khoảng 55 căn, xếp thành hai dãy dọc các trục Ánh Dương 1 – 5 ở phân khu Centria, giữa đảo. Đây là dòng có mức vào thấp nhất trong các loại biệt thự Sunneva Island, chào bán các đợt trước chỉ từ khoảng 31 tỷ (tham khảo).</p>
<p>Vì nằm trên trục giữa đảo, townhouse gần các tiện ích chung hơn các căn ở mũi đảo. Dòng này hợp người cần một căn nhà ở ổn định trong khu đô thị có cảnh quan, chưa cần sân vườn rộng như biệt thự. Công năng cụ thể từng tầng anh chị nên xin bản vẽ từ chủ đầu tư để xem trước.</p>

<h2>Ba phân khu Habora, Centria, Rivera nằm ở đâu?</h2>
<p>Các loại biệt thự Sunneva Island phân bố trên ba phân khu. Habora ở phía Tây – Bắc, gồm song lập và đơn lập dọc các trục Ánh Dương 3 – 17, có công viên giữa phân khu. Centria là trục giữa đảo với hai dãy townhouse và song lập. Rivera ở phía Đông, gồm song lập và đơn lập, mũi đảo là công viên nội khu. Vành ngoài đảo là công viên ven sông và đường dạo bộ, chung cho mọi căn.</p>
<p>Chủ nhà các loại biệt thự Sunneva Island đi lại qua hai cầu: phía Bắc sang đường Chương D, phía Nam sang KĐT Nam Hòa Xuân. Tiện ích nội khu gồm khu thể thao, khu phát triển giáo dục, nhà sinh hoạt cộng đồng và hồ bơi. Sunneva Island liền kề <a href="/du-an/sun-riverpolis/">Sun Riverpolis</a> và đối diện <a href="/du-an/sun-neo-city/">Sun NeO City</a> Hòa Xuân, cùng cụm đô thị ven sông của Sun Group phía Nam Đà Nẵng.</p>

<h2>Chọn loại nào theo nhu cầu?</h2>
<p>Các loại biệt thự Sunneva Island khác nhau ở cách ở nhiều hơn ở vị trí chung. Bảng dưới tóm tắt cách chọn các loại biệt thự Sunneva Island theo những nhu cầu khách hay đặt ra:</p>
<table>
<tr><th>Nhu cầu</th><th>Nên xem</th><th>Lý do</th></tr>
<tr><td>Riêng tư, nhiều thế hệ, nhà nghỉ bên sông</td><td>Biệt thự đơn lập Habora hoặc Rivera</td><td>Không chung tường, có dãy ven sông và vòng mũi đảo</td></tr>
<tr><td>Ở biệt thự ven sông, cân đối ngân sách</td><td>Biệt thự song lập</td><td>Có ở cả ba phân khu, giá vào thấp hơn đơn lập</td></tr>
<tr><td>Nhà ở ổn định, gần tiện ích chung</td><td>Townhouse Centria</td><td>Trục giữa đảo, mức vào thấp nhất dự án</td></tr>
</table>

<h2>Người nước ngoài mua được những căn nào?</h2>
<p>Tháng 11/2024, Đà Nẵng công bố đợt 4 danh sách dự án cho phép tổ chức, cá nhân nước ngoài sở hữu nhà ở; Khu đô thị ven sông Hòa Quý – Đồng Nò được sở hữu tối đa 250 trên 390 biệt thự. Đây là hạn mức tối đa cho các loại biệt thự Sunneva Island, không phải số căn còn trống. Người Việt Nam sở hữu lâu dài; người nước ngoài sở hữu có thời hạn theo Luật Nhà ở. Danh sách đầy đủ xem tại bài <a href="/du-an-nguoi-nuoc-ngoai-duoc-mua-da-nang-2026/">dự án người nước ngoài được mua tại Đà Nẵng</a>.</p>
<p>Về điều kiện mở bán, tháng 8/2022 Sở Xây dựng Đà Nẵng thống nhất cho chủ đầu tư mở bán 70 căn biệt thự hình thành trong tương lai tại dự án, theo tin của <a href="https://baodanang.vn/70-biet-thu-tai-du-an-khu-do-thi-ven-song-hoa-quy-dong-no-duoc-phep-mo-ban-3182458.html" target="_blank" rel="noopener">Báo Đà Nẵng</a>. Văn bản cũng yêu cầu chủ đầu tư có ngân hàng bảo lãnh nghĩa vụ tài chính trước khi bán nhà hình thành trong tương lai.</p>

<h2>Nhận định của Hoàng Hiệp</h2>
<p>Câu khách hỏi Hiệp nhiều nhất khi xem các loại biệt thự Sunneva Island là chênh vài tỷ giữa song lập và đơn lập có đáng không. Hiệp thường mở mặt bằng ra trước: cùng là đơn lập, căn trong vòng mũi đảo Rivera quanh công viên và căn nội khu Habora cho cảm giác ở rất khác, nên so từng vị trí cụ thể sẽ rõ hơn so theo tên dòng sản phẩm.</p>
<p>Dù chọn dòng nào trong các loại biệt thự Sunneva Island, trước khi đặt cọc anh chị nên hỏi rõ:</p>
<ul>
<li>Căn đang xem mua từ chủ đầu tư hay nhận chuyển nhượng; giấy tờ hiện có của căn đó.</li>
<li>Diện tích đất, diện tích sàn và bản vẽ công năng từng tầng.</li>
<li>Tình trạng xây dựng, bàn giao thực tế của căn – các nguồn ghi mốc bàn giao khác nhau.</li>
<li>Với khách nước ngoài: hạn mức còn lại trong 250 căn được phép sở hữu.</li>
</ul>
<p>Anh chị cần giỏ hàng các loại biệt thự Sunneva Island đang có, bản vẽ từng dòng hay lịch xem đảo thực tế, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi hoặc Zalo).</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Các loại biệt thự Sunneva Island: 3 dòng, chọn loại nào',
			'desc'      => 'Các loại biệt thự Sunneva Island trên đảo Đồng Nò, Ngũ Hành Sơn, Đà Nẵng: đơn lập, song lập, townhouse ở phân khu nào, giá tham khảo và hợp với ai.',
			'points'    => array(
				'Các loại biệt thự Sunneva Island: khoảng 390 sản phẩm gồm biệt thự đơn lập, song lập và khoảng 55 townhouse, kiến trúc Indochine',
				'Đảo chia 3 phân khu: Habora (Tây – Bắc), Centria (trục giữa, có townhouse), Rivera (phía Đông, vòng đơn lập quanh công viên mũi đảo)',
				'Giá chào bán các đợt trước tham khảo: townhouse chỉ từ khoảng 31 tỷ, song lập từ khoảng 32 tỷ, đơn lập từ khoảng 35 tỷ',
			),
			'faq'       => array(
				array( 'Các loại biệt thự Sunneva Island gồm những dòng nào?', 'Dự án có biệt thự đơn lập, biệt thự song lập và townhouse, tổng khoảng 390 sản phẩm trên đảo Đồng Nò, chia 3 phân khu Habora, Centria, Rivera.' ),
				array( 'Biệt thự Sunneva Island giá bao nhiêu?', 'Theo mặt bằng chào bán các đợt trước (tham khảo): townhouse chỉ từ khoảng 31 tỷ, song lập từ khoảng 32 tỷ, đơn lập từ khoảng 35 tỷ; giá chuyển nhượng hiện tại tùy vị trí và view sông.' ),
				array( 'Người nước ngoài có mua được biệt thự Sunneva Island không?', 'Có. Dự án nằm trong đợt 4 (11/2024) danh sách cho phép người nước ngoài sở hữu, tối đa 250 trên 390 biệt thự; cần hỏi chủ đầu tư hạn mức còn lại.' ),
			),
		),
		'sources'  => array(
			'https://baodanang.vn/70-biet-thu-tai-du-an-khu-do-thi-ven-song-hoa-quy-dong-no-duoc-phep-mo-ban-3182458.html',
			'https://cafeland.vn/du-an/sunneva-island-khu-do-thi-sinh-thai-ven-song-tai-da-nang-3409.html',
		),
	);

	/* ---------------- Sổ hồng Sun Ponte Residence: ảnh sổ đã cấp 10/12/2026 anh Hiệp gửi 27/12/2026 (đã che tên chủ sở hữu và số vào sổ).
	 * Không đăng ảnh sổ, không ghi mã căn, tên chủ. Anh Hiệp duyệt "đăng" 27/12/2026. ---------------- */
	$posts[] = array(
		'slug'     => 'sun-ponte-residence-co-so-hong',
		'title'    => 'Sổ hồng Sun Ponte Residence đã được cấp: trên sổ ghi gì và chủ căn cần làm gì',
		'excerpt'  => 'Sổ hồng Sun Ponte Residence đã được Văn phòng Đăng ký đất đai Đà Nẵng cấp từ ngày 10/12/2026. Hiệp tóm tắt thông tin trên sổ, ý nghĩa với người đang ở, cho thuê và người mua lại căn.',
		'keyword'  => 'sổ hồng Sun Ponte Residence',
		'keywords_extra' => array( 'Sun Ponte có sổ chưa', 'Giấy chứng nhận Sun Ponte Residence', 'pháp lý Sun Ponte Residence', 'mua lại căn Sun Ponte có sổ' ),
		'project'  => 'sun-ponte-residence',
		'schedule' => '2026-12-27 18:30', // anh Hiệp duyệt "đăng" 27/12/2026.
		'category' => 'Tin dự án',
		'tags'     => array( 'Sun Group', 'Sông Hàn', 'Pháp lý', 'Sun Ponte Residence' ),
		'image'    => 'plugin:img/sun-ponte/sun-ponte-toan-canh-cau-rong.jpg',
		'image_alt' => 'Sổ hồng Sun Ponte Residence: dự án bên sông Hàn, cạnh cầu Rồng (phối cảnh chủ đầu tư)',
		'content'  => <<<HTML
<p><strong>Sổ hồng Sun Ponte Residence</strong> đã bắt đầu được cấp. Hiệp vừa xem một Giấy chứng nhận quyền sử dụng đất, quyền sở hữu tài sản gắn liền với đất cấp cho một căn hộ tại dự án, do Văn phòng Đăng ký đất đai thành phố Đà Nẵng ký ngày 10/12/2026. Đây là tin chủ căn và người định mua lại căn Sun Ponte chờ từ lúc nhận nhà.</p>
<p>Bài này tóm tắt những gì ghi trên sổ hồng Sun Ponte Residence, ý nghĩa của từng mục và việc chủ căn nên làm tiếp. Hiệp không đăng ảnh sổ, tên chủ sở hữu hay số căn để bảo vệ thông tin của khách.</p>
<!--hh-featured-->
<h2>Sổ hồng Sun Ponte Residence ghi những gì?</h2>
<table>
<tr><th>Mục trên sổ</th><th>Nội dung</th></tr>
<tr><td>Loại giấy</td><td>Giấy chứng nhận quyền sử dụng đất, quyền sở hữu tài sản gắn liền với đất, mẫu mới có mã QR tra cứu</td></tr>
<tr><td>Cơ quan cấp, ngày cấp</td><td>Văn phòng Đăng ký đất đai thành phố Đà Nẵng, ngày 10/12/2026</td></tr>
<tr><td>Thửa đất</td><td>Thửa chung 4.242,6 m², đất ở tại đô thị, thời hạn sử dụng lâu dài</td></tr>
<tr><td>Hình thức sử dụng đất</td><td>Sử dụng chung của các chủ sở hữu căn hộ chung cư</td></tr>
<tr><td>Địa chỉ ghi trên sổ</td><td>Khu đất HH3 thuộc dự án Khu đất sử dụng hỗn hợp phía Đông đường Trần Hưng Đạo, phường An Hải, Đà Nẵng</td></tr>
<tr><td>Tài sản</td><td>Căn hộ chung cư, ghi rõ số căn, tầng, tòa và diện tích sử dụng (căn Hiệp xem rộng 92,5 m²)</td></tr>
<tr><td>Thời hạn sở hữu căn hộ</td><td>Để trống (-/-), không ghi thời hạn</td></tr>
</table>
<p>Điểm đáng chú ý nhất: đất dưới tòa nhà là <strong>đất ở tại đô thị, sử dụng lâu dài</strong>, và mục thời hạn sở hữu căn hộ không ghi thời hạn. Điều này khớp với thông tin dự án Hiệp đã ghi trên trang <a href="/du-an/sun-ponte-residence/">Sun Ponte Residence</a>: căn hộ sở hữu lâu dài.</p>
<!--hh-img:img/sun-ponte/sun-ponte-nhin-tu-song-han.jpg|Sổ hồng Sun Ponte Residence đã được cấp cho căn hộ tại dự án bên sông Hàn (phối cảnh chủ đầu tư)-->

<h2>Nhận sổ hồng Sun Ponte Residence: chủ căn nên làm gì?</h2>
<p>Không phải căn nào cũng nhận sổ hồng Sun Ponte Residence cùng lúc. Mỗi căn nhận theo thông báo riêng của chủ đầu tư, sau khi khách hoàn thành nghĩa vụ tài chính theo hợp đồng. Hiệp gợi ý anh chị làm theo thứ tự:</p>
<ol>
<li>Kiểm tra email, tin nhắn hoặc thư của chủ đầu tư xem căn mình đã có thông báo nhận Giấy chứng nhận chưa.</li>
<li>Đối chiếu hợp đồng mua bán: đợt thanh toán cuối và các khoản phí làm sổ đã nộp đủ chưa.</li>
<li>Chuẩn bị bản gốc giấy tờ tùy thân của người đứng tên hợp đồng; nếu đứng tên hai vợ chồng thì chuẩn bị giấy tờ của cả hai.</li>
<li>Khi nhận sổ hồng Sun Ponte Residence, kiểm tra kỹ tên, số căn, tầng, diện tích sử dụng và sơ đồ căn hộ trên sổ trước khi ký nhận.</li>
<li>Quét mã QR trên sổ để đối chiếu thông tin chi tiết; thủ tục đăng ký đất đai của thành phố công khai tại <a href="https://danang.gov.vn" target="_blank" rel="noopener">Cổng thông tin điện tử TP Đà Nẵng</a>.</li>
</ol>
<p>Căn Hiệp xem ghi hình thức sở hữu "sở hữu chung của vợ và chồng". Nếu thực tế khác với mong muốn của anh chị, cần trao đổi với chủ đầu tư trước khi hồ sơ được nộp đi, vì sửa sau khi cấp sổ sẽ mất thêm thủ tục.</p>

<h2>Có sổ hồng Sun Ponte Residence, bán lại và cho thuê thay đổi gì?</h2>
<p>Căn đã có sổ hồng Sun Ponte Residence bán lại bằng hợp đồng công chứng và sang tên tại cơ quan đăng ký đất đai như nhà đất thông thường, không còn phải chuyển nhượng hợp đồng qua chủ đầu tư. Người mua cũng dễ vay ngân hàng hơn vì có tài sản thế chấp rõ ràng.</p>
<p>Với người cho thuê, căn có sổ giúp hợp đồng thuê và khai báo lưu trú cho khách, kể cả khách nước ngoài, rõ ràng hơn. Giá thuê tham khảo theo loại căn xem tại <a href="/thue-can-ho-sun-ponte-residence/">giá thuê căn hộ Sun Ponte Residence</a>; giá chuyển nhượng và cho thuê theo thời điểm xem thêm bài <a href="/sun-ponte-residence-gia-chuyen-nhuong-cho-thue/">Sun Ponte Residence: giá chuyển nhượng, cho thuê</a>.</p>

<h2>Mua lại căn Sun Ponte: hỏi gì về sổ hồng Sun Ponte Residence?</h2>
<table>
<tr><th>Tình trạng căn</th><th>Người mua nên làm</th></tr>
<tr><td>Đã có sổ hồng Sun Ponte Residence</td><td>Xem bản gốc sổ, quét mã QR, kiểm tra tên chủ, diện tích, tình trạng thế chấp; ký hợp đồng công chứng, sang tên</td></tr>
<tr><td>Chưa nhận sổ</td><td>Hỏi căn đã có thông báo nhận sổ chưa, ai nộp các khoản còn lại, ai đứng tên nhận sổ; ghi rõ vào hợp đồng</td></tr>
</table>

<h2>Sổ hồng Sun Ponte Residence và các dự án Sun Group bên sông Hàn</h2>
<p>Trước Sun Ponte, chủ đầu tư cũng đã gửi thông báo nhận sổ cho khách hàng dự án bên cạnh, xem bài <a href="/so-hong-sun-symphony-residence/">sổ hồng Sun Symphony Residence</a>. Với khách đang tìm căn hộ ven sông Hàn đã có sổ, đây là nhóm dự án nên cân nhắc trước, vì pháp lý đã xong và mua bán nhanh hơn. Ai quan tâm dòng căn tầng cao có thể xem thêm <a href="/penthouse-sun-ponte-residence/">penthouse Sun Ponte Residence</a>.</p>
<p>Anh chị đang có căn Sun Ponte cần hỏi về sổ hồng Sun Ponte Residence, hoặc muốn mua lại căn đã có sổ, nhắn <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo) để Hiệp hỗ trợ kiểm tra giấy tờ.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Sổ hồng Sun Ponte Residence cấp từ 10/12/2026',
			'desc'      => 'Sổ hồng Sun Ponte Residence cấp từ 10/12/2026: đất ở lâu dài, căn hộ không ghi thời hạn sở hữu. Việc chủ căn cần làm, mua lại căn có sổ tại Đà Nẵng.',
			'points'    => array(
				'Văn phòng Đăng ký đất đai Đà Nẵng cấp sổ từ ngày 10/12/2026',
				'Đất ở tại đô thị, sử dụng lâu dài; căn hộ không ghi thời hạn sở hữu',
				'Căn có sổ bán lại bằng hợp đồng công chứng và sang tên',
			),
			'faq'       => array(
				array( 'Sun Ponte Residence đã có sổ hồng chưa?', 'Đã có. Văn phòng Đăng ký đất đai thành phố Đà Nẵng đã cấp Giấy chứng nhận cho căn hộ tại dự án từ ngày 10/12/2026; mỗi căn nhận theo thông báo riêng của chủ đầu tư.' ),
				array( 'Sổ hồng Sun Ponte là sở hữu lâu dài hay có thời hạn?', 'Đất ghi đất ở tại đô thị, thời hạn sử dụng lâu dài; mục thời hạn sở hữu căn hộ để trống, không ghi thời hạn.' ),
				array( 'Mua lại căn Sun Ponte đã có sổ làm thủ tục gì?', 'Ký hợp đồng mua bán công chứng và sang tên tại cơ quan đăng ký đất đai, không cần chuyển nhượng hợp đồng qua chủ đầu tư.' ),
			),
		),
		'sources'  => array( 'https://danang.gov.vn' ),
	);

	/* ---------------- 30/12 – loạt bài dự án đang mở bán: danang-landmark (NHÁP chờ anh Hiệp "đăng", giờ dự kiến 31/12/2026 11:30) ---------------- */
	$posts[] = array(
		'slug'     => 'cac-loai-can-ho-danang-landmark',
		'title'    => 'Các loại căn hộ Danang Landmark: 2PN 56 – 69 m², căn lớn, penthouse và duplex – chọn loại nào?',
		'excerpt'  => 'Danang Landmark cạnh công viên APEC có 454 căn, phần lớn là căn 2PN khoảng 55,85 – 68,7 m² chia 3 nhóm loại A – H; thêm căn lớn tầng 10, 16, 2 penthouse và 3 duplex. So sánh diện tích, giá chỉ từ và nhu cầu phù hợp.',
		'keyword'  => 'các loại căn hộ Danang Landmark',
		'keywords_extra' => array( 'căn 2PN Danang Landmark', 'mặt bằng Danang Landmark', 'penthouse Danang Landmark', 'duplex Danang Landmark' ),
		'project'  => 'danang-landmark',
		'schedule' => '2026-12-31 11:30', // anh Hiệp duyệt "đăng" 30/12/2026.
		'category' => 'Tin dự án',
		'tags'     => array( 'Mặt bằng căn hộ', 'Sông Hàn', 'Căn hộ Đà Nẵng', 'Kinh nghiệm mua nhà' ),
		'image'    => 'plugin:img/danang-landmark/danang-landmark-thap-doi-ben-cau-rong.jpg',
		'image_alt' => 'Các loại căn hộ Danang Landmark: phối cảnh tháp đôi Dragon – Phoenix bên cầu Rồng (chủ đầu tư)',
		'content'  => <<<'HTML'
<p><strong>Các loại căn hộ Danang Landmark</strong> gồm căn 2 phòng ngủ (2PN) tầng điển hình, căn diện tích lớn ở tầng 10 và 16 tòa Dragon, 2 penthouse tầng 31 tòa Phoenix và 3 duplex tầng 38 – 39 tòa Dragon. Dự án nằm trên đường Bạch Đằng nối dài, cạnh công viên APEC, phường Hòa Cường (Hải Châu cũ), Đà Nẵng, do Công ty Cổ phần Cosmos Housing làm chủ đầu tư.</p>
<p>Với 454 căn trên hai tòa tháp, phần lớn là căn 2PN nhỏ gọn, nhưng giá và tầm nhìn giữa các nhóm chênh nhau khá nhiều. Bài này đặt các loại căn hộ Danang Landmark cạnh nhau để anh chị biết nên hỏi kỹ nhóm nào trước khi xem nhà mẫu.</p>
<!--hh-featured-->
<h2>Các loại căn hộ Danang Landmark gồm những nhóm nào?</h2>
<p>Theo <a href="https://tuoitre.vn/nld/da-nang-hai-toa-thap-ben-song-han-duoc-mo-ban-hon-450-can-ho-196260304164928532.htm" target="_blank" rel="noopener">Người Lao Động (Tuổi Trẻ)</a>, dự án gồm tháp Dragon 39 tầng và tháp Phoenix 31 tầng, tổng cộng 454 căn, trong đó 446 căn hộ ở và 8 căn hộ ở kết hợp kinh doanh. Sở Xây dựng Đà Nẵng đã có văn bản xác nhận nhà ở hình thành trong tương lai tại dự án đủ điều kiện đưa vào kinh doanh.</p>
<p>Trên trang dự án, các loại căn hộ Danang Landmark được chia thành 6 nhóm. Giá trong bảng là mức "chỉ từ" theo bảng giá đợt 4 ngày 15/12/2026, chưa gồm VAT và 2% kinh phí bảo trì, chỉ để tham khảo:</p>
<table>
<tr><th>Nhóm căn</th><th>Diện tích (khoảng)</th><th>Phòng ngủ</th><th>Giá tham khảo</th></tr>
<tr><td>Căn 2PN loại A, B</td><td>61,34 – 64,47 m²</td><td>2</td><td>Chỉ từ khoảng 6,17 tỷ</td></tr>
<tr><td>Căn 2PN loại C, D, E</td><td>55,85 – 56,65 m²</td><td>2</td><td>Chỉ từ khoảng 7,2 tỷ</td></tr>
<tr><td>Căn 2PN loại F, G, H</td><td>64,36 – 68,7 m²</td><td>2</td><td>Chỉ từ khoảng 8,53 tỷ</td></tr>
<tr><td>Căn diện tích lớn tầng 10, 16 tòa Dragon</td><td>129,68 – 248 m²</td><td>–</td><td>Liên hệ</td></tr>
<tr><td>Penthouse tầng 31 tòa Phoenix</td><td>145,72 – 167,40 m²</td><td>2 – 3</td><td>Liên hệ</td></tr>
<tr><td>Duplex tầng 38 – 39 tòa Dragon</td><td>217 – 390,47 m²</td><td>2 – 3</td><td>Liên hệ</td></tr>
</table>
<p>Mặt bằng giá chung khoảng 100 – 168 triệu/m², tùy tầng, tòa và hướng view. Tổng quan pháp lý, tiện ích và tiến độ xem tại trang <a href="/du-an/danang-landmark/">Danang Landmark</a>.</p>

<h2>Căn 2PN tầng điển hình: 3 nhóm loại A – H</h2>
<p>Tầng điển hình từ 6 đến 29 (trừ tầng 10, 14, 16, 20) có 8 căn mỗi tầng ở mỗi tòa, ký hiệu loại A đến H, tất cả đều 2 phòng ngủ. Đây là nhóm chiếm số lượng lớn nhất trong các loại căn hộ Danang Landmark, phù hợp người cần căn trung tâm vừa đủ cho gia đình 3 – 4 người.</p>
<!--hh-img:img/danang-landmark/danang-landmark-mb-dung-tang-6-29.jpg|Các loại căn hộ Danang Landmark tầng điển hình 6 – 29: mỗi tháp 8 căn 2PN loại A – H và hướng view (vẽ lại theo mặt bằng chủ đầu tư)-->
<h3>Loại A, B: giá vào thấp nhất</h3>
<p>Nhóm A, B rộng khoảng 61,34 – 64,47 m², được ghi hướng nhìn sông Hàn, núi và cầu Rồng. Theo bảng giá đợt 4, đây là nhóm có mức chỉ từ thấp nhất, khoảng 6,17 tỷ. Với người lần đầu mua căn ven sông Hàn, đây thường là nhóm nên xem trước khi so các loại căn hộ Danang Landmark còn lại.</p>
<h3>Loại C, D, E: nhỏ nhất nhưng chưa chắc rẻ nhất</h3>
<p>Nhóm C, D, E chỉ khoảng 55,85 – 56,65 m², nhỏ nhất dự án, nhưng mức chỉ từ lại khoảng 7,2 tỷ, cao hơn nhóm A, B. Điều này cho thấy giá các loại căn hộ Danang Landmark không đi theo diện tích mà phụ thuộc tầng, tòa và hướng view của căn đang còn. Anh chị nên hỏi giá đúng căn, đúng tầng thay vì chỉ so mét vuông.</p>
<h3>Loại F, G, H: 2PN rộng nhất</h3>
<p>Nhóm F, G, H rộng khoảng 64,36 – 68,7 m², là căn 2PN thoáng nhất ở tầng điển hình, giá chỉ từ khoảng 8,53 tỷ. Trong các loại căn hộ Danang Landmark, nhóm này hợp gia đình muốn phòng khách, bếp rộng hơn mà chưa cần lên căn diện tích lớn.</p>

<h2>Căn diện tích lớn tầng 10 và 16 tòa Dragon</h2>
<p>Tầng 10 và 16 tòa Dragon có mặt bằng riêng, gồm các căn khoảng 129,68 – 248 m². Đây là lựa chọn ít người biết trong các loại căn hộ Danang Landmark: rộng gấp đôi căn 2PN nhưng không nằm ở tầng đỉnh. Giá bán chưa công bố, cần liên hệ để nhận theo từng căn.</p>
<p>Tầng 14 và 20 là tầng lánh nạn kết hợp đài quan sát; tầng 30 tòa Phoenix và tầng 32 – 37 tòa Dragon cũng có mặt bằng riêng. Sơ đồ từng tầng và layout các loại căn hộ Danang Landmark có trên trang dự án, bấm vào từng căn để xem.</p>

<h2>Penthouse và duplex: nhóm căn hiếm của dự án</h2>
<p>Tầng 31 tòa Phoenix có 2 căn penthouse: một căn 167,40 m² 3 phòng ngủ và một căn 145,72 m² 2 phòng ngủ, nhìn sông Hàn và công viên APEC. Tầng 38 – 39 tòa Dragon có 3 căn duplex thông tầng, thông thủy khoảng 217 – 390,47 m², 2 – 3 phòng ngủ, là nhóm lớn nhất trong các loại căn hộ Danang Landmark.</p>
<p>Trong 454 căn, các loại căn hộ Danang Landmark hạng cao này chỉ có 5 căn, giá bán liên hệ. Layout từng căn penthouse, duplex xem ở trang <a href="/du-an/penthouse-danang-landmark/">penthouse Danang Landmark</a>.</p>
<!--hh-img:img/danang-landmark/danang-landmark-can-mau-phong-khach-view-song.jpg|Phòng khách căn hộ mẫu nhìn ra sông Hàn – tham khảo khi chọn các loại căn hộ Danang Landmark (ảnh căn hộ mẫu chủ đầu tư)-->

<h2>Tiêu chuẩn bàn giao căn loại A – H</h2>
<p>Theo danh mục bàn giao của chủ đầu tư đăng trên trang dự án, căn loại A – H được bàn giao hoàn thiện nội thất liền tường. Phòng khách lát gạch ceramic, sơn 2 lớp, trần thạch cao, điều hòa âm trần cassette; phòng ngủ có tủ quần áo gỗ, điều hòa treo tường; bếp có tủ bếp gỗ, mặt đá nhân tạo, bếp từ và máy hút mùi; ban công kính cường lực dày 11,52 mm.</p>
<p>Phòng tắm ốp đá, có vách kính cường lực, bình nóng lạnh; một phòng tắm chính có bồn tắm nằm. Thiết bị ghi "hoặc tương đương", nên anh chị cần đối chiếu danh mục trong hợp đồng mua bán từng căn. Với các loại căn hộ Danang Landmark diện tích lớn, penthouse và duplex, tiêu chuẩn bàn giao nên hỏi riêng.</p>

<h2>Chọn loại căn hộ Danang Landmark theo nhu cầu</h2>
<p>Bảng dưới tóm tắt cách chọn các loại căn hộ Danang Landmark theo những nhu cầu khách hay đặt ra:</p>
<table>
<tr><th>Nhu cầu</th><th>Nên xem</th><th>Lý do</th></tr>
<tr><td>Mua căn đầu tiên ven sông Hàn, tối ưu tiền vào</td><td>2PN loại A, B</td><td>Mức chỉ từ thấp nhất, khoảng 6,17 tỷ</td></tr>
<tr><td>Cho thuê, cần căn gọn dễ vận hành</td><td>2PN loại C, D, E</td><td>Diện tích khoảng 56 m², chi phí nội thất, quản lý thấp hơn</td></tr>
<tr><td>Gia đình 4 người ở lâu dài</td><td>2PN loại F, G, H</td><td>2PN rộng nhất tầng điển hình, khoảng 64 – 69 m²</td></tr>
<tr><td>Cần không gian lớn, chưa cần tầng đỉnh</td><td>Căn lớn tầng 10, 16 tòa Dragon</td><td>Khoảng 129,68 – 248 m²</td></tr>
<tr><td>Căn hiếm, tầm nhìn cao nhất</td><td>Penthouse, duplex</td><td>Chỉ 5 căn, tầng 31 và 38 – 39</td></tr>
</table>
<p>Nếu muốn so với các dự án cùng trục sông Hàn, xem bài <a href="/can-ho-view-song-han-du-an-va-gia/">căn hộ view sông Hàn</a>. Thông tin vị trí cạnh cầu Rồng, pháp lý và quy mô tháp đôi tổng hợp ở bài <a href="/danang-landmark-can-ho-canh-cau-rong/">Danang Landmark cạnh cầu Rồng</a>.</p>

<h2>Thanh toán và tiến độ</h2>
<p>Theo Luật Kinh doanh bất động sản 2023, với nhà ở hình thành trong tương lai, tiền cọc không quá 5% giá bán, thanh toán lần đầu không quá 30% giá trị hợp đồng (gồm tiền cọc) và tổng thanh toán trước bàn giao không quá 70%. Quy định này áp dụng chung cho mọi loại căn hộ Danang Landmark.</p>
<p>Dự án khởi công ngày 14/9/2024; tháng 12/2026 đã hoàn thành đổ bê tông sàn tầng 9, dự kiến bàn giao khoảng giữa năm 2027 cho tất cả các loại căn hộ Danang Landmark. Danh sách các dự án nhận nhà cùng giai đoạn xem ở bài <a href="/can-ho-da-nang-sap-ban-giao-2026-2027/">căn hộ Đà Nẵng sắp bàn giao 2026 – 2027</a>.</p>

<h2>Nhận định của Hoàng Hiệp</h2>
<p>Khách xem bảng giá các loại căn hộ Danang Landmark lần đầu hay ngạc nhiên vì căn C, D, E chỉ khoảng 56 m² mà mức chỉ từ lại cao hơn căn A, B rộng hơn. Hiệp thường mở mặt bằng tầng ra cùng khách: hướng nhìn và tầng còn hàng quyết định giá nhiều hơn diện tích, nên cùng một ngân sách khoảng 7 tỷ có thể chọn căn A, B tầng cao hoặc căn C, D, E tầng thấp hơn.</p>
<p>Trước khi đặt cọc bất kỳ loại căn nào, anh chị nên hỏi rõ:</p>
<ul>
<li>Giá đúng căn đã gồm VAT và 2% kinh phí bảo trì chưa.</li>
<li>Hướng view thực tế của căn: sông Hàn, cầu Rồng, cầu Trần Thị Lý hay núi.</li>
<li>Danh mục bàn giao ghi trong hợp đồng mua bán.</li>
<li>Văn bản giải chấp của chủ đầu tư trước khi ký hợp đồng.</li>
</ul>
<p>Anh chị cần mặt bằng, layout và giá tham khảo các loại căn hộ Danang Landmark theo đúng ngân sách, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi hoặc Zalo).</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Các loại căn hộ Danang Landmark: 6 nhóm căn, chọn loại nào',
			'desc'      => 'Các loại căn hộ Danang Landmark cạnh công viên APEC, Hòa Cường, Đà Nẵng: 2PN loại A – H, căn lớn, penthouse, duplex – diện tích, giá chỉ từ, hợp với ai.',
			'points'    => array(
				'Các loại căn hộ Danang Landmark: 454 căn trên tháp Dragon 39 tầng và Phoenix 31 tầng, chia 6 nhóm sản phẩm',
				'Căn 2PN tầng điển hình 6 – 29 chia 3 nhóm loại A – H, khoảng 55,85 – 68,7 m², giá chỉ từ khoảng 6,17 tỷ (đợt 4, 15/12/2026, chưa VAT)',
				'Căn lớn tầng 10, 16 tòa Dragon khoảng 129,68 – 248 m²; 2 penthouse tầng 31 và 3 duplex tầng 38 – 39',
				'Căn loại A – H bàn giao hoàn thiện nội thất liền tường theo danh mục chủ đầu tư',
			),
			'faq'       => array(
				array( 'Các loại căn hộ Danang Landmark gồm những gì?', 'Gồm căn 2PN tầng điển hình loại A – H (khoảng 55,85 – 68,7 m²), căn diện tích lớn tầng 10, 16 tòa Dragon (khoảng 129,68 – 248 m²), 2 penthouse tầng 31 tòa Phoenix và 3 duplex tầng 38 – 39 tòa Dragon.' ),
				array( 'Căn 2PN Danang Landmark giá bao nhiêu?', 'Theo bảng giá đợt 4 ngày 15/12/2026 (chưa gồm VAT và 2% kinh phí bảo trì, tham khảo): loại A, B chỉ từ khoảng 6,17 tỷ; loại C, D, E từ khoảng 7,2 tỷ; loại F, G, H từ khoảng 8,53 tỷ.' ),
				array( 'Căn hộ Danang Landmark bàn giao nội thất gì?', 'Căn loại A – H bàn giao hoàn thiện nội thất liền tường: sàn gạch, trần thạch cao, điều hòa, tủ bếp, bếp từ, máy hút mùi, tủ quần áo, thiết bị vệ sinh; chi tiết theo danh mục trong hợp đồng mua bán.' ),
				array( 'Các loại căn hộ Danang Landmark nào hợp để cho thuê?', 'Căn 2PN loại C, D, E khoảng 56 m² gọn, dễ vận hành; căn loại A, B có mức vào thấp nhất. Lợi suất còn phụ thuộc giá mua thực tế và hướng view của từng căn.' ),
				array( 'Danang Landmark có căn 3 phòng ngủ không?', 'Có ở nhóm căn hiếm: penthouse 167,40 m² tầng 31 tòa Phoenix có 3 phòng ngủ, một số duplex tầng 38 – 39 tòa Dragon có 2 – 3 phòng ngủ; giá bán liên hệ.' ),
			),
		),
		'sources'  => array(
			'https://tuoitre.vn/nld/da-nang-hai-toa-thap-ben-song-han-duoc-mo-ban-hon-450-can-ho-196260304164928532.htm',
			'https://hiephoangmt.com/du-an/danang-landmark/',
		),
	);

	/* ---------------- 30/12 – loạt bài dự án đang mở bán: penthouse-spana-tower (NHÁP chờ anh Hiệp "đăng", giờ dự kiến 31/12/2026 17:30) ---------------- */
	$posts[] = array(
		'slug'     => 'huong-view-penthouse-spana-tower',
		'title'    => 'Hướng view penthouse Spana Tower: 4 mặt nhìn từ tầng 22, nên chọn tòa S1 hay S2?',
		'excerpt'  => 'Penthouse Spana Tower nằm trên tầng 22 hai tòa S1, S2 chân cầu Hòa Xuân. Mỗi mặt nhìn một cảnh khác: sông Cẩm Lệ thượng nguồn, ngã ba sông và Ngũ Hành Sơn, trung tâm thành phố hay khu Hòa Xuân. Hiệp so từng hướng, nắng gió và cách chọn tòa.',
		'keyword'  => 'hướng view penthouse Spana Tower',
		'keywords_extra' => array( 'view sông Cẩm Lệ Spana Tower', 'penthouse tầng 22 Spana Tower' ),
		'project'  => 'penthouse-spana-tower',
		'schedule' => '2026-12-31 17:30', // anh Hiệp duyệt "đăng" 30/12/2026.
		'category' => 'Tin dự án',
		'tags'     => array( 'Spana Tower', 'Penthouse', 'Sun NeO City', 'Kinh nghiệm chọn căn' ),
		'image'    => 'plugin:img/spana-tower/penthouse-spana-tower-toan-canh-hoang-hon-son-tra.jpg',
		'image_alt' => 'Hướng view penthouse Spana Tower: nhìn về sông Cẩm Lệ, trung tâm Đà Nẵng và Sơn Trà (phối cảnh chủ đầu tư)',
		'content'  => <<<'HTML'
<p><strong>Hướng view penthouse Spana Tower</strong> là điều đầu tiên nên xem khi chọn một trong 52 căn trên tầng 22 – tầng cao nhất của hai tòa S1 (27 căn) và S2 (25 căn) chân cầu Hòa Xuân, ven sông Cẩm Lệ, Đà Nẵng. Cùng một tầng, cùng trần 7 m, nhưng mỗi mặt tòa nhìn ra một cảnh khác hẳn: sông thượng nguồn, ngã ba sông và Ngũ Hành Sơn, trung tâm thành phố hoặc khu dân cư Hòa Xuân.</p>
<p>Bài này đi lần lượt từng mặt của hai tòa, kèm ảnh flycam thực tế ngày 16/12/2026, để anh chị biết căn mình định chọn sẽ nhìn ra đâu, nắng vào lúc nào và vì sao giá giữa các dãy chênh nhau. Thông tin chung về loại căn, layout duplex và chính sách xem tại trang <a href="/du-an/penthouse-spana-tower/">penthouse duplex Spana Tower</a>.</p>
<!--hh-featured-->
<h2>Vì sao hướng view penthouse Spana Tower quan trọng hơn căn tầng thấp?</h2>
<p>Penthouse nằm ở tầng trên cùng, không có căn nào phía trên, nên tầm nhìn gần như không bị che. Trần cao 7 m (thông thủy khoảng 6,5 m) cho phép làm mảng kính thông hai tầng ở phòng khách: cảnh bên ngoài chiếm trọn một bức tường cao gấp đôi căn tầng 3 – 21. Vì vậy hướng view penthouse Spana Tower quyết định phần lớn cảm giác sống trong căn, nhiều hơn so với căn hộ tầng thấp.</p>
<p>Hai tòa Spana Tower nằm hai bên đường dẫn lên cầu Hòa Xuân, đường Nguyễn Phước Lan. Tòa này không che tòa kia ở mặt ngoài, nhưng mặt quay vào trục đường giữa sẽ nhìn sang tòa đối diện. Khi xem mặt bằng tầng 22, anh chị nên đánh dấu căn nằm ở mặt ngoài, mặt đầu hồi hay mặt trong trước rồi mới so diện tích.</p>

<h2>Bốn mặt nhìn từ tầng 22 – bảng tóm tắt</h2>
<p>Bảng dưới tóm tắt hướng view penthouse Spana Tower theo từng mặt tòa.</p>
<table>
<tr><th>Mặt nhìn</th><th>Căn thuộc phần nào</th><th>Nhìn thấy gì</th><th>Nắng</th></tr>
<tr><td>Tây Bắc, Bắc</td><td>Các căn góc đầu sông</td><td>Sông Cẩm Lệ, trung tâm thành phố, Đà Nẵng Downtown</td><td>Nắng chiều nhẹ ở mặt Tây Bắc</td></tr>
<tr><td>Đông Bắc, Đông</td><td>Phần lớn mặt dài tòa S2</td><td>Ngã ba sông, biển Mỹ Khê, Ngũ Hành Sơn</td><td>Nắng sáng</td></tr>
<tr><td>Tây Nam</td><td>Mặt dài tòa S1</td><td>Sông Cẩm Lệ phía thượng nguồn, cầu Cẩm Lệ, hướng sân bay</td><td>Nắng chiều, nên dùng kính và rèm cách nhiệt</td></tr>
<tr><td>Đông Nam</td><td>Căn đầu hồi</td><td>Đường Nguyễn Phước Lan, khu đô thị Hòa Xuân</td><td>Nắng sáng</td></tr>
</table>
<p>Hướng ghi theo la bàn trên mặt bằng tầng 22 của chủ đầu tư. Với hướng view penthouse Spana Tower, căn góc có thể nhìn hai mặt, nên khi nhận mặt bằng anh chị hỏi rõ mặt chính (phòng khách, ban công) quay hướng nào.</p>

<h2>Mặt Tây Nam tòa S1: view sông Cẩm Lệ thượng nguồn</h2>
<!--hh-img:img/spana-tower/penthouse-spana-tower-huong-tay-nam-song-cam-le.jpg|Hướng view penthouse Spana Tower mặt Tây Nam: sông Cẩm Lệ thượng nguồn, cầu Cẩm Lệ (flycam thực tế 16/12/2026)-->
<p>Ở mặt Tây Nam, hướng view penthouse Spana Tower đẹp nhất là cảnh sông. Mặt dài tòa S1 quay về Tây Nam, nhìn dọc dòng sông Cẩm Lệ về phía thượng nguồn, thấy cầu Cẩm Lệ và xa hơn là hướng sân bay. Đây là cảnh sông rộng, ít công trình cao chắn trước, buổi chiều có hoàng hôn trên mặt nước. Đổi lại, mặt Tây Nam nhận nắng chiều trực tiếp, nhất là mùa hè; nên dự trù kính hộp hoặc phim cách nhiệt, rèm hai lớp cho mảng kính cao 6 – 7 m.</p>
<p>Theo bảng giá tầng 22 tòa S1 tháng 12/2026 mà Hiệp đã phân tích trong bài <a href="/gia-penthouse-spana-tower-tang-22/">giá penthouse Spana Tower tầng 22</a>, cùng căn 1PN 53,3 m² thông thủy, dãy Tây Nam có giá cao hơn dãy Đông Bắc trên 1 tỷ đồng. Bảng giá không ghi lý do, nhưng hướng view penthouse Spana Tower ra sông là yếu tố dễ thấy nhất.</p>

<h2>Mặt Đông Bắc tòa S2: ngã ba sông, Ngũ Hành Sơn và biển</h2>
<!--hh-img:img/spana-tower/penthouse-spana-tower-ban-cong-huong-dong-bac.jpg|Ban công hướng Đông Bắc: view sông, Ngũ Hành Sơn và biển từ penthouse tầng 22 Spana Tower (phối cảnh)-->
<p>Mặt Đông Bắc là hướng view penthouse Spana Tower nhìn xa nhất về phía biển. Phần lớn mặt dài tòa S2 quay về Đông Bắc và Đông, nhìn ra ngã ba sông, các ngọn Ngũ Hành Sơn và dải biển Mỹ Khê phía xa (khoảng 4 km đường chim bay). Hướng này đón nắng sáng, chiều mát, hợp người ở thật muốn mở cửa ban công nhiều. Mẫu 1PN+ phổ biến nhất (52,3 m² tầng dưới, làm lửng thêm 36 m²) có nhiều căn nằm ở mặt này.</p>
<p>Nếu anh chị cần cả view lẫn nắng dễ chịu, mặt Đông Bắc thường là lựa chọn cân bằng nhất trong các hướng view penthouse Spana Tower.</p>

<h2>Căn góc đầu sông và căn đầu hồi Đông Nam</h2>
<p><strong>Căn góc đầu sông</strong> (Tây Bắc, Bắc) có hướng view penthouse Spana Tower thoáng nhất: hai mặt, nhìn sông Cẩm Lệ về phía trung tâm thành phố và cụm cao ốc Đà Nẵng Downtown. Mẫu 3PN góc (74,7 m² tầng dưới, lửng gợi ý 50,5 m²) thuộc nhóm này, nhìn được cả sông, Downtown, biển và hướng sân bay. Số căn 3PN cả tầng 22 chỉ 5 căn, nên căn góc thường được giữ chỗ sớm.</p>
<!--hh-img:img/spana-tower/penthouse-spana-tower-huong-dong-nam-hoa-xuan.jpg|Hướng Đông Nam từ Spana Tower: hai tòa S1, S2 hai bên đường dẫn cầu Hòa Xuân, khu Hòa Xuân phía sau (flycam thực tế 16/12/2026)-->
<p><strong>Căn đầu hồi Đông Nam</strong> là hướng view penthouse Spana Tower kín đáo hơn, nhìn về đường Nguyễn Phước Lan và khu đô thị Hòa Xuân, không phải cảnh sông nhưng tránh được nắng chiều. Mẫu 2PN đầu hồi (75,6 m² tầng dưới, làm lửng thành khoảng 127,9 m²) nhìn Đông Bắc và Đông Nam, hợp gia đình có con nhỏ cần phòng ngủ yên tĩnh.</p>

<h2>Chọn penthouse tòa S1 hay S2?</h2>
<p>Mỗi tòa có hướng view penthouse Spana Tower riêng, nên câu hỏi chọn tòa thực chất là chọn hướng.</p>
<ul>
<li><strong>Tòa S1 (27 căn):</strong> nhiều căn 1PN cùng cỡ khoảng 53 m² chạy dọc hai dãy, căn 2PN ở đầu hồi. Dãy Tây Nam nhìn sông thượng nguồn; dãy còn lại giá mềm hơn. Hợp người muốn chọn đúng view sông và chấp nhận xử lý nắng chiều.</li>
<li><strong>Tòa S2 (25 căn):</strong> đa dạng hơn, có studio 33,7 m², 1PN+ và căn 2PN, 3PN góc đến khoảng 90 m². Mặt dài nhìn Đông Bắc ra ngã ba sông, Ngũ Hành Sơn. Hợp người ở thật cần nắng sáng, gia đình đông người cần căn lớn.</li>
</ul>
<p>Cả hai tòa dùng chung tiện ích tầng 2 (bể bơi, gym, khu trẻ em, co-working) và shophouse khối đế. Chi tiết loại căn từng tòa có trong bài <a href="/penthouse-spana-tower/">penthouse Spana Tower</a>; cách làm tầng lửng xem bài <a href="/can-duplex-spana-tower/">căn duplex Spana Tower</a>.</p>

<h2>View sẽ thay đổi thế nào khi cầu Hòa Xuân mở rộng?</h2>
<p>Ngày 25/8/2026, Đà Nẵng khởi công cụm nút giao cầu Hòa Xuân: thêm một cầu mới dài 303,5 m, rộng 14 m phía hạ lưu cầu hiện hữu và hầm chui ở các nút Cách Mạng Tháng Tám, Thăng Long, thời gian thi công khoảng 730 ngày, theo <a href="https://viettimes.vn/da-nang-khoi-cong-cum-nut-giao-thong-cau-hoa-xuan-gan-1400-ty-dong-post204959.html" target="_blank" rel="noopener">VietTimes</a>. Với hướng view penthouse Spana Tower về phía cầu, anh chị sẽ thấy công trường trong giai đoạn thi công, sau đó là hai cây cầu song song. Khi so hướng view penthouse Spana Tower, nên tính cả thay đổi này.</p>
<p>Dòng penthouse tầng đỉnh của Spana, Cora, S-Light được Sun Property mở bán giới hạn từ tháng 8/2026, theo <a href="https://dantri.com.vn/bat-dong-san/sun-property-ra-mat-dong-penthouse-shophouse-khoi-de-gioi-han-tai-nam-trung-tam-da-nang-20260811094649419.htm" target="_blank" rel="noopener">Dân trí</a>. Giá tham khảo chỉ từ khoảng 3,72 tỷ (phiếu tính giá 12/2026), chênh theo dãy và hướng view penthouse Spana Tower.</p>

<h2>Cần hỏi gì về hướng view penthouse Spana Tower trước khi đặt chỗ?</h2>
<ul>
<li>Mặt chính của căn (phòng khách, ban công) quay hướng nào theo la bàn trên mặt bằng tầng 22.</li>
<li>Căn nằm mặt ngoài hay mặt trong trục đường giữa hai tòa; có nhìn thẳng sang tòa đối diện không.</li>
<li>Vị trí mảng kính thông tầng và ban công sau khi làm tầng lửng; phần lửng có che bớt view phòng khách không.</li>
<li>Chênh lệch giá giữa căn view sông và căn cùng diện tích ở dãy khác.</li>
</ul>

<h2>Nhận định của Hoàng Hiệp</h2>
<p>Với hướng view penthouse Spana Tower, Hiệp thường khuyên chọn hướng trước, diện tích sau, vì diện tích có thể bù bằng tầng lửng còn hướng thì không đổi được. Người ở thật nên ưu tiên mặt Đông Bắc tòa S2 hoặc căn đầu hồi Đông Nam để tránh nắng chiều; người thích view sông rộng và hoàng hôn thì chọn mặt Tây Nam tòa S1, nhưng tính thêm chi phí kính cách nhiệt. Căn góc đầu sông ít và thoáng nhất, nên quyết sớm nếu đã ưng.</p>
<p>Hướng view penthouse Spana Tower chỉ thật sự rõ khi đặt mặt bằng tầng 22 cạnh ảnh flycam từng hướng. Thông tin chung của dự án xem tại trang <a href="/du-an/spana-tower/">Spana Tower</a>.</p>
<p>Anh chị cần mặt bằng tầng 22 có ghi hướng từng căn, ảnh flycam từng mặt và căn còn trống trong ngày, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi hoặc Zalo).</p>
<p class="src">Nguồn: mặt bằng tầng 22, layout duplex gợi ý và phiếu tính giá 12/2026 của chủ đầu tư; ảnh flycam thực tế 16/12/2026; VietTimes, Dân trí. Thông tin tham khảo, số chính thức theo hợp đồng mua bán.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Hướng view penthouse Spana Tower: 4 mặt tầng 22',
			'desc'      => 'Hướng view penthouse Spana Tower tầng 22 chân cầu Hòa Xuân, Đà Nẵng: 4 mặt nhìn sông Cẩm Lệ, Ngũ Hành Sơn, nắng gió và nên chọn S1 hay S2.',
			'points'    => array(
				'Hướng view penthouse Spana Tower: 52 căn tầng 22, tòa S1 27 căn, tòa S2 25 căn, không có căn nào phía trên',
				'Mặt Tây Nam tòa S1 nhìn sông Cẩm Lệ thượng nguồn nhưng nắng chiều; mặt Đông Bắc tòa S2 nhìn ngã ba sông, Ngũ Hành Sơn, nắng sáng',
				'Hướng view penthouse Spana Tower ở căn góc đầu sông nhìn trung tâm và Downtown; căn đầu hồi Đông Nam nhìn khu Hòa Xuân',
				'Giá tham khảo chỉ từ khoảng 3,72 tỷ (12/2026), chênh theo dãy và hướng',
			),
			'faq'       => array(
				array( 'Hướng view penthouse Spana Tower nào nhìn sông Cẩm Lệ?', 'Mặt Tây Nam tòa S1 nhìn sông Cẩm Lệ phía thượng nguồn; các căn góc đầu sông nhìn sông về phía trung tâm thành phố và Đà Nẵng Downtown.' ),
				array( 'Hướng view penthouse Spana Tower nào ít nắng?', 'Mặt Đông Bắc tòa S2 và căn đầu hồi Đông Nam đón nắng sáng, chiều mát. Mặt Tây Nam nhận nắng chiều nên cần kính và rèm cách nhiệt.' ),
				array( 'Nên chọn penthouse tòa S1 hay S2?', 'Tòa S1 nhiều căn 1PN khoảng 53 m², dãy Tây Nam view sông. Tòa S2 đa dạng hơn, có studio đến căn góc khoảng 90 m², mặt dài nhìn Đông Bắc. Chọn theo hướng trước, diện tích sau.' ),
				array( 'Hướng view có làm giá penthouse Spana Tower chênh nhau không?', 'Có. Theo bảng giá tầng 22 tòa S1 tháng 12/2026, cùng căn 1PN 53,3 m² dãy Tây Nam cao hơn dãy Đông Bắc trên 1 tỷ. Liên hệ Hoàng Hiệp 0904 567 009 để nhận giá từng căn.' ),
			),
		),
		'sources'  => array(
			'https://viettimes.vn/da-nang-khoi-cong-cum-nut-giao-thong-cau-hoa-xuan-gan-1400-ty-dong-post204959.html',
			'https://dantri.com.vn/bat-dong-san/sun-property-ra-mat-dong-penthouse-shophouse-khoi-de-gioi-han-tai-nam-trung-tam-da-nang-20260811094649419.htm',
		),
	);

	/* ---------------- 30/12 – loạt bài dự án đang mở bán: hiyori-aqua-tower (NHÁP chờ anh Hiệp "đăng", giờ dự kiến 01/01/2027 11:30) ---------------- */
	$posts[] = array(
		'slug'     => 'vi-tri-hiyori-aqua-tower',
		'title'    => 'Vị trí HIYORI Aqua Tower: chân bán đảo Sơn Trà, đi bộ ra biển, cách cầu Rồng khoảng 5,6 km',
		'excerpt'  => 'HIYORI Aqua Tower nằm ở góc Lê Đức Thọ – Ngô Cao Lãng, Thọ Quang, ngay cửa ngõ lên bán đảo Sơn Trà: đi bộ khoảng 5 phút ra biển, cách cầu Rồng khoảng 5,6 km, sân bay khoảng 8 km (đường chim bay, tham khảo).',
		'keyword'  => 'vị trí HIYORI Aqua Tower',
		'keywords_extra' => array( 'HIYORI Aqua Tower Sơn Trà', 'căn hộ chân bán đảo Sơn Trà', 'tiện ích quanh HIYORI Aqua Tower' ),
		'project'  => 'hiyori-aqua-tower',
		'schedule' => '2027-01-01 11:30', // anh Hiệp duyệt "đăng" 30/12/2026.
		'category' => 'Tin dự án',
		'tags'     => array( 'Sơn Trà', 'Vị trí', 'Căn hộ Đà Nẵng', 'Du lịch Đà Nẵng' ),
		'image'    => 'plugin:img/du-an-bia/hiyori-aqua-tower.jpg',
		'image_alt' => 'Vị trí HIYORI Aqua Tower ở góc Lê Đức Thọ – Ngô Cao Lãng, chân bán đảo Sơn Trà, Đà Nẵng',
		'content'  => <<<'HTML'
<p><strong>Vị trí HIYORI Aqua Tower</strong> là lô 03 khu A2-1, góc đường Lê Đức Thọ – Ngô Cao Lãng, phường Thọ Quang (cũ), quận Sơn Trà, Đà Nẵng – ngay chân bán đảo Sơn Trà, đi bộ khoảng 5 phút ra biển. Đây là dự án căn hộ chuẩn Nhật thứ hai của Sun Frontier tại Sơn Trà, cao 25 tầng, 2 tầng hầm với 202 căn hộ sở hữu lâu dài, cất nóc tháng 9/2026 và dự kiến bàn giao quý 2/2027.</p>
<p>Nhiều khách hỏi căn hộ ở Thọ Quang có xa trung tâm không, đi chợ, đi học, đi bệnh viện thế nào. Bài này đặt vị trí HIYORI Aqua Tower lên bản đồ: khoảng cách tới các điểm quen thuộc, lợi thế sát bán đảo, và những điều cần biết nếu sống hoặc cho thuê ở đây.</p>
<!--hh-featured-->
<h2>Vị trí HIYORI Aqua Tower nằm ở đâu trên bản đồ Đà Nẵng?</h2>
<p>Khu Mân Thái – Thọ Quang là phần nối bán đảo Sơn Trà với đất liền, nằm ở phía đông bắc thành phố. Vị trí HIYORI Aqua Tower vì thế nằm ở đúng điểm chuyển giữa khu dân cư Sơn Trà và vùng rừng – biển của bán đảo: phía sau là núi, phía trước là vịnh và trục biển.</p>
<p>Theo bài giới thiệu dự án trên <a href="https://thanhnien.vn/hiyori-aqua-tower-can-ho-phong-cach-nhat-ban-tai-ban-dao-son-tra-185260214160905684.htm" target="_blank" rel="noopener">Báo Thanh Niên</a>, tòa nhà tọa lạc chân bán đảo Sơn Trà, gần 80% căn hộ hướng biển và hướng núi, mỗi tầng chỉ bố trí 8 căn. Dự án kết nối tới trục biển Võ Nguyên Giáp, trung tâm thành phố và các điểm du lịch. Trang dự án ghi thêm hướng nhìn biển Mỹ Khê, cầu Rồng và khu vực bắn pháo hoa quốc tế trên sông Hàn.</p>
<!--hh-img:img/du-an-bia/hiyori-aqua-tower.jpg|Vị trí HIYORI Aqua Tower: tòa 25 tầng ở góc Lê Đức Thọ – Ngô Cao Lãng, chân bán đảo Sơn Trà-->

<h2>Khoảng cách từ HIYORI Aqua Tower tới các tiện ích quanh</h2>
<p>Bảng dưới lấy theo bản đồ trên trang <a href="/du-an/hiyori-aqua-tower/">HIYORI Aqua Tower</a>. Khoảng cách tính theo đường chim bay, thời gian theo tài liệu dự án, nên chỉ để tham khảo; đường đi thực tế sẽ dài hơn tùy tuyến.</p>
<table>
<tr><th>Điểm đến</th><th>Nhóm</th><th>Khoảng cách / thời gian (tham khảo)</th></tr>
<tr><td>Bãi biển gần nhất</td><td>Biển</td><td>Khoảng 5 phút đi bộ</td></tr>
<tr><td>Vincom Ngô Quyền</td><td>Mua sắm</td><td>Khoảng 4,6 km</td></tr>
<tr><td>Biển Mỹ Khê</td><td>Biển</td><td>Khoảng 5 km</td></tr>
<tr><td>THPT Phan Châu Trinh</td><td>Giáo dục</td><td>Khoảng 5,2 km</td></tr>
<tr><td>Bệnh viện C Đà Nẵng</td><td>Y tế</td><td>Khoảng 5,5 km</td></tr>
<tr><td>Cầu Rồng</td><td>Trung tâm</td><td>Khoảng 5,6 km</td></tr>
<tr><td>Sân bay quốc tế Đà Nẵng</td><td>Sân bay</td><td>Khoảng 8 km, khoảng 15 phút</td></tr>
<tr><td>Bán đảo Sơn Trà, chùa Linh Ứng</td><td>Điểm đến</td><td>Khoảng 20 phút</td></tr>
</table>
<p>Nhìn bảng, vị trí HIYORI Aqua Tower mạnh nhất ở biển và bán đảo, còn trung tâm hành chính, trường lớn, bệnh viện lớn đều cách khoảng 5 km. Người đi làm hằng ngày ở Hải Châu nên tính quãng qua sông, còn người làm ở Sơn Trà hoặc làm việc từ xa sẽ thấy khoảng cách này nhẹ nhàng.</p>

<h2>Sống sát bán đảo Sơn Trà: được gì mỗi ngày?</h2>
<p>Lợi thế khác biệt nhất của vị trí HIYORI Aqua Tower là bán đảo Sơn Trà gần như ở sau nhà. Bán đảo là rừng đặc dụng được bảo tồn, có chùa Linh Ứng Bãi Bụt với tượng Quan Âm cao 67 m, đỉnh Bàn Cờ cao khoảng 700 m và đàn voọc chà vá chân nâu. Cư dân có thể đi dạo, đạp xe hay chạy bộ buổi sáng mà không phải băng qua thành phố.</p>
<p>Theo kinh nghiệm người địa phương trong bài <a href="https://danangstay.com.vn/vi/son-tra-ban-dao-hoang-so-cach-pho-muoi-phut-vi/" target="_blank" rel="noopener">bán đảo Sơn Trà và cách đi</a> của DanangStay, khung đẹp nhất để lên bán đảo là sáng sớm, khoảng 6 – 9 giờ, khi trời mát và voọc hoạt động nhiều. Cung đường Hoàng Sa ven biển phía nam dễ đi nhất, hợp gia đình và người lớn tuổi; mùa mưa bão các tuyến lên núi có thể tạm đóng, nên xem thông báo trước khi đi.</p>
<p>Ngay dưới chân bán đảo là khu Mân Thái, làng chài cũ với thuyền thúng và dãy quán hải sản – nơi người Đà Nẵng hay kết thúc một vòng Sơn Trà. Với cư dân HIYORI Aqua Tower, đây là chỗ đi bộ hoặc đi xe vài phút để ăn tối, đón khách hay ngắm ghe về lúc bình minh. Hành trình chi tiết lên chùa Linh Ứng, Bàn Cờ xem thêm bài <a href="/sun-saphia-residence-di-son-tra/">lịch trình nửa ngày đi bán đảo Sơn Trà</a>.</p>

<h2>Vị trí HIYORI Aqua Tower và quy hoạch giữ rừng Sơn Trà</h2>
<p>Bài Thanh Niên nêu quỹ đất trên bán đảo Sơn Trà bị giới hạn bởi các tiêu chí môi trường nghiêm ngặt, mỗi dự án phải đáp ứng yêu cầu khắt khe về chỉ tiêu xây dựng. Năm 2026, Đà Nẵng còn hủy quy hoạch khu biệt thự Sơn Trà 25,6 ha để giữ nguyên rừng (xem bài <a href="/huy-quy-hoach-khu-biet-thu-son-tra/">Đà Nẵng hủy quy hoạch khu biệt thự Sơn Trà</a>).</p>
<p>Với người mua, điều này có hai mặt. Mặt được: rừng và cảnh quan sau lưng vị trí HIYORI Aqua Tower khó bị thay bằng công trình lớn. Mặt cần biết: nguồn căn hộ mới quanh chân bán đảo ít, chủ yếu đến từ vài dự án như HIYORI Aqua Tower và <a href="/du-an/hiyori-garden-tower/">Hiyori Garden Tower</a> cùng nhà phát triển. Anh chị muốn xem các sản phẩm khác trong quận có thể tham khảo mục <a href="/mua-ban/son-tra/">mua bán nhà đất Sơn Trà</a>.</p>

<h2>Vị trí HIYORI Aqua Tower hợp với ai?</h2>
<table>
<tr><th>Nhu cầu</th><th>Mức hợp</th><th>Lý do</th></tr>
<tr><td>Gia đình thích biển, núi, không khí yên tĩnh</td><td>Rất hợp</td><td>Đi bộ ra biển, sát bán đảo, mỗi tầng chỉ 8 căn</td></tr>
<tr><td>Người làm việc từ xa, người nước ngoài sống dài hạn</td><td>Hợp</td><td>Cảnh quan, hải sản Mân Thái, cách sân bay khoảng 8 km</td></tr>
<tr><td>Đi làm hằng ngày ở trung tâm Hải Châu</td><td>Cân nhắc</td><td>Cầu Rồng, bệnh viện, trường lớn cách khoảng 5 – 5,6 km đường chim bay</td></tr>
<tr><td>Mua để cho thuê</td><td>Cần tính kỹ</td><td>Chưa bàn giao nên chưa có giá thuê thực tế của dự án</td></tr>
</table>
<p>Về cho thuê, tòa cùng nhà phát triển là Hiyori Garden Tower đã vận hành nhiều năm và có mặt bằng giá thuê tham khảo; so sánh hai tòa xem tại bài <a href="/hiyori-garden-tower-hiyori-aqua-tower-da-nang/">Hiyori Garden Tower và Hiyori Aqua Tower</a>. Hiyori Garden Tower cách biển Mỹ Khê khoảng 1 km, còn vị trí HIYORI Aqua Tower nghiêng về bán đảo và vùng biển phía bắc, nên tệp khách thuê của hai tòa có thể khác nhau.</p>

<h2>Tiến độ và pháp lý đi kèm vị trí HIYORI Aqua Tower</h2>
<p>Dự án khởi công ngày 10/9/2024, thi công tới tầng 25 và cất nóc tháng 9/2026, dự kiến bàn giao quý 2/2027 với nội thất liền tường. Thanh Niên cho biết nhà ở hình thành trong tương lai tại HIYORI Aqua Tower đã đủ điều kiện được bán. Người Việt Nam được sở hữu lâu dài, cấp sổ hồng từng căn. Chủ đầu tư là Công ty TNHH Aqua Tower, Sun Frontier Đà Nẵng phát triển dự án, DINCO thi công.</p>

<h2>Nhận định của Hoàng Hiệp</h2>
<p>Khi đưa khách ra góc Lê Đức Thọ – Ngô Cao Lãng, Hiệp thường đi thêm một vòng Mân Thái và chân đường Hoàng Sa trước khi xem bản vẽ. Vị trí HIYORI Aqua Tower đáng giá nhất ở cảm giác sống: mở cửa là thấy núi Sơn Trà, đi bộ là ra biển. Đổi lại, ai cần đưa con đi học hay đi làm ở Hải Châu mỗi ngày nên chạy thử quãng đường vào giờ cao điểm.</p>
<p>Trước khi chọn căn, anh chị nên hỏi rõ:</p>
<ul>
<li>Căn nằm hướng biển hay hướng núi – gần 80% căn có một trong hai hướng, phần còn lại nhìn về đâu.</li>
<li>Tầng và hướng nào nhìn được cầu Rồng, sông Hàn hay bán đảo.</li>
<li>Mốc bàn giao, tiêu chuẩn nội thất liền tường và lịch thanh toán của đợt đang bán.</li>
</ul>
<p>Anh chị cần mặt bằng tầng, bảng giá hay hẹn xem thực tế vị trí HIYORI Aqua Tower, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi hoặc Zalo).</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Vị trí HIYORI Aqua Tower: 5 phút đi bộ ra biển Sơn Trà',
			'desc'      => 'Vị trí HIYORI Aqua Tower ở Thọ Quang, chân bán đảo Sơn Trà, Đà Nẵng: đi bộ ra biển, cách cầu Rồng 5,6 km, sân bay 8 km. Xem khoảng cách và hợp với ai.',
			'points'    => array(
				'Vị trí HIYORI Aqua Tower: lô 03 khu A2-1, góc Lê Đức Thọ – Ngô Cao Lãng, Thọ Quang (cũ), Sơn Trà – chân bán đảo Sơn Trà',
				'Đi bộ khoảng 5 phút ra biển; cách Vincom Ngô Quyền khoảng 4,6 km, cầu Rồng khoảng 5,6 km, sân bay khoảng 8 km (đường chim bay, tham khảo)',
				'Gần 80% căn hướng biển hoặc núi, mỗi tầng 8 căn; cất nóc 9/2026, dự kiến bàn giao quý 2/2027',
			),
			'faq'       => array(
				array( 'Vị trí HIYORI Aqua Tower ở đâu?', 'Dự án nằm tại lô 03 khu A2-1, góc đường Lê Đức Thọ – Ngô Cao Lãng, phường Thọ Quang (cũ), quận Sơn Trà, Đà Nẵng, ngay chân bán đảo Sơn Trà.' ),
				array( 'Từ HIYORI Aqua Tower ra biển bao xa?', 'Theo tài liệu dự án, đi bộ khoảng 5 phút ra bãi biển gần nhất; biển Mỹ Khê cách khoảng 5 km đường chim bay (tham khảo).' ),
				array( 'Vị trí HIYORI Aqua Tower có xa trung tâm không?', 'Cầu Rồng cách khoảng 5,6 km, Vincom Ngô Quyền khoảng 4,6 km, Bệnh viện C khoảng 5,5 km và sân bay khoảng 8 km theo đường chim bay; đường thực tế dài hơn tùy tuyến.' ),
			),
		),
		'sources'  => array(
			'https://thanhnien.vn/hiyori-aqua-tower-can-ho-phong-cach-nhat-ban-tai-ban-dao-son-tra-185260214160905684.htm',
			'https://cafef.vn/hoan-thanh-cat-noc-chung-cu-thap-dai-duong-aqua-tower-188260930152446816.chn',
			'https://hiephoangmt.com/du-an/hiyori-aqua-tower/',
		),
	);

	/* ---------------- 30/12 – loạt bài dự án đang mở bán: dat-nen-con-dau-hoa-xuan (NHÁP chờ anh Hiệp "đăng", giờ dự kiến 01/01/2027 17:30) ---------------- */
	$posts[] = array(
		'slug'     => 'tien-ich-quanh-dat-nen-con-dau',
		'title'    => 'Tiện ích quanh đất nền Cồn Dầu Hòa Xuân: trường tiểu học ngay trong khu, THPT, Aeon Mall và cụm nút giao cầu Hòa Xuân',
		'excerpt'  => 'Đất nền Cồn Dầu (Hòa Xuân, Cẩm Lệ) có gì xung quanh: trường tiểu học công lập 13.655 m² ngay trong khu, THPT 50 lớp, Aeon Mall Hòa Xuân gần 127.000 m² sàn, cụm nút giao cầu Hòa Xuân hơn 1.378 tỷ. Tiện ích nào đã có, tiện ích nào còn chờ.',
		'keyword'  => 'tiện ích quanh đất nền Cồn Dầu',
		'keywords_extra' => array( 'đất nền Cồn Dầu Hòa Xuân', 'trường học gần đất nền Cồn Dầu', 'đất nền gần Aeon Mall Hòa Xuân', 'hạ tầng Hòa Xuân Cẩm Lệ' ),
		'project'  => 'dat-nen-con-dau-hoa-xuan',
		'schedule' => '2027-01-01 17:30', // anh Hiệp duyệt "đăng" 30/12/2026.
		'category' => 'Tin dự án',
		'tags'     => array( 'Hòa Xuân', 'Hạ tầng Đà Nẵng', 'Tiện ích', 'Trường học' ),
		'image'    => 'plugin:img/mat-bang-3d/ban-do-lo-neo-city-con-dau.jpg',
		'image_alt' => 'Tiện ích quanh đất nền Cồn Dầu: sơ đồ các khối lô trên ảnh vệ tinh khu Hòa Xuân ven sông Cẩm Lệ',
		'content'  => <<<'HTML'
<p><strong>Tiện ích quanh đất nền Cồn Dầu</strong> là câu hỏi đầu tiên của nhiều gia đình khi xem lô ở phân khu này: con học ở đâu, đi chợ, siêu thị ở đâu, ra trung tâm mất bao lâu. Đất nền Cồn Dầu thuộc Khu đô thị sinh thái Hòa Xuân (Sun NeO City) của Sun Group, ở khu Cồn Dầu, phường Hòa Xuân (cũ), Cẩm Lệ, Đà Nẵng, quy mô khoảng 600 lô, diện tích từ 100 m²/lô.</p>
<p>Bài này gom các tiện ích quanh đất nền Cồn Dầu đã có thông tin chính thức, chia rõ cái nào đang dùng được, cái nào mới ở bước chủ trương, để anh chị không trả giá cho một tiện ích còn trên giấy.</p>
<!--hh-featured-->
<h2>Tiện ích quanh đất nền Cồn Dầu: tóm tắt nhanh</h2>
<table>
<tr><th>Tiện ích</th><th>Vị trí so với khu Cồn Dầu</th><th>Tình trạng (12/2026)</th></tr>
<tr><td>Trường Tiểu học Hòa Xuân (công lập)</td><td>Ngay trong lõi khu, giáp Lê Sỹ – Cồn Dầu 18 – Đỗ Quỳ</td><td>Có chủ trương đầu tư (9/2026, theo thông tin đang chia sẻ)</td></tr>
<tr><td>Trường mầm non</td><td>Khu đất phía sau trường tiểu học</td><td>Dự kiến, chưa có quyết định đầu tư</td></tr>
<tr><td>Trường THPT Hòa Xuân</td><td>Cùng phường Hòa Xuân</td><td>Có quyết định chủ trương đầu tư 14/12/2026</td></tr>
<tr><td>Aeon Mall Hòa Xuân</td><td>Cùng phường Hòa Xuân</td><td>Đã dựng cổng công trường, đang san nền</td></tr>
<tr><td>Cụm nút giao cầu Hòa Xuân</td><td>Đầu cầu phía trung tâm, cửa ngõ của khu</td><td>Khởi công 25/8/2026, thi công dự kiến 730 ngày</td></tr>
<tr><td>Công viên, sông Cẩm Lệ</td><td>Công viên ngay cạnh trường; sông cách vài phút</td><td>Đang sử dụng</td></tr>
</table>
<p>Thông tin chung về phân khu, mặt bằng và giá tham khảo xem tại trang <a href="/du-an/dat-nen-con-dau-hoa-xuan/">đất nền Cồn Dầu Hòa Xuân</a>. Phần dưới đi qua từng nhóm tiện ích quanh đất nền Cồn Dầu theo thứ tự gia đình hay hỏi.</p>

<h2>Trường học: tiểu học ngay trong khu, THPT cùng phường</h2>
<p>Điểm đáng chú ý nhất trong các tiện ích quanh đất nền Cồn Dầu là trường tiểu học công lập nằm ngay trong lõi khu dân cư. Khu đất trường rộng 13.655 m², ba mặt giáp các đường Lê Sỹ, Cồn Dầu 18 và Đỗ Quỳ; xung quanh là các đường Cồn Dầu 12, 16, 17, 19 và Lê Quang Chi. Phương án kiến trúc đang được giới thiệu có khối lớp học, bể bơi trong nhà thi đấu và sân chào cờ trung tâm. Chi tiết xem bài <a href="/truong-tieu-hoc-cong-lap-hoa-xuan/">trường tiểu học công lập Hòa Xuân</a>.</p>
<!--hh-img:img/tin-tuc/truong-tieu-hoc-hoa-xuan-vi-tri-ban-do.jpg|Tiện ích quanh đất nền Cồn Dầu: vị trí Trường Tiểu học Hòa Xuân và khu đất dự kiến trường mầm non (nền bản đồ OpenStreetMap)-->
<p>Khu đất phía sau trường tiểu học dự kiến làm trường mầm non (theo thông tin đang chia sẻ, chưa có quyết định đầu tư). Trường học ở đây nằm trong đề án trường lớp công lập giai đoạn 2026 – 2030 với tổng kinh phí gần 28.500 tỷ đồng mà HĐND thành phố đã thông qua, theo <a href="https://vov.vn/xa-hoi/da-nang-dau-tu-gan-28500-ty-dong-xay-dung-nang-cap-truong-hoc-thiet-bi-day-hoc-post1320232.vov" target="_blank" rel="noopener">VOV</a>.</p>
<p>Ở bậc THPT, tiện ích quanh đất nền Cồn Dầu có thêm một trường mới: ngày 14/12/2026, UBND TP Đà Nẵng ban hành quyết định chủ trương đầu tư một trường THPT tại phường Hòa Xuân, quy mô 50 lớp, khoảng 2.250 học sinh, khu đất 34.000 m², tổng mức đầu tư khoảng 190,74 tỷ đồng. Quyết định chưa nêu mốc khởi công. Xem thêm bài <a href="/truong-thpt-hoa-xuan/">trường THPT Hòa Xuân</a>.</p>

<h2>Mua sắm: Aeon Mall Hòa Xuân đang san nền</h2>
<p>Tiện ích thương mại lớn nhất trong danh sách tiện ích quanh đất nền Cồn Dầu là Aeon Mall Hòa Xuân, cùng phường. Theo thiết kế giới thiệu, công trình có 1 tầng hầm, 5 tầng cao, tổng sàn gần 127.000 m² trên khu đất khoảng 101.800 m², vốn hơn 4.300 tỷ đồng. Theo <a href="https://cafeland.vn/tin-tuc/he-lo-moc-khoi-cong-aeon-mall-hon-4300-ty-tai-da-nang-155717.html" target="_blank" rel="noopener">CafeLand</a>, thành phố yêu cầu chủ đầu tư hoàn tất thủ tục để khởi công trong tháng 11/2026.</p>
<p>Đến giữa tháng 12/2026, khu đất đã rào, dựng cổng công trường và đang san nền, chưa có thông tin chính thức về lễ khởi công. Từ khởi công đến khai trương một trung tâm cỡ này thường mất vài năm, nên hiện tại, nhóm tiện ích quanh đất nền Cồn Dầu về mua sắm vẫn là chợ, siêu thị ở các khu dân cư hiện hữu quanh Hòa Xuân. Thông số đầy đủ xem bài <a href="/aeon-mall-hoa-xuan/">Aeon Mall Hòa Xuân</a>.</p>

<h2>Đi lại: cầu Hòa Xuân, cụm nút giao mới và các trục lớn</h2>
<p>Khu đô thị sinh thái Hòa Xuân kết nối trung tâm qua cầu Hòa Xuân, cầu Nguyễn Tri Phương và trục đường 29/3, Võ Chí Công. Kết nối là nhóm tiện ích quanh đất nền Cồn Dầu ảnh hưởng nhiều nhất tới việc đi làm hằng ngày. Trang dự án ghi thời gian di chuyển tham khảo từ khu Cồn Dầu như sau:</p>
<table>
<tr><th>Điểm đến</th><th>Thời gian tham khảo</th></tr>
<tr><td>Sân bay quốc tế Đà Nẵng</td><td>Khoảng 10 phút</td></tr>
<tr><td>Trung tâm thành phố</td><td>Khoảng 15 phút</td></tr>
<tr><td>Biển Mỹ Khê</td><td>Khoảng 20 phút</td></tr>
<tr><td>Phố cổ Hội An</td><td>Khoảng 40 phút</td></tr>
</table>
<p>Hạ tầng giao thông đáng theo dõi nhất là cụm nút giao cầu Hòa Xuân: tổng vốn hơn 1.378 tỷ đồng, khởi công ngày 25/8/2026, thi công dự kiến 730 ngày, bổ sung cầu mới phía hạ lưu và 2 hầm chui. Từ 31/10/2026, giao thông quanh chân cầu được phân luồng, xe tải trên 2,5 tấn bị cấm trong khu vực hạn chế, theo <a href="https://tuoitre.vn/da-nang-phan-luong-giao-thong-khu-vuc-cau-hoa-xuan-tu-31-10-nhung-tuyen-nao-bi-cam-100261028105103169.htm" target="_blank" rel="noopener">Tuổi Trẻ</a>. Tác động dài hạn xem bài <a href="/cum-nut-giao-cau-hoa-xuan-bat-dong-san-nam-da-nang/">cụm nút giao cầu Hòa Xuân</a>.</p>
<p>Trong thời gian thi công, người ở Cồn Dầu đi qua cầu giờ cao điểm nên tính thêm thời gian. Khi nút giao xong, đây là tiện ích quanh đất nền Cồn Dầu có tác động rõ nhất tới việc đi lại hằng ngày.</p>

<h2>Công viên, sông Cẩm Lệ và khu thể thao</h2>
<p>Phía Bắc khu trường tiểu học là công viên cây xanh có lối dạo vòng tròn, nằm giữa các khối lô. Từ khu trường ra đường Hoàng Thế Thiện và sông Cẩm Lệ chỉ vài phút. Cùng khu vực, thành phố đã phê duyệt chủ trương đầu tư hạ tầng Khu liên hợp thể dục thể thao Hòa Xuân, tổng mức hơn 233,7 tỷ đồng, thực hiện giai đoạn 2025 – 2029.</p>
<p>Công viên và mặt sông là nhóm tiện ích quanh đất nền Cồn Dầu đã dùng được ngay. Lô nhìn ra công viên thường được khách hỏi nhiều, nhưng anh chị nên đứng tại lô vào buổi chiều để xem hướng nắng và mức ồn thực tế.</p>
<!--hh-img:img/mat-bang-3d/ban-do-lo-neo-city-con-dau.jpg|Tiện ích quanh đất nền Cồn Dầu: các khối lô bao quanh công viên trung tâm, sát sông Cẩm Lệ (sơ đồ trên ảnh vệ tinh, tham khảo)-->

<h2>So với các khu đất nền lân cận ở Hòa Xuân</h2>
<p>Cùng khu đô thị sinh thái Hòa Xuân, đất nền Cồn Dầu có giá tham khảo khoảng 42 – 55 triệu/m² tùy vị trí, trong khi đất biệt thự <a href="/du-an/euro-village-2/">Euro Village 2</a> ven sông ở khoảng 80 – 105 triệu/m² (tham khảo cuối 2026). Hai khu dùng chung phần lớn tiện ích quanh đất nền Cồn Dầu như trường học, Aeon Mall và cầu Hòa Xuân, nhưng khác nhau ở quy mô lô và cảnh quan.</p>
<p>Nếu ưu tiên con đi học gần với mức vốn vừa phải, tiện ích quanh đất nền Cồn Dầu là điểm cộng đáng xem. Bảng giá theo từng khu ở Hòa Xuân có tại bài <a href="/dat-nen-hoa-xuan-2026-gia-theo-khu/">đất nền Hòa Xuân 2026 giá theo khu</a>.</p>

<h2>Kiểm tra gì về tiện ích trước khi chọn lô?</h2>
<p>Tiện ích quanh đất nền Cồn Dầu chỉ có giá trị khi khớp với lô anh chị chọn. Một số việc nên làm trước khi đặt cọc:</p>
<ul>
<li>Đo khoảng cách thật từ lô tới cổng trường (cổng chính dự kiến ở phía đường Lê Sỹ), không dựa vào lời rao "sát trường".</li>
<li>Lô sát cổng trường thuận kinh doanh dịch vụ nhưng có thể ồn và kẹt xe giờ đưa đón.</li>
<li>Xem quy hoạch chi tiết quanh lô: đất trường, đất công viên hay đất ở; cách tra cứu xem bài <a href="/kiem-tra-phap-ly-quy-hoach-nha-dat-da-nang/">kiểm tra pháp lý, quy hoạch nhà đất Đà Nẵng</a>.</li>
<li>Với trường học – tiện ích quanh đất nền Cồn Dầu được hỏi nhiều nhất – hỏi tuyến tuyển sinh tại Phòng Giáo dục hoặc UBND phường khi trường đi vào hoạt động.</li>
<li>Khi đã chọn lô và chuẩn bị xây, tham khảo bài <a href="/thu-tuc-nhan-moc-xay-dung-dat-nen-hoa-xuan/">thủ tục nhận mốc xây dựng đất nền Hòa Xuân</a>.</li>
</ul>

<h2>Nhận định của Hoàng Hiệp</h2>
<p>Khi khách nhờ Hiệp so lô ở Cồn Dầu, Hiệp mở bản đồ trường tiểu học 13.655 m² ra trước: cùng diện tích 100 m², lô cách cổng trường một khối nhà và lô ở rìa khu cho cảm giác ở rất khác với gia đình có con nhỏ. Trong các tiện ích quanh đất nền Cồn Dầu, công viên và sông Cẩm Lệ đã có thật; trường học, Aeon Mall và nút giao còn đang chạy thủ tục hoặc thi công.</p>
<p>Vì vậy, người mua để ở nên chọn lô theo nhu cầu hiện tại, xem tiện ích quanh đất nền Cồn Dầu đang dùng được là chính, xem các công trình đang chờ là phần cộng thêm về sau. Người mua dài hạn nên theo dõi mốc khởi công Aeon Mall và tiến độ cụm nút giao cầu Hòa Xuân trong năm 2027.</p>
<p>Anh chị cần sơ đồ lô, so khoảng cách một lô cụ thể tới trường, công viên hoặc lịch đi xem đất nền Cồn Dầu, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi hoặc Zalo).</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Tiện ích quanh đất nền Cồn Dầu: 2 trường, Aeon Mall',
			'desc'      => 'Tiện ích quanh đất nền Cồn Dầu, Hòa Xuân, Đà Nẵng: trường tiểu học ngay trong khu, THPT 50 lớp, Aeon Mall, nút giao cầu Hòa Xuân. Cái nào đã có?',
			'points'    => array(
				'Tiện ích quanh đất nền Cồn Dầu: trường tiểu học công lập 13.655 m² ngay trong lõi khu, giáp Lê Sỹ – Cồn Dầu 18 – Đỗ Quỳ',
				'Trường THPT Hòa Xuân 50 lớp, 2.250 học sinh có chủ trương đầu tư 14/12/2026; Aeon Mall Hòa Xuân gần 127.000 m² sàn đang san nền',
				'Cụm nút giao cầu Hòa Xuân hơn 1.378 tỷ khởi công 25/8/2026, thi công dự kiến 730 ngày',
			),
			'faq'       => array(
				array( 'Tiện ích quanh đất nền Cồn Dầu gồm những gì?', 'Trường tiểu học công lập ngay trong khu (dự kiến thêm trường mầm non), trường THPT Hòa Xuân, Aeon Mall Hòa Xuân, công viên cây xanh, sông Cẩm Lệ và cụm nút giao cầu Hòa Xuân đang thi công.' ),
				array( 'Gần đất nền Cồn Dầu có trường học không?', 'Có. Trường Tiểu học Hòa Xuân công lập trên khu đất 13.655 m² giáp đường Lê Sỹ, Cồn Dầu 18, Đỗ Quỳ, nằm ngay trong lõi khu dân cư Cồn Dầu; trường THPT Hòa Xuân 50 lớp cùng phường đã có chủ trương đầu tư.' ),
				array( 'Từ đất nền Cồn Dầu ra sân bay, trung tâm mất bao lâu?', 'Theo trang dự án, từ khu Cồn Dầu đi khoảng 10 phút ra sân bay, 15 phút vào trung tâm, 20 phút ra biển Mỹ Khê và 40 phút tới Hội An (tham khảo). Đây là nhóm tiện ích quanh đất nền Cồn Dầu về kết nối.' ),
				array( 'Aeon Mall Hòa Xuân khi nào hoạt động?', 'Aeon Mall Hòa Xuân là tiện ích quanh đất nền Cồn Dầu còn chờ: chưa có mốc khai trương. Đến giữa tháng 12/2026, khu đất đã dựng cổng công trường và đang san nền, chưa có thông tin chính thức về lễ khởi công.' ),
			),
		),
		'sources'  => array(
			'https://vov.vn/xa-hoi/da-nang-dau-tu-gan-28500-ty-dong-xay-dung-nang-cap-truong-hoc-thiet-bi-day-hoc-post1320232.vov',
			'https://cafeland.vn/tin-tuc/he-lo-moc-khoi-cong-aeon-mall-hon-4300-ty-tai-da-nang-155717.html',
			'https://tuoitre.vn/da-nang-phan-luong-giao-thong-khu-vuc-cau-hoa-xuan-tu-31-10-nhung-tuyen-nao-bi-cam-100261028105103169.htm',
			'https://tuoitre.vn/thieu-truong-lop-da-nang-tinh-xay-them-truong-cai-tao-tru-so-doi-du-20260514230604856.htm',
		),
	);

	/* ---------------- 30/12 – loạt bài dự án đang mở bán: the-meridian-da-nang (NHÁP chờ anh Hiệp "đăng", giờ dự kiến 02/01/2027 11:30) ---------------- */
	$posts[] = array(
		'slug'     => 'tien-ich-quanh-the-meridian-da-nang',
		'title'    => 'Tiện ích quanh The Meridian Đà Nẵng: sông Hàn, Asia Park, Lotte Mart và 8 điểm đến gần dự án',
		'excerpt'  => 'The Meridian Đà Nẵng trên đường Quy Mỹ (Hải Châu), cạnh cầu Tiên Sơn bên sông Hàn. Tổng hợp tiện ích quanh dự án: Asia Park, Lotte Mart, Helio Center, cầu Rồng, sân bay, biển Mỹ Khê, trường đại học và tiện ích nội khu.',
		'keyword'  => 'tiện ích quanh The Meridian',
		'keywords_extra' => array( 'tiện ích The Meridian Đà Nẵng', 'vị trí The Meridian Đà Nẵng', 'căn hộ gần Asia Park Đà Nẵng' ),
		'project'  => 'the-meridian-da-nang',
		'schedule' => '2027-01-02 11:30', // anh Hiệp duyệt "đăng" 30/12/2026.
		'category' => 'Tin dự án',
		'tags'     => array( 'Sông Hàn', 'Hải Châu', 'Tiện ích', 'Vị trí' ),
		'image'    => 'plugin:img/da-nang/song-han-toan-canh-flycam-hai-bo-hai-chau-son-tra.jpg',
		'image_alt' => 'Tiện ích quanh The Meridian gắn với sông Hàn: toàn cảnh hai bờ Hải Châu – Sơn Trà (ảnh tư liệu)',
		'content'  => <<<'HTML'
<p><strong>Tiện ích quanh The Meridian</strong> xoay quanh một trục chính là sông Hàn: dự án nằm trên đường Quy Mỹ, khu Hòa Cường Nam (Hải Châu), thuộc khu đô thị Elysia Complex City, ngay bờ Tây sông Hàn. Chủ đầu tư là Công ty CP Đầu tư Landcom; dự án gồm 2 tháp 25 tầng với 518 căn hộ sở hữu lâu dài, bàn giao dự kiến năm 2027.</p>
<p>Với người mua để ở hay cho thuê, điều cần biết trước khi xem căn là quanh dự án có gì, đi bao lâu thì tới. Bài này gom các điểm đến mà nguồn báo và trang dự án đã nêu, chia theo nhu cầu sinh hoạt hằng ngày.</p>
<!--hh-featured-->
<h2>Tiện ích quanh The Meridian: vị trí bên sông Hàn</h2>
<p>Báo <a href="https://thanhnien.vn/the-meridian-ra-mat-tai-da-nang-sieu-du-thuyen-kien-truc-chinh-thuc-ha-thuy-song-han-185260112084502674.htm" target="_blank" rel="noopener">Thanh Niên</a> mô tả The Meridian nằm ven sông Hàn, ở "tâm điểm cầu Tiên Sơn". Theo <a href="https://cafeland.vn/du-an/the-meridian-da-nang-phan-khu-can-ho-thuoc-elysia-complex-5345.html" target="_blank" rel="noopener">CafeLand</a>, cư dân chỉ mất vài phút để tới cầu Rồng, sân bay quốc tế Đà Nẵng, biển Mỹ Khê, công viên Châu Á (Asia Park), Helio Center, Vincom Plaza, Đại học Kinh tế và Đại học Duy Tân.</p>
<p>Nói gọn, tiện ích quanh The Meridian chia làm ba nhóm: vui chơi – mua sắm ở cụm đường 2/9, kết nối qua các cầu sông Hàn, và trường học, bệnh viện của khu Hải Châu. Thông tin tổng quan dự án xem tại trang <a href="/du-an/the-meridian-da-nang/">The Meridian Đà Nẵng</a>.</p>
<!--hh-img:img/da-nang/song-han-toan-canh-flycam-hai-bo-hai-chau-son-tra.jpg|Tiện ích quanh The Meridian gắn với sông Hàn: toàn cảnh hai bờ Hải Châu – Sơn Trà nhìn từ trên cao (ảnh tư liệu)-->

<h2>8 điểm đến gần dự án</h2>
<p>Bảng dưới tóm tắt tiện ích quanh The Meridian theo các nguồn công khai. Thời gian đi lại là mức ước lượng của nguồn, thực tế tùy giờ và phương tiện.</p>
<table>
<tr><th>Điểm đến</th><th>Nhóm</th><th>Thời gian (theo nguồn)</th></tr>
<tr><td>Sông Hàn, khu bắn pháo hoa DIFF</td><td>Cảnh quan, sự kiện</td><td>Ngay trước dự án</td></tr>
<tr><td>Cầu Tiên Sơn, đường 2/9</td><td>Kết nối</td><td>Vài phút</td></tr>
<tr><td>Asia Park (công viên Châu Á)</td><td>Vui chơi</td><td>Vài phút</td></tr>
<tr><td>Lotte Mart</td><td>Mua sắm</td><td>Vài phút</td></tr>
<tr><td>Helio Center, Vincom Plaza</td><td>Mua sắm, giải trí</td><td>Vài phút</td></tr>
<tr><td>Đại học Kinh tế, Đại học Duy Tân</td><td>Giáo dục</td><td>Vài phút</td></tr>
<tr><td>Cầu Rồng, trung tâm Hải Châu, sân bay</td><td>Hành chính, đi lại</td><td>Khoảng 10 phút</td></tr>
<tr><td>Biển Mỹ Khê</td><td>Biển</td><td>Vài phút (CafeLand)</td></tr>
</table>

<h3>1. Sông Hàn và khu bắn pháo hoa</h3>
<p>Điểm khác biệt nhất trong tiện ích quanh The Meridian là hướng nhìn: theo trang dự án, ban công hướng về khu vực bắn pháo hoa quốc tế Đà Nẵng (DIFF). Hai bờ sông Hàn còn là nơi thành phố tổ chức nhiều hoạt động quanh năm. Trang DanangStay có bài tổng hợp <a href="https://danangstay.com.vn/vi/song-han-su-kien-2027/" target="_blank" rel="noopener">lịch sự kiện bên sông Hàn 2027</a>: ngoài các đêm DIFF dự kiến vào tháng 6 – 7, còn có các chương trình nghệ thuật đường phố định kỳ, chiếu phim ngoài trời và hoạt động đón Tết.</p>

<h3>2. Cầu Tiên Sơn và đường 2/9</h3>
<p>Cầu Tiên Sơn nối Hải Châu với bờ Đông, là lối sang khu Ngũ Hành Sơn và hướng ra biển. Đường 2/9 chạy dọc bờ Tây sông Hàn, nối các tiện ích quanh The Meridian và đưa cư dân về trung tâm thành phố mà không phải đi vào các tuyến phố nhỏ.</p>

<h3>3. Asia Park</h3>
<p>Asia Park nằm trong nhóm tiện ích quanh The Meridian mà CafeLand và trang dự án cùng nhắc tới. Đây là khu vui chơi hợp gia đình có trẻ nhỏ vào cuối tuần.</p>

<h3>4. Lotte Mart và các trung tâm mua sắm</h3>
<p>Lotte Mart là siêu thị lớn trong tiện ích quanh The Meridian theo trang dự án. Helio Center và Vincom Plaza bổ sung lựa chọn ăn uống, giải trí. Nhờ vậy, nhu cầu đi chợ, mua sắm hằng tuần giải quyết được trong bán kính ngắn.</p>

<h3>5. Trường học và bệnh viện</h3>
<p>CafeLand nêu Đại học Kinh tế và Đại học Duy Tân trong danh sách điểm gần dự án. Trường phổ thông, bệnh viện của khu Hải Châu cũng nằm trong vùng kết nối; anh chị có con nhỏ nên hỏi trước trường đúng tuyến theo địa chỉ thường trú.</p>

<h3>6 – 8. Cầu Rồng, sân bay và biển Mỹ Khê</h3>
<p>Theo trang dự án, từ The Meridian đi cầu Rồng, trung tâm Hải Châu và sân bay quốc tế Đà Nẵng mất khoảng 10 phút. Biển Mỹ Khê ở bờ Đông, CafeLand ghi là vài phút đi qua các cầu sông Hàn. Đây là lợi thế của vị trí trung tâm: không sát biển nhưng ra biển và ra sân bay đều nhanh.</p>

<h2>Tiện ích nội khu bổ sung cho tiện ích quanh The Meridian</h2>
<p>Bên trong dự án, trang dự án ghi hơn 30 tiện ích nội khu, gồm hồ bơi vô cực nhìn sông Hàn, phòng gym, spa, khu vui chơi trẻ em và shophouse khối đế. Thanh Niên cho biết khu vực được quy hoạch thành hệ sinh thái mở với công viên, quảng trường, khu thể thao và dải cây xanh ven sông.</p>
<p>Kết hợp lại, tiện ích quanh The Meridian lo phần mua sắm, vui chơi, trường học; nội khu lo phần tập luyện, thư giãn hằng ngày. Thời điểm hoàn thiện từng hạng mục nội khu anh chị nên hỏi lại khi dự án gần bàn giao.</p>

<h2>Tiện ích quanh The Meridian hợp với ai?</h2>
<ul>
<li><strong>Gia đình trẻ:</strong> gần Asia Park, siêu thị, trường học; nội khu có khu vui chơi trẻ em.</li>
<li><strong>Người làm việc ở trung tâm:</strong> về cầu Rồng, khu hành chính khoảng 10 phút.</li>
<li><strong>Người mua cho thuê:</strong> view sông và pháo hoa, gần sân bay, hợp khách công tác và khách du lịch theo mùa lễ hội.</li>
</ul>
<p>Cùng khu Hòa Cường có <a href="/du-an/vista-residence-da-nang/">Vista Residence</a>, nên anh chị có thể so tiện ích hai dự án trên cùng một tuyến. Xem thêm bức tranh chung trong bài <a href="/bat-dong-san-hai-chau-2026/">bất động sản Hải Châu 2026</a> và <a href="/so-sanh-can-ho-ven-song-han/">so sánh căn hộ ven sông Hàn</a>.</p>

<h2>Nhận định của Hoàng Hiệp</h2>
<p>Khi dẫn khách đi xem khu Quy Mỹ, Hiệp hay đề nghị đi thử một vòng: từ dự án qua cầu Tiên Sơn, ghé Lotte Mart rồi về đường 2/9, để tự cảm nhận tiện ích quanh The Meridian thay vì chỉ đọc chữ "vài phút". Căn studio, 1PN hợp người cần chỗ ở gần trung tâm; căn 2PN, 3PN hợp gia đình muốn ở cạnh khu vui chơi và trường học.</p>
<p>Điều Hiệp lưu ý là dự án vẫn đang thi công, bàn giao dự kiến năm 2027, nên các đánh giá về tiện ích quanh The Meridian là theo hiện trạng khu vực. Ưu điểm và rủi ro khi xuống tiền anh chị đọc thêm ở bài <a href="/the-meridian-da-nang-co-nen-mua/">có nên mua The Meridian Đà Nẵng</a>.</p>
<p>Anh chị cần mặt bằng, chính sách bán hàng hoặc lịch xem căn hộ mẫu, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi hoặc Zalo).</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Tiện ích quanh The Meridian: 8 điểm đến gần dự án',
			'desc'      => 'Tiện ích quanh The Meridian ở Quy Mỹ, Hải Châu, Đà Nẵng: sông Hàn, Asia Park, Lotte Mart, cầu Rồng, sân bay đi bao lâu, hợp với ai. Xem ngay.',
			'points'    => array(
				'Tiện ích quanh The Meridian: dự án ở đường Quy Mỹ, Hải Châu, cạnh cầu Tiên Sơn bên sông Hàn, ban công hướng khu bắn pháo hoa DIFF',
				'Vài phút tới Asia Park, Lotte Mart, Helio Center, Vincom Plaza, Đại học Kinh tế, Đại học Duy Tân; khoảng 10 phút tới cầu Rồng và sân bay',
				'Nội khu hơn 30 tiện ích: hồ bơi vô cực view sông, gym, spa, khu vui chơi trẻ em, shophouse khối đế; bàn giao dự kiến 2027',
			),
			'faq'       => array(
				array( 'Tiện ích quanh The Meridian gồm những gì?', 'Sông Hàn và khu bắn pháo hoa DIFF, cầu Tiên Sơn, Asia Park, Lotte Mart, Helio Center, Vincom Plaza, Đại học Kinh tế, Đại học Duy Tân, cầu Rồng, sân bay và biển Mỹ Khê.' ),
				array( 'Từ The Meridian ra sân bay Đà Nẵng mất bao lâu?', 'Theo trang dự án khoảng 10 phút; thời gian thực tế tùy giờ cao điểm và phương tiện.' ),
				array( 'The Meridian có tiện ích nội khu gì?', 'Hơn 30 tiện ích nội khu, gồm hồ bơi vô cực view sông Hàn, phòng gym, spa, khu vui chơi trẻ em và shophouse khối đế.' ),
			),
		),
		'sources'  => array(
			'https://thanhnien.vn/the-meridian-ra-mat-tai-da-nang-sieu-du-thuyen-kien-truc-chinh-thuc-ha-thuy-song-han-185260112084502674.htm',
			'https://cafeland.vn/du-an/the-meridian-da-nang-phan-khu-can-ho-thuoc-elysia-complex-5345.html',
		),
	);

	/* ---------------- 30/12 – loạt bài dự án đang mở bán: penthouse-cora-tower (NHÁP chờ anh Hiệp "đăng", giờ dự kiến 02/01/2027 17:30) ---------------- */
	$posts[] = array(
		'slug'     => 'penthouse-cora-tower-a1-hay-a2',
		'title'    => 'Penthouse Cora Tower A1 hay A2: so 24 căn mỗi tòa, số phòng sau tầng lửng và chính sách 01/2027',
		'excerpt'  => 'Penthouse Cora Tower A1 hay A2: mỗi tòa 24 căn tầng 25 nhưng cơ cấu khác nhau. A1 có 3 căn 1PN+1, A2 có 18 căn 1PN; theo bản vẽ tầng lửng gợi ý, A2 có 7 căn lên 3PN, A1 có 3 căn lên 3PN+1. Kèm chính sách 01/2027.',
		'keyword'  => 'penthouse Cora Tower A1 hay A2',
		'keywords_extra' => array( 'penthouse tòa A1 Cora Tower', 'penthouse tòa A2 Cora Tower', 'tầng lửng penthouse Cora Tower' ),
		'project'  => 'penthouse-cora-tower',
		'schedule' => '2027-01-02 17:30', // anh Hiệp duyệt "đăng" 30/12/2026.
		'category' => 'Tin dự án',
		'tags'     => array( 'Cora Tower', 'Penthouse', 'Sun NeO City', 'Kinh nghiệm mua nhà' ),
		'image'    => 'plugin:img/sun-neo-city/sun-neo-city-cora-tower-ban-ngay.jpg',
		'image_alt' => 'Penthouse Cora Tower A1 hay A2: hai tòa Cora Tower tại giao lộ Nguyễn Phước Lan – 29/3, Sun NeO City (phối cảnh chủ đầu tư)',
		'content'  => <<<'HTML'
<p>Chọn <strong>penthouse Cora Tower A1 hay A2</strong> là câu hỏi đầu tiên khi anh chị xem 48 căn tầng 25 của Cora Tower, dự án căn hộ Sun Group tại giao lộ Nguyễn Phước Lan – đường 29/3, trung tâm khu đô thị Sun NeO City (Hòa Xuân, Đà Nẵng). Mỗi tòa có đúng 24 căn penthouse, nhưng cơ cấu loại căn và số phòng ngủ khi làm tầng lửng theo bản vẽ gợi ý của chủ đầu tư lại khác nhau.</p>
<p>Bài này đặt hai tòa cạnh nhau theo bộ mặt bằng tầng 25 và tầng lửng gợi ý của chủ đầu tư, để anh chị biết tòa nào hợp nhu cầu trước khi hỏi giá từng căn. Thông tin chung của dòng sản phẩm xem tại trang <a href="/du-an/penthouse-cora-tower/">Penthouse Cora Tower</a>.</p>
<!--hh-featured-->
<h2>Penthouse Cora Tower A1 hay A2: hai tòa giống và khác ở đâu?</h2>
<p>Hai tòa A1, A2 của <a href="/du-an/cora-tower/">Cora Tower</a> nằm hai bên đường 29/3, cùng cao 25 tầng, cùng dùng chung tiện ích hồ bơi, gym, khu vui chơi trẻ em và cảnh quan nội khu Sun NeO City. Tầng 25 của mỗi tòa có 24 căn, hành lang giữa, căn hộ xếp hai bên. Chủ nhà hai tòa nhận cùng chính sách bán hàng và cùng mốc bàn giao dự kiến 30/07/2027.</p>
<p>Điểm khác khi so penthouse Cora Tower A1 hay A2 nằm ở cơ cấu căn trên tầng chính (theo mặt bằng tầng 25 của chủ đầu tư, diện tích thông thủy):</p>
<table>
<tr><th>Loại căn tầng chính</th><th>Tòa A1</th><th>Tòa A2</th><th>Diện tích thông thủy</th></tr>
<tr><td>1PN</td><td>16 căn</td><td>18 căn</td><td>51,9 – 88,6 m²</td></tr>
<tr><td>1PN+1</td><td>3 căn</td><td>1 căn</td><td>52,5 – 67,1 m²</td></tr>
<tr><td>2PN</td><td>4 căn</td><td>4 căn</td><td>59,3 – 71,3 m²</td></tr>
<tr><td>2PN+1</td><td>1 căn</td><td>1 căn</td><td>81,8 m²</td></tr>
<tr><td><strong>Tổng</strong></td><td><strong>24 căn</strong></td><td><strong>24 căn</strong></td><td></td></tr>
</table>
<p>Như vậy tòa A2 có nhiều căn 1PN hơn (18 so với 16), còn tòa A1 có nhiều căn 1PN+1 hơn (3 so với 1). Số căn 2PN và 2PN+1 ở hai tòa bằng nhau. Diện tích ghi trên bản vẽ là số tham khảo; số chính thức theo văn bản ký kết giữa chủ đầu tư và khách hàng.</p>
<!--hh-img:img/sun-neo-city/sun-neo-city-cora-tower-hoang-hon.jpg|Penthouse Cora Tower A1 hay A2 đều nằm ở tầng 25 – tầng trên cùng của hai tòa (phối cảnh chủ đầu tư)-->

<h2>Sau khi làm tầng lửng: tòa nào nhiều căn 3 phòng ngủ hơn?</h2>
<p>Chủ đầu tư có mặt bằng tầng lửng gợi ý riêng cho từng tòa. Đếm theo hai bản vẽ này, số phòng ngủ của penthouse Cora Tower A1 hay A2 sau khi làm tầng lửng như sau:</p>
<table>
<tr><th>Sau khi làm tầng lửng gợi ý</th><th>Tòa A1</th><th>Tòa A2</th></tr>
<tr><td>2PN</td><td>1 căn</td><td>1 căn</td></tr>
<tr><td>2PN+1</td><td>15 căn</td><td>15 căn</td></tr>
<tr><td>3PN</td><td>5 căn</td><td>7 căn</td></tr>
<tr><td>3PN+1</td><td>3 căn</td><td>1 căn</td></tr>
</table>
<p>Xét penthouse Cora Tower A1 hay A2 theo số phòng, cả hai tòa đều có 8 căn đạt từ 3 phòng ngủ trở lên. Khác biệt nằm ở ba căn rộng nhất mỗi tòa, khoảng 81,8 – 88,6 m²: ở tòa A1, cả ba căn được bản vẽ gợi ý thành 3PN+1; ở tòa A2, chỉ căn khoảng 88,6 m² ghi 3PN+1, hai căn còn lại ghi 3PN. Vì vậy tòa A2 nhiều căn 3PN hơn, tòa A1 nhiều căn 3PN+1 hơn.</p>
<p>Phần lớn căn ở cả hai tòa (15 căn mỗi tòa) là căn khoảng 53 – 54 m² lên 2PN+1. Đây là nhóm căn có tổng tiền gọn nhất của penthouse Cora Tower, dù chọn A1 hay A2.</p>

<h2>Chọn penthouse Cora Tower A1 hay A2 theo nhu cầu</h2>
<table>
<tr><th>Nhu cầu</th><th>Nên xem trước</th><th>Lý do</th></tr>
<tr><td>Muốn nhiều lựa chọn căn 1PN tổng tiền gọn</td><td>Tòa A2</td><td>18 căn 1PN trên tầng chính, nhiều hơn A1 hai căn</td></tr>
<tr><td>Cần căn 1PN+1 có sẵn phòng đa năng</td><td>Tòa A1</td><td>3 căn 1PN+1, A2 chỉ có 1 căn</td></tr>
<tr><td>Gia đình đông người, cần 3PN+1</td><td>Tòa A1</td><td>3 căn được gợi ý thành 3PN+1, A2 có 1 căn</td></tr>
<tr><td>Cần 3PN, diện tích vừa phải</td><td>Tòa A2</td><td>7 căn gợi ý thành 3PN, A1 có 5 căn</td></tr>
</table>
<p>Bảng chọn penthouse Cora Tower A1 hay A2 ở trên chỉ giúp khoanh vùng. Khi đã chọn penthouse Cora Tower A1 hay A2, anh chị vẫn cần xem từng căn cụ thể: căn ở đầu tòa hay giữa hành lang, nhìn về hướng nào, mặt thoáng ra đường 29/3 hay vào nội khu. Theo mặt bằng, căn 2PN và 2PN+1 ở cả hai tòa nằm ở đầu tòa, thoáng hai mặt.</p>

<h2>Tầng lửng penthouse: những điều cần hỏi trước khi ký</h2>
<p>Theo <a href="https://dantri.com.vn/bat-dong-san/sun-property-ra-mat-dong-penthouse-shophouse-khoi-de-gioi-han-tai-nam-trung-tam-da-nang-20260811094649419.htm" target="_blank" rel="noopener">Dân trí</a> (8/2026), dòng penthouse giới hạn của Sun Property gồm 132 căn ở ba tổ hợp Spana Tower, Cora Tower và S-Light Tower, đặt ở vị trí cao nhất mỗi tòa, bàn giao thô để chủ nhà linh hoạt làm loft hoặc duplex. Với penthouse Cora Tower A1 hay A2, tầng lửng do chủ nhà tự làm sau khi nhận căn, theo phương án được ban quản lý duyệt.</p>
<ul>
<li>Chiều cao thông thủy chính thức của căn tầng 25 tòa mình chọn.</li>
<li>Diện tích tầng lửng có được ghi trên hợp đồng, giấy chứng nhận hay không.</li>
<li>Quy trình xin duyệt, thời hạn và chi phí thi công tầng lửng.</li>
<li>Căn đang xem được bản vẽ gợi ý thành mấy phòng ngủ, cầu thang đặt ở đâu.</li>
</ul>
<!--hh-img:img/sun-neo-city/sun-neo-city-vuon-canh-quan-noi-khu.jpg|Chủ nhà penthouse Cora Tower A1 hay A2 dùng chung vườn cảnh quan nội khu Sun NeO City (phối cảnh chủ đầu tư)-->

<h2>Chính sách 01/2027 áp dụng cho cả hai tòa</h2>
<p>Theo chính sách đang đăng trên trang dự án, chọn penthouse Cora Tower A1 hay A2 đều nhận cùng các phương án thanh toán:</p>
<ul>
<li><strong>Đặt cọc:</strong> 300 triệu với căn penthouse.</li>
<li><strong>Thanh toán sớm 95%:</strong> chiết khấu 6,5%, áp dụng đến hết 25/01/2027.</li>
<li><strong>Vay ngân hàng:</strong> tối đa 70%, hỗ trợ lãi suất 24 tháng (không muộn hơn 30/9/2028), ân hạn gốc, miễn phí trả nợ trước hạn trong thời gian hỗ trợ.</li>
<li><strong>Không vay:</strong> chiết khấu thêm theo chính sách từng đợt.</li>
</ul>
<p>Giá penthouse Cora Tower tính theo từng căn và từng đợt ra hàng, liên hệ để nhận giá đúng căn. Cách tính khoản vay và lãi hỗ trợ xem thêm bài <a href="/vay-mua-cora-tower-ho-tro-lai-suat/">vay mua Cora Tower</a>; cơ cấu 48 căn tầng đỉnh xem bài <a href="/can-tang-25-cora-tower/">căn tầng 25 Cora Tower</a>.</p>

<h2>Nhận định của Hoàng Hiệp</h2>
<p>Khi khách phân vân penthouse Cora Tower A1 hay A2, Hiệp thường hỏi lại một câu: sau khi làm tầng lửng, nhà mình cần mấy phòng ngủ? Nếu cần 3PN+1 cho gia đình ba thế hệ, tòa A1 có nhiều căn hơn; nếu chỉ cần 3PN hoặc muốn căn 1PN tổng tiền gọn để tự làm thành 2PN+1, tòa A2 có nhiều lựa chọn hơn.</p>
<p>Với chiết khấu 6,5% cho thanh toán sớm 95% chỉ áp dụng đến 25/01/2027, anh chị nên chốt tòa và nhóm căn sớm để kịp so phương án thanh toán sớm với phương án vay 70%. Muốn so thêm với dòng penthouse cùng khu, xem bài <a href="/penthouse-spana-cora-s-light-sun-neo-city/">penthouse Spana, Cora, S-Light Sun NeO City</a> hoặc trang <a href="/du-an/penthouse-spana-tower/">Penthouse Spana Tower</a>.</p>
<p>Cần so penthouse Cora Tower A1 hay A2 trên bản vẽ thật, nhận mặt bằng tầng 25 và tầng lửng gợi ý của từng tòa, giá đúng căn và căn còn trống, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi hoặc Zalo).</p>
<p class="src">Nguồn: mặt bằng tầng 25 và tầng lửng gợi ý tòa A1, A2 Cora Tower của chủ đầu tư; chính sách bán hàng đang đăng trên trang Penthouse Cora Tower (01/2027); Dân trí 11/8/2026. Thông tin tham khảo, thông số chính thức theo văn bản ký kết.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Penthouse Cora Tower A1 hay A2: so 24 căn mỗi tòa',
			'desc'      => 'Penthouse Cora Tower A1 hay A2 tại Sun NeO City, Hòa Xuân Đà Nẵng: so cơ cấu 24 căn mỗi tòa, số phòng sau tầng lửng, chiết khấu 6,5% đến 25/01.',
			'points'    => array(
				'Penthouse Cora Tower A1 hay A2: mỗi tòa 24 căn tầng 25; A1 có 16 căn 1PN, 3 căn 1PN+1; A2 có 18 căn 1PN, 1 căn 1PN+1; mỗi tòa 4 căn 2PN, 1 căn 2PN+1',
				'Theo tầng lửng gợi ý: A1 có 5 căn 3PN và 3 căn 3PN+1; A2 có 7 căn 3PN và 1 căn 3PN+1; mỗi tòa 15 căn 2PN+1',
				'Chính sách 01/2027: cọc 300 triệu, thanh toán sớm 95% chiết khấu 6,5% đến 25/01/2027, vay 70% hỗ trợ lãi 24 tháng',
			),
			'faq'       => array(
				array( 'Penthouse Cora Tower A1 hay A2 có nhiều căn hơn?', 'Bằng nhau: mỗi tòa có 24 căn penthouse ở tầng 25, tổng 48 căn. Khác nhau ở cơ cấu: A2 có 18 căn 1PN, A1 có 16 căn 1PN và 3 căn 1PN+1.' ),
				array( 'Tòa nào có nhiều căn 3PN+1 sau khi làm tầng lửng?', 'So penthouse Cora Tower A1 hay A2 theo bản vẽ tầng lửng gợi ý của chủ đầu tư, tòa A1 có 3 căn thành 3PN+1, tòa A2 có 1 căn; bù lại A2 có 7 căn 3PN so với 5 căn ở A1.' ),
				array( 'Chọn penthouse Cora Tower A1 hay A2 thì chính sách có khác không?', 'Không. Hai tòa cùng chính sách 01/2027: cọc 300 triệu, thanh toán sớm 95% chiết khấu 6,5% đến 25/01/2027, vay tối đa 70% hỗ trợ lãi 24 tháng. Giá theo từng căn, liên hệ.' ),
			),
		),
		'sources'  => array(
			'https://dantri.com.vn/bat-dong-san/sun-property-ra-mat-dong-penthouse-shophouse-khoi-de-gioi-han-tai-nam-trung-tam-da-nang-20260811094649419.htm',
		),
	);

	return $posts;
}

