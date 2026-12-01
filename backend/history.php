<?php

require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/json.php";
require_once __DIR__ . "/includes/report.php";

date_default_timezone_set("America/Los_Angeles"); 

requireLoginJson();

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    respond(405, ["ok" => false, "message" => "Use GET."]);
}

$today = date("Y-m-d");
$day = isset($_GET["date"]) ? trim((string) $_GET["date"]) : $today;

$parsed = DateTime::createFromFormat("Y-m-d", $day);
if ($parsed === false || $parsed->format("Y-m-d") !== $day) {
    respond(422, ["ok" => false, "message" => "Pick a valid date."]);
}
if ($day > $today) {
    respond(422, ["ok" => false, "message" => "That date is in the future. Pick today or an earlier day."]);
}

try {
    $pdo = db();
    $userId = currentUserId();

    $statement = $pdo->prepare(
        "SELECT id, name, brand, serving_label, servings, source
         FROM entries
         WHERE user_id = :user_id AND eaten_on = :day
         ORDER BY created_at, id"
    );
    $statement->execute(["user_id" => $userId, "day" => $day]);
    $entries = [];
    foreach ($statement->fetchAll() as $row) {
        $entries[] = [
            "id" => (int) $row["id"],
            "name" => $row["name"],
            "brand" => $row["brand"],
            "serving_label" => $row["serving_label"],
            "servings" => (float) $row["servings"],
            "source" => $row["source"],
        ];
    }

    $statement = $pdo->prepare(
        "SELECT eaten_on, COUNT(*) AS items
         FROM entries
         WHERE user_id = :user_id
         GROUP BY eaten_on
         ORDER BY eaten_on DESC
         LIMIT 30"
    );
    $statement->execute(["user_id" => $userId]);
    $days = [];
    foreach ($statement->fetchAll() as $row) {
        $days[] = ["date" => $row["eaten_on"], "items" => (int) $row["items"]];
    }

    respond(200, [
        "ok" => true,
        "date" => $day,
        "today" => $today,
        "entries" => $entries,
        "report" => dailyReport($pdo, $userId, $day),
        "days" => $days,
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    respond(500, ["ok" => false, "message" => "The database is not available."]);
} catch (RuntimeException $e) {
    error_log($e->getMessage());
    respond(500, ["ok" => false, "message" => "The database is not available."]);
}
