/* Generic collection service factory. Prototype: seed JSON + localStorage.
   Production: replace seed/getAll with fetch('/api/<resource>?search=&year=&...') (server-side filter + pagination). */
(function(){
  function make(key, urls, sortFn){
    async function seedIfNeeded(){
      const { LS_KEYS, fetchJSON, localGet, localSet } = window.StorageLayer;
      if(localGet(LS_KEYS[key], null)) return;
      let seed = null;
      for(const u of urls){ seed = await fetchJSON(u, null); if(seed) break; }
      if(seed !== null) localSet(LS_KEYS[key], seed);
    }
    async function getAll(){
      await seedIfNeeded();
      const items = window.StorageLayer.localGet(window.StorageLayer.LS_KEYS[key], []);
      const arr = Array.isArray(items) ? [...items] : [];
      return sortFn ? arr.sort(sortFn) : arr;
    }
    async function getById(id){ const all = await getAll(); return all.find(x=>x.id===id)||null; }
    async function create(data){
      const L = window.StorageLayer;
      const all = L.localGet(L.LS_KEYS[key], []);
      const it = { id: L.uid(key), ...data };
      all.push(it); L.localSet(L.LS_KEYS[key], all); return it;
    }
    async function update(id, data){
      const L = window.StorageLayer;
      const all = L.localGet(L.LS_KEYS[key], []);
      const i = all.findIndex(x=>x.id===id);
      if(i<0) throw new Error('Data tidak ditemukan');
      all[i] = { ...all[i], ...data, id }; L.localSet(L.LS_KEYS[key], all); return all[i];
    }
    async function remove(id){
      const L = window.StorageLayer;
      const all = L.localGet(L.LS_KEYS[key], []);
      L.localSet(L.LS_KEYS[key], all.filter(x=>x.id!==id));
    }
    async function replaceAll(items){
      window.StorageLayer.localSet(window.StorageLayer.LS_KEYS[key], items); return items;
    }
    return { getAll, getById, create, update, remove, replaceAll };
  }
  // Single source of truth — consumed by navbar, join-us, program pages, prestasi filter, tefa.
  // Production: GET /api/study-programs, GET /api/study-programs/{slug}
  const byName = (a,b)=> String(a.name||'').localeCompare(String(b.name||''));
  window.orgService = make('org', ['data/org.json','../data/org.json','../../data/org.json']);
  window.facilityService = make('facilities', ['data/facilities.json','../data/facilities.json','../../data/facilities.json'], byName);
  window.tefaService = make('tefa', ['data/teachingFactory.json','../data/teachingFactory.json','../../data/teachingFactory.json'], (a,b)=>(a.studyProgram||'').localeCompare(b.studyProgram||''));
  window.programService = make('programs', ['data/studyPrograms.json','../data/studyPrograms.json','../../data/studyPrograms.json'], byName);
  window.teacherService = make('teachers', ['data/teachers.json','../data/teachers.json','../../data/teachers.json'], byName);
  window.extraService = make('extras', ['data/extracurriculars.json','../data/extracurriculars.json','../../data/extracurriculars.json'], byName);
  window.studentOrgService = make('studentOrgs', ['data/organizations.json','../data/organizations.json','../../data/organizations.json'], byName);
  window.downloadService = make('downloads', ['data/downloads.json','../data/downloads.json','../../data/downloads.json'], (a,b)=> (b.year||0)-(a.year||0));
  window.spmbService = make('spmb', ['data/spmb.json','../data/spmb.json','../../data/spmb.json'], (a,b)=> (b.year||0)-(a.year||0));
  window.collectionFactory = { make };
})();
