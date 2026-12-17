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

const W='ĐI LÀM VUI';
H+=page('j09',W,'"Căn này view biển không em?"',[
 panel('#dff1ff',h(120,{ex:'smile'}),'',[{who:'Anh khách',t:'Căn này view biển không em?',st:R}]),
 panel('#e9f7e1',h(255,{ex:'proud'}),'',[{t:'Dạ có ạ! Đứng lên ghế, nhón chân là thấy 🌊',st:T}]),
 panel('#ffd9d9',lines()+E('🧍‍♂️',380,500,220)+h(120,{ex:'shock'},0.6),'',[{who:'Anh khách',t:'Anh cao 1m85.',st:T}]),
 panel('#fff4c2',E('🧍‍♂️',380,500,220)+h(120,{ex:'joy',arms:'up'},0.6),'',[{who:'Anh khách',t:'Khỏi cần ghế. Chốt! 😎',st:T}]),
]);
H+=page('j10',W,'"Gần trường học không em?"',[
 panel('#dff1ff',h(120,{ex:'smile'}),'',[{ph:1,who:'Chị khách',t:'Căn này gần trường học không em?',st:R}]),
 panel('#e9f7e1',h(255,{ex:'proud'}),'',[{t:'Dạ gần lắm chị, 5 phút đi bộ! ✨',st:T}]),
 panel('#ffd9d9',lines()+h(255,{ex:'shock'}),'',[{ph:1,who:'Chị khách',t:'Thôi, chị sợ ồn 😕',st:T}]),
 panel('#fff4c2',h(255,{ex:'awk',sweat:true}),'',[{t:'Dạ em nói nhầm… 5 phút đi máy bay ạ 🙂',st:T}]),
]);
H+=page('j12',W,'Đặt 5 cái báo thức',[
 panel('#e8ecf7',clock(400,140,5,0)+h(150,{ex:'tired'},0.7),'5h00',[{t:'⏰ Dậy gọi khách',st:'bottom:24px;right:12px;width:250px'}]),
 panel('#e8ecf7',clock(400,140,7,30)+h(150,{ex:'tired'},0.7),'7h30',[{t:'⏰ Dậy gọi khách (lần 5)',st:'bottom:24px;right:12px;width:270px'}]),
 panel('#dff1ff',clock(400,140,9,0)+h(150,{ex:'tired',arms:'phone'},0.7),'9h00',[{ph:1,who:'Anh khách gọi tới',t:'Em ơi anh muốn xem nhà hôm nay',st:'bottom:24px;right:12px;width:280px'}]),
 panel('#fff4c2',h(255,{ex:'tired'}),'',[{t:'(nói mớ) Dạ… để em hỏi vợ đã 😴',st:T}]),
]);
H+=page('j13',W,'Báo cáo cuối tuần',[
 panel('#e8ecf7',E('🧑‍💼',255,480,240),'',[{who:'Sếp',t:'Tuần này em gọi bao nhiêu cuộc?',st:T}]),
 panel('#e9f7e1',h(255,{ex:'proud'}),'',[{t:'Dạ 100 cuộc ạ! 💪',st:T}]),
 panel('#e8ecf7',E('🧑‍💼',255,480,240),'',[{who:'Sếp',t:'Bao nhiêu người nghe máy?',st:T}]),
 panel('#fff4c2',h(255,{ex:'awk',sweat:true}),'',[{t:'Dạ… 1 người. Là mẹ em 🙂',st:T}]),
]);
H+=page('j14',W,'"Nhà hướng gì em?"',[
 panel('#dff1ff',h(120,{ex:'smile'}),'',[{who:'Anh khách',t:'Nhà hướng gì em?',st:R}]),
 panel('#e9f7e1',h(255,{ex:'proud'}),'',[{t:'Dạ hướng Đông Nam, đón gió mát ạ 🌬️',st:T}]),
 panel('#f1e6ff',E('🧭',400,470,150)+E('📖',420,330,90)+h(150,{ex:'tired',sweat:true,arms:'head'},0.7),'30 phút sau',[{who:'Sale (mở 3 app phong thủy)',t:'Dạ tuổi anh hợp hướng này lắm ạ!',st:'top:56px;right:12px;width:280px'}]),
 panel('#fff4c2',h(255,{ex:'awk',sweat:true}),'',[{who:'Anh khách',t:'Ok cảm ơn em. Anh hỏi để xếp giường phòng trọ thôi 🙂',st:T}]),
]);
H+=page('j15',W,'Livestream dự án',[
 panel('#dff1ff',building()+h(150,{ex:'proud'},0.7),'🔴 LIVE · 2 tiếng',[{t:'Cả nhà ơi căn góc đẹp lắm ạ! ✨',st:'top:56px;right:12px;width:260px'}]),
 panel('#ffe9c9',sun(430,100)+h(200,{ex:'tired',sweat:true}),'👁 1 người xem',[{t:'Dạ… còn ai xem không ạ 🥵',st:'top:200px;right:12px;width:260px'}]),
 panel('#e9f7e1',h(255,{ex:'joy',arms:'up'}),'💬 Có bình luận!',[{ph:1,who:'Người xem duy nhất',t:'Em ơi',st:T}]),
 panel('#ffe3ef',h(255,{mom:true,ex:'smile',phone:false}),'',[{ph:1,who:'Người xem duy nhất',t:'Mẹ đây. Về ăn cơm 🍚',st:T}]),
]);
H+=page('j16',W,'Đi xem nhà mẫu',[
 panel('#fff0dc',E('🛋️',380,470,170)+E('💡',430,250,90)+h(130,{ex:'proud'},0.65),'',[{who:'Anh khách',t:'Đẹp quá em ơi! 😍',st:R}]),
 panel('#e9f7e1',h(255,{ex:'joy',arms:'up'}),'',[{who:'Anh khách',t:'Chốt! Có kèm hết nội thất này đúng không em?',st:T}]),
 panel('#ffd9d9',lines()+h(255,{ex:'shock'}),'',[{t:'Dạ… nội thất này là của nhà mẫu ạ',st:T}]),
 panel('#fff4c2',E('🛋️',400,480,160)+h(140,{ex:'awk',sweat:true},0.65),'',[{who:'Anh khách',t:'Vậy anh mua căn nhà mẫu 🙂',st:T}]),
]);
H+=page('j17',W,'Buổi học đầu tiên',[
 panel('#e8ecf7',E('🧑‍🏫',255,480,240),'Lớp đào tạo',[{who:'Trưởng nhóm',t:'Khách nói "để anh suy nghĩ thêm", em trả lời sao?',st:T}]),
 panel('#e9f7e1',h(255,{ex:'proud'}),'',[{t:'Dạ… em cũng suy nghĩ cùng anh ạ 🤔',st:T}]),
 panel('#ffd9d9',lines()+E('🧑‍🏫',255,480,240),'',[{who:'Trưởng nhóm',t:'…',st:T}]),
 panel('#fff4c2',h(130,{ex:'awk',sweat:true},0.65)+E('🧑‍🏫',390,480,190),'',[{who:'Trưởng nhóm',t:'Ok. Mai em đi kèm anh 1 buổi nhé 🙂',st:T}]),
]);
H+=page('j18',W,'Cuối tuần đi Bà Nà',[
 panel('#e9f7e1',h(120,{ex:'joy',arms:'up'}),'Thứ 6',[{ph:1,who:'Bạn thân',t:'Mai đi Bà Nà không? Cấm nói chuyện công việc!',st:R}]),
 panel('#dff1ff',E('🚡',400,200,130)+h(150,{ex:'smile'},0.7),'Thứ 7, cáp treo',[{t:'Đi chơi thôi, hôm nay em nghỉ ✌️',st:'bottom:24px;right:12px;width:260px'}]),
 panel('#dff1ff',E('🚡',400,200,130)+E('🧔',400,480,170)+h(130,{ex:'shock'},0.6),'',[{who:'Người ngồi cạnh',t:'Em biết dự án nào ở Đà Nẵng không?',st:'top:56px;left:12px;width:300px'}]),
 panel('#fff4c2',book(400,470,4)+h(150,{ex:'proud'},0.7),'',[{t:'Dạ em có mang bảng giá theo đây ạ 🙂',st:R}]),
]);
H+=page('j19',W,'Khách lưu tên mình là gì?',[
 panel('#dff1ff',h(120,{ex:'smile'}),'',[{t:'Anh gọi thử xem có số em chưa ạ!',st:R}]),
 panel('#e8ecf7',E('📱',255,420,230),'',[{ph:1,who:'Đang gọi…',t:'🚫 Sale nhà đất – ĐỪNG NGHE',st:T}]),
 panel('#ffd9d9',lines()+h(255,{ex:'shock'}),'',[{t:'Dạ… 🙂',st:T}]),
 panel('#fff4c2',E('📱',380,430,180)+h(130,{ex:'awk',sweat:true},0.6),'',[{ph:1,who:'Anh khách đổi tên rồi nè',t:'Sale nhà đất – nghe nếu rảnh 🙂',st:T}]),
]);
H+=page('j20',W,'"Anh chuyển cọc rồi nha em"',[
 panel('#dff1ff',h(120,{ex:'shock'}),'',[{ph:1,who:'Anh khách',t:'Anh chuyển cọc rồi nha em 👍',st:R}]),
 panel('#e9f7e1',h(255,{ex:'joy',arms:'up'}),'',[{t:'Cả nhà ơi trà sữa em bao!!! 🧋🎉',st:T}]),
 panel('#ffd9d9',lines()+E('📱',400,430,150)+h(130,{ex:'shock'},0.6),'',[{ph:1,who:'Tài khoản',t:'Số dư: +0đ',st:'top:56px;right:12px;width:250px'}]),
 panel('#fff4c2',h(255,{ex:'awk',sweat:true}),'',[{ph:1,who:'Anh khách',t:'À anh mới chuyển trong đầu thôi, mai anh chuyển thật 🙂',st:T}]),
]);
H+=page('j21',W,'Chỉ đường cho khách',[
 panel('#dff1ff',h(120,{ex:'smile'}),'',[{ph:1,who:'Anh khách',t:'Từ cầu Rồng tới dự án đi sao em?',st:R}]),
 panel('#e9f7e1',E('🗺️',400,470,150)+h(150,{ex:'proud'},0.7),'15 phút sau',[{t:'Qua cầu Rồng, rẽ phải, thẳng 2km… em vẽ bản đồ luôn nè ✍️',st:'top:56px;right:12px;width:290px'}]),
 panel('#e9f7e1',h(255,{ex:'joy',arms:'up'}),'',[{ph:1,who:'Anh khách',t:'Hiểu rồi, cảm ơn em nhiều 😊',st:T}]),
 panel('#fff4c2',h(255,{ex:'awk',sweat:true}),'',[{ph:1,who:'Anh khách',t:'Mà anh đang ở Hà Nội, Tết anh vô xem nha 🙂',st:T}]),
]);
H+=page('j22',W,'Bữa trưa của sale',[
 panel('#fff0dc',E('🍱',400,470,150)+h(150,{ex:'joy',arms:'up'},0.7),'12h00',[{t:'Ăn thôi!! 😋',st:R}]),
 panel('#dff1ff',E('🍱',420,480,120)+h(150,{ex:'smile'},0.7),'12h01',[{ph:1,who:'Khách gọi',t:'Em tư vấn anh căn 2 phòng ngủ…',st:'top:56px;right:12px;width:260px'}]),
 panel('#e8ecf7',E('🍱',420,480,120)+E('🧊',470,400,60)+h(150,{ex:'tired'},0.7),'12h45',[{t:'Cơm nguội rồi 🥲',st:'top:56px;right:12px;width:220px'}]),
 panel('#fff4c2',E('🍱',420,480,120)+h(150,{ex:'awk',sweat:true},0.7),'12h46',[{ph:1,who:'Khách khác gọi',t:'Em ơi rảnh không, anh hỏi chút…',st:'top:56px;right:12px;width:260px'}]),
]);
H+=page('j23',W,'Giao thừa của sale 🎆',[
 panel('#1B2D6B',E('🎆',120,140,110)+E('🎇',420,170,90)+h(255,{ex:'joy',arms:'up'}),'23h59',[{t:'3… 2… 1… Chúc mừng năm mới!! 🎉',st:T}]),
 panel('#e9f7e1',E('📱',400,430,150)+h(130,{ex:'shock'},0.6),'00h00',[{ph:1,who:'Anh khách',t:'Chúc em năm mới vui vẻ nha 🧧',st:'top:56px;right:12px;width:260px'}]),
 panel('#dff1ff',h(255,{ex:'proud'}),'00h01',[{ph:1,who:'Anh khách',t:'Căn hôm trước… năm nay anh vẫn đang suy nghĩ thêm nha 🙂',st:T}]),
 panel('#fff4c2',h(255,{ex:'awk',sweat:true}),'00h02',[{t:'Dạ em chúc anh năm mới… suy nghĩ nhanh hơn ạ 🙏',st:T}]),
]);
H+=page('j24',W,'Mục tiêu năm mới 🎯',[
 panel('#fff0dc',h(255,{ex:'proud'}),'01/01',[{t:'Năm nay: tập gym, đọc sách, gọi 50 khách/ngày 💪',st:T}]),
 panel('#e8ecf7',E('🏋️',400,450,140)+h(150,{ex:'tired'},0.7),'02/01',[{t:'Gym: thôi. Sách: để mai.',st:R}]),
 panel('#dff1ff',h(120,{ex:'shock',arms:'phone'}),'03/01',[{ph:1,who:'Anh khách',t:'Em ơi căn hôm trước còn không?',st:R}]),
 panel('#fff4c2',h(255,{ex:'joy',arms:'up'}),'',[{t:'Mục tiêu duy nhất còn sống: gọi khách 😌',st:T}]),
]);
H+=page('j25',W,'Ngày đi làm đầu năm',[
 panel('#fff0dc',E('☕',400,460,130)+h(150,{ex:'smile'},0.7),'8h00',[{t:'Đầu năm, nhẹ nhàng thôi…',st:R}]),
 panel('#dff1ff',h(120,{ex:'shock',arms:'phone'}),'8h05',[{ph:1,who:'Trưởng nhóm',t:'Họp kế hoạch tháng 1 nha cả nhà 🔥',st:R}]),
 panel('#e8ecf7',cal(400,430,'30')+h(150,{ex:'dizzy'},0.7),'8h30',[{t:'Kế hoạch: 30 lịch hẹn',st:R}]),
 panel('#fff4c2',h(255,{ex:'proud'}),'',[{t:'Nhẹ nhàng… kiểu sale 🙂',st:T}]),
]);
H+=page('j26',W,'Lì xì sớm 🧧',[
 panel('#ffe3e3',h(120,{ex:'smile',arms:'phone'}),'',[{ph:1,who:'Anh khách',t:'Tết này anh lì xì em nha',st:R}]),
 panel('#e9f7e1',h(255,{ex:'joy',arms:'up'}),'',[{t:'Dạ lì xì gì ạ 🧧✨',st:T}]),
 panel('#dff1ff',h(120,{ex:'shock',arms:'phone'}),'',[{ph:1,who:'Anh khách',t:'Lì xì em 1 lời khuyên: đừng gọi anh giờ ăn trưa',st:R}]),
 panel('#fff4c2',h(255,{ex:'awk',sweat:true}),'',[{t:'Dạ… em xin nhận ạ 🙂',st:T}]),
]);
H+=page('j27',W,'Đà Nẵng mùa mưa 🌧️',[
 panel('#cfd8e6',E('🌧️',380,150,110)+h(120,{ex:'awk',arms:'phone'}),'',[{ph:1,who:'Anh khách',t:'Mưa vậy mai còn đi xem nhà không em?',st:R}]),
 panel('#e9f7e1',E('☂️',400,460,120)+h(150,{ex:'proud'},0.7),'',[{t:'Dạ có, em mang 2 áo mưa luôn ạ!',st:R}]),
 panel('#fff6cc',sun(400,150)+h(120,{ex:'shock',arms:'phone'}),'Hôm sau',[{ph:1,who:'Anh khách',t:'Nắng đẹp quá, anh đi biển nha 🏖️',st:'top:230px;right:12px;width:260px'}]),
 panel('#fff4c2',h(255,{ex:'awk',sweat:true}),'',[{t:'Dạ… dự án cũng gần biển lắm anh ơi 🙂',st:T}]),
]);
H+=page('j28',W,'Gym của sale 💪',[
 panel('#dff1ff',h(120,{ex:'smile',arms:'phone'}),'',[{ph:1,who:'Bạn thân',t:'Tối đi gym không?',st:R}]),
 panel('#e9f7e1',E('👟',400,460,130)+h(150,{ex:'tired'},0.7),'',[{t:'Hôm nay đi 18.000 bước dẫn khách rồi',st:R}]),
 panel('#e8ecf7',E('🏢',400,430,150)+h(150,{ex:'dizzy'},0.7),'',[{t:'Dự án 3 block, khách muốn xem hết',st:R}]),
 panel('#fff4c2',h(255,{ex:'proud'}),'',[{t:'Gym của sale: miễn phí, có cả khách đi kèm 😎',st:T}]),
]);
H+=page('j29',W,'Xem phong thủy',[
 panel('#dff1ff',h(150,{ex:'smile'},0.7)+E('👨',400,470,180),'',[{who:'Anh khách',t:'Hướng này hợp tuổi anh không em?',st:R}]),
 panel('#e9f7e1',E('🧭',400,460,130)+h(150,{ex:'proud'},0.7),'',[{t:'Dạ để em tra liền ạ!',st:R}]),
 panel('#ffe3e3',E('👩',400,470,170)+h(150,{ex:'shock'},0.7),'',[{who:'Anh khách',t:'Mà vợ anh khác tuổi nha',st:R}]),
 panel('#fff4c2',h(255,{ex:'dizzy'}),'',[{who:'Anh khách',t:'Mẹ vợ cũng ở chung, tuổi Dần 🙂',st:T}]),
]);
H+=page('j30',W,'Hỏi tăng lương đầu năm',[
 panel('#dff1ff',h(120,{ex:'smile',arms:'phone'}),'',[{ph:1,who:'Bạn cũ',t:'Năm nay m tăng lương chưa?',st:R}]),
 panel('#e9f7e1',h(255,{ex:'proud'}),'',[{t:'Bên t 3 tháng xét lương một lần',st:T}]),
 panel('#e8ecf7',h(120,{ex:'shock',arms:'phone'}),'',[{ph:1,who:'Bạn cũ',t:'Bên t 1 năm xét một lần… mà năm nay hẹn năm sau 🥲',st:R}]),
 panel('#fff4c2',h(255,{ex:'joy',arms:'up'}),'',[{t:'Qua đây chơi không? 🙂',st:T}]),
]);
H+=page('j31',W,'"Mai cả nhà anh đi xem"',[
 panel('#dff1ff',h(120,{ex:'joy',arms:'phone'}),'',[{ph:1,who:'Anh khách',t:'Mai anh dắt cả nhà đi xem nha em',st:R}]),
 panel('#e9f7e1',h(255,{ex:'proud'}),'',[{t:'Dạ cả nhà mình mấy người ạ?',st:T}]),
 panel('#ffe3e3',E('👨‍👩‍👧‍👦',400,460,130)+h(150,{ex:'shock'},0.7),'',[{who:'Anh khách',t:'11 người, 2 xe 🙂',st:R}]),
 panel('#fff4c2',E('🚐',400,470,130)+h(150,{ex:'awk',sweat:true},0.7),'',[{t:'Dạ em đặt thêm… 2 bàn cà phê',st:R}]),
]);
H+=page('j32',W,'Kế hoạch năm mới với crush',[
 panel('#ffe3f0',h(120,{ex:'smile',arms:'phone'}),'',[{ph:1,who:'Crush',t:'Năm mới anh có kế hoạch gì?',st:R}]),
 panel('#e9f7e1',cal(400,430,'30')+h(150,{ex:'proud'},0.7),'',[{t:'Anh có kế hoạch 30 lịch hẹn!',st:R}]),
 panel('#ffe3f0',h(120,{ex:'shock',arms:'phone'}),'',[{ph:1,who:'Crush',t:'Có lịch nào với em không? 😳',st:R}]),
 panel('#fff4c2',h(255,{ex:'awk',sweat:true}),'',[{t:'Có… em muốn xem nhà mẫu thứ mấy? 🙂',st:T}]),
]);
H+=page('j33',W,'Check-in dự án 📸',[
 panel('#e9f7e1',E('📸',400,460,130)+h(150,{ex:'proud'},0.7),'',[{t:'Check-in dự án cho đẹp!',st:R}]),
 panel('#e8ecf7',h(255,{ex:'tired'}),'30 phút sau',[{t:'Chụp 87 tấm, chọn được 1',st:T}]),
 panel('#ffe3e3',h(120,{ex:'shock',arms:'phone',mom:1}),'',[{ph:1,who:'Mẹ',t:'Đẹp đó con. Nhà sau lưng bao nhiêu?',st:R}]),
 panel('#fff4c2',h(255,{ex:'joy',arms:'up'}),'',[{t:'Khách đầu tiên của năm là mẹ 🥹',st:T}]),
]);
H+=page('j34',W,'Khách xem nhà lần thứ 5',[
 panel('#dff1ff',E('👨',400,470,170)+h(150,{ex:'smile'},0.7),'Lần 1',[{t:'Anh xem thử thôi',st:R}]),
 panel('#e9f7e1',E('👫',400,470,170)+h(150,{ex:'smile'},0.7),'Lần 3',[{t:'Anh dẫn vợ đi cùng',st:R}]),
 panel('#ffe3e3',E('👨‍👩‍👧',400,470,160)+h(150,{ex:'tired'},0.7),'Lần 5',[{t:'Anh dẫn cả bạn của vợ',st:R}]),
 panel('#fff4c2',h(255,{ex:'dizzy'}),'',[{who:'Anh khách',t:'Đẹp ghê, để anh suy nghĩ thêm 🙂',st:T}]),
]);
H+=page('j35',W,'Cuộc gọi đầu tiên',[
 panel('#e8ecf7',E('📞',400,460,130)+h(150,{ex:'awk',sweat:true},0.7),'Ngày 1',[{t:'Run quá… lỡ khách hỏi khó thì sao',st:R}]),
 panel('#dff1ff',E('🧑‍💼',400,470,170)+h(150,{ex:'smile'},0.7),'',[{who:'Trưởng nhóm',t:'Gọi đi, anh ngồi kèm đây',st:R}]),
 panel('#e9f7e1',h(255,{ex:'joy',arms:'up'}),'',[{t:'Khách đồng ý hẹn!!! 🎉',st:T}]),
 panel('#fff4c2',h(255,{ex:'awk',sweat:true}),'',[{who:'Anh khách',t:'Hẹn em… sau Tết nha 🙂',st:T}]),
]);
H+=page('j36',W,'Tất niên của team 🍲',[
 panel('#fff0dc',E('🍲',400,460,140)+h(150,{ex:'joy',arms:'up'},0.7),'19h00',[{t:'Tất niên! Hôm nay không nghĩ tới khách!',st:R}]),
 panel('#dff1ff',h(120,{ex:'shock',arms:'phone'}),'19h05',[{ph:1,who:'Anh khách',t:'Em ơi anh muốn xem nhà ngay bây giờ!',st:R}]),
 panel('#e8ecf7',E('🍲',420,480,110)+h(150,{ex:'tired'},0.7),'19h06',[{t:'Bỏ lại nồi lẩu đang sôi…',st:R}]),
 panel('#fff4c2',h(255,{ex:'awk',sweat:true}),'19h30',[{ph:1,who:'Anh khách',t:'À anh nhầm, mai nha em 🙂',st:T}]),
]);
H+=page('j37',W,'Xin số tài khoản 💸',[
 panel('#dff1ff',h(120,{ex:'shock',arms:'phone'}),'',[{ph:1,who:'Anh khách',t:'Em ơi cho anh xin số tài khoản',st:R}]),
 panel('#e9f7e1',h(255,{ex:'joy',arms:'up'}),'',[{t:'Dạ!!! Em gửi liền ạ 🎉',st:T}]),
 panel('#e8ecf7',E('📱',400,430,150)+h(130,{ex:'proud'},0.6),'',[{ph:1,who:'Anh khách',t:'Anh chuyển rồi nha',st:'top:56px;right:12px;width:250px'}]),
 panel('#fff4c2',h(255,{ex:'awk',sweat:true}),'',[{ph:1,who:'Anh khách',t:'Tiền cà phê hôm trước đó em 🙂',st:T}]),
]);
H+=page('j38',W,'Đếm ngược tới Tết',[
 panel('#ffe3e3',cal(400,430,'25')+h(150,{ex:'proud'},0.7),'',[{t:'Còn 25 ngày nữa Tết, chốt kịp!',st:R}]),
 panel('#dff1ff',h(120,{ex:'joy',arms:'phone'}),'',[{ph:1,who:'Anh khách',t:'Anh muốn mua trước Tết cho đẹp',st:R}]),
 panel('#e9f7e1',h(255,{ex:'joy',arms:'up'}),'',[{t:'Dạ tuyệt vời ạ!!! 🧧',st:T}]),
 panel('#fff4c2',h(255,{ex:'awk',sweat:true}),'',[{ph:1,who:'Anh khách',t:'Trước Tết… năm sau nha em 🙂',st:T}]),
]);
document.getElementById('out').innerHTML=H;
"""
open(os.path.join(HERE,'jokes.html'),'w',encoding='utf-8').write(head+'<div id="out"></div><script>\n'+helpers+'\n'+J+'</script></body></html>')
js="""const {chromium}=require('playwright');(async()=>{const b=await chromium.launch();const p=await b.newPage({viewport:{width:1200,height:1400}});
p.on('pageerror',e=>console.log('ERR',e.message));await p.goto('file://%s/jokes.html',{waitUntil:'networkidle'});await p.waitForTimeout(800);
const ids=await p.$$eval('.pg',e=>e.map(x=>x.id));for(const id of ids){await p.locator('#'+id).screenshot({path:'cuoi-'+id+'.jpg',type:'jpeg',quality:88});}await b.close()})()"""%HERE
subprocess.run(['node','-e',js],cwd=HERE,check=True)
print('ok')
