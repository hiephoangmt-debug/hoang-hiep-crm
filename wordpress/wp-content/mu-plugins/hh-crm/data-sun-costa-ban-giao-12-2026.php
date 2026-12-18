<?php
/**
 * Sun Costa Residence – 15 ảnh thực tế căn hộ hoàn thiện bàn giao anh Hiệp gửi 17–18/12/2026
 * ("2 màu chủ đạo sẽ là màu xanh lá và màu vàng"). Thêm vào thư viện ảnh + điền tiêu chuẩn bàn giao nếu đang trống.
 * NHÁP: chưa require, chờ anh Hiệp trả lời "đăng".
 */

defined( 'ABSPATH' ) || exit;

function hh_costa_bg_1226_slugs() {
	return array( 'sun-costa-residence' );
}

function hh_costa_bg_1226_lines() {
	$f = static fn( $n, $alt ) => "plugin:img/sun-costa-residence/sun-costa-ban-giao-12-2026-$n.jpg | $alt (ảnh thực tế 12/2026) | thư viện";
	return array(
		$f( 'phong-khach-tuong-xanh', 'Phòng khách căn hộ Sun Costa Residence hoàn thiện bàn giao, tường nhấn xanh lá, sàn vân gỗ' ),
		$f( 'phong-khach-tran-dieu-hoa', 'Phòng khách Sun Costa: trần thạch cao, đèn âm trần, điều hòa âm trần nối ống gió' ),
		$f( 'phong-ngu-tuong-xanh-cua-kinh', 'Phòng ngủ Sun Costa Residence với mảng tường xanh lá và cửa kính khung nhôm lớn' ),
		$f( 'phong-ngu-cua-so', 'Phòng ngủ căn hộ Sun Costa hoàn thiện, cửa sổ kính lớn' ),
		$f( 'phong-ngu-cua-ban-cong', 'Phòng ngủ Sun Costa Residence, cửa kính ra ban công' ),
		$f( 'phong-ngu-phu', 'Phòng ngủ phụ căn hộ Sun Costa Residence bàn giao' ),
		$f( 'hanh-lang-cua-vao', 'Lối vào căn hộ Sun Costa, sàn vân gỗ và len chân tường gỗ' ),
		$f( 'tu-bep-xanh-trang', 'Tủ bếp trên dưới màu xanh lá – trắng trong căn hộ Sun Costa Residence' ),
		$f( 'bep-chau-doi-bep-tu', 'Bếp căn hộ Sun Costa: mặt đá, chậu rửa đôi và bếp từ' ),
		$f( 'mat-da-bep', 'Mặt đá bếp căn hộ Sun Costa Residence' ),
		$f( 'chau-rua-inox-doi', 'Chậu rửa inox hai hộc trong bếp căn hộ Sun Costa' ),
		$f( 'lavabo-guong-vien-xanh', 'Phòng tắm Sun Costa: lavabo đặt trên tủ gỗ, gương viền xanh lá, vách kính tắm đứng' ),
		$f( 'phong-tam-vach-kinh', 'Phòng tắm căn hộ Sun Costa Residence với vách kính tắm đứng' ),
		$f( 'sen-tam-cay', 'Sen cây trong khu tắm đứng vách kính, căn hộ Sun Costa' ),
		$f( 'phong-ve-sinh', 'Phòng vệ sinh Sun Costa Residence: gạch thẻ trắng ốp tường, bồn cầu liền khối' ),
	);
}

function hh_costa_bg_1226_std() {
	return 'Bàn giao hoàn thiện liền tường (theo ảnh thực tế căn hộ 12/2026): sàn vân gỗ, trần thạch cao đèn âm trần, điều hòa âm trần, tủ bếp trên dưới mặt đá có bếp từ và chậu rửa inox đôi, phòng tắm vách kính tắm đứng, sen cây, lavabo trên tủ gỗ, bồn cầu liền khối. Hai màu nhấn chủ đạo xanh lá và vàng. Danh mục vật tư chính thức theo hợp đồng mua bán.';
}

function hh_costa_bg_1226_merge_links( $cur ) {
	$add = array_filter( hh_costa_bg_1226_lines(), static fn( $l ) => false === strpos( (string) $cur, explode( ' | ', $l )[0] ) );
	return $add ? trim( $cur . "\n" . implode( "\n", $add ) ) : $cur;
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		foreach ( $projects as $i => $p ) {
			if ( ! in_array( $p['slug'] ?? '', hh_costa_bg_1226_slugs(), true ) ) {
				continue;
			}
			$projects[ $i ]['meta']['hh_p_image_links'] = hh_costa_bg_1226_merge_links( (string) ( $p['meta']['hh_p_image_links'] ?? '' ) );
			if ( '' === trim( (string) ( $p['meta']['hh_p_handover_std'] ?? '' ) ) ) {
				$projects[ $i ]['meta']['hh_p_handover_std'] = hh_costa_bg_1226_std();
			}
		}
		return $projects;
	},
	99
);

function hh_costa_bg_1226_apply() {
	if ( get_option( 'hh_costa_bg_1226b' ) ) {
		return;
	}
	$ids = array();
	foreach ( hh_costa_bg_1226_slugs() as $slug ) {
		$p = get_page_by_path( $slug, OBJECT, 'du-an' );
		if ( ! $p ) {
			continue;
		}
		$links = (string) get_post_meta( $p->ID, 'hh_p_image_links', true );
		$new   = hh_costa_bg_1226_merge_links( $links );
		if ( $new !== $links ) {
			update_post_meta( $p->ID, 'hh_p_image_links', $new );
			if ( function_exists( 'hh_img_links_queue' ) ) {
				hh_img_links_queue( $p->ID );
			}
		}
		if ( '' === trim( (string) get_post_meta( $p->ID, 'hh_p_handover_std', true ) ) ) {
			update_post_meta( $p->ID, 'hh_p_handover_std', hh_costa_bg_1226_std() );
		}
		$ids[] = $p->ID;
	}
	update_option( 'hh_costa_bg_1226b', 1, false );
	if ( $ids && function_exists( 'hh_cache_purge_ids' ) ) {
		hh_cache_purge_ids( $ids, 'ảnh bàn giao Sun Costa 12/2026' );
	}
}
add_action( 'init', 'hh_costa_bg_1226_apply', 99 );
