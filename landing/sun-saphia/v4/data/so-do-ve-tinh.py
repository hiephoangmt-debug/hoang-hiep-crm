import sys;sys.path.insert(0,'.')
import numpy as np
from sat import tx
from PIL import Image,ImageFilter
x17,y17=tx(16.026,108.2535,17);X17,Y17=int(x17),int(y17)
x18,y18=tx(16.026,108.2535,18);X18,Y18=int(x18),int(y18)
def to18(x,y):return (X17*256+x)*2-X18*256,(Y17*256+y)*2-Y18*256
a=to18(250,230);b=to18(1280,1130)
im=Image.open('sat/im18.png').convert('RGB').crop((int(a[0]),int(a[1]),int(b[0]),int(b[1])))
print(im.size,a)
A=np.asarray(im).astype(float);R,G,B=A[...,0],A[...,1],A[...,2]
L=0.3*R+0.59*G+0.11*B;mx=A.max(-1);mn=A.min(-1);S=(mx-mn)/(mx+1)
sea=(B>R+12)&(G>R)&(L<150)
foam=(L>170)&(S<0.12)
sand=(R>165)&(G>150)&(B>115)&(R>=B)&(S<0.35)&~sea
road=(S<0.16)&(L>95)&(L<175)&~sand&~sea
grn=(G>R+4)&(G>B)&~sea
def blur(m,r):return np.asarray(Image.fromarray((m*255).astype('uint8')).filter(ImageFilter.GaussianBlur(r))).astype(float)/255
from scipy import ndimage as nd
seaM=blur(sea,5)>0.5
lab,n=nd.label(seaM);sz=nd.sum(seaM,lab,range(1,n+1));seaM=lab==(1+int(np.argmax(sz)))
# sea = everything east of the sea's western boundary per row (fills foam holes)
cols=np.arange(seaM.shape[1])[None,:]
first=np.where(seaM.any(1),np.argmax(seaM,1),seaM.shape[1])
first=nd.median_filter(first,size=41)
seaM=cols>=first[:,None]
dist=nd.distance_transform_edt(~seaM)
sandM=(blur(sand,3)>0.5)&~seaM&(dist<190)
lab,n=nd.label(sandM);sz=nd.sum(sandM,lab,range(1,n+1));sandM=np.isin(lab,1+np.where(sz>20000)[0])
sandM=nd.binary_closing(sandM,iterations=6)&~seaM
last=np.where(sandM.any(1),sandM.shape[1]-1-np.argmax(sandM[:,::-1],1),first)
last=nd.median_filter(last,size=31)
seaM=cols>np.minimum(first,last+1)[:,None]
sandM=sandM&~seaM
# land navy duotone
t=np.clip((L-30)/170,0,1)[...,None]
navy0=np.array([8,22,48]);navy1=np.array([40,74,122])
out=navy0+(navy1-navy0)*t
out=np.where(grn[...,None],out*0.85+np.array([10,40,40])*0.15,out)
rd=blur(road,1.2)[...,None];out=out*(1-rd*0.85)+np.array([120,150,190])*rd*0.85
# sand gold
gold=np.array([233,196,106])+(np.array([248,226,160])-np.array([233,196,106]))*np.clip((L-150)/90,0,1)[...,None]
sm=blur(sandM,1.5)[...,None];out=out*(1-sm)+gold*sm
# sea blue with foam
h,w=L.shape;gx=np.linspace(0,1,w)[None,:,None]
seaC=np.array([46,155,214])*(1-gx)+np.array([11,79,138])*gx
f=np.clip((L-105)/70,0,1)[...,None]
seaC=seaC*(1-f)+np.array([255,255,255])*f
sw=blur(seaM,2)[...,None];out=out*(1-sw)+seaC*sw
Image.fromarray(np.clip(out,0,255).astype('uint8')).save('sat/sty.png')
open('sty_off.txt','w').write(repr(a))
