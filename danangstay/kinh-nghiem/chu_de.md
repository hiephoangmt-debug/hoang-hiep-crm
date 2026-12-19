# Danh sách bài kinh nghiệm (lịch tự động lấy từ trên xuống)

Mỗi sáng, lịch tự động lấy dòng `[ ]` đầu tiên, viết bản VI rồi bản KO. Xong thì đổi thành `[x]` và ghi link.

**QUY TẮC (người dùng 19/12/2026: "Không cần nói đặt xe"):** lời mời liên hệ Vân Trần chỉ nói vé, phòng, lịch trình, vé máy bay; KHÔNG mời đặt xe, xe đưa đón, thuê xe riêng. Thông tin đi lại khách cần biết (Grab, taxi, xe buýt, thời gian di chuyển) vẫn được viết như hướng dẫn, không kèm lời chào dịch vụ xe.

Ưu tiên bài **theo mùa** khi sắp tới dịp: Tết, pháo hoa DIFF, hè. Lịch tự động được phép đưa một bài theo mùa lên trước.

**Dòng có [PQ]** (người dùng yêu cầu 17/12/2026: "lâu lâu có bài link với trang Phú Quốc"): bài có 1 đoạn tự nhiên + 1 link sang phuquoc-today.com (bản VI dùng /vi/…, bản KO /ko/…, bản EN trang tiếng Anh không tiền tố). Tìm bài liên quan bằng curl -s "https://phuquoc-today.com/wp-json/wp/v2/posts?search=<từ khóa>&_fields=link,title", chỉ dùng link trả HTTP 200. Dòng không có [PQ] thì không link Phú Quốc.

Cột chuyên mục dùng: plan, places, food, culture.

**Ưu tiên bài "Top 5 … nhất"** (người dùng yêu cầu 1/12/2026): các dòng "Top 5" ở đầu bảng được viết trước, khách sạn – resort cao cấp đi đầu. Bài khách sạn: chỉ nêu khách sạn thật, đang hoạt động; không ghi giá phòng cụ thể nếu không có nguồn tin cậy – ghi "liên hệ để nhận giá tốt"; mỗi mục kèm nút đặt phòng qua Vân Trần 0909 669 325. Mỗi bài đúng 5 mục, tiêu đề có chữ "Top 5" và "nhất/đẹp nhất/ngon nhất", có bảng so sánh 5 mục ở đầu bài, mỗi mục một ảnh thật.

**Bài dạng "Top N"** (điểm check-in, quán ăn): mỗi mục là một h3 có số thứ tự và tên. Bên dưới mỗi mục ghi:
- 2–3 câu vì sao nên đến;
- địa chỉ hoặc khu vực, giờ mở cửa và giá tham khảo;
- giờ đẹp nhất để chụp, hoặc món nên gọi;
- một mẹo nhỏ.

Đầu bài có bảng tóm tắt (tên, khu vực, phù hợp với ai). Chỉ nêu quán và điểm thật, đang hoạt động, có nhiều nguồn xác nhận. Không bịa địa chỉ; nếu không chắc thì ghi khu vực, không ghi số nhà.

| Trạng thái | Từ khóa chính (VI) | Tiêu đề gợi ý | Chuyên mục | Từ khóa KO |
|---|---|---|---|---|
| [x] | resort 5 sao Đà Nẵng | Top 5 resort 5 sao sang nhất Đà Nẵng – Hội An 2026 | plan | 다낭 5성급 리조트 | https://danangstay.com.vn/vi/top-5-resort-5-sao-da-nang/
| [ ] | khách sạn 5 sao trung tâm Đà Nẵng | Top 5 khách sạn 5 sao tốt nhất trung tâm Đà Nẵng, gần sông Hàn | plan | 다낭 5성급 호텔 |
| [ ] | khách sạn view biển Mỹ Khê | Top 5 khách sạn view biển Mỹ Khê đẹp nhất, giá hợp lý | plan | 미케비치 오션뷰 호텔 |
| [ ] | khách sạn 4 sao Đà Nẵng | Top 5 khách sạn 4 sao đáng tiền nhất Đà Nẵng | plan | 다낭 4성급 호텔 |
| [ ] | đi Phú Quốc từ Đà Nẵng | Từ Đà Nẵng đi Phú Quốc: bay thẳng mấy tiếng, hãng nào, mẹo săn vé 2027 | plan [PQ] | 다낭에서 푸꾸옥 가는 법 |
| [ ] | villa hồ bơi riêng Đà Nẵng | Top 5 villa hồ bơi riêng đẹp nhất Đà Nẵng – Hội An | plan | 다낭 풀빌라 |
| [x] | resort 5 sao Hội An | Top 5 khách sạn, resort cao cấp nhất Hội An: biển Hà My, ven sông, phố cổ | plan | 호이안 5성급 리조트 | https://danangstay.com.vn/vi/top-5-khach-san-resort-hoi-an/
| [x] | khách sạn cao cấp Huế | Top 5 khách sạn, resort cao cấp nhất Huế: bên sông Hương, Lăng Cô | plan | 후에 고급 호텔 | https://danangstay.com.vn/vi/top-5-khach-san-hue/
| [ ] | khách sạn gia đình Đà Nẵng | Top 5 khách sạn tốt nhất cho gia đình có trẻ nhỏ ở Đà Nẵng | plan | 다낭 가족 호텔 |
| [ ] | bãi biển đẹp nhất Đà Nẵng | Top 5 bãi biển đẹp nhất Đà Nẵng 2026: tắm, ngắm bình minh, vắng người | places | 다낭 해변 추천 |
| [ ] | món ăn phải thử ở Đà Nẵng | Top 5 món ăn nhất định phải thử ở Đà Nẵng (và quán người địa phương ăn) | food | 다낭 꼭 먹어야 할 음식 |
| [ ] | khách sạn view biển đẹp nhất Đà Nẵng | Top 5 khu nghỉ dưỡng, khách sạn view biển đẹp nhất Đà Nẵng | plan | 다낭 오션뷰 호텔 |
| [ ] | điểm ngắm hoàng hôn Đà Nẵng | Top 5 điểm ngắm hoàng hôn đẹp nhất Đà Nẵng – Hội An | places | 다낭 일몰 명소 |
| [ ] | Đà Nẵng hay Phú Quốc mùa đông | Mùa đông nên đi Đà Nẵng hay Phú Quốc? So sánh thời tiết, biển, chi phí | plan [PQ] | 겨울 다낭 푸꾸옥 비교 |
| [ ] | chùa đẹp nhất Đà Nẵng | Top 5 ngôi chùa đẹp nhất Đà Nẵng – Hội An nên ghé | culture | 다낭 사원 |
| [ ] | trải nghiệm miễn phí Đà Nẵng | Top 5 trải nghiệm miễn phí hay nhất ở Đà Nẵng | plan | 다낭 무료 여행지 |
| [ ] | đặc sản mua về Đà Nẵng | Top 5 đặc sản Đà Nẵng nên mua làm quà (và mua ở đâu) | food | 다낭 기념품 |
| [ ] | quán cà phê đẹp nhất Hội An | Top 5 quán cà phê đẹp nhất Hội An: view phố cổ, sông Hoài, đồng lúa | food | 호이안 카페 추천 |
| [ ] | điểm vui chơi trẻ em Đà Nẵng | Top 5 nơi vui chơi cho trẻ em ở Đà Nẵng – Hội An | plan | 다낭 아이와 여행 |
| [ ] | chợ đêm Đà Nẵng | Top 5 chợ đêm, phố ăn đêm vui nhất Đà Nẵng – Hội An | food | 다낭 야시장 |
| [ ] | lịch trình Đà Nẵng Hội An Phú Quốc | Lịch trình 7 ngày Đà Nẵng – Hội An – Phú Quốc: đi gì trước, bay chặng nào | plan [PQ] | 다낭 호이안 푸꾸옥 일정 |
| [ ] | lăng tẩm đẹp nhất Huế | Top 5 lăng tẩm, di tích đẹp nhất Huế nên đi | culture | 후에 황릉 추천 |
| [ ] | cung đường đẹp nhất Đà Nẵng | Top 5 cung đường đẹp nhất quanh Đà Nẵng: Hải Vân, Sơn Trà, ven biển | places | 다낭 드라이브 코스 |
| [ ] | khu nghỉ dưỡng sang nhất Đà Nẵng | Top 5 resort sang nhất Đà Nẵng – Hội An cho kỳ nghỉ đặc biệt | plan | 다낭 럭셔리 리조트 |
| [ ] | món ăn phải thử ở Hội An | Top 5 món ăn phải thử ở Hội An: cao lầu, cơm gà, bánh mì… | food | 호이안 음식 |
| [ ] | điểm du lịch mùa mưa Đà Nẵng | Top 5 nơi chơi đẹp nhất khi Đà Nẵng mưa | plan | 다낭 비 오는 날 |
| [x] | chèo SUP Đà Nẵng | Chèo SUP ở Đà Nẵng – Hội An: điểm chèo đẹp, giờ, giá, an toàn | places | 다낭 패들보드 | https://danangstay.com.vn/vi/cheo-sup-da-nang/
| [x] | lặn ngắm san hô Sơn Trà | Lặn ngắm san hô Sơn Trà, Cù Lao Chàm: mùa, giá tour, quy định bảo tồn | places | 다낭 스노클링 | https://danangstay.com.vn/vi/lan-ngam-san-ho-da-nang/
| [x] | lướt sóng Đà Nẵng | Lướt sóng (surf) ở Đà Nẵng: mùa sóng, bãi tập, học surf cho người mới | places | 다낭 서핑 | https://danangstay.com.vn/vi/luot-song-da-nang/
| [x] | dù lượn Sơn Trà | Bay dù lượn Sơn Trà: điều kiện bay, giá, an toàn | places | 다낭 패러글라이딩 | https://danangstay.com.vn/vi/du-luon-son-tra/
| [x] | kayak Đà Nẵng | Chèo kayak ở Đà Nẵng – Hội An: sông Hàn, rừng dừa, hồ Hòa Trung | places | 다낭 카약 | https://danangstay.com.vn/vi/cheo-kayak-da-nang/
| [x] | kinh nghiệm du lịch Huế | Kinh nghiệm du lịch Huế: Đại Nội, lăng tẩm, ăn gì, đi từ Đà Nẵng | places | 후에 여행 | https://danangstay.com.vn/vi/kinh-nghiem-du-lich-hue/
| [x] | kinh nghiệm du lịch Hội An | Kinh nghiệm du lịch Hội An: đi gì, ăn gì, vé phố cổ | places | 호이안 여행 | https://danangstay.com.vn/vi/kinh-nghiem-du-lich-hoi-an/
| [x] | bán đảo Sơn Trà | Bán đảo Sơn Trà: chùa Linh Ứng, đỉnh Bàn Cờ, cung đường, voọc | places | 선짜반도 | https://danangstay.com.vn/vi/son-tra-ban-dao-hoang-so-cach-pho-muoi-phut-vi/ (viết lại bài cũ)
| [x] | điểm check in Đà Nẵng | Top 20 điểm check-in đẹp nhất Đà Nẵng 2026 (kèm giờ chụp đẹp) | places | 다낭 사진 명소 | https://danangstay.com.vn/vi/diem-check-in-da-nang/
| [ ] | quán ăn ngon Đà Nẵng | Top 25 quán ăn ngon ở Đà Nẵng người địa phương hay ăn | food | 다낭 현지 맛집 |
| [ ] | biển Đà Nẵng và biển Phú Quốc | Biển Đà Nẵng và biển Phú Quốc khác nhau thế nào: tắm, lặn, ngắm hoàng hôn | places [PQ] | 다낭 푸꾸옥 해변 비교 |
| [x] | giao thừa Đà Nẵng 2027 | Đón giao thừa 2027 ở Đà Nẵng: countdown, pháo hoa, nơi xem đẹp | plan | 다낭 새해 카운트다운 | https://danangstay.com.vn/vi/giao-thua-da-nang-2027/
| [ ] | điểm check in Hội An | Top 15 điểm check-in đẹp ở Hội An: phố cổ, làng quê, biển | places | 호이안 사진 명소 |
| [ ] | quán hải sản ngon Đà Nẵng | Top 12 quán hải sản ngon, giá rõ ràng ở Đà Nẵng | food | 다낭 해산물 맛집 |
| [ ] | Tết Đà Nẵng 2027 | Tết Đinh Mùi 2027 ở Đà Nẵng: hàng quán mở cửa, giá phòng, chơi gì | plan | 다낭 설 연휴 여행 |
| [ ] | quán cà phê view biển Đà Nẵng | Top 15 quán cà phê view biển, view sông đẹp nhất Đà Nẵng | food | 다낭 오션뷰 카페 |
| [ ] | quán ăn ngon Hội An | Top 20 món và quán ăn ngon ở Hội An (cao lầu, cơm gà, bánh mì) | food | 호이안 맛집 |
| [ ] | địa điểm du lịch Đà Nẵng | Top 30 địa điểm du lịch Đà Nẵng nên đi, xếp theo khu vực | places | 다낭 가볼만한 곳 |
| [ ] | quán ăn ngon Huế | Top 15 quán ăn ngon ở Huế: bún bò, cơm hến, bánh bèo | food | 후에 맛집 |
| [ ] | quán ăn vặt Đà Nẵng | Top quán ăn vặt, ăn đêm ở Đà Nẵng dưới 50.000 đồng | food | 다낭 야식 |
| [ ] | điểm check in Huế | Top 12 điểm check-in đẹp ở Huế | places | 후에 사진 명소 |
| [ ] | sân bay Đà Nẵng về Mỹ Khê | Từ sân bay Đà Nẵng về Mỹ Khê, Sơn Trà: Grab, taxi, xe đón và giá thật | plan | 다낭 공항 그랩 |
| [ ] | Mân Thái | Cẩm nang Mân Thái – Sơn Trà: bãi biển yên tĩnh, hải sản, nơi ở | places | 다낭 만타이 |
| [ ] | lịch trình Đà Nẵng 3 ngày 2 đêm | Lịch trình Đà Nẵng 3 ngày 2 đêm chi tiết cho lần đầu đến | plan | 다낭 3박4일 일정 |
| [x] | giá vé Bà Nà 2026 | Giá vé Bà Nà Hills 2026–2027: vé cáp treo 3 ngày, Ba Na by Night | places | 바나힐 입장료 | https://danangstay.com.vn/vi/ba-na-va-cau-vang-di-sao-cho-dung-vi/ (viết lại bài cũ)
| [ ] | miễn visa 45 ngày | Visa Việt Nam 2026: miễn thị thực 45 ngày và e-visa 90 ngày | plan | 베트남 무비자 45일 |
| [ ] | đổi tiền Đà Nẵng | Đổi tiền ở Đà Nẵng: tiệm vàng, ngân hàng, ATM, thanh toán QR | plan | 다낭 환전 |
| [ ] | ăn gì ở Đà Nẵng | Ăn gì ở Đà Nẵng: 25 món và quán người địa phương hay ăn | food | 다낭 맛집 |
| [ ] | hải sản Đà Nẵng | Ăn hải sản Đà Nẵng không bị “chặt chém”: chọn quán, cách gọi món | food | 다낭 해산물 |
| [ ] | Đà Nẵng mùa mưa | Đà Nẵng mùa mưa (tháng 9–12): đi được không, chơi gì, mang gì | plan | 다낭 우기 |
| [ ] | lịch trình Đà Nẵng Hội An 4 ngày | Đà Nẵng – Hội An 4 ngày 3 đêm: lịch trình gợi ý từng giờ | plan | 다낭 호이안 4박5일 |
| [ ] | ở Đà Nẵng hay Hội An | Nên ở Đà Nẵng hay Hội An? So sánh để chọn đúng nơi lưu trú | plan | 다낭 호이안 숙소 |
| [ ] | khách sạn gần biển Mỹ Khê | Ở khu nào gần biển Mỹ Khê: so sánh từng đoạn đường biển | plan | 미케비치 숙소 |
| [ ] | thuê xe máy Đà Nẵng | Thuê xe máy ở Đà Nẵng: giá, giấy tờ, luật giao thông, lên Sơn Trà an toàn | plan | 다낭 오토바이 렌트 |
| [ ] | massage Đà Nẵng | Spa, massage ở Đà Nẵng: giá tham khảo, tiền tip, chọn nơi uy tín | plan | 다낭 마사지 팁 |
| [ ] | voọc chà vá chân nâu | Ngắm voọc chà vá chân nâu ở Sơn Trà: giờ, cung đường, quy tắc | places | 선짜 원숭이 |
| [ ] | Đà Nẵng với người lớn tuổi | Đà Nẵng cho người lớn tuổi và gia đình nhiều thế hệ | plan | 다낭 효도여행 |
| [ ] | pháo hoa Đà Nẵng 2027 | Lễ hội pháo hoa DIFF 2027: lịch dự kiến, vé, chỗ xem, khách sạn view sông | plan | 다낭 불꽃축제 2027 |
| [x] | chợ Hàn | Chợ Hàn và chợ Cồn: mua gì, mặc cả thế nào, ăn gì | places | 한시장 | https://danangstay.com.vn/vi/cho-han-da-nang/
| [ ] | cầu Rồng phun lửa | Xem cầu Rồng phun lửa, phun nước: giờ, vị trí đứng đẹp nhất | places | 다낭 용다리 불쇼 |
| [ ] | Ngũ Hành Sơn | Ngũ Hành Sơn: đi động nào, mất bao lâu, vé và thang máy | places | 오행산 |
| [ ] | phố cổ Hội An về đêm | Phố cổ Hội An buổi tối: vé tham quan, thả đèn, đi thuyền sông Hoài | places | 호이안 야경 |
| [ ] | Cù Lao Chàm | Đi Cù Lao Chàm: mùa đẹp, tàu cao tốc, lặn ngắm san hô, quy định | places | 참섬 투어 |
| [x] | Mỹ Sơn | Thánh địa Mỹ Sơn: đi giờ nào, xem gì, kết hợp Hội An | culture | 미선 유적지 | https://danangstay.com.vn/vi/thanh-dia-my-son/
| [ ] | Huế 1 ngày | Huế trong 1 ngày: Đại Nội, lăng tẩm, ăn gì, đi từ Đà Nẵng | places | 후에 당일치기 |
| [ ] | đèo Hải Vân | Đèo Hải Vân bằng xe máy hoặc ô tô: điểm dừng, an toàn | places | 하이반 패스 |
| [ ] | suối khoáng nóng Núi Thần Tài | Suối khoáng nóng Núi Thần Tài: vé, giờ tắm bùn, kinh nghiệm cho gia đình | places | 탄따이 온천 |
| [ ] | cà phê đẹp Đà Nẵng | Quán cà phê đẹp ở Đà Nẵng: view biển, view sông, làm việc | food | 다낭 카페 |
| [ ] | mì Quảng ngon | Mì Quảng ngon ở Đà Nẵng – Hội An: cách ăn đúng và quán nên thử | food | 미꽝 |
| [ ] | bánh tráng cuốn thịt heo | Bánh tráng cuốn thịt heo và các món cuốn Đà Nẵng | food | 다낭 쌈 요리 |
| [ ] | Đà Nẵng ở dài ngày | Ở Đà Nẵng 1 tháng: thuê căn hộ, chi phí, khu nên ở | plan | 다낭 한달살기 |
| [ ] | Đà Nẵng cho cặp đôi | Đà Nẵng cho cặp đôi, trăng mật: nơi ở, trải nghiệm lãng mạn | plan | 다낭 커플 여행 |
| [ ] | tắm biển Mỹ Khê an toàn | Tắm biển Đà Nẵng an toàn: cờ báo, giờ cứu hộ, mùa sóng lớn | plan | 미케비치 수영 |
| [ ] | đi Hội An từ Đà Nẵng | Từ Đà Nẵng đi Hội An: xe buýt, Grab, xe riêng, xe máy | plan | 다낭 호이안 이동 |
| [ ] | mua gì làm quà Đà Nẵng | Mua gì làm quà ở Đà Nẵng: đặc sản, nơi mua, mang lên máy bay | food | 다낭 기념품 |
| [x] | Bán đảo Sơn Trà bằng xe máy | Một vòng Sơn Trà: chùa Linh Ứng, cây đa nghìn năm, đỉnh Bàn Cờ | places | 선짜반도 투어 |
| [ ] | Rừng dừa Bảy Mẫu | Rừng dừa Bảy Mẫu, thuyền thúng: giá, tránh bị ép mua, giờ đẹp | places | 바구니배 |
| [ ] | Đà Nẵng tháng 1 | Đà Nẵng tháng 1: thời tiết, Tết, nên đi đâu | plan | 1월 다낭 날씨 |
| [ ] | Đà Nẵng tháng 2 | Đà Nẵng tháng 2: hết mưa chưa, lễ hội đầu năm | plan | 2월 다낭 날씨 |
| [ ] | Đà Nẵng mùa hè | Đà Nẵng mùa hè (tháng 5–8): biển đẹp, nắng, đặt phòng sớm | plan | 여름 다낭 여행 |
| [ ] | hành lý đi Đà Nẵng | Mang gì đi Đà Nẵng: danh sách hành lý theo mùa | plan | 다낭 여행 준비물 |
| [ ] | nhà thờ Con Gà | Nhà thờ Con Gà và những góc chụp ảnh đẹp ở trung tâm Đà Nẵng | culture | 핑크성당 |
| [ ] | Bảo tàng Điêu khắc Chăm | Bảo tàng Điêu khắc Chăm: xem gì trong 90 phút | culture | 참 조각 박물관 |
| [ ] | làng gốm Thanh Hà | Làng gốm Thanh Hà, làng rau Trà Quế: trải nghiệm làng nghề Hội An | culture | 호이안 도자기 마을 |
