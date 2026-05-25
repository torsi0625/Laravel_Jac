document.addEventListener('DOMContentLoaded', function () {
    var tbody = document.querySelector('table tbody');
    var form = document.getElementById('search-studenti-form');

    if (!tbody || !form) {
        return;
    }

    function replaceTableBody(html) {
        tbody.innerHTML = html;
    }

    function fetchSnippet(url) {
        return fetch(url, {
            method: 'GET',
            headers: {
                'Accept': 'text/html'
            }
        }).then(function (response) {
            if (!response.ok) {
                throw new Error('HTTP error ' + response.status);
            }
            return response.text();
        });
    }

    function loadSnippet() {
        var ricerca = document.querySelector('input[name="ricerca"]').value || '';
        var url = '/api/snippet';

        if (ricerca.trim() !== '') {
            url += '?ricerca=' + encodeURIComponent(ricerca.trim());
        }

        fetchSnippet(url)
            .then(function (html) {
                replaceTableBody(html);
            })
            .catch(function (error) {
                console.error('Errore durante il caricamento dello snippet:', error);
            });
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        loadSnippet();
    });
});
