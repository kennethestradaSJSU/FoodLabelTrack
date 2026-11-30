<?php

require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/json.php";

$username = "";

if (currentUserId() !== null) {
    try {
        $pdo = db();
        $statement = $pdo->prepare(
            "SELECT username
             FROM users
             WHERE id = :id
             LIMIT 1"
        );
        $statement->execute(["id" => currentUserId()]);
        $user = $statement->fetch();

        if ($user === false) {
            logoutUser();
            session_start();
        } else {
            $username = $user["username"];
        }
    } catch (PDOException $e) {
        error_log($e->getMessage());
        respond(500, ["ok" => false, "message" => "The database is not available."]);
    } catch (RuntimeException $e) {
        error_log($e->getMessage());
        respond(500, ["ok" => false, "message" => "The database is not available."]);
    }
}

respond(200, [
    "ok" => true,
    "loggedIn" => currentUserId() !== null,
    "username" => $username,
    "csrf" => csrfToken(),
]);
