<?php
require "validator.php";

// Pārbauda vai ID ir norādīts GET parametros (lai ielādētu formu)
if (!isset($_GET["id"]) || $_GET["id"] == "") {
    redirectIfNotFound();
}

// Iegūst esošo ierakstu no datubāzes (formas attēlošanai)
$sql = "SELECT * FROM fruits WHERE id = :id";
$params = ["id" => $_GET["id"]];
$fruit = $db->query($sql, $params)->fetch();

if (!$fruit) {
    redirectIfNotFound();
}

$pageTitle = "Rediģēt ierakstu";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Padziļinātā pārbaude - vai ID eksistē un ir derīgs
    if (!isset($_POST["id"]) || !Validator::number($_POST["id"])) {
        redirectIfNotFound();
    }
    
    // Pārbauda, vai ieraksts ar šādu ID eksistē datubāzē
    $checkSql = "SELECT * FROM fruits WHERE id = :id";
    $checkParams = ["id" => $_POST["id"]];
    $existingPost = $db->query($checkSql, $checkParams)->fetch();
    
    if (!$existingPost) {
        redirectIfNotFound();
    }
    
    // Pārbauda satura validāciju
    if (!Validator::string($_POST["augli"], max: 50)) {
        $errors["augli"] = "Saturam jābūt ievadītam, bet ne garākam par 50 rakstzīmēm";
    }

    // Ja nav kļūdu, tad atjaunina datubāzē
    if (empty($errors)) {
        // 2. SQL vaicājums atjaunināšanai
        $sql = "UPDATE fruits SET augli = :augli WHERE id = :id";
        
        // 3. Saistītie parametri
        $params = [
            "augli" => $_POST["augli"],
            "id" => $_POST["id"]  // ✅ Izmanto ID no POST, nevis GET
        ];
        
        // 4. Izpilda vaicājumu
        $db->query($sql, $params);
        
        // 5. Pārvirza lietotāju atpakaļ uz ieraksta skatu
        header("Location: /show?id=" . $_POST["id"]);
        
        // 6. Droši beidz skripta izpildi
        exit();
    }
}

// Ja ir kļūdas vai sākotnējā lapa, ielādē rediģēšanas formu
require "./views/fruits/edit.view.php";
?>