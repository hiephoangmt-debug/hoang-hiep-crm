<?php
/**
 * Price guide by type of stay (editable: Chỗ ở → Bảng giá tham khảo) and the fuller flight desk
 * (durations, airlines, services, steps, combo, FAQ, sticky call bar).
 */

if (!defined('ABSPATH')) {
    exit;
}

function ds_x_strings()
{
    return [
        // Price guide
        'pg_kicker' => ['en' => 'Price guide', 'ja' => '料金ガイド', 'ko' => '요금 안내', 'zh' => '价格参考', 'ru' => 'Ориентир по ценам', 'vi' => 'Bảng giá tham khảo', 'fr' => 'Guide des tarifs', 'de' => 'Preisübersicht'],
        'pg_title' => ['en' => 'What a night costs, <em>by type of stay</em>', 'ja' => '1泊の料金を<em>宿のタイプ別に</em>', 'ko' => '1박 요금, <em>숙소 유형별로</em>', 'zh' => '每晚价格，<em>按住宿类型一览</em>', 'ru' => 'Сколько стоит ночь — <em>по типу жилья</em>', 'vi' => 'Giá một đêm, <em>theo loại chỗ ở</em>', 'fr' => 'Le prix d’une nuit, <em>selon le type de séjour</em>', 'de' => 'Was eine Nacht kostet – <em>nach Unterkunftsart</em>'],
        'pg_intro' => ['en' => 'Typical prices we see for each kind of stay in Da Nang and Hoi An. They move with the season — send your dates and we confirm the exact rate.', 'ja' => 'ダナンとホイアンで、宿のタイプごとによく見られる料金の目安です。料金はシーズンにより変動します。ご希望の日程をお送りいただければ、正確な料金をご案内いたします。', 'ko' => '다낭과 호이안에서 숙소 유형별로 흔히 볼 수 있는 요금입니다. 요금은 시즌에 따라 달라지니, 일정을 보내주시면 정확한 요금을 확인해 드립니다.', 'zh' => '岘港与会安各类住宿的常见价格。价格随季节浮动——告诉我们您的日期，我们为您确认准确房价。', 'ru' => 'Типичные цены на каждый тип жилья в Дананге и Хойане. Они меняются в зависимости от сезона — пришлите даты, и мы подтвердим точную стоимость.', 'vi' => 'Mức giá thường gặp của từng loại chỗ ở tại Đà Nẵng và Hội An. Giá thay đổi theo mùa — gửi ngày đi, chúng tôi báo giá chính xác.', 'fr' => 'Les tarifs habituels pour chaque type d’hébergement à Da Nang et Hoi An. Ils varient selon la saison — envoyez-nous vos dates, nous vous confirmons le prix exact.', 'de' => 'Typische Preise für jede Unterkunftsart in Da Nang und Hoi An. Sie schwanken je nach Saison – schicken Sie uns Ihre Reisedaten, wir bestätigen den genauen Preis.'],
        'pg_note' => ['en' => 'Indicative prices per night for two guests; higher at Tet, in summer and on festival nights, lower in the rainy season.', 'ja' => '2名様1泊あたりの目安料金です。テト（旧正月）、夏休み、祭りの夜は高く、雨季は安くなります。', 'ko' => '2인 1박 기준 참고 요금입니다. 뗏(설), 여름 성수기, 축제 기간에는 높아지고 우기에는 낮아집니다.', 'zh' => '参考价格为两位客人每晚；春节、暑期及节庆之夜较高，雨季较低。', 'ru' => 'Ориентировочные цены за ночь для двух гостей; выше на Тэт, летом и в праздничные вечера, ниже в сезон дождей.', 'vi' => 'Giá tham khảo mỗi đêm cho 2 khách; cao hơn dịp Tết, hè và các đêm lễ hội, thấp hơn mùa mưa.', 'fr' => 'Prix indicatifs par nuit pour deux personnes ; plus élevés au Têt, en été et les soirs de fête, plus bas à la saison des pluies.', 'de' => 'Richtpreise pro Nacht für zwei Gäste; höher zu Tet, im Sommer und an Festabenden, niedriger in der Regenzeit.'],
        'pg_areas' => ['en' => 'Best areas', 'ja' => 'おすすめエリア', 'ko' => '추천 지역', 'zh' => '推荐区域', 'ru' => 'Лучшие районы', 'vi' => 'Khu nên ở', 'fr' => 'Quartiers conseillés', 'de' => 'Beste Lagen'],
        'pg_quote' => ['en' => 'Quote this type', 'ja' => 'このタイプの見積もりを依頼', 'ko' => '이 유형 견적 받기', 'zh' => '获取此类报价', 'ru' => 'Узнать цену', 'vi' => 'Báo giá loại này', 'fr' => 'Demander un devis', 'de' => 'Angebot anfragen'],
        'pg_night' => ['en' => '/ night', 'ja' => '/ 泊', 'ko' => '/ 박', 'zh' => '/ 晚', 'ru' => '/ ночь', 'vi' => '/ đêm', 'fr' => '/ nuit', 'de' => '/ Nacht'],
        'pg_from' => ['en' => 'from', 'ja' => '目安', 'ko' => '참고가', 'zh' => '起价', 'ru' => 'от', 'vi' => 'từ', 'fr' => 'dès', 'de' => 'ab'],
        // Flights
        'fx_routes_t' => ['en' => 'Flight times to Da Nang', 'ja' => 'ダナンまでの飛行時間', 'ko' => '다낭까지 비행 시간', 'zh' => '飞往岘港的航程时间', 'ru' => 'Время полёта до Дананга', 'vi' => 'Thời gian bay đến Đà Nẵng', 'fr' => 'Temps de vol jusqu’à Da Nang', 'de' => 'Flugzeiten nach Da Nang'],
        'fx_dur' => ['en' => 'about', 'ja' => '約', 'ko' => '약', 'zh' => '约', 'ru' => 'около', 'vi' => 'khoảng', 'fr' => 'environ', 'de' => 'ca.'],
        'fx_airlines' => ['en' => 'Airlines flying to Da Nang (may change by season)', 'ja' => 'ダナンに就航する航空会社（季節により変更あり）', 'ko' => '다낭 취항 항공사 (시즌에 따라 변동 가능)', 'zh' => '执飞岘港的航空公司（可能随季节调整）', 'ru' => 'Авиакомпании, летающие в Дананг (могут меняться по сезону)', 'vi' => 'Các hãng đang khai thác sân bay Đà Nẵng (có thể thay đổi theo mùa)', 'fr' => 'Compagnies desservant Da Nang (selon la saison)', 'de' => 'Airlines mit Flügen nach Da Nang (saisonal wechselnd)'],
        'fx_services_t' => ['en' => 'Everything about your ticket, handled', 'ja' => '航空券のことは、すべてお任せください', 'ko' => '항공권에 관한 모든 것, 저희가 챙겨드립니다', 'zh' => '机票大小事，我们全程打理', 'ru' => 'Всё, что касается билета, — берём на себя', 'vi' => 'Mọi việc về vé, chúng tôi lo', 'fr' => 'Votre billet, de A à Z : on s’en charge', 'de' => 'Rund um Ihr Ticket – alles erledigt'],
        'fx_s1' => ['en' => 'Domestic tickets', 'ja' => '国内線航空券', 'ko' => '국내선 항공권', 'zh' => '国内机票', 'ru' => 'Внутренние рейсы', 'vi' => 'Vé nội địa', 'fr' => 'Vols intérieurs', 'de' => 'Inlandsflüge'],
        'fx_s1d' => ['en' => 'Hanoi, Ho Chi Minh City, Phu Quoc, Nha Trang, Da Lat… all carriers compared.', 'ja' => 'ハノイ、ホーチミン、フーコック、ニャチャン、ダラット…全航空会社を比較します。', 'ko' => '하노이, 호찌민, 푸꾸옥, 나트랑, 달랏… 모든 항공사를 비교해 드립니다.', 'zh' => '河内、胡志明市、富国岛、芽庄、大叻……各航司一并比价。', 'ru' => 'Ханой, Хошимин, Фукуок, Нячанг, Далат… сравниваем всех перевозчиков.', 'vi' => 'Hà Nội, TP.HCM, Phú Quốc, Nha Trang, Đà Lạt… so sánh đủ các hãng.', 'fr' => 'Hanoï, Hô Chi Minh-Ville, Phu Quoc, Nha Trang, Da Lat… toutes les compagnies comparées.', 'de' => 'Hanoi, Ho-Chi-Minh-Stadt, Phu Quoc, Nha Trang, Da Lat … alle Airlines im Vergleich.'],
        'fx_s2' => ['en' => 'International tickets', 'ja' => '国際線航空券', 'ko' => '국제선 항공권', 'zh' => '国际机票', 'ru' => 'Международные рейсы', 'vi' => 'Vé quốc tế', 'fr' => 'Vols internationaux', 'de' => 'Internationale Flüge'],
        'fx_s2d' => ['en' => 'Korea, Japan, China, Taiwan, Southeast Asia, Europe, Australia, the US.', 'ja' => '韓国、日本、中国、台湾、東南アジア、ヨーロッパ、オーストラリア、アメリカ。', 'ko' => '한국, 일본, 중국, 대만, 동남아시아, 유럽, 호주, 미국.', 'zh' => '韩国、日本、中国大陆及港台、东南亚、欧洲、澳大利亚、美国。', 'ru' => 'Корея, Япония, Китай, Тайвань, Юго-Восточная Азия, Европа, Австралия, США.', 'vi' => 'Hàn, Nhật, Trung, Đài Loan, Đông Nam Á, châu Âu, Úc, Mỹ.', 'fr' => 'Corée, Japon, Chine, Taïwan, Asie du Sud-Est, Europe, Australie, États-Unis.', 'de' => 'Korea, Japan, China, Taiwan, Südostasien, Europa, Australien, USA.'],
        'fx_s3' => ['en' => 'Group & family fares', 'ja' => '団体・ファミリー運賃', 'ko' => '단체·가족 요금', 'zh' => '团体及家庭票价', 'ru' => 'Групповые и семейные тарифы', 'vi' => 'Vé đoàn & gia đình', 'fr' => 'Tarifs groupes & familles', 'de' => 'Gruppen- & Familientarife'],
        'fx_s3d' => ['en' => 'Families, company trips and events — one contact for every seat.', 'ja' => 'ご家族旅行、社員旅行、イベントまで。全座席の手配を一つの窓口で。', 'ko' => '가족 여행, 회사 단체 여행, 행사까지 — 모든 좌석을 한 창구에서.', 'zh' => '家庭出游、公司团建、各类活动——所有座位，一位专人对接。', 'ru' => 'Семьи, корпоративные поездки и мероприятия — один контакт для всех мест.', 'vi' => 'Gia đình, du lịch công ty, sự kiện — một đầu mối cho mọi chỗ ngồi.', 'fr' => 'Familles, voyages d’entreprise, événements — un seul interlocuteur pour chaque siège.', 'de' => 'Familien, Firmenreisen und Events – ein Ansprechpartner für jeden Sitzplatz.'],
        'fx_s4' => ['en' => 'Changes & refunds', 'ja' => '変更・払い戻し', 'ko' => '변경 및 환불', 'zh' => '改签与退票', 'ru' => 'Обмен и возврат', 'vi' => 'Đổi, hoàn vé', 'fr' => 'Modifications & remboursements', 'de' => 'Umbuchung & Erstattung'],
        'fx_s4d' => ['en' => 'We explain each fare’s rules up front and handle changes for you.', 'ja' => '各運賃の規定を事前にご説明し、変更手続きも代行します。', 'ko' => '요금별 규정을 미리 설명드리고 변경 절차도 대신 처리해 드립니다.', 'zh' => '我们事先讲清每种票价的规则，并为您代办改签。', 'ru' => 'Заранее объясняем правила каждого тарифа и сами оформляем изменения.', 'vi' => 'Giải thích rõ điều kiện từng hạng vé và làm thủ tục đổi, hoàn giúp bạn.', 'fr' => 'Nous vous expliquons d’emblée les conditions de chaque tarif et gérons les modifications pour vous.', 'de' => 'Wir erklären die Tarifbedingungen vorab und übernehmen Umbuchungen für Sie.'],
        'fx_s5' => ['en' => 'Baggage, seats & meals', 'ja' => '手荷物・座席・機内食', 'ko' => '수하물·좌석·기내식', 'zh' => '行李、选座与餐食', 'ru' => 'Багаж, места и питание', 'vi' => 'Hành lý, chỗ ngồi, suất ăn', 'fr' => 'Bagages, sièges & repas', 'de' => 'Gepäck, Sitzplätze & Mahlzeiten'],
        'fx_s5d' => ['en' => 'Add checked bags, pick seats together, special meals.', 'ja' => '受託手荷物の追加、お隣同士の座席指定、特別機内食も。', 'ko' => '위탁 수하물 추가, 나란히 앉는 좌석 지정, 특별 기내식까지.', 'zh' => '加购托运行李、相邻选座、特殊餐食。', 'ru' => 'Добавим багаж, подберём места рядом, закажем особое питание.', 'vi' => 'Mua thêm hành lý ký gửi, chọn chỗ ngồi cạnh nhau, suất ăn đặc biệt.', 'fr' => 'Bagages en soute, sièges côte à côte, repas spéciaux.', 'de' => 'Aufgabegepäck hinzubuchen, Sitze nebeneinander, Sondermahlzeiten.'],
        'fx_s6' => ['en' => 'Airport pick-up', 'ja' => '空港送迎', 'ko' => '공항 픽업', 'zh' => '机场接送', 'ru' => 'Трансфер из аэропорта', 'vi' => 'Đưa đón sân bay', 'fr' => 'Transfert aéroport', 'de' => 'Flughafentransfer'],
        'fx_s6d' => ['en' => 'A driver with your name at arrivals — Da Nang, Hoi An, Ba Na.', 'ja' => '到着ロビーでお名前のボードを持ったドライバーがお出迎え — ダナン、ホイアン、バーナーへ。', 'ko' => '도착 로비에서 이름 팻말을 든 기사가 마중 — 다낭, 호이안, 바나힐까지.', 'zh' => '司机在到达大厅举牌迎接——前往岘港、会安、巴拿山。', 'ru' => 'Водитель с табличкой с вашим именем в зоне прилёта — Дананг, Хойан, Бана.', 'vi' => 'Tài xế cầm bảng tên đón tại sảnh đến — đi Đà Nẵng, Hội An, Bà Nà.', 'fr' => 'Un chauffeur vous attend à l’arrivée avec votre nom — Da Nang, Hoi An, Ba Na.', 'de' => 'Ein Fahrer mit Namensschild in der Ankunftshalle – nach Da Nang, Hoi An, Ba Na.'],
        'fx_steps_t' => ['en' => 'How it works', 'ja' => 'ご予約の流れ', 'ko' => '이용 방법', 'zh' => '预订流程', 'ru' => 'Как это работает', 'vi' => 'Đặt vé trong 4 bước', 'fr' => 'Comment ça marche', 'de' => 'So funktioniert’s'],
        'fx_st1' => ['en' => 'Send your route and dates — form, call or Zalo.', 'ja' => 'ルートと日程をお送りください — フォーム、お電話、Zaloで。', 'ko' => '여정과 날짜를 보내주세요 — 문의 양식, 전화 또는 Zalo로.', 'zh' => '发送行程与日期——表单、电话或 Zalo 均可。', 'ru' => 'Пришлите маршрут и даты — через форму, по телефону или в Zalo.', 'vi' => 'Gửi hành trình và ngày bay — qua form, điện thoại hoặc Zalo.', 'fr' => 'Envoyez votre itinéraire et vos dates — formulaire, appel ou Zalo.', 'de' => 'Strecke und Reisedaten senden – per Formular, Anruf oder Zalo.'],
        'fx_st2' => ['en' => 'Receive the best fares across airlines, with baggage rules.', 'ja' => '各航空会社の最安運賃を、手荷物規定とあわせてご提案します。', 'ko' => '항공사별 최적 요금을 수하물 규정과 함께 받아보세요.', 'zh' => '获取各航司最优票价，并附行李规定。', 'ru' => 'Получите лучшие тарифы разных авиакомпаний с правилами провоза багажа.', 'vi' => 'Nhận báo giá tốt nhất các hãng, kèm điều kiện hành lý.', 'fr' => 'Recevez les meilleurs tarifs toutes compagnies, règles bagages comprises.', 'de' => 'Die besten Tarife aller Airlines erhalten – inklusive Gepäckregeln.'],
        'fx_st3' => ['en' => 'Confirm and pay by bank transfer or QR.', 'ja' => '内容をご確認のうえ、銀行振込またはQRでお支払い。', 'ko' => '확인 후 계좌이체 또는 QR로 결제하세요.', 'zh' => '确认后通过银行转账或扫码支付。', 'ru' => 'Подтвердите и оплатите банковским переводом или по QR-коду.', 'vi' => 'Xác nhận và thanh toán chuyển khoản hoặc QR.', 'fr' => 'Confirmez et réglez par virement bancaire ou QR code.', 'de' => 'Bestätigen und per Banküberweisung oder QR-Code bezahlen.'],
        'fx_st4' => ['en' => 'Get your e-ticket by email or Zalo — we stay on call.', 'ja' => 'Eチケットはメールまたは Zalo でお届け — その後もいつでもサポートします。', 'ko' => '전자 항공권은 이메일 또는 Zalo로 — 이후에도 언제든 도와드립니다.', 'zh' => '通过邮件或 Zalo 接收电子机票——我们随时待命。', 'ru' => 'Получите электронный билет по почте или в Zalo — мы всегда на связи.', 'vi' => 'Nhận vé điện tử qua email/Zalo — luôn có người hỗ trợ.', 'fr' => 'Recevez votre billet électronique par e-mail ou Zalo — nous restons joignables.', 'de' => 'E-Ticket per E-Mail oder Zalo erhalten – wir bleiben erreichbar.'],
        'fx_combo_k' => ['en' => 'Flight + stay', 'ja' => '航空券＋宿泊', 'ko' => '항공권 + 숙소', 'zh' => '机票 + 住宿', 'ru' => 'Перелёт + проживание', 'vi' => 'Combo vé + phòng', 'fr' => 'Vol + hébergement', 'de' => 'Flug + Unterkunft'],
        'fx_combo_t' => ['en' => 'Book your flight and room together', 'ja' => '航空券と宿をまとめて予約', 'ko' => '항공권과 숙소를 한 번에 예약하세요', 'zh' => '机票与住宿，一并预订', 'ru' => 'Забронируйте перелёт и жильё вместе', 'vi' => 'Đặt vé máy bay cùng khách sạn', 'fr' => 'Réservez vol et hébergement ensemble', 'de' => 'Flug und Zimmer zusammen buchen'],
        'fx_combo_d' => ['en' => 'One request, one contact: flights, hand-picked hotel or apartment, and the airport transfer — usually better value than booking separately.', 'ja' => '一度のご依頼、一つの窓口で：航空券、厳選したホテルやアパートメント、空港送迎まで — 別々に予約するより、たいていお得です。', 'ko' => '한 번의 요청, 하나의 창구: 항공권, 엄선한 호텔이나 아파트, 공항 픽업까지 — 따로 예약하는 것보다 대개 더 합리적입니다.', 'zh' => '一次需求，一位专人：机票、精选酒店或公寓，外加机场接送——通常比分开预订更划算。', 'ru' => 'Один запрос, один контакт: перелёт, тщательно подобранный отель или апартаменты и трансфер из аэропорта — обычно выгоднее, чем бронировать по отдельности.', 'vi' => 'Một yêu cầu, một đầu mối: vé máy bay, khách sạn/căn hộ chọn lọc và xe đón sân bay — thường tiết kiệm hơn đặt lẻ.', 'fr' => 'Une demande, un interlocuteur : vols, hôtel ou appartement triés sur le volet et transfert aéroport — généralement plus avantageux que de tout réserver séparément.', 'de' => 'Eine Anfrage, ein Ansprechpartner: Flüge, handverlesenes Hotel oder Apartment und Flughafentransfer – meist günstiger als einzeln gebucht.'],
        'fx_combo_b' => ['en' => 'See stays', 'ja' => '宿を見る', 'ko' => '숙소 보기', 'zh' => '查看住宿', 'ru' => 'Смотреть жильё', 'vi' => 'Xem chỗ ở', 'fr' => 'Voir les hébergements', 'de' => 'Unterkünfte ansehen'],
        'fx_faq_t' => ['en' => 'Questions about tickets', 'ja' => '航空券に関するよくあるご質問', 'ko' => '항공권 자주 묻는 질문', 'zh' => '机票常见问题', 'ru' => 'Вопросы о билетах', 'vi' => 'Hỏi đáp về vé máy bay', 'fr' => 'Questions sur les billets', 'de' => 'Fragen zu Tickets'],
        'fx_q1' => ['en' => 'What documents do I need?', 'ja' => 'どのような書類が必要ですか？', 'ko' => '어떤 서류가 필요한가요?', 'zh' => '需要准备哪些证件？', 'ru' => 'Какие документы нужны?', 'vi' => 'Cần giấy tờ gì khi bay?', 'fr' => 'Quels documents faut-il ?', 'de' => 'Welche Dokumente brauche ich?'],
        'fx_a1' => ['en' => 'Domestic flights: a valid ID card or passport. International flights: a passport valid for at least six months and a visa or e-visa if required. Send us the names exactly as in the passport.', 'ja' => '国内線：有効な身分証明書またはパスポート。国際線：残存有効期間6か月以上のパスポートと、必要に応じてビザまたは電子ビザ。お名前はパスポートの表記どおりにお送りください。', 'ko' => '국내선: 유효한 신분증 또는 여권. 국제선: 유효기간이 6개월 이상 남은 여권과 필요 시 비자 또는 전자비자. 성함은 여권에 기재된 그대로 보내주세요.', 'zh' => '国内航班：有效身份证件或护照。国际航班：有效期至少六个月的护照，如有需要还须签证或电子签证。请按护照上的拼写提供姓名。', 'ru' => 'Внутренние рейсы: действующее удостоверение личности или паспорт. Международные: паспорт, действительный не менее шести месяцев, и при необходимости виза или электронная виза. Пришлите имена точно как в паспорте.', 'vi' => 'Bay nội địa: CCCD hoặc hộ chiếu còn hạn. Bay quốc tế: hộ chiếu còn hạn tối thiểu 6 tháng và thị thực nếu cần. Gửi họ tên đúng như trên giấy tờ.', 'fr' => 'Vols intérieurs : une pièce d’identité ou un passeport en cours de validité. Vols internationaux : un passeport valable au moins six mois et, si nécessaire, un visa ou e-visa. Indiquez-nous les noms exactement comme sur le passeport.', 'de' => 'Inlandsflüge: ein gültiger Personalausweis oder Reisepass. Internationale Flüge: ein noch mindestens sechs Monate gültiger Reisepass und bei Bedarf ein Visum oder E-Visum. Bitte senden Sie uns die Namen genau wie im Pass.'],
        'fx_q2' => ['en' => 'Can children and babies fly?', 'ja' => '子どもや赤ちゃんも搭乗できますか？', 'ko' => '어린이와 아기도 탑승할 수 있나요?', 'zh' => '儿童和婴儿可以乘机吗？', 'ru' => 'Можно ли лететь с детьми и младенцами?', 'vi' => 'Trẻ em, em bé đi được không?', 'fr' => 'Les enfants et les bébés peuvent-ils voyager ?', 'de' => 'Dürfen Kinder und Babys mitfliegen?'],
        'fx_a2' => ['en' => 'Yes. Children aged 2–11 have their own seat; babies under 2 travel on an adult’s lap. Airlines set the fares and documents required.', 'ja' => 'はい。2〜11歳のお子さまはお一人で座席をご利用いただきます。2歳未満の乳幼児は大人のひざの上でご搭乗いただけます。運賃と必要書類は各航空会社の規定によります。', 'ko' => '네. 만 2–11세 어린이는 좌석이 따로 배정되며, 만 2세 미만 유아는 성인의 무릎에 앉아 탑승합니다. 요금과 필요 서류는 항공사 규정에 따릅니다.', 'zh' => '可以。2–11岁儿童需单独占座；2岁以下婴儿可由成人怀抱乘机。票价及所需证件以各航空公司规定为准。', 'ru' => 'Да. Дети 2–11 лет летят на отдельном месте; младенцы до 2 лет — на руках у взрослого. Тарифы и необходимые документы устанавливает авиакомпания.', 'vi' => 'Được. Trẻ 2–11 tuổi có ghế riêng; em bé dưới 2 tuổi ngồi cùng người lớn. Giá và giấy tờ theo quy định từng hãng (giấy khai sinh với trẻ nhỏ).', 'fr' => 'Oui. Les enfants de 2 à 11 ans ont leur propre siège ; les bébés de moins de 2 ans voyagent sur les genoux d’un adulte. Tarifs et documents requis selon la compagnie.', 'de' => 'Ja. Kinder von 2–11 Jahren haben einen eigenen Sitzplatz; Babys unter 2 Jahren reisen auf dem Schoß eines Erwachsenen. Tarife und erforderliche Dokumente legt die Airline fest.'],
        'fx_q3' => ['en' => 'Can I change or cancel my ticket?', 'ja' => '航空券の変更やキャンセルはできますか？', 'ko' => '항공권 변경이나 취소가 가능한가요?', 'zh' => '机票可以改签或退票吗？', 'ru' => 'Можно ли обменять или сдать билет?', 'vi' => 'Có đổi, hoàn vé được không?', 'fr' => 'Puis-je modifier ou annuler mon billet ?', 'de' => 'Kann ich mein Ticket umbuchen oder stornieren?'],
        'fx_a3' => ['en' => 'It depends on the fare class. We show the change and refund rules before you pay, and handle any change for you.', 'ja' => '運賃クラスによって異なります。お支払い前に変更・払い戻しの規定をご案内し、変更手続きも代行いたします。', 'ko' => '요금 등급에 따라 다릅니다. 결제 전에 변경·환불 규정을 안내해 드리며, 변경 절차도 대신 처리해 드립니다.', 'zh' => '视票价舱位而定。我们会在付款前说明改签与退票规则，并为您代办任何变更。', 'ru' => 'Зависит от класса тарифа. Мы показываем условия обмена и возврата до оплаты и сами оформляем любые изменения.', 'vi' => 'Tuỳ hạng vé. Chúng tôi báo rõ điều kiện đổi, hoàn trước khi thanh toán và làm thủ tục giúp bạn.', 'fr' => 'Cela dépend de la classe tarifaire. Nous vous indiquons les conditions de modification et de remboursement avant le paiement, et gérons tout changement pour vous.', 'de' => 'Das hängt von der Tarifklasse ab. Wir zeigen Ihnen die Umbuchungs- und Erstattungsregeln vor der Zahlung und kümmern uns um jede Änderung.'],
        'fx_q4' => ['en' => 'Why do fares change so fast?', 'ja' => 'なぜ運賃はすぐに変わるのですか？', 'ko' => '왜 항공권 가격은 이렇게 빨리 바뀌나요?', 'zh' => '为什么票价变化这么快？', 'ru' => 'Почему цены на билеты так быстро меняются?', 'vi' => 'Vì sao giá vé thay đổi nhanh?', 'fr' => 'Pourquoi les tarifs changent-ils si vite ?', 'de' => 'Warum ändern sich die Preise so schnell?'],
        'fx_a4' => ['en' => 'Airlines price seats by demand. For Tet, summer holidays and festival dates, book as early as possible — we can hold options while you decide.', 'ja' => '航空会社は需要に応じて座席の価格を設定しています。テト、夏休み、祭りの時期はできるだけ早めのご予約を。ご検討中は候補をお押さえすることも可能です。', 'ko' => '항공사는 수요에 따라 좌석 가격을 책정합니다. 뗏(설), 여름 휴가철, 축제 기간에는 가능한 한 일찍 예약하세요 — 결정하시는 동안 좌석을 잡아둘 수도 있습니다.', 'zh' => '航空公司按需求为座位定价。春节、暑假及节庆期间请尽早预订——您考虑期间，我们可为您暂留选项。', 'ru' => 'Авиакомпании устанавливают цены в зависимости от спроса. На Тэт, летние каникулы и праздники бронируйте как можно раньше — пока вы решаете, мы можем придержать варианты.', 'vi' => 'Hãng bay điều chỉnh giá theo số chỗ còn lại. Dịp Tết, hè và lễ hội nên đặt càng sớm càng tốt.', 'fr' => 'Les compagnies fixent leurs prix selon la demande. Pour le Têt, les vacances d’été et les dates de festival, réservez le plus tôt possible — nous pouvons garder des options le temps que vous décidiez.', 'de' => 'Airlines richten ihre Preise nach der Nachfrage. Zu Tet, in den Sommerferien und an Festtagen möglichst früh buchen – wir können Optionen reservieren, während Sie entscheiden.'],
        'fx_call' => ['en' => 'Call', 'ja' => '電話する', 'ko' => '전화하기', 'zh' => '致电', 'ru' => 'Позвонить', 'vi' => 'Gọi', 'fr' => 'Appeler', 'de' => 'Anrufen'],
    ];
}

function ds_x_t($key)
{
    $s = ds_x_strings();
    return $s[$key][ds_lang()] ?? ($s[$key]['en'] ?? $key);
}

/* ------------------------------------------------------------------ */
/* Price guide                                                         */
/* ------------------------------------------------------------------ */

/** One line per type: image | VND min | VND max | name EN | name VI | desc EN | desc VI | areas (keys) */
function ds_guide_default()
{
    return "mykhe | 500000 | 1000000 | Studio apartment | Căn hộ studio | Kitchenette, washing machine, a short walk to My Khe beach. Great value for couples and long stays. | Bếp nhỏ, máy giặt, vài phút đi bộ ra biển Mỹ Khê. Tiết kiệm cho cặp đôi và ở dài ngày. | beach,river\n"
        . "sontra_bay | 1000000 | 2500000 | 1–2 bedroom sea-view apartment | Căn hộ 1–2 phòng ngủ view biển | Living room, full kitchen and a balcony over the sea — space for families and friends. | Phòng khách, bếp đầy đủ, ban công nhìn biển — rộng rãi cho gia đình, nhóm bạn. | beach,river\n"
        . "dragon_dawn | 800000 | 1500000 | 3-star hotel | Khách sạn 3 sao | Clean, central rooms with breakfast; walk to the river, markets or the beach. | Phòng sạch, trung tâm, có bữa sáng; đi bộ ra sông Hàn, chợ hoặc biển. | river,beach\n"
        . "mykhe | 1500000 | 3800000 | 4-star beachfront hotel | Khách sạn 4 sao ven biển | Rooftop pool, sea-view rooms and breakfast buffet on the beach road. | Hồ bơi tầng thượng, phòng view biển, buffet sáng trên đường biển. | beach\n"
        . "buddha_sea | 4000000 | 13000000 | 5-star resort | Resort 5 sao | Private beaches, large pools, spa and kids’ clubs on Son Tra or Non Nuoc. | Bãi biển riêng, hồ bơi lớn, spa và khu vui chơi trẻ em ở Sơn Trà, Non Nước. | sontra,nonnuoc\n"
        . "sontra | 4000000 | 12000000 | Pool villa (3–5 bedrooms) | Villa hồ bơi riêng (3–5 phòng ngủ) | Your own pool, garden and kitchen — ideal for big families and groups. | Hồ bơi, sân vườn, bếp riêng — lý tưởng cho đại gia đình, nhóm đông. | nonnuoc,sontra\n"
        . "hoian_river | 600000 | 2000000 | Hoi An homestay & garden villa | Homestay & villa Hội An | Rice-field views, bicycles and family breakfasts, minutes from the old town. | View cánh đồng, xe đạp miễn phí, bữa sáng kiểu nhà, vài phút ra phố cổ. | hoian";
}

function ds_guide()
{
    $raw = (string) get_option('ds_guide', ds_guide_default());
    $vi = ds_lang() === 'vi';
    $out = [];
    foreach (preg_split('/\r?\n/', $raw) as $line) {
        $p = array_map('trim', explode('|', $line));
        if (count($p) < 7) {
            continue;
        }
        $out[] = [
            'img' => $p[0], 'min' => (int) $p[1], 'max' => (int) $p[2],
            'name' => $vi ? $p[4] : $p[3], 'desc' => $vi ? $p[6] : $p[5],
            'areas' => array_filter(array_map('trim', explode(',', $p[7] ?? ''))),
            'type' => $p[3],
        ];
    }
    return $out;
}

/** "500k – 1 triệu" for Vietnamese, "US$19 – 38" for everyone else. */
function ds_guide_price($min, $max)
{
    if (ds_lang() === 'vi') {
        $f = function ($v) {
            return $v >= 1000000 ? rtrim(rtrim(number_format($v / 1000000, 1, ',', '.'), '0'), ',') . ' tr' : round($v / 1000) . 'k';
        };
        return [$f($min), $f($max)];
    }
    $rate = max(1, (int) get_option('ds_usd_rate', 26000));
    return ['US$' . max(1, (int) round($min / $rate)), 'US$' . max(1, (int) round($max / $rate))];
}

function ds_guide_section()
{
    $items = ds_guide();
    if (!$items) {
        return;
    }
    ?>
    <section class="guide" id="price-guide">
      <div class="section-head"><div><span class="kicker"><?php echo esc_html(ds_x_t('pg_kicker')); ?></span><h2><?php echo wp_kses(ds_x_t('pg_title'), ['em' => []]); ?></h2></div></div>
      <p class="guide__intro"><?php echo esc_html(ds_x_t('pg_intro')); ?></p>
      <div class="guide__grid">
        <?php foreach ($items as $g) : [$lo, $hi] = ds_guide_price($g['min'], $g['max']); ?>
          <article class="gcard">
            <div class="gcard__img"><?php echo ds_img($g['img'], $g['name'], '(max-width: 620px) 100vw, (max-width: 1000px) 50vw, 25vw'); // phpcs:ignore ?>
              <span class="gcard__price"><small><?php echo esc_html(ds_x_t('pg_from')); ?></small> <?php echo esc_html($lo); ?> <em>– <?php echo esc_html($hi); ?></em> <small><?php echo esc_html(ds_x_t('pg_night')); ?></small></span>
            </div>
            <div class="gcard__body">
              <h3><?php echo esc_html($g['name']); ?></h3>
              <p><?php echo esc_html($g['desc']); ?></p>
              <?php if ($g['areas']) : ?><p class="gcard__areas"><?php echo ds_icon('pin'); // phpcs:ignore ?><span><?php echo esc_html(implode(' · ', array_map(function ($a) {
                  return ds_stay_t('a_' . $a);
              }, $g['areas']))); ?></span></p><?php endif; ?>
              <a class="btn btn--dark gcard__cta" href="#reserve" data-stay="<?php echo esc_attr($g['name'] . ' (' . $lo . '–' . $hi . ')'); ?>" data-area-label="<?php $a0 = $g['areas'][0] ?? ''; echo esc_attr(ds_text('f_area_' . (['nonnuoc' => 'beach'][$a0] ?? $a0))); ?>"><?php echo esc_html(ds_x_t('pg_quote')); ?> <?php echo ds_icon('arrow'); // phpcs:ignore ?></a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
      <p class="guide__note"><?php echo esc_html(ds_x_t('pg_note')); ?></p>
    </section>
    <?php
}

add_action('admin_menu', function () {
    add_submenu_page('edit.php?post_type=ds_stay', 'Bảng giá tham khảo', 'Bảng giá tham khảo', 'manage_options', 'ds-guide', function () {
        if (isset($_POST['ds_guide']) && check_admin_referer('ds_guide')) {
            update_option('ds_guide', sanitize_textarea_field(wp_unslash($_POST['ds_guide'])));
            echo '<div class="notice notice-success"><p>Đã lưu.</p></div>';
        }
        ?>
        <div class="wrap"><h1>Bảng giá tham khảo theo loại chỗ ở</h1>
          <p>Mỗi dòng một loại: <code>ảnh | giá thấp (VND) | giá cao (VND) | tên EN | tên VI | mô tả EN | mô tả VI | khu vực</code>. Ảnh dùng mã có sẵn: mykhe, sontra, sontra_bay, dragon_dawn, buddha_sea, hoian_river, hoian_night, lanterns, golden_clouds. Khu vực: beach, river, sontra, nonnuoc, hoian (ngăn cách bằng dấu phẩy). Khách nước ngoài thấy giá quy đổi US$ theo tỷ giá tự cập nhật.</p>
          <form method="post"><?php wp_nonce_field('ds_guide'); ?>
            <textarea name="ds_guide" rows="12" style="width:100%;font-family:monospace;font-size:12px"><?php echo esc_textarea((string) get_option('ds_guide', ds_guide_default())); ?></textarea>
            <p><button class="button button-primary">Lưu</button></p>
          </form>
        </div>
        <?php
    });
});

/* ------------------------------------------------------------------ */
/* Flight desk extras                                                  */
/* ------------------------------------------------------------------ */

/** Approximate direct flight times to DAD, in minutes. */
function ds_flight_times()
{
    return ['HAN' => 80, 'SGN' => 85, 'ICN' => 285, 'PUS' => 260, 'NRT' => 330, 'KIX' => 300, 'PVG' => 210, 'HKG' => 120, 'TPE' => 165, 'SIN' => 170, 'BKK' => 105, 'KUL' => 170];
}

function ds_duration($min)
{
    return sprintf('%dh%02d', intdiv($min, 60), $min % 60);
}

function ds_flight_airlines()
{
    return ['Vietnam Airlines', 'Vietjet Air', 'Bamboo Airways', 'Korean Air', 'Asiana Airlines', 'Jeju Air', 'Jin Air', 'T’way Air', 'Air Busan', 'Cathay Pacific', 'Scoot', 'AirAsia', 'Thai AirAsia'];
}

function ds_flight_extras()
{
    $tel = preg_replace('/[^0-9+]/', '', ds_flight_phone());
    $icons = ['globe', 'globe', 'users', 'clock', 'wallet', 'car'];
    ?>
    <section class="section">
      <div class="wrap">
        <div class="section-head"><div><span class="kicker">✈</span><h2><?php echo esc_html(ds_x_t('fx_services_t')); ?></h2></div></div>
        <div class="services">
          <?php for ($i = 1; $i <= 6; $i++) : ?>
            <div class="service"><?php echo ds_icon($icons[$i - 1]); // phpcs:ignore ?><h3><?php echo esc_html(ds_x_t('fx_s' . $i)); ?></h3><p><?php echo esc_html(ds_x_t('fx_s' . $i . 'd')); ?></p></div>
          <?php endfor; ?>
        </div>
      </div>
    </section>

    <section class="section section--dark section--tight">
      <div class="wrap">
        <div class="section-head"><div><h2><?php echo esc_html(ds_x_t('fx_steps_t')); ?></h2></div></div>
        <ol class="fsteps">
          <?php for ($i = 1; $i <= 4; $i++) : ?><li><b>0<?php echo (int) $i; ?></b><span><?php echo esc_html(ds_x_t('fx_st' . $i)); ?></span></li><?php endfor; ?>
        </ol>
      </div>
    </section>

    <section class="section section--tight">
      <div class="wrap combo">
        <div class="combo__img"><?php echo ds_img('mykhe', '', '(max-width: 900px) 100vw, 50vw'); // phpcs:ignore ?></div>
        <div class="combo__body">
          <span class="kicker"><?php echo esc_html(ds_x_t('fx_combo_k')); ?></span>
          <h2><?php echo esc_html(ds_x_t('fx_combo_t')); ?></h2>
          <p class="lede"><?php echo esc_html(ds_x_t('fx_combo_d')); ?></p>
          <p class="trip-links"><a class="btn btn--solid" href="#flight"><?php echo esc_html(ds_flight_t('form_title')); ?> <?php echo ds_icon('arrow'); // phpcs:ignore ?></a><a class="btn btn--dark" href="<?php echo esc_url(ds_stays_url()); ?>"><?php echo esc_html(ds_x_t('fx_combo_b')); ?></a></p>
        </div>
      </div>
    </section>

    <section class="section section--ivory section--tight">
      <div class="wrap narrow-wide">
        <h2 class="faq-h"><?php echo esc_html(ds_x_t('fx_faq_t')); ?></h2>
        <div class="faq">
          <?php for ($i = 1; $i <= 4; $i++) : ?><details<?php echo $i === 1 ? ' open' : ''; ?>><summary><?php echo esc_html(ds_x_t('fx_q' . $i)); ?></summary><p><?php echo esc_html(ds_x_t('fx_a' . $i)); ?></p></details><?php endfor; ?>
        </div>
      </div>
    </section>

    <script type="application/ld+json"><?php
    $qa = [];
    for ($i = 1; $i <= 4; $i++) {
        $qa[] = ['@type' => 'Question', 'name' => ds_x_t('fx_q' . $i), 'acceptedAnswer' => ['@type' => 'Answer', 'text' => ds_x_t('fx_a' . $i)]];
    }
    echo wp_json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $qa], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    ?></script>

    <div class="callbar">
      <a href="tel:<?php echo esc_attr($tel); ?>"><?php echo ds_icon('chat'); // phpcs:ignore ?> <?php echo esc_html(ds_x_t('fx_call')); ?> <?php echo esc_html(ds_pretty_phone(ds_flight_phone())); ?></a>
      <a href="https://zalo.me/<?php echo esc_attr(ltrim($tel, '+')); ?>" target="_blank" rel="noopener">Zalo</a>
    </div>
    <?php
}