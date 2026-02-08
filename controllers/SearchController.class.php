<?php
/**
 * SearchController
 * Returns JSON search results for AJAX search and suggestions.
 */
class SearchController extends Controller
{
    /**
     * @var GameModel
     */
    private $model;

    public function __construct()
    {
        $this->model = new GameModel();
    }

    /**
     * /search/index
     * Accepts:
     *   q    - search terms (string, optional)
     *
     * Returns: JSON array of game rows.
     */
    public function index()
    {
        header('Content-Type: application/json; charset=utf-8');

        $q = isset($_GET['q']) ? trim($_GET['q']) : '';

        $games = $this->model->searchGamesOr($q);

        echo json_encode(
            $games,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );
        exit;
    }
}
