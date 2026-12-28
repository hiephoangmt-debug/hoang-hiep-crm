# Ma Google Ads (AW-872503827) cho moi trang. Nhan chuyen doi lay o Google Ads > Muc tieu > Chuyen doi
# (phan sau dau "/" trong send_to). De trong = chua gui chuyen doi, chi ghi luot xem va su kien.
#   lead : "TATI Collection – Gửi form dự án" (7965902529)
#   lh   : "TATI Collection – Nhấp Zalo/Gọi" (7966046368)
#   hs   : "Tuyển dụng – Gửi hồ sơ ứng tuyển" (7926082695)
import glob,re
NHAN={'lead':'eEsWCMGNuNYdEJO0haAD','lh':'MV9XCKDxwNYdEJO0haAD','hs':'QgUACIfZucMdEJO0haAD'}
def ma():
    n=','.join(f"{k}:'{v}'" for k,v in NHAN.items())
    return ('<!-- gads -->\n<script async src="https://www.googletagmanager.com/gtag/js?id=AW-872503827"></script>\n<script>'
    "window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','AW-872503827');"
    "(function(){var N={"+n+"},X={};function cv(k){if(X[k])return;X[k]=1;try{gtag('event',k=='lh'?'contact':k=='hs'?'sign_up':'generate_lead',{event_label:location.pathname});"
    "if(N[k])gtag('event','conversion',{send_to:'AW-872503827/'+N[k]})}catch(e){}}window.tatiCv=cv;"
    "var F=window.fetch;if(F)window.fetch=function(u,o){var p=F.apply(this,arguments);try{var b=o&&o.body;if(/tro-ly\\/?$/.test(String(u))&&typeof b=='string'&&/\"dk\":1/.test(b)){var k=/\"hs\":1/.test(b)?'hs':'lead';p.then(function(r){if(r.ok)cv(k)})}}catch(e){}return p};"
    "document.addEventListener('click',function(e){var a=e.target.closest&&e.target.closest('a[href^=\"tel:\"],a[href*=\"zalo.me\"]');if(a)cv('lh')},true)})()"
    '</script>\n<!-- /gads -->')
def gan(G):
    m=ma()
    for f in glob.glob(G+'/site/**/*.html',recursive=True):
        h=open(f,encoding='utf8').read()
        if '</head>' not in h or 'xem-3d' in f: continue
        h=re.sub(r'<!-- gads -->.*?<!-- /gads -->\n?','',h,flags=re.S)
        if 'AW-872503827' in h: continue
        h=h.replace('</head>',m+'\n</head>',1);open(f,'w',encoding='utf8').write(h)
