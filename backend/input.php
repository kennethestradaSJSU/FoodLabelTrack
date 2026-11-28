<?php
require_once __DIR__ . "/includes/auth.php";

requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../frontend/css/style.css">
    <title>Input - FoodLabelTrack</title>
</head>
<body>
    <h1>FoodLabelTrack</h1>
    <?php require __DIR__ . "/includes/nav.php"; ?>
    <div class="panel">
        <h2>Input</h2>
        <form id="lookupForm" action="product.php" method="get">
            <label for="barcode">Barcode:</label>
            <input type="text" name="barcode" id="barcode" data-required="true" />
            <input type="submit" value="Look up" />
        </form>
        <p id="error" class="error"></p>
        <div id="result" hidden>
            <p>Name: <span id="productName"></span></p>
            <p>Brand: <span id="productBrand"></span></p>
            <p>Ingredients: <span id="productIngredients"></span></p>
            <h3>Per 100 g</h3>
            <ul id="nutrientList" class="result-list"></ul>
            <button type="button" id="saveButton" hidden>Save</button>
        </div>
        <p id="saveMessage" class="success"></p>
    </div>
    <script src="../frontend/js/input.js"></script>
</body>
</html>
