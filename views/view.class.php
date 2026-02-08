<?php
/**
 * Base View class providing header and footer methods.
 * ALL other view classes (GameIndex, GameDetail, AddGame, etc.)
 * must extend this class.
 */

class View
{
    /**
     * Page header
     */
    public function header($title = 'Final Project')
    {
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?= htmlspecialchars($title) ?></title>

            <!-- Main stylesheet -->
            <link rel="stylesheet" href="<?= BASE_URL ?>public/css/style.css">
        </head>

        <body>
        <div class="container">
        <?php
    }

    /**
     * Page footer
     */
    public function footer()
    {
        ?>
        </div> <!-- /container -->
        </body>
        </html>
        <?php
    }
}