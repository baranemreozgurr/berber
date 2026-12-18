document.querySelectorAll('.nav-toggle').forEach(b=>b.onclick=()=>document.body.classList.toggle('nav-open'));
document.querySelectorAll('[data-confirm]').forEach(f=>f.addEventListener('submit',e=>{if(!confirm(f.dataset.confirm))e.preventDefault();}));
const f=document.querySelector('[data-slots]');
if(f){
  const q=n=>f.querySelector('[name='+n+']'),svc=q('service_id'),stf=q('staff_id'),dt=q('appt_date'),hid=q('appt_time'),hs=q('slot_staff'),box=f.querySelector('.slots');
  async function load(){
    hid.value='';if(hs)hs.value='';box.innerHTML='';
    if(!svc.value||!dt.value||!stf.value&&stf.type==='hidden'){box.innerHTML='<span class="muted">Önce hizmet ve tarih seçin.</span>';return;}
    box.innerHTML='<span class="muted">Müsait saatler getiriliyor…</span>';
    try{
      const r=await fetch(f.dataset.api+'?service_id='+svc.value+'&staff_id='+(stf.value||0)+'&date='+dt.value+'&exclude='+(f.dataset.exclude||0));
      const j=await r.json();box.innerHTML='';
      if(!j.slots.length){box.innerHTML='<span class="muted">Bu tarihte müsait saat bulunmuyor. Lütfen başka bir gün deneyin.</span>';return;}
      j.slots.forEach(s=>{const b=document.createElement('button');b.type='button';b.className='slot';b.textContent=s.time;
        b.onclick=()=>{box.querySelectorAll('.slot').forEach(x=>x.classList.remove('on'));b.classList.add('on');hid.value=s.time;if(hs)hs.value=s.staff;};box.appendChild(b);});
    }catch(e){box.innerHTML='<span class="muted">Saatler alınamadı, lütfen tekrar deneyin.</span>';}
  }
  [svc,stf,dt].forEach(el=>el&&el.addEventListener('change',load));load();
  f.addEventListener('submit',e=>{if(!hid.value){e.preventDefault();alert('Lütfen bir saat seçin.');}});
}
