document.addEventListener('DOMContentLoaded', () => {
  const button = document.querySelector('[data-theme-toggle]');
  if (!button) return;

  const updateButton = () => {
    const isLight = document.documentElement.dataset.theme === 'light';
    const label = isLight ? 'Tema gelap' : 'Tema terang';
    button.setAttribute('aria-label', label);
    button.setAttribute('aria-pressed', String(isLight));
    button.innerHTML = `<i class="fa-solid ${isLight ? 'fa-moon' : 'fa-sun'}" aria-hidden="true"></i><span>${label}</span>`;
  };

  updateButton();
  button.addEventListener('click', () => {
    const theme = document.documentElement.dataset.theme === 'light' ? 'dark' : 'light';
    document.documentElement.dataset.theme = theme;
    localStorage.setItem('sava-cell-theme', theme);
    updateButton();
  });
});
