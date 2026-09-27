/* programDetail.js — renders one study program dynamically from programService (single source).
   Consumed by pages/programs/*.html via <main data-program-slug="rpl">.
   Relations: teachers (teacher.programSlug), facilities (program.facilities), partners/tefa (tefa.studyProgramSlug), achievements. */
(function(){
  async function findProgram(slug){
    const all = await programService.getAll();
    return all.find(p=>p.slug===slug) || null;
  }
  function listHtml(items, empty){
    if(!items || !items.length) return `<p class="muted">${empty}</p>`;
    return `<ul>${items.map(x=>`<li>${Utils.esc(typeof x==='string'?x:(x.name||x.title||''))}</li>`).join('')}</ul>`;
  }
  async function render(){
    const main = document.querySelector('[data-program-slug]');
    if(!main) return;
    const slug = main.dataset.programSlug;
    const wrap = document.getElementById('programDetail');
    if(!wrap) return;
    const prog = await findProgram(slug);
    if(!prog){ wrap.innerHTML = '<div class="alert error">[Data program akan diisi melalui admin]</div>'; return; }
    document.title = prog.name + ' | SMK Negeri 1 Bantul';
    const heroTitle = document.getElementById('progHeroTitle');
    const heroSub = document.getElementById('progHeroSub');
    if(heroTitle) heroTitle.textContent = prog.name;
    if(heroSub) heroSub.textContent = prog.short || prog.description || '';
    let teachers = [];
    try{
      const allT = await teacherService.getAll();
      teachers = allT.filter(t=>(t.programs||[]).includes(prog.name) || (t.programs||[]).includes(prog.slug) || t.programKeahlian===prog.name);
      if(prog.teachers && prog.teachers.length && !teachers.length){
        teachers = prog.teachers.map(n=>({ name:n, subject:'[Mata pelajaran akan diisi]', photo:'' }));
      }
    }catch(e){}
    let tefa = [];
    try{ tefa = (await tefaService.getAll()).filter(t=>t.studyProgramSlug===slug || t.studyProgram===prog.name); }catch(e){}
    if(prog.partners && prog.partners.length && !tefa.length){
      tefa = prog.partners.map(p=>({ partnerName:p, studyProgram:prog.name, cooperationType:'Kerja sama', year:'', description:'[Deskripsi akan diisi]' }));
    }
    const cur = prog.curriculum || { grade10:[], grade11:[], grade12:[] };
    wrap.innerHTML = `
      <div class="grid" style="grid-template-columns:1fr 1fr;align-items:start">
        <div>
          <span class="eyebrow">Program Keahlian</span>
          <h2 class="section-title">${Utils.esc(prog.name)}</h2>
          <p class="section-sub">${Utils.esc(prog.short||'')}</p>
          <img src="${Utils.esc(Utils.img(prog.image))}" alt="${Utils.esc(prog.name)}" loading="lazy" style="border-radius:16px;margin:16px 0;width:100%;height:260px;object-fit:cover;background:#E2E8F0" onerror="this.src='../../assets/images/placeholder-news.svg'">
          <p>${Utils.esc(prog.description||'[Deskripsi program akan diisi melalui admin]')}</p>
          <div style="display:flex;gap:10px;flex-wrap:wrap;margin:14px 0"><span class="badge green">Akreditasi A</span><span class="badge gold">Kelas Industri</span><span class="badge blue">Sertifikasi BNSP</span></div>
          <h3>Kompetensi yang diperoleh</h3>${listHtml(prog.competencies, '[Kompetensi akan diisi melalui admin]')}
          <h3>Prospek karier</h3>${listHtml(prog.careerProspects, '[Prospek karier akan diisi melalui admin]')}
          <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:14px"><a class="btn btn-primary" href="../information/spmb.html">Daftar Jurusan Ini</a><a class="btn btn-outline" href="../join.html">Join Us</a></div>
        </div>
        <div>
          <div class="card" style="padding:22px;margin-bottom:16px"><h3 style="margin-top:0">📘 Materi Kelas X</h3>${listHtml(cur.grade10, '[Materi kelas X akan diisi]')}</div>
          <div class="card" style="padding:22px;margin-bottom:16px"><h3 style="margin-top:0">📗 Materi Kelas XI</h3>${listHtml(cur.grade11, '[Materi kelas XI akan diisi]')}</div>
          <div class="card" style="padding:22px;margin-bottom:16px"><h3 style="margin-top:0">📙 Materi Kelas XII</h3>${listHtml(cur.grade12, '[Materi kelas XII akan diisi]')}</div>
          <div class="card" style="padding:22px;margin-bottom:16px"><h3 style="margin-top:0">👨‍🏫 Guru pengampu</h3>${teachers.length?`<div class="grid" style="grid-template-columns:1fr 1fr;gap:12px">`+teachers.map(t=>`<div style="display:flex;gap:10px;align-items:center"><img src="${Utils.esc(Utils.img(t.photo||''))}" alt="${Utils.esc(t.name)}" loading="lazy" style="width:48px;height:48px;border-radius:50%;object-fit:cover;background:#E2E8F0" onerror="this.src='../../assets/images/placeholder-news.svg'"><div><strong style="font-size:14px">${Utils.esc(t.name)}</strong><br><small class="muted">${Utils.esc(t.subject||t.subjects||'')}</small></div></div>`).join('')+`</div>`:'<p class="muted">[Data guru akan diisi melalui admin]</p>'}</div>
          <div class="card" style="padding:22px;margin-bottom:16px"><h3 style="margin-top:0">🏭 Fasilitas</h3>${listHtml(prog.facilities, '[Data fasilitas akan diisi melalui admin]')}</div>
          <div class="card" style="padding:22px"><h3 style="margin-top:0">🤝 Mitra industri & Teaching Factory</h3>${tefa.length?`<ul>${tefa.map(t=>`<li><strong>${Utils.esc(t.partnerName)}</strong> — ${Utils.esc(t.cooperationType||'')} ${t.year?`(${Utils.esc(String(t.year))})`:''}</li>`).join('')}</ul>`:'<p class="muted">[Data mitra akan diisi melalui admin]</p>'}</div>
        </div>
      </div>`;
  }
  document.addEventListener('DOMContentLoaded', render);
  window.ProgramDetail = { render };
})();
