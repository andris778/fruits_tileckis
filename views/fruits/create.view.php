<?php require "views/components/header.php"; ?>
<?php require "views/components/navbar.php"; ?>
    <h1>Pievienot jaunu augli!</h1>

    <?php if(isset($errors["augli"])): ?> 
        <p style="color: red;"><?= $errors["augli"] ?></p>
    <?php endif; ?>

<form method="POST">
    <label for="augli">Auglis:</label>
    <input type="text" id="augli" name="augli" value="<?= $_POST["augli"] ?? "" ?>"><br><br>
    <input type="submit" value="Saglabāt">
</form>

<?php require "views/components/footer.php"; ?>