import os
"""Trang chủ gọn: chỉ các điểm hấp dẫn nhất + lời mời để lại số; chi tiết nằm ở các trang phụ."""
from parts import RAW, form, MAIN, TEL, TEL_S, ZALO

I = RAW + 'a53fc7a63a3f5ee8fef1ef3b13d74c955561b5ff/landing/sun-saphia/v4/img/'

HOOKS = [
    ('hero-bien', '🌊', 'Căn hộ biển Đà Nẵng giá tốt', 'Mức giá vào hiếm có cho căn hộ mặt biển Sun Group. Giá từng căn chỉ gửi riêng qua Zalo.', 'Nhận bảng giá dự kiến'),
    ('thap-bien-hoang-hon-2', '💳', 'Lịch thanh toán nhẹ nhàng', 'Vốn ban đầu thấp, thanh toán giãn đến khi nhận nhà, có ngân hàng đồng hành.', 'Nhận lịch thanh toán'),
    ('phoi-canh-vi-tri-cham-pa', '🛣️', 'Mặt tiền Võ Nguyên Giáp', 'Trục biển đẹp nhất Đà Nẵng, vài phút đi bộ ra bãi tắm.', 'Xem vị trí căn'),
    ('bien-dem-ban-cong', '🎆', 'View biển và pháo hoa', 'Mở cửa là biển. Có những căn ngắm được pháo hoa DIFF – số lượng rất ít.', 'Nhận căn view đẹp'),
    ('flycam-ngu-hanh-son', '🏝️', 'Giữa dải resort nổi tiếng', 'Hàng xóm là các resort 5 sao nổi tiếng nhất Đà Nẵng.', 'Nhận bảng dòng tiền'),
    ('khoi-de-shop', '🛍️', 'Tầng 1 là shop – không phải đi đâu', 'Mua sắm, ăn uống ngay dưới chân nhà, tiện ích nghỉ dưỡng trong toà.', 'Nhận trọn bộ ảnh'),
]

CSS = ('<style>.hs-h{text-align:center;max-width:760px;margin:0 auto 22px}.hs-h span{color:#E96118;font-weight:800;letter-spacing:.18em;font-size:13px}'
       '.hs-h h2{margin:6px 0 8px;font-size:clamp(28px,4vw,44px);line-height:1.12;color:#0A2540}.hs-h h2 b{color:#E96118}.hs-h p{margin:0;color:#557585;font-size:16px;text-align:center!important}'
       '.hs-g{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}'
       '.hs-c{position:relative;border-radius:18px;overflow:hidden;background:#0A2540;color:#fff;min-height:300px;display:flex;flex-direction:column;justify-content:flex-end;box-shadow:0 18px 34px -20px rgba(10,37,64,.6)}'
       '.hs-c img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform 1.2s}.hs-c:hover img{transform:scale(1.05)}'
       '.hs-c:after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(10,37,64,0) 25%,rgba(10,37,64,.92) 78%)}'
       '.hs-t{position:relative;z-index:1;padding:18px 18px 16px}.hs-t i{font-style:normal;font-size:26px}.hs-t b{display:block;font-size:20px;line-height:1.25;margin:4px 0 6px}'
       '.hs-t p{margin:0 0 12px;font-size:14.5px;line-height:1.5;color:#DCE6EF;text-align:left!important}'
       '.hs-t button{border:0;border-radius:999px;background:#E96118;color:#fff;font:800 14px/1 "Be Vietnam Pro",Arial,sans-serif;padding:10px 14px;cursor:pointer}'
       '.hs-k{position:absolute;top:10px;right:10px;z-index:1;font-size:11px;background:rgba(0,0,0,.45);padding:3px 9px;border-radius:999px}'
       '.hs-sg{display:flex;align-items:center;justify-content:center;gap:10px 22px;flex-wrap:wrap;margin:22px 0 0;padding:14px;border-radius:16px;background:#fff;border:1px solid #eadfcb;font-weight:700;color:#0A2540}'
       '.hs-sg b{color:#E96118}'
       '.hs-pay{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin:8px 0 18px}.hs-pay div{background:#fff;border:1px solid #D3EAF2;border-radius:16px;padding:16px;text-align:center}'
       '.hs-pay b{display:block;font-size:28px;color:#E96118;font-weight:800}.hs-pay span{font-size:14px;color:#2B5A7E}'
       '.hs-off{display:grid;grid-template-columns:1.1fr 1fr;gap:28px;align-items:center}.hs-off ul{list-style:none;margin:0;padding:0;display:grid;gap:10px}'
       '.hs-off li{background:#fff;border-radius:14px;padding:12px 14px;font-weight:700;color:#0A2540;box-shadow:0 8px 20px -16px rgba(10,37,64,.5);text-align:left}.hs-off li em{display:block;font-style:normal;font-weight:500;font-size:13.5px;color:#557585}'
       '.hs-l{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px}.hs-l a{display:block;background:#fff;border:1px solid #eadfcb;border-radius:14px;padding:14px;font-weight:800;color:#0A2540;text-decoration:none}'
       '.hs-l a small{display:block;font-weight:500;color:#557585;margin-top:3px}.hs-l a:hover{border-color:#E96118}'
       '@media(max-width:860px){.hs-g{grid-template-columns:1fr 1fr}.hs-off{grid-template-columns:1fr}.hs-l{grid-template-columns:1fr 1fr}}'
       '@media(max-width:560px){.hs-g{grid-template-columns:1fr}.hs-c{min-height:250px}.hs-pay b{font-size:22px}.hs-pay div{padding:12px 6px}}</style>')


I2 = RAW + 'd21012477c4b92571f5838844cde7774e5e1ad5d/landing/sun-saphia/v4/img/'

CSS2 = ('<style>.hz{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:30px;align-items:center}.hz.rr>:first-child{order:2}'
        '.hz figure{margin:0;position:relative}.hz figure img{display:block;width:100%;height:auto;border-radius:20px;box-shadow:0 26px 50px -30px rgba(10,37,64,.7)}'
        '.hmap svg{display:block;width:100%;height:auto;border-radius:20px;box-shadow:0 26px 50px -30px rgba(10,37,64,.7);background:#0A2540}.ma{position:absolute;left:10px;top:10px;font-size:11px;background:rgba(0,0,0,.5);color:#fff;padding:3px 9px;border-radius:999px}'
        '.hz h3{margin:0 0 10px;font-size:clamp(22px,2.6vw,30px);line-height:1.2;color:#0A2540}.hz h3 b{color:#E96118}.hz p{color:#36506a;font-size:16px;line-height:1.65;text-align:left!important}'
        '.hcta{display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-top:16px}.hcta a.nx{color:#0A2540;font-weight:800;text-decoration:none;border-bottom:2px solid #E96118}'
        '.hq{display:inline-flex;align-items:center;gap:8px;font-size:13.5px;color:#9a4a12;background:#FFF1E4;border:1px dashed #F2A46B;border-radius:12px;padding:8px 12px;margin-top:12px}'
        '.hk2{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px}.hk2 div{background:#fff;border:1px solid #D3EAF2;border-radius:16px;padding:16px 12px;text-align:center}'
        '.hk2 b{display:block;font-size:clamp(24px,3vw,34px);color:#E96118;font-weight:800;line-height:1.1}.hk2 span{font-size:13.5px;color:#2B5A7E}'
        '.hcdt{display:grid;grid-template-columns:auto 1fr;gap:16px;align-items:center;margin-top:16px;padding:18px 20px;border-radius:18px;background:linear-gradient(135deg,#0A2540,#134A8E);color:#fff}'
        '.hcdt i{font-style:normal;font-size:34px}.hcdt b{display:block;font-size:18px;color:#F6D58B}.hcdt p{margin:4px 0 0;color:#DCE6EF;font-size:14.5px;text-align:left!important}'
        '.hd{list-style:none;margin:12px 0 0;padding:0;display:grid;gap:8px}.hd li{display:flex;justify-content:space-between;gap:12px;background:#fff;border-radius:12px;padding:10px 14px;box-shadow:0 8px 18px -16px rgba(10,37,64,.6);font-size:15px;color:#0A2540}.hd li b{color:#E96118;white-space:nowrap}'
        '.htab{display:flex;gap:8px;justify-content:center;margin:0 0 16px}.htab button{border:1.5px solid #0A2540;background:#fff;color:#0A2540;border-radius:999px;padding:9px 16px;font:800 14px/1 "Be Vietnam Pro",Arial,sans-serif;cursor:pointer}'
        '.htab button.on{background:#0A2540;color:#fff}.hpn[hidden],[data-pane][hidden]{display:none!important}.hcc{display:flex;flex-wrap:wrap;gap:10px 16px;justify-content:center;align-items:center;margin-top:18px}.hcc a.nx{color:#0A2540;font-weight:800;text-decoration:none;border-bottom:2px solid #E96118}'
        '.ht4{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px}.ht4 figure{margin:0;position:relative;border-radius:16px;overflow:hidden;background:#fff;border:1px solid #eadfcb;box-shadow:0 14px 28px -22px rgba(10,37,64,.6)}'
        '.ht4 img{display:block;width:100%;aspect-ratio:4/3;object-fit:cover}.ht4 figcaption{padding:11px 13px 13px;color:#0A2540;font-weight:800;font-size:15px}'
        '.ht4 figcaption small{display:block;font-weight:500;font-size:13px;color:#557585;margin-top:2px}'
        '.hlc{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}.hlc>div{background:#fff;border-radius:18px;overflow:hidden;border:1px solid #eadfcb;display:flex;flex-direction:column}'
        '.hlc .im{position:relative;background:#f7f3ec}.hlc .im img{display:block;width:100%;aspect-ratio:3/2;object-fit:contain}.hlc .im img.v3{object-fit:cover}'
        '.hlc .sw{position:absolute;right:8px;bottom:8px;display:flex;background:rgba(10,37,64,.85);border-radius:999px;padding:3px}.hlc .sw button{border:0;background:transparent;color:#fff;font:800 12px/1 "Be Vietnam Pro",Arial,sans-serif;padding:6px 10px;border-radius:999px;cursor:pointer}.hlc .sw button.on{background:#E96118}'
        '.hlc .tx{padding:14px 16px 16px;display:flex;flex-direction:column;gap:6px;flex:1}.hlc .tx b{font-size:19px;color:#0A2540}.hlc .tx em{font-style:normal;color:#557585;font-size:14px}.hlc .tx button{margin-top:auto;align-self:flex-start}'
        '.hnw{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}.hnw a{display:block;background:#fff;border-radius:16px;overflow:hidden;text-decoration:none;color:#0A2540;border:1px solid #eadfcb;transition:transform .3s}.hnw a:hover{transform:translateY(-3px);border-color:#E96118}'
        '.hnw img{display:block;width:100%;aspect-ratio:16/9;object-fit:cover}.hnw span{display:block;padding:12px 14px 14px;font-weight:800;font-size:15.5px;line-height:1.35}.hnw small{display:block;color:#E96118;font-size:12px;letter-spacing:.08em;margin-bottom:4px}'
        '@media(max-width:860px){.hz{grid-template-columns:1fr;gap:16px}.hz.rr>:first-child{order:0}.hk2,.ht4{grid-template-columns:1fr 1fr}.hlc,.hnw{grid-template-columns:1fr}}'
        '@media(max-width:560px){.hk2 div{padding:12px 6px}.hcdt{grid-template-columns:1fr;gap:6px}}</style>'
        '<script>document.addEventListener("click",function(e){var t=e.target.closest&&e.target.closest("[data-tab]");if(!t)return;var g=t.closest("[data-tabs]");'
        'g.querySelectorAll("[data-tab]").forEach(function(x){x.classList.toggle("on",x===t)});g.querySelectorAll("[data-pane]").forEach(function(x){'
        'if(x.tagName==="IMG"){x.hidden=x.getAttribute("data-pane")!==t.getAttribute("data-tab")}else{x.hidden=x.getAttribute("data-pane")!==t.getAttribute("data-tab")}})});</script>')

I3 = RAW + '3eb3cee4369a04e633ea292c0c37fdf3dc32e60b/landing/sun-saphia/v4/img/'

GAL_CSS = ('<style>.hsl{display:grid;gap:10px}.hsm{position:relative;border-radius:18px;overflow:hidden;background:#EFE7DA;aspect-ratio:16/9;box-shadow:0 22px 44px -30px rgba(10,37,64,.7)}'
           '.hsm img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:opacity .6s ease}.hsl.hfit .hsm{aspect-ratio:4/3}.hsm img.o{opacity:0}'
           '.hsm .z{all:unset;position:absolute;inset:0;cursor:zoom-in}'
           '.hsm .cp{position:absolute;left:0;right:0;bottom:0;background:linear-gradient(180deg,transparent,rgba(10,37,64,.85));color:#fff;padding:28px 16px 12px;font-weight:800;font-size:15px;pointer-events:none;text-align:left}.hsm .cp small{display:inline;font-weight:500;font-size:13px;color:#DCE6EF;margin-left:8px}'
           '.hsm .ma{left:auto;right:10px;top:10px}.hsm .ar{position:absolute;top:50%;transform:translateY(-50%);width:42px;height:42px;border-radius:50%;border:0;background:rgba(255,255,255,.88);color:#0A2540;font-size:22px;line-height:1;cursor:pointer;box-shadow:0 6px 16px rgba(0,0,0,.2)}.hsm .ar.l{left:10px}.hsm .ar.r{right:10px}'
           '.hst{display:grid;grid-template-columns:repeat(auto-fill,minmax(86px,1fr));gap:8px}.hst button{all:unset;cursor:pointer;border-radius:10px;overflow:hidden;outline:2px solid transparent;outline-offset:1px;opacity:.7;transition:opacity .3s,outline-color .3s}'
           '.hst button.on{outline-color:#E96118;opacity:1}.hst button:hover{opacity:1}.hst img{display:block;width:100%;aspect-ratio:3/2;object-fit:cover}'
           '.hgh{display:flex;justify-content:space-between;align-items:flex-end;gap:12px;margin:26px 0 10px}.hgh b{font-size:19px;color:#0A2540}.hgh span{font-size:13px;color:#557585}'
           '.hlb{position:fixed;inset:0;z-index:99999;background:rgba(5,15,30,.92);display:flex;align-items:center;justify-content:center;padding:18px}.hlb img{max-width:100%;max-height:84vh;border-radius:12px;box-shadow:0 30px 60px rgba(0,0,0,.5)}'
           '.hlb p{position:absolute;left:0;right:0;bottom:14px;text-align:center!important;color:#fff;font-weight:700;margin:0;font-size:14.5px}.hlb p small{display:block;font-weight:500;color:#9FB3C8;font-size:12px}'
           '.hlb button{position:absolute;border:0;background:rgba(255,255,255,.14);color:#fff;width:46px;height:46px;border-radius:50%;font-size:24px;cursor:pointer}.hlb .x{top:14px;right:14px}.hlb .pv{left:12px;top:50%}.hlb .nx2{right:12px;top:50%}'
           '@media(max-width:760px){.hsm .ar{width:30px;height:30px;font-size:17px;background:rgba(255,255,255,.7)}.hsm .ar.l{left:6px}.hsm .ar.r{right:6px}.hsm .ma{font-size:10px;padding:2px 7px}.hst{gap:5px}.hsm .cp{font-size:13px;padding:22px 12px 9px}.hsm .cp small{font-size:12px;margin-left:6px}}</style>'
           '<script>(function(){'
           # trình chiếu: 1 ảnh chính tự chuyển, hàng ảnh nhỏ bấm chọn
           'function init(R){var T=[].slice.call(R.querySelectorAll(".hst button")),M=R.querySelector(".hsm img"),C=R.querySelector(".hsm .cp"),i=0,tm=null,vis=false,hov=false;'
           'function show(k){i=(k+T.length)%T.length;var t=T[i],u=t.getAttribute("data-lb");T.forEach(function(x,j){x.classList.toggle("on",j===i)});M.classList.add("o");'
           'setTimeout(function(){var n=new Image();n.onload=n.onerror=function(){M.src=u;M.alt=t.getAttribute("data-t")+" – ảnh minh họa";C.innerHTML=t.getAttribute("data-t")+"<small>"+t.getAttribute("data-d")+"</small>";M.classList.remove("o")};n.src=u},300)}'
           'function play(){clearInterval(tm);if(vis&&!hov&&!document.hidden&&R.offsetParent)tm=setInterval(function(){show(i+1)},4000)}'
           'T.forEach(function(t,j){t.addEventListener("click",function(){show(j);play()})});'
           'R.querySelector(".ar.l").onclick=function(){show(i-1);play()};R.querySelector(".ar.r").onclick=function(){show(i+1);play()};'
           'R.querySelector(".z").onclick=function(){lb(T,i)};'
           'R.addEventListener("mouseenter",function(){hov=true;play()});R.addEventListener("mouseleave",function(){hov=false;play()});'
           'var sx=0;R.querySelector(".hsm").addEventListener("touchstart",function(e){sx=e.touches[0].clientX},{passive:true});R.querySelector(".hsm").addEventListener("touchend",function(e){var dx=e.changedTouches[0].clientX-sx;if(Math.abs(dx)>40){show(i+(dx<0?1:-1));play()}},{passive:true});'
           'document.addEventListener("visibilitychange",play);R.addEventListener("hsl-show",play);'
           'if("IntersectionObserver" in window){new IntersectionObserver(function(es){vis=es[0].isIntersecting;play()},{threshold:.35}).observe(R)}}'
           'function lb(g,i){var d=document.createElement("div");d.className="hlb";d.setAttribute("role","dialog");d.innerHTML="<img alt=\\"\\"><p></p><button class=x aria-label=\\"Đóng\\">×</button><button class=pv aria-label=\\"Ảnh trước\\">‹</button><button class=nx2 aria-label=\\"Ảnh sau\\">›</button>";'
           'function sh(k){i=(k+g.length)%g.length;var t=g[i];d.querySelector("img").src=t.getAttribute("data-lb");d.querySelector("p").innerHTML=t.getAttribute("data-t")+" · "+t.getAttribute("data-d")+"<small>Ảnh minh họa · "+(i+1)+"/"+g.length+"</small>"}'
           'd.onclick=function(ev){if(ev.target.classList.contains("pv")){sh(i-1)}else if(ev.target.classList.contains("nx2")){sh(i+1)}else if(ev.target.tagName!=="IMG"){d.remove()}};'
           'document.addEventListener("keydown",function k(ev){if(!document.body.contains(d)){document.removeEventListener("keydown",k);return}if(ev.key==="Escape")d.remove();if(ev.key==="ArrowLeft")sh(i-1);if(ev.key==="ArrowRight")sh(i+1)});'
           'sh(i);document.body.appendChild(d);try{if(window.gtag)gtag("event","xem_anh",{event_label:g[i].getAttribute("data-t")})}catch(x){}}'
           'function go(){document.querySelectorAll(".hsl").forEach(init)}if(document.readyState==="loading")document.addEventListener("DOMContentLoaded",go);else go();'
           # khi đổi tab (Studio / 1 phòng ngủ) thì chạy lại trình chiếu của tab đang mở
           'document.addEventListener("click",function(e){if(e.target.closest&&e.target.closest("[data-tab]"))setTimeout(function(){document.querySelectorAll(".hsl").forEach(function(r){r.dispatchEvent(new Event("hsl-show"))})},50)})})();</script>')


def _gal(items, fit=False):
    """Trình chiếu: ảnh chính (bản lớn) tự chuyển 4 giây, hàng ảnh nhỏ (-720) bấm chọn, bấm ảnh chính để xem toàn màn hình."""
    n0, t0, d0 = items[0]
    th = ''.join('<button type="button" data-lb="%s%s.webp" data-t="%s" data-d="%s" aria-label="%s – %s"%s><img src="%s%s-720.webp" width="720" height="480" loading="lazy" decoding="async" alt=""></button>'
                 % (I3, n, t, d, t, d, ' class="on"' if k == 0 else '', I3, n) for k, (n, t, d) in enumerate(items))
    return ('<div class="hsl%s"><div class="hsm"><img src="%s%s.webp" width="1600" height="900" loading="lazy" decoding="async" alt="%s – ảnh minh họa">'
            '<button type="button" class="z" aria-label="Xem ảnh lớn"></button><span class="cp">%s<small>%s</small></span><span class="ma">Ảnh minh họa</span>'
            '<button type="button" class="ar l" aria-label="Ảnh trước">‹</button><button type="button" class="ar r" aria-label="Ảnh sau">›</button></div>'
            '<div class="hst" style="grid-template-columns:repeat(%d,minmax(0,1fr))">%s</div></div>') % (' hfit' if fit else '', I3, n0, t0, t0, d0, (len(items) if len(items) <= 8 else (len(items) + 1) // 2), th)



def ban_giao():
    """Khối tiêu chuẩn bàn giao: có sẵn khi nhận nhà / chủ nhà tự chọn."""
    sv = lambda d, c: '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="%s" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%s</svg>' % (c, d)
    I = {'tuong': '<rect x="3" y="4" width="18" height="16" rx="1"/><path d="M3 10h18M3 15h18M9 4v6M15 10v5M9 15v5"/>',
         'wc': '<path d="M6 3h5v7H6z"/><path d="M4 10h14a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4z"/><path d="M8 14l-1 6h8l-1-6"/>',
         'nong': '<rect x="7" y="2" width="10" height="16" rx="5"/><path d="M12 18v4M10 22h4"/><path d="M12 7v5"/><circle cx="12" cy="13" r="1.5"/>',
         'dh': '<rect x="2" y="5" width="20" height="8" rx="2"/><path d="M5 10h14"/><path d="M7 16c0 2 2 2 2 4M12 16c0 2 2 2 2 4M17 16c0 2-2 2-2 4"/>',
         'cua': '<rect x="5" y="2" width="14" height="20" rx="1"/><circle cx="15" cy="12" r="1.2"/>',
         'den': '<path d="M9 18h6M10 21h4"/><path d="M12 2a6 6 0 0 0-3.5 10.9V16h7v-3.1A6 6 0 0 0 12 2z"/>',
         'pccc': '<path d="M12 2c1 3 4 4.5 4 9a4 4 0 0 1-8 0c0-2.5 1.5-3.5 2-5 .5 1.5 1.5 2 2 2 0-2-.5-4 0-6z"/><path d="M5 22h14"/>',
         'bep': '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><circle cx="8" cy="15" r="2.2"/><circle cx="16" cy="15" r="2.2"/>',
         'hut': '<path d="M8 3h8v5l4 4H4l4-4z"/><path d="M7 16v2M12 16v4M17 16v2"/>',
         'giuong': '<path d="M3 18V8M3 14h18v4M21 18v-4a3 3 0 0 0-3-3h-7v3"/><circle cx="7" cy="11" r="2"/>',
         'sofa': '<path d="M4 11V8a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3"/><path d="M2 13a2 2 0 0 1 4 0v2h12v-2a2 2 0 0 1 4 0v5H2z"/><path d="M5 18v2M19 18v2"/>',
         'rem': '<path d="M3 3h18M5 3v18M19 3v18"/><path d="M5 3c3 4 3 12 6 18M19 3c-3 4-3 12-6 18"/>'}
    Y = [('tuong', 'Trần, tường, sàn', 'Đã hoàn thiện'), ('wc', 'Thiết bị vệ sinh', 'Bồn cầu, lavabo, sen tắm'), ('nong', 'Bình nóng lạnh', 'Lắp sẵn'),
         ('dh', 'Điều hòa', 'Lắp sẵn'), ('cua', 'Cửa và khóa cửa', 'Cửa căn hộ, cửa phòng'), ('den', 'Đèn, công tắc, ổ cắm', 'Hệ thống điện hoàn chỉnh'),
         ('pccc', 'Hệ thống phòng cháy', 'Theo tiêu chuẩn tòa nhà')]
    N = [('bep', 'Tủ bếp, thiết bị bếp', 'Bếp nấu, lò, chậu rửa'), ('hut', 'Máy hút mùi', 'Theo thiết kế bếp'), ('giuong', 'Giường, tủ áo', 'Nội thất rời'),
         ('sofa', 'Sofa, bàn ghế', 'Nội thất rời'), ('rem', 'Rèm, trang trí', 'Theo phong cách riêng')]
    li = lambda L, c: ''.join('<li><i>%s</i><span><b>%s</b>%s</span></li>' % (sv(I[k], c), t, d) for k, t, d in L)
    css = ('<style>.hbg2{display:grid;grid-template-columns:1.2fr .8fr;gap:16px;margin:26px 0 6px}.hbg2>div{background:#fff;border-radius:20px;padding:20px 20px 10px;border:1px solid #eadfcb}'
           '.hbg2 h4{margin:0;font-size:18px;color:#0A2540;display:flex;align-items:center;gap:10px}.hbg2 h4 em{font-style:normal;width:30px;height:30px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;color:#fff;font-size:17px}'
           '.hbg2 .y h4 em{background:#1E9E6A}.hbg2 .n h4 em{background:#E96118}.hbg2 p{margin:4px 0 8px;font-size:13.5px;color:#6B7F92;text-align:left!important}'
           '.hbg2 ul{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:1fr 1fr;gap:0 14px}.hbg2 .n ul{grid-template-columns:1fr}'
           '.hbg2 li{display:flex;align-items:center;gap:12px;padding:9px 0;border-top:1px solid #EEF1F5;text-align:left}.hbg2 li i{width:42px;height:42px;flex:none;border-radius:12px;display:flex;align-items:center;justify-content:center}'
           '.hbg2 .y li i{background:#E7F6EF}.hbg2 .n li i{background:#FFF0E6}.hbg2 li b{display:block;font-size:15px;color:#0A2540}.hbg2 li span{font-size:12.5px;color:#6B7F92;line-height:1.35}'
           '.hbgn{font-size:13px;color:#6B7F92;text-align:center!important;margin:6px 0 0}'
           '@media(max-width:760px){.hbg2{grid-template-columns:1fr}.hbg2>div{padding:16px 14px 8px}.hbg2 ul,.hbg2 .n ul{grid-template-columns:1fr 1fr;gap:0 10px}.hbg2 li{gap:8px;padding:8px 0}.hbg2 li i{width:34px;height:34px;border-radius:10px}.hbg2 li i svg{width:20px;height:20px}.hbg2 li b{font-size:13.5px}.hbg2 li span{font-size:11.5px}}</style>')
    return (css + '<div class="hgh"><b>Tiêu chuẩn bàn giao</b><span>Bàn giao liền tường · sẵn sàng hoàn thiện</span></div><div class="hbg2">'
            '<div class="y"><h4><em>✓</em>Có sẵn khi nhận nhà</h4><p>Theo tiêu chuẩn chủ đầu tư công bố</p><ul>' + li(Y, '#1E9E6A') + '</ul></div>'
            '<div class="n"><h4><em>+</em>Chủ nhà tự chọn</h4><p>Hoàn thiện theo mục đích ở hay cho thuê</p><ul>' + li(N, '#E96118') + '</ul></div></div>'
            '<p class="hbgn">Ảnh nội thất bên dưới là concept gợi ý của chủ đầu tư · không nhận nhà sớm · bàn giao dự kiến 11/2028, mốc chính xác theo hợp đồng mua bán</p>')


def _h(k, t, p=''):
    return '<div class="hs-h"><span>%s</span><h2>%s</h2>%s</div>' % (k, t, ('<p>%s</p>' % p) if p else '')


def _img(n, w, h, alt, cls=''):
    return '<img%s src="%s%s.webp" width="%d" height="%d" loading="lazy" decoding="async" alt="%s">' % ((' class="%s"' % cls) if cls else '', I2, n, w, h, alt)


def _pop(ctx, what, label, cls='btn'):
    return '<button type="button" class="%s" data-pop data-keep data-interest="%s – %s">%s</button>' % (cls, ctx, what, label)


def body(ctx='Trang chủ'):
    s = CSS + CSS2 + GAL_CSS
    # 1. Giới thiệu
    s += ('<section class="sec" id="gioi-thieu"><div class="wrap"><div class="hz"><figure>' + '<img src="' + I3 + 'pc-tt2.webp" width="1600" height="900" loading="lazy" decoding="async" alt="Phối cảnh Sun Saphia Residence bên biển lúc bình minh">' + '<span class="ma">Ảnh minh họa</span></figure><div>'
          '<div class="hs-h" style="text-align:left;margin:0 0 10px"><span>GIỚI THIỆU</span></div>'
          '<h3>Căn hộ <b>mặt biển đầu tiên</b> của Sun Group tại Đà Nẵng</h3>'
          '<p>Sáng mở rèm là biển Mỹ Khê, tối về là ánh pháo hoa phía sông Hàn. Dưới chân nhà là dãy shop tầng 1 – ăn uống, mua sắm không phải đi đâu. Một tòa tháp, ba khung trời: <b>biển, sông, núi</b>.</p>'
          '<p>Điều khiến nhiều người bất ngờ nhất lại không phải vị trí – mà là <b>mức vốn ban đầu</b> để sở hữu.</p>'
          '<div class="hcta">' + _pop(ctx, 'giới thiệu', 'Xem mức vốn ban đầu →') + '<a class="nx" href="#tong-quan">Xem tổng quan ↓</a></div></div></div></div></section>')
    # 2. Tổng quan
    s += ('<section class="sec alt" id="tong-quan"><div class="wrap">' + _h('TỔNG QUAN DỰ ÁN', 'Những <b>con số</b> làm nên Sun Saphia', 'Một tòa tháp duy nhất ở giao lộ Võ Nguyên Giáp – trục biển đẹp nhất Đà Nẵng')
          + '<div class="hk2"><div><b>30</b><span>tầng</span></div><div><b>782</b><span>căn hộ</span></div><div><b>~300 m</b><span>ra bãi tắm Sơn Thủy</span></div><div><b>3,5 m</b><span>chiều cao tầng</span></div>'
          '<div><b>3</b><span>loại căn: Studio, 1BR+, 2BR</span></div><div><b>Cấp I</b><span>công trình, niên hạn 100 năm</span></div><div><b>1.088</b><span>booking trong 1 buổi</span></div><div><b>11/12</b><span>Sun Talk · 14:00</span></div></div>'
          '<div class="hcdt"><i>🏢</i><div><b>Chủ đầu tư Sun Group</b><p>Nhà phát triển của Bà Nà Hills, Cầu Vàng, InterContinental Sơn Trà – thương hiệu đứng sau những biểu tượng du lịch của Đà Nẵng.</p></div></div>'
          '<div class="hgh"><b>Phối cảnh dự án</b><span>Tự chuyển ảnh · bấm để xem lớn</span></div>' + _gal([('pc-tt1', 'Toàn cảnh trục biển', 'Tòa tháp giữa công viên và biển'), ('pc-tt3', 'Mặt biển Sơn Thủy', 'Nhìn từ phía biển'), ('pc-a18', 'Bình minh trên biển', 'Phối cảnh từ trên cao'), ('pc-a12', 'Đêm ven biển', 'Ánh đèn trục Võ Nguyên Giáp'), ('pc-tt4', 'Hướng thành phố', 'Nhìn về Ngũ Hành Sơn'), ('pc-a22', 'Tòa tháp 30 tầng', 'Kiến trúc cảm hứng Chăm Pa'), ('pc-a11', 'Tòa tháp về đêm', 'Điểm nhấn trục biển'), ('pc-a1', 'Khối đế shop tầng 1', 'Ăn uống, mua sắm dưới chân nhà')]) + '<div class="hcc">' + _pop(ctx, 'tổng quan', 'Nhận hồ sơ dự án qua Zalo') + '</div></div></section>')
    # 3. Vị trí – bản đồ vẽ sẵn (data/vi-tri-ban-do.html)
    s += ('<section class="sec" id="vi-tri"><div class="wrap">' + _h('VỊ TRÍ', 'Mặt tiền <b>Võ Nguyên Giáp</b> – giữa dải resort nổi tiếng', 'Trước mặt là biển, cạnh công viên ven biển 2,45 ha, xung quanh là bệnh viện, trường học, siêu thị và các resort 5 sao')
          + open(os.path.join(os.path.dirname(os.path.abspath(__file__)), 'data', 'vi-tri-ban-do.html'), encoding='utf8').read().strip()
          + ('<div class="hgm"><style>.hgm{margin:18px 0 0;border:1px solid #D3EAF2;border-radius:16px;overflow:hidden;background:#EAF5F9;position:relative;aspect-ratio:16/7}'
             '.hgm iframe{position:absolute;inset:0;width:100%;height:100%;border:0}'
             '.hgm button{position:absolute;inset:0;width:100%;border:0;cursor:pointer;background:linear-gradient(135deg,#0B4F6C,#1B7A9A);color:#fff;font:inherit;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;padding:16px;text-align:center}'
             '.hgm button b{font-size:18px}.hgm button span{font-size:14px;opacity:.85}.hgm svg{width:38px;height:38px}'
             '@media(max-width:760px){.hgm{aspect-ratio:4/3}}</style>'
             '<button type="button" id="hgmB" aria-label="Mở bản đồ Google vị trí dự án"><svg viewBox="0 0 24 24" fill="#F6D58B" aria-hidden="true"><path d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg>'
             '<b>Xem vị trí trên Google Maps</b><span>Ngã ba Võ Nguyên Giáp – Trường Sa – Nguyễn Đức Thuận · phóng to, xem đường đi</span></button>'
             '<script>(function(){var b=document.getElementById("hgmB");if(!b)return;b.addEventListener("click",function(){var f=document.createElement("iframe");'
             'f.src="https://maps.google.com/maps?q=16.021068,108.257769&z=16&hl=vi&output=embed";f.title="Vị trí Sun Saphia Residence trên Google Maps";f.loading="lazy";f.referrerPolicy="no-referrer-when-downgrade";'
             'b.parentNode.appendChild(f);b.remove();try{if(window.gtag)gtag("event","xem_ban_do",{event_label:"vi-tri"})}catch(x){}})})();</script></div>')
          + '<div class="hcc">' + _pop(ctx, 'vị trí', 'Hỏi căn view pháo hoa →') + '<a class="nx" href="' + MAIN + '/quy-hoach">Xem bản đồ quy hoạch</a></div></div></section>')
    # 4. Tiện ích
    noi = [('ti-ho-boi-tran', 'Hồ bơi tràn bờ', 'Nhìn thẳng ra biển'), ('ti-be-suc-bien', 'Bể sục view biển', 'Thư giãn lúc hoàng hôn'), ('ti-khu-tam-nang', 'Khu tắm nắng', 'Ghế nằm cạnh hồ bơi'), ('khoi-de-shop-900', 'Shop tầng 1', 'Ăn uống, mua sắm dưới chân nhà'), ('ti-gym', 'Phòng gym', 'View cây xanh, thành phố'), ('ti-lounge-yoga', 'Lounge gym và yoga', 'Không gian thư giãn'), ('ti-sanh-don', 'Sảnh đón', 'Thiết kế cảm hứng Chăm Pa'), ('ti-sanh-tang', 'Sảnh chờ tầng', 'Sang trọng, ấm cúng')]
    ngoai = [('bai-tam-son-thuy-thuc-te-900', 'Bãi tắm Sơn Thủy', 'Đi bộ vài phút từ dự án'), ('bien-thuc-te-1-900', 'Biển Mỹ Khê', 'Ảnh thực tế'), ('mh-ngu-hanh-son', 'Ngũ Hành Sơn', 'Danh thắng ngay cạnh dự án'), ('ti-phao-hoa-song-han', 'Pháo hoa sông Hàn', 'Ảnh: Vivu Vietnam · CC BY-SA 4.0'), ('bien-thuc-te-4-900', 'Biển nhìn về Sơn Trà', 'Ảnh thực tế'), ('ba-duong-xuong-bien-900', 'Ba lối xuống biển', 'Từ trục Võ Nguyên Giáp ra bãi tắm'), ('bien-thuc-te-2-900', 'Bãi biển ngày hè', 'Ảnh thực tế'), ('bien-thuc-te-3-900', 'Biển Mỹ Khê buổi sáng', 'Ảnh thực tế')]
    fig = lambda L, k: '<div class="ht4 hpn" data-pane="%s"%s>' % (k, '' if k == 'noi' else ' hidden') + ''.join('<figure>' + (('<img src="%s%s-720.webp" width="720" height="540" loading="lazy" decoding="async" alt="%s">' % (I3, i, t)) if i.startswith('ti-') and i != 'ti-phao-hoa-song-han' else (('<img src="%s%s-720.webp" width="720" height="540" loading="lazy" decoding="async" alt="%s">' % (RAW + '6c11b234f6f139717ade67f52539917574770db7/landing/sun-saphia/v4/img/', i, t)) if i.startswith(('mh-', 'ti-phao')) else _img(i, 720, 540, t))) + '<figcaption>%s<small>%s</small></figcaption></figure>' % (t, d) for i, t, d in L) + '</div>'
    s += ('<section class="sec alt" id="tien-ich"><div class="wrap" data-tabs>' + _h('TIỆN ÍCH', 'Sống như <b>nghỉ dưỡng</b> mỗi ngày', 'Hồ bơi, sảnh, gym trong tòa – biển, công viên, shop ngay ngoài cửa (ảnh minh họa)')
          + '<div class="htab"><button type="button" class="on" data-tab="noi">🏊 Nội khu</button><button type="button" data-tab="ngoai">🌊 Ngoại khu</button></div>'
          + fig(noi, 'noi') + fig(ngoai, 'ngoai')
          + '<div class="hcc">' + _pop(ctx, 'tiện ích', 'Nhận trọn bộ ảnh tiện ích') + '</div></div></section>')
    # 5. Mặt bằng
    s += ('<section class="sec" id="mat-bang-3d"><div class="wrap">' + '<div id="ss4d-slot" style="border-radius:20px;overflow:hidden;min-height:200px"></div>' + '<div class="hcc">' + _pop(ctx, 'mặt bằng', 'Hỏi căn còn trống tầng đẹp →') + '<a class="nx" href="' + MAIN + '/mat-bang">Xem bản vẽ từng tầng</a></div>' + '<div class="hgh"><b>Tầm view theo tầng</b><span>Mỗi tầng một khung cảnh · ảnh minh họa</span></div>' + _gal([('view-tang-05', 'Tầng 5 · Phòng khách', 'View biển lúc bình minh'), ('view-tang-10', 'Tầng 10 · Ban công', 'View biển, đón bình minh'), ('view-tang-15', 'Tầng 15 · Phòng ngủ Studio', 'View sân bay, thành phố và biển'), ('view-tang-20', 'Tầng 20 · Ban công', 'View Ngũ Hành Sơn, sông Cổ Cò'), ('view-tang-25', 'Tầng 25 · Phòng ngủ', 'View sông và thành phố')]) + '</div></section>')
    # 6. Loại căn
    L = [('Studio', 'studio', 'mb-can-studio', 'NTR:ntr-studio-1', '30 m² · hợp cho thuê ngày'), ('1BR+', '1br', 'mb-can-1br', 'NTR:ntr-1br-7', '50 m² · ở hoặc cho thuê'), ('2BR', '2br', 'mb-can-2br', 'nt-2br-0', '60–70 m² · cho gia đình')]
    cards = ''.join('<div data-tabs><div class="im">' + _img(a2, 960, 641, 'Mặt bằng 2D căn ' + t) .replace('<img', '<img data-pane="2d"')
                    + (('<img class="v3" src="%s%s-720.webp" width="720" height="540" loading="lazy" decoding="async" alt="Nội thất 3D minh họa căn %s">' % (I3, a3[4:], t)) if a3.startswith('NTR:') else _img(a3, 672, 383, 'Nội thất 3D minh họa căn ' + t, 'v3')).replace('<img', '<img data-pane="3d" hidden')
                    + '<div class="sw"><button type="button" class="on" data-tab="2d">2D</button><button type="button" data-tab="3d">3D</button></div></div>'
                    '<div class="tx"><b>Căn hộ %s</b><em>%s</em>%s</div></div>' % (t, d, _pop(ctx, 'căn ' + t, 'Giá căn %s →' % t)) for t, k, a2, a3, d in L)
    s += ('<section class="sec alt" id="loai-can-hs"><div class="wrap">' + _h('LOẠI CĂN', 'Studio · 1BR+ · 2BR – <b>xem 2D, 3D</b>', 'Bố cục gọn, trần cao 3,5 m, ban công nhìn ra biển hoặc phố')
          + '<div class="hlc">' + cards + '</div>' + ban_giao() + '<div data-tabs><div class="hgh"><b>Nội thất căn hộ</b><span>Tự chuyển ảnh · bấm để xem lớn</span></div>'+ '<div class="htab" style="justify-content:flex-start"><button type="button" class="on" data-tab="st">Studio</button><button type="button" data-tab="br">1 phòng ngủ</button></div>'+ '<div data-pane="st">' + _gal(fit=True, items=[('ntr-studio-1', 'Căn Studio', 'Phòng ngủ'), ('ntr-studio-2', 'Căn Studio', 'Bếp và tủ đồ'), ('ntr-studio-3', 'Căn Studio', 'Giường nhìn ra ban công'), ('ntr-studio-4', 'Căn Studio', 'Góc nghỉ'), ('ntr-studio-5', 'Căn Studio', 'Phòng ngủ và TV'), ('ntr-studio-6', 'Căn Studio', 'Góc TV'), ('ntr-studio-7', 'Căn Studio', 'Lối vào'), ('ntr-studio-8', 'Căn Studio', 'Phòng tắm')]) + '</div><div data-pane="br" hidden>' + _gal(fit=True, items=[('ntr-1br-1', 'Căn 1 phòng ngủ', 'Bếp'), ('ntr-1br-2', 'Căn 1 phòng ngủ', 'Bếp và tủ'), ('ntr-1br-3', 'Căn 1 phòng ngủ', 'Bàn ăn'), ('ntr-1br-4', 'Căn 1 phòng ngủ', 'Bàn ăn cạnh ban công'), ('ntr-1br-5', 'Căn 1 phòng ngủ', 'Phòng ngủ phụ'), ('ntr-1br-6', 'Căn 1 phòng ngủ', 'Góc làm việc'), ('ntr-1br-7', 'Căn 1 phòng ngủ', 'Phòng khách'), ('ntr-1br-8', 'Căn 1 phòng ngủ', 'Phòng ngủ chính'), ('ntr-1br-9', 'Căn 1 phòng ngủ', 'Phòng ngủ chính'), ('ntr-1br-10', 'Căn 1 phòng ngủ', 'Tủ quần áo'), ('ntr-1br-11', 'Căn 1 phòng ngủ', 'Phòng tắm'), ('ntr-1br-12', 'Căn 1 phòng ngủ', 'Phòng tắm')]) + '</div></div>'+ '<div class="hcc">' + _pop(ctx, 'nội thất', 'Nhận bộ ảnh nội thất đầy đủ →') + '</div></div></section>')
    # 7. Chính sách (giữ khối tài chính)
    s += ('<section class="sec" id="tai-chinh"><div class="wrap">' + _h('CHÍNH SÁCH', 'Vốn ban đầu <b>bao nhiêu</b> là sở hữu?', 'Con số có thể khiến anh/chị bất ngờ. Bảng tính đúng căn mình chọn chỉ gửi qua Zalo.')
          + '<div class="hs-pay"><div><b>???</b><span>vốn đến khi nhận nhà</span></div><div><b>Có</b><span>ngân hàng hỗ trợ lãi suất</span></div><div><b>3%</b><span>chiết khấu Early Bird</span></div></div>'
          '<div class="hs-cf"><div class="hs-cfh"><span>💰 ƯỚC TÍNH DÒNG TIỀN · STUDIO CHO THUÊ NGÀY</span><b>~30 triệu<small>/tháng</small></b><em>~356 triệu/năm sau chi phí vận hành</em></div>'
          '<ul><li><b>2,5tr</b>giá thuê/đêm</li><li><b>60%</b>công suất lấp đầy</li><li><b>35%</b>chi phí vận hành</li></ul>'
          '<p>Ước tính theo giả định, không phải cam kết lợi nhuận. Bảng tính đúng căn, đúng tầng gửi qua Zalo.</p></div>'
          '<style>.hs-cf{display:grid;grid-template-columns:1.1fr 1.4fr;gap:10px 18px;align-items:center;margin:0 0 18px;padding:18px 20px;border-radius:18px;background:linear-gradient(135deg,#0A2540,#134A8E);color:#fff}'
          '.hs-cfh span{display:block;font-size:12px;letter-spacing:.12em;color:#FFC27A;font-weight:800}.hs-cfh b{display:block;font-size:clamp(34px,5vw,48px);line-height:1.05;margin:6px 0 2px}.hs-cfh b small{font-size:.45em;font-weight:600;opacity:.85}.hs-cfh em{font-style:normal;color:#DCE6EF;font-size:14px}'
          '.hs-cf ul{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(3,1fr);gap:8px}.hs-cf li{background:rgba(255,255,255,.1);border-radius:12px;padding:10px 6px;text-align:center;font-size:12.5px;color:#DCE6EF}.hs-cf li b{display:block;font-size:20px;color:#fff}'
          '.hs-cf p{grid-column:1/-1;margin:0;font-size:12.5px;color:#9FB8CC;text-align:left!important}@media(max-width:700px){.hs-cf{grid-template-columns:1fr}}</style>'
          '<div class="hcc">' + _pop(ctx, 'chính sách', 'Xem con số vốn ban đầu qua Zalo') + ' <a class="nx" href="' + MAIN + '/tinh-dong-tien">Tự tính dòng tiền →</a></div>'
          '<p class="src" style="text-align:center!important">Giá và chính sách dự kiến, theo công bố chính thức của chủ đầu tư.</p></div></section>')
    # 8. Tin tức
    N = [('/vi-sao-sun-group', 'phoi-canh-quang-truong-bien', 'CHỦ ĐẦU TƯ', 'Vì sao căn hộ Sun Group bên biển luôn được săn đón?'),
         ('/tinh-dong-tien', 'bien-dem-ban-cong-900', 'DÒNG TIỀN', 'Studio cho thuê ngày ở Đà Nẵng thu về bao nhiêu mỗi tháng?'),
         ('/quy-hoach', 'mini-ga', 'QUY HOẠCH', 'Ga tàu điện sân bay – Hội An cách dự án bao xa?'),
         ('/cho-thue', 'view-huong-dong-900', 'CHO THUÊ', 'Giá thuê căn hộ ven biển Mỹ Khê hiện nay'),
         ('/phap-ly', 'khoi-de-shop-900', 'PHÁP LÝ', 'Hồ sơ dự án và những điều cần biết trước khi giữ chỗ'),
         ('/trai-nghiem', 'tv-pool-1-720', 'TRẢI NGHIỆM', 'Một ngày sống ở Sun Saphia trông như thế nào?')]
    s += ('<section class="sec alt" id="tin-tuc"><div class="wrap">' + _h('TIN TỨC &amp; CHIA SẺ', 'Đọc trước khi <b>chọn căn</b>')
          + '<div class="hnw">' + ''.join('<a href="%s%s">' % (MAIN, u) + _img(i, 900, 506, t) + '<span><small>%s</small>%s</span></a>' % (k, t) for u, i, k, t in N) + '</div></div></section>')
    return s


def offer(ctx='Trang chủ'):
    return ('<section class="sec" id="dang-ky"><div class="wrap"><div class="hs-off"><div><div class="hs-h" style="text-align:left;margin:0 0 14px"><span>ĐỂ LẠI SỐ ZALO – NHẬN NGAY</span>'
            '<h2>3 tài liệu <b>chỉ gửi qua Zalo</b></h2></div><ul>'
            '<li>📋 Bảng giá dự kiến &amp; lịch thanh toán<em>Đúng căn, đúng tầng anh/chị quan tâm</em></li>'
            '<li>🌅 Giỏ căn view biển, view pháo hoa còn trống<em>Cập nhật theo giỏ hàng thực tế sau mở bán</em></li>'
            '<li>💰 Bảng dòng tiền cho thuê<em>Giá thuê, lấp đầy, lợi nhuận dự kiến từng loại căn</em></li></ul>'
            '<p style="margin-top:12px">Hoặc nhắn thẳng <a href="' + ZALO + '" target="_blank" rel="noopener"><b>Zalo ' + TEL_S + '</b></a></p></div>'
            + form('cuoi', ctx + ' – form cuối trang', h='h3') + '</div></div></section>')


def links():
    L = [('/bang-gia', 'Bảng giá', 'Giá theo tầng, loại căn'), ('/mat-bang', 'Mặt bằng', 'Bấm từng căn, xem 4D'), ('/tinh-dong-tien', 'Tính dòng tiền', 'Bảng tính cho thuê'),
         ('/quy-hoach', 'Quy hoạch', 'Công viên, trục biển, ga tàu'), ('/cho-thue', 'Cho thuê', 'Giá thuê khu vực'), ('/phap-ly', 'Pháp lý', 'Hồ sơ dự án, đại lý chính thức')]
    return ('<section class="sec alt" id="tim-hieu-them"><div class="wrap"><div class="hs-h"><span>XEM CHI TIẾT</span><h2>Tìm hiểu <b>từng hạng mục</b></h2></div><div class="hs-l">'
            + ''.join('<a href="%s%s">%s<small>%s</small></a>' % (MAIN, p, t, d) for p, t, d in L) + '</div></div></section>')
