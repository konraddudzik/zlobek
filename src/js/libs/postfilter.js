import $ from 'jquery';


document.addEventListener('DOMContentLoaded', () => {

    const input = document.querySelector('.search-form__input');
    const suggestions = document.querySelector('.search-form__suggestions');

    if (!input || !suggestions) return;

    let timeout;
    let controller;

    input.addEventListener('input', () => {
        clearTimeout(timeout);

        const term = input.value.trim();

        if (term.length < 3) {
            suggestions.innerHTML = '';
            suggestions.hidden = true;
            return;
        }

        timeout = setTimeout(async () => {

            if (controller) controller.abort();
            controller = new AbortController();

            const params = new URLSearchParams({
                action: 'posts_autocomplete',
                term: term,
                nonce: postsAutocomplete.nonce
            });

            try {

                const response = await fetch(
                    `${postsAutocomplete.ajaxurl}?${params}`,
                    { signal: controller.signal }
                );

                const data = await response.json();

                suggestions.innerHTML = '';

                if (!data.success || !data.data.length) {
                    suggestions.hidden = true;
                    return;
                }

                data.data.forEach(item => {

                    const link = document.createElement('a');

                    link.className = 'search-form__suggestion';
                    link.href = item.url;
                    link.textContent = item.title;

                    suggestions.appendChild(link);

                });

                suggestions.hidden = false;

            } catch (error) {
                if (error.name !== 'AbortError') {
                    console.error(error);
                }
            }

        }, 300);

    });

    document.addEventListener('click', event => {
        if (!event.target.closest('.search-form')) {
            suggestions.hidden = true;
        }
    });

});
