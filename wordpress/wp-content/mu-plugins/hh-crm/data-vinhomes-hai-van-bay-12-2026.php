<?php
/**
 * Vinhomes Hải Vân Bay – giỏ hàng 12/2026 (bảng hàng anh Hiệp gửi 02/12/2026, hơn 100 căn đang mở bán).
 * Theo ý anh Hiệp: không show nhiều – không mã căn, không bảng giá từng căn; chỉ nêu số lượng giỏ hàng + 6 dòng sản phẩm tiêu biểu,
 * mỗi dòng "giá chỉ từ" (giá gồm VAT và kinh phí bảo trì, tham khảo) để khách thấy hàng nhiều và để lại số nhận bảng hàng đầy đủ.
 * Giỏ hàng thay đổi theo ngày → ghi thẳng một lần vào trang tổng và 3 phân khu (ô giỏ hàng là dữ liệu mở bán, không phải nội dung anh viết tay).
 */

defined( 'ABSPATH' ) || exit;

/** slug => [ tiêu đề khối giỏ hàng, các dòng "Tên dòng | Phân khu | Loại hình | Diện tích | Ghi chú" ]. */
function hh_vhvb_gio_hang_1226() {
	$t = 'cập nhật 02/12/2026';
	return array(
		'vinhomes-hai-van-bay'          => array(
			'Giỏ hàng Vinhomes Hải Vân Bay 12/2026 – hơn 100 căn đang mở bán',
			array(
				'Liền kề 63 m² – vốn thấp nhất | Bạch Vân | Liền kề | 63 m² | Giá chỉ từ khoảng 5,7 tỷ (gồm VAT, KPBT), thanh toán giãn xây',
				'Liền kề 75 – 80 m² nhận thô | Đảo Ngọc | Liền kề | 75 – 80 m² | Nhận thô xây luôn, chỉ từ khoảng 8,6 tỷ',
				'Liền kề xẻ khe 105 – 120 m² | Bạch Vân · Đảo Ngọc · Vịnh Mây | Liền kề xẻ khe | 105 – 120 m² | Lô rộng, chỉ từ khoảng 8,8 tỷ',
				'Liền kề Vịnh Mây 70 – 120 m² | Vịnh Mây | Liền kề | 70 – 120 m² | Giãn xây 18 tháng, chỉ từ khoảng 10,1 tỷ',
				'Liền kề hoàn thiện 70 – 80 m² | Đảo Ngọc | Liền kề hoàn thiện | 70 – 80 m² | Nhận nhà hoàn thiện, khai thác ngay, chỉ từ khoảng 12,1 tỷ',
				'Biệt thự song lập 140 – 176 m² | Bạch Vân | Biệt thự song lập | 140 – 176 m² | Giãn xây 18 tháng, chỉ từ khoảng 11,1 tỷ',
			),
		),
		'vinhomes-hai-van-bay-bach-van' => array(
			'Giỏ hàng Bạch Vân 12/2026 – hàng chục căn liền kề, song lập đang mở bán',
			array(
				'Liền kề 63 m² | Bạch Vân | Liền kề | 63 m² | Vốn thấp nhất dự án, chỉ từ khoảng 5,7 tỷ (gồm VAT, KPBT)',
				'Liền kề 70 – 75 m² | Bạch Vân | Liền kề | 70 – 75 m² | Giãn xây 18 tháng, chỉ từ khoảng 6,0 tỷ',
				'Liền kề 98 – 100 m² | Bạch Vân | Liền kề | 98 – 100 m² | Lô rộng, chỉ từ khoảng 8,0 tỷ',
				'Liền kề xẻ khe 112 m² | Bạch Vân | Liền kề xẻ khe | 112 m² | Chỉ từ khoảng 8,8 tỷ',
				'Song lập 140 m² | Bạch Vân | Biệt thự song lập | 140 m² | Giãn xây 18 tháng, chỉ từ khoảng 11,1 tỷ',
				'Song lập 144 – 176 m² | Bạch Vân | Biệt thự song lập | 144 – 176 m² | Lô lớn, chỉ từ khoảng 15,1 tỷ',
			),
		),
		'vinhomes-hai-van-bay-vinh-may' => array(
			'Giỏ hàng Vịnh Mây 12/2026 – nhiều căn liền kề giãn xây 18 tháng',
			array(
				'Liền kề 70 m² | Vịnh Mây | Liền kề | 70 m² | Giãn xây 18 tháng, chỉ từ khoảng 10,1 tỷ (gồm VAT, KPBT)',
				'Liền kề 80 m² | Vịnh Mây | Liền kề | 80 m² | Nhiều lựa chọn hướng, chỉ từ khoảng 11,2 tỷ',
				'Liền kề áp góc 80 m² | Vịnh Mây | Liền kề áp góc | 80 m² | Hai mặt thoáng, chỉ từ khoảng 12,1 tỷ',
				'Liền kề xẻ khe 105 m² | Vịnh Mây | Liền kề xẻ khe | 105 m² | Lô rộng, chỉ từ khoảng 12,8 tỷ',
				'Liền kề 120 m² | Vịnh Mây | Liền kề | 120 m² | Mặt tiền rộng, chỉ từ khoảng 15,4 tỷ',
			),
		),
		'vinhomes-hai-van-bay-dao-ngoc' => array(
			'Giỏ hàng Đảo Ngọc 12/2026 – nhiều căn nhận thô và hoàn thiện',
			array(
				'Liền kề 75 – 80 m² nhận thô | Đảo Ngọc | Liền kề | 75 – 80 m² | Nhận thô xây luôn, chỉ từ khoảng 8,6 tỷ (gồm VAT, KPBT)',
				'Liền kề 80 m² giãn xây | Đảo Ngọc | Liền kề | 80 m² | Giãn xây 18 tháng, chỉ từ khoảng 10,2 tỷ',
				'Liền kề xẻ khe 105 – 120 m² | Đảo Ngọc | Liền kề xẻ khe | 105 – 120 m² | Chỉ từ khoảng 10,8 tỷ',
				'Liền kề hoàn thiện 70 m² | Đảo Ngọc | Liền kề hoàn thiện | 70 m² | Nhận nhà hoàn thiện, chỉ từ khoảng 12,1 tỷ',
				'Liền kề hoàn thiện nội thất 80 m² | Đảo Ngọc | Liền kề hoàn thiện nội thất | 80 m² | Dọn vào ở ngay, chỉ từ khoảng 14,1 tỷ',
			),
		),
	);
}

function hh_vhvb_gio_hang_1226_apply() {
	if ( get_option( 'hh_vhvb_gio_hang_1226' ) ) {
		return;
	}
	foreach ( hh_vhvb_gio_hang_1226() as $slug => list( $title, $rows ) ) {
		$p = get_page_by_path( $slug, OBJECT, 'du-an' );
		if ( ! $p ) {
			continue;
		}
		update_post_meta( $p->ID, 'hh_p_hot_title', $title );
		update_post_meta( $p->ID, 'hh_p_hot_units', implode( "\n", $rows ) );
		update_post_meta( $p->ID, '_hh_data_touched', time() );
		clean_post_cache( $p->ID );
		do_action( 'litespeed_purge_post', $p->ID );
	}
	update_option( 'hh_vhvb_gio_hang_1226', 1, true );
}
add_action( 'init', 'hh_vhvb_gio_hang_1226_apply', 99 );

// Bộ nhập dữ liệu: dùng giỏ hàng mới (lần nhập lại sau không đưa mã căn cũ trở lại).
add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		$gio = hh_vhvb_gio_hang_1226();
		foreach ( $projects as $i => $p ) {
			$slug = $p['slug'] ?? '';
			if ( ! isset( $gio[ $slug ] ) ) {
				continue;
			}
			foreach ( array( 'hh_p_hot_title' => $gio[ $slug ][0], 'hh_p_hot_units' => implode( "\n", $gio[ $slug ][1] ) ) as $k => $v ) {
				if ( ! empty( $p['meta'][ $k ] ) ) {
					$projects[ $i ]['fix_meta'][ $k ]   = (array) ( $p['fix_meta'][ $k ] ?? array() );
					$projects[ $i ]['fix_meta'][ $k ][] = $p['meta'][ $k ];
				}
				$projects[ $i ]['meta'][ $k ] = $v;
			}
		}
		return $projects;
	},
	120
);
