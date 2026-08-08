const nav = document.querySelector('.navbar');
const navToggle = document.querySelector('.nav-toggle');

if (nav && navToggle) {
    navToggle.addEventListener('click', () => {
        const isOpen = nav.classList.toggle('is-open');
        navToggle.setAttribute('aria-expanded', String(isOpen));
    });
}
