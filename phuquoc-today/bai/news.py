import json,subprocess
SRC1='https://e.vnexpress.net/news/news/vietnam-s-top-leader-predicts-very-large-wave-of-tourism-to-phu-quoc-after-apec-2027-5150294.html'
SRC1b='https://en.vietnamplus.vn/phu-quoc-strengthens-global-tourism-appeal-ahead-of-apec-2027-post347867.vnp'
SRC2='https://dantri.com.vn/du-lich/phu-quoc-hut-khach-mua-tet-khach-nga-chi-100-trieu-dong-van-kho-dat-phong-20261204121041723.htm'
A=[]
# ---------- APEC ----------
A.append({'key':'apec2027','img':'coast','date':'2026-11-30T09:00:00','posts':{
'vi':dict(cat=50,slug='phu-quoc-tang-toc-cong-trinh-apec-2027',title='Phú Quốc tăng tốc công trình APEC 2027: nhà ga T2 đạt 84%, dự báo "làn sóng du lịch rất lớn"',
excerpt='Nhà ga hành khách T2 sân bay Phú Quốc đạt 84%, Trung tâm Hội nghị APEC đạt 80%. Tất cả 21 dự án phục vụ APEC phải xong trước 30/6/2027.',
content=f'''<p>Ngày 29/11/2026, Tổng Bí thư, Chủ tịch nước Tô Lâm kiểm tra các công trình phục vụ Tuần lễ Cấp cao APEC 2027 tại đặc khu Phú Quốc (An Giang) và nhận định: <em>"Sau APEC sẽ có một làn sóng du lịch rất lớn đến Phú Quốc và Việt Nam"</em>, theo VnExpress.</p>
<h2>Tiến độ các công trình chính</h2>
<ul>
<li><strong>Nhà ga hành khách T2 sân bay Phú Quốc:</strong> đạt 84%, dự kiến xong tháng 3/2027. Nhà ga VIP cho các đoàn cấp cao đạt 99%.</li>
<li><strong>Trung tâm Hội nghị APEC:</strong> tổng vốn 21.860 tỷ đồng, đạt 80%. Hội trường chính có ít nhất 6.500 chỗ ngồi, nhà biểu diễn đa năng bên cạnh khoảng 4.030 chỗ.</li>
<li><strong>Đường sắt nhẹ giai đoạn 1 (17 km):</strong> đạt 58%.</li>
<li><strong>Đường tỉnh 975 (19 km, 10 làn xe):</strong> đạt 65%.</li>
</ul>
<p>An Giang đang triển khai 21 dự án cho APEC (11 dự án đầu tư công, 10 dự án PPP hoặc doanh nghiệp đầu tư) và phải hoàn thành tất cả trước ngày 30/6/2027.</p>
<figure class="wide"><img src="{{{{img:coast}}}}" alt="Bờ biển Phú Quốc"><figcaption>Phú Quốc sẽ đón Tuần lễ Cấp cao APEC vào tháng 11/2027.</figcaption></figure>
<h2>Du lịch Phú Quốc đang tăng nhanh</h2>
<p>Theo VietnamPlus, 6 tháng đầu năm 2026 Phú Quốc đón hơn 5,7 triệu lượt khách (tăng 30,2%), trong đó hơn 1,3 triệu lượt khách quốc tế (tăng 50,3%). Mục tiêu cả năm là hơn 9 triệu lượt, ít nhất 2 triệu khách quốc tế. Đặc khu cũng ra mắt đội phản ứng nhanh hỗ trợ du khách và phong trào "Mỗi người dân Phú Quốc là một đại sứ du lịch".</p>
<div class="tip"><b>Với du khách</b><p>APEC diễn ra tháng 11/2027, đây là lần thứ ba Việt Nam đăng cai sau Hà Nội (2006) và Đà Nẵng (2017). Nếu đi Phú Quốc quanh thời điểm này, nên đặt phòng và vé máy bay sớm.</p></div>
<p>Cần chỗ ở gần Grand World, VinWonders? Nhắn Vân Trần 0904 567 009 (Zalo/WhatsApp) để được tư vấn Golden Mountain Hotel.</p>
<p class="source">Nguồn: <a href="{SRC1}" rel="nofollow noopener" target="_blank">VnExpress International (29/11/2026)</a>; <a href="{SRC1b}" rel="nofollow noopener" target="_blank">VietnamPlus (7/7/2026)</a>.</p>''',
summary=['Nhà ga T2 sân bay Phú Quốc đạt 84%, xong dự kiến tháng 3/2027.','Trung tâm Hội nghị APEC (21.860 tỷ đồng) đạt 80%.','21 dự án APEC phải xong trước 30/6/2027.','6 tháng đầu 2026: hơn 5,7 triệu lượt khách, tăng 30,2%.']),
'en':dict(cat=48,slug='phu-quoc-apec-2027-projects-t2-terminal',title='Phu Quoc speeds up APEC 2027 works: T2 terminal 84% done, "very large wave" of tourism ahead',
excerpt='Phu Quoc airport\'s T2 terminal is 84% complete and the APEC Convention Center 80%. All 21 APEC projects must finish before June 30, 2027.',
content=f'''<p>On November 29, 2026, General Secretary and President To Lam inspected projects for APEC Economic Leaders' Week 2027 in the Phu Quoc Special Zone (An Giang) and said: <em>"After APEC, there will be a very large wave of tourism to Phu Quoc and Vietnam,"</em> VnExpress reported.</p>
<h2>Where the main projects stand</h2>
<ul>
<li><strong>Phu Quoc airport T2 passenger terminal:</strong> 84% complete, due March 2027. The VIP terminal for high-level delegations is 99% complete.</li>
<li><strong>APEC Convention Center:</strong> VND21.86 trillion (US$845 million), 80% complete; at least 6,500 seats, plus a performance hall for about 4,030.</li>
<li><strong>Light rail phase 1 (17 km):</strong> 58% complete.</li>
<li><strong>Provincial Road 975 (19 km, 10 lanes):</strong> 65% complete.</li>
</ul>
<p>An Giang is carrying out 21 APEC projects (11 public, 10 PPP or business-funded) and must finish all of them before June 30, 2027.</p>
<figure class="wide"><img src="{{{{img:coast}}}}" alt="Phu Quoc coastline"><figcaption>Phu Quoc hosts APEC Economic Leaders' Week in November 2027.</figcaption></figure>
<h2>Tourism is already growing fast</h2>
<p>According to VietnamPlus, Phu Quoc welcomed more than 5.7 million visitors in the first half of 2026 (up 30.2%), including over 1.3 million international arrivals (up 50.3%). The 2026 target is more than 9 million visitors, at least 2 million of them international. The island has also set up a tourism rapid-response team and the campaign "Every Phu Quoc resident is a tourism ambassador".</p>
<div class="tip"><b>For travellers</b><p>APEC takes place in November 2027 – Vietnam's third time as host after Hanoi (2006) and Da Nang (2017). If you plan to visit around then, book rooms and flights early.</p></div>
<p>Looking for a stay near Grand World and VinWonders? Message Van Tran on WhatsApp/Zalo +84 904 567 009 about Golden Mountain Hotel.</p>
<p class="source">Sources: <a href="{SRC1}" rel="nofollow noopener" target="_blank">VnExpress International (Nov 29, 2026)</a>; <a href="{SRC1b}" rel="nofollow noopener" target="_blank">VietnamPlus (Jul 7, 2026)</a>.</p>''',
summary=['T2 terminal at Phu Quoc airport 84% complete, due March 2027.','APEC Convention Center (US$845 million) 80% complete.','All 21 APEC projects due before June 30, 2027.','H1 2026: 5.7 million visitors, up 30.2%.']),
'ko':dict(cat=53,slug='phu-quoc-apec-2027-projects-ko',title='푸꾸옥, APEC 2027 공사 속도전: T2 터미널 84%, "매우 큰 관광 물결" 예고',
excerpt='푸꾸옥 공항 T2 터미널 공정률 84%, APEC 컨벤션센터 80%. 21개 APEC 사업은 2027년 6월 30일 전 완공 목표.',
content=f'''<p>2026년 11월 29일, 또 럼 베트남 공산당 서기장 겸 국가주석은 푸꾸옥 특구(안장성)의 2027 APEC 정상회의 주간 관련 사업을 점검하며 <em>"APEC 이후 푸꾸옥과 베트남에 매우 큰 관광 물결이 올 것"</em>이라고 말했다고 VnExpress가 보도했습니다.</p>
<h2>주요 사업 진행 상황</h2>
<ul>
<li><strong>푸꾸옥 공항 T2 여객터미널:</strong> 공정률 84%, 2027년 3월 완공 예정. 고위급 대표단용 VIP 터미널은 99%.</li>
<li><strong>APEC 컨벤션센터:</strong> 총 21조 8,600억 동(약 8억 4,500만 달러), 공정률 80%. 최소 6,500석과 약 4,030석 규모 공연장.</li>
<li><strong>경전철 1단계(17km):</strong> 58%.</li>
<li><strong>지방도 975호선(19km, 10차로):</strong> 65%.</li>
</ul>
<p>안장성은 APEC 관련 21개 사업(공공투자 11개, PPP·기업투자 10개)을 2027년 6월 30일 전에 모두 완공해야 합니다.</p>
<figure class="wide"><img src="{{{{img:coast}}}}" alt="푸꾸옥 해안"><figcaption>푸꾸옥은 2027년 11월 APEC 정상회의 주간을 개최합니다.</figcaption></figure>
<h2>이미 빠르게 성장 중인 관광</h2>
<p>VietnamPlus에 따르면 푸꾸옥은 2026년 상반기 570만 명 이상(30.2% 증가)을 맞았고, 그중 해외 관광객은 130만 명 이상(50.3% 증가)이었습니다. 2026년 목표는 900만 명 이상, 해외 관광객 최소 200만 명입니다.</p>
<div class="tip"><b>여행자 팁</b><p>APEC은 2027년 11월에 열리며, 하노이(2006), 다낭(2017)에 이어 베트남의 세 번째 개최입니다. 이 시기 방문 계획이 있다면 숙소와 항공권을 일찍 예약하세요.</p></div>
<p>그랜드 월드·빈원더스 근처 숙소가 필요하시면 반쩐 +84 904 567 009(카카오톡·WhatsApp·Zalo)으로 골든 마운틴 호텔을 문의하세요.</p>
<p class="source">출처: <a href="{SRC1}" rel="nofollow noopener" target="_blank">VnExpress International (2026.11.29)</a>, <a href="{SRC1b}" rel="nofollow noopener" target="_blank">VietnamPlus (2026.7.7)</a></p>''',
summary=['푸꾸옥 공항 T2 터미널 84%, 2027년 3월 완공 예정.','APEC 컨벤션센터 공정률 80%.','21개 사업 2027년 6월 30일 전 완공 목표.','2026년 상반기 관광객 570만 명, 30.2% 증가.'])}})
# ---------- Peak season ----------
A.append({'key':'peakseason','img':'beach','date':'2026-12-06T09:00:00','posts':{
'vi':dict(cat=50,slug='phu-quoc-kin-phong-mua-tet-khach-nga-tang-manh',title='Phú Quốc khó đặt phòng mùa Tết: khách Nga đổ về, cao điểm kéo dài tới tháng 3',
excerpt='Hãng lữ hành Nga cho biết muốn có phòng Phú Quốc dịp Tết phải mua từ tháng 6–7. Mùa cao điểm trên đảo dự kiến kéo dài hết tháng 3/2027.',
content=f'''<p>Phú Quốc đang là điểm đến được khách Nga đặt nhiều nhất dịp Tết Dương lịch, cùng với Nha Trang và Phan Thiết, theo Dân Trí (5/12/2026). Nhiều khách sạn trên đảo đã gần kín phòng tiêu chuẩn.</p>
<h2>Đường bay dày, khách đông</h2>
<ul>
<li>Mỗi ngày có hơn 10 chuyến bay thuê chuyến chở khách nói tiếng Nga hạ cánh xuống Phú Quốc (theo Crystal Bay Tours).</li>
<li>Aeroflot bay thường lệ Moscow – Phú Quốc từ 15/10, tăng lên 3 chuyến/tuần từ 25/10. Sun PhuQuoc Airways mở đường bay thẳng từ Moscow từ 13/11.</li>
<li>Khách từ Hàn Quốc, Trung Quốc, Trung Á và Ấn Độ cũng đang tăng.</li>
</ul>
<h2>Muốn có phòng phải đặt rất sớm</h2>
<p>Theo chuỗi đại lý Rozovy Slon (Nga), các hãng lữ hành muốn có phòng dịp Tết Dương lịch và Tết Nguyên đán phải mua từ tháng 6 hoặc tháng 7. Hãng Coral Travel cho biết mùa cao điểm trên đảo sẽ kéo dài hết tháng 3 năm sau.</p>
<p>Tour Tết Phú Quốc cũng đắt nhất trong các gói tour sang Việt Nam: tour 6 đêm cho 2 người lớn bay từ Moscow có giá từ 331.000 rúp (khoảng 105 triệu đồng), so với khoảng 62 triệu đồng đi Nha Trang. Lý do: từ tháng 12 tới tháng 1 là mùa khô ở Phú Quốc, ban ngày khoảng 30 độ C, rất hợp tắm biển.</p>
<figure class="wide"><img src="{{{{img:beach}}}}" alt="Bãi biển Phú Quốc mùa khô"><figcaption>Tháng 12 đến tháng 3 là mùa khô, mùa đông khách nhất ở Phú Quốc.</figcaption></figure>
<p>Cả nước, theo Cục Thống kê, sau 11 tháng năm 2026 Việt Nam đón 1,37 triệu lượt khách Nga, gấp đôi cả năm 2025 (khoảng 690.000 lượt).</p>
<div class="tip"><b>Mẹo cho bạn</b><p>Nếu đi Phú Quốc từ nay đến hết tháng 3, hãy chốt phòng càng sớm càng tốt và tránh các tuần lễ Tết. Ở khu Bắc đảo (Grand World) thường dễ tìm phòng giá vừa phải hơn so với resort ven biển.</p></div>
<p>Kiểm tra phòng trống Golden Mountain Hotel trong khu Grand World: nhắn Vân Trần 0904 567 009 (Zalo/WhatsApp).</p>
<p class="source">Nguồn: <a href="{SRC2}" rel="nofollow noopener" target="_blank">Báo Dân Trí (5/12/2026)</a>.</p>''',
summary=['Phú Quốc nằm trong top điểm đến khách Nga đặt nhiều nhất dịp Tết Dương lịch.','Hơn 10 chuyến bay thuê chuyến từ Nga mỗi ngày.','Cao điểm dự kiến kéo dài hết tháng 3/2027.','Nên đặt phòng thật sớm, tránh tuần lễ Tết.']),
'en':dict(cat=48,slug='phu-quoc-peak-season-rooms-hard-to-book',title='Phu Quoc rooms hard to find over the holidays as Russian visitors surge; peak season runs to March',
excerpt='Russian tour operators say Phu Quoc rooms for New Year and Tet had to be bought in June or July. Peak season is expected to last until the end of March 2027.',
content=f'''<p>Phu Quoc is one of the three Vietnamese destinations Russian travellers book most for New Year, alongside Nha Trang and Phan Thiet, Dan Tri reported on December 5, 2026. Standard rooms at several island hotels are already scarce.</p>
<h2>More flights, more visitors</h2>
<ul>
<li>More than 10 charter flights carrying Russian-speaking tourists land in Phu Quoc every day (Crystal Bay Tours).</li>
<li>Aeroflot has flown Moscow–Phu Quoc since October 15, rising to three flights a week from October 25; Sun PhuQuoc Airways launched direct Moscow flights on November 13.</li>
<li>Arrivals from Korea, China, Central Asia and India are also rising.</li>
</ul>
<h2>Book very early</h2>
<p>According to Russian agency chain Rozovy Slon, operators had to buy New Year and Tet room blocks in June or July. Coral Travel says the island's peak season will last until the end of March.</p>
<p>Phu Quoc is also the priciest Vietnam New Year package for Russians: six nights for two from Moscow starts at 331,000 roubles (about VND105 million). December to January is the dry season, with daytime temperatures around 30°C.</p>
<figure class="wide"><img src="{{{{img:beach}}}}" alt="Phu Quoc beach in the dry season"><figcaption>December to March is the dry – and busiest – season in Phu Quoc.</figcaption></figure>
<p>Nationwide, Vietnam received 1.37 million Russian visitors in the first 11 months of 2026, double the roughly 690,000 for all of 2025.</p>
<div class="tip"><b>Our tip</b><p>Travelling between now and March? Lock in your room as early as possible and avoid the holiday weeks. The north (Grand World area) usually has more moderately priced rooms than beachfront resorts.</p></div>
<p>Check availability at Golden Mountain Hotel in Grand World: message Van Tran on WhatsApp/Zalo +84 904 567 009.</p>
<p class="source">Source: <a href="{SRC2}" rel="nofollow noopener" target="_blank">Dan Tri (Dec 5, 2026)</a>.</p>''',
summary=['Phu Quoc is among Russians\' top New Year picks in Vietnam.','10+ charter flights from Russia land daily.','Peak season expected to last until end of March 2027.','Book early and avoid holiday weeks.']),
'ko':dict(cat=53,slug='phu-quoc-peak-season-ko',title='푸꾸옥 연말연시 객실 품귀: 러시아 관광객 급증, 성수기 3월까지',
excerpt='러시아 여행사들은 신정·설 연휴 푸꾸옥 객실을 6~7월에 미리 확보해야 했다고 밝혔습니다. 성수기는 2027년 3월 말까지 이어질 전망입니다.',
content=f'''<p>Dan Tri(2026년 12월 5일)에 따르면 푸꾸옥은 나트랑, 판티엣과 함께 러시아 관광객이 신정 연휴에 가장 많이 예약한 베트남 여행지입니다. 섬 내 여러 호텔의 스탠다드 객실은 이미 거의 남지 않았습니다.</p>
<h2>늘어난 항공편, 늘어난 관광객</h2>
<ul>
<li>매일 10편 이상의 전세기가 러시아어권 관광객을 태우고 푸꾸옥에 도착합니다.</li>
<li>아에로플로트는 10월 15일부터 모스크바–푸꾸옥 정기편을 운항, 10월 25일부터 주 3회로 늘렸고, 썬푸꾸옥항공은 11월 13일 모스크바 직항을 열었습니다.</li>
<li>한국, 중국, 중앙아시아, 인도 관광객도 증가하고 있습니다.</li>
</ul>
<h2>아주 일찍 예약해야</h2>
<p>러시아 여행사 체인 Rozovy Slon은 신정·설 연휴 객실을 6~7월에 미리 확보해야 했다고 말했고, Coral Travel은 성수기가 3월 말까지 이어질 것이라고 밝혔습니다. 12월~1월은 건기로 낮 기온이 약 30도입니다.</p>
<figure class="wide"><img src="{{{{img:beach}}}}" alt="건기의 푸꾸옥 해변"><figcaption>12월부터 3월까지가 푸꾸옥의 건기이자 최대 성수기입니다.</figcaption></figure>
<div class="tip"><b>여행 팁</b><p>지금부터 3월 사이 여행한다면 객실을 최대한 빨리 확정하고 연휴 주간은 피하세요. 북부 그랜드 월드 지역은 해변 리조트보다 합리적인 객실을 찾기 쉽습니다.</p></div>
<p>그랜드 월드 안 골든 마운틴 호텔 빈방 문의: 반쩐 +84 904 567 009(카카오톡·WhatsApp·Zalo).</p>
<p class="source">출처: <a href="{SRC2}" rel="nofollow noopener" target="_blank">Dan Tri (2026.12.5)</a></p>''',
summary=['푸꾸옥, 러시아인 신정 연휴 인기 여행지.','러시아발 전세기 매일 10편 이상.','성수기 2027년 3월 말까지 예상.','일찍 예약하고 연휴 주간은 피하세요.'])}})
def call(method,url,body):
  r=subprocess.run(['curl','-sS','-m','60','-X',method,'-H','X-PQ-Token: x','-H','Content-Type: application/json','--data-binary','@-',url],input=json.dumps(body),capture_output=True,text=True).stdout
  return json.loads(r)
for a in A:
  ids={}
  for l,p in a['posts'].items():
    d=call('POST','https://phuquoc-today.com/wp-json/wp/v2/posts',{'title':p['title'],'slug':p['slug'],'excerpt':p['excerpt'],'content':p['content'],'status':'publish','categories':[p['cat']],'lang':l,'date':a['date']})
    ids[l]=d['id']; print(l,d['id'],d['link'])
    m=call('POST',f'https://phuquoc-today.com/wp-json/pqt/v1/post-meta/{d["id"]}',{'ds_key':a['key'],'ds_image':a['img'],'ds_summary':p['summary'],'fill_images':True}); print(' meta',m.get('ok'))
  print(call('POST','https://phuquoc-today.com/wp-json/pqt/v1/translations',{'translations':ids}))
