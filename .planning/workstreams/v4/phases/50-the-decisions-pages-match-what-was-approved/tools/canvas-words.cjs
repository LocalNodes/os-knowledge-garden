const { chromium } = require('playwright'); const fs=require('fs');
(async()=>{const b=await chromium.launch();const p=await b.newPage();
await p.route('**/*', r => r.request().url().startsWith('file:') ? r.continue() : r.abort());
await p.goto(require('url').pathToFileURL(require('path').resolve(process.argv[2],'index.html')).href);
const screens=await p.evaluate(()=>window.__screens()); const words=await p.evaluate(()=>window.__words());
const out={source:'house-decisions-canvas-1126/index.html (window.__words); regenerate with the phase README command, never by hand',screens:{}};
for(const s of screens){const seen=new Set();out.screens[s.id]={n:s.n,title:s.title,was:s.was,notYetApproved:!!s.draft,pin:[],held:[],removed:[]};
 for(const w of words.filter(w=>w.s===s.id)){const k=w.st+'|'+w.t+'|'+(w.was||'');if(seen.has(k))continue;seen.add(k);
  if((w.st==='approved 11-12'||w.st==='changed')&&!s.draft)out.screens[s.id].pin.push(w.r?{t:w.t,by:w.r}:{t:w.t});
  else if(w.st==='draft'||s.draft)out.screens[s.id].held.push({t:w.t,was:w.was||'(screen not yet approved)'});
  else out.screens[s.id].removed.push({was:w.was,by:w.r});}}
fs.writeFileSync(process.argv[3],JSON.stringify(out,null,1));await b.close();})();
