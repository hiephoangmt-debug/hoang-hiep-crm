"""Truc thoi gian lich thanh toan. truc([(tong da dong %, moc, ghi chu, nhan nha?)], coc)"""
import re
def _so(m):
    a=re.match(r'Ngày (\d+)$',m)
    if a: return ('n',int(a[1]))
    a=re.search(r'(?:\d+/)?(\d{1,2})/(\d{4})$',m)
    return ('t',int(a[2])*12+int(a[1])) if a else None
def cach(a,b):
    x,y=_so(a),_so(b)
    if not x or not y or x[0]!=y[0] or y[1]<=x[1]: return ''
    return f'{y[1]-x[1]} {"ngày" if x[0]=="n" else "tháng"}'
def truc(ds,coc=''):
    h='<ol class="tt">'+(f'<li class="co"><span class="mc">Bắt đầu</span><i></i><b>Cọc</b><small>{coc}</small></li>' if coc else '');tr=0;tm=''
    for c,m,g,n in ds:
        k=cach(tm,m) if tm else '';d=c-tr
        h+=f'<li class="{"nn" if n else ""}">'+(f'<em>{k}</em>' if k else '')+f'<span class="mc"'+(f' data-n="{m[5:]}"' if m.startswith('Ngày ') else '')+f'>{m}</span><i></i><b>'+(f'{d}<sup>%</sup>' if d else 'Nhận nhà')+f'</b><small>{g+"<br>" if g else ""}Đã đóng {c}%</small></li>';tr=c;tm=m
    return h+'</ol>'
