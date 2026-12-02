const {chromium}=require('playwright'); const fs=require('fs');
const urls=fs.readFileSync('urls.txt','utf8').trim().split('\n');
(async()=>{const b=await chromium.launch();
for(const u of urls){const p=await b.newPage({viewport:{width:390,height:800},userAgent:'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 Version/17.0 Mobile/15E148 Safari/604.1'});
const errs=[]; p.on('pageerror',e=>{if(!/Failed to fetch/.test(e.message))errs.push(e.message)});
await p.route('**/macros/s/**',r=>r.abort());
try{await p.goto(u+'?v='+Date.now(),{waitUntil:'networkidle',timeout:60000});}catch(e){console.log('LOADFAIL',u);continue}
await p.evaluate(()=>scrollTo(0,2500)); await p.waitForTimeout(400);
const r=await p.evaluate(()=>{const h=document.querySelector('header.nav');const imgs=[...document.images];
 return {ov:document.documentElement.scrollWidth-innerWidth, top:Math.round(h.getBoundingClientRect().top), bur:!!document.querySelector('.vt-burger')&&getComputedStyle(document.querySelector('.vt-burger')).display!=='none', chat:!!document.querySelector('#ttdc .c-btn'), brokenImg:imgs.filter(i=>i.complete&&i.naturalWidth===0).length}});
const ok=r.ov<=2&&r.top===0&&r.bur&&r.chat&&r.brokenImg===0&&!errs.length;
console.log(ok?'OK ':'!! ',u.replace('https://www.',''),JSON.stringify(r),errs.slice(0,2).join(' | '));
await p.close();}
await b.close()})();
