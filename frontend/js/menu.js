/* Abre e fecha o menu de navegação em telas pequenas (celular) */
const toggle = document.getElementById('menuToggle');
const links  = document.getElementById('navLinks');

if (toggle && links) {
  /* Mostra o botão "hamburguer" só quando a tela é menor que 768px */
  function checkWidth() {
    toggle.style.display = window.innerWidth < 768 ? 'flex' : 'none';
  }

  toggle.addEventListener('click', () => links.classList.toggle('show'));
  window.addEventListener('resize', checkWidth);
  checkWidth();
}
