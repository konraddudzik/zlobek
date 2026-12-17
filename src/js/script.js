import "core-js/stable";
import "regenerator-runtime/runtime";
import $ from 'jquery';
window.jQuery = window.$ = $;
import Header from './libs/header';
// import AOS from 'aos';
// import "aos/dist/aos.js";

import Swiper from 'swiper';
import lightbox from 'lightbox2'; 
import 'theia-sticky-sidebar'; 
import './libs/slider';
import './libs/other';
import './libs/menumobile';
// import './libs/floatmenu';
// import './libs/postfilter';
// import './libs/counts';
 
jQuery(function ($) {
    if (!$('.spm').length) return;
    if (window.innerWidth < 1282) return;

    if (typeof $.fn.theiaStickySidebar !== 'function') {
        console.error('Theia Sticky Sidebar nie została załadowana');
        return;
    }

    $('.spm__left, .spm__right').theiaStickySidebar({
        containerSelector: '.spm',
        additionalMarginTop: 100,
        additionalMarginBottom: 30
    });

});
// document.addEventListener('DOMContentLoaded', function() {
//     // Znajdź wszystkie elementy z klasą zaczynającą się od "aos-"
//     document.querySelectorAll('[class*="aos-"]').forEach(function(el) {
//         el.classList.forEach(function(c) {
//             if (c.startsWith('aos-')) {
//                 el.setAttribute('data-aos', c.replace('aos-', ''));
//             }
//         });
//     });

//     // Inicjalizacja AOS z wolniejszymi animacjami
//     AOS.init({
//         duration: 1500, // czas trwania animacji w ms (domyślnie 400)
//         easing: 'ease-in-out', // opcjonalnie, łagodne przyspieszanie/zwalnianie
//         once: true, // animacja wykona się tylko raz
//     });
// });

// Your scripts here
$('#header .header').each((i, e) => {
  new Header(e, $(e));
});

const $headerE = $('#header');
const $headerP = $('.header');
const $headerT = $('.topheader');
const $btt = $('.backtotop');
const $content__phone = $('.content__phone');
$(window).on('scroll', () => {
  let scroll = window.scrollY;
  if (scroll > '120') {
    scroll = $headerP.height();
    $headerE.addClass('header__sticky_head');
    $btt.addClass('header__sticky_head');
    $content__phone.addClass('header__sticky_head');
    $headerT.addClass('topheader__sticky_tophead');
  } else {
    $headerE.removeClass('header__sticky_head');
    $btt.removeClass('header__sticky_head');
    $content__phone.removeClass('header__sticky_head');
    $headerT.removeClass('topheader__sticky_tophead');
  }
  // $headerE.css('margin-top', scroll * -1 + 'px');
});
$(window).trigger('scroll');

$('.backtotop').on('click', function(){
   $("html, body").animate({scrollTop: 0}, 1000);
});


let header__menuwrap = $('.header__menuwrap').css('width');
let sm_width = (parseInt(header__menuwrap) - 250);


$('.header .menu-parent-2 > li.sports_menu .menuusl').css('width',sm_width);
$('.header .menu-parent-2 > li.paraoli_menu .menuusl').css('width',sm_width);




	/* 1. Otwieranie i zamykanie całego dropdownu na hover */
  
	$('#menumain').on('mouseenter', '.cats_menu', function () {
    
		const $li   = $(this);
		const $drop = $li.children('.cats_menu-dropdown');

		$li.addClass('is-open');
		$drop.stop(true, true).slideDown(200);
	});

	$('#menumain').on('mouseleave', '.cats_menu', function () {
		const $li   = $(this);
		const $drop = $li.children('.cats_menu-dropdown');

		$li.removeClass('is-open');
		$drop.stop(true, true).slideUp(0);
	});

	/* 2. Zmiana paneli po lewej (działa zarówno na hover jak i click) */
	$('.cats_menu').on('mouseenter', '.cats_menu__parent', function () {
		const $this    = $(this);
		const target   = $this.data('target');
		const $wrapper = $this.closest('.cats_menu-dropdown');

		$this.addClass('is-active').siblings().removeClass('is-active');
		$wrapper.find('.cats_menu__panel').removeClass('is-visible');
		$wrapper.find(target).addClass('is-visible');
	});
