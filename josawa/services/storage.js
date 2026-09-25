/* Storage abstraction: localStorage today, Laravel REST API + MySQL tomorrow.
   All services use this layer so migration only changes the fetch* functions.
   Future Laravel endpoints:
     GET /api/news, /api/achievements, /api/study-programs, /api/teachers,
     /api/facilities, /api/partners, /api/extracurriculars, /api/organizations,
     /api/downloads, /api/spmb, /api/site, /api/vision
   with query params ?search=&year=&level=&category=&program=&page=
   Public pages must only fetch published items; admin fetches all. */
(function(){
  const LS_KEYS = { news:'skanegara_news_v1', achievements:'skanegara_ach_v1', partners:'skanegara_partners_v2', seeded:'skanegara_seeded_v1',
    site:'skanegara_site_v1', vision:'skanegara_vision_v1', org:'skanegara_org_v1',
    facilities:'skanegara_facilities_v1', tefa:'skanegara_tefa_v1', programs:'skanegara_programs_v1',
    teachers:'skanegara_teachers_v1', extras:'skanegara_extras_v1', studentOrgs:'skanegara_orgs_v1',
    downloads:'skanegara_downloads_v1', spmb:'skanegara_spmb_v1', joinUs:'skanegara_join_v1' };
  async function fetchJSON(path, fallback){
    try{
      const r = await fetch(path, {cache:'no-store'});
      if(!r.ok) throw new Error('http '+r.status);
      return await r.json();
    }catch(e){ return fallback; }
  }
  function localGet(key, fallback){
    try{ const v = localStorage.getItem(key); return v ? JSON.parse(v) : fallback; }
    catch(e){ return fallback; }
  }
  function localSet(key, val){ try{ localStorage.setItem(key, JSON.stringify(val)); }catch(e){} }
  function uid(prefix){ return (prefix||'id')+'_'+Date.now().toString(36)+Math.random().toString(36).slice(2,7); }
  window.StorageLayer = { LS_KEYS, fetchJSON, localGet, localSet, uid };
})();
