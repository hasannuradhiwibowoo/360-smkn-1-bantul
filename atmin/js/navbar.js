/* navbar interactions: sticky shadow, dropdown (hover+click+keyboard), hamburger */
(function(){
  function init(){
    const header = document.querySelector('.site-header');
    const onScroll = ()=> header && header.classList.toggle('scrolled', window.scrollY>8);
    window.addEventListener('scroll', onScroll, {passive:true}); onScroll();
    // Desktop dropdown toggle on click (also touch)
    document.querySelectorAll('.nav-item > .nav-link').forEach(btn=>{
      btn.addEventListener('click', (e)=>{
        const item = btn.parentElement;
        const wasOpen = item.classList.contains('open');
        document.querySelectorAll('.nav-item.open').forEach(o=>{o.classList.remove('open'); o.querySelector('.nav-link').setAttribute('aria-expanded','false');});
        if(!wasOpen){ item.classList.add('open'); btn.setAttribute('aria-expanded','true'); }
        else btn.setAttribute('aria-expanded','false');
      });
      btn.addEventListener('keydown', (e)=>{
        if(e.key==='ArrowDown'){ e.preventDefault(); const first=btn.parentElement.querySelector('.dropdown a'); if(first) first.focus(); }
        if(e.key==='Escape'){ btn.parentElement.classList.remove('open'); btn.focus(); }
      });
    });
    document.addEventListener('click', (e)=>{
      if(!e.target.closest('.nav-item')) document.querySelectorAll('.nav-item.open').forEach(o=>o.classList.remove('open'));
    });
    document.addEventListener('keydown', (e)=>{
      if(e.key==='Escape') document.querySelectorAll('.nav-item.open').forEach(o=>o.classList.remove('open'));
    });
    // Hamburger
    const ham = document.getElementById('hamburger');
    const menu = document.getElementById('mobileMenu');
    if(ham && menu){
      ham.addEventListener('click', ()=>{
        const open = menu.classList.toggle('open');
        ham.classList.toggle('open', open);
        ham.setAttribute('aria-expanded', open);
        ham.setAttribute('aria-label', open?'Tutup menu':'Buka menu');
      });
    }
    // Mobile accordion
    document.querySelectorAll('.m-link').forEach(btn=>{
      if(!btn.nextElementSibling || !btn.nextElementSibling.classList.contains('m-sub')) return;
      btn.addEventListener('click', ()=>{
        const sub = btn.nextElementSibling;
        const open = sub.classList.toggle('open');
        btn.setAttribute('aria-expanded', open);
        btn.querySelector('span').textContent = open?'−':'＋';
      });
    });
  }
  window.Navbar={init};
})();
