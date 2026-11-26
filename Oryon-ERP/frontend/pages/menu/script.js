
const sidebarToggleBtns = document.querySelectorAll(".sidebar-toggle");
const sidebar = document.querySelector(".sidebar");
const searchForm = document.querySelector(".search-form");
const themeToggleBtn = document.querySelector(".theme-toggle");
const themeIcon = themeToggleBtn.querySelector(".theme-icon");
const menuLinks = document.querySelectorAll(".menu-link");

// Atualiza o ícone do tema de acordo com o tema atual e o estado da barra lateral
const updateThemeIcon = () => {
  console.log(themeIcon.textContent);
  const isDark = document.body.classList.contains("dark-theme");

  themeIcon.textContent = isDark ? "light_mode" : "dark_mode";
};

// Aplica o tema escuro, caso esteja salvo ou seja a preferência do sistema, e atualiza o ícone
const savedTheme = localStorage.getItem("theme");
const systemPrefersDark = window.matchMedia("(prefers-color-scheme: dark)").matches;

const shouldUseDarkTheme = savedTheme === "dark" || (!savedTheme && systemPrefersDark);

document.body.classList.toggle("dark-theme", shouldUseDarkTheme);
updateThemeIcon();

// Alterna entre os temas ao clicar no botão de tema
themeToggleBtn.addEventListener("click", () => {
  const isDark = document.body.classList.toggle("dark-theme");

  localStorage.setItem("theme", isDark ? "dark" : "light");
  updateThemeIcon();
});

// Recolhe ou expande a barra lateral ao clicar nos botões
sidebarToggleBtns.forEach((btn) => {
  btn.addEventListener("click", () => {
    sidebar.classList.toggle("collapsed");
    updateThemeIcon();
  });
});

// Expande a barra lateral quando o campo de pesquisa é clicado
searchForm.addEventListener("click", () => {
  if (sidebar.classList.contains("collapsed")) {
    sidebar.classList.remove("collapsed");
    searchForm.querySelector("input").focus();
  }
});

// Mantém a barra lateral expandida por padrão em telas grandes
if (window.innerWidth > 768) sidebar.classList.remove("collapsed");
