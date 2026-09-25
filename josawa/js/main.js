/* main.js — misc: year, video fallback, counters */
document.addEventListener('DOMContentLoaded',()=>{
  document.querySelectorAll('[data-year]').forEach(el=>el.textContent=new Date().getFullYear());
  const vid=document.getElementById('heroVideo');
  if(vid){
    vid.addEventListener('error',()=>{document.getElementById('heroMedia')?.classList.add('fallback');},{capture:true});
    // if video can't play within 4s, keep poster image
    setTimeout(()=>{ if(vid.readyState<2){ vid.style.display='none'; } }, 5000);
  }
});
