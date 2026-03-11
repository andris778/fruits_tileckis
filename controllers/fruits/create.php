<?php
require "validator.php";

$pageTitle = "Pievienot Augli";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Pārbauda, vai lauks eksistē, ir tukšs vai pārāk garš
    if (!Validator::string($_POST["augli"], max: 50)) {
        $errors["augli"] = "Augļa nosaukumam jābūt no 2 līdz 50 rakstzīmēm";
    }

    // Ja nav kļūdu, tad saglabā datubāzē
    if (empty($errors)) {
        $sql = "INSERT INTO fruits (augli) VALUES (:augli)";
        $params = ["augli" => $_POST["augli"]];
        $db->query($sql, $params);
        header("Location: /");
        exit();
    }
}

require "./views/fruits/create.view.php";
?>