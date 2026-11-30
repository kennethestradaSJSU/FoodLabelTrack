<?php
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/json.php";

requirePost();

$username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
$email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
$password = isset($_POST["password"]) ? $_POST["password"] : "";
$confirm = isset($_POST["confirm"]) ? $_POST["confirm"] : "";
$errorMessage = "";

if ($username === "") {
    $errorMessage = "Username is required";
} elseif (strlen($username) > 30) {
    $errorMessage = "Username must be 30 characters or fewer";
} elseif ($email === "" || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errorMessage = "A valid email is required";
} elseif (strlen($email) > 255) {
    $errorMessage = "Email must be 255 characters or fewer";
} elseif ($password === "" || $confirm === "") {
    $errorMessage = "Password is required";
} elseif (strlen($password) < 8) {
    $errorMessage = "Password must be at least 8 characters";
} elseif (strlen($password) > 72) {
    $errorMessage = "Password must be 72 characters or fewer";
} elseif ($password !== $confirm) {
    $errorMessage = "Passwords do not match";
}

if ($errorMessage !== "") {
    respond(422, ["ok" => false, "message" => $errorMessage]);
}

try {
    $pdo = db();
    $email = strtolower($email);

    $check = $pdo->prepare(
        "SELECT username, email
         FROM users
         WHERE email = :email OR username = :username
         LIMIT 1"
    );
    $check->execute(["email" => $email, "username" => $username]);
    $existing = $check->fetch();

    if ($existing !== false && $existing["email"] === $email) {
        respond(422, ["ok" => false, "message" => "An account with that email already exists"]);
    }
    if ($existing !== false) {
        respond(422, ["ok" => false, "message" => "That username is taken"]);
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    if ($hash === false) {
        respond(500, ["ok" => false, "message" => "The account could not be created."]);
    }

    $insert = $pdo->prepare(
        "INSERT INTO users (username, email, password_hash)
         VALUES (:username, :email, :password_hash)"
    );
    $insert->execute([
        "username" => $username,
        "email" => $email,
        "password_hash" => $hash,
    ]);
    respond(201, ["ok" => true, "message" => "Account created. Please log in."]);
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
