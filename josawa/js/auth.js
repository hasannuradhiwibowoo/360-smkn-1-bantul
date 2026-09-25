(function(){
  function initLogin(){
    const form=document.getElementById('loginForm'); if(!form) return;
    if(authService.isLoggedIn()){ location.href='dashboard.html'; return; }
    form.addEventListener('submit',(e)=>{
      e.preventDefault();
      const u=document.getElementById('username').value.trim();
      const p=document.getElementById('password').value;
      const err=document.getElementById('loginError');
      const r=authService.login(u,p);
      if(r.ok) location.href='dashboard.html';
      else if(err){ err.textContent=r.message; err.style.display='block'; }
    });
  }
  function guard(){
    if(document.body.dataset.requireAuth!==undefined) authService.requireAuth();
  }
  function initLogout(){
    document.querySelectorAll('[data-logout]').forEach(b=>b.addEventListener('click',()=>{authService.logout();location.href='login.html';}));
  }
  document.addEventListener('DOMContentLoaded',()=>{initLogin();initLogout();guard();});
  window.AuthUI={initLogin};
})();
