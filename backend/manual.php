<?php
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/json.php";

requireLoginJson();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $foodname = trim($_POST['foodname'] ?? "");
    $brandname = trim($_POST['brandname'] ?? "");
    $ServingSize = trim($_POST['ServingSize'] ?? "");
    $Date = trim($_POST['Date'] ?? "");
    $barcode = trim($_POST['barcode'] ?? "");
    $Serving = trim($_POST['Serving'] ?? "");

    $Totalfat = trim($_POST['Totalfat'] ?? "");
    $Saturatedfat = trim($_POST['Saturatedfat'] ?? "");
    $Cholesterol = trim($_POST['Cholesterol'] ?? "");
    $Sodium = trim($_POST['Sodium'] ?? "");
    $addedsugar = trim($_POST['addedsugar'] ?? "");
    $protein = trim($_POST['protein'] ?? "");
    $vd = trim($_POST['vd'] ?? "");
    $Cal = trim($_POST['Cal'] ?? "");
    $tc = trim($_POST['tc'] ?? "");
    $df = trim($_POST['df'] ?? "");
    $iron = trim($_POST['iron'] ?? "");
    $pot = trim($_POST['pot'] ?? "");


try{
    $pdo = db();
    $currentUserId = currentUserId();

    }catch (PDOException $e) {
        echo "The database couldn't connect";
        exit;
    }

        $pdo->beginTransaction();


try{

    $statement = $pdo->prepare(
        'INSERT INTO entries (user_id, eaten_on, servings, barcode, name, brand, serving_label, source)
         VALUES (:userId, :eaten_on, :servings, :barcode, :name, :brand, :serving_label, :source)'
    );

    $statement->execute([
        'userId' => $currentUserId,
        'eaten_on' => $Date,
        'servings' => $Serving,
        'barcode' => $barcode === "" ? null : $barcode,
        'name' => $foodname,
        'brand' => $brandname,
        'serving_label' => $ServingSize,
        'source' => 'manual'
    ]);
    $newId = $pdo->lastInsertId();

    $statement = $pdo->prepare(
        'INSERT INTO entry_nutrients (entry_id, nutrient_id, amount)
         VALUES (:entry_id, :nutrient_id, :amount)'
    );


    if ($Totalfat !== "") {
    $statement->execute([
        'entry_id' => $newId,
        'nutrient_id' => 1, 
        'amount' => $Totalfat
    ]);
    }

    if ($Saturatedfat !== "") {
    $statement->execute([
        'entry_id' => $newId,
        'nutrient_id' => 2, 
        'amount' => $Saturatedfat
    ]);
    }

    if ($Cholesterol !== "") {
    $statement->execute([
        'entry_id' => $newId,
        'nutrient_id' => 3, 
        'amount' => $Cholesterol
    ]);
    }

    if ($Sodium !== "") {
    $statement->execute([
        'entry_id' => $newId,
        'nutrient_id' => 4, 
        'amount' => $Sodium
    ]);
    }

    if ($tc !== "") {
        $statement->execute([
            'entry_id' => $newId,
            'nutrient_id' => 5,
            'amount' => $tc
        ]);
    }

    if ($df !== "") {
        $statement->execute([
            'entry_id' => $newId,
            'nutrient_id' => 6,
            'amount' => $df
        ]);
    }

    if ($addedsugar !== "") {
        $statement->execute([
            'entry_id' => $newId,
            'nutrient_id' => 7,
            'amount' => $addedsugar
        ]);
    }

    if ($protein !== "") {
        $statement->execute([
            'entry_id' => $newId,
            'nutrient_id' => 8,
            'amount' => $protein
        ]);
    }

    if ($vd !== "") {
        $statement->execute([
            'entry_id' => $newId,
            'nutrient_id' => 9,
            'amount' => $vd
        ]);
    }

    if ($Cal !== "") {
        $statement->execute([
            'entry_id' => $newId,
            'nutrient_id' => 10,
            'amount' => $Cal
        ]);
    }

    if ($iron !== "") {
        $statement->execute([
            'entry_id' => $newId,
            'nutrient_id' => 11,
            'amount' => $iron
        ]);
    }
    
    if ($pot !== "") {
        $statement->execute([
            'entry_id' => $newId,
            'nutrient_id' => 12,
            'amount' => $pot
        ]);
    }

    $pdo->commit();

} catch (PDOException $e) {

    $pdo->rollBack();
    echo "Could not save";
    exit;
}

    echo "<p>Added to your History</p>";

}
?>