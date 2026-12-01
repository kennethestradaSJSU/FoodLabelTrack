<?php

header("Cache-Control: no-store");

date_default_timezone_set("America/Los_Angeles");

if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";

    $appPath = rtrim(str_replace("\\", "/", dirname(dirname($_SERVER["SCRIPT_NAME"]))), "/") . "/";
    session_set_cookie_params(0, $appPath, "", $secure, true);
    session_start();
}

function currentUserId()
{
    if (!isset($_SESSION["user_id"])) {
        return null;
    }

    return (int) $_SESSION["user_id"];
}

function loginUser($userId)
{
    session_regenerate_id(true);
    $_SESSION["user_id"] = (int) $userId;
}

function logoutUser()
{
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), "", time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
    }

    session_destroy();
}

function csrfToken()
{
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

function checkCsrf()
{
    if (isset($_SERVER["HTTP_X_CSRF_TOKEN"])) {
        $sent = (string) $_SERVER["HTTP_X_CSRF_TOKEN"];
    } elseif (isset($_POST["csrf"]) && is_string($_POST["csrf"])) {
        $sent = $_POST["csrf"];
    } else {
        $sent = "";
    }
    return hash_equals(csrfToken(), $sent);
}
