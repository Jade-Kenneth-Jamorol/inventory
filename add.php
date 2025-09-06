<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $quantity = (int)$_POST['quantity'];
    $price = (float)$_POST['price'];

    $dataFile = 'data.json';
    $items = json_decode(file_get_contents($dataFile), true);

    $items[] = [
        'name' => $name,
        'quantity' => $quantity,
        'price' => $price
    ];

    file_put_contents($dataFile, json_encode($items, JSON_PRETTY_PRINT));
}

header('Location: index.php');
exit;
