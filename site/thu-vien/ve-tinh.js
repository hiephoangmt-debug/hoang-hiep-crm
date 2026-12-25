/* Nen anh ve tinh that cho moi ban do, co nut doi qua lai voi ban do ve. veTinh(map,{an:[lop an khi xem ve tinh],giu:[lop khong dung toi],nut:phan tu dat nut}) */
window.veTinh=(M,x={})=>{const EN=document.documentElement.lang=='en'||/[?&]l=en\b/.test(location.search),AN=x.an||[],GIU=x.giu||[];
const lam=()=>{const L=M.getStyle().layers.filter(l=>!GIU.includes(l.id)&&l.id!='vt'),dau=L.find(l=>l.type!='background');
M.addSource('vt',{type:'raster',tiles:['https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}'],tileSize:256,maxzoom:19,attribution:(EN?'Satellite imagery':'Ảnh vệ tinh')+' © Esri, Maxar, Earthstar Geographics'});
M.addLayer({id:'vt',type:'raster',source:'vt',paint:{'raster-brightness-min':.07,'raster-saturation':.16,'raster-contrast':.04,'raster-fade-duration':150}},dau&&dau.id);
const cu={};L.forEach(l=>{cu[l.id]={v:(l.layout||{}).visibility||'visible',p:l.paint||{}}});
const b=document.createElement('button');b.type='button';b.className='nvt';let on=0;
const doi=k=>{on=k;M.setLayoutProperty('vt','visibility',k?'visible':'none');L.forEach(l=>{const c=cu[l.id];if(l.type=='background'){M.setPaintProperty(l.id,'background-color',k?'#2f8fae':c.p['background-color'])}
else if(l.type=='symbol'){M.setPaintProperty(l.id,'text-color',k?'#ffffff':c.p['text-color']);M.setPaintProperty(l.id,'text-halo-color',k?'rgba(8,48,58,.85)':c.p['text-halo-color'])}
else if(l.id=='nuoc'){M.setPaintProperty(l.id,'fill-color',k?'#2aa7cb':c.p['fill-color']);M.setPaintProperty(l.id,'fill-opacity',k?(x.nuoc??.42):1)}
else if(l.source=='o'||AN.includes(l.id))M.setLayoutProperty(l.id,'visibility',k?'none':c.v)});b.textContent=k?(EN?'Drawn map':'Bản đồ vẽ'):(EN?'Satellite':'Ảnh vệ tinh')};
b.onclick=()=>doi(!on);if(x.nut)x.nut.append(b);else{b.style.cssText='position:absolute;right:10px;top:104px;z-index:2;border:0;border-radius:4px;background:#fff;color:#14776e;font:500 13px/1 Mont,Inter,sans-serif;padding:10px 12px;box-shadow:0 1px 6px rgba(10,60,55,.3);cursor:pointer';M.getContainer().append(b)}
doi(1)};M.isStyleLoaded()?lam():M.once('load',lam)};
