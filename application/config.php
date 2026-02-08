<?php

/*
 * Author: Nevaeh Mosley
 * Date: Dec 12, 2025
 * File: config.php
 * Description: set application settings for Info-I211 FinalProject
 */

// ---- ERROR REPORTING ----
// 0 to turn off all error reporting; E_ALL to report all
error_reporting(E_ALL);

// ---- LOCAL TIME ZONE ----
date_default_timezone_set('America/New_York');

// ---- BASE URL ----
// adjust this to match your project11’s deployment path
define("BASE_URL", "http://localhost/I211/project/");

/*************************************************************************************
 *                       settings for games
 ************************************************************************************/

// ---- DATABASE SETTINGS ----
define("DB_HOST", "localhost");
define("DB_USER", "root");        // default XAMPP user
define("DB_PASSWORD", "");        // default XAMPP password
define("DB_NAME", "games_db");    // schema name

// ---- MEDIA PATHS ----
define("GAME_IMG", "www/img/games/");


