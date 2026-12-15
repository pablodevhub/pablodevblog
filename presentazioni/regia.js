'use strict';
const $=id=>document.getElementById(id);
let deck,seq=[],pos=0,output,screenFrame,black=false,size=26,noticeTimer;
const files=new Map();
const manualImages=new Map();
let loadId=0;
const imageName=/^[^/\\:\x00-\x1f]+\.(webp|png|jpe?g|avif|gif)$/i;
async function prepareImages(data){
  const names=new Set(data.slide.filter(s=>s.tipo==='immagine').map(s=>s.file));
  const found=new Map();
  await Promise.all([...names].map(async name=>{
    if(manualImages.has(name)||!imageName.test(name)) return;
    const img=new Image();
    img.src=new URL('images/'+encodeURIComponent(name),document.baseURI).href;
    try{
      await img.decode();
      found.set(name,img.src);
    }catch{
      // missing() segnala i file assenti o illeggibili dopo il caricamento.
    }
  }));
  return found;
}
const live=()=>output&&!output.closed&&screenFrame?.isConnected;
function notice(message){
  clearTimeout(noticeTimer);
  $('notice').textContent=message;
  $('notice').hidden=false;
  noticeTimer=setTimeout(()=>$('notice').hidden=true,5500);
}
function setBlack(flag){
  black=flag;
  $('black').setAttribute('aria-pressed',String(flag));
  $('black').textContent=flag?'Ripristina':'Oscura';
  $('preview').classList.toggle('dim',flag);
  if(live()) screenFrame.classList.toggle('dim',flag);
}
function paint(animate=false){
  if(!deck) return;
  const entry=seq[pos],{s,i,step}=entry,next=seq[pos+1];
  const count=Regia.steps(s);
  $('position').textContent='Slide '+(i+1)+' / '+deck.slide.length+(count>1?'   ·   Passo '+(step+1)+' / '+count:'');
  const crowded=Regia.render($('preview'),deck,entry,files,animate);
  if(live()) Regia.render(screenFrame,deck,entry,files,animate);
  if(crowded) notice('Troppo testo per questa slide. Accorcialo prima di registrare.');
  Regia.render($('next'),deck,next,files);
  $('nextLabel').textContent=next?(next.i===i?'Passo '+(next.step+1)+' · ':'')+next.s.titolo:'Fine della presentazione';
  $('back').disabled=pos===0;
  $('forward').disabled=!next;
  const notes=Array.isArray(s.parlato)?s.parlato[step]:s.parlato;
  $('speech').textContent=notes||'Nessuna nota per questa slide.';
  $('speech').scrollTop=0;
  const buttons=$('timeline').children;
  for(const b of buttons) b.removeAttribute('aria-current');
  buttons[i].setAttribute('aria-current','step');
  const box=buttons[i].getBoundingClientRect(),rail=$('timeline').getBoundingClientRect();
  if(box.left<rail.left||box.right>rail.right) $('timeline').scrollLeft+=box.left-rail.left;
}
function go(n){
  if(n<0||n>=seq.length||n===pos) return;
  const forward=n>pos;
  pos=n;
  paint(forward);
}
function jump(i){go(seq.findIndex(e=>e.i===i))}
function missing(){
  const names=[...new Set(deck.slide.filter(s=>s.tipo==='immagine'&&!files.has(s.file)).map(s=>s.file))];
  $('images').textContent=names.length?'Immagini mancanti ('+names.length+')':'Immagini';
  $('images').title=names.join(', ')||'Aggiungi immagini locali';
  return names;
}
function load(data){
  deck=data;seq=Regia.sequence(deck);pos=0;
  if(live()) output.document.title='Slide · '+deck.titolo;
  $('name').textContent=deck.titolo;
  $('start').hidden=true;
  for(const id of ['desk','images','edit','present']) $(id).hidden=false;
  $('timeline').replaceChildren();
  deck.slide.forEach((s,i)=>{
    const b=document.createElement('button'),label=document.createElement('span');
    label.textContent=String(i+1).padStart(2,'0')+'   ·   '+s.tipo;
    b.append(label,s.titolo);
    b.title=s.titolo;
    b.onclick=()=>jump(i);
    $('timeline').append(b);
  });
  setBlack(false);resetTimer();paint();
  const names=missing();
  if(names.length) notice('File assenti o illeggibili in images/. Usa il pulsante Immagini: '+names.join(', '));
}
function edit(raw,message=''){
  $('source').value=raw;
  $('error').textContent=message;
  if(!$('editor').open) $('editor').showModal();
  $('source').focus();
}
async function accept(raw){
  const id=++loadId;
  let data;
  try {data=Regia.parse(raw)} catch(e){edit(raw,e.message);return}
  const found=await prepareImages(data);
  if(id!==loadId) return;
  files.clear();
  for(const [name,url] of found) files.set(name,url);
  for(const [name,url] of manualImages) files.set(name,url);
  $('notice').hidden=true;
  $('editor').close();
  load(data);
}
async function ingest(list){
  try{
    const batch=Array.from(list);
    const json=batch.find(f=>/\.json$/i.test(f.name));
    for(const f of batch.filter(f=>imageName.test(f.name))){
      const url=URL.createObjectURL(f);
      const img=new Image();img.src=url;
      try{await img.decode()}catch{URL.revokeObjectURL(url);throw Error('Immagine non leggibile: '+f.name)}
      if(manualImages.has(f.name)) URL.revokeObjectURL(manualImages.get(f.name));
      manualImages.set(f.name,url);
      files.set(f.name,url);
    }
    if(json) await accept(await json.text());
    else if(deck){paint();notice(missing().length?'Mancano: '+missing().join(', '):'Immagini caricate.')}
    else notice('Apri o incolla una presentazione JSON.');
  }catch(e){notice(e.message)}
}
$('open').onclick=$('load').onclick=()=>$('file').click();
$('images').onclick=()=>$('media').click();
for(const id of ['file','media']) $(id).onchange=e=>{ingest(e.target.files);e.target.value=''};
window.ondragover=e=>{e.preventDefault();document.body.classList.add('drag')};
window.ondragleave=()=>document.body.classList.remove('drag');
window.ondrop=e=>{e.preventDefault();document.body.classList.remove('drag');ingest(e.dataTransfer.files)};
$('paste').onclick=()=>edit('');
$('edit').onclick=()=>edit(JSON.stringify(deck,null,2));
$('apply').onclick=()=>accept($('source').value);
$('save').onclick=()=>{
  try{
    const data=Regia.parse($('source').value);
    const a=document.createElement('a');
    a.href=URL.createObjectURL(new Blob([JSON.stringify(data,null,2)],{type:'application/json'}));
    a.download=data.titolo.replace(/[^a-z0-9àèéìòù]+/gi,'-').slice(0,80)+'.json';
    a.click();setTimeout(()=>URL.revokeObjectURL(a.href),2000);
    $('error').textContent='';
  }catch(e){$('error').textContent=e.message}
};
$('help').onclick=()=>$('guide').showModal();
async function fullscreen(el){
  const doc=el.ownerDocument;
  try{
    if(doc.fullscreenElement) await doc.exitFullscreen();
    else await el.requestFullscreen();
  }catch{notice('Fai doppio clic nella finestra delle slide oppure premi F11.')}
}
function key(e){
  if(!deck||e.altKey||e.ctrlKey||e.metaKey||document.querySelector('dialog[open]')) return;
  const key=e.key.toLowerCase();
  if(e.repeat && !key.startsWith('arrow')){
    if(key===' ') e.preventDefault();
    return;
  }
  switch(key){
    case ' ':case 'arrowright':case 'pagedown':
      if(e.shiftKey)jump(seq[pos].i+1);else go(pos+1);break;
    case 'arrowleft':case 'pageup':
      if(e.shiftKey)jump(seq[pos].i-1);else go(pos-1);break;
    case 'home':go(0);break;
    case 'end':go(seq.length-1);break;
    case 'b':setBlack(!black);break;
    case 'f':fullscreen(e.currentTarget===window?$('preview'):screenFrame);break;
    case 't':toggleTimer();break;
    default:return;
  }
  e.preventDefault();
}
window.addEventListener('keydown',key);
$('present').onclick=()=>{
  if(live()){output.focus();return}
  output=window.open('','_blank','popup,width=1120,height=630');
  if(!output){notice('Consenti le finestre popup per aprire il monitor delle slide.');return}
  const doc=output.document;
  doc.title='Slide · '+deck.titolo;
  doc.documentElement.lang='it';
  doc.body.className='output';
  doc.body.style.backgroundColor='#000';
  screenFrame=doc.createElement('div');
  screenFrame.className='frame';
  doc.body.append(screenFrame);
  const css=doc.createElement('link');
  css.rel='stylesheet';css.href=document.querySelector('link[rel=stylesheet]').href;
  css.onload=()=>{paint();setBlack(black)};
  doc.head.append(css);
  output.addEventListener('keydown',key);
  doc.ondblclick=()=>fullscreen(screenFrame);
  doc.oncontextmenu=e=>e.preventDefault();
  $('present').textContent='Mostra finestra';
  notice('Sposta la finestra Slide sul monitor di OBS. Doppio clic per lo schermo intero.');
};
window.addEventListener('pagehide',()=>{if(live())output.close()});
$('back').onclick=()=>go(pos-1);
$('forward').onclick=()=>go(pos+1);
$('black').onclick=()=>setBlack(!black);
$('full').onclick=()=>fullscreen($('preview'));
$('preview').ondblclick=$('full').onclick;
function font(delta){
  size=Math.min(56,Math.max(16,size+delta));$('speech').style.fontSize=size+'px';
}
$('minus').onclick=()=>font(-2);
$('plus').onclick=()=>font(2);
let start=null,elapsed=0;
function tick(){
  const seconds=Math.floor((elapsed+(start===null?0:performance.now()-start))/1000);
  $('clock').textContent=[Math.floor(seconds/60),seconds%60].map(n=>String(n).padStart(2,'0')).join(':');
  if(output?.closed){$('present').textContent='▶  Presenta';output=null}
}
function toggleTimer(){
  if(start===null){start=performance.now();$('run').textContent='Pausa'}
  else{elapsed+=performance.now()-start;start=null;$('run').textContent='Riprendi'}
  tick();
}
function resetTimer(){start=null;elapsed=0;$('run').textContent='Avvia timer';tick()}
$('run').onclick=toggleTimer;
$('reset').onclick=resetTimer;
setInterval(tick,250);
