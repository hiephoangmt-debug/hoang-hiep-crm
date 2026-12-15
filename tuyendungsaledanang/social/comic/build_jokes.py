"""8 truyện 4 khung "bẻ ngoặt" (1080x1350). Dùng lại nhân vật trong comic.html. Chạy: python3 build_jokes.py"""
import os, re, subprocess
HERE=os.path.dirname(os.path.abspath(__file__))
src=open(os.path.join(HERE,'comic.html'),encoding='utf-8').read()
head=src[:src.index('<div id="out">')]
a=src.index("const K='#111'"); b=src.index("let H=''")
helpers=src[a:b]+'\n'.join(l for l in src[b:].splitlines() if l.startswith('function '))
J=r"""
const E=(e,x,y,s)=>`<text x="${x}" y="${y}" font-size="${s}" text-anchor="middle">${e}</text>`;
const h=(x,o,s)=>hero(x,300,s||0.75,o||{});
const R='top:56px;right:12px;width:290px',L='top:56px;left:12px;width:290px',T='top:56px;left:50%;transform:translateX(-50%);width:450px',B='bottom:24px;left:50%;transform:translateX(-50%);width:460px';
let H='';
H+=page('j01','ĐI LÀM VUI','Gọi khách buổi sáng',[
 panel('#dff1ff',h(120,{ex:'awk',sweat:true}),'6h00',[{ph:1,who:'Soạn lần thứ 5…',t:'Dạ anh ơi, em là sale dự án ạ…',st:R}]),
 panel('#e9f7e1',h(120,{ex:'smile'}),'6h01',[{ph:1,who:'Anh khách',t:'Ai vậy em?',st:R},{t:'Dạ em bên bất động sản ạ ✨',st:'top:230px;right:12px;width:270px'}]),
 panel('#ffd9d9',lines()+h(255,{ex:'shock'}),'',[{ph:1,who:'Anh khách',t:'Ủa trùng hợp vậy, anh cũng bên bất động sản nè em 🙂',st:T}]),
 panel('#fff4c2',h(255,{ex:'awk',sweat:true}),'',[{ph:1,who:'Anh khách',t:'Em quan tâm căn nào để anh gửi bảng giá? 😊',st:T}]),
]);
H+=page('j02','ĐI LÀM VUI','"Để anh hỏi vợ đã"',[
 panel('#dff1ff',h(130,{ex:'smile'},0.7)+E('👨',380,470,190),'',[{who:'Anh khách',t:'Nhà đẹp đó, để anh hỏi vợ đã',st:R}]),
 panel('#ffe3ef',E('👩',255,480,240),'',[{who:'Chị vợ (đứng ngay bên cạnh)',t:'Để em hỏi mẹ đã',st:T}]),
 panel('#fff0dc',E('👵',255,480,240),'',[{who:'Mẹ',t:'Để mẹ hỏi thầy đã',st:T}]),
 panel('#f1e6ff',E('🧙',360,470,200)+E('🔮',470,520,80)+h(110,{ex:'shock'},0.6),'',[{who:'Thầy',t:'Để thầy hỏi giá đã… thầy cũng đang tính mua 🔮',st:T}]),
]);
H+=page('j03','ĐI LÀM VUI','Phỏng vấn sale mới',[
 panel('#e8ecf7',E('🧑‍💼',255,480,240),'Phòng phỏng vấn',[{who:'Sếp',t:'Em có chịu được áp lực không?',st:'top:70px;left:50%;transform:translateX(-50%);width:450px'}]),
 panel('#e9f7e1',h(255,{ex:'proud'}),'',[{t:'Dạ em đang làm admin nhóm Zalo đại gia đình 47 người 😌',st:T}]),
 panel('#ffd9d9',lines()+E('🧑‍💼',255,480,240),'',[{who:'Sếp',t:'…47 người?!',st:T}]),
 panel('#fff4c2',h(255,{ex:'joy',arms:'up'}),'',[{who:'Sếp',t:'Mai đi làm luôn em 🤝',st:T}]),
]);
H+=page('j04','ĐI LÀM VUI','Gửi định vị cho khách',[
 panel('#dff1ff',h(120,{ex:'smile'}),'',[{t:'Em gửi anh định vị dự án ạ 📍',st:R}]),
 panel('#e9f7e1',building()+h(150,{ex:'proud'},0.7),'2 tiếng sau',[{ph:1,who:'Anh khách',t:'Anh tới rồi nè, em đâu?',st:'top:56px;right:12px;width:250px'},{t:'Em đứng ở cổng nè anh!',st:'bottom:24px;right:12px;width:250px'}]),
 panel('#ffd9d9',lines()+h(255,{ex:'shock'}),'',[{ph:1,who:'Anh khách gửi ảnh 📷',t:'…dự án bên kia đường, của công ty khác',st:T}]),
 panel('#fff4c2',h(255,{ex:'awk',sweat:true}),'',[{ph:1,who:'Anh khách',t:'Mà em bên đó tư vấn hay quá, anh cọc luôn rồi 🙂',st:T}]),
]);
H+=page('j05','ĐI LÀM VUI','Mẹ muốn mua nhà',[
 panel('#ffe3ef',h(255,{mom:true,ex:'smile',phone:false}),'',[{who:'Mẹ',t:'Con làm sale thì bán cho mẹ 1 căn đi',st:T}]),
 panel('#e9f7e1',h(255,{ex:'joy',arms:'up'}),'',[{t:'Dạ mẹ muốn căn mấy phòng ạ?! ✨',st:T}]),
 panel('#ffe3ef',h(255,{mom:true,ex:'smile',phone:false}),'',[{who:'Mẹ',t:'Mẹ không mua.',st:T}]),
 panel('#fff4c2',h(255,{ex:'awk',sweat:true}),'',[{who:'Mẹ',t:'Mẹ hỏi giá để kể cho bà hàng xóm nghe 🙂',st:T}]),
]);
H+=page('j06','ĐI LÀM VUI','Khách nhắn lúc 23h',[
 panel('#e8ecf7',moon(420,110)+h(150,{ex:'tired'}),'23h00',[{ph:1,who:'Anh khách',t:'Em ngủ chưa?',st:'top:200px;right:12px;width:230px'}]),
 panel('#ffd9d9',lines()+h(255,{ex:'shock'}),'',[{t:'Dạ chưa anh!! 💻',st:T}]),
 panel('#e9f7e1',book(400,470,5)+h(150,{ex:'proud'},0.7),'',[{t:'Anh cần căn nào em gửi bảng giá liền ạ!',st:R}]),
 panel('#e8ecf7',moon(420,110)+h(255,{ex:'awk',sweat:true}),'',[{ph:1,who:'Anh khách',t:'Ngủ sớm đi em, anh nhắn nhầm người 🙂',st:'top:190px;left:50%;transform:translateX(-50%);width:450px'}]),
]);
H+=page('j07','ĐI LÀM VUI','Năm nay gặp quý nhân',[
 panel('#f1e6ff',E('🧙',360,470,200)+E('🔮',470,520,80)+h(110,{ex:'joy',arms:'up'},0.6),'',[{who:'Thầy bói',t:'Năm nay con gặp quý nhân ✨',st:T}]),
 panel('#e9f7e1',building()+h(150,{ex:'proud'},0.7),'Hôm sau',[{t:'Quý nhân của em tới rồi!',st:'top:56px;right:12px;width:250px'}]),
 panel('#ffd9d9',lines()+E('🧙',380,480,200)+h(120,{ex:'shock'},0.65),'',[{t:'Ơ… thầy?!',st:L}]),
 panel('#f1e6ff',E('🧙',380,480,200)+h(120,{ex:'awk',sweat:true},0.65),'',[{who:'Thầy',t:'Thầy xem cho con rồi, giờ con bớt cho thầy 10% nhé 🙂',st:T}]),
]);
H+=page('j08','ĐI LÀM VUI','Khách xem 9 căn',[
 panel('#dff1ff',building()+h(150,{ex:'proud'},0.7),'Căn số 1',[{who:'Anh khách',t:'Xem tiếp căn khác em',st:'top:56px;right:12px;width:250px'}]),
 panel('#ffe9c9',sun(430,100)+h(130,{ex:'tired',sweat:true,arms:'head'},0.7),'Căn số 9',[{t:'15.000 bước rồi ạ 🥵 Anh chốt căn nào ạ?',st:'top:200px;right:12px;width:260px'}]),
 panel('#e9f7e1',h(255,{ex:'joy',arms:'up'}),'',[{who:'Anh khách',t:'Căn số 1 em!',st:T}]),
 panel('#fff4c2',h(255,{ex:'awk',sweat:true}),'',[{who:'Anh khách',t:'Mà mai anh dẫn vợ đi xem lại từ đầu nhé 🙂',st:T}]),
]);
document.getElementById('out').innerHTML=H;
"""
open(os.path.join(HERE,'jokes.html'),'w',encoding='utf-8').write(head+'<div id="out"></div><script>\n'+helpers+'\n'+J+'</script></body></html>')
js="""const {chromium}=require('playwright');(async()=>{const b=await chromium.launch();const p=await b.newPage({viewport:{width:1200,height:1400}});
p.on('pageerror',e=>console.log('ERR',e.message));await p.goto('file://%s/jokes.html',{waitUntil:'networkidle'});await p.waitForTimeout(800);
for(let i=1;i<=8;i++){await p.locator('#j0'+i).screenshot({path:'cuoi-j0'+i+'.jpg',type:'jpeg',quality:88});}await b.close()})()"""%HERE
subprocess.run(['node','-e',js],cwd=HERE,check=True)
print('ok')
