// ajax_autosuggestion.js - XMLHttpRequest version for your project11
(function () {
    var xhr = null;
    var input = document.getElementById('q');
    var suggestBox = document.getElementById('suggest-box');

    if (!input || !suggestBox) return;

    var debounceTimer = null;
    var activeIndex = -1;
    var items = [];

    function escapeHtml(s) {
        return String(s).replace(/[&<>"']/g, function (m) {
            return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'})[m];
        });
    }

    function clearSuggestions() {
        suggestBox.innerHTML = '';
        suggestBox.style.display = 'none';
        items = [];
        activeIndex = -1;
    }

    function renderSuggestions(games) {
        if (!Array.isArray(games) || games.length === 0) {
            clearSuggestions();
            return;
        }

        items = games;
        activeIndex = -1;

        var html = '';
        for (var i = 0; i < games.length; i++) {
            var g = games[i];
            var title = escapeHtml(g.title || '');
            var id = g.game_id || g.id || '';
            html += '<div class="suggest-item" data-id="' + id + '" data-index="' + i + '">' +
                title + '</div>';
        }

        suggestBox.innerHTML = html;
        suggestBox.style.display = 'block';
    }

    function fetchSuggestions(query) {
        if (query.trim() === '') {
            clearSuggestions();
            return;
        }

        // Abort previous request
        if (xhr && xhr.readyState !== 4) {
            try { xhr.abort(); } catch (e) {}
        }

        // IMPORTANT: plain relative URL, NO PHP HERE
        var url = 'index.php?url=search/index&q=' + encodeURIComponent(query);

        xhr = new XMLHttpRequest();
        xhr.open('GET', url, true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

        xhr.onreadystatechange = function () {
            if (xhr.readyState !== 4) return;
            if (xhr.status === 200) {
                try {
                    var data = JSON.parse(xhr.responseText);
                    renderSuggestions(data);
                } catch (e) {
                    clearSuggestions();
                    console.error('Invalid JSON from search endpoint', xhr.responseText);
                }
            } else {
                clearSuggestions();
            }
        };

        xhr.send(null);
    }

    // Debounced input handler
    input.addEventListener('input', function () {
        if (debounceTimer) clearTimeout(debounceTimer);
        debounceTimer = setTimeout(function () {
            fetchSuggestions(input.value);
        }, 200);
    });

    // Click on suggestion -> go to detail
    suggestBox.addEventListener('click', function (e) {
        var item = e.target.closest('.suggest-item');
        if (!item) return;
        var id = item.getAttribute('data-id');
        if (id) {
            // IMPORTANT: plain relative URL, NO PHP HERE
            window.location.href = 'index.php?url=game/detail/' + id;
        }
    });

    // Keyboard navigation
    input.addEventListener('keydown', function (e) {
        if (!items.length) return;

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            if (activeIndex < items.length - 1) activeIndex++;
            updateActive();
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            if (activeIndex > 0) activeIndex--;
            updateActive();
        } else if (e.key === 'Enter') {
            if (activeIndex >= 0 && items[activeIndex]) {
                var id = items[activeIndex].game_id || items[activeIndex].id;
                if (id) {
                    window.location.href = 'index.php?url=game/detail/' + id;
                }
            }
        }
    });

    function updateActive() {
        var nodes = suggestBox.querySelectorAll('.suggest-item');
        nodes.forEach(function (n) { n.style.background = ''; });
        if (activeIndex >= 0 && nodes[activeIndex]) {
            nodes[activeIndex].style.background = '#F5DEB3';
            input.value = nodes[activeIndex].textContent;
        }
    }

    // Hide suggestions when clicking outside
    document.addEventListener('click', function (e) {
        if (!suggestBox.contains(e.target) && e.target !== input) {
            clearSuggestions();
        }
    });
})();
