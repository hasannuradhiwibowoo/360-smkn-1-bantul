/* authService — PROTOTYPE ONLY.
   Kredensial default HANYA untuk development lokal.
   PRODUCTION WAJIB: backend auth, hashing, JWT/session, env, DB, HTTPS, rate-limit.
*/
(function(){
  const SESSION_KEY='skanegara_admin_session_v1';
  // NOTE: plaintext here is intentional for local prototype only. Do NOT ship to production.
  const DEV_USER='halo antek-antek asing';
  const DEV_PASS='admin123654';
  function isLoggedIn(){ try{ return !!localStorage.getItem(SESSION_KEY); }catch(e){ return false; } }
  function currentUser(){ try{ const v=localStorage.getItem(SESSION_KEY); return v?JSON.parse(v):null; }catch(e){ return null; } }
  function login(username,password){
    if(username===DEV_USER && password===DEV_PASS){
      const sess={username, loginAt:new Date().toISOString()};
      try{ localStorage.setItem(SESSION_KEY, JSON.stringify(sess)); }catch(e){}
      return {ok:true, user:sess};
    }
    return {ok:false, message:'Username atau password salah.'};
  }
  function logout(){ try{ localStorage.removeItem(SESSION_KEY); }catch(e){} }
  function requireAuth(loginPath){
    if(!isLoggedIn()){
      const base = window.SITE_BASE || autoBase();
      location.href = base + 'admin/login.html';
      return false;
    }
    return true;
  }
  function autoBase(){
    const p = location.pathname;
    if(p.includes('/admin/')) return '../';
    if(p.includes('/pages/')){ const depth=(p.match(/\//g)||[]).length; return '../'.repeat(1); }
    return '';
  }
  window.authService={isLoggedIn,currentUser,login,logout,requireAuth};
})();
