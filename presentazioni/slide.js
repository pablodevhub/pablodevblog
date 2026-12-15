'use strict';
const Regia = (() => {
  const layouts = ['apertura','punti','confronto','percorso','numero','barre','immagine','chiusura'];
  function parse(raw) {
    const data = JSON.parse(raw.trim().replace(/^```(?:json)?\s*/i,'').replace(/```$/,''));
    function check(ok,msg) { if(!ok) throw Error(msg); }
    const text = x => typeof x === 'string' && x.trim().length > 0;
    check(text(data?.titolo) && Array.isArray(data.slide) && data.slide.length,'Servono un titolo e un elenco slide non vuoto.');
    data.slide.forEach((s,i) => {
      const need = (ok,key) => check(ok,'Slide '+(i+1)+' · '+key);
      need(layouts.includes(s?.tipo),'tipo non valido. Usa '+layouts.join(', '));
      need(text(s.titolo),'manca il titolo');
      for(const key of ['testo','etichetta','unita']) need(s[key] === undefined || typeof s[key]==='string',key+' deve essere testo');
      const list = (a,max) => Array.isArray(a) && a.length && a.length<=max && a.every(text);
      if(s.tipo==='punti'||s.tipo==='percorso') need(list(s.punti,s.tipo==='punti'?5:4),'servono da 1 a '+(s.tipo==='punti'?5:4)+' punti testuali');
      if(s.tipo==='confronto') for(const key of ['sinistra','destra']) need(text(s[key]?.titolo)&&list(s[key].punti,4),key+' richiede titolo e da 1 a 4 punti');
      if(s.tipo==='immagine') need(text(s.file),'manca il nome del file');
      if(s.tipo==='numero') need(text(s.valore)||Number.isFinite(s.valore),'manca il valore');
      if(s.tipo==='barre') need(Array.isArray(s.dati)&&s.dati.length&&s.dati.length<=5&&s.dati.every(d=>text(d?.nome)&&Number.isFinite(d.valore)&&d.valore>=0),'dati deve contenere da 1 a 5 coppie nome e valore numerico non negativo');
      if(s.progressivo!==undefined) need(typeof s.progressivo==='boolean','progressivo deve essere true o false');
      if(s.parlato!==undefined) need(typeof s.parlato==='string'||(list(s.parlato,5)&&s.parlato.length===steps(s)),'usa un parlato unico oppure '+steps(s)+' testi, uno per passo');
    });
    return data;
  }
  function steps(s) {
    if(!s.progressivo) return 1;
    switch(s.tipo){
      case 'punti': case 'percorso': return s.punti.length;
      case 'confronto': return 2;
      case 'barre': return s.dati.length;
      default:return 1;
    }
  }
  function sequence(data) {
    return data.slide.flatMap((s,i)=>Array.from({length:steps(s)},(_,step)=>({s,i,step})));
  }
  function render(frame,deck,entry,files,animate=false) {
    frame.replaceChildren();
    if(!entry) return;
    const {s,i,step}=entry;
    function add(parent,cls,value) {
      const el=frame.ownerDocument.createElement('div');
      el.className=cls;
      if(value!==undefined) el.textContent=value;
      parent.append(el);
      return el;
    }
    const slide=add(frame,'slide '+s.tipo);
    const top=add(slide,'cap');
    add(top,'section',s.etichetta||deck.titolo);
    add(top,'page',String(i+1).padStart(2,'0')+' / '+String(deck.slide.length).padStart(2,'0'));
    const body=add(slide,'body');
    const group=add(body,'group');
    const head=add(group,'headline',s.titolo);
    if(s.tipo==='numero') add(group,'big',s.valore);
    if(s.testo) add(group,'subtitle',s.testo);
    function reveal(el,j) {
      if(s.progressivo && j>step) el.classList.add('future');
      else if(animate && (!s.progressivo||j===step)) el.classList.add('enter');
    }
    switch(s.tipo){
      case 'apertura': case 'chiusura':
        add(group,'accent-line'); break;
      case 'punti': case 'percorso': {
        const list=add(group,'items');
        s.punti.forEach((v,j)=>{
          const item=add(list,'item');
          add(item,'number',String(j+1).padStart(2,'0'));
          add(item,'point',v);
          reveal(item,j);
        });
        break;
      }
      case 'confronto': {
        const columns=add(group,'columns');
        [s.sinistra,s.destra].forEach((col,j)=>{
          const panel=add(columns,'panel');
          add(panel,'coltitle',col.titolo);
          col.punti.forEach(v=>add(panel,'bullet',v));
          reveal(panel,j);
        });
        break;
      }
      case 'barre': {
        const max=Math.max(...s.dati.map(d=>d.valore))||1;
        s.dati.forEach((d,j)=>{
          const row=add(group,'barrow');
          add(row,'label',d.nome);
          add(add(row,'track'),'bar').style.width=(100*d.valore/max)+'%';
          add(row,'value',d.valore.toLocaleString('it-IT')+(s.unita?' '+s.unita:''));
          reveal(row,j);
        });
        break;
      }
      case 'immagine': {
        const url=files.get(s.file);
        if(url){
          const img=frame.ownerDocument.createElement('img');
          img.src=url; img.alt=s.titolo;
          body.append(img);
        } else add(body,'missing','Carica '+s.file);
        break;
      }
    }
    if(animate && step===0) head.classList.add('enter');
    // Keep the content within the recording area even with longer copy.
    for(let n=100;n>45 && (group.scrollHeight>body.clientHeight+1||group.scrollWidth>group.clientWidth+1);n-=5){
      group.style.fontSize=(n-5)+'%';
    }
    return group.scrollHeight>body.clientHeight+1 || group.scrollWidth>group.clientWidth+1;
  }
  return {parse,steps,sequence,render};
})();
if(typeof module!=='undefined') module.exports=Regia;
