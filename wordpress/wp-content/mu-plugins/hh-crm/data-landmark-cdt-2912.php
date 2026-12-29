<?php
/**
 * Danang Landmark – thông tin chủ đầu tư anh Hiệp gửi 29/12/2026: tên đầy đủ Công ty Cổ phần Cosmos Housing
 * (Cosmos Housing JSC), trụ sở 153 Võ Văn Kiệt (phường An Hải), vị trí dự án theo lô đất (B1-1-1, B1-1-2, B1-1-3)
 * và địa chỉ nhà mẫu (Lô A11-6 Võ Văn Kiệt); tiêu chuẩn bàn giao theo danh mục bàn giao căn A – H của chủ đầu tư. NHÁP – chỉ require khi anh Hiệp trả lời "đăng".
 */

defined( 'ABSPATH' ) || exit;

/** Giá trị mới cho trang Danang Landmark. */
function hh_landmark_cdt_2912_meta() {
	return array(
		'hh_p_developer' => 'Công ty Cổ phần Cosmos Housing (Cosmos Housing JSC), trụ sở 153 Võ Văn Kiệt, phường An Hải, Đà Nẵng; đối tác hợp tác đầu tư: DIN Capital (mã PDB)',
		'hh_p_handover_std' => 'Bàn giao hoàn thiện nội thất liền tường (căn loại A – H, theo danh mục bàn giao của chủ đầu tư; thiết bị ghi "hoặc tương đương"): phòng khách – phòng ăn lát gạch ceramic Mai Anh, tường phòng đệm ốp đá marble, sơn Nippon 2 lớp, trần thạch cao Vĩnh Tường; cửa chính thép chống cháy 60 phút Bunka, khóa Panasonic; cửa ban công nhôm Fujisash kính an toàn Viglacera; điều hòa âm trần cassette Daikin, chuông hình Panasonic, tủ giày gỗ An Cường. Phòng ngủ: sàn ceramic Mai Anh, cửa gỗ An Cường, khóa Kawajun, tủ quần áo gỗ An Cường, điều hòa treo tường Daikin. Bếp: tủ bếp gỗ An Cường, mặt đá nhân tạo Hafele, bồn rửa, vòi, bếp từ và máy hút mùi Malloca. Ban công: kính cường lực ghép an toàn dày 11,52 mm. Phòng tắm: ốp đá granite, đá marble; lavabo, vòi, sen Grohe; bàn cầu 1 khối và bồn tắm nằm INAX (bồn tắm ở 1 phòng tắm chính); vách tắm kính cường lực; bình nóng lạnh Ariston. Công tắc, ổ cắm Panasonic.',
		'hh_p_address'   => 'Lô B1-1-1, B1-1-2 và B1-1-3, Khu dân cư, khách sạn, căn hộ và thương mại dịch vụ đường 2/9 (giao lộ Bạch Đằng – Bình Minh 4 – Trần Văn Trứ, cạnh công viên APEC), phường Hòa Cường, Đà Nẵng',
	);
}

/** Dòng điểm nổi bật về nhà mẫu (nối vào cuối danh sách). */
function hh_landmark_cdt_2912_nha_mau() {
	return 'Nhà mẫu: Lô A11-6 đường Võ Văn Kiệt, phường An Hải, Đà Nẵng (bên cạnh Phòng Công chứng số 3)';
}

add_filter(
	'hh_project_dataset',
	static function ( $projects ) {
		foreach ( $projects as $i => $p ) {
			if ( 'danang-landmark' !== ( $p['slug'] ?? '' ) ) {
				continue;
			}
			foreach ( hh_landmark_cdt_2912_meta() as $k => $v ) {
				$projects[ $i ]['meta'][ $k ] = $v;
			}
			$hl = (string) ( $p['meta']['hh_p_highlights'] ?? '' );
			if ( false === strpos( $hl, 'Nhà mẫu' ) ) {
				$projects[ $i ]['meta']['hh_p_highlights'] = trim( $hl . "\n" . hh_landmark_cdt_2912_nha_mau() );
			}
		}
		return $projects;
	},
	62
);

// Meta trên web có thể đã sửa tay: ghi thẳng một lần (chủ đầu tư, vị trí; nối dòng nhà mẫu nếu chưa có).
add_action(
	'init',
	static function () {
		if ( get_option( 'hh_landmark_cdt_2912_apply' ) ) {
			return;
		}
		$post = get_posts( array( 'post_type' => 'du-an', 'name' => 'danang-landmark', 'post_status' => 'any', 'numberposts' => 1 ) )[0] ?? null;
		if ( $post ) {
			foreach ( hh_landmark_cdt_2912_meta() as $k => $v ) {
				update_post_meta( $post->ID, $k, $v );
			}
			$hl = (string) get_post_meta( $post->ID, 'hh_p_highlights', true );
			if ( false === strpos( $hl, 'Nhà mẫu' ) ) {
				update_post_meta( $post->ID, 'hh_p_highlights', trim( $hl . "\n" . hh_landmark_cdt_2912_nha_mau() ) );
			}
			update_post_meta( $post->ID, '_hh_data_touched', time() );
		}
		update_option( 'hh_landmark_cdt_2912_apply', 1, false );
	},
	30
);
