// menu.js
document.addEventListener('DOMContentLoaded', function () {
    const menuToggle = document.querySelector('.menu-toggle');
    const navMenu = document.querySelector('header nav ul');

    // Créer le bouton burger si non présent
    if (!menuToggle && navMenu) {
        const headerContainer = document.querySelector('header .container');
        if (headerContainer) {
            const burgerBtn = document.createElement('button');
            burgerBtn.className = 'menu-toggle';
            burgerBtn.innerHTML = '☰';
            burgerBtn.setAttribute('aria-label', 'Menu');

            // Insérer avant la nav
            const nav = document.querySelector('header nav');
            headerContainer.insertBefore(burgerBtn, nav);

            burgerBtn.addEventListener('click', function () {
                navMenu.classList.toggle('active');
            });

            // Fermer le menu en cliquant sur un lien
            navMenu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', function () {
                    navMenu.classList.remove('active');
                });
            });
        }
    }
});