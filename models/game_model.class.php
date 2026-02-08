<?php
/**
 * GameModel
 * Handles CRUD and search operations for games.
 */
class GameModel
{
    /**
     * @var mysqli
     */
    private $db;

    public function __construct()
    {
        // Database::getDatabase() is expected to return a mysqli instance
        $this->db = Database::getDatabase();
        if (method_exists($this->db, 'set_charset')) {
            $this->db->set_charset('utf8mb4');
        }
    }

    /**
     * Get all games with their category name (if available).
     *
     * @return array
     */
    public function getAllGames(): array
    {
        $sql = "SELECT g.game_id,
                       g.title,
                       g.platform,
                       g.price,
                       g.stock,
                       g.description,
                       g.image_url,
                       g.available,
                       g.added_on,
                       g.category_id,       -- added
                       c.name AS category
                FROM games g
                LEFT JOIN categories c ON g.category_id = c.category_id
                ORDER BY g.title ASC";

        $result = $this->db->query($sql);
        if (!$result) {
            return [];
        }

        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();

        return $rows;
    }

    /**
     * Get a single game by id.
     *
     * @param int $id
     * @return array|null
     */
    public function getGameById(int $id): ?array
    {
        $sql = "SELECT g.game_id,
                       g.title,
                       g.platform,
                       g.price,
                       g.stock,
                       g.description,
                       g.image_url,
                       g.available,
                       g.added_on,
                       g.category_id,       -- added (raw id)
                       c.name AS category   -- joined category name
                FROM games g
                LEFT JOIN categories c ON g.category_id = c.category_id
                WHERE g.game_id = ?
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param('i', $id);

        if (!$stmt->execute()) {
            $stmt->close();
            return null;
        }

        $result = $stmt->get_result();
        $row    = $result ? $result->fetch_assoc() : null;

        $stmt->close();

        return $row ?: null;
    }

    /**
     * OR search on title with one or more keywords.
     * If the search string is empty, returns all games.
     *
     * @param string $terms
     * @return array
     */
    public function searchGamesOr(string $terms): array
    {
        $terms = trim($terms);

        if ($terms === '') {
            return $this->getAllGames();
        }

        $keywords = preg_split('/\s+/', $terms);
        $keywords = array_filter($keywords, static function ($k) {
            return $k !== '';
        });

        if (empty($keywords)) {
            return $this->getAllGames();
        }

        $clauses = [];
        $params  = [];
        $types   = '';

        foreach ($keywords as $kw) {
            $clauses[] = 'g.title LIKE ?';
            $params[]  = '%' . $kw . '%';
            $types    .= 's';
        }

        $where = implode(' OR ', $clauses);

        $sql = "SELECT g.game_id,
                       g.title,
                       g.platform,
                       g.price,
                       g.stock,
                       g.description,
                       g.image_url,
                       g.available,
                       g.added_on,
                       g.category_id,      -- added
                       c.name AS category
                FROM games g
                LEFT JOIN categories c ON g.category_id = c.category_id
                WHERE {$where}
                ORDER BY g.title ASC";

        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            return [];
        }

        // bind_param requires references
        $bind = [];
        $bind[] = $types;
        foreach ($params as $k => $val) {
            $bind[] = &$params[$k];
        }
        call_user_func_array([$stmt, 'bind_param'], $bind);

        if (!$stmt->execute()) {
            $stmt->close();
            return [];
        }

        $result = $stmt->get_result();
        $rows   = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

        $stmt->close();

        return $rows;
    }

    /**
     * Get all categories for the Add Game form.
     *
     * @return array
     */
    public function getAllCategories(): array
    {
        $sql = "SELECT category_id, name
                FROM categories
                ORDER BY name ASC";

        $result = $this->db->query($sql);
        if (!$result) {
            return [];
        }

        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();

        return $rows;
    }

    /**
     * Insert a new game.
     *
     * @param array $data
     * @return bool
     */
    public function createGame(array $data): bool
    {
        $sql = "INSERT INTO games
                    (title, platform, category_id, description, image_url, price, stock, available)
                VALUES
                    (?, ?, ?, ?, ?, ?, ?, 1)";

        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $title       = trim($data['title'] ?? '');
        $platform    = trim($data['platform'] ?? '');
        $category_id = (int)($data['category_id'] ?? 0);
        $description = trim($data['description'] ?? '');
        $image_url   = trim($data['image_url'] ?? ''); // from Add Game form
        $price       = isset($data['price']) ? (float)$data['price'] : 0.0;
        $stock       = isset($data['stock']) ? (int)$data['stock'] : 0;

        $stmt->bind_param(
            'ssissdi',
            $title,
            $platform,
            $category_id,
            $description,
            $image_url,
            $price,
            $stock
        );

        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }
}

