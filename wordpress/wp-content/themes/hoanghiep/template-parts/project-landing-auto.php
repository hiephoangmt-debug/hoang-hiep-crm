<?php
/**
 * Trang dự án kiểu landing tự động – cùng bố cục, cùng CSS với trang The Poet (assets/css/landing-mau.css),
 * nội dung lấy từ dữ liệu dự án. Mục nào chưa có dữ liệu thì không hiện.
 * Tắt cho một dự án: Dự án → sửa → "Giao diện trang" = "Chuẩn của web" hoặc "Cũ".
 */

defined( 'ABSPATH' ) || exit;

$id     = get_the_ID();
$title  = get_the_title();
$m      = static fn( $k ) => trim( (string) hh_meta( $k, $id ) );
$e      = static fn( $s ) => esc_html( (string) $s );
$url    = static fn( $img, $size = 'large' ) => (string) wp_get_attachment_image_url( $img, $size );
$alt    = static function ( $img ) use ( $title ) {
	$a = trim( (string) get_post_meta( $img, '_wp_attachment_image_alt', true ) );
	return '' !== $a ? $a : ( trim( (string) get_the_title( $img ) ) ?: $title );
};
$cap    = static function ( $img ) use ( $alt ) {
	$c = trim( (string) wp_get_attachment_caption( $img ) );
	$t = trim( (string) get_the_title( $img ) );
	if ( '' !== $c ) {
		return $c;
	}
	return ( '' !== $t && ! preg_match( '/^[\w\-]+$/u', $t ) ) ? $t : $alt( $img );
};
// Đoạn đầu của một ô (trước dấu ; hoặc ( ), gọn cho thẻ thông tin.
$short  = static function ( $s, $max = 70 ) {
	$s = trim( (string) $s );
	if ( mb_strlen( $s ) > $max ) {
		$s = trim( preg_split( '/\s*[;(]\s*|\.\s/u', $s )[0] );
	}
	return mb_strlen( $s ) > $max + 20 ? mb_substr( $s, 0, $max ) . '…' : $s;
};
$card   = static function ( $img, $label = '', $big = false ) use ( $url, $alt, $e ) {
	$full = $url( $img, 'full' );
	if ( ! $full ) {
		return '';
	}
	return sprintf(
		'<a class="card-img" href="%s"><img src="%s" alt="%s" loading="lazy" decoding="async">%s</a>',
		esc_url( $full ),
		esc_url( $url( $img, $big ? 'large' : 'medium_large' ) ?: $full ),
		esc_attr( $alt( $img ) ),
		'' !== $label ? '<span>' . $e( $label ) . '</span>' : ''
	);
};
$phone  = '0904 567 009';
$zalo   = 'https://zalo.me/0904567009';
$resale = function_exists( 'hh_project_is_resale' ) && hh_project_is_resale( $id );
// Nhà ở xã hội: Hoàng Hiệp không phân phối – trang chỉ để tham khảo, không nút liên hệ, không form (anh Hiệp 24/12/2026).
$info_only = has_term( 'nha-o-xa-hoi', 'loai-du-an', $id ) || 0 === strpos( (string) get_post_field( 'post_name', $id ), 'nha-o-xa-hoi' );
$status = hh_option_label( hh_project_schema(), 'hh_p_status', $m( 'hh_p_status' ) );
// Dự án đã / đang bàn giao: thêm khu Thuê · Mua bán (khách cần thuê, cần mua lại; chủ nhà gửi thuê, gửi bán) – anh Hiệp 28/11/2026.
$handed = ! $info_only && ( $resale || in_array( (string) $m( 'hh_p_status' ), array( 'dang-ban-giao', 'da-ban-giao' ), true ) );

// Tên: phần cuối in nghiêng vàng như mẫu ("The Poet <em>Residence</em>").
$name_html = static function ( $t ) use ( $e ) {
	if ( preg_match( '/^(.+?)\s+(Đà Nẵng|Quảng Nam|Hội An)$/u', $t, $x ) ) {
		return $e( $x[1] ) . ' <em>' . $e( $x[2] ) . '</em>';
	}
	$w = preg_split( '/\s+/u', $t );
	if ( count( $w ) < 2 ) {
		return $e( $t );
	}
	$last = array_pop( $w );
	return $e( implode( ' ', $w ) ) . ' <em>' . $e( $last ) . '</em>';
};
$short_name = trim( preg_replace( '/\s+(Đà Nẵng|Quảng Nam|Hội An)$/u', '', preg_replace( '/\s*\([^)]*\)/u', '', $title ) ) );

// Ảnh.
$hero      = (int) get_post_thumbnail_id();
$gallery   = hh_ids( 'hh_p_gallery' );
$img_text  = static fn( $img ) => get_the_title( $img ) . ' ' . get_post_meta( $img, '_wp_attachment_image_alt', true );
$interior  = array_values( array_filter( $gallery, static fn( $img ) => (bool) preg_match( '/căn (hộ )?mẫu|nội thất|sample|showroom|(phòng khách|phòng ngủ|phòng bếp|phòng vệ sinh|phòng tắm|logia)[^|]{0,30}bàn giao/iu', $img_text( $img ) ) ) );
// Ảnh phối cảnh tiêu chuẩn bàn giao (VD Peninsula Private 20/11/2026): đặt tên khu là "Nội thất bàn giao".
if ( 1 === count( $interior ) ) {
	$interior = array(); // Chỉ 1 ảnh căn mẫu: để trong Thư viện ảnh, không dựng riêng một khu lệch nửa trang.
}
$int_bg    = $interior && count( array_filter( $interior, static fn( $img ) => (bool) preg_match( '/bàn giao/iu', $img_text( $img ) ) ) ) * 2 >= count( $interior );
$gallery   = array_values( array_diff( $gallery, $interior, array( $hero ) ) );
$floors    = hh_ids( 'hh_p_floorplans' );
$amen_plan = array_values( array_filter( $floors, static fn( $img ) => (bool) preg_match( '/tiện ích/iu', get_the_title( $img ) ) ) );
$floors    = array_values( array_diff( $floors, $amen_plan ) );
$amen_img  = hh_ids( 'hh_p_amenities_img' );
$master    = hh_ids( 'hh_p_masterplan_img' );
$layouts   = hh_ids( 'hh_p_unit_layouts' );
$progress  = array_reverse( hh_ids( 'hh_p_progress_gallery' ) ); // Ảnh tiến độ mới nhất (thêm sau) lên đầu.
// Lưới ảnh luôn đủ hàng (không để 1 ảnh lẻ một hàng): cắt về bội số của số cột khi nhiều hơn 1 hàng.
$full_rows = static fn( $ids, $cols, $max ) => array_slice( $ids, 0, count( $ids ) <= $cols ? count( $ids ) : min( $max, count( $ids ) - count( $ids ) % $cols ) );
$loc_img   = hh_ids( 'hh_p_location_img' );
$side_img  = $gallery[0] ?? ( $amen_img[0] ?? 0 );
$over_img  = $gallery[1] ?? ( $gallery[0] ?? ( $master[0] ?? 0 ) );

// Dữ liệu.
$stats     = function_exists( 'hh_project_key_stats' ) ? hh_project_key_stats( $id, 4 )[0] : array();
$amen_in   = hh_lines( 'hh_p_amenities_in' );
$nearby    = hh_project_nearby( $id )[0];
$conn      = hh_project_connections( $id )[0];
$products  = hh_project_products( $id );
$unit_rows = hh_table( 'hh_p_unit_types', 4 );
$price_tbl = hh_table( 'hh_p_price_table', 4 );
// Cập nhật giá khu vực theo ngày (anh Hiệp tự nhập): bỏ mọi đường link, ngày mới nhất lên đầu, tối đa 12 dòng.
$price_log = array();
foreach ( hh_table( 'hh_p_price_log', 4 ) as $r ) {
	$r = array_map( static fn( $c ) => trim( preg_replace( '#(?:https?://|www\.)\S+#iu', '', wp_strip_all_tags( (string) $c ) ) ), $r );
	if ( '' === $r[1] && '' === $r[2] ) {
		continue;
	}
	$ts          = preg_match( '#^(\d{1,2})/(\d{1,2})/(\d{4})#', $r[0], $dm ) ? mktime( 0, 0, 0, (int) $dm[2], (int) $dm[1], (int) $dm[3] ) : 0;
	$price_log[] = array( $ts, $r );
}
usort( $price_log, static fn( $x, $y ) => $y[0] <=> $x[0] );
$price_log = array_slice( wp_list_pluck( $price_log, 1 ), 0, 12 );
$payment   = hh_table( 'hh_p_payment', 3 );
$policy    = hh_lines( 'hh_p_policy' );
$timeline  = hh_project_timeline( $id );
$faq       = hh_project_faq( $id );
$news      = function_exists( 'hh_project_news' ) ? hh_project_news( $id, 3 ) : array();
// hh_project_news() trả WP_Query (hoặc null) – lấy ID bài, không ép (array) thẳng đối tượng (ra 3 ô rỗng).
$news      = $news instanceof WP_Query ? array_slice( wp_list_pluck( $news->posts, 'ID' ), 0, 3 ) : array_slice( array_filter( array_map( 'intval', (array) $news ) ), 0, 3 );
$zones     = hh_table( 'hh_p_zones', 4 );
$highl     = hh_lines( 'hh_p_highlights' );
$excerpt   = trim( wp_strip_all_tags( get_the_excerpt() ) );
$content   = trim( (string) get_post_field( 'post_content', $id ) );

// Tổ hợp: dự án mẹ, các dự án con, các dự án cùng tổ hợp – liên kết qua lại.
$parent   = (int) $m( 'hh_p_parent' );
$parent   = $parent && 'publish' === get_post_status( $parent ) ? $parent : 0;
$group_id = $parent ?: $id;
$kids     = get_posts( array( 'post_type' => 'du-an', 'post_status' => 'publish', 'numberposts' => 30, 'meta_key' => 'hh_p_parent', 'meta_value' => $group_id, 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
$family   = $kids ? array_merge( array( get_post( $group_id ) ), $kids ) : array(); // Luôn có thẻ dự án tổng thể (kể cả khi đang xem chính nó) để bố cục cân đối.

// Chữ ngắn.
$hh_ov = function_exists( 'hh_rm_project_overrides' ) ? ( hh_rm_project_overrides()[ get_post_field( 'post_name', $id ) ] ?? array() ) : array();
$sub   = ( $hh_ov['lead'] ?? '' ) ?: ( $excerpt ?: ( $m( 'hh_p_location_desc' ) ?: '' ) );
if ( mb_strlen( $sub ) > 300 ) {
	$sub = mb_substr( $sub, 0, mb_strrpos( mb_substr( $sub, 0, 300 ), ' ' ) ) . '…';
}
if ( count( $stats ) < 4 ) {
	foreach ( array( array( 'hh_p_units', 'Quy mô' ), array( 'hh_p_unit_area', 'Diện tích' ), array( 'hh_p_handover', 'Bàn giao' ), array( 'hh_p_ownership', 'Sở hữu' ) ) as list( $k, $lb ) ) {
		if ( count( $stats ) >= 4 ) {
			break;
		}
		if ( $m( $k ) && ! in_array( $lb, wp_list_pluck( $stats, 1 ), true ) ) {
			$stats[] = array( $short( $m( $k ), 22 ), $lb );
		}
	}
}
$facts = array_filter(
	array(
		'Chủ đầu tư'   => wp_strip_all_tags( $m( 'hh_p_developer' ) ),
		'Vị trí'       => $m( 'hh_p_address' ),
		'Loại hình'    => $m( 'hh_p_type' ),
		'Quy mô'       => $m( 'hh_p_scale' ),
		'Sản phẩm'     => $m( 'hh_p_units' ) ?: $m( 'hh_p_unit_area' ),
		'Diện tích'    => $m( 'hh_p_units' ) ? $m( 'hh_p_unit_area' ) : '',
		'Pháp lý'      => $m( 'hh_p_ownership' ) ?: $m( 'hh_p_legal' ),
		'Bàn giao'     => $m( 'hh_p_handover' ),
		'Tổng thầu'    => $m( 'hh_p_builder' ),
		'Thiết kế'     => $m( 'hh_p_designer' ),
		'Vận hành'     => $m( 'hh_p_manager' ),
		'Mật độ'       => $m( 'hh_p_density' ),
		'Giá chuyển nhượng' => $resale ? $m( 'hh_p_resale_price' ) : '',
		'Giá thuê'     => $resale ? $m( 'hh_p_rent_price' ) : '',
		'Tình trạng'   => $status,
	)
);
$facts = array_slice( $facts, 0, 8, true );

// Liên kết vùng → nhóm theo thời gian như mẫu (5 phút, 10 phút…).
$times = array();
foreach ( $conn as list( $t, $place ) ) {
	$t = trim( $t );
	if ( '' === $t || '' === trim( $place ) ) {
		continue;
	}
	$times[ $t ][] = $place;
}
uksort( $times, static fn( $a, $b ) => ( (float) preg_replace( '/[^\d.]/', '', str_replace( ',', '.', $a ) ) ) <=> ( (float) preg_replace( '/[^\d.]/', '', str_replace( ',', '.', $b ) ) ) );
$times = array_slice( $times, 0, 4, true );

// Bản đồ.
// Bản đồ – giống giao diện chuẩn: tọa độ → "tên / địa chỉ trên Google Maps" → tìm theo TÊN dự án (Google nhận diện tốt hơn địa chỉ dài
// kiểu "phường … (cũ)"); tòa / phân khu con chưa có vị trí riêng thì dùng vị trí dự án mẹ.
$map_name = static function ( $t ) {
	$t = trim( preg_replace( '/^Tổ hợp\s+|\s*\([^)]*\)/u', '', html_entity_decode( (string) $t, ENT_QUOTES, 'UTF-8' ) ) );
	return false === mb_stripos( $t, 'Đà Nẵng' ) ? $t . ', Đà Nẵng' : $t;
};
$coords = hh_parse_coords( $m( 'hh_p_map_coords' ) );
$mq     = $m( 'hh_p_map_address' );
if ( ! $coords && '' === $mq && $parent ) {
	$coords = hh_parse_coords( hh_meta( 'hh_p_map_coords', $parent ) );
	$mq     = hh_meta( 'hh_p_map_address', $parent ) ?: ( $coords ? '' : $map_name( get_the_title( $parent ) ) );
}
$mq = $coords ? $coords[0] . ',' . $coords[1] : ( '' !== $mq ? $mq : $map_name( $title ) );

// Loại căn: thẻ căn từ bảng loại căn + ảnh layout.
$units  = array();
$ly_sel = count( $layouts ) > 8; // Nhiều layout (VD Danang Landmark 25 loại căn): gom thành bộ chọn tháp → loại căn → 1 ảnh lớn, thẻ loại căn không gắn ảnh (18/12/2026).
foreach ( $unit_rows as $i => $r ) {
	$units[] = array( 'img' => $ly_sel ? 0 : ( $layouts[ $i ] ?? 0 ), 'name' => $r[0], 'area' => $r[1], 'bed' => $r[2], 'price' => $r[3] );
}
if ( ! $ly_sel ) {
	foreach ( array_slice( $layouts, count( $unit_rows ) ) as $img ) {
		$units[] = array( 'img' => $img, 'name' => $cap( $img ), 'area' => '', 'bed' => '', 'price' => '' );
	}
}
$ly = array();
if ( $ly_sel ) {
	foreach ( $layouts as $i => $img ) {
		$c   = (string) $cap( $img );
		$toa = preg_match( '/\b(?:tòa|toà|tháp|block)\s+([A-Za-z]{1,10}\d{0,2})\b/iu', $c, $x ) ? mb_convert_case( $x[1], MB_CASE_TITLE ) : '';
		$dup = (bool) preg_match( '/duplex|thông tầng/iu', $c );
		$typ = preg_match( '/căn\s+(?:duplex\s+)?([A-Z]{1,3}\s?\d?)\b/u', $c, $x ) ? trim( $x[1] ) : '';
		$ar  = preg_match( '/thông thủy\s+([\d.,]+)\s*m/u', $c, $x ) ? $x[1] . ' m²' : '';
		$fl  = preg_match( '/tầng\s+(\d+)/u', $c, $x ) ? 'tầng ' . $x[1] : '';
		$lb  = $typ ? ( $dup ? 'Duplex ' : 'Căn ' ) . $typ . ( $ar ? ' · ' . $ar : '' ) . ( $dup && $fl ? ' · ' . $fl : '' ) : $short( $c, 28 );
		$ly[] = array( 'img' => $img, 'toa' => $toa, 'lb' => $lb, 'rk' => ( $dup ? 100 : 0 ) + $i, 'i' => $i, 'typ' => $dup ? '' : $typ );
	}
	usort( $ly, static fn( $a, $b ) => array( $a['toa'], $a['rk'] ) <=> array( $b['toa'], $b['rk'] ) );
	$ly_toas = array_values( array_unique( array_filter( wp_list_pluck( $ly, 'toa' ) ) ) );
	if ( count( $ly_toas ) < 2 ) {
		$ly_toas = array();
	} else {
		sort( $ly_toas );
		usort( $ly, static fn( $a, $b ) => array( array_search( $a['toa'], $ly_toas, true ), $a['rk'] ) <=> array( array_search( $b['toa'], $ly_toas, true ), $b['rk'] ) );
	}
}
// Mặt bằng tầng có vùng bấm từng căn (filter hh_floor_hotspots): tháp|căn → khung layout lc-i (18/12/2026).
$ly_map = array();
foreach ( $ly as $f ) {
	if ( $f['typ'] ) {
		$ly_map[ $f['toa'] . '|' . $f['typ'] ] = 'lc-' . $f['i'];
	}
}
$other_products = array_filter( $products, static fn( $p, $k ) => 'can-ho' !== $k && $p['rows'], ARRAY_FILTER_USE_BOTH );

// Mục lục.
$nav = array_filter(
	array(
		'tong-quan'  => 'Tổng quan',
		'to-hop'     => $family ? 'Tổ hợp' : '',
		'vi-tri'     => 'Vị trí',
		'tien-ich'   => ( $amen_in || $amen_img || $amen_plan ) ? 'Tiện ích' : '',
		'xem-4d'     => ( $m( 'hh_p_tour_4d' ) || $m( 'hh_p_tour_360' ) ) ? 'Xem 4D' : ( '' !== trim( (string) $m( 'hh_p_tour_360_more' ) ) ? 'Xem 3D' : '' ), // Chỉ có mặt bằng 3D / tour thêm cũng hiện mục.
		'mat-bang'   => ( $master || $floors || apply_filters( 'hh_project_has_map_plan', false, get_the_ID() ) ) ? 'Mặt bằng' : '',
		'loai-can'   => ( $units || $other_products || $ly ) ? 'Loại căn' : '',
		'noi-that'   => $interior ? ( $int_bg ? 'Bàn giao' : 'Nội thất' ) : '',
		'bang-gia'   => ( $price_tbl || $m( 'hh_p_price_from' ) || $m( 'hh_p_resale_price' ) ) ? 'Giá' : '',
		'giao-dich'  => $handed ? 'Thuê · Mua bán' : '',
		'gia-khu-vuc' => $price_log ? 'Giá khu vực' : '',
		'thanh-toan' => ( $payment || $policy || $m( 'hh_p_loan' ) ) ? 'Thanh toán' : '',
		'phap-ly'    => ( $m( 'hh_p_legal' ) || $m( 'hh_p_ownership' ) || $timeline[0] ) ? 'Pháp lý' : '',
		'thu-vien'   => count( $gallery ) > 1 ? 'Hình ảnh' : '',
		'hoi-dap'    => $faq ? 'Hỏi đáp' : '',
	)
);
if ( $parent ) {
	unset( $nav['to-hop'] );
}
// Thanh mục lục trên cùng: gọn 4 mục (anh Hiệp 14/12/2026) – Tổng quan, Vị trí, Mặt bằng, Chính sách.
// $nav vẫn giữ đủ để quyết định mục nào được hiện trong trang.
$nav_top = array_filter(
	array(
		'tong-quan'  => 'Tổng quan',
		'vi-tri'     => 'Vị trí',
		'mat-bang'   => isset( $nav['mat-bang'] ) ? 'Mặt bằng' : '',
	)
);
foreach ( array( 'thanh-toan', 'bang-gia', 'giao-dich' ) as $hh_k ) {
	if ( isset( $nav[ $hh_k ] ) ) {
		$nav_top[ $hh_k ] = 'Chính sách';
		break;
	}
}
$brand_top = $short_name;
$brand_sub = trim( preg_replace( '/^.*?,\s*/u', '', (string) $m( 'hh_p_address' ) ) ) ?: 'Đà Nẵng';
if ( mb_strlen( $brand_sub ) > 34 ) {
	$brand_sub = 'Đà Nẵng';
}
$form_opts = $unit_rows ? wp_list_pluck( $unit_rows, 0 ) : array_values( wp_list_pluck( $products, 'label' ) );
?>
<header class="top">
  <div class="container">
    <a class="home-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Về trang chủ Hoàng Hiệp" title="Về trang chủ"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l9-7 9 7"/><path d="M5 10v10h5v-6h4v6h5V10"/></svg></a>
    <a class="brand" href="#top"><b><?php echo $e( mb_strtoupper( mb_strlen( $brand_top ) > 22 ? preg_replace( '/[\s\-–—:|,.]+$/u', '', implode( ' ', array_slice( preg_split( '/\s+/u', $brand_top ), 0, 3 ) ) ) : $brand_top ) ); ?></b><small><?php echo $e( $brand_sub ); ?></small></a>
    <nav class="nav" aria-label="Mục lục">
      <?php foreach ( $nav_top as $k => $lb ) : ?><a href="#<?php echo esc_attr( $k ); ?>"><?php echo $e( $lb ); ?></a><?php endforeach; ?>
      <a class="nav-out" href="<?php echo esc_url( home_url( '/' ) ); ?>">← Trang chủ</a><a class="nav-out" href="<?php echo esc_url( home_url( '/du-an/' ) ); ?>">Tất cả dự án</a>
    </nav>
    <?php if ( function_exists( 'hh_lang_switch_url' ) ) : // Chuyển ngôn ngữ: EN có bản viết riêng thì mở bản đó, còn lại bản dịch tự động (giữ thuật ngữ BĐS chuẩn). ?>
    <nav class="lang-switch top-lang notranslate" translate="no" aria-label="Ngôn ngữ / Language">
      <span class="lang-switch__item is-active" aria-current="true">VI</span><?php foreach ( array( 'en' => 'English', 'ko' => '한국어' ) as $lc => $ln ) : ?><a class="lang-switch__item" href="<?php echo esc_url( ( hh_project_en_pair()[ $lc ] ?? '' ) ?: hh_translate_url( trailingslashit( get_permalink() ), $lc ) ); ?>" hreflang="<?php echo esc_attr( $lc ); ?>" lang="<?php echo esc_attr( $lc ); ?>" title="<?php echo esc_attr( $ln ); ?>"><?php echo esc_html( strtoupper( $lc ) ); ?></a><?php endforeach; ?>
    </nav>
    <?php endif; ?>
    <?php if ( ! $info_only ) : ?><a class="btn btn-gold" href="#dang-ky"><?php echo $resale ? 'Nhận danh sách căn' : 'Nhận bảng giá'; ?></a><?php endif; ?>
  </div>
</header>

<main id="top">
<?php if ( $hero ) : ?>
<!-- HERO -->
<figure class="hero-view" style="--bg:url('<?php echo esc_url( $url( $hero, 'medium' ) ?: $url( $hero, 'full' ) ); ?>')">
  <?php
	// Ảnh đầu trang: không tải file gốc (có file PNG > 6 MB) – dùng cỡ ≤ 1536px + srcset cho điện thoại, có width/height để không giật bố cục.
	$hero_src = is_numeric( $hero ) ? wp_get_attachment_image_src( (int) $hero, '1536x1536' ) : false;
	$hero_set = is_numeric( $hero ) ? wp_get_attachment_image_srcset( (int) $hero, '1536x1536' ) : '';
	?>
  <img src="<?php echo esc_url( $hero_src ? $hero_src[0] : $url( $hero, 'full' ) ); ?>"<?php if ( $hero_src ) : ?> width="<?php echo (int) $hero_src[1]; ?>" height="<?php echo (int) $hero_src[2]; ?>" style="--ar:<?php echo (int) $hero_src[1]; ?>/<?php echo (int) $hero_src[2]; ?>"<?php endif; ?><?php if ( $hero_set ) : ?> srcset="<?php echo esc_attr( $hero_set ); ?>" sizes="100vw"<?php endif; ?> alt="<?php echo esc_attr( $alt( $hero ) ); ?>" fetchpriority="high" decoding="async">
  <figcaption><?php echo $e( $cap( $hero ) ); ?></figcaption>
</figure>
<?php endif; ?>
<section class="hero" aria-labelledby="h1">
  <div class="container">
    <div>
      <?php if ( $status || '1' === $m( 'hh_p_sold_out' ) ) : ?><span class="badge-ok">✔ <?php echo $e( '1' === $m( 'hh_p_sold_out' ) ? 'Đã bán hết từ chủ đầu tư' : $status . ( $m( 'hh_p_handover' ) ? ' · ' . ( preg_match( '/^(nhận nhà|bàn giao)/iu', $m( 'hh_p_handover' ) ) ? '' : 'bàn giao ' ) . hh_lcfirst( $short( $m( 'hh_p_handover' ), 34 ) ) : '' ) ); ?></span><?php endif; ?>
      <?php if ( $parent ) : ?><p style="margin:10px 0 0"><a href="<?php echo esc_url( get_permalink( $parent ) ); ?>" style="color:var(--gold2);font-weight:600;text-decoration:none">Thuộc tổ hợp <?php echo $e( get_the_title( $parent ) ); ?> →</a></p><?php endif; ?>
      <h1 id="h1"><?php echo $name_html( ( $hh_ov['h1'] ?? '' ) ?: $title ); // phpcs:ignore WordPress.Security.EscapeOutput -- đã escape. ?></h1>
      <?php if ( $sub ) : ?><p class="sub"><?php echo $e( $sub ); ?></p><?php endif; ?>
      <?php if ( $stats ) : ?>
      <div class="chips">
        <?php foreach ( $stats as list( $num, $lb ) ) : ?><div class="chip"><b><?php echo $e( $num ); ?></b><span><?php echo $e( $lb ); ?></span></div><?php endforeach; ?>
      </div>
      <?php endif; ?>
<?php if ( ! $info_only ) : ?>
      <div class="acts">
        <a class="btn btn-gold" href="#dang-ky"><?php echo $resale ? 'Nhận danh sách căn đang bán' : 'Nhận bảng giá & căn trống'; ?></a>
        <a class="btn btn-ghost js-zalo" href="<?php echo esc_url( $zalo ); ?>" target="_blank" rel="noopener">Zalo <?php echo $e( $phone ); ?></a>
      </div>
<?php endif; ?>
    </div>
    <?php if ( $side_img ) : ?>
    <figure class="hero-img" style="margin:0">
      <img src="<?php echo esc_url( $url( $side_img, 'large' ) ); ?>" alt="<?php echo esc_attr( $alt( $side_img ) ); ?>" decoding="async">
      <figcaption><?php echo $e( $cap( $side_img ) ); ?></figcaption>
    </figure>
    <?php endif; ?>
  </div>
</section>

<?php if ( '' !== trim( (string) $m( 'hh_p_answer' ) ) ) : ?>
<!-- TRẢ LỜI NHANH: giá, loại căn, ngày cập nhật (Google AI Overview / đoạn trích nổi bật) -->
<section class="answer-sec" aria-label="Giá bán <?php echo esc_attr( $short_name ); ?>">
  <div class="container"><div class="hh-answer"><?php echo wp_kses_post( $m( 'hh_p_answer' ) ); ?></div></div>
</section>
<?php endif; ?>

<!-- TỔNG QUAN -->
<section id="tong-quan" aria-labelledby="h-tq">
  <div class="container">
    <div class="split">
      <div class="rv">
        <span class="eyebrow">Tổng quan dự án</span>
        <h2 class="title" id="h-tq">Tổng quan <em><?php echo $e( $short_name ); ?></em></h2>
        <?php
        // Mô tả thiết kế dạng "Nhãn | Nội dung" mỗi dòng → bảng gọn 2 cột (dễ đọc trên điện thoại hơn đoạn văn dày số).
        $dd_rows = array();
        foreach ( preg_split( '/\R/', (string) $m( 'hh_p_design_desc' ) ) as $ln ) {
          if ( false !== strpos( $ln, ' | ' ) ) { $dd_rows[] = array_map( 'trim', explode( ' | ', $ln, 2 ) ); }
        }
        ?>
        <?php if ( count( $dd_rows ) >= 2 ) : ?>
        <dl class="dd-spec"><?php foreach ( $dd_rows as $r ) : ?><div><dt><?php echo $e( $r[0] ); ?></dt><dd><?php echo implode( '<br>', array_map( $e, explode( ' · ', $r[1] ) ) ); // phpcs:ignore -- từng phần đã thoát. ?></dd></div><?php endforeach; ?></dl>
        <style>.dd-spec{margin:16px 0 0;border:1px solid rgba(0,0,0,.08);border-radius:14px;overflow:hidden;background:#fff}.dd-spec div{display:grid;grid-template-columns:minmax(120px,38%) 1fr;border-top:1px solid rgba(0,0,0,.07)}.dd-spec div:first-child{border-top:0}.dd-spec dt{padding:11px 14px;font-weight:700;font-size:14.5px;background:rgba(0,0,0,.03);line-height:1.45}.dd-spec dd{margin:0;padding:11px 14px;font-size:14.5px;line-height:1.55;text-align:left!important;hyphens:none}.dd-spec dt{text-align:left!important}</style>
        <?php elseif ( $m( 'hh_p_design_desc' ) || $excerpt ) : ?><p class="lead"><?php echo $e( $short( $m( 'hh_p_design_desc' ) ?: $excerpt, 520 ) ); ?></p><?php endif; ?>
        <?php if ( $highl ) : ?><ul class="list-ok" style="grid-template-columns:1fr;margin-top:14px"><?php foreach ( array_slice( $highl, 0, 5 ) as $h ) : ?><li><?php echo $e( $h ); ?></li><?php endforeach; ?></ul><?php endif; ?>
      </div>
      <?php if ( $over_img ) : ?><img class="rv" src="<?php echo esc_url( $url( $over_img, 'large' ) ); ?>" alt="<?php echo esc_attr( $alt( $over_img ) ); ?>" loading="lazy" decoding="async"><?php endif; ?>
    </div>
    <?php if ( $facts ) : ?>
    <div class="facts rv">
      <?php foreach ( $facts as $lb => $v ) : ?><div class="fact"><small><?php echo $e( $lb ); ?></small><b><?php
      $cdt = 'Chủ đầu tư' === $lb && function_exists( 'hh_cdt_match' ) ? hh_cdt_match( $v ) : array();
      echo $cdt ? '<a href="' . esc_url( hh_cdt_url( $cdt[0] ) ) . '">' . $e( $short( $v ) ) . '</a>' : $e( $short( $v ) ); // phpcs:ignore -- Tên chủ đầu tư có hồ sơ → link sang trang chủ đầu tư.
      ?></b></div><?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php if ( $zones ) : ?>
    <div class="tbl-wrap"><table class="tbl"><thead><tr><th>Phân khu</th><th>Loại sản phẩm</th><th>Quy mô</th><th>Tình trạng</th></tr></thead><tbody>
      <?php foreach ( $zones as $r ) : ?><tr><?php foreach ( $r as $c ) : ?><td><?php echo $e( $c ); ?></td><?php endforeach; ?></tr><?php endforeach; ?>
    </tbody></table></div>
    <?php endif; ?>
  </div>
</section>

<?php
// Tổ hợp: trang tổng thể hiện ngay sau Tổng quan; trang dự án con dời xuống cuối trang để khách không bị kéo sang khu khác.
// In trực tiếp qua hàm (không dùng bộ đệm ob – hàm khác trong trang có thể đóng nhầm bộ đệm).
$render_family = static function () use ( $family, $id, $parent, $e, $short, $short_name ) {
	if ( ! $family ) {
		return;
	}
	?>
<!-- TỔ HỢP -->
<section id="to-hop" style="background:#fff" aria-labelledby="h-th">
  <div class="container">
    <span class="eyebrow"><?php echo $parent ? 'Xem thêm' : 'Tổ hợp dự án'; ?></span>
    <h2 class="title" id="h-th"><?php echo $parent ? 'Các dự án khác cùng tổ hợp <em>' . $e( get_the_title( $parent ) ) . '</em>' : 'Các dự án trong <em>' . $e( $short_name ) . '</em>'; // phpcs:ignore ?></h2>
    <?php $fn = count( $family ); $fcls = 2 === $fn ? ' kids--2' : ( 0 === $fn % 4 ? ' kids--4' : ( 0 === $fn % 3 || $fn > 4 ? ' kids--3' : ' kids--' . $fn ) ); ?>
    <div class="kids<?php echo esc_attr( $fcls ); ?>">
      <?php foreach ( $family as $p ) : ?>
        <?php $is_cur = (int) $p->ID === $id; $is_par = (int) $p->ID === $parent; ?>
        <a class="kid<?php echo $is_cur ? ' cur' : ''; ?>" href="<?php echo esc_url( get_permalink( $p ) ); ?>"<?php echo $is_cur ? ' aria-current="page"' : ''; ?>>
          <?php if ( has_post_thumbnail( $p ) ) : ?><img src="<?php echo esc_url( (string) get_the_post_thumbnail_url( $p, 'medium_large' ) ); ?>" alt="<?php echo esc_attr( get_the_title( $p ) ); ?>" loading="lazy" decoding="async"><?php endif; ?>
          <div><small><?php echo $is_cur ? 'Đang xem' : ( $is_par ? 'Tổng thể dự án' : $e( $short( hh_meta( 'hh_p_type', $p->ID ) ?: 'Dự án thành phần', 40 ) ) ); ?></small><b><?php echo $e( get_the_title( $p ) ); ?></b><?php if ( hh_meta( 'hh_p_price_from', $p->ID ) ) : ?><span><?php echo $e( hh_project_price( $p->ID ) ); ?> (tham khảo)</span><?php elseif ( hh_meta( 'hh_p_address', $p->ID ) ) : ?><span><?php echo $e( $short( hh_meta( 'hh_p_address', $p->ID ), 60 ) ); ?></span><?php endif; ?><?php if ( ! $is_cur ) : ?><em class="kid-go">Xem dự án →</em><?php endif; ?></div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php
};
if ( ! $parent ) {
	$render_family();
}
?>

<!-- VỊ TRÍ -->
<section class="dark" id="vi-tri" aria-labelledby="h-vt">
  <div class="container">
    <span class="eyebrow">Vị trí</span>
    <h2 class="title" id="h-vt">Vị trí <em><?php echo $e( $short_name ); ?></em></h2>
    <?php if ( $m( 'hh_p_location_desc' ) ) : ?><p class="lead"><?php echo nl2br( $e( $m( 'hh_p_location_desc' ) ) ); // phpcs:ignore ?></p><?php elseif ( $m( 'hh_p_address' ) ) : ?><p class="lead"><?php echo $e( $m( 'hh_p_address' ) ); ?></p><?php endif; ?>
    <?php if ( $times ) : ?>
    <div class="times rv">
      <?php foreach ( $times as $t => $places ) : ?>
        <?php $tn = preg_match( '/^([\d,.\s–-]+)\s*(.*)$/u', $t, $x ) ? array( trim( $x[1] ), trim( $x[2] ) ) : array( $t, '' ); ?>
        <div class="time"><b><?php echo $e( $tn[0] ); ?> <small><?php echo $e( $tn[1] ); ?></small></b><ul><?php foreach ( array_slice( $places, 0, 5 ) as $pl ) : ?><li><?php echo $e( $pl ); ?></li><?php endforeach; ?></ul></div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php $vb = array_slice( $loc_img, 0, 2 ); // Mặt bằng tổng thể đã có ở mục Mặt bằng – không lặp. ?>
    <?php if ( $vb ) : ?>
    <div class="vband rv"<?php echo 1 === count( $vb ) ? ' style="grid-template-columns:1fr"' : ''; ?>>
      <?php foreach ( $vb as $img ) { echo $card( $img, $cap( $img ), true ); } // phpcs:ignore ?>
    </div>
    <?php endif; ?>
    <div class="locmap rv">
      <iframe title="<?php echo esc_attr( 'Bản đồ vị trí ' . $title ); ?>" src="<?php echo esc_url( 'https://www.google.com/maps?q=' . rawurlencode( $mq ) . '&z=' . ( $coords ? 16 : 15 ) . '&output=embed' ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
      <div class="adj">
        <h3><?php echo $e( $m( 'hh_p_address' ) ? $short( $m( 'hh_p_address' ), 60 ) : $short_name ); ?></h3>
        <?php if ( $nearby ) : ?><ul><?php foreach ( array_slice( $nearby, 0, 6 ) as $n ) : ?><li><?php echo $e( $n ); ?></li><?php endforeach; ?></ul><?php endif; ?>
        <a href="<?php echo esc_url( 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( $mq ) ); ?>" target="_blank" rel="noopener">📍 Chỉ đường tới dự án ↗</a>
      </div>
    </div>
  </div>
</section>

<?php if ( isset( $nav['tien-ich'] ) ) : ?>
<!-- TIỆN ÍCH -->
<section id="tien-ich" aria-labelledby="h-ti">
  <div class="container">
    <span class="eyebrow">Tiện ích</span>
    <h2 class="title" id="h-ti">Tiện ích <em><?php echo $e( $short_name ); ?></em></h2>
    <?php if ( $amen_plan ) : ?>
      <?php if ( count( $amen_plan ) > 1 ) : ?>
      <div class="tabs" role="tablist">
        <?php foreach ( $amen_plan as $i => $img ) : ?><button class="tab<?php echo 0 === $i ? ' on' : ''; ?>" type="button" data-floor="ti-<?php echo (int) $i; ?>"><?php echo $e( trim( preg_replace( '/^mặt bằng\s*(tiện ích)?\s*/iu', '', $cap( $img ) ) ) ?: 'Mặt bằng ' . ( $i + 1 ) ); ?></button><?php endforeach; ?>
      </div>
      <?php endif; ?>
      <?php foreach ( $amen_plan as $i => $img ) : ?>
      <div class="floor<?php echo 0 === $i ? ' on' : ''; ?>" id="ti-<?php echo (int) $i; ?>"<?php echo count( $amen_plan ) < 2 ? ' style="margin-top:22px"' : ''; ?>>
        <a class="plan" href="<?php echo esc_url( $url( $img, 'full' ) ); ?>"><img src="<?php echo esc_url( $url( $img, 'large' ) ); ?>" alt="<?php echo esc_attr( $alt( $img ) ); ?>" loading="lazy" decoding="async"></a>
        <p class="plan-cap"><?php echo $e( $cap( $img ) ); ?> · bấm để phóng to.</p>
      </div>
      <?php endforeach; ?>
    <?php endif; ?>
    <?php if ( $amen_img ) : ?>
    <div class="grid3" style="margin-top:22px<?php echo count( $amen_img ) < 3 ? ';grid-template-columns:repeat(' . count( $amen_img ) . ',1fr)' : ''; ?>">
      <?php foreach ( $full_rows( $amen_img, 3, 9 ) as $i => $img ) { echo $card( $img, wp_get_attachment_caption( $img ) ?: ( $amen_in[ $i ] ?? $cap( $img ) ) ); } // phpcs:ignore ?>
    </div>
    <?php endif; ?>
    <?php if ( $amen_in ) : ?>
    <ul class="list-ok rv" style="margin-top:24px"><?php foreach ( $amen_in as $a ) : ?><li><?php echo $e( $a ); ?></li><?php endforeach; ?></ul>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php if ( isset( $nav['xem-4d'] ) ) : ?>
<!-- XEM 4D / 360 -->
<section class="dark" id="xem-4d" aria-labelledby="h-4d">
  <div class="container">
    <span class="eyebrow">Tham quan trực tuyến</span>
    <h2 class="title" id="h-4d">Xem <em><?php echo $e( $short_name ); ?></em> như đang đứng tại dự án</h2>
    <div class="tours">
      <?php
      $tour_list = array();
      foreach ( array( array( 'hh_p_tour_4d', 'hh_p_tour_poster', 'Xem mô hình 4D' ), array( 'hh_p_tour_360', 'hh_p_tour_360_poster', 'Xem 360°' ) ) as list( $k, $pk, $lb ) ) {
        if ( $m( $k ) ) {
          $tour_list[] = array( $m( $k ), $m( $pk ), $lb );
        }
      }
      // Tour 360° thêm (mỗi dòng: link | tên nút | ảnh xem trước).
      foreach ( preg_split( '/\r\n|\r|\n/', (string) $m( 'hh_p_tour_360_more' ) ) as $line ) {
        $parts = array_map( 'trim', explode( '|', $line, 3 ) );
        if ( preg_match( '#^https://[^\s|]+$#', $parts[0] ) ) {
          $tour_list[] = array( $parts[0], (string) ( $parts[2] ?? '' ), '' !== ( $parts[1] ?? '' ) ? $parts[1] : 'Xem 360°' );
        }
      }
      foreach ( $tour_list as $ti => $tv ) { // Có nhiều tour 360: tour chính đánh số 1 cho đồng bộ.
        if ( 'Xem 360°' === $tv[2] && count( $tour_list ) > ( $m( 'hh_p_tour_4d' ) ? 2 : 1 ) ) {
          $tour_list[ $ti ][2] = 'Tour 360° 1';
        }
      }
      ?>
      <?php foreach ( $tour_list as list( $tour_url, $poster, $lb ) ) : ?>
        <?php
        $poster = 0 === strpos( $poster, 'plugin:' ) && defined( 'HH_CRM_URL' ) ? HH_CRM_URL . substr( $poster, 7 ) : ( ctype_digit( $poster ) ? $url( (int) $poster, 'large' ) : $poster );
        $poster = $poster ?: ( $hero ? $url( $hero, 'large' ) : '' );
        ?>
        <a class="tour" href="<?php echo esc_url( $tour_url ); ?>" target="_blank" rel="noopener" data-tour="<?php echo esc_url( $tour_url ); ?>" data-title="<?php echo esc_attr( $lb . ' ' . $short_name ); ?>"><?php if ( $poster ) : ?><img src="<?php echo esc_url( $poster ); ?>" alt="<?php echo esc_attr( $lb . ' ' . $title ); ?>" loading="lazy" decoding="async"><?php endif; ?><span>▶ <?php echo $e( $lb ); ?></span></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ( isset( $nav['mat-bang'] ) ) : ?>
<!-- MẶT BẰNG -->
<section id="mat-bang" style="background:#fff" aria-labelledby="h-mb">
  <div class="container">
    <span class="eyebrow">Mặt bằng</span>
    <h2 class="title" id="h-mb">Mặt bằng <em><?php echo $e( $short_name ); ?></em></h2>
    <?php $mp = array_slice( $master, 0, 2 ); // Tổng mặt bằng: khung gọn, 2 ảnh xếp cạnh nhau trên máy tính, bấm để phóng to. ?>
    <?php if ( $mp ) : ?><div class="mp-grid mp-<?php echo count( $mp ); ?>">
    <?php foreach ( $mp as $img ) : ?>
      <figure><a class="plan plan-mp" href="<?php echo esc_url( $url( $img, 'full' ) ); ?>"><img src="<?php echo esc_url( $url( $img, 'large' ) ); ?>" alt="<?php echo esc_attr( $alt( $img ) ); ?>" loading="lazy" decoding="async"><span class="zoom">🔍 Phóng to</span></a>
      <figcaption class="plan-cap"><?php echo $e( $cap( $img ) ); ?></figcaption></figure>
    <?php endforeach; ?>
    </div><?php endif; ?>
    <?php do_action( 'hh_project_map_plan', get_the_ID() ); // Sơ đồ vẽ lại đúng tỷ lệ đặt trên bản đồ vệ tinh (plugin). ?>
    <?php if ( $floors ) : ?>
      <?php
      // Chia theo tòa: "… tòa S1 …" / "S1 · Tầng 3"; ảnh không ghi tòa thuộc tòa của ảnh liền trước. Nhãn gọn: "Tầng 17, 19, 21".
      $names = array_unique( array_filter( array( $title, $short_name, trim( preg_replace( '/^Tổ hợp\s+/u', '', $title ) ), trim( preg_replace( '/\s+(?:Hòa Xuân|Hội An|Đà Nẵng|Quảng Nam|Sơn Trà|Ngũ Hành Sơn|Hải Châu)$/u', '', $title ) ), $parent ? get_the_title( $parent ) : '' ) ) );
      usort( $names, static fn( $a, $b ) => mb_strlen( $b ) <=> mb_strlen( $a ) ); // Tên dài trước.
      $fl    = array();
      $prev  = '';
      foreach ( $floors as $i => $img ) {
          $t   = $cap( $img );
          $t0  = preg_replace( '/^\s*(?i:mặt bằng)\s+/u', '', $t ); // "Mặt bằng S2 – Tầng 1" → "S2 – Tầng 1".
          $toa = preg_match( '/\b(?:tòa|toà|tháp|block|khối)\s+([A-Za-z]{0,3}\d{0,2}[A-Za-z]?)\b/iu', $t, $x ) && '' !== $x[1] ? mb_strtoupper( $x[1] ) : ( preg_match( '/^([A-Z]{1,2}\d{1,2})\s*[·–—-]\s/u', $t0, $x ) ? $x[1] : $prev );
          $lb  = $t0;
          foreach ( $names as $n ) {
              $lb = str_ireplace( $n, '', $lb );
          }
          $lb  = preg_replace( array( '/\b(?:tòa|toà|tháp|block|khối)\s+[A-Za-z]{0,3}\d{0,2}[A-Za-z]?\b/iu', '/^[A-Z]{1,2}\d{1,2}\s*[·–—-]\s*/u', '/^\s*mặt bằng\s*/iu', '/\s*\(.*?\)\s*/u' ), ' ', $lb );
          $lb  = preg_replace( '/\s*,\s*(?=[^\d\s])\D.*$/u', '', $lb ); // Bỏ phần mô tả sau số tầng: "Tầng 3, mặt sông Hàn" → "Tầng 3".
          $lb  = preg_replace( array( '/\s*:.*$/u', '/\s+(?:Đà Nẵng|Hội An|Quảng Nam)\b/u' ), '', $lb ); // "Tầng 3: bể bơi…" → "Tầng 3"; bỏ tên thành phố còn sót.
          $lb  = preg_replace( '/\s+,/u', ',', $lb );
          $lb  = trim( preg_replace( '/\s{2,}/u', ' ', $lb ), " \t·–—-,.:" );
          $lb  = '' === $lb ? 'Mặt bằng ' . ( $i + 1 ) : mb_strtoupper( mb_substr( $lb, 0, 1 ) ) . mb_substr( $lb, 1 );
          $tt  = trim( (string) get_the_title( $img ) );
          if ( mb_strlen( $tt ) <= 30 && preg_match( '/^(?:Tầng|Tòa|Toà|Tháp|Hầm|Mái|Sơ đồ)\b/u', $tt ) ) {
              $lb = $tt; // Cột 4 trong link ảnh (tiêu đề ảnh) là nhãn ngắn – ưu tiên dùng (18/12/2026).
          }
          $n   = mb_strtolower( $lb );
          $rk  = false !== mb_strpos( $n, 'sơ đồ' ) || false !== mb_strpos( $n, 'tổng' ) ? -5 : ( false !== mb_strpos( $n, 'hầm' ) ? -1 : ( preg_match( '/(\d+)/', $n, $d ) ? (int) $d[1] : 900 ) );
          $rk += false !== mb_strpos( $n, 'penthouse' ) ? 500 : ( false !== mb_strpos( $n, 'mái' ) ? 800 : 0 );
          if ( preg_match( '/căn hộ|căn \d|\dpn|phòng ngủ|layout|studio/u', $n ) && ! preg_match( '/tầng|hầm|mái/u', $n ) ) {
              $rk = 2000 + $rk; // Ảnh mặt bằng căn hộ lẫn vào mặt bằng tầng: xếp sau mọi tầng, không mở đầu tiên.
          }
          $fl[] = array( 'img' => $img, 'toa' => $toa, 'lb' => $lb, 'rk' => $rk, 'i' => $i );
          $prev = $toa;
      }
      $toas = array_values( array_unique( array_filter( wp_list_pluck( $fl, 'toa' ) ) ) );
      if ( count( $toas ) < 2 ) {
          $toas = array();
      } else {
          natsort( $toas );
          $toas = array_values( $toas );
          foreach ( $fl as &$f ) {
              $f['toa'] = $f['toa'] ?: $toas[0];
          }
          unset( $f );
      }
      usort( $fl, static fn( $a, $b ) => array( $toas ? array_search( $a['toa'], $toas, true ) : 0, $a['rk'], $a['i'] ) <=> array( $toas ? array_search( $b['toa'], $toas, true ) : 0, $b['rk'], $b['i'] ) );
      $first = $fl[0];
      ?>
      <?php if ( $toas ) : ?>
      <div class="tabs tabs-toa" role="tablist" aria-label="Chọn tòa">
        <?php foreach ( $toas as $t ) : ?><button class="tab-toa<?php echo $t === $first['toa'] ? ' on' : ''; ?>" type="button" data-toa="<?php echo esc_attr( $t ); ?>">Tòa <?php echo $e( $t ); ?> <small><?php echo (int) count( array_filter( $fl, static fn( $f ) => $f['toa'] === $t ) ); ?> mặt bằng</small></button><?php endforeach; ?>
      </div>
      <?php endif; ?>
      <?php if ( count( $fl ) > 1 ) : ?>
      <div class="tabs" role="tablist">
        <?php foreach ( $fl as $f ) : ?><button class="tab<?php echo $f === $first ? ' on' : ''; ?>" type="button" data-floor="mb-<?php echo (int) $f['i']; ?>"<?php echo $toas ? ' data-toa="' . esc_attr( $f['toa'] ) . '"' . ( $f['toa'] !== $first['toa'] ? ' hidden' : '' ) : ''; ?>><?php echo $e( $short( $f['lb'], 30 ) ); ?></button><?php endforeach; ?>
      </div>
      <?php endif; ?>
      <?php foreach ( $fl as $f ) : ?>
      <div class="floor<?php echo $f === $first ? ' on' : ''; ?>" id="mb-<?php echo (int) $f['i']; ?>">
        <?php $hs = apply_filters( 'hh_floor_hotspots', array(), $f['img'], get_the_ID() ); ?>
        <a class="plan" href="<?php echo esc_url( $url( $f['img'], 'full' ) ); ?>"><?php if ( $hs ) : ?><span class="hs-box"><?php endif; ?><img src="<?php echo esc_url( $url( $f['img'], 'large' ) ); ?>" alt="<?php echo esc_attr( $alt( $f['img'] ) ); ?>" loading="lazy" decoding="async"><?php if ( $hs ) : ?><svg class="hs" viewBox="0 0 1000 1000" preserveAspectRatio="none" aria-hidden="false"><?php foreach ( $hs as $h ) : $to = $ly_map[ $h[0] . '|' . $h[1] ] ?? ''; $nm = 'Căn ' . $h[1] . ' tháp ' . $h[0]; ?><g class="hs-u" tabindex="0" role="button"<?php echo $to ? ' data-ly="' . esc_attr( $to ) . '" data-ly-toa="' . esc_attr( $h[0] ) . '"' : ' data-hs-form="' . esc_attr( $nm ) . '"'; ?>><title><?php echo $e( $nm . ( $to ? ' – xem layout' : ' – nhận layout căn này' ) ); ?></title><polygon points="<?php echo esc_attr( $h[2] ); ?>"/></g><?php endforeach; ?></svg></span><?php endif; ?></a>
        <p class="plan-cap"><?php echo $e( ( $f['toa'] ? 'Tòa ' . $f['toa'] . ' · ' : '' ) . $f['lb'] ); ?> · <?php echo $hs ? $e( 'bấm vào từng căn để xem layout' ) : 'bấm để phóng to.'; ?></p>
      </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php if ( isset( $nav['loai-can'] ) ) : ?>
<!-- LOẠI CĂN -->
<section id="loai-can" aria-labelledby="h-lc">
  <div class="container">
    <span class="eyebrow">Loại sản phẩm</span>
    <h2 class="title" id="h-lc">Các loại sản phẩm <em><?php echo $e( $short_name ); ?></em></h2>
    <?php if ( $m( 'hh_p_unit_area' ) ) : ?><p class="lead"><?php echo $e( $m( 'hh_p_unit_area' ) ); ?>.<?php echo array_filter( wp_list_pluck( $units, 'img' ) ) ? ' Bấm vào ảnh để xem mặt bằng lớn.' : ''; ?></p><?php endif; ?>
    <?php if ( $units ) : ?>
    <div class="units<?php echo count( $units ) > 4 && 0 !== count( $units ) % 3 ? ' units-c' : ''; ?>"<?php echo 4 === count( $units ) ? ' style="grid-template-columns:repeat(2,1fr)"' : ( count( $units ) < 3 ? ' style="grid-template-columns:repeat(' . count( $units ) . ',minmax(0,420px))"' : '' ); ?>>
      <?php foreach ( $units as $u ) : ?>
      <article class="unit rv">
        <?php if ( $u['img'] ) : ?><a class="pic" href="<?php echo esc_url( $url( $u['img'], 'full' ) ); ?>"><img src="<?php echo esc_url( $url( $u['img'], 'medium_large' ) ?: $url( $u['img'], 'full' ) ); ?>" alt="<?php echo esc_attr( $alt( $u['img'] ) ); ?>" loading="lazy" decoding="async"></a><?php endif; ?>
        <div class="body">
          <h3><?php echo $e( $u['name'] . ( $u['area'] ? ' · ' . $u['area'] : '' ) ); ?></h3>
          <?php if ( $u['bed'] ) : ?><div class="meta"><span><?php echo $e( is_numeric( $u['bed'] ) ? $u['bed'] . ' phòng ngủ' : $u['bed'] ); ?></span></div><?php endif; ?>
          <?php if ( $u['price'] ) : ?><div class="price"><?php echo $e( $u['price'] ); ?></div><?php endif; ?>
          <?php if ( ! $info_only ) : ?><a class="btn btn-navy" href="#dang-ky" data-type="<?php echo esc_attr( $u['name'] ); ?>">Nhận giá căn này</a><?php endif; ?>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php if ( $ly ) : ?>
      <h3 class="ly-h">Layout từng loại căn</h3>
      <?php $ly_first = $ly[0]; ?>
      <?php if ( $ly_toas ) : ?>
      <div class="tabs tabs-toa" role="tablist" aria-label="Chọn tòa">
        <?php foreach ( $ly_toas as $t ) : ?><button class="tab-toa<?php echo $t === $ly_first['toa'] ? ' on' : ''; ?>" type="button" data-toa="<?php echo esc_attr( $t ); ?>">Tháp <?php echo $e( $t ); ?> <small><?php echo (int) count( array_filter( $ly, static fn( $f ) => $f['toa'] === $t ) ); ?> loại căn</small></button><?php endforeach; ?>
      </div>
      <?php endif; ?>
      <div class="tabs" role="tablist">
        <?php foreach ( $ly as $f ) : ?><button class="tab<?php echo $f === $ly_first ? ' on' : ''; ?>" type="button" data-floor="lc-<?php echo (int) $f['i']; ?>"<?php echo $ly_toas ? ' data-toa="' . esc_attr( $f['toa'] ) . '"' . ( $f['toa'] !== $ly_first['toa'] ? ' hidden' : '' ) : ''; ?>><?php echo $e( $f['lb'] ); ?></button><?php endforeach; ?>
      </div>
      <?php foreach ( $ly as $f ) : ?>
      <div class="floor<?php echo $f === $ly_first ? ' on' : ''; ?>" id="lc-<?php echo (int) $f['i']; ?>">
        <a class="plan" href="<?php echo esc_url( $url( $f['img'], 'full' ) ); ?>"><img src="<?php echo esc_url( $url( $f['img'], 'large' ) ); ?>" alt="<?php echo esc_attr( $alt( $f['img'] ) ); ?>" loading="lazy" decoding="async"></a>
        <p class="plan-cap"><?php echo $e( ( $f['toa'] ? 'Tháp ' . $f['toa'] . ' · ' : '' ) . $f['lb'] ); ?> · bấm để phóng to.</p>
      </div>
      <?php endforeach; ?>
    <?php endif; ?>
    <?php foreach ( $other_products as $p ) : ?>
      <h3 style="font-family:'Playfair Display',serif;font-size:24px;margin:28px 0 0"><?php echo $e( $p['label'] ); ?></h3>
      <?php if ( $p['desc'] ) : ?><p class="note" style="font-size:15px"><?php echo $e( $p['desc'] ); ?></p><?php endif; ?>
      <div class="tbl-wrap"><table class="tbl"><thead><tr><?php foreach ( $p['cols'] as $c ) : ?><th><?php echo $e( $c ); ?></th><?php endforeach; ?></tr></thead><tbody>
        <?php foreach ( $p['rows'] as $r ) : ?><tr><?php foreach ( $r as $c ) : ?><td><?php echo $e( $c ); ?></td><?php endforeach; ?></tr><?php endforeach; ?>
      </tbody></table></div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php if ( $interior ) : ?>
<!-- NỘI THẤT CĂN MẪU -->
<section id="noi-that" style="background:#fff" aria-labelledby="h-nt">
  <div class="container">
    <?php if ( $int_bg ) : ?>
    <span class="eyebrow">Tiêu chuẩn bàn giao</span>
    <h2 class="title" id="h-nt">Nội thất bàn giao <em><?php echo $e( $short_name ); ?></em></h2>
    <?php $nt_std = (string) $m( 'hh_p_handover_std' ); $nt_long = mb_strlen( $nt_std ) > 140 || ( function_exists( 'hoanghiep_std_kw' ) && hoanghiep_std_kw( $nt_std )['cards'] ); ?>
    <p class="lead"><?php echo $nt_long ? 'Phối cảnh vật liệu, thiết bị bàn giao theo tài liệu chủ đầu tư. Danh mục bàn giao từng phòng có hình minh họa ở mục <a href="#phap-ly">Tiêu chuẩn bàn giao</a>.' : $e( $nt_std ?: 'Phối cảnh vật liệu, thiết bị bàn giao theo tài liệu chủ đầu tư.' ); // phpcs:ignore ?> Đồ rời, trang trí trong ảnh chỉ để minh họa.</p>
    <?php else : ?>
    <span class="eyebrow">Nội thất căn mẫu</span>
    <h2 class="title" id="h-nt">Căn hộ mẫu <em><?php echo $e( $short_name ); ?></em></h2>
    <p class="lead">Phối cảnh nội thất căn hộ mẫu của chủ đầu tư. Bàn giao thực tế theo tiêu chuẩn của từng loại căn; đồ rời, trang trí trong ảnh chỉ để minh họa.</p>
    <?php endif; ?>
    <div class="interior">
      <?php foreach ( array_slice( $interior, 0, 9 ) as $i => $img ) { echo $card( $img, $cap( $img ), 0 === $i ); } // phpcs:ignore ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ( isset( $nav['bang-gia'] ) ) : ?>
<!-- BẢNG GIÁ -->
<section id="bang-gia" aria-labelledby="h-bg">
  <div class="container">
    <span class="eyebrow"><?php echo $resale ? 'Giá chuyển nhượng' : 'Giá bán tham khảo'; ?></span>
    <h2 class="title" id="h-bg"><?php echo $resale ? 'Giá chuyển nhượng <em>' . $e( $short( $m( 'hh_p_resale_price' ) ?: 'theo từng căn', 40 ) ) . '</em>' : ( $m( 'hh_p_price_from' ) ? 'Giá <em>' . $e( mb_strtolower( hh_project_price( $id ) ) ) . '</em>' . ( $m( 'hh_p_price_m2' ) ? ', khoảng ' . $e( preg_match( '/\d[\d.,]*\s*(?:[–-]\s*\d[\d.,]*\s*)?triệu\s*\/\s*m²/u', $m( 'hh_p_price_m2' ), $pm ) ? $pm[0] : preg_replace( '/^khoảng\s+/iu', '', $m( 'hh_p_price_m2' ) ) ) : '' ) : 'Bảng giá <em>' . $e( $short_name ) . '</em>' ); // phpcs:ignore ?></h2>
    <?php if ( $price_tbl ) : ?>
    <?php
    // Ghi chú giống nhau ở mọi dòng → ghi một lần dưới bảng, giá là cột cuối (nổi bật).
    $pt_notes = array_values( array_unique( array_map( static fn( $r ) => trim( (string) ( $r[3] ?? '' ) ), $price_tbl ) ) );
    $pt_one   = 1 === count( $pt_notes ) ? $pt_notes[0] : null;
    ?>
    <div class="tbl-wrap"><table class="tbl">
      <thead><tr><th>Sản phẩm</th><th>Diện tích</th><th>Giá tham khảo</th><?php if ( null === $pt_one ) : ?><th>Ghi chú</th><?php endif; ?></tr></thead>
      <tbody><?php foreach ( $price_tbl as $r ) : ?><tr><td><?php echo $e( $r[0] ?? '' ); ?></td><td class="num"><?php echo $e( $r[1] ?? '' ); ?></td><td class="num gia"><?php echo $e( $r[2] ?? '' ); ?></td><?php if ( null === $pt_one ) : ?><td class="ghi-chu"><?php echo $e( $r[3] ?? '' ); ?></td><?php endif; ?></tr><?php endforeach; ?></tbody>
    </table></div>
    <?php if ( $pt_one ) : ?><p class="note"><?php echo $e( $pt_one ); ?>.</p><?php endif; ?>
    <?php endif; ?>
    <?php
    // Ví dụ giá sau ưu đãi (1 dòng: Căn | Giá niêm yết | Giá sau ưu đãi | Ghi chú) – con số trước / sau đặt cạnh nhau.
    $pex = array_map( 'trim', explode( '|', $m( 'hh_p_price_example' ) ) );
    ?>
    <?php if ( count( $pex ) >= 3 ) : ?>
    <div class="price-ex rv">
      <span class="price-ex__tag">Ví dụ thực tế · <?php echo $e( $pex[0] ); ?></span>
      <div class="price-ex__nums"><div><small>Giá niêm yết</small><s><?php echo $e( $pex[1] ); ?></s></div><i aria-hidden="true">→</i><div><small>Còn khoảng</small><b><?php echo $e( $pex[2] ); ?></b></div></div>
      <?php if ( ! empty( $pex[3] ) ) : ?><p><?php echo $e( $pex[3] ); ?></p><?php endif; ?>
    </div>
    <?php endif; ?>
    <?php
    // Giỏ hàng đang mở bán (anh Hiệp 02/12/2026): chỉ các dòng sản phẩm tiêu biểu + "giá chỉ từ", KHÔNG hiện mã căn – dòng bắt đầu bằng mã căn (VD "VU8-18") bị bỏ qua.
    $gio = array_values( array_filter( hh_table( 'hh_p_hot_units', 5 ), static fn( $r ) => '' !== trim( (string) ( $r[0] ?? '' ) ) && ! preg_match( '/^[A-ZĐ]{1,5}\d*-\d+/u', trim( (string) $r[0] ) ) ) );
    ?>
    <?php if ( $gio ) : ?>
    <div class="gio-hang rv" id="gio-hang" style="margin-top:28px">
      <h3 style="margin:0 0 6px"><?php echo $e( $m( 'hh_p_hot_title' ) ?: 'Giỏ hàng đang mở bán' ); ?></h3>
      <p class="note" style="margin:0 0 12px">Một số dòng sản phẩm tiêu biểu trong giỏ hàng – mã căn, vị trí và giá từng căn Hiệp gửi riêng qua Zalo.</p>
      <div class="tbl-wrap"><table class="tbl">
        <thead><tr><th>Dòng sản phẩm</th><th>Khu</th><th>Diện tích đất</th><th>Ghi chú</th></tr></thead>
        <tbody><?php foreach ( $gio as $r ) : ?><tr><td><?php echo $e( $r[0] ?? '' ); ?></td><td><?php echo $e( $r[1] ?? '' ); ?></td><td class="num"><?php echo $e( $r[3] ?? '' ); ?></td><td class="ghi-chu"><?php echo $e( $r[4] ?? '' ); ?></td></tr><?php endforeach; ?></tbody>
      </table></div>
      <?php if ( ! $info_only ) : ?><p style="margin:12px 0 0"><a class="btn btn-gold" href="#dang-ky">Nhận bảng hàng đầy đủ qua Zalo</a></p><?php endif; ?>
    </div>
    <?php endif; ?>
    <p class="note">Giá tham khảo, chưa trừ chiết khấu; giá và căn còn trống thay đổi theo đợt – để lại số, Hoàng Hiệp gửi bảng giá cập nhật qua Zalo.</p>
  </div>
</section>
<?php endif; ?>

<?php if ( isset( $nav['gia-khu-vuc'] ) ) : ?>
<!-- CẬP NHẬT GIÁ KHU VỰC -->
<section id="gia-khu-vuc" style="background:#fff" aria-labelledby="h-gkv">
  <div class="container">
    <span class="eyebrow">Cập nhật giá khu vực<?php echo '' !== $price_log[0][0] ? ' · ' . $e( $price_log[0][0] ) : ''; ?></span>
    <h2 class="title" id="h-gkv">Giá bất động sản quanh <em><?php echo $e( $short_name ); ?></em></h2>
    <div class="tbl-wrap"><table class="tbl">
      <thead><tr><th>Ngày</th><th>Khu vực / sản phẩm</th><th>Giá tham khảo</th><th>Ghi chú</th></tr></thead>
      <tbody><?php foreach ( $price_log as $r ) : ?><tr><td class="num"><?php echo $e( $r[0] ); ?></td><td><?php echo $e( $r[1] ); ?></td><td class="num gia"><?php echo $e( $r[2] ); ?></td><td class="ghi-chu"><?php echo $e( $r[3] ); ?></td></tr><?php endforeach; ?></tbody>
    </table></div>
    <p class="note">Giá do Hoàng Hiệp tổng hợp từ thị trường để khách tham khảo, không phải chào bán căn cụ thể; giá thực tế thay đổi theo từng căn và từng ngày.</p>
<?php if ( ! $info_only ) : ?>
    <div class="acts" style="margin-top:18px;display:flex;gap:12px;flex-wrap:wrap">
      <a class="btn btn-gold js-zalo" href="<?php echo esc_url( $zalo ); ?>" target="_blank" rel="noopener">Hỏi giá thực tế qua Zalo</a>
      <a class="btn" href="tel:0904567009" style="border:1px solid var(--line);color:var(--navy)">Gọi <?php echo $e( $phone ); ?></a>
    </div>
<?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php if ( isset( $nav['giao-dich'] ) ) : ?>
<?php
$mk     = function_exists( 'hh_project_market' ) ? hh_project_market( $id ) : array( 'ban' => array( 'count' => 0, 'range' => '' ), 'thue' => array( 'count' => 0, 'range' => '' ) );
// Giá tham khảo tách theo dòng ("1PN – 2PN khoảng …; 3PN …") để đọc như bảng nhỏ.
$gd_rows = static function ( $txt ) {
	$txt = trim( preg_replace( '/^\s*(giá\s+)?(chuyển nhượng|cho\s+thuê|thuê)\s*:\s*/iu', '', (string) $txt ) );
	return '' === $txt ? array() : array_values( array_filter( array_map( static fn( $r ) => hh_ucfirst( trim( $r, " .\t" ) ), preg_split( '/;\s*/u', $txt ) ) ) );
};
$gd_rent = $gd_rows( $m( 'hh_p_rent_price' ) );
$gd_sell = $gd_rows( $m( 'hh_p_resale_price' ) );
// Ảnh đầu khối: chỉ ảnh thật / phối cảnh trong Thư viện, bỏ ảnh thẻ tự tạo (tên có "anh-dai-dien", "the-", "bia") – không có thì nền màu.
$gd_real = array_values( array_filter( $gallery, static fn( $i ) => ! preg_match( '/anh-dai-dien|the-tin|bia-|placeholder|-card/i', (string) get_attached_file( $i ) ) ) );
$gd_img1 = $gd_real[0] ?? 0;
$gd_img2 = $gd_real[1] ?? ( $gd_real[0] ?? 0 );
$gd_link = static fn( $need, $title, $txt, $cls = 'btn btn-gold gd-btn' ) => '<a class="' . esc_attr( $cls ) . '" href="#dang-ky" data-need="' . esc_attr( $need ) . '" data-title="' . esc_attr( $title ) . '">' . esc_html( $txt ) . ' →</a>';
?>
<!-- THUÊ · MUA BÁN (dự án đã / đang bàn giao) -->
<section id="giao-dich" aria-labelledby="h-gd">
  <div class="container">
    <span class="eyebrow">Cho thuê · Chuyển nhượng</span>
    <h2 class="title" id="h-gd">Thuê, mua bán lại căn <em><?php echo $e( $short_name ); ?></em></h2>
    <p class="lead">Dự án đã bàn giao – Hoàng Hiệp nhận cả hai phía: tìm căn cho khách thuê, khách mua lại và nhận gửi cho thuê, ký gửi bán cho chủ nhà. Chọn đúng nhu cầu, Hiệp gửi danh sách hoặc gọi lại trong ngày.</p>
    <div class="gd2">
      <div class="gd2-p gd2-khach rv">
        <div class="gd2-hd"<?php echo $gd_img1 ? ' style="background-image:url(' . esc_url( $url( $gd_img1, 'large' ) ) . ')"' : ''; ?>><span>Dành cho khách</span><b>Tìm căn thuê · mua lại</b></div>
        <div class="gd2-bd">
          <div class="gd2-blk">
            <h3><i aria-hidden="true">🔑</i> Thuê căn <?php echo $e( $short_name ); ?></h3>
            <?php if ( $mk['thue']['count'] ) : ?><p class="gd2-live"><?php echo (int) $mk['thue']['count']; ?> căn đang cho thuê<?php echo $mk['thue']['range'] ? ' · ' . $e( $mk['thue']['range'] ) : ''; ?></p><?php endif; ?>
            <?php if ( $gd_rent ) : ?><ul class="gd2-price"><?php foreach ( $gd_rent as $r ) : ?><li><?php echo $e( $r ); ?></li><?php endforeach; ?></ul><?php else : ?><p class="gd2-note">Căn trống theo loại căn, nội thất, thời hạn thuê – hẹn xem nhà theo lịch của bạn.</p><?php endif; ?>
            <?php echo $gd_link( 'Cần thuê căn ' . $short_name, 'Nhận căn cho thuê ' . $short_name, 'Nhận căn cho thuê' ); // phpcs:ignore ?>
          </div>
          <div class="gd2-blk">
            <h3><i aria-hidden="true">🏠</i> Mua lại căn <?php echo $e( $short_name ); ?></h3>
            <?php if ( $mk['ban']['count'] ) : ?><p class="gd2-live"><?php echo (int) $mk['ban']['count']; ?> căn đang chuyển nhượng<?php echo $mk['ban']['range'] ? ' · ' . $e( $mk['ban']['range'] ) : ''; ?></p><?php endif; ?>
            <?php if ( $gd_sell ) : ?><ul class="gd2-price"><?php foreach ( $gd_sell as $r ) : ?><li><?php echo $e( $r ); ?></li><?php endforeach; ?></ul><?php else : ?><p class="gd2-note">Căn chuyển nhượng giá thật, kiểm tra sổ hồng, hỗ trợ đặt cọc, công chứng, sang tên.</p><?php endif; ?>
            <?php echo $gd_link( 'Cần mua lại căn ' . $short_name, 'Nhận căn đang bán ' . $short_name, 'Nhận căn đang bán' ); // phpcs:ignore ?>
          </div>
        </div>
      </div>
      <div class="gd2-p gd2-chu rv">
        <div class="gd2-hd"<?php echo $gd_img2 ? ' style="background-image:url(' . esc_url( $url( $gd_img2, 'large' ) ) . ')"' : ''; ?>><span>Dành cho chủ nhà</span><b>Gửi cho thuê · ký gửi bán</b></div>
        <div class="gd2-bd">
          <ol class="gd2-steps">
            <li><b>Định giá sát thị trường</b><span>Theo giao dịch, tin rao cùng dự án, cùng loại căn.</span></li>
            <li><b>Chụp ảnh, đăng tin</b><span>Đăng trên hiephoangmt.com – không công khai tên, số điện thoại chủ nhà.</span></li>
            <li><b>Lọc khách, dẫn xem</b><span>Chỉ dẫn khách có nhu cầu thật, theo lịch của chủ nhà.</span></li>
            <li><b>Hợp đồng, thủ tục</b><span>Hợp đồng thuê; hoặc đặt cọc, công chứng, thuế, sang tên khi bán.</span></li>
          </ol>
          <div class="gd2-acts">
            <?php echo $gd_link( 'Có căn ' . $short_name . ' cần cho thuê', 'Gửi căn cho thuê ' . $short_name, 'Gửi căn cho thuê', 'btn btn-gold gd-btn' ); // phpcs:ignore ?>
            <?php echo $gd_link( 'Có căn ' . $short_name . ' cần bán', 'Ký gửi bán căn ' . $short_name, 'Ký gửi bán căn', 'btn gd-btn gd2-ghost' ); // phpcs:ignore ?>
          </div>
          <p class="gd2-need">Gửi kèm: loại căn, diện tích, tầng – hướng, nội thất, giá mong muốn; căn có đang cho thuê hay trong hợp đồng với đơn vị vận hành không.</p>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ( isset( $nav['thanh-toan'] ) ) : ?>
<!-- THANH TOÁN -->
<section id="thanh-toan" style="background:#fff" aria-labelledby="h-tt">
  <div class="container">
    <span class="eyebrow">Chính sách & thanh toán</span>
    <h2 class="title" id="h-tt">Chính sách bán hàng <em><?php echo $e( $short_name ); ?></em></h2>
    <?php
    // Mỗi ưu đãi có con số → thẻ số lớn (khách lướt là thấy); dòng tiêu đề / ghi chú giữ dạng chữ.
    $pol_cards = array();
    $pol_text  = array();
    foreach ( $policy as $pl ) {
    	$pl = trim( preg_replace( '/^[•\-–]\s*/u', '', $pl ) );
    	if ( ! preg_match( '/:\s*$/u', $pl ) && preg_match_all( '/(\d+(?:[.,]\d+)?)\s*(%(?:\s*\/\s*năm)?|triệu|tỷ|tháng|năm|chỉ vàng)/iu', $pl, $mm, PREG_SET_ORDER ) ) {
    		$t           = end( $mm );
    		$pol_cards[] = array( $t[1] . ( '%' === $t[2][0] ? str_replace( ' ', '', $t[2] ) : ' ' . $t[2] ), $pl );
    	} else {
    		$pol_text[] = $pl;
    	}
    }
    $pol_head = $pol_text && preg_match( '/:\s*$/u', $pol_text[0] ) ? array_shift( $pol_text ) : '';
    ?>
    <?php if ( $pol_head ) : ?><p class="pol-head"><?php echo $e( rtrim( $pol_head, ': ' ) ); ?></p><?php endif; ?>
    <?php if ( $pol_cards ) : ?><div class="pol-grid rv"><?php foreach ( $pol_cards as list( $num, $txt ) ) : ?><div><b><?php echo $e( $num ); ?></b><span><?php echo $e( $txt ); ?></span></div><?php endforeach; ?></div><?php endif; ?>
    <?php if ( $pol_text ) : ?><ul class="list-ok rv" style="margin-top:16px"><?php foreach ( $pol_text as $pl ) : ?><li><?php echo $e( $pl ); ?></li><?php endforeach; ?></ul><?php endif; ?>
    <?php if ( $payment && function_exists( 'hh_payment_schedule' ) && count( array_filter( $payment, static fn( $r ) => false !== strpos( (string) ( $r[1] ?? '' ), ' · ' ) ) ) >= 2 ) : ?>
    <div style="margin-top:18px"><?php hh_payment_schedule( $payment ); // Lịch thanh toán từng phương án: đợt – tháng – mốc, cộng dồn. ?></div>
    <?php elseif ( $payment ) : ?>
    <div class="tbl-wrap"><table class="tbl">
      <thead><tr><th>Đợt</th><th>Thời điểm</th><th>Tỷ lệ</th></tr></thead>
      <tbody><?php foreach ( $payment as $r ) : ?><tr><?php foreach ( $r as $c ) : ?><td><?php echo $e( $c ); ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody>
    </table></div>
    <?php endif; ?>
    <?php
    $loan = array_filter(
		array(
			$m( 'hh_p_loan_ratio' ) ? array( $m( 'hh_p_loan_ratio' ) . ( is_numeric( $m( 'hh_p_loan_ratio' ) ) ? '%' : '' ), 'tỷ lệ vay tối đa' ) : null,
			$m( 'hh_p_loan_zero_months' ) ? array( $m( 'hh_p_loan_zero_months' ) . ' tháng', 'hỗ trợ lãi suất 0%' ) : null,
			$m( 'hh_p_loan_grace' ) ? array( $m( 'hh_p_loan_grace' ) . ( is_numeric( $m( 'hh_p_loan_grace' ) ) ? ' tháng' : '' ), 'ân hạn nợ gốc' ) : null,
			$m( 'hh_p_loan_bank' ) ? array( $short( $m( 'hh_p_loan_bank' ), 24 ), 'ngân hàng cho vay' ) : null,
		)
    );
    ?>
    <?php if ( count( $loan ) >= 2 ) : ?>
    <div class="loan rv"><?php foreach ( $loan as list( $b, $s ) ) : ?><div><b><?php echo $e( $b ); ?></b><span><?php echo $e( $s ); ?></span></div><?php endforeach; ?></div>
    <?php elseif ( $m( 'hh_p_loan' ) ) : ?>
    <div class="std"><b>Hỗ trợ vay ngân hàng</b><br><?php echo nl2br( $e( $m( 'hh_p_loan' ) ) ); // phpcs:ignore ?></div>
    <?php endif; ?>
    <p class="note">Theo chính sách bán hàng chủ đầu tư gần nhất; chính sách thay đổi theo đợt – liên hệ để nhận chính sách đang áp dụng.</p>
  </div>
</section>
<?php endif; ?>

<?php if ( isset( $nav['phap-ly'] ) ) : ?>
<!-- PHÁP LÝ -->
<section id="phap-ly" aria-labelledby="h-pl">
  <div class="container">
    <div class="split" style="align-items:start">
      <div>
        <span class="eyebrow">Pháp lý & tiến độ</span>
        <h2 class="title" id="h-pl">Pháp lý <em><?php echo $e( $short_name ); ?></em></h2>
        <?php if ( $m( 'hh_p_legal' ) || $m( 'hh_p_ownership' ) ) : ?>
        <div class="legal-box rv"><?php if ( $m( 'hh_p_ownership' ) ) : ?><b><?php echo $e( $m( 'hh_p_ownership' ) ); ?></b><br><?php endif; ?><?php echo $e( $m( 'hh_p_legal' ) ); ?></div>
        <?php endif; ?>
        <?php $std_kw = $m( 'hh_p_handover_std' ) && function_exists( 'hoanghiep_std_kw' ) ? hoanghiep_std_kw( $m( 'hh_p_handover_std' ) ) : array( 'intro' => '', 'cards' => array() ); // Tách theo khu bằng từ khóa (28/11/2026). ?>
        <?php $std_wide = mb_strlen( $m( 'hh_p_handover_std' ) ) > 300 || $std_kw['cards']; // Tiêu chuẩn bàn giao dài hoặc tách được thẻ: để hết chiều ngang dưới hai cột. ?>
        <?php if ( $m( 'hh_p_handover_std' ) && ! $std_wide ) : ?><div class="std"><b>Tiêu chuẩn bàn giao</b><br><?php echo $e( $m( 'hh_p_handover_std' ) ); ?></div><?php endif; ?>
        <?php if ( ! $info_only ) : ?><p class="note">Bản sao văn bản pháp lý: nhắn Zalo <?php echo $e( $phone ); ?> để nhận.</p><?php endif; ?>
        <?php if ( $progress && count( $progress ) < 3 ) : ?>
        <div class="vband rv" style="margin-top:18px;grid-template-columns:<?php echo 1 === count( $progress ) ? '1fr' : '1fr 1fr'; ?>"><?php foreach ( $progress as $img ) { echo $card( $img, $cap( $img ), true ); } // phpcs:ignore ?></div>
        <?php endif; ?>
      </div>
      <?php if ( $timeline[0] ) : ?>
      <ol class="timeline rv">
        <?php $last = count( $timeline[0] ) - 1; foreach ( $timeline[0] as $i => list( $t, $txt ) ) : ?>
          <li<?php echo $i < $last || preg_match( '/^đã/iu', $txt ) ? ' class="ok"' : ''; ?>><b><?php echo $e( $t ); ?></b><span><?php echo $e( $txt ); ?></span></li>
        <?php endforeach; ?>
      </ol>
      <?php endif; ?>
    </div>
    <?php
    // Tiêu chuẩn bàn giao dài: tách theo khu ("Bếp: …", "Phòng tắm: …") thành thẻ có hình minh họa; đủ 3 khu trở lên mới dùng thẻ.
    $std_cards = array();
    $std_intro = '';
    if ( $std_wide ) {
        foreach ( preg_split( '/(?<=[.!])\s+(?=\p{Lu})/u', trim( $m( 'hh_p_handover_std' ) ) ) as $sent ) {
            $sent = rtrim( trim( $sent ), '.' );
            $lb   = '';
            $body = $sent;
            if ( preg_match( '/^([^:]{2,80}):\s*(.+)$/u', $sent, $x ) ) {
                if ( mb_strlen( $x[1] ) <= 30 ) {
                    list( , $lb, $body ) = $x;
                } else {
                    $std_intro = $x[1];
                    $body      = $x[2];
                }
            }
            $low = mb_strtolower( $lb . ' ' . $body );
            $ic  = preg_match( '/bếp/u', $mb = mb_strtolower( $lb ) ) ? 'bep' : ( preg_match( '/tắm|vệ sinh|wc/u', $mb ) ? 'tam' : ( preg_match( '/ban công|lô gia|logia/u', $mb ) ? 'bancong' : ( preg_match( '/phòng khách|phòng ngủ/u', $low ) ? 'khach' : ( preg_match( '/smart home|nhà thông minh/u', $low ) && '' === $lb ? 'smart' : 'chung' ) ) ) );
            if ( '' === $lb ) {
                $lb = array( 'smart' => 'Nhà thông minh', 'khach' => 'Phòng khách, phòng ngủ', 'chung' => 'Hoàn thiện chung' )[ $ic ] ?? 'Hoàn thiện chung';
            }
            $items = array_values( array_filter( array_map( static fn( $t ) => hh_ucfirst( trim( $t ) ), preg_split( '/;\s*/u', $body ) ) ) );
            if ( 1 === count( $items ) && '' !== $lb && ! in_array( $ic, array( 'smart', 'khach', 'chung' ), true ) ) {
                $parts = preg_split( '/,\s*(?![^(]*\))/u', $items[0] ); // Tách theo dấu phẩy ngoài ngoặc: "Bếp: tủ…, mặt đá…, chậu inox".
                if ( count( $parts ) >= 3 ) {
                    $items = array_map( static fn( $t ) => hh_ucfirst( trim( $t ) ), $parts );
                }
            }
            if ( 1 === count( $items ) && preg_match( '/^(Hệ thống Smart Home)\s+(.+)$/u', $items[0], $y ) ) {
                $items = array( $y[1], hh_ucfirst( $y[2] ) );
            }
            $std_cards[] = array( 'lb' => $lb, 'ic' => $ic, 'items' => $items );
        }
        if ( count( $std_cards ) < 3 ) {
            $std_cards = array();
        }
        // Không có nhãn khu rõ ràng ("Bếp: …") → tách theo từ khóa từng hạng mục (anh Hiệp 28/11/2026: mọi dự án đều có hình minh họa).
        if ( ! $std_cards && $std_kw['cards'] ) {
            $std_cards = $std_kw['cards'];
            $std_intro = $std_kw['intro'];
        }
        // Trang EN / KO: chỉ dùng thẻ khi mọi ý đã có bản dịch, không thì giữ đoạn văn (đã dịch sẵn nguyên đoạn).
        if ( $std_cards && function_exists( 'hh_tl' ) && hh_tl() && function_exists( 'hh_tl_text' ) ) {
            foreach ( $std_cards as $c ) {
                foreach ( array_merge( array( $c['lb'] ), $c['items'] ) as $t ) {
                    if ( '' === hh_tl_text( $t ) ) {
                        $std_cards = array();
                        break 2;
                    }
                }
            }
        }
    }
    $std_svg = array(
        'khach'   => '<path d="M5 18v-5a2 2 0 0 1 2-2h18a2 2 0 0 1 2 2v5"/><path d="M3 18h26v6H3z"/><path d="M6 24v3M26 24v3"/><path d="M9 11V8h14v3"/>',
        'bep'     => '<path d="M4 14h24v13H4z"/><path d="M4 18h24"/><circle cx="11" cy="22.5" r="1.6"/><circle cx="21" cy="22.5" r="1.6"/><path d="M10 9c0-2 2-2 2-4M16 9c0-2 2-2 2-4M22 9c0-2 2-2 2-4"/>',
        'tam'     => '<path d="M3 16h26v3a7 7 0 0 1-7 7H10a7 7 0 0 1-7-7z"/><path d="M7 16V7a3 3 0 0 1 6 0"/><path d="M11 26l-1 3M21 26l1 3"/><path d="M16 9l-1.5 2M19 10l-1.5 2"/>',
        'bancong' => '<path d="M4 15h24"/><path d="M4 27h24"/><path d="M7 15v12M12 15v12M16 15v12M20 15v12M25 15v12"/><path d="M9 15V5h14v10"/><path d="M16 5v10"/>',
        'smart'   => '<rect x="9" y="3" width="14" height="26" rx="3"/><path d="M14 25h4"/><path d="M12.5 13.5a5 5 0 0 1 7 0M14.5 16a2.2 2.2 0 0 1 3 0"/><circle cx="16" cy="18.5" r=".8"/>',
        'chung'   => '<path d="M5 13L16 4l11 9v14H5z"/><path d="M12 27v-8h8v8"/><path d="M11 15l3 3 6-6"/>',
    );
    ?>
    <?php if ( $std_cards ) : ?>
    <div class="std-wrap rv" style="margin-top:26px">
      <h3 class="std-h">Tiêu chuẩn bàn giao</h3>
      <?php if ( $std_intro ) : ?><p class="note std-intro"><?php echo $e( $std_intro ); ?>.</p><?php endif; ?>
      <div class="std-cards std-n<?php echo (int) count( $std_cards ); ?>">
        <?php foreach ( $std_cards as $c ) : ?>
        <?php $art = function_exists( 'hoanghiep_bg_illus' ) ? hoanghiep_bg_illus( $c['ic'], $c['items'] )['svg'] : ''; ?>
        <div class="std-card<?php echo $art ? ' has-art' : ''; ?>">
          <?php if ( $art ) : ?><div class="std-pic"><?php echo $art; // phpcs:ignore WordPress.Security.EscapeOutput -- SVG cố định trong theme. ?></div><?php else : ?><span class="std-ic" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><?php echo $std_svg[ $c['ic'] ]; // phpcs:ignore WordPress.Security.EscapeOutput -- SVG cố định. ?></svg></span><?php endif; ?>
          <div class="std-txt">
          <b><?php echo $e( $c['lb'] ); ?></b>
          <ol><?php foreach ( $c['items'] as $it ) : ?><li><?php echo $e( $it ); ?></li><?php endforeach; ?></ol>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <p class="note">Hình vẽ minh họa vị trí từng hạng mục, không phải ảnh căn hộ thực tế; vật liệu, thiết bị bàn giao theo hợp đồng mua bán từng căn.</p>
    </div>
    <?php elseif ( $std_wide ) : ?><div class="std" style="margin-top:22px"><b>Tiêu chuẩn bàn giao</b><br><?php echo $e( $m( 'hh_p_handover_std' ) ); ?></div><?php endif; ?>
    <?php if ( count( $progress ) >= 3 ) : ?>
    <div class="grid3" style="margin-top:26px"><?php foreach ( $full_rows( $progress, 3, 6 ) as $img ) { echo $card( $img, $cap( $img ) ); } // phpcs:ignore ?></div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php if ( isset( $nav['thu-vien'] ) ) : ?>
<!-- THƯ VIỆN -->
<section id="thu-vien" style="background:#fff" aria-labelledby="h-tv">
  <div class="container">
    <span class="eyebrow">Thư viện ảnh</span>
    <h2 class="title" id="h-tv"><?php echo $e( $short_name ); ?> <em>qua hình ảnh</em></h2>
    <?php
    // Album kiểu Facebook: bố cục tự theo số ảnh (1–9), từ 10 ảnh hiện 9 ô + "+N"; ảnh còn lại xem trong lightbox.
    $g_html = array();
    foreach ( array_values( $gallery ) as $img ) {
      $c = $card( $img, '', empty( $g_html ) );
      if ( '' !== $c ) {
        $g_html[] = $c;
      }
    }
    $gt = count( $g_html );
    foreach ( $g_html as $i => $c ) {
      $cls = 'card-img fb-album__item' . ( $i >= 9 ? ' is-hidden' : '' );
      $c   = str_replace( '<a class="card-img"', '<a class="' . $cls . '" data-lightbox="thu-vien"', $c );
      if ( 8 === $i && $gt > 9 ) {
        $c = str_replace( '</a>', '<span class="fb-album__more">+' . ( $gt - 9 ) . '</span></a>', $c );
      }
      $g_html[ $i ] = $c;
    }
    ?>
    <div class="gallery fb-album" data-layout="<?php echo (int) min( $gt, 9 ); ?>" data-count="<?php echo (int) $gt; ?>" role="group" aria-label="<?php echo esc_attr( 'Thư viện ảnh ' . $short_name ); ?>">
      <?php echo implode( '', $g_html ); // phpcs:ignore ?>
    </div>
    <?php if ( $gt > 1 ) : ?>
    <button type="button" class="fb-album__all" data-album-open="thu-vien">Xem toàn bộ album (<?php echo (int) $gt; ?> ảnh)</button>
    <?php endif; ?>
    <p class="note">Ảnh phối cảnh, minh họa của chủ đầu tư; ảnh thực tế có ghi chú riêng.</p>
  </div>
</section>
<?php endif; ?>

<?php if ( $news ) : ?>
<!-- TIN TỨC -->
<section id="tin-tuc" aria-labelledby="h-tt2">
  <div class="container">
    <span class="eyebrow">Tin tức</span>
    <h2 class="title" id="h-tt2">Tin mới về <em><?php echo $e( $short_name ); ?></em></h2>
    <div class="news">
      <?php foreach ( $news as $nid ) : ?>
        <a class="kid" href="<?php echo esc_url( get_permalink( $nid ) ); ?>">
          <?php if ( has_post_thumbnail( $nid ) ) : ?><img src="<?php echo esc_url( (string) get_the_post_thumbnail_url( $nid, 'medium_large' ) ); ?>" alt="" loading="lazy" decoding="async"><?php endif; ?>
          <div><small><?php echo $e( get_the_date( 'd/m/Y', $nid ) ); ?></small><b style="font-size:17px"><?php echo $e( get_the_title( $nid ) ); ?></b></div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- HỎI ĐÁP -->
<section class="faq" id="hoi-dap" style="background:#fff" aria-labelledby="h-hd">
  <div class="container">
    <span class="eyebrow">Hỏi đáp</span>
    <h2 class="title" id="h-hd">Khách hay hỏi về <em><?php echo $e( $short_name ); ?></em></h2>
    <?php if ( $faq ) : ?>
    <?php $half = (int) ceil( count( $faq ) / 2 ); ?>
    <div class="faq-cols">
      <?php foreach ( array( array_slice( $faq, 0, $half ), array_slice( $faq, $half ) ) as $col ) : ?>
      <div><?php foreach ( $col as list( $q, $a ) ) : ?><details><summary><?php echo $e( $q ); ?></summary><p><?php echo $e( $a ); ?></p></details><?php endforeach; ?></div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php if ( '' !== $content ) : ?>
    <details class="intro-more"><summary>Đọc giới thiệu đầy đủ về <?php echo $e( $title ); ?></summary><div class="content"><?php echo apply_filters( 'the_content', $content ); // phpcs:ignore WordPress.Security.EscapeOutput -- nội dung bài viết. ?></div></details>
    <?php endif; ?>
  </div>
</section>

<!-- ĐĂNG KÝ – con số ưu đãi + chính sách đang áp dụng + form (07/11/2026) -->
<?php
$cta_pol = array();
foreach ( $policy as $pl ) {
	$pl = trim( preg_replace( '/^[•\-\*\s]+/u', '', $pl ) );
	if ( '' !== $pl && ! preg_match( '/:\s*$/u', $pl ) && mb_strlen( $pl ) < 140 ) {
		$cta_pol[] = $pl;
	}
}
$cta_pol   = array_slice( $cta_pol, 0, 4 );
$cta_title = $m( 'hh_p_offer_title' );
$cta_get   = $resale ? array( 'Danh sách căn đang bán, giá thật', 'Kiểm tra sổ, định giá căn', 'Hẹn xem nhà trong tuần' ) : array( 'Bảng giá từng căn, từng tầng', 'Phiếu tính giá theo phương án thanh toán', 'Căn đẹp còn trống, chính sách mới nhất' );
?>
<?php if ( $info_only ) : ?>
<section id="dang-ky" aria-labelledby="h-info">
  <div class="container">
    <h2 class="title" id="h-info">Thông tin tham khảo</h2>
    <p class="note">Trang này chỉ tổng hợp thông tin công khai về <?php echo $e( $short_name ); ?> để anh chị tham khảo. Hoàng Hiệp không phân phối nhà ở xã hội. Hồ sơ đăng ký mua, thuê nộp trực tiếp cho chủ đầu tư theo thông báo của Sở Xây dựng TP Đà Nẵng.</p>
  </div>
</section>
<?php else : ?>
<section class="cta cta-offer" id="dang-ky" aria-labelledby="h-cta">
  <?php if ( $hero ) : ?><img class="bg" src="<?php echo esc_url( $url( $hero, 'large' ) ); ?>" alt="" loading="lazy" decoding="async"><?php endif; ?>
  <div class="container">
    <div class="rv">
      <span class="eyebrow cta-tag"><?php echo $resale ? 'Giỏ hàng chuyển nhượng' : 'Ưu đãi đang áp dụng'; ?> · cập nhật <?php echo $e( wp_date( 'm/Y' ) ); ?></span>
      <h2 class="title" id="h-cta"><?php echo $cta_title ? $e( $cta_title ) : ( $resale ? 'Danh sách căn đang bán' : 'Bảng giá &amp; chính sách' ); ?> <em style="color:var(--gold2)"><?php echo $e( $short_name ); ?></em></h2>
      <?php if ( $stats ) : ?>
      <div class="cta-stats"><?php foreach ( $stats as list( $num, $lb ) ) : ?><div><b><?php echo $e( $num ); ?></b><span><?php echo $e( $lb ); ?></span></div><?php endforeach; ?></div>
      <?php endif; ?>
      <?php if ( $cta_pol ) : ?>
      <ul class="cta-pol"><?php foreach ( $cta_pol as $pl ) : ?><li><?php echo $e( $pl ); ?></li><?php endforeach; ?></ul>
      <?php else : ?>
      <ul class="cta-pol">
        <?php if ( $resale ) : ?><li>Căn chuyển nhượng, cho thuê mới nhất kèm giá thật</li><li>Định giá, kiểm tra sổ hồng trước khi giao dịch</li><li>Nhận ký gửi bán, cho thuê căn của bạn</li>
        <?php else : ?><li>Chính sách chiết khấu đang áp dụng của chủ đầu tư</li><li>So sánh phương án: thanh toán sớm, giãn tiến độ, vay ngân hàng</li><li>Mặt bằng, pháp lý dự án; hẹn đi xem dự án, nhà mẫu</li><?php endif; ?>
      </ul>
      <?php endif; ?>
      <div class="advisor"><div class="av">H</div><div><b>Hoàng Hiệp</b><span>Tư vấn bất động sản Đà Nẵng · trực tiếp, không qua tổng đài<br>Zalo/Hotline: <a href="<?php echo esc_url( $zalo ); ?>" target="_blank" rel="noopener" class="js-zalo"><?php echo $e( $phone ); ?></a></span></div></div>
    </div>
    <form class="form-card lead-form rv" data-form="<?php echo esc_attr( ( $resale ? 'Nhận danh sách căn ' : 'Nhận bảng giá ' ) . $short_name ); ?>" aria-labelledby="f-title">
      <span class="form-badge">Miễn phí · gửi qua Zalo trong 15 phút</span>
      <h3 id="f-title"><?php echo $e( ( $resale ? 'Nhận danh sách căn ' : 'Nhận bảng giá ' ) . $short_name ); ?></h3>
      <ul class="form-get"><?php foreach ( $cta_get as $g ) : ?><li><?php echo $e( $g ); ?></li><?php endforeach; ?></ul>
      <div class="field"><label for="f-name">Họ và tên</label><input id="f-name" name="name" placeholder="Họ và tên *" autocomplete="name" required></div>
      <div class="field"><label for="f-phone">Số điện thoại</label><input id="f-phone" name="phone" type="tel" inputmode="tel" placeholder="Số Zalo / điện thoại *" autocomplete="tel" required pattern="[0-9 +.]{9,14}"></div>
      <?php if ( $handed ) : ?><div class="field"><label for="f-need">Nhu cầu</label><select id="f-need" name="need"><option value="">Nhu cầu của anh/chị</option><?php foreach ( array( 'Cần thuê căn ' . $short_name, 'Cần mua lại căn ' . $short_name, 'Có căn ' . $short_name . ' cần cho thuê', 'Có căn ' . $short_name . ' cần bán', 'Nhận thông tin dự án ' . $short_name ) as $nd ) : ?><option><?php echo $e( $nd ); ?></option><?php endforeach; ?></select></div><?php endif; ?>
      <?php if ( $form_opts ) : ?><div class="field"><label for="f-type">Loại sản phẩm quan tâm</label><select id="f-type" name="type"><option value="">Loại sản phẩm quan tâm</option><?php foreach ( array_unique( $form_opts ) as $o ) : ?><option><?php echo $e( $o ); ?></option><?php endforeach; ?></select></div><?php endif; ?>
      <button class="btn btn-gold" type="submit"><?php echo $resale ? 'Nhận danh sách căn qua Zalo' : 'Nhận bảng giá &amp; chính sách qua Zalo'; ?> →</button>
      <p class="form-safe">Thông tin chỉ dùng để Hoàng Hiệp tư vấn, không chia sẻ cho bên khác.</p>
      <div class="ok-msg" role="status">Cảm ơn anh/chị! Hoàng Hiệp sẽ gửi thông tin qua Zalo sớm nhất.</div>
    </form>
  </div>
</section>
<?php endif; ?>
<?php // Dự án con: không liệt kê các dự án khác cùng tổ hợp để khách không bị sao nhãng (anh Hiệp 28/11/2026). ?>
<?php
// Dòng phụ thanh bám đáy: ưu tiên ưu đãi (chiết khấu, giá từ), viết thành câu tự nhiên.
$bar_num = '';
foreach ( $stats as list( $num, $lb ) ) {
	$l = mb_strtolower( $lb );
	if ( false !== strpos( $l, 'chiết khấu' ) ) {
		$bar_num = 'Chiết khấu đến ' . $num;
		break;
	}
	if ( false !== strpos( $l, 'giá' ) && ! $bar_num ) {
		$bar_num = 'Giá từ ' . preg_replace( '/^từ\s*/iu', '', $num );
	}
}
if ( ! $bar_num && $stats ) {
	$l       = mb_strtolower( $stats[0][1] );
	$bar_num = 'số căn' === $l ? $stats[0][0] . ' căn hộ' : $stats[0][1] . ': ' . $stats[0][0];
}
?>
<?php if ( ! $info_only ) : ?>
<a class="stick-cta" href="#dang-ky" hidden><span><b><?php echo $e( $short_name ); ?></b><?php if ( $bar_num ) : ?><small><?php echo $e( $bar_num ); ?></small><?php endif; ?></span><em><?php echo $resale ? 'Nhận danh sách căn' : 'Nhận bảng giá'; ?></em></a>
<script>
// Thanh "Nhận bảng giá" bám đáy màn hình: hiện khi đã cuộn qua phần đầu, ẩn khi khung đăng ký đang hiện.
(function(){var bar=document.querySelector('.stick-cta'),cta=document.getElementById('dang-ky');if(!bar||!cta)return;var inCta=false;
if('IntersectionObserver' in window){new IntersectionObserver(function(es){inCta=es[0].isIntersecting;upd();},{threshold:.15}).observe(cta);}
function upd(){bar.hidden=inCta||window.scrollY<window.innerHeight*0.9;}
addEventListener('scroll',upd,{passive:true});upd();})();
</script>
<?php endif; ?>
</main>

<footer class="foot">
  <div class="container"><?php echo $e( $title . ( $m( 'hh_p_address' ) ? ' – ' . $m( 'hh_p_address' ) : '' ) ); ?>. Thông tin, hình ảnh tổng hợp từ tài liệu chủ đầu tư, mang tính tham khảo; giá và chính sách có thể thay đổi. <?php if ( ! $info_only ) : ?>Tư vấn: Hoàng Hiệp – <?php echo $e( $phone ); ?>. <?php endif; ?><a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color:var(--gold2)">← Về trang chủ</a> · <a href="<?php echo esc_url( home_url( '/du-an/' ) ); ?>" style="color:var(--gold2)">Xem các dự án khác</a> <br><a class="foot-fb" href="<?php echo esc_url( function_exists( 'hoanghiep_opt' ) && hoanghiep_opt( 'hh_facebook' ) ? hoanghiep_opt( 'hh_facebook' ) : 'https://www.facebook.com/hiephoangmt' ); ?>" target="_blank" rel="noopener">Theo dõi Hoàng Hiệp trên Facebook</a></div>
</footer>

<?php if ( ! $info_only ) : ?><div class="float"><?php if ( function_exists( 'hh_tl' ) && hh_tl() ) : ?><a class="wa" href="<?php echo esc_url( hoanghiep_whatsapp_url() ); ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?php echo hoanghiep_whatsapp_icon(); // phpcs:ignore ?></a><?php endif; ?><a class="zl js-zalo" href="<?php echo esc_url( $zalo ); ?>" target="_blank" rel="noopener" aria-label="Nhắn Zalo">Zalo</a><a class="call" href="tel:0904567009" aria-label="Gọi <?php echo esc_attr( $phone ); ?>">Gọi</a></div><?php endif; ?>
<div class="lb" id="lb" role="dialog" aria-modal="true" aria-label="Xem ảnh"><button type="button" aria-label="Đóng">×</button><img alt=""></div>
<div class="tv" id="tv" role="dialog" aria-modal="true" aria-label="Tham quan trực tuyến" hidden><div class="tv-bar"><b></b><a href="#" target="_blank" rel="noopener">Mở tab mới ↗</a><button type="button" aria-label="Đóng">×</button></div><iframe title="Tham quan trực tuyến" allow="fullscreen; xr-spatial-tracking; gyroscope; accelerometer; autoplay" allowfullscreen loading="lazy"></iframe></div>
<script>
// Xem 4D / 360 ngay trong trang (khung toàn màn hình), không chuyển sang web khác. Nút Quay lại trên điện thoại cũng đóng khung.
(function(){var tv=document.getElementById('tv');if(!tv)return;var fr=tv.querySelector('iframe'),t=tv.querySelector('b'),ext=tv.querySelector('a'),open=false;
function close(back){if(!open)return;open=false;tv.hidden=true;fr.src='about:blank';document.documentElement.style.overflow='';if(back&&history.state&&history.state.hhTour)history.back();}
document.querySelectorAll('a.tour[data-tour]').forEach(function(a){a.addEventListener('click',function(e){e.preventDefault();t.textContent=a.dataset.title||'';ext.href=a.dataset.tour;fr.src=a.dataset.tour;tv.hidden=false;open=true;document.documentElement.style.overflow='hidden';try{history.pushState({hhTour:1},'');}catch(x){}});});
tv.querySelector('button').addEventListener('click',function(){close(true);});
addEventListener('popstate',function(){close(false);});
addEventListener('keydown',function(e){if('Escape'===e.key)close(true);});})();
</script>

<script>
(function(){
  var io='IntersectionObserver' in window?new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target);}});},{rootMargin:'0px 0px -8% 0px'}):null;
  document.querySelectorAll('.rv').forEach(function(el){io?io.observe(el):el.classList.add('in');});
  // Tab theo tầng: mỗi nhóm tab chỉ đổi khung trong cùng mục.
  document.querySelectorAll('.tab').forEach(function(b){b.addEventListener('click',function(){
    var sec=b.closest('section');
    sec.querySelectorAll('.tab').forEach(function(x){x.classList.toggle('on',x===b);});
    sec.querySelectorAll('.floor').forEach(function(f){f.classList.toggle('on',f.id===b.dataset.floor);});
  });});
  // Mặt bằng chia theo tòa: chọn tòa → hiện các tầng của tòa đó, mở tầng đầu tiên.
  document.querySelectorAll('.tab-toa').forEach(function(b){b.addEventListener('click',function(){
    var sec=b.closest('section'),first=null;
    sec.querySelectorAll('.tab-toa').forEach(function(x){x.classList.toggle('on',x===b);});
    sec.querySelectorAll('.tab[data-toa]').forEach(function(t){var on=t.dataset.toa===b.dataset.toa;t.hidden=!on;if(on&&!first)first=t;});
    if(first)first.click();
  });});
  // Vùng bấm căn trên mặt bằng tầng: mở layout căn (đổi tháp, chọn tab, cuộn tới); căn chưa có layout → form nhận layout.
  document.querySelectorAll('.hs-u').forEach(function(g){function go(e){e.preventDefault();e.stopPropagation();var id=g.getAttribute('data-ly');
    if(id){var box=document.getElementById(id);if(!box)return;var sec=box.closest('section'),t=g.getAttribute('data-ly-toa');
      var bt=t?sec.querySelector('.tab-toa[data-toa="'+t+'"]'):null;if(bt&&!bt.classList.contains('on'))bt.click();
      var tb=sec.querySelector('.tab[data-floor="'+id+'"]');if(tb)tb.click();box.scrollIntoView({behavior:'smooth',block:'center'});return;}
    var f=document.getElementById('dang-ky');if(f){var s=document.getElementById('f-type');if(s){for(var i=0;i<s.options.length;i++){if(s.options[i].text===g.getAttribute('data-hs-form'))s.selectedIndex=i;}}f.scrollIntoView({behavior:'smooth'});}}
    g.addEventListener('click',go);g.addEventListener('keydown',function(e){if(e.key==='Enter'||e.key===' ')go(e);});});
  // Lightbox: ảnh trong album (data-lightbox) có nút trước/sau, số thứ tự, phím ← → và vuốt trên điện thoại.
  var lb=document.getElementById('lb'),li=lb.querySelector('img'),set=[],at=0,tx=null;
  var nav=document.createElement('div');nav.className='lb-nav';nav.innerHTML='<button type="button" class="lb-prev" aria-label="Ảnh trước">‹</button><span class="lb-count"></span><button type="button" class="lb-next" aria-label="Ảnh sau">›</button>';lb.appendChild(nav);
  function show(i){if(!set.length)return;at=(i+set.length)%set.length;var a=set[at];li.src=a.getAttribute('href');li.alt=(a.querySelector('img')||{}).alt||'';nav.querySelector('.lb-count').textContent=(at+1)+' / '+set.length;}
  function openA(a){var g=a.dataset.lightbox;set=g?[].slice.call(document.querySelectorAll('a[data-lightbox="'+g+'"]')):[a];nav.hidden=set.length<2;show(Math.max(0,set.indexOf(a)));lb.classList.add('on');}
  document.addEventListener('click',function(e){var b=e.target.closest('[data-album-open]');if(b){var f=document.querySelector('a[data-lightbox="'+b.dataset.albumOpen+'"]');if(f)openA(f);return;}var a=e.target.closest('a.card-img,a.pic,a.plan');if(!a)return;e.preventDefault();openA(a);});
  lb.addEventListener('click',function(e){if(e.target.closest('.lb-prev')){show(at-1);return;}if(e.target.closest('.lb-next')){show(at+1);return;}if(e.target!==li&&!e.target.closest('.lb-nav')){lb.classList.remove('on');}});
  lb.addEventListener('touchstart',function(e){tx=e.touches[0].clientX;},{passive:true});
  lb.addEventListener('touchend',function(e){if(null===tx||set.length<2)return;var d=e.changedTouches[0].clientX-tx;tx=null;if(Math.abs(d)>40)show(at+(d<0?1:-1));},{passive:true});
  document.addEventListener('keydown',function(e){if(!lb.classList.contains('on'))return;if(e.key==='Escape')lb.classList.remove('on');else if(e.key==='ArrowLeft')show(at-1);else if(e.key==='ArrowRight')show(at+1);});
  document.querySelectorAll('[data-type]').forEach(function(a){a.addEventListener('click',function(){var s=document.getElementById('f-type');if(s){for(var i=0;i<s.options.length;i++){if(s.options[i].text===a.dataset.type){s.selectedIndex=i;}}}});});
  document.querySelectorAll('.gd-btn').forEach(function(b){b.addEventListener('click',function(){var n=document.getElementById('f-need');if(n){n.value=b.getAttribute('data-need');}var t=document.getElementById('f-title');if(t&&b.getAttribute('data-title')){t.textContent=b.getAttribute('data-title');}var fm=t?t.closest('form'):null;if(fm){fm.setAttribute('data-form',b.getAttribute('data-title'));}setTimeout(function(){var p=document.getElementById('f-name');if(p)p.focus({preventScroll:true});},600);});});
  document.querySelectorAll('.lead-form').forEach(function(f){f.addEventListener('submit',function(e){e.preventDefault();if(!f.checkValidity()){f.reportValidity();return;}var m=f.querySelector('.ok-msg');if(m)m.style.display='block';f.querySelector('button[type=submit]').disabled=true;});});
  var links=[].slice.call(document.querySelectorAll('.nav a[href^="#"]'));
  var secs=links.map(function(a){return document.querySelector(a.getAttribute('href'));});
  window.addEventListener('scroll',function(){var y=window.scrollY+120,cur=-1;secs.forEach(function(s,i){if(s&&s.offsetTop<=y)cur=i;});links.forEach(function(a,i){a.classList.toggle('on',i===cur);});},{passive:true});
})();
</script>
