document.addEventListener("DOMContentLoaded", function () {
    const btnTema = document.getElementById("btnTema");
    const iconoTema = document.getElementById("iconoTema");
    const textoTema = document.getElementById("textoTema");
    const htmlElement = document.documentElement;

    btnTema.addEventListener("click", function () {
        const temaActual = htmlElement.getAttribute("data-bs-theme");

        if (temaActual === "dark") {
            htmlElement.setAttribute("data-bs-theme", "light");
            iconoTema.className = "bi bi-moon-stars-fill text-dark";
            textoTema.textContent = "Modo Oscuro";
        } else {
            htmlElement.setAttribute("data-bs-theme", "dark");
            iconoTema.className = "bi bi-sun-fill text-warning";
            textoTema.textContent = "Modo Claro";
        }
    });
});