let TOWER_TOP=null;
function lab(p,txt,a,col='#F6C34A'){}
function drawVec(t){
  vc.setTransform(1,0,0,1,0,0);vc.clearRect(0,0,1080,1920); SP=[];TOWER_TOP=null;
  const Q=D.poi;
  // s0 rings
  {const a=win(t,w('s0','ba')-.1,en('s0'),.3,.4);if(a>0)ring(Q.sym,30,'#6FE3FF',a);
   const b=win(t,w('s0','chỉ')-.1,en('s0'),.3,.4);if(b>0)ring(Q.spana,30,'#F6C34A',b);}
  // s1 rings
  [['mlm','bạch',0,'#9AA4B2'],['ponte','trần',0,'#9AA4B2'],['spana','nguyễn',0,'#F6C34A']].forEach(([k,kw,n,c])=>{const a=win(t,w('s1',kw,n)-.1,w('s1','nhưng')+.2,.3,.4);if(a>0)ring(Q[k],26,c,a);});
  // s2 plots + arcs
  {const a=win(t,w('s2','nằm')-.2,w('s2','theo')+.3,.5,.5);if(a>0){const p=ease((t-w('s2','nằm')+.2)/1.2);[D.ne,D.sw].forEach(P=>{fillPoly(P,'#F6C34A',.28*a*p);outline(P,p,'#F6C34A',6,a);spotPoly(P,a*p);});}
   const b=win(t,w('s2','theo')+.6,en('s2')+.1,.4,.4);if(b>0){[['rong','rồng',0,'#6FE3FF'],['airport','sân',1,'#FF8A5B'],['nhs','ngũ',0,'#7CF29A']].forEach(([k,kw,n,c])=>arc(Q.spana,Q[k],ease((t-w('s2',kw,n)+.2)/1.0),c,7,b,0.22));ring(Q.spana,20,'#F6C34A',b);}
   const c=win(t,w('s2','cửa')-.1,en('s2')+.1,.3,.4);if(c>0)ring(Q.spana,40,'#F6C34A',c);}
  // s3 rings
  {const a=win(t,w('s3','sân')-.1,w('s3','sân',1)-.1,.3,.3);if(a>0)ring(Q.sym,30,'#6FE3FF',a);
   const b=win(t,w('s3','sân',1)-.1,w('s3','còn')+.1,.3,.3);if(b>0)ring(Q.cosmo,30,'#6FE3FF',b);}
  // s5 ring M Landmark
  {const a=win(t,st('s5')+.4,w('s5','pen')+.1,.3,.3);if(a>0)ring(Q.mlm,30,'#9AA4B2',a);}
  // s6/s8 dim + plots faint
  {const a=Math.max(win(t,st('s6'),en('s6'),.4,.4),win(t,w('s7','và',1)-.2,en('s8')+.2,.4,.4),win(t,w('s9','bạn')-.2,TOTAL+1,.4,.4));
   if(a>0){[D.ne,D.sw].forEach(P=>{fillPoly(P,'#F6C34A',.25*a);outline(P,1,'#F6C34A',5,a);});}}
  // s7 junction
  {const a=win(t,w('s7','và',1)+.6,en('s7')+.1,.4,.4);if(a>0){poly(D.br,ease((t-w('s7','và',1)-.6)/1.2),{color:'#FF8A5B',glow:'rgba(0,0,0,.6)',core:'#FFE0D0',width:14,alpha:a,blur:4});ring(Q.junN,40,'#FF8A5B',a);ring(Q.junS,34,'#FF8A5B',a);}}
  // dim overlays for card-heavy scenes
  {const d=Math.max(win(t,w('s1','nhưng')-.3,en('s1'),.4,.4),win(t,st('s6'),en('s6'),.4,.4)*.9,win(t,st('s8'),en('s8')+.1,.4,.4),win(t,st('s9')-.1,w('s9','bạn'),.4,.4),win(t,w('s0','bảy')-.2,en('s0'),.4,.3));if(d>0)SP.push({k:'c',q:[-999,-999],r:1,a:d});}
}
