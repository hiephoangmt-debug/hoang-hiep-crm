function ytt(n,txt,sc){const r=[1,2,3,4,5,6,7].map(i=>i==n?`<span class="cur">YẾU TỐ ${n}</span>`:`<span class="${i<n?'done':''}">${i}</span>`).join('');
 add(`<div class="rail">${r}</div>`,{left:'50%',top:'236px',transform:X},st(sc),en(sc),'fade');
 add(`<div class="h1" style="font-size:52px">${txt}</div>`,{left:'50%',top:'316px',transform:X,width:'1040px'},st(sc)+.2,en(sc),'up');
 add(`<div class="stg">0${n}</div>`,{left:'50%',top:'560px',transform:X},st(sc)-.05,st(sc)+1.25,'pop');}
function chipAt(p,html,t0,t1,dx,dy,col){return geo(p,`<div class="chip" style="font-size:27px;${col?'border-color:'+col:''}">${html}</div>`,t0,t1,dx,dy);}
function pr(id,lab,t0,t1,top,wd,rot=-1.5,left='50%'){return add(`<div class="pcard" style="width:${wd}px"><div class="pl">Nguồn: ${lab}</div><img src="img/press/${id}.png"></div>`,{left,top:top+'px',transform:`translateX(-50%) rotate(${rot}deg)`},t0,t1,'pop');}
const Q=D.poi;
// s0
add('<div class="h1" style="font-size:52px">Penthouse Đà Nẵng</div>',{left:'50%',top:'262px',transform:X,width:'1040px'},0.2,w('s0','bảy')-.1,'up');
chipAt(Q.sym,'<b style="color:#9FEFFF">Tới 300 m²</b> · Dual Front · Sun Symphony',w('s0','ba'),w('s0','bảy')-.1,0,80,'#6FE3FF');
chipAt(Q.spana,'<b>Sun Spana</b> · Hòa Xuân',w('s0','chỉ'),w('s0','bảy')-.1,190,-10);
big('7 YẾU TỐ','làm nên giá một căn penthouse',w('s0','bảy'),w('s0','hiệp')-.1,820,150);
src('Sun Symphony: VietNamNet 10/4/2025',w('s0','ba'),w('s0','bảy')-.1);
add('<div class="tag" style="font-size:34px">52 căn · 4 loại · chỉ ở tầng 22</div>',{left:'50%',top:'1060px',transform:X},w('s0','năm'),en('s0'),'pop');
src('Tài liệu chủ đầu tư (họp KHKD 10/9/2026) · bộ sưu tập 132 penthouse: VnExpress 19/8/2026',w('s0','năm'),en('s0'));
// s1
ytt(1,'Giá đất mặt đường','s1');
chipAt(Q.mlm,'Bạch Đằng · <b>327 tr/m²</b>',w('s1','bạch'),w('s1','nhưng')-.1,-250,0);
chipAt(Q.ponte,'Trần Hưng Đạo · <b>200 tr/m²</b>',w('s1','trần'),w('s1','nhưng')-.1,250,0);
chipAt(Q.spana,'Nguyễn Phước Lan · <b>107 tr/m²</b>',w('s1','nguyễn'),w('s1','nhưng')-.1,250,-40);
{const rows=[['Bạch Đằng','Nguyễn Du – Lê Duẩn',327.1,'+3%','#9AA4B2'],['Trần Hưng Đạo','cầu Sông Hàn – cầu Rồng',200.2,'+10%','#9AA4B2'],['Chương Dương','cạnh Sun Cosmo',91.9,'+22%','#9AA4B2'],['Nguyễn Phước Lan','Sun Spana',106.9,'+46%','#F6C34A']];
 const e=add(`<div class="calc" style="width:1010px"><div style="font-weight:900;font-size:27px;color:#FFD45A;margin-bottom:6px">GIÁ ĐẤT Ở MẶT ĐƯỜNG · DỰ THẢO 2026 (triệu/m²)</div>${rows.map(r=>`<div class="ln" style="display:flex;align-items:center;gap:12px;margin:18px 0"><div style="width:300px;font-size:28px;line-height:1.15">${r[0]}<br><span style="font-size:20px;color:rgba(255,255,255,.65)">${r[1]}</span></div><div style="flex:1;height:48px;background:rgba(255,255,255,.07);border-radius:10px;overflow:hidden"><div data-w="${(r[2]/327.1*100).toFixed(1)}" style="height:100%;width:0;background:${r[4]};border-radius:10px"></div></div><div style="width:108px;text-align:right;font-weight:900;font-size:36px;color:${r[4]}">${r[2].toLocaleString('vi-VN')}</div><div style="width:110px;text-align:center;font-weight:900;font-size:30px;border-radius:8px;padding:4px 0;${r[4]=='#F6C34A'?'background:#F6C34A;color:#1b1205':'background:rgba(255,255,255,.12)'}">${r[3]}</div></div>`).join('')}<div style="font-size:21px;color:rgba(255,255,255,.7);margin-top:4px">Cột phải: mức tăng so với bảng giá hiện hành</div></div>`,{left:'50%',top:'480px',transform:X},w('s1','nhưng')-.3,en('s1'),'fade');
 stag(e,'.ln',[w('s1','nhưng')-.2,w('s1','nhưng'),w('s1','nhưng')+.2,w('s1','bốn')]);}
add('<div class="tag" style="font-size:40px">+46% · tăng cao nhất nhóm</div>',{left:'50%',top:'1170px',transform:X},w('s1','cao'),en('s1'),'pop');
src('Dự thảo bảng giá đất TP Đà Nẵng áp dụng từ 1/1/2026, so với bảng hiện hành',st('s1')+.4,en('s1'));
// s2
ytt(2,'Vị trí · cửa ngõ','s2');
chipAt(Q.spana,'<b>Sun Spana</b> · 2 tháp · chân cầu Hòa Xuân',w('s2','nằm'),w('s2','hai',1)-.1,0,-260);
chipAt(Q.rong,'<b style="color:#9FEFFF">~10 phút</b> · cầu Rồng',w('s2','rồng'),en('s2'),170,0,'#6FE3FF');
chipAt(Q.airport,'<b style="color:#FFB08F">~10 phút</b> · sân bay',w('s2','sân',1),en('s2'),40,-70,'#FF8A5B');
chipAt(Q.nhs,'<b style="color:#A8F5BE">~5 phút</b> · Ngũ Hành Sơn',w('s2','ngũ'),en('s2'),-90,60,'#7CF29A');
chipAt(Q.north,'▲ Trung tâm cũ',w('s2','trung'),en('s2'),0,0);
chipAt(Q.south,'▼ Đô thị mới phía Nam',w('s2','đô'),en('s2'),0,0);
add('<div class="tag" style="font-size:38px">Cửa ngõ giữa hai khu</div>',{left:'50%',top:'1290px',transform:X},w('s2','cửa'),en('s2'),'pop');
src('Thời gian di chuyển theo chủ đầu tư (tài liệu kick-off 15/8/2025)',w('s2','theo'),en('s2'));
// s3
ytt(3,'Tầm nhìn','s3');
pr('vn0410','VietNamNet 10/4/2025',w('s3','sân'),w('s3','sân',1)-.1,1080,880);
chipAt(Q.sym,'<b style="color:#9FEFFF">44 duplex</b> · nhìn thẳng sông Hàn',w('s3','bốn'),w('s3','sân',1)-.1,0,80,'#6FE3FF');
pr('vx0123','VnExpress 23/1/2024',w('s3','sân',1),w('s3','còn')-.1,440,520);
chipAt(Q.cosmo,'<b style="color:#9FEFFF">Trần 4 m</b> · 3 mặt sông',w('s3','trần'),w('s3','còn')-.1,0,-80,'#6FE3FF');
pr('vx0812','VnExpress 12/8/2026',w('s3','nằm')-.1,w('s3','đây')-.1,860,560,2,'66%');
add('<div class="tag" style="font-size:36px">Tầng 22 · tầng cao nhất</div>',{left:'50%',top:'1420px',transform:X},w('s3','tầng'),w('s3','đây')-.1,'pop');
// s4
ytt(4,'Chiều cao & diện tích','s4');
{const e=add(`<div class="calc" style="width:980px"><div class="ln" style="display:flex;align-items:center;gap:14px;margin:12px 0"><div style="width:330px;font-size:29px">Căn hộ thường</div><div style="flex:1;height:46px;background:rgba(255,255,255,.07);border-radius:10px;overflow:hidden"><div data-w="50" style="height:100%;width:0;background:#9AA4B2;border-radius:10px"></div></div><div style="width:150px;text-align:right;font-weight:900;font-size:40px">3,5 m</div></div><div class="ln" style="display:flex;align-items:center;gap:14px;margin:12px 0"><div style="width:330px;font-size:29px;color:#FFD45A">Penthouse tầng 22</div><div style="flex:1;height:46px;background:rgba(255,255,255,.07);border-radius:10px;overflow:hidden"><div data-w="100" style="height:100%;width:0;background:#F6C34A;border-radius:10px"></div></div><div style="width:150px;text-align:right;font-weight:900;font-size:40px;color:#FFD45A">6–7 m</div></div><div style="font-size:21px;color:rgba(255,255,255,.7)">Bảng chiều cao tầng (6 m) · hỏi đáp chủ đầu tư (trần tới 7 m)</div></div>`,{left:'50%',top:'1110px',transform:X},w('s4','căn')-.1,w('s4','đủ')+.3,'fade');stag(e,'.ln',[w('s4','căn'),w('s4','tầng',1)]);}
{const e=add(`<div class="calc" style="width:980px;text-align:center"><div class="ln" style="font-size:34px">1 phòng ngủ · <b>53 m²</b> thông thủy</div><div class="ln" style="font-size:34px">+ tầng lửng gợi ý: <b>+66%</b></div><div class="ln" style="font-size:44px">≈ <b>88 m²</b> sử dụng</div></div>`,{left:'50%',top:'1190px',transform:X},w('s4','năm',1)-.1,w('s4','trên')-.1,'fade');stag(e,'.ln',[w('s4','năm',1),w('s4','sáu',1),w('s4','chín')]);}
add('<div class="tag" style="font-size:34px">Sân thượng: sân vườn · hồ bơi của penthouse</div>',{left:'50%',top:'1110px',transform:X},w('s4','trên'),en('s4'),'pop');
src('Tài liệu chủ đầu tư: bảng chiều cao tầng, layout gợi ý penthouse loại 2 (họp KHKD 10/9/2026)',w('s4','ví'),en('s4'));
// s5
ytt(5,'Bàn giao','s5');
pr('cf0604','CafeF 4/6/2025',w('s5','năm',1),w('s5','pen')-.1,1150,920);
big('179–279 TR/M²','58 Bạch Đằng · bàn giao full nội thất 5 sao',w('s5','hai'),w('s5','pen')-.1,440,100);
add('<div class="tag" style="font-size:36px">Bàn giao thô · tự thiết kế</div>',{left:'50%',top:'1300px',transform:X},w('s5','thô')-.2,w('s5','phải')-.1,'pop');
{const items=[['✓','Tự thiết kế theo ý mình','bạn',''],['⏱','Hoàn thiện trong 12 tháng từ ngày nhận nhà','mười',''],['⚠','Quá hạn: phí bằng 8% giá trị căn','quá','color:#FF9A9A']];
 const e=add(`<div class="tl" style="width:980px">${items.map(x=>`<div class="it"><div class="d" style="min-width:60px">${x[0]}</div><div class="x" style="${x[3]}">${x[1]}</div></div>`).join('')}</div>`,{left:'50%',top:'1262px',transform:X},w('s5','phải')-.1,en('s5'),'fade');stepIn(e,items.map(x=>w('s5',x[2])));}
src('Quy định hoàn thiện & phí quá hạn: hỏi đáp của chủ đầu tư về shophouse & penthouse',w('s5','phải'),en('s5'));
// s6
ytt(6,'Sở hữu & pháp lý','s6');
{const items=[['Sun Cosmo','Sở hữu lâu dài · bàn giao 2024<small>VnExpress 23/1/2024</small>','sân',0],['Sun Symphony','Bàn giao từ 5/2026 · nhận sổ từ 6/2026<small>CafeF 5/9/2026</small>','sân',1],['Sun Spana','Sở hữu lâu dài (theo CĐT) · đủ điều kiện ký HĐMB<small>VnExpress 30/6/2026</small>','sân',2]];
 const e=add(`<div class="tl" style="width:1000px">${items.map(x=>`<div class="it"><div class="d" style="min-width:250px">${x[0]}</div><div class="x">${x[1]}</div></div>`).join('')}</div>`,{left:'50%',top:'450px',transform:X},st('s6')+.9,en('s6'),'fade');stepIn(e,items.map(x=>w('s6',x[2],x[3])));}
pr('vx0630','VnExpress 30/6/2026',w('s6','theo',1),en('s6'),1000,600,1.5);
// s7
ytt(7,'Tiện ích & hạ tầng','s7');
big('50 HA','Đại công viên Hype Park (theo chủ đầu tư)',w('s7','bên'),w('s7','và',1)-.1,1270,120);
pr('dt0825','Dân trí 25/8/2026',w('s7','khởi')-.3,en('s7'),450,900);
add('<div class="tag" style="font-size:40px">Gần 1.600 tỷ · cụm nút giao cầu Hòa Xuân</div>',{left:'50%',top:'1300px',transform:X},w('s7','vốn'),en('s7'),'pop');
src('Dân trí 25/8/2026 · tiện ích theo tài liệu chủ đầu tư',w('s7','và',1),en('s7'));
// s8
{const r=[1,2,3,4,5,6,7].map(i=>`<span class="done">${i}</span>`).join('')+'<span class="cur">₫ DÒNG TIỀN</span>';add(`<div class="rail">${r}</div>`,{left:'50%',top:'236px',transform:X},st('s8'),en('s8'),'fade');}
add('<div class="h1" style="font-size:52px">Giá & dòng tiền</div>',{left:'50%',top:'316px',transform:X,width:'1040px'},st('s8')+.2,en('s8'),'up');
pr('cf0331','CafeF 31/3/2026',w('s8','quý'),w('s8','pen')-.1,470,900);
big('83 TR/M²','Giá sơ cấp bình quân Đà Nẵng · quý 1/2026',w('s8','tám'),w('s8','căn',1)-.1,1000,120);
big('70–78 TR/M²','Căn hộ thường Sun Spana · giỏ hàng 7/12/2026',w('s8','căn',1),w('s8','pen')-.1,1000,120);
{const e=add(`<div class="calc" style="width:1000px"><div class="ln">Penthouse: <b>giá theo căn</b>, không theo m²</div><div class="ln">53 m² thông thủy → <b>≈ 88 m²</b> sử dụng</div><div class="ln" style="font-size:42px">Giá / m² sử dụng: <b>giảm ≈ 40%</b></div><div style="font-size:21px;color:rgba(255,255,255,.7)">Ước tính từ layout gợi ý +66% của chủ đầu tư, chưa tính chi phí làm lửng</div></div>`,{left:'50%',top:'560px',transform:X},w('s8','pen')-.1,w('s8','chính')-.1,'fade');stag(e,'.ln',[w('s8','pen'),w('s8','tầng'),w('s8','thấp')]);}
{const items=[['Vay tới','70%','vay'],['Hỗ trợ lãi suất','0% · 24 tháng','hỗ'],['Thanh toán','70% nhận nhà','thanh'],['Giãn thanh toán','tới 48 tháng','giãn']];
 const e=add(`<div class="grid6" style="width:1000px">${items.map(x=>`<div class="g6" style="border-color:#F6C34A"><div style="font-size:26px;color:rgba(255,255,255,.8)">${x[0]}</div><div style="font-size:46px;color:#FFD45A;font-weight:900">${x[1]}</div></div>`).join('')}</div>`,{left:'50%',top:'470px',transform:X},w('s8','chính')-.1,en('s8'),'fade');
 e.upd=(p,n)=>{n.querySelectorAll('.g6').forEach((r,i)=>{r.style.opacity=ease((p-(w('s8',items[i][2])-e.t0))/.4);});};}
pr('cf0817','CafeF 17/8/2026',w('s8','chính')+.4,en('s8'),1000,900,1.5);
src('Chính sách theo chủ đầu tư, áp dụng có thời hạn · giỏ hàng nội bộ ngày 7/12/2026',w('s8','chính'),en('s8'));
// s9 scorecard
add('<div class="h1" style="font-size:48px">Penthouse Sun Spana · 7 yếu tố</div>',{left:'50%',top:'250px',transform:X,width:'1040px'},st('s9'),w('s9','bạn')-.1,'up');
{const rows=[['1','Giá đất','Nguyễn Phước Lan +46% (dự thảo 2026)'],['2','Vị trí','Chân cầu Hòa Xuân · cửa ngõ phía Nam'],['3','Tầm nhìn','Tầng 22 · ngã ba sông · flycam thật'],['4','Chiều cao','Trần 6–7 m · làm được tầng lửng'],['5','Bàn giao','Thô · tự thiết kế · 12 tháng'],['6','Pháp lý','Đủ điều kiện ký HĐMB (30/6/2026)'],['7','Hạ tầng','Nút giao ~1.600 tỷ · Hype Park 50 ha'],['₫','Dòng tiền','70% nhận nhà · HTLS 0% 24 tháng']];
 const t0=w('s9','đặt')+.2,t1=w('s9','hiệp')-.3,dt=(t1-t0)/rows.length;
 const e=add(`<div class="score">${rows.map(r=>`<div class="it"><div class="n">${r[0]}</div><div class="k">${r[1]}</div><div class="v">${r[2]}</div><div class="c">✓</div></div>`).join('')}</div>`,{left:'50%',top:'340px',transform:X},w('s9','đặt')-.1,w('s9','bạn')-.1,'fade');stepIn(e,rows.map((r,i)=>t0+i*dt));}
add('<div class="stamp" style="font-size:40px">HIỆP NÓI THẬT</div>',{left:'50%',top:'1000px',transform:X},w('s9','hiệp'),w('s9','bạn')-.1,'pop');
{const items=[['⚠','Bàn giao thô: cần ngân sách hoàn thiện','bàn'],['🚧','Nút giao đang thi công: còn rào chắn','nút']];
 const e=add(`<div class="tl" style="width:980px">${items.map(x=>`<div class="it"><div class="d" style="min-width:60px">${x[0]}</div><div class="x">${x[1]}</div></div>`).join('')}</div>`,{left:'50%',top:'1150px',transform:X},w('s9','bàn')-.1,w('s9','bạn')-.1,'fade');stepIn(e,items.map(x=>w('s9',x[2])));}
src('Phân luồng thi công nút giao: Tuổi Trẻ 28/10/2026',w('s9','nút'),w('s9','bạn')-.1);
add('<div class="gold" style="font-size:62px">PENTHOUSE CỦA BẠN<br>SẼ TRÔNG THẾ NÀO?</div>',{left:'50%',top:'1120px',transform:X,width:'1040px'},w('s9','bạn'),w('s9','bình')-.1);
add('<div class="follow">+ FOLLOW</div>',{left:'50%',top:'1420px',transform:X},w('s9','bình'),TOTAL);
add('<div class="chip" style="font-size:20px;border-width:1px;padding:6px 14px">Thông tin tham khảo có nguồn, không phải khuyến nghị đầu tư · ảnh phối cảnh minh họa của chủ đầu tư</div>',{left:'50%',top:'1500px',transform:X},w('s9','bạn'),TOTAL,'fade');
