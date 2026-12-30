# Dung lai logo TATI COLLECTION (ban 30/12/2026) tu hai file anh goc sang SVG.
import cv2,numpy as np,sys
from skimage.measure import find_contours,approximate_polygon
def net(p,mau=None):
    im=cv2.imread(p)[:,:,:3].astype(int);H,W=im.shape[:2]
    m=((im.min(2)<150)&((im.max(2)-im.min(2))>60)).astype(np.uint8)
    n,lb,st,_=cv2.connectedComponentsWithStats(m,connectivity=4)
    ds=[i for i in range(1,n) if st[i][4]>400];ds.sort(key=lambda i:st[i][0]);kq=[]
    x0=min(st[i][0] for i in ds);y0=min(st[i][1] for i in ds);x1=max(st[i][0]+st[i][2] for i in ds);y1=max(st[i][1]+st[i][3] for i in ds)
    k=2000/(x1-x0)
    # do phu muc de net min: dung khoang cach toi nen trang
    for i in ds:
        x,y,w,h,_a=st[i];p4=4;c=im[max(0,y-p4):y+h+p4,max(0,x-p4):x+w+p4];l=lb[max(0,y-p4):y+h+p4,max(0,x-p4):x+w+p4]
        px=im[lb==i];bgr=np.median(px,0).astype(int)
        gan=cv2.dilate((l==i).astype(np.uint8),np.ones((3,3)))
        d=(255-c).sum(2)/max(1,(255-bgr).sum());d=np.where(gan>0,d,0).clip(0,1).astype(np.float32)
        ox=max(0,x-p4)-x0+.5;oy=max(0,y-p4)-y0+.5;s=''
        for q in find_contours(cv2.GaussianBlur(d,(0,0),1.5),.5):   # duong vien chinh xac duoi 1 diem anh
            if len(q)<40: continue
            q=approximate_polygon(q,.2)[:-1]
            s+='M'+'L'.join(f'{(u+ox)*k:.1f} {(v+oy)*k:.1f}' for v,u in q)+'Z'
        kq.append((x,y,w,h,'#%02X%02X%02X'%tuple(bgr[::-1]),s))
    return kq,(y1-y0)*k,k
DO,VANG,LUC='#CC1F30','#FCB248','#00743F'
def dich(s,sx,sy,dx,dy):
    i=[0]
    def r(m):
        i[0]+=1;return f'{float(m[0])*(sx if i[0]%2 else sy)+(dx if i[0]%2 else dy):.1f}'
    import re;return re.sub(r'-?\d+\.\d',r,s)
if __name__=='__main__':
    kq,h,k=net(sys.argv[1]);D=[a[5] for a in kq]
    mau=[DO,VANG,LUC,DO];ps=lambda d,c:f'<path fill-rule="evenodd" fill="{c}" d="{d}"/>'
    svg=lambda vb,b:f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="{vb}">{b}</svg>'
    col=''.join(D[4:]);w=lambda n,s:open(n,'w').write(s)
    mg=svg(f'0 0 2000 {h:.0f}',''.join(map(ps,D[:4],mau))+ps(col,VANG));tr=svg(f'0 0 2000 {h:.0f}',ps(''.join(D),'#FFFFFF'))
    # ban hai dong: vi tri do tu anh IMG_1957 (goc 624,892; TATI rong 1312 cao 562; COLLECTION x 878..1936, y 1531..1668)
    K=2000/1312;xt=(1131-186)*k;a=2000/xt;b=562*K/h
    T4=[dich(d,a,b,0,0) for d in D[:4]];x0=(1213-186)*k;sc=1058*K/(2000-x0);C=dich(col,sc,137*K/h,254*K-x0*sc,639*K);H=776*K
    dc=svg(f'0 0 2000 {H:.0f}',''.join(map(ps,T4,mau))+ps(C,VANG))
    fv=svg('-300 -872 2600 2600','<rect x="-300" y="-872" width="2600" height="2600" rx="420" fill="#FFFFFF"/>'+''.join(map(ps,T4,mau)))
    for g in ('site/img/','img/'):
        for n in ('logo-ngang','tati-ngang','tc-mau'): w(g+n+'.svg',mg)
        for n in ('logo-trang','tc-trang'): w(g+n+'.svg',tr)
        for n in ('logo-doc','tc-doc'): w(g+n+'.svg',dc)
    w('site/favicon.svg',fv);w('favicon.svg',fv)
    q='nguon/khung.html';s=open(q,encoding='utf8').read();i=s.index('<div id="mm"');j=s.index('</svg>',i)
    lop=''.join(f'<g class="k k{n}">{ps(T4[n],mau[n])}</g>' for n in range(4))
    s=s[:i]+f'<div id="mm" aria-hidden="true"><i></i><i></i><svg viewBox="0 0 2000 {H:.0f}" aria-hidden="true"><clipPath id="ck"><rect x="-4" y="-4" width="2010" height="868"/></clipPath><g clip-path="url(#ck)">{lop}</g><g class="kc">{ps(C,VANG)}</g>'+s[j:]
    w(q,s);print(h,H,len(mg),len(tr),len(dc))
