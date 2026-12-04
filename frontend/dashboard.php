<?php
require_once __DIR__ . "/../backend/includes/auth.php";
require_once __DIR__ . "/../backend/includes/db.php";
require_once __DIR__ . "/../backend/includes/report.php";

$result = "";
$entries = [];
$report = [];

$userId = currentUserId();
if ($userId === null) {
    header("Location: login.html", true, 303);
    exit;
}

// update servings or delete a food, then redirect back so a refresh can't repeat it
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = trim($_POST["action"] ?? "");
    $id = trim($_POST["id"] ?? "");
    $servings = trim($_POST["servings"] ?? "");

    if (!checkCsrf()) {
        $result = "<p class='error'>Your session expired, try again</p>";
    }

    elseif (!ctype_digit($id) || $id == 0) {
        $result = "<p class='error'>No food was chosen</p>";
    }

    elseif ($action !== "update" && $action !== "delete") {
        $result = "<p class='error'>Unknown action</p>";
    }

    elseif ($action === "update" && (!is_numeric($servings) || round($servings, 2) <= 0 || $servings > 20)) {
        $result = "<p class='error'>Servings must be a number more than 0 and at most 20</p>";
    } else {
        try {
            // "AND user_id" stops someone from changing another user's food by editing the hidden id
            if ($action === "delete") {
                $sql = 'DELETE FROM `entries` WHERE `id` = :id AND `user_id` = :user_id';
                $statement = db()->prepare($sql);
                $statement->execute(['id' => $id, 'user_id' => $userId]);
            } else {
                $sql = 'UPDATE `entries` SET `servings` = :servings WHERE `id` = :id AND `user_id` = :user_id';
                $statement = db()->prepare($sql);
                $statement->execute(['servings' => round($servings, 2), 'id' => $id, 'user_id' => $userId]);
            }
        } catch (RuntimeException $e) {
            error_log($e->getMessage());
            $result = "<p class='error'>Error in database</p>";
        }
    }

    if ($result !== "") {
        $_SESSION["result"] = $result;
    }
    header("Location: dashboard.php", true, 303);
    exit;
}

// message from the last update/delete, shown once
$result = $_SESSION["result"] ?? "";
unset($_SESSION["result"]);

$today = date("Y-m-d");

try {
    $pdo = db();

    $sql = 'SELECT * FROM `entries` WHERE `user_id` = :user_id AND `eaten_on` = :today ORDER BY `created_at`, `id`';
    $statement = $pdo->prepare($sql);
    $statement->execute(['user_id' => $userId, 'today' => $today]);
    $entries = $statement->fetchAll();

    foreach ($entries as $i => $entry) {
        $entries[$i]['name'] = htmlspecialchars($entry['name'], ENT_QUOTES);
        $entries[$i]['serving_label'] = htmlspecialchars($entry['serving_label'], ENT_QUOTES);
        $entries[$i]['servings'] = rtrim(rtrim(number_format($entry['servings'], 2, ".", ""), "0"), ".");
    }
    foreach (dailyReport($pdo, $userId, $today) as $row) {
        $report[] = [
            'name' => htmlspecialchars($row['name'], ENT_QUOTES),
            'unit' => htmlspecialchars($row['unit'], ENT_QUOTES),
            'eaten' => rtrim(rtrim(number_format($row['eaten'], 2, ".", ","), "0"), "."),
            'daily_value' => rtrim(rtrim(number_format($row['daily_value'], 2, ".", ","), "0"), "."),
            'percent' => $row['percent'],
            'status' => $row['flag'],
            'class' => flagClass($row['flag']),
        ];
    }

    } catch (RuntimeException $e) {
        error_log($e->getMessage());
        $result = "<p class='error'>Error in database</p>";
    }

$csrf = htmlspecialchars(csrfToken(), ENT_QUOTES);

$todayText = date("l, F j, Y", strtotime($today));

function flagClass($flag)
{
    if ($flag === "Over limit") {
        return "flag-bad";
    }
    if ($flag === "Near limit" || $flag === "Low") {
        return "flag-warn";
    }
    if ($flag === "OK" || $flag === "Met") {
        return "flag-good";
    }
    return "";
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/history.css">
        <title>
            Dashboard - FoodLabelTrack
        </title>
    </head>
    <body>
        <main>
            <h1>FoodLabelTrack</h1>
            <nav id="nav">
                <a href="account.html">Account/settings</a>
                <a href="history.html">History</a>
                <a href="login.html" id="logout">Log out</a>
            </nav>

            <div class="panel wide">
                <h2>What I ate today</h2>
                <p><?php echo $todayText; ?></p>
                <form action="addfood.html" method="get">
                    <p><input type="submit" value="Add food"></p>
                </form>

                <?php echo $result; ?>

                <table class="report">
                    <thead>
                        <tr><th>Food</th><th>Servings</th><th></th></tr>
                    </thead>
                    <tbody>
                        <?php
                        if (count($entries) === 0) {
                            echo "<tr><td colspan='3'>Nothing logged yet today.</td></tr>";
                        }

                        foreach ($entries as $entry) {
                            echo "<tr>";
                            echo "<td>$entry[name]<br>$entry[serving_label]</td>";

                            echo "<td><form method='post' action='dashboard.php'>";
                            echo "<input type='hidden' name='csrf' value='$csrf'>";
                            echo "<input type='hidden' name='action' value='update'>";
                            echo "<input type='hidden' name='id' value='$entry[id]'>";
                            echo "<input type='number' name='servings' value='$entry[servings]' min='0.01' max='20' step='any' required aria-label='Servings of $entry[name]'>";
                            echo "<button type='submit'>Update</button>";
                            echo "</form></td>";

                            echo "<td><form method='post' action='dashboard.php'>";
                            echo "<input type='hidden' name='csrf' value='$csrf'>";
                            echo "<input type='hidden' name='action' value='delete'>";
                            echo "<input type='hidden' name='id' value='$entry[id]'>";
                            echo "<button type='submit' aria-label='Remove $entry[name]'>X</button>";
                            echo "</form></td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div class="panel wide">
                <h2>% Daily Value</h2>
                <table class="report">
                    <thead>
                        <tr><th>Nutrient</th><th>Eaten</th><th>Daily Value</th><th>% DV</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($report as $row) {
                            echo "<tr>";
                            echo "<td>$row[name]</td>";
                            echo "<td>$row[eaten] $row[unit]</td>";
                            echo "<td>$row[daily_value] $row[unit]</td>";
                            echo "<td>$row[percent]%</td>";
                            echo "<td class='$row[class]'>$row[status]</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>

                <p>Daily Values are the FDA's, for a 2,000-calorie diet. "Limit" nutrients should stay under 100%; goals are amounts to reach. Total carbohydrate is shown for reference.</p>
            </div>
        </main>

        <script>
            // Loug out nav for dashboard page
            document.getElementById("logout").addEventListener("click", function (event) {
                event.preventDefault();
                fetch("../backend/logout.php", {
                    method: "POST",
                    headers: { "X-CSRF-Token": "<?php echo $csrf; ?>" }
                }).then(function () {
                    location.replace("login.html");
                });
            });
        </script>
    </body>
</html>