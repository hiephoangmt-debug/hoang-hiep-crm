<?php
/**
 * Rank Math cho trang dự án:
 * - Tự điền "Từ khóa chính" (tên dự án + "giá …" + "bảng giá …") cho dự án chưa có.
 * - Tự điền "Tiêu đề SEO": "{Tên}: Bảng giá, chính sách {tháng/năm cập nhật} | Hoàng Hiệp" (≤ 60 ký tự).
 * - Cho bộ chấm điểm của Rank Math đọc cả nội dung trong các tab Thông tin dự án
 *   (trên web các phần này đều hiển thị, nhưng Rank Math chỉ đọc ô soạn thảo chính).
 */

defined( 'ABSPATH' ) || exit;

/** Từ khóa chính của dự án: khớp đường dẫn (slug) để đạt tiêu chí "từ khóa trong URL". */
/**
 * Từ khoá / tiêu đề riêng cho dự án ưu tiên, theo truy vấn thật trên Google Search Console (11/2026).
 * Sun Saphia: trang dự án giữ "Sun Saphia Residence", "Sun Saphia Đà Nẵng"; bài /gia-sun-saphia-residence-bao-nhieu/ giữ "giá … bao nhiêu".
 */
function hh_rm_project_overrides() {
	return array(
		'sun-saphia-residence' => array(
			'kw'     => 'Sun Saphia Residence,Sun Saphia Đà Nẵng,bảng giá Sun Saphia Residence,Sun Sapphire Residence',
			'kw_old' => array( 'Sun Saphia Residence,Sun Saphia Đà Nẵng,bảng giá Sun Saphia Residence' ),
			'title' => 'Sun Saphia Residence Đà Nẵng: Giá, mặt bằng %s',
			'lead'  => 'Sun Saphia Residence Đà Nẵng – căn hộ mặt biển đầu tiên của Sun Group tại Đà Nẵng: tòa 30 tầng (114 m) giao lộ Võ Nguyên Giáp – Trường Sa, 782 căn Studio, 1BR+, 2BR, trần 3,5 m. Giá tham khảo, mặt bằng, chính sách cập nhật.',
		),
		// GSC 21/12/2026: 83 lượt hiển thị/tuần, 0 click, vị trí ~12 ("bán căn hộ the monarchy"). Dự án đã bàn giao – bỏ "bảng giá, chính sách" (anh Hiệp duyệt "đăng" 21/12).
		'the-monarchy-da-nang' => array(
			'kw'    => 'The Monarchy Đà Nẵng,The Monarchy,bán căn hộ The Monarchy',
			// GSC 28/12/2026: khách gõ "chung cư monarchy" – thêm "chung cư" (anh Hiệp duyệt "đăng" 28/12).
			'title' => 'Chung cư The Monarchy Đà Nẵng: 781 căn cạnh cầu Rồng',
			'lead'  => 'Chung cư The Monarchy Đà Nẵng: 781 căn, 2 block trên Trần Hưng Đạo cạnh cầu Rồng, sông Hàn. Pháp lý, giá căn mua bán, cho thuê cập nhật.',
		),
		// GSC 28/12/2026: "khu đô thị nam việt á" – trang chủ đầu tư đứng vị trí ~12, trang dự án ~73. Đưa đủ cụm từ lên đầu (anh Hiệp duyệt "đăng" 28/12).
		'khu-do-thi-nam-viet-a' => array(
			'kw'    => 'Khu đô thị Nam Việt Á,khu đô thị Nam Việt Á Đà Nẵng,Nam Việt Á Ngũ Hành Sơn', // "giá đất Nam Việt Á 2026" để cho bài giá đất.
			'title' => 'Khu đô thị Nam Việt Á Đà Nẵng: giá đất 2026, sổ đỏ',
		),
		// GSC 21/12/2026: đứng số 1 với "ariyana đà nẵng" nhưng 0 click; condotel mở bán 2016 – 2017, không còn "bảng giá 12/2026".
		'ariyana-beach-resort-suites-da-nang' => array(
			'kw'    => 'Ariyana Beach Resort & Suites Đà Nẵng,Ariyana Đà Nẵng,condotel Ariyana',
			'title' => 'Ariyana Beach Resort & Suites Đà Nẵng: condotel biển Mỹ Khê',
			'lead'  => 'Ariyana Beach Resort & Suites Đà Nẵng: condotel Sovico ven biển Mỹ Khê, mở bán 2016 – 2017, cam kết lợi nhuận 10%/năm. Xem quy mô, pháp lý, cách mua lại.',
		),
		'nobu-da-nang' => array(
			'kw'     => 'Nobu Residences Đà Nẵng,Nobu Đà Nẵng,bảng giá Nobu Residences Đà Nẵng',
			'kw_old' => array( 'Nobu Residences Đà Nẵng,Nobu Đà Nẵng,giá Nobu Residences Đà Nẵng' ),
			'title' => 'Nobu Residences Đà Nẵng: Giá bán, tiến độ %s',
		),
		// GSC 30/11/2026: người tìm gõ "sun cora tower đà nẵng", "sun cora tower" (vị trí ~15) – thêm "Sun" vào tiêu đề, từ khoá.
		'cora-tower' => array(
			'kw'     => 'Cora Tower Đà Nẵng,Sun Cora Tower,Cora Tower,bảng giá Cora Tower',
			'kw_old' => array( 'Cora Tower Đà Nẵng,Cora Tower,giá Cora Tower', 'Cora Tower Đà Nẵng,Cora Tower,bảng giá Cora Tower' ),
			'title' => 'Căn hộ Sun Cora Tower Đà Nẵng: Giá từ 2,42 tỷ, CSBH %s', // GSC 14/12: "căn hộ cora đà nẵng".
		),
		'the-legend-da-nang' => array(
			// GSC 14/12/2026: 66 lượt hiển thị/2 tuần, 0 click; "the legend đà nẵng giá" vị trí 4,5, "giá bán the legend đà nẵng" ~25 → thêm "giá bán".
			'kw'     => 'The Legend Đà Nẵng,The Legend City Đà Nẵng,giá bán The Legend Đà Nẵng,bảng giá The Legend Đà Nẵng',
			'kw_old' => array( 'The Legend Đà Nẵng,The Legend City Đà Nẵng,bảng giá The Legend Đà Nẵng', 'The Legend Đà Nẵng,The Legend City Đà Nẵng,giá The Legend Đà Nẵng', 'The Legend Đà Nẵng,The Legend Sun Group,giá The Legend Đà Nẵng' ),
			'title' => 'The Legend Đà Nẵng (Legend City): Giá bán, CSBH %s',
		),
		'futa-kim-phat-c5b-lien-chieu' => array(
			'kw'    => 'FUTA Kim Phát,C5B Liên Chiểu,FUTA Kim Phát C5B Liên Chiểu,nhà phố Hòa Khánh',
			'title' => 'FUTA Kim Phát C5B Liên Chiểu: 171 nhà phố, shophouse',
		),
		// 16/12/2026 (anh Hiệp duyệt "đăng" cùng data-times-square-12-2026.php): trang không có bảng giá – tiêu đề theo thực tế đã bàn giao.
		'times-square-da-nang' => array(
			'kw'    => 'Times Square Đà Nẵng,FUTA Residence,căn hộ Times Square Đà Nẵng',
			'title' => 'Times Square Đà Nẵng: 575 căn hộ biển Mỹ Khê đã bàn giao',
		),
		'capital-square-da-nang' => array(
			'kw'    => 'Capital Square Đà Nẵng,Capital Square,bảng giá Capital Square',
			'title' => 'Capital Square Đà Nẵng: Bảng giá, chính sách %s',
		),
		// GSC 11/2026: người tìm gõ "capital square 3", "c3 capital" (vị trí 8 – 15) – tiêu đề cũ chỉ có "Capital Square" (trùng trang dự án mẹ).
		'capital-square-toa-c3' => array(
			'kw'    => 'Tòa C3 Capital Square,Capital Square 3,C3 Capital Square,bảng giá tòa C3 Capital Square',
			'title' => 'Tòa C3 Capital Square 3 Đà Nẵng: Giá, chính sách %s',
		),
		// GSC 30/11/2026: "hudson place" vị trí ~10, 0 lượt bấm – tiêu đề cũ thiếu "Capital Square", "Đà Nẵng".
		'capital-square-hudson-place-s4' => array(
			'kw'    => 'Hudson Place S4,Hudson Place Đà Nẵng,bảng giá Hudson Place S4',
			'title' => 'Hudson Place S4 Capital Square Đà Nẵng: Giá, CSBH %s',
		),
		// GSC 11/2026: "peninsula private", "peninsula private đà nẵng" vị trí ~34 – thêm giá từ vào tiêu đề để tăng tỉ lệ bấm.
		'peninsula-private-da-nang' => array(
			'kw'    => 'Peninsula Private Đà Nẵng,Peninsula Private,bảng giá Peninsula Private',
			'title' => 'Peninsula Private Đà Nẵng: Giá từ 2,42 tỷ, CSBH %s',
		),
		'the-poet-residence-da-nang' => array(
			'kw'    => 'The Poet Residence Đà Nẵng,The Poet Residence,giá The Poet Residence',
			'title' => 'The Poet Residence Đà Nẵng: Giá từ 4,94 tỷ (%s)',
		),
		'casamia-balanca-hoi-an' => array(
			'kw'    => 'Casamia Balanca Hội An,Casamia Balanca,giá biệt thự Casamia Balanca',
			'title' => 'Casamia Balanca Hội An: Giá biệt thự, chính sách %s',
		),
		'symphony-5-sun-symphony-residence' => array(
			'kw'     => 'Sun Symphony 5,Symphony 5 Đà Nẵng,bảng giá Sun Symphony 5,Sun Symphony Residence 5',
			'kw_old' => array( 'Symphony 5 Đà Nẵng,Symphony 5 Sun Symphony Residence,giá Symphony 5', 'Sun Symphony 5,Symphony 5 Đà Nẵng,giá Sun Symphony 5,Sun Symphony Residence 5' ),
			'title'  => 'Sun Symphony 5 Đà Nẵng: Bảng giá, chính sách %s',
			// Khách gõ "sun symphony 5" – trang cũ chưa có cụm này liền mạch ở H1, câu mở đầu, mô tả (30/11/2026).
			'h1'     => 'Sun Symphony 5 Đà Nẵng',
			'lead'   => 'Sun Symphony 5 (Symphony 5 – Sun Symphony Residence) là tháp 31 tầng, 1.228 căn hộ nghỉ dưỡng bên sông Hàn Đà Nẵng, mảnh ghép cuối của tổ hợp Sun Symphony Residence, dự kiến bàn giao 2028.',
		),
		'futa-kim-an-da-nang' => array(
			'kw' => 'FUTA Kim An,FUTA Kim An Đà Nẵng,H&A Residence,căn hộ Võ Văn Kiệt',
			'h1' => 'FUTA Kim An Đà Nẵng',
		),
		// GSC 14/12/2026: khách gõ "sun fours", "căn hộ fours tower đà nẵng" (vị trí ~48) – trang chưa có tiêu đề riêng.
		'fours-tower' => array(
			'kw'     => 'FourS Tower Đà Nẵng,Sun FourS Tower,FourS Tower,giá FourS Tower',
			'kw_old' => array( 'FourS Tower,FourS Tower Đà Nẵng,Four S Tower,giá FourS Tower' ),
			// Tiêu đề FourS đặt trong data-tra-loi-nhanh-11-2026.php (có giá từ 1,98 tỷ).
		),
		'spana-tower' => array(
			'kw'    => 'Spana Tower,Spana Tower Hòa Xuân,Spana Tower Đà Nẵng,Sun Spana Tower',
			'title' => 'Spana Tower Hòa Xuân Đà Nẵng: Bảng giá, chính sách %s',
		),
		// 24/12/2026: trang con penthouse – tách từ khoá khỏi bài /penthouse-spana-tower/ (anh Hiệp duyệt "đăng").
		'penthouse-spana-tower' => array(
			'kw'    => 'penthouse duplex Spana Tower,Spana Tower tầng 22,layout penthouse Spana',
			'title' => 'Penthouse duplex Spana Tower: 52 căn trần 7 m tầng 22',
		),
		'penthouse-cora-tower' => array(
			'kw'    => 'penthouse Cora Tower,Cora Tower tầng 25,duplex Cora Tower',
			'title' => 'Penthouse Cora Tower: 48 căn tầng 25, layout tầng lửng',
		),
		'penthouse-danang-landmark' => array(
			'kw'    => 'penthouse Danang Landmark,duplex Danang Landmark,Danang Landmark tầng 31',
			'title' => 'Penthouse Danang Landmark: 5 căn, duplex 390 m²',
		),
		'penthouse-s-light-tower' => array(
			'kw'    => 'penthouse S-Light Tower,S-Light Tower tầng 22,penthouse view sông Hàn',
			'title' => 'Penthouse S-Light Tower: 32 căn tầng 22 view 3 sông',
		),
		's-light-tower' => array(
			'kw'    => 'S-Light Tower Đà Nẵng,S-Light Tower,S Light Tower Đà Nẵng,giá S-Light Tower',
			'title' => 'S-Light Tower Đà Nẵng: Bảng giá, chính sách %s',
		),
	);
}

function hh_rm_project_keywords( $post ) {
	$ov = hh_rm_project_overrides()[ $post->post_name ] ?? null;
	if ( $ov ) {
		return $ov['kw'];
	}
	return hh_rm_project_keywords_auto( $post );
}

/** Từ khoá web tự tính (khi dự án không có từ khoá riêng). */
function hh_rm_project_keywords_auto( $post ) {
	$name = trim( preg_replace( '/\s*\([^)]*\)/u', '', html_entity_decode( $post->post_title, ENT_QUOTES, 'UTF-8' ) ) );
	$slug = '-' . $post->post_name . '-';
	$main = '';
	// Cụm từ liền nhau dài nhất trong tên dự án nằm trọn trong đường dẫn (VD "Capital Square", "FourS Tower").
	foreach ( preg_split( '/\s+[–—-]\s+/u', $name ) as $seg ) {
		$w = preg_split( '/\s+/u', trim( $seg ) );
		$n = count( $w );
		for ( $i = 0; $i < $n; $i++ ) {
			for ( $j = $n; $j > $i; $j-- ) {
				$cand = implode( ' ', array_slice( $w, $i, $j - $i ) );
				if ( preg_match( '/^[&+]|[&+]$|^(đà nẵng|da nang|danang|hội an|hoi an|quảng nam|sơn trà)$/iu', $cand ) ) {
					continue; // Bỏ cụm cụt ("Resort &") hoặc chỉ là tên địa phương.
				}
				if ( mb_strlen( $cand ) > mb_strlen( $main ) && mb_strlen( $cand ) >= 4 && false !== strpos( $slug, '-' . sanitize_title( $cand ) . '-' ) ) {
					$main = $cand;
				}
			}
		}
	}
	$main = $main && preg_match( '/^[\p{Lu}\d]/u', $main ) ? $main : $name;
	// Tòa / phân khu con trùng từ khoá với dự án mẹ (VD Capital Square – Tòa 2.1): dùng tên đầy đủ để mỗi trang 1 từ khoá.
	if ( false !== strpos( $name, ' – ' ) && hh_rm_main_shared( $main, $post ) ) {
		$main = trim( preg_replace( '/\s+(Đà Nẵng|Da Nang|Danang)(?=\s|$)/u', '', str_replace( ' – ', ' ', $name ) ) );
	}
	$short = preg_match( '/\bNam\s+Hội An$/u', $main ) ? $main : ( trim( preg_replace( '/\s+(Đà Nẵng|Da Nang|Danang|Hội An|Hoi An|Quảng Nam)$/iu', '', $main ) ) ?: $main );
	return implode( ',', array_unique( array( $main, 'giá ' . $short, 'bảng giá ' . $short ) ) );
}

/** Từ khoá chính (cách tính gốc) đang dùng chung với dự án khác có đường dẫn ngắn hơn (dự án mẹ). */
function hh_rm_main_shared( $main, $post ) {
	static $map = null;
	if ( null === $map ) {
		$map = array();
		foreach ( get_posts( array( 'post_type' => 'du-an', 'post_status' => array( 'publish', 'future', 'draft', 'pending' ), 'posts_per_page' => -1 ) ) as $p ) {
			$k           = mb_strtolower( explode( ',', hh_rm_project_keywords_legacy( $p ) )[0] );
			$map[ $k ][] = $p->post_name;
		}
	}
	$list = $map[ mb_strtolower( $main ) ] ?? array();
	if ( count( $list ) < 2 ) {
		return false;
	}
	usort( $list, static fn( $a, $b ) => strlen( $a ) - strlen( $b ) );
	return $list[0] !== $post->post_name; // Dự án mẹ (đường dẫn ngắn nhất) giữ từ khoá gốc.
}

/** Cách tính từ khoá cũ (≤ 2.17) – chỉ để nhận ra từ khoá web tự điền trước đây và thay bằng bản mới. */
function hh_rm_project_keywords_legacy( $post ) {
	$name = trim( preg_replace( '/\s*\([^)]*\)/u', '', html_entity_decode( $post->post_title, ENT_QUOTES, 'UTF-8' ) ) );
	$slug = '-' . $post->post_name . '-';
	$main = '';
	// Cụm từ liền nhau dài nhất trong tên dự án nằm trọn trong đường dẫn (VD "Capital Square", "FourS Tower").
	foreach ( preg_split( '/\s+[–—-]\s+/u', $name ) as $seg ) {
		$w = preg_split( '/\s+/u', trim( $seg ) );
		$n = count( $w );
		for ( $i = 0; $i < $n; $i++ ) {
			for ( $j = $n; $j > $i; $j-- ) {
				$cand = implode( ' ', array_slice( $w, $i, $j - $i ) );
				if ( preg_match( '/^[&+]|[&+]$|^(đà nẵng|da nang|danang|hội an|hoi an|quảng nam|sơn trà)$/iu', $cand ) ) {
					continue; // Bỏ cụm cụt ("Resort &") hoặc chỉ là tên địa phương.
				}
				if ( mb_strlen( $cand ) > mb_strlen( $main ) && mb_strlen( $cand ) >= 4 && false !== strpos( $slug, '-' . sanitize_title( $cand ) . '-' ) ) {
					$main = $cand;
				}
			}
		}
	}
	$main  = $main && preg_match( '/^[\p{Lu}\d]/u', $main ) ? $main : $name;
	$short = trim( preg_replace( '/\s+(Đà Nẵng|Da Nang|Danang|Hội An|Hoi An|Quảng Nam)$/iu', '', $main ) ) ?: $main;
	return implode( ',', array_unique( array( $main, 'giá ' . $short, 'bảng giá ' . $short ) ) );
}

/**
 * Tiêu đề SEO trang dự án: "{Tên}: Bảng giá, chính sách {tháng}/{năm} | Hoàng Hiệp" (≤ 60 ký tự, tự rút gọn).
 * Tháng/năm = lần cập nhật dữ liệu dự án gần nhất (không phải ngày hôm nay).
 */
function hh_rm_project_title( $post ) {
	$kw   = explode( ',', hh_rm_project_keywords( $post ) );
	$name = '';
	foreach ( $kw as $k ) {
		if ( 0 === strpos( $k, 'bảng giá ' ) ) {
			$name = trim( substr( $k, strlen( 'bảng giá ' ) ) );
		}
	}
	$name  = $name ?: trim( preg_replace( '/\s*\([^)]*\)/u', '', html_entity_decode( $post->post_title, ENT_QUOTES, 'UTF-8' ) ) );
	$when  = wp_date( 'm/Y', max( (int) get_post_modified_time( 'U', true, $post ), (int) get_post_meta( $post->ID, '_hh_data_touched', true ) ) );
	$ov    = hh_rm_project_overrides()[ $post->post_name ] ?? null;
	if ( $ov && ! empty( $ov['title'] ) ) {
		return sprintf( $ov['title'], $when );
	}
	$brand = function_exists( 'hoanghiep_opt' ) && hoanghiep_opt( 'hh_person_name' ) ? hoanghiep_opt( 'hh_person_name' ) : 'Hoàng Hiệp';
	// Đất nền đã bàn giao (chỉ còn chuyển nhượng): người tìm quan tâm giá đất và sổ đỏ, không phải chính sách bán hàng.
	if ( has_term( 'dat-nen', 'loai-du-an', $post ) && function_exists( 'hh_project_is_resale' ) && hh_project_is_resale( $post->ID ) ) {
		foreach ( array( $name . ': Giá đất, pháp lý ' . $when . ' | ' . $brand, $name . ': Giá đất, pháp lý ' . $when, $name . ': Giá đất ' . $when ) as $title ) {
			if ( mb_strlen( $title ) <= 60 ) {
				return $title;
			}
		}
	}
	// Nhà phố – shophouse đã bàn giao: người tìm hỏi giá chuyển nhượng.
	if ( has_term( 'shophouse', 'loai-du-an', $post ) && function_exists( 'hh_project_is_resale' ) && hh_project_is_resale( $post->ID ) ) {
		foreach ( array( $name . ': Giá chuyển nhượng ' . $when . ' | ' . $brand, $name . ': Giá chuyển nhượng ' . $when ) as $title ) {
			if ( mb_strlen( $title ) <= 60 ) {
				return $title;
			}
		}
	}
	foreach ( array(
		$name . ': Bảng giá, chính sách ' . $when . ' | ' . $brand,
		$name . ': Bảng giá, chính sách ' . $when,
		$name . ': Bảng giá ' . $when . ' | ' . $brand,
		$name . ': Bảng giá ' . $when,
	) as $title ) {
		if ( mb_strlen( $title ) <= 60 ) {
			return $title;
		}
	}
	return rtrim( mb_substr( $name, 0, 60 - mb_strlen( ': Bảng giá ' . $when ) - 1 ) ) . '…: Bảng giá ' . $when;
}

/** Ghi tiêu đề SEO dự án khi đang trống hoặc vẫn là bản web tự tạo lần trước (anh sửa tay thì giữ nguyên). */
function hh_rm_sync_project_title( $post ) {
	$cur  = (string) get_post_meta( $post->ID, 'rank_math_title', true );
	$auto = (string) get_post_meta( $post->ID, '_hh_rm_auto_title', true );
	if ( '' !== $cur && $cur !== $auto ) {
		return;
	}
	$new = hh_rm_project_title( $post );
	if ( $new !== $cur ) {
		update_post_meta( $post->ID, 'rank_math_title', $new );
	}
	update_post_meta( $post->ID, '_hh_rm_auto_title', $new );
}

/** Điền từ khóa cho dự án đang trống (chạy một lần mỗi phiên bản plugin, và khi lưu dự án). */
add_action( 'admin_init', 'hh_rm_fill_keywords' );
// Sau mỗi lần tự cập nhật: áp tiêu đề / từ khoá mới ngay (không chờ anh vào trang quản trị), xoá đệm đúng trang đổi.
add_action( 'hh_su_after', static fn() => hh_rm_fill_keywords( true ), 20 );
// Lần tự cập nhật chạy bằng code cũ nên có thể bỏ lỡ tiêu đề mới: lượt tải trang đầu tiên của phiên bản mới cũng đồng bộ (mỗi phiên bản một lần).
add_action(
	'init',
	static function () {
		if ( get_option( 'hh_rm_kw_done' ) !== HH_CRM_VERSION && ! wp_doing_ajax() ) {
			hh_rm_fill_keywords( true );
		}
	},
	99
);
function hh_rm_fill_keywords( $force = false ) {
	if ( get_option( 'hh_rm_kw_done' ) === HH_CRM_VERSION || ( ! $force && ! current_user_can( 'edit_posts' ) ) ) {
		return;
	}
	$changed = array();
	$ids = get_posts(
		array(
			'post_type'      => 'du-an',
			'post_status'    => array( 'publish', 'future', 'draft', 'pending' ),
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);
	// Dự án đã cập nhật giá / giỏ hàng / tài liệu trong 11/2026 (trước khi web tự ghi mốc cập nhật).
	if ( ! get_option( 'hh_data_touched_seed_1126' ) ) {
		foreach ( array( 'cora-tower', 'the-legend-da-nang', 'symphony-5-sun-symphony-residence', 'fours-tower', 'fours-tower-f1-thap-tung', 'fours-tower-f2-thap-mai', 'fours-tower-f5-thap-cuc', 'sun-riverpolis', 'peninsula-private-da-nang', 'grand-marina-da-nang', 'mia-center-point-da-nang', 'sun-saphia-residence' ) as $slug ) {
			$p_ = get_page_by_path( $slug, OBJECT, 'du-an' );
			if ( $p_ && (int) get_post_meta( $p_->ID, '_hh_data_touched', true ) < strtotime( '2026-11-09' ) ) {
				update_post_meta( $p_->ID, '_hh_data_touched', strtotime( '2026-11-09 12:00:00' ) );
			}
		}
		update_option( 'hh_data_touched_seed_1126', 1, false );
	}
	foreach ( $ids as $id ) {
		$cur = (string) get_post_meta( $id, 'rank_math_focus_keyword', true );
		// Trống, hoặc vẫn là từ khoá web tự điền theo cách cũ (anh chưa sửa tay) → điền bản mới.
		$p_ = get_post( $id );
		$ov = hh_rm_project_overrides()[ $p_->post_name ] ?? null;
		if ( $ov && $cur !== $ov['kw'] && ( '' === $cur || $cur === hh_rm_project_keywords_legacy( $p_ ) || $cur === hh_rm_project_keywords_auto( $p_ ) || in_array( $cur, (array) ( $ov['kw_old'] ?? array() ), true ) || 0 === strpos( $cur, 'Sun Saphia Residence,giá ' ) ) ) {
			$cur = ''; // Dự án có từ khoá riêng: thay bản web tự điền trước đây.
		}
		if ( '' === $cur || $cur === hh_rm_project_keywords_legacy( get_post( $id ) ) ) {
			update_post_meta( $id, 'rank_math_focus_keyword', hh_rm_project_keywords( get_post( $id ) ) );
		}
		$before = (string) get_post_meta( $id, 'rank_math_title', true );
		hh_rm_sync_project_title( get_post( $id ) );
		if ( (string) get_post_meta( $id, 'rank_math_title', true ) !== $before ) {
			$changed[] = $id;
		}
	}
	update_option( 'hh_rm_kw_done', HH_CRM_VERSION, false );
	if ( $changed && function_exists( 'hh_cache_purge_ids' ) ) {
		hh_cache_purge_ids( $changed, 'tiêu đề SEO' );
	}
}

add_action(
	'save_post_du-an',
	static function ( $post_id, $post ) {
		if ( wp_is_post_revision( $post_id ) || 'auto-draft' === $post->post_status || '' === trim( $post->post_title ) ) {
			return;
		}
		if ( '' === (string) get_post_meta( $post_id, 'rank_math_focus_keyword', true ) && empty( $_POST['rank_math_focus_keyword'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			update_post_meta( $post_id, 'rank_math_focus_keyword', hh_rm_project_keywords( $post ) );
		}
		if ( empty( $_POST['rank_math_title'] ) || (string) get_post_meta( $post_id, '_hh_rm_auto_title', true ) === wp_unslash( $_POST['rank_math_title'] ) ) { // phpcs:ignore
			hh_rm_sync_project_title( get_post( $post_id ) );
		}
	},
	30,
	2
);

/** Nội dung các tab Thông tin dự án dạng HTML, để Rank Math tính độ dài, mật độ từ khóa, tiêu đề phụ. */
function hh_rm_project_text( $post_id ) {
	$html = '';
	foreach ( hh_project_schema() as $group ) {
		$parts = array();
		foreach ( $group['fields'] as $key => $f ) {
			$type = $f['type'] ?? 'text';
			if ( ! in_array( $type, array( 'text', 'textarea', 'lines', 'table' ), true ) ) {
				continue;
			}
			$v = trim( (string) get_post_meta( $post_id, $key, true ) );
			if ( '' === $v || preg_match( '#^https?://#', $v ) ) {
				continue;
			}
			$parts[] = '<p>' . esc_html( $f['label'] ) . ': ' . nl2br( esc_html( str_replace( ' | ', ', ', $v ) ) ) . '</p>';
		}
		if ( $parts ) {
			$html .= '<h2>' . esc_html( $group['title'] ) . ' ' . esc_html( get_the_title( $post_id ) ) . '</h2>' . implode( '', $parts );
		}
	}
	return $html;
}

add_action( 'admin_enqueue_scripts', 'hh_rm_enqueue' );
function hh_rm_enqueue( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) || 'du-an' !== get_post_type() || ! defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}
	wp_enqueue_script( 'hh-rankmath', HH_CRM_URL . 'rankmath.js', array( 'wp-hooks' ), HH_CRM_VERSION, true );
	wp_localize_script( 'hh-rankmath', 'hhRankMath', array( 'content' => hh_rm_project_text( get_the_ID() ) . ( function_exists( 'hh_project_sources_html' ) ? hh_project_sources_html( get_the_ID() ) : '' ) ) );
}

/** Giao diện Hoàng Hiệp tự tạo mục lục bài viết → báo cho Rank Math để không chấm lỗi "không dùng Table of Contents plugin". */
add_filter(
	'rank_math/researches/toc_plugins',
	static function ( $plugins ) {
		$plugins['hoang-hiep-crm/hoang-hiep-crm.php'] = 'Mục lục Hoàng Hiệp';
		return $plugins;
	}
);

/** Bỏ mục chấm "Sử dụng Content AI" (dịch vụ trả phí của Rank Math, không phải yếu tố xếp hạng Google). */
add_filter(
	'rank_math/researches/tests',
	static function ( $tests ) {
		unset( $tests['hasContentAI'] );
		return $tests;
	},
	20
);

/*
 * Sitemap: bật trang Dự án (du-an) và Nhà đất (bat-dong-san) trong sitemap Rank Math.
 * Hai loại bài này do plugin đăng ký nên Rank Math để mặc định "không đưa vào sitemap" – Google khó tìm thấy.
 */
add_filter(
	'rank_math/sitemap/exclude_post_type',
	static fn( $exclude, $type ) => in_array( $type, array( 'du-an', 'bat-dong-san' ), true ) ? false : $exclude,
	10,
	2
);
add_action(
	'init',
	static function () {
		if ( '2' === get_option( 'hh_rm_sitemap_pt' ) || ! defined( 'RANK_MATH_VERSION' ) ) {
			return;
		}
		$opt = get_option( 'rank-math-options-sitemap' );
		if ( is_array( $opt ) ) {
			foreach ( array( 'du-an', 'bat-dong-san' ) as $type ) {
				$opt[ 'pt_' . $type . '_sitemap' ] = 'on';
			}
			update_option( 'rank-math-options-sitemap', $opt );
			if ( class_exists( '\RankMath\Sitemap\Cache' ) && method_exists( '\RankMath\Sitemap\Cache', 'invalidate_storage' ) ) {
				\RankMath\Sitemap\Cache::invalidate_storage();
			}
		}
		update_option( 'hh_rm_sitemap_pt', '2', false );
	},
	30
);

// Mô tả tìm kiếm riêng cho dự án có 'lead' (chứa đúng cụm từ khoá chính) – chỉ trang tiếng Việt, không đè mô tả anh sửa tay trong Rank Math.
add_filter(
	'rank_math/frontend/description',
	static function ( $d ) {
		if ( ! is_singular( 'du-an' ) ) {
			return $d;
		}
		$p  = get_queried_object();
		$ov = hh_rm_project_overrides()[ $p->post_name ?? '' ] ?? array();
		if ( empty( $ov['lead'] ) || '' !== trim( (string) get_post_meta( $p->ID, 'rank_math_description', true ) ) ) {
			return $d;
		}
		$l = $ov['lead'];
		return mb_strlen( $l ) > 160 ? mb_substr( $l, 0, mb_strrpos( mb_substr( $l, 0, 157 ), ' ' ) ) . '…' : $l;
	},
	100
);
