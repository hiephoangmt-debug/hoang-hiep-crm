<?php
/**
 * Flight tickets: an agency page at /flights/ and /{lang}/flights/ with its own hotline.
 * Requests go to the same lead inbox as hotel requests, tagged "Flight ticket".
 */

if (!defined('ABSPATH')) {
    exit;
}

function ds_flight_phone()
{
    return (string) get_option('ds_flight_phone', '0909669325');
}

function ds_flight_strings()
{
    return [
        'nav' => ['en' => 'Flights', 'ja' => '航空券', 'ko' => '항공권', 'zh' => '机票', 'ru' => 'Авиабилеты', 'vi' => 'Vé máy bay', 'fr' => 'Vols', 'de' => 'Flüge'],
        'kicker' => ['en' => 'Flight tickets', 'ja' => '航空券の手配', 'ko' => '항공권 예약', 'zh' => '机票代理', 'ru' => 'Авиабилеты', 'vi' => 'Đại lý vé máy bay', 'fr' => 'Billets d’avion', 'de' => 'Flugtickets'],
        'title' => ['en' => 'Fly to Da Nang, <em>without the hassle.</em>', 'ja' => 'ダナンへの航空券、<em>おまかせください。</em>', 'ko' => '다낭행 항공권, <em>편하게 맡기세요.</em>', 'zh' => '飞往岘港，<em>省心交给我们。</em>', 'ru' => 'Билеты в Дананг — <em>без лишних хлопот.</em>', 'vi' => 'Vé máy bay đi Đà Nẵng, <em>nhẹ nhàng hơn.</em>', 'fr' => 'Vers Da Nang, <em>sans tracas.</em>', 'de' => 'Nach Da Nang fliegen – <em>ganz entspannt.</em>'],
        'intro' => [
            'en' => 'Our ticketing desk compares Vietnam Airlines, Vietjet, Bamboo Airways and international carriers for you — direct flights, best fares, baggage and changes explained in your language. Pair it with your hotel and we handle the whole trip.',
            'ja' => 'ベトナム航空、ベトジェット、バンブー航空、各国の航空会社を比較し、直行便や最安運賃、手荷物や変更条件まで日本語でご案内します。ホテルと合わせて旅をまるごとお手伝いします。',
            'ko' => '베트남항공, 비엣젯, 뱀부항공과 국제 항공사를 비교해 직항편, 최저가, 수하물과 변경 규정까지 한국어로 안내해 드립니다. 숙소와 함께 여행 전체를 도와드립니다.',
            'zh' => '我们为您比较越南航空、越捷、越竹航空及各国际航空公司——直飞航班、最优票价、行李与改签规则，全部用中文说明。可与酒店一起预订，全程为您安排。',
            'ru' => 'Мы сравним для вас Vietnam Airlines, Vietjet, Bamboo Airways и международных перевозчиков — прямые рейсы, лучшие тарифы, багаж и условия обмена объясним на русском. А вместе с отелем организуем всю поездку.',
            'vi' => 'Chúng tôi so sánh giá Vietnam Airlines, Vietjet, Bamboo Airways và các hãng quốc tế giúp bạn — bay thẳng, giá tốt, hành lý và điều kiện đổi vé giải thích rõ ràng. Đặt cùng khách sạn để được lo trọn chuyến đi.',
            'fr' => 'Notre comptoir compare pour vous Vietnam Airlines, Vietjet, Bamboo Airways et les compagnies internationales : vols directs, meilleurs tarifs, bagages et conditions de modification expliqués en français. Avec l’hôtel, nous organisons tout le voyage.',
            'de' => 'Unser Ticketschalter vergleicht für Sie Vietnam Airlines, Vietjet, Bamboo Airways und internationale Airlines – Direktflüge, beste Tarife, Gepäck und Umbuchungsregeln auf Deutsch erklärt. Zusammen mit dem Hotel organisieren wir die ganze Reise.',
        ],
        'call' => ['en' => 'Call or message the ticket desk', 'ja' => '航空券デスクへ電話・メッセージ', 'ko' => '항공권 데스크 전화·메시지', 'zh' => '致电或留言机票专线', 'ru' => 'Позвоните или напишите в авиакассу', 'vi' => 'Gọi hoặc nhắn tổng đài vé', 'fr' => 'Appelez ou écrivez au comptoir billets', 'de' => 'Ticketschalter anrufen oder schreiben'],
        'why1' => ['en' => 'Domestic and international tickets, issued fast', 'ja' => '国内線・国際線をスピード発券', 'ko' => '국내선·국제선 빠른 발권', 'zh' => '国内及国际机票，快速出票', 'ru' => 'Внутренние и международные билеты, быстрая выписка', 'vi' => 'Vé nội địa & quốc tế, xuất vé nhanh', 'fr' => 'Billets nationaux et internationaux, émis rapidement', 'de' => 'Inlands- und internationale Tickets, schnell ausgestellt'],
        'why2' => ['en' => 'Honest fare comparison — baggage and changes included', 'ja' => '手荷物・変更条件込みで正直に比較', 'ko' => '수하물·변경 조건까지 솔직하게 비교', 'zh' => '如实比价，含行李及改签说明', 'ru' => 'Честное сравнение тарифов с учётом багажа и обмена', 'vi' => 'So sánh giá minh bạch, gồm hành lý & đổi vé', 'fr' => 'Comparaison honnête, bagages et modifications compris', 'de' => 'Ehrlicher Tarifvergleich inkl. Gepäck und Umbuchung'],
        'why3' => ['en' => 'Help with changes, seats and meals before you fly', 'ja' => '出発前の変更・座席・機内食もサポート', 'ko' => '출발 전 변경·좌석·기내식 지원', 'zh' => '出行前改签、选座、餐食全程协助', 'ru' => 'Поможем с обменом, местами и питанием до вылета', 'vi' => 'Hỗ trợ đổi vé, chọn chỗ, suất ăn trước chuyến bay', 'fr' => 'Aide pour modifications, sièges et repas avant le départ', 'de' => 'Hilfe bei Umbuchung, Sitzplatz und Mahlzeiten vor dem Flug'],
        'routes' => ['en' => 'Popular direct routes to Da Nang (DAD)', 'ja' => 'ダナン（DAD）への主な直行便', 'ko' => '다낭(DAD) 주요 직항 노선', 'zh' => '飞往岘港（DAD）的热门直飞航线', 'ru' => 'Популярные прямые рейсы в Дананг (DAD)', 'vi' => 'Đường bay thẳng phổ biến đến Đà Nẵng (DAD)', 'fr' => 'Vols directs populaires vers Da Nang (DAD)', 'de' => 'Beliebte Direktverbindungen nach Da Nang (DAD)'],
        'routes_note' => ['en' => 'Schedules change by season — ask us for current flights on your dates.', 'ja' => '運航スケジュールは季節で変わります。ご希望日の便をお問い合わせください。', 'ko' => '운항 일정은 시즌마다 바뀝니다. 원하는 날짜의 항공편을 문의하세요.', 'zh' => '航班时刻随季节变化，请咨询您出行日期的航班。', 'ru' => 'Расписание меняется по сезонам — уточните рейсы на ваши даты.', 'vi' => 'Lịch bay thay đổi theo mùa — hãy hỏi chúng tôi chuyến bay đúng ngày bạn đi.', 'fr' => 'Les horaires varient selon la saison : demandez-nous les vols à vos dates.', 'de' => 'Flugpläne ändern sich saisonal – fragen Sie uns nach Flügen zu Ihren Daten.'],
        'form_title' => ['en' => 'Request a fare', 'ja' => '運賃の見積もり', 'ko' => '항공권 견적 요청', 'zh' => '询价', 'ru' => 'Запросить цену', 'vi' => 'Yêu cầu báo giá vé', 'fr' => 'Demander un tarif', 'de' => 'Tarif anfragen'],
        'from' => ['en' => 'From', 'ja' => '出発地', 'ko' => '출발지', 'zh' => '出发地', 'ru' => 'Откуда', 'vi' => 'Điểm đi', 'fr' => 'Départ', 'de' => 'Von'],
        'to' => ['en' => 'To', 'ja' => '目的地', 'ko' => '도착지', 'zh' => '目的地', 'ru' => 'Куда', 'vi' => 'Điểm đến', 'fr' => 'Arrivée', 'de' => 'Nach'],
        'from_ph' => ['en' => 'City or airport', 'ja' => '都市名または空港', 'ko' => '도시 또는 공항', 'zh' => '城市或机场', 'ru' => 'Город или аэропорт', 'vi' => 'Thành phố hoặc sân bay', 'fr' => 'Ville ou aéroport', 'de' => 'Stadt oder Flughafen'],
        'round' => ['en' => 'Return', 'ja' => '往復', 'ko' => '왕복', 'zh' => '往返', 'ru' => 'Туда и обратно', 'vi' => 'Khứ hồi', 'fr' => 'Aller-retour', 'de' => 'Hin und zurück'],
        'oneway' => ['en' => 'One way', 'ja' => '片道', 'ko' => '편도', 'zh' => '单程', 'ru' => 'В одну сторону', 'vi' => 'Một chiều', 'fr' => 'Aller simple', 'de' => 'Nur Hinflug'],
        'depart' => ['en' => 'Departure', 'ja' => '出発日', 'ko' => '가는 날', 'zh' => '去程日期', 'ru' => 'Вылет', 'vi' => 'Ngày đi', 'fr' => 'Aller', 'de' => 'Hinflug'],
        'return' => ['en' => 'Return', 'ja' => '帰国日', 'ko' => '오는 날', 'zh' => '返程日期', 'ru' => 'Обратно', 'vi' => 'Ngày về', 'fr' => 'Retour', 'de' => 'Rückflug'],
        'adults' => ['en' => 'Adults', 'ja' => '大人', 'ko' => '성인', 'zh' => '成人', 'ru' => 'Взрослые', 'vi' => 'Người lớn', 'fr' => 'Adultes', 'de' => 'Erwachsene'],
        'children' => ['en' => 'Children (2–11)', 'ja' => '小児（2〜11歳）', 'ko' => '소아(2–11세)', 'zh' => '儿童（2–11岁）', 'ru' => 'Дети (2–11)', 'vi' => 'Trẻ em (2–11)', 'fr' => 'Enfants (2–11)', 'de' => 'Kinder (2–11)'],
        'infants' => ['en' => 'Infants (<2)', 'ja' => '幼児（2歳未満）', 'ko' => '유아(2세 미만)', 'zh' => '婴儿（2岁以下）', 'ru' => 'Младенцы (<2)', 'vi' => 'Em bé (<2)', 'fr' => 'Bébés (<2)', 'de' => 'Babys (<2)'],
        'cabin' => ['en' => 'Cabin', 'ja' => '座席クラス', 'ko' => '좌석 등급', 'zh' => '舱位', 'ru' => 'Класс', 'vi' => 'Hạng ghế', 'fr' => 'Classe', 'de' => 'Klasse'],
        'economy' => ['en' => 'Economy', 'ja' => 'エコノミー', 'ko' => '이코노미', 'zh' => '经济舱', 'ru' => 'Эконом', 'vi' => 'Phổ thông', 'fr' => 'Économique', 'de' => 'Economy'],
        'business' => ['en' => 'Business', 'ja' => 'ビジネス', 'ko' => '비즈니스', 'zh' => '公务舱', 'ru' => 'Бизнес', 'vi' => 'Thương gia', 'fr' => 'Affaires', 'de' => 'Business'],
        'also_hotel' => ['en' => 'Also find me a hotel', 'ja' => 'ホテルも探してほしい', 'ko' => '숙소도 함께 찾아주세요', 'zh' => '也帮我找酒店', 'ru' => 'Подберите и отель', 'vi' => 'Tìm giúp cả khách sạn', 'fr' => 'Trouvez-moi aussi un hôtel', 'de' => 'Auch ein Hotel suchen'],
    ];
}

function ds_flight_t($key)
{
    $s = ds_flight_strings();
    return $s[$key][ds_lang()] ?? ($s[$key]['en'] ?? $key);
}

function ds_flights_url()
{
    return ds_lang() === 'en' ? home_url('/flights/') : home_url('/' . ds_lang() . '/flights/');
}

/** City and airport code of common direct routes. */
function ds_flight_routes()
{
    return [
        ['Hà Nội', 'HAN'],
        ['TP. Hồ Chí Minh', 'SGN'],
        ['Seoul', 'ICN'],
        ['Busan', 'PUS'],
        ['Tokyo', 'NRT'],
        ['Osaka', 'KIX'],
        ['Shanghai', 'PVG'],
        ['Hong Kong', 'HKG'],
        ['Taipei', 'TPE'],
        ['Singapore', 'SIN'],
        ['Bangkok', 'BKK'],
        ['Kuala Lumpur', 'KUL'],
    ];
}

add_action('init', function () {
    add_rewrite_rule('^(?:(ja|ko|zh|ru|vi|fr|de)/)?flights/?$', 'index.php?ds_flights=1&lang=$matches[1]', 'top');
});

add_filter('query_vars', function ($v) {
    $v[] = 'ds_flights';
    return $v;
});

add_filter('template_include', function ($t) {
    if (get_query_var('ds_flights')) {
        status_header(200);
        return get_template_directory() . '/flights.php';
    }
    return $t;
});

add_filter('pre_get_document_title', function ($title) {
    return get_query_var('ds_flights') ? ds_flight_t('kicker') . ' — DanangStay' : $title;
}, 20);

add_filter('body_class', function ($c) {
    if (get_query_var('ds_flights')) {
        $c[] = 'ds-flights-page';
    }
    return $c;
});

add_action('wp_enqueue_scripts', function () {
    if (get_query_var('ds_flights')) {
        wp_enqueue_script('ds-flights', get_template_directory_uri() . '/assets/js/flights.js', ['ds-main'], DS_VER, true);
    }
}, 30);
