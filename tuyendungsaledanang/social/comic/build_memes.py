"""Dựng ảnh meme hài (1080x1350) với nhân vật Sale Dạ Anh Ơi.
Dùng lại hàm vẽ nhân vật trong comic.html. Chạy: python3 build_memes.py
"""
import os, subprocess

HERE = os.path.dirname(os.path.abspath(__file__))
src = open(os.path.join(HERE, 'comic.html'), encoding='utf-8').read()
a = src.index("const K='#111'")
b = src.index("let H=''")
helpers = src[a:b] + '\n'.join(l for l in src[b:].splitlines() if l.startswith('function '))

CSS = """
*{margin:0;box-sizing:border-box}body{background:#777;font-family:'Be Vietnam Pro',sans-serif}
.mm{width:1080px;height:1350px;background:#fff7ee;margin-bottom:20px;position:relative;padding:28px;display:flex;flex-direction:column;gap:20px}
.hd{background:#1B2D6B;border:6px solid #111;border-radius:22px;color:#fff;padding:22px 30px;font-size:50px;font-weight:900;line-height:1.18;text-wrap:balance}
.hd span{color:#FF9A4D}
.bd{flex:1;display:grid;gap:20px}
.pn{border:6px solid #111;border-radius:18px;overflow:hidden;position:relative}
.pn svg{position:absolute;inset:0;width:100%;height:100%}
.cap{position:absolute;top:14px;left:14px;background:#ffe14d;border:4px solid #111;font-weight:900;font-size:34px;padding:4px 16px;z-index:2;transform:rotate(-2deg);max-width:92%}
.bb{position:absolute;background:#fff;border:5px solid #111;border-radius:30px;padding:14px 22px;font-family:'Pangolin',cursive;font-size:38px;line-height:1.2;z-index:3;text-align:center}
.bb small{display:block;font-family:'Be Vietnam Pro';font-weight:800;font-size:22px;color:#e8740c;text-align:left}
.bb.ph{background:#d4ebff;border-radius:18px;text-align:left}
.bb s{opacity:.55}
.ls{position:absolute;left:40px;top:40px;right:40px;z-index:3;display:flex;flex-direction:column;gap:18px}
.ls div{background:#fff;border:5px solid #111;border-radius:18px;padding:14px 22px;font-size:40px;font-weight:800;color:#1B2D6B}
.ls div b{color:#f47c20;margin-right:10px}
.ft{height:64px;display:flex;align-items:center;justify-content:space-between;font-weight:800;font-size:28px;color:#1B2D6B}
.ft img{height:64px}
"""

MEMES = r"""
function P(bg,svg,cap,bubbles,extra,vb){
  let h=`<div class="pn" style="background:${bg}"><svg viewBox="${vb||'0 0 1012 520'}" preserveAspectRatio="xMidYMax slice">${svg}</svg>`;
  if(cap) h+=`<div class="cap">${cap}</div>`;
  for(const b of (bubbles||[])) h+=`<div class="bb ${b.ph?'ph':''}" style="${b.st}">${b.who?`<small>${b.who}</small>`:''}${b.t}</div>`;
  return h+(extra||'')+'</div>';
}
function M(id,head,rows,panels){
  return `<div class="mm" id="${id}"><div class="hd">${head}</div><div class="bd" style="grid-template-rows:${rows}">${panels.join('')}</div><div class="ft"><span>Tuyển Sale BĐS Đà Nẵng · #ĐiLàmVui</span><img src="../logo/logo-B-t.png"></div></div>`;
}
const one='0 0 1012 1050';
let H='';
// m01 Không ai / Tôi
H+=M('m01','Không ai:<br><span>Sale BĐS lúc 6h sáng:</span>','1fr',[
  P('#dff1ff',hero(330,500,1.8,{ex:'awk',sweat:true}),'',[
    {ph:1,who:'Đang soạn tin cho khách…',t:'<s>Chào anh, em là…</s><br><s>Dạ anh ơi cho em hỏi…</s><br><s>Anh ơi em gửi…</s><br>Dạ anh ơi~ 🙂',st:'top:60px;right:40px;width:520px'},
    {t:'(soạn lần thứ 5)',st:'top:400px;right:60px;font-size:32px'}],'',one)]);
// m02 Bạn bè nghĩ / Thực tế
H+=M('m02','Làm Sale BĐS:<br><span>bạn bè nghĩ vs thực tế</span>','1fr 1fr',[
  P('#dff1ff',building().replace('<g ','<g transform="translate(330,0)" ')+hero(330,265,0.82,{ex:'proud'}),'Bạn bè nghĩ',[{t:'Hôm nay em chốt 3 căn 😎',st:'top:90px;left:470px;width:380px'}]),
  P('#ffe9c9',sun(880,110)+flyer(560,430,-12)+flyer(600,455,8)+flyer(640,440,20)+hero(330,265,0.82,{ex:'tired',sweat:true,arms:'head'}),'Thực tế',[{t:'Còn 197 tờ nữa thôi… 🥵',st:'top:90px;left:470px;width:340px'}])]);
// m03 Văn phòng vs Sale
H+=M('m03','Hồi hộp nhất trong tháng:','1fr 1fr',[
  P('#e9f7e1',cal(760,300,25)+hero(330,265,0.82,{ex:'smile',arms:'phone'}),'Đi làm văn phòng',[{t:'Chờ ngày 25 🙂',st:'top:110px;left:560px;width:330px'}]),
  P('#ffd9d9',lines().replace(/255/g,'330')+hero(330,265,0.82,{ex:'shock'}),'Đi làm sale',[{ph:1,who:'Khách',t:'ok em, mai anh cọc',st:'top:100px;left:560px;width:380px'},{t:'(tim ngừng 3 giây)',st:'bottom:40px;right:40px;font-size:30px'}])]);
// m04 POV để anh hỏi vợ
H+=M('m04','POV: dẫn khách xem nhà 3 lần,<br><span>khách nói "để anh hỏi vợ đã"</span>','1fr',[
  P('#f1e6ff',hero(330,540,1.8,{ex:'awk',sweat:true}),'',[
    {ph:1,who:'Anh khách',t:'Nhà đẹp đó em, để anh hỏi vợ đã nha 😊',st:'top:60px;left:40px;width:560px'},
    {t:'Dạ… chị nhà mình<br>đi cùng anh nãy giờ mà 🙂',st:'top:300px;right:40px;width:470px'}],'',one)]);
// m05 3 câu sale nói nhiều nhất
H+=M('m05','3 câu sale BĐS nói nhiều nhất trong ngày:','1fr',[
  P('#fff0dc',hero(740,620,1.4,{ex:'smile',arms:'phone'}),'',[],
   `<div class="ls" style="right:420px"><div><b>1.</b>Dạ anh ơi~</div><div><b>2.</b>Dạ em gửi anh bảng giá ạ</div><div><b>3.</b>Dạ không sao đâu anh 🙂</div><div style="background:#ffe14d"><b>Bonus:</b>Dạ em tới rồi, anh tới đâu rồi ạ?</div></div>`,one)]);
// m06 Crush soạn tin vs khách soạn tin
H+=M('m06','Mức độ hồi hộp khi thấy "đang soạn tin…"','1fr 1fr',[
  P('#ffe3ef',hero(330,265,0.82,{ex:'smile',arms:'phone'}),'Crush đang soạn tin…',[{t:'Hồi hộp nhẹ 😳',st:'top:120px;left:560px;width:340px'}]),
  P('#ffd9d9',lines().replace(/255/g,'330')+hero(330,265,0.82,{ex:'shock'}),'Khách đang soạn tin…',[{t:'Hồi hộp CẤP ĐỘ 10 😱',st:'top:110px;left:540px;width:400px'}])]);
// m07 Tháng này chưa chốt là nghỉ
H+=M('m07','"Tháng này chưa chốt là em nghỉ"<br><span>(nói lần thứ 14)</span>','1fr 1fr',[
  P('#e8ecf7',moon(820,120)+hero(330,265,0.82,{ex:'tired',arms:'head'}),'22h tối',[{t:'Mai em nghỉ thật đó 😤',st:'top:120px;left:540px;width:380px'}]),
  P('#fff4c2',clock(820,130,7,0)+hero(330,265,0.82,{ex:'proud'}),'7h sáng hôm sau',[{t:'Hôm nay em gọi 50 khách ✨',st:'top:240px;left:540px;width:400px'}])]);
// m08 Ngày đầu vs tháng thứ 3
H+=M('m08','Sale mới:<br><span>ngày đầu tiên vs tháng thứ 3</span>','1fr 1fr',[
  P('#e9f0ff',book(800,500,5)+hero(330,265,0.82,{ex:'awk',sweat:true}),'Ngày đầu tiên',[{t:'Dạ… anh ơi… dạ… 🫠',st:'top:100px;left:540px;width:360px'}]),
  P('#e9f7e1',hero(330,265,0.82,{ex:'joy',arms:'up'}),'Tháng thứ 3',[{t:'Có người kèm từ ngày đầu,<br>tháng thứ 3 xét lương 😎',st:'top:100px;left:540px;width:430px'}])]);
document.getElementById('out').innerHTML=H;
"""

html = f"""<!doctype html><html><head><meta charset="utf-8">
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@600;800;900&family=Pangolin&display=swap" rel="stylesheet">
<style>{CSS}</style></head><body><div id="out"></div><script>
{helpers}
{MEMES}
</script></body></html>"""
open(os.path.join(HERE, 'memes.html'), 'w', encoding='utf-8').write(html)

js = """
const {chromium}=require('playwright');(async()=>{const b=await chromium.launch();
const p=await b.newPage({viewport:{width:1200,height:1400}});
p.on('pageerror',e=>console.log('ERR',e.message));
await p.goto('file://%s/memes.html',{waitUntil:'networkidle'});await p.waitForTimeout(800);
for(let i=1;i<=8;i++){const id='m0'+i;await p.locator('#'+id).screenshot({path:'meme-'+id+'.jpg',type:'jpeg',quality:88});}
await b.close()})()""" % HERE
subprocess.run(['node', '-e', js], cwd=HERE, check=True)
print('ok')
