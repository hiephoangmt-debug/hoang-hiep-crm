<?php
/**
 * Penthouse Spana Tower: ô "Con số nổi bật" theo chính sách 01/2027 – chiết khấu cộng dồn tối đa 13%
 * (quà tặng an cư 3% + không vay 5% + thanh toán sớm 95% thêm 5%, chậm nhất 25/01/2027). Trước đó ô tự rút số lớn nhất
 * của một dòng (5%) nên hiện "Chiết khấu tối đa 5%" và thanh đáy "Chiết khấu đến 5%".
 * NHÁP: chưa require trong hh-crm.php / packaging cho tới khi anh Hiệp trả lời "đăng".
 */

defined( 'ABSPATH' ) || exit;

function hh_penthouse_spana_stats_01_2027() {
	return "13% | Chiết khấu cộng dồn tối đa\n70% | Ngân hàng cho vay\n22 tháng | Hỗ trợ lãi suất\n52 | Số căn";
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		foreach ( $projects as $i => $p ) {
			if ( 'penthouse-spana-tower' === ( $p['slug'] ?? '' ) && empty( $p['meta']['hh_p_offer_stats'] ) ) {
				$projects[ $i ]['meta']['hh_p_offer_stats'] = hh_penthouse_spana_stats_01_2027();
			}
		}
		return $projects;
	},
	54
);

// Ghi một lần trên web (chỉ khi ô đang trống – không đè số anh Hiệp tự nhập).
add_action(
	'init',
	static function () {
		if ( get_option( 'hh_penthouse_spana_stats_01_2027' ) ) {
			return;
		}
		$found = get_posts( array( 'post_type' => 'du-an', 'name' => 'penthouse-spana-tower', 'post_status' => 'any', 'numberposts' => 1 ) );
		if ( $found && '' === trim( (string) get_post_meta( $found[0]->ID, 'hh_p_offer_stats', true ) ) ) {
			update_post_meta( $found[0]->ID, 'hh_p_offer_stats', hh_penthouse_spana_stats_01_2027() );
			if ( function_exists( 'hh_cache_purge_ids' ) ) {
				hh_cache_purge_ids( array( $found[0]->ID ), 'số nổi bật penthouse Spana 01/2027' );
			}
		}
		update_option( 'hh_penthouse_spana_stats_01_2027', 1, false );
	},
	132
);
