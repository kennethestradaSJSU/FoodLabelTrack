<?php

require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/json.php";

requireLoginJson();

try {
    $pdo = db();
    $statement = $pdo->prepare(
        "SELECT id, username, email, password_hash
         FROM users
         WHERE id = :id
         LIMIT 1"
    );
    $statement->execute(["id" => currentUserId()]);
    $user = $statement->fetch();

    if ($user === false) {
        logoutUser();
        respond(401, ["ok" => false, "message" => "Please log in."]);
    }

    if ($_SERVER["REQUEST_METHOD"] === "GET") {
        respond(200, ["ok" => true, "username" => $user["username"], "email" => $user["email"]]);
    }

    requirePost();

    $username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
    $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
    $currentPassword = isset($_POST["current_password"]) ? $_POST["current_password"] : "";
    $newPassword = isset($_POST["new_password"]) ? $_POST["new_password"] : "";
    $confirmPassword = isset($_POST["confirm_password"]) ? $_POST["confirm_password"] : "";
    $errorMessage = "";

    if ($username === "") {
        $errorMessage = "Username is required";
    } elseif (strlen($username) > 30) {
        $errorMessage = "Username must be 30 characters or fewer";
    } elseif ($email === "" || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errorMessage = "A valid email is required";
    } elseif (strlen($email) > 255) {
        $errorMessage = "Email must be 255 characters or fewer";
    } else {
        $email = strtolower($email);
        $changePassword = ($newPassword !== "" || $confirmPassword !== "");

        if ($changePassword && $newPassword === "") {
            $errorMessage = "New password is required";
        } elseif ($changePassword && $confirmPassword === "") {
            $errorMessage = "Please confirm the new password";
        } elseif ($changePassword && $currentPassword === "") {
            $errorMessage = "Current password is required to change your password";
        } elseif ($changePassword && strlen($newPassword) < 8) {
            $errorMessage = "Password must be at least 8 characters";
        } elseif ($changePassword && strlen($newPassword) > 72) {
            $errorMessage = "Password must be 72 characters or fewer";
        } elseif ($changePassword && $newPassword !== $confirmPassword) {
            $errorMessage = "Passwords do not match";
        } elseif ($changePassword && !password_verify($currentPassword, $user["password_hash"])) {
            $errorMessage = "Current password is incorrect";
        }
    }

    if ($errorMessage !== "") {
        respond(422, ["ok" => false, "message" => $errorMessage]);
    }

    $check = $pdo->prepare(
        "SELECT email
         FROM users
         WHERE (email = :email OR username = :username) AND id <> :id
         LIMIT 1"
    );
    $check->execute([
        "email" => $email,
        "username" => $username,
        "id" => $user["id"],
    ]);
    $existing = $check->fetch();

    if ($existing !== false && $existing["email"] === $email) {
        respond(422, ["ok" => false, "message" => "An account with that email already exists"]);
    }
    if ($existing !== false) {
        respond(422, ["ok" => false, "message" => "That username is taken"]);
    }

    if ($changePassword) {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        if ($hash === false) {
            respond(500, ["ok" => false, "message" => "The account could not be updated."]);
        }
        $update = $pdo->prepare(
            "UPDATE users
             SET username = :username,
                 email = :email,
                 password_hash = :password_hash
             WHERE id = :id"
        );
        $update->execute([
            "username" => $username,
            "email" => $email,
            "password_hash" => $hash,
            "id" => $user["id"],
        ]);
    } else {
        $update = $pdo->prepare(
            "UPDATE users
             SET username = :username,
                 email = :email
             WHERE id = :id"
        );
        $update->execute([
            "username" => $username,
            "email" => $email,
            "id" => $user["id"],
        ]);
    }
    respond(200, ["ok" => true, "message" => "Account updated."]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    if ($e->getCode() == "23000") {
        respond(422, ["ok" => false, "message" => "That username or email is already taken"]);
    }
    respond(500, ["ok" => false, "message" => "The database is not available."]);
} catch (RuntimeException $e) {
    error_log($e->getMessage());
    respond(500, ["ok" => false, "message" => "The database is not available."]);
}
