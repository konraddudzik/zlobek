import $ from 'jquery';
document.addEventListener('DOMContentLoaded', function () {

    const menu = document.querySelector('.anchor-menu');

    if (!menu) {
        return;
    }

    const links = menu.querySelectorAll('a[href^="#"]');

    /*
     * FIXED MENU
     */
    const menuOffset = menu.offsetTop;

    window.addEventListener('scroll', function () {

        if (window.scrollY >= menuOffset) {
            menu.classList.add('fixed');
        } else {
            menu.classList.remove('fixed');
        }

    });


    /*
     * ACTIVE LINK
     */
    const sections = [];

    links.forEach(function (link) {

        const id = link.getAttribute('href');
        const section = document.querySelector(id);

        if (section) {
            sections.push({
                section: section,
                link: link
            });
        }

    });


    const observer = new IntersectionObserver(function (entries) {

        entries.forEach(function (entry) {

            if (entry.isIntersecting) {

                links.forEach(function (link) {
                    link.classList.remove('active');
                });

                const item = sections.find(function (item) {
                    return item.section === entry.target;
                });

                if (item) {
                    item.link.classList.add('active');
                }

            }

        });

    }, {
        rootMargin: '-10% 0px -80% 0px',
        threshold: 0
    });


    sections.forEach(function (item) {
        observer.observe(item.section);
    });

});