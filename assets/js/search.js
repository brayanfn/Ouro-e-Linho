const input = document.getElementById('searchInput');
const results = document.getElementById('searchResults');

if (input && results) {

    const baseUrl = input.dataset.baseUrl;
    let timer;

    function hideResults() {
        results.hidden = true;
        results.innerHTML = '';
    }

    function showResults(products) {
        results.innerHTML = '';

        if (products.length === 0) {
            hideResults();
            return;
        }

        products.forEach(function (product) {
            const link = document.createElement('a');
            link.href = baseUrl + '/pages/product.php?id=' + product.id;
            link.textContent = product.name;
            link.className = 'd-block px-3 py-2 text-decoration-none';
            results.appendChild(link);
        });

        results.hidden = false;
    }

    async function searchProducts(term) {
        try {
            const url = baseUrl + '/pages/search-suggest.php?q=' + encodeURIComponent(term);
            const response = await fetch(url);
            const products = await response.json();

            if (input.value.trim() !== term) {
                return;
            }

            showResults(products);
        } catch (error) {
            hideResults();
        }
    }

    input.addEventListener('input', function () {
        clearTimeout(timer);

        const term = input.value.trim();

        if (term.length < 2) {
            hideResults();
            return;
        }

        timer = setTimeout(function () {
            searchProducts(term);
        }, 250);
    });

    document.addEventListener('click', function (event) {
        if (!input.contains(event.target) && !results.contains(event.target)) {
            hideResults();
        }
    });
}