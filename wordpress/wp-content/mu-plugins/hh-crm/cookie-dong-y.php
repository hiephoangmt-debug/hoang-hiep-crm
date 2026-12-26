<?php
/**
 * Hỏi đồng ý cookie (anh Hiệp yêu cầu 24/12/2026).
 * Khung nhỏ cuối màn hình: "Đồng ý" bật Google Analytics (Consent Mode – analytics_storage granted) và tải Metricool;
 * "Từ chối" giữ nguyên chế độ không lưu cookie thống kê. Lựa chọn lưu 12 tháng (localStorage + cookie hh_consent).
 * Mở lại bằng link "Cài đặt cookie" (thẻ a[data-hh-cookie]) hoặc window.hhCookieOpen().
 */

defined( 'ABSPATH' ) || exit;

// 26/12/2026: anh Hiệp yêu cầu tắt khung hỏi cookie, thống kê đếm mọi khách (GA4 và Metricool chạy cho tất cả).
return;

add_action(
	'wp_footer',
	static function () {
		if ( is_admin() ) {
			return;
		}
		$url = function_exists( 'hh_csdl_url' ) ? hh_csdl_url() : '';
		?>
<style id="hh-ck-css">
.hh-ck{position:fixed;left:12px;right:12px;bottom:12px;z-index:2147483000;max-width:560px;margin:0 auto;background:#0b2545;color:#fff;border-radius:14px;box-shadow:0 10px 30px rgba(0,0,0,.25);padding:14px 16px;font:14px/1.5 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif}
.hh-ck[hidden]{display:none}.hh-ck p{margin:0 0 10px}.hh-ck a{color:#ffb27a;text-decoration:underline}
.hh-ck .b{display:flex;gap:8px;flex-wrap:wrap;justify-content:flex-end}
.hh-ck button{border:0;border-radius:999px;padding:9px 18px;font:600 14px/1 inherit;cursor:pointer}
.hh-ck .y{background:#e06a1b;color:#fff}.hh-ck .n{background:transparent;color:#fff;border:1px solid rgba(255,255,255,.45)}
@media(max-width:600px){.hh-ck{bottom:76px;font-size:13px}}
</style>
<div class="hh-ck" id="hh-ck" role="dialog" aria-live="polite" aria-label="Cookie" hidden><p id="hh-ck-t"></p><div class="b"><button type="button" class="n" id="hh-ck-n"></button><button type="button" class="y" id="hh-ck-y"></button></div></div>
<script id="hh-ck-js">
(function(){
var URL=<?php echo wp_json_encode( $url ); ?>,L=(document.documentElement.lang||'vi').slice(0,2);
var T={
 vi:['Web dùng cookie của Google Analytics để thống kê lượt xem và cải thiện nội dung. Anh/chị đồng ý cho phép không?','Xem chính sách','Đồng ý','Từ chối'],
 en:['This site uses Google Analytics cookies to count visits and improve content. Do you allow them?','Read the policy','Accept','Decline'],
 ko:['이 사이트는 방문 통계와 콘텐츠 개선을 위해 Google Analytics 쿠키를 사용합니다. 허용하시겠습니까?','정책 보기','동의','거부']
}[L]||null;if(!T)T=['Web dùng cookie của Google Analytics để thống kê lượt xem và cải thiện nội dung. Anh/chị đồng ý cho phép không?','Xem chính sách','Đồng ý','Từ chối'];
var box=document.getElementById('hh-ck');if(!box)return;
var t=document.getElementById('hh-ck-t');t.textContent=T[0]+' ';
if(URL){var a=document.createElement('a');a.href=URL;a.textContent=T[1];t.appendChild(a);}
document.getElementById('hh-ck-y').textContent=T[2];document.getElementById('hh-ck-n').textContent=T[3];
function get(){var v='';try{v=localStorage.getItem('hh_consent')||'';}catch(e){}if(!v){var m=document.cookie.match(/(?:^|; )hh_consent=([^;]+)/);v=m?m[1]:'';}return v;}
function set(v){try{localStorage.setItem('hh_consent',v);}catch(e){}document.cookie='hh_consent='+v+';path=/;max-age=31536000;SameSite=Lax';}
function choose(v){set(v);box.hidden=true;
 if(typeof window.gtag==='function'){gtag('consent','update',{analytics_storage:v==='yes'?'granted':'denied'});}
 if(v==='yes'&&typeof window.hhMetricool==='function'){window.hhMetricool();}}
document.getElementById('hh-ck-y').addEventListener('click',function(){choose('yes');});
document.getElementById('hh-ck-n').addEventListener('click',function(){choose('no');});
window.hhCookieOpen=function(){box.hidden=false;};
document.addEventListener('click',function(e){var a=e.target.closest&&e.target.closest('[data-hh-cookie]');if(a){e.preventDefault();window.hhCookieOpen();}});
if(!get())box.hidden=false;
})();
</script>
		<?php
	},
	98
);
