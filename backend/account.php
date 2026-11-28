<?php
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/db.php";

requireLogin();

$name = "";
$email = "";
$errorMessage = "";
$successMessage = "";
$databaseReady = false;

if ($_SERVER["REQUEST_METHOD"] != "POST" && isset($_GET["updated"])) {
    $successMessage = "Account updated.";
}

try {
    $pdo = db();
    $statement = $pdo->prepare(
        "SELECT id, name, email, password_hash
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

    $databaseReady = true;
    $name = $user["name"];
    $email = $user["email"];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = isset($_POST["name"]) ? trim($_POST["name"]) : "";
        $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
        $currentPassword = isset($_POST["current_password"]) ? $_POST["current_password"] : "";
        $newPassword = isset($_POST["new_password"]) ? $_POST["new_password"] : "";
        $confirmPassword = isset($_POST["confirm_password"]) ? $_POST["confirm_password"] : "";

        if ($name === "") {
            $errorMessage = "Name is required";
        } elseif (strlen($name) > 100) {
            $errorMessage = "Name must be 100 characters or fewer";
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
            } else {
                $check = $pdo->prepare(
                    "SELECT id
                     FROM users
                     WHERE email = :email AND id <> :id
                     LIMIT 1"
                );
                $check->execute([
                    "email" => $email,
                    "id" => $user["id"],
                ]);

                if ($check->fetch() !== false) {
                    $errorMessage = "An account with that email already exists";
                } elseif ($changePassword) {
                    $hash = password_hash($newPassword, PASSWORD_DEFAULT);
                    if ($hash === false) {
                        $errorMessage = "The account could not be updated.";
                    } else {
                        $update = $pdo->prepare(
                            "UPDATE users
                             SET name = :name,
                                 email = :email,
                                 password_hash = :password_hash,
                                 updated_at = CURRENT_TIMESTAMP
                             WHERE id = :id"
                        );
                        $update->execute([
                            "name" => $name,
                            "email" => $email,
                            "password_hash" => $hash,
                            "id" => $user["id"],
                        ]);
                        header("Location: account.php?updated=1");
                        exit;
                    }
                } else {
                    $update = $pdo->prepare(
                        "UPDATE users
                         SET name = :name,
                             email = :email,
                             updated_at = CURRENT_TIMESTAMP
                         WHERE id = :id"
                    );
                    $update->execute([
                        "name" => $name,
                        "email" => $email,
                        "id" => $user["id"],
                    ]);
                    header("Location: account.php?updated=1");
                    exit;
                }
            }
        }
    }
} catch (PDOException $e) {
    error_log($e->getMessage());
    if ($e->getCode() == "23000") {
        $errorMessage = "An account with that email already exists";
    } else {
        $errorMessage = "The database is not available.";
        $databaseReady = false;
    }
} catch (RuntimeException $e) {
    error_log($e->getMessage());
    $errorMessage = "The database is not available.";
    $databaseReady = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../frontend/css/style.css">
    <title>Account - FoodLabelTrack</title>
</head>
<body>
    <h1>FoodLabelTrack</h1>
    <?php require __DIR__ . "/includes/nav.php"; ?>

    <div class="panel">
        <h2>Account</h2>
        <?php if ($databaseReady) { ?>
            <form id="accountForm" action="account.php" method="post">
                <label for="name">Name:</label>
                <input type="text" name="name" id="name" data-required="true"
                       value="<?php echo htmlspecialchars($name, ENT_QUOTES, "UTF-8"); ?>" />

                <label for="email">Email:</label>
                <input type="text" name="email" id="email" data-required="true"
                       value="<?php echo htmlspecialchars($email, ENT_QUOTES, "UTF-8"); ?>" />

                <label for="current_password">Current password:</label>
                <input type="password" name="current_password" id="current_password" />

                <label for="new_password">New password:</label>
                <input type="password" name="new_password" id="new_password" />

                <label for="confirm_password">Confirm new password:</label>
                <input type="password" name="confirm_password" id="confirm_password" />

                <p>Leave the password fields blank to keep your current password.</p>
                <input type="submit" value="Save" />
            </form>
        <?php } ?>

        <p id="error" class="error"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, "UTF-8"); ?></p>
        <?php if ($successMessage !== "") { ?>
            <p class="success"><?php echo htmlspecialchars($successMessage, ENT_QUOTES, "UTF-8"); ?></p>
        <?php } ?>
    </div>
    <script src="../frontend/js/account.js"></script>
</body>
</html>
