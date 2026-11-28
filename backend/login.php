<?php
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/db.php";

if (currentUserId() !== null) {
    header("Location: index.php");
    exit;
}

$email = "";
$errorMessage = "";
$successMessage = "";

if ($_SERVER["REQUEST_METHOD"] != "POST" && isset($_GET["registered"])) {
    $successMessage = "Account created. Please log in.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";

    if ($email === "" || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errorMessage = "A valid email is required";
    } elseif ($password === "") {
        $errorMessage = "Password is required";
    } else {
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
                $errorMessage = "Email or password is incorrect";
            } else {
                loginUser((int) $row["id"]);
                header("Location: index.php");
                exit;
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errorMessage = "The database is not available.";
        } catch (RuntimeException $e) {
            error_log($e->getMessage());
            $errorMessage = "The database is not available.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../frontend/css/style.css">
    <title>Log in - FoodLabelTrack</title>
</head>
<body>
    <h1>FoodLabelTrack</h1>
    <?php require __DIR__ . "/includes/nav.php"; ?>

    <div class="panel">
        <h2>Log in</h2>
        <form id="loginForm" action="login.php" method="post">
            <label for="email">Email:</label>
            <input type="text" name="email" id="email" data-required="true"
                   value="<?php echo htmlspecialchars($email, ENT_QUOTES, "UTF-8"); ?>" />

            <label for="password">Password:</label>
            <input type="password" name="password" id="password" data-required="true" />

            <input type="submit" value="Log in" />
        </form>

        <p id="error" class="error"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, "UTF-8"); ?></p>
        <?php if ($successMessage !== "") { ?>
            <p class="success"><?php echo htmlspecialchars($successMessage, ENT_QUOTES, "UTF-8"); ?></p>
        <?php } ?>
        <p>Need an account? <a href="register.php">Register</a></p>
    </div>

    <script src="../frontend/js/account.js"></script>
</body>
</html>
