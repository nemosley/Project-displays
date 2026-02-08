<?php
/**
 * UserController
 * Routes:
 *   index.php?url=user/login
 *   index.php?url=user/loginSubmit
 *   index.php?url=user/logout
 */
class UserController extends Controller
{
    /** @var UserModel */
    private $model;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->model = new UserModel();
    }

    public function login(): void
    {
        $view = new LoginView();
        $view->display(null);
    }

    public function loginSubmit(): void
    {
        // Must be POST for credentials
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "index.php?url=user/login");
            exit;
        }

        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $user = $this->model->authenticate($username, $password);

        if ($user === null) {
            // No session set on failure
            $view = new LoginView();
            $view->display("Incorrect username or password.");
            return;
        }

        // Successful login
        session_regenerate_id(true);
        $_SESSION['user_id']  = (int)$user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'] ?? 'user';

        header("Location: " . BASE_URL . "index.php?url=game/index");
        exit;
    }

    public function logout(): void
    {
        // Clear session safely
        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), "", time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        session_destroy();

        header("Location: " . BASE_URL . "index.php?url=user/login");
        exit;
    }
}
