<?php require "views/components/header.php"; ?>
<?php require "views/components/navbar.php"; ?>
    <h1>Rediģēt augļa nosaukumu!</h1>

    <?php if(isset($errors["augli"])): ?> 
        <p style="color: red;"><?= $errors["augli"] ?></p>
    <?php endif; ?>

<form method="POST">
    <!-- SLĒPTAIS ID LAUKS -->
    <input type="hidden" name="id" value="<?= $fruit['id'] ?? '' ?>">

    <label for="augli">Auglis:</label>
    <input 
        type="text" 
        id="augli" 
        name="augli" 
        value="<?= $_POST["augli"] ?? $fruit["augli"] ?? "" ?>"
    ><br><br>

    <input type="submit" value="Saglabāt izmaiņas">
</form>

<?php require "views/components/footer.php"; ?>