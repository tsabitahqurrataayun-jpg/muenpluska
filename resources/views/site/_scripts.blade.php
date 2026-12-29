<script>
  const navMenu = document.getElementById('navMenu');
  const menuBtn = document.getElementById('menuBtn');
  if (menuBtn) menuBtn.addEventListener('click', () => navMenu.classList.toggle('open'));
  const navItems = document.querySelectorAll('.nav-item[data-dd]');
  function closeDropdowns(except) {
    navItems.forEach(item => {
      if (item === except) return;
      item.classList.remove('open');
      item.querySelector('.dd-btn').setAttribute('aria-expanded', 'false');
    });
  }
  navItems.forEach(item => {
    const btn = item.querySelector('.dd-btn');
    btn.addEventListener('click', e => {
      e.stopPropagation();
      const willOpen = !item.classList.contains('open');
      closeDropdowns(item);
      item.classList.toggle('open', willOpen);
      btn.setAttribute('aria-expanded', String(willOpen));
    });
  });
  document.addEventListener('click', e => { if (!e.target.closest('.nav-item')) closeDropdowns(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeDropdowns(); });
</script>
