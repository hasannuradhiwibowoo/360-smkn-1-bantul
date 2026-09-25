/* admin/crud.js — generic CRUD engine for admin pages (prototype localStorage, future Laravel REST).
   Each page sets: window.CRUD = { service:'facilityService', title:'Sarana', searchKeys:[...], fields:[...], columns:[...] }
   Field: { key, label, type:'text'|'textarea'|'select'|'image'|'date'|'datetime'|'number'|'checkbox'|'lines'|'slug', options:[], required, placeholder }
   Column: { header, render:(x)=>html } as string template with {{key}} supported in `html` field.
   Migration: replace window[service].getAll/create/update/remove with fetch('/api/...'). */
(function(){
  function esc(s){ return window.Utils ? Utils.esc(s) : String(s??''); }
  function fieldHtml(f, v){
    v = v ?? '';
    const req = f.required ? 'required' : '';
    const ph = f.placeholder ? `placeholder="${esc(f.placeholder)}"` : '';
    if(f.type==='textarea') return `<div class="form-group"><label>${esc(f.label)}${f.required?' *':''}</label><textarea id="cf_${f.key}" ${req} ${ph}>${esc(v)}</textarea>${f.hint?`<small class="muted">${esc(f.hint)}</small>`:''}</div>`;
    if(f.type==='lines') return `<div class="form-group"><label>${esc(f.label)}${f.required?' *':''}</label><textarea id="cf_${f.key}" ${ph} style="min-height:90px">${esc(Array.isArray(v)?v.join('\n'):v)}</textarea>${f.hint?`<small class="muted">${esc(f.hint)}</small>`:''}</div>`;
    if(f.type==='select') return `<div class="form-group"><label>${esc(f.label)}${f.required?' *':''}</label><select id="cf_${f.key}" ${req}>${(f.options||[]).map(o=>`<option ${String(o)===String(v)?'selected':''}>${esc(o)}</option>`).join('')}${f.allowCustom?`<option value="__custom">+ Lainnya…</option>`:''}</select></div>`;
    if(f.type==='image') return `<div class="form-group"><label>${esc(f.label)}</label><input id="cf_${f.key}" type="url" ${ph} value="${String(v).startsWith('data:')?'':esc(v)}"><img id="cf_${f.key}_prev" class="img-preview" style="display:${v?'block':'none'}" src="${String(v).startsWith('data:')?v:esc(v)}" alt=""><div style="margin-top:8px"><label style="font-weight:600;font-size:13px">Upload (tersimpan DataURL, gunakan Media Library bila sudah ada)</label><input id="cf_${f.key}_file" type="file" accept="image/*"></div></div>`;
    if(f.type==='date') return `<div class="form-group"><label>${esc(f.label)}${f.required?' *':''}</label><input id="cf_${f.key}" type="date" value="${esc(v?String(v).slice(0,10):'')}" ${req}></div>`;
    if(f.type==='datetime') return `<div class="form-group"><label>${esc(f.label)}${f.required?' *':''}</label><input id="cf_${f.key}" type="datetime-local" value="${esc(v?new Date(v).toISOString().slice(0,16):'')}" ${req}></div>`;
    if(f.type==='number') return `<div class="form-group"><label>${esc(f.label)}</label><input id="cf_${f.key}" type="number" value="${esc(v)}" ${ph}></div>`;
    if(f.type==='checkbox') return `<div class="form-group"><label><input id="cf_${f.key}" type="checkbox" ${v?'checked':''} style="min-height:0;width:auto"> ${esc(f.label)}</label></div>`;
    return `<div class="form-group"><label>${esc(f.label)}${f.required?' *':''}</label><input id="cf_${f.key}" type="text" value="${esc(v)}" ${req} ${ph}></div>`;
  }
  function readFields(cfg){
    const out = {};
    cfg.fields.forEach(f=>{
      const el = document.getElementById('cf_'+f.key);
      if(!el && f.type!=='image') return;
      if(f.type==='checkbox') out[f.key] = document.getElementById('cf_'+f.key).checked;
      else if(f.type==='lines') out[f.key] = el.value.split('\n').map(s=>s.trim()).filter(Boolean);
      else if(f.type==='number') out[f.key] = el.value===''? '': Number(el.value);
      else if(f.type==='date') out[f.key] = el.value ? new Date(el.value+'T00:00:00').toISOString() : '';
      else if(f.type==='datetime') out[f.key] = el.value ? new Date(el.value).toISOString() : new Date().toISOString();
      else if(f.type==='image'){
        const prev = document.getElementById('cf_'+f.key+'_prev');
        out[f.key] = (prev && prev.dataset.data) || el.value.trim();
      }
      else out[f.key] = el.value.trim();
    });
    return out;
  }
  function fillFields(cfg, item){
    cfg.fields.forEach(f=>{
      const el = document.getElementById('cf_'+f.key);
      if(!el) return;
      const v = item ? item[f.key] : (f.default ?? '');
      if(f.type==='checkbox') el.checked = !!v;
      else if(f.type==='lines') el.value = Array.isArray(v)?v.join('\n'):(v||'');
      else if(f.type==='date') el.value = v?String(v).slice(0,10):'';
      else if(f.type==='datetime') el.value = v?new Date(v).toISOString().slice(0,16):new Date().toISOString().slice(0,16);
      else if(f.type==='image'){
        const prev = document.getElementById('cf_'+f.key+'_prev');
        el.value = String(v||'').startsWith('data:')?'':(v||'');
        if(prev){ prev.dataset.data=''; if(v){ prev.src=v; prev.style.display='block'; } else { prev.src=''; prev.style.display='none'; } }
      }
      else el.value = v ?? '';
    });
  }
  function cell(col, x){
    if(typeof col.render === 'function') return col.render(x);
    let h = col.html || `{{${col.key}}}`;
    h = h.replace(/\{\{(\w+)\}\}/g, (_,k)=>esc(x[k]??''));
    return h;
  }
  async function boot(){
    const cfg = window.CRUD;
    if(!cfg) return;
    const svc = window[cfg.service];
    if(!svc){ console.error('service missing', cfg.service); return; }
    const modal = document.getElementById('modal');
    const form = document.getElementById('crudForm');
    form.innerHTML = '<input type="hidden" id="fId">' + cfg.fields.map(f=>fieldHtml(f,'')).join('') + '<div style="display:flex;gap:10px;justify-content:flex-end"><button type="button" class="btn btn-outline" id="cancelBtn">Batal</button><button class="btn btn-primary">Simpan</button></div>';
    document.getElementById('cancelBtn').onclick=()=>modal.classList.remove('open');
    modal.addEventListener('click',e=>{ if(e.target===modal) modal.classList.remove('open'); });
    cfg.fields.filter(f=>f.type==='image').forEach(f=>{
      const file = document.getElementById('cf_'+f.key+'_file');
      if(file) file.addEventListener('change',e=>{
        const fl=e.target.files[0]; if(!fl) return;
        const r=new FileReader();
        r.onload=()=>{ const p=document.getElementById('cf_'+f.key+'_prev'); p.src=r.result; p.style.display='block'; p.dataset.data=r.result; };
        r.readAsDataURL(fl);
      });
    });
    if(cfg.onReady) cfg.onReady();
    let cache=[];
    async function reload(){
      cache = await svc.getAll();
      const q=(document.getElementById('q').value||'').toLowerCase();
      const keys = cfg.searchKeys || Object.keys(cache[0]||{});
      const list = cache.filter(x=>!q || keys.some(k=>String(x[k]??'').toLowerCase().includes(q)));
      document.getElementById('tbl').innerHTML = '<tr>'+cfg.columns.map(c=>`<th>${esc(c.header)}</th>`).join('')+'<th>Aksi</th></tr>'
        + (list.map(x=>'<tr>'+cfg.columns.map(c=>`<td>${cell(c,x)}</td>`).join('')+`<td style="white-space:nowrap"><button class="btn btn-outline btn-sm" data-edit="${esc(x.id)}">Edit</button> <button class="btn btn-outline btn-sm" data-del="${esc(x.id)}">Hapus</button></td></tr>`).join('') || `<tr><td colspan="${cfg.columns.length+1}" class="muted">Belum ada data.</td></tr>`);
    }
    window.CRUD_reload = reload;
    document.getElementById('addBtn').onclick=()=>{ document.getElementById('mTitle').textContent='Tambah '+cfg.title; document.getElementById('fId').value=''; fillFields(cfg,null); if(cfg.onOpen)cfg.onOpen(null); modal.classList.add('open'); };
    document.getElementById('q').addEventListener('input',reload);
    form.addEventListener('submit', async e=>{
      e.preventDefault();
      const data = readFields(cfg);
      if(cfg.beforeSave) Object.assign(data, cfg.beforeSave(data));
      const id=document.getElementById('fId').value;
      if(id) await svc.update(id,data); else await svc.create(data);
      modal.classList.remove('open'); await reload();
      alert(cfg.title+' tersimpan dan langsung tampil di website publik.');
    });
    document.getElementById('tbl').addEventListener('click', async e=>{
      const ed=e.target.dataset.edit, del=e.target.dataset.del;
      if(ed){ const it=cache.find(x=>String(x.id)===String(ed)); document.getElementById('mTitle').textContent='Edit '+cfg.title; document.getElementById('fId').value=it.id; fillFields(cfg,it); if(cfg.onOpen)cfg.onOpen(it); modal.classList.add('open'); }
      if(del&&confirm('Hapus data ini?')){ await svc.remove(del); await reload(); }
    });
    await reload();
  }
  document.addEventListener('DOMContentLoaded', ()=>{
    if(window.authService) authService.requireAuth();
    const t=document.getElementById('sideToggle'); if(t) t.onclick=()=>document.getElementById('sidebar').classList.toggle('open');
    const u=window.authService&&authService.currentUser(); if(u&&document.getElementById('adminUser'))document.getElementById('adminUser').textContent=u.username;
    boot();
  });
})();
