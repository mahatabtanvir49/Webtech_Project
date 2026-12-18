// The same form works as a normal GET request without JavaScript.
const finder = document.getElementById('finder');
if (finder) {
    const list = document.getElementById('collection');
    const countLabel = document.getElementById('matches');
    let pending, timer;
    function refresh(delay) {
        clearTimeout(timer);
        pending?.abort();
        timer = setTimeout(async () => {
            const request = new AbortController();
            pending = request;
            const params = new URLSearchParams(new FormData(finder));
            params.set('page', 'catalog-search');
            list.setAttribute('aria-busy', 'true');
            try {
                const response = await fetch('?' + params, {signal: request.signal});
                if (!response.ok) throw new Error('Search unavailable');
                const data = await response.json();
                if (request.signal.aborted) return;
                // Only markup from view/cards.php, which escapes all database values.
                list.innerHTML = data.html;
                countLabel.textContent = data.count + (data.count === 1 ? ' result' : ' results');
                params.set('page', 'catalog');
                history.replaceState(null, '', '?' + params);
            } catch (error) {
                if (!request.signal.aborted) finder.submit();
            } finally {
                if (request === pending) list.removeAttribute('aria-busy');
            }
        },delay);
    }
    finder.elements.q.addEventListener('input', () => refresh(220));
    finder.querySelectorAll('select').forEach(select => select.addEventListener('change', () => refresh(0)));
    finder.addEventListener('submit', event => {
        event.preventDefault();
        refresh(0);
    });
}
