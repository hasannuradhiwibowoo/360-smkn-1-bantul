/* siteService — sejarah, visi-misi, join-us. Prototype: JSON + localStorage.
   Production: GET /api/site, PUT /api/site | GET /api/vision, PUT /api/vision | GET /api/join-us */
(function(){
  const S = () => window.StorageLayer;
  const SEED = {
    site: ['data/site.json','../data/site.json','../../data/site.json'],
    vision: ['data/vision.json','../data/vision.json','../../data/vision.json'],
    joinUs: ['data/joinUs.json','../data/joinUs.json','../../data/joinUs.json']
  };
  async function load(key, urls){
    const { LS_KEYS, fetchJSON, localGet, localSet } = S();
    let v = localGet(LS_KEYS[key], null);
    if(v) return v;
    for(const u of urls){ v = await fetchJSON(u, null); if(v) break; }
    if(v){ localSet(LS_KEYS[key], v); return v; }
    return null;
  }
  async function getSite(){ return await load('site', SEED.site) || { paragraphs: [], timeline: [], highlights: [] }; }
  async function saveSite(data){ S().localSet(S().LS_KEYS.site, data); return data; }
  async function getVision(){ return await load('vision', SEED.vision) || { vision:'', pillars:[] }; }
  async function saveVision(data){ S().localSet(S().LS_KEYS.vision, data); return data; }
  async function getJoin(){ return await load('joinUs', SEED.joinUs) || { description:'', advantages:[] }; }
  async function saveJoin(data){ S().localSet(S().LS_KEYS.joinUs, data); return data; }
  window.siteService = { getSite, saveSite, getVision, saveVision, getJoin, saveJoin };
})();
