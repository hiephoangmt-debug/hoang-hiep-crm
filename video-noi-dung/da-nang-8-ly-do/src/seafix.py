import sys, os, numpy as np
from PIL import Image
from scipy import ndimage as nd
GT=float(os.environ.get("GT",6));LT=float(os.environ.get("LT",190));z=int(sys.argv[1]); x0,x1,y0,y1=map(int,sys.argv[2:6]); out=sys.argv[6]
W=x1-x0+1;H=y1-y0+1
M=np.zeros((H*256,W*256,3),np.float32); have=np.zeros((H,W),bool)
for i in range(W):
  for j in range(H):
    f=f'tiles/{z}/{x0+i}/{y0+j}.jpg'
    if os.path.exists(f): M[j*256:(j+1)*256,i*256:(i+1)*256]=np.asarray(Image.open(f).convert('RGB'),np.float32); have[j,i]=True
lum=M.mean(2); sat=M.max(2)-M.min(2)
g=ndimage_std=np.sqrt(np.maximum(nd.uniform_filter(lum**2,7)-nd.uniform_filter(lum,7)**2,0))
cand=((g<6)&(lum<190)&(sat<60))|((g<14)&(lum<215)&(sat<60)&(M[...,2]>=M[...,1]-4))
cand=nd.binary_opening(cand,iterations=1)
lab,n=nd.label(cand)
# seeds: the open-sea components touching the east edge
seeds=set(np.unique(lab[:, -3:]))-{0}
sea=np.isin(lab,list(seeds))
sea=nd.binary_closing(sea,iterations=2)
RR=float(os.environ.get('RR',16))
dil=nd.distance_transform_edt(~sea)<=RR; clo=nd.distance_transform_edt(dil)>RR
neutral=(sat<30)&(M[...,2]>=M[...,1]-4)&(lum<float(os.environ.get('NL',225)))
sea=sea|(clo&neutral)
sea=nd.binary_closing(sea,iterations=2)
HA=float(os.environ.get('HA',0))
if HA>0:
  hl,hn=nd.label(~sea); idx=np.arange(1,hn+1)
  area=nd.sum(np.ones_like(lum),hl,idx); ms=nd.mean(sat,hl,idx)
  bt=set(np.unique(np.concatenate([hl[0],hl[-1],hl[:,0],hl[:,-1]])))
  small=[i for i,a,m in zip(idx,area,ms) if a<HA and m<40 and i not in bt]
  sea=sea|np.isin(hl,small); print('filled',len(small))
seacol=np.median(M[sea&(lum<70)],0) if (sea&(lum<70)).any() else np.array([13,34,44.])
soft=nd.gaussian_filter(sea.astype(np.float32),2.0)[...,None]
R=M*(1-soft)+seacol*soft
Image.fromarray(np.clip(R,0,255).astype(np.uint8)).resize((W*128,H*128)).save(out)
np.save(out+'.npy',sea); print('seacol',seacol, sea.mean())
if len(sys.argv)>7:
  for i in range(W):
    for j in range(H):
      if have[j,i]:
        Image.fromarray(np.clip(R[j*256:(j+1)*256,i*256:(i+1)*256],0,255).astype(np.uint8)).save(f'tiles/{z}/{x0+i}/{y0+j}.jpg',quality=92)
