<?php
require_once __DIR__ . "/includes/auth.php";

header("Content-Type: application/json; charset=UTF-8");

function respond(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload);
    exit;
}

function decodeProductBody($body): ?array
{
    if (!is_string($body) || $body === "") {
        return null;
    }
    if (strncmp($body, "\x1f\x8b", 2) === 0) {
        $decoded = gzdecode($body);
        if (is_string($decoded)) {
            $body = $decoded;
        }
    }
    $data = json_decode($body, true);
    return is_array($data) ? $data : null;
}

function fetchOpenFoodFacts(string $url): ?array
{
    $header = "User-Agent: FoodLabelTrack/1.0 (CS174 student project)\r\nAccept: application/json\r\n";
    $context = stream_context_create([
        "http" => [
            "method" => "GET",
            "header" => $header,
            "timeout" => 15,
            "ignore_errors" => true,
        ],
    ]);

    for ($attempt = 0; $attempt < 2; $attempt++) {
        $body = file_get_contents($url, false, $context);
        $data = decodeProductBody($body);
        if (is_array($data)) {
            return $data;
        }
    }

    if (!function_exists("curl_init")) {
        $last = error_get_last();
        error_log("Open Food Facts stream failed: " . ($last["message"] ?? "empty response"));
        return null;
    }

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTPHEADER => [
            "User-Agent: FoodLabelTrack/1.0 (CS174 student project)",
            "Accept: application/json",
        ],
    ]);
    $body = curl_exec($ch);
    $curlError = curl_error($ch);
    curl_close($ch);
    $data = decodeProductBody($body);
    if (!is_array($data)) {
        error_log("Open Food Facts curl failed: " . $curlError);
        return null;
    }
    return $data;
}

if (currentUserId() === null) {
    respond(401, [
        "found" => false,
        "message" => "Please log in.",
    ]);
}

$barcode = isset($_GET["barcode"]) ? trim($_GET["barcode"]) : "";
if (!preg_match("/^[0-9]{8,14}$/", $barcode)) {
    respond(200, [
        "found" => false,
        "message" => "Enter a barcode of 8 to 14 digits.",
    ]);
}

$url = "https://world.openfoodfacts.org/api/v2/product/" . $barcode . ".json";
$data = fetchOpenFoodFacts($url);

if (!is_array($data)) {
    error_log("Open Food Facts lookup failed for barcode " . $barcode);
    respond(200, [
        "found" => false,
        "message" => "The product lookup is not available.",
    ]);
}

$status = isset($data["status"]) ? (int) $data["status"] : null;
if ($status === 0 || !isset($data["product"]) || !is_array($data["product"])) {
    respond(200, [
        "found" => false,
        "message" => "No product found for that barcode.",
    ]);
}

$product = $data["product"];
$nutriments = isset($product["nutriments"]) && is_array($product["nutriments"])
    ? $product["nutriments"]
    : [];

$fields = [
    "energy-kcal_100g" => ["Calories", " kcal"],
    "fat_100g" => ["Fat", " g"],
    "saturated-fat_100g" => ["Saturated fat", " g"],
    "carbohydrates_100g" => ["Carbohydrates", " g"],
    "sugars_100g" => ["Sugars", " g"],
    "proteins_100g" => ["Protein", " g"],
    "salt_100g" => ["Salt", " g"],
];

$nutrients = [];
foreach ($fields as $key => $label) {
    if (!isset($nutriments[$key]) || !is_numeric($nutriments[$key])) {
        continue;
    }
    $nutrients[] = [
        "label" => $label[0],
        "value" => $nutriments[$key] . $label[1],
    ];
}

$name = "";
if (isset($product["product_name"]) && $product["product_name"] !== "") {
    $name = $product["product_name"];
} elseif (isset($product["product_name_en"])) {
    $name = $product["product_name_en"];
}

respond(200, [
    "found" => true,
    "name" => $name,
    "brand" => isset($product["brands"]) ? $product["brands"] : "",
    "ingredients" => isset($product["ingredients_text"]) ? $product["ingredients_text"] : "",
    "nutrients" => $nutrients,
]);
