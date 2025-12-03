const toggleBtn = document.getElementById('menu-toggle');
const sideMenu = document.getElementById('side-menu');

toggleBtn.addEventListener('click', () => {
  sideMenu.classList.toggle('open');
});