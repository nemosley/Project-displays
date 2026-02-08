<?php
/**
 * Author: Nevaeh Mosley
 * Date: 12/11/2025
 * File: category_model.class.php
 * Description: Handles retrieval of categories and the games in each category.
 */
class CategoryModel
{
    /**
     * @var mysqli
     */
    private mysqli $db;

    public function __construct()
    {
        // Database::getDatabase() should return a mysqli connection
        $this->db = Database::getDatabase();

        if (method_exists($this->db, 'set_charset')) {
            $this->db->set_charset('utf8mb4');
        }
    }

    /**
     * Get all categories for the list page.
     *
     * @return array
     */
    public function getAllCategories(): array
    {
        $sql = "SELECT category_id, name, description, created_at
                FROM categories
                ORDER BY name ASC";

        $result = $this->db->query($sql);
        if (!$result) {
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Get one category by id for the detail page.
     *
     * @param int $id
     * @return array|null
     */
    public function getCategoryById(int $id): ?array
    {
        $sql = "SELECT category_id, name, description, created_at
                FROM categories
                WHERE category_id = ?";

        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;

        $stmt->close();

        return $row ?: null;
    }

    /**
     * Get all games that belong to a category.
     *
     * @param int $categoryId
     * @return array
     */
    public function getGamesForCategory(int $categoryId): array
    {
        $sql = "SELECT game_id, title, platform, price, stock
                FROM games
                WHERE category_id = ?
                ORDER BY title ASC";

        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            return [];
        }

        $stmt->bind_param("i", $categoryId);
        $stmt->execute();

        $res  = $stmt->get_result();
        $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];

        $stmt->close();

        return $rows;
    }
}
