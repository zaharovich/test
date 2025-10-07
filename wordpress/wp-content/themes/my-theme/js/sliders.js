
document.addEventListener('DOMContentLoaded', function() {
    // main slider
    if (document.querySelector('.hero-slider .swiper')) {
        new Swiper('.hero-slider .swiper', {
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: '.hero-slider .swiper-button-next',
                prevEl: '.hero-slider .swiper-button-prev',
            },
            pagination: {
                el: '.hero-slider .swiper-pagination',
                clickable: true,
            },
        });
    }

    // about us slider
    if (document.querySelector('.gallery-slider .swiper')) {
        new Swiper('.gallery-slider .swiper', {
            loop: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: '.gallery-slider .swiper-button-next',
                prevEl: '.gallery-slider .swiper-button-prev',
            },
            pagination: {
                el: '.gallery-slider .swiper-pagination',
                clickable: true,
            },
        });
    }
});
