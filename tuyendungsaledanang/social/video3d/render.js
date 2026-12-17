// Dùng: node render.js ep01 [fps] [stills: t1,t2,...]
const {chromium}=require('playwright');const fs=require('fs');const {execSync}=require('child_process');
(async()=>{const id=process.argv[2]||'ep01',fps=+(process.argv[3]||24),stills=process.argv[4];
 const b=await chromium.launch({args:['--use-gl=angle','--use-angle=swiftshader','--enable-unsafe-swiftshader']});
 const p=await b.newPage({viewport:{width:1080,height:1920}});
 p.on('pageerror',e=>console.log('ERR',e.message));p.on('console',m=>{if(m.type()==='error')console.log('CONSOLE',m.text())});
 await p.goto('file://'+__dirname+'/'+id+'.html');await p.waitForFunction('window.READY',null,{timeout:30000});
 const out=stills?'/tmp/claude-0/s/434608189735/scratchpad/v3still':'/tmp/claude-0/s/434608189735/scratchpad/frames-'+id;
 fs.rmSync(out,{recursive:true,force:true});fs.mkdirSync(out,{recursive:true});
 const ts=stills?stills.split(',').map(Number):[...Array(Math.round((await p.evaluate('DUR'))*fps)).keys()].map(i=>i/fps);
 for(let i=0;i<ts.length;i++){await p.evaluate(t=>render(t),ts[i]);await p.screenshot({path:`${out}/${String(i).padStart(5,'0')}.jpg`,type:'jpeg',quality:90});
  if(i%100==0)console.log(i,'/',ts.length);}
 await b.close();console.log('done',out);})();
