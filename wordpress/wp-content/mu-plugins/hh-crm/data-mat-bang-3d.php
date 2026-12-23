<?php
/**
 * Mặt bằng 3D (bản công khai, chép từ trang CRM – anh Hiệp yêu cầu 22/12/2026).
 * Trình xem ở hh-crm/360/mb3d/: chỉ hiện loại căn + diện tích, nút nhận giá qua Zalo Hoàng Hiệp;
 * không mã căn, không giá, không trạng thái đã bán, không số sale khác.
 * Mỗi dự án thêm 1 nút "Mặt bằng 3D" trong mục Xem 4D / 360 (hh_p_tour_360_more).
 */
defined( 'ABSPATH' ) || exit;

/** slug dự án trên web => mã trình xem. */
function hh_mb3d_map() {
	return array(
		'spana-tower'                         => 'spana',
		's-light-tower'                       => 'slight',
		'cora-tower'                          => 'cora',
		'symphony-5-sun-symphony-residence'   => 'symphony-5',
		'fpt-plaza-4'                         => 'fpt',
		'sun-saphia-residence'                => 'saphia', // tách căn theo màu trên mặt bằng tầng CĐT (23/12/2026)
		'danang-landmark'                     => 'landmark', // vẽ mới từ mặt bằng tầng + vị trí căn đã có trên web
	);
}

function hh_mb3d_line( $pk ) {
	$base = defined( 'HH_CRM_URL' ) ? HH_CRM_URL : '';
	return $base . '360/mb3d/index.html?p=' . $pk . '&embed=1 | Mặt bằng 3D | plugin:img/mat-bang-3d/mat-bang-3d-' . $pk . '.jpg';
}

function hh_mb3d_add( $more, $pk ) {
	$more = (string) $more;
	if ( false !== strpos( $more, '360/mb3d/index.html?p=' . $pk . '&' ) ) {
		return $more;
	}
	return trim( $more . "\n" . hh_mb3d_line( $pk ) );
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		$map = hh_mb3d_map();
		foreach ( $projects as $i => $p ) {
			$s = $p['slug'] ?? '';
			if ( isset( $map[ $s ] ) ) {
				$projects[ $i ]['meta']['hh_p_tour_360_more'] = hh_mb3d_add( $p['meta']['hh_p_tour_360_more'] ?? '', $map[ $s ] );
			}
		}
		return $projects;
	},
	99
);

// Gắn nút vào trang đã có (chạy trong lượt nhập dữ liệu, không chạy lúc tải trang).
add_action(
	'hh_su_after',
	static function () {
		if ( get_option( 'hh_mb3d_v3' ) ) {
			return;
		}
		$ids = array();
		foreach ( hh_mb3d_map() as $slug => $pk ) {
			$p = get_page_by_path( $slug, OBJECT, 'du-an' );
			if ( ! $p ) {
				continue;
			}
			$cur = (string) get_post_meta( $p->ID, 'hh_p_tour_360_more', true );
			$new = hh_mb3d_add( $cur, $pk );
			if ( $new !== $cur ) {
				update_post_meta( $p->ID, 'hh_p_tour_360_more', $new );
				$ids[] = $p->ID;
			}
		}
		if ( $ids && function_exists( 'hh_cache_purge_ids' ) ) {
			hh_cache_purge_ids( $ids );
		}
		update_option( 'hh_mb3d_v3', 1, false );
	},
	35
);
