const vm=require('vm'),fs=require('fs');
const code=fs.readFileSync(__dirname+'/ChiaKhach.gs','utf8').replace('TU_CHIA: 0,','TU_CHIA: 1,').replace("var BOT_TOKEN_DAN_VAO_DAY = 'DÁN_MÃ_BOT_CHIA_KHÁCH_VÀO_ĐÂY';","var BOT_TOKEN_DAN_VAO_DAY = 'TEST123';").replace("var LINK_SHEET_CRM_DAN_VAO_DAY = 'DÁN_LINK_SHEET_CRM_HOÀNG_HIỆP_VÀO_ĐÂY';","var LINK_SHEET_CRM_DAN_VAO_DAY = 'https://docs.google.com/spreadsheets/d/crm-id/edit#gid=0';");
let NOW=Date.UTC(2026,9,20,2,0); // 9:00 VN
const RD=Date; class FD extends RD{constructor(...a){a.length?super(...a):super(NOW)} static now(){return NOW}}
const gs=x=>typeof x==='string'&&x[0]==="'"?x.slice(1):(typeof x==='string'&&/^0\d{8,}$/.test(x)?Number(x):(typeof x==='string'&&/^\d+,\d+$/.test(x)?Number(x.replace(',','.')):x)); // giống Sheet tiếng Việt: "1,2" thành số // giống Google Sheet
function Sheet(name){this.name=name;this.d=[];}
Sheet.prototype={getLastRow(){return this.d.length},getLastColumn(){return Math.max(0,...this.d.map(r=>r.length))},
 setFrozenRows(){},hideSheet(){},deleteRow(r){this.d.splice(r-1,1)},
 appendRow(r){this.d.push(r.map(gs))},
 getRange(r,c,nr=1,nc=1){const sh=this;return{getValues(){const o=[];for(let i=0;i<nr;i++){const row=sh.d[r-1+i]||[];const x=[];for(let j=0;j<nc;j++)x.push(row[c-1+j]===undefined?'':row[c-1+j]);o.push(x);}return o},
  setValues(v){v.forEach((row,i)=>{sh.d[r-1+i]=sh.d[r-1+i]||[];row.forEach((x,j)=>sh.d[r-1+i][c-1+j]=gs(x))});return this},setValue(x){this.setValues([[x]])},setNumberFormat(){return this}}}};
function SS(){this.s={};}SS.prototype={getSheetByName(n){return this.s[n]||null},insertSheet(n){return this.s[n]=new Sheet(n)},getSheets(){return Object.values(this.s)}};Sheet.prototype.getName=function(){return this.name};
const active=new SS(), crm=new SS(), data=new SS(); const kh=crm.insertSheet('Khách hàng'); kh.appendRow(Array(46).fill('h'));
function crmRow(phone,name,lan){const r=Array(46).fill('');r[1]=new FD();r[2]=name;r[3]=phone;r[9]=lan||1;r[5]='sun-saphia-residence.com';r[6]='google';r[39]='Website';r[40]='https://www.sun-saphia-residence.com/ads';r[41]='Sun Saphia Residence';kh.appendRow(r);}
crmRow('0911111111','Cũ');
const props={};let BOTID=111;let upd=[],uid=1,mid=100;const sent=[],edits=[];
function U(o){upd.push(Object.assign({update_id:uid++},o));}
function msg(chat,text,first){U({message:{chat:{id:chat},from:{id:chat,first_name:first||'X'},text}});}
function click(chat,data){const m=sent.filter(s=>s.reply_markup&&JSON.stringify(s.reply_markup).includes('"'+data+'"')).pop();U({callback_query:{id:'q'+uid,from:{id:chat},data,message:{chat:{id:chat},message_id:m?m.mid:0}}});}
const ctx={Date:FD,console,JSON,Math,String,Number,Object,Array,
 SpreadsheetApp:{getActiveSpreadsheet:()=>active,openById:id=>id==='data-id'?data:crm},
 PropertiesService:{getScriptProperties:()=>({getProperty:k=>props[k]===undefined?null:props[k],setProperty:(k,v)=>props[k]=String(v),deleteProperty:k=>{delete props[k]}})},
 LockService:{getScriptLock:()=>({tryLock:()=>true,releaseLock(){}})},
 ScriptApp:{getScriptId:()=>'script-id',WeekDay:{MONDAY:'MONDAY'},getProjectTriggers:()=>[{getHandlerFunction:()=>'chayMoiPhut'}],deleteTrigger(){},newTrigger:()=>{const c={timeBased:()=>c,everyMinutes:()=>c,atHour:()=>c,nearMinute:()=>c,everyDays:()=>c,onWeekDay:()=>c,inTimezone:()=>c,create:()=>c};return c}},
 UrlFetchApp:{fetch(u,o){const m=u.split('/').pop(),p=JSON.parse(o.payload||'{}');let res={ok:true,result:true};
  if(m==='getUpdates'){const off=p.offset||0;res={ok:true,result:upd.filter(x=>x.update_id>=off)};}
  else if(m==='sendMessage'){mid++;sent.push(Object.assign({mid},p));res={ok:true,result:{message_id:mid}};}
  else if(m==='editMessageText'){edits.push(p);}
  else if(m==='getWebhookInfo'){res={ok:true,result:{url:'',pending_update_count:0}};}
  else if(m==='getMe'){res={ok:true,result:{id:BOTID,username:'chia_khach_test_bot'}};}
  return{getContentText:()=>JSON.stringify(res)};}}};
vm.createContext(ctx);vm.runInContext(code,ctx);
let fails=0;const ok=(c,m)=>{console.log((c?'  ✅ ':'  ❌ ')+m);if(!c)fails++};
const run=()=>vm.runInContext('chayMoiPhut()',ctx);
const adv=min=>{NOW+=min*60000;};
const advW=min=>{let w=0;while(w<min){NOW+=60000;const h=(new RD(NOW+7*3600000)).getUTCHours();if(h>=7&&h<21)w++;}}; // tua theo phút làm việc
const K=id=>vm.runInContext(`timKhach_('${id}')`,ctx);
const to=chat=>sent.filter(s=>String(s.chat_id)===String(chat));
const lastTo=chat=>to(chat).pop()||{text:''};
msg(900,'chào','QuanLy'); vm.runInContext('caiDat()',ctx);
['An','Bình','Cường','Dũng'].forEach((n,i)=>msg(i+1,'/dangky '+n,n)); run(); [1,2,3,4].forEach(i=>click(900,'dy:'+i)); run();
const setCH=(k,v)=>vm.runInContext("(function(){var sh=tab_('CauHinh');var v=sh.getRange(2,1,sh.getLastRow()-1,1).getValues();for(var i=0;i<v.length;i++)if(v[i][0]==='"+k+"')sh.getRange(i+2,2).setValue("+JSON.stringify(v)+");})()",ctx);
setCH('DOT_BAT',1);
const vn=(d,h,m)=>Date.UTC(2026,10,d,h-7,m||0);   // tháng 11 (d>30 tự sang 12)
const dt=active.insertSheet('DotChia'); dt.appendRow(vm.runInContext('T_DOT',ctx));
const row=(id,slot,sale,cam)=>{const o={id,slot:new FD(slot),sale,du_an:'Sun Saphia Residence',ten:'Khách '+id,sdt:"'0905"+id.slice(1).padStart(6,'0'),uu_tien:'Nóng',nhu_cau:'Mua đầu tư',tinh_trang:'sale trước: có quan tâm',goi_y:'gửi giá',cam:cam||''};dt.appendRow(vm.runInContext('T_DOT',ctx).map(h=>o[h]===undefined?'':o[h]));};
row('D1',vn(30,14,30),'An','Bình'); row('D2',vn(30,14,30),'An',''); row('D3',vn(31,9,30),'Bình',''); row('D4',vn(35,9,30),'Cường',''); row('D5',vn(35,9,30),'Dũng','');
const D=id=>vm.runInContext("rows_('DotChia',T_DOT).filter(function(r){return r.id==='"+id+"'})[0]",ctx);
NOW=vn(30,14,0); run(); ok(!D('D1').giao_luc,'chưa tới buổi: chưa gửi');
NOW=vn(30,15,10); run(); ok(D('D1').giao_luc&&D('D2').giao_luc&&!D('D3').giao_luc,'tới buổi chiều: gửi 2 data cho An, data sáng mai chưa gửi');
ok(to(1).filter(x=>/DATA CHIA LẠI/.test(x.text)).length===2&&!/0905000001/.test(to(1).pop().text),'An nhận 2 tin, số đang ẩn');
click(1,'dn:D2'); run(); ok(D('D2').nhan_luc,'bấm Nhận');
ok(edits.some(e=>/0905000002/.test(e.text)),'nhận xong hiện số');
click(1,'db:D2:0'); run(); ok(D('D2').ket_qua==='Giữ đến 17h 06/12','báo Có quan tâm → giữ');
msg(1,'Khách cần 1PN, tài chính 2 tỷ'); run(); ok(/2 tỷ/.test(D('D2').ghi_chu),'lưu ghi chú báo cáo');
NOW=vn(31,9,31); run(); ok(D('D3').giao_luc,'sáng hôm sau gửi data D3'); NOW=vn(31,10,0); click(2,'dn:D3'); run();
NOW=vn(31,15,11); run(); const d1=D('D1'); ok(d1.sale!=='An'&&d1.sale!=='Bình'&&!d1.giao_luc,'D1 quá 24h chưa nhận → thu hồi, chia bạn khác (không An, không Bình người chăm trước)');
ok(/thu hồi từ An/.test(d1.lich_su)&&/An/.test(d1.cam),'ghi lịch sử, thêm An vào danh sách không giao lại');
NOW=vn(32,9,31); run(); ok(D('D1').giao_luc&&['Cường','Dũng'].includes(D('D1').sale),'buổi kế tiếp 9h30: gửi D1 cho '+D('D1').sale);
NOW=vn(33,9,40); run(); ok(/48h/.test(D('D3').ket_qua),'D3 nhận nhưng 48h chưa báo cáo → thu hồi, báo quản lý');
ok(to(900).some(x=>/quá 48h/.test(x.text)),'báo quản lý');
NOW=vn(33,17,0); run(); ok(to(900).some(x=>/Đợt chia lại data/.test(x.text)),'17h gửi bảng đếm cho quản lý');
click(3,'db:D2:0'); run(); ok(D('D2').sale==='An','người khác không bấm được data của An');
console.log(fails?'TỔNG LỖI: '+fails:'TỔNG LỖI: 0');
