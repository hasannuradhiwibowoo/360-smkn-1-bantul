(function(){
  async function renderHome(){
    const w=document.getElementById('partnerGrid'); if(!w) return;
    const all=await partnerService.getPublic();
    const b=Utils.base();
    w.innerHTML = all.map(p=>`<div class="partner-card reveal" title="${Utils.esc(p.name)}"><img src="${Utils.esc(Utils.img(p.image))}" alt="${Utils.esc(p.name)}" loading="lazy" onerror="this.src='${b}assets/images/placeholder-partner.svg'"></div>`).join('');
    if(window.Reveal) Reveal.init();
  }
  document.addEventListener('DOMContentLoaded', renderHome);
  window.PartnerUI={renderHome};
})();
