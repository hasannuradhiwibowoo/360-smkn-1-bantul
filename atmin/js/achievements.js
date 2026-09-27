(function(){
  function card(a){
    const b=Utils.base();
    return `<article class="ach-card reveal visible" tabindex="0" aria-label="${Utils.esc(a.competition)} - ${Utils.esc(a.studentName)}">
      <img src="${Utils.esc(a.image)}" alt="${Utils.esc(a.studentName)}" loading="lazy" onerror="this.src='${b}assets/images/placeholder-ach.svg'">
      <div class="ach-overlay"><div>
        <div class="ach-tags"><span>${Utils.esc(a.rank||'Juara')}</span><span class="alt">${Utils.esc(a.level||'')}</span><span class="alt">${Utils.esc(String(a.year||''))}</span></div>
        <h4>${Utils.esc(a.competition)}</h4>
        <p>👤 ${Utils.esc(a.studentName)} • ${Utils.esc(a.className||'')}</p>
        <p>🏫 ${Utils.esc(a.programKeahlian||'')} • 🏷 ${Utils.esc(a.jenisKejuaraan||'')}</p>
        <p>📅 ${Utils.formatDate(a.date)}</p>
      </div></div></article>`;
  }
  async function renderHome(){
    const w=document.getElementById('achHome'); if(!w) return;
    const allRaw=await achievementService.getAll();
    const all=allRaw.filter(a=>a.isPublished!==false).slice(0,3);
    w.innerHTML = all.length? all.map(card).join('') : '<p class="muted">[Data prestasi akan diisi melalui admin]</p>';
    if(window.Reveal) Reveal.init();
  }
  async function renderList(){
    const w=document.getElementById('achList'); if(!w) return;
    const allRaw=await achievementService.getAll();
    const all=allRaw.filter(a=>a.isPublished!==false);
    const s=document.getElementById('achSearch'), yF=document.getElementById('achYear'), pF=document.getElementById('achProgram'), lF=document.getElementById('achLevel'), tF=document.getElementById('achType');
    function opts(el, vals, label){ if(!el) return; el.innerHTML=`<option value="">${label}</option>`+vals.map(v=>`<option>${Utils.esc(v)}</option>`).join(''); }
    opts(yF, [...new Set(all.map(a=>String(a.year||new Date(a.date).getFullYear())) )].sort().reverse(), 'Semua tahun');
    opts(pF, [...new Set(all.map(a=>a.programKeahlian).filter(Boolean))].sort(), 'Semua program');
    opts(lF, [...new Set(all.map(a=>a.level).filter(Boolean))].sort(), 'Semua tingkat');
    opts(tF, [...new Set(all.map(a=>a.jenisKejuaraan).filter(Boolean))].sort(), 'Semua jenis');
    function render(){
      const list=achievementService.query(all, { search:s?.value||'', year:yF?.value||'', program:pF?.value||'', level:lF?.value||'', type:tF?.value||'' });
      w.innerHTML = list.length? `<div class="ach-grid">${list.map(card).join('')}</div>` : '<p class="muted">Tidak ditemukan prestasi yang sesuai.</p>';
      if(window.Reveal) Reveal.init();
    }
    [s,yF,pF,lF,tF].forEach(el=>el&&el.addEventListener('input',render));
    render();
  }
  document.addEventListener('DOMContentLoaded',()=>{renderHome();renderList();});
  window.AchUI={renderHome,renderList};
})();
