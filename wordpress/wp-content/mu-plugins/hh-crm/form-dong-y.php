<?php
/**
 * Ô "Tôi đồng ý với Chính sách bảo vệ dữ liệu cá nhân" cho mọi form có ô số điện thoại (anh Hiệp duyệt 24/12/2026).
 * Một đoạn JS chung chèn vào cuối trang (wp_footer): tìm form có ô điện thoại, thêm ô đồng ý bắt buộc trước nút gửi,
 * chặn gửi khi chưa tích (kể cả form gửi bằng JS). Form chèn sau khi tải trang (khung chat, form mở khoá 3D) cũng được thêm.
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_footer',
	static function () {
		if ( is_admin() || ! function_exists( 'hh_csdl_url' ) ) {
			return;
		}
		$url = hh_csdl_url();
		if ( ! $url ) {
			return;
		}
		?>
<style id="hh-consent-css">.hh-consent{display:flex;gap:8px;align-items:flex-start;margin:10px 0;font-size:13px;line-height:1.45;text-align:left;cursor:pointer}.hh-consent input{width:16px;height:16px;min-width:16px;margin:2px 0 0;accent-color:#e06a1b;flex:none}.hh-consent a{color:inherit;text-decoration:underline}</style>
<script id="hh-consent-js">
(function(){
var URL=<?php echo wp_json_encode( $url ); ?>,L=(document.documentElement.lang||'vi').slice(0,2);
var T={vi:['Tôi đồng ý với ','Chính sách bảo vệ dữ liệu cá nhân','Vui lòng tích ô đồng ý trước khi gửi.'],en:['I agree to the ','personal data protection policy','Please tick the consent box before sending.'],ko:['','개인정보 보호정책','에 동의합니다','전송하기 전에 동의란에 체크해 주세요.']}[L]||null;
if(!T)T=['Tôi đồng ý với ','Chính sách bảo vệ dữ liệu cá nhân','Vui lòng tích ô đồng ý trước khi gửi.'];
var MSG=T.length>3?T[3]:T[2];
function phone(f){return f.querySelector('input[name="phone"],input[name="hh_phone"],input[type="tel"]');}
function add(f){
 if(!f||f.dataset.hhConsent||!phone(f))return;f.dataset.hhConsent='1';
 var l=document.createElement('label');l.className='hh-consent';
 var c=document.createElement('input');c.type='checkbox';c.name='consent';c.value='1';c.required=true;
 var s=document.createElement('span');s.appendChild(document.createTextNode(T[0]));
 var a=document.createElement('a');a.href=URL;a.target='_blank';a.rel='noopener';a.textContent=T[1];s.appendChild(a);
 if(T.length>3)s.appendChild(document.createTextNode(T[2]));
 l.appendChild(c);l.appendChild(s);
 var b=f.querySelector('button[type="submit"],input[type="submit"],button:not([type])')||f.querySelector('button');
 if(b&&b.parentNode){b.parentNode.insertBefore(l,b);}else{f.appendChild(l);}
}
function ok(f){var c=f.querySelector('.hh-consent input');if(!c||c.checked)return true;c.setCustomValidity(MSG);c.reportValidity();setTimeout(function(){c.setCustomValidity('');},50);return false;}
function scan(r){(r.querySelectorAll?r:document).querySelectorAll('form').forEach(add);if(r.tagName==='FORM')add(r);}
document.addEventListener('submit',function(e){var f=e.target;if(f&&f.dataset&&f.dataset.hhConsent&&!ok(f)){e.preventDefault();e.stopImmediatePropagation();}},true);
document.addEventListener('click',function(e){var b=e.target.closest&&e.target.closest('button,input[type="submit"],input[type="button"]');if(!b||b.closest('.hh-consent'))return;var f=b.form||b.closest('form');if(!f||!f.dataset.hhConsent)return;var sub=b.type==='submit'||!b.getAttribute('type'),ph=phone(f);if((sub||(ph&&ph.value.trim()))&&!ok(f)){e.preventDefault();e.stopImmediatePropagation();}},true);
document.addEventListener('change',function(e){if(e.target.closest&&e.target.closest('.hh-consent'))e.target.setCustomValidity('');},true);
scan(document);
if('MutationObserver' in window)new MutationObserver(function(ms){ms.forEach(function(m){m.addedNodes.forEach(function(n){if(n.nodeType===1)scan(n);});});}).observe(document.body,{childList:true,subtree:true});
})();
</script>
		<?php
	},
	99
);
