<?php
/**
 * AddGame views – admin-only page to add a new game.
 * Styling only – your controller / model logic does not change.
 */
class AddGame extends View
{
    /**
     * @param array $categories list of category rows ['category_id' => ..., 'name' => ...]
     * @param array $errors     list of error messages (strings)
     * @param array $old        previous form values
     */
    public function display(array $categories, array $errors = [], array $old = []): void
    {
        // Safely pull old values
        $title       = isset($old['title']) ? (string)$old['title'] : '';
        $platform    = isset($old['platform']) ? (string)$old['platform'] : '';
        $category_id = isset($old['category_id']) ? (int)$old['category_id'] : 0;
        $description = isset($old['description']) ? (string)$old['description'] : '';
        $price       = isset($old['price']) ? (string)$old['price'] : '';
        $stock       = isset($old['stock']) ? (string)$old['stock'] : '';
        $image_url   = isset($old['image_url']) ? (string)$old['image_url'] : '';

        $this->header("Add New Game");
        ?>

        <!-- Page-level styling, scoped to Add Game -->
        <style>
            .add-game-page {
                background: #f4f5fb;
                min-height: calc(100vh - 120px);
                padding: 32px 16px 48px;
                box-sizing: border-box;
            }

            /* Slightly narrower shell so the form feels smaller */
            .add-game-shell {
                max-width: 600px; /* was 720px */
                margin: 0 auto;
            }

            .add-game-card {
                background: #ffffff;
                border-radius: 16px;
                padding: 22px 24px 26px; /* was 28px 32px 32px */
                box-shadow: 0 14px 32px rgba(15, 23, 42, 0.14);
                border: 1px solid #e2e8f0;
            }

            .add-game-header {
                margin-bottom: 10px;
            }

            .add-game-header h1 {
                margin: 0 0 4px;
                font-size: 24px;   /* was 28px */
                font-weight: 700;
            }

            .add-game-subtitle {
                margin: 0;
                font-size: 14px;   /* slightly smaller */
                color: #4b5563;
            }

            .admin-badge {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                margin: 14px 0 20px;
                padding: 6px 14px;
                border-radius: 999px;
                background: linear-gradient(135deg, #2563eb, #4f46e5);
                color: #ffffff;
                font-size: 13px;
                font-weight: 600;
            }

            .admin-badge-icon {
                font-size: 15px;
            }

            .add-game-form-row {
                margin-bottom: 14px; /* tighter vertical spacing */
            }

            .add-game-form-row label {
                display: block;
                font-weight: 600;
                margin-bottom: 5px;
                font-size: 14px;
            }

            .add-game-form-row label span.required {
                color: #e11d48;
            }

            .add-game-input,
            .add-game-select,
            .add-game-textarea {
                width: 100%;
                box-sizing: border-box;
                border-radius: 10px;
                border: 1px solid #cbd5e1;
                padding: 8px 10px;          /* a bit smaller */
                font-size: 14px;
                font-family: inherit;
                outline: none;
                transition: border-color 0.15s ease, box-shadow 0.15s ease;
                background-color: #f9fafb;
            }

            .add-game-input:focus,
            .add-game-select:focus,
            .add-game-textarea:focus {
                border-color: #2563eb;
                box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.18);
                background-color: #ffffff;
            }

            .add-game-textarea {
                min-height: 110px;
                resize: vertical;
            }

            .add-game-actions {
                display: flex;
                align-items: center;
                gap: 12px;
                margin-top: 6px;
            }

            .btn-primary {
                border: none;
                border-radius: 999px;
                padding: 8px 20px;
                font-size: 14px;
                font-weight: 600;
                background: linear-gradient(135deg, #2563eb, #1d4ed8);
                color: #ffffff;
                cursor: pointer;
                transition: transform 0.1s ease, box-shadow 0.1s ease, background 0.15s ease;
            }

            .btn-primary:hover {
                box-shadow: 0 8px 22px rgba(37, 99, 235, 0.32);
                transform: translateY(-1px);
            }

            .btn-primary:active {
                transform: translateY(0);
                box-shadow: none;
            }

            .link-cancel {
                font-size: 14px;
                text-decoration: none;
                color: #6b21a8;
                font-weight: 500;
            }

            .link-cancel:hover {
                text-decoration: underline;
            }

            .add-game-errors {
                margin-bottom: 14px;
                padding: 8px 10px;
                border-radius: 12px;
                background: #fef2f2;
                border: 1px solid #fecaca;
                color: #b91c1c;
                font-size: 13px;
            }

            .add-game-errors ul {
                margin: 0;
                padding-left: 18px;
            }

            @media (max-width: 640px) {
                .add-game-card {
                    padding: 18px 16px 22px;
                }

                .add-game-header h1 {
                    font-size: 22px;
                }
            }
        </style>

        <div class="add-game-page">
            <div class="add-game-shell">
                <div class="add-game-card">

                    <div class="add-game-header">
                        <h1>Add New Game</h1>
                        <p class="add-game-subtitle">
                            Admin page for adding a new game to the inventory.
                        </p>
                    </div>

                    <div class="admin-badge">
                        <span class="admin-badge-icon">🔒</span>
                        <span>Admin Mode: MaryJane</span>
                    </div>

                    <?php if (!empty($errors)): ?>
                        <div class="add-game-errors">
                            <strong>Please fix the following:</strong>
                            <ul>
                                <?php foreach ($errors as $err): ?>
                                    <li><?= htmlspecialchars($err) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="post"
                          action="<?= htmlspecialchars(BASE_URL . 'index.php?url=game/add') ?>">

                        <div class="add-game-form-row">
                            <label for="title">
                                Title <span class="required">*</span>
                            </label>
                            <input type="text"
                                   id="title"
                                   name="title"
                                   class="add-game-input"
                                   value="<?= htmlspecialchars($title) ?>"
                                   required>
                        </div>

                        <div class="add-game-form-row">
                            <label for="platform">
                                Platform <span class="required">*</span>
                            </label>
                            <select id="platform"
                                    name="platform"
                                    class="add-game-select"
                                    required>
                                <option value="">-- Choose platform --</option>
                                <?php
                                $platformOptions = ['PS5', 'Xbox', 'Switch', 'PC'];
                                foreach ($platformOptions as $opt):
                                    $selected = ($platform === $opt) ? 'selected' : '';
                                    ?>
                                    <option value="<?= htmlspecialchars($opt) ?>" <?= $selected ?>>
                                        <?= htmlspecialchars($opt) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="add-game-form-row">
                            <label for="category_id">
                                Category <span class="required">*</span>
                            </label>
                            <select id="category_id"
                                    name="category_id"
                                    class="add-game-select"
                                    required>
                                <option value="">-- Choose category --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <?php
                                    $id   = (int)$cat['category_id'];
                                    $name = (string)$cat['name'];
                                    $selected = ($id === $category_id) ? 'selected' : '';
                                    ?>
                                    <option value="<?= $id ?>" <?= $selected ?>>
                                        <?= htmlspecialchars($name) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="add-game-form-row">
                            <label for="description">Description</label>
                            <textarea id="description"
                                      name="description"
                                      class="add-game-textarea"><?= htmlspecialchars($description) ?></textarea>
                        </div>

                        <!-- NEW: Image URL field -->
                        <div class="add-game-form-row">
                            <label for="image_url">Image URL</label>
                            <input type="url"
                                   id="image_url"
                                   name="image_url"
                                   class="add-game-input"
                                   value="<?= htmlspecialchars($image_url) ?>">
                        </div>

                        <div class="add-game-form-row">
                            <label for="price">
                                Price ($) <span class="required">*</span>
                            </label>
                            <input type="number"
                                   step="0.01"
                                   min="0"
                                   id="price"
                                   name="price"
                                   class="add-game-input"
                                   value="<?= htmlspecialchars($price) ?>"
                                   required>
                        </div>

                        <div class="add-game-form-row">
                            <label for="stock">
                                Stock <span class="required">*</span>
                            </label>
                            <input type="number"
                                   min="0"
                                   id="stock"
                                   name="stock"
                                   class="add-game-input"
                                   value="<?= htmlspecialchars($stock) ?>"
                                   required>
                        </div>

                        <div class="add-game-actions">
                            <button type="submit" class="btn-primary">
                                Save Game
                            </button>

                            <a href="<?= htmlspecialchars(BASE_URL . 'index.php?url=game/index') ?>"
                               class="link-cancel">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <?php
        $this->footer();
    }
}

