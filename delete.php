<?php
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    $dataFile = 'data.json';
    $items = json_decode(file_get_contents($dataFile), true);

    if (isset($items[$id])) {
        unset($items[$id]);
        $items = array_values($items); // Re-index array
        file_put_contents($dataFile, json_encode($items, JSON_PRETTY_PRINT));
    }
}

header('Location: index.php');
exit;
