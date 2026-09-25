/* utils: relativeTime, formatDate, escape */
(function(){
  function relativeTime(iso){
    try{
      const d = new Date(iso); const now = new Date();
      const s = Math.floor((now - d)/1000);
      if(s < 60) return 'baru saja';
      const m = Math.floor(s/60); if(m < 60) return m+' menit yang lalu';
      const h = Math.floor(m/60); if(h < 24) return h+' jam yang lalu';
      const days = Math.floor(h/24); if(days < 30) return days+' hari yang lalu';
      const months = Math.floor(days/30); if(months < 12) return months+' bulan yang lalu';
      const y = Math.floor(months/12); return y+' tahun yang lalu';
    }catch(e){ return ''; }
  }
  function formatDate(iso){
    try{ return new Date(iso).toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'}); }
    catch(e){ return iso; }
  }
  function esc(s){ return String(s??'').replace(/[&<>"']/g, c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }
  function base(){
    if(window.SITE_BASE) return window.SITE_BASE;
    const p = location.pathname;
    if(p.endsWith('/admin/login.html')||p.endsWith('/admin/dashboard.html')||p.includes('/admin/')) return '../';
    if(p.includes('/pages/profile/')||p.includes('/pages/information/')||p.includes('/pages/programs/')||p.includes('/pages/other/')) return '../../';
    if(p.includes('/pages/')) return '../';
    return '';
  }
  function img(src){
    src = String(src||'');
    if(/^(https?:|data:|blob:|\/)/.test(src)) return src;
    return base() + src;
  }
  window.Utils = { relativeTime, formatDate, esc, base, img };
})();
