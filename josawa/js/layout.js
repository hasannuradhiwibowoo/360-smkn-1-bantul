/* layout.js — reusable header + footer injection (single source) */
(function(){
  function base(){ return (window.Utils?Utils.base():''); }
  function currentPage(){
    const p = location.pathname.toLowerCase();
    if(p.endsWith('/')||p.endsWith('index.html')||p==='/' ) return 'beranda';
    if(p.includes('join')) return 'join';
    if(p.includes('school-map')) return 'schoolmap';
    if(p.includes('/profile/')) return 'profil';
    if(p.includes('/information/')) return 'informasi';
    if(p.includes('/programs/')) return 'program';
    if(p.includes('/other/')) return 'lainnya';
    return '';
  }
  function headerHTML(){
    const b = base(); const cur = currentPage();
    const link = (href,label,id)=>`<a class="nav-link ${cur===id?'active':''}" href="${b+href}">${label}</a>`;
    function drop(activeId, label, id, items){
      return `<div class="nav-item">
        <button class="nav-link ${cur===id?'active':''}" aria-haspopup="true" aria-expanded="false">${label} <span class="caret">▼</span></button>
        <div class="dropdown" role="menu">${items.map(i=>`<a role="menuitem" href="${b+i[0]}"><span>${i[1]}<small>${i[2]||''}</small></span></a>`).join('')}</div>
      </div>`;
    }
    return `
    <div class="container navbar">
      <a class="brand" href="${b}index.html" aria-label="SMK Negeri 1 Bantul">
        <span class="brand-mark has-logo"><img src="${b}Logosekolah/logosekolah.png" alt="Logo SMK Negeri 1 Bantul"></span>
        <span class="brand-text"><strong>SMK Negeri 1 Bantul</strong><span>SMKN 1 Bantul • Unggul & Berkarakter</span></span>
      </a>
      <nav class="nav-desktop" aria-label="Navigasi utama">
        ${link('index.html','Beranda','beranda')}
        ${link('pages/join.html','Join Us','join')}
        ${link('pages/school-map.html','School Map','schoolmap')}
        ${drop(0,'Profil Sekolah','profil',[
          ['pages/profile/sejarah.html','Sejarah','Profil & perjalanan sekolah'],
          ['pages/profile/visi-misi.html','Visi dan Misi','Arah & tujuan pendidikan'],
          ['pages/profile/struktur.html','Struktur Organisasi','Manajemen sekolah'],
          ['pages/profile/sarana.html','Sarana Prasarana','Fasilitas pembelajaran'],
          ['pages/profile/teaching-factory.html','Teaching Factory','Unit produksi siswa']])}
        ${drop(0,'Informasi','informasi',[
          ['pages/information/informasi.html','Informasi','Berita & pengumuman'],
          ['pages/information/prestasi.html','Prestasi','Galeri prestasi siswa'],
          ['pages/information/download.html','Download','Dokumen & formulir'],
          ['pages/information/spmb.html','Berkas SPMB','Syarat & alur pendaftaran']])}
        ${drop(0,'Program Keahlian','program',[
          ['pages/programs/akuntansi.html','Akuntansi','Akuntansi & keuangan'],
          ['pages/programs/perbankan-syariah.html','Layanan Perbankan Syariah','Bank mini syariah'],
          ['pages/programs/manajemen-perkantoran.html','Manajemen Perkantoran','Administrasi modern'],
          ['pages/programs/pemasaran.html','Pemasaran','Bisnis digital'],
          ['pages/programs/dkv.html','Desain Komunikasi Visual','Kreatif & multimedia'],
          ['pages/programs/rpl.html','Rekayasa Perangkat Lunak','Software engineering'],
          ['pages/programs/tkj.html','Teknik Komputer dan Jaringan','Network & hardware']])}
        ${drop(0,'Lainnya','lainnya',[
          ['pages/other/ekstrakurikuler.html','Ekstrakurikuler','Minat & bakat'],
          ['pages/other/organisasi.html','Organisasi Siswa','OSIS, MPK, Rohis']])}
      </nav>
      <div class="nav-cta">
        <button class="hamburger" id="hamburger" aria-label="Buka menu" aria-expanded="false"><span></span><span></span><span></span></button>
      </div>
    </div>
    <div class="mobile-menu" id="mobileMenu">
      <div class="m-nav">
        <a class="m-link" href="${b}index.html">Beranda</a>
        <a class="m-link" href="${b}pages/join.html">Join Us</a>
        <a class="m-link" href="${b}pages/school-map.html">School Map</a>
        ${mGroup('Profil Sekolah',['pages/profile/sejarah.html|Sejarah','pages/profile/visi-misi.html|Visi dan Misi','pages/profile/struktur.html|Struktur Organisasi','pages/profile/sarana.html|Sarana Prasarana','pages/profile/teaching-factory.html|Teaching Factory'])}
        ${mGroup('Informasi',['pages/information/informasi.html|Informasi','pages/information/prestasi.html|Prestasi','pages/information/download.html|Download','pages/information/spmb.html|Berkas SPMB'])}
        ${mGroup('Program Keahlian',['pages/programs/akuntansi.html|Akuntansi','pages/programs/perbankan-syariah.html|Layanan Perbankan Syariah','pages/programs/manajemen-perkantoran.html|Manajemen Perkantoran','pages/programs/pemasaran.html|Pemasaran','pages/programs/dkv.html|Desain Komunikasi Visual','pages/programs/rpl.html|Rekayasa Perangkat Lunak','pages/programs/tkj.html|Teknik Komputer dan Jaringan'])}
        ${mGroup('Lainnya',['pages/other/ekstrakurikuler.html|Ekstrakurikuler','pages/other/organisasi.html|Organisasi Siswa'])}
      </div>
    </div>`;
    function mGroup(label, items){
      const inner = items.map(s=>{const [h,t]=s.split('|');return `<a href="${b+h}">${t}</a>`;}).join('');
      return `<div><button class="m-link" aria-expanded="false">${label}<span>＋</span></button><div class="m-sub">${inner}</div></div>`;
    }
  }
  function footerHTML(){
    const b = base();
    return `
    <div class="container footer-grid">
      <div>
        <div class="brand" style="margin-bottom:12px"><span class="brand-mark has-logo"><img src="${b}Logosekolah/logosekolah.png" alt="Logo SMK Negeri 1 Bantul"></span><span class="brand-text"><strong class="footer-brand">SMK Negeri 1 Bantul</strong><span>SMKN 1 Bantul — Sekolah Pencetak Wirausaha Muda</span></span></div>
        <p>Jl. Parangtritis Km. 11, Sabdodadi, Bantul, Daerah Istimewa Yogyakarta 55715</p>
        <p>☎ (0274) 367156<br>✉ info@smkn1bantul.sch.id<br>🌐 www.smkn1bantul.sch.id</p>
        <div class="socials" aria-label="Media sosial">
          <a href="#" aria-label="Facebook">f</a><a href="#" aria-label="Instagram">◎</a><a href="#" aria-label="Youtube">▶</a><a href="#" aria-label="Tiktok">♪</a>
        </div>
      </div>
      <div><h4>Tautan Cepat</h4><p><a href="${b}pages/profile/sejarah.html">Tentang Sekolah</a><br><a href="${b}pages/programs/rpl.html">Program Keahlian</a><br><a href="${b}pages/information/informasi.html">Informasi</a><br><a href="${b}pages/information/prestasi.html">Prestasi</a><br><a href="${b}pages/information/spmb.html">SPMB</a></p></div>
      <div><h4>Profil & Lainnya</h4><p><a href="${b}pages/profile/visi-misi.html">Visi Misi</a><br><a href="${b}pages/profile/sarana.html">Sarana</a><br><a href="${b}pages/other/ekstrakurikuler.html">Ekstrakurikuler</a><br><a href="${b}pages/other/organisasi.html">Organisasi</a><br><a href="${b}pages/join.html">Join Us</a></p></div>
      <div><h4>School Map</h4><div class="map-box"><iframe title="Peta SMK Negeri 1 Bantul" loading="lazy" src="https://www.google.com/maps?q=SMK+Negeri+1+Bantul&output=embed"></iframe></div><p style="margin-top:10px"><a href="${b}pages/school-map.html">Lihat School Map 3D →</a><br><a href="${b}pages/kontak.html">Kontak Kami →</a></p></div>
    </div>
    <div class="container footer-bottom"><span>© 2026 SMK Negeri 1 Bantul. Hak cipta dilindungi.</span><span>Dikembangkan oleh Teaching Factory RPL • <a href="${b}admin/login.html" style="color:#94A3B8">Admin</a></span></div>`;
  }
  document.addEventListener('DOMContentLoaded', ()=>{
    const h = document.getElementById('site-header');
    if(h){ h.className='site-header'; h.innerHTML = headerHTML(); }
    const f = document.getElementById('site-footer');
    if(f){ f.className='site-footer'; f.innerHTML = footerHTML(); }
    if(window.Navbar && Navbar.init) Navbar.init();
    if(window.Reveal && Reveal.init) Reveal.init();
  });
})();
