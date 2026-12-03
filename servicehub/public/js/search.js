const form = document.querySelector('#search-form');
const results = document.querySelector('#search-results');
const status = document.querySelector('#search-status');

form.addEventListener('submit', async function (event) {

    event.preventDefault();

    status.textContent = 'Loading services...';

    const params = new URLSearchParams(new FormData(form));
    const url = 'services.php?' + params.toString();

    try {

        const response = await fetch(url);

        if (!response.ok) {
            throw new Error('Search failed');
        }

        const html = await response.text();

        const page = new DOMParser().parseFromString(
            html, 'text/html'
        );

        const newResults = page.querySelector('#search-results');

        if (!newResults) {
            throw new Error('Results not found');
        }

        results.replaceChildren(...newResults.childNodes);

        history.replaceState(null, '', url);

        status.textContent = 'Search completed.';

    } catch (error) {

        status.textContent = 'Unable to load services. Please try again.';

        console.error(error);
    }
});