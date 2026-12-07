<?php
/**
 * Newtown Diamond – link tài liệu bán hàng anh Hiệp gửi 07/12/2026 (thư mục Drive: chính sách, vị trí, phối cảnh, mặt bằng,
 * slide đào tạo, căn hộ mẫu, pháp lý, Q&A, hợp đồng). Chỉ đưa vào Tài liệu Khu Sale (đăng nhập), không đăng ra trang công khai.
 * Không lưu thông tin tài khoản chuyển khoản đặt chỗ, không ghi tên đơn vị phân phối.
 */

defined( 'ABSPATH' ) || exit;

function hh_newtown_1226_docs() {
	$d = static fn( $id ) => 'https://drive.google.com/drive/folders/' . $id;
	return array(
		array( 'Newtown Diamond – Chính sách bán hàng', $d( '1ecqgkld9RwSFj-xIJR7dpl5EcHmr1MHx' ), 'Bảng giá & chính sách' ),
		array( 'Newtown Diamond – Vị trí dự án', $d( '1UurbFq2pgjbLpUQUKsr4fK6j1isLrwHz' ), 'Đào tạo dự án' ),
		array( 'Newtown Diamond – Phối cảnh dự án', $d( '1acBEYfamfmcF00CXCAx-p8Qst2lcSSl7' ), 'Hình ảnh & video' ),
		array( 'Newtown Diamond – Mặt bằng', $d( '1Dazcpatrwf_18GFKcictwGaF7T6LXJt5' ), 'Mặt bằng & sản phẩm' ),
		array( 'Newtown Diamond – Slide đào tạo', $d( '14OYydiyQ5K5K6wGRN_oOd52TaDJVzKLh' ), 'Đào tạo dự án' ),
		array( 'Newtown Diamond – Căn hộ mẫu', $d( '1cinWqkpLMuNGIjERGcAWG8cjyg8chgkd' ), 'Hình ảnh & video' ),
		array( 'Newtown Diamond – Pháp lý', $d( '13keBpkIEheVFmb0vLN0kv0JUiG_ZuBuk' ), 'Pháp lý' ),
		array( 'Newtown Diamond – Hỏi đáp (Q&A)', $d( '1Ymp10F7fTnYCbyOlYE0JEJjYNmNReqUW' ), 'Đào tạo dự án' ),
		array( 'Newtown Diamond – Hợp đồng giao dịch', $d( '1UTBSu2nkUn4nNs0QVnfFh8FnzqRJfiOY' ), 'Pháp lý' ),
		array( 'Newtown Diamond – Bảng hàng tòa Diamond + Ruby', 'https://docs.google.com/spreadsheets/d/1onnQxFKji3W1zvxgYoNM_F8Kq_yDeYQ1/edit', 'Bảng giá & chính sách' ),
		array( 'Newtown Diamond – Phiếu tính giá', $d( '1SowDqeoNQ4WgjQKWEM421k7pwyZzYApt' ), 'Bảng giá & chính sách' ),
		array( 'Newtown Diamond – Tài liệu bán hàng', $d( '1UlO0rYKfqW12Ns35y_4wWi_t0f7OOE3N' ), 'Đào tạo dự án' ),
		array( 'Newtown Diamond – Chính sách bán hàng (bộ 2)', $d( '1-Y7P2-N0YD02bjzWr8BNh3rIzOVsv9J7' ), 'Bảng giá & chính sách' ),
		array( 'Newtown Diamond – Hồ sơ mẫu biểu', $d( '1Prjc1rnK1aGZ_VVm6bZ0PyXHxxEoX4jD' ), 'Pháp lý' ),
		array( 'Newtown Diamond – Link tổng hợp', $d( '1pr0D0-sUlNv97C4-s60rtMRP484Wpa0j' ), 'Khác' ),
	);
}

function hh_newtown_1226_apply() {
	if ( get_option( 'hh_newtown_1226b' ) || ! post_type_exists( 'hh-tai-lieu' ) ) {
		return;
	}
	$p = get_page_by_path( 'newtown-diamond-da-nang', OBJECT, 'du-an' );
	if ( ! $p ) {
		return;
	}
	$have  = get_posts( array( 'post_type' => 'hh-tai-lieu', 'post_status' => 'any', 'numberposts' => -1, 'meta_key' => '_hh_doc_project', 'meta_value' => $p->ID, 'fields' => 'ids' ) );
	$links = array_map( static fn( $id ) => (string) get_post_meta( $id, '_hh_doc_link', true ), $have );
	foreach ( hh_newtown_1226_docs() as $d ) {
		if ( in_array( $d[1], $links, true ) ) {
			continue;
		}
		$id = wp_insert_post( array( 'post_type' => 'hh-tai-lieu', 'post_status' => 'publish', 'post_title' => $d[0] ), true );
		if ( is_wp_error( $id ) || ! $id ) {
			continue;
		}
		update_post_meta( $id, '_hh_doc_project', $p->ID );
		update_post_meta( $id, '_hh_doc_group', $d[2] );
		update_post_meta( $id, '_hh_doc_link', $d[1] );
	}
	update_option( 'hh_newtown_1226b', 1, false );
}
add_action( 'init', 'hh_newtown_1226_apply', 120 );
