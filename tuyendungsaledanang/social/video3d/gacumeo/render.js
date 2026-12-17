// node render.js [fps] [stills t1,t2,..]  -> khung hình 1080x608
const {chromium}=require('playwright');const fs=require('fs');
(async()=>{const fps=+(process.argv[2]||24),stills=process.argv[3];
 const b=await chromium.launch({args:['--use-gl=angle','--use-angle=swiftshader','--enable-unsafe-swiftshader']});
 const p=await b.newPage({viewport:{width:1080,height:608}});p.on('pageerror',e=>console.log('ERR',e.message));
 await p.goto('file://'+__dirname+'/scene.html');await p.waitForFunction('window.READY',null,{timeout:30000});
 const out='/tmp/claude-0/s/434608189735/scratchpad/'+(stills?'gcm-still':'gcm-frames');
 fs.rmSync(out,{recursive:true,force:true});fs.mkdirSync(out,{recursive:true});
 const ts=stills?stills.split(',').map(Number):[...Array(Math.round((await p.evaluate('DUR'))*fps)).keys()].map(i=>i/fps);
 for(let i=0;i<ts.length;i++){await p.evaluate(t=>render(t),ts[i]);await p.screenshot({path:`${out}/${String(i).padStart(5,'0')}.jpg`,type:'jpeg',quality:90});if(i%200==0)console.log(i,'/',ts.length);}
 await b.close();console.log('done',out);})();
