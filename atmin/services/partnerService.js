(function(){
  const { LS_KEYS, fetchJSON, localGet, localSet, uid } = window.StorageLayer;
  const SEED_URLS = ['data/partners.json','../data/partners.json','../../data/partners.json'];
  const MAX_PUBLIC = 24;
  async function seedIfNeeded(){
    if(localGet(LS_KEYS.partners, null)) return;
    let seed=null;
    for(const u of SEED_URLS){ seed=await fetchJSON(u,null); if(seed) break; }
    if(seed) localSet(LS_KEYS.partners, seed);
  }
  async function getAll(){ await seedIfNeeded(); return localGet(LS_KEYS.partners, []); }
  async function getPublic(){ const all=await getAll(); return all.slice(0,MAX_PUBLIC); }
  async function create(data){ const all=localGet(LS_KEYS.partners,[]); const it={id:uid('p'),...data}; all.push(it); localSet(LS_KEYS.partners,all); return it; }
  async function update(id,data){ const all=localGet(LS_KEYS.partners,[]); const i=all.findIndex(p=>p.id===id); if(i<0) throw new Error('Partner tidak ditemukan'); all[i]={...all[i],...data,id}; localSet(LS_KEYS.partners,all); return all[i]; }
  async function remove(id){ const all=localGet(LS_KEYS.partners,[]); localSet(LS_KEYS.partners, all.filter(p=>p.id!==id)); }
  async function count(){ const a=await getAll(); return a.length; }
  window.partnerService = { getAll, getPublic, create, update, remove, count, MAX_PUBLIC };
})();
