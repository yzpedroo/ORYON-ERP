
// ======================================
// ELEMENTOS
// ======================================

const sidebarToggleBtns = document.querySelectorAll(".sidebar-toggle");
const sidebar = document.querySelector(".sidebar");
const searchForm = document.querySelector(".search-form");
const themeToggleBtn = document.querySelector(".theme-toggle");
const themeIcon = document.querySelector(".theme-icon");


// ======================================
// TEMA CLARO E ESCURO
// ======================================

const updateThemeIcon = () => {
    if (!themeIcon) return;

    const isDark = document.body.classList.contains("dark-theme");

    themeIcon.textContent = isDark ? "light_mode" : "dark_mode";
};

const savedTheme = localStorage.getItem("theme");

const systemPrefersDark = window.matchMedia(
    "(prefers-color-scheme: dark)"
).matches;

const shouldUseDarkTheme =
    savedTheme === "dark" || (!savedTheme && systemPrefersDark);

document.body.classList.toggle("dark-theme", shouldUseDarkTheme);

updateThemeIcon();

themeToggleBtn?.addEventListener("click", () => {
    const isDark = document.body.classList.toggle("dark-theme");

    localStorage.setItem("theme", isDark ? "dark" : "light");

    updateThemeIcon();
});


// ======================================
// MEMORIZAR ESTADO DA SIDEBAR
// ======================================

if (sidebar) {

    // Evita animação durante a restauração do estado inicial.
    sidebar.classList.add("no-transition");

    const savedState = localStorage.getItem("oryon-sidebar-collapsed");

    if (savedState !== null) {
        sidebar.classList.toggle("collapsed", savedState === "true");
    } else {
        sidebar.classList.toggle("collapsed", window.innerWidth <= 768);
    }

    const saveSidebarState = () => {
        localStorage.setItem(
            "oryon-sidebar-collapsed",
            sidebar.classList.contains("collapsed")
        );
    };

    // Botões de abrir e fechar a sidebar.
    sidebarToggleBtns.forEach((btn) => {
        btn.addEventListener("click", () => {
            sidebar.classList.toggle("collapsed");
            saveSidebarState();
        });
    });

    // Expande a sidebar ao clicar na pesquisa.
    searchForm?.addEventListener("click", () => {

        if (sidebar.classList.contains("collapsed")) {

            sidebar.classList.remove("collapsed");

            saveSidebarState();

            searchForm.querySelector("input")?.focus();
        }
    });

    // Libera as transições depois da restauração inicial.
    requestAnimationFrame(() => {
        requestAnimationFrame(() => {
            sidebar.classList.remove("no-transition");
        });
    });
}
