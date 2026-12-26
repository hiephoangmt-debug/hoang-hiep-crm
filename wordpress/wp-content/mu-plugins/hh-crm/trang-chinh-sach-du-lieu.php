<?php
/**
 * Trang "Chính sách bảo vệ dữ liệu cá nhân" (/chinh-sach-du-lieu-ca-nhan/).
 * Anh Hiệp duyệt "đăng" ngày 24/12/2026: tạo / xuất bản trang một lần (bản 2); trang đã có (nháp cũ) thì cập nhật nội dung và xuất bản.
 * Nội dung chỉ mô tả đúng những gì website đang làm (form để lại thông tin, email, Telegram, Google Analytics, Metricool).
 */

defined( 'ABSPATH' ) || exit;

const HH_CSDL_SLUG = 'chinh-sach-du-lieu-ca-nhan';

function hh_csdl_content() {
	$phone = function_exists( 'hoanghiep_opt' ) ? hoanghiep_opt( 'hh_phone' ) : '0904 567 009';
	$h     = static fn( $t ) => "<!-- wp:heading -->\n<h2>$t</h2>\n<!-- /wp:heading -->\n";
	$p     = static fn( $t ) => "<!-- wp:paragraph -->\n<p>$t</p>\n<!-- /wp:paragraph -->\n";
	$ul    = static fn( array $li ) => "<!-- wp:list -->\n<ul><li>" . implode( '</li><li>', $li ) . "</li></ul>\n<!-- /wp:list -->\n";
	return $p( 'Trang này nói rõ website hiephoangmt.com thu thập thông tin gì của anh/chị, dùng vào việc gì và anh/chị có quyền gì với thông tin đó, theo Luật Bảo vệ dữ liệu cá nhân và Nghị định 13/2023/NĐ-CP.' )
		. $h( '1. Ai chịu trách nhiệm về dữ liệu' )
		. $p( 'Người xử lý dữ liệu là Hoàng Hiệp, chuyên viên tư vấn bất động sản tại Đà Nẵng. Liên hệ: điện thoại / Zalo ' . esc_html( $phone ) . ', hoặc qua <a href="/lien-he/">trang Liên hệ</a>.' )
		. $h( '2. Thông tin website thu thập' )
		. $ul(
			array(
				'<strong>Thông tin anh/chị tự điền vào form</strong> (nhận báo giá, đặt lịch xem nhà, tư vấn): họ tên, số điện thoại, email (nếu có), nhu cầu và lời nhắn.',
				'<strong>Thông tin khi trò chuyện</strong> qua khung chat, Zalo hoặc điện thoại.',
				'<strong>Thông tin truy cập</strong> do công cụ thống kê ghi lại: trang đã xem, thời gian xem, loại thiết bị, trình duyệt, khu vực gần đúng. Các công cụ này dùng cookie.',
			)
		)
		. $p( 'Website không yêu cầu số CCCD, tài khoản ngân hàng hay mật khẩu. Hiệp sẽ không bao giờ hỏi những thông tin này qua website.' )
		. $h( '3. Dùng thông tin vào việc gì' )
		. $ul(
			array(
				'Gọi lại, nhắn Zalo hoặc gửi email để tư vấn đúng nhu cầu anh/chị đã để lại.',
				'Gửi bảng giá, chính sách bán hàng, mặt bằng của dự án anh/chị quan tâm.',
				'Thống kê lượt xem để biết nội dung nào hữu ích và cải thiện website.',
			)
		)
		. $p( 'Hiệp không bán, không cho thuê và không chia sẻ số điện thoại của anh/chị cho bên khác để quảng cáo.' )
		. $h( '4. Công cụ bên thứ ba' )
		. $ul(
			array(
				'<strong>Google Analytics</strong> (Google): thống kê lượt truy cập.',
				'<strong>Metricool</strong>: thống kê truy cập từ mạng xã hội.',
				'<strong>Email và Telegram</strong>: thông tin từ form được gửi về email và Telegram của Hiệp để phản hồi nhanh.',
				'<strong>Google Maps, Zalo, Facebook</strong>: bản đồ và nút liên hệ trên trang có thể tải nội dung từ các dịch vụ này.',
			)
		)
		. $p( 'Website dùng cookie của Google Analytics và Metricool để thống kê lượt xem. Anh/chị không muốn lưu cookie thì có thể chặn hoặc xoá cookie trong cài đặt trình duyệt; website vẫn xem được bình thường khi tắt cookie.' )
		. $h( '5. Lưu giữ và bảo vệ' )
		. $p( 'Hiệp lưu thông tin cho tới khi anh/chị yêu cầu xoá hoặc không còn nhu cầu tư vấn. Website dùng kết nối mã hoá HTTPS; chỉ Hiệp truy cập được danh sách khách để lại thông tin.' )
		. $h( '6. Quyền của anh/chị' )
		. $ul(
			array(
				'Biết Hiệp đang lưu thông tin gì của mình.',
				'Yêu cầu sửa thông tin sai.',
				'Yêu cầu xoá thông tin hoặc ngừng liên hệ.',
				'Rút lại sự đồng ý bất cứ lúc nào.',
			)
		)
		. $p( 'Chỉ cần nhắn Zalo hoặc gọi ' . esc_html( $phone ) . ' và nói "xoá thông tin của tôi". Hiệp xử lý trong vòng 7 ngày.' )
		. $h( '7. Cập nhật chính sách' )
		. $p( 'Khi chính sách thay đổi, Hiệp cập nhật trên trang này và ghi ngày cập nhật. Cập nhật lần cuối: 26/12/2026.' );
}

/** Tạo / xuất bản trang (một lần cho mỗi bản nội dung). Chạy khi vào trang quản trị và sau mỗi lần web tự cập nhật. */
function hh_csdl_ensure_page( $force = false ) {
	if ( '4' === (string) get_option( 'hh_csdl_page_created' ) || ( ! $force && ! current_user_can( 'publish_pages' ) ) ) {
		return;
	}
	$data = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Chính sách bảo vệ dữ liệu cá nhân',
		'post_name'    => HH_CSDL_SLUG,
		'post_content' => hh_csdl_content(),
	);
	$page = get_page_by_path( HH_CSDL_SLUG, OBJECT, 'page' );
	$id   = $page ? wp_update_post( array( 'ID' => $page->ID ) + $data, true ) : wp_insert_post( $data, true );
	if ( is_wp_error( $id ) || ! $id ) {
		return;
	}
	update_post_meta( $id, 'rank_math_title', 'Chính sách bảo vệ dữ liệu cá nhân - Hoàng Hiệp' );
	update_post_meta( $id, 'rank_math_description', 'Chính sách bảo vệ dữ liệu cá nhân của hiephoangmt.com, tư vấn bất động sản Đà Nẵng: thu thập gì, dùng vào việc gì, cách yêu cầu xoá thông tin.' );
	update_option( 'wp_page_for_privacy_policy', (int) $id );
	update_option( 'hh_csdl_page_created', '4', false ); // 4: 26/12/2026 bỏ đoạn hỏi cookie.
}
add_action( 'admin_init', 'hh_csdl_ensure_page' );
add_action( 'init', static fn() => hh_csdl_ensure_page( true ), 40 ); // 26/12/2026: cập nhật bản 4 không cần vào trang quản trị (hàm tự thoát khi đã là bản 4).
add_action( 'hh_su_after', static fn() => hh_csdl_ensure_page( true ), 25 );

/** Link trang (chỉ khi đã xuất bản). */
function hh_csdl_url() {
	$page = get_page_by_path( HH_CSDL_SLUG, OBJECT, 'page' );
	return ( $page && 'publish' === $page->post_status ) ? get_permalink( $page ) : '';
}
