<?php
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/db.php";

$name = "";
$errorMessage = "";
$loggedIn = currentUserId() !== null;

if ($loggedIn) {
    try {
        $pdo = db();
        $statement = $pdo->prepare(
            "SELECT name
             FROM users
             WHERE id = :id
             LIMIT 1"
        );
        $statement->execute(["id" => currentUserId()]);
        $user = $statement->fetch();

        if ($user === false) {
            logoutUser();
            header("Location: login.php");
            exit;
        }

        $name = $user["name"];
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $errorMessage = "The database is not available.";
    } catch (RuntimeException $e) {
        error_log($e->getMessage());
        $errorMessage = "The database is not available.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../frontend/css/style.css">
    <title><?php echo $loggedIn ? "Dashboard" : "Home"; ?> - FoodLabelTrack</title>
</head>
<body>
    <h1>FoodLabelTrack</h1>
    <?php require __DIR__ . "/includes/nav.php"; ?>
    <?php if ($loggedIn) { ?>
        <div class="panel">
            <h2>Dashboard</h2>
            <?php if ($name !== "") { ?>
                <p>Welcome, <?php echo htmlspecialchars($name, ENT_QUOTES, "UTF-8"); ?>.</p>
            <?php } ?>
            <ul class="dashboard-links">
                <li><a href="input.php">Input</a></li>
                <li><a href="history.php">History</a></li>
                <li><a href="account.php">Account</a></li>
            </ul>
            <p id="error" class="error"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, "UTF-8"); ?></p>
        </div>
    <?php } else { ?>
        <div class="panel">
            <p>Log in or register to track food labels.</p>
            <p><a href="login.php">Log in</a></p>
            <p><a href="register.php">Register</a></p>
        </div>
    <?php } ?>
</body>
</html>
