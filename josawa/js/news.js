/* news render for homepage + list + detail */
(function(){
  function cardMain(n){
    const b = Utils.base();
    return `<a class="news-main reveal" href="${b}pages/information/detail-berita.html?id=${n.id}" aria-label="${Utils.esc(n.title)}">
      <img src="${Utils.esc(n.image)}" alt="${Utils.esc(n.title)}" loading="lazy" onerror="this.src='${b}assets/images/placeholder-news.svg'">
      <div class="news-main-body"><span class="badge gold">${Utils.esc(n.category||'Berita')}</span>
      <h3>${Utils.esc(n.title)}</h3>
      <div class="meta"><span>📅 ${Utils.formatDate(n.publishedAt)}</span><span>•</span><span>${Utils.relativeTime(n.publishedAt)}</span></div>
      <p>${Utils.esc(n.description||'')}</p></div></a>`;
  }
  function cardSide(n){
    const b = Utils.base();
    return `<a class="news-item reveal" href="${b}pages/information/detail-berita.html?id=${n.id}">
      <img src="${Utils.esc(n.image)}" alt="${Utils.esc(n.title)}" loading="lazy" onerror="this.src='${b}assets/images/placeholder-news.svg'">
      <div><span class="badge">${Utils.esc(n.category||'Berita')}</span><h4>${Utils.esc(n.title)}</h4>
      <div class="meta"><span>${Utils.formatDate(n.publishedAt)}</span><span>•</span><span>${Utils.relativeTime(n.publishedAt)}</span></div></div></a>`;
  }
  async function renderHome(){
    const wrap = document.getElementById('newsHome');
    if(!wrap) return;
    const allRaw = await newsService.getAll();
    const all = newsService.query(allRaw, { publishedOnly:true });
    if(!all.length){ wrap.innerHTML='<p class="muted">Belum ada berita.</p>'; return; }
    const [first, ...rest] = all;
    const side = rest.slice(0,3);
    wrap.innerHTML = `<div class="news-layout"><div>${cardMain(first)}</div><div class="news-side">${side.map(cardSide).join('')}</div></div>`;
    if(window.Reveal) Reveal.init();
  }
  async function renderList(){
    const wrap = document.getElementById('newsList');
    if(!wrap) return;
    const q = new URLSearchParams(location.search).get('q')||'';
    const cat = document.getElementById('newsFilter');
    const yearSel = document.getElementById('newsYear');
    const pager = document.getElementById('newsPager');
    const PER_PAGE = 9;
    let page = 1;
    const allRaw = await newsService.getAll();
    const base = newsService.query(allRaw, { publishedOnly:true, search:q });
    const cats=[...new Set(allRaw.map(n=>n.category).filter(Boolean))];
    const years=[...new Set(allRaw.map(n=>newsService.yearOf(n)).filter(Boolean))].sort((a,b)=>b-a);
    if(cat) cat.innerHTML='<option value="">Semua kategori</option>'+cats.map(c=>`<option>${Utils.esc(c)}</option>`).join('');
    if(yearSel) yearSel.innerHTML='<option value="">Semua tahun</option>'+years.map(y=>`<option>${y}</option>`).join('');
    const render = ()=>{
      const list = newsService.query(allRaw, { publishedOnly:true, search:(document.getElementById('newsSearch')?.value||''), category:cat?.value||'', year:yearSel?.value||'' });
      if(!list.length){ wrap.innerHTML='<p class="muted" style="grid-column:1/-1">Tidak ada berita yang cocok.</p>'; if(pager) pager.innerHTML=''; return; }
      const pages = Math.max(1, Math.ceil(list.length/PER_PAGE));
      page = Math.min(Math.max(1,page), pages);
      const slice = list.slice((page-1)*PER_PAGE, page*PER_PAGE);
      wrap.innerHTML = slice.map(n=>`
        <a class="program-card reveal visible" href="detail-berita.html?id=${n.id}">
          <img src="${Utils.esc(n.image)}" alt="${Utils.esc(n.title)}" loading="lazy" onerror="this.src='../../assets/images/placeholder-news.svg'">
          <div class="pad"><span class="badge gold">${Utils.esc(n.category||'')}</span>
          <h3 style="font-size:17px;margin:8px 0">${Utils.esc(n.title)}</h3>
          <p class="muted" style="font-size:14px">${Utils.esc((n.description||'').slice(0,120))}...</p>
          <div class="meta" style="color:var(--muted)"><span>✍ ${Utils.esc(n.author||'Admin')}</span><span>•</span><span>${Utils.formatDate(n.publishedAt)}</span><span>•</span><span>${Utils.relativeTime(n.publishedAt)}</span></div></div>
        </a>`).join('');
      if(pager){
        pager.innerHTML = pages>1 ? `<div style="display:flex;gap:8px;justify-content:center;margin-top:20px;grid-column:1/-1"><button class="btn btn-outline btn-sm" ${page<=1?'disabled':''} data-pg="${page-1}">← Sebelumnya</button><span class="muted" style="align-self:center">Hal ${page} / ${pages}</span><button class="btn btn-outline btn-sm" ${page>=pages?'disabled':''} data-pg="${page+1}">Berikutnya →</button></div>` : '';
        pager.querySelectorAll('[data-pg]').forEach(b=>b.onclick=()=>{ page=parseInt(b.dataset.pg,10); render(); wrap.scrollIntoView({behavior:'smooth',block:'start'}); });
      }
    };
    render();
    if(cat) cat.addEventListener('change',()=>{ page=1; render(); });
    if(yearSel) yearSel.addEventListener('change',()=>{ page=1; render(); });
    const search=document.getElementById('newsSearch');
    if(search){ search.value=q; search.addEventListener('input',()=>{ page=1; render(); }); }
  }
  async function renderDetail(){
    const wrap=document.getElementById('newsDetail');
    if(!wrap) return;
    const id=new URLSearchParams(location.search).get('id');
    const n=await newsService.getById(id);
    if(!n || (n.status||'published')!=='published'){wrap.innerHTML='<div class="alert error">Berita tidak ditemukan. <a href="informasi.html">Kembali</a></div>';return;}
    document.title=n.title+' | SMK Negeri 1 Bantul';
    wrap.innerHTML=`<img class="cover" src="${Utils.esc(n.image)}" alt="${Utils.esc(n.title)}" onerror="this.src='../../assets/images/placeholder-news.svg'">
      <div class="detail-body"><span class="badge gold">${Utils.esc(n.category||'')}</span>
      <h1 style="margin:10px 0">${Utils.esc(n.title)}</h1>
      <div class="meta" style="color:var(--muted);margin-bottom:16px"><span>✍ ${Utils.esc(n.author||'Admin')}</span><span>•</span><span>📅 ${Utils.formatDate(n.publishedAt)}</span><span>•</span><span>${Utils.relativeTime(n.publishedAt)}</span></div>
      <p style="font-size:17px;color:#334155">${Utils.esc(n.description||'')}</p>
      <div class="prose">${Utils.esc(n.content||'').split('\n').map(p=>`<p>${p}</p>`).join('')}</div></div>`;
    const rel=document.getElementById('newsRelated');
    if(rel){ const allRaw=await newsService.getAll(); const all=newsService.query(allRaw,{publishedOnly:true}).filter(x=>x.id!==n.id).slice(0,3);
      rel.innerHTML=all.map(x=>`<a class="news-item" href="detail-berita.html?id=${x.id}"><img src="${Utils.esc(x.image)}" alt="" loading="lazy"><div><h4>${Utils.esc(x.title)}</h4><div class="meta"><span>${Utils.relativeTime(x.publishedAt)}</span></div></div></a>`).join(''); }
  }
  document.addEventListener('DOMContentLoaded',()=>{ renderHome(); renderList(); renderDetail(); });
  window.NewsUI={renderHome,renderList,renderDetail};
})();
