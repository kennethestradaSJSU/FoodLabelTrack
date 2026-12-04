<?php
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/json.php";

requireLoginJson();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $barcode = trim($_POST["barcode"] ?? "");
    $foodname = trim($_POST["foodname"] ?? "");
    $Date = trim($_POST["Date2"] ?? "");
    $Serving = trim($_POST["ServingSize"] ?? "");

    $apiUrl = "https://world.openfoodfacts.org/api/v3.5/product/$barcode.json";

        $option =[
        "http" => [
            "header" => "User-Agent: MyFoodApp/1.0\r\n",
            "timeout" => 5
        ]
    ];

    $context = stream_context_create($option);


    $response = @file_get_contents($apiUrl, false, $context);

    $data = json_decode($response, true);


    if ($response === false) {
        echo "The barcode is invalid or product not found (try again)";
        exit;

        }else {

        if (isset($data["product"])) {

            $p = $data["product"];
            $name = $p["product_name"];

            if(isset($name) && !empty($name)) {
                $foodname = $name;
                $brandname = $p["brands"] ?? "";
                $n = $p['nutrition'] ?? "";
                $aset = $n['aggregated_set'] ?? "";
                $ServingSize = $aset['per'] ?? "";

                $nutrients = $aset['nutrients'] ?? "";

                $Totalfat = $nutrients['fat']['value'] ?? "";
                $Saturatedfat = $nutrients['saturated-fat']['value'] ?? "";
                $Cholesterol = $nutrients['cholesterol']['value'] ?? "";
                $Sodium = $nutrients['sodium']['value'] ?? "";
                $addedsugar = $nutrients['added-sugars']['value'] ?? "";
                $protein = $nutrients['proteins']['value'] ?? "";
                $vd = $nutrients['vitamin-d']['value'] ?? "";
                $Cal = $nutrients['calcium']['value'] ?? "";
                $tc = $nutrients['carbohydrates-total']['value'] ?? $nutrients['carbohydrates']['value'] ?? "";
                $df = $nutrients['fiber']['value'] ?? "";
                $iron = $nutrients['iron']['value'] ?? "";
                $pot = $nutrients['potassium']['value'] ?? "";

                // Nuutrients given in gram by Open Foods Facts API. Convert them in mg or mcg
                if ($Cholesterol !== "") { $Cholesterol = $Cholesterol * 1000; }
                if ($Sodium !== "") { $Sodium = $Sodium * 1000; }
                if ($Cal !== "") { $Cal = $Cal * 1000; }
                if ($iron !== "") { $iron = $iron * 1000; }
                if ($pot !== "") { $pot = $pot * 1000; }
                if ($vd !== "") { $vd = $vd * 1000000; }
            } else {
                echo "Error: Product name not found.";
                exit;
            }

        } else {
            echo "Error: Product not found.";
            exit;
        }
    }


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
        'source' => 'openfoodfacts'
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