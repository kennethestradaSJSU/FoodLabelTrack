<?php

require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/json.php";

requirePost();

$email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
$password = isset($_POST["password"]) ? $_POST["password"] : "";

if ($email === "" || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    respond(422, ["ok" => false, "message" => "A valid email is required"]);
}
if ($password === "") {
    respond(422, ["ok" => false, "message" => "Password is required"]);
}

try {
    $pdo = db();
    $email = strtolower($email);

    $statement = $pdo->prepare(
        "SELECT id, password_hash
         FROM users
         WHERE email = :email
         LIMIT 1"
    );
    $statement->execute(["email" => $email]);
    $row = $statement->fetch();

    if ($row === false || !password_verify($password, $row["password_hash"])) {
        respond(422, ["ok" => false, "message" => "Email or password is incorrect"]);
    }

    loginUser((int) $row["id"]);
    respond(200, ["ok" => true]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    respond(500, ["ok" => false, "message" => "The database is not available."]);
} catch (RuntimeException $e) {
    error_log($e->getMessage());
    respond(500, ["ok" => false, "message" => "The database is not available."]);
}
