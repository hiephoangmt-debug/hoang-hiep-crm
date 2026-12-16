<?php
/**
 * NHÁP – Ảnh đại diện mới cho các dự án đang dùng ảnh bìa tự vẽ (quét Google Drive 16/12/2026).
 * Chưa require trong hh-crm.php / packaging – chờ anh Hiệp trả lời "đăng".
 *
 * - Sun Costa Residence: phối cảnh chính thức VTV_PV05 (thư mục "3. HÌNH ẢNH/PHỐI CẢNH"), không logo đơn vị phân phối.
 * - Vista Residence: phối cảnh "EXT_photomontage 3", đã cắt bỏ phần trời có logo dự án.
 * - Times Square: dùng lại phối cảnh hoàng hôn biển Mỹ Khê đã có trong img/times-square (cắt 16:9).
 */

defined( 'ABSPATH' ) || exit;

function hh_dd_drive_1226_map() {
	return array(
		'sun-costa-residence'     => 'plugin:img/sun-costa-residence/sun-costa-residence-anh-dai-dien-drive.jpg | Phối cảnh Sun Costa Residence Đà Nẵng: căn hộ nhìn ra sông Hàn và pháo hoa về đêm | đại diện',
		'vista-residence-da-nang' => 'plugin:img/vista-residence/vista-residence-da-nang-anh-dai-dien-drive.jpg | Phối cảnh tòa căn hộ Vista Residence Đà Nẵng bên trục đường lớn, phía xa vòng quay Sun Wheel | đại diện',
		'times-square-da-nang'    => 'plugin:img/times-square/times-square-da-nang-anh-dai-dien-drive.jpg | Phối cảnh Đà Nẵng Times Square lúc hoàng hôn bên biển Mỹ Khê | đại diện',
	);
}

function hh_dd_drive_1226_merge( $slug, $cur ) {
	$map  = hh_dd_drive_1226_map();
	$line = $map[ $slug ] ?? '';
	if ( '' === $line || false !== strpos( (string) $cur, explode( ' | ', $line )[0] ) ) {
		return (string) $cur;
	}
	return trim( $cur . "\n" . $line );
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		$map = hh_dd_drive_1226_map();
		foreach ( $projects as $i => $p ) {
			$slug = $p['slug'] ?? '';
			if ( isset( $map[ $slug ] ) ) {
				$projects[ $i ]['meta']['hh_p_image_links'] = hh_dd_drive_1226_merge( $slug, (string) ( $p['meta']['hh_p_image_links'] ?? '' ) );
			}
		}
		return $projects;
	},
	99
);

function hh_dd_drive_1226_apply() {
	if ( get_option( 'hh_dd_drive_1226' ) ) {
		return;
	}
	$ids = array();
	foreach ( array_keys( hh_dd_drive_1226_map() ) as $slug ) {
		$p = get_page_by_path( $slug, OBJECT, 'du-an' );
		if ( ! $p ) {
			continue;
		}
		$links = (string) get_post_meta( $p->ID, 'hh_p_image_links', true );
		$new   = hh_dd_drive_1226_merge( $slug, $links );
		if ( $new !== $links ) {
			update_post_meta( $p->ID, 'hh_p_image_links', $new );
			if ( function_exists( 'hh_img_links_queue' ) ) {
				hh_img_links_queue( $p->ID );
			}
		}
		$ids[] = $p->ID;
	}
	update_option( 'hh_dd_drive_1226', 1, false );
	if ( $ids && function_exists( 'hh_cache_purge_ids' ) ) {
		hh_cache_purge_ids( $ids, 'ảnh đại diện từ Drive 12/2026' );
	}
}
add_action( 'init', 'hh_dd_drive_1226_apply', 99 );
