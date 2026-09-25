(function(){
  /* achievementService — fields: studentName, className, programKeahlian, competition,
     jenisKejuaraan, rank(juara), level(tingkat), year, date, image, description.
     Production: GET /api/achievements?search=&year=&program=&level=&type= */
  const { LS_KEYS, fetchJSON, localGet, localSet, uid } = window.StorageLayer;
  const SEED_URLS = ['data/achievements.json','../data/achievements.json','../../data/achievements.json'];
  async function seedIfNeeded(){
    if(localGet(LS_KEYS.achievements, null)) return;
    let seed = null;
    for(const u of SEED_URLS){ seed = await fetchJSON(u, null); if(seed) break; }
    if(seed){
      seed = seed.map(a=>({ programKeahlian:a.programKeahlian||'', jenisKejuaraan:a.jenisKejuaraan||'Lomba', year:a.year||new Date(a.date).getFullYear(), description:a.description||'', isPublished:a.isPublished!==false, ...a }));
      localSet(LS_KEYS.achievements, seed);
    }
  }
  async function getAll(){
    await seedIfNeeded();
    const items = localGet(LS_KEYS.achievements, []);
    return [...items].sort((a,b)=> new Date(b.date)-new Date(a.date));
  }
  async function getById(id){ const all = await getAll(); return all.find(a=>a.id===id)||null; }
  async function create(data){ const all = localGet(LS_KEYS.achievements, []); const it={id:uid('a'),...data}; all.push(it); localSet(LS_KEYS.achievements, all); return it; }
  async function update(id,data){ const all=localGet(LS_KEYS.achievements,[]); const i=all.findIndex(a=>a.id===id); if(i<0) throw new Error('Prestasi tidak ditemukan'); all[i]={...all[i],...data,id}; localSet(LS_KEYS.achievements,all); return all[i]; }
  async function remove(id){ const all=localGet(LS_KEYS.achievements,[]); localSet(LS_KEYS.achievements, all.filter(a=>a.id!==id)); }
  async function count(){ const a=await getAll(); return a.length; }
  // Mirrors GET /api/achievements?search=Ahmad&year=2026&level=Nasional&program=RPL&type=
  function query(items, { search='', year='', program='', level='', type='' }={}){
    let list=[...items];
    if(search){
      const q=search.toLowerCase();
      list=list.filter(a=>((a.studentName||'')+' '+(a.competition||'')+' '+(a.programKeahlian||'')+' '+(a.year||'')).toLowerCase().includes(q));
    }
    if(year) list=list.filter(a=>String(a.year||new Date(a.date).getFullYear())===String(year));
    if(program) list=list.filter(a=>(a.programKeahlian||'')===program);
    if(level) list=list.filter(a=>(a.level||'')===level);
    if(type) list=list.filter(a=>(a.jenisKejuaraan||'')===type);
    return list.sort((a,b)=> new Date(b.date)-new Date(a.date));
  }
  window.achievementService = { getAll, getById, create, update, remove, count, query };
})();
