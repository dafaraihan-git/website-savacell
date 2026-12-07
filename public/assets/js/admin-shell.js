const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
const adminSidebar = document.getElementById('adminSidebar');

if (sidebarToggle && adminSidebar) {
  const setSidebarHidden = hidden => {
    document.documentElement.classList.toggle('sidebar-hidden', hidden);
    adminSidebar.inert = hidden;
    sidebarToggle.setAttribute('aria-expanded', String(!hidden));
    sidebarToggle.setAttribute('aria-label', hidden ? 'Tampilkan menu' : 'Sembunyikan menu');
    sidebarToggle.innerHTML = `<i class="fa-solid ${hidden ? 'fa-angles-right' : 'fa-angles-left'}" aria-hidden="true"></i>`;
    localStorage.setItem('sava-cell-sidebar-hidden', String(hidden));
  };

  setSidebarHidden(document.documentElement.classList.contains('sidebar-hidden'));
  sidebarToggle.addEventListener('click', () => {
    setSidebarHidden(!document.documentElement.classList.contains('sidebar-hidden'));
  });
}
