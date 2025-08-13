<?php
$storageFile = 'storage.json';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['index'])) {
    $index = intval($_POST['index']);
    if (file_exists($storageFile)) {
        $claims = json_decode(file_get_contents($storageFile), true) ?? [];
        if (isset($claims[$index])) {
            array_splice($claims, $index, 1);
            file_put_contents($storageFile, json_encode($claims, JSON_PRETTY_PRINT));
        }
    }
}
header("Location: admin.php");
exit;
?>


