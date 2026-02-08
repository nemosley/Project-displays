<?php
/**
 * Dispatcher class
 * Parses REST-style URLs and invokes the appropriate controller and method.
 */
class Dispatcher
{
    /**
     * Main entry: examine ?url=..., route to controller/method.
     */
    public function dispatch()
    {
        // Example URLs:
        //   index.php?url=game/index
        //   index.php?url=game/detail/3
        //
        // If no url is supplied, default to game/index.
        $path = isset($_GET['url']) ? trim($_GET['url'], "/") : "";

        if ($path === "") {
            $controllerName = "game";
            $method         = "index";
            $param          = null;
        } else {
            $parts = explode("/", $path);
            $controllerName = $parts[0] ?? "game";
            $method         = $parts[1] ?? "index";
            $param          = $parts[2] ?? null;
        }

        // Build controller class name, e.g. GameController
        $className = ucfirst($controllerName) . "Controller";

        if (!class_exists($className)) {
            throw new NotFoundException("Controller '{$controllerName}' not found.");
        }

        $controller = new $className();

        if (!method_exists($controller, $method)) {
            throw new NotFoundException("Action '{$method}' not found in {$className}.");
        }

        // Call controller method
        if ($param !== null && $param !== "") {
            $controller->$method($param);
        } else {
            $controller->$method();
        }
    }
}
