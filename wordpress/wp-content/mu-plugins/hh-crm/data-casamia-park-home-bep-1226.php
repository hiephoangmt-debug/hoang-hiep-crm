<?php
/**
 * Casamia Balanca – 4 ảnh bếp Park Home (quầy bếp cong ốp gạch thẻ đỏ đất nung), CĐT công bố 14/12/2026.
 * Thêm vào thư viện ảnh dự án (một lần) + dataset.
 */

defined( 'ABSPATH' ) || exit;

function hh_casamia_ph_bep_1226_images() {
	$f = static fn( $n, $alt, $title ) => "plugin:img/casamia-balanca/casamia-balanca-$n.jpg | $alt | thu-vien | $title";
	return array(
		$f( 'park-home-quay-bep-gach-the-do', 'Bếp Park Home Casamia Balanca: tủ gỗ, kệ treo và quầy đảo cong ốp gạch thẻ đỏ đất nung (phối cảnh chủ đầu tư)', 'Bếp Park Home' ),
		$f( 'park-home-quay-bep-view-vuon', 'Quầy bếp gạch thẻ đỏ đất nung Park Home nhìn ra vườn qua vách kính (phối cảnh chủ đầu tư)', 'Quầy bếp view vườn' ),
		$f( 'park-home-quay-bep-duong-cong', 'Đường cong quầy bếp Park Home ốp gạch thẻ thủ công, mặt đá sáng màu (ảnh chủ đầu tư)', 'Đường cong quầy bếp' ),
		$f( 'park-home-bep-gia-dinh', 'Gia đình nấu ăn bên quầy đảo gạch thẻ trong bếp Park Home Casamia Balanca (ảnh chủ đầu tư)', 'Bếp gia đình Park Home' ),
	);
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		foreach ( $projects as $i => $p ) {
			if ( 'casamia-balanca-hoi-an' !== ( $p['slug'] ?? '' ) ) {
				continue;
			}
			$cur = (string) ( $projects[ $i ]['meta']['hh_p_image_links'] ?? '' );
			$projects[ $i ]['meta']['hh_p_image_links'] = trim( $cur . "\n" . implode( "\n", hh_casamia_ph_bep_1226_images() ) );
		}
		return $projects;
	},
	110
);

add_action(
	'init',
	static function () {
		if ( get_option( 'hh_casamia_ph_bep_1226' ) ) {
			return;
		}
		$p = get_page_by_path( 'casamia-balanca-hoi-an', OBJECT, 'du-an' );
		if ( ! $p ) {
			return;
		}
		update_option( 'hh_casamia_ph_bep_1226', 1, false );
		$links = (string) get_post_meta( $p->ID, 'hh_p_image_links', true );
		$add   = array_filter( hh_casamia_ph_bep_1226_images(), static fn( $l ) => false === strpos( $links, explode( ' | ', $l )[0] ) );
		if ( $add ) {
			update_post_meta( $p->ID, 'hh_p_image_links', trim( $links . "\n" . implode( "\n", $add ) ) );
			if ( function_exists( 'hh_img_links_queue' ) ) {
				hh_img_links_queue( $p->ID );
			}
		}
		if ( function_exists( 'hh_cache_purge_ids' ) ) {
			hh_cache_purge_ids( array( $p->ID ), 'ảnh bếp Park Home' );
		}
	},
	30
);
