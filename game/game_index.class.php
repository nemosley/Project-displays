<?php
/**
 * Author: Charley Corneil (updated by Nevaeh)
 * File: game_index.class.php
 * Description: View to present all products (games inventory) as cards with bordered header and footer.
 */
class GameIndex extends View
{
    public function display(array $games): void
    {
        $this->header("Games Inventory");
        ?>

        <div class="page-shell">
            <!-- Header -->
            <div class="inventory-header">
                <div class="inventory-header-left">
                    <h1>🎮 Game Inventory</h1>
                    <p>Browse our collection of games across platforms and genres.</p>
                </div>

                <!-- Categories + Add Game buttons -->
                <div class="inventory-header-right">
                    <!-- Categories button -->
                    <a href="<?= htmlspecialchars(BASE_URL . 'index.php?url=category/index') ?>"
                       class="category-btn">
                        Categories
                    </a>

                    <!-- Existing Add Game button -->
                    <a href="<?= htmlspecialchars(BASE_URL . 'index.php?url=game/add') ?>" class="add-game-btn">
                        + Add Game
                    </a>
                </div>
            </div>

            <!-- SEARCH BAR UNDER HEADER -->
            <div class="search-bar" role="search">
                <label for="q" class="search-label">
                    Search games by title
                </label>

                <div class="search-row">
                    <input id="q"
                           name="q"
                           type="text"
                           aria-label="Search games"
                           placeholder="Search games..."
                           autocomplete="off" />
                    <button id="search-btn" type="button">Search</button>

                    <!-- AUTOSUGGESTION DROPDOWN -->
                    <div id="suggest-box" class="suggestions" aria-live="polite" role="listbox"></div>
                </div>
            </div>

            <!-- Game Cards -->
            <div class="middle-row" id="card-list">
                <?php if (empty($games)): ?>
                    <p style="text-align:center;">No games found.</p>
                <?php else: ?>
                    <div class="card-container" aria-live="polite">
                        <?php foreach ($games as $game):
                            // Prepare safe values for display and data attributes
                            $rawTitle    = $game['title'] ?? 'Untitled';
                            $rawPlatform = $game['platform'] ?? 'Unknown';
                            $rawCategory = $game['category'] ?? $this->inferGenre($game['title'] ?? '');
                            $title       = htmlspecialchars($rawTitle);
                            $platform    = htmlspecialchars($rawPlatform);
                            $category    = htmlspecialchars($rawCategory);
                            $price       = isset($game['price']) ? number_format((float)$game['price'], 2) : '0.00';
                            $stock       = isset($game['stock']) ? (int)$game['stock'] : 0;
                            $gameId      = (int)($game['game_id'] ?? 0);
                            $image_url   = $game['image_url'] ?? '';

                            // Lowercased, escaped values for data attributes (client-side matching)
                            $dataTitle    = htmlspecialchars(strtolower($rawTitle), ENT_QUOTES | ENT_SUBSTITUTE);
                            $dataPlatform = htmlspecialchars(strtolower($rawPlatform), ENT_QUOTES | ENT_SUBSTITUTE);
                            $dataCategory = htmlspecialchars(strtolower($rawCategory), ENT_QUOTES | ENT_SUBSTITUTE);
                            ?>
                            <div class="game-card"
                                 data-title="<?= $dataTitle ?>"
                                 data-platform="<?= $dataPlatform ?>"
                                 data-category="<?= $dataCategory ?>">

                                <!-- Image area -->
                                <div class="game-card-image">
                                    <?php if (!empty($image_url)): ?>
                                        <img src="<?= htmlspecialchars($image_url) ?>"
                                             alt="<?= $title ?>">
                                    <?php else: ?>
                                        <div class="game-card-placeholder">
                                            Game Image
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Text details -->
                                <h3><?= $title ?></h3>
                                <p><strong>Platform:</strong> <?= $platform ?></p>
                                <p><strong>Category:</strong> <?= $category ?></p>
                                <p><strong>Price:</strong> $<?= $price ?></p>
                                <p><strong>Stock:</strong> <?= $stock ?> available</p>

                                <a href="<?= htmlspecialchars(BASE_URL . 'index.php?url=game/detail/' . $gameId) ?>"
                                   class="details-btn">
                                    View Details
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- AJAX autosuggestion script -->
        <script src="<?= htmlspecialchars(BASE_URL . 'public/js/ajax_autosuggestion.js') ?>"></script>

        <!-- Client-side filtering -->
        <script>
            (function () {
                const input = document.getElementById('q');
                const cardContainer = document.querySelector('.card-container');
                if (!input || !cardContainer) return;

                const cards = Array.from(cardContainer.querySelectorAll('.game-card'));
                const DEBOUNCE_MS = 180;
                let debounceId = null;

                function tokensFromQuery(q) {
                    return q
                        .toLowerCase()
                        .split(/\s+/)
                        .map(t => t.trim())
                        .filter(Boolean);
                }

                function cardMatches(card, tokens) {
                    if (!tokens.length) return true;
                    const title = card.dataset.title || '';
                    const platform = card.dataset.platform || '';
                    const category = card.dataset.category || '';
                    return tokens.some(tok =>
                        title.includes(tok) || platform.includes(tok) || category.includes(tok)
                    );
                }

                function updateFilter() {
                    const q = input.value.trim();
                    const tokens = tokensFromQuery(q);

                    if (!tokens.length) {
                        cards.forEach(c => c.classList.remove('hidden'));
                        return;
                    }

                    cards.forEach(card => {
                        if (cardMatches(card, tokens)) {
                            card.classList.remove('hidden');
                        } else {
                            card.classList.add('hidden');
                        }
                    });
                }

                input.addEventListener('input', () => {
                    clearTimeout(debounceId);
                    debounceId = setTimeout(updateFilter, DEBOUNCE_MS);
                });

                input.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        clearTimeout(debounceId);
                        updateFilter();
                    }
                });

                const searchBtn = document.getElementById('search-btn');
                if (searchBtn) {
                    searchBtn.addEventListener('click', () => {
                        clearTimeout(debounceId);
                        updateFilter();
                    });
                }

                window.__gameFilter = {
                    run: updateFilter,
                    setQuery: (q) => { input.value = q; updateFilter(); }
                };
            })();
        </script>

        <?php
        $this->footer();
    }

    /**
     * Fallback genre names for hard-coded demo records
     * if a category name was not joined from the database.
     */
    private function inferGenre(string $title): string
    {
        $genres = [
            'Eclipse Vanguard'   => 'Action RPG',
            'Mythborne Odyssey'  => 'Multiplayer Online',
            'Street League 24'   => 'Sports / Skateboarding',
            'Apex Velocity'      => 'Combat Racing',
            'Mindshift'          => 'Psychological Thriller',
            'Crimson Rift'       => 'Fantasy RPG',
            "Tactician's Oath"   => 'Tactical RPG'
        ];

        return $genres[$title] ?? 'Genre Pending';
    }
}


