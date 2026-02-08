<?php
/**
 * GameController
 * Handles list, detail, and create (add game) actions.
 */
class GameController extends Controller
{
    /**
     * @var GameModel
     */
    private $model;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->model = new GameModel();
    }

    /**
     * Require admin role for create actions.
     */
    private function requireAdmin(): void
    {
        if (empty($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header('HTTP/1.1 403 Forbidden');
            echo "<h2 style='color:red;text-align:center;margin-top:30px;'>Access denied. Admins only.</h2>";
            exit;
        }
    }

    /**
     * GET /game/index
     * Show inventory as cards.
     */
    public function index(): void
    {
        $games = $this->model->getAllGames();

        $view = new GameIndex();
        // GameIndex::display() should call header() and footer() internally
        $view->display($games);
    }

    /**
     * GET /game/detail/{id}
     * Show one game.
     *
     * @param int $id
     */
    public function detail($id): void
    {
        $id   = (int)$id;
        $game = $this->model->getGameById($id);

        if (!$game) {
            $view = new View();
            $view->header('Game Not Found');
            echo "<p style='padding:1rem;'>The requested game could not be found.</p>";
            $view->footer();
            return;
        }

        $view = new GameDetail();
        // GameDetail::display() should call header() and footer() internally
        $view->display($game);
    }

    /**
     * GET + POST /game/add
     * Show and process the Add Game form.
     * Admin only.
     */
    public function add(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleAddPost();
        } else {
            $this->showAddForm();
        }
    }

    /**
     * Render the Add Game form.
     *
     * @param array $errors
     * @param array $old
     */
    private function showAddForm(array $errors = [], array $old = []): void
    {
        $categories = $this->model->getAllCategories();

        $view = new AddGame();
        $view->display($categories, $errors, $old);
    }

    /**
     * Handle POST submission for Add Game.
     * Admin only (checked in add()).
     */
    private function handleAddPost(): void
    {
        $title       = trim($_POST['title'] ?? '');
        $platform    = trim($_POST['platform'] ?? '');
        $category_id = (int)($_POST['category_id'] ?? 0);
        $description = trim($_POST['description'] ?? '');
        $price       = trim($_POST['price'] ?? '');
        $stock       = trim($_POST['stock'] ?? '');
        // NEW: image URL from form (optional)
        $image_url   = trim($_POST['image_url'] ?? '');

        $errors = [];

        if ($title === '') {
            $errors[] = 'Title is required.';
        }
        if ($platform === '') {
            $errors[] = 'Platform is required.';
        }
        if ($category_id <= 0) {
            $errors[] = 'Category is required.';
        }
        if ($price === '' || !is_numeric($price) || (float)$price < 0) {
            $errors[] = 'Price must be a non-negative number.';
        }
        if ($stock === '' || !ctype_digit((string)$stock)) {
            $errors[] = 'Stock must be a whole number 0 or greater.';
        }
        // Optional: very light URL validation (only if not empty)
        if ($image_url !== '' && !filter_var($image_url, FILTER_VALIDATE_URL)) {
            $errors[] = 'Image URL must be a valid URL.';
        }

        $old = [
            'title'       => $title,
            'platform'    => $platform,
            'category_id' => $category_id,
            'description' => $description,
            'price'       => $price,
            'stock'       => $stock,
            'image_url'   => $image_url, // keep value on validation error
        ];

        // If validation failed, redisplay form with errors and old input
        if (!empty($errors)) {
            $this->showAddForm($errors, $old);
            return;
        }

        // Insert into DB, now including image_url
        $ok = $this->model->createGame([
            'title'       => $title,
            'platform'    => $platform,
            'category_id' => $category_id,
            'description' => $description,
            'image_url'   => $image_url,
            'price'       => (float)$price,
            'stock'       => (int)$stock,
        ]);

        if ($ok) {
            // Redirect to index to avoid resubmission
            header('Location: ' . BASE_URL . 'index.php?url=game/index');
            exit;
        }

        $errors[] = 'There was a problem saving the game. Please try again.';
        $this->showAddForm($errors, $old);
    }
}
