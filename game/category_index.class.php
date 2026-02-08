<?php
/**
 * Author: Nevaeh Mosley
 * File: category_index.class.php
 * Description: List of categories (names only).
 */

class CategoryIndex extends View
{
    /**
     * @param array $categories list of category rows
     */
    public function display(array $categories): void
    {
        $this->header("Categories");
        ?>
        <div class="page-shell">
            <h1>Categories</h1>
            <p>Browse game categories.</p>

            <?php if (empty($categories)): ?>
                <p>No categories found.</p>
            <?php else: ?>
                <ul class="category-list">
                    <?php foreach ($categories as $cat): ?>
                        <li class="category-item">
                            <a href="<?= htmlspecialchars(BASE_URL . 'index.php?url=category/detail/' . (int)$cat['category_id']) ?>">
                                <?= htmlspecialchars($cat['name']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <p style="margin-top: 24px;">
                <a href="<?= htmlspecialchars(BASE_URL . 'index.php?url=game/index') ?>">
                    ← Back to Game Inventory
                </a>
            </p>
        </div>
        <?php
        $this->footer();
    }
}

