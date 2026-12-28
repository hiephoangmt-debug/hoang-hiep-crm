/* Dung toa nha 3D theo phoi canh, ve bang three.js trong lop rieng cua MapLibre. Toa do met: x dong, y bac, z len, goc tai O. */
import * as T from '../../thu-vien/three/three.module.js';
export {T};
const rnd=s=>()=>(s=(s*16807)%2147483647)/2147483647;
export const tranh=(w,h,f)=>{const c=document.createElement('canvas');c.width=w;c.height=h;f(c.getContext('2d'),w,h);const t=new T.CanvasTexture(c);t.colorSpace=T.SRGBColorSpace;t.wrapS=t.wrapT=T.RepeatWrapping;t.anisotropy=8;return t};
const NANG=(()=>{const v=new T.Vector3(-.45,.62,.64).normalize();return v})();
export const sang=(x,y,z)=>.74+.34*Math.max(0,x*NANG.x+y*NANG.y+z*NANG.z)+.05*z;
export class Khoi{/* gom tam giac cung mot vat lieu */constructor(){this.p=[];this.u=[];this.c=[]}
 tg(a,b,c,ua,ub,uc,m){this.p.push(...a,...b,...c);this.u.push(...ua,...ub,...uc);for(let i=0;i<3;i++)this.c.push(...m)}
 tu(a,b,c,d,u,m){this.tg(a,b,c,u[0],u[1],u[2],m);this.tg(a,c,d,u[0],u[2],u[3],m)}
 tuong(P,z0,z1,s=1,mau=[1,1,1],dich=0){const n=P.length;let A=0;for(let i=0;i<n;i++){const a=P[i],b=P[(i+1)%n];A+=a[0]*b[1]-b[0]*a[1]}const k=Math.sign(A);for(let i=0;i<n;i++){const a=P[i],b=P[(i+1)%n],L=Math.hypot(b[0]-a[0],b[1]-a[1]);if(L<.01)continue;const nx=(b[1]-a[1])/L*k,ny=-(b[0]-a[0])/L*k,g=sang(nx,ny,0),R=Math.max(1,Math.round(L/s))*s;this.tu([...a,z0],[...b,z0],[...b,z1],[...a,z1],[[0+dich,z0],[R+dich,z0],[R+dich,z1],[0+dich,z1]],mau.map(q=>q*g))}}
 mat(P,z,mau=[1,1,1],s=1){const t=T.ShapeUtils.triangulateShape(P.map(q=>new T.Vector2(...q)),[]),g=sang(0,0,1);t.forEach(([a,b,c])=>this.tg([...P[a],z],[...P[b],z],[...P[c],z],P[a].map(q=>q/s),P[b].map(q=>q/s),P[c].map(q=>q/s),mau.map(q=>q*g)))}
 khoi(P,z0,z1,mau){this.tuong(P,z0,z1,1,mau);this.mat(P,z1,mau);if(z0>1)this.mat(P,z0,mau.map(q=>q*.6))}
 hop(o,ux,uy,a,b,z0,z1,mau){/* hop chu nhat: tam o, truc ux, uy (don vi), nua canh a,b */const q=(i,j)=>[o[0]+ux[0]*a*i+uy[0]*b*j,o[1]+ux[1]*a*i+uy[1]*b*j];this.khoi([q(-1,-1),q(1,-1),q(1,1),q(-1,1)],z0,z1,mau)}
 luoi(vl){const g=new T.BufferGeometry;g.setAttribute('position',new T.Float32BufferAttribute(this.p,3));g.setAttribute('uv',new T.Float32BufferAttribute(this.u,2));g.setAttribute('color',new T.Float32BufferAttribute(this.c,3));const m=new T.Mesh(g,vl);m.frustumCulled=false;return m}}
export const mau=h=>{const c=new T.Color(h);return[c.r,c.g,c.b]};
export const vl=(map,x={})=>new T.MeshBasicMaterial({map:map||null,vertexColors:true,side:T.DoubleSide,...x});
/* noi rong da giac n met */
export const no=(P,d)=>{const n=P.length;let A=0;P.forEach((a,i)=>{const b=P[(i+1)%n];A+=a[0]*b[1]-b[0]*a[1]});const k=Math.sign(A)*d;return P.map((p,i)=>{const a=P[(i+n-1)%n],b=P[(i+1)%n],h=(u,v)=>{const L=Math.hypot(v[0]-u[0],v[1]-u[1]);return[(v[1]-u[1])/L*k,-(v[0]-u[0])/L*k]},[x1,y1]=h(a,p),[x2,y2]=h(p,b),m=1+(x1*x2+y1*y2)/(k*k||1);return[p[0]+(x1+x2)/m,p[1]+(y1+y2)/m]})};
/* cay: cum cau thap da giac, to bong san */
export const cay=(ds)=>{const K=new Khoi,R=rnd(77),G=['#5f8f3c','#6fa045','#4f8138','#7fae4e'].map(mau),g=new T.IcosahedronGeometry(1,1).toNonIndexed().attributes.position.array;ds.forEach(([x,y,s=1,co=0])=>{const c=G[R()*4|0];K.hop([x,y],[1,0],[0,1],.14*s,.14*s,0,(co?5.5:2.2)*s,mau('#7a624a'));const q=co?7:3;for(let i=0;i<q;i++){const a=i/q*6.283+R(),r=co?1.5*s:.8*s*(i>0),cx=x+Math.cos(a)*r,cy=y+Math.sin(a)*r,cz=co?5.7*s:(2.9+(i==0?.9:0)+R()*.4)*s,rx=(co?1.5:1.55-.2*(i>0))*s,rz=(co?.28:1.35)*s;for(let j=0;j<g.length;j+=9){const V=[0,3,6].map(k=>[g[j+k],g[j+k+1],g[j+k+2]]),nx=(V[0][0]+V[1][0]+V[2][0])/3,ny=(V[0][1]+V[1][1]+V[2][1])/3,nz=(V[0][2]+V[1][2]+V[2][2])/3,l=.62+.5*Math.max(0,nx*NANG.x+ny*NANG.y+nz*NANG.z)+.12*nz,m=c.map(v=>v*l);K.tg(...V.map(v=>[cx+v[0]*rx,cy+v[1]*rx,cz+v[2]*rz]),[0,0],[0,0],[0,0],m)}}});return K.luoi(vl())};
/* mat dat ve bang canvas: chong hai mep mem, phu sach quanh chan toa */
export const san=(x0,y0,x1,y1,f,px=8)=>{const w=(x1-x0)*px|0,h=(y1-y0)*px|0,t=tranh(w,h,g=>{g.setTransform(px,0,0,-px,-x0*px,y1*px);f(g)});t.wrapS=t.wrapT=T.ClampToEdgeWrapping;const K=new Khoi;K.tu([x0,y0,.06],[x1,y0,.06],[x1,y1,.06],[x0,y1,.06],[[0,0],[1,0],[1,1],[0,1]],[1,1,1]);const m=K.luoi(vl(t,{transparent:true,depthWrite:false}));m.renderOrder=-5;return m};
export const duong=(g,P)=>{g.beginPath();P.forEach((q,i)=>i?g.lineTo(...q):g.moveTo(...q));g.closePath()};
export const co=(g,x0,y0,x1,y1,n=5000)=>{const R=rnd(9);for(let i=0;i<n;i++){g.fillStyle=['rgba(70,110,45,.35)','rgba(170,200,110,.3)','rgba(110,150,65,.3)'][i%3];g.fillRect(x0+R()*(x1-x0),y0+R()*(y1-y0),.3,.3)}};
/* lop MapLibre */
export const lop=(id,O)=>{const S=new T.Scene,C=new T.Camera,ml=window.maplibregl,L={id,type:'custom',renderingMode:'3d',S,mt:null,
 onAdd(M,gl){L.M=M;L.r=new T.WebGLRenderer({canvas:M.getCanvas(),context:gl,antialias:true});L.r.autoClear=false;const o=ml.MercatorCoordinate.fromLngLat(O,0),s=o.meterInMercatorCoordinateUnits();L.l=new T.Matrix4().makeTranslation(o.x,o.y,o.z).scale(new T.Vector3(s,-s,s))},
 render(gl,m){const a=m.length?m:(m.defaultProjectionData||{}).mainMatrix;L.mt=new T.Matrix4().fromArray(a).multiply(L.l);C.projectionMatrix=L.mt;C.projectionMatrixInverse.copy(L.mt).invert();L.r.resetState();L.r.render(S,C);L.r.resetState()},
 diem(x,y,z){if(!L.mt)return null;const v=new T.Vector4(x,y,z,1).applyMatrix4(L.mt),c=L.M.getContainer();return v.w<=0?null:[(v.x/v.w+1)/2*c.clientWidth,(1-v.y/v.w)/2*c.clientHeight]}};return L};

/* ===== SUN SOLAR: khung kem trang, nen than chi, ban cong kinh, khoi de lam dung, tang 20 kinh va gian khung mai ===== */
export const solar=(L,Pm)=>{const O=(...q)=>Pm(...q),NH=new T.Group;L.S.add(NH);
 const tuong=tranh(1024,1024,(g,W,H)=>{const R=rnd(31),bw=W/4,fh=H/4;g.fillStyle='#4b4c50';g.fillRect(0,0,W,H);for(let f=0;f<4;f++)for(let b=0;b<4;b++){const x=b*bw,y=f*fh,bc=(b+(f>>1))%2,am=R()<.13,q=g.createLinearGradient(x,y,x+bw*.6,y+fh);q.addColorStop(0,am?'#dcc7a0':'#a3b9c4');q.addColorStop(.5,am?'#a58c69':'#63798a');q.addColorStop(1,am?'#6f6150':'#38495a');g.fillStyle=q;const gx=x+(bc?26:70),gw=bw-(bc?52:112);g.fillRect(gx,y+34,gw,fh-52);g.fillStyle='rgba(255,255,255,.16)';g.beginPath();g.moveTo(gx+gw*.15,y+34);g.lineTo(gx+gw*.45,y+34);g.lineTo(gx+gw*.2,y+fh-18);g.lineTo(gx,y+fh-18);g.lineTo(gx,y+fh*.55);g.fill();g.fillStyle='#2c3035';for(let i=1;i<3;i++)g.fillRect(gx+gw*i/3-2,y+34,4,fh-52);if(bc){g.fillStyle='rgba(222,238,244,.62)';g.fillRect(x+16,y+fh-100,bw-32,78);g.fillStyle='#f4f1ea';g.fillRect(x+12,y+fh-104,bw-24,7)}}
  g.fillStyle='#f3efe6';for(let b=0;b<4;b++){g.fillRect(b*bw-11,0,22,H)}g.fillRect(W-11,0,11,H);for(let f=0;f<4;f++)g.fillRect(0,f*fh-(f%2?6:13),W,f%2?12:26);g.fillRect(0,H-13,W,13)});
 const de=tranh(1024,1024,(g,W,H)=>{const q=g.createLinearGradient(0,0,0,H);q.addColorStop(0,'#8fa9b8');q.addColorStop(.55,'#c79e66');q.addColorStop(1,'#f0c886');g.fillStyle=q;g.fillRect(0,0,W,H);g.fillStyle='rgba(40,48,54,.75)';for(let i=0;i<16;i++)g.fillRect(i*64+30,0,5,H);for(const y of [0,.2,.4,.6,.8])g.fillRect(0,y*H,W,9);g.fillStyle='#f3efe6';for(let i=0;i<=8;i++)g.fillRect(i*128-13,0,26,H*.8);for(let i=0;i<=4;i++)g.fillRect(i*256-16,0,32,H);g.fillRect(0,0,W,24);g.fillRect(0,H*.79,W,16)});
 tuong.repeat.set(1/14.8,1/13.6);de.repeat.set(1/16,1/22);
 const vt=vl(tuong),vd=vl(de),vk=vl(),KEM=mau('#f3efe6'),THAN=mau('#55565a'),vien=(e)=>[[169,164],[e,164],[e,914],[1242,914],[1242,716],[169,716]].map(q=>O(...q));
 const lan=tranh(256,256,(g)=>{g.fillStyle='#d9d5cb';g.fillRect(0,0,256,256);g.strokeStyle='rgba(120,115,105,.35)';g.lineWidth=2;for(let i=0;i<=8;i++){g.strokeRect(-1,i*32,258,32);for(let j=0;j<8;j++)g.strokeRect(j*32+(i%2)*16,i*32,32,32)}});lan.repeat.set(1/6,1/6);
 /* san quanh toa */
 {const V=vien(1632),m=[V.map(q=>q[0]),V.map(q=>q[1])],x0=Math.min(...m[0])-15,x1=Math.max(...m[0])+15,y0=Math.min(...m[1])-15,y1=Math.max(...m[1])+9;
 const dat=no(V,0),nen=san(x0,y0,x1,y1,g=>{g.save();duong(g,[[60,30],[1740,30],[1740,1048],[60,1048]].map(q=>O(...q)));g.clip();g.lineJoin='round';g.fillStyle=g.strokeStyle='#8fb465';g.lineWidth=22;duong(g,V);g.fill();g.stroke();co(g,x0,y0,x1,y1);g.strokeStyle='#efece4';g.lineWidth=9.4;duong(g,V);g.stroke();g.strokeStyle='#dcd7cb';g.fillStyle='#dcd7cb';g.lineWidth=8.6;duong(g,V);g.fill();g.stroke();g.strokeStyle='rgba(120,112,98,.35)';g.lineWidth=.08;for(let i=0;i<70;i++){g.beginPath();g.moveTo(x0,y0+i*1.2);g.lineTo(x1,y0+i*1.2);g.globalAlpha=.0;g.stroke();g.globalAlpha=1}/* duong don khach truoc cua, phia Le Duan */g.fillStyle='#c9c4b8';duong(g,[[1632,100],[1740,100],[1740,980],[1632,980]].map(q=>O(...q)));g.fill();/* bong chan */g.shadowColor='rgba(20,30,30,.55)';g.shadowBlur=26;g.fillStyle='#777';duong(g,V);g.fill();g.restore()},9);L.S.add(nen);
 const c=[];for(let x=230;x<1600;x+=150)c.push([...O(x,75),.8]);for(let x=230;x<1200;x+=150)c.push([...O(x,820),.95]);for(let y=250;y<900;y+=150)c.push([...O(85,y),.85]);for(const y of [150,330,730,930])c.push([...O(1712,y),1,1]);L.S.add(cay(c))}
 return ({ti,cao,tron})=>{NH.children.slice().forEach(m=>{m.geometry.dispose();NH.remove(m)});const A=new Khoi,B=new Khoi,D=new Khoi,n=tron?20:ti,V1=vien(1632),V2=vien(1557),z5=cao(Math.min(5,n));
  B.tuong(V1,0,z5,4);if(n>5){D.mat(V1,z5,mau('#b9cf98'));D.tuong(no(V1,.05),z5,z5+1.1,1,KEM);A.tuong(V2,z5,cao(Math.min(n,19)),3.7,[1,1,1]);if(n>19)B.tuong(no(V2,-.5),cao(19),cao(20),4,mau('#dfeaf0'))}
  /* phao ngang va tru dung nho ra */
  const net=(V,z,d,h,m=KEM)=>{const a=no(V,d);D.khoi(a,z,z+h,m)};net(V1,0,.3,.5);for(let i=1;i<=Math.min(5,n);i++)if(i==1||i==5)net(V1,cao(i)-.55,.55,.55);for(let i=7;i<=n;i+=2)net(V2,cao(i)-.35,.5,.42);if(n>5&&(n%2==0))net(V2,cao(n)-.3,.35,.3);
  const tru=(V,z0,z1,s,r,d)=>{const k=V.length;let ar=0;V.forEach((a,i)=>{const b=V[(i+1)%k];ar+=a[0]*b[1]-b[0]*a[1]});const sg=Math.sign(ar);V.forEach((a,i)=>{const b=V[(i+1)%k],l=Math.hypot(b[0]-a[0],b[1]-a[1]),u=[(b[0]-a[0])/l,(b[1]-a[1])/l],nn=[u[1]*sg,-u[0]*sg],q=Math.max(1,Math.round(l/s));for(let j=0;j<=q;j++){const t=l*j/q;D.hop([a[0]+u[0]*t+nn[0]*d/2,a[1]+u[1]*t+nn[1]*d/2],u,nn,r,d/2,z0,z1,KEM)}})};
  tru(V1,0,z5,4,.28,.55);if(n>5)tru(V2,z5,cao(n),7.4,.24,.5);
  /* dai than chi o goc va khoi thang may */if(n>5)for(const [x,y,a] of [[1557,440,60],[169,440,70],[700,164,60],[1000,164,45]]){const p=O(x,y),w=x==1557||x==169,p2=w?O(x,y+a):O(x+a,y),l=Math.hypot(p2[0]-p[0],p2[1]-p[1]),u=[(p2[0]-p[0])/l,(p2[1]-p[1])/l],v=[-u[1],u[0]];D.hop(p,u,v,l,.42,z5,cao(n)-.2,THAN)}
  if(tron){const z=cao(20);D.mat(V2,z,mau('#cfcac0'));const K=no(V2,.1);tru(K,z,z+4.4,5,.2,.35);const mep=no(V2,.35);D.tuong(mep,z+4,z+4.6,1,KEM);D.tuong(no(V2,-.4),z+4,z+4.6,1,KEM);for(let x=230;x<1540;x+=110){const a=O(x,164),b=O(x,x<1242?716:914),l=Math.hypot(b[0]-a[0],b[1]-a[1])/2,u=[(b[0]-a[0])/2/l,(b[1]-a[1])/2/l];D.hop([(a[0]+b[0])/2,(a[1]+b[1])/2],u,[-u[1],u[0]],l,.14,z+4.1,z+4.5,KEM)}D.khoi([[640,300],[960,300],[960,560],[640,560]].map(q=>O(...q)),z,z+3.2,mau('#8d8f92'));D.mat([[240,200],[560,200],[560,330],[240,330]].map(q=>O(...q)),z+.15,mau('#4fc3dc'));}
  [[A,vt],[B,vd],[D,vk]].forEach(([k,v])=>{if(k.p.length)NH.add(k.luoi(v))});L.M&&L.M.triggerRepaint()}};

/* ===== SUN GALAXY: dung theo phoi canh cua chu dau tu. u: doc song, v: ngang (am la phia song), z: cao =====
   Lop truoc nam mang kinh so le, vuon giua than, nua duoi dai trang uon song; hai dau la khoi ban cong bo goc thap hon;
   phia sau hai khoi tach nhau boi khe doc, noi bang cau kinh tren dinh; vong Moon Gate vang chi xuyen lop truoc; san rong vuot duong ra bo song */
export const galaxy=(L,G)=>{const VT=[],K=(m)=>{const k=new Khoi;VT.push([k,m]);return k},Lf=102,TM=98.5,R=34.5,ZD=18,ZS=34,VG=93,VT0=99,U0=[[0,0],[0,0],[0,0],[0,0]];
 const TRANG=mau('#eef1f3'),THEP=mau('#a9b9c9'),TOI=mau('#262d37'),KEM=mau('#d9d0bf'),VANG=mau('#e9bd62');
 /* vat lieu ve tay: 8 buoc x 8 tang mot o */
 const o88=(ve)=>{const t=tranh(1024,1024,(g,W,H)=>{const q=rnd(17);for(let f=0;f<8;f++)for(let b=0;b<8;b++)ve(g,b*W/8,f*H/8,W/8,H/8,q,b,f)});return t};
 const kinh=(g,x,y,w,h,am)=>{const l=g.createLinearGradient(x,y,x+w*.4,y+h);l.addColorStop(0,am?'#e2c48c':'#8ea6be');l.addColorStop(.55,am?'#a98a58':'#4f667f');l.addColorStop(1,am?'#6c583a':'#26364a');g.fillStyle=l;g.fillRect(x,y,w,h)};
 const tTren=o88((g,x,y,w,h,q,b,f)=>{kinh(g,x,y,w,h,0);if(q()<.06){g.fillStyle='rgba(255,214,140,.32)';g.fillRect(x,y,w,h)}const lo=b%2;g.fillStyle='rgba(18,27,40,.6)';g.fillRect(x+(lo?w*.12:w*.5),y+h*.2,w*.4,h*.46);g.fillStyle='rgba(196,214,230,.62)';g.fillRect(x+(lo?w*.1:w*.48),y+h*.66,w*.44,h*.24);g.fillStyle='#93a5b8';g.fillRect(x,y+h*.92,w,h*.1);g.fillStyle='#dfe7ee';g.fillRect(x-3,y,b%2?6:11,h)});
 const tDuoi=o88((g,x,y,w,h,q,b,f)=>{kinh(g,x,y,w,h,0);if(q()<.07){g.fillStyle='rgba(255,210,135,.34)';g.fillRect(x,y,w,h)}g.fillStyle='rgba(16,24,36,.58)';g.fillRect(x+w*.08,y+h*.14,w*(b%2?.34:.5),h*.5);g.fillStyle='rgba(186,205,222,.72)';g.fillRect(x+w*.04,y+h*.6,w*.8,h*.26);g.fillStyle='#e8edf1';g.fillRect(x,y+h*.87,w,h*.13);g.fillStyle='#5e6d7e';g.fillRect(x-2,y,b%2?4:8,h*.87)});
 const tCanh=o88((g,x,y,w,h,q,b,f)=>{g.fillStyle='#1d2632';g.fillRect(x,y,w,h);kinh(g,x+w*.1,y+h*.1,w*.8,h*.56,0);if(q()<.08){g.fillStyle='rgba(255,210,135,.35)';g.fillRect(x+w*.1,y+h*.1,w*.8,h*.4)};g.fillStyle='rgba(190,210,226,.6)';g.fillRect(x,y+h*.52,w,h*.3);g.fillStyle='#f1f4f6';g.fillRect(x,y+h*.84,w,h*.16);g.fillStyle='#d5dde4';g.fillRect(x-4,y,b%2?5:9,h)});
 const tSau=o88((g,x,y,w,h,q,b,f)=>{const am=q()<.06;const l=g.createLinearGradient(x,y,x,y+h);l.addColorStop(0,am?'#8c8371':'#6a7985');l.addColorStop(1,am?'#4a4538':'#27313b');g.fillStyle=l;g.fillRect(x,y,w,h);g.fillStyle='rgba(12,16,22,.55)';g.fillRect(x+w*.18,y+h*.3,w*.62,h*.45);g.fillStyle='#7b8792';g.fillRect(x,y+h*.86,w,h*.14);g.fillStyle='#39434e';g.fillRect(x-4,y,9,h)});
 const tGuong=tranh(1024,1024,(g,W,H)=>{const l=g.createLinearGradient(0,0,W,H);l.addColorStop(0,'#c3d6e4');l.addColorStop(.4,'#7f9bb2');l.addColorStop(.7,'#4d6780');l.addColorStop(1,'#a7bed0');g.fillStyle=l;g.fillRect(0,0,W,H);g.fillStyle='rgba(28,40,54,.55)';for(let i=0;i<=16;i++)g.fillRect(i*W/16-2,0,4,H);for(let i=0;i<=16;i++)g.fillRect(0,i*H/16-3,W,6)});
 const tDeS=tranh(512,512,(g,W,H)=>{g.fillStyle='#cfc9bd';g.fillRect(0,0,W,H);for(let i=0;i<8;i++){const y=i*64;g.fillStyle='#4d5258';g.fillRect(0,y+16,W,34);for(let b=0;b<8;b++){g.fillStyle=(i*3+b)%7==0?'#a89a7c':'#77818a';g.fillRect(b*64+6,y+18,52,30)}}g.fillStyle='#b7b0a3';for(let b=0;b<=8;b++)g.fillRect(b*64-3,0,6,H)});
 const tDeT=tranh(1024,512,(g,W,H)=>{const l=g.createLinearGradient(0,0,0,H);l.addColorStop(0,'#c7dbe6');l.addColorStop(.5,'#e7cf9c');l.addColorStop(1,'#f7dca2');g.fillStyle=l;g.fillRect(0,0,W,H);g.fillStyle='rgba(70,80,90,.55)';for(let i=0;i<=32;i++)g.fillRect(i*32-2,0,4,H);g.fillStyle='#f4f2ec';for(const y of [0,.32,.66])g.fillRect(0,y*H,W,18)});
 const tBac=tranh(1024,512,(g,W,H)=>{g.fillStyle='#c9d3db';g.fillRect(0,0,W,H);for(let i=0;i<26;i++){g.strokeStyle=['rgba(255,255,255,.85)','rgba(120,142,160,.55)','rgba(226,234,240,.8)'][i%3];g.lineWidth=7+(i*7)%12;g.beginPath();for(let x=-20;x<=W+20;x+=16)g.lineTo(x,i*20+9*Math.sin(x/W*6.2832*(1+i%3)+i*1.7));g.stroke()}});
 for(const t of [tTren,tDuoi,tCanh,tSau])t.repeat.set(1/29.6,1/28);tGuong.repeat.set(1/40,1/56);tDeS.repeat.set(1/40,1/34);tDeT.repeat.set(1/48,1/ZD);tBac.repeat.set(1/50,1/16);
 const A=K(tTren),B=K(tDuoi),C=K(tCanh),S=K(tSau),GU=K(tGuong),E=K(tDeS),F=K(tDeT),X=K(tBac),D=K(null);
 const sg=(vx,uy)=>{const p=G(vx,uy),q=G(0,0),l=Math.hypot(p[0]-q[0],p[1]-q[1])||1;return sang((p[0]-q[0])/l,(p[1]-q[1])/l,0)};
 const gT=sg(-1,0),gS=sg(1,0);
 /* mat phang song song song, co the khoet tron */
 const mang=(k,v,u0,u1,z0,z1,g,o={})=>{const n=Math.max(1,Math.ceil((u1-u0)/1.5)),r=o.r||0,ho=x=>Math.abs(x)<r?Math.sqrt(r*r-x*x):0;for(let i=0;i<n;i++){const a=u0+(u1-u0)*i/n,b=u0+(u1-u0)*(i+1)/n,ta=typeof z1=='function'?z1(a):z1,tb=typeof z1=='function'?z1(b):z1,ha=ho(a),hb=ho(b),q=(p,w,s,t)=>{s=Math.max(s,p);t=Math.max(t,w);if(s-p<.02&&t-w<.02)return;k.tu([...G(v,a),p],[...G(v,b),w],[...G(v,b),t],[...G(v,a),s],[[a,p],[b,w],[b,t],[a,s]],[g,g,g])};
  if(!ha&&!hb)q(z0,z0,ta,tb);else{q(z0,z0,Math.min(ta,TM-ha),Math.min(tb,TM-hb));q(Math.max(z0,TM+ha),Math.max(z0,TM+hb),ta,tb)}}};
 const ngang=(k,u,v0,v1,z0,z1,g)=>k.tu([...G(v0,u),z0],[...G(v1,u),z0],[...G(v1,u),z1],[...G(v0,u),z1],[[v0,z0],[v1,z0],[v1,z1],[v0,z1]],[g,g,g]);
 const hop=(v0,v1,u0,u1,z0,z1,m)=>D.khoi([[v0,u0],[v1,u0],[v1,u1],[v0,u1]].map(q=>G(...q)),z0,z1,m);
 /* ---- lop truoc: v -20 toi -2 ---- */
 const VF=-20,KHE=[-69,-36,36,69],DOAN=[[-Lf,-70.6],[-67.4,-37.4],[-34.6,34.6],[37.4,67.4],[70.6,Lf]],din=u=>167+15*Math.pow(Math.abs(u)/Lf,1.6),RL=R+2.2;
 DOAN.forEach(([a,b],i)=>{const h=u=>din(u);mang(A,VF,a,b,VT0,h,gT,{r:RL});/* mep dung trang hai ben */for(const u of [a,b]){const z0=Math.abs(u)<RL?TM+Math.sqrt(RL*RL-u*u):VT0;hop(VF-.55,VF+.5,u-.28,u+.28,z0,h(u)+1.2,TRANG);hop(VF+.5,VF+3,u-.12,u+.12,z0,h(u),TOI)}
  /* dinh kinh trong, thanh dung */for(let u=a+3.7;u<b-2;u+=3.7){const z0=h(u)-9;hop(VF-.35,VF,u-.14,u+.14,z0,h(u)+.4,TRANG)}
  mang(GU,VF-.06,a,b,din(0)-9+0*i,()=>0,1);const n=Math.ceil((b-a)/3);for(let j=0;j<n;j++){const p=a+(b-a)*j/n,q=a+(b-a)*(j+1)/n;GU.tu([...G(VF-.08,p),h(p)-8.5],[...G(VF-.08,q),h(q)-8.5],[...G(VF-.08,q),h(q)],[...G(VF-.08,p),h(p)],[[p,h(p)-8.5],[q,h(q)-8.5],[q,h(q)],[p,h(p)]],[gT,gT,gT])}
  /* san ban mang nay */const m=Math.ceil((b-a)/4);for(let j=0;j<m;j++){const p=a+(b-a)*j/m,q=a+(b-a)*(j+1)/m;D.tu([...G(VF,p),h(p)-1.2],[...G(VF,q),h(q)-1.2],[...G(-13,q),h(q)-1.2],[...G(-13,p),h(p)-1.2],U0,mau('#b9c0b2'))}});
 /* khe toi giua cac mang */for(const u of KHE)mang(D,VF+3,u-1.7,u+1.7,VT0,din(u)-1,.13,{r:RL});
 /* vuon giua than: thut vao, tran toi, cot, cay */
 mang(D,VF+7,-Lf,Lf,VG,VT0,.2,{r:RL});for(const [a,b] of [[-Lf,-RL],[RL,Lf]]){D.mat([[VF,a],[VF+7,a],[VF+7,b],[VF,b]].map(q=>G(...q)),VT0,mau('#6d6a66'));D.mat([[VF-1,a],[VF+7,a],[VF+7,b],[VF-1,b]].map(q=>G(...q)),VG+.3,mau('#7f9a5a'));for(let u=a+4;u<b;u+=8.2)hop(VF+.4,VF+1.1,u-.35,u+.35,VG,VT0,mau('#4a525c'))}
 /* nua duoi: ban cong, dai trang uon song moi ba tang */
 mang(B,VF+1.6,-Lf,Lf,ZD,VG,gT,{r:RL});
 for(let z=ZD+3.5,j=0;z<VG+1;z+=10.5,j++){const w=u=>VF+.5-1.1*(1+Math.sin(u*.115+j*1.25)),zz=Math.min(z,VG-.2);for(let u=-Lf;u<Lf-.1;u+=3){const p=u,q=Math.min(Lf,u+3),c=x=>Math.abs(x)<RL+1&&Math.abs(zz-TM)<Math.sqrt((RL+1)**2-x*x);if(c((p+q)/2))continue;const T1=[...G(w(p),p)],T2=[...G(w(q),q)],I1=[...G(VF+1.7,p)],I2=[...G(VF+1.7,q)],h=.95;D.tu([...T1,zz],[...T2,zz],[...T2,zz+h],[...T1,zz+h],U0,TRANG.map(x=>x*Math.min(1,gT+.22)));D.tu([...T1,zz+h],[...T2,zz+h],[...I2,zz+h],[...I1,zz+h],U0,TRANG);D.tu([...T1,zz],[...T2,zz],[...I2,zz],[...I1,zz],U0,TRANG.map(x=>x*.5))}}
 /* luoi vang phia sau mang kinh, dinh mai */
 const va=u=>179+6*Math.pow(Math.abs(u)/Lf,1.7);for(let i=0;i<136;i++){const a=-Lf+1.5*i,b=a+1.5,m=mau(i%2?'#ecd59d':'#bf9f62');for(const [v,l] of [[-13,1],[-11.6,.82]])D.tu([...G(v,a),din(0)-4],[...G(v,b),din(0)-4],[...G(v,b),va(b)],[...G(v,a),va(a)],U0,m.map(q=>q*l));D.tu([...G(-13.3,a),va(a)],[...G(-13.3,b),va(b)],[...G(-11.3,b),va(b)],[...G(-11.3,a),va(a)],U0,mau('#fff0c4'))}
 /* ---- mat sau theo phoi canh tu tren cao: than giua thut vao, hai canh nho ra, vong vang xuyen suot ---- */
 const VM=5,VB=33,UC=58,HM=177,HC=166,ZB=15;
 D.mat([[-11.6,-Lf],[VM,-Lf],[VM,Lf],[-11.6,Lf]].map(q=>G(...q)),HM,KEM);
 mang(A,VM,-UC,UC,ZB,HM-9,gS,{r:R+1.4});mang(GU,VM+.1,-UC,UC,HM-9,HM,gS);
 /* dai ngang vuon giua than, hai ben vong */for(const s of [-1,1]){const a=s>0?R+3:-UC,b=s>0?UC:-R-3;hop(VM,VM+.5,a,b,VG-1,VT0-1,TOI);for(let u=a+3;u<b;u+=3.4)hop(VM+.4,VM+1.3,u-.9,u+.9,VG-1,VG+1.8,mau('#6f9a48'))}
 /* hai dai vay vang canh vong, vien kim loai trang */for(const s of [-1,1]){const a=Math.min(s*39,s*48),b=Math.max(s*39,s*48),q=rnd(23+s);hop(VM,VM+1,a,b,ZB,HM+3,mau('#51647a'));for(let z=ZB+2;z<HM;z+=6.6)for(let u=a+.7;u<b-.6;u+=1.6)if(q()<.62)hop(VM+1,VM+1.7,u,u+.75,z,z+6.1,mau(q()<.5?'#d9b264':'#b48a45'));for(const u of [a,b])hop(VM-1,VM+2.2,u-.8,u+.8,ZB,HM+5,TRANG)}
 for(let u=-UC+3;u<UC;u+=5.5)if(Math.abs(u)>R+15||Math.abs(u)<6)hop(VM,VM+.7,u-.2,u+.2,Math.abs(u)<6?TM+R+3:ZB,HM+1,TRANG);
 /* hai canh */for(const s of [-1,1]){const a=Math.min(s*UC,s*Lf),b=Math.max(s*UC,s*Lf);mang(C,VB,a,b,ZB,HC,gS);mang(A,VM,a,b,HC,HM,gS);ngang(C,s*UC,VM,VB,ZB,HC,sg(0,-s));ngang(C,s*Lf,VM,VB,ZB,HC,sg(0,s));D.mat([[VM,a],[VB,a],[VB,b],[VM,b]].map(q=>G(...q)),HC,mau('#8fa568'));
  for(let u=a;u<=b+.1;u+=(b-a)/8)hop(VB,VB+.7,u-.28,u+.28,ZB,HC+1.4,TRANG);for(let z=ZB+10.5;z<HC;z+=10.5){hop(VB,VB+.9,a,b,z-.35,z+.35,TRANG);hop(VM,VB+.9,s*UC-.6*(s>0),s*UC+.6*(s<0),z-.35,z+.35,TRANG)}
  for(const v of [VM+9,VM+18])hop(v-.28,v+.28,s*UC-.5,s*UC+.5,ZB,HC+1.4,TRANG);hop(VB-.2,VB+.8,a,b,HC-.4,HC+1.4,TRANG)}
 /* tuong hai dau than chinh */for(const s of [-1,1])ngang(C,s*Lf,VF+3,VM,ZD,HM,sg(0,s));
 /* ---- vong Moon Gate: ong vang tu v -23 toi -2, vien toi, hai dai den ---- */
 const N=96,p=(r,t,v)=>[...G(v,Math.cos(t)*r),TM+Math.sin(t)*r];for(let i=0;i<N;i++){const a=i/N*6.2832,b=(i+1)/N*6.2832,m=(a+b)/2,l=.66+.42*Math.max(0,Math.cos(m-1.2)*-.4+.6)+.12*Math.sin(m);
  for(const [v0,v1,c,k] of [[-23,-20.4,'#f4d488',1.02],[-20.4,-17.2,'#c9953f',.92],[-17.2,-15.4,'#fff0bf',1.12],[-15.4,-10.6,'#c28d39',.88],[-10.6,-8.8,'#fff0bf',1.12],[-8.8,-1.8,'#d8a64c',.86],[-1.8,1.2,'#fff0bf',1.05],[1.2,8.4,'#e0b057',.98]])D.tu(p(R,a,v0),p(R,b,v0),p(R,b,v1),p(R,a,v1),U0,mau(c).map(q=>Math.min(1,q*l*k)));
  D.tu(p(R,a,-23),p(R,b,-23),p(R+1.1,b,-23),p(R+1.1,a,-23),U0,mau('#ffe3a0'));D.tu(p(R+1.1,a,-22.8),p(R+1.1,b,-22.8),p(R+2.9,b,-22),p(R+2.9,a,-22),U0,mau('#4a4038').map(q=>q*(.9+.5*Math.sin(m))));D.tu(p(R+2.9,a,-22),p(R+2.9,b,-22),p(R+2.9,b,-17),p(R+2.9,a,-17),U0,mau('#2e2b2a'));D.tu(p(R,a,8.4),p(R,b,8.4),p(R+1.6,b,8.4),p(R+1.6,a,8.4),U0,mau('#f0cd84'));D.tu(p(R+1.6,a,8.4),p(R+1.6,b,8.4),p(R+1.6,b,4.6),p(R+1.6,a,4.6),U0,mau('#a37b38').map(q=>q*(.8+.3*Math.sin(m))))}
 /* lam vang va ho boi o day vong */const ZH=TM-14.5;for(let u=-31;u<31;u+=1.35){const z=u=>TM-Math.sqrt(Math.max(0,R*R-u*u)),a=u,b=u+1.35,m=mau((Math.round((u+31)/1.35))%2?'#f6dd9f':'#d5ab58');if(ZH-Math.min(z(a),z(b))>.2)for(const v of [-21,7.6])D.tu([...G(v,a),Math.min(ZH,z(a))],[...G(v,b),Math.min(ZH,z(b))],[...G(v,b),ZH],[...G(v,a),ZH],U0,m)}
 D.mat([[-21,-31.2],[7.6,-31.2],[7.6,31.2],[-21,31.2]].map(q=>G(...q)),ZH,mau('#c9b48c'));D.mat([[-20.4,-27],[-13,-27],[-13,27],[-20.4,27]].map(q=>G(...q)),ZH+.15,mau('#49b9d3'));
 /* ---- hai dau: khoi ban cong bo goc, thap hon ---- */
 const goc=(v0,v1,u0,u1,r,s)=>{const P=[];const cung=(cv,cu,t0)=>{for(let i=0;i<=7;i++){const t=(t0+i/7)*Math.PI/2;P.push([cv+Math.cos(t)*r,cu+Math.sin(t)*r])}};if(s>0){P.push([v0,u0],[v1,u0]);cung(v1-r,u1-r,0);cung(v0+r,u1-r,1)}else{cung(v0+r,u0+r,2);cung(v1-r,u0+r,3);P.push([v1,u1],[v0,u1])}return P.map(q=>G(...q))};
 const HW=168;for(const s of [-1,1]){const u0=s>0?Lf-3:-Lf-9,u1=s>0?Lf+9:-Lf+3,Pn=goc(-15,15,u0,u1,5.5,s);C.tuong(Pn,ZD+3,HW,3.7);for(let z=ZD+3,i=0;z<HW+.5;z+=3.5,i++){const d=i%3==0,Q=no(Pn,d?1.1:.55);D.tuong(Q,z-.1,z+(d?.75:.42),1,TRANG);if(d)D.mat(Q,z+.75,TRANG.map(q=>q*.96));D.mat(Q,z-.1,TRANG.map(q=>q*.55))}
  D.mat(Pn,HW,mau('#8fa568'));D.tuong(no(Pn,.6),HW,HW+1.3,1,TRANG);
  /* chan dau hoi: vo bac luon song */X.tuong(no(Pn,2.2),6.5,ZD+3,1);F.tuong(no(Pn,.6),0,6.5,2);D.mat(no(Pn,2.2),ZD+3,mau('#b8c1c8'))}
 /* ---- khoi de ---- */
 const bo=(a,b,c,d,r)=>{const P=[];for(const [x,y,t] of [[c-r,d-r,0],[a+r,d-r,1],[a+r,b+r,2],[c-r,b+r,3]])for(let i=0;i<=6;i++){const g=(t+i/6)*Math.PI/2;P.push(G(x+Math.cos(g)*r,y+Math.sin(g)*r))}return P};
 {const P=bo(-2,-Lf-3,43,Lf+3,8);F.tuong(P,0,8,3);X.tuong(no(P,1.8),8,ZB-1,1);D.mat(no(P,1.8),ZB-1,mau('#dfe3e4'));D.khoi(no(P,3.2),7.4,8.3,TRANG);D.khoi(no(P,2.6),ZB-1.6,ZB-.7,TRANG);
  D.mat([[VM,-UC],[27,-UC],[27,UC],[VM,UC]].map(q=>G(...q)),ZB-.5,mau('#86a857'));D.mat([[27,-UC],[41,-UC],[41,UC],[27,UC]].map(q=>G(...q)),ZB-.5,mau('#d9c7a6'));D.mat([[31,-52],[39,-52],[39,44],[31,44]].map(q=>G(...q)),ZB-.25,mau('#f3f6f6'));D.mat([[31.7,-51.3],[38.3,-51.3],[38.3,43.3],[31.7,43.3]].map(q=>G(...q)),ZB-.1,mau('#3fb7d0'));for(let u=-48;u<42;u+=4)hop(28.4,30.2,u,u+1.1,ZB-.4,ZB,mau('#ffffff'))}
 {const P=bo(-32,-98,-1,98,9);F.tuong(P,0,ZD-1.5,3);const Q=bo(-34.5,-100,-1,100,11);D.khoi(Q,ZD-1.8,ZD-.6,TRANG);D.khoi(bo(-33.8,-99.4,-1,99.4,10.4),10.4,11.1,TRANG);D.mat(bo(-33.6,-99,-1,99,10),ZD-.5,mau('#93ad66'))}
 /* ---- san vuot duong ra song, mep uon, bac khan dai ---- */
 {const me=(u,k)=>-69-4.5*Math.sin(u*.034+.6)-1.6*Math.sin(u*.083)+k,ZQ=7.2,n=48,U=i=>-88+176*i/n;for(let i=0;i<n;i++){const a=U(i),b=U(i+1);D.tu([...G(-30,a),ZQ],[...G(-30,b),ZQ],[...G(me(b,9),b),ZQ],[...G(me(a,9),a),ZQ],U0,mau(i%2?'#e7e0d2':'#e3dbcc'));
   for(let j=0;j<7;j++){const z=ZQ-j*.85,k0=9-j*1.35,k1=k0-1.35;D.tu([...G(me(a,k0),a),z],[...G(me(b,k0),b),z],[...G(me(b,k0),b),z-.85],[...G(me(a,k0),a),z-.85],U0,mau('#c4bba8'));D.tu([...G(me(a,k0),a),z-.85],[...G(me(b,k0),b),z-.85],[...G(me(b,k1),b),z-.85],[...G(me(a,k1),a),z-.85],U0,mau(j%2?'#efe9dc':'#dfd7c6'))}
   }
  /* hai dau san: vom cong cho duong Chuong Duong chui qua */for(const u of [-88,88]){const m=14,v0=-30,v1=me(u,9);for(let i=0;i<m;i++){const a=v0+(v1-v0)*i/m,b=v0+(v1-v0)*(i+1)/m,f=v=>5.6*Math.pow(Math.max(0,Math.sin((v-v0)/(v1-v0)*Math.PI)),.35);D.tu([...G(a,u),f(a)],[...G(b,u),f(b)],[...G(b,u),ZQ],[...G(a,u),ZQ],U0,mau('#d8cfbe'))}D.tu([...G(v0,u*.995),0],[...G(v1,u*.995),0],[...G(v1,u*.995),5.6],[...G(v0,u*.995),5.6],U0,mau('#4d4a45'))}
  for(const u of [-62,-20,24,66]){D.mat(bo(-44,u-9,-38,u+9,2.8),ZQ+.15,mau('#8fae63'))}}
 VT.forEach(([k,m])=>{if(k.p.length)L.S.add(k.luoi(vl(m)))});
 /* ---- san dat va cay ---- */
 L.S.add(san(-1,-1,1,1,g=>{},8));
 const c=[],cz=[];for(let u=-94;u<=94;u+=7.5){c.push([...G(51,u),1.15,1])}for(const s of [-1,1])for(let v=-24;v<=24;v+=8)c.push([...G(v,s*119),1.2,Math.abs(v)%16==0?1:0]);
 const len=(ds,z)=>{const m=cay(ds);m.position.z=z;L.S.add(m)};len(c,0);
 for(const u of [-62,-20,24,66])for(const d of [-6,0,6])cz.push([...G(-41,u+d),.95]);len(cz,7.2);
 const vu=[];for(const [a,b] of [[-Lf,-RL-1],[RL+1,Lf]])for(let u=a+2;u<b;u+=3.1)vu.push([...G(VF+1.6,u),.85]);len(vu,VG+.2);
 const de=[];for(let u=-92;u<=92;u+=7)if(Math.abs(u)>4)de.push([...G(-28.5,u),.8]);len(de,ZD-.6);
 const vs=[],hr=rnd(41);for(let u=-54;u<=54;u+=5)for(const v of [9,16,23])if(hr()<.8)vs.push([...G(v+hr()*3,u+hr()*3),.7+hr()*.4]);len(vs,ZB-.5);const mc=[];for(const s of [-1,1])for(let u=UC+4;u<Lf;u+=6)for(const v of [11,20,29])mc.push([...G(v,s*u),.9+hr()*.35]);len(mc,HC);const ma=[];for(const s of [-1,1])for(const [v,u] of [[-11,3],[-6,6],[0,3.5],[6,6],[11,3]])ma.push([...G(v,s*(Lf+u-1)),.95]);len(ma,HW);
 for(let u=2.5;u<Lf-1;u+=5.2)if(!KHE.some(k=>Math.abs(u-Math.abs(k))<2.6))len([[...G(-16.5,u),.62],[...G(-16.5,-u),.62]],din(u)-1.2)};
