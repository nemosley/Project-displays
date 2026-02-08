<?php
/**
 *Author:Charley
 *Date:12/11/2025
 *File:error_handler.php
 *Description
 */
/**
 * Database-related problems.
 */
class DatabaseException extends Exception
{
}

/**
 * Validation problems with user input.
 */
class ValidationException extends Exception
{
}

/**
 * When something (controller, record, etc.) is not found.
 */
class NotFoundException extends Exception
{
}

/**
 * Global exception handler.
 * This will run if an exception is not caught anywhere else.
 */
function handle_app_exception(Throwable $e)
{
    if (!headers_sent()) {
        http_response_code(500);
    }

    error_log($e);

    $errorTitle        = "Something went wrong.";
    $errorMessage      = $e->getMessage();
    $showDiagnostics   = (bool)ini_get('display_errors');
    $exceptionDetails  = $showDiagnostics ? $e : null;
    $templatePath      = __DIR__ . '/../exceptions/error_page.php';

    if (is_readable($templatePath)) {
        require $templatePath;
        return;
    }

    echo "<h2>" . htmlspecialchars($errorTitle) . "</h2>";
    echo "<p>" . htmlspecialchars($errorMessage) . "</p>";
}

set_exception_handler("handle_app_exception");
