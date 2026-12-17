import $ from 'jquery';
import Swiper from 'swiper';
import Navigation from 'swiper/modules/navigation.mjs';
import Pagination from 'swiper/modules/pagination.min.mjs';
import Autoplay from 'swiper/modules/autoplay.min.mjs';

const herorow = new Swiper(".herorow", {
    modules: [Autoplay, Navigation, Pagination],
    loop: true,
    slidesPerView: 1,
    spaceBetween: 0,
    speed: 600,

    autoplay: {
        delay: 7200,
        disableOnInteraction: false,
    },

    navigation: {
        nextEl: ".herorow__next",
        prevEl: ".herorow__prev",
    },
    pagination: {
        el: '.swiper-pagination',
        clickable: true,
    },
    on: {
        init: function () {
            updateHeroCounter(this);
        },
        slideChange: function () {
            updateHeroCounter(this);
        },
    },
});

function updateHeroCounter(swiper) {
    const current = swiper.el.querySelector(".herorow__current");

    if (current) {
        current.textContent = String(swiper.realIndex + 1);
    }
}

