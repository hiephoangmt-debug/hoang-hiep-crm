import json,math
LAT0,LAT1=10.465,9.905; LON0=103.80
S=1290.0; K=math.cos(math.radians(10.2))
def P(lat,lon): return ((lon-LON0)*K*S+122, (LAT0-lat)*S+20)
def rdp(pts,eps):
    if len(pts)<3: return pts
    (x1,y1),(x2,y2)=pts[0],pts[-1]; dx,dy=x2-x1,y2-y1; L=math.hypot(dx,dy) or 1e-9
    dmax,idx=0,0
    for i in range(1,len(pts)-1):
        d=abs(dy*pts[i][0]-dx*pts[i][1]+x2*y1-y2*x1)/L
        if d>dmax: dmax,idx=d,i
    if dmax>eps: return rdp(pts[:idx+1],eps)[:-1]+rdp(pts[idx:],eps)
    return [pts[0],pts[-1]]
def path(ring,eps=0.6):
    pts=[P(la,lo) for lo,la in ring]
    n=len(pts)//2; pts=rdp(pts[:n+1],eps)[:-1]+rdp(pts[n:],eps)
    return 'M'+' L'.join(f'{x:.1f},{y:.1f}' for x,y in pts)+' Z'
isl=path(json.load(open('s.json'))[0]['geojson']['coordinates'][0])
small=[]
for f in ['i_Hòn_Thơm.json','i_Hòn_Dừa_Phú_Quốc.json','i_Hòn_Rỏi.json','i_Hòn_Kim_Quy.json','i_Hòn_Mây_Rút.json','i_Hòn_Đồi_Mồi.json']:
    for r in json.load(open(f)):
        if r['geojson']['type']=='Polygon': small.append(path(r['geojson']['coordinates'][0],0.4)); break
pl={'centre':(10.2167,103.9600),'north':(10.3376,103.8560),'ganhdau':(10.3740,103.8470),'airport':(10.1698,103.9931),
    'longbeach':(10.1500,103.9690),'hamninh':(10.1800,104.0500),'saobeach':(10.0573,104.0367),'anthoi':(10.0230,104.0090),
    'hill1':(10.335,103.985),'hill2':(10.300,104.030),'hill3':(10.250,104.000),'park':(10.285,103.990),'sea':(10.06,103.82),'thom':(9.954,104.0176)}
pp={k:tuple(round(v) for v in P(*c)) for k,c in pl.items()}
json.dump({'island':isl,'islets':' '.join(small),'pts':pp},open('out.json','w'))
print(len(isl),pp, max(float(t.split(',')[0].lstrip('ML')) for t in isl.split(' ') if ',' in t))
