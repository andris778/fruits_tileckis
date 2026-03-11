<?php
require "validator.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirectIfNotFound();
}

// 2. Pārbauda, vai ID ir norādīts un ir derīgs skaitlis
if (!isset($_POST["id"]) || !Validator::number($_POST["id"])) {
    redirectIfNotFound();
}

$id = $_POST["id"];

// Pārbauda, vai ieraksts ar šādu ID eksistē
$checkSql = "SELECT * FROM fruits WHERE id = :id";
$checkParams = ["id" => $id];
$fruit = $db->query($checkSql, $checkParams)->fetch();

if (!$fruit) {
    redirectIfNotFound();
}

// 3. SQL vaicājums dzēšanai
$sql = "DELETE FROM fruits WHERE id = :id";
$params = ["id" => $id];

// Izpilda dzēšanu
$db->query($sql, $params);

// 4. Pārsūta lietotāju uz visu ierakstu sarakstu
header("Location: /");
exit();
?>