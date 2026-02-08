<?php
/**
 * Author: Nevaeh Mosley
 * File: category_controller.class.php
 * Description: Controller for the Category object (list + detail).
 */

/**
 * Manual requires so we don’t depend on Composer being updated.
 * These paths are relative to the /controllers folder.
 */
class CategoryController
{
    /**
     * @var CategoryModel
     */
    private CategoryModel $category_model;

    public function __construct()
    {
        // Autoloader will handle loading CategoryModel
        $this->category_model = new CategoryModel();
    }

    /**
     * Route: /category/index
     * Show list of all categories.
     */
    public function index(): void
    {
        $categories = $this->category_model->getAllCategories();

        // Autoloader will handle loading CategoryIndex view class
        $view = new CategoryIndex();
        $view->display($categories);
    }

    /**
     * Route: /category/detail/{id}
     * Show a single category and its games.
     *
     * @param mixed $id
     */
    public function detail($id): void
    {
        $id = (int)$id;

        $category = $this->category_model->getCategoryById($id);
        if (!$category) {
            echo "<div style='padding:20px;text-align:center;'>Category not found.</div>";
            return;
        }

        $games = $this->category_model->getGamesForCategory($id);

        $view = new CategoryDetail();
        $view->display($category, $games);
    }
}
