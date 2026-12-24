<?php
/**
 * Tọa độ bản đồ các dự án – lấy từ bảng "Tọa độ các dự án" trên Google Drive của anh Hiệp (đổi độ-phút-giây sang số thập phân).
 * Bản đồ trên trang dự án ưu tiên tọa độ, nên ghim đúng chỗ thay vì để Google tự tìm theo tên (từng ghim sai, VD Sun Solar).
 * Chỉ điền khi ô "Tọa độ bản đồ" đang trống – không đè tọa độ anh đã tự nhập. Phân khu / tòa con tự dùng tọa độ dự án mẹ.
 */

defined( 'ABSPATH' ) || exit;

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		$coords = array(
			'sun-solar-residence'    => '16.071556, 108.222167', // 16°04'17.6"N 108°13'19.8"E – Lê Duẩn, gần ngã tư Yên Bái.
			'sun-costa-residence'    => '16.080889, 108.243694', // 16°04'51.2"N 108°14'37.3"E
			'sun-symphony-residence' => '16.085056, 108.228861', // 16°05'06.2"N 108°13'43.9"E
			'sun-ponte-residence'    => '16.057889, 108.230694', // 16°03'28.4"N 108°13'50.5"E
			'spana-tower'            => '16.023083, 108.224361', // 16°01'23.1"N 108°13'27.7"E
			'cora-tower'             => '16.018472, 108.229944', // 16°01'06.5"N 108°13'47.8"E
			'fours-tower'            => '16.009639, 108.242556', // 16°00'34.7"N 108°14'33.2"E
			'the-meridian-da-nang'   => '16.034444, 108.232361', // 16°02'04.0"N 108°13'56.5"E
			'masteri-da-nang'        => '16.033250, 108.228083', // 16°01'59.7"N 108°13'41.1"E
			'sun-saphia-residence'   => '16.021158, 108.257356', // theo bản đồ Google My Maps trên trang dự án (23/12/2026)
			'the-camellia-son-tra'   => '16.104439, 108.256453', // ngã tư Lê Văn Lương – Lê Đức Thọ, Sơn Trà (Google Maps, 23/12/2026)
			'hoiana-residences'                           => '15.831434, 108.404388', // Google Maps: Hoiana Residences (25/12/2026)
			'hoiana-beach-villas'                         => '15.827133, 108.407884', // Google Maps: Hoiana Beach Villas (25/12/2026)
			'hoiana-shores-golf-villas'                   => '15.821579, 108.404569', // Google Maps: sân Hoiana Shores Golf Club – biệt thự nằm cạnh sân (25/12/2026)
			'hoiana-resort-golf'                          => '15.831434, 108.404388', // Google Maps: khu khách sạn – Hoiana Residences, giữa quần thể (25/12/2026)
			'a-la-carte-da-nang-beach'                    => '16.068731, 108.244693', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'alize-da-nang'                               => '16.063161, 108.246047', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'alphanam-luxury-altara-suites-da-nang'       => '16.077798, 108.245056', // Google Maps: Four Points by Sheraton (23/12/2026)
			'ariyana-beach-resort-suites-da-nang'         => '16.034639, 108.255028', // bảng Tọa độ các dự án (Cung Hội nghị Ariyana) (23/12/2026)
			'azura-da-nang'                               => '16.071632, 108.229195', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'blooming-tower-da-nang'                      => '16.090570, 108.215544', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'capital-square-da-nang'                      => '16.070338, 108.229171', // Google Maps theo địa chỉ (23/12/2026)
			'capital-square-hudson-place-s4'              => '16.070338, 108.229171', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'capital-square-lat-4-5'                      => '16.070338, 108.229171', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'capital-square-mat-5-6'                      => '16.070338, 108.229171', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'capital-square-mat-7'                        => '16.070338, 108.229171', // Google Maps theo địa chỉ (23/12/2026)
			'capital-square-mat-8-9'                      => '16.070338, 108.229171', // Google Maps theo địa chỉ (23/12/2026)
			'capital-square-toa-2-1'                      => '16.070338, 108.229171', // Google Maps theo địa chỉ (23/12/2026)
			'capital-square-toa-2-2'                      => '16.070338, 108.229171', // Google Maps theo địa chỉ (23/12/2026)
			'capital-square-toa-2-3'                      => '16.070338, 108.229171', // Google Maps theo địa chỉ (23/12/2026)
			'capital-square-toa-2-4'                      => '16.070338, 108.229171', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'capital-square-toa-2-5'                      => '16.070338, 108.229171', // Google Maps theo địa chỉ (23/12/2026)
			'capital-square-toa-2-6'                      => '16.070338, 108.229171', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'capital-square-toa-2-7'                      => '16.070338, 108.229171', // Google Maps theo địa chỉ (23/12/2026)
			'capital-square-toa-c3'                       => '16.070338, 108.229171', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'casamia-balanca-hoi-an'                      => '15.881352, 108.375104', // tâm khu đất theo sơ đồ lô trên ảnh vệ tinh (23/12/2026)
			'da-nang-downtown'                            => '16.038705, 108.228653', // Google Maps: số 1 Phan Đăng Lưu (23/12/2026)
			'danang-landmark'                             => '16.057265, 108.223556', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'dat-nen-con-dau-hoa-xuan'                    => '16.017638, 108.224869', // tâm khu đất theo sơ đồ lô trên ảnh vệ tinh (23/12/2026)
			'dat-nen-dam-sen-sun-riverpolis'              => '16.000377, 108.251140', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'dat-nen-vo-chi-cong'                         => '15.993404, 108.236106', // tâm khu đất theo sơ đồ lô trên ảnh vệ tinh (23/12/2026)
			'euro-village-1'                              => '16.054389, 108.232495', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'four-seasons-the-nam-hai'                    => '15.928986, 108.317510', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'fours-tower-f2-thap-mai'                     => '16.009622, 108.242879', // Google Maps theo tên dự án (23/12/2026)
			'fpt-city-da-nang'                            => '15.977063, 108.262960', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'furama-villas-da-nang'                       => '16.039946, 108.251068', // Google Maps: Furama Resort (23/12/2026)
			'fusion-resort-villas-da-nang'                => '15.972489, 108.282393', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'fusion-suites-danang-beach'                  => '16.081160, 108.247030', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'futa-kim-an-da-nang'                         => '16.063380, 108.242860', // Google Maps theo tên dự án (23/12/2026)
			'futa-kim-phat-c5b-lien-chieu'                => '16.076036, 108.159031', // Google Maps theo địa chỉ (23/12/2026)
			'gaia-city-dien-ngoc'                         => '15.955411, 108.281555', // Google Maps theo địa chỉ (23/12/2026)
			'grand-marina-da-nang'                        => '16.108963, 108.133051', // Google Maps: Grand Marina, Nguyễn Tất Thành (23/12/2026)
			'hilton-bach-dang-da-nang'                    => '16.072667, 108.224286', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'hiyori-aqua-tower'                           => '16.103841, 108.256038', // Google Maps: góc Lê Đức Thọ – Ngô Cao Lãng (23/12/2026)
			'hiyori-garden-tower'                         => '16.061393, 108.235702', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'hoa-binh-green-da-nang'                      => '16.100418, 108.224488', // Google Maps theo địa chỉ (23/12/2026)
			'hyatt-regency-danang-residences'             => '16.013167, 108.264528', // bảng Tọa độ các dự án (bãi biển Hyatt Regency) (23/12/2026)
			'indochina-riverside-towers'                  => '16.069997, 108.224380', // Google Maps theo tên dự án (23/12/2026)
			'khu-do-thi-7b-dien-ngoc'                     => '15.954182, 108.274730', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'khu-do-thi-nam-viet-a'                       => '16.028776, 108.240080', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'khu-do-thi-so-3-dien-ngoc'                   => '15.961122, 108.257879', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'lakeside-palace'                             => '16.096024, 108.129751', // Google Maps theo địa chỉ (23/12/2026)
			'm-landmark-residences-da-nang'               => '16.072514, 108.224556', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'm-riverside-da-nang'                         => '16.059157, 108.222994', // Google Maps: số 6 đường 2/9 (23/12/2026)
			'mgm-hoi-an-resort-malibu'                    => '15.930224, 108.312546', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'mia-center-point-da-nang'                    => '16.070843, 108.154318', // Google Maps: số 61 Ngô Thì Nhậm (23/12/2026)
			'montgomerie-links-villas'                    => '15.962586, 108.285332', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'muong-thanh-luxury-da-nang-can-ho'           => '16.053719, 108.247334', // Google Maps theo tên dự án (23/12/2026)
			'nam-hoi-an-city'                             => '15.857809, 108.378132', // Google Maps theo địa chỉ (23/12/2026)
			'naman-residences'                            => '15.970917, 108.287056', // bảng Tọa độ các dự án (Naman Retreat) (23/12/2026)
			'newtown-diamond-da-nang'                     => '15.980355, 108.275844', // Google Maps theo tên dự án (23/12/2026)
			'newtown-the-diamond'                         => '15.980355, 108.275844', // Google Maps theo tên dự án (23/12/2026)
			'newtown-the-ruby'                            => '15.980355, 108.275844', // Google Maps theo tên dự án (23/12/2026)
			'newtown-the-sapphire'                        => '15.980355, 108.275844', // Google Maps theo tên dự án (23/12/2026)
			'nha-o-xa-hoi-bau-tram-lakeside'              => '16.098942, 108.128662', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'nha-o-xa-hoi-dai-dia-bao'                    => '16.092091, 108.228647', // Google Maps theo tên dự án (23/12/2026)
			'nha-o-xa-hoi-le-kim-lang-hoa-xuan'           => '15.995988, 108.195744', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'nobu-da-nang'                                => '16.063640, 108.245369', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'olalani-resort-condotel-da-nang'             => '16.029700, 108.255700', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'one-world-regency'                           => '15.958424, 108.274706', // Google Maps theo địa chỉ (23/12/2026)
			'peninsula-private-da-nang'                   => '16.035699, 108.228684', // Google Maps: giao lộ Vũ Duy Thanh – Doãn Khuê (23/12/2026)
			'pho-cho-dien-ngoc'                           => '15.952961, 108.258282', // Google Maps theo địa chỉ (23/12/2026)
			'premier-sky-residences-da-nang'              => '16.059933, 108.245191', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'premier-village-da-nang'                     => '16.042090, 108.250750', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'regal-complex-da-nang'                       => '15.987365, 108.263753', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			's-light-tower'                               => '16.024741, 108.234726', // Google Maps: giao lộ 29/3 – Nguyễn Đình Thi (23/12/2026)
			'sam-towers-da-nang'                          => '16.086594, 108.221353', // Google Maps theo địa chỉ (23/12/2026)
			'sentosa-riverside-dien-ngoc'                 => '15.953377, 108.287494', // Google Maps theo địa chỉ (23/12/2026)
			'shantira-beach-resort-hoi-an'                => '15.920437, 108.325999', // Google Maps theo tên dự án (23/12/2026)
			'shilla-monogram-quang-nam'                   => '15.962783, 108.288880', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'sun-cosmo-residence'                         => '16.050374, 108.226606', // Google Maps: Sun Cosmo Residence, Trần Thị Lý (23/12/2026)
			'sun-neo-city'                                => '16.018102, 108.229987', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'sun-riverpolis'                              => '16.000377, 108.251140', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'sunneva-island'                              => '16.015484, 108.245728', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'the-filmore-da-nang'                         => '16.055736, 108.223224', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'the-monarchy-da-nang'                        => '16.054841, 108.232979', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'the-ocean-estates-da-nang'                   => '15.979154, 108.278342', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'the-ocean-suites-da-nang'                    => '15.974046, 108.280370', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'the-ocean-villas-da-nang'                    => '15.974490, 108.280162', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'the-ori-garden'                              => '16.100433, 108.128985', // Google Maps theo địa chỉ (23/12/2026)
			'the-pearl-hoi-an-condotel'                   => '15.918691, 108.330298', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'the-poet-residence-da-nang'                  => '16.040630, 108.247367', // Google Maps theo địa chỉ (23/12/2026)
			'the-sang-residence-da-nang'                  => '16.037519, 108.248363', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'times-square-da-nang'                        => '16.069087, 108.244567', // Google Maps theo tên dự án (23/12/2026)
			'tms-luxury-hotel-da-nang-beach'              => '16.051152, 108.248286', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'to-hop-16-bach-dang-da-nang'                 => '16.077436, 108.222713', // Google Maps theo địa chỉ (23/12/2026)
			'tropical-palm-dien-ngoc'                     => '15.949018, 108.294929', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'vinh-an-hoa-city'                            => '15.449047, 108.632786', // Google Maps theo địa chỉ (23/12/2026)
			'vinhomes-hai-van-bay'                        => '16.163523, 108.139567', // Google Maps theo tên dự án (23/12/2026)
			'vinhomes-hai-van-bay-vinh-may'               => '16.145543, 108.133924', // Google Maps theo tên dự án (23/12/2026)
			'vinpearl-condotel-riverfront-da-nang'        => '16.070832, 108.229283', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'vinpearl-luxury-da-nang-villa'               => '16.007098, 108.266668', // Google Maps: số 7 Trường Sa (23/12/2026)
			'vinpearl-nam-hoi-an-villa'                   => '15.793786, 108.418549', // Google Maps theo tên dự án (23/12/2026)
			'vista-residence-da-nang'                     => '16.032898, 108.221959', // Google Maps: tên + địa chỉ khớp (23/12/2026)
			'wyndham-soleil-da-nang'                      => '16.071426, 108.244655', // Google Maps: tên + địa chỉ khớp (23/12/2026)
		);
		foreach ( $projects as &$p ) {
			$slug = $p['slug'] ?? '';
			if ( isset( $coords[ $slug ] ) && empty( $p['meta']['hh_p_map_coords'] ) ) {
				$p['meta']['hh_p_map_coords'] = $coords[ $slug ];
			}
		}
		unset( $p );
		return $projects;
	},
	40
);
