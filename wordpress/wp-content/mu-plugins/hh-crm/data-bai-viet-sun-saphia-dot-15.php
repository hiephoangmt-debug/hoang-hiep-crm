<?php
/**
 * Sun Saphia Residence đợt 15 – 9 bài, 07/12 – 09/12/2026: thuế cho thuê căn hộ, đường hoa biển 2027, kinh phí bảo trì 2%,
 * đặt cọc mua, lễ hội Quán Thế Âm, thủ tục cấp sổ hồng, chỗ đỗ ô tô, mùa mưa bão, đón giao thừa 2027.
 * Mỗi bài dẫn về trang dự án và các bài đã đăng trước đó.
 * Không nạp trong plugin – xuất vào wordpress/tu-dong/ bằng scripts/xuat-bai-tu-dong.php để web tự đăng.
 * Thông tin dự án theo tài liệu chủ đầu tư và các bài đã đăng; số liệu khác theo báo chí, văn bản pháp luật nêu trong bài
 * (tra cứu 06/12/2026). Chưa có bảng giá chính thức sau sự kiện 05/12 – bài không nêu giá.
 * Ba bài có một liên kết tham khảo tới cẩm nang danangstay.com.vn (đường hoa biển, lễ hội, giao thừa 2027).
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'hh_news_posts', 'hh_posts_sun_saphia_dot_15' );
function hh_posts_sun_saphia_dot_15( $posts ) {
	$saphia = '<a href="/du-an/sun-saphia-residence/">Sun Saphia Residence</a>';

	/* ---------------- 07/12 11:30 – Thuế cho thuê căn hộ ---------------- */
	$posts[] = array(
		'slug'     => 'thue-cho-thue-can-ho-sun-saphia-residence',
		'title'    => 'Thuế cho thuê căn hộ Sun Saphia Residence: ngưỡng 500 triệu đồng/năm từ 2026 và cách chủ căn tính trước dòng tiền',
		'excerpt'  => 'Thuế cho thuê căn hộ Sun Saphia Residence tính thế nào? Từ 2026 ngưỡng doanh thu không phải nộp thuế của cá nhân cho thuê nhà nâng lên 500 triệu đồng/năm. Ví dụ tính, kê khai và lưu ý cho chủ căn.',
		'keyword'  => 'thuế cho thuê căn hộ Sun Saphia Residence',
		'keywords_extra' => array( 'thuế cho thuê nhà 2026', 'ngưỡng 500 triệu đồng cho thuê nhà' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-12-07 11:30',
		'category' => 'Đầu tư cho thuê',
		'tags'     => array( 'Sun Saphia Residence', 'Cho thuê', 'Thuế' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-view-tang-5-phong-khach-bien.jpg',
		'image_alt' => 'Thuế cho thuê căn hộ Sun Saphia Residence – phòng khách nhìn biển',
		'content'  => <<<HTML
<p>Câu hỏi về <strong>thuế cho thuê căn hộ Sun Saphia Residence</strong> thường đến khi khách đã chọn xong căn và bắt đầu tính dòng tiền cho thuê. Từ năm 2026, quy định thuế với cá nhân cho thuê nhà đã thay đổi đáng kể, nên bảng tính cũ dùng mốc 100 triệu đồng/năm không còn đúng. Bài này tóm tắt quy định mới, ví dụ tính và những việc chủ căn nên chuẩn bị.</p>
<!--hh-featured-->
<h2>Thuế cho thuê căn hộ Sun Saphia Residence: quy định mới từ 2026</h2>
<p>Theo tổng hợp của <a href="https://thuvienphapluat.vn/hoi-dap-phap-luat/quy-dinh-moi-ve-thue-cho-thue-nha-tu-2026-nhu-the-nao-138077137.html">Thư viện Pháp luật</a> và <a href="https://vietnamnet.vn/cho-thue-nha-cach-tinh-thue-moi-tu-nam-2026-co-phai-mo-ho-kinh-doanh-2481818.html">VietNamNet</a>, từ năm 2026 hộ, cá nhân cho thuê bất động sản có tổng doanh thu cả năm từ 500 triệu đồng trở xuống không phải nộp thuế giá trị gia tăng (GTGT) và thuế thu nhập cá nhân (TNCN). Mốc cũ là 100 triệu đồng/năm, sau đó 200 triệu đồng/năm.</p>
<p>Khi doanh thu vượt 500 triệu đồng, tỷ lệ thường được nhắc là 5% thuế GTGT và 5% thuế TNCN. Tuy vậy, các bài hướng dẫn hiện chưa thống nhất hoàn toàn cách tính phần vượt ngưỡng (tính trên toàn bộ doanh thu hay chỉ phần vượt), vì vậy chủ căn nên đối chiếu văn bản hướng dẫn mới nhất hoặc hỏi cơ quan thuế nơi có căn hộ trước khi kê khai.</p>
<h2>Một căn studio có vượt ngưỡng 500 triệu đồng không?</h2>
<p>Với phần lớn chủ căn, thuế cho thuê căn hộ Sun Saphia Residence phụ thuộc vào số căn đang cho thuê, vì ngưỡng 500 triệu đồng tính trên tổng doanh thu cho thuê bất động sản của một người trong năm, không tính riêng từng căn. Bảng dưới đây là ví dụ minh họa (số giả định, không phải giá thuê thực tế của dự án):</p>
<table>
<thead><tr><th>Trường hợp (giả định)</th><th>Doanh thu năm</th><th>Thuế GTGT, TNCN</th></tr></thead>
<tbody>
<tr><td>1 studio cho thuê dài hạn 10 triệu đồng/tháng</td><td>120 triệu đồng</td><td>Không phải nộp</td></tr>
<tr><td>2 căn cho thuê ngắn ngày, mỗi căn 20 triệu đồng/tháng</td><td>480 triệu đồng</td><td>Không phải nộp, sát ngưỡng</td></tr>
<tr><td>3 căn, mỗi căn 20 triệu đồng/tháng</td><td>720 triệu đồng</td><td>Vượt ngưỡng, phải tính thuế</td></tr>
</tbody>
</table>
<p>Ví dụ cho thấy chủ một căn studio cho thuê dài hạn gần như chắc chắn nằm dưới ngưỡng. Người mua nhiều căn để khai thác ngắn ngày mới cần tính thuế cho thuê căn hộ Sun Saphia Residence vào kế hoạch dòng tiền ngay từ đầu.</p>
<!--hh-img:img/sun-saphia/sun-saphia-cdt-toa-thap-ngay.jpg|Thuế cho thuê căn hộ Sun Saphia Residence – tòa tháp 30 tầng bên biển (phối cảnh chủ đầu tư)-->
<p>Một điểm nữa: thuế cho thuê căn hộ Sun Saphia Residence chỉ phát sinh khi có doanh thu thực tế. Giai đoạn dự án đang xây dựng, chủ căn chưa có khoản nào phải kê khai; nghĩa vụ chỉ bắt đầu từ khi nhận bàn giao và ký hợp đồng cho thuê đầu tiên.</p>
<h2>Kê khai thế nào khi chưa phải nộp thuế?</h2>
<p>Dưới ngưỡng không có nghĩa là thuế cho thuê căn hộ Sun Saphia Residence không cần làm gì. Theo các bài hướng dẫn nêu trên, cá nhân cho thuê vẫn nên thông báo doanh thu phát sinh trong năm với cơ quan thuế để có căn cứ khi được hỏi. Nếu cho thuê qua đơn vị vận hành, hợp đồng thường quy định bên nào khai thay, nộp thay – cần đọc kỹ điều khoản này. Xem thêm bài <a href="/don-vi-van-hanh-cho-thue-can-ho-sun-saphia/">đơn vị vận hành cho thuê căn hộ Sun Saphia</a>.</p>
<p>Với khách thuê là người nước ngoài, ngoài thuế còn có thủ tục khai báo lưu trú – bài <a href="/khai-bao-luu-tru-sun-saphia-residence/">khai báo lưu trú Sun Saphia Residence</a> đã hướng dẫn từng bước.</p>
<h2>Đưa thuế cho thuê căn hộ Sun Saphia Residence vào bảng tính dòng tiền</h2>
<ul>
<li><strong>Doanh thu:</strong> tính theo công suất thực tế, có mùa thấp điểm, không lấy giá phòng cao nhất nhân 12 tháng.</li>
<li><strong>Chi phí:</strong> phí quản lý, phí vận hành, điện nước, bảo trì nội thất, bảo hiểm.</li>
<li><strong>Thuế:</strong> nếu có khả năng vượt 500 triệu đồng/năm, trừ trước thuế cho thuê căn hộ Sun Saphia Residence theo tỷ lệ đã nêu.</li>
<li><strong>Dự phòng:</strong> quy định thuế có thể tiếp tục được hướng dẫn, sửa đổi trong giai đoạn 2026 – 2028.</li>
</ul>
<p>Bài <a href="/dau-tu-sun-saphia-residence-cho-thue-dong-tien/">đầu tư Sun Saphia Residence cho thuê</a> có khung bảng tính dòng tiền để điền số. Lưu ý dự án dự kiến bàn giao tháng 11/2028 theo chủ đầu tư, nên quy định áp dụng khi bắt đầu cho thuê có thể khác hiện nay.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Mốc 500 triệu đồng/năm khiến thuế cho thuê căn hộ Sun Saphia Residence không còn là gánh nặng với người chỉ có một, hai căn. Hiệp thấy khách hỏi nhiều nhất là trường hợp mua 2 – 3 studio để cho thuê ngắn ngày: khi đó nên tính cả phương án đứng tên khác nhau trong gia đình một cách hợp pháp và ghi chép doanh thu rõ ràng ngay từ tháng đầu.</p>
<p>Cần tư vấn chọn căn cho thuê tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: Thư viện Pháp luật, VietNamNet (quy định thuế cho thuê nhà từ 2026); thông tin dự án theo tài liệu chủ đầu tư. Bài chỉ mang tính tham khảo, không thay thế tư vấn thuế; ví dụ doanh thu là số giả định.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Thuế cho thuê căn hộ Sun Saphia Residence: mốc 500 triệu',
			'desc'      => 'Thuế cho thuê căn hộ Sun Saphia Residence từ 2026: doanh thu dưới 500 triệu đồng/năm không phải nộp GTGT, TNCN. Ví dụ tính, kê khai và lưu ý cho chủ căn.',
			'points'    => array(
				'Từ 2026, cá nhân cho thuê nhà có tổng doanh thu năm từ 500 triệu đồng trở xuống không phải nộp thuế GTGT, TNCN',
				'Ngưỡng tính trên tổng doanh thu cho thuê của một người, không tính riêng từng căn',
				'Thuế cho thuê căn hộ Sun Saphia Residence chủ yếu cần tính khi một người cho thuê nhiều căn ngắn ngày',
			),
			'faq'       => array(
				array( 'Cho thuê 1 căn studio Sun Saphia Residence có phải nộp thuế không?', 'Nếu tổng doanh thu cho thuê bất động sản cả năm của bạn từ 500 triệu đồng trở xuống thì theo quy định từ 2026 không phải nộp thuế GTGT, TNCN; vẫn nên thông báo doanh thu với cơ quan thuế.' ),
				array( 'Thuế cho thuê căn hộ Sun Saphia Residence khi vượt ngưỡng là bao nhiêu?', 'Tỷ lệ thường được nhắc là 5% GTGT và 5% TNCN; cách tính phần vượt ngưỡng cần đối chiếu hướng dẫn mới nhất của cơ quan thuế.' ),
				array( 'Đơn vị vận hành có khai thuế thay chủ căn không?', 'Tùy hợp đồng. Nhiều hợp đồng quy định đơn vị vận hành khai, nộp thay; chủ căn nên đọc kỹ điều khoản và lưu chứng từ.' ),
			),
		),
		'sources'  => array(
			'https://thuvienphapluat.vn/hoi-dap-phap-luat/quy-dinh-moi-ve-thue-cho-thue-nha-tu-2026-nhu-the-nao-138077137.html',
			'https://vietnamnet.vn/cho-thue-nha-cach-tinh-thue-moi-tu-nam-2026-co-phai-mo-ho-kinh-doanh-2481818.html',
		),
	);

	/* ---------------- 07/12 16:30 – Đường hoa biển 2027 ---------------- */
	$posts[] = array(
		'slug'     => 'duong-hoa-bien-gan-sun-saphia-residence',
		'title'    => 'Đường hoa biển gần Sun Saphia Residence: 21 mô hình hoa, đèn dọc Võ Nguyên Giáp từ tháng 1 đến tháng 4/2027',
		'excerpt'  => 'Đà Nẵng duyệt dự án Đường hoa biển hơn 16,1 tỷ đồng với 21 mô hình hoa và đèn dọc Võ Nguyên Giáp, Hoàng Sa, Nguyễn Tất Thành, An Bàng, Cửa Đại, Tam Thanh. Đường hoa biển gần Sun Saphia Residence có gì và đi thế nào.',
		'keyword'  => 'đường hoa biển gần Sun Saphia Residence',
		'keywords_extra' => array( 'Đường hoa biển Đà Nẵng 2027', 'điểm check-in ven biển Đà Nẵng' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-12-07 16:30',
		'category' => 'Vị trí – tiện ích',
		'tags'     => array( 'Sun Saphia Residence', 'Đường hoa biển', 'Du lịch Đà Nẵng' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-phoi-canh-ven-bien-son-thuy.jpg',
		'image_alt' => 'Đường hoa biển gần Sun Saphia Residence – trục ven biển Võ Nguyên Giáp, Trường Sa',
		'content'  => <<<HTML
<p>Mùa du lịch đầu năm 2027, <strong>đường hoa biển gần Sun Saphia Residence</strong> sẽ trải dài trên trục ven biển Võ Nguyên Giáp – nơi người ở và khách thuê căn hộ khu Sơn Thủy đi qua mỗi ngày. Đây là dự án trang trí hoa và đèn nghệ thuật do thành phố đầu tư, trưng bày từ tháng 1 đến hết tháng 4/2027.</p>
<!--hh-featured-->
<h2>Đường hoa biển 2027 có gì?</h2>
<p>Theo <a href="https://baovanhoa.vn/da-nang-sap-co-21-mo-hinh-check-in-doc-duong-hoa-bien.html">Báo Văn hóa</a>, UBND TP Đà Nẵng đã thông qua chủ trương đầu tư dự án Đường hoa biển với tổng mức hơn 16,1 tỷ đồng từ ngân sách, gồm 21 mô hình kết hợp hoa và đèn chiếu sáng dọc các tuyến Võ Nguyên Giáp, Hoàng Sa, Nguyễn Tất Thành và tại các bãi biển An Bàng, Cửa Đại, Tam Thanh. Các cụm trang trí giữ trong 4 tháng, từ tháng 1 đến hết tháng 4/2027; một số mô hình năm trước được tận dụng, cải tạo.</p>
<p>Cẩm nang <a href="https://danangstay.com.vn/vi/duong-hoa-bien-da-nang-2027/">Đường hoa biển Đà Nẵng 2027 của DanangStay</a> liệt kê các điểm nổi bật: cổng chào ở khu vực Lăng Ông, cụm "Tháp hoa" kèm bộ chữ DANANG, các mô hình chủ đề biển như sứa, bạch tuộc, cánh buồm, cùng "Đèn lồng Hội An" và "Hồn gốm Thanh Hà" mang văn hóa vùng di sản ra bờ biển.</p>
<h2>Đường hoa biển gần Sun Saphia Residence nằm ở đâu?</h2>
<p>Sun Saphia Residence nằm ở nút Võ Nguyên Giáp – Trường Sa – Nguyễn Đức Thuận, cách bãi biển Sơn Thủy khoảng 400 m. Phần lớn mô hình đặt trên tuyến Võ Nguyên Giáp, kéo từ phía Sơn Trà về hướng nam. Vì vậy đường hoa biển gần Sun Saphia Residence là một hành trình đi bộ, đạp xe hoặc chạy xe chậm dọc biển, không phải một điểm cố định.</p>
<table>
<thead><tr><th>Tuyến / bãi biển</th><th>Điểm nhấn (theo kế hoạch)</th></tr></thead>
<tbody>
<tr><td>Võ Nguyên Giáp</td><td>Cổng chào, Tháp hoa, các mô hình chủ đề biển</td></tr>
<tr><td>Hoàng Sa</td><td>"Đàn cá", "Thuyền lướt sóng"</td></tr>
<tr><td>Nguyễn Tất Thành</td><td>"Cá voi vươn ra biển lớn" ở công viên biển Nguyễn An Ninh</td></tr>
<tr><td>An Bàng, Cửa Đại, Tam Thanh</td><td>Cụm chữ định danh, thảm hoa, sắp đặt gỗ</td></tr>
</tbody>
</table>
<!--hh-img:img/sun-saphia/sun-saphia-cdt-ven-bien-son-thuy-ho-nuoc.jpg|Đường hoa biển gần Sun Saphia Residence – dải ven biển Sơn Thủy (phối cảnh chủ đầu tư)-->
<h2>Đi xem đường hoa biển gần Sun Saphia Residence thế nào cho đẹp?</h2>
<ul>
<li><strong>Sáng sớm:</strong> trời mát, ánh sáng dịu, ít người – hợp chụp ảnh gia đình.</li>
<li><strong>Chiều tối:</strong> hệ thống đèn nghệ thuật bật, đẹp nhất sau hoàng hôn.</li>
<li><strong>Đi xe máy:</strong> gửi xe ở bãi đỗ ven biển, không dừng sát lề để chụp.</li>
<li><strong>Kết hợp:</strong> đi bộ dọc biển rồi ghé công viên ven biển trước dự án – xem bài <a href="/cong-vien-bien-truong-sa-2-45-ha-sun-saphia/">công viên biển Trường Sa 2,45 ha</a>.</li>
</ul>
<h2>Ý nghĩa với người ở và chủ căn cho thuê</h2>
<p>Tháng 1 – 4 là giai đoạn có Tết Nguyên đán và mùa khách đầu năm. Một dải cảnh quan hoa, đèn dọc biển giúp trải nghiệm của khách lưu trú khu Ngũ Hành Sơn tốt hơn, nhất là nhóm gia đình và khách thích chụp ảnh. Chủ căn cho thuê có thể đưa gợi ý đường hoa biển gần Sun Saphia Residence vào sổ tay khách cùng giờ đẹp và chỗ gửi xe.</p>
<p>Đường hoa biển là hạng mục trang trí theo mùa, không phải tiện ích cố định, nên không nên dùng làm lý do chính khi chọn mua. Điều bền vững hơn là trục ven biển được thành phố liên tục đầu tư cảnh quan – xem thêm bài <a href="/dai-bien-truong-sa-ngu-hanh-son-sun-saphia/">dải biển Trường Sa – Ngũ Hành Sơn</a> và bài <a href="/sun-saphia-residence-thang-12/">Sun Saphia Residence tháng 12</a>.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Hiệp thấy đường hoa biển gần Sun Saphia Residence là chi tiết nhỏ nhưng nói lên cách thành phố chăm chút trục Võ Nguyên Giáp – Trường Sa: năm nào cũng có trang trí, chiếu sáng, công viên mới. Với căn hộ ven biển, cảnh quan công cộng được đầu tư đều đặn là yếu tố giữ giá trị và giữ khách thuê lâu dài.</p>
<p>Cần tư vấn căn hộ ven biển tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: Báo Văn hóa (dự án Đường hoa biển 2027); cẩm nang DanangStay (tham khảo điểm check-in); thông tin dự án theo tài liệu chủ đầu tư. Vị trí mô hình theo kế hoạch, có thể điều chỉnh khi thi công.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Đường hoa biển gần Sun Saphia Residence: 21 mô hình 2027',
			'desc'      => 'Đường hoa biển gần Sun Saphia Residence: 21 mô hình hoa, đèn dọc Võ Nguyên Giáp, An Bàng, Tam Thanh, trưng bày tháng 1 – 4/2027. Điểm nhấn và giờ đi đẹp.',
			'points'    => array(
				'Dự án Đường hoa biển 2027 có tổng mức hơn 16,1 tỷ đồng, gồm 21 mô hình hoa và đèn nghệ thuật',
				'Phần lớn mô hình đặt dọc Võ Nguyên Giáp – trục đi qua khu Sun Saphia Residence',
				'Đường hoa biển gần Sun Saphia Residence trưng bày từ tháng 1 đến hết tháng 4/2027',
			),
			'faq'       => array(
				array( 'Đường hoa biển gần Sun Saphia Residence trưng bày khi nào?', 'Theo kế hoạch, các cụm hoa và đèn được giữ từ tháng 1 đến hết tháng 4/2027.' ),
				array( 'Đường hoa biển Đà Nẵng 2027 có bao nhiêu mô hình?', 'Theo Báo Văn hóa, dự án có 21 mô hình kết hợp hoa và đèn chiếu sáng, tổng mức đầu tư hơn 16,1 tỷ đồng.' ),
				array( 'Nên đi xem đường hoa biển gần Sun Saphia Residence giờ nào?', 'Sáng sớm để chụp ảnh với ánh sáng dịu, hoặc sau hoàng hôn khi hệ thống đèn nghệ thuật bật sáng.' ),
			),
		),
		'sources'  => array(
			'https://baovanhoa.vn/da-nang-sap-co-21-mo-hinh-check-in-doc-duong-hoa-bien.html',
		),
	);

	/* ---------------- 07/12 18:30 – Kinh phí bảo trì 2% ---------------- */
	$posts[] = array(
		'slug'     => 'kinh-phi-bao-tri-sun-saphia-residence',
		'title'    => 'Kinh phí bảo trì Sun Saphia Residence: khoản 2% đóng khi nào, ai giữ, dùng vào việc gì theo Luật Nhà ở 2023',
		'excerpt'  => 'Kinh phí bảo trì Sun Saphia Residence bằng 2% giá trị căn hộ theo Luật Nhà ở 2023. Đóng khi nào, chủ đầu tư giữ đến bao giờ, bàn giao cho ban quản trị trong bao lâu và người mua cần kiểm tra gì.',
		'keyword'  => 'kinh phí bảo trì Sun Saphia Residence',
		'keywords_extra' => array( 'kinh phí bảo trì 2% chung cư', 'quỹ bảo trì chung cư' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-12-07 18:30',
		'category' => 'Pháp lý nhà đất',
		'tags'     => array( 'Sun Saphia Residence', 'Pháp lý', 'Phí bảo trì' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-phoi-canh-toa-thap-30-tang.jpg',
		'image_alt' => 'Kinh phí bảo trì Sun Saphia Residence – tòa tháp 30 tầng',
		'content'  => <<<HTML
<p>Khoản <strong>kinh phí bảo trì Sun Saphia Residence</strong> là một dòng nhỏ trong phiếu tính giá nhưng lại là quỹ chung lớn nhất của cả tòa nhà sau này. Nhiều người mua lần đầu tưởng đây là phí dịch vụ, hoặc nghĩ chủ đầu tư được tùy ý sử dụng. Bài này giải thích khoản 2% theo Luật Nhà ở 2023 và những điểm cần kiểm tra trong hợp đồng.</p>
<!--hh-featured-->
<h2>Kinh phí bảo trì Sun Saphia Residence là bao nhiêu?</h2>
<p>Theo Luật Nhà ở 2023, người mua, thuê mua căn hộ chung cư phải đóng kinh phí bảo trì phần sở hữu chung bằng 2% giá trị căn hộ hoặc phần diện tích mua. Khoản này tính trên giá bán chưa gồm thuế GTGT và thường được nộp cùng đợt thanh toán gần lúc bàn giao, theo đúng tiến độ ghi trong hợp đồng mua bán.</p>
<p>Ví dụ minh họa: một căn có giá trước thuế 3 tỷ đồng thì kinh phí bảo trì là 60 triệu đồng. Con số này không nằm trong giá căn hộ, nên khi tính tổng tiền cần cộng riêng – bài <a href="/chi-phi-mua-sun-saphia-residence-ngoai-gia-ban/">chi phí mua Sun Saphia Residence ngoài giá bán</a> đã liệt kê đủ các khoản.</p>
<h2>Ai giữ quỹ và giữ đến khi nào?</h2>
<p>Trước khi có ban quản trị, chủ đầu tư giữ kinh phí bảo trì trong tài khoản riêng và không được dùng vào mục đích khác. Theo <a href="https://viettimes.vn/luat-nha-o-2023-go-vuong-nhieu-van-de-quy-bao-tri-cho-cu-dan-post177369.html">VietTimes</a>, Luật Nhà ở 2023 yêu cầu trong 7 ngày kể từ khi ban quản trị nhà chung cư được thành lập, chủ đầu tư phải chuyển giao kinh phí bảo trì kèm lãi tiền gửi cho ban quản trị. Theo <a href="https://plo.vn/luat-nha-o-2023-khong-ban-giao-phi-bao-tri-chung-cu-se-bi-cuong-che-post775685.html">Pháp Luật TP.HCM</a>, nếu không bàn giao, ban quản trị có quyền đề nghị chính quyền yêu cầu và có thể bị cưỡng chế.</p>
<table>
<thead><tr><th>Giai đoạn</th><th>Kinh phí bảo trì Sun Saphia Residence</th></tr></thead>
<tbody>
<tr><td>Ký hợp đồng – trước bàn giao</td><td>Ghi rõ trong hợp đồng, nộp theo tiến độ</td></tr>
<tr><td>Bàn giao – trước hội nghị chung cư</td><td>Chủ đầu tư giữ trong tài khoản riêng</td></tr>
<tr><td>Có ban quản trị</td><td>Chuyển giao trong 7 ngày, kèm lãi tiền gửi</td></tr>
</tbody>
</table>
<!--hh-img:img/sun-saphia/sun-saphia-cdt-khoi-de-pho-bien.jpg|Kinh phí bảo trì Sun Saphia Residence dùng cho phần sở hữu chung như sảnh, thang máy, khối đế (phối cảnh chủ đầu tư)-->
<p>Lãi tiền gửi phát sinh trong thời gian chủ đầu tư giữ quỹ cũng thuộc kinh phí bảo trì Sun Saphia Residence và phải được chuyển giao cùng tiền gốc – đây là điểm cư dân nên đối chiếu khi nhận bàn giao quỹ.</p>
<h2>Quỹ bảo trì được dùng vào việc gì?</h2>
<p>Kinh phí bảo trì Sun Saphia Residence chỉ dùng để bảo trì phần sở hữu chung: thang máy, máy bơm, hệ thống phòng cháy, mái, mặt ngoài, hành lang, sảnh. Với một tòa 30 tầng cao 114 m, 782 căn và 2 tầng hầm như Sun Saphia Residence theo tài liệu chủ đầu tư, chi phí bảo trì thang máy, hệ thống kỹ thuật và mặt dựng ven biển chịu gió muối là đáng kể – quỹ được quản lý tốt thì tòa nhà giữ được chất lượng lâu dài.</p>
<p>Kinh phí bảo trì Sun Saphia Residence khác hoàn toàn phí quản lý hằng tháng. Phí quản lý trả cho vận hành hằng ngày (bảo vệ, vệ sinh, lễ tân); xem bài <a href="/phi-quan-ly-sun-saphia-residence-bao-nhieu/">phí quản lý Sun Saphia Residence</a> để phân biệt.</p>
<h2>Người mua cần kiểm tra gì?</h2>
<ul>
<li>Hợp đồng ghi rõ kinh phí bảo trì Sun Saphia Residence ở mức 2%, cơ sở tính (giá chưa thuế) và thời điểm nộp.</li>
<li>Tài khoản nhận kinh phí bảo trì là tài khoản riêng, tách khỏi tài khoản thanh toán tiền mua.</li>
<li>Giữ biên lai nộp kinh phí bảo trì Sun Saphia Residence – cần khi đối chiếu quyết toán sau này.</li>
<li>Khi dự án tổ chức hội nghị nhà chung cư, tham gia bầu ban quản trị và theo dõi biên bản bàn giao quỹ.</li>
</ul>
<p>Các điều khoản này nằm trong hợp đồng mua bán – xem thêm bài <a href="/hop-dong-mua-ban-sun-saphia-residence/">hợp đồng mua bán Sun Saphia Residence</a>.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Khi khách đọc phiếu tính giá, Hiệp luôn tách riêng dòng kinh phí bảo trì Sun Saphia Residence để khách thấy rõ đây là tiền của chính cư dân, không phải doanh thu của chủ đầu tư. Hiểu đúng khoản này giúp người mua tính đủ tiền chuẩn bị và về sau chủ động giám sát quỹ chung của tòa nhà.</p>
<p>Cần tư vấn hồ sơ mua căn tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: Luật Nhà ở 2023; VietTimes, Pháp Luật TP.HCM (bàn giao kinh phí bảo trì); thông tin dự án theo tài liệu chủ đầu tư. Ví dụ tính chỉ mang tính minh họa.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Kinh phí bảo trì Sun Saphia Residence: khoản 2% đóng khi nào',
			'desc'      => 'Kinh phí bảo trì Sun Saphia Residence bằng 2% giá trị căn hộ: đóng khi nào, chủ đầu tư giữ đến bao giờ, bàn giao ban quản trị trong 7 ngày và cần kiểm tra gì.',
			'points'    => array(
				'Kinh phí bảo trì Sun Saphia Residence bằng 2% giá trị căn hộ (giá chưa thuế), nộp theo tiến độ hợp đồng',
				'Chủ đầu tư giữ quỹ trong tài khoản riêng, chuyển cho ban quản trị trong 7 ngày kể từ khi ban quản trị thành lập',
				'Quỹ chỉ dùng bảo trì phần sở hữu chung, khác với phí quản lý hằng tháng',
			),
			'faq'       => array(
				array( 'Kinh phí bảo trì Sun Saphia Residence có nằm trong giá căn hộ không?', 'Không. Đây là khoản 2% tính riêng trên giá trị căn hộ chưa thuế, người mua nộp thêm theo tiến độ trong hợp đồng.' ),
				array( 'Khi nào chủ đầu tư phải bàn giao quỹ bảo trì?', 'Theo Luật Nhà ở 2023, trong 7 ngày kể từ khi ban quản trị nhà chung cư được thành lập, kèm lãi tiền gửi.' ),
				array( 'Bán lại căn hộ có được nhận lại kinh phí bảo trì không?', 'Không. Kinh phí bảo trì đã nộp thuộc quỹ chung của tòa nhà; người mua sau không phải nộp lại khoản này.' ),
			),
		),
		'sources'  => array(
			'https://viettimes.vn/luat-nha-o-2023-go-vuong-nhieu-van-de-quy-bao-tri-cho-cu-dan-post177369.html',
			'https://plo.vn/luat-nha-o-2023-khong-ban-giao-phi-bao-tri-chung-cu-se-bi-cuong-che-post775685.html',
		),
	);

	/* ---------------- 08/12 11:30 – Đặt cọc mua ---------------- */
	$posts[] = array(
		'slug'     => 'dat-coc-mua-sun-saphia-residence',
		'title'    => 'Đặt cọc mua Sun Saphia Residence: mức tối đa 5% theo Luật Kinh doanh bất động sản 2023 và 6 điều cần đọc trước khi ký',
		'excerpt'  => 'Đặt cọc mua Sun Saphia Residence cần biết gì? Luật Kinh doanh bất động sản 2023 chỉ cho chủ đầu tư thu tiền đặt cọc không quá 5% giá bán khi dự án đủ điều kiện kinh doanh, thỏa thuận phải ghi rõ giá bán.',
		'keyword'  => 'đặt cọc mua Sun Saphia Residence',
		'keywords_extra' => array( 'đặt cọc nhà ở hình thành trong tương lai', 'đặt cọc không quá 5% giá bán' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-12-08 11:30',
		'category' => 'Kinh nghiệm mua nhà',
		'tags'     => array( 'Sun Saphia Residence', 'Pháp lý', 'Đặt cọc' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-cdt-toa-thap-dem.jpg',
		'image_alt' => 'Đặt cọc mua Sun Saphia Residence – tòa tháp về đêm',
		'content'  => <<<HTML
<p>Sau sự kiện giới thiệu ngày 05/12, câu hỏi Hiệp nhận nhiều nhất là <strong>đặt cọc mua Sun Saphia Residence</strong> bao nhiêu, ký giấy gì và tiền cọc có an toàn không. Luật Kinh doanh bất động sản 2023 đã siết chặt việc nhận đặt cọc nhà ở hình thành trong tương lai, nên người mua cần biết rõ giới hạn trước khi chuyển tiền.</p>
<!--hh-featured-->
<h2>Đặt cọc mua Sun Saphia Residence tối đa bao nhiêu?</h2>
<p>Theo khoản 5 Điều 23 Luật Kinh doanh bất động sản 2023 (Luật số 29/2023/QH15), chủ đầu tư chỉ được thu tiền đặt cọc không quá 5% giá bán nhà ở hình thành trong tương lai, và chỉ khi nhà ở đã có đủ điều kiện đưa vào kinh doanh. Thỏa thuận đặt cọc phải ghi rõ giá bán. <a href="https://luatvietnam.vn/tin-van-ban-moi/tu-2025-khong-dat-coc-mua-nha-hinh-thanh-trong-tuong-lai-qua-5-gia-ban-186-96489-article.html">LuatVietnam</a> và <a href="https://thuvienphapluat.vn/van-ban/Bat-dong-san/Luat-Kinh-doanh-bat-dong-san-29-2023-QH15-530116.aspx">Thư viện Pháp luật</a> đều trích dẫn quy định này.</p>
<p>Ví dụ minh họa: căn có giá bán 3 tỷ đồng thì tiền đặt cọc tối đa là 150 triệu đồng. Nếu bên nhận cọc yêu cầu cao hơn mức này cho nhà ở hình thành trong tương lai, người mua nên hỏi lại cơ sở pháp lý.</p>
<h2>Phân biệt giữ chỗ, đặt cọc và hợp đồng mua bán</h2>
<table>
<thead><tr><th>Bước</th><th>Bản chất</th><th>Lưu ý</th></tr></thead>
<tbody>
<tr><td>Phiếu giữ chỗ / booking</td><td>Đăng ký nguyện vọng, thường hoàn lại được</td><td>Đọc kỹ điều kiện hoàn tiền</td></tr>
<tr><td>Thỏa thuận đặt cọc</td><td>Cam kết mua căn cụ thể với giá cụ thể</td><td>Không quá 5% giá bán, ghi rõ giá</td></tr>
<tr><td>Hợp đồng mua bán</td><td>Thanh toán theo tiến độ</td><td>Cần bảo lãnh ngân hàng</td></tr>
</tbody>
</table>
<p>Khi đặt cọc mua Sun Saphia Residence, điều quan trọng là xác định mình đang ký loại giấy nào. Các bước sau đặt cọc được trình bày ở bài <a href="/hop-dong-mua-ban-sun-saphia-residence/">hợp đồng mua bán Sun Saphia Residence</a> và bài <a href="/bao-lanh-ngan-hang-sun-saphia-residence/">bảo lãnh ngân hàng Sun Saphia Residence</a>.</p>
<!--hh-img:img/sun-saphia/sun-saphia-cdt-dem-tren-cao-bien.jpg|Đặt cọc mua Sun Saphia Residence – cần đọc kỹ thỏa thuận trước khi chuyển tiền (phối cảnh chủ đầu tư)-->
<p>Nói ngắn gọn, đặt cọc mua Sun Saphia Residence đúng luật cần ba điều: dự án đủ điều kiện kinh doanh, mức cọc không quá 5% và giá bán ghi rõ trong thỏa thuận.</p>
<h2>6 điều cần đọc trước khi đặt cọc mua Sun Saphia Residence</h2>
<ol>
<li><strong>Bên nhận cọc:</strong> tên pháp nhân, số tài khoản đứng tên ai – chuyển khoản vào tài khoản đúng tên bên ký thỏa thuận.</li>
<li><strong>Căn cụ thể và giá bán:</strong> thỏa thuận phải ghi rõ căn, diện tích và giá bán.</li>
<li><strong>Thời hạn ký hợp đồng mua bán:</strong> bao nhiêu ngày sau đặt cọc, nếu quá hạn thì xử lý ra sao.</li>
<li><strong>Điều kiện mất cọc, hoàn cọc:</strong> trường hợp nào người mua mất cọc, trường hợp nào chủ đầu tư phải hoàn hoặc phạt cọc.</li>
<li><strong>Chính sách áp dụng:</strong> chiết khấu, hỗ trợ lãi suất được ghi vào thỏa thuận hay chỉ trên tờ rơi.</li>
<li><strong>Người đứng tên:</strong> nên quyết định trước, vì đổi tên sau đặt cọc có thể phát sinh thủ tục.</li>
</ol>
<h2>Đặt cọc mua Sun Saphia Residence qua người trung gian</h2>
<p>Không chuyển tiền đặt cọc vào tài khoản cá nhân của người môi giới. Nếu được nhờ giữ hộ hoặc nộp hộ, hãy yêu cầu biên nhận có xác nhận của bên bán. Thông tin chính thức về dự án, bàn giao dự kiến tháng 11/2028 và ngân hàng hỗ trợ được tổng hợp ở trang {$saphia}.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Đặt cọc mua Sun Saphia Residence là bước ràng buộc đầu tiên, nhưng cũng là bước người mua hay ký vội nhất vì sợ hết căn đẹp. Hiệp khuyên dành 15 phút đọc 6 điểm ở trên, chụp lại thỏa thuận và biên nhận chuyển khoản – vài phút cẩn thận lúc này tránh được tranh chấp kéo dài về sau.</p>
<p>Cần hỗ trợ đọc thỏa thuận và chọn căn, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: Luật Kinh doanh bất động sản 2023 (Luật số 29/2023/QH15) theo Thư viện Pháp luật, LuatVietnam; thông tin dự án theo tài liệu chủ đầu tư. Bài chỉ mang tính tham khảo, không thay thế tư vấn pháp lý.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Đặt cọc mua Sun Saphia Residence: tối đa 5% giá bán',
			'desc'      => 'Đặt cọc mua Sun Saphia Residence: chủ đầu tư chỉ được thu không quá 5% giá bán khi dự án đủ điều kiện kinh doanh. 6 điều cần đọc trước khi ký thỏa thuận cọc.',
			'points'    => array(
				'Luật Kinh doanh bất động sản 2023: tiền đặt cọc nhà ở hình thành trong tương lai không quá 5% giá bán',
				'Chỉ được nhận cọc khi nhà ở đủ điều kiện đưa vào kinh doanh; thỏa thuận phải ghi rõ giá bán',
				'Đặt cọc mua Sun Saphia Residence: chuyển khoản đúng tài khoản bên ký, đọc kỹ điều kiện mất cọc, hoàn cọc',
			),
			'faq'       => array(
				array( 'Đặt cọc mua Sun Saphia Residence tối đa bao nhiêu?', 'Theo Luật Kinh doanh bất động sản 2023, chủ đầu tư chỉ được thu tiền đặt cọc không quá 5% giá bán nhà ở hình thành trong tương lai.' ),
				array( 'Phiếu giữ chỗ có phải là đặt cọc không?', 'Không hẳn. Phiếu giữ chỗ thường là đăng ký nguyện vọng và có thể hoàn lại; thỏa thuận đặt cọc gắn với căn cụ thể và giá bán cụ thể.' ),
				array( 'Có nên chuyển tiền đặt cọc qua môi giới?', 'Không nên chuyển vào tài khoản cá nhân. Hãy chuyển vào tài khoản đúng tên bên ký thỏa thuận và giữ biên nhận.' ),
			),
		),
		'sources'  => array(
			'https://thuvienphapluat.vn/van-ban/Bat-dong-san/Luat-Kinh-doanh-bat-dong-san-29-2023-QH15-530116.aspx',
			'https://luatvietnam.vn/tin-van-ban-moi/tu-2025-khong-dat-coc-mua-nha-hinh-thanh-trong-tuong-lai-qua-5-gia-ban-186-96489-article.html',
		),
	);

	/* ---------------- 08/12 16:30 – Lễ hội Quán Thế Âm ---------------- */
	$posts[] = array(
		'slug'     => 'le-hoi-quan-the-am-gan-sun-saphia-residence',
		'title'    => 'Lễ hội Quán Thế Âm gần Sun Saphia Residence: di sản văn hóa phi vật thể quốc gia dưới chân Ngũ Hành Sơn',
		'excerpt'  => 'Lễ hội Quán Thế Âm Ngũ Hành Sơn diễn ra quanh ngày 19 tháng 2 âm lịch, được công nhận di sản văn hóa phi vật thể quốc gia năm 2021. Lễ hội Quán Thế Âm gần Sun Saphia Residence có gì, đi thế nào.',
		'keyword'  => 'lễ hội Quán Thế Âm gần Sun Saphia Residence',
		'keywords_extra' => array( 'Lễ hội Quán Thế Âm Ngũ Hành Sơn', 'lễ hội Đà Nẵng đầu năm' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-12-08 16:30',
		'category' => 'Vị trí – tiện ích',
		'tags'     => array( 'Sun Saphia Residence', 'Ngũ Hành Sơn', 'Lễ hội' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-view-tang-20-ngu-hanh-son-song-co-co.jpg',
		'image_alt' => 'Lễ hội Quán Thế Âm gần Sun Saphia Residence – hướng nhìn về Ngũ Hành Sơn',
		'content'  => <<<HTML
<p><strong>Lễ hội Quán Thế Âm gần Sun Saphia Residence</strong> là lễ hội Phật giáo lớn nhất miền Trung, tổ chức hằng năm dưới chân danh thắng Ngũ Hành Sơn – chỉ cách dự án khoảng 2,5 km. Với người ở và khách thuê dài ngày khu Sơn Thủy, đây là dịp trải nghiệm văn hóa đặc sắc ngay cạnh nhà vào mùa xuân.</p>
<!--hh-featured-->
<h2>Lễ hội Quán Thế Âm gần Sun Saphia Residence diễn ra khi nào?</h2>
<p>Lễ hội thường kéo dài từ ngày 17 đến 19 tháng 2 âm lịch, trong đó ngày 19 là lễ vía Đức Bồ Tát Quán Thế Âm – nghi lễ chính. Theo <a href="https://vov.vn/van-hoa/le-hoi-quan-the-am-ngu-hanh-son-2025-dien-ra-tu-ngay-16-den-193-post1160500.vov">VOV</a>, năm 2025 lễ hội diễn ra từ 16 đến 19/3 dương lịch; năm 2026 rơi vào đầu tháng 4. Vì theo âm lịch, ngày dương lịch thay đổi mỗi năm, thường rơi vào tháng 3 hoặc tháng 4.</p>
<p>Cẩm nang <a href="https://danangstay.com.vn/vi/le-hoi-da-nang-va-hoi-an-mot-nam-ron-rang-vi/">lễ hội Đà Nẵng và Hội An của DanangStay</a> mô tả lễ hội với rước kiệu, nghi lễ Phật giáo và biểu diễn dân gian, xếp cạnh Tết Nguyên đán, Đêm phố cổ Hội An và Lễ hội pháo hoa trong lịch lễ hội cả năm của vùng.</p>
<p>Vì vậy, nếu muốn dự lễ hội Quán Thế Âm gần Sun Saphia Residence, hãy xem lịch âm và thông báo của phường Ngũ Hành Sơn khoảng một tháng trước. Khách thuê dài ngày tháng 3 – 4 có thể hỏi chủ căn hoặc lễ tân lịch lễ hội Quán Thế Âm gần Sun Saphia Residence năm đó.</p>
<h2>Di sản văn hóa phi vật thể quốc gia</h2>
<p>Năm 2021, Bộ Văn hóa, Thể thao và Du lịch công nhận Lễ hội Quán Thế Âm Ngũ Hành Sơn là di sản văn hóa phi vật thể quốc gia; <a href="https://nhandan.vn/post-639670.html">Báo Nhân Dân</a> đưa tin lễ trao bằng di sản. Lễ hội gắn với quần thể chùa trên núi Thủy Sơn và khu vực chùa Quán Thế Âm dưới chân núi.</p>
<table>
<thead><tr><th>Hạng mục</th><th>Thông tin</th></tr></thead>
<tbody>
<tr><td>Thời gian</td><td>17 – 19 tháng 2 âm lịch (chính lễ ngày 19)</td></tr>
<tr><td>Địa điểm</td><td>Danh thắng Ngũ Hành Sơn, phường Ngũ Hành Sơn</td></tr>
<tr><td>Hoạt động</td><td>Lễ vía, rước tượng, hội hoa đăng, trò chơi dân gian</td></tr>
<tr><td>Khoảng cách từ dự án</td><td>Khoảng 2,5 km (theo tài liệu chủ đầu tư)</td></tr>
</tbody>
</table>
<!--hh-img:img/sun-saphia/sun-saphia-cdt-hoang-hon-bien-tren-cao.jpg|Lễ hội Quán Thế Âm gần Sun Saphia Residence – khu Ngũ Hành Sơn nhìn từ trên cao (phối cảnh chủ đầu tư)-->
<h2>Đi lễ hội Quán Thế Âm gần Sun Saphia Residence thế nào?</h2>
<ul>
<li><strong>Di chuyển:</strong> từ dự án tới khu Thủy Sơn qua đường Huyền Trân Công Chúa, xe máy hoặc taxi khoảng 10 phút. Ngày chính lễ rất đông, nên đi sớm hoặc đạp xe.</li>
<li><strong>Trang phục:</strong> kín đáo, lịch sự khi vào chùa.</li>
<li><strong>Giờ đẹp:</strong> sáng sớm để dự lễ; tối để xem hoa đăng (theo chương trình từng năm).</li>
<li><strong>Kết hợp:</strong> leo Thủy Sơn, ghé làng đá Non Nước – xem bài <a href="/lang-da-non-nuoc-gan-sun-saphia-residence/">làng đá Non Nước gần Sun Saphia Residence</a> và bài <a href="/danh-thang-ngu-hanh-son-gan-sun-saphia-residence/">danh thắng Ngũ Hành Sơn</a>.</li>
</ul>
<p>Một ngày trọn vẹn cho lễ hội Quán Thế Âm gần Sun Saphia Residence: sáng dự lễ vía, trưa ăn đặc sản quanh chân núi, chiều về tắm biển Sơn Thủy.</p>
<h2>Ý nghĩa với người ở và chủ căn cho thuê</h2>
<p>Lễ hội Quán Thế Âm gần Sun Saphia Residence thu hút đông phật tử, du khách trong và ngoài nước mỗi năm. Với chủ căn cho thuê, đây là một dịp có nhu cầu lưu trú ngắn ngày ở khu Ngũ Hành Sơn ngoài mùa hè, nhất là nhóm khách đi theo gia đình, đoàn hành hương. Đưa lịch lễ hội vào sổ tay khách và mô tả căn là cách đơn giản để thu hút nhóm khách này.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Hiệp thường giới thiệu với khách rằng Sun Saphia Residence nằm giữa biển và một di sản: phía đông là bãi Sơn Thủy, phía nam là Ngũ Hành Sơn với lễ hội Quán Thế Âm. Giá trị văn hóa gần nhà là thứ không xây thêm được, và là điểm khác biệt so với nhiều dự án ven biển chỉ có biển.</p>
<p>Cần tư vấn căn hộ tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: VOV, Báo Nhân Dân (Lễ hội Quán Thế Âm Ngũ Hành Sơn); cẩm nang DanangStay (tham khảo); khoảng cách theo tài liệu chủ đầu tư. Lịch lễ hội từng năm theo thông báo chính thức của địa phương.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Lễ hội Quán Thế Âm gần Sun Saphia Residence: 19/2 âm lịch',
			'desc'      => 'Lễ hội Quán Thế Âm gần Sun Saphia Residence: di sản văn hóa phi vật thể quốc gia, diễn ra 17 – 19 tháng 2 âm lịch dưới chân Ngũ Hành Sơn, cách dự án 2,5 km.',
			'points'    => array(
				'Lễ hội Quán Thế Âm Ngũ Hành Sơn diễn ra 17 – 19 tháng 2 âm lịch, chính lễ ngày 19',
				'Năm 2021 lễ hội được công nhận di sản văn hóa phi vật thể quốc gia',
				'Lễ hội Quán Thế Âm gần Sun Saphia Residence: cách dự án khoảng 2,5 km',
			),
			'faq'       => array(
				array( 'Lễ hội Quán Thế Âm gần Sun Saphia Residence diễn ra vào tháng mấy dương lịch?', 'Lễ hội theo âm lịch (17 – 19 tháng 2), nên ngày dương lịch thay đổi mỗi năm, thường rơi vào tháng 3 hoặc tháng 4.' ),
				array( 'Từ Sun Saphia Residence tới khu lễ hội bao xa?', 'Danh thắng Ngũ Hành Sơn cách dự án khoảng 2,5 km theo tài liệu chủ đầu tư, đi xe vài phút.' ),
				array( 'Lễ hội Quán Thế Âm có phải di sản quốc gia không?', 'Có. Năm 2021 Bộ Văn hóa, Thể thao và Du lịch công nhận lễ hội là di sản văn hóa phi vật thể quốc gia.' ),
			),
		),
		'sources'  => array(
			'https://vov.vn/van-hoa/le-hoi-quan-the-am-ngu-hanh-son-2025-dien-ra-tu-ngay-16-den-193-post1160500.vov',
			'https://nhandan.vn/post-639670.html',
		),
	);

	/* ---------------- 08/12 18:30 – Thủ tục cấp sổ hồng ---------------- */
	$posts[] = array(
		'slug'     => 'thu-tuc-cap-so-hong-sun-saphia-residence',
		'title'    => 'Thủ tục cấp sổ hồng Sun Saphia Residence: thời hạn 50 ngày sau bàn giao, hồ sơ cần giữ và việc người mua tự làm',
		'excerpt'  => 'Thủ tục cấp sổ hồng Sun Saphia Residence diễn ra sau bàn giao: chủ đầu tư phải nộp hồ sơ đề nghị cấp giấy chứng nhận trong 50 ngày. Người mua cần giữ giấy tờ gì, nộp thuế phí gì và theo dõi ra sao.',
		'keyword'  => 'thủ tục cấp sổ hồng Sun Saphia Residence',
		'keywords_extra' => array( 'cấp giấy chứng nhận căn hộ chung cư', 'thời hạn cấp sổ hồng 50 ngày' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-12-08 18:30',
		'category' => 'Pháp lý nhà đất',
		'tags'     => array( 'Sun Saphia Residence', 'Pháp lý', 'Sổ hồng' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-phoi-canh-thap-bien-hoang-hon.jpg',
		'image_alt' => 'Thủ tục cấp sổ hồng Sun Saphia Residence – tòa tháp ven biển lúc hoàng hôn',
		'content'  => <<<HTML
<p><strong>Thủ tục cấp sổ hồng Sun Saphia Residence</strong> chỉ bắt đầu sau khi căn hộ được bàn giao – theo chủ đầu tư dự kiến tháng 11/2028. Tuy còn xa, người mua nên hiểu quy trình từ bây giờ để giữ đủ giấy tờ trong suốt thời gian thanh toán và biết quyền của mình khi việc cấp giấy chậm.</p>
<!--hh-featured-->
<h2>Thủ tục cấp sổ hồng Sun Saphia Residence: ai làm, trong bao lâu?</h2>
<p>Theo quy định hiện hành được <a href="https://thuviennhadat.vn/phap-ly-nha-dat/thoi-han-cap-so-hong-cho-can-ho-chung-cu-la-bao-lau-700866.html">Thư viện Nhà đất</a> trích dẫn, trong thời hạn 50 ngày kể từ ngày bàn giao nhà ở cho bên mua (hoặc từ khi bên thuê mua thanh toán đủ), chủ đầu tư phải nộp hồ sơ đề nghị cơ quan nhà nước có thẩm quyền cấp giấy chứng nhận cho người mua, trừ trường hợp người mua tự nguyện tự làm thủ tục.</p>
<p>Như vậy, phần lớn thủ tục cấp sổ hồng Sun Saphia Residence do chủ đầu tư thực hiện. Người mua chủ yếu cung cấp giấy tờ cá nhân, ký các tờ khai và nộp các khoản thuế, phí phần mình.</p>
<h2>Các bước chính của thủ tục cấp sổ hồng Sun Saphia Residence</h2>
<table>
<thead><tr><th>Bước</th><th>Ai làm</th><th>Ghi chú</th></tr></thead>
<tbody>
<tr><td>Nhận bàn giao, ký biên bản</td><td>Người mua – chủ đầu tư</td><td>Kiểm tra căn trước khi ký</td></tr>
<tr><td>Thanh toán đợt cuối (theo hợp đồng)</td><td>Người mua</td><td>Thường gắn với lúc nhận giấy chứng nhận</td></tr>
<tr><td>Nộp hồ sơ đề nghị cấp giấy</td><td>Chủ đầu tư</td><td>Trong 50 ngày kể từ bàn giao</td></tr>
<tr><td>Nộp lệ phí trước bạ, lệ phí cấp giấy</td><td>Người mua</td><td>Theo thông báo của cơ quan thuế</td></tr>
<tr><td>Nhận giấy chứng nhận</td><td>Người mua</td><td>Đối chiếu thông tin trên giấy</td></tr>
</tbody>
</table>
<!--hh-img:img/sun-saphia/sun-saphia-cdt-toa-thap-ngay.jpg|Thủ tục cấp sổ hồng Sun Saphia Residence bắt đầu sau khi bàn giao căn hộ (phối cảnh chủ đầu tư)-->
<p>Nếu quá 50 ngày mà chủ đầu tư chưa nộp hồ sơ, người mua có quyền yêu cầu chủ đầu tư giải thích bằng văn bản và đề nghị cơ quan quản lý nhà nước can thiệp. Theo dõi thủ tục cấp sổ hồng Sun Saphia Residence qua các thông báo chính thức của chủ đầu tư, ban quản lý tòa nhà và lưu lại mọi văn bản trao đổi.</p>
<h2>Giấy tờ người mua cần giữ từ bây giờ</h2>
<ul>
<li>Thỏa thuận đặt cọc, hợp đồng mua bán và các phụ lục.</li>
<li>Toàn bộ phiếu thu, ủy nhiệm chi theo từng đợt thanh toán.</li>
<li>Thư bảo lãnh ngân hàng (nếu có) – xem bài <a href="/bao-lanh-ngan-hang-sun-saphia-residence/">bảo lãnh ngân hàng Sun Saphia Residence</a>.</li>
<li>Biên lai nộp kinh phí bảo trì 2% – xem bài <a href="/kinh-phi-bao-tri-sun-saphia-residence/">kinh phí bảo trì Sun Saphia Residence</a>.</li>
<li>Biên bản bàn giao căn hộ, giấy tờ tùy thân và giấy tờ hôn nhân của người đứng tên.</li>
</ul>
<p>Giấy tờ đầy đủ giúp thủ tục cấp sổ hồng Sun Saphia Residence không bị trả hồ sơ vì sai lệch thông tin. Nếu đã chuyển nhượng hợp đồng trước bàn giao, cần giữ thêm văn bản chuyển nhượng có xác nhận của chủ đầu tư.</p>
<h2>Thời hạn sở hữu ghi trên giấy</h2>
<p>Khi hoàn tất thủ tục cấp sổ hồng Sun Saphia Residence, giấy sẽ ghi thời hạn sử dụng. Theo tài liệu chủ đầu tư, thời hạn dự án là 50 năm kể từ ngày 17/09/2026; công trình cấp I, niên hạn sử dụng 100 năm. Bài <a href="/phap-ly-sun-saphia-residence-so-huu-bao-lau/">pháp lý Sun Saphia Residence</a> phân tích kỹ thời hạn này. Khi nhận giấy, người mua nên đối chiếu thời hạn, diện tích, số căn và thông tin cá nhân.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Khách mua căn đầu tiên thường hỏi Hiệp "bao giờ có sổ". Câu trả lời đúng là: quy trình bắt đầu sau bàn giao, chủ đầu tư có nghĩa vụ nộp hồ sơ trong 50 ngày, còn việc người mua làm được ngay hôm nay là lưu đủ chứng từ thanh toán. Thủ tục cấp sổ hồng Sun Saphia Residence sẽ nhanh hơn nhiều khi hồ sơ của mình sạch sẽ.</p>
<p>Cần tư vấn hồ sơ mua căn tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: quy định về thời hạn nộp hồ sơ cấp giấy chứng nhận (Luật Nhà ở 2023, Luật Kinh doanh bất động sản 2023) theo Thư viện Nhà đất, <a href="https://luatvietnam.vn/dat-dai/luat-kinh-doanh-bat-dong-san-cua-quoc-hoi-so-29-2023-qh15-284798-d1.html">LuatVietnam</a>; thông tin dự án theo tài liệu chủ đầu tư. Bài chỉ mang tính tham khảo.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Thủ tục cấp sổ hồng Sun Saphia Residence: hạn 50 ngày',
			'desc'      => 'Thủ tục cấp sổ hồng Sun Saphia Residence: chủ đầu tư nộp hồ sơ trong 50 ngày sau bàn giao. Các bước, giấy tờ người mua cần giữ và lệ phí phải nộp.',
			'points'    => array(
				'Chủ đầu tư phải nộp hồ sơ đề nghị cấp giấy chứng nhận trong 50 ngày kể từ ngày bàn giao',
				'Thủ tục cấp sổ hồng Sun Saphia Residence bắt đầu sau bàn giao, dự kiến từ tháng 11/2028',
				'Người mua cần giữ đủ hợp đồng, phiếu thu từng đợt, biên lai kinh phí bảo trì và biên bản bàn giao',
			),
			'faq'       => array(
				array( 'Thủ tục cấp sổ hồng Sun Saphia Residence do ai làm?', 'Chủ đầu tư nộp hồ sơ đề nghị cấp giấy chứng nhận cho người mua trong 50 ngày kể từ bàn giao, trừ khi người mua tự nguyện tự làm.' ),
				array( 'Người mua phải nộp những khoản gì khi làm sổ?', 'Chủ yếu là lệ phí trước bạ và lệ phí cấp giấy chứng nhận theo thông báo của cơ quan nhà nước.' ),
				array( 'Căn hộ Sun Saphia Residence sở hữu bao lâu?', 'Theo tài liệu chủ đầu tư, thời hạn dự án 50 năm kể từ 17/09/2026; công trình cấp I, niên hạn sử dụng 100 năm.' ),
			),
		),
		'sources'  => array(
			'https://thuviennhadat.vn/phap-ly-nha-dat/thoi-han-cap-so-hong-cho-can-ho-chung-cu-la-bao-lau-700866.html',
			'https://luatvietnam.vn/dat-dai/luat-kinh-doanh-bat-dong-san-cua-quoc-hoi-so-29-2023-qh15-284798-d1.html',
		),
	);

	/* ---------------- 09/12 11:30 – Chỗ đỗ ô tô ---------------- */
	$posts[] = array(
		'slug'     => 'cho-do-o-to-sun-saphia-residence',
		'title'    => 'Chỗ đỗ ô tô Sun Saphia Residence: 2 tầng hầm, quyền mua hay thuê chỗ đậu xe theo Luật Nhà ở 2023',
		'excerpt'  => 'Chỗ đỗ ô tô Sun Saphia Residence nằm ở 2 tầng hầm. Theo Luật Nhà ở 2023, người mua căn hộ quyết định mua hay thuê chỗ để xe ô tô, chi phí này không được tính vào giá căn hộ và cư dân được ưu tiên.',
		'keyword'  => 'chỗ đỗ ô tô Sun Saphia Residence',
		'keywords_extra' => array( 'chỗ để xe ô tô chung cư', 'hầm đỗ xe chung cư ven biển' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-12-09 11:30',
		'category' => 'Kinh nghiệm mua nhà',
		'tags'     => array( 'Sun Saphia Residence', 'Hầm xe', 'Pháp lý' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-cdt-khoi-de-pho-bien.jpg',
		'image_alt' => 'Chỗ đỗ ô tô Sun Saphia Residence – khối đế và lối vào tòa tháp',
		'content'  => <<<HTML
<p>Với gia đình có xe hơi, <strong>chỗ đỗ ô tô Sun Saphia Residence</strong> là câu hỏi cần trả lời trước khi chọn căn. Tòa tháp 30 tầng có 2 tầng hầm theo tài liệu chủ đầu tư, nhưng số chỗ, giá và hình thức mua hay thuê chỗ đỗ cần chờ thông tin chính thức. Bài này nêu khung pháp lý theo Luật Nhà ở 2023 để người mua biết quyền của mình.</p>
<!--hh-featured-->
<h2>Chỗ đỗ ô tô Sun Saphia Residence nằm ở đâu?</h2>
<p>Theo tài liệu chủ đầu tư, Sun Saphia Residence là tòa 30 tầng cao 114 m, 782 căn, có khối đế thương mại và 2 tầng hầm đỗ xe. Số chỗ ô tô cụ thể, cách phân bổ giữa cư dân và khách vãng lai sẽ do chủ đầu tư công bố theo hồ sơ dự án được duyệt; hiện chưa có thông tin chính thức nên Hiệp không nêu con số.</p>
<h2>Luật Nhà ở 2023 nói gì về chỗ để xe ô tô?</h2>
<p>Theo Điều 144 Luật Nhà ở 2023, được <a href="https://thuvienphapluat.vn/phap-luat-nha-dat/cho-de-xe-nha-chung-cu-duoc-quy-dinh-nhu-the-nao-theo-luat-nha-o-moi-nhat-7456.html">Thư viện Pháp luật</a> phân tích:</p>
<ul>
<li>Chủ đầu tư phải xây dựng chỗ để xe phục vụ chủ sở hữu, người sử dụng chung cư, gồm cả ô tô và xe hai bánh.</li>
<li>Việc bố trí chỗ để xe ô tô phải ưu tiên chủ sở hữu căn hộ trước, sau đó mới dành chỗ cho xe công cộng.</li>
<li>Người mua căn hộ quyết định có mua hoặc thuê chỗ để xe ô tô hay không; nếu không mua, không thuê thì chỗ đó do chủ đầu tư quản lý.</li>
<li>Chủ đầu tư phải công khai chi phí đầu tư chỗ để xe ô tô và không được tính chi phí này vào giá bán căn hộ.</li>
</ul>
<p>Chỗ để xe đạp, xe máy, xe cho người khuyết tật thuộc sở hữu chung của cư dân. Vì vậy, khi hỏi về chỗ đỗ ô tô Sun Saphia Residence, cần tách rõ hai loại chỗ này.</p>
<!--hh-img:img/sun-saphia/sun-saphia-phoi-canh-dem-toa-thap-ven-bien.jpg|Chỗ đỗ ô tô Sun Saphia Residence bố trí ở 2 tầng hầm của tòa tháp (phối cảnh chủ đầu tư)-->
<p>Tóm lại, chỗ đỗ ô tô Sun Saphia Residence không bắt buộc phải mua kèm căn hộ, và cư dân được ưu tiên trước người ngoài.</p>
<h2>Mua hay thuê chỗ đỗ ô tô Sun Saphia Residence?</h2>
<table>
<thead><tr><th>Lựa chọn</th><th>Phù hợp</th><th>Cần hỏi</th></tr></thead>
<tbody>
<tr><td>Mua chỗ đỗ</td><td>Gia đình ở lâu dài, có xe riêng</td><td>Giá, hợp đồng riêng, quyền chuyển nhượng</td></tr>
<tr><td>Thuê theo tháng</td><td>Người chưa chắc có xe, chủ căn cho thuê</td><td>Mức phí, thời hạn, chỗ cố định hay không</td></tr>
<tr><td>Không dùng</td><td>Studio cho thuê ngắn ngày</td><td>Chỗ đỗ cho khách, xe công nghệ đón trả</td></tr>
</tbody>
</table>
<p>Phần lớn tòa nhà là studio (513 căn theo tài liệu chủ đầu tư) – nhóm căn thường cho thuê, khách đi taxi, xe công nghệ. Gia đình mua căn 2PN để ở nên hỏi sớm về chỗ đỗ ô tô Sun Saphia Residence vì số căn 2PN ít và nhu cầu ô tô tập trung ở nhóm này – xem bài <a href="/can-2pn-sun-saphia-residence-60-70m2/">căn 2PN Sun Saphia Residence</a>.</p>
<h2>Lưu ý cho khu ven biển</h2>
<p>Mùa mưa lớn, nhiều chung cư ở Đà Nẵng từng được khuyến cáo đưa xe ra khỏi tầng hầm để tránh ngập (theo thông báo phòng chống thiên tai của thành phố). Khi nhận bàn giao, nên hỏi ban quản lý phương án thoát nước hầm và quy trình di dời xe khi có cảnh báo. Bài <a href="/ban-giao-sun-saphia-residence-kiem-tra-gi/">bàn giao Sun Saphia Residence kiểm tra gì</a> có danh sách kiểm tra chi tiết.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Quy định mới khá có lợi cho người mua: chỗ đỗ ô tô Sun Saphia Residence là lựa chọn riêng, không bị gộp vào giá căn. Hiệp khuyên gia đình có xe hỏi rõ số chỗ, giá mua hoặc thuê và hợp đồng chỗ đỗ ngay khi chủ đầu tư công bố, đừng để đến lúc bàn giao mới tìm chỗ.</p>
<p>Cần tư vấn chọn căn tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: Luật Nhà ở 2023 (Điều 144) theo Thư viện Pháp luật; thông tin dự án theo tài liệu chủ đầu tư. Số chỗ đỗ, giá mua, thuê chỗ đỗ chưa được công bố.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Chỗ đỗ ô tô Sun Saphia Residence: 2 tầng hầm, mua hay thuê',
			'desc'      => 'Chỗ đỗ ô tô Sun Saphia Residence ở 2 tầng hầm. Theo Luật Nhà ở 2023, người mua tự quyết mua hay thuê chỗ đỗ, chi phí không tính vào giá căn hộ.',
			'points'    => array(
				'Sun Saphia Residence có 2 tầng hầm đỗ xe theo tài liệu chủ đầu tư; số chỗ ô tô chưa công bố',
				'Luật Nhà ở 2023: người mua quyết định mua hay thuê chỗ để xe ô tô, chi phí không tính vào giá căn hộ',
				'Chỗ đỗ ô tô Sun Saphia Residence phải ưu tiên cư dân trước xe công cộng',
			),
			'faq'       => array(
				array( 'Chỗ đỗ ô tô Sun Saphia Residence có bắt buộc mua không?', 'Không. Theo Luật Nhà ở 2023, người mua căn hộ tự quyết định mua hoặc thuê chỗ để xe ô tô.' ),
				array( 'Giá chỗ đỗ ô tô có nằm trong giá căn hộ không?', 'Không. Chủ đầu tư phải công khai chi phí đầu tư chỗ để xe ô tô và không được tính vào giá bán căn hộ.' ),
				array( 'Chỗ để xe máy ở chung cư thuộc về ai?', 'Chỗ để xe đạp, xe máy, xe cho người khuyết tật thuộc phần sở hữu chung của các chủ sở hữu căn hộ.' ),
			),
		),
		'sources'  => array(
			'https://thuvienphapluat.vn/phap-luat-nha-dat/cho-de-xe-nha-chung-cu-duoc-quy-dinh-nhu-the-nao-theo-luat-nha-o-moi-nhat-7456.html',
			'https://plo.vn/mua-lon-chuyen-gia-khuyen-nguoi-dan-da-nang-phai-ke-cao-do-dac-den-co-nay-post876707.html',
		),
	);

	/* ---------------- 09/12 16:30 – Mùa mưa bão ---------------- */
	$posts[] = array(
		'slug'     => 'mua-mua-bao-o-sun-saphia-residence',
		'title'    => 'Mùa mưa bão ở Sun Saphia Residence: căn hộ ven biển cần chuẩn bị gì từ tháng 9 đến tháng 12',
		'excerpt'  => 'Mùa mưa bão ở Sun Saphia Residence rơi vào khoảng tháng 9 – 12. Chủ căn và người ở cần chuẩn bị gì cho cửa kính, ban công, tầng hầm, đồ đạc và khách thuê khi có cảnh báo bão.',
		'keyword'  => 'mùa mưa bão ở Sun Saphia Residence',
		'keywords_extra' => array( 'mùa mưa bão Đà Nẵng', 'căn hộ ven biển mùa bão' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-12-09 16:30',
		'category' => 'Kinh nghiệm mua nhà',
		'tags'     => array( 'Sun Saphia Residence', 'Mùa mưa bão', 'Căn hộ ven biển' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-view-tang-10-ban-cong-bien.jpg',
		'image_alt' => 'Mùa mưa bão ở Sun Saphia Residence – ban công nhìn biển',
		'content'  => <<<HTML
<p><strong>Mùa mưa bão ở Sun Saphia Residence</strong> là điều người mua căn hộ ven biển Đà Nẵng nên tính đến từ đầu. Khoảng tháng 9 đến tháng 12 hằng năm, thành phố thường có bão, áp thấp và mưa lớn. Căn hộ cao tầng ven biển an toàn về kết cấu, nhưng vẫn cần chuẩn bị đúng cách cho cửa kính, ban công, xe trong hầm và khách thuê.</p>
<!--hh-featured-->
<h2>Mùa mưa bão ở Sun Saphia Residence: thời tiết thế nào?</h2>
<p>Năm 2025, Đà Nẵng phải ứng phó nhiều cơn bão và đợt mưa lớn. Theo <a href="https://nhandan.vn/ocop/da-nang-trien-khai-ung-pho-bao-so-10-post910979.html">Báo Nhân Dân</a>, bão số 10 cuối tháng 9 được dự báo có gió vùng gần tâm cấp 10 – 13, giật cấp 16. Theo <a href="https://plo.vn/mua-lon-chuyen-gia-khuyen-nguoi-dan-da-nang-phai-ke-cao-do-dac-den-co-nay-post876707.html">Pháp Luật TP.HCM</a>, các đợt mưa lớn cuối năm khiến nhiều khu vực ngập và người dân được khuyến cáo kê cao đồ đạc. Đây là bối cảnh chung mà mọi dự án ven biển cần tính.</p>
<h2>Kết cấu tòa nhà và những gì người ở cần lo</h2>
<p>Theo tài liệu chủ đầu tư, Sun Saphia Residence là công trình cấp I, niên hạn sử dụng 100 năm, cao 114 m – thiết kế phải tính tải trọng gió theo tiêu chuẩn cho công trình cao tầng ven biển (xem bài <a href="/cong-trinh-cap-i-nien-han-100-nam-sun-saphia/">công trình cấp I niên hạn 100 năm</a>). Vì vậy trong mùa mưa bão ở Sun Saphia Residence, việc người ở cần lo không phải kết cấu mà là các hạng mục nhỏ trong căn và trong hầm.</p>
<table>
<thead><tr><th>Hạng mục</th><th>Việc nên làm khi có cảnh báo bão</th></tr></thead>
<tbody>
<tr><td>Cửa kính, cửa ban công</td><td>Đóng chốt, kiểm tra gioăng, không mở cửa khi gió giật</td></tr>
<tr><td>Ban công</td><td>Đưa chậu cây, bàn ghế, đồ phơi vào trong</td></tr>
<tr><td>Ô tô, xe máy trong hầm</td><td>Theo hướng dẫn ban quản lý, di dời khi có cảnh báo ngập</td></tr>
<tr><td>Điện, nước</td><td>Sạc sẵn thiết bị, trữ nước uống, đèn pin</td></tr>
</tbody>
</table>
<!--hh-img:img/sun-saphia/sun-saphia-view-tang-25-phong-ngu-song.jpg|Mùa mưa bão ở Sun Saphia Residence – đóng chốt cửa kính, dọn ban công khi có cảnh báo (ảnh minh họa)-->
<p>Trong mùa mưa bão ở Sun Saphia Residence, nên lưu số điện thoại lễ tân, ban quản lý và theo dõi bản tin dự báo thời tiết của thành phố trong những ngày có áp thấp. Phần lớn đợt mưa bão chỉ kéo dài vài ngày; chuẩn bị trước giúp sinh hoạt trong căn hộ gần như không bị gián đoạn.</p>
<h2>Chủ căn cho thuê cần chuẩn bị gì?</h2>
<ul>
<li><strong>Sổ tay khách:</strong> thêm mục hướng dẫn mùa mưa bão ở Sun Saphia Residence, số điện thoại lễ tân, ban quản lý.</li>
<li><strong>Chính sách hủy phòng:</strong> ghi rõ cách xử lý khi khách hủy do bão để tránh tranh cãi.</li>
<li><strong>Bảo hiểm:</strong> cân nhắc bảo hiểm tài sản cho nội thất – xem bài <a href="/bao-hiem-can-ho-cho-thue-sun-saphia/">bảo hiểm căn hộ cho thuê Sun Saphia</a>.</li>
<li><strong>Bảo dưỡng sau mùa mưa:</strong> kiểm tra gioăng cửa, chống thấm ban công, rỉ sét phụ kiện – bài <a href="/bao-duong-can-ho-ven-bien-sun-saphia-residence/">bảo dưỡng căn hộ ven biển</a> có danh sách việc cần làm.</li>
</ul>
<h2>Mùa mưa bão ở Sun Saphia Residence có ảnh hưởng cho thuê?</h2>
<p>Tháng 10 – 12 là mùa thấp điểm khách tắm biển. Mùa mưa bão ở Sun Saphia Residence nên được tính vào bảng dòng tiền với công suất thấp hơn, bù lại bằng khách thuê dài hạn, khách công tác và khách lướt sóng (mùa sóng tháng 9 – 3). Bài <a href="/cho-thue-sun-saphia-residence-mua-thap-diem/">cho thuê Sun Saphia Residence mùa thấp điểm</a> đã phân tích kỹ.</p>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Hiệp không giấu khách chuyện mùa mưa bão ở Sun Saphia Residence, vì ai mua nhà ven biển Đà Nẵng cũng sẽ trải qua. Điều quan trọng là chọn tòa nhà kết cấu tốt, ban quản lý có quy trình ứng phó rõ ràng và chủ căn chuẩn bị sẵn vài việc nhỏ. Làm đúng, mùa bão chỉ là vài ngày ở trong nhà ngắm mưa biển.</p>
<p>Cần tư vấn căn hộ ven biển tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: Báo Nhân Dân, Pháp Luật TP.HCM (mưa bão Đà Nẵng 2025); thông tin công trình theo tài liệu chủ đầu tư. Luôn làm theo hướng dẫn của chính quyền và ban quản lý tòa nhà khi có thiên tai.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Mùa mưa bão ở Sun Saphia Residence: chuẩn bị tháng 9 – 12',
			'desc'      => 'Mùa mưa bão ở Sun Saphia Residence khoảng tháng 9 – 12: chuẩn bị cửa kính, ban công, xe trong hầm, khách thuê và bảo dưỡng căn hộ ven biển sau mùa mưa.',
			'points'    => array(
				'Mùa mưa bão Đà Nẵng thường rơi vào khoảng tháng 9 – 12',
				'Sun Saphia Residence là công trình cấp I, niên hạn 100 năm theo tài liệu chủ đầu tư',
				'Mùa mưa bão ở Sun Saphia Residence: lo cửa kính, ban công, xe trong hầm và sổ tay cho khách thuê',
			),
			'faq'       => array(
				array( 'Mùa mưa bão ở Sun Saphia Residence kéo dài bao lâu?', 'Mùa mưa bão Đà Nẵng thường từ khoảng tháng 9 đến tháng 12; mỗi cơn bão, đợt mưa lớn thường ảnh hưởng vài ngày.' ),
				array( 'Ở căn hộ cao tầng ven biển khi có bão có an toàn không?', 'Công trình cao tầng được thiết kế theo tải trọng gió; người ở cần đóng chốt cửa, dọn ban công và làm theo hướng dẫn ban quản lý.' ),
				array( 'Có nên để ô tô trong hầm khi mưa lớn?', 'Nên theo dõi thông báo của ban quản lý; khi có cảnh báo ngập, di dời xe theo hướng dẫn.' ),
			),
		),
		'sources'  => array(
			'https://nhandan.vn/ocop/da-nang-trien-khai-ung-pho-bao-so-10-post910979.html',
			'https://plo.vn/mua-lon-chuyen-gia-khuyen-nguoi-dan-da-nang-phai-ke-cao-do-dac-den-co-nay-post876707.html',
		),
	);

	/* ---------------- 09/12 18:30 – Đón giao thừa 2027 ---------------- */
	$posts[] = array(
		'slug'     => 'don-giao-thua-gan-sun-saphia-residence',
		'rev'      => 2, // 16/12: thêm link về bài Sun Saphia đợt 17.
		'title'    => 'Đón giao thừa gần Sun Saphia Residence: lịch Lễ hội Chào năm mới Đà Nẵng 2027 và điểm countdown cho cư dân khu Sơn Thủy',
		'excerpt'  => 'Lễ hội Chào năm mới Đà Nẵng 2027 diễn ra 30/12/2026 – 3/1/2027, đêm 31/12 có thuyền hoa, pháo hoa không nổ và cầu Rồng phun lửa. Đón giao thừa gần Sun Saphia Residence nên đi đâu, mất bao lâu.',
		'keyword'  => 'đón giao thừa gần Sun Saphia Residence',
		'keywords_extra' => array( 'Lễ hội Chào năm mới Đà Nẵng 2027', 'countdown Đà Nẵng 2027' ),
		'project'  => 'sun-saphia-residence',
		'schedule' => '2026-12-09 18:30',
		'category' => 'Vị trí – tiện ích',
		'tags'     => array( 'Sun Saphia Residence', 'Giao thừa 2027', 'Lễ hội Đà Nẵng' ),
		'image'    => 'plugin:img/sun-saphia/sun-saphia-cdt-dem-tren-cao-bien.jpg',
		'image_alt' => 'Đón giao thừa gần Sun Saphia Residence – thành phố ven biển về đêm',
		'content'  => <<<HTML
<p>Câu hỏi <strong>đón giao thừa gần Sun Saphia Residence</strong> đi đâu được nhiều khách thuê dài ngày và người dân khu Sơn Thủy quan tâm khi Đà Nẵng vừa công bố Lễ hội Chào năm mới 2027. Năm nay thành phố tổ chức chuỗi hoạt động 5 ngày, trung tâm là phố đi bộ Bạch Đằng bên sông Hàn, cùng nhiều điểm countdown khác.</p>
<!--hh-featured-->
<h2>Lễ hội Chào năm mới Đà Nẵng 2027 có gì?</h2>
<p>Theo <a href="https://www.vietnamplus.vn/da-nang-to-chuc-dai-tiec-chao-nam-moi-2027-voi-chuoi-hoat-dong-dac-sac-post1148045.vnp">VietnamPlus</a> và <a href="https://baovanhoa.vn/da-nang-to-chuc-le-hoi-chao-nam-moi-2027-voi-chuoi-hoat-dong-dac-sac-ben-song-han.html">Báo Văn hóa</a>, Lễ hội Chào năm mới Đà Nẵng 2027 diễn ra từ 30/12/2026 đến 3/1/2027 với chủ đề "Đà Nẵng cùng thế giới đón năm mới". Đêm 31/12, khoảng 15 – 20 thuyền hoa diễu hành trên sông Hàn từ 23 giờ; đúng giao thừa, pháo hoa quốc phòng không nổ được bắn trên thuyền hoa và dọc phố Bạch Đằng (khoảng 300 quả) trong 3 – 5 phút, cầu Rồng phun lửa, phun nước.</p>
<p>Cẩm nang <a href="https://danangstay.com.vn/vi/giao-thua-da-nang-2027/">đón giao thừa Đà Nẵng 2027 của DanangStay</a> lưu ý năm nay không có màn pháo hoa tầm cao như lễ hội DIFF, nên chỗ đứng quan trọng hơn giờ đến: nên chọn đoạn sông giữa cầu Rồng và cầu Trần Thị Lý, nơi thuyền hoa tập trung, và có mặt trước 22 giờ.</p>
<h2>Đón giao thừa gần Sun Saphia Residence: chọn điểm nào?</h2>
<table>
<thead><tr><th>Điểm countdown</th><th>Hoạt động đêm 31/12 (theo kế hoạch)</th><th>Phù hợp</th></tr></thead>
<tbody>
<tr><td>Phố đi bộ Bạch Đằng</td><td>"Đà Nẵng – Chạm thời khắc 00h00", thuyền hoa, pháo hoa, cầu Rồng</td><td>Người thích không khí lễ hội đông vui</td></tr>
<tr><td>Bờ đông sông Hàn, quanh cầu Rồng</td><td>Xem cầu Rồng phun lửa, cây thông 18 – 20 m</td><td>Gia đình, muốn tránh sân khấu chính</td></tr>
<tr><td>Quảng trường biển Tam Thanh</td><td>Da Nang Countdown 2027 từ 22 giờ</td><td>Người ở phía nam thành phố</td></tr>
</tbody>
</table>
<p>Muốn đón giao thừa gần Sun Saphia Residence ở sông Hàn thì từ dự án, khu cầu Rồng đi khoảng 15 – 20 phút bằng xe trong ngày thường – xem bài <a href="/sun-saphia-residence-di-trung-tam-da-nang/">Sun Saphia Residence đi trung tâm Đà Nẵng</a>. Đêm giao thừa đường đông và có phân luồng, nên đi sớm, gửi xe xa khu trung tâm rồi đi bộ, hoặc chọn bờ đông sông Hàn để về dễ hơn.</p>
<!--hh-img:img/sun-saphia/sun-saphia-phoi-canh-dem-toa-thap-ven-bien.jpg|Đón giao thừa gần Sun Saphia Residence – tòa tháp ven biển về đêm (phối cảnh chủ đầu tư)-->
<p>Nếu không muốn chen đông, đón giao thừa gần Sun Saphia Residence có thể đơn giản hơn: các nhà hàng, quán cà phê ven biển khu Ngũ Hành Sơn thường có chương trình riêng đêm 31/12, rồi sáng 1/1 ra biển. Với gia đình có trẻ nhỏ, đón giao thừa gần Sun Saphia Residence theo cách này nhẹ nhàng hơn nhiều.</p>
<h2>Ở nhà ngắm năm mới hay ra phố?</h2>
<p>Khi dự án hoàn thành (dự kiến bàn giao tháng 11/2028 theo chủ đầu tư), cư dân tầng cao có góc nhìn về phía thành phố và biển. Pháo hoa giao thừa năm nay bắn thấp, không nổ nên khó thấy từ xa; vì vậy đón giao thừa gần Sun Saphia Residence theo kiểu "ngồi nhà xem pháo hoa" phụ thuộc vào hình thức bắn từng năm. Sáng mùng 1, cư dân có thể ra biển Sơn Thủy đón bình minh đầu năm – bài <a href="/ngam-binh-minh-o-sun-saphia-residence/">ngắm bình minh ở Sun Saphia Residence</a> có giờ mặt trời mọc tham khảo.</p>
<h2>Gợi ý cho chủ căn cho thuê</h2>
<ul>
<li>Dịp 30/12 – 3/1 khách lưu trú tăng, khách hỏi đón giao thừa gần Sun Saphia Residence nhiều, nên mở lịch đặt phòng sớm.</li>
<li>Gửi khách lịch lễ hội, điểm countdown và lưu ý phân luồng giao thông.</li>
<li>Gợi ý phương án đón giao thừa gần Sun Saphia Residence cho khách có trẻ nhỏ: bờ đông sông Hàn hoặc biển Sơn Thủy sáng mùng 1.</li>
</ul>
<h2>Nhận định của Hoàng Hiệp</h2>
<p>Đà Nẵng ngày càng đầu tư cho các dịp lễ cuối năm, từ đường hoa biển đến lễ hội chào năm mới. Hiệp thấy với căn hộ khu Sơn Thủy, lợi thế là ở yên tĩnh bên biển nhưng chỉ khoảng 20 phút là tới trung tâm lễ hội – đúng kiểu sống mà nhiều khách thuê dài ngày, Việt kiều về ăn Tết tìm kiếm.</p>
<p>Cần tư vấn căn hộ tại {$saphia}, liên hệ <strong>Hoàng Hiệp – 0904 567 009</strong> (gọi/Zalo).</p>
<p class="src">Nguồn: VietnamPlus, Báo Văn hóa (Lễ hội Chào năm mới Đà Nẵng 2027); cẩm nang DanangStay (tham khảo); thông tin dự án theo tài liệu chủ đầu tư. Lịch lễ hội là kế hoạch dự kiến, có thể thay đổi theo thông báo của thành phố.</p>
<p>Nếu ở lại Đà Nẵng dịp cuối năm, xem thêm gợi ý <a href="/ky-nghi-cuoi-nam-va-sun-saphia-residence/">kỳ nghỉ cuối năm và Sun Saphia Residence</a>.</p>
HTML
		,
		'seo'      => array(
			'seo_title' => 'Đón giao thừa gần Sun Saphia Residence: lịch countdown 2027',
			'desc'      => 'Đón giao thừa gần Sun Saphia Residence: Lễ hội Chào năm mới Đà Nẵng 2027 từ 30/12 đến 3/1, thuyền hoa, cầu Rồng phun lửa, điểm countdown và cách đi lại.',
			'points'    => array(
				'Lễ hội Chào năm mới Đà Nẵng 2027 diễn ra từ 30/12/2026 đến 3/1/2027, trung tâm là phố đi bộ Bạch Đằng',
				'Đêm 31/12: 15 – 20 thuyền hoa, pháo hoa không nổ 3 – 5 phút, cầu Rồng phun lửa, phun nước',
				'Đón giao thừa gần Sun Saphia Residence: tới khu sông Hàn khoảng 15 – 20 phút ngày thường, nên đi trước 22 giờ',
			),
			'faq'       => array(
				array( 'Đón giao thừa gần Sun Saphia Residence nên đi đâu?', 'Điểm chính là phố đi bộ Bạch Đằng và khu cầu Rồng – sông Hàn; ngoài ra có Da Nang Countdown 2027 ở quảng trường biển Tam Thanh.' ),
				array( 'Pháo hoa giao thừa Đà Nẵng 2027 bắn ở đâu?', 'Theo kế hoạch, pháo hoa quốc phòng không nổ bắn trên thuyền hoa giữa sông Hàn và dọc phố Bạch Đằng trong khoảng 3 – 5 phút.' ),
				array( 'Lễ hội Chào năm mới Đà Nẵng 2027 kéo dài mấy ngày?', 'Năm ngày, từ 30/12/2026 đến 3/1/2027, với nhiều hoạt động văn hóa, ẩm thực và nghệ thuật.' ),
			),
		),
		'sources'  => array(
			'https://www.vietnamplus.vn/da-nang-to-chuc-dai-tiec-chao-nam-moi-2027-voi-chuoi-hoat-dong-dac-sac-post1148045.vnp',
			'https://baovanhoa.vn/da-nang-to-chuc-le-hoi-chao-nam-moi-2027-voi-chuoi-hoat-dong-dac-sac-ben-song-han.html',
		),
	);

	return $posts;
}
