<?php
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/db.php";

header("Content-Type: application/json; charset=UTF-8");

function respond(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload);
    exit;
}

if (currentUserId() === null) {
    respond(401, [
        "saved" => false,
        "message" => "Please log in.",
    ]);
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    respond(200, [
        "saved" => false,
        "message" => "The product could not be saved.",
    ]);
}

$barcode = isset($_POST["barcode"]) ? trim($_POST["barcode"]) : "";
$name = isset($_POST["name"]) ? trim($_POST["name"]) : "";
$brand = isset($_POST["brand"]) ? trim($_POST["brand"]) : "";
$ingredients = isset($_POST["ingredients"]) ? trim($_POST["ingredients"]) : "";
$nutrientsJson = isset($_POST["nutrients"]) ? $_POST["nutrients"] : "";

if (!preg_match("/^[0-9]{8,14}$/", $barcode)) {
    respond(200, [
        "saved" => false,
        "message" => "Enter a barcode of 8 to 14 digits.",
    ]);
}
if ($name === "") {
    respond(200, [
        "saved" => false,
        "message" => "The product could not be saved.",
    ]);
}

$name = substr($name, 0, 255);
$brand = substr($brand, 0, 255);
$ingredients = substr($ingredients, 0, 5000);
$nutrients = json_decode($nutrientsJson, true);
if (!is_array($nutrients)) {
    $nutrients = [];
}
$cleanNutrients = [];
foreach ($nutrients as $item) {
    if (!is_array($item) || !isset($item["label"]) || !isset($item["value"])) {
        continue;
    }
    $cleanNutrients[] = [
        "label" => substr((string) $item["label"], 0, 100),
        "value" => substr((string) $item["value"], 0, 100),
    ];
    if (count($cleanNutrients) >= 20) {
        break;
    }
}

try {
    $pdo = db();
    $userId = currentUserId();

    $check = $pdo->prepare(
        "SELECT id
         FROM products
         WHERE user_id = :user_id AND barcode = :barcode
         LIMIT 1"
    );
    $check->execute([
        "user_id" => $userId,
        "barcode" => $barcode,
    ]);
    if ($check->fetch() !== false) {
        respond(200, [
            "saved" => false,
            "message" => "This product is already in your history.",
        ]);
    }

    $insert = $pdo->prepare(
        "INSERT INTO products (user_id, barcode, name, brand, ingredients, nutrients, created_at)
         VALUES (:user_id, :barcode, :name, :brand, :ingredients, :nutrients, CURRENT_TIMESTAMP)"
    );
    $insert->execute([
        "user_id" => $userId,
        "barcode" => $barcode,
        "name" => $name,
        "brand" => $brand,
        "ingredients" => $ingredients,
        "nutrients" => json_encode($cleanNutrients),
    ]);
    respond(200, [
        "saved" => true,
        "message" => "Saved to history.",
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    $driverCode = (int) ($e->errorInfo[1] ?? 0);
    if ($driverCode === 1062) {
        respond(200, [
            "saved" => false,
            "message" => "This product is already in your history.",
        ]);
    }
    respond(200, [
        "saved" => false,
        "message" => "The product could not be saved.",
    ]);
} catch (RuntimeException $e) {
    error_log($e->getMessage());
    respond(200, [
        "saved" => false,
        "message" => "The product could not be saved.",
    ]);
}
