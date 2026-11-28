<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";
    session_set_cookie_params([
        "lifetime" => 0,
        "path" => "/",
        "secure" => $secure,
        "httponly" => true,
        "samesite" => "Lax",
    ]);
    session_start();
}

function currentUserId(): ?int
{
    if (!isset($_SESSION["user_id"])) {
        return null;
    }

    return (int) $_SESSION["user_id"];
}

function requireLogin(): void
{
    if (currentUserId() === null) {
        header("Location: login.php");
        exit;
    }
}

function loginUser(int $userId): void
{
    session_regenerate_id(true);
    $_SESSION["user_id"] = $userId;
}

function logoutUser(): void
{
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), "", [
            "expires" => time() - 42000,
            "path" => $params["path"],
            "domain" => $params["domain"],
            "secure" => $params["secure"],
            "httponly" => $params["httponly"],
            "samesite" => $params["samesite"] ?? "Lax",
        ]);
    }

    session_destroy();
}
