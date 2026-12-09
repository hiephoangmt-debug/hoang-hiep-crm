import sys,base64
sys.path.insert(0,'.')
from t2p import load,path
L='/home/user/hoang-hiep-crm/phuquoc-today/logo/'
b9=load(900,'italic'); r7=load(700,'normal')
MW,MH=443,318
S=200/MH; mw=MW*S   # mark drawn 200 tall
X0=mw+6
p1,x=path('Phú Quốc',b9,74,X0,112); p2,x2=path('Today',b9,74,x+14,112)
p3,x3=path('KHÁM PHÁ ĐẢO NGỌC MỖI NGÀY',r7,18,X0+46,160,track=2.8)
def img(h): return 'data:image/webp;base64,'+base64.b64encode(open(L+'pq-icon.webp','rb').read()).decode()
CSS='''<style>
.pq-mk{animation:pqPop .9s cubic-bezier(.2,.7,.2,1) both,pqBob 4s 1s ease-in-out infinite;transform-box:fill-box;transform-origin:center}
.pq-tx{animation:pqSlide .9s .25s cubic-bezier(.2,.7,.2,1) both}
.pq-glow{transform-box:fill-box;transform-origin:center;animation:pqGlow 3s ease-in-out infinite}
.pq-lt{transform-box:fill-box;transform-origin:center;animation:pqBlink 1.6s ease-in-out infinite}
.pq-beam{transform-origin:325px 165px;animation:pqBeam 4s ease-in-out infinite}
.pq-shim{animation:pqShim 2.4s linear infinite}
.pq-wv{animation:pqWv 2.6s linear infinite}
.pq-sweep{animation:pqSweep 3.6s .8s ease-in-out infinite}
.pq-sp{transform-box:fill-box;transform-origin:center;animation:pqTw 2.4s ease-in-out infinite}
.pq-sp2{animation-delay:.8s}.pq-sp3{animation-delay:1.6s}
@keyframes pqPop{from{opacity:0;transform:scale(.8) rotate(-4deg)}to{opacity:1;transform:none}}
@keyframes pqBob{0%,100%{transform:translateY(0)}50%{transform:translateY(-5px)}}
@keyframes pqSlide{from{opacity:0;transform:translateX(-24px)}to{opacity:1;transform:none}}
@keyframes pqGlow{0%,100%{opacity:.1;transform:scale(.85)}50%{opacity:.75;transform:scale(1.15)}}
@keyframes pqBlink{0%,100%{opacity:.3;transform:scale(.7)}50%{opacity:1;transform:scale(1.5)}}
@keyframes pqBeam{0%{transform:rotate(-35deg);opacity:.15}50%{transform:rotate(25deg);opacity:.85}100%{transform:rotate(-35deg);opacity:.15}}
@keyframes pqShim{from{transform:translateX(-30px)}to{transform:translateX(30px)}}
@keyframes pqWv{from{transform:translateX(0)}to{transform:translateX(-60px)}}
@keyframes pqSweep{0%{transform:translateX(-160px)}55%,100%{transform:translateX(700px)}}
@keyframes pqTw{0%,100%{opacity:0;transform:scale(.3) rotate(0)}50%{opacity:1;transform:scale(1) rotate(45deg)}}
@media (prefers-reduced-motion:reduce){.pq-mk,.pq-tx,.pq-glow,.pq-lt,.pq-beam,.pq-shim,.pq-wv,.pq-sweep,.pq-sp{animation:none!important}.pq-sweep,.pq-sp{display:none}}
</style>'''
def mark(p,h,dark):
  sticker=f'<filter id="{p}St" x="-5%" y="-5%" width="110%" height="110%"><feMorphology in="SourceAlpha" operator="dilate" radius="4" result="d"/><feFlood flood-color="#fff"/><feComposite in2="d" operator="in" result="w"/><feMerge><feMergeNode in="w"/><feMergeNode in="SourceGraphic"/></feMerge></filter>' if dark else ''
  return f'''<defs>{sticker}
<clipPath id="{p}In"><circle cx="287" cy="170" r="86"/></clipPath>
<radialGradient id="{p}Sun"><stop offset="0" stop-color="#ffd27a"/><stop offset="1" stop-color="#ff8a1f" stop-opacity="0"/></radialGradient>
<linearGradient id="{p}Sw" x1="0" x2="1"><stop offset="0" stop-color="#fff" stop-opacity="0"/><stop offset=".5" stop-color="#fff" stop-opacity=".85"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></linearGradient>
<mask id="{p}Mk" mask-type="alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="{MW}" height="{MH}"><image href="{img(h)}" width="{MW}" height="{MH}"/></mask>
</defs>
<g transform="scale({S:.5f})"><g class="pq-mk">
 <g{' filter="url(#'+p+'St)"' if dark else ''}>
  <image href="{img(h)}" width="{MW}" height="{MH}"/>
 </g>
 <g clip-path="url(#{p}In)">
  <circle class="pq-glow" cx="305" cy="182" r="70" fill="url(#{p}Sun)"/>
  <g class="pq-shim"><path d="M200 230h26M238 235h34M210 242h24M252 247h26M222 253h20M196 249h14" stroke="#fff" stroke-width="2.4" stroke-linecap="round"/></g>
  <path class="pq-beam" d="M325 165 L420 140 L420 190 Z" fill="#fff5b8"/>
 </g>
 <circle class="pq-lt" cx="325" cy="165" r="4.5" fill="#fff8c8"/>
 <g fill="#fff"><path class="pq-sp" d="M262 60 l3 9 9 3 -9 3 -3 9 -3 -9 -9 -3 9 -3z"/><path class="pq-sp pq-sp2" d="M360 92 l2.4 7 7 2.4 -7 2.4 -2.4 7 -2.4 -7 -7 -2.4 7 -2.4z"/><path class="pq-sp pq-sp3" d="M232 128 l2 6 6 2 -6 2 -2 6 -2 -6 -6 -2 6 -2z"/></g>
 <g mask="url(#{p}Mk)"><g class="pq-wv" opacity=".75"><path d="M60 268 q20 -9 40 0 t40 0 t40 0 t40 0 t40 0 t40 0 t40 0 t40 0 t40 0" fill="none" stroke="#fff" stroke-width="2.2"/><path d="M60 290 q20 -8 40 0 t40 0 t40 0 t40 0 t40 0 t40 0 t40 0 t40 0 t40 0" fill="none" stroke="#bff3ff" stroke-width="1.8"/></g><rect class="pq-sweep" x="-60" y="0" width="90" height="{MH}" fill="url(#{p}Sw)" transform="skewX(-20)"/></g>
</g></g>'''
def lockup(p,dark=False,tag=True,h=495):
  ink='#ffffff' if dark else f'url(#{p}TB)'; sub='#ffffffd9' if dark else '#0a3d6b'
  defs=f'<defs><linearGradient id="{p}TB" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#1b6fae"/><stop offset="1" stop-color="#0a2a52"/></linearGradient><linearGradient id="{p}TO" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ff9a2e"/><stop offset="1" stop-color="#ee6a10"/></linearGradient></defs>'
  if tag:
    tx=f'<path fill="{ink}" d="{p1}"/><path fill="url(#{p}TO)" d="{p2}"/><rect x="{X0}" y="152" width="36" height="2.5" fill="#f47b20"/><path fill="{sub}" d="{p3}"/><rect x="{x3+10:.1f}" y="152" width="36" height="2.5" fill="#f47b20"/>'
    vb=f'-8 -8 {int(max(x2,x3+46)+20)} 216'
  else:
    tx=f'<g transform="translate(0 18)"><path fill="{ink}" d="{p1}"/><path fill="url(#{p}TO)" d="{p2}"/></g>'
    vb=f'-8 -8 {int(x2+16)} 216'
  return defs+mark(p,h,dark)+f'<g class="pq-tx">{tx}</g>',vb
def svg(p,dark=False,tag=True,h=495,cls='',css=True):
  body,vb=lockup(p,dark,tag,h)
  return f'<svg {("class=%s " % chr(34)+cls+chr(34)) if cls else ""}xmlns="http://www.w3.org/2000/svg" viewBox="{vb}" role="img" aria-label="Phú Quốc Today">{CSS if css else ""}{body}</svg>'
