import $ from 'jquery';


document.querySelectorAll('.acd__item').forEach(item => {
    item.addEventListener('mouseenter', function () {
        document.querySelectorAll('.acd__item').forEach(el => {
            el.classList.remove('active');
        });

        this.classList.add('active');
    });
});

$('.faq-question').on('click', function() {

    const button = $(this);
    const parent = button.closest('.faq-item');
    const answer = parent.find('.faq-answer');
    const isExpanded = button.attr('aria-expanded') === 'true';

    button.attr('aria-expanded', !isExpanded);

    parent.toggleClass('actives', !isExpanded);

    answer.stop(true, true).slideToggle(250);

});


$('.acd__item').on('click', function(e) {
    if (window.innerWidth <= 767) {
        // Nie przechwytuj kliknięcia w istniejący link
        if ($(e.target).closest('a').length) {
            return;
        }

        const url = $(this).data('href');

        if (url) {
            window.location.href = url;
        }
    }
});


$('.zol').on('click', function(e){
    // e.preventDefault();
    $('html, body').animate({
        scrollTop: $('#formdom').offset().top - 100
    }, 500, 'linear');
});
$('.ask').on('click', function(e){
    // e.preventDefault();
    $('html, body').animate({
        scrollTop: $('#formdom').offset().top - 100
    }, 500, 'linear');
});
$('.pos__top').on('click', function() {
	var parent = $(this).closest('.pos__item');
	parent.toggleClass('actives');
	parent.find('.pos__gal').toggleClass('active');
});

$('.socialshare__title').on('click', function() {
	$('.socialshare__icons').toggleClass('active');
});

 

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.cv-upload').forEach((upload) => {
        const input = upload.querySelector('input[type="file"]');
        const area = upload.querySelector('.cv-upload__area');
        const filename = upload.querySelector('.cv-upload__filename');

        if (!input || !area || !filename) return;

        const showFile = () => {
            filename.textContent = input.files.length
                ? input.files[0].name
                : '';
        };

        input.addEventListener('change', showFile);

        ['dragenter', 'dragover'].forEach((eventName) => {
            area.addEventListener(eventName, (event) => {
                event.preventDefault();
                area.classList.add('is-dragover');
            });
        });

        ['dragleave', 'drop'].forEach((eventName) => {
            area.addEventListener(eventName, (event) => {
                event.preventDefault();
                area.classList.remove('is-dragover');
            });
        });

        area.addEventListener('drop', (event) => {
            if (event.dataTransfer.files.length) {
                const files = event.dataTransfer.files;
                const file = files[0];

                if (!/\.(pdf|doc|docx)$/i.test(file.name)) {
                    filename.textContent = 'Dozwolone formaty: PDF, DOC, DOCX';
                    return;
                }

                if (file.size > 10 * 1024 * 1024) {
                    filename.textContent = 'Maksymalny rozmiar pliku to 10 MB';
                    return;
                }

                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(file);
                input.files = dataTransfer.files;

                showFile();
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
    });
});


