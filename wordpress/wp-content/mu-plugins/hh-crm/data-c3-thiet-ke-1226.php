<?php
/**
 * Tòa C3 Capital Square – mô tả thiết kế viết lại thành từng dòng "Nhãn | Nội dung" (10/12/2026, anh Hiệp:
 * "số nhiều sắp xếp sao nhìn đẹp dễ nhìn nhất"). Trang landing tự hiện thành bảng gọn 2 cột.
 * Bản nhập dữ liệu chỉ điền ô trống, nên cập nhật một lần giá trị đang có trên web.
 */

defined( 'ABSPATH' ) || exit;

function hh_c3_thiet_ke_1226_apply() {
	if ( get_option( 'hh_c3_thiet_ke_1226' ) ) {
		return;
	}
	$p = get_page_by_path( 'capital-square-toa-c3', OBJECT, 'du-an' );
	if ( ! $p ) {
		return;
	}
	$new = '';
	foreach ( (array) hh_project_dataset() as $row ) {
		if ( 'capital-square-toa-c3' === ( $row['slug'] ?? '' ) ) {
			$new = (string) ( $row['meta']['hh_p_design_desc'] ?? '' );
			break;
		}
	}
	if ( '' === $new || false === strpos( $new, ' | ' ) ) {
		return;
	}
	update_post_meta( $p->ID, 'hh_p_design_desc', $new );
	update_option( 'hh_c3_thiet_ke_1226', 1, false );
	do_action( 'litespeed_purge_all' );
}
add_action( 'init', 'hh_c3_thiet_ke_1226_apply', 99 );
