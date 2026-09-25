/* newsService — abstraction over JSON/localStorage, ready for Laravel REST API.
   Production: GET /api/news?search=&category=&year=&page= ; GET /api/news/{id}
   Fields: id, title, image, category, description(summary), content, author, publishedAt, status(published|draft) */
(function(){
  const { LS_KEYS, fetchJSON, localGet, localSet, uid } = window.StorageLayer;
  const SEED_URLS = ['data/news.json','../data/news.json','../../data/news.json'];
  async function seedIfNeeded(){
    if(localGet(LS_KEYS.seeded, false) && localGet(LS_KEYS.news, null)) return;
    let seed = [];
    for(const u of SEED_URLS){ seed = await fetchJSON(u, null); if(seed) break; }
    if(!seed) seed = [];
    seed = seed.map(n=>({ author:'Admin SMKN 1 Bantul', status:'published', ...n }));
    localSet(LS_KEYS.news, seed);
    localSet(LS_KEYS.seeded, true);
  }
  async function getAll(){
    await seedIfNeeded();
    const items = localGet(LS_KEYS.news, []);
    return [...items].sort((a,b)=> new Date(b.publishedAt)-new Date(a.publishedAt));
  }
  async function getById(id){ const all = await getAll(); return all.find(n=>n.id===id)||null; }
  async function create(data){
    const all = localGet(LS_KEYS.news, []);
    const item = { id: uid('b'), ...data };
    all.push(item); localSet(LS_KEYS.news, all); return item;
  }
  async function update(id, data){
    const all = localGet(LS_KEYS.news, []);
    const i = all.findIndex(n=>n.id===id);
    if(i<0) throw new Error('Berita tidak ditemukan');
    all[i] = {...all[i], ...data, id}; localSet(LS_KEYS.news, all); return all[i];
  }
  async function remove(id){
    const all = localGet(LS_KEYS.news, []);
    localSet(LS_KEYS.news, all.filter(n=>n.id!==id));
  }
  async function count(){ const a = await getAll(); return a.length; }
  function yearOf(n){ try{ return new Date(n.publishedAt).getFullYear(); }catch(e){ return null; } }
  // Client-side query (mirrors future server ?search=&category=&year=). Public callers pass publishedOnly=true.
  function query(items, { search='', category='', year='', publishedOnly=false }={}){
    let list = [...items];
    if(publishedOnly) list = list.filter(n=>(n.status||'published')==='published');
    if(category) list = list.filter(n=>n.category===category);
    if(year) list = list.filter(n=>String(yearOf(n))===String(year));
    if(search){
      const q = search.toLowerCase();
      list = list.filter(n=>((n.title||'')+' '+(n.description||'')+' '+(n.category||'')).toLowerCase().includes(q));
    }
    return list.sort((a,b)=> new Date(b.publishedAt)-new Date(a.publishedAt));
  }
  window.newsService = { getAll, getById, create, update, remove, count, query, yearOf };
})();
