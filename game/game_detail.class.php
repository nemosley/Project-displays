<?php
/**
 * GameDetail view – NO IMAGE DISPLAY, Category is clickable.
 */
class GameDetail extends View
{
    public function display(array $game): void
    {
        $title       = $game['title']       ?? 'Game Detail';
        $platform    = $game['platform']    ?? '';
        $category    = $game['category']    ?? '';        // category name (joined)
        $category_id = $game['category_id'] ?? null;      // raw category id
        $price       = $game['price']       ?? 0;
        $stock       = $game['stock']       ?? 0;
        $description = $game['description'] ?? '';

        $this->header($title);
        ?>

        <div class="detail-layout" style="max-width:900px;margin:0 auto;padding:32px 24px;">

            <div class="detail-info" style="width:100%;">
                <h1><?= htmlspecialchars($title) ?></h1>

                <div class="detail-meta">
                    <p><strong>Platform:</strong> <?= htmlspecialchars($platform) ?></p>

                    <p><strong>Category:</strong>
                        <?php if (!empty($category_id)): ?>
                            <a href="<?= htmlspecialchars(BASE_URL . 'index.php?url=category/detail/' . (int)$category_id) ?>">
                                <?= htmlspecialchars($category) ?>
                            </a>
                        <?php else: ?>
                            <?= htmlspecialchars($category) ?>
                        <?php endif; ?>
                    </p>

                    <p><strong>Price:</strong> $<?= number_format((float)$price, 2) ?></p>
                    <p><strong>Stock:</strong> <?= (int)$stock ?> available</p>
                </div>

                <div class="detail-description" style="margin-top:16px;">
                    <strong>Description:</strong><br>
                    <?= nl2br(htmlspecialchars($description)) ?>
                </div>

                <div class="detail-back" style="margin-top:24px;">
                    <a href="<?= htmlspecialchars(BASE_URL . 'index.php?url=game/index') ?>">
                        ← Back to Inventory
                    </a>
                </div>
            </div>

        </div>

        <?php
        $this->footer();
    }
}
