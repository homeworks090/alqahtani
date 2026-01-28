(function(){
  function getSavedTheme(){
    try { return localStorage.getItem('alqahtani_theme'); } catch(e){ return null; }
  }
  function setSavedTheme(t){
    try { localStorage.setItem('alqahtani_theme', t); } catch(e){}
  }
  function applyTheme(t){
    document.documentElement.setAttribute('data-theme', t);
    var icon = document.querySelector('[data-theme-icon]');
    if(icon){
      icon.className = (t === 'dark') ? 'bi bi-moon-stars' : 'bi bi-sun';
    }
  }

  var t = getSavedTheme();
  if(!t){
    // default: light
    t = 'light';
    setSavedTheme(t);
  }
  applyTheme(t);

  window.toggleTheme = function(){
    var current = document.documentElement.getAttribute('data-theme') || 'light';
    var next = (current === 'dark') ? 'light' : 'dark';
    setSavedTheme(next);
    applyTheme(next);
  }
})();