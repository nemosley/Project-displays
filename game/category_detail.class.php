<?php
/**
 *Author:Nevaeh Mosley
 *Date:12/11/2025
 *File:category_detail.class.php
 *Description
 */

class CategoryDetail extends View
{
    /**
     * @param array $category single category row
     * @param array $games    games that belong to this category
     */
    public function display(array $category, array $games): void
    {
        $name = $category['name'] ?? 'Category';
        $this->header("Category: " . $name);
        ?>
        <div class="page-shell">
            <h1><?= htmlspecialchars($name) ?></h1>

            <?php if (!empty($category['description'])): ?>
                <p><?= htmlspecialchars($category['description']) ?></p>
            <?php endif; ?>

            <h2 style="margin-top:24px;">Games in this category</h2>

            <?php if (empty($games)): ?>
                <p>No games have been assigned to this category yet.</p>
            <?php else: ?>
                <table class="category-games-table">
                    <thead>
                    <tr>
                        <th>Title</th>
                        <th>Platform</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($games as $g): ?>
                        <tr>
                            <td><?= htmlspecialchars($g['title']) ?></td>
                            <td><?= htmlspecialchars($g['platform']) ?></td>
                            <td>$<?= number_format((float)$g['price'], 2) ?></td>
                            <td><?= (int)$g['stock'] ?></td>
                            <td>
                                <a href="<?= htmlspecialchars(BASE_URL . 'index.php?url=game/detail/' . (int)$g['game_id']) ?>">
                                    View Game
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

            <p style="margin-top: 24px;">
                <a href="<?= htmlspecialchars(BASE_URL . 'index.php?url=category/index') ?>">← Back to Categories</a>
                &nbsp;|&nbsp;
                <a href="<?= htmlspecialchars(BASE_URL . 'index.php?url=game/index') ?>">Back to Game Inventory</a>
            </p>
        </div>
        <?php
        $this->footer();
    }
}
