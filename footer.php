    </main>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Theme toggle: store preference in localStorage and apply class on <html>
(function(){
  try{
    var root = document.documentElement;
    var btn = document.getElementById('themeToggle');
    var current = localStorage.getItem('sia-theme');
    if (current === 'dark') root.classList.add('theme-dark');
    if (btn) btn.setAttribute('aria-pressed', root.classList.contains('theme-dark'));
    if (btn){
      btn.addEventListener('click', function(){
        var isDark = root.classList.toggle('theme-dark');
        localStorage.setItem('sia-theme', isDark ? 'dark' : 'light');
        btn.setAttribute('aria-pressed', isDark);
        btn.textContent = isDark ? '☀️' : '🌙';
      });
    }
  }catch(e){console.error(e)}
})();
</script>
</body>
</html>
