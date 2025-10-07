document.addEventListener('DOMContentLoaded', function() {
    const burgerMenu = document.querySelector('.burger-menu');
    const headerRight = document.querySelector('.header-right');
    const navLinks = document.querySelectorAll('.nav-menu a');

    burgerMenu.addEventListener('click', function() {
        burgerMenu.classList.toggle('active');
        headerRight.classList.toggle('active');
        
        if (headerRight.classList.contains('active')) {
            document.body.style.overflow = 'hidden';
            document.body.style.position = 'fixed';
            document.body.style.width = '100%';
        } else {
            document.body.style.overflow = '';
            document.body.style.position = '';
            document.body.style.width = '';
        }
    });

    function closeMenu() {
        burgerMenu.classList.remove('active');
        headerRight.classList.remove('active');
        document.body.style.overflow = '';
        document.body.style.position = '';
        document.body.style.width = '';
    }

    navLinks.forEach(link => {
        link.addEventListener('click', closeMenu);
    });

});
