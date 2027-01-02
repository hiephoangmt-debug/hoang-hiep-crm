// node render.js tap15 [stills t1,t2,..]  -> khung hình 1080x1920
const {chromium}=require('playwright');const fs=require('fs');
(async()=>{const tap=process.argv[2],stills=process.argv[3];const TL=JSON.parse(fs.readFileSync(`${__dirname}/${tap}/timeline.json`,'utf8'));
 const b=await chromium.launch();const p=await b.newPage({viewport:{width:1080,height:1920}});p.on('pageerror',e=>console.log('ERR',e.message));
 await p.goto('file://'+__dirname+'/scene.html');await p.waitForFunction('window.READY',null,{timeout:30000});await p.evaluate(tl=>init(tl),TL);
 const out='/tmp/claude-0/s/434608189735/scratchpad/ht-'+tap+(stills?'-still':'');fs.rmSync(out,{recursive:true,force:true});fs.mkdirSync(out,{recursive:true});
 const ts=stills?stills.split(',').map(Number):[...Array(Math.round(TL.len*TL.fps)).keys()].map(i=>i/TL.fps);
 for(let i=0;i<ts.length;i++){await p.evaluate(t=>render(t),ts[i]);await p.screenshot({path:`${out}/${String(i).padStart(5,'0')}.jpg`,type:'jpeg',quality:88});if(i%300==0)console.log(i,'/',ts.length);}
 await b.close();console.log('done',out);})();
