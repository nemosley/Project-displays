<?php
/**
 * Front controller for FinalProject.
 * Delegates routing to Dispatcher.
 */



// ---- SESSION SETUP ----
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ---- DEFAULT USER ROLE ----
// If not logged in, treat as guest
if (empty($_SESSION['role'])) {
    $_SESSION['role'] = 'guest';
}

// ---- COMPOSER AUTOLOADER ----
// MUST BE LOADED FIRST
require_once __DIR__ . "/vendor/autoload.php";

// ---- APPLICATION CONFIG ----
require_once __DIR__ . "/application/config.php";

// ---- GLOBAL ERROR HANDLER ----
// Registers custom exception types and the handler at startup.
require_once __DIR__ . "/application/error_handler.php";

// ---- DISPATCHER ----
$dispatcher = new Dispatcher();
$dispatcher->dispatch();
