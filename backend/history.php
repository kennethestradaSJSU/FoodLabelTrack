<?php
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/db.php";

requireLogin();

$errorMessage = "";
$products = [];
$selected = null;
$nutrients = [];
$viewMissing = false;

try {
    $pdo = db();
    $userId = currentUserId();

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = isset($_POST["id"]) ? $_POST["id"] : "";
        if (ctype_digit((string) $id)) {
            $delete = $pdo->prepare(
                "DELETE FROM products
                 WHERE id = :id AND user_id = :user_id"
            );
            $delete->execute([
                "id" => $id,
                "user_id" => $userId,
            ]);
        }
        header("Location: history.php");
        exit;
    }

    $viewId = isset($_GET["id"]) ? $_GET["id"] : "";
    if ($viewId !== "" && ctype_digit((string) $viewId)) {
        $one = $pdo->prepare(
            "SELECT id, barcode, name, brand, ingredients, nutrients, created_at
             FROM products
             WHERE id = :id AND user_id = :user_id
             LIMIT 1"
        );
        $one->execute([
            "id" => $viewId,
            "user_id" => $userId,
        ]);
        $selected = $one->fetch();
        if ($selected === false) {
            $selected = null;
            $viewMissing = true;
        } else {
            $decoded = json_decode((string) $selected["nutrients"], true);
            if (is_array($decoded)) {
                foreach ($decoded as $item) {
                    if (!is_array($item) || !isset($item["label"]) || !isset($item["value"])) {
                        continue;
                    }
                    $nutrients[] = [
                        "label" => (string) $item["label"],
                        "value" => (string) $item["value"],
                    ];
                }
            }
        }
    }

    if ($selected === null) {
        $statement = $pdo->prepare(
            "SELECT id, barcode, name, brand, created_at
             FROM products
             WHERE user_id = :user_id
             ORDER BY created_at DESC, id DESC"
        );
        $statement->execute(["user_id" => $userId]);
        $products = $statement->fetchAll();
    }
} catch (PDOException $e) {
    error_log($e->getMessage());
    $errorMessage = "The database is not available.";
} catch (RuntimeException $e) {
    error_log($e->getMessage());
    $errorMessage = "The database is not available.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../frontend/css/style.css">
    <title>History - FoodLabelTrack</title>
</head>
<body>
    <h1>FoodLabelTrack</h1>
    <?php require __DIR__ . "/includes/nav.php"; ?>
    <div class="panel">
        <h2>History</h2>
        <?php if ($errorMessage !== "") { ?>
            <p class="error"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, "UTF-8"); ?></p>
        <?php } elseif ($selected !== null) { ?>
            <p><a href="history.php">Back to history</a></p>
            <p>Name: <?php echo htmlspecialchars($selected["name"], ENT_QUOTES, "UTF-8"); ?></p>
            <p>Brand: <?php echo htmlspecialchars($selected["brand"] !== "" ? $selected["brand"] : "Not listed", ENT_QUOTES, "UTF-8"); ?></p>
            <p>Ingredients: <?php echo htmlspecialchars($selected["ingredients"] !== "" && $selected["ingredients"] !== null ? $selected["ingredients"] : "Not listed", ENT_QUOTES, "UTF-8"); ?></p>
            <h3>Per 100 g</h3>
            <ul class="result-list">
                <?php foreach ($nutrients as $nutrient) { ?>
                    <li><?php echo htmlspecialchars($nutrient["label"] . ": " . $nutrient["value"], ENT_QUOTES, "UTF-8"); ?></li>
                <?php } ?>
            </ul>
            <p>Barcode: <?php echo htmlspecialchars($selected["barcode"], ENT_QUOTES, "UTF-8"); ?></p>
            <p>Saved: <?php echo htmlspecialchars($selected["created_at"], ENT_QUOTES, "UTF-8"); ?></p>
            <form action="history.php" method="post">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($selected["id"], ENT_QUOTES, "UTF-8"); ?>" />
                <input type="submit" value="Delete" />
            </form>
        <?php } elseif ($viewMissing) { ?>
            <p>That product is not in your history.</p>
            <p><a href="history.php">Back to history</a></p>
        <?php } elseif (count($products) === 0) { ?>
            <p>No saved products yet.</p>
        <?php } else { ?>
            <ul class="history-list">
                <?php foreach ($products as $product) { ?>
                    <li>
                        <a href="history.php?id=<?php echo htmlspecialchars($product["id"], ENT_QUOTES, "UTF-8"); ?>">
                            <p><?php echo htmlspecialchars($product["name"], ENT_QUOTES, "UTF-8"); ?></p>
                            <p><?php echo htmlspecialchars($product["brand"], ENT_QUOTES, "UTF-8"); ?></p>
                            <p>Barcode: <?php echo htmlspecialchars($product["barcode"], ENT_QUOTES, "UTF-8"); ?></p>
                            <p>Saved: <?php echo htmlspecialchars($product["created_at"], ENT_QUOTES, "UTF-8"); ?></p>
                        </a>
                        <form action="history.php" method="post">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($product["id"], ENT_QUOTES, "UTF-8"); ?>" />
                            <input type="submit" value="Delete" />
                        </form>
                    </li>
                <?php } ?>
            </ul>
        <?php } ?>
    </div>
</body>
</html>
