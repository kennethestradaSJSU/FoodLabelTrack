<?php
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/db.php";

if (currentUserId() !== null) {
    header("Location: index.php");
    exit;
}

$name = "";
$email = "";
$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = isset($_POST["name"]) ? trim($_POST["name"]) : "";
    $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";
    $confirm = isset($_POST["confirm"]) ? $_POST["confirm"] : "";

    if ($name === "") {
        $errorMessage = "Name is required";
    } elseif (strlen($name) > 100) {
        $errorMessage = "Name must be 100 characters or fewer";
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
    } else {
        try {
            $pdo = db();
            $email = strtolower($email);

            $check = $pdo->prepare(
                "SELECT id
                 FROM users
                 WHERE email = :email
                 LIMIT 1"
            );
            $check->execute(["email" => $email]);

            if ($check->fetch() !== false) {
                $errorMessage = "An account with that email already exists";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                if ($hash === false) {
                    $errorMessage = "The account could not be created.";
                } else {
                    $insert = $pdo->prepare(
                        "INSERT INTO users (name, email, password_hash, created_at, updated_at)
                         VALUES (:name, :email, :password_hash, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)"
                    );
                    $insert->execute([
                        "name" => $name,
                        "email" => $email,
                        "password_hash" => $hash,
                    ]);
                    header("Location: login.php?registered=1");
                    exit;
                }
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            if ($e->getCode() == "23000") {
                $errorMessage = "An account with that email already exists";
            } else {
                $errorMessage = "The database is not available.";
            }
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
    <title>Register - FoodLabelTrack</title>
</head>
<body>
    <h1>FoodLabelTrack</h1>
    <?php require __DIR__ . "/includes/nav.php"; ?>

    <div class="panel">
        <h2>Register</h2>
        <form id="registerForm" action="register.php" method="post">
            <label for="name">Name:</label>
            <input type="text" name="name" id="name" data-required="true"
                   value="<?php echo htmlspecialchars($name, ENT_QUOTES, "UTF-8"); ?>" />

            <label for="email">Email:</label>
            <input type="text" name="email" id="email" data-required="true"
                   value="<?php echo htmlspecialchars($email, ENT_QUOTES, "UTF-8"); ?>" />

            <label for="password">Password:</label>
            <input type="password" name="password" id="password" data-required="true" />

            <label for="confirm">Confirm password:</label>
            <input type="password" name="confirm" id="confirm" data-required="true" />

            <p>Password must be at least 8 characters.</p>
            <input type="submit" value="Register" />
        </form>

        <p id="error" class="error"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, "UTF-8"); ?></p>
        <p>Already have an account? <a href="login.php">Log in</a></p>
    </div>

    <script src="../frontend/js/account.js"></script>
</body>
</html>
